<?php

declare(strict_types=1);

require_once __DIR__ . '/content.php';

const KB_SELECT = "SELECT v.*,a.author,a.revision AS article_revision,a.current_id,a.archived,COALESCE(t.jmeno,'Bývalý trenér') AS jmeno,
    o.jmeno AS editor FROM kb_versions v JOIN kb_articles a ON a.id=v.article LEFT JOIN treneri t ON t.id=a.author LEFT JOIN treneri o ON o.id=v.owner WHERE ";
const KB_STALE = 'Mezitím vznikla novější změna. Otevřete poslední verzi, před další úpravou porovnejte texty.';

function kbDecode(array $row): array
{
    $data = json_decode($row['payload'], true, 32, JSON_THROW_ON_ERROR);
    unset($row['payload']);
    foreach (['article','id','author','owner','method','published','revision','modified','base_revision','current_id','article_revision'] as $key) {
        $row[$key] = (int)$row[$key];
    }
    return $row + $data;
}

function kbVersion(PDO $db, int $id): array
{
    $row = kbQuery($db, KB_SELECT.'v.id=?'.staffAccessLockClause($db), [$id])->fetch(PDO::FETCH_ASSOC);
    kbCheck((bool)$row);
    return kbDecode($row);
}

function kbCatalog(PDO $db, array $actor, bool $archived = false): array
{
    kbCheck(!$archived || $actor['chief']);
    $sql = KB_SELECT.'a.current_id=v.id AND v.published=1 AND a.archived=? ORDER BY v.modified DESC,v.id DESC';
    $result = [];
    foreach (kbQuery($db, $sql, [(int)$archived])->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $v = kbDecode($row);
        $result[$v['article']] = kbProject($v, $actor);
    }
    return $result;
}

function kbDrafts(PDO $db, array $actor): array
{
    $sql = KB_SELECT.'v.published=0 AND (v.owner=? OR CAST(? AS SIGNED)=1) ORDER BY v.modified DESC,v.id DESC';
    return array_map('kbDecode', kbQuery($db, $sql, [$actor['id'],(int)$actor['chief']])->fetchAll(PDO::FETCH_ASSOC));
}

function kbAccessibleVersion(PDO $db, array $actor, int $id): array
{
    $v = kbVersion($db, $id);
    if (!$v['published']) {
        kbCheck($v['owner'] === (int)$actor['id'] || $actor['chief']);
    } elseif ($v['current_id'] === $id && !$v['archived']) {
        kbCheck(kbCanRead($v, $actor));
    } else {
        kbCheck($actor['chief'] || (kbCanManage($v, $actor) && !$v['archived'] && kbCanManage(kbVersion($db, $v['current_id']), $actor)));
    }
    return $v;
}

function kbHistory(PDO $db, array $actor, array $v): array
{
    kbCheck(kbCanManage($v, $actor));
    $result = [];
    foreach (kbQuery($db, KB_SELECT.'a.id=? AND v.published=1 ORDER BY v.modified DESC,v.id DESC', [$v['article']])->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $old = kbDecode($row);
        if (kbCanManage($old, $actor)) {
            $result[] = $old;
        }
    }
    return $result;
}

function kbNewDraft(PDO $db, int $author, int $article, int $base, ?array $source = null): int
{
    kbQuery($db, 'INSERT INTO kb_versions(article,owner,base_revision,payload,modified) VALUES (?,?,?,?,?)', [$article,$author,$base,'{}',time()]);
    $id = (int)$db->lastInsertId();
    if ($source) {
        $source['tags'] = implode(',', $source['tags']);
        $data = kbPayload($source, $source['files'], $id);
        kbQuery($db, 'UPDATE kb_versions SET payload=? WHERE id=?', [kbJson($data),$id]);
    }
    kbAudit($db, $author, 'draft', $id, ['article' => $article,'from' => $source['id'] ?? null]);
    return $id;
}

function kbStartArticle(PDO $db, int $user): int
{
    kbCheck($db->inTransaction());
    kbQuery($db, 'INSERT INTO kb_articles(author) VALUES(?)', [$user]);
    return kbNewDraft($db, $user, (int)$db->lastInsertId(), 1);
}

// Each command binds to one session principal, a specific version and, for publication changes, an article revision.
function kbWrite(PDO $db, array $post, array $uploads = [], array $pictures = []): string
{
    $created = [];
    $removed = [];
    $db->beginTransaction();
    try {
        $actor = kbActor($db);
        $user = (int)$actor['id'];
        $action = $post['action'] ?? '';
        $id = (int)($post['version'] ?? 0);
        if ($action === 'save' && !$id) {
            $id = kbStartArticle($db, $user);
        }
        $v = kbAccessibleVersion($db, $actor, $id);
        $article = $v['article'];
        $to = 'article='.$article;
        if ($action === 'save' || $action === 'discard' || $action === 'publish') {
            kbCheck(!$v['published'] && $user === $v['owner']);
            kbCheck((int)($post['revision'] ?? 0) === $v['revision'], KB_STALE);
        } else {
            kbCheck($v['published'] && kbCanManage($v, $actor));
        }
        if ($action === 'save') {
            $files = kbFiles($v['files'] ?? [], $post, $uploads, $created);
            $removed = array_keys(array_diff_key($v['files'] ?? [], $files));
            $data = kbPayload($post, $files, $id);
            if ($pictures || !empty($post['pictureCount'])) {
                $data = kbPlacePictures($data, $id, kbPictureBytes($pictures), (array)($post['pictureCaption'] ?? []), (int)($post['pictureCount'] ?? 0), $created);
            }
            kbCheck($actor['chief'] || (count($data['groups']) <= 1 && !array_diff($data['groups'], $actor['groups'])), 'Zvolte jednu z vlastních skupin.');
            kbQuery($db, 'UPDATE kb_versions SET payload=?,revision=revision+1,modified=? WHERE id=?', [kbJson($data),time(),$id]);
            $to = isset($post['preview']) ? 'version='.$id : 'edit='.$id;
        } elseif ($action === 'discard') {
            kbCheck(isset($post['confirmed']), 'Potvrďte zahození konceptu.');
            $removed = array_keys($v['files']);
            kbQuery($db, 'DELETE FROM kb_versions WHERE id=?', [$id]);
            if (!$v['current_id']) {
                kbQuery($db, 'DELETE FROM kb_articles WHERE id=?', [$article]);
            }
            $to = 'tab=drafts';
        } else {
            kbCheck((int)($post['article_revision'] ?? 0) === $v['article_revision'], KB_STALE);
            if ($action === 'copy') {
                $next = kbNewDraft($db, $user, $article, $v['article_revision'], $v);
                $to = 'edit='.$next;
            } elseif ($action === 'publish') {
                kbCheck($v['base_revision'] === $v['article_revision'], KB_STALE);
                if ($v['current_id']) {
                    kbCheck(kbCanManage(kbVersion($db, $v['current_id']), $actor) && (!$v['archived'] || $actor['chief']));
                }
                kbCheck(($post['confirmed'] ?? '') === '1' && (int)($post['label'] ?? -1) === (int)$actor['chief'], 'Zkontrolujte označení, publikum a potvrďte vydání.');
                kbValidate($v, $actor, kbCatalog($db, $actor));
                kbQuery($db, 'UPDATE kb_versions SET published=1,method=?,modified=? WHERE id=?', [(int)$actor['chief'],time(),$id]);
                kbQuery($db, 'UPDATE kb_articles SET current_id=?,archived=0,revision=revision+1 WHERE id=?', [$id,$article]);
            } else {
                kbCheck($v['current_id'] === $id && !$v['archived'] && ($post['confirmed'] ?? '') === '1');
                if ($action === 'promote') {
                    kbCheck($actor['chief'] && !$v['method']);
                    kbQuery($db, 'UPDATE kb_versions SET method=1 WHERE id=?', [$id]);
                    kbQuery($db, 'UPDATE kb_articles SET revision=revision+1 WHERE id=?', [$article]);
                } elseif ($action === 'archive') {
                    kbCheck((bool)$actor['chief']);
                    kbQuery($db, 'UPDATE kb_articles SET archived=1,revision=revision+1 WHERE id=?', [$article]);
                    $to = 'tab=archive';
                } else {
                    throw new DomainException('Neznámá operace.');
                }
            }
        }
        kbAudit($db, $user, $action, $id, ['article' => $article,'revision' => $v['revision']]);
        // Only published snapshots can be copied, so draft-only files have no concurrent copy source.
        if ($removed) {
            foreach (kbQuery($db, 'SELECT payload FROM kb_versions WHERE article=?', [$article])->fetchAll(PDO::FETCH_COLUMN) as $payload) {
                $removed = array_diff($removed, array_keys(json_decode($payload, true, 32, JSON_THROW_ON_ERROR)['files']));
            }
        }
        $db->commit();
    } catch (Throwable $e) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        foreach ($created as $path) {
            @unlink($path);
        }
        throw $e;
    }
    foreach ($removed as $key) {
        @unlink(kbPath($key));
    }
    return $to;
}
