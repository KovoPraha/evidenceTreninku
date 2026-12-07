<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/csrf_helper.php';
require_once __DIR__ . '/includes/shop_welcome_guides_admin.php';

if (!isset($_SESSION['trener_id'])) {
    header('Location: login.php', true, 302);
    exit;
}
staffRequireActivePosition('catalog_manager');
if (!isset($pdo) || !$pdo instanceof PDO) {
    throw new RuntimeException('Databáze není dostupná.');
}
$actor = (int) $_SESSION['trener_id'];
$h = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$error = '';
$id = (int) ($_GET['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify((string) ($_POST['csrf_token'] ?? ''))) {
        http_response_code(403);
        exit('Platnost formuláře vypršela. Otevřete jej znovu.');
    }
    try {
        $id = shopGuideSave($pdo, $actor, $_POST);
        header('Location: eshop_pokyny_admin.php?id=' . $id . '&ulozeno=1', true, 303);
        exit;
    } catch (DomainException|ShopInventoryException $exception) {
        $error = $exception->getMessage();
    } catch (PDOException $exception) {
        error_log('Shop guide write: ' . $exception->getCode());
        $error = 'Změnu se nepodařilo uložit. Zkontrolujte název a přiřazení.';
    }
}
$guide = ['id' => 0,'title' => '','body' => '','published' => 0,'revision' => 0];
$products = [];
$matches = [];
$search = trim((string) ($_GET['q'] ?? ''));
if ($id > 0) {
    $q = $pdo->prepare('SELECT * FROM shop_welcome_guides WHERE id=?');
    $q->execute([$id]);
    $guide = $q->fetch(PDO::FETCH_ASSOC);
    if (!$guide) {
        http_response_code(404);
        exit('Pokyny nebyly nalezeny.');
    }
    $q = $pdo->prepare('SELECT p.id,p.name FROM shop_products p JOIN shop_product_guides g ON g.product_id=p.id WHERE g.guide_id=? ORDER BY p.name,p.id');
    $q->execute([$id]);
    $products = $q->fetchAll(PDO::FETCH_ASSOC);
    if ($search !== '') {
        $q = $pdo->prepare('SELECT p.id,p.name FROM shop_products p WHERE (p.name LIKE ? OR p.id=?)
            AND NOT EXISTS (SELECT 1 FROM shop_product_guides g WHERE g.product_id=p.id AND g.guide_id=?) ORDER BY p.name,p.id LIMIT 30');
        $q->execute(['%' . $search . '%', ctype_digit($search) ? (int) $search : 0, $id]);
        $matches = $q->fetchAll(PDO::FETCH_ASSOC);
    }
} else {
    $examples = [
        'clenstvi' => ['Vítejte v KOVO Praha', 'Děkujeme, že jste se stali členy klubu. Přehled sjednaného období a plateb najdete v části Členství v klubu.'],
        'krouzek' => ['Před prvním tréninkem', 'Před odchodem si na kartě První návštěva zkontrolujte termín, místo srazu a potřebnou výbavu. Na místě vyhledejte trenéra své skupiny.'],
        'produkt' => ['Po nákupu v klubovém e-shopu', 'Děkujeme za nákup. Stav objednávky a zvolený způsob převzetí najdete v detailu objednávky.'],
    ];
    [$guide['title'], $guide['body']] = $examples[$_GET['vzor'] ?? ''] ?? ['',''];
}
$library = $pdo->query('SELECT g.id,g.title,g.published,COUNT(l.product_id) AS products FROM shop_welcome_guides g
    LEFT JOIN shop_product_guides l ON l.guide_id=g.id GROUP BY g.id,g.title,g.published ORDER BY g.title,g.id')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html lang="cs"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pokyny k produktům</title><?php appUiAssets(); ?></head><body>
<?php require __DIR__ . '/hlavicka.php'; ?>
<main class="container py-4">
<h1>Pokyny k produktům</h1>
<p>Rodina dostane zveřejněné pokyny k zaplacenému produktu v e-mailu a najde je na kartě První návštěva. Úpravy na kartě uvidí i dřívější kupující.</p>
<?php if ($error !== ''): ?><div class="alert alert-danger" role="alert"><?= $h($error) ?></div>
<?php elseif (isset($_GET['ulozeno'])): ?><div class="alert alert-success" role="status">Změna byla uložena.</div><?php endif; ?>
<div class="row g-4"><aside class="col-lg-4"><h2 class="h5">Knihovna textů</h2>
<a class="btn btn-primary mb-2" href="eshop_pokyny_admin.php">Nový text</a>
<ul class="list-group"><?php foreach ($library as $entry): ?><li class="list-group-item">
<a href="?id=<?= (int) $entry['id'] ?>"><?= $h($entry['title']) ?></a><br>
<small><?= $entry['published'] ? 'Zveřejněno' : 'Koncept' ?> · Počet produktů <?= (int) $entry['products'] ?></small>
</li><?php endforeach; ?></ul></aside><div class="col-lg-8">
<h2 class="h4"><?= $id ? 'Upravit pokyny' : 'Nové pokyny' ?></h2>
<?php if (!$id): ?><p>Začít ze vzoru · <a href="?vzor=clenstvi">Členství</a> · <a href="?vzor=krouzek">Kroužek</a> · <a href="?vzor=produkt">Nákup zboží</a></p><?php endif; ?>
<form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="save">
<input type="hidden" name="guide_id" value="<?= $id ?>"><input type="hidden" name="revision" value="<?= (int) $guide['revision'] ?>">
<label class="form-label d-block">Nadpis pro člena<input class="form-control" name="title" maxlength="160" required value="<?= $h($guide['title']) ?>"></label>
<label class="form-label d-block">Text pokynů<textarea class="form-control" name="body" rows="7" maxlength="6000" required><?= $h($guide['body']) ?></textarea></label>
<label class="form-check mb-3"><input class="form-check-input" type="checkbox" name="published" value="1" <?= $guide['published'] ? 'checked' : '' ?>> Zveřejnit u přiřazených produktů</label>
<button class="btn btn-primary">Uložit text</button></form>
<?php if ($id): ?>
<h2 class="h4 mt-4">Přiřazené produkty</h2>
<?php if (!$products): ?><p>Tento text zatím nemá přiřazený produkt.</p><?php endif; ?>
<form method="get" class="mb-3"><input type="hidden" name="id" value="<?= $id ?>">
<label>Najít produkt podle názvu nebo čísla<input class="form-control" name="q" value="<?= $h($search) ?>" required></label>
<button class="btn btn-outline-primary">Hledat</button></form>
<?php if ($search !== '' && !$matches): ?><p>Žádný další produkt neodpovídá hledání.</p><?php endif; ?>
<?php foreach (['detach' => $products, 'attach' => $matches] as $action => $list): ?>
<?php foreach ($list as $product): ?><form method="post" class="d-flex align-items-center gap-2 border-top py-2"><?= csrf_field() ?>
<input type="hidden" name="guide_id" value="<?= $id ?>"><input type="hidden" name="revision" value="<?= (int) $guide['revision'] ?>">
<input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>"><input type="hidden" name="action" value="<?= $action ?>">
<span class="me-auto"><?= $h($product['name']) ?> · #<?= (int) $product['id'] ?></span>
<button class="btn btn-sm btn-outline-secondary"><?= $action === 'attach' ? 'Přiřadit' : 'Odebrat přiřazení' ?></button></form>
<?php endforeach; endforeach; endif; ?>
</div></div></main></body></html>
