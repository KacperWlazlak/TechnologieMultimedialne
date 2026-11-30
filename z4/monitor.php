<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';
date_default_timezone_set('Europe/Warsaw');

function monitor_token(): string {
    return $_SESSION['monitor_token'] ??= bin2hex(random_bytes(32));
}
function monitor_post(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !is_string($_POST['csrf'] ?? null) || !hash_equals(monitor_token(), $_POST['csrf'])) {
        http_response_code(403); exit('Nieprawidłowe żądanie.');
    }
}
function monitor_redirect(string $message, string $page = 'index1.php'): never {
    $_SESSION['monitor_message'] = $message;
    header('Location: ' . $page); exit;
}
function monitor_input(): ?array {
    $host = $_POST['host'] ?? null;
    $port = filter_var($_POST['port'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>65535]]);
    if (!is_string($host) || $port === false) return null;
    $host = strtolower(rtrim(trim($host), '.'));
    if (strlen($host) > 253 || (!filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) && !preg_match('/\A(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\z/D', $host))) return null;
    return [$host, $port];
}
function monitor_public_ip(string $ip): bool {
    return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 | FILTER_FLAG_GLOBAL_RANGE) !== false;
}
function monitor_probe(string $host, int $port): array {
    if (!function_exists('fsockopen')) return [null, 'fsockopen niedostępne'];
    if ($port < 1 || $port > 65535) return [null, 'Nieprawidłowy port'];
    if (preg_match('/(?:^|\.)(gov|mil)(?:\.|$)/i', $host)) return [null, 'Host wykluczony z testów'];
    $ips = filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) ? [$host] : @gethostbynamel($host);
    if (!$ips) return [0, 'Nie można rozwiązać nazwy DNS'];
    foreach ($ips as $ip) if (!monitor_public_ip($ip)) return [null, 'Adres niepubliczny – test zablokowany'];
    $errno = 0; $errstr = '';
    $fp = @fsockopen($ips[0], $port, $errno, $errstr, 1.5);
    if ($fp) { fclose($fp); return [1, '']; }
    return [0, trim($errno . ' ' . $errstr)];
}
function monitor_add(mysqli $link, string $host, int $port, int $uid, string $redirect = 'index1.php'): void {
    if (filter_var($host, FILTER_VALIDATE_IP) && !monitor_public_ip($host)) monitor_redirect('Adres prywatny lub niepubliczny nie jest dozwolony.');
    if (preg_match('/(?:^|\.)(gov|mil)(?:\.|$)/i', $host)) monitor_redirect('Nie monitoruj hostów instytucji rządowych lub wojskowych.');
    $s = $link->prepare('SELECT COUNT(*) AS n FROM domeny WHERE user_id = ?');
    $s->bind_param('i',$uid); $s->execute(); $n = (int)$s->get_result()->fetch_assoc()['n']; $s->close();
    if ($n >= 10) monitor_redirect('Limit laboratoryjny: 10 usług na użytkownika.');
    $s = $link->prepare('SELECT id FROM domeny WHERE user_id=? AND host=? AND port=?');
    $s->bind_param('isi',$uid,$host,$port); $s->execute(); $exists = $s->get_result()->fetch_assoc(); $s->close();
    if ($exists) monitor_redirect('Ta usługa jest już na liście.');
    $s = $link->prepare('INSERT INTO domeny(host,port,user_id) VALUES(?,?,?)');
    $s->bind_param('sii',$host,$port,$uid); $s->execute(); $s->close();
    monitor_redirect('Dodano usługę.', $redirect);
}
function monitor_rows(mysqli $link, bool $all, int $uid, int $offset): array {
    if ($all) {
        $s = $link->prepare('SELECT d.*,u.username FROM domeny d JOIN users u ON u.id=d.user_id ORDER BY d.id LIMIT 10 OFFSET ?');
        $s->bind_param('i',$offset);
    } else {
        $s = $link->prepare('SELECT d.*,u.username FROM domeny d JOIN users u ON u.id=d.user_id WHERE d.user_id=? ORDER BY d.id LIMIT 10 OFFSET ?');
        $s->bind_param('ii',$uid,$offset);
    }
    $s->execute(); $rows = $s->get_result()->fetch_all(MYSQLI_ASSOC); $s->close();
    return $rows;
}
function monitor_update(mysqli $link, array $row): array {
    $now = time(); $id = (int)$row['id']; $cutoff = $now-10;
    $s = $link->prepare('UPDATE domeny SET last_checked=? WHERE id=? AND last_checked<=?');
    $s->bind_param('iii',$now,$id,$cutoff); $s->execute(); $claim = $s->affected_rows; $s->close();
    if ($claim) {
        [$status,$message] = monitor_probe($row['host'],(int)$row['port']);
        $failure = date('Y-m-d H:i:s', $now);
        if ($status === 1) {
            $s = $link->prepare('UPDATE domeny SET last_status=1,last_error=?,errors=0,failure=NULL WHERE id=? AND last_checked=?');
            $s->bind_param('sii',$message,$id,$now);
        } elseif ($status === 0) {
            $s = $link->prepare('UPDATE domeny SET last_status=0,last_error=?,errors=errors+1,total_errors=total_errors+1,failure=COALESCE(failure,?) WHERE id=? AND last_checked=?');
            $s->bind_param('ssii',$message,$failure,$id,$now);
        } else {
            $s = $link->prepare('UPDATE domeny SET last_status=NULL,last_error=? WHERE id=? AND last_checked=?');
            $s->bind_param('sii',$message,$id,$now);
        }
        $s->execute(); $s->close();
    }
    $s = $link->prepare('SELECT * FROM domeny WHERE id=?'); $s->bind_param('i',$id); $s->execute();
    $current = $s->get_result()->fetch_assoc(); $s->close();
    return $current ? array_merge($row,$current) : [];
}
function monitor_duration(int $seconds): string {
    return sprintf('%02d:%02d:%02d', intdiv($seconds,3600),intdiv($seconds%3600,60),$seconds%60);
}
