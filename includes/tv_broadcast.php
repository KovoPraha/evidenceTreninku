<?php

declare(strict_types=1);

function tvPrague(): DateTimeZone
{
    return new DateTimeZone('Europe/Prague');
}

/** Resolve local wall time to a unique instant, rejecting both DST gaps and repeated clock times. */
function tvLocalTime(mixed $date, mixed $time, bool $end = false): int
{
    $utc = new DateTimeZone('UTC');
    if (!is_string($date) || !preg_match('/^[2-9][0-9]{3}-[0-9]{2}-[0-9]{2}$/D', $date)
        || !is_string($time) || ($time !== '' && !preg_match('/^[0-9]{2}:[0-9]{2}$/D', $time))) {
        throw new InvalidArgumentException('Zadejte platné datum a čas.');
    }
    $value = "$date " . ($time === '' ? '00:00' : $time);
    $local = DateTimeImmutable::createFromFormat('!Y-m-d H:i', $value, $utc);
    if ($local === false || $local->format('Y-m-d H:i') !== $value) {
        throw new InvalidArgumentException('Zadejte platné datum a čas.');
    }
    if ($end && $time === '') {
        $local = $local->modify('+1 day');
    }
    $wall = $local->getTimestamp();
    $zone = tvPrague();
    $matches = [];
    foreach ($zone->getTransitions($wall - 86400, $wall + 86400) ?: [] as $transition) {
        $instant = $wall - $transition['offset'];
        if ($local->setTimestamp($instant)->setTimezone($zone)->format('Y-m-d H:i') === $local->format('Y-m-d H:i')) {
            $matches[$instant] = $instant;
        }
    }
    if (count($matches) !== 1) {
        throw new InvalidArgumentException('Tento místní čas při změně hodin neexistuje nebo nastane dvakrát. Zvolte jiný čas.');
    }
    return reset($matches);
}

function tvScheduleInput(array $input): array
{
    $channel = filter_var($input['channel_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $start = tvLocalTime($input['start_date'] ?? null, $input['start_time'] ?? '');
    $endTime = $input['end_time'] ?? '';
    $end = tvLocalTime($input['end_date'] ?? null, $endTime, true);
    if ($channel === false || $start >= $end) {
        throw new InvalidArgumentException('Vyberte TV adresu a konec platnosti po jejím začátku.');
    }
    return ['channel' => $channel, 'start' => $start, 'end' => $end, 'date_only' => $endTime === ''];
}

function tvScheduleDate(int|string|null $timestamp, bool $inclusiveEnd = false): ?DateTimeImmutable
{
    if ($timestamp === null) {
        return null;
    }
    $local = (new DateTimeImmutable('@' . $timestamp))->setTimezone(tvPrague());
    return $inclusiveEnd ? $local->modify('-1 day') : $local;
}

/** Lock the route and edited programme in primary-key order before checking other allocations on that route. */
function tvLockSchedule(PDO $pdo, int $program, int $channel): void
{
    $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
    if (!$mysql) {
        // Acquire SQLite's write lock before reading the other allocations.
        $pdo->prepare('UPDATE tv_programs SET lock_version=lock_version WHERE id=?')->execute([$channel]);
    }
    $query = $pdo->prepare('SELECT id FROM tv_programs WHERE id IN (?,?) ORDER BY id' . ($mysql ? ' FOR UPDATE' : ''));
    $query->execute([min($program, $channel), max($program, $channel)]);
    if (!in_array($channel, array_map('intval', $query->fetchAll(PDO::FETCH_COLUMN)), true)) {
        throw new InvalidArgumentException('TV adresa nebyla nalezena.');
    }
}

function tvAssertScheduleAvailable(PDO $pdo, int $id, array $window): void
{
    $query = $pdo->prepare('SELECT id,name FROM tv_programs WHERE tv_channel_id=? AND id<>? AND archived=0 AND tv_paused=0'
        . ' AND tv_starts_at<? AND tv_ends_at>? ORDER BY tv_starts_at,id LIMIT 1');
    $query->execute([$window['channel'], $id, $window['end'], $window['start']]);
    $conflict = $query->fetch(PDO::FETCH_ASSOC);
    if ($conflict) {
        throw new TvConflictException('Platnost se překrývá s programem „' . $conflict['name'] . '“ (č. ' . $conflict['id'] . ').');
    }
}

/** All public lookups share the same selection, including whether an asset can be served anonymously. */
function tvPlaybackCte(): string
{
    return <<<'SQL'
        WITH slots AS (
            SELECT id,tv_channel_id,tv_ends_at,published_revision_id
            FROM tv_programs
            WHERE tv_starts_at<=? AND tv_ends_at>? AND archived=0 AND tv_paused=0
        ), playback AS (
            SELECT id AS channel_id,id AS program_id,published_revision_id AS revision_id,
                'direct' AS mode,NULL AS ends_at
            FROM tv_programs
            WHERE archived=0 AND tv_paused=0 AND (
                (tv_channel_mode IS NULL AND tv_channel_id IS NULL)
                OR (tv_channel_mode='direct' AND tv_channel_id=id)
            )
            UNION ALL
            SELECT c.id,s.id,s.published_revision_id,'auto',s.tv_ends_at
            FROM tv_programs c JOIN slots s ON s.tv_channel_id=c.id
            WHERE c.tv_channel_mode='auto'
                AND NOT EXISTS (SELECT 1 FROM slots o WHERE o.tv_channel_id=c.id AND o.id<>s.id)
            UNION ALL
            SELECT c.id,p.id,p.published_revision_id,'manual',NULL
            FROM tv_programs c JOIN tv_programs p ON p.id=c.tv_override_id
            WHERE c.tv_channel_mode='manual' AND p.archived=0 AND p.tv_paused=0
        )
        SQL;
}

function tvProgramStatus(array $program, array $onAir, int $now): string
{
    if ((int)$program['archived']) {
        return 'Archivovaný';
    }
    if ((int)$program['tv_paused']) {
        return 'Pozastavený';
    }
    if (isset($onAir[(int)$program['id']])) {
        return 'Aktuálně vysílaný';
    }
    if (!$program['published_revision_id']) {
        return 'Koncept';
    }
    if ($program['tv_ends_at'] !== null && (int)$program['tv_ends_at'] <= $now) {
        return 'Ukončený';
    }
    if ($program['tv_channel_id'] !== null) {
        return 'Naplánovaný';
    }
    return 'Zveřejněný';
}
