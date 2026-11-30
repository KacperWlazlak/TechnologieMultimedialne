<?php
require_once __DIR__.'/monitor.php';
$uid=(int)$_SESSION['user_id']; $rows=monitor_rows($link,false,$uid,0);
$pageTitle='Usuń usługę'; require __DIR__.'/head.php';
?>
<body class="app-page"><?php require __DIR__.'/header.php'; ?><main class="container"><div class="card shadow-sm p-4"><h1 class="h3">Usuń usługę</h1><form action="kasuj2.php" method="post"><input type="hidden" name="csrf" value="<?= e(monitor_token()) ?>"><label for="service" class="form-label">Host i port do usunięcia</label><select id="service" class="form-select mb-3" name="id" required><option value="">Wybierz usługę</option><?php foreach ($rows as $r): ?><option value="<?= (int)$r['id'] ?>"><?= e($r['host']) ?>:<?= (int)$r['port'] ?></option><?php endforeach; ?></select><button class="btn btn-danger" <?= !$rows?'disabled':'' ?>>Usuń</button> <a class="btn btn-secondary" href="index1.php">Powrót</a></form></div></main><?php require __DIR__.'/footer.php'; ?></body></html>
