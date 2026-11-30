<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function fail(): void
{
    header('Location: rejestruj.php?error=1');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    fail();
}

$user = $_POST['user'] ?? '';
$pass = $_POST['pass'] ?? '';
$pass2 = $_POST['pass2'] ?? '';

if (!is_string($user) || !is_string($pass) || !is_string($pass2)) {
    fail();
}

$user = trim($user);

if (
    $user === '' ||
    mb_strlen($user) > 20 ||
    $pass === '' ||
    strlen($pass) > 72 ||
    $pass !== $pass2
) {
    fail();
}

// Domyślny awatar
$avatar = 'default.svg';
$uploadedPath = null;

// Obsługa przesłanego zdjęcia
$file = $_FILES['avatar'] ?? null;

if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {

    if (
        $file['error'] !== UPLOAD_ERR_OK ||
        $file['size'] <= 0 ||
        $file['size'] > 2 * 1024 * 1024
    ) {
        fail();
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))
        ->file($file['tmp_name']);

    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($extensions[$mime])) {
        fail();
    }

    $avatar = bin2hex(random_bytes(16))
        . '.' . $extensions[$mime];

    $path = __DIR__ . '/uploads/' . $avatar;

    if (!move_uploaded_file($file['tmp_name'], $path)) {
        fail();
    }

    $uploadedPath = $path;
}

// Zapis użytkownika w bazie
try {
    $link->begin_transaction();

    $hash = password_hash($pass, PASSWORD_DEFAULT);

    $stmt = $link->prepare(
        'INSERT INTO users (username, password)
         VALUES (?, ?)'
    );

    $stmt->bind_param('ss', $user, $hash);
    $stmt->execute();

    $id = $link->insert_id;

    $stmt = $link->prepare(
        'INSERT INTO user_avatars (user_id, filename)
         VALUES (?, ?)'
    );

    $stmt->bind_param('is', $id, $avatar);
    $stmt->execute();

    $link->commit();

} catch (Throwable $e) {
    $link->rollback();

    if ($uploadedPath !== null && is_file($uploadedPath)) {
        unlink($uploadedPath);
    }

    error_log('Registration: ' . $e->getMessage());

    fail();
}

header('Location: index.php?registered=1');
exit;
