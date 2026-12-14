<?php
declare(strict_types=1);
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/storage.php';
require_post();
require_once __DIR__ . '/config.php';
$user = $_POST['user'] ?? '';
$pass = $_POST['pass'] ?? '';
$row = null;
if (valid_login($user) && is_string($pass) && strlen($pass) <= 72 && !str_contains($pass,"\0")) {
    $stmt = $link->prepare('SELECT id,username,password FROM users WHERE username=? LIMIT 1');
    $stmt->bind_param('s',$user); $stmt->execute(); $row = $stmt->get_result()->fetch_assoc();
}
$ok = $row && password_verify($pass,$row['password']);
$ip = client_ip();
$event = $ok ? 'login_ok' : 'login_failed';
$login = valid_login($user) ? $user : '[niepoprawny]';
$stmt = $link->prepare('INSERT INTO goscieportalu (ipaddress,datetime,event_type,login_name) VALUES (?,NOW(),?,?)');
$stmt->bind_param('sss',$ip,$event,$login); $stmt->execute();
if (!$ok) { header('Location: index.php?error=1'); exit; }
session_regenerate_id(true);
$_SESSION = ['loggedin'=>true,'user_id'=>(int)$row['id'],'username'=>$row['username'],'home'=>STORAGE . '/' . $row['username']];
header('Location: dysk.php'); exit;
