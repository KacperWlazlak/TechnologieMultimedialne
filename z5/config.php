<?php
declare(strict_types=1);
$host = getenv('Z5_DB_HOST');
$port = (int)(getenv('Z5_DB_PORT') ?: 3306);
$dbname = getenv('Z5_DB_NAME');
$user = getenv('Z5_DB_USER');
$password = getenv('Z5_DB_PASSWORD');
if (!$host || !$dbname || !$user || $password === false) {
    http_response_code(500); exit('Brak konfiguracji bazy LAB 5.');
}
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $link = new mysqli($host, $user, $password, $dbname, $port);
    $link->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('LAB 5 MySQL: ' . $e->getMessage());
    http_response_code(500); exit('Błąd połączenia z bazą.');
}
