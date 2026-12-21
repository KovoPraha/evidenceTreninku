<?php

declare (strict_types=1);
require_once __DIR__ . '/shop_checkout.php';
require_once __DIR__ . '/club_program_terms.php';
require_once __DIR__ . '/club_program_account_status.php';
require_once __DIR__ . '/roster_hierarchy.php';
require_once __DIR__ . '/club_program_read_context.php';
require_once __DIR__ . '/club_program_capacity.php';
final class ClubProgramException extends RuntimeException
{
}
function clubProgramLifecycleAvailable(PDO $pdo): bool
{
    if ((string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $statement = $pdo->prepare(('SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN '
    .
    '(\'club_program_offers\',\'club_program_enrollments\')'));
        $statement->execute();
        return (int) $statement->fetchColumn() === 2;
    }
    $statement = $pdo->query("SELECT COUNT(*) FROM sqlite_master WHERE type='table' AND name IN ('club_program_offers','club_program_enrollments')");
    return (int) $statement->fetchColumn() === 2;
}
function clubProgramRuntimeTableExists(PDO $pdo, string $table, ?ClubProgramReadContext $readContext = null): bool
{
    if (preg_match('/^[a-z0-9_]+$/D', $table) !== 1) {
        return false;
    }
    if ($readContext !== null) {
        return $readContext->tableExists($pdo, $table);
    }
    if ((string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $statement = $pdo->prepare('SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=?');
        $statement->execute([$table]);
        return (bool) $statement->fetchColumn();
    }
    $statement = $pdo->prepare("SELECT 1 FROM sqlite_master WHERE type='table' AND name=?");
    $statement->execute([$table]);
    return (bool) $statement->fetchColumn();
}
function clubProgramCode(string $value): string
{
    $value = strtoupper(trim($value));
    if (strlen($value) > 64 || preg_match('/^[A-Z0-9][A-Z0-9_-]{2,}$/D', $value) !== 1) {
        throw new InvalidArgumentException('Kód musí mít alespoň 3 znaky A–Z, 0–9, pomlčku nebo podtržítko.');
    }
    return $value;
}
function clubProgramText(string $value, int $max, string $label, bool $required = true): string
{
    $value = trim($value);
    if ($required && $value === '' || mb_strlen($value, 'UTF-8') > $max || preg_match('/[<>]/u', $value) === 1) {
        throw new InvalidArgumentException($label . ' nemá platný prostý text.');
    }
    return $value;
}
function clubProgramDate(string $value): string
{
    $value = trim($value);
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    if (!$date || $date->format('Y-m-d') !== $value) {
        throw new InvalidArgumentException('Datum musí mít formát RRRR-MM-DD.');
    }
    return $value;
}
function clubProgramSchoolYearStart(string $date): int
{
    $date = clubProgramDate($date);
    $year = (int) substr($date, 0, 4);
    return (int) substr($date, 5, 2) >= 8 ? $year : $year - 1;
}
function clubProgramSchoolYearLabel(string $date): string
{
    $year = clubProgramSchoolYearStart($date);
    return $year . '/' . substr((string) ($year + 1), -2);
}
/** @return array<string,mixed> */
function clubProgramCreate(PDO $pdo, int $actorId, string $code, string $name, string $description = ''): array
{
    $pdo->beginTransaction();
    try {
        $result = clubProgramCreateInTransaction($pdo, $actorId, $code, $name, $description);
        $pdo->commit();
        return $result;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($exception instanceof InvalidArgumentException || $exception instanceof ClubProgramException) {
            throw $exception;
        }
        throw new ClubProgramException('Program se nepodařilo založit bez částečného zápisu.', 0, $exception);
    }
}
/** @return array{id:int,changed:bool,status:string} */
function clubProgramUpdate(
    PDO $pdo,
    int $actorId,
    int $programId,
    string $name,
    string $description,
    string $reason,
    bool $confirmed
): array {
    $name = clubProgramText($name, 160, 'Název programu');
    $description = clubProgramText($description, 4000, 'Popis programu', false);
    $reason = clubProgramText($reason, 1000, 'Důvod úpravy');
    if ($actorId < 1 || $programId < 1 || !$confirmed) {
        throw new InvalidArgumentException('Úprava programu vyžaduje správce, důvod a potvrzení.');
    }
    $pdo->beginTransaction();
    try {
        $sql = 'SELECT * FROM club_programs WHERE id=?';
        if ((string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $sql .= ' FOR UPDATE';
        }
        $statement = $pdo->prepare($sql);
        $statement->execute([$programId]);
        $before = $statement->fetch(PDO::FETCH_ASSOC);
        if (!$before) {
            throw new ClubProgramException('Program nebyl nalezen.');
        }
        if ((string) $before['status'] === 'archived') {
            throw new ClubProgramException('Archivovaný program nelze upravovat.');
        }
        $changed = (string) $before['name'] !== $name || (string) ($before['description'] ?? '') !== $description;
        if ($changed) {
            $pdo->prepare('UPDATE club_programs SET name=?,description=? WHERE id=?')->execute([$name,

     $description !== '' ? $description : null, $programId]);
            $after = $before;
            $after['name'] = $name;
            $after['description'] = $description;
            $after['reason'] = $reason;
            clubProgramEvent($pdo, $programId, null, 'trainer', $actorId, 'update_program', $before, $after);
        }
        $pdo->commit();
        return ['id' => $programId, 'changed' => $changed, 'status' => (string) $before['status']];
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($exception instanceof InvalidArgumentException || $exception instanceof ClubProgramException) {
            throw $exception;
        }
        throw new ClubProgramException('Program se nepodařilo upravit bez částečného zápisu.', 0, $exception);
    }
}
/** @return array{id:int,changed:bool,status:string} */
function clubProgramArchive(PDO $pdo, int $actorId, int $programId, string $reason, bool $confirmed): array
{
    $reason = clubProgramText($reason, 1000, 'Důvod archivace');
    if ($actorId < 1 || $programId < 1 || !$confirmed) {
        throw new InvalidArgumentException('Archivace programu vyžaduje správce, důvod a potvrzení.');
    }
    $pdo->beginTransaction();
    try {
        $sql = 'SELECT * FROM club_programs WHERE id=?';
        if ((string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $sql .= ' FOR UPDATE';
        }
        $statement = $pdo->prepare($sql);
        $statement->execute([$programId]);
        $before = $statement->fetch(PDO::FETCH_ASSOC);
        if (!$before) {
            throw new ClubProgramException('Program nebyl nalezen.');
        }
        if ((string) $before['status'] === 'archived') {
            $pdo->commit();
            return ['id' => $programId, 'changed' => false, 'status' => 'archived'];
        }
        $active = $pdo->prepare("SELECT COUNT(*) FROM club_program_offers WHERE program_id=? AND status IN ('draft','active')");
        $active->execute([$programId]);
        if ((int) $active->fetchColumn() > 0) {
            throw new ClubProgramException('Nejprve uzavřete všechny pracovní a aktivní nabídky programu.');
        }
        $pdo->prepare("UPDATE club_programs SET status='archived' WHERE id=?")->execute([$programId]);
        $after = $before;
        $after['status'] = 'archived';
        $after['reason'] = $reason;
        clubProgramEvent($pdo, $programId, null, 'trainer', $actorId, 'archive_program', $before, $after);
        $pdo->commit();
        return ['id' => $programId, 'changed' => true, 'status' => 'archived'];
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($exception instanceof InvalidArgumentException || $exception instanceof ClubProgramException) {
            throw $exception;
        }
        throw new ClubProgramException('Program se nepodařilo archivovat bez částečného zápisu.', 0, $exception);
    }
}
function clubProgramColumnExists(PDO $pdo, string $table, string $column, ?ClubProgramReadContext $readContext = null): bool
{
    if (preg_match('/^[a-z0-9_]+$/D', $table) !== 1 || preg_match('/^[a-z0-9_]+$/D', $column) !== 1) {
        return false;
    }
    if ($readContext !== null) {
        return $readContext->columnExists($pdo, $table, $column);
    }
    if ((string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $statement = $pdo->prepare('SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?');
        $statement->execute([$table, $column]);
        return (bool) $statement->fetchColumn();
    }
    foreach ($pdo->query('PRAGMA table_info(' . $table . ')')->fetchAll(PDO::FETCH_ASSOC) as $row) {
        if ((string) $row['name'] === $column) {
            return true;
        }
    }
    return false;
}
/** @return array<string,mixed> */
function clubProgramCreateInTransaction(PDO $pdo, int $actorId, string $code, string $name, string $description = ''): array
{
    if (!$pdo->inTransaction()) {
        throw new LogicException('Založení programu vyžaduje otevřenou transakci.');
    }
    if ($actorId < 1) {
        throw new InvalidArgumentException('Program vyžaduje správce.');
    }
    $code = clubProgramCode($code);
    $name = clubProgramText($name, 160, 'Název programu');
    $description = clubProgramText($description, 4000, 'Popis programu', false);
    $sql = 'SELECT * FROM club_programs WHERE code=?';
    if ((string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $sql .= ' FOR UPDATE';
    }
    $statement = $pdo->prepare($sql);
    $statement->execute([$code]);
    $existing = $statement->fetch(PDO::FETCH_ASSOC);
    if ($existing) {
        if ((string) $existing['name'] !== $name || (string) ($existing['description'] ?? '') !== $description) {
            throw new ClubProgramException('Kód už označuje jiný stabilní program.');
        }
        return $existing;
    }
    $pdo->prepare("INSERT INTO club_programs(code,name,description,status,created_by_trainer_id) VALUES (?,?,?,'active',?)")->execute([$code,


         $name,
         $description !== '' ? $description : null,
         $actorId]);
    $result = ['id' => (int) $pdo->lastInsertId(), 'code' => $code, 'name' => $name, 'description' => $description,

     'status' => 'active'];
    clubProgramEvent($pdo, (int) $result['id'], null, 'trainer', $actorId, 'create_program', null, $result);
    return $result;
}
/** @return array<string,mixed> */
function clubProgramCreateOffer(
    PDO $pdo,
    int $actorId,
    int $programId,
    ?int $seasonId,
    int $teamId,
    int $productId,
    int $variantId,
    string $code,
    string $name,
    string $startsOn,
    string $endsOn,
    ?string $salesOpenAt,
    ?string $salesCloseAt,
    ?int $capacity,
    string $status,
    ?int $birthYearFrom = null,
    ?int $birthYearTo = null
): array {
    $pdo->beginTransaction();
    try {
        $result = clubProgramCreateOfferInTransaction(
            $pdo,
            $actorId,
            $programId,
            $seasonId,
            $teamId,
            $productId,
            $variantId,
            $code,
            $name,
            $startsOn,
            $endsOn,
            $salesOpenAt,
            $salesCloseAt,
            $capacity,
            $status,
            $birthYearFrom,
            $birthYearTo
        );
        $pdo->commit();
        return $result;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($exception instanceof InvalidArgumentException || $exception instanceof ClubProgramException) {
            throw $exception;
        }
        throw new ClubProgramException('Nabídku se nepodařilo založit bez částečného zápisu.', 0, $exception);
    }
}
/** @return array<string,mixed> */
function clubProgramCreateOfferInTransaction(
    PDO $pdo,
    int $actorId,
    int $programId,
    ?int $seasonId,
    int $teamId,
    int $productId,
    int $variantId,
    string $code,
    string $name,
    string $startsOn,
    string $endsOn,
    ?string $salesOpenAt,
    ?string $salesCloseAt,
    ?int $capacity,
    string $status,
    ?int $birthYearFrom = null,
    ?int $birthYearTo = null
): array {
    if (!$pdo->inTransaction()) {
        throw new LogicException('Založení nabídky vyžaduje otevřenou transakci.');
    }
    if (min($actorId, $programId, $teamId, $productId, $variantId) < 1) {
        throw new InvalidArgumentException('Nabídka vyžaduje program, období, soupisku, produkt, variantu a správce.');
    }
    $code = clubProgramCode($code);
    $name = clubProgramText($name, 180, 'Název nabídky');
    $startsOn = clubProgramDate($startsOn);
    $endsOn = clubProgramDate($endsOn);
    if ($startsOn > $endsOn) {
        throw new InvalidArgumentException('Konec nabídky musí být nejdříve v den začátku.');
    }
    if ($capacity !== null && ($capacity < 1 || $capacity > 100000)) {
        throw new InvalidArgumentException('Kapacita musí být prázdná nebo mezi 1 a 100000.');
    }
    [$birthYearFrom, $birthYearTo] = clubProgramBirthYearRange($birthYearFrom, $birthYearTo);
    if (!in_array($status, ['draft', 'active', 'closed'], true)) {
        throw new InvalidArgumentException('Stav nabídky není podporován.');
    }
    $salesOpenAt = clubProgramInputDateTime($salesOpenAt);
    $salesCloseAt = clubProgramInputDateTime($salesCloseAt);
    if ($salesOpenAt !== null && $salesCloseAt !== null && $salesOpenAt >= $salesCloseAt) {
        throw new InvalidArgumentException('Konec prodeje musí být po jeho otevření.');
    }
    $programSql = "SELECT id FROM club_programs WHERE id=? AND status='active'";
    if ((string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $programSql .= ' FOR UPDATE';
    }
    $program = $pdo->prepare($programSql);
    $program->execute([$programId]);
    if (!$program->fetchColumn()) {
        throw new ClubProgramException('Aktivní program nebyl nalezen.');
    }
    $teamSql = "SELECT t.id FROM club_teams t WHERE t.id=? AND t.status='active'";
    if (clubProgramColumnExists($pdo, 'club_teams', 'team_kind')) {
        $teamSql .= " AND t.team_kind='roster'";
    }
    if ((string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $teamSql .= ' FOR UPDATE';
    }
    $team = $pdo->prepare($teamSql);
    $team->execute([$teamId]);
    $team = $team->fetch(PDO::FETCH_ASSOC);
    if (!$team) {
        throw new ClubProgramException('Cílová soupiska nebyla nalezena.');
    }
    // The team's legacy season is metadata. A stable roster may have dated offers in later years.
    $variantSql = 'SELECT v.id,v.product_id,v.catalog_status AS variant_status,p.offer_type,p.catalog_status AS product_status '
    .
         'FROM shop_variants v JOIN shop_products p ON p.id=v.product_id WHERE v.id=? AND p.id=? AND (' .


         "(p.offer_type='goods' AND p.catalog_status='active' AND v.catalog_status='active') OR " .
         "(p.offer_type='program' AND p.catalog_status IN ('draft','active') AND v.catalog_status IN ('draft','active')))";
    if ((string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $variantSql .= ' FOR UPDATE';
    }
    $variant = $pdo->prepare($variantSql);
    $variant->execute([$variantId, $productId]);
    if (!$variant->fetch()) {
        throw new ClubProgramException('Varianta není pro nabídku dostupná. Koncept je povolen jen typu program; zboží musí zůstat aktivní.');
    }
    $existingSql = 'SELECT * FROM club_program_offers WHERE code=? OR variant_id=? ORDER BY id LIMIT 1';
    if ((string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $existingSql .= ' FOR UPDATE';
    }
    $existing = $pdo->prepare($existingSql);
    $existing->execute([$code, $variantId]);
    $existing = $existing->fetch(PDO::FETCH_ASSOC);
    if ($existing) {
        if ((string) $existing['code'] !== $code || (int) $existing['variant_id'] !== $variantId) {
            throw new ClubProgramException('Kód nebo varianta už patří jiné nabídce.');
        }
        return $existing;
    }
    $pdo
        ->prepare('INSERT INTO club_program_offers(program_id,season_id,team_id,product_id,variant_id,code,'
        . 'name,starts_on,ends_on,sales_open_at,sales_close_at,capacity,birth_year_from,'
        . 'birth_year_to,status,created_by_trainer_id) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
        ->execute([$programId,
         $seasonId,
         $teamId,
         $productId,
         $variantId,
         $code,
         $name,
         $startsOn,
         $endsOn,
         $salesOpenAt,
         $salesCloseAt,
         $capacity,
         $birthYearFrom,
         $birthYearTo,
         $status,
         $actorId]);
    $result = ['id' => (int) $pdo->lastInsertId(),
         'program_id' => $programId,
         'season_id' => $seasonId,
         'team_id' => $teamId,
         'product_id' => $productId,
         'variant_id' => $variantId,
         'code' => $code,
         'name' => $name,
         'starts_on' => $startsOn,
         'ends_on' => $endsOn,
         'sales_open_at' => $salesOpenAt,
         'sales_close_at' => $salesCloseAt,
         'capacity' => $capacity,
         'birth_year_from' => $birthYearFrom,
         'birth_year_to' => $birthYearTo,
         'status' => $status];
    clubProgramEvent(
        $pdo,
        $programId,
        (int) $result['id'],
        'trainer',
        $actorId,
        'create_offer',
        null,
        $result
    );
    if ($birthYearFrom !== null && $birthYearTo !== null) {
        require_once __DIR__ . '/club_makeup.php';
        if (clubMakeupAutoEnabled($pdo)) {
            clubMakeupPolicySave(
                $pdo,
                $actorId,
                (int) $result['id'],
                true,
                clubMakeupAutoValue($pdo, (int) $result['id'], 'excuse_hours'),
                true
            );
        }
    }
    return $result;
}
/** @param array<string,mixed> $input @return array{id:int,changed:bool,status:string} */
function clubProgramUpdateOffer(PDO $pdo, int $actorId, int $offerId, array $input, string $reason, bool $confirmed): array
{
    $reason = trim($reason);
    if ($actorId < 1 || $offerId < 1 || !$confirmed || $reason === '' || mb_strlen($reason, 'UTF-8') > 1000) {
        throw new InvalidArgumentException('Úprava nabídky vyžaduje správce, důvod a výslovné potvrzení.');
    }
    $pdo->beginTransaction();
    try {
        $sql = 'SELECT o.* FROM club_program_offers o WHERE o.id=?';
        if ((string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $sql .= ' FOR UPDATE';
        }
        $statement = $pdo->prepare($sql);
        $statement->execute([$offerId]);
        $before = $statement->fetch(PDO::FETCH_ASSOC);
        if (!$before) {
            throw new ClubProgramException('Nabídka nebyla nalezena.');
        }
        $name = clubProgramText((string) ($input['name'] ?? ''), 180, 'Název nabídky');
        $startsOn = clubProgramDate((string) ($input['starts_on'] ?? ''));
        $endsOn = clubProgramDate((string) ($input['ends_on'] ?? ''));
        if ($startsOn > $endsOn) {
            throw new InvalidArgumentException('Konec nabídky musí být nejdříve v den začátku.');
        }
        $salesOpenAt = clubProgramInputDateTime(isset($input['sales_open_at']) ? (string) $input['sales_open_at'] : null);
        $salesCloseAt = clubProgramInputDateTime(isset($input['sales_close_at']) ? (string) $input['sales_close_at'] : null);
        if ($salesOpenAt !== null && $salesCloseAt !== null && $salesOpenAt >= $salesCloseAt) {
            throw new InvalidArgumentException('Konec prodeje musí být po jeho otevření.');
        }
        $capacity = $input['capacity'] ?? null;
        $capacity = $capacity === null || trim((string) $capacity) === '' ? null : filter_var(
            $capacity,
            FILTER_VALIDATE_INT
        );
        if ($capacity === false || $capacity !== null && ($capacity < 1 || $capacity > 100000)) {
            throw new InvalidArgumentException('Kapacita musí být prázdná nebo mezi 1 a 100000.');
        }
        $birthFromRaw = $input['birth_year_from'] ?? null;
        $birthToRaw = $input['birth_year_to'] ?? null;
        [$birthYearFrom,
            $birthYearTo] = clubProgramBirthYearRange(
                $birthFromRaw === null ||
             trim((string) $birthFromRaw) === '' ? null : (int) $birthFromRaw,
                $birthToRaw === null ||
             trim((string) $birthToRaw) === '' ? null : (int) $birthToRaw
            );
        $status = (string) ($input['status'] ?? '');
        if (!in_array($status, ['draft', 'active', 'closed'], true)) {
            throw new InvalidArgumentException('Stav nabídky není podporován.');
        }
        if ((string) $before['status'] === 'closed' && $status !== 'closed') {
            throw new ClubProgramException('Uzavřenou nabídku nelze znovu otevřít; pro další období založte novou.');
        }
        $hasPurchaseOption = clubProgramColumnExists($pdo, 'club_program_offers', 'purchase_option');
        $purchaseOption = $hasPurchaseOption ? (string) ($input['purchase_option'] ?? $before['purchase_option'] ?? 'custom')
    : 'custom';
        if ($hasPurchaseOption) {
            $allowed = ['first_half', 'second_half', 'full_year', 'custom'];
            if (!in_array($purchaseOption, $allowed, true)) {
                throw new InvalidArgumentException('Platební varianta není podporována.');
            }
        }
        if ($startsOn !== (string) $before['starts_on'] || $endsOn !== (string) $before['ends_on'] || $hasPurchaseOption
    && $purchaseOption !== (string) $before['purchase_option']) {
            $ordered = clubProgramColumnExists(
                $pdo,
                'shop_order_items',
                'club_program_offer_id'
            ) ? $pdo->prepare('SELECT COUNT(*) FROM shop_order_items WHERE club_program_offer_id=?') : $pdo->prepare('SELECT COUNT(*) FROM shop_order_items WHERE product_id=? AND variant_id=?');
            $ordered->execute(clubProgramColumnExists($pdo, 'shop_order_items', 'club_program_offer_id') ? [$offerId] : [(int)
    $before['product_id'], (int) $before['variant_id']]);
            if ((int) $ordered->fetchColumn() > 0) {
                throw new ClubProgramException('Zakoupené období nelze změnit. Pro další termín založte novou nabídku.');
            }
        }
        $isFeatured = $hasPurchaseOption && !empty($input['is_featured']) ? 1 : 0;
        $capacityState = clubProgramOfferCapacityState($pdo, $before, null, true);
        if ($capacity !== null && (int) $capacity < (int) $capacityState['occupied_count']) {
            throw new ClubProgramException('Kapacitu nelze snížit pod počet aktivních účastí a platných rezervací.');
        }
        if ($capacity !== null) {
            require_once __DIR__ . '/club_makeup.php';
            if ((int) $capacity < (int) $capacityState['occupied_count']
                    + clubMakeupFutureReservedForOffer($pdo, $before)) {
                throw new ClubProgramException('Kapacitu nelze snížit pod počet účastníků a rezervovaných náhrad.');
            }
        }
        $after = $before;
        foreach (['name' => $name,
             'starts_on' => $startsOn,
             'ends_on' => $endsOn,
             'sales_open_at' => $salesOpenAt,
             'sales_close_at' => $salesCloseAt,
             'capacity' => $capacity,
             'birth_year_from' => $birthYearFrom,
             'birth_year_to' => $birthYearTo,
             'status' => $status] as $key => $value) {
            $after[$key] = $value;
        }
        if ($hasPurchaseOption) {
            $after['purchase_option'] = $purchaseOption;
            $after['is_featured'] = $isFeatured;
        }
        $keys = ['name', 'starts_on', 'ends_on', 'sales_open_at', 'sales_close_at', 'capacity', 'birth_year_from',

     'birth_year_to', 'status'];
        if ($hasPurchaseOption) {
            $keys = array_merge($keys, ['purchase_option', 'is_featured']);
        }
        $changed = false;
        foreach ($keys as $key) {
            if ((string) ($before[$key] ?? '') !== (string) ($after[$key] ?? '')) {
                $changed = true;
            }
        }
        if ($changed) {
            if ($hasPurchaseOption) {
                $pdo->prepare('UPDATE club_program_offers SET '
                    . 'name=?,starts_on=?,ends_on=?,sales_open_at=?,sales_close_at=?,capacity=?,'
                        . 'birth_year_from=?,birth_year_to=?,purchase_option=?,is_featured=?,status=?,'
                        . 'updated_at=CURRENT_TIMESTAMP WHERE id=?')
                        ->execute([$name,
                     $startsOn,
                     $endsOn,
                     $salesOpenAt,
                     $salesCloseAt,
                     $capacity,
                     $birthYearFrom,
                     $birthYearTo,
                     $purchaseOption,
                     $isFeatured,
                     $status,
                     $offerId]);
            } else {
                $pdo->prepare('UPDATE club_program_offers SET '
                    . ('name=?,starts_on=?,ends_on=?,sales_open_at=?,sales_close_at=?,capacity=?,birth_year_from=?,birth_year_to=?,sta'
    .
    'tus=?,updated_at=CURRENT_TIMESTAMP WHERE id=?'))->execute([$name,
                     $startsOn,
                     $endsOn,
                     $salesOpenAt,
                     $salesCloseAt,
                     $capacity,
                     $birthYearFrom,
                     $birthYearTo,
                     $status,
                     $offerId]);
            }
            $fresh = $pdo->prepare('SELECT * FROM club_program_offers WHERE id=?');
            $fresh->execute([$offerId]);
            $after = $fresh->fetch(PDO::FETCH_ASSOC);
            $after['_audit_reason'] = $reason;
            $action = $status === 'closed' && (string) $before['status'] !== 'closed' ? 'close_offer' : 'update_offer';
            clubProgramEvent(
                $pdo,
                (int) $before['program_id'],
                $offerId,
                'trainer',
                $actorId,
                $action,
                $before,
                $after
            );
        }
        $pdo->commit();
        return ['id' => $offerId, 'changed' => $changed, 'status' => $status];
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($exception instanceof InvalidArgumentException || $exception instanceof ClubProgramException) {
            throw $exception;
        }
        throw new ClubProgramException('Nabídku se nepodařilo upravit bez částečného zápisu.', 0, $exception);
    }
}
/** @return array{id:int,changed:bool,status:string} */
function clubProgramCloseOffer(PDO $pdo, int $actorId, int $offerId, string $reason, bool $confirmed): array
{
    $statement = $pdo->prepare('SELECT * FROM club_program_offers WHERE id=?');
    $statement->execute([$offerId]);
    $offer = $statement->fetch(PDO::FETCH_ASSOC);
    if (!$offer) {
        throw new ClubProgramException('Nabídka nebyla nalezena.');
    }
    $offer['status'] = 'closed';
    return clubProgramUpdateOffer($pdo, $actorId, $offerId, $offer, $reason, $confirmed);
}
/** @return list<array<string,mixed>> */
function clubProgramAdminSelectableVariants(PDO $pdo): array
{
    return $pdo->query('SELECT v.id AS variant_id,v.product_id,v.sku,v.catalog_status AS variant_status,' .


         'p.name AS product_name,p.offer_type,p.catalog_status AS product_status ' .
         'FROM shop_variants v JOIN shop_products p ON p.id=v.product_id WHERE ' .
         "(p.offer_type='goods' AND p.catalog_status='active' AND v.catalog_status='active') OR " .
         "(p.offer_type='program' AND p.catalog_status IN ('draft','active') AND v.catalog_status IN ('draft','active')) "
    .
         'ORDER BY p.name,v.sku,v.id')->fetchAll(PDO::FETCH_ASSOC);
}
/** @return list<array<string,mixed>> */
function clubProgramAdminOffers(PDO $pdo): array
{
    $rows = $pdo->query('SELECT o.*,p.code AS program_code,p.name AS program_name,NULL AS season_name,t.name AS team_name,v.sku,sp.name AS '
        . ('product_name FROM club_program_offers o JOIN club_programs p ON p.id=o.program_id JOIN club_teams t ON ' .

    't.id=o.team_id JOIN shop_variants v ON v.id=o.variant_id JOIN shop_products sp ON ')
        . 'sp.id=o.product_id ORDER BY o.starts_on DESC,o.id DESC')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as &$row) {
        $row = array_merge($row, clubProgramOfferCapacityState($pdo, $row));
        $row['effective_terms'] = clubProgramTermsEffective($pdo, (int) $row['program_id'], (int) $row['id']);
        $row['terms_complete'] = clubProgramTermsComplete($row['effective_terms']);
        $saleState = clubProgramOfferSaleState($row);
        if ($saleState['saleable'] && !$row['terms_complete']) {
            $saleState = ['saleable' => false, 'reason' => 'Nabídka nemá zveřejněné platné storno podmínky a souhlas.'];
        }
        $row['saleable'] = $saleState['saleable'];
        $row['sale_reason'] = $saleState['reason'];
    }
    unset($row);
    return $rows;
}
/** Shared row projection; callers retain their own selection and locking. */
function clubProgramOfferSelectSql(PDO $pdo, ?ClubProgramReadContext $readContext = null): string
{
    $readContext?->assertConnection($pdo);
    $hasRosterContext = clubProgramRuntimeTableExists($pdo, 'club_teams', $readContext)
        && clubProgramColumnExists($pdo, 'club_teams', 'name', $readContext)
        && clubProgramColumnExists($pdo, 'club_program_offers', 'team_id', $readContext);
    $descriptionSelect = clubProgramColumnExists($pdo, 'club_programs', 'description', $readContext) ? 'p.description' : 'NULL';
    return "SELECT o.*,p.name AS program_name," .
         $descriptionSelect .
         " AS program_description," .
         ($hasRosterContext ? 't.name AS team_name,NULL AS season_name ' : "NULL AS team_name,NULL AS season_name ") .


         "FROM club_program_offers o JOIN club_programs p ON p.id=o.program_id " .
         ($hasRosterContext ? 'JOIN club_teams t ON t.id=o.team_id ' : '');
}

/** @return array<string,mixed>|false */
function clubProgramOfferForVariant(
    PDO $pdo,
    int $variantId,
    ?DateTimeImmutable $now = null,
    bool $lock = false,
    ?ClubProgramReadContext $readContext = null
): array|false {
    if ($lock) {
        $readContext = null;
    }
    $sql = clubProgramOfferSelectSql($pdo, $readContext) . "WHERE o.variant_id=? AND o.status='active' AND p.status='active'";
    if ($lock && (string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $sql .= ' FOR UPDATE';
    }
    $statement = $pdo->prepare($sql);
    $statement->execute([$variantId]);
    $offer = $statement->fetch(PDO::FETCH_ASSOC);
    if ($offer && $lock) {
        clubProgramLockPhysicalTeams($pdo, $offer);
    }
    return $offer ? array_merge($offer, clubProgramOfferCapacityState($pdo, $offer, $now, $lock, 0, $readContext)) : false;
}
/** @param array<string,mixed> $offer */
function clubProgramLockPhysicalTeams(PDO $pdo, array $offer): void
{
    if ((string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'mysql') {
        return;
    }
    $teamIds = array_values(array_unique(array_merge([(int) ($offer['team_id'] ?? 0)], clubProgramPhysicalTeamIds(
        $pdo,
        $offer
    ))));
    sort($teamIds, SORT_NUMERIC);
    $lock = $pdo->prepare('SELECT id FROM club_teams WHERE id=? FOR UPDATE');
    foreach ($teamIds as $teamId) {
        if ($teamId < 1) {
            continue;
        }
        $lock->execute([$teamId]);
        if ($lock->fetchColumn() === false) {
            throw new ClubProgramException('Fyzická soupiska programu nebyla nalezena.');
        }
    }
}
function clubProgramProductHasOfferLink(PDO $pdo, int $productId): bool
{
    $stmt = $pdo->prepare('SELECT 1 FROM club_program_offers WHERE product_id=? LIMIT 1');
    $stmt->execute([$productId]);
    return $stmt->fetchColumn() !== false;
}
function clubProgramVariantHasOfferLink(PDO $pdo, int $variantId): bool
{
    $stmt = $pdo->prepare('SELECT 1 FROM club_program_offers WHERE variant_id=? LIMIT 1');
    $stmt->execute([$variantId]);
    return $stmt->fetchColumn() !== false;
}
function clubProgramProductHasActiveOffer(PDO $pdo, int $productId): bool
{
    $stmt = $pdo->prepare(('SELECT 1 FROM club_program_offers o JOIN club_programs p ON p.id = o.program_id WHERE o.product_id = ? AND '
    .
    'o.status = \'active\' AND p.status = \'active\' LIMIT 1'));
    $stmt->execute([$productId]);
    return $stmt->fetchColumn() !== false;
}
/** @param array<string,mixed> $offer @return array{saleable:bool,reason:string} */
function clubProgramOfferSaleState(array $offer, ?DateTimeImmutable $now = null): array
{
    $timezone = new DateTimeZone('Europe/Prague');
    $now = ($now ?? new DateTimeImmutable('now', $timezone))->setTimezone($timezone);
    if (($offer['status'] ?? null) !== 'active') {
        return ['saleable' => false, 'reason' => 'Nabídka není aktivní.'];
    }
    if (!empty($offer['sales_open_at'])) {
        $salesOpen = clubProgramPragueDateTime((string) $offer['sales_open_at']);
        if ($salesOpen === null) {
            return ['saleable' => false, 'reason' => 'Začátek prodejního okna není platný.'];
        }
        if ($now < $salesOpen) {
            return ['saleable' => false, 'reason' => 'Prodejní okno ještě nezačalo.'];
        }
    }
    if (!empty($offer['sales_close_at'])) {
        $salesClose = clubProgramPragueDateTime((string) $offer['sales_close_at']);
        if ($salesClose === null) {
            return ['saleable' => false, 'reason' => 'Konec prodejního okna není platný.'];
        }
        if ($now > $salesClose) {
            return ['saleable' => false, 'reason' => 'Prodejní okno už skončilo.'];
        }
    }
    $endsOn = DateTimeImmutable::createFromFormat('!Y-m-d', (string) ($offer['ends_on'] ?? ''), $timezone);
    if (!$endsOn || $now > $endsOn->setTime(23, 59, 59, 999999)) {
        return ['saleable' => false, 'reason' => 'Nabídka už skončila.'];
    }
    if (($offer['capacity'] ?? null) !== null && (int) ($offer['active_enrollment_count'] ?? 0) + (int) ($offer['held_order_count']
    ?? 0) >= (int) $offer['capacity']) {
        return ['saleable' => false, 'reason' => 'Kapacita nabídky je naplněna.'];
    }
    return ['saleable' => true, 'reason' => 'Nabídka je právě v prodeji.'];
}
function clubProgramPragueDateTime(string $value): ?DateTimeImmutable
{
    $value = trim($value);
    $timezone = new DateTimeZone('Europe/Prague');
    $dateTime = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $value, $timezone);
    $errors = DateTimeImmutable::getLastErrors();
    if (!$dateTime || $errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)
    || $dateTime->format('Y-m-d H:i:s') !== $value) {
        return null;
    }
    return $dateTime;
}
function clubProgramInputDateTime(?string $value): ?string
{
    $value = trim((string) $value);
    if ($value === '') {
        return null;
    }
    $timezone = new DateTimeZone('Europe/Prague');
    foreach (['!Y-m-d\TH:i', '!Y-m-d H:i:s'] as $format) {
        $dateTime = DateTimeImmutable::createFromFormat($format, $value, $timezone);
        $errors = DateTimeImmutable::getLastErrors();
        $outputFormat = str_contains($format, '\T') ? 'Y-m-d\TH:i' : 'Y-m-d H:i:s';
        if ($dateTime && ($errors === false || $errors['warning_count'] === 0 && $errors['error_count'] === 0)
    && $dateTime->format($outputFormat) === $value) {
            return $dateTime->format('Y-m-d H:i:s');
        }
    }
    throw new InvalidArgumentException('Prodejní termín není platné datum a čas v Europe/Prague.');
}
/** @return array{0:?int,1:?int} */
function clubProgramBirthYearRange(?int $from, ?int $to): array
{
    $currentYear = (int) (new DateTimeImmutable('now', new DateTimeZone('Europe/Prague')))->format('Y');
    foreach (['od' => $from, 'do' => $to] as $label => $year) {
        if ($year !== null && ($year < 1900 || $year > $currentYear)) {
            throw new InvalidArgumentException('Ročník ' . $label . ' musí být mezi 1900 a ' . $currentYear .

     '.');
        }
    }
    if ($from !== null && $to !== null && $from > $to) {
        throw new InvalidArgumentException('Počáteční ročník nesmí být vyšší než koncový.');
    }
    return [$from, $to];
}
/** @param array<string,mixed> $offer */
function clubProgramBirthYearLabel(array $offer): string
{
    $from = $offer['birth_year_from'] ?? null;
    $to = $offer['birth_year_to'] ?? null;
    if ($from === null && $to === null) {
        return 'bez omezení ročníku';
    }
    if ($from !== null && $to !== null) {
        return (int) $from === (int) $to ? 'pro ročník ' . (int) $from : 'pro ročníky ' . (int) $from .

     '–' . (int) $to;
    }
    return $from !== null ? 'pro ročníky od ' . (int) $from : 'pro ročníky do ' . (int) $to;
}
/**
 * Birth years are guidance for families and staff, not a hard sales gate.
 * A mismatch stays visible as a warning while the application remains orderable.
 *
 * @param array<string,mixed> $offer
 */
function clubProgramBeneficiaryBirthYearWarning(PDO $pdo, array $offer, int $sportovecId, bool $lock = false): ?string
{
    $from = $offer['birth_year_from'] ?? null;
    $to = $offer['birth_year_to'] ?? null;
    if ($from === null && $to === null) {
        return null;
    }
    if ($sportovecId < 1) {
        return 'Věk účastníka nebylo možné ověřit.';
    }
    $sql = 'SELECT narozeni FROM sportovci WHERE id=?';
    if ($lock && (string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $sql .= ' FOR UPDATE';
    }
    $statement = $pdo->prepare($sql);
    $statement->execute([$sportovecId]);
    $birth = $statement->fetchColumn();
    $birth = (string) ($birth === false ? '' : $birth);
    return clubProgramBirthDateWarning($offer, $birth);
}
/** @param array<string,mixed> $offer */
function clubProgramBirthDateWarning(array $offer, string $birth): ?string
{
    $from = $offer['birth_year_from'] ?? null;
    $to = $offer['birth_year_to'] ?? null;
    if ($from === null && $to === null) {
        return null;
    }
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $birth);
    if (!$date || $date->format('Y-m-d') !== $birth) {
        return 'Věk účastníka nebylo možné ověřit.';
    }
    $year = (int) $date->format('Y');
    if ($from !== null && $year < (int) $from || $to !== null && $year > (int) $to) {
        return 'Ročník účastníka ' . $year . ' je mimo doporučení ' . clubProgramBirthYearLabel($offer) .

     '. Přihlášení je přesto možné.';
    }
    return null;
}
/** @param array<string,mixed> $offer */
function clubProgramAssertBeneficiaryBirthYear(PDO $pdo, array $offer, int $sportovecId, bool $lock = false): void
{
    // Backwards-compatible no-op: věkové rozpětí už nákup neblokuje.
    clubProgramBeneficiaryBirthYearWarning($pdo, $offer, $sportovecId, $lock);
}
/** Physical roster links, or the primary roster when no links exist.
 * @param array<string,mixed> $offer
 * @return list<int>
 */
function clubProgramPhysicalTeamIds(PDO $pdo, array $offer, ?ClubProgramReadContext $readContext = null): array
{
    $readContext?->assertConnection($pdo);
    $primary = (int) ($offer['team_id'] ?? 0);
    if ($primary < 1) {
        return [];
    }
    if (!clubProgramRuntimeTableExists($pdo, 'club_program_physical_teams', $readContext)) {
        return [$primary];
    }
    $programId = (int) ($offer['program_id'] ?? 0);
    if ($programId < 1) {
        $id = (int) ($offer['id'] ?? $offer['offer_id'] ?? 0);
        if ($id > 0) {
            $q = $pdo->prepare('SELECT program_id FROM club_program_offers WHERE id=?');
            $q->execute([$id]);
            $programId = (int) $q->fetchColumn();
        }
    }
    if ($programId < 1) {
        return [$primary];
    }
    if ($readContext !== null) {
        $targets = $readContext->physicalTeamIds($programId);
        return $targets !== [] ? $targets : [$primary];
    }
    $q = $pdo->prepare('SELECT team_id FROM club_program_physical_teams WHERE program_id=? ORDER BY team_id');
    $q->execute([$programId]);
    $targets = array_map('intval', $q->fetchAll(PDO::FETCH_COLUMN));
    return $targets !== [] ? $targets : [$primary];
}
/** Capacity has one source of truth: unique athletes enrolled in, or holding a
 * still-payable order for, any offer on the same roster whose dates overlap.
 * Paid quick registrations keep their place while the club reviews identity.
 * @param array<string,mixed> $offer
 */
function clubProgramOfferCapacityState(
    PDO $pdo,
    array $offer,
    ?DateTimeImmutable $now = null,
    bool $lock = false,
    int $excludeHeldSportovecId = 0,
    ?ClubProgramReadContext $readContext = null
): array {
    if ($lock) {
        $readContext = null;
    }
    $readContext?->assertConnection($pdo);
    $teams = clubProgramPhysicalTeamIds($pdo, $offer, $readContext);
    if (count($teams) > 1) {
        $states = [];
        foreach ($teams as $teamId) {
            $states[$teamId] = clubProgramOfferCapacityStateForTeam(
                $pdo,
                $offer,
                $teamId,
                $now,
                $lock,
                $excludeHeldSportovecId,
                $readContext
            );
        }
        $most = array_reduce($states, static fn (?array $carry, array $state): array => $carry === null
    || $state['occupied_count'] > $carry['occupied_count'] ? $state : $carry, null);
        $most['available_count'] = min(array_column($states, 'available_count'));
        $most['physical_team_states'] = $states;
        return $most;
    }
    return clubProgramOfferCapacityStateForTeam(
        $pdo,
        $offer,
        $teams[0] ?? 0,
        $now,
        $lock,
        $excludeHeldSportovecId,
        $readContext
    );
}
/** @param array<string,mixed> $offer */
function clubProgramOfferCapacityStateForTeam(
    PDO $pdo,
    array $offer,
    int $teamId,
    ?DateTimeImmutable $now = null,
    bool $lock = false,
    int $excludeHeldSportovecId = 0,
    ?ClubProgramReadContext $readContext = null
): array {
    if ($lock) {
        $readContext = null;
    }
    $readContext?->assertConnection($pdo);
    $offerId = (int) ($offer['id'] ?? $offer['offer_id'] ?? 0);
    $productId = (int) ($offer['product_id'] ?? 0);
    $variantId = (int) ($offer['variant_id'] ?? 0);
    if (min($offerId, $productId, $variantId) < 1) {
        throw new LogicException('Výpočet kapacity vyžaduje nabídku, produkt a variantu.');
    }
    $mysql = (string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
    $startsOn = (string) ($offer['starts_on'] ?? '');
    $endsOn = (string) ($offer['ends_on'] ?? '');
    $shared = $teamId > 0 &&
         clubProgramDateOrNull($startsOn) !== null &&
         clubProgramDateOrNull($endsOn) !== null &&
         clubProgramColumnExists(
             $pdo,
             'club_program_enrollments',
             'sportovec_id',
             $readContext
         );
    $linked = $shared && clubProgramRuntimeTableExists($pdo, 'club_program_physical_teams', $readContext);
    $teamCondition = $linked ? '(x.team_id=? OR EXISTS(SELECT 1 FROM club_program_physical_teams pt WHERE pt.program_id=x.program_id AND pt.team_id=?))'
    : 'x.team_id=?';
    $activeSql = $shared
        ? "SELECT e.sportovec_id FROM club_program_enrollments e JOIN club_program_offers x ON x.id=e.offer_id "
        . "WHERE {$teamCondition} AND x.starts_on<=? AND x.ends_on>=? AND e.status='active'"
        : "SELECT id FROM club_program_enrollments WHERE offer_id=? AND status='active'";
    if ($lock && $mysql) {
        $activeSql .= ' FOR UPDATE';
    }
    $active = $pdo->prepare($activeSql);
    $active->execute($shared ? $linked ? [$teamId, $teamId, $endsOn, $startsOn] : [$teamId, $endsOn, $startsOn] : [$offerId]);
    $activePeople = [];
    foreach ($active->fetchAll(PDO::FETCH_COLUMN) as $personId) {
        $activePeople[(int) $personId] = true;
    }
    $timezone = new DateTimeZone('Europe/Prague');
    $now = ($now ?? new DateTimeImmutable('now', $timezone))->setTimezone($timezone);
    $hasHoldSchema = clubProgramColumnExists($pdo, 'shop_order_items', 'variant_id', $readContext) && clubProgramColumnExists(
        $pdo,
        'shop_orders',
        'payment_expires_at',
        $readContext
    );
    $heldRows = [];
    if ($hasHoldSchema) {
        $hasBeneficiary = clubProgramColumnExists(
            $pdo,
            'shop_order_items',
            'beneficiary_sportovec_id',
            $readContext
        );
        $hasRequest = clubProgramColumnExists(
            $pdo,
            'shop_order_items',
            'athlete_registration_request_id',
            $readContext
        );
        $beneficiarySelect = $hasBeneficiary ? 'oi.beneficiary_sportovec_id' : 'NULL AS beneficiary_sportovec_id';
        $requestSelect = $hasRequest ? 'oi.athlete_registration_request_id' : 'NULL AS athlete_registration_request_id';
        $heldSql = "SELECT oi.id,oi.quantity,{$beneficiarySelect},{$requestSelect} FROM shop_order_items oi JOIN shop_orders o ON o.id=oi.order_id ";
        if ($shared) {
            $heldSql .= clubProgramColumnExists(
                $pdo,
                'shop_order_items',
                'club_program_offer_id',
                $readContext
            )
                ? 'JOIN club_program_offers x ON x.id=oi.club_program_offer_id AND '
                . 'x.product_id=oi.product_id AND x.variant_id=oi.variant_id '
                : 'JOIN club_program_offers x ON x.product_id=oi.product_id AND x.variant_id=oi.variant_id ';
        }
        $heldSql .= $shared ? "WHERE {$teamCondition} AND x.starts_on<=? AND x.ends_on>=? " : 'WHERE oi.product_id=? AND oi.variant_id=? ';
        $heldSql .= "AND ((o.status='placed' AND o.payment_status='pending' AND o.payment_expires_at IS NOT NULL AND o.payment_expires_at>=?)";
        if ($hasBeneficiary && $hasRequest) {
            $heldSql .= (' OR (o.status IN (\'processing\',\'ready\',\'completed\') AND o.payment_status=\'paid\' AND ' .

    'oi.beneficiary_sportovec_id IS NULL AND oi.athlete_registration_request_id>0)');
        }
        $heldSql .= ') ';
        if ($hasRequest && clubProgramColumnExists($pdo, 'account_person_claim_requests', 'status', $readContext)) {
            $heldSql .= ('AND NOT EXISTS(SELECT 1 FROM account_person_claim_requests r WHERE r.id=oi.athlete_registration_request_id '
    .
    'AND r.status IN (\'rejected\',\'cancelled\')) ');
        }
        if (clubProgramColumnExists($pdo, 'club_program_enrollments', 'source_order_item_id', $readContext)) {
            $heldSql .= "AND NOT EXISTS(SELECT 1 FROM club_program_enrollments e WHERE e.source_order_item_id=oi.id AND e.status='active') ";
        }
        if ($lock && $mysql) {
            $heldSql .= ' FOR UPDATE';
        }
        $held = $pdo->prepare($heldSql);
        $held->execute($shared ? $linked ? [$teamId,
             $teamId,
             $endsOn,
             $startsOn,
             $now->format('Y-m-d H:i:s')] : [$teamId,
             $endsOn,
             $startsOn,
             $now->format('Y-m-d H:i:s')] : [$productId,
             $variantId,
             $now->format('Y-m-d H:i:s')]);
        // Keep PDO buffering and locks unchanged; avoid a second complete PHP row array.
        $heldRows = (static function (PDOStatement $statement): Generator {
            while (($row = $statement->fetch(PDO::FETCH_ASSOC)) !== false) {
                yield $row;
            }
        })($held);
    }
    return clubProgramCapacityFromRows($activePeople, $heldRows, $shared, $excludeHeldSportovecId, $offer['capacity'] ?? null);
}
/** @param array<string,mixed> $offer */
function clubProgramPersonOccupiesSharedCapacity(PDO $pdo, array $offer, int $sportovecId, bool $lock = false): bool
{
    if ($sportovecId < 1) {
        return false;
    }
    $teamId = clubProgramPhysicalTeamIds($pdo, $offer)[0] ?? 0;
    return clubProgramPersonOccupiesTeamCapacity($pdo, $offer, $teamId, $sportovecId, $lock);
}
/** @param array<string,mixed> $offer */
function clubProgramPersonOccupiesTeamCapacity(PDO $pdo, array $offer, int $teamId, int $sportovecId, bool $lock = false): bool
{
    if ($sportovecId < 1) {
        return false;
    }
    $startsOn = (string) ($offer['starts_on'] ?? '');
    $endsOn = (string) ($offer['ends_on'] ?? '');
    if ($teamId < 1 || clubProgramDateOrNull($startsOn) === null || clubProgramDateOrNull($endsOn) === null) {
        return false;
    }
    $linked = clubProgramRuntimeTableExists($pdo, 'club_program_physical_teams');
    $teamCondition = $linked ? '(x.team_id=? OR EXISTS(SELECT 1 FROM club_program_physical_teams pt WHERE pt.program_id=x.program_id AND pt.team_id=?))'
    : 'x.team_id=?';
    $sql = ('SELECT e.id FROM club_program_enrollments e JOIN club_program_offers x ON x.id=e.offer_id WHERE ' .

    'e.sportovec_id=? AND e.status=\'active\' ')
        . "AND {$teamCondition} AND x.starts_on<=? AND x.ends_on>=? LIMIT 1";
    if ($lock && (string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $sql .= ' FOR UPDATE';
    }
    $statement = $pdo->prepare($sql);
    $statement->execute($linked ? [$sportovecId, $teamId, $teamId, $endsOn, $startsOn] : [$sportovecId,

     $teamId, $endsOn, $startsOn]);
    return $statement->fetchColumn() !== false;
}
function clubProgramDateOrNull(string $value): ?string
{
    $value = trim($value);
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value ? $value : null;
}
/** @param array<string,mixed> $offer */
function clubProgramOfferIsOnSale(array $offer, ?DateTimeImmutable $now = null): bool
{
    return clubProgramOfferSaleState($offer, $now)['saleable'];
}
/** @return array{saleable:bool,reason:string,offer:array<string,mixed>|null} */
function clubProgramVariantSaleState(
    PDO $pdo,
    int $variantId,
    ?DateTimeImmutable $now = null,
    bool $lock = false,
    ?ClubProgramReadContext $readContext = null
): array {
    if ($lock) {
        $readContext = null;
    }
    $readContext?->assertConnection($pdo);
    $offer = $readContext !== null ? $readContext->offer($variantId) : clubProgramOfferForVariant(
        $pdo,
        $variantId,
        $now,
        $lock
    );
    if (!$offer) {
        return ['saleable' => false, 'reason' => 'Varianta nemá aktivní nabídku programu.', 'offer' => null];
    }
    $state = clubProgramOfferSaleState($offer, $now);
    if ($state['saleable'] &&
         clubProgramTermsRegistryAvailable(
             $pdo,
             $readContext
         ) &&
         !clubProgramTermsComplete(clubProgramTermsEffective(
             $pdo,
             (int) $offer['program_id'],
             (int) $offer['id'],
             $lock,
             $readContext
         ))) {
        $state = ['saleable' => false, 'reason' => 'Nabídka nemá zveřejněné platné storno podmínky a souhlas.'];
    }
    return $state + ['offer' => $offer];
}
function clubProgramProductHasEffectiveTerms(PDO $pdo, int $productId): bool
{
    $statement = $pdo->prepare('SELECT id,program_id FROM club_program_offers WHERE product_id=? ORDER BY id');
    $statement->execute([$productId]);
    foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $offer) {
        if (clubProgramTermsComplete(clubProgramTermsEffective($pdo, (int) $offer['program_id'], (int) $offer['id']))) {
            return true;
        }
    }
    return false;
}
/** @return array{saleable:bool,reason:string} */
function clubProgramProductSaleState(PDO $pdo, int $productId, ?DateTimeImmutable $now = null): array
{
    $variants = $pdo->prepare('SELECT variant_id FROM club_program_offers WHERE product_id=? ORDER BY id DESC');
    $variants->execute([$productId]);
    $reason = 'Produkt nemá navázanou nabídku.';
    $hasReason = false;
    foreach ($variants->fetchAll(PDO::FETCH_COLUMN) as $variantId) {
        $state = clubProgramVariantSaleState($pdo, (int) $variantId, $now);
        if ($state['saleable']) {
            return ['saleable' => true, 'reason' => $state['reason']];
        }
        if (!$hasReason) {
            $reason = $state['reason'];
            $hasReason = true;
        }
    }
    return ['saleable' => false, 'reason' => $reason];
}
/** @param array<string,mixed>|null $before @param array<string,mixed> $after */
function clubProgramEvent(
    PDO $pdo,
    int $programId,
    ?int $offerId,
    string $actorType,
    int $actorId,
    string $action,
    ?array $before,
    array $after
): void {
    if (!$pdo->inTransaction() ||
         $programId < 1 ||
         $actorType !== 'trainer' ||
         $actorId < 1 ||
         !in_array(
             $action,
             ['create_program',
         'update_program',
         'archive_program',
         'create_offer',
         'update_offer',
         'close_offer',
         'set_purchase_option',
         'update_storefront_presentation',
         'add_storefront_schedule',
         'remove_storefront_schedule',
         'add_storefront_image',
         'remove_storefront_image',
         'configure_recurrence',
         'repeat_offer'],
             true
         )) {
        throw new LogicException('Audit programu vyžaduje transakci, objekt, správce a podporovanou akci.');
    }
    $pdo->prepare('INSERT INTO club_program_events(program_id,offer_id,actor_type,actor_id,action,before_json,after_json) '
    .
         'VALUES (?,?,?,?,?,?,?)')->execute([$programId,
         $offerId,
         $actorType,
         $actorId,
         $action,
         $before === null ? null : json_encode(
             $before,
             JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
         ),
         json_encode(
             $after,
             JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
         )]);
}
/** @return list<array<string,mixed>> */
function clubProgramPendingOrderItems(PDO $pdo, int $accountId): array
{
    $rosterJoin = clubProgramColumnExists(
        $pdo,
        'club_roster_members',
        'source_ref'
    ) ? "LEFT JOIN club_roster_members rm ON rm.team_id=co.team_id AND rm.sportovec_id=s.id AND "
        . "rm.source_ref=CONCAT('club_program_enrollment:',e.id) " : 'LEFT JOIN club_roster_members rm ON rm.team_id=co.team_id AND rm.sportovec_id=s.id ';
    if ((string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
        $rosterJoin = str_replace(
            "CONCAT('club_program_enrollment:',e.id)",
            "('club_program_enrollment:'||e.id)",
            $rosterJoin
        );
    }
    $hasRequests = clubProgramColumnExists($pdo, 'shop_order_items', 'athlete_registration_request_id')
    && clubProgramRuntimeTableExists($pdo, 'account_person_claim_requests');
    $requestSelect = $hasRequests ? 'c.id AS request_id,c.status AS request_status,COALESCE(s.jmeno,c.claimed_jmeno) AS '
        . 'jmeno,COALESCE(s.prijmeni,c.claimed_prijmeni) AS prijmeni,' : 'NULL AS request_id,NULL AS request_status,s.jmeno,s.prijmeni,';
    $requestJoin = $hasRequests ? ' LEFT JOIN account_person_claim_requests c ON c.id=oi.athlete_registration_request_id AND c.account_id=o.account_id '
    : '';
    $requestAccess = $hasRequests ? ' OR (oi.beneficiary_sportovec_id IS NULL AND c.id IS NOT NULL)' : '';
    $termsSelect = clubProgramTermsAcceptanceAvailable($pdo)
        ? 'oi.program_terms_snapshot_json,oi.program_terms_accepted_at,'
        . 'oi.program_terms_accepted_by_account_id,'
        : 'NULL AS program_terms_snapshot_json,NULL AS program_terms_accepted_at,NULL AS '
        . 'program_terms_accepted_by_account_id,';
    $statement = $pdo->prepare('SELECT DISTINCT oi.id AS '
        . 'order_item_id,oi.beneficiary_sportovec_id,oi.quantity,oi.product_name_snapshot,oi.line_amount_minor,oi.currency,'
    .
         $requestSelect .
         $termsSelect .
         'o.account_id,o.public_code,o.payment_status,o.status AS order_status,vu.aktivni AS account_active,vu.email_overeno,'
    .
         'cp.id AS program_id,cp.name AS program_name,co.name AS offer_name,co.status AS offer_status,co.starts_on,co.ends_on,' .


         'e.id AS enrollment_id,e.status AS enrollment_status,rm.status AS roster_status,rm.source AS roster_source,' .


         'EXISTS(SELECT 1 FROM club_program_enrollments other_enrollment WHERE other_enrollment.offer_id=co.id AND '
        . 'other_enrollment.sportovec_id=oi.beneficiary_sportovec_id AND other_enrollment.status=\'active\' AND '
        . '(other_enrollment.source_order_item_id IS NULL OR other_enrollment.source_order_item_id<>oi.id)) AS duplicate_enrollment ' .
         'FROM shop_order_items oi JOIN shop_orders o ON o.id=oi.order_id JOIN verejni_uzivatele vu ON vu.id=o.account_id '
    .
         'JOIN club_program_offers co ON co.variant_id=oi.variant_id AND co.product_id=oi.product_id JOIN club_programs cp ON '
        . 'cp.id=co.program_id ' .
         'LEFT JOIN sportovci s ON s.id=oi.beneficiary_sportovec_id AND vu.aktivni=1 AND vu.email_overeno=1 AND EXISTS(SELECT 1 '
        . 'FROM account_person_roles r WHERE r.account_id=o.account_id AND r.sportovec_id=s.id AND r.relation_role IN '
        . '(\'self\',\'guardian\') AND r.status=\'approved\' AND r.valid_from<=CURRENT_TIMESTAMP AND (r.valid_to IS NULL OR '
        . 'r.valid_to>CURRENT_TIMESTAMP)) ' .
         $requestJoin .
         'LEFT JOIN club_program_enrollments e ON e.source_order_item_id=oi.id ' .
         $rosterJoin .
         'WHERE o.account_id=? AND (s.id IS NOT NULL' .
         $requestAccess .
         ') ORDER BY o.created_at DESC,oi.id DESC');
    $statement->execute([$accountId]);
    $rows = $statement->fetchAll(PDO::FETCH_ASSOC);
    $termsRequired = clubProgramTermsAcceptanceAvailable($pdo);
    foreach ($rows as &$row) {
        $row['terms_valid'] = !$termsRequired ||
             (int) $row['program_terms_accepted_by_account_id'] === $accountId &&
             !empty($row['program_terms_accepted_at']) &&
             clubProgramTermsSnapshotValid((string) $row['program_terms_snapshot_json']);
        unset($row['program_terms_snapshot_json'], $row['program_terms_accepted_at'], $row['program_terms_accepted_by_account_id']);
    }
    unset($row);
    return $rows;
}

/** Read-only schedule preview for an already authorized order item; no roster or attendance grant. */
function clubProgramOrderedSchedule(PDO $pdo, array $item): array
{
    if ((int)($item['program_id'] ?? 0) < 1
        || !clubProgramRuntimeTableExists($pdo, 'club_program_schedule_slots')
        || !in_array((string)($item['order_status'] ?? ''), ['placed','processing','ready','completed'], true)
        || in_array((string)($item['payment_status'] ?? ''), ['cancelled','refunded','refund_required'], true)
        || (int)($item['account_active'] ?? 0) !== 1 || (int)($item['email_overeno'] ?? 0) !== 1) {
        return [];
    }
    $q = $pdo->prepare('SELECT weekday,starts_at,ends_at,location_name FROM club_program_schedule_slots '
        . 'WHERE program_id=? AND (valid_from IS NULL OR valid_from<=?) AND (valid_to IS NULL OR valid_to>=?) '
        . 'ORDER BY sort_order,weekday,starts_at,id');
    $q->execute([(int)$item['program_id'], (string)$item['ends_on'], (string)$item['starts_on']]);
    return $q->fetchAll(PDO::FETCH_ASSOC);
}
/** @return list<array<string,mixed>> */
function clubProgramEnrollmentsForAccount(PDO $pdo, int $accountId): array
{
    $context = new ClubProgramReadContext($pdo);
    $externalStatus = clubProgramColumnExists($pdo, 'club_program_enrollments', 'external_payment_status', $context)
        ? 'CASE WHEN e.source_order_item_id IS NULL THEN e.external_payment_status END' : 'NULL';
    $query = $pdo->prepare("SELECT e.id,e.offer_id,e.sportovec_id,e.status,e.valid_from,e.valid_to,
            (e.source_order_item_id IS NULL) AS is_external,$externalStatus AS external_payment_status,
            cp.id AS program_id,cp.name AS program_name,co.name AS offer_name,co.team_id,
            s.jmeno,s.prijmeni,o.public_code
        FROM verejni_uzivatele viewer
        JOIN club_program_enrollments e ON EXISTS (
            SELECT 1 FROM account_person_roles r
            WHERE r.account_id=viewer.id AND r.sportovec_id=e.sportovec_id
              AND r.relation_role IN ('self','guardian') AND r.status='approved'
              AND r.valid_from<=CURRENT_TIMESTAMP AND (r.valid_to IS NULL OR r.valid_to>CURRENT_TIMESTAMP))
        JOIN sportovci s ON s.id=e.sportovec_id
        JOIN club_program_offers co ON co.id=e.offer_id
        JOIN club_programs cp ON cp.id=co.program_id
        LEFT JOIN shop_order_items oi ON oi.id=e.source_order_item_id
        LEFT JOIN shop_orders o ON o.id=oi.order_id AND o.account_id=viewer.id
        WHERE viewer.id=? AND viewer.aktivni=1 AND viewer.email_overeno=1
        ORDER BY e.valid_from DESC,e.id DESC");
    $query->execute([$accountId]);
    $enrollments = $query->fetchAll(PDO::FETCH_ASSOC);
    if (!$enrollments) {
        return [];
    }

    $personIds = array_values(array_unique(array_column($enrollments, 'sportovec_id')));
    $marks = implode(',', array_fill(0, count($personIds), '?'));
    $hasSourceRef = clubProgramColumnExists($pdo, 'club_roster_members', 'source_ref', $context);
    $reference = $hasSourceRef ? 'rm.source_ref' : 'NULL';
    $members = $pdo->prepare("SELECT rm.sportovec_id,rm.team_id,t.name AS team_name,rm.status,
            rm.valid_from,rm.valid_to,$reference AS source_ref
        FROM club_roster_members rm JOIN club_teams t ON t.id=rm.team_id
        WHERE rm.sportovec_id IN ($marks) AND rm.valid_from<=? AND (rm.valid_to IS NULL OR rm.valid_to>=?)
          AND (rm.status='active' OR (rm.status='removed' AND rm.valid_to IS NOT NULL))
        ORDER BY rm.team_id,rm.valid_from,rm.valid_to");
    $members->execute([...$personIds, max(array_column($enrollments, 'valid_to')), min(array_column($enrollments, 'valid_from'))]);
    $byPerson = $members->fetchAll(PDO::FETCH_GROUP | PDO::FETCH_ASSOC);
    foreach ($enrollments as &$enrollment) {
        $enrollment['is_external'] = (bool)$enrollment['is_external'];
        $teams = $enrollment['is_external'] ? clubProgramPhysicalTeamIds($pdo, $enrollment, $context) : [(int)$enrollment['team_id']];
        $sourceRef = !$enrollment['is_external'] && $hasSourceRef ? 'club_program_enrollment:' . $enrollment['id'] : null;
        $enrollment += clubProgramFamilyRosterPeriods($enrollment, $byPerson[$enrollment['sportovec_id']] ?? [], $teams, $sourceRef);
        unset($enrollment['team_id'], $enrollment['program_id']);
    }
    unset($enrollment);
    return $enrollments;
}

/** Project only dated roster evidence relevant to this child and enrollment. */
function clubProgramFamilyRosterPeriods(array $enrollment, array $members, array $teamIds, ?string $sourceRef): array
{
    $from = $enrollment['valid_from'];
    $to = $enrollment['valid_to'];
    $periods = [];
    $matched = [];
    foreach ($members as $member) {
        if (!in_array((int)$member['team_id'], $teamIds, true)
            || ($sourceRef !== null && $member['source_ref'] !== $sourceRef)
            || $member['valid_from'] > $to || ($member['valid_to'] !== null && $member['valid_to'] < $from)) {
            continue;
        }
        $start = max($from, $member['valid_from']);
        $end = min($to, $member['valid_to'] ?? $to);
        $last = array_key_last($periods);
        if ($last !== null && $periods[$last]['team_id'] === (int)$member['team_id']
            && (new DateTimeImmutable($start))->modify('-1 day')->format('Y-m-d') <= $periods[$last]['valid_to']) {
            $periods[$last]['valid_to'] = max($periods[$last]['valid_to'], $end);
        } else {
            $periods[] = ['team_id' => (int)$member['team_id'], 'team_name' => $member['team_name'],
                'valid_from' => $start, 'valid_to' => $end];
        }
        $matched[] = $member;
    }
    $single = count($periods) === 1;
    $full = $single && $periods[0]['valid_from'] === $from && $periods[0]['valid_to'] === $to;
    $ends = array_column($matched, 'valid_to');
    return [
        'roster_periods' => $periods,
        'roster_coverage' => $full ? 'full' : 'review',
        'team_name' => $single ? $periods[0]['team_name'] : null,
        'roster_status' => $single ? (in_array('active', array_column($matched, 'status'), true) ? 'active' : 'removed') : null,
        'roster_valid_from' => $single ? min(array_column($matched, 'valid_from')) : null,
        'roster_valid_to' => $single && !in_array(null, $ends, true) ? max($ends) : null,
    ];
}
/** @return array{id:int,created:bool,roster_created:bool} */
function clubProgramActivateOrderItem(PDO $pdo, int $accountId, int $orderItemId): array
{
    if ($accountId < 1 || $orderItemId < 1) {
        throw new InvalidArgumentException('Aktivace vyžaduje účet a objednávkovou položku.');
    }
    $pdo->beginTransaction();
    try {
        $result = clubProgramActivateOrderItemInTransaction(
            $pdo,
            $accountId,
            $orderItemId,
            'account',
            $accountId
        );
        if ($result['created']) {
            require_once __DIR__ . '/parent_journey_notification.php';
            parentJourneyNotificationEnqueueActivation($pdo, (int) $result['id']);
        }
        $pdo->commit();
        return $result;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($exception instanceof InvalidArgumentException || $exception instanceof ClubProgramException
    || $exception instanceof ShopCheckoutException) {
            throw $exception;
        }
        throw new ClubProgramException('Účast se nepodařilo aktivovat bez částečného zápisu.', 0, $exception);
    }
}
/** @return array{id:int,created:bool,roster_created:bool} */
function clubProgramActivateOrderItemInTransaction(
    PDO $pdo,
    int $accountId,
    int $orderItemId,
    string $actorType,
    ?int $actorId
): array {
    if (!$pdo->inTransaction()) {
        throw new LogicException('Aktivace programu vyžaduje otevřenou transakci.');
    }
    if ($accountId < 0 ||
         $accountId === 0 &&
         $actorType === 'account' ||
         $orderItemId < 1 ||
         !in_array(
             $actorType,
             ['account',
         'trainer',
         'system'],
             true
         ) ||
         $actorType === 'system' &&
         $actorId !== null ||
         $actorType !== 'system' &&
         ($actorId ?? 0) < 1) {
        throw new InvalidArgumentException('Aktivace programu nemá platného vlastníka nebo auditora.');
    }
    $termsSelect = clubProgramTermsAcceptanceAvailable($pdo)
        ? 'oi.program_terms_snapshot_json,oi.program_terms_accepted_at,'
        . 'oi.program_terms_accepted_by_account_id'
        : 'NULL AS program_terms_snapshot_json,NULL AS program_terms_accepted_at,NULL AS '
        . 'program_terms_accepted_by_account_id';
    $offerIdSelect = clubProgramColumnExists($pdo, 'shop_order_items', 'club_program_offer_id') ? 'oi.club_program_offer_id'
    : 'NULL AS club_program_offer_id';
    $itemSql = 'SELECT oi.id AS order_item_id,oi.beneficiary_sportovec_id,oi.quantity,oi.line_amount_minor,oi.product_id,oi.variant_id,'
    .
         $offerIdSelect .
         ',' .
         $termsSelect .
         ',o.id AS order_id,o.account_id,o.status AS order_status,o.payment_status FROM shop_order_items oi JOIN shop_orders o ON '
        . 'o.id=oi.order_id JOIN verejni_uzivatele vu ON vu.id=o.account_id AND vu.aktivni=1 AND vu.email_overeno=1 WHERE oi.id=? '
        . 'AND o.account_id=?';
    if ($accountId === 0) {
        if (!clubProgramRuntimeTableExists($pdo, 'club_program_admissions')) {
            throw new ClubProgramException('Chybí doložené osobní přijetí.');
        }
        $itemSql = 'SELECT oi.id AS order_item_id,oi.beneficiary_sportovec_id,oi.quantity,oi.line_amount_minor,oi.product_id,oi.variant_id,'
    .
             $offerIdSelect .
             ',' .
             $termsSelect .
             ',o.id AS order_id,o.account_id,o.status AS order_status,o.payment_status FROM shop_order_items oi JOIN shop_orders o ON '
            . 'o.id=oi.order_id JOIN club_program_admissions a ON a.order_item_id=oi.id AND a.order_id=o.id AND '
            . 'a.sportovec_id=oi.beneficiary_sportovec_id AND a.payer_account_id IS NULL WHERE oi.id=? AND o.account_id IS NULL AND ?=0';
    }
    if ((string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $itemSql .= ' FOR UPDATE';
    }
    $itemStatement = $pdo->prepare($itemSql);
    $itemStatement->execute([$orderItemId, $accountId]);
    $item = $itemStatement->fetch(PDO::FETCH_ASSOC);
    if (!$item) {
        throw new ClubProgramException('Objednávková položka programu nebyla nalezena.');
    }
    $offerSql = ('SELECT id AS offer_id,team_id,starts_on,ends_on,capacity,status AS offer_status,created_by_trainer_id FROM '
    .
    'club_program_offers WHERE variant_id=? AND product_id=?');
    if ((int) ($item['club_program_offer_id'] ?? 0) > 0) {
        $offerSql .= ' AND id=?';
    }
    if ((string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $offerSql .= ' FOR UPDATE';
    }
    $offerStatement = $pdo->prepare($offerSql);
    $offerParams = [(int) $item['variant_id'], (int) $item['product_id']];
    if ((int) ($item['club_program_offer_id'] ?? 0) > 0) {
        $offerParams[] = (int) $item['club_program_offer_id'];
    }
    $offerStatement->execute($offerParams);
    $offer = $offerStatement->fetch(PDO::FETCH_ASSOC);
    if (!$offer) {
        throw new ClubProgramException('Nabídka programu se během aktivace změnila. Zkuste operaci znovu.');
    }
    $item = array_merge($item, $offer);
    $rosterTeamIds = array_values(array_unique(array_merge([(int) $item['team_id']], clubProgramPhysicalTeamIds(
        $pdo,
        $item
    ))));
    sort($rosterTeamIds, SORT_NUMERIC);
    $teamLockSql = 'SELECT id FROM club_teams WHERE id=?';
    if ((string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $teamLockSql .= ' FOR UPDATE';
    }
    $teamLock = $pdo->prepare($teamLockSql);
    foreach ($rosterTeamIds as $rosterTeamId) {
        $teamLock->execute([$rosterTeamId]);
        if ($teamLock->fetchColumn() === false) {
            throw new ClubProgramException('Fyzická soupiska programu nebyla nalezena.');
        }
    }
    if ($item['beneficiary_sportovec_id'] === null || (int) $item['quantity'] !== 1) {
        throw new ClubProgramException('Položka programu musí mít právě jednoho příjemce a množství 1.');
    }
    $termsRequired = clubProgramTermsAcceptanceAvailable($pdo);
    require_once __DIR__ . '/club_program_admission.php';
    $paperAdmission = clubAdmissionForItem(
        $pdo,
        $orderItemId,
        (int) $item['beneficiary_sportovec_id'],
        $accountId
    );
    if ($paperAdmission) {
        $item['starts_on'] = max((string) $item['starts_on'], (string) $paperAdmission['starts_on']);
        $item['program_terms_accepted_at'] = $paperAdmission['created_at'];
    }
    if ($termsRequired &&
         ($paperAdmission === null &&
         (int) ($item['program_terms_accepted_by_account_id'] ?? 0) !== $accountId ||
         empty($item['program_terms_accepted_at']) ||
         !clubProgramTermsSnapshotValid((string) ($item['program_terms_snapshot_json'] ?? '')))) {
        throw new ClubProgramException('Objednávka nemá doložitelný souhlas s podmínkami kroužku.');
    }
    $sportovecId = (int) $item['beneficiary_sportovec_id'];
    $existing = $pdo->prepare('SELECT id FROM club_program_enrollments WHERE source_order_item_id=?');
    $existing->execute([$orderItemId]);
    $existingId = $existing->fetchColumn();
    if ($existingId) {
        return ['id' => (int) $existingId, 'created' => false, 'roster_created' => false];
    }
    $duplicate = $pdo->prepare("SELECT id FROM club_program_enrollments WHERE offer_id=? AND sportovec_id=? AND status='active'");
    $duplicate->execute([(int) $item['offer_id'], $sportovecId]);
    if ($duplicate->fetchColumn() !== false) {
        throw new ClubProgramException('Tento sportovec už má stejné období aktivované jinou objednávkou. Duplicitní platbu nelze potvrdit.');
    }
    if ($accountId > 0) {
        shopBeneficiaryAssertAccessible($pdo, $accountId, $sportovecId, true);
    } elseif ($paperAdmission === null) {
        throw new ClubProgramException('Osobní přijetí bez účtu nemá doložený podklad.');
    }
    if ((string) $item['order_status'] === 'cancelled' || (string) $item['offer_status'] !== 'active'
    || (int) $item['line_amount_minor'] < 0) {
        throw new ClubProgramException('Objednávka nebo nabídka už není aktivovatelná.');
    }
    if ((int) $item['line_amount_minor'] !== 0 && ((string) $item['payment_status'] !== 'paid' || !in_array(
        (string) $item['order_status'],
        ['processing', 'ready', 'completed'],
        true
    ))) {
        throw new ClubProgramException('Placenou účast lze aktivovat až po potvrzení platby.');
    }
    if ($item['capacity'] !== null) {
        $capacityState = clubProgramOfferCapacityState($pdo, $item, null, true, $sportovecId);
        foreach ($capacityState['physical_team_states'] ?? [(int) $item['team_id'] => $capacityState] as $physicalTeamId
    => $physicalState) {
            if ((int) $physicalState['occupied_count'] >= (int) $item['capacity'] && !clubProgramPersonOccupiesTeamCapacity(
                $pdo,
                $item,
                (int) $physicalTeamId,
                $sportovecId,
                true
            )) {
                throw new ClubProgramException('Kapacita společné soupisky v tomto období je vyčerpána.');
            }
        }
        require_once __DIR__ . '/club_makeup.php';
        $futureMakeups = clubMakeupFutureReservedForOffer($pdo, $item);
        if ($futureMakeups > 0
            && (int) $capacityState['occupied_count'] + $futureMakeups >= (int) $item['capacity']
            && !clubProgramPersonOccupiesSharedCapacity($pdo, $item, $sportovecId, true)) {
            throw new ClubProgramException('Kapacitu budoucího tréninku již obsadili náhradníci.');
        }
    }
    if ($termsRequired) {
        $pdo
            ->prepare("INSERT INTO club_program_enrollments(offer_id,sportovec_id,account_id,"
            . "source_order_item_id,status,active_token,valid_from,valid_to,activated_at,"
            . "terms_snapshot_json,terms_accepted_at,terms_accepted_by_account_id) VALUES (?,?,?,?,"
            . "'active','active',?,?,CURRENT_TIMESTAMP,?,?,?)")
            ->execute([(int) $item['offer_id'],
             $sportovecId,
             $accountId ?: null,
             $orderItemId,
             (string) $item['starts_on'],
             (string) $item['ends_on'],
             (string) $item['program_terms_snapshot_json'],
             (string) $item['program_terms_accepted_at'],
             $paperAdmission === null ? $accountId : null]);
    } else {
        $pdo
            ->prepare("INSERT INTO club_program_enrollments(offer_id,sportovec_id,account_id,"
            . "source_order_item_id,status,active_token,valid_from,valid_to,activated_at) VALUES (?,?,?,"
            . "?,'active','active',?,?,CURRENT_TIMESTAMP)")
            ->execute([(int) $item['offer_id'],
             $sportovecId,
             $accountId ?: null,
             $orderItemId,
             (string) $item['starts_on'],
             (string) $item['ends_on']]);
    }
    $enrollmentId = (int) $pdo->lastInsertId();
    $rosterCreated = false;
    foreach ($rosterTeamIds as $rosterTeamId) {
        $rosterCreated = clubProgramActivateRosterMember(
            $pdo,
            $rosterTeamId,
            $sportovecId,
            (string) $item['starts_on'],
            (int) $item['created_by_trainer_id'],
            $enrollmentId,
            'Automatické zařazení po aktivaci kroužku.',
            (string) $item['ends_on']
        ) ||
             $rosterCreated;
    }
    $payload = json_encode(
        ['order_item_id' => $orderItemId,
         'sportovec_id' => $sportovecId,
         'team_id' => (int) $item['team_id'],
         'physical_team_ids' => clubProgramPhysicalTeamIds(
             $pdo,
             $item
         ),
         'roster_created' => $rosterCreated],
        JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
    );
    $pdo->prepare('INSERT INTO club_program_enrollment_events(offer_id,enrollment_id,actor_type,actor_id,action,payload_json) VALUES '
        . '(?,?,?,?,\'activate\',?)')->execute([(int) $item['offer_id'],
         $enrollmentId,
         $actorType,
         $actorId,
         $payload]);
    return ['id' => $enrollmentId, 'created' => true, 'roster_created' => $rosterCreated];
}
function clubProgramActivateRosterMember(
    PDO $pdo,
    int $teamId,
    int $sportovecId,
    string $startsOn,
    int $creatorId,
    int $enrollmentId,
    string $note = 'Automatické zařazení po aktivaci kroužku.',
    ?string $endsOn = null
): bool {
    if ($endsOn !== null && clubProgramColumnExists($pdo, 'club_roster_members', 'source_ref') && function_exists('kisRosterGrantPeriod')) {
        $result = kisRosterGrantPeriod(
            $pdo,
            $teamId,
            $sportovecId,
            $creatorId,
            'shop',
            $startsOn,
            $endsOn,
            $note,
            'club_program_enrollment:' . $enrollmentId
        );
        return !empty($result['created']);
    }
    $memberSql = 'SELECT id,status,source FROM club_roster_members WHERE team_id=? AND sportovec_id=?';
    if ((string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $memberSql .= ' FOR UPDATE';
    }
    $member = $pdo->prepare($memberSql);
    $member->execute([$teamId, $sportovecId]);
    $member = $member->fetch(PDO::FETCH_ASSOC);
    $rosterCreated = false;
    if (!$member) {
        $pdo->prepare("INSERT INTO club_roster_members(team_id,sportovec_id,status,source,valid_from,valid_to,created_by_trainer_id) VALUES "
            . "(?,?,'active','shop',?,NULL,?)")->execute([$teamId,
             $sportovecId,
             $startsOn,
             $creatorId]);
        $memberId = (int) $pdo->lastInsertId();
        $rosterCreated = true;
        $after = json_encode(['status' => 'active', 'source' => 'shop', 'sportovec_id' => $sportovecId,

     'program_enrollment_id' => $enrollmentId], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        $pdo->prepare("INSERT INTO club_roster_events(team_id,roster_member_id,actor_trainer_id,action,before_json,after_json,note) VALUES "
            . "(?,?,?,'add',NULL,?,?)")->execute([$teamId,
             $memberId,
             $creatorId,
             $after,
             $note]);
    } elseif ((string) $member['status'] !== 'active') {
        if ((string) $member['source'] !== 'shop') {
            throw new ClubProgramException('Dřívější ruční členství v cílové soupisce je ukončené; obnovení musí posoudit správce.');
        }
        $before = json_encode($member, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        $pdo->prepare("UPDATE club_roster_members SET status='active',valid_from=?,valid_to=NULL,updated_at=CURRENT_TIMESTAMP WHERE id=? AND "
            . "status<>'active'")->execute([$startsOn,
             (int) $member['id']]);
        $after = json_encode(
            ['status' => 'active',
             'valid_from' => $startsOn,
             'valid_to' => null,
             'source' => 'shop',
             'program_enrollment_id' => $enrollmentId],
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
        );
        $restoreNote = $note === 'Automatické zařazení po aktivaci kroužku.' ? 'Automatické obnovení po nové aktivaci kroužku.'
    : $note;
        $pdo->prepare("INSERT INTO club_roster_events(team_id,roster_member_id,actor_trainer_id,action,before_json,after_json,note) VALUES "
            . "(?,?,?,'restore',?,?,?)")->execute([$teamId,
             (int) $member['id'],
             $creatorId,
             $before,
             $after,
             $restoreNote]);
    }
    return $rosterCreated;
}
/** @return array{program_items:int,created:int,pending_identity:int} */
function clubProgramActivatePaidOrderInTransaction(PDO $pdo, int $orderId, ?int $actorId, string $actorType = 'trainer'): array
{
    if (!$pdo->inTransaction() ||
         $orderId < 1 ||
         !in_array(
             $actorType,
             ['trainer',
         'system'],
             true
         ) ||
         $actorType === 'trainer' &&
         ($actorId ?? 0) < 1 ||
         $actorType === 'system' &&
         $actorId !== null) {
        throw new InvalidArgumentException('Synchronizace zaplacené objednávky vyžaduje transakci, objednávku a platného auditora.');
    }
    $order = $pdo->prepare(('SELECT id,account_id,status,payment_status FROM shop_orders WHERE id=? AND payment_status=\'paid\' AND status '
    .
    'IN (\'processing\',\'ready\',\'completed\')'));
    $order->execute([$orderId]);
    $order = $order->fetch(PDO::FETCH_ASSOC);
    if (!$order) {
        throw new ClubProgramException('Objednávka není ve stavu potvrzené platby.');
    }
    $requestSelect = clubProgramColumnExists($pdo, 'shop_order_items', 'athlete_registration_request_id') ? 'oi.athlete_registration_request_id'
    : 'NULL AS athlete_registration_request_id';
    $offerJoin = clubProgramColumnExists(
        $pdo,
        'shop_order_items',
        'club_program_offer_id'
    ) ? 'co.id=oi.club_program_offer_id AND co.variant_id=oi.variant_id AND co.product_id=oi.product_id' : 'co.variant_id=oi.variant_id AND co.product_id=oi.product_id';
    $items = $pdo->prepare('SELECT oi.id,oi.variant_id,oi.quantity,oi.beneficiary_sportovec_id,co.team_id,' .


         $requestSelect .
         ' FROM shop_order_items oi JOIN club_program_offers co ON ' .
         $offerJoin .
         ' WHERE oi.order_id=? ORDER BY oi.id');
    $items->execute([$orderId]);
    $items = $items->fetchAll(PDO::FETCH_ASSOC);
    $created = 0;
    $pending = 0;
    foreach ($items as $item) {
        if ($item['beneficiary_sportovec_id'] === null && (int) ($item['athlete_registration_request_id'] ?? 0) > 0) {
            $lock = (string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
            $request = $pdo->prepare('SELECT account_id,status FROM account_person_claim_requests WHERE id=?' .

     $lock);
            $request->execute([(int) $item['athlete_registration_request_id']]);
            $request = $request->fetch(PDO::FETCH_ASSOC);
            if (!$request || (int) $request['account_id'] !== (int) $order['account_id'] || !in_array(
                (string) $request['status'],
                ['pending', 'approved'],
                true
            ) || (int) $item['quantity'] !== 1) {
                throw new ClubProgramException('Žádost rychlé přihlášky již není platná; platbu musí prověřit správce.');
            }
            $offer = clubProgramOfferForVariant($pdo, (int) $item['variant_id'], null, true);
            if (!$offer) {
                throw new ClubProgramException('Nabídka rychlé přihlášky již není aktivní; platbu musí prověřit správce.');
            }
            // The current paid item is already included as a hold, so equality
            // is valid. An expired unpaid order may have lost its seat.
            if ($offer['capacity'] !== null && (int) $offer['occupied_count'] > (int) $offer['capacity']) {
                throw new ClubProgramException('Kapacita společné soupisky je vyčerpána. Opožděnou platbu musí správce prověřit a domluvit náhradní místo nebo vrácení peněz.');
            }
            $pending++;
            continue;
        }
        $result = clubProgramActivateOrderItemInTransaction(
            $pdo,
            (int) $order['account_id'],
            (int) $item['id'],
            $actorType,
            $actorId
        );
        if ($result['created']) {
            $created++;
        }
    }
    return ['program_items' => count($items), 'created' => $created, 'pending_identity' => $pending];
}
/** @return array{linked:int,activated:int} */
function clubProgramLinkApprovedAthleteRequestInTransaction(
    PDO $pdo,
    int $requestId,
    int $sportovecId,
    int $trainerId
): array {
    if (!$pdo->inTransaction() || min($requestId, $sportovecId, $trainerId) < 1) {
        throw new InvalidArgumentException('Napojení rychlé přihlášky vyžaduje transakci, žádost, osobu a administrátora.');
    }
    if (!clubProgramColumnExists($pdo, 'shop_order_items', 'athlete_registration_request_id')) {
        return ['linked' => 0, 'activated' => 0];
    }
    $requestSql = 'SELECT account_id,status,matched_sportovec_id FROM account_person_claim_requests WHERE id=?';
    if ((string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $requestSql .= ' FOR UPDATE';
    }
    $request = $pdo->prepare($requestSql);
    $request->execute([$requestId]);
    $request = $request->fetch(PDO::FETCH_ASSOC);
    if (!$request || (string) $request['status'] !== 'approved' || (int) $request['matched_sportovec_id'] !== $sportovecId) {
        throw new ClubProgramException('Rychlou přihlášku lze napojit pouze na právě schváleného sportovce.');
    }
    $sql = 'SELECT oi.id,o.account_id,o.payment_status,o.status AS order_status FROM shop_order_items oi JOIN shop_orders o ON '
        . 'o.id=oi.order_id WHERE oi.athlete_registration_request_id=? ORDER BY oi.id';
    if ((string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $sql .= ' FOR UPDATE';
    }
    $statement = $pdo->prepare($sql);
    $statement->execute([$requestId]);
    $items = $statement->fetchAll(PDO::FETCH_ASSOC);
    $linked = 0;
    $activated = 0;
    foreach ($items as $item) {
        if ((int) $item['account_id'] !== (int) $request['account_id']) {
            throw new ClubProgramException('Rychlá přihláška nepatří účtu objednávky.');
        }
        $update = $pdo->prepare('UPDATE shop_order_items SET beneficiary_sportovec_id=? WHERE id=? AND beneficiary_sportovec_id IS NULL');
        $update->execute([$sportovecId, (int) $item['id']]);
        $linked += $update->rowCount();
        if ((string) $item['payment_status'] === 'paid' && in_array((string) $item['order_status'], ['processing',

     'ready', 'completed'], true)) {
            $result = clubProgramActivateOrderItemInTransaction(
                $pdo,
                (int) $item['account_id'],
                (int) $item['id'],
                'trainer',
                $trainerId
            );
            if ($result['created']) {
                $activated++;
                require_once __DIR__ . '/parent_journey_notification.php';
                parentJourneyNotificationEnqueueActivation($pdo, (int) $result['id']);
            }
        }
    }
    return ['linked' => $linked, 'activated' => $activated];
}
/** @return array{cancelled:int,rosters_ended:int} */
function clubProgramCancelOrderInTransaction(PDO $pdo, int $orderId, int $actorTrainerId, string $reason): array
{
    if (!$pdo->inTransaction() || $orderId < 1 || $actorTrainerId < 1 || trim($reason) === '') {
        throw new InvalidArgumentException('Ukončení účasti vyžaduje transakci, objednávku, administrátora a důvod.');
    }
    $sql = "SELECT e.id,e.offer_id,e.sportovec_id,co.team_id,co.program_id FROM club_program_enrollments e JOIN shop_order_items oi "
        . "ON oi.id=e.source_order_item_id JOIN club_program_offers co ON co.id=e.offer_id WHERE oi.order_id=? AND "
        . "e.status='active' ORDER BY e.id";
    $statement = $pdo->prepare($sql);
    $statement->execute([$orderId]);
    $enrollments = $statement->fetchAll(PDO::FETCH_ASSOC);
    $pairs = [];
    if (clubProgramColumnExists($pdo, 'club_roster_members', 'source_ref')) {
        $ended = 0;
        $legacyPairs = [];
        $today = (new DateTimeImmutable('today', new DateTimeZone('Europe/Prague')))->format('Y-m-d');
        foreach ($enrollments as $enrollment) {
            $enrollmentId = (int) $enrollment['id'];
            $pdo->prepare("UPDATE club_program_enrollments SET "
                . "status='cancelled',active_token=NULL,ended_at=CURRENT_TIMESTAMP,ended_reason=?,"
                    . "ended_by_trainer_id=?,updated_at=CURRENT_TIMESTAMP WHERE id=? AND status='active'")
                    ->execute([trim($reason),
                 $actorTrainerId,
                 $enrollmentId]);
            require_once __DIR__ . '/club_makeup.php';
            clubMakeupOnEnrollmentCancelled($pdo, $enrollmentId, $actorTrainerId);
            $payload = json_encode(
                ['order_id' => $orderId,
                 'sportovec_id' => (int) $enrollment['sportovec_id'],
                 'team_id' => (int) $enrollment['team_id'],
                 'reason' => trim($reason)],
                JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
            );
            $pdo->prepare("INSERT INTO club_program_enrollment_events(offer_id,enrollment_id,actor_type,actor_id,action,payload_json) VALUES "
                . "(?,?,'trainer',?,'cancel',?)")->execute([(int) $enrollment['offer_id'],
                 $enrollmentId,
                 $actorTrainerId,
                 $payload]);
            $q = $pdo->prepare("SELECT id,valid_from,valid_to FROM club_roster_members WHERE source='shop' AND source_ref=? AND status='active' ORDER BY id");
            $q->execute(['club_program_enrollment:' . $enrollmentId]);
            $linkedMembers = $q->fetchAll(PDO::FETCH_ASSOC);
            foreach ($linkedMembers as $member) {
                $endDate = $today;
                if ($member['valid_to'] !== null) {
                    $endDate = min($endDate, (string) $member['valid_to']);
                }
                kisRosterEndPeriod($pdo, (int) $member['id'], $actorTrainerId, $endDate, 'Automatické ukončení po stornu objednávky: '
    . trim($reason));
                $ended++;
            }
            if ($linkedMembers === []) {
                $teamIds = array_unique(array_merge([(int) $enrollment['team_id']], clubProgramPhysicalTeamIds(
                    $pdo,
                    $enrollment
                )));
                foreach ($teamIds as $teamId) {
                    $legacyPairs[$teamId . ':' . (int) $enrollment['sportovec_id']] = [(int) $teamId, (int) $enrollment['sportovec_id']];
                }
            }
        }
        foreach ($legacyPairs as [$teamId, $sportovecId]) {
            $linked = clubProgramRuntimeTableExists($pdo, 'club_program_physical_teams');
            $teamCondition = $linked ? '(co.team_id=? OR EXISTS(SELECT 1 FROM club_program_physical_teams pt WHERE pt.program_id=co.program_id AND pt.team_id=?))'
    : 'co.team_id=?';
            $other = $pdo
                ->prepare("SELECT e.id FROM club_program_enrollments e JOIN club_program_offers co ON co.id=e.offer_id WHERE e.sportovec_id=? "
                . "AND {$teamCondition} AND e.status='active' LIMIT 1");
            $other->execute($linked ? [$sportovecId, $teamId, $teamId] : [$sportovecId, $teamId]);
            if ($other->fetchColumn() !== false) {
                continue;
            }
            $q = $pdo->prepare(('SELECT id,valid_from,valid_to FROM club_roster_members WHERE team_id=? AND sportovec_id=? AND source=\'shop\' '
    .
    'AND source_ref IS NULL AND status=\'active\' ORDER BY id'));
            $q->execute([$teamId, $sportovecId]);
            $legacy = $q->fetchAll(PDO::FETCH_ASSOC);
            if (count($legacy) > 1) {
                throw new ClubProgramException('Více starších členství bez odkazu na objednávku vyžaduje ruční kontrolu před stornem.');
            }
            if ($legacy !== []) {
                $endDate = $legacy[0]['valid_to'] === null ? $today : min($today, (string) $legacy[0]['valid_to']);
                kisRosterEndPeriod($pdo, (int) $legacy[0]['id'], $actorTrainerId, $endDate, 'Ukončení staršího členství po stornu objednávky: '
    . trim($reason));
                $ended++;
            }
        }
        return ['cancelled' => count($enrollments), 'rosters_ended' => $ended];
    }
    foreach ($enrollments as $enrollment) {
        $teamIds = array_unique(array_merge([(int) $enrollment['team_id']], clubProgramPhysicalTeamIds(
            $pdo,
            $enrollment
        )));
        foreach ($teamIds as $teamId) {
            $pairs[$teamId . ':' . (int) $enrollment['sportovec_id']] = [$teamId, (int) $enrollment['sportovec_id']];
        }
    }
    ksort($pairs, SORT_STRING);
    $lockedMembers = [];
    $teamIds = [];
    foreach ($pairs as [$teamId]) {
        $teamIds[$teamId] = $teamId;
    }
    sort($teamIds, SORT_NUMERIC);
    foreach ($teamIds as $teamId) {
        $teamSql = 'SELECT id FROM club_teams WHERE id=?';
        if ((string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $teamSql .= ' FOR UPDATE';
        }
        $team = $pdo->prepare($teamSql);
        $team->execute([$teamId]);
        if ($team->fetchColumn() === false) {
            throw new ClubProgramException('Cílová soupiska ukončované účasti nebyla nalezena.');
        }
    }
    foreach ($pairs as $key => [$teamId, $sportovecId]) {
        $memberSql = 'SELECT * FROM club_roster_members WHERE team_id=? AND sportovec_id=?';
        if ((string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $memberSql .= ' FOR UPDATE';
        }
        $member = $pdo->prepare($memberSql);
        $member->execute([$teamId, $sportovecId]);
        $lockedMembers[$key] = $member->fetch(PDO::FETCH_ASSOC);
    }
    foreach ($enrollments as $enrollment) {
        $pdo->prepare("UPDATE club_program_enrollments SET "
            . "status='cancelled',active_token=NULL,ended_at=CURRENT_TIMESTAMP,ended_reason=?,"
                . "ended_by_trainer_id=?,updated_at=CURRENT_TIMESTAMP WHERE id=? AND status='active'")
                ->execute([trim($reason),
             $actorTrainerId,
             (int) $enrollment['id']]);
        require_once __DIR__ . '/club_makeup.php';
        clubMakeupOnEnrollmentCancelled($pdo, (int) $enrollment['id'], $actorTrainerId);
        $payload = json_encode(
            ['order_id' => $orderId,
             'sportovec_id' => (int) $enrollment['sportovec_id'],
             'team_id' => (int) $enrollment['team_id'],
             'reason' => trim($reason)],
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
        );
        $pdo->prepare("INSERT INTO club_program_enrollment_events(offer_id,enrollment_id,actor_type,actor_id,action,payload_json) VALUES "
            . "(?,?,'trainer',?,'cancel',?)")->execute([(int) $enrollment['offer_id'],
             (int) $enrollment['id'],
             $actorTrainerId,
             $payload]);
    }
    $rostersEnded = 0;
    $today = (new DateTimeImmutable('today'))->format('Y-m-d');
    foreach ($pairs as $key => [$teamId, $sportovecId]) {
        $linked = clubProgramRuntimeTableExists($pdo, 'club_program_physical_teams');
        $teamCondition = $linked ? '(co.team_id=? OR EXISTS(SELECT 1 FROM club_program_physical_teams pt WHERE pt.program_id=co.program_id AND pt.team_id=?))'
    : 'co.team_id=?';
        $otherSql = "SELECT e.id FROM club_program_enrollments e JOIN club_program_offers co ON co.id=e.offer_id WHERE e.sportovec_id=? "
                . "AND {$teamCondition} AND e.status='active' LIMIT 1";
        if ((string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
            $otherSql .= ' FOR UPDATE';
        }
        $other = $pdo->prepare($otherSql);
        $other->execute($linked ? [$sportovecId, $teamId, $teamId] : [$sportovecId, $teamId]);
        if ($other->fetchColumn() !== false) {
            continue;
        }
        $member = $lockedMembers[$key];
        if (!$member || (string) $member['status'] !== 'active' || (string) $member['source'] !== 'shop') {
            continue;
        }
        $endDate = max($today, (string) $member['valid_from']);
        $pdo->prepare("UPDATE club_roster_members SET status='removed',valid_to=?,updated_at=CURRENT_TIMESTAMP WHERE id=? AND status='active'")->execute([$endDate,

     (int) $member['id']]);
        $before = json_encode($member, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        $after = json_encode(['status' => 'removed', 'valid_to' => $endDate, 'source' => 'shop'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        $pdo->prepare("INSERT INTO club_roster_events(team_id,roster_member_id,actor_trainer_id,action,before_json,after_json,note) VALUES "
            . "(?,?,?,'remove',?,?,?)")->execute([$teamId,
             (int) $member['id'],
             $actorTrainerId,
             $before,
             $after,
             'Automatické ukončení po stornu objednávky: ' .
             trim($reason)]);
        $rostersEnded++;
    }
    return ['cancelled' => count($enrollments), 'rosters_ended' => $rostersEnded];
}
function clubProgramAssertOrderHasNoActiveEnrollments(PDO $pdo, int $orderId): void
{
    $statement = $pdo->prepare(('SELECT COUNT(*) FROM club_program_enrollments e JOIN shop_order_items oi ON oi.id=e.source_order_item_id '
    .
    'WHERE oi.order_id=? AND e.status=\'active\''));
    $statement->execute([$orderId]);
    if ((int) $statement->fetchColumn() > 0) {
        throw new ClubProgramException('Vratku nelze potvrdit, protože objednávka má stále aktivní programovou účast.');
    }
}
