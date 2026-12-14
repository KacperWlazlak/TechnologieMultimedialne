<?php
declare(strict_types=1);
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/storage.php';
require_post();
require_once __DIR__ . '/config.php';
function registration_fail(): never { header('Location: rejestruj.php?error=1'); exit; }
$user = $_POST['user'] ?? '';
$pass = $_POST['pass'] ?? '';
$pass2 = $_POST['pass2'] ?? '';
if (!valid_login($user) || !is_string($pass) || $pass === '' || strlen($pass)>72 || str_contains($pass,"\0") || $pass !== $pass2) registration_fail();
$avatar = 'default.svg'; $avatarPath = null; $created = false; $root = STORAGE . '/' . $user;
try {
    $link->begin_transaction();
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $stmt = $link->prepare('INSERT INTO users (username,password) VALUES (?,?)');
    $stmt->bind_param('ss',$user,$hash); $stmt->execute(); $id = (int)$link->insert_id;
    if (!@mkdir($root,0700)) throw new RuntimeException('Nie można utworzyć katalogu użytkownika.');
    $created = true;
    $file = $_FILES['avatar'] ?? null;
    if (is_array($file) && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK || !is_int($file['size']) || $file['size'] < 1 || $file['size'] > 2*1024*1024 || !is_string($file['tmp_name'])) throw new RuntimeException('Nieprawidłowy awatar.');
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $ext = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime] ?? null;
        if (!$ext) throw new RuntimeException('Nieprawidłowy format awataru.');
        $avatarDir = STORAGE . '/.avatars';
        if (!is_dir($avatarDir) && !@mkdir($avatarDir,0700) && !is_dir($avatarDir)) throw new RuntimeException('Brak katalogu awatarów.');
        $avatar = bin2hex(random_bytes(16)) . '.' . $ext;
        $avatarPath = $avatarDir . '/' . $avatar;
        if (!@move_uploaded_file($file['tmp_name'],$avatarPath)) throw new RuntimeException('Nie można zapisać awataru.');
    }
    $stmt = $link->prepare('INSERT INTO user_avatars (user_id,filename) VALUES (?,?)');
    $stmt->bind_param('is',$id,$avatar); $stmt->execute();
    $link->commit();
} catch (Throwable $e) {
    $link->rollback();
    if ($avatarPath !== null && is_file($avatarPath)) @unlink($avatarPath);
    if ($created) @rmdir($root);
    error_log('LAB 5 registration: ' . $e->getMessage()); registration_fail();
}
header('Location: index.php?registered=1'); exit;
