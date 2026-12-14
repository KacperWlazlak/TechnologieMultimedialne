<?php
declare(strict_types=1);
const STORAGE = '/var/lib/mycloud';
function valid_login($name): bool { return is_string($name) && preg_match('/\A[A-Za-z0-9_-]{1,20}\z/D', $name) === 1; }
function valid_name($name): bool {
    return is_string($name) && $name !== '' && $name !== '.' && $name !== '..'
        && strlen($name) <= 255 && preg_match('//u', $name) === 1
        && !preg_match('~[\x00-\x1f\x7f/\\\\]~', $name);
}
function user_root(): string {
    $login = $_SESSION['username'] ?? '';
    if (!valid_login($login)) { throw new RuntimeException('Nieprawidłowa sesja.'); }
    $root = STORAGE . '/' . $login;
    if (is_link($root) || !is_dir($root) || realpath($root) !== $root) {
        throw new RuntimeException('Katalog użytkownika niedostępny. Sprawdź wolumen.');
    }
    return $root;
}
function current_dir($folder): string {
    $root = user_root();
    if ($folder === '') return $root;
    if (!valid_name($folder)) throw new RuntimeException('Niepoprawna nazwa folderu.');
    $dir = $root . '/' . $folder;
    if (is_link($dir) || !is_dir($dir) || realpath($dir) !== $dir) throw new RuntimeException('Folder nie istnieje.');
    return $dir;
}
function get_file($folder, $name): string {
    $dir = current_dir($folder);
    if (!valid_name($name)) throw new RuntimeException('Nieprawidłowa nazwa pliku.');
    $path = $dir . '/' . $name;
    if (is_link($path) || !is_file($path) || realpath($path) !== $path) throw new RuntimeException('Plik nie istnieje.');
    return $path;
}
function disk_url(string $folder = '', string $view = 'media'): string {
    return 'dysk.php?' . http_build_query(['folder'=>$folder,'view'=>$view]);
}
function file_url(string $folder, string $name, bool $inline = false): string {
    return 'download.php?' . http_build_query(['folder'=>$folder,'name'=>$name,'inline'=>$inline ? 1 : 0]);
}
function media_type(string $path): ?string {
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);
    return in_array($mime, ['image/jpeg','image/png','image/gif','image/webp','image/avif','audio/mpeg','audio/wav','audio/x-wav','audio/ogg','audio/mp4','video/mp4','video/webm','video/ogg'], true) ? $mime : null;
}
function disk_message(string $text, string $folder = '', string $view = 'media', bool $ok = false): never {
    $_SESSION['disk_flash'] = [$text, $ok];
    header('Location: ' . disk_url($folder, $view)); exit;
}
