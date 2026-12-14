<?php
declare(strict_types=1);
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/helpers.php';
header('Content-Type: application/json; charset=utf-8');

function visit_error(int $status): void
{
    http_response_code($status);
    echo json_encode(['success' => false]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    visit_error(405);
}
$token = $_SERVER['HTTP_X_VISIT_TOKEN'] ?? '';
if (empty($_SESSION['visit_token']) || !hash_equals($_SESSION['visit_token'], $token)) {
    visit_error(403);
}
session_write_close();
$raw = file_get_contents('php://input', false, null, 0, 8193);
if ($raw === false || strlen($raw) > 8192) {
    visit_error(413);
}
$data = json_decode($raw, true);
if (!is_array($data)) {
    visit_error(400);
}
function field(array $data, string $key, int $max = 255): string
{
    $value = $data[$key] ?? '';
    return is_string($value) ? (function_exists('mb_substr') ? mb_substr($value, 0, $max, 'UTF-8') : (preg_match('/^.{0,' . $max . '}/us', $value, $m) ? $m[0] : '')) : '';
}
$ip = client_ip();
$browser = field($data, 'browser');
$screen = field($data, 'screen', 30);
$window = field($data, 'window', 30);
$language = field($data, 'language', 50);
$colors = filter_var($data['colors'] ?? 0, FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 0, 'max_range' => 256]]) ?: 0;
$cookies = ($data['cookies'] ?? false) === true ? 1 : 0;
$java = ($data['java'] ?? false) === true ? 1 : 0;
require_once __DIR__ . '/config.php';
try {
    $stmt = $link->prepare('INSERT INTO goscieportalu
        (ipaddress, datetime, browser, screen_resolution, window_resolution,
         color_depth, cookies_enabled, java_enabled, language)
        VALUES (?, NOW(), ?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('ssssiiis', $ip, $browser, $screen, $window,
        $colors, $cookies, $java, $language);
    $stmt->execute();
    echo json_encode(['success' => true]);
} catch (mysqli_sql_exception $e) {
    error_log('Visit log: ' . $e->getMessage());
    visit_error(500);
}
