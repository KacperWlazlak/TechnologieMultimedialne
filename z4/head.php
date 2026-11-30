<?php
declare(strict_types=1);
$pageTitle = $pageTitle ?? 'LAB 4';
?>
<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if (!empty($monitorPage)): ?><noscript><meta http-equiv="refresh" content="10"></noscript><?php endif; ?>
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php if (!empty($useBootstrapTable)): ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-table@1.24.2/dist/bootstrap-table.min.css" rel="stylesheet">
    <?php endif; ?>
    <link href="twoj_css.css" rel="stylesheet">
</head>
