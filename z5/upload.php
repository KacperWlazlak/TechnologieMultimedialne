<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php'; require_once __DIR__ . '/helpers.php'; require_once __DIR__ . '/storage.php';
if ($_SERVER['REQUEST_METHOD']==='POST' && empty($_POST) && empty($_FILES)) disk_message('Brak danych przesłania. Sprawdź limit PHP lub rozmiar żądania.');
require_post(); $folder = is_string($_POST['folder'] ?? null) ? $_POST['folder'] : ''; $view = ($_POST['view'] ?? '') === 'list' ? 'list' : 'media';
try {
    $dir = current_dir($folder);
    $file = $_FILES['fileToUpload'] ?? null;
    if (!is_array($file) || ($file['error'] ?? null)!==UPLOAD_ERR_OK || !is_string($file['tmp_name'] ?? null)) throw new RuntimeException('Przesłanie nie powiodło się. Sprawdź limit serwera i wybierz plik.');
    $name = $file['name'] ?? '';
    if (!valid_name($name)) throw new RuntimeException('Nieprawidłowa nazwa pliku.');
    $target = $dir . '/' . $name;
    // Rezerwacja nazwy bez nadpisywania istniejących danych.
    $reservation = @fopen($target,'x');
    if (!$reservation) throw new RuntimeException('Plik o tej nazwie już istnieje lub katalog jest niedostępny.');
    fclose($reservation);
    if (!@move_uploaded_file($file['tmp_name'],$target)) { @unlink($target); throw new RuntimeException('Nie udało się zapisać pliku.'); }
    @chmod($target,0600);
    disk_message('Plik przesłany.',$folder,$view,true);
} catch (RuntimeException $e) { disk_message($e->getMessage(),$folder,$view); }
