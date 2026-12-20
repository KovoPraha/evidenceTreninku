<?php

declare(strict_types=1);

require_once __DIR__ . '/training_month.php';

function trainingMonthDayClass(DateTimeInterface $date, DateTimeInterface $now): string
{
    return ($date->format('N') >= 6 ? 'tm-weekend ' : '') . ($date->format('Y-m-d') === $now->format('Y-m-d') ? 'tm-today' : '');
}

function trainingMonthShortDate(DateTimeInterface $date): string
{
    return mb_substr(uiFormatDayName($date), 0, 2) . ' ' . $date->format('j. n.');
}

/** @param array<string,mixed> $event */
function trainingMonthEvent(array $event, string $rsvp, string $suffix): void
{
    $canReply = $event['own'] && $event['upcoming'];
    $class = 'tm-event tm-' . $event['category'] . ($event['cancelled'] ? ' tm-cancelled' : '');
    $details = implode(' · ', array_filter([$event['venue'], $event['coaches']], static fn ($value): bool => $value !== ''));
    $title = $event['name'];
    if ($event['cancelled']) {
        $title = 'Zrušeno · ' . $title;
    }
    $description = implode(' · ', array_filter([$title, $event['time'], $details,
        $canReply ? 'Potvrdit účast' : ($event['own'] ? '' : 'Pouze náhled')]));
    ?>
    <?php if ($canReply): ?>
    <a class="<?= $class ?>" href="<?= uiFormatH($rsvp . $event['id'] . $suffix) ?>" title="<?= uiFormatH($description) ?>">
    <?php else: ?>
    <div class="<?= $class ?>" title="<?= uiFormatH($description) ?>">
    <?php endif; ?>
        <b><?= uiFormatH($event['time']) ?></b>
        <span class="tm-name"><?= uiFormatH($title) ?></span>
        <?php if ($details !== ''): ?><span class="tm-place"><?= uiFormatH($details) ?></span><?php endif; ?>
        <?php if ($canReply): ?><span class="tm-reply">Účast ›</span>
        <?php elseif (!$event['own'] && !$event['cancelled']): ?><small>Pouze náhled</small><?php endif; ?>
    <?= $canReply ? '</a>' : '</div>' ?>
    <?php
}

function trainingMonthMatrix(array $plan, DateTimeImmutable $now, string $rsvp, string $suffix): void
{
    ?>
    <section class="tm-matrix" aria-label="Podle aktivit">
    <p class="tm-compact">Vyberte den pro podrobnosti. Otazník označuje neznámý čas.</p>
    <div class="tm-scroll">
    <table aria-label="Tréninky podle aktivit">
    <thead><tr><th scope="col">Den</th>
    <?php foreach ($plan['columns'] as [$label, $short]): ?>
        <th scope="col"><span class="tm-full"><?= uiFormatH($label) ?></span><abbr class="tm-compact" title="<?= uiFormatH($label) ?>"><?= $short ?></abbr></th>
    <?php endforeach; ?>
    </tr></thead>
    <tbody>
    <?php foreach ($plan['days'] as $key => $day):
        $date = $day['date'];
        $byCategory = [];
        foreach ($day['events'] as $event) {
            $column = $event['category'] . ':' . $event['name'];
            $byCategory[isset($plan['columns'][$column]) ? $column : $event['category']][] = $event;
        }
        ?>
        <tr class="<?= trainingMonthDayClass($date, $now) ?>" data-day="<?= $key ?>">
            <th scope="row">
                <span class="tm-full"><?= trainingMonthShortDate($date) ?></span>
                <button class="tm-compact" type="button" aria-label="Detail dne <?= $date->format('j. n.') ?>">
                    <?= mb_substr(uiFormatDayName($date), 0, 2) ?> <?= $date->format('j.') ?>
                </button>
            </th>
            <?php foreach ($plan['columns'] as $category => $column): ?>
            <td class="<?= str_contains($category, ':') ? 'tm-titled' : '' ?>">
                <?php foreach ($byCategory[$category] ?? [] as $event): ?>
                <span class="tm-compact tm-<?= $event['category'] ?>"><?= $event['cancelled'] ? 'Zruš.' : ($event['start'] ?: '?') ?></span>
                <?php trainingMonthEvent($event, $rsvp, $suffix); ?>
                <?php endforeach; ?>
            </td>
            <?php endforeach; ?>
        </tr>
    <?php endforeach; ?>
    </tbody>
    </table>
    </div>
    </section>
    <?php
}

function trainingMonthAgenda(array $plan, DateTimeImmutable $now, string $rsvp, string $suffix): void
{
    ?>
    <section class="tm-agenda" aria-label="Podle dnů">
        <?php foreach ($plan['days'] as $key => $day):
            $date = $day['date']; ?>
        <section id="den-<?= $key ?>" class="tm-day <?= trainingMonthDayClass($date, $now) ?>">
            <h2><?= uiFormatDayName($date) ?> <?= $date->format('j. n.') ?></h2>
            <div class="tm-events">
                <?php foreach ($day['events'] as $event) {
                    trainingMonthEvent($event, $rsvp, $suffix);
                } ?>
                <?php if (!$day['events']): ?><span class="tm-off">Bez tréninku</span><?php endif; ?>
            </div>
        </section>
        <?php endforeach; ?>
    </section>
    <?php
}

/** Balance by printed rows, never split a date between the left and right tables. */
function trainingMonthPaper(array $days): void
{
    $rows = array_map(static fn (array $day): int => max(1, count($day['events'])), $days);
    $half = array_sum($rows) / 2;
    $split = 0;
    $total = 0;
    foreach ($rows as $height) {
        if ($total + $height / 2 > $half) {
            break;
        }
        $total += $height;
        ++$split;
    }
    ?>
    <div class="tm-print tm-paper">
    <?php foreach ([array_slice($days, 0, $split), array_slice($days, $split)] as $part): ?>
    <table>
        <thead><tr><th>Den</th><th>Čas</th><th>Aktivita</th><th>Sportoviště</th><th>Trenér</th></tr></thead>
        <?php foreach ($part as $day): ?>
        <tbody class="<?= $day['date']->format('N') >= 6 ? 'tm-weekend' : '' ?>">
        <?php foreach (array_values($day['events']) ?: [null] as $i => $event): ?>
            <tr>
            <?php if ($i === 0): ?>
            <th rowspan="<?= max(1, count($day['events'])) ?>"><?= trainingMonthShortDate($day['date']) ?></th>
            <?php endif; ?>
            <?php if ($event === null): ?>
                <td colspan="4">Bez tréninku</td>
            <?php else: ?>
                <td><?= uiFormatH($event['time']) ?></td>
                <td class="tm-<?= $event['category'] ?>"><b><?= $event['cancelled'] ? 'Zrušeno · ' : '' ?><?= uiFormatH($event['name']) ?></b></td>
                <td><?= uiFormatH($event['venue']) ?></td><td><?= uiFormatH($event['coaches']) ?></td>
            <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <?php endforeach; ?>
    </table>
    <?php endforeach; ?>
    </div>
    <?php
}
