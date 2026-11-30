<?php
require_once __DIR__.'/monitor.php';
$host='example.com'; $port=443; [$status,$error]=monitor_probe($host,$port);
$pageTitle='Test fsockopen'; require __DIR__.'/head.php';
?>
<body class="app-page"><?php require __DIR__.'/header.php'; ?><main class="container"><div class="card p-4 shadow-sm"><h1 class="h3">Test fsockopen()</h1><p>Host: <?= e($host) ?>:<?= $port ?></p><div class="alert alert-<?= $status===1?'success':'warning' ?>"><?= $status===1?'OK':($status===0?'Awaria':'Test niedostępny') ?> <?= e($error) ?></div><a class="btn btn-primary" href="test.php">Ponów test</a></div></main><?php require __DIR__.'/footer.php'; ?></body></html>
