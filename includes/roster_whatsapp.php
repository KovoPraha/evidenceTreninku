<?php

declare(strict_types=1);

require_once __DIR__ . '/roster_hierarchy.php';
require_once __DIR__ . '/family_portal.php';
require_once __DIR__ . '/child_access.php';

const ROSTER_WHATSAPP_KINDS = ['team' => 'Tým', 'camp' => 'Soustředění', 'event' => 'Akce'];
const ROSTER_WHATSAPP_STATES = ['draft' => 'Koncept', 'published' => 'Zveřejněná', 'archived' => 'Archivovaná'];

function rosterWhatsappToday(): string
{
    return (new DateTimeImmutable('today', new DateTimeZone('Europe/Prague')))->format('Y-m-d');
}

function rosterWhatsappInvite(string $url): string
{
    // WhatsApp's share sheet may append tracking parameters. Only the canonical path is stored.
    if (!preg_match('~\Ahttps://chat\.whatsapp\.com/([A-Za-z0-9_-]{10,64})/?(?:\?[^\s#]*)?\z~D', trim($url), $match)) {
        throw new InvalidArgumentException('Vložte odkaz na pozvánku do skupiny z WhatsAppu.');
    }
    return 'https://chat.whatsapp.com/' . $match[1];
}

/** Select confirmed registrations or manually confirmed participants; a cancelled planning row takes precedence. */
function rosterWhatsappEventMembersSql(): string
{
    return "SELECT p.event_id, p.sportovec_id FROM club_event_planned_participants p
        LEFT JOIN club_event_registrations r ON r.id=p.registration_id AND r.event_id=p.event_id AND r.sportovec_id=p.sportovec_id
        WHERE p.status='confirmed' AND (p.registration_id IS NULL OR r.status='confirmed')
        UNION SELECT r.event_id, r.sportovec_id FROM club_event_registrations r WHERE r.status='confirmed'
        AND NOT EXISTS (SELECT 1 FROM club_event_planned_participants p WHERE p.event_id=r.event_id AND p.sportovec_id=r.sportovec_id)";
}

/** One bounded read for the whole family, regardless of the number of cards, children or roster paths. */
function rosterWhatsappCards(PDO $pdo, array $people, string $date, ?int $groupId = null): array
{
    if (!$people || !familyPortalTableExists($pdo, 'roster_whatsapp_groups')) {
        return [];
    }
    $byId = array_column($people, null, 'sportovec_id');
    $keys = array_keys($byId);
    $marks = implode(',', array_fill(0, count($keys), '?'));
    // Reverse the same inclusive hierarchy and membership intervals as kisRosterPersonTargetIds.
    // UNION collapses multiple paths, including cycles, without exposing anyone else's roster.
    $sql = "WITH RECURSIVE memberships(person_id, team_id) AS (
        SELECT m.sportovec_id,m.team_id FROM club_roster_members m WHERE m.sportovec_id IN ($marks)
        AND m.valid_from<=? AND (m.valid_to IS NULL OR m.valid_to>=?) AND m.status<>'cancelled'
        AND (m.status<>'removed' OR m.valid_to IS NOT NULL)
        UNION SELECT m.person_id,e.parent_team_id FROM memberships m JOIN club_team_edges e ON e.child_team_id=m.team_id
        WHERE e.valid_from<=? AND (e.valid_to IS NULL OR e.valid_to>=?)
    ), event_members AS (" . rosterWhatsappEventMembersSql() . "),
    candidates(person_id,group_id) AS (
        SELECT m.person_id,target.group_id FROM memberships m JOIN club_teams t ON t.id=m.team_id AND t.status='active'
        JOIN roster_whatsapp_targets target ON target.team_id=t.id
        UNION SELECT em.sportovec_id,g.id FROM event_members em JOIN roster_whatsapp_groups g ON g.event_id=em.event_id
        WHERE em.sportovec_id IN ($marks) AND NOT EXISTS (SELECT 1 FROM roster_whatsapp_targets t WHERE t.group_id=g.id)
    ) SELECT DISTINCT g.id,g.event_id,g.name,g.purpose,g.kind,g.contact,g.ends_on,g.athletes,g.guardians,m.person_id"
        . ($groupId === null ? '' : ',g.invite_url') . ' FROM candidates m JOIN roster_whatsapp_groups g ON g.id=m.group_id'
        . "
        WHERE g.status='published' AND g.invite_url IS NOT NULL AND (g.starts_on IS NULL OR g.starts_on<=?)
        AND (g.ends_on IS NULL OR g.ends_on>=?)
        AND (g.event_id IS NULL OR EXISTS (SELECT 1 FROM club_events ev JOIN event_members em
        ON em.event_id=ev.id WHERE ev.id=g.event_id AND ev.status NOT IN ('cancelled','archived') AND ev.planning_status<>'cancelled' AND em.sportovec_id=m.person_id))"
        . ($groupId === null ? '' : ' AND g.id=?') . ' ORDER BY g.name,g.id,m.person_id';
    $args = [...$keys, $date, $date, $date, $date, ...$keys, $date, $date];
    if ($groupId !== null) {
        $args[] = $groupId;
    }
    $statement = $pdo->prepare($sql);
    $statement->execute($args);
    $cards = [];
    foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $person = $byId[$row['person_id']];
        $roles = $person['relation_roles'];
        if (!(($row['athletes'] && in_array('self', $roles, true)) || ($row['guardians'] && in_array('guardian', $roles, true)))) {
            continue;
        }
        $id = (int)$row['id'];
        $cards[$id] ??= $row + ['people' => []];
        $cards[$id]['people'][$row['person_id']] = trim($person['jmeno'] . ' ' . $person['prijmeni']);
    }
    return $cards;
}

function rosterWhatsappPeople(PDO $pdo, string $context, int $accountId): array
{
    if ($context === 'family') {
        return familyPortalAuthorizedPeople($pdo, $accountId);
    }
    if ($context === 'athlete') {
        $person = childAccessIdentity($pdo, $accountId);
        return $person ? [$person + ['relation_roles' => ['self']]] : [];
    }
    return [];
}

function rosterWhatsappH(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Optional display data must not prevent registration or access to the rest of the profile. */
function rosterWhatsappDisplayCards(PDO $pdo, array $people): ?array
{
    try {
        return rosterWhatsappCards($pdo, $people, rosterWhatsappToday());
    } catch (PDOException $error) {
        error_log('WhatsApp group lookup failed (' . $error->getCode() . ')');
        return null;
    }
}

function rosterWhatsappByEvent(array $cards): array
{
    $byEvent = [];
    foreach ($cards as $card) {
        if ($card['event_id'] !== null) {
            $byEvent[(int)$card['event_id']][] = $card;
        }
    }
    return $byEvent;
}

/** Public pages remain public. Only a signed-in viewer can receive a personal event link. */
function rosterWhatsappSessionEvents(PDO $pdo): array
{
    $context = isset($_SESSION['sportovec_pristup_id']) ? 'athlete' : 'family';
    $account = (int)($_SESSION[$context === 'athlete' ? 'sportovec_pristup_id' : 'verejny_uzivatel_id'] ?? 0);
    if (!$account) {
        return [$context, []];
    }
    header('Cache-Control: private, no-store');
    try {
        $people = rosterWhatsappPeople($pdo, $context, $account);
        return [$context, rosterWhatsappByEvent(rosterWhatsappCards($pdo, $people, rosterWhatsappToday()))];
    } catch (PDOException $error) {
        error_log('WhatsApp event lookup failed (' . $error->getCode() . ')');
        return [$context, []];
    }
}

function rosterWhatsappQr(string $path, string $groupName): string
{
    return '<details class="mt-2"><summary>Zobrazit QR kód</summary>'
        . '<img class="img-fluid" loading="lazy" width="240" height="240" src="' . rosterWhatsappH($path . '&qr=1')
        . '" alt="QR kód pozvánky do skupiny ' . rosterWhatsappH($groupName) . '"></details>';
}

function rosterWhatsappEventLinks(array $byEvent, int $eventId, string $context, ?int $personId = null): string
{
    $links = [];
    foreach ($byEvent[$eventId] ?? [] as $card) {
        if ($personId !== null && !isset($card['people'][$personId])) {
            continue;
        }
        $path = 'whatsapp_pozvanka.php?' . http_build_query(['context' => $context, 'id' => $card['id']]);
        $links[] = '<div><a class="btn btn-outline-success btn-sm" rel="noreferrer" href="' . rosterWhatsappH($path)
            . '">WhatsApp · ' . rosterWhatsappH($card['name']) . '</a>' . rosterWhatsappQr($path, $card['name']) . '</div>';
    }
    return $links ? '<div class="d-flex flex-wrap gap-2 my-2">' . implode(' ', $links) . '</div>' : '';
}

function rosterWhatsappProfile(?array $cards, string $context, array $people): void
{
    if ($cards === null) {
        echo '<p class="alert alert-warning">Skupiny WhatsApp se teď nepodařilo načíst.</p>';
        return;
    }
    $selected = filter_input(INPUT_GET, 'wa_person', FILTER_VALIDATE_INT);
    if ($selected && $context === 'family') {
        $cards = array_filter($cards, static fn (array $card): bool => isset($card['people'][$selected]));
        foreach ($cards as $key => $card) {
            $cards[$key]['people'] = [$selected => $card['people'][$selected]];
        }
    }
    ?>
    <section class="card card-body mb-4" id="whatsapp">
        <h2 class="h5">Moje skupiny WhatsApp</h2>
        <?php if ($context === 'family' && count($people) > 1): ?>
            <nav aria-label="Skupiny podle osoby" class="mb-2"><a href="?wa_person=0#whatsapp">Celá rodina</a>
                <?php foreach ($people as $p): ?>
                    · <a href="?wa_person=<?= (int)$p['sportovec_id'] ?>#whatsapp"><?= rosterWhatsappH($p['jmeno'] . ' ' . $p['prijmeni']) ?></a>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>
        <?php if (!$cards): ?>
            <p class="mb-0">Momentálně pro vás není zveřejněna žádná skupina.</p>
        <?php else: ?>
            <p class="small text-muted">Připojení je dobrovolné. Pozvánka se otevře ve WhatsAppu.</p>
            <?php foreach ($cards as $card):
                $path = 'whatsapp_pozvanka.php?' . http_build_query(['context' => $context, 'id' => $card['id']]);
                ?>
                <article class="border-top py-2">
                    <h3 class="h6"><?= rosterWhatsappH($card['name']) ?></h3>
                    <p class="mb-1"><?= rosterWhatsappH($card['purpose']) ?></p>
                    <p class="small"><?= rosterWhatsappH(ROSTER_WHATSAPP_KINDS[$card['kind']]) ?> · <?= rosterWhatsappH(implode(', ', $card['people'])) ?>
                    <?php if ($card['ends_on']): ?> · Do <?= rosterWhatsappH((new DateTimeImmutable($card['ends_on']))->format('j. n. Y')) ?><?php endif; ?>
                    · Kontakt: <?= rosterWhatsappH($card['contact']) ?></p>
                    <a class="btn btn-success btn-sm" href="<?= rosterWhatsappH($path) ?>" rel="noreferrer">Otevřít ve WhatsAppu</a>
                    <?= rosterWhatsappQr($path, $card['name']) ?>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
    <?php
}
