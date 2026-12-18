<?php

declare(strict_types=1);

require_once __DIR__ . '/articles.php';

function kbDay(int $time): string
{
    return (new DateTimeImmutable('@'.$time))->setTimezone(new DateTimeZone('Europe/Prague'))->format('Y-m-d');
}

function kbPurge(PDO $db): int
{
    return kbQuery($db, 'DELETE FROM kb_visits WHERE visit_day<?', [kbDay(time() - 89 * 86400)])->rowCount();
}

function kbVisit(PDO $db, int $version, int $seconds): void
{
    kbCheck(kbFlag('KIS_LIBRARY_STATS'));
    $db->beginTransaction();
    try {
        $actor = kbActor($db);
        $reader = (int)$actor['id'];
        $v = kbAccessibleVersion($db, $actor, $version);
        kbCheck($v['current_id'] === $version && $v['published'] && !$v['archived'] && $v['author'] !== $reader);
        $now = time();
        $day = kbDay($now);
        $clock = kbFlag('KIS_LIBRARY_TIME');
        // The trainer row serializes devices. Cap time by elapsed wall time across all of this reader's tabs.
        $recent = kbQuery($db, 'SELECT MAX(touched) AS last_seen, MAX(CASE WHEN version_id=? THEN touched END) AS same_page
            FROM kb_visits WHERE reader=? AND touched>?', [$version,$reader,$now - 1800])->fetch(PDO::FETCH_ASSOC);
        $open = (int)empty($recent['same_page']);
        if (!$clock || $open) {
            $seconds = 0;
        } else {
            $seconds = max(0, min($seconds, 15, $now - (int)$recent['last_seen']));
        }
        $where = 'reader=? AND version_id=? AND visit_day=? AND method=?';
        $values = [$reader,$version,$day,$v['method']];
        if ($seconds && kbDay($now - $seconds) !== $day) {
            $start = (new DateTimeImmutable($day, new DateTimeZone('Europe/Prague')))->getTimestamp();
            $before = $seconds - ($now - $start);
            kbQuery($db, "UPDATE kb_visits SET seconds=COALESCE(seconds,0)+? WHERE $where", [$before,$reader,$version,kbDay($start - 1),$v['method']]);
            $seconds -= $before;
        }
        if (kbQuery($db, "SELECT id FROM kb_visits WHERE $where", $values)->fetchColumn()) {
            $sql = 'UPDATE kb_visits SET touched=?, opens=opens+?, started=CASE WHEN CAST(? AS SIGNED)=1 THEN ? ELSE started END';
            if ($clock) {
                $sql .= ', seconds=COALESCE(seconds,0)+?';
            }
            kbQuery($db, $sql.' WHERE '.$where, [$now,$open,$open,$now,...($clock ? [$seconds] : []),...$values]);
        } else {
            kbQuery(
                $db,
                'INSERT INTO kb_visits(reader,version_id,visit_day,method,opens,started,touched,seconds) VALUES (?,?,?,?,?,?,?,?)',
                [...$values,$open,$open ? $now : 0,$now,$clock ? $seconds : null]
            );
        }
        $db->commit();
    } catch (Throwable $e) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        throw $e;
    }
}

function kbReport(PDO $db, array $filters): array
{
    $actor = kbActor($db);
    kbCheck($actor['chief'] && kbFlag('KIS_LIBRARY_STATS'));
    $today = kbDay(time());
    $from = $filters['from'] ?? kbDay(time() - 29 * 86400);
    $to = $filters['to'] ?? $today;
    foreach ([$from,$to] as $day) {
        kbCheck(is_string($day) && preg_match('/^\d{4}-\d\d-\d\d$/D', $day) && date('Y-m-d', (int)strtotime($day)) === $day, 'Neplatné datum.');
    }
    kbCheck($from <= $to && $to <= $today && $from >= kbDay(time() - 89 * 86400), 'Vyberte období v posledních 90 dnech.');
    $catalog = kbCatalog($db, $actor) + kbCatalog($db, $actor, true);
    $articles = $people = $readers = $titles = [];
    $opens = 0;
    $empty = ['different' => [],'rows' => [],'opens' => 0,'last' => 0,'seconds' => null];
    foreach ($catalog as $id => $item) {
        if ((empty($filters['articleFilter']) || $id === (int)$filters['articleFilter']) && kbMatches($item, $filters)) {
            $articles[$id] = $empty + ['title' => KB_TYPES[$item['method']].' · '.$item['title'].($item['archived'] ? ' (archiv)' : '')];
        }
    }
    $sql = "SELECT s.*,v.article,COALESCE(t.jmeno,'Bývalý trenér') AS person FROM kb_visits s
        JOIN kb_versions v ON v.id=s.version_id LEFT JOIN treneri t ON s.reader=t.id WHERE s.visit_day BETWEEN ? AND ? ORDER BY s.started DESC";
    foreach (kbQuery($db, $sql, [$from,$to]) as $r) {
        $a = (int)$r['article'];
        $u = (int)$r['reader'];
        if (!isset($articles[$a]) || (!empty($filters['reader']) && $u !== (int)$filters['reader'])) {
            continue;
        }
        $people[$u] ??= $empty + ['title' => $r['person']];
        if ($r['opens']) {
            $opens += (int)$r['opens'];
            $readers[$u] = $titles[$a] = true;
        }
        $version = ' · v'.$r['version_id'].' · '.KB_TYPES[$r['method']];
        kbAccumulate($articles[$a], $r, $u, $r['person'].$version);
        kbAccumulate($people[$u], $r, $a, $catalog[$a]['title'].$version);
    }
    return compact('articles', 'people', 'opens', 'readers', 'titles', 'from', 'to', 'catalog');
}

function kbAccumulate(array &$entry, array $row, int $id, string $label): void
{
    $key = $id.'-'.$row['version_id'].'-'.$row['method'];
    $entry['rows'][$key] ??= ['title' => $label,'opens' => 0,'last' => 0,'seconds' => null];
    if ($row['opens']) {
        $entry['different'][$id] = true;
    }
    foreach ([&$entry,&$entry['rows'][$key]] as &$summary) {
        $summary['opens'] += (int)$row['opens'];
        $summary['last'] = max($summary['last'], (int)$row['started']);
        if ($row['seconds'] !== null) {
            $summary['seconds'] += (int)$row['seconds'];
        }
    }
}
