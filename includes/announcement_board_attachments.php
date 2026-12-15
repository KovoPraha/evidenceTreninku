<?php
declare(strict_types=1);
require_once __DIR__.'/announcement_board.php';
require_once __DIR__.'/private_storage.php';
require_once __DIR__.'/secure_upload.php';

function announcementBoardAttach(PDO $pdo,int $id,int $actor,string $position,array $file): void
{
    $pdo->beginTransaction();$stored=null;$temporary=null;
    try {
        $row=announcementBoardGet($pdo,$id,true);
        if (!$row || $row['state']!=='draft') throw new AnnouncementBoardException('Přílohy lze přidávat do konceptu.');
        announcementBoardAssertManage($pdo,$row,$actor,$position);
        privateStorageValidateUploadBatch([$file],1);
        $existing=announcementBoardQuery($pdo,'SELECT COUNT(*) AS n,COALESCE(SUM(byte_size),0) AS bytes FROM announcement_board_attachments WHERE announcement_id=?',[$id])->fetch(PDO::FETCH_ASSOC);
        if ((int)$existing['n']>=12 || (int)$existing['bytes']+(int)($file['size']??0)>30*1024*1024) throw new AnnouncementBoardException('Nejvýše 12 příloh a celkem 30 MB.');
        $source=(string)($file['tmp_name']??'');
        if (!is_uploaded_file($source) || (int)($file['error']??1)!==UPLOAD_ERR_OK) throw new AnnouncementBoardException('Vyberte soubor.');
        $mime=(string)(new finfo(FILEINFO_MIME_TYPE))->file($source);
        $name=mb_substr(trim(basename(str_replace('\\','/',(string)($file['name']??'soubor')))),0,220);
        if ($mime==='application/pdf') {
            $stored=privateStorageStore($source,PRIVATE_STORAGE_ANNOUNCEMENTS);
        } elseif (in_array($mime,['image/jpeg','image/png','image/webp'],true)) {
            $prepared=secureUploadPrepareImage($source);
            $temporary=$prepared['path'];$stored=privateStorageStore($temporary,PRIVATE_STORAGE_ANNOUNCEMENTS,false);
            $mime='image/jpeg';$name=pathinfo($name,PATHINFO_FILENAME).'.jpg';
        } else throw new AnnouncementBoardException('Povoleny jsou PDF, JPG, PNG nebo WebP.');
        $path=privateStorageResolve($stored);
        if ($path===null) throw new AnnouncementBoardException('Soubor se nepodařilo ověřit.');
        announcementBoardQuery($pdo,'INSERT INTO announcement_board_attachments(announcement_id,storage_key,file_name,mime_type,byte_size,sha256_hex) VALUES(?,?,?,?,?,?)',
            [$id,$stored,$name?:'soubor',$mime,filesize($path),hash_file('sha256',$path)]);
        announcementBoardAudit($pdo,$id,$actor,'attach',['file_name'=>$name]);
        $pdo->commit();
    } catch(Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        if ($stored!==null) {try {$path=privateStorageResolve($stored);if($path!==null) @unlink($path);}catch(Throwable){}}
        throw $e;
    } finally {if ($temporary!==null && is_file($temporary)) @unlink($temporary);}
}

function announcementBoardAttachments(PDO $pdo,int $id): array
{
    return announcementBoardQuery($pdo,'SELECT id,file_name,mime_type,byte_size FROM announcement_board_attachments WHERE announcement_id=? ORDER BY id',[$id])->fetchAll(PDO::FETCH_ASSOC);
}
