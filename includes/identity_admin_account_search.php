<?php

declare(strict_types=1);

/** @return array{accounts: list<array<string,mixed>>, previous_offset: ?int, next_offset: ?int} */
function identityAdminSearchAccounts(PDO $pdo, string $query, int $offset): array
{
    $pageSize = 20;
    $query = trim(mb_substr($query, 0, 254, 'UTF-8'));
    $conditions = [];
    $parameters = [];
    if (preg_match('/^#?([0-9]+)$/D', $query, $id)) {
        $conditions[] = 'id = ?';
        $parameters[] = ltrim($id[1], '0') ?: '0';
    } elseif ($query !== '') {
        $terms = preg_split('/\s+/u', $query, 8, PREG_SPLIT_NO_EMPTY) ?: [$query];
        foreach ($terms as $term) {
            $pattern = '%' . strtr($term, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
            $conditions[] = "(prijmeni COLLATE utf8mb4_unicode_ci LIKE ? ESCAPE '!'"
                . " OR jmeno COLLATE utf8mb4_unicode_ci LIKE ? ESCAPE '!'"
                . " OR email COLLATE utf8mb4_unicode_ci LIKE ? ESCAPE '!')";
            array_push($parameters, $pattern, $pattern, $pattern);
        }
    }

    $sql = 'SELECT id, jmeno, prijmeni, email, email_overeno, aktivni FROM verejni_uzivatele';
    if ($conditions !== []) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }
    $sql .= ' ORDER BY prijmeni COLLATE utf8mb4_czech_ci,'
        . ' jmeno COLLATE utf8mb4_czech_ci, id'
        . ' LIMIT ' . ($pageSize + 1) . ' OFFSET ' . max(0, $offset);
    $statement = $pdo->prepare($sql);
    $statement->execute($parameters);
    $accounts = $statement->fetchAll(PDO::FETCH_ASSOC);

    return [
        'accounts' => array_slice($accounts, 0, $pageSize),
        'previous_offset' => $offset > 0 ? max(0, $offset - $pageSize) : null,
        'next_offset' => count($accounts) > $pageSize ? $offset + $pageSize : null,
    ];
}
