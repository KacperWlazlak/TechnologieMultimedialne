<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php'; require_once __DIR__ . '/helpers.php'; require_once __DIR__ . '/storage.php';
require_post(); $view = ($_POST['view'] ?? '') === 'list' ? 'list' : 'media';
try {
    $name = $_POST['name'] ?? '';
    if (!valid_name($name)) throw new RuntimeException('Nieprawidłowa nazwa folderu.');
    $target = user_root() . '/' . $name;
    if (!@mkdir($target,0700)) throw new RuntimeException('Folder już istnieje lub nie można go utworzyć.');
    disk_message('Utworzono folder.','',$view,true);
} catch (RuntimeException $e) { disk_message($e->getMessage(),'',$view); }
