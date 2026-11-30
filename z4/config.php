<?php
declare(strict_types=1);

$host = getenv('Z4_DB_HOST');
$port = (int) (getenv('Z4_DB_PORT') ?: 3306);
$dbname = getenv('Z4_DB_NAME');
$user = getenv('Z4_DB_USER');
$password = getenv('Z4_DB_PASSWORD');

if (!$host || !$dbname || !$user || $password === false) {
    http_response_code(500);
    exit('Brak konfiguracji bazy danych.');
}

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $link = new mysqli(
        $host,
        $user,
        $password,
        $dbname,
        $port
    );

    $link->set_charset('utf8mb4');

} catch (mysqli_sql_exception $e) {
    error_log('MySQL: ' . $e->getMessage());

    http_response_code(500);
    exit('Błąd połączenia z bazą danych.');
}
