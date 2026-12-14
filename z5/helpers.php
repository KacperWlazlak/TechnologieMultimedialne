<?php
declare(strict_types=1);

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function client_ip(): string
{
    // Zakładamy publiczny HTTP ingress Railway, bez publicznego TCP proxy.
    if (getenv('RAILWAY_PROJECT_ID')) {
        $ip = $_SERVER['HTTP_X_REAL_IP'] ?? '';
        if (filter_var($ip, FILTER_VALIDATE_IP)) {
            return $ip;
        }
    }
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

function geo(string $ip): ?array
{
    if (!filter_var($ip, FILTER_VALIDATE_IP,
        FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
        return null;
    }
    static $requests = 0;
    $cache = $_SESSION['geo_cache'] ?? [];
    $entry = $cache[$ip] ?? null;
    if (is_array($entry) && $entry['until'] > time()) {
        return $entry['data'];
    }
    if ($requests >= 5) {
        return null;
    }
    $requests++;
    $json = @file_get_contents('https://ipwho.is/' . rawurlencode($ip), false,
        stream_context_create(['http' => ['timeout' => 2, 'follow_location' => 0]]));
    $data = $json !== false ? json_decode($json, true) : null;
    if (!is_array($data) || empty($data['success'])) {
        $data = null;
    }
    $cache[$ip] = ['until' => time() + ($data ? 3600 : 60), 'data' => $data];
    $_SESSION['geo_cache'] = array_slice($cache, -100, null, true);
    return $data;
}

function csrf_field(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}
function require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !is_string($_POST['csrf'] ?? null)
        || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        http_response_code(403); exit('Niepoprawne żądanie. Odśwież stronę.');
    }
}
