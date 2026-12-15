<?php

declare(strict_types=1);

require_once __DIR__.'/operational_cases.php';

/**
 * Legal/organizational membership is a dated projection of the canonical roster
 * periods plus explicit decisions. It does not update sportovci or finance.
 */
function clubSubjectAvailable(PDO $pdo): bool
{
    try {
        $pdo->query('SELECT id FROM club_subject_mutex WHERE 1=0');
        return true;
    } catch (PDOException) {
        return false;
    }
}

function clubSubjectDate(string $value): string
{
    $d = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    if (!$d || $d->format('Y-m-d') !== $value || $value < '1900-01-01' || $value > '9999-12-30') {
        throw new InvalidArgumentException('Neplatné datum.');
    }
    return $value;
}

function clubSubjectToday(): string
{
    return (new DateTimeImmutable('today', new DateTimeZone('Europe/Prague')))->format('Y-m-d');
}

function clubSubjectNextDay(string $date): string
{
    return (new DateTimeImmutable($date))->modify('+1 day')->format('Y-m-d');
}

function clubSubjectPreviousDay(string $date): string
{
    return (new DateTimeImmutable($date))->modify('-1 day')->format('Y-m-d');
}

function clubSubjectText(mixed $value, int $max, string $label): string
{
    $value = trim((string)$value);
    if ($value === '' || mb_strlen($value) > $max) {
        throw new InvalidArgumentException($label.' je povinný (max. '.$max.' znaků).');
    }
    return $value;
}

/** All explicit writers serialize, verify the live assignment, and roll back as a unit. */
function clubSubjectTransaction(PDO $pdo, int $actor, callable $work): mixed
{
    if ($pdo->inTransaction()) {
        throw new LogicException('Členství vyžaduje samostatnou transakci.');
    }
    $pdo->beginTransaction();
    try {
        operationalCaseActor($pdo, $actor, 'registrar');
        $pdo->exec('UPDATE club_subject_mutex SET revision=revision+1 WHERE id=1');
        $result = $work();
        $pdo->commit();
        return $result;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

function clubSubjectAudit(PDO $pdo, string $entity, int $id, int $actor, string $reason, array $before, array $after): void
{
    $pdo->prepare('INSERT INTO club_subject_config_events(entity_type,entity_id,actor_trainer_id,reason,before_json,after_json)
        VALUES(?,?,?,?,?,?)')->execute([$entity,$id,$actor,$reason,
            json_encode($before, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
            json_encode($after, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)]);
}

/** Only explicit user-provided IČO/name. No seed of real subjects. */
function clubSubjectSave(PDO $pdo, int $actor, int $id, string $ico, string $name, string $reason): int
{
    $name = clubSubjectText($name, 160, 'Název');
    $reason = clubSubjectText($reason, 1000, 'Důvod');
    $ico = trim($ico);
    if (!preg_match('/^[0-9]{8}$/D', $ico)) {
        throw new InvalidArgumentException('IČO musí mít osm číslic, včetně případné úvodní nuly.');
    }
    return clubSubjectTransaction($pdo, $actor, static function () use ($pdo, $actor, $id, $ico, $name, $reason): int {
        $q = $pdo->prepare('SELECT * FROM club_subjects WHERE id=?');
        $q->execute([$id]);
        $before = $q->fetch(PDO::FETCH_ASSOC) ?: [];
        if ($id > 0 && !$before) {
            throw new DomainException('Subjekt neexistuje.');
        }
        $q = $pdo->prepare('SELECT id FROM club_subjects WHERE ico=? AND id<>?');
        $q->execute([$ico,$id]);
        if ($q->fetchColumn()) {
            throw new DomainException('IČO již v registru existuje.');
        }
        if ($id > 0) {
            $pdo->prepare('UPDATE club_subjects SET ico=?,name=? WHERE id=?')->execute([$ico,$name,$id]);
        } else {
            $pdo->prepare('INSERT INTO club_subjects(ico,name) VALUES(?,?)')->execute([$ico,$name]);
            $id = (int)$pdo->lastInsertId();
        }
        clubSubjectAudit($pdo, 'subject', $id, $actor, $reason, $before, ['id' => $id,'ico' => $ico,'name' => $name]);
        return $id;
    });
}

function clubSubjectSaveSection(PDO $pdo, int $actor, int $id, int $subject, string $name, string $reason): int
{
    $name = clubSubjectText($name, 160, 'Název oddílu');
    $reason = clubSubjectText($reason, 1000, 'Důvod');
    return clubSubjectTransaction($pdo, $actor, static function () use ($pdo, $actor, $id, $subject, $name, $reason): int {
        $q = $pdo->prepare('SELECT id FROM club_subjects WHERE id=?');
        $q->execute([$subject]);
        if (!$q->fetchColumn()) {
            throw new DomainException('Subjekt neexistuje.');
        }
        $q = $pdo->prepare('SELECT * FROM club_subject_sections WHERE id=?');
        $q->execute([$id]);
        $before = $q->fetch(PDO::FETCH_ASSOC) ?: [];
        if ($id > 0 && (!$before || (int)$before['subject_id'] !== $subject)) {
            throw new DomainException('Oddíl neexistuje v tomto subjektu. Nelze přesouvat historickou identitu oddílu.');
        }
        $q = $pdo->prepare('SELECT id FROM club_subject_sections WHERE subject_id=? AND name=? AND id<>?');
        $q->execute([$subject,$name,$id]);
        if ($q->fetchColumn()) {
            throw new DomainException('Oddíl tohoto názvu již existuje.');
        }
        if ($id > 0) {
            $pdo->prepare('UPDATE club_subject_sections SET name=? WHERE id=?')->execute([$name,$id]);
        } else {
            $pdo->prepare('INSERT INTO club_subject_sections(subject_id,name) VALUES(?,?)')->execute([$subject,$name]);
            $id = (int)$pdo->lastInsertId();
        }
        clubSubjectAudit($pdo, 'section', $id, $actor, $reason, $before, ['id' => $id,'subject_id' => $subject,'name' => $name]);
        return $id;
    });
}

/** Read one consistent collection; no materialized membership or runtime schema writes. */
function clubSubjectContext(PDO $pdo, ?array $personIds = null): array
{
    $data = ['subjects' => [], 'sections' => [], 'rules' => [], 'rosters' => [], 'manual' => [], 'primary' => []];
    foreach ($pdo->query('SELECT id,ico,name FROM club_subjects ORDER BY name,id')->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $data['subjects'][(int)$row['id']] = $row;
    }
    foreach ($pdo->query('SELECT id,subject_id,name FROM club_subject_sections ORDER BY name,id')->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $data['sections'][(int)$row['id']] = $row;
    }
    foreach ($pdo->query('SELECT * FROM club_subject_roster_rules ORDER BY effective_on,id')->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $data['rules'][(int)$row['team_id']][] = $row;
    }
    $queries = [
        'rosters' => 'SELECT m.id,m.sportovec_id,m.team_id,m.valid_from,m.valid_to,m.status,t.name AS team_name
            FROM club_roster_members m JOIN club_teams t ON t.id=m.team_id
            WHERE t.team_kind=\'roster\' AND m.status<>\'cancelled\' AND (m.status<>\'removed\' OR m.valid_to IS NOT NULL)',
        'manual' => 'SELECT m.* FROM club_subject_manual_events m WHERE 1=1',
        'primary' => 'SELECT m.* FROM club_subject_primary_events m WHERE 1=1',
    ];
    $chunks = $personIds === null ? [null] : array_chunk(array_values(array_unique(array_filter(array_map('intval', $personIds)))), 400);
    foreach ($queries as $key => $query) {
        foreach ($chunks as $chunk) {
            $sql = $query;
            if ($chunk !== null) {
                $sql .= ' AND m.sportovec_id IN ('.implode(',', array_fill(0, count($chunk), '?')).')';
            }
            $sql .= $key === 'rosters' ? ' ORDER BY m.valid_from,m.id' : ' ORDER BY m.effective_on,m.id';
            $q = $pdo->prepare($sql);
            $q->execute($chunk ?? []);
            foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $data[$key][(int)$row['sportovec_id']][] = $row;
            }
        }
    }
    // Legacy reactivations/rollovers could overwrite a former period in place.
    // Recover only complete, bounded snapshots with matching member/team/person IDs.
    foreach ($chunks as $chunk) {
        $sql = "SELECT e.id AS event_id,e.before_json,m.id,m.sportovec_id,m.team_id,t.name AS team_name
            FROM club_roster_events e JOIN club_roster_members m ON m.id=e.roster_member_id AND m.team_id=e.team_id
            JOIN club_teams t ON t.id=m.team_id WHERE t.team_kind='roster'
            AND e.action IN ('reactivate_member','rollover_add_member') AND e.before_json IS NOT NULL";
        if ($chunk !== null) {
            $sql .= ' AND m.sportovec_id IN ('.implode(',', array_fill(0, count($chunk), '?')).')';
        }
        $q = $pdo->prepare($sql.' ORDER BY e.id');
        $q->execute($chunk ?? []);
        foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $event) {
            $b = json_decode($event['before_json'], true);
            if (!is_array($b) || (int)($b['id'] ?? 0) !== (int)$event['id']
                || (int)($b['sportovec_id'] ?? 0) !== (int)$event['sportovec_id']
                || (int)($b['team_id'] ?? 0) !== (int)$event['team_id']
                || !in_array($b['status'] ?? '', ['active','removed'], true)
                || !is_string($b['valid_from'] ?? null) || !is_string($b['valid_to'] ?? null)) {
                continue;
            }
            try {
                $from = clubSubjectDate($b['valid_from']);
                $to = clubSubjectDate($b['valid_to']);
            } catch (InvalidArgumentException $e) {
                continue;
            }
            if ($from > $to) {
                continue;
            }
            $person = (int)$event['sportovec_id'];
            $row = ['id' => $event['id'],'sportovec_id' => $person,'team_id' => $event['team_id'],
                'team_name' => $event['team_name'],'valid_from' => $from,'valid_to' => $to,'status' => $b['status']];
            $duplicate = false;
            foreach ($data['rosters'][$person] ?? [] as $r) {
                if ((int)$r['team_id'] === (int)$row['team_id'] && $r['valid_from'] === $from && $r['valid_to'] === $to) {
                    $duplicate = true;
                    break;
                }
            }
            if (!$duplicate) {
                $data['rosters'][$person][] = $row;
            }
        }
    }
    return $data;
}

/** Normalize rules to nonoverlapping effective intervals, including explicit unmappings. */
function clubSubjectRules(array $events): array
{
    $byDate = [];
    foreach ($events as $row) {
        $byDate[$row['effective_on']] = $row;
    }
    ksort($byDate);
    $rows = array_values($byDate);
    foreach ($rows as $i => &$row) {
        $row['valid_from'] = $row['effective_on'];
        $row['valid_to'] = isset($rows[$i + 1]) ? clubSubjectPreviousDay($rows[$i + 1]['effective_on']) : null;
    }
    unset($row);
    return $rows;
}

function clubSubjectOn(array $period, string $date): bool
{
    return $period['valid_from'] <= $date && ($period['valid_to'] === null || $period['valid_to'] >= $date);
}

function clubSubjectFingerprint(array $ctx, int $person, string $date): string
{
    return hash('sha256', json_encode([$date,$ctx['subjects'],$ctx['sections'],$ctx['rules'],
        $ctx['rosters'][$person] ?? [],$ctx['manual'][$person] ?? [],$ctx['primary'][$person] ?? []], JSON_THROW_ON_ERROR));
}

/**
 * Sweep effective dates, keeping the previous valid primary. Simultaneous ambiguous
 * candidates are a review proposal, never an active membership/grant row.
 * The current source periods remain authoritative and auditable.
 */
function clubSubjectProject(array $ctx, int $person, string $date): array
{
    $date = clubSubjectDate($date);
    $rosters = $ctx['rosters'][$person] ?? [];
    $manual = $ctx['manual'][$person] ?? [];
    $primaryEvents = $ctx['primary'][$person] ?? [];
    $auto = [];
    $dates = [$date => true];
    $addPeriod = static function (array $p) use (&$dates, $date): void {
        if ($p['valid_from'] <= $date) {
            $dates[$p['valid_from']] = true;
        }
        if ($p['valid_to'] !== null && $p['valid_to'] < $date) {
            $dates[clubSubjectNextDay($p['valid_to'])] = true;
        }
    };
    foreach ($rosters as $r) {
        $addPeriod($r);
        foreach (clubSubjectRules($ctx['rules'][(int)$r['team_id']] ?? []) as $rule) {
            if ($rule['subject_id'] === null) {
                continue;
            }
            $from = max($r['valid_from'], $rule['valid_from']);
            $ends = array_values(array_filter([$r['valid_to'],$rule['valid_to']], static fn ($v) => $v !== null));
            $to = $ends ? min($ends) : null;
            if ($to !== null && $from > $to) {
                continue;
            }
            $p = ['subject_id' => (int)$rule['subject_id'],'section_id' => (int)($rule['section_id'] ?? 0),
                'team_id' => (int)$r['team_id'],'team_name' => $r['team_name'],'valid_from' => $from,'valid_to' => $to];
            $auto[] = $p;
            $addPeriod($p);
        }
    }
    foreach ([$manual,$primaryEvents] as $events) {
        foreach ($events as $ev) {
            if ($ev['effective_on'] <= $date) {
                $dates[$ev['effective_on']] = true;
            }
        }
    }
    ksort($dates);
    $days = array_keys($dates);
    $overrides = [];
    $primary = 0;
    $history = [];
    $seen = [];
    $manualPos = 0;
    $primaryPos = 0;
    $current = [];
    $candidates = [];
    foreach ($days as $i => $day) {
        while (isset($manual[$manualPos]) && $manual[$manualPos]['effective_on'] <= $day) {
            $ev = $manual[$manualPos++];
            $overrides[(int)$ev['subject_id']][(int)($ev['section_id'] ?? 0)] = $ev['mode'];
        }
        $explicit = null;
        while (isset($primaryEvents[$primaryPos]) && $primaryEvents[$primaryPos]['effective_on'] <= $day) {
            $explicit = (int)($primaryEvents[$primaryPos++]['subject_id'] ?? 0);
        }
        $candidates = [];
        foreach ($auto as $p) {
            if (!clubSubjectOn($p, $day)) {
                continue;
            }
            $s = $p['subject_id'];
            $candidates[$s] ??= ['sections' => [], 'teams' => []];
            $candidates[$s]['teams'][$p['team_id']] = $p['team_name'];
            if ($p['section_id']) {
                $candidates[$s]['sections'][$p['section_id']] = true;
            }
        }
        foreach ($overrides as $s => $modes) {
            foreach ($modes as $sec => $mode) {
                if ($sec === 0) {
                    continue;
                }
                if ($mode === 'include') {
                    $candidates[$s] ??= ['sections' => [], 'teams' => []];
                    $candidates[$s]['sections'][$sec] = true;
                } elseif ($mode === 'exclude') {
                    unset($candidates[$s]['sections'][$sec]);
                }
            }
            if (($modes[0] ?? 'auto') === 'include') {
                $candidates[$s] ??= ['sections' => [], 'teams' => []];
            } elseif (($modes[0] ?? 'auto') === 'exclude') {
                unset($candidates[$s]);
            }
        }
        if ($explicit !== null) {
            $primary = isset($candidates[$explicit]) ? $explicit : 0;
        }
        if (!isset($candidates[$primary])) {
            $primary = count($candidates) === 1 ? (int)array_key_first($candidates) : 0;
        }
        $end = isset($days[$i + 1]) ? clubSubjectPreviousDay($days[$i + 1]) : $date;
        $current = [];
        foreach ($candidates as $s => $candidate) {
            $state = $primary ? 'active' : 'review';
            $sections = array_map('intval', array_keys($candidate['sections']));
            sort($sections);
            ksort($candidate['teams']);
            $row = ['subject_id' => (int)$s,'status' => $state,'primary' => $primary === $s,
                'sections' => $sections,'teams' => $candidate['teams'],'valid_from' => $day,'valid_to' => $end];
            $current[$s] = $row;
            $index = $seen[$s] ?? null;
            $previous = $index === null ? null : $history[$index];
            if ($previous && clubSubjectNextDay($previous['valid_to']) === $day
                && $previous['status'] === $row['status'] && $previous['primary'] === $row['primary']
                && $previous['sections'] === $row['sections'] && $previous['teams'] === $row['teams']) {
                $history[$index]['valid_to'] = $end;
            } else {
                $seen[$s] = count($history);
                $history[] = $row;
            }
        }
    }
    $archived = [];
    foreach ($history as $row) {
        if ($row['status'] === 'active' && !isset($current[$row['subject_id']])) {
            $archived[$row['subject_id']] = $row;
        }
    }
    $activeRosters = array_values(array_filter($rosters, static fn ($r) => clubSubjectOn($r, $date)));
    $mapped = [];
    foreach ($auto as $row) {
        if (clubSubjectOn($row, $date)) {
            $mapped[$row['team_id']] = true;
        }
    }
    $unmapped = array_values(array_filter($activeRosters, static fn ($r) => !isset($mapped[(int)$r['team_id']])));
    $status = $primary ? 'active' : ($current || $unmapped ? 'review' : ($archived ? 'archived' : 'none'));
    return ['person_id' => $person,'status' => $status,'primary' => $primary,'current' => $current,'archived' => $archived,
        'history' => $history,'overrides' => $overrides,'area_active' => (bool)$activeRosters,'unmapped' => $unmapped,
        'rosters' => $rosters,'revision' => clubSubjectFingerprint($ctx, $person, $date)];
}

/** Mapping preview fingerprint includes the exact source rows and existing rule history. */
function clubSubjectMappingPreview(PDO $pdo, int $team, ?int $subject, ?int $section, string $date): array
{
    $date = clubSubjectDate($date);
    $q = $pdo->prepare("SELECT id,name,team_kind FROM club_teams WHERE id=? AND team_kind='roster'");
    $q->execute([$team]);
    $roster = $q->fetch(PDO::FETCH_ASSOC);
    if (!$roster) {
        throw new DomainException('Vyberte skutečnou soupisku, nikoli organizační skupinu.');
    }
    $ctx = clubSubjectContext($pdo, []);
    if ($subject !== null && !isset($ctx['subjects'][$subject])) {
        throw new DomainException('Subjekt neexistuje.');
    }
    if ($section !== null && (!isset($ctx['sections'][$section]) || (int)$ctx['sections'][$section]['subject_id'] !== $subject)) {
        throw new DomainException('Oddíl nepatří vybranému subjektu.');
    }
    $q = $pdo->prepare("SELECT id,sportovec_id,status,valid_from,valid_to FROM club_roster_members WHERE team_id=? ORDER BY id");
    $q->execute([$team]);
    $rows = $q->fetchAll(PDO::FETCH_ASSOC);
    $count = [];
    foreach ($rows as $r) {
        if ($r['status'] !== 'cancelled' && ($r['status'] !== 'removed' || $r['valid_to'] !== null)
            && clubSubjectOn($r, $date)) {
            $count[(int)$r['sportovec_id']] = true;
        }
    }
    $ids = array_values(array_unique(array_map('intval', array_column($rows, 'sportovec_id'))));
    $ctx = clubSubjectContext($pdo, $ids);
    $after = $ctx;
    $after['rules'][$team][] = ['id' => PHP_INT_MAX,'team_id' => $team,'subject_id' => $subject,'section_id' => $section,'effective_on' => $date];
    usort($after['rules'][$team], static fn ($a, $b) => [$a['effective_on'],(int)$a['id']] <=> [$b['effective_on'],(int)$b['id']]);
    $reference = max($date, clubSubjectToday());
    $preserve = [];
    $conflicts = 0;
    $changed = 0;
    foreach ($ids as $person) {
        $old = clubSubjectProject($ctx, $person, $reference);
        $new = clubSubjectProject($after, $person, $reference);
        if ($old['current'] !== $new['current']) {
            $changed++;
        }
        if ($old['primary'] && $old['primary'] !== $new['primary'] && isset($new['current'][$old['primary']])) {
            $preserve[$person] = $old['primary'];
        } elseif ($new['status'] === 'review') {
            $conflicts++;
        }
    }
    $fingerprint = hash('sha256', json_encode([$team,$subject,$section,$date,$rows,$ctx,$reference], JSON_THROW_ON_ERROR));
    return ['team' => $roster,'count' => count($count),'fingerprint' => $fingerprint,'date' => $date,'subject' => $subject,'section' => $section,
        'changed' => $changed,'conflicts' => $conflicts,'preserve' => $preserve,'reference' => $reference];
}

function clubSubjectSaveMapping(PDO $pdo, int $actor, int $team, ?int $subject, ?int $section, string $date, string $reason, string $fingerprint): void
{
    $reason = clubSubjectText($reason, 1000, 'Důvod');
    clubSubjectTransaction($pdo, $actor, static function () use ($pdo, $actor, $team, $subject, $section, $date, $reason, $fingerprint): void {
        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $q = $pdo->prepare('SELECT id FROM club_teams WHERE id=? FOR UPDATE');
            $q->execute([$team]);
            $q->fetchColumn();
        }
        $preview = clubSubjectMappingPreview($pdo, $team, $subject, $section, $date);
        if (!hash_equals($preview['fingerprint'], $fingerprint)) {
            throw new DomainException('Náhled mapování již neplatí. Obnovte jej.');
        }
        $pdo->prepare('INSERT INTO club_subject_roster_rules(team_id,subject_id,section_id,effective_on,actor_trainer_id,reason)
            VALUES(?,?,?,?,?,?)')->execute([$team,$subject,$section,$date,$actor,$reason]);
        $q = $pdo->prepare('INSERT INTO club_subject_primary_events(sportovec_id,subject_id,effective_on,actor_trainer_id,reason)
            VALUES(?,?,?,?,?)');
        foreach ($preview['preserve'] as $person => $primary) {
            $q->execute([$person,$primary,$preview['reference'],$actor,mb_substr('Zachování platného primárního subjektu při mapování: '.$reason, 0, 1000)]);
        }
    });
}

/** Explicit decisions replace only the requested modes, never rewrite history. */
function clubSubjectSavePerson(PDO $pdo, int $actor, int $person, string $date, array $modes, array $sectionModes, int $primary, string $reason, string $revision): array
{
    $date = clubSubjectDate($date);
    // Historical views are read-only; past mapping is separately previewed.
    if ($date !== clubSubjectToday()) {
        throw new DomainException('Ruční rozhodnutí ukládejte k dnešnímu dni; historii nelze přepsat.');
    }
    $reason = clubSubjectText($reason, 1000, 'Důvod');
    return clubSubjectTransaction($pdo, $actor, static function () use ($pdo, $actor, $person, $date, $modes, $sectionModes, $primary, $reason, $revision): array {
        $q = $pdo->prepare('SELECT id FROM sportovci WHERE id=?'.($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : ''));
        $q->execute([$person]);
        if (!$q->fetchColumn()) {
            throw new DomainException('Osoba neexistuje.');
        }
        $ctx = clubSubjectContext($pdo, [$person]);
        $before = clubSubjectProject($ctx, $person, $date);
        if (!hash_equals($before['revision'], $revision)) {
            throw new DomainException('Členství nebo soupiska se změnily. Obnovte formulář.');
        }
        $changes = [];
        foreach ($modes as $subject => $mode) {
            $subject = (int)$subject;
            if (!isset($ctx['subjects'][$subject]) || !in_array($mode, ['auto','include','exclude'], true)) {
                throw new DomainException('Neplatné ruční členství.');
            }
            if (($before['overrides'][$subject][0] ?? 'auto') !== $mode) {
                $changes[] = [$subject,null,$mode];
            }
        }
        foreach ($sectionModes as $section => $mode) {
            $section = (int)$section;
            if (!isset($ctx['sections'][$section]) || !in_array($mode, ['auto','include','exclude'], true)) {
                throw new DomainException('Neplatné ruční členství oddílu.');
            }
            $subject = (int)$ctx['sections'][$section]['subject_id'];
            if (($before['overrides'][$subject][$section] ?? 'auto') !== $mode) {
                $changes[] = [$subject,$section,$mode];
            }
        }
        $q = $pdo->prepare('INSERT INTO club_subject_manual_events(sportovec_id,subject_id,section_id,mode,effective_on,actor_trainer_id,reason)
            VALUES(?,?,?,?,?,?,?)');
        foreach ($changes as [$subject,$section,$mode]) {
            $q->execute([$person,$subject,$section,$mode,$date,$actor,$reason]);
        }
        $after = clubSubjectProject(clubSubjectContext($pdo, [$person]), $person, $date);
        if ($primary === 0 && count($after['current']) === 1) {
            $primary = (int)array_key_first($after['current']);
        }
        if ($primary === 0 && $after['primary']) {
            $primary = $after['primary'];
        }
        if (($after['current'] && !isset($after['current'][$primary])) || (!$after['current'] && $primary !== 0)) {
            throw new DomainException('Aktivní členství vyžaduje právě jeden platný primární subjekt. Vyberte jej.');
        }
        if ($primary !== $before['primary'] || ($primary > 0 && $before['status'] === 'review') || $changes) {
            $pdo->prepare('INSERT INTO club_subject_primary_events(sportovec_id,subject_id,effective_on,actor_trainer_id,reason)
                VALUES(?,?,?,?,?)')->execute([$person,$primary ?: null,$date,$actor,$reason]);
        }
        $result = clubSubjectProject(clubSubjectContext($pdo, [$person]), $person, $date);
        if ($result['current'] && !$result['primary']) {
            throw new DomainException('Členství bez primárního subjektu nebylo uloženo.');
        }
        return $result;
    });
}

/** Export rows distinguish active legal affiliation, archives and primary-only grant preparation. */
function clubSubjectExportRows(array $people, array $ctx, string $date, string $kind, int $subject = 0): Generator
{
    if (!in_array($kind, ['active','archived','grant'], true)) {
        throw new InvalidArgumentException('Neplatný export.');
    }
    foreach ($people as $person) {
        $p = clubSubjectProject($ctx, (int)$person['id'], $date);
        if ($kind === 'grant' && $p['unmapped']) {
            continue;
        }
        $rows = $kind === 'archived' ? $p['archived'] : $p['current'];
        foreach ($rows as $sid => $row) {
            if (($subject && $sid !== $subject) || ($kind !== 'archived' && $row['status'] !== 'active')
                || ($kind === 'grant' && !$row['primary'])) {
                continue;
            }
            $sections = [];
            foreach ($row['sections'] as $sec) {
                $sections[] = $ctx['sections'][$sec]['name'] ?? '';
            }
            yield [$person['id'],$person['prijmeni'],$person['jmeno'],$ctx['subjects'][$sid]['name'],
                $ctx['subjects'][$sid]['ico'],implode(', ', $sections),$row['primary'] ? 'ano' : 'ne',
                $kind === 'archived' ? 'archivní' : 'aktivní',$row['valid_from'],$kind === 'archived' ? $row['valid_to'] : $date];
        }
    }
}

function clubSubjectCsvCell(mixed $value): string
{
    $value = (string)$value;
    // Spreadsheet formula injection protection; text IČO with leading zero is retained in CSV bytes.
    return preg_match('/^[\x00-\x20]*[=+@-]/', $value) || preg_match('/^[\t\r\n]/', $value) ? "'".$value : $value;
}
