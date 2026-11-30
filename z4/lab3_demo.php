<?php
require_once __DIR__ . '/admin_auth.php';

function esc($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function command_output($cmd) {
    if (!function_exists('shell_exec')) {
        return 'Polecenie zablokowane na hostingu.';
    }

    $output = @shell_exec($cmd . ' 2>&1');

    return $output ?: 'Brak wyniku lub polecenie niedostepne.';
}

$page = $page ?? '';

$titles = [
    'netstat' => 'Netstat - połączenia sieciowe',
    'phpinfo' => 'PHP Info',
    'whoami' => 'Whoami - użytkownik serwera',
    'top' => 'TOP - procesy serwera',
    'ls' => 'Lista plików i uprawnienia',
    'dns' => 'Rekordy DNS',
    'hosts' => 'Adresy IP i nazwy hostów'
];

if (!isset($titles[$page])) {
    http_response_code(404);
    exit('Nieznane polecenie.');
}

$output = '';

switch ($page) {
    case 'phpinfo':
        // Wybrane informacje, bez zmiennych środowiskowych i sekretów.
        $output = 'Wersja PHP: ' . PHP_VERSION . "\n"
            . 'System: ' . PHP_OS_FAMILY . "\n"
            . 'SAPI: ' . PHP_SAPI . "\n"
            . 'MySQLi: ' . (extension_loaded('mysqli') ? 'dostępne' : 'brak');
        break;

    case 'netstat':
        $output = command_output(
            'command -v netstat >/dev/null && netstat -tuln || ss -tuln'
        );
        break;

    case 'whoami':
        $output = command_output('whoami');
        break;

    case 'top':
        $output = command_output('top -b -n 1');
        break;

    case 'ls':
        $output = command_output('ls -al');
        break;

    case 'dns':
        $output = print_r(
            dns_get_record('pbs.edu.pl'),
            true
        );
        break;

    case 'hosts':
        $domain = 'pbs.edu.pl';
        $visitorIp = client_ip();

        $output =
            "Domena: " . $domain . "\n" .
            "IP domeny: " . gethostbyname($domain) . "\n" .
            "IP gościa: " . $visitorIp . "\n" .
            "Host 8.8.8.8: " . gethostbyaddr('8.8.8.8') . "\n" .
            "Host goscia: " .
            ($visitorIp ? gethostbyaddr($visitorIp) : 'Brak');
        break;
}
?>

<?php
$pageTitle = $titles[$page];
require __DIR__ . '/head.php';
?>

<body class="app-page">

<?php include __DIR__ . '/header.php'; ?>

<main class="container">

    <div class="card shadow-sm p-4">

        <h2><?= esc($titles[$page]) ?></h2>

        <p class="text-muted">
            Wynik uruchomienia polecenia na serwerze Railway.
        </p>

        <pre class="bg-light p-3 border rounded"
             style="white-space:pre-wrap;overflow:auto"><?= esc($output) ?></pre>

        <a href="goscie.php" class="btn btn-primary">
            Historia wizyt
        </a>

    </div>

</main>

<?php require __DIR__ . '/footer.php'; ?>

</body>
</html>
