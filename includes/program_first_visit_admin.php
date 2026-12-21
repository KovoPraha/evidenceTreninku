<?php

declare(strict_types=1);

require_once __DIR__ . '/program_first_visit.php';
require_once __DIR__ . '/club_program_admission.php';

/** Keyset pagination keeps each enrollment visible once as staff work through exceptions. */
function firstVisitRegistrarPage(PDO $pdo, int $offerId, int $before, bool $tasksOnly, int $personId = 0): array
{
    $result = [];
    do {
        $where = $offerId > 0 ? ' AND o.id=?' : '';
        $params = $offerId > 0 ? [$offerId] : [];
        if ($personId > 0) {
            $where .= ' AND e.sportovec_id=?';
            $params[] = $personId;
        }
        if ($before > 0) {
            $where .= ' AND e.id<?';
            $params[] = $before;
        }
        $query = $pdo->prepare(firstVisitEnrollmentSql() . $where . ' ORDER BY e.id DESC LIMIT 40');
        $query->execute($params);
        $batch = $query->fetchAll(PDO::FETCH_ASSOC);
        $candidates = firstVisitCandidateMap($pdo, $batch);
        foreach ($batch as $row) {
            $before = (int) $row['id'];
            $plans = $candidates[$row['id']] ?? [];
            $plan = firstVisitSelectedPlan($row, $plans);
            $missing = trim((string) $row['visit_meeting']) === '' || trim((string) $row['visit_equipment']) === '' || trim((string) $row['visit_contact']) === '';
            if ($tasksOnly && $plan && !$missing) {
                continue;
            }
            if (count($result) === 20) {
                return ['rows' => $result, 'next' => (int) $result[19]['id']];
            }
            $result[] = $row + ['plans' => $plans, 'plan' => $plan, 'missing' => $missing];
        }
    } while (count($batch) === 40);
    return ['rows' => $result, 'next' => 0];
}

function firstVisitSave(PDO $pdo, int $actor, array $input): void
{
    $offer = (int) ($input['offer_id'] ?? 0);
    $revision = filter_var($input['revision'] ?? null, FILTER_VALIDATE_INT);
    if ($offer < 1 || $revision === false || $revision < 0) {
        throw new InvalidArgumentException('Otevřete aktuální nabídku.');
    }
    $pdo->beginTransaction();
    try {
        clubAdmissionActor($pdo, $actor);
        if (($input['action'] ?? '') === 'instructions') {
            $values = [];
            foreach (['visit_meeting' => 240, 'visit_equipment' => 500, 'visit_contact' => 240] as $key => $limit) {
                $value = $input[$key] ?? null;
                if (!is_string($value) || mb_strlen(trim($value)) > $limit) {
                    throw new InvalidArgumentException('Zkontrolujte délku a obsah pokynů.');
                }
                $values[] = trim($value);
            }
            $update = $pdo->prepare('UPDATE club_program_offers SET visit_meeting=?,visit_equipment=?,visit_contact=?,visit_revision=visit_revision+1
                WHERE id=? AND visit_revision=?');
            $update->execute([...$values, $offer, $revision]);
        } elseif (($input['action'] ?? '') === 'plan') {
            $enrollment = (int) ($input['enrollment_id'] ?? 0);
            $plan = filter_var($input['plan_id'] ?? null, FILTER_VALIDATE_INT);
            $read = $pdo->prepare(firstVisitEnrollmentSql() . ' AND e.id=? AND e.offer_id=?' . shopInventoryLock($pdo));
            $read->execute([$enrollment, $offer]);
            $row = $read->fetch(PDO::FETCH_ASSOC);
            if (!$row || $plan === false || $plan < 0 || ($plan > 0 && !isset(firstVisitCandidates($pdo, $row)[$plan]))) {
                throw new DomainException('Termín nebo účast už neodpovídají nabídce a soupisce. Obnovte seznam.');
            }
            $update = $pdo->prepare('UPDATE club_program_enrollments SET visit_plan_id=?,visit_revision=visit_revision+1 WHERE id=? AND visit_revision=?');
            $update->execute([$plan ?: null, $enrollment, $revision]);
        } else {
            throw new InvalidArgumentException('Neznámá změna první návštěvy.');
        }
        if ($update->rowCount() !== 1) {
            throw new DomainException('Údaje mezitím změnil jiný pracovník. Obnovte stránku a zkontrolujte je.');
        }
        $pdo->commit();
    } catch (Throwable $exception) {
        $pdo->rollBack();
        throw $exception;
    }
}
