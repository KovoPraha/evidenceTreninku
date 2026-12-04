<?php

declare(strict_types=1);

use Dompdf\Adapter\CPDF;
use Dompdf\Dompdf;
use Dompdf\FontMetrics;
use Dompdf\Options;

const TV_PDF_FORMATS = [
    'a4' => ['columns' => 1, 'rows' => 1, 'label' => 'A4 · 1 panel na list'],
    'a5' => ['columns' => 2, 'rows' => 1, 'label' => 'A5 · 2 panely vedle sebe na A4'],
    'a6' => ['columns' => 2, 'rows' => 2, 'label' => 'A6 · 4 panely na A4'],
];

function tvPdfColor(string $color): array
{
    return array_map(static fn (string $value): float => hexdec($value) / 255, str_split(substr($color, 1), 2));
}

function tvPdfFont(FontMetrics $fonts, string $family, bool $bold, bool $italic): string
{
    $family = $family === 'legacy' ? 'arimo' : $family;
    $style = $italic && $family !== 'oswald' ? 'italic' : 'normal';
    $weight = $bold ? '700' : '400';
    $name = "kis-tv-$family-$weight-$style";
    $file = __DIR__ . "/tv_pdf_fonts/$family-$weight-$style.ttf";
    if (!$fonts->registerFont(['family' => $name, 'style' => 'normal', 'weight' => '400'], $file)) {
        throw new RuntimeException('Nepodařilo se načíst tiskové písmo.');
    }
    // getFont() has a process-local cache and our font files live only for this export.
    return $fonts->getFontFamilies()[$name]['normal'] ?? throw new RuntimeException('Nepodařilo se načíst tiskové písmo.');
}

/** Match the canvas's hard line breaks and break unspaced text inside the block. */
function tvPdfLines(CPDF $pdf, string $text, string $font, float $size, float $width, int $limit): array
{
    $rows = [];
    foreach (preg_split('/\R/u', str_replace("\t", '    ', $text)) ?: [] as $paragraph) {
        $row = '';
        foreach (preg_split('/(\h+)/u', $paragraph, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY) ?: [] as $word) {
            if ($pdf->get_text_width($row . $word, $font, $size) <= $width) {
                $row .= $word;
                continue;
            }
            if ($row !== '') {
                $rows[] = rtrim($row);
                if (count($rows) >= $limit) {
                    return $rows;
                }
                $row = '';
            }
            if (trim($word) === '') {
                continue;
            }
            if ($pdf->get_text_width($word, $font, $size) <= $width) {
                $row = $word;
                continue;
            }
            preg_match_all('/\X/u', $word, $characters);
            foreach ($characters[0] as $character) {
                if ($row !== '' && $pdf->get_text_width($row . $character, $font, $size) > $width) {
                    $rows[] = $row;
                    if (count($rows) >= $limit) {
                        return $rows;
                    }
                    $row = '';
                }
                $row .= $character;
            }
        }
        $rows[] = rtrim($row);
        if (count($rows) >= $limit) {
            break;
        }
    }
    return $rows;
}

function tvPdfTextBlock(CPDF $pdf, FontMetrics $fonts, array $block, float $x, float $y, float $scale): void
{
    $left = $x + $block['x'] * $scale;
    $top = $y + $block['y'] * $scale;
    $width = $block['width'] * $scale;
    $pad = 16 * $scale;
    $available = max(0.01, $width - 2 * $pad);
    $size = $block['font_size'] * $scale;
    $lineHeight = $size * 1.2;
    $family = $block['font_family'] ?? 'legacy';
    $italic = $block['italic'] ?? false;
    $font = tvPdfFont($fonts, $family, $block['bold'], $italic);
    $limit = max(1, (int)ceil(((TV_CANVAS_HEIGHT - $block['y']) * $scale - $pad) / $lineHeight));
    $rows = tvPdfLines($pdf, $block['text'], $font, $size, $available, $limit);
    if ($block['background_opacity'] > 0) {
        $pdf->set_opacity($block['background_opacity']);
        $pdf->filled_rectangle($left, $top, $width, 2 * $pad + count($rows) * $lineHeight, tvPdfColor($block['background']));
        $pdf->set_opacity(1);
    }
    $pdf->clipping_rectangle($left, $top, $width, (TV_CANVAS_HEIGHT - $block['y']) * $scale);
    $color = tvPdfColor($block['color']);
    foreach ($rows as $line => $row) {
        if ($row === '') {
            continue;
        }
        $free = max(0, $available - $pdf->get_text_width($row, $font, $size));
        $lineX = $left + $pad + match ($block['align']) {
            'center' => $free / 2, 'right' => $free, default => 0,
        };
        $lineY = $top + $pad + $line * $lineHeight + ($lineHeight - $pdf->get_font_height($font, $size)) / 2;
        if ($family === 'oswald' && $italic) {
            $pdf->save();
            $pdf->skew(11, 0, $lineX, $lineY + $size);
        }
        $pdf->text($lineX, $lineY, $row, $font, $size, $color);
        if ($family === 'oswald' && $italic) {
            $pdf->restore();
        }
    }
    $pdf->clipping_end();
}

function tvPdfImage(PDO $pdo, int $assetId, string $temp): array
{
    $asset = tvAsset($pdo, $assetId, true);
    $source = $asset ? privateStorageResolve($asset['storage_key']) : null;
    if ($source === null) {
        throw new InvalidArgumentException('Některý obrázek chybí. Nahrajte jej znovu.');
    }
    $width = (int)$asset['width_px'];
    $height = (int)$asset['height_px'];
    $ratio = min(1, 2000 / max($width, $height));
    $image = imagecreatefromjpeg($source);
    if ($image === false) {
        throw new InvalidArgumentException('Některý obrázek nelze načíst.');
    }
    $image = imagescale($image, max(1, (int)round($width * $ratio)), max(1, (int)round($height * $ratio)));
    $file = "$temp/$assetId.jpg";
    if ($image === false || !imagejpeg($image, $file, 82)) {
        throw new RuntimeException('Nepodařilo se připravit obrázek pro tisk.');
    }
    return [$file, imagesx($image), imagesy($image)];
}

function tvPdfDrawPanel(
    CPDF $pdf,
    FontMetrics $fonts,
    array $slide,
    ?array $image,
    string $caption,
    float $x,
    float $y,
    float $width,
    float $height
): void {
    $margin = 19.0;
    $scale = min(($width - $margin * 2) / TV_CANVAS_WIDTH, ($height - $margin * 2 - 25) / TV_CANVAS_HEIGHT);
    $stageW = TV_CANVAS_WIDTH * $scale;
    $stageH = TV_CANVAS_HEIGHT * $scale;
    $x += ($width - $stageW) / 2;
    $y += ($height - $stageH - 20) / 2;
    $pdf->clipping_rectangle($x, $y, $stageW, $stageH);
    $pdf->filled_rectangle($x, $y, $stageW, $stageH, tvPdfColor($slide['background']));
    if ($image !== null) {
        [$file, $w, $h] = $image;
        $ratio = $slide['fit'] === 'cover' ? max($stageW / $w, $stageH / $h) : min($stageW / $w, $stageH / $h);
        $w *= $ratio;
        $h *= $ratio;
        $pdf->image($file, $x + ($stageW - $w) / 2, $y + ($stageH - $h) / 2, $w, $h);
    }
    foreach ($slide['blocks'] as $block) {
        tvPdfTextBlock($pdf, $fonts, $block, $x, $y, $scale);
    }
    $pdf->clipping_end();
    $labelFont = $fonts->getFont('DejaVu Sans', 'normal');
    foreach (tvPdfLines($pdf, $caption, $labelFont, 9.0, $stageW, 2) as $line => $label) {
        $pdf->text($x, $y + $stageH + 6 + $line * 11, $label, $labelFont, 9, [0.27, 0.32, 0.39]);
    }
}

/** Render a complete saved version with ordered panels on landscape A4 sheets. */
function tvBuildProgramPdf(PDO $pdo, int $id, mixed $size = 'a5', mixed $source = 'draft'): string
{
    if (!is_string($size) || !isset(TV_PDF_FORMATS[$size]) || !in_array($source, ['draft', 'published'], true)) {
        throw new InvalidArgumentException('Vyberte platný formát a verzi programu.');
    }
    $query = $pdo->prepare('SELECT p.draft_json,r.document_json FROM tv_programs p LEFT JOIN tv_program_revisions r'
        . ' ON r.id=p.published_revision_id AND r.program_id=p.id WHERE p.id=?');
    $query->execute([$id]);
    $row = $query->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        throw new InvalidArgumentException('Program nebyl nalezen.');
    }
    $json = $row[$source === 'published' ? 'document_json' : 'draft_json'];
    if ($json === null) {
        throw new InvalidArgumentException('Program zatím nemá zveřejněnou verzi.');
    }
    $document = tvDecodeDocument($json);
    if ($document['slides'] === []) {
        throw new InvalidArgumentException('Ve vybrané verzi nejsou žádné snímky.');
    }

    require_once dirname(__DIR__) . '/vendor/autoload.php';
    $temp = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'kis-tv-pdf-' . bin2hex(random_bytes(12));
    if (!mkdir($temp, 0700)) {
        throw new RuntimeException('Nepodařilo se založit pracovní prostor pro tisk.');
    }
    try {
        $options = new Options([
            'isRemoteEnabled' => false, 'isPhpEnabled' => false, 'isJavascriptEnabled' => false,
            'chroot' => [__DIR__ . '/tv_pdf_fonts', $temp],
            'tempDir' => $temp, 'fontDir' => $temp, 'fontCache' => $temp, 'isFontSubsettingEnabled' => true,
        ]);
        $dompdf = new Dompdf($options);
        $pdf = new CPDF('a4', 'landscape', $dompdf);
        $dompdf->setCanvas($pdf);
        $dompdf->getFontMetrics()->setCanvas($pdf);
        $pdf->add_info('Title', $document['name']);
        $columns = TV_PDF_FORMATS[$size]['columns'];
        $rows = TV_PDF_FORMATS[$size]['rows'];
        $width = $pdf->get_width() / $columns;
        $height = $pdf->get_height() / $rows;
        $images = [];

        foreach (array_chunk($document['slides'], $columns * $rows) as $page => $slides) {
            if ($page > 0) {
                $pdf->new_page();
            }
            $guide = [0.6, 0.64, 0.69];
            if ($columns > 1) {
                $pdf->line($width, 15, $width, $pdf->get_height() - 15, $guide, 0.45, [3, 3]);
            }
            if ($rows > 1) {
                $pdf->line(15, $height, $pdf->get_width() - 15, $height, $guide, 0.45, [3, 3]);
            }
            foreach ($slides as $slot => $slide) {
                $assetId = $slide['asset_id'];
                $image = $assetId === null ? null : ($images[$assetId] ??= tvPdfImage($pdo, $assetId, $temp));
                $number = $page * $columns * $rows + $slot + 1;
                $caption = $number . '. ' . $slide['title'];
                tvPdfDrawPanel($pdf, $dompdf->getFontMetrics(), $slide, $image, $caption, ($slot % $columns) * $width, intdiv($slot, $columns) * $height, $width, $height);
            }
        }
        return $pdf->output();
    } finally {
        // Dompdf and its canvas retain each other plus open font handles.
        unset($pdf, $dompdf);
        gc_collect_cycles();
        foreach (new FilesystemIterator($temp) as $file) {
            unlink($file->getPathname());
        }
        rmdir($temp);
    }
}
