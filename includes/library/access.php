<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/staff_access_management.php';

const KB_GROUPS = ['all' => 'Obecné','club' => 'Kroužek','young' => 'Závodní tým mladší','older' => 'Závodní tým starší','hlp' => 'High Level Performance'];
const KB_SPORTS = ['all' => 'Všechny disciplíny','mtb' => 'MTB','road' => 'Silnice','track' => 'Dráha','cx' => 'Cyklokros','movement' => 'Všeobecná pohybová příprava',
    'run' => 'Atletika','kids' => 'Cyklokroužek'];
const KB_AGES = ['all' => 'Všechny věkové kategorie','pre' => 'Předpřípravka','start' => 'Přípravka','young' => 'Mladší žáci','older' => 'Starší žáci',
    'cadet' => 'Kadeti','junior' => 'Junioři','adult' => 'Dospělí'];
const KB_FORMS = ['drill' => 'Cvičení','game' => 'Hra','lesson' => 'Lekce','rule' => 'Organizační pokyn','tool' => 'Pomůcka','index' => 'Rozcestník'];
const KB_TYPES = ['Článek trenéra','Klubová metodika'];
const KB_LOCKED = 'K plnému textu a přílohám tohoto článku nemáte přístup. Pokud je potřebujete k trénování, požádejte šéfredaktora o rozšíření přístupu.';

function kbFlag(string $key): bool
{
    return in_array(defined($key) ? constant($key) : getenv($key), [1,'1',true], true);
}

function kbQuery(PDO $db, string $sql, array $params = []): PDOStatement
{
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

function kbCheck(bool $ok, string $error = 'Tato položka není dostupná.'): void
{
    if (!$ok) {
        throw new DomainException($error);
    }
}

function kbJson(array $value): string
{
    return json_encode($value, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

function kbAudit(PDO $db, int $actor, string $event, int $target, array $details = []): void
{
    kbQuery($db, 'INSERT INTO kb_audit (actor,event,target,details,happened) VALUES (?,?,?,?,?)', [$actor,$event,$target,kbJson($details),time()]);
}

function kbCoaches(PDO $db, int $id = 0): array
{
    $sql = "SELECT t.id,t.jmeno,t.session_version,COALESCE(k.chief,0) chief,COALESCE(k.revision,0) revision,COALESCE(k.audiences,'[]') audiences
        FROM treneri t JOIN staff_user_positions p ON p.trainer_id=t.id AND p.position_code='coach'
        JOIN staff_positions s ON s.code=p.position_code AND s.active=1
        LEFT JOIN kb_access k ON k.trainer_id=t.id WHERE t.aktivni=1";
    $rows = kbQuery($db, $sql . ($id ? ' AND t.id=?' : ' ORDER BY t.jmeno') . staffAccessLockClause($db), $id ? [$id] : []);
    $result = [];
    foreach ($rows->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $row['groups'] = array_merge(['all'], json_decode($row['audiences'], true, 16, JSON_THROW_ON_ERROR));
        $result[(int)$row['id']] = $row;
    }
    return $result;
}

function kbActor(PDO $db): array
{
    $id = (int)($_SESSION['trener_id'] ?? 0);
    kbCheck(kbFlag('KIS_LIBRARY') && $id > 0 && staffActivePositionIs('coach'));
    $user = kbCoaches($db, $id)[$id] ?? null;
    kbCheck($user && (int)$user['session_version'] === (int)($_SESSION['trener_session_version'] ?? -1));
    return $user;
}

function kbOptions(mixed $values, array $allowed): array
{
    kbCheck(is_array($values));
    $result = [];
    foreach ($values as $v) {
        kbCheck(is_string($v) && isset($allowed[$v]), 'Zkontrolujte výběr a přidělené skupiny.');
        $result[$v] = $v;
    }
    return array_values($result);
}

function kbAssign(PDO $db, int $target, int $revision, ?bool $chief, array $groups, string $reason = ''): void
{
    staffAccessTransaction($db, static function () use ($db, $target, $revision, $chief, $groups, $reason): void {
        $actor = (int)($_SESSION['trener_id'] ?? 0);
        kbCheck(kbFlag('KIS_LIBRARY') && $target > 0);
        if ($chief !== null) {
            staffAccessActor($db, $actor, true);
            kbCheck($target !== $actor && mb_strlen(trim($reason)) >= 5, 'Pověření vyžaduje jiného správce a důvod.');
        } else {
            kbCheck((bool)kbActor($db)['chief']);
        }
        $people = kbCoaches($db);
        $old = $people[$target] ?? null;
        kbCheck($old && (int)$old['revision'] === $revision, 'Přístup se změnil. Obnovte seznam trenérů.');
        if ($chief === false && $old['chief']) {
            kbCheck(count(array_filter(array_column($people, 'chief'))) > 1, 'Nejprve pověřte dalšího šéfredaktora.');
        }
        $roles = $chief === null ? kbOptions($groups, array_diff_key(KB_GROUPS, ['all' => 1])) : array_slice($old['groups'], 1);
        $values = [(int)($chief ?? $old['chief']),kbJson($roles),$revision + 1,$target];
        kbQuery($db, $revision ? 'UPDATE kb_access SET chief=?,audiences=?,revision=? WHERE trainer_id=?'
            : 'INSERT INTO kb_access(chief,audiences,revision,trainer_id) VALUES(?,?,?,?)', $values);
        kbAudit($db, $actor, $chief === null ? 'groups' : 'chief', $target, [
            'before' => [$old['chief'],$old['groups']], 'after' => [$values[0],$roles], 'reason' => $reason,
        ]);
    });
}

// A rollout may still be awaiting the migration, or the feature may be switched off.
function kbStaffGrant(PDO $db, int $id): ?array
{
    try {
        return kbQuery($db, 'SELECT * FROM kb_access WHERE trainer_id=?'.staffAccessLockClause($db), [$id])->fetch(PDO::FETCH_ASSOC) ?: null;
    } catch (PDOException $error) {
        if ($error->getCode() === '42S02' || str_contains($error->getMessage(), 'no such table: kb_access')) {
            return null;
        }
        throw $error;
    }
}

function kbEndAccess(PDO $db, int $id, int $actor): void
{
    $grant = kbStaffGrant($db, $id);
    if ($grant && ($grant['chief'] || $grant['audiences'] !== '[]')) {
        kbQuery($db, "UPDATE kb_access SET chief=0,audiences='[]',revision=revision+1 WHERE trainer_id=?", [$id]);
        kbAudit($db, $actor, 'revoked', $id, $grant);
    }
}
