<?php

declare(strict_types=1);
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
/** Synthetic HTTP acceptance; actual route code, isolated database and private storage. */
$root = dirname(__DIR__, 2);
$temp = sys_get_temp_dir().'/kis-board-http-'.bin2hex(random_bytes(6));
$web = $temp.'/www';
$db = $temp.'/fixture.sqlite';
$server = null;
mkdir($temp, 0700);
mkdir($web, 0700);
mkdir($temp.'/sessions', 0700);
mkdir($temp.'/private', 0700);
function boardHttpCheck(bool $ok, string $label): void
{
    if (!$ok) {
        throw new RuntimeException('FAIL '.$label);
    }echo "PASS $label\n";
}
function boardHttpRemove(string $path): void
{
    if (is_link($path) || is_file($path)) {
        unlink($path);
        return;
    }
    if (is_dir($path)) {
        foreach (scandir($path) as $entry) {
            if ($entry !== '.' && $entry !== '..') {
                boardHttpRemove($path.'/'.$entry);
            }
        }rmdir($path);
    }
}
try {
    $fixture = proc_open([PHP_BINARY,__DIR__.'/AnnouncementBoardSmoke.php','--http-fixture',$db], [0 => ['pipe','r'],1 => ['pipe','w'],2 => ['pipe','w']], $pipes);
    if (!is_resource($fixture)) {
        throw new RuntimeException('Cannot initialize fixture.');
    }
    fclose($pipes[0]);
    $id = (int)trim(stream_get_contents($pipes[1]));
    $err = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    if (proc_close($fixture) !== 0 || $id < 1) {
        throw new RuntimeException($err);
    }
    foreach (['includes'] as $sub) {
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/'.$sub, FilesystemIterator::SKIP_DOTS));
        foreach ($it as $file) {
            if (!$file->isFile() || $file->getExtension() !== 'php') {
                continue;
            }$target = $web.'/'.substr($file->getPathname(), strlen($root) + 1);
            if (!is_dir(dirname($target))) {
                mkdir(dirname($target), 0700, true);
            }copy($file->getPathname(), $target);
        }
    }
    mkdir($web.'/booking');
    mkdir($web.'/vendor');
    foreach (['announcement_board_admin.php','booking/oznameni.php','booking/oznameni_soubor.php','csrf_helper.php','hlavicka.php'] as $f) {
        copy($root.'/'.$f, $web.'/'.$f);
    }
    file_put_contents($web.'/vendor/autoload.php', '<?php return require '.var_export($root.'/vendor/autoload.php', true).';');
    // Keep real session/route checks; replace only the database bootstrap with our owned fixture.
    $source = file_get_contents($root.'/db.php');
    $start = strpos($source, 'try {');
    $end = strpos($source, '// Webovy request');
    if ($start === false || $end === false || $end <= $start) {
        throw new RuntimeException('DB seam changed.');
    }
    file_put_contents($web.'/db.php', substr($source, 0, $start).'$pdo=new PDO('.var_export(
        'sqlite:'.$db,
        true
    ).');$pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);$pdo->exec("PRAGMA foreign_keys=ON");'
        ."\n".substr($source, $end));
    file_put_contents($web.'/config.php', "<?php define('DB_HOST','fixture');define('DB_NAME','fixture');"
        ."define('DB_USER','');define('DB_PASS','');define('JE_LOKALNE',false);define('VELOCOTA_INTEGRATION',false);");
    $sock = stream_socket_server('tcp://127.0.0.1:0', $errno, $error);
    if (!$sock) {
        throw new RuntimeException($error);
    }
    $address = stream_socket_get_name($sock, false);
    fclose($sock);
    $base = 'http://'.$address;
    $env = array_merge(getenv(), ['APP_BASE_URL' => $base,'APP_PRIVATE_STORAGE_ROOT' => $temp.'/private','KIS_ANNOUNCEMENT_BOARD_ENABLED' => '1']);
    // Private fixture-only login endpoint, never copied or shipped as a real route.
    file_put_contents($web.'/fixture_login.php', <<<'PHP'
<?php
require __DIR__.'/includes/auth_session.php';
app_session_start();
$role=(string)($_GET['role']??'');$_SESSION=[];
if($role==='staff')auth_session_bind_trainer(1,1);
elseif($role==='parent')auth_session_bind_public_user(20,1);
elseif($role==='foreign')auth_session_bind_public_user(21,1);
elseif($role==='child')auth_session_bind_child(1,1);
else{http_response_code(404);exit;}
app_session_mark_authenticated();
header('Content-Type: application/json');echo json_encode(['csrf'=>$_SESSION['csrf_token']]);
PHP);
    $server = proc_open([PHP_BINARY,'-d','session.save_path='.$temp.'/sessions','-d','display_errors=0','-d',
        'disable_functions=mail','-S',$address,'-t',$web], [0 => ['pipe','r'],1 => ['file',$temp.'/server.log',
        'a'],2 => ['file',$temp.'/server.log','a']], $serverPipes, $web, $env);
    if (!is_resource($server)) {
        throw new RuntimeException('Cannot start HTTP fixture.');
    }fclose($serverPipes[0]);
    $request = static function (string $path, ?string $cookie = null, ?array $post = null) use ($base): array {
        $ch = curl_init($base.$path);
        $headers = [];
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true,CURLOPT_FOLLOWLOCATION => false,CURLOPT_TIMEOUT => 8,CURLOPT_HEADERFUNCTION => static function ($ch, $line) use (&$headers) {
            $headers[] = $line;
            return strlen($line);
        }]);
        if ($cookie !== null) {
            curl_setopt($ch, CURLOPT_COOKIE, $cookie);
        }
        if ($post !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
        }
        $body = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return [$status,(string)$body,implode('', $headers)];
    };
    for ($i = 0;$i < 30;$i++) {
        usleep(100000);
        if (($probe = $request('/fixture_login.php?role=invalid'))[0] === 404) {
            break;
        }
    }
    $login = static function (string $role) use ($request): array {
        [$status,$body,$headers] = $request('/fixture_login.php?role='.$role);
        if ($status !== 200 || !preg_match_all('/^Set-Cookie:\s*([^;\r\n]+)/mi', $headers, $matches)) {
            throw new RuntimeException('Fixture login failed: '.$status);
        }
        return [end($matches[1]),json_decode($body, true, 512, JSON_THROW_ON_ERROR)['csrf']];
    };
    [$staff,$staffCsrf] = $login('staff');
    [$parent,$parentCsrf] = $login('parent');
    [$foreign,$foreignCsrf] = $login('foreign');
    [$child,$childCsrf] = $login('child');
    $admin = '/announcement_board_admin.php?id='.$id;
    [$status,$body] = $request($admin, $staff);
    boardHttpCheck($status === 200 && str_contains($body, 'Syntetické oznámení') && str_contains($body, 'Upravit koncept'), 'authenticated admin detail');
    $pdf = $temp.'/test.pdf';
    file_put_contents($pdf, "%PDF-1.4\n% synthetic fixture\n%%EOF\n");
    $bad = $temp.'/bad.html';
    file_put_contents($bad, '<html><script>alert(1)</script></html>');
    [$status] = $request($admin, $staff, ['csrf_token' => $staffCsrf,'action' => 'attach','attachment' => new CURLFile($pdf, 'application/pdf', 'test.pdf')]);
    boardHttpCheck($status === 303, 'multipart PDF upload');
    [$status,$body] = $request($admin, $staff, ['csrf_token' => $staffCsrf,'action' => 'attach','attachment' => new CURLFile($bad, 'application/pdf', 'bad.pdf')]);
    boardHttpCheck($status === 200 && str_contains($body, 'Povoleny jsou'), 'spoofed MIME refused');
    $dbConn = new PDO('sqlite:'.$db);
    $attachment = (int)$dbConn->query('SELECT id FROM announcement_board_attachments')->fetchColumn();
    $png = $temp.'/test.png';
    $image = imagecreatetruecolor(24, 16);
    imagepng($image, $png);
    imagedestroy($image);
    boardHttpCheck($request($admin, $staff, ['csrf_token' => $staffCsrf,'action' => 'attach','attachment'
        => new CURLFile($png, 'image/png', 'photo.png')])[0] === 303, 'multipart image upload and re-encode');
    $photo = $dbConn->query("SELECT id,mime_type FROM announcement_board_attachments WHERE file_name='photo.jpg'")->fetch(PDO::FETCH_ASSOC);
    boardHttpCheck($photo && $photo['mime_type'] === 'image/jpeg', 'image stored in safe JPEG format');
    boardHttpCheck($request($admin, $staff, ['csrf_token' => $staffCsrf,'action' => 'detach','attachment_id' => (string)$photo['id']])[0] === 303, 'draft attachment deletion');
    boardHttpCheck((int)$dbConn->query('SELECT COUNT(*) FROM announcement_board_attachments')->fetchColumn() === 1, 'attachment removed from draft');
    $detail = '/booking/oznameni.php?id='.$id;
    $download = '/booking/oznameni_soubor.php?id='.$attachment;
    boardHttpCheck($request($download, $parent)[0] === 404, 'draft attachment inaccessible');
    $revision = (int)$dbConn->query('SELECT revision FROM announcement_board')->fetchColumn();
    boardHttpCheck($request($admin, $staff, ['csrf_token' => $staffCsrf,'action' => 'schedule','confirmed'
        => '1','revision' => (string)$revision])[0] === 303, 'confirmed publication via real admin route');
    [$status,$body] = $request($detail, $parent);
    boardHttpCheck($status === 200 && str_contains($body, 'Nepřečtené') && str_contains($body, 'test.pdf'), 'parent actual detail with attachment');
    boardHttpCheck($request($detail, $foreign)[0] === 404, 'foreign detail denied');
    boardHttpCheck($request($download, $foreign)[0] === 404, 'foreign attachment denied');
    [$status,$bytes,$headers] = $request($download, $parent);
    boardHttpCheck($status === 200 && $bytes === file_get_contents($pdf) && str_contains(strtolower($headers), 'content-disposition: attachment'), 'authorized byte-exact download');
    boardHttpCheck($request($detail, $parent, ['csrf_token' => 'wrong','id' => (string)$id])[0] === 403, 'mark read CSRF enforced');
    boardHttpCheck($request($detail, $parent, ['csrf_token' => $parentCsrf,'id' => (string)$id])[0] === 303, 'explicit mark read');
    boardHttpCheck(!str_contains($request($detail, $parent)[1], 'Nepřečtené'), 'parent read persisted');
    boardHttpCheck(str_contains($request($detail, $child)[1], 'Nepřečtené'), 'child independent read state');
    boardHttpCheck($request($admin, $staff, ['csrf_token' => $staffCsrf,'action' => 'archive'])[0] === 303, 'manual archive');
    boardHttpCheck(!str_contains($request('/booking/oznameni.php', $parent)[1], 'Syntetické oznámení'), 'archived message no longer active');
    boardHttpCheck(str_contains($request('/booking/oznameni.php?archiv=1', $parent)[1], 'Syntetické oznámení'), 'recipient archive remains accessible');
    echo "PASS synthetic HTTP acceptance\n";
} catch (Throwable $e) {
    if (is_file($temp.'/server.log')) {
        fwrite(STDERR, substr(file_get_contents($temp.'/server.log'), -3500));
    }
    throw $e;
} finally {
    $dbConn = null;
    if (is_resource($server)) {
        proc_terminate($server);
        proc_close($server);
    }
    if (realpath(dirname($temp)) !== realpath(sys_get_temp_dir()) || !preg_match('/^kis-board-http-[a-f0-9]{12}$/D', basename($temp))) {
        throw new RuntimeException('Unexpected fixture cleanup path.');
    }
    boardHttpRemove($temp);
}
