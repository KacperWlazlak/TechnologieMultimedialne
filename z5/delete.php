<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php'; require_once __DIR__ . '/helpers.php'; require_once __DIR__ . '/storage.php';
require_post(); $folder = is_string($_POST['folder'] ?? null) ? $_POST['folder'] : ''; $view = ($_POST['view'] ?? '') === 'list' ? 'list' : 'media';
try {
    $dir = current_dir($folder); $name = $_POST['name'] ?? '';
    if (!valid_name($name)) throw new RuntimeException('Nieprawidłowa nazwa.');
    $target = $dir . '/' . $name;
    if (is_link($target) || realpath($target)!==$target) throw new RuntimeException('Element nie istnieje.');
    if (is_dir($target)) { if (!@rmdir($target)) throw new RuntimeException('Najpierw usuń pliki z folderu.'); }
    elseif (is_file($target)) { if (!@unlink($target)) throw new RuntimeException('Nie można usunąć pliku.'); }
    else throw new RuntimeException('Element nie istnieje.');
    disk_message('Usunięto element.',$folder,$view,true);
} catch (RuntimeException $e) { disk_message($e->getMessage(),$folder,$view); }
