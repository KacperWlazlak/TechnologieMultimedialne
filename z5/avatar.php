<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/storage.php';
$id = (int)$_SESSION['user_id'];
$stmt = $link->prepare('SELECT filename FROM user_avatars WHERE user_id=?');
$stmt->bind_param('i',$id); $stmt->execute(); $name = $stmt->get_result()->fetch_assoc()['filename'] ?? '';
$path = STORAGE . '/.avatars/' . $name;
$mime = null;
if (preg_match('/\A[a-f0-9]{32}\.(jpg|png|webp)\z/', $name) && is_file($path) && !is_link($path)) $mime = media_type($path);
if (!in_array($mime,['image/jpeg','image/png','image/webp'],true)) { $path = __DIR__ . '/uploads/default.svg'; $mime = 'image/svg+xml'; }
session_write_close();
header('Content-Type: '.$mime); header('X-Content-Type-Options: nosniff'); header('Cache-Control: private, no-store'); readfile($path);
