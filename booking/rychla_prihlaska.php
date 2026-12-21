<?php
declare(strict_types=1);

require_once dirname(__DIR__).'/includes/session_security.php';
app_session_start();
header('Cache-Control: no-store, max-age=0');
header('Pragma: no-cache');
header('Referrer-Policy: no-referrer');
require_once dirname(__DIR__).'/db.php';
if (!isset($pdo) || !$pdo instanceof PDO) {
    throw new RuntimeException('Databázové připojení není dostupné.');
}
require_once dirname(__DIR__).'/csrf_helper.php';
require_once dirname(__DIR__).'/includes/shop_storefront.php';
require_once dirname(__DIR__).'/includes/shop_public_navigation.php';
require_once dirname(__DIR__).'/includes/shop_program_quick_checkout.php';
require_once dirname(__DIR__).'/includes/shop_program_quick_terms.php';
require_once dirname(__DIR__).'/includes/shop_bank_settings.php';
require_once dirname(__DIR__).'/includes/auth_rate_limit.php';

function quickProgramH(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
    ;
}
function quickProgramMoney(int $minor, string $currency): string
{
    return number_format($minor / 100, 2, ',', ' ').' '.quickProgramH($currency === 'CZK' ? 'Kč' : $currency);
}

$productId = (int)($_POST['product_id'] ?? $_GET['product_id'] ?? 0);
$variantId = (int)($_POST['variant_id'] ?? $_GET['variant_id'] ?? 0);
$product = shopStorefrontProductDetail($pdo, $productId);
$variant = null;
$offer = false;
if ($product !== null && shopProductRequiresAthlete($pdo, $productId)) {
    foreach ($product['variants'] as $candidate) {
        if ((int)$candidate['variant_id'] === $variantId) {
            $state = clubProgramVariantSaleState($pdo, $variantId);
            if ($state['saleable']) {
                $variant = $candidate;
                $offer = $state['offer'];
            }break;
        }
    }
}
if ($product === null || $variant === null || !is_array($offer)) {
    http_response_code(404);
    exit('Kroužek není dostupný pro rychlou přihlášku.');
}
if (isset($_SESSION['verejny_uzivatel_id'])) {
    header('Location: produkt.php?id='.$productId.'&variant_id='.$variantId.'#varianta-'
.$variantId, true, 303);
    exit;
}
$terms = athleteRegistrationCurrentTerms($pdo);
$programTerms = clubProgramTermsEffective(
    $pdo,
    (int)$offer['program_id'],
    (int)$offer['id']
);
if (!athleteRegistrationTermsReady($terms)) {
    http_response_code(409);
    exit('Přihlášku nelze dokončit, dokud klub neschválí konečné informace k registraci sportovce a rodnému číslu.'
    );
}
if (!clubProgramTermsComplete($programTerms)) {
    http_response_code(409);
    exit('Kroužek nemá schválené podmínky.');
}
$keyName = 'shop_quick_program_'.$variantId;
if (!isset($_SESSION[$keyName]) || !is_array($_SESSION[$keyName])) {
    $_SESSION[$keyName] = ['idempotency_key' => bin2hex(random_bytes(16)),'access_token' => bin2hex(random_bytes(
        32
    ))];
}
$weeklySlots = [];
if (clubProgramRuntimeTableExists($pdo, 'club_program_schedule_slots') && clubProgramRuntimeTableExists($pdo, 'club_program_presentations')) {
    $weekly = $pdo->prepare('SELECT ss.weekday,ss.starts_at,ss.ends_at,pr.location_name FROM club_program_schedule_slots ss JOIN club_program_presentations pr ON' .
' pr.program_id=ss.program_id AND pr.listing_status=\'published\' WHERE ss.program_id=? AND (valid_from IS NULL OR valid_from<=?) AND (valid_to IS NULL OR valid_to>=?)' .
' ORDER BY weekday,starts_at');
    $on = date('Y-m-d');
    $weekly->execute([(int)$offer['program_id'],$on,$on]);
    $weeklySlots = $weekly->fetchAll(PDO::FETCH_ASSOC);
}
$errors = [];
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_verify((string)($_POST['csrf_token'] ?? ''))) {
        $errors[] = 'Formulář vypršel. Obnovte stránku a zkuste to znovu.';
    } else {
        try {
            if (isset($_POST['expected_unit_minor']) && (int)$_POST['expected_unit_minor'] !== (int)$variant['amount_minor']) {
                throw new ShopCheckoutException('Cena se změnila. Zkontrolujte novou částku a znovu potvrďte přihlášku.');
            }
            if ((string)($_POST['requested_role'] ?? 'guardian') === 'self') {
                $_POST['jmeno'] = (string)($_POST['parent_first_name'] ?? '');
                $_POST['prijmeni'] = (string)($_POST['parent_last_name'] ?? '');
            }
            if ((string)($_POST['registration_acknowledged'] ?? '') !== '1') {
                throw new InvalidArgumentException(
                    'Potvrďte přečtení informací a podmínek kroužku.'
                );
            }
            $email = strtolower(trim((string)($_POST['email'] ?? '')));
            if (!auth_rate_limit_reserve_attempt($pdo, 'quick_program_checkout', $email, auth_rate_limit_request_ip())) {
                throw new ShopCheckoutException(
                    'Příliš mnoho pokusů. Zkuste přihlášku dokončit později.'
                );
            }
            // One visible acknowledgment, separate purpose/version records in the order and registration request.
            $checkoutInput = $_POST;
            $checkoutInput['member_data_notice'] = '1';
            $checkoutInput['birth_number_legal_notice'] = '1';
            $checkoutInput['program_terms_accepted'] = '1';
            $keys = $_SESSION[$keyName];
            $order = shopProgramQuickCheckoutPlace($pdo, $variantId, $checkoutInput, is_array(
                $_POST['term_version'] ?? null
            ) ? $_POST['term_version'] : [], (string)$keys['idempotency_key'], (string)$keys['access_token'], shopBankSettingsEffective($pdo));
            unset($_SESSION[$keyName]);
            header('Location: objednavka.php?code='.rawurlencode(
                (string)$order['public_code']
            ).'&access='.rawurlencode((string)
    $keys['access_token']), true, 303);
            exit;
        } catch (InvalidArgumentException|ShopCheckoutException|ShopProgramQuickCheckoutException|AthleteRegistrationException
    |PersonSensitiveException $exception) {
        $errors[] = $exception->getMessage();
    } catch (Throwable $exception) {
        error_log('booking/rychla_prihlaska.php: '.get_class($exception));
        $errors[] = 'Přihlášku se nepodařilo bezpečně uložit. Zkuste to znovu.';
    }
    }
}
if ($errors !== []) {
    $terms = athleteRegistrationCurrentTerms($pdo);
    $programTerms = clubProgramTermsEffective(
        $pdo,
        (int)$offer['program_id'],
        (int)$offer['id']
    );
    $_POST = shopProgramQuickRetainedInput($_POST, $terms, $programTerms);
}
$value = static fn (string$key, string$default = ''): string => quickProgramH(
    $_POST[$key] ?? $default
);
require_once dirname(__DIR__).'/includes/journey_counts.php';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET') {
    journeyCounts('club_form');
} elseif (!empty($errors)) {
    journeyCounts('invalid_club');
}
?>
<!doctype html>
<html lang="cs">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="referrer" content="no-referrer">
<title>Rychlá přihláška – <?=
quickProgramH($product['public_name'])
?>
</title>
<?php
appUiAssets();
?>
<link rel="stylesheet" href="../assets/journeys.css?v=2"></head>
<body class="bg-light"><?php
publicShellNav('shop');
shopPublicNavigation($pdo, $product['categories'][0] ?? null);
?>
<main class="container py-4" style="max-width:980px">
<a class="btn btn-sm btn-outline-secondary mb-3" href="produkt.php?id=<?=$productId?>&amp;variant_id=<?=$variantId?>#varianta-<?=$variantId?>">← Zpět na vybraný termín</a>
<a id="club-return" class="btn btn-link mb-3" href="cyklisticke_krouzky.php#nabidka">Změnit skupinu</a>
<div class="row g-4">
<aside class="col-lg-4">
<div class="card border-0 shadow-sm sticky-lg-top" style="top:1rem">
<div class="card-body">
<div class="small text-uppercase text-primary fw-semibold">Rychlá přihláška a nákup</div>
<h1 class="h4 mt-1"><?=
quickProgramH($product['public_name'])
?>
</h1>
<div><?=
quickProgramH($offer['name'])
?>
</div>
<div class="small text-muted"><?=
quickProgramH(date('j. n. Y', (int)strtotime($offer['starts_on'])).' – '.date('j. n. Y', (int)strtotime($offer['ends_on'])))
?>
</div>
<div class="h5 text-primary mt-3"><?=
quickProgramMoney((int)$variant['amount_minor'], (string)$variant['currency'])
?>
</div>
<?php foreach ($weeklySlots as $slot): ?>
<div class="small fw-semibold"><?= quickProgramH((['','Po','Út','St','Čt','Pá','So','Ne'][(int)$slot['weekday']] ?? '').' '.substr($slot['starts_at'], 0,
 5).'–'.substr($slot['ends_at'], 0, 5).' '.$slot['location_name']) ?></div>
<?php endforeach; ?>
<p class="small mb-1"><?=quickProgramH($product['public_summary'] ?? '')?></p>
<?php if ($offer['starts_on'] < date('Y-m-d')):?><p class="small">Období už začalo. Platí uvedená cena za období. První lekci po přijetí ověřte v části Moje kroužky.</p><?php endif;?>
<div class="small"><?php
if ($offer['capacity'] !== null):
    ?>Volná místa: <strong><?=
    (int)$offer['available_count']
    ?>
</strong> z
    <?=
    (int)$offer['capacity']
    ?>
<?php else:
        ?>Kapacita není omezena.<?php
    endif;
?>
</div>
<hr>
<p class="small text-muted mb-2">Máte účet? Přihlášení předvyplní evidované osoby a vrátí vás k tomuto termínu.</p>
<a class="btn btn-outline-primary btn-sm w-100" href="prihlaseni.php?redirect=<?=
rawurlencode('produkt.php?id='.$productId
    .'&variant_id='.$variantId.'#varianta-'.$variantId)
?>">Už mám účet · přihlásit se</a>
<a class="btn btn-link w-100" href="#prihlaska">Přihlašuji poprvé</a>
</div>
</div>
</aside>
<section class="col-lg-8"><?php
foreach ($errors as $error):
    ?>
<div class="alert alert-danger"><?=
    quickProgramH($error)
    ?>
</div>
    <?php
endforeach;
?>
<form method="post" id="prihlaska" class="card border-0 shadow-sm" autocomplete="on">
<div class="card-body p-4"><?=
csrf_field()
?>
<input type="hidden" name="expected_unit_minor" value="<?=(int)$variant['amount_minor']?>">
<input type="hidden" name="product_id" value="<?=
$productId
?>">
<input type="hidden" name="variant_id" value="<?=
$variantId
?>">
<input type="hidden" name="photo_public" value="0">
<input type="hidden" name="photo_internal" value="0"><?php
foreach ($terms as $purpose => $term):
    ?>
<input type="hidden" name="term_version[<?=
    quickProgramH($purpose)
    ?>]"
 value="<?=
    quickProgramH($term['version'])
    ?>"><?php
endforeach;
?>
<?php
foreach ($programTerms as $purpose => $term):
    ?>
<input type="hidden" name="program_term_version[<?=
    quickProgramH($purpose)
    ?>]"
 value="<?=
    quickProgramH($term['terms_version'])
    ?>"><?php
endforeach;
?>
<p id="step-title" tabindex="-1" class="fw-semibold text-primary" hidden></p>
<div data-step><p class="small">Hvězdička označuje povinná pole.</p><fieldset class="mb-4">
<legend class="h5">Koho přihlašujete?</legend>
<div class="d-flex flex-column flex-sm-row gap-2">
<label class="form-check border rounded p-3 flex-fill">
<input class="form-check-input" type="radio" name="requested_role" value="guardian" <?=
$value(
    'requested_role',
    'guardian'
) === 'guardian' ? 'checked' : ''
?> required> <span class="form-check-label">
<strong>Dítě</strong>
<br>
<span class="small text-muted">Vyplním kontakt rodiče a údaje dítěte.</span>
</span>
</label>
<label class="form-check border rounded p-3 flex-fill">
<input class="form-check-input" type="radio" name="requested_role" value="self" <?=
$value('requested_role') === 'self' ?
'checked' : ''
?> required> <span class="form-check-label">
<strong>Sebe jako dospělého</strong>
<br>
<span class="small text-muted">Jméno stačí zadat pouze jednou.</span>
</span>
</label>
</div>
</fieldset>
<h2 class="h5" id="quick-contact-title">Kontakt rodiče</h2>
<div class="row g-3">
<div class="col-sm-6">
<label class="form-label">Jméno</label>
<input class="form-control" name="parent_first_name" maxlength="100" value="<?=
$value('parent_first_name')
?>" autocomplete="given-name" required>
</div>
<div class="col-sm-6">
<label class="form-label">Příjmení</label>
<input class="form-control" name="parent_last_name" maxlength="100" value="<?=
$value('parent_last_name')
?>" autocomplete="family-name" required>
</div>
<div class="col-sm-7">
<label class="form-label">E-mail</label>
<input class="form-control" type="email" name="email" maxlength="254" value="<?=
$value('email')
?>" autocomplete="email" required>
</div>
<div class="col-sm-5">
<label class="form-label">Telefon</label>
<input class="form-control" type="tel" name="contact_phone" maxlength="50" value="<?=
$value('contact_phone')
?>" autocomplete="tel" required>
</div>
</div>
</div><div data-step>
<hr class="my-4">
<h2 class="h5" id="quick-athlete-title">Údaje dítěte</h2>
<div class="row g-3">
<div class="row g-3 m-0 p-0" id="quick-athlete-name-fields">
<div class="col-sm-6">
<label class="form-label">Jméno dítěte</label>
<input class="form-control" name="jmeno" maxlength="100" value="<?=
$value('jmeno')
?>" required>
</div>
<div class="col-sm-6">
<label class="form-label">Příjmení dítěte</label>
<input class="form-control" name="prijmeni" maxlength="100" value="<?=
$value('prijmeni')
?>" required>
</div>
</div>
<div class="col-sm-6">
<label class="form-label">Datum narození</label>
<input class="form-control" id="quick-birth-date" type="date" name="narozeni" min="1900-01-01" max="<?=
date('Y-m-d')
?>" value="
    <?=
$value('narozeni')
?>" required>
</div>
<div class="col-sm-6">
<label class="form-label">Státní občanství</label>
<input class="form-control text-uppercase" name="citizenship_country_code" maxlength="2" pattern="[A-Za-z]{2}" value="<?=

    $value('citizenship_country_code', 'CZ')
?>" required>
</div>
<div class="col-12">
<div id="quick-age-warning" class="alert alert-warning py-2 mb-0 d-none">
<i class="bi bi-exclamation-triangle-fill me-1">
</i>
<span>
</span>
<strong> Přihlášení je přesto možné.</strong>
</div>
</div>
<div class="col-sm-7">
<label class="form-label">Ulice</label>
<input class="form-control" name="address_street" maxlength="200" value="<?=
$value('address_street')
?>" autocomplete="address-line1" required>
</div>
<div class="col-sm-3">
<label class="form-label">Číslo popisné</label>
<input class="form-control" name="address_house_number" maxlength="20" value="<?=
$value('address_house_number')
?>" required>
</div>
<div class="col-sm-2">
<label class="form-label">Orientační</label>
<input class="form-control" name="address_orientation_number" maxlength="20" value="<?=
$value(
    'address_orientation_number'
)
?>">
</div>
<div class="col-sm-8">
<label class="form-label">Obec</label>
<input class="form-control" name="address_city" maxlength="100" value="<?=
$value('address_city')
?>" autocomplete="address-level2" required>
</div>
<div class="col-sm-4">
<label class="form-label">PSČ</label>
<input class="form-control" name="address_postcode" maxlength="10" value="<?=
$value('address_postcode')
?>" autocomplete="postal-code" required>
</div>
<div class="col-sm-6">
<label class="form-label">Bylo přiděleno české rodné číslo?</label>
<select class="form-select" name="has_czech_birth_number" required>
<option value="1" <?=
$value('has_czech_birth_number', '1') === '1' ? 'selected' : ''
?>>Ano</option>
<option value="0" <?=
$value('has_czech_birth_number') === '0' ? 'selected' : ''
?>>Ne, české RČ nebylo přiděleno</option>
</select>
</div>
<div class="col-sm-6">
<label class="form-label">České rodné číslo</label>
<p class="small">Slouží pro evidenci člena. Předání svazu je dobrovolné. Podrobnosti najdete v informacích před potvrzením.</p>
<input class="form-control" name="birth_number" maxlength="11" inputmode="numeric" autocomplete="new-password">
<div class="form-text">Po chybě se z bezpečnostních důvodů znovu nevyplní.</div>
</div>
</div>
<div id="copy-address" hidden><label><input type="checkbox" class="form-check-input"> Fakturační adresa je stejná jako adresa účastníka</label></div>
<?php
require_once dirname(__DIR__).'/includes/shop_document_automation.php';
shopDocumentBillingFields($pdo, $_POST);
?>
</div><div data-step>
<h2 class="h5">Kontrola a platba</h2>
<p id="review-person" class="text-break"></p>
<p class="fw-semibold"><?=quickProgramH($product['public_name'].' · '.$offer['name'])?> · <?=quickProgramMoney((int)$variant['amount_minor'], (string)$variant['currency'])?></p>
<div class="border rounded p-3 small mb-3">
<details><summary>Verze informace</summary><?=quickProgramH($terms['member_data_notice']['version'])?></details><strong><?=
quickProgramH($terms['member_data_notice']['title'])
?>
</strong>
<p class="mb-0"><?=
quickProgramH($terms['member_data_notice']['text'])
?>
</p>
</div>
<div class="border rounded p-3 small mb-3">
<details><summary>Verze informace</summary><?=quickProgramH($terms['birth_number_legal_notice']['version'])?></details><strong><?=
quickProgramH($terms['birth_number_legal_notice']['title'])
?>
</strong>
<p class="mb-0"><?=
quickProgramH($terms['birth_number_legal_notice']['text'])
?>
</p>
</div>
<div class="border border-primary rounded p-3 small">
<details open>
<summary class="fw-semibold">Storno podmínky</summary>
<p class="mt-2 mb-3"><?=
nl2br(quickProgramH($programTerms['program_cancellation']['consent_text_plain']))
?>
</p>
</details>
<details>
<summary class="fw-semibold">Souhlas s účastí</summary>
<p class="mt-2 mb-3"><?=
nl2br(quickProgramH($programTerms['program_consent']['consent_text_plain']))
?>
</p>
</details>
<label class="form-check">
<input class="form-check-input" type="checkbox" name="registration_acknowledged" value="1" <?=
$value(
    'registration_acknowledged'
) === '1' ? 'checked' : ''
?> required> <span class="form-check-label">Potvrzuji, že jsem četl/a obě informace a storno podmínky, a souhlasím s přihlášením do kroužku.</span>
</label>
</div>
<?php
if (isset($terms['csc_birth_number_sharing'])):
    ?>
<div class="border rounded p-3 small mt-3">
<strong><?=
    quickProgramH($terms['csc_birth_number_sharing']['title'])
    ?> ·
<?=
    quickProgramH($terms['csc_birth_number_sharing'
    ]['version'])
    ?>
</strong>
<p><?=
    quickProgramH($terms['csc_birth_number_sharing']['text'])
    ?>
</p>
<label class="form-check">
<input class="form-check-input" type="checkbox" name="csc_birth_number_sharing" value="1" <?=
    $value(
        'csc_birth_number_sharing'
    ) === '1' ? 'checked' : ''
    ?>> <span class="form-check-label">Samostatně souhlasím s předáním rodného čísla Českému svazu cyklistiky. Není to podmínkou přihlášení.</span>
</label>
</div><?php
endif;
?>
<?php
clubConsentFields($pdo, $_POST);
?>
<button class="btn btn-primary btn-lg w-100 mt-4">Objednat a zobrazit platbu</button>
<p class="small text-muted text-center mt-2 mb-0">Místo rezervujeme hned. E-mail a sportovce zkontrolujeme následně; platbu tím nezdržujeme.</p>
</div>
</div><div id="steps-nav" class="d-flex justify-content-between gap-2 mt-3">
<button type="button" class="btn btn-outline-secondary" hidden>Zpět</button>
<button type="button" class="btn btn-primary" hidden>Pokračovat</button></div>
</form>
</section>
</div>
</main><?php
publicShellFooter();
?>
<script nonce="<?=
htmlspecialchars(app_csp_nonce(), ENT_QUOTES, 'UTF-8')
?>">(()=>{const input=document.getElementById('quick-birth-date');
const box=document.getElementById('quick-age-warning');
const text=box?.querySelector('span');
const from=
    <?=
json_encode(
    $offer['birth_year_from'] !== null ? (int)$offer['birth_year_from'] : null
)
?>;
const to=<?=
json_encode(
    $offer['birth_year_to'] !== null ? (int)$offer['birth_year_to'] : null
)
?>;
const update=()=>{if(!input||!box||!text||!input.value||(!from&&!to)){box?.classList.add('d-none');
return;
}const year=Number(input.value.slice(0,4));
const
mismatch=(from!==null&&year<from)||(to!==null&&year>to);
box.classList.toggle('d-none',!mismatch);
text.textContent=mismatch?`Ročník
${year} je mimo doporučené rozpětí${from!==null&&to!==null?` ${from}–${to}`:''}.`:'';
};
input?.addEventListener('change',update);
update();
})();

(()=>{const form=document.querySelector('form[autocomplete="on"]');
const roles=Array.from(document.querySelectorAll('input[name="requested_role"]'));
const
contactTitle=document.getElementById('quick-contact-title');
const athleteTitle=document.getElementById('quick-athlete-title');
const
nameFields=document.getElementById('quick-athlete-name-fields');
const contactFirst=form?.querySelector('[name="parent_first_name"]');
const
contactLast=form?.querySelector('[name="parent_last_name"]');
const athleteFirst=form?.querySelector('[name="jmeno"]');
const
athleteLast=form?.querySelector('[name="prijmeni"]');
const syncNames=()=>{athleteFirst.value=contactFirst.value;
athleteLast.value=contactLast.value;
};
const
update=()=>{const self=roles.some(role=>role.checked&&role.value==='self');
contactTitle.textContent=self?'Vaše kontaktní údaje':'Kontakt rodiče';
athleteTitle.textContent=self?'Vaše osobní údaje':'Údaje dítěte';
nameFields.classList.toggle('d-none',self);
if(self)syncNames();
};
roles.forEach(role=>role.addEventListener('change',update));
contactFirst?.addEventListener('input',()=>{if(roles.some(role=>role.checked&&role.value==='self'))syncNames();
});
contactLast?.addEventListener('input',()=>{if(roles.some(role=>role.checked&&role.value==='self'))syncNames();
});
form?.addEventListener('submit',()=>{if(roles.some(role=>role.checked&&role.value==='self'))syncNames();
});
update();
})();
</script>
<script nonce="<?=quickProgramH(app_csp_nonce())?>" defer src="../assets/journey-steps.js?v=1"></script>
</body>
</html>
