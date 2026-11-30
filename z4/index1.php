<?php
declare(strict_types=1);
require_once __DIR__ . '/monitor.php';
$all = !empty($adminView);
if ($all && !is_admin()) { http_response_code(403); exit('Tylko administrator.'); }
$uid = (int)$_SESSION['user_id'];
$page = max(1,min(1000,(int)($_GET['page'] ?? 1)));
$rows = monitor_rows($link,$all,$uid,($page-1)*10);
$hasNext = count($rows) === 10;
$rows = array_values(array_filter(array_map(fn($r)=>monitor_update($link,$r),$rows)));
if (isset($_GET['data'])) { header('Cache-Control: no-store'); require __DIR__.'/monitor_table.php'; exit; }
$msg = $_SESSION['monitor_message'] ?? ''; unset($_SESSION['monitor_message']);
$pageTitle = $all ? 'LAB 4 – Wszystkie usługi' : 'LAB 4 – Monitoring usług';
$monitorPage = true;
require __DIR__.'/head.php';
?>
<body class="app-page">
<?php require __DIR__.'/header.php'; ?>
<main class="container-fluid px-4">
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3"><h1 class="h3 mb-0"><?= e($pageTitle) ?></h1><div class="d-flex gap-2"><a href="dodaj1.php" class="btn btn-primary">Dodaj usługę</a><a href="kasuj1.php" class="btn btn-outline-danger">Usuń usługę</a></div></div>
<?php if ($msg): ?><div class="alert alert-info"><?= e($msg) ?></div><?php endif; ?>
<div class="card shadow-sm"><div id="monitor-table"><?php require __DIR__.'/monitor_table.php'; ?></div></div>
<div class="d-flex gap-2 my-3 align-items-center">
<?php if ($page>1): ?><a class="btn btn-sm btn-outline-primary" href="?page=<?= $page-1 ?>">Wstecz</a><?php endif; ?>
<span>Strona <?= $page ?></span><?php if ($hasNext): ?><a class="btn btn-sm btn-outline-primary" href="?page=<?= $page+1 ?>">Dalej</a><?php endif; ?>
</div>
<div class="card p-3"><div class="d-flex flex-wrap gap-3 align-items-center"><label class="form-check"><input id="alarm-enabled" class="form-check-input" type="checkbox" checked> Alarm dźwiękowy</label><label for="alarm-tone">Dźwięk</label><select class="form-select w-auto" id="alarm-tone"><option value="1">Sygnał 1</option><option value="2">Sygnał 2</option><option value="3">Sygnał 3</option></select><button class="btn btn-outline-secondary btn-sm" id="alarm-test">Aktywuj / testuj dźwięk</button><span id="alarm-note" class="small text-muted" aria-live="polite"></span></div></div>
<p class="small text-muted mt-3">Monitoring działa, gdy strona jest otwarta. Status OK oznacza zestawienie TCP, nie poprawność odpowiedzi HTTP. Łączna niedostępność = liczba nieudanych prób × 10 s. Testuj wyłącznie usługi, do których masz zgodę.</p>
</main>
<?php require __DIR__.'/footer.php'; ?>
<script src="monitor.js" defer></script>
</body></html>
