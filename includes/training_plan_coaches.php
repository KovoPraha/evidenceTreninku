<?php

declare(strict_types=1);

require_once __DIR__ . '/member_charge_read.php';

/** SQL identifiers and expressions are supplied by the calling query, never by user input. */
function trainingPlanCoachMatch(PDO $pdo, string $planAlias, int|string $coach): string
{
    $primary = "$planAlias.trener_id=$coach";
    if (!memberChargeReadTableExists($pdo, 'training_plan_coaches')) {
        return $primary;
    }
    return "($primary OR EXISTS (SELECT 1 FROM training_plan_coaches pc WHERE pc.plan_id = $planAlias.id AND pc.trainer_id = $coach))";
}

function trainingPlanCoachNamesSql(PDO $pdo, string $planAlias): string
{
    $match = trainingPlanCoachMatch($pdo, $planAlias, 'pc_name.id');
    if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        return "(SELECT GROUP_CONCAT(pc_name.jmeno ORDER BY pc_name.jmeno,pc_name.id SEPARATOR ', ') FROM treneri pc_name WHERE $match)";
    }
    return "(SELECT GROUP_CONCAT(pc_name.jmeno, ', ') FROM treneri pc_name WHERE $match)";
}

/** @return list<int> The primary coach is listed first, including on legacy plans. */
function trainingPlanCoachIds(PDO $pdo, int $planId, int $primary, bool $lock = false): array
{
    $ids = $primary > 0 ? [$primary] : [];
    if (!memberChargeReadTableExists($pdo, 'training_plan_coaches')) {
        return $ids;
    }
    $locking = $lock && $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
    $q = $pdo->prepare('SELECT trainer_id FROM training_plan_coaches WHERE plan_id=? ORDER BY trainer_id' . $locking);
    $q->execute([$planId]);
    return array_values(array_unique([...$ids, ...array_map('intval', $q->fetchAll(PDO::FETCH_COLUMN))]));
}

/** Called with the plan locked and its primary coach saved in the same transaction. */
function trainingPlanReplaceAdditionalCoaches(PDO $pdo, int $planId, array $coachIds): void
{
    $additional = array_slice($coachIds, 1);
    if (!memberChargeReadTableExists($pdo, 'training_plan_coaches')) {
        if ($additional !== []) {
            throw new RuntimeException('Pro více trenérů je potřeba aktualizovat databázi.');
        }
        return;
    }
    $pdo->prepare('DELETE FROM training_plan_coaches WHERE plan_id=?')->execute([$planId]);
    $insert = $pdo->prepare('INSERT INTO training_plan_coaches (plan_id, trainer_id) VALUES (?,?)');
    foreach ($additional as $id) {
        $insert->execute([$planId, $id]);
    }
}

/** Preserve the primary coach when possible and keep the remaining IDs in a stable order. */
function trainingPlanCoachSelection(array $submitted, int $preferredPrimary): array
{
    $ids = array_values(array_unique(array_filter(array_map(
        static fn (mixed $id): int => is_scalar($id) && ctype_digit((string)$id) ? (int)$id : 0,
        $submitted
    ))));
    sort($ids, SORT_NUMERIC);
    if (in_array($preferredPrimary, $ids, true)) {
        return [$preferredPrimary, ...array_values(array_diff($ids, [$preferredPrimary]))];
    }
    return $ids;
}

/** Validate the full selection under the same transaction that saves the plan. */
function trainingPlanAssertActiveCoaches(PDO $pdo, array $coachIds): void
{
    $lock = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
    $q = $pdo->prepare('SELECT id FROM treneri WHERE id=? AND aktivni=1' . $lock);
    sort($coachIds, SORT_NUMERIC);
    foreach ($coachIds as $id) {
        $q->execute([$id]);
        if (!$q->fetchColumn()) {
            throw new RuntimeException('Vybraný trenér již není aktivní.');
        }
    }
}

/** Preselect the team on shared plans, preserving the existing single-coach substitution behavior. */
function trainingPlanRecordingCoaches(PDO $pdo, array $planned, int $actor): array
{
    if (count($planned) < 2) {
        return [$actor];
    }
    $marks = implode(',', array_fill(0, count($planned), '?'));
    $q = $pdo->prepare("SELECT id FROM treneri WHERE aktivni=1 AND id IN ($marks) ORDER BY id");
    $q->execute($planned);
    return array_values(array_unique([$actor, ...array_map('intval', $q->fetchAll(PDO::FETCH_COLUMN))]));
}
