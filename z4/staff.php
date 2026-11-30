<?php
require_once __DIR__.'/monitor.php';
if (!is_admin()) { http_response_code(403); exit('Tylko administrator.'); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    monitor_post(); $input=monitor_input(); $uid=filter_var($_POST['worker']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
    if (!$input || !$uid) monitor_redirect('Wypełnij wszystkie pola.','staff.php');
    $s=$link->prepare('SELECT id FROM users WHERE id=? AND worker=1'); $s->bind_param('i',$uid); $s->execute();
    if (!$s->get_result()->fetch_assoc()) monitor_redirect('Nie wybrano pracownika.','staff.php');
    monitor_add($link,$input[0],$input[1],$uid,'admin.php');
}
$workers=$link->query('SELECT id,username FROM users WHERE worker=1 ORDER BY username')->fetch_all(MYSQLI_ASSOC);
$msg=$_SESSION['monitor_message']??''; unset($_SESSION['monitor_message']);
$pageTitle='Przypisz pracownika'; require __DIR__.'/head.php';
?>
<body class="app-page"><?php require __DIR__.'/header.php'; ?><main class="container"><div class="card p-4 shadow-sm"><h1 class="h3">Przypisz usługę pracownikowi</h1><?php if($msg): ?><div class="alert alert-info"><?= e($msg) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?= e(monitor_token()) ?>"><label class="form-label" for="host">Host</label><input class="form-control mb-3" name="host" id="host" maxlength="253" required><label class="form-label" for="port">Port TCP</label><input class="form-control mb-3" name="port" id="port" type="number" min="1" max="65535" value="443" required><label class="form-label" for="worker">Pracownik (login)</label><select class="form-select mb-3" name="worker" id="worker" required><option value="">Wybierz</option><?php foreach($workers as $w): ?><option value="<?= (int)$w['id'] ?>"><?= e($w['username']) ?></option><?php endforeach; ?></select><button class="btn btn-primary" <?= !$workers?'disabled':'' ?>>Przypisz</button></form></div></main><?php require __DIR__.'/footer.php'; ?></body></html>
