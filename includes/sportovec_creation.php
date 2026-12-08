<?php

declare(strict_types=1);

require_once __DIR__ . '/auth_session.php';
require_once __DIR__ . '/funkce.php';
require_once __DIR__ . '/person_match.php';
require_once __DIR__ . '/person_sensitive.php';

function sportovecCreationFields(): array
{
    return [
        'jmeno' => ['Jméno', 100],
        'prijmeni' => ['Příjmení', 100],
        'narozeni' => ['Datum narození', 10],
        'birth_number' => ['Rodné číslo', 11],
        'email' => ['Kontaktní e-mail', 255],
        'adresa_ulice' => ['Ulice', 200],
        'adresa_cp' => ['Číslo popisné', 20],
        'adresa_co' => ['Číslo orientační', 20],
        'adresa_obec' => ['Obec nebo městská část', 100],
        'adresa_psc' => ['PSČ', 10],
    ];
}

function sportovecCreationParseRow(string $row): array
{
    $row = preg_replace('/^\xEF\xBB\xBF/', '', trim($row, "\r\n")) ?? $row;
    if (strlen($row) > 4096 || preg_match('/[\r\n]/', $row)) {
        throw new InvalidArgumentException('Vložte vždy jeden řádek s údaji jedné osoby.');
    }
    $columns = array_map('trim', explode("\t", $row));
    if (count($columns) !== 6) {
        throw new InvalidArgumentException('Řádek musí mít šest sloupců oddělených tabulátory.');
    }
    [$first, $last, $birth, $birthNumber, $address, $email] = $columns;
    // Při kopírování z poznámky může za e-mailem zůstat značka zalomení nebo Markdownu.
    $email = rtrim($email, " \t\\*");
    $addressParts = explode(',', $address, 2);
    $street = trim($addressParts[0]);
    $city = trim($addressParts[1] ?? '');
    $houseNumber = $orientationNumber = $postalCode = '';
    if (preg_match('~^(?:(.*?)\s+)?([0-9]+[\p{L}]?)(?:\s*/\s*([0-9]+[\p{L}]?))?$~uD', $street, $parts)) {
        $street = trim($parts[1]);
        $houseNumber = $parts[2];
        $orientationNumber = $parts[3] ?? '';
    }
    if (preg_match('/^(\d{3} ?\d{2})\s+(.+)$/uD', $city, $parts)) {
        $postalCode = $parts[1];
        $city = $parts[2];
    }
    return [
        'jmeno' => $first, 'prijmeni' => $last, 'narozeni' => $birth,
        'birth_number' => $birthNumber, 'email' => $email,
        'adresa_ulice' => $street, 'adresa_cp' => $houseNumber, 'adresa_co' => $orientationNumber,
        'adresa_obec' => $city, 'adresa_psc' => $postalCode,
    ];
}

function sportovecCreationValidate(array $input): array
{
    $data = [];
    foreach (sportovecCreationFields() as $field => [$label, $limit]) {
        $value = $input[$field] ?? '';
        if (!is_string($value) || !mb_check_encoding($value, 'UTF-8')
            || mb_strlen($value) > $limit || preg_match('/[\x00-\x1F\x7F]/', $value)
        ) {
            throw new InvalidArgumentException('Zkontrolujte pole „' . $label . '“.');
        }
        $data[$field] = trim($value);
    }
    $date = $data['narozeni'];
    if (preg_match('/^(\d{1,2})\.(\d{1,2})\.(\d{4})$/D', $date, $parts)) {
        $date = sprintf('%04d-%02d-%02d', (int)$parts[3], (int)$parts[2], (int)$parts[1]);
    }
    if ($data['jmeno'] === '' || $data['prijmeni'] === ''
        || personMatchV1BirthDate($date) === null || $date < '1000-01-01' || $date > date('Y-m-d')
    ) {
        throw new InvalidArgumentException('Vyplňte jméno, příjmení a platné datum narození ve formátu DD.MM.RRRR.');
    }
    $data['narozeni'] = $date;
    if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException('Zadejte platný kontaktní e-mail nebo pole ponechte prázdné.');
    }
    if ($data['birth_number'] !== '') {
        $data['birth_number'] = personSensitiveValidateBirthNumber($data['birth_number'], $date);
    }
    return $data;
}

function sportovecCreationCheck(PDO $pdo, array $data, ?array $keys = null): array
{
    if ($data['birth_number'] !== '') {
        $config = personSensitiveConfig($keys);
        $blindIndex = hash_hmac('sha256', $data['birth_number'], $config['index_key'], true);
        $sensitive = $pdo->prepare('SELECT 1 FROM osoba_citlive_udaje WHERE rc_blind_index=? LIMIT 1');
        $sensitive->execute([$blindIndex]);
        $legacy = $pdo->prepare("SELECT 1 FROM sportovci WHERE REPLACE(REPLACE(rc,'/',''),' ','')=? LIMIT 1");
        $legacy->execute([$data['birth_number']]);
        if ($sensitive->fetchColumn() || $legacy->fetchColumn()) {
            throw new InvalidArgumentException('Toto rodné číslo už je v evidenci. Vyhledejte stávající osobu nebo ověřte podklad.');
        }
    }
    return personMatchV1($pdo, $data);
}

function sportovecCreationReviewCode(array $data, array $match, string $key): string
{
    return hash_hmac('sha256', json_encode([$data, $match['candidates']], JSON_THROW_ON_ERROR), $key);
}

function sportovecCreationConfirm(
    PDO $pdo,
    array $data,
    string $reviewCode,
    string $reviewKey,
    string $reason,
    int $actor,
    ?array $keys = null
): int {
    $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
    if ($mysql && (int)$pdo->query("SELECT GET_LOCK('evidence:manual-person-create', 5)")->fetchColumn() !== 1) {
        throw new RuntimeException('Pro založení osoby se nepodařilo získat zámek.');
    }

    try {
        $pdo->beginTransaction();
        auth_session_refresh_trainer_authorization($pdo, $actor);
        if (!canAccess('sprava_sportovcu') || !roleAtLeast('admin')
            || !in_array(staffActivePosition(), staffRouteAllowedPositions('sprava_sportovcu.php'), true)
        ) {
            throw new DomainException('Tuto akci smí provést pouze oprávněný správce.');
        }
        $match = sportovecCreationCheck($pdo, $data, $keys);
        if ($reviewKey === '' || !hash_equals(sportovecCreationReviewCode($data, $match, $reviewKey), $reviewCode)) {
            throw new InvalidArgumentException('Údaje nebo nalezené shody se změnily. Zkontrolujte je znovu před založením.');
        }
        if ($match['level'] === PERSON_MATCH_EXACT && (mb_strlen($reason) < 10 || mb_strlen($reason) > 1000)) {
            throw new InvalidArgumentException('Napište důvod výjimky v délce 10 až 1 000 znaků.');
        }

        $id = personMatchV1CreateManual($pdo, $data);
        $pdo->prepare('UPDATE sportovci SET adresa_ulice=?,adresa_cp=?,adresa_co=?,adresa_obec=?,adresa_psc=? WHERE id=?')
            ->execute([
                $data['adresa_ulice'] ?: null,
                $data['adresa_cp'] !== '' ? $data['adresa_cp'] : null,
                $data['adresa_co'] !== '' ? $data['adresa_co'] : null,
                $data['adresa_obec'] ?: null,
                $data['adresa_psc'] !== '' ? $data['adresa_psc'] : null,
                $id,
            ]);

        if ($data['birth_number'] !== '') {
            $token = bin2hex(random_bytes(16));
            $encrypted = personSensitiveEncrypt($data['birth_number'], $token, 0, $keys, $id);
            $pdo->prepare('INSERT INTO osoba_citlive_udaje '
                . '(record_token,request_id,sportovec_id,rc_ciphertext,rc_nonce,rc_key_version,rc_blind_index,contract_version,status) '
                . "VALUES (?,NULL,?,?,?,?,?,'person-sensitive-person-v1','approved')")
                ->execute([$token, $id, $encrypted['ciphertext'], $encrypted['nonce'], $encrypted['key_version'], $encrypted['blind_index']]);
        }

        $auditAction = match ($match['level']) {
            PERSON_MATCH_EXACT => 'override_create',
            PERSON_MATCH_SIMILARITY => 'similarity_create',
            default => 'create',
        };
        personMatchV1Audit($pdo, $actor, $auditAction, $match, $id, $match['level'] === PERSON_MATCH_EXACT ? $reason : '', [
            'source' => 'sprava_sportovcu',
            'birth_number_stored' => $data['birth_number'] !== '',
        ]);
        $pdo->commit();
        return $id;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    } finally {
        if ($mysql) {
            $pdo->query("SELECT RELEASE_LOCK('evidence:manual-person-create')")->fetchColumn();
        }
    }
}
