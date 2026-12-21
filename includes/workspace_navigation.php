<?php

declare(strict_types=1);

require_once __DIR__ . '/staff_workspaces.php';
require_once __DIR__ . '/workspace_areas.php';

/**
 * Group the existing actor-filtered menu. A label never grants access.
 * @return array<string,list<array<string,string>>>
 */
function workspaceMenu(string $position, bool $isLocal): array
{
    $catalog = [];
    foreach (staffPositionMenuGroups($position, $isLocal) as $group) {
        foreach ($group['items'] as $item) {
            $catalog[$item['route']] = $item;
        }
    }
    $extra = [
        'mail_admin.php' => ['Historie e-mailů', 'Ověření účtu, žádosti o heslo a výsledek odeslání', 'envelope'],
        'kalendar_sportovist.php' => ['Kalendář sportovišť', 'Termíny a rezervace', 'calendar'],
        'individualni_lekce_sprava.php' => ['Individuální lekce', 'Termíny a účastníci', 'person'],
    ];
    $labels = workspaceLabels();
    $areas = [];
    foreach (workspaceAreas()[$position] ?? [] as $area => $routes) {
        foreach ($routes as $route) {
            if (!in_array($position, staffRouteAllowedPositions($route), true)) {
                continue;
            }
            if ($route === 'nastaveni_zadavani.php' && isset($_SESSION['trener_id']) && function_exists('canAccess') && !canAccess('nastaveni_zadavani')) {
                continue;
            }
            $item = $catalog[$route] ?? null;
            if ($item === null && isset($extra[$route])) {
                [$label, $description, $icon] = $extra[$route];
                $item = compact('route', 'label', 'description', 'icon');
            }
            if ($item === null) {
                continue;
            }
            $item['alias'] = $item['label'];
            $item['label'] = $labels[$route] ?? $item['label'];
            if ($route === 'provozni_prehled_admin.php' && $position === 'system_admin') {
                $item['label'] = 'Provozní přehled';
            }
            $areas[$area][] = $item;
        }
    }
    if ($isLocal && isset($catalog['testovaci_scenare.php'])) {
        $areas['Kontrola provozu'][] = $catalog['testovaci_scenare.php'];
    }
    return $areas;
}

function workspaceParentRoute(string $route): string
{
    return match ($route) {
        'eshop_produkt_novy_admin.php', 'eshop_varianta_admin.php', 'eshop_produkt_stahnout_admin.php' => 'eshop_produkt_admin.php',
        'sportovec_karta.php', 'sportovci_hromadne.php', 'athlete_sensitive_admin.php' => 'sprava_sportovcu.php',
        'planovany_trenink_form.php', 'training_rsvps_admin.php', 'coach_attendance.php' => 'planovac.php',
        'club_program_year_offer_admin.php' => 'club_program_offers_admin.php',
        'kis_roster_settings_admin.php', 'kis_rosters_admin.php' => 'kis_roster_hierarchy_admin.php',
        'auth_mail_admin.php' => 'mail_admin.php',
        'individualni_lekce_form.php' => 'individualni_lekce_sprava.php',
        'rezervovat_sportoviste.php' => 'kalendar_sportovist.php',
        'jizdy/seznam.php','jizdy/formular.php','servis/seznam.php','servis/formular.php','vozidla/formular.php' => 'vozidla/seznam.php',
        'uctenky/formular.php' => 'uctenky/seznam.php',
        'udalosti/formular.php' => 'udalosti/seznam.php',
        default => $route,
    };
}

/** @return array<string,string> */
function workspaceSearchTerms(): array
{
    return [
        'mail_admin.php' => 'Veškerá pošta zapomenuté heslo nepřišel odeslané e-maily emaily obnova hesla ověření a obnova',
        'sprava_sportovcu.php' => 'přidat osobu nový člen sportovec dítě kontakty',
        'eshop_identity_admin.php' => 'rodič rodina zastupování propojit schválit účet přihláška',
        'kis_roster_hierarchy_admin.php' => 'Správa struktur soupisek zařadit založit soupiska',
        'sprava_pracovnich_pozic.php' => 'pracovníci práva trenér přístup pracovní účty deaktivovat',
        'shop_returns_admin.php' => 'vratka zboží reklamace',
        'member_payer_receipts_admin.php' => 'platba sourozenců děti',
    ];
}

/** The fulfillment desk only needs the issuing status, never the invoice or its contents. */
function workspaceOrderDocumentStatus(PDO $pdo, int $order): string
{
    if (!staffActivePositionIs('order_operator') || $order < 1) {
        return '';
    }
    try {
        $query = $pdo->prepare("SELECT status FROM accounting_documents WHERE source_type='order' AND source_id=? ORDER BY id DESC LIMIT 1");
        $query->execute([$order]);
        return match ($query->fetchColumn()) {
            'issued' => 'Doklad byl vystaven.',
            'draft' => 'Doklad je rozpracovaný.',
            'failed' => 'Vystavení dokladu selhalo.',
            'void' => 'Doklad byl zrušen.',
            default => 'Vystavení dokladu není doloženo.',
        };
    } catch (PDOException $e) {
        return 'Stav dokladu se nepodařilo ověřit.';
    }
}
