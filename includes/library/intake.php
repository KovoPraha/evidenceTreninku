<?php

declare(strict_types=1);

require_once __DIR__.'/articles.php';
require_once __DIR__.'/intake_text.php';

function kbIntakeSetting(string $name): string
{
    return (string)(defined($name) ? constant($name) : getenv($name));
}

function kbIntakeOwner(array $actor): bool
{
    return kbEnabled() && !empty($actor['chief']) && (int)$actor['id'] > 0
        && (string)$actor['id'] === kbIntakeSetting('KIS_LIBRARY_IMPORT_OWNER');
}

function kbIntakeCredential(#[SensitiveParameter] string $key): bool
{
    return kbEnabled() && preg_match('/^[a-f0-9]{64}$/D', $key) === 1
        && preg_match('/^[1-9][0-9]*$/D', kbIntakeSetting('KIS_LIBRARY_IMPORT_OWNER')) === 1
        && hash_equals(kbIntakeSetting('KIS_LIBRARY_DRAFT_AUTH'), kbIntakeSetting('KIS_LIBRARY_IMPORT_OWNER').':'.hash('sha256', $key));
}

// Serialise receipt lookup and insert with access changes. Receipts outlive discarded drafts.
function kbImportDraft(PDO $db, #[SensitiveParameter] string $source, string $request, #[SensitiveParameter] ?string $key = null): int
{
    kbCheck(preg_match('/^[a-zA-Z0-9_-]{16,80}$/D', $request) === 1);
    $payload = kbInputPayload($source);
    $digest = hash('sha256', trim(str_replace(["\r\n","\r"], "\n", $source)));
    return kbSaveImport($db, $payload, $digest, $request, $key)[0];
}

/** @return array{int,bool} Version ID and whether this request created it. */
function kbSaveImport(PDO $db, array $payload, string $digest, string $request, #[SensitiveParameter] ?string $key): array
{
    return staffAccessTransaction($db, static function () use ($db, $key, $payload, $digest, $request): array {
        $owner = (int)kbIntakeSetting('KIS_LIBRARY_IMPORT_OWNER');
        kbCheck($owner > 0);
        if ($key === null) {
            $actor = kbActor($db);
        } else {
            kbCheck(kbIntakeCredential($key));
            $actor = kbCoaches($db, $owner)[$owner] ?? [];
        }
        kbCheck(kbIntakeOwner($actor));
        $ref = hash('sha256', $request);
        $receipts = kbQuery($db, "SELECT target,details,happened FROM kb_audit WHERE actor=? AND event='draft_import'", [$owner]);
        $recent = 0;
        $duplicate = null;
        while ($row = $receipts->fetch(PDO::FETCH_ASSOC)) {
            $meta = json_decode($row['details'], true, 8, JSON_THROW_ON_ERROR);
            $recent += (int)($row['happened'] > time() - 3600);
            if ($meta['ref'] === $ref || ($key !== null && $meta['digest'] === $digest)) {
                kbCheck($meta['digest'] === $digest, 'Tento požadavek už obsahoval jiný text. Začněte nové vložení.');
                $duplicate = (int)$row['target'];
                break;
            }
        }
        $receipts->closeCursor();
        if ($duplicate !== null) {
            $draft = kbVersion($db, $duplicate);
            kbCheck(!$draft['published'] && !$draft['archived'] && $draft['owner'] === $owner, 'Koncept již není k úpravám.');
            return [$duplicate,false];
        }
        kbCheck($recent < 30, 'Limit 30 vložení za hodinu byl vyčerpán. Zkuste to později.');
        $id = kbStartArticle($db, $owner);
        if ($payload['images']) {
            // Rebuild private file links with the final version ID, assigned under the lock.
            $clean = kbClean($payload['body'], $payload['files'], $id);
            kbCheck($clean['images'] === $payload['images']);
            $payload = $clean + $payload;
        }
        kbQuery($db, 'UPDATE kb_versions SET payload=? WHERE id=?', [kbJson($payload),$id]);
        kbAudit($db, $owner, 'draft_import', $id, ['ref' => $ref,'digest' => $digest]);
        return [$id,true];
    });
}
