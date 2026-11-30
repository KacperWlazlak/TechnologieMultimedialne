<?php
declare(strict_types=1);

require_once __DIR__ . '/session.php';
require_once __DIR__ . '/config.php';

function fail(): void
{
    header('Location: index.php?error=1');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    fail();
}

$user = $_POST['user'] ?? '';
$pass = $_POST['pass'] ?? '';

if (!is_string($user) || !is_string($pass)) {
    fail();
}

$user = trim($user);

if ($user === '' || $pass === '' || strlen($pass) > 72) {
    fail();
}

$stmt = $link->prepare(
    'SELECT id, username, password
     FROM users
     WHERE username = ?
     LIMIT 1'
);

$stmt->bind_param('s', $user);
$stmt->execute();

$row = $stmt->get_result()->fetch_assoc();

if (!$row || !password_verify($pass, $row['password'])) {
    fail();
}

session_regenerate_id(true);

$_SESSION = [
    'loggedin' => true,
    'user_id' => (int) $row['id'],
    'username' => $row['username']
];

header('Location: geolokalizacja.php');
exit;
