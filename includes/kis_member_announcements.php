<?php

declare(strict_types=1);

/**
 * Resolve announcements using the published athlete page's person and legacy group targeting.
 * The caller must authorize the selected athlete before using this projection.
 *
 * @return list<array<string,mixed>>
 */
function kisMemberAnnouncements(PDO $pdo, int $person, int $limit = 50, ?int $announcement = null): array
{
    $statement = $pdo->prepare("SELECT DISTINCT o.* FROM oznameni o JOIN oznameni_targets t ON t.oznameni_id=o.id
        WHERE ((t.target_type='sportovec' AND t.target_id=?)
          OR (t.target_type='podskupina' AND t.target_id IN
              (SELECT sp.podskupina_id FROM sportovec_podskupina sp WHERE sp.sportovec_id=?))
          OR (t.target_type='skupina' AND t.target_id IN
              (SELECT p.skupina_id FROM sportovec_podskupina sp JOIN podskupiny p ON p.id=sp.podskupina_id WHERE sp.sportovec_id=?)))"
        . ($announcement === null ? '' : ' AND o.id=?') . ' ORDER BY o.datum DESC,o.id DESC LIMIT ' . max(1, min(50, $limit)));
    $statement->execute($announcement === null ? [$person, $person, $person] : [$person, $person, $person, $announcement]);
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

function kisMemberAnnouncementText(string $html): string
{
    $plain = preg_replace('~<(?:br\b[^>]*|/(?:p|div|li|h[1-6]))>~i', "\n", $html) ?? $html;
    return trim(html_entity_decode(strip_tags($plain), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
}
