<?php

declare(strict_types=1);

function uxUatQuery(PDO $db, string $sql, array $values = []): PDOStatement
{
    $q = $db->prepare($sql);
    $q->execute($values);
    return $q;
}

function uxUatPrepare(PDO $db, string $tag, array $hashes, int $actor, string $state, int $delay = 150): array
{
    if (!preg_match('/^ux[0-9]{6,20}$/D', $tag) || $actor < 1 || file_exists($state)) {
        throw new RuntimeException('Invalid fixture.');
    }
    foreach (['parent', 'athlete'] as $name) {
        if (password_get_info($hashes[$name])['algoName'] !== 'bcrypt') {
            throw new RuntimeException('Invalid temporary credential.');
        }
    }
    $now = new DateTimeImmutable('now', new DateTimeZone('Europe/Prague'));
    $start = $now->modify("+$delay seconds");
    $later = $start->modify('+30 minutes');
    $date = $now->format('Y-m-d');
    if ($later->modify('+10 minutes')->format('Y-m-d') !== $date) {
        throw new RuntimeException('Too close to midnight.');
    }
    $email = $tag . '@example.invalid';
    $label = 'TEST - ' . $tag;
    $code = 'TEST-' . $tag;
    $db->beginTransaction();
    try {
        $collision = uxUatQuery($db, "SELECT
            EXISTS(SELECT 1 FROM verejni_uzivatele WHERE email=?) OR EXISTS(SELECT 1 FROM child_access_accounts WHERE login_key=?)
            OR EXISTS(SELECT 1 FROM sportovci WHERE prijmeni=?) OR EXISTS(SELECT 1 FROM club_teams WHERE code=? OR standing_code=?)
            OR EXISTS(SELECT 1 FROM planovane_treninky WHERE nazev IN (?,?))", [$email,$tag,$label,$code,$code,$label . ' A',$label . ' B']);
        if ((int)$collision->fetchColumn() !== 0) {
            throw new RuntimeException('Fixture already exists.');
        }
        uxUatQuery($db, "INSERT INTO verejni_uzivatele(jmeno,prijmeni,email,heslo_hash,email_overeno,aktivni,session_version)
            VALUES('Rodic',?,?,?,1,1,1)", [$label,$email,$hashes['parent']]);
        $parent = (int)$db->lastInsertId();
        uxUatQuery($db, "INSERT INTO sportovci(jmeno,prijmeni,narozeni,email,telefon,hash,uci,stav_clenstvi)
            VALUES('Sportovec',?,'2012-01-01','','',?,0,'aktivni')", [$label,bin2hex(random_bytes(24))]);
        $person = (int)$db->lastInsertId();
        uxUatQuery(
            $db,
            "INSERT INTO account_person_roles(account_id,sportovec_id,relation_role,status,source,valid_from,
            valid_to,created_by_trainer_id,approved_by_trainer_id,decision_note)
            VALUES(?,?,'guardian','approved','admin',CURRENT_TIMESTAMP,DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 25 MINUTE),?,?,?)",
            [$parent,$person,$actor,$actor,$label]
        );
        uxUatQuery($db, "INSERT INTO child_access_accounts(sportovec_id,login_name,login_key,password_hash,active,session_version,
            password_changed_at,created_by_trainer_id) VALUES(?,?,?,?,1,1,CURRENT_TIMESTAMP,?)", [$person,$tag,$tag,$hashes['athlete'],$actor]);
        $access = (int)$db->lastInsertId();
        uxUatQuery($db, "INSERT INTO club_teams(season_id,code,standing_code,name,discipline,age_label,status,created_by_trainer_id,team_kind,activity_kind)
            VALUES(NULL,?,?,?,'TEST','TEST','active',?,'roster','unclassified')", [$code,$code,$label,$actor]);
        $team = (int)$db->lastInsertId();
        uxUatQuery($db, "INSERT INTO club_roster_members(team_id,sportovec_id,status,source,valid_from,valid_to,created_by_trainer_id)
            VALUES(?,?,'active','admin',?,?,?)", [$team,$person,$date,$date,$actor]);
        $member = (int)$db->lastInsertId();
        $plans = [];
        foreach (['A' => $start, 'B' => $later] as $letter => $when) {
            uxUatQuery($db, "INSERT INTO planovane_treninky(trener_id,datum,cas_od,cas_do,nazev,kategorie,popis,stav,je_verejny)
                VALUES(?,?,?,?,?,'draha',?,'planovany',0)", [
                $actor,$date,$when->format('H:i:s'),$when->modify('+10 minutes')->format('H:i:s'),$label . ' ' . $letter,$label,
            ]);
            $plan = (int)$db->lastInsertId();
            $plans[] = $plan;
            uxUatQuery($db, "INSERT INTO training_roster_links(plan_id,team_id,target_date,team_code_snapshot,team_name_snapshot,created_by_trainer_id)
                VALUES(?,?,?,?,?,?)", [$plan,$team,$date,$code,$label,$actor]);
            uxUatQuery($db, "INSERT INTO training_roster_expected(link_id,sportovec_id,roster_member_id,member_valid_from_snapshot,member_valid_to_snapshot)
                VALUES(?,?,?,?,?)", [(int)$db->lastInsertId(),$person,$member,$date,$date]);
        }
        $record = compact('tag', 'parent', 'person', 'access', 'team', 'plans', 'member');
        $json = json_encode($record, JSON_THROW_ON_ERROR);
        if (file_put_contents($state, $json, LOCK_EX) !== strlen($json)) {
            throw new RuntimeException('Could not retain cleanup scope.');
        }
        $db->commit();
        return ['tag' => $tag, 'start' => $start->getTimestamp()];
    } catch (Throwable $e) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        throw $e;
    }
}

function uxUatClose(PDO $db, string $tag, string $state): array
{
    if (!preg_match('/^ux[0-9]{6,20}$/D', $tag) || !is_file($state)) {
        throw new RuntimeException('Cleanup scope missing.');
    }
    $ids = json_decode((string)file_get_contents($state), true, 16, JSON_THROW_ON_ERROR);
    if ($ids['tag'] !== $tag || count($ids['plans']) !== 2) {
        throw new RuntimeException('Scope mismatch.');
    }
    $label = 'TEST - ' . $tag;
    $email = $tag . '@example.invalid';
    $code = 'TEST-' . $tag;
    $parent = $ids['parent'];
    $person = $ids['person'];
    $team = $ids['team'];
    $access = $ids['access'];
    $db->beginTransaction();
    try {
        $scope = uxUatQuery($db, "SELECT v.id FROM verejni_uzivatele v
            JOIN account_person_roles r ON r.account_id=v.id AND r.sportovec_id=? AND r.decision_note=?
            JOIN sportovci s ON s.id=r.sportovec_id AND s.prijmeni=?
            JOIN child_access_accounts a ON a.sportovec_id=s.id AND a.id=? AND a.login_key=?
            JOIN club_roster_members m ON m.sportovec_id=s.id AND m.id=?
            JOIN club_teams t ON t.id=m.team_id AND t.id=? AND t.code=? AND t.standing_code=? AND t.name=?
            WHERE v.id=? AND v.email=? AND v.prijmeni=? AND v.trener_id IS NULL FOR UPDATE", [
            $person,$label,$label,$access,$tag,$ids['member'],$team,$code,$code,$label,$parent,$email,$label,
        ]);
        if (count($scope->fetchAll(PDO::FETCH_COLUMN)) !== 1) {
            throw new RuntimeException('Inconsistent identity.');
        }
        $plans = uxUatQuery(
            $db,
            "SELECT p.id FROM planovane_treninky p JOIN training_roster_links l ON l.plan_id=p.id
            WHERE l.team_id=? AND l.team_code_snapshot=? AND p.id IN (?,?) AND p.nazev IN (?,?) AND p.popis=? AND p.je_verejny=0 FOR UPDATE",
            [$team,$code,...$ids['plans'],$label . ' A',$label . ' B',$label]
        );
        if (count(array_unique($plans->fetchAll(PDO::FETCH_COLUMN))) !== 2) {
            throw new RuntimeException('Inconsistent plans.');
        }
        uxUatQuery(
            $db,
            "UPDATE verejni_uzivatele SET aktivni=0,session_version=session_version+1,heslo_hash=? WHERE id=? AND aktivni=1",
            [password_hash(bin2hex(random_bytes(30)), PASSWORD_DEFAULT),$parent]
        );
        uxUatQuery(
            $db,
            "UPDATE child_access_accounts SET active=0,session_version=session_version+1,password_hash=? WHERE id=? AND active=1",
            [password_hash(bin2hex(random_bytes(30)), PASSWORD_DEFAULT),$access]
        );
        uxUatQuery($db, "UPDATE account_person_roles SET status='revoked',valid_to=CURRENT_TIMESTAMP
            WHERE account_id=? AND sportovec_id=? AND decision_note=? AND status='approved'", [$parent,$person,$label]);
        uxUatQuery($db, "UPDATE club_roster_members SET status='removed' WHERE id=? AND team_id=? AND sportovec_id=?", [$ids['member'],$team,$person]);
        uxUatQuery($db, "UPDATE club_teams SET status='closed' WHERE id=? AND code=?", [$team,$code]);
        uxUatQuery($db, "UPDATE planovane_treninky SET stav='zruseny' WHERE id IN (?,?) AND stav='planovany' AND popis=?", [...$ids['plans'],$label]);
        uxUatQuery($db, "UPDATE sportovci SET stav_clenstvi='archiv' WHERE id=? AND prijmeni=?", [$person,$label]);
        $db->commit();
        $active = uxUatQuery(
            $db,
            "SELECT
            EXISTS(SELECT 1 FROM verejni_uzivatele WHERE id=? AND aktivni=1) OR EXISTS(SELECT 1 FROM child_access_accounts WHERE id=? AND active=1)
            OR EXISTS(SELECT 1 FROM account_person_roles WHERE account_id=? AND status='approved')
            OR EXISTS(SELECT 1 FROM club_roster_members WHERE team_id=? AND status='active')
            OR EXISTS(SELECT 1 FROM club_teams WHERE id=? AND status='active')
            OR EXISTS(SELECT 1 FROM sportovci WHERE id=? AND stav_clenstvi<>'archiv')
            OR EXISTS(SELECT 1 FROM planovane_treninky WHERE id IN (?,?) AND stav<>'zruseny')",
            [$parent,$access,$parent,$team,$team,$person,...$ids['plans']]
        );
        $responses = uxUatQuery($db, 'SELECT COUNT(*) FROM training_rsvps WHERE plan_id IN (?,?)', $ids['plans']);
        if ((int)$active->fetchColumn() || (int)$responses->fetchColumn()) {
            throw new RuntimeException('Unexpected fixture state.');
        }
        return ['closed' => true, 'active' => 0, 'answers' => 0];
    } catch (Throwable $e) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        throw $e;
    }
}


/** Run only from the hosting provider's private deployment directory. */
function uxUatMain(string $tag, string $phase): array
{
    $host = 'kis.kovopraha.cz';
    $root = realpath($host);
    if (!$root || basename(__DIR__) !== '.kis-deploy' || basename(dirname(__DIR__)) !== 'data') {
        throw new RuntimeException('Unexpected target.');
    }
    putenv('APP_HOST=' . $host);
    $_SERVER['HTTP_HOST'] = $_SERVER['SERVER_NAME'] = $host;
    require $root . '/config.php';
    if (!defined('JE_LOKALNE') || JE_LOKALNE !== false) {
        throw new RuntimeException('Unexpected environment.');
    }
    $db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $state = __DIR__ . '/' . $tag . '.scope';
    if ($phase === 'close') {
        return uxUatClose($db, $tag, $state);
    }

    $release = json_decode((string)file_get_contents($root . '/var/deployment.json'), true, 16, JSON_THROW_ON_ERROR);
    $input = json_decode((string)file_get_contents(__DIR__ . '/' . $tag . '.hashes'), true, 16, JSON_THROW_ON_ERROR);
    if (($release['sha'] ?? null) !== '06ab3a0a9e1a312aa68955e8e58ad42b284f7a77'
        || $input['tag'] !== $tag || !is_int($input['end']) || $input['end'] < time() + 600 || $input['end'] > time() + 1800) {
        throw new RuntimeException('Release or approval window mismatch.');
    }
    $actor = (int)$db->query("SELECT id FROM treneri WHERE aktivni=1 AND LOWER(email) IN
        ('kis-superadmin-test@velocota.com','tester.spravce@velocota.com') ORDER BY id LIMIT 1")->fetchColumn();
    return uxUatPrepare($db, $tag, $input['hashes'], $actor, $state);
}

if (PHP_SAPI !== 'cli' || !preg_match('/^(ux[0-9]{6,20})-(prepare|close)\.php$/D', basename(__FILE__), $parts)) {
    return;
}

umask(0077);
ini_set('display_errors', '0');
ob_start();
try {
    $result = uxUatMain($parts[1], $parts[2]);
    ob_end_clean();
    echo json_encode($result, JSON_THROW_ON_ERROR) . PHP_EOL;
} catch (Throwable $e) {
    ob_end_clean();
    fwrite(STDERR, json_encode(['stage' => $parts[2], 'error' => get_class($e), 'line' => $e->getLine()]) . PHP_EOL);
    exit(1);
}
