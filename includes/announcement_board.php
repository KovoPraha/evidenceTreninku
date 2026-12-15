<?php

declare(strict_types=1);

require_once __DIR__ . '/roster_hierarchy.php';
require_once __DIR__ . '/app_url.php';

final class AnnouncementBoardException extends RuntimeException
{
}

function announcementBoardReady(PDO $pdo): bool
{
    return kisRosterHierarchyHasTable($pdo, 'announcement_board');
}

function announcementBoardEnabled(PDO $pdo): bool
{
    $enabled = defined('KIS_ANNOUNCEMENT_BOARD_ENABLED') ? constant('KIS_ANNOUNCEMENT_BOARD_ENABLED') === true : getenv('KIS_ANNOUNCEMENT_BOARD_ENABLED') === '1';
    return $enabled && announcementBoardReady($pdo);
}

function announcementBoardNow(?DateTimeImmutable $now = null): string
{
    return ($now ?? new DateTimeImmutable('now'))->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
}

function announcementBoardLocalDate(string $utc): string
{
    return (new DateTimeImmutable($utc, new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Europe/Prague'))->format('Y-m-d');
}

function announcementBoardParseLocal(string $input): string
{
    $tz = new DateTimeZone('Europe/Prague');
    $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $input, $tz);
    if (!$date || $date->format('Y-m-d\TH:i') !== $input) {
        throw new AnnouncementBoardException('Neplatný čas zveřejnění.');
    }
    // During the autumn transition the same local minute occurs twice; require an unambiguous time.
    $local = $date->getTimestamp() + $date->getOffset();
    $transitions = $tz->getTransitions($date->getTimestamp() - 86400, $date->getTimestamp() + 86400);
    for ($i = 1;$i < count($transitions);$i++) {
        $before = $transitions[$i - 1]['offset'];
        $after = $transitions[$i]['offset'];
        $edge = $transitions[$i]['ts'];
        if ($after < $before && $local >= $edge + $after && $local < $edge + $before) {
            throw new AnnouncementBoardException('Tento místní čas nastává dvakrát. Vyberte jiný čas.');
        }
    }
    return announcementBoardNow($date);
}

function announcementBoardH(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function announcementBoardSanitize(string $html): string
{
    if (strlen($html) > 100000) {
        throw new AnnouncementBoardException('Text zprávy je příliš dlouhý.');
    }
    $dom = new DOMDocument('1.0', 'UTF-8');
    $previous = libxml_use_internal_errors(true);
    try {
        $dom->loadHTML('<?xml encoding="UTF-8"><html><body>'.$html.'</body></html>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $body = $dom->getElementsByTagName('body')->item(0);
        $render = static function (DOMNode $node) use (&$render): string {
            if ($node instanceof DOMText) {
                return announcementBoardH($node->nodeValue);
            }
            if (!$node instanceof DOMElement) {
                return '';
            }
            $tag = strtolower($node->tagName);
            if (in_array($tag, ['script','style','iframe','object','embed','svg','math','template','form'], true)) {
                return '';
            }
            $content = '';
            foreach ($node->childNodes as $child) {
                $content .= $render($child);
            }
            if (!in_array($tag, ['p','br','strong','b','em','i','ul','ol','li','a'], true)) {
                return $content;
            }
            if ($tag === 'br') {
                return '<br>';
            }
            if ($tag === 'a') {
                $href = trim($node->getAttribute('href'));
                $parts = parse_url($href);
                if (!is_array($parts) || !in_array(strtolower((string)($parts['scheme'] ?? '')), ['http','https'], true)
                    || empty($parts['host']) || isset($parts['user']) || isset($parts['pass']) || preg_match('/[\x00-\x20]/', $href)) {
                    return $content;
                }
                return '<a href="'.announcementBoardH($href).'" rel="noopener noreferrer">'.$content.'</a>';
            }
            return '<'.$tag.'>'.$content.'</'.$tag.'>';
        };
        $clean = '';
        if ($body) {
            foreach ($body->childNodes as $child) {
                $clean .= $render($child);
            }
        }
        return trim($clean);
    } finally {
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
    }
}

function announcementBoardPlain(string $html): string
{
    return trim(html_entity_decode(strip_tags(preg_replace('~<(?:br\b[^>]*|/(?:p|li))>~i', "\n", $html) ?? $html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
}

function announcementBoardQuery(PDO $pdo, string $sql, array $params = []): PDOStatement
{
    $q = $pdo->prepare($sql);
    $q->execute($params);
    return $q;
}

/** Re-evaluate the specific author position in the database; a worker has no session. */
function announcementBoardActor(PDO $pdo, int $actor, string $position): bool
{
    if ($actor < 1 || !in_array($position, ['system_admin','sports_lead','registrar','coach'], true)) {
        return false;
    }
    $active = announcementBoardQuery($pdo, 'SELECT 1 FROM treneri WHERE id=? AND aktivni=1', [$actor])->fetchColumn();
    if (!$active) {
        return false;
    }
    $super = announcementBoardQuery($pdo, 'SELECT 1 FROM staff_superadmins WHERE trainer_id=?', [$actor])->fetchColumn();
    if ($super) {
        return true;
    }
    if (!announcementBoardQuery($pdo, 'SELECT 1 FROM staff_user_positions WHERE trainer_id=? AND position_code=?', [$actor,$position])->fetchColumn()) {
        return false;
    }
    // The existing configurable announcement permission remains the explicit coach capability.
    if ($position === 'coach') {
        return announcementBoardQuery($pdo, "SELECT 1 FROM opravneni WHERE klic='oznameni' AND min_role='trener'")->fetchColumn() !== false;
    }
    return true;
}

function announcementBoardSessionActor(PDO $pdo): array
{
    $actor = (int)($_SESSION['trener_id'] ?? 0);
    $position = function_exists('staffActivePosition') ? staffActivePosition() : '';
    if (!announcementBoardEnabled($pdo) || !announcementBoardActor($pdo, $actor, $position)) {
        throw new AnnouncementBoardException('Nemáte oprávnění spravovat oznámení.');
    }
    return [$actor,$position];
}

function announcementBoardExpandedTeams(PDO $pdo, array $ids, string $mode, string $date, int $actor, string $position): array
{
    if (!announcementBoardActor($pdo, $actor, $position)) {
        throw new AnnouncementBoardException('Oprávnění autora již není platné.');
    }
    if ($mode === 'all') {
        if (!in_array($position, ['system_admin','sports_lead'], true)) {
            throw new AnnouncementBoardException('Nemáte oprávnění posílat celému klubu.');
        }
        $ids = array_map('intval', $pdo->query("SELECT id FROM club_teams WHERE status='active' ORDER BY id")->fetchAll(PDO::FETCH_COLUMN));
    } elseif ($mode !== 'selected') {
        throw new AnnouncementBoardException('Neplatný způsob výběru.');
    }
    $ids = array_values(array_unique(array_filter(array_map('intval', $ids), static fn (int $id): bool => $id > 0)));
    if (!$ids) {
        throw new AnnouncementBoardException('Vyberte alespoň jednu aktivní soupisku.');
    }
    $expanded = [];
    foreach ($ids as $id) {
        if (!announcementBoardQuery($pdo, "SELECT 1 FROM club_teams WHERE id=? AND status='active'", [$id])->fetchColumn()) {
            throw new AnnouncementBoardException('Vybraná soupiska není aktivní.');
        }
        foreach (kisRosterDescendantIds($pdo, $id, $date) as $child) {
            if (announcementBoardQuery($pdo, "SELECT 1 FROM club_teams WHERE id=? AND status='active'", [$child])->fetchColumn()) {
                $expanded[$child] = true;
            }
        }
    }
    if ($position === 'coach') {
        $at = (new DateTimeImmutable('now', new DateTimeZone('Europe/Prague')))->format('Y-m-d H:i:s');
        foreach (array_keys($expanded) as $id) {
            if (!announcementBoardQuery($pdo, "SELECT 1 FROM coach_scope_grants WHERE trainer_id=? AND scope_kind='team' AND scope_id=? AND revoked_at " .
                "IS NULL AND valid_from<=? AND (valid_to IS NULL OR valid_to>?)", [$actor,$id,$at,$at])->fetchColumn()) {
                throw new AnnouncementBoardException('Některá soupiska není ve vašem pracovním rozsahu.');
            }
        }
    }
    $result = array_map('intval', array_keys($expanded));
    sort($result);
    return $result;
}

/** One row per real identity; provenance contains every linked athlete at publication. */
function announcementBoardAudience(PDO $pdo, array $teams, string $date, string $at): array
{
    if (!$teams) {
        return ['people' => [],'recipients' => []];
    }
    $marks = implode(',', array_fill(0, count($teams), '?'));
    $people = array_map('intval', announcementBoardQuery(
        $pdo,
        "SELECT DISTINCT m.sportovec_id FROM club_roster_members m JOIN club_teams t ON t.id=m.team_id AND t.status='active'
        WHERE m.team_id IN ($marks) AND m.valid_from<=? AND (m.valid_to IS NULL OR m.valid_to>=?) AND m.status<>'cancelled' AND (m.status<>'removed' OR
            m.valid_to IS NOT NULL) ORDER BY m.sportovec_id",
        [...$teams,$date,$date]
    )->fetchAll(PDO::FETCH_COLUMN));
    $recipients = [];
    foreach (array_chunk($people, 300) as $chunk) {
        $marks = implode(',', array_fill(0, count($chunk), '?'));
        $public = announcementBoardQuery($pdo, "SELECT r.sportovec_id,a.id,a.email,a.jmeno,a.prijmeni FROM account_person_roles r
            JOIN verejni_uzivatele a ON a.id=r.account_id AND a.aktivni=1 AND a.email_overeno=1
            WHERE r.sportovec_id IN ($marks) AND r.status='approved' AND r.relation_role IN ('self','guardian')
            AND r.valid_from<=? AND (r.valid_to IS NULL OR r.valid_to>?) ORDER BY a.id,r.sportovec_id", [...$chunk,$at,$at])->fetchAll(PDO::FETCH_ASSOC);
        $children = announcementBoardQuery($pdo, "SELECT a.sportovec_id,a.id,s.jmeno,s.prijmeni FROM child_access_accounts a
            JOIN sportovci s ON s.id=a.sportovec_id WHERE a.active=1 AND a.sportovec_id IN ($marks) ORDER BY a.id", $chunk)->fetchAll(PDO::FETCH_ASSOC);
        foreach (['public' => $public,'child' => $children] as $type => $rows) {
            foreach ($rows as $row) {
                $key = $type.':'.$row['id'];
                $recipients[$key] ??= ['type' => $type,'id' => (int)$row['id'],'name' => trim($row['jmeno']
                    .' '.$row['prijmeni']),'email' => $type === 'public' ? (string)$row['email'] : '','people'
                    => []];
                $recipients[$key]['people'][(int)$row['sportovec_id']] = true;
            }
        }
    }
    foreach ($recipients as &$r) {
        $r['people'] = array_map('intval', array_keys($r['people']));
        sort($r['people']);
    }unset($r);
    ksort($recipients);
    return ['people' => $people,'recipients' => array_values($recipients)];
}

function announcementBoardTargets(PDO $pdo, int $id): array
{
    return array_map('intval', announcementBoardQuery($pdo, 'SELECT team_id FROM announcement_board_targets WHERE announcement_id=? ORDER BY team_id', [$id])->fetchAll(PDO::FETCH_COLUMN));
}

function announcementBoardGet(PDO $pdo, int $id, bool $lock = false): ?array
{
    $row = announcementBoardQuery($pdo, 'SELECT o.*,b.* FROM announcement_board b JOIN oznameni o ON o.id=b.announcement_id WHERE b.announcement_id=?'
        .($lock && $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : ''), [$id])->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

function announcementBoardAudit(PDO $pdo, int $id, int $actor, string $action, array $detail = []): void
{
    announcementBoardQuery(
        $pdo,
        'INSERT INTO announcement_board_audit(announcement_id,actor_id,action,detail,occurred_at) VALUES(?,?,?,?,?)',
        [$id,$actor,$action,json_encode($detail, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),announcementBoardNow()]
    );
}

function announcementBoardAssertManage(PDO $pdo, array $row, int $actor, string $position): void
{
    if (!announcementBoardActor($pdo, $actor, $position)) {
        throw new AnnouncementBoardException('Oprávnění bylo odebráno.');
    }
    if (in_array($position, ['system_admin','sports_lead'], true)) {
        return;
    }
    if ((int)$row['vlozil_trener_id'] !== $actor || $row['target_mode'] === 'all') {
        throw new AnnouncementBoardException('Toto oznámení nelze spravovat.');
    }
    if ($position === 'coach') {
        announcementBoardExpandedTeams($pdo, announcementBoardTargets($pdo, (int)$row['id']), 'selected', announcementBoardLocalDate(announcementBoardNow()), $actor, $position);
    }
}

/** Idempotent creation; only draft or scheduled is written; actual publishing occurs separately. */
function announcementBoardCreate(PDO $pdo, int $actor, string $position, array $input): int
{
    $title = trim((string)($input['title'] ?? ''));
    $html = announcementBoardSanitize((string)($input['html'] ?? ''));
    $now = announcementBoardNow();
    $publish = (string)($input['publish_at'] ?? $now);
    $expires = $input['expires_at'] ?? null;
    $mode = (string)($input['mode'] ?? 'selected');
    $targets = (array)($input['teams'] ?? []);
    $key = (string)($input['request_key'] ?? '');
    $state = (!empty($input['draft'])) ? 'draft' : 'scheduled';
    if ($title === '' || mb_strlen($title) > 255 || preg_match('/[\r\n]/', $title) || announcementBoardPlain($html) === '' || mb_strlen(announcementBoardPlain($html)) > 9000
        || !preg_match('/^[a-f0-9]{64}$/D', $key) || !preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/D', $publish)
        || ($expires !== null && (!is_string($expires) || $expires <= $publish))) {
        throw new AnnouncementBoardException('Vyplňte platný nadpis, text a čas.');
    }
    $pdo->beginTransaction();
    try {
        $existing = announcementBoardQuery($pdo, 'SELECT o.id,o.vlozil_trener_id FROM announcement_board b JOIN oznameni o ON o.id=b.announcement_id WHERE ' .
            'b.request_key=?', [$key])->fetch(PDO::FETCH_ASSOC);
        if ($existing) {
            if ((int)$existing['vlozil_trener_id'] !== $actor) {
                throw new AnnouncementBoardException('Neplatný požadavek.');
            }
            $pdo->commit();
            return (int)$existing['id'];
        }
        $teams = announcementBoardExpandedTeams($pdo, $targets, $mode, announcementBoardLocalDate($publish), $actor, $position);
        $name = (string)announcementBoardQuery($pdo, 'SELECT jmeno FROM treneri WHERE id=?', [$actor])->fetchColumn();
        announcementBoardQuery($pdo, 'INSERT INTO oznameni(nazev,obsah_html,datum,vlozil_trener_id) VALUES(?,?,?,?)', [$title,$html,announcementBoardLocalDate($publish),$actor]);
        $id = (int)$pdo->lastInsertId();
        announcementBoardQuery(
            $pdo,
            'INSERT INTO announcement_board(announcement_id,actor_position,state,target_mode,publish_at,expires_at,send_email,request_key,author_name) VALUES(?,?,?,?,?,?,?,?,?)',
            [$id,$position,$state,$mode,$publish,$expires,!empty($input['send_email']) ? 1 : 0,$key,$name]
        );
        if ($mode === 'selected') {
            foreach (array_unique(array_map('intval', $targets)) as $team) {
                announcementBoardQuery($pdo, 'INSERT INTO announcement_board_targets(announcement_id,team_id) VALUES(?,?)', [$id,$team]);
            }
        }
        announcementBoardAudit($pdo, $id, $actor, 'create', ['state' => $state,'mode' => $mode,'teams' => $teams,'send_email' => !empty($input['send_email'])]);
        $pdo->commit();
        return $id;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }throw $e;
    }
}

/** Atomically snapshot and enqueue one existing roster message batch. */
function announcementBoardPublish(PDO $pdo, int $id, ?DateTimeImmutable $clock = null): bool
{
    if (!announcementBoardEnabled($pdo)) {
        return false;
    }
    $now = announcementBoardNow($clock);
    $date = announcementBoardLocalDate($now);
    $at = (new DateTimeImmutable($now, new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Europe/Prague'))->format('Y-m-d H:i:s');
    $pdo->beginTransaction();
    try {
        $row = announcementBoardGet($pdo, $id, true);
        if (!$row || $row['state'] !== 'scheduled' || $row['publish_at'] > $now) {
            $pdo->commit();
            return false;
        }
        $actor = (int)$row['vlozil_trener_id'];
        if ($row['expires_at'] !== null && $row['expires_at'] <= $now) {
            announcementBoardQuery($pdo, "UPDATE announcement_board SET state='cancelled' WHERE announcement_id=?", [$id]);
            announcementBoardAudit($pdo, $id, $actor, 'expired_before_publish');
            $pdo->commit();
            return false;
        }
        try {
            $teams = announcementBoardExpandedTeams($pdo, announcementBoardTargets($pdo, $id), $row['target_mode'], $date, $actor, $row['actor_position']);
        } catch (AnnouncementBoardException $e) {
            announcementBoardQuery($pdo, "UPDATE announcement_board SET state='blocked' WHERE announcement_id=?", [$id]);
            announcementBoardAudit($pdo, $id, $actor, 'blocked', ['reason' => $e->getMessage()]);
            $pdo->commit();
            return false;
        }
        $audience = announcementBoardAudience($pdo, $teams, $date, $at);
        $mail = [];
        $addresses = [];
        foreach ($audience['recipients'] as $r) {
            $address = strtolower(trim($r['email']));
            $disposition = match(true) {
                (int)$row['send_email'] !== 1 => 'not_requested',
                $r['type'] !== 'public' || $address === '' => 'no_address',
                !filter_var($r['email'], FILTER_VALIDATE_EMAIL) || strlen($r['email']) > 254 => 'invalid_address',
                isset($addresses[$address]) => 'duplicate_address',
                default => 'queued'
            };
            announcementBoardQuery(
                $pdo,
                'INSERT INTO announcement_board_recipients(announcement_id,identity_type,identity_id,recipient_name,mail_disposition) VALUES(?,?,?,?,?)',
                [$id,$r['type'],$r['id'],$r['name'],$disposition]
            );
            $recipient = (int)$pdo->lastInsertId();
            foreach ($r['people'] as $person) {
                announcementBoardQuery($pdo, 'INSERT INTO announcement_board_recipient_people(recipient_id,sportovec_id) VALUES(?,?)', [$recipient,$person]);
            }
            if ($disposition === 'queued') {
                $addresses[$address] = true;
                $mail[] = $r;
            }
        }
        if ($mail) {
            $body = announcementBoardPlain($row['obsah_html'])."\n\nOznámení a přílohy v KIS: ".appUrl('booking/oznameni.php?id='.$id);
            // The original non-null team_id is a compatibility anchor only. The dispatch relation
            // identifies the canonical announcement; authorization never uses this anchor.
            announcementBoardQuery(
                $pdo,
                "INSERT INTO roster_messages(team_id,subject_plain,body_plain,recipient_count,preview_fingerprint,status,created_by_trainer_id,reason) VALUES(?,?,?,?,?,'queued',?,?)",
                [$teams[0],$row['nazev'],$body,count($mail),hash('sha256', 'announcement:'.$id),$actor,'Oznámení KIS #'.$id]
            );
            $message = (int)$pdo->lastInsertId();
            announcementBoardQuery($pdo, 'INSERT INTO announcement_board_dispatch(announcement_id,message_id) VALUES(?,?)', [$id,$message]);
            foreach ($mail as $r) {
                announcementBoardQuery($pdo, 'INSERT INTO roster_message_recipients(message_id,account_id,recipient_email,recipient_name) VALUES(?,?,?,?)', [$message,$r['id'],$r['email'],$r['name']]);
            }
        }
        announcementBoardQuery($pdo, "UPDATE announcement_board SET state='published',published_at=? WHERE announcement_id=?", [$now,$id]);
        announcementBoardAudit($pdo, $id, $actor, 'publish', ['targets' => $teams,'recipients' => count($audience['recipients']),'queued' => count($mail)]);
        $pdo->commit();
        return true;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }throw $e;
    }
}

function announcementBoardPublishDue(PDO $pdo, int $limit = 20): int
{
    if (!announcementBoardEnabled($pdo)) {
        return 0;
    }
    $ids = announcementBoardQuery($pdo, "SELECT announcement_id FROM announcement_board WHERE state='scheduled' AND publish_at<=? ORDER BY " .
        "publish_at,announcement_id LIMIT ".max(1, min(100, $limit)), [announcementBoardNow()])->fetchAll(PDO::FETCH_COLUMN);
    $count = 0;
    foreach ($ids as $id) {
        if (announcementBoardPublish($pdo, (int)$id)) {
            $count++;
        }
    }
    return $count;
}

/** Draft/scheduled changes invalidate the earlier approval and must be confirmed again. */
function announcementBoardReviseDraft(PDO $pdo, int $id, int $actor, string $position, array $input): void
{
    if (!announcementBoardEnabled($pdo)) {
        throw new AnnouncementBoardException('Nástěnka není dostupná.');
    }
    $title = trim((string)($input['title'] ?? ''));
    $html = announcementBoardSanitize((string)($input['html'] ?? ''));
    $publish = (string)($input['publish_at'] ?? announcementBoardNow());
    $expires = $input['expires_at'] ?? null;
    $mode = (string)($input['mode'] ?? 'selected');
    $targets = (array)($input['teams'] ?? []);
    if ($title === '' || mb_strlen($title) > 255 || preg_match('/[\r\n]/', $title) || announcementBoardPlain($html) === '' || mb_strlen(announcementBoardPlain($html)) > 9000
        || !preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/D', $publish)
        || ($expires !== null && (!is_string($expires) || $expires <= $publish))) {
        throw new AnnouncementBoardException('Vyplňte platný nadpis, text a čas.');
    }
    $pdo->beginTransaction();
    try {
        $row = announcementBoardGet($pdo, $id, true);
        if (!$row || !in_array($row['state'], ['draft','scheduled','blocked'], true)) {
            throw new AnnouncementBoardException('Koncept již nelze upravit.');
        }
        announcementBoardAssertManage($pdo, $row, $actor, $position);
        if ((int)($input['revision'] ?? 0) !== (int)$row['revision']) {
            throw new AnnouncementBoardException('Koncept mezitím změnil jiný uživatel. Obnovte stránku.');
        }
        // Keep the original author and their position; a manager cannot broaden someone else's scope.
        $author = (int)$row['vlozil_trener_id'];
        $authorPosition = $row['actor_position'];
        $date = announcementBoardLocalDate($publish);
        announcementBoardExpandedTeams($pdo, $targets, $mode, $date, $actor, $position);
        $expanded = announcementBoardExpandedTeams($pdo, $targets, $mode, $date, $author, $authorPosition);
        announcementBoardAudit($pdo, $id, $actor, 'revise_before', ['title' => $row['nazev'],'html' => $row['obsah_html'],
            'state' => $row['state'],'mode' => $row['target_mode'],'teams' => announcementBoardTargets(
                $pdo,
                $id
            ),'publish_at' => $row['publish_at'],'expires_at' => $row['expires_at'],'send_email' => (int)$row['send_email']]);
        announcementBoardQuery($pdo, 'UPDATE oznameni SET nazev=?,obsah_html=?,datum=? WHERE id=?', [$title,$html,$date,$id]);
        announcementBoardQuery($pdo, "UPDATE announcement_board SET " .
            "state='draft',target_mode=?,publish_at=?,expires_at=?,send_email=?,revision=revision+1 WHERE " .
            "announcement_id=?", [$mode,$publish,$expires,!empty($input['send_email']) ? 1 : 0,$id]);
        announcementBoardQuery($pdo, 'DELETE FROM announcement_board_targets WHERE announcement_id=?', [$id]);
        if ($mode === 'selected') {
            foreach (array_unique(array_map('intval', $targets)) as $team) {
                announcementBoardQuery($pdo, 'INSERT INTO announcement_board_targets(announcement_id,team_id) VALUES(?,?)', [$id,$team]);
            }
        }
        announcementBoardAudit($pdo, $id, $actor, 'revise', ['targets' => $expanded,'publish_at' => $publish,'expires_at' => $expires,'send_email' => !empty($input['send_email'])]);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }throw $e;
    }
}

/** Paginate only after applying current scope; never leak counts of unauthorized rows. */
function announcementBoardAdminPage(PDO $pdo, string $state, int $actor, string $position, int $page = 1, int $size = 25): array
{
    $now = announcementBoardNow();
    $filter = match($state) {
        'draft' => "b.state='draft'",
        'scheduled' => "b.state IN ('scheduled','blocked')",
        'archive' => "b.state IN ('archived','cancelled') OR (b.state='published' AND b.expires_at IS NOT NULL AND b.expires_at<=?)",
        default => "b.state='published' AND (b.expires_at IS NULL OR b.expires_at>?)"
    };
    $params = in_array($state, ['active','archive'], true) ? [$now] : [];
    $sql = "SELECT o.*,b.* FROM announcement_board b JOIN oznameni o ON o.id=b.announcement_id WHERE ($filter)";
    if (!in_array($position, ['system_admin','sports_lead'], true)) {
        $sql .= ' AND o.vlozil_trener_id=?';
        $params[] = $actor;
    }
    $items = [];
    $skip = (max(1, $page) - 1) * $size;
    $q = announcementBoardQuery($pdo, $sql.' ORDER BY b.publish_at DESC,o.id DESC', $params);
    while ($row = $q->fetch(PDO::FETCH_ASSOC)) {
        try {
            announcementBoardAssertManage($pdo, $row, $actor, $position);
        } catch (AnnouncementBoardException) {
            continue;
        }
        if ($skip > 0) {
            $skip--;
            continue;
        }
        $items[] = $row;
        if (count($items) > $size) {
            break;
        }
    }
    return ['items' => array_slice($items, 0, $size),'more' => count($items) > $size];
}

function announcementBoardChange(PDO $pdo, int $id, int $actor, string $position, string $action, ?string $title = null, ?string $html = null, ?int $expectedRevision = null): void
{
    $pdo->beginTransaction();
    try {
        $row = announcementBoardGet($pdo, $id, true);
        if (!$row) {
            throw new AnnouncementBoardException('Oznámení nebylo nalezeno.');
        }
        announcementBoardAssertManage($pdo, $row, $actor, $position);
        $now = announcementBoardNow();
        if ($action === 'archive' && in_array($row['state'], ['published','scheduled','draft','blocked'], true)) {
            $state = $row['state'] === 'published' ? 'archived' : 'cancelled';
            announcementBoardQuery($pdo, 'UPDATE announcement_board SET state=?,archived_at=?,revision=revision+1 WHERE announcement_id=?', [$state,$now,$id]);
        } elseif ($action === 'schedule' && $row['state'] === 'draft') {
            if ($expectedRevision !== null && $expectedRevision !== (int)$row['revision']) {
                throw new AnnouncementBoardException('Koncept byl mezitím změněn. Obnovte náhled před potvrzením.');
            }
            announcementBoardExpandedTeams(
                $pdo,
                announcementBoardTargets($pdo, $id),
                $row['target_mode'],
                announcementBoardLocalDate($row['publish_at']),
                (int)$row['vlozil_trener_id'],
                $row['actor_position']
            );
            announcementBoardQuery($pdo, "UPDATE announcement_board SET state='scheduled',revision=revision+1 WHERE announcement_id=?", [$id]);
        } elseif ($action === 'edit' && in_array($row['state'], ['draft','scheduled','published','archived'], true)) {
            $title = trim((string)$title);
            $html = announcementBoardSanitize((string)$html);
            if (!$title || mb_strlen($title) > 255 || preg_match('/[\r\n]/', $title) || !announcementBoardPlain($html) || mb_strlen(announcementBoardPlain($html)) > 9000) {
                throw new AnnouncementBoardException('Neplatný nadpis nebo text.');
            }
            announcementBoardAudit($pdo, $id, $actor, 'edit_before', ['title' => $row['nazev'],'html' => $row['obsah_html'],'revision' => $row['revision']]);
            announcementBoardQuery($pdo, 'UPDATE oznameni SET nazev=?,obsah_html=? WHERE id=?', [$title,$html,$id]);
            announcementBoardQuery($pdo, 'UPDATE announcement_board SET revision=revision+1 WHERE announcement_id=?', [$id]);
        } else {
            throw new AnnouncementBoardException('Tato změna není v aktuálním stavu možná.');
        }
        announcementBoardAudit($pdo, $id, $actor, $action);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }throw $e;
    }
}

/** Prove the same account has at least one original authorized athlete relation today.
 * A widget additionally restricts the result to its already authorized paired profile. */
function announcementBoardRecipientPredicate(string $alias = 'r'): string
{
    return "EXISTS(SELECT 1 FROM announcement_board_recipient_people p WHERE p.recipient_id=$alias.id
        AND (($alias.identity_type='public' AND EXISTS(SELECT 1 FROM verejni_uzivatele a JOIN account_person_roles ar ON ar.account_id=a.id
            WHERE a.id=$alias.identity_id AND a.aktivni=1 AND a.email_overeno=1 AND ar.sportovec_id=p.sportovec_id
            AND ar.status='approved' AND ar.relation_role IN ('self','guardian') AND ar.valid_from<=CURRENT_TIMESTAMP AND (ar.valid_to IS NULL OR ar.valid_to>CURRENT_TIMESTAMP)))
        OR ($alias.identity_type='child' AND EXISTS(SELECT 1 FROM child_access_accounts c WHERE c.id=$alias.identity_id AND c.active=1 AND c.sportovec_id=p.sportovec_id))))";
}

function announcementBoardInbox(PDO $pdo, string $type, int $identity, int $limit = 20, bool $archive = false, ?int $id = null, ?int $profile = null, int $offset = 0): array
{
    if (!announcementBoardEnabled($pdo) || !in_array($type, ['public','child'], true) || $identity < 1) {
        return [];
    }
    $now = announcementBoardNow();
    $params = [$type,$identity,$now];
    $sql = "SELECT o.*,b.state,b.published_at,b.expires_at,b.archived_at,b.author_name,b.revision,r.id AS recipient_id,r.first_read_at
        FROM announcement_board_recipients r JOIN announcement_board b ON b.announcement_id=r.announcement_id JOIN oznameni o ON o.id=b.announcement_id
        WHERE r.identity_type=? AND r.identity_id=? AND b.published_at<=? AND b.state IN ('published','archived') AND ".announcementBoardRecipientPredicate();
    if ($id !== null) {
        $sql .= ' AND o.id=?';
        $params[] = $id;
    } else {
        $sql .= $archive ? " AND (b.state='archived' OR b.expires_at<=?)" : " AND b.state='published' AND (b.expires_at IS NULL OR b.expires_at>?)";
        $params[] = $now;
    }
    if ($profile !== null) {
        $sql .= " AND EXISTS(SELECT 1 FROM announcement_board_recipient_people rp WHERE rp.recipient_id=r.id AND rp.sportovec_id=?
            AND (r.identity_type='child' OR EXISTS(SELECT 1 FROM account_person_roles ar
                WHERE ar.account_id=r.identity_id AND ar.sportovec_id=rp.sportovec_id AND ar.status='approved'
                AND ar.relation_role IN ('self','guardian') AND ar.valid_from<=CURRENT_TIMESTAMP
                AND (ar.valid_to IS NULL OR ar.valid_to>CURRENT_TIMESTAMP))))";
        $params[] = $profile;
    }
    $sql .= ' ORDER BY b.published_at DESC,o.id DESC LIMIT '.max(1, min(100, $limit)).' OFFSET '.max(0, $offset);
    return announcementBoardQuery($pdo, $sql, $params)->fetchAll(PDO::FETCH_ASSOC);
}

function announcementBoardMarkRead(PDO $pdo, string $type, int $identity, int $id): bool
{
    $row = announcementBoardInbox($pdo, $type, $identity, 1, false, $id)[0] ?? null;
    if (!$row) {
        return false;
    }
    announcementBoardQuery($pdo, 'UPDATE announcement_board_recipients SET first_read_at=COALESCE(first_read_at,?) WHERE id=?', [announcementBoardNow(),$row['recipient_id']]);
    return true;
}

function announcementBoardMailRecipientAllowed(PDO $pdo, array $row): ?bool
{
    // Legacy standalone eligibility previews do not belong to a queued message.
    if (!isset($row['message_id']) || !announcementBoardReady($pdo)) {
        return null;
    }
    $id = announcementBoardQuery($pdo, 'SELECT announcement_id FROM announcement_board_dispatch WHERE message_id=?', [(int)$row['message_id']])->fetchColumn();
    if (!$id) {
        return null;
    }
    if (!announcementBoardEnabled($pdo)) {
        return false;
    }
    $message = announcementBoardInbox($pdo, 'public', (int)$row['account_id'], 1, false, (int)$id)[0] ?? null;
    if (!$message || $message['state'] !== 'published' || ($message['expires_at'] !== null && $message['expires_at'] <= announcementBoardNow())) {
        return false;
    }
    $address = announcementBoardQuery($pdo, 'SELECT email FROM verejni_uzivatele WHERE id=? AND aktivni=1 AND email_overeno=1', [(int)$row['account_id']])->fetchColumn();
    return is_string($address) && filter_var($address, FILTER_VALIDATE_EMAIL) !== false && hash_equals($address, (string)$row['recipient_email']);
}

/** Observe access transitions, while every read still independently checks the live relationship. */
function announcementBoardAuditAccess(PDO $pdo, int $limit = 200): int
{
    if (!announcementBoardEnabled($pdo)) {
        return 0;
    }
    $changed = 0;
    $predicate = announcementBoardRecipientPredicate();
    $pdo->beginTransaction();
    try {
        $rows = announcementBoardQuery($pdo, "SELECT r.id,r.announcement_id,r.access_revoked_at,CASE WHEN $predicate THEN 1 ELSE 0 END AS allowed
            FROM announcement_board_recipients r WHERE (r.access_revoked_at IS NULL AND NOT $predicate)
            OR (r.access_revoked_at IS NOT NULL AND $predicate) ORDER BY r.id LIMIT "
            .max(1, min(1000, $limit)).($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE'
            : ''))->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $r) {
            $allowed = (int)$r['allowed'] === 1;
            announcementBoardQuery($pdo, 'UPDATE announcement_board_recipients SET access_revoked_at=? WHERE id=?', [$allowed ? null : announcementBoardNow(),$r['id']]);
            announcementBoardAudit($pdo, (int)$r['announcement_id'], 0, $allowed ? 'access_restored_observed' : 'access_revoked_observed', ['recipient_id' => (int)$r['id']]);
            $changed++;
        }
        $pdo->commit();
        return $changed;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }throw $e;
    }
}

function announcementBoardStats(PDO $pdo, int $id, int $actor, string $position): array
{
    $row = announcementBoardGet($pdo, $id);
    if (!$row) {
        throw new AnnouncementBoardException('Oznámení nebylo nalezeno.');
    }
    announcementBoardAssertManage($pdo, $row, $actor, $position);
    $recipients = announcementBoardQuery($pdo, 'SELECT r.*,CASE WHEN '.announcementBoardRecipientPredicate()
        .' THEN 1 ELSE 0 END AS allowed FROM announcement_board_recipients r WHERE r.announcement_id=? ORDER BY ' .
        'r.recipient_name,r.id', [$id])->fetchAll(PDO::FETCH_ASSOC);
    $mail = announcementBoardQuery($pdo, 'SELECT r.status,COUNT(*) AS n FROM announcement_board_dispatch d JOIN roster_message_recipients r ON ' .
        'r.message_id=d.message_id WHERE d.announcement_id=? GROUP BY r.status', [$id])->fetchAll(PDO::FETCH_KEY_PAIR);
    $dispositions = array_count_values(array_column($recipients, 'mail_disposition'));
    $errors = announcementBoardQuery($pdo, "SELECT COALESCE(r.last_error,'unknown') AS reason,COUNT(*) AS n FROM announcement_board_dispatch d JOIN " .
        "roster_message_recipients r ON r.message_id=d.message_id WHERE d.announcement_id=? AND r.status='failed' " .
        "GROUP BY r.last_error", [$id])->fetchAll(PDO::FETCH_KEY_PAIR);
    return ['recipients' => $recipients,'mail' => $mail,'dispositions' => $dispositions,'mail_errors' => $errors];
}
