<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

$navUserId = (int) $_SESSION['user_id'];
$navUsername = (string) $_SESSION['username'];
$navAvatar = 'default.svg';
$navStmt = $link->prepare('SELECT filename FROM user_avatars WHERE user_id = ?');
$navStmt->bind_param('i', $navUserId);
$navStmt->execute();
$navRow = $navStmt->get_result()->fetch_assoc();
$navStmt->close();
$navFilename = $navRow['filename'] ?? '';
if (preg_match('/\A[a-f0-9]{32}\.(jpg|png|webp)\z/', $navFilename)
    && is_file(__DIR__ . '/uploads/' . $navFilename)) {
    $navAvatar = $navFilename;
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="geolokalizacja.php">LAB 4</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#main_nav" aria-controls="main_nav"
                aria-expanded="false" aria-label="Rozwiń menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="main_nav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php if (is_admin()): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Serwer PHP</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="polecenie1_1.php">Netstat</a></li>
                        <li><a class="dropdown-item" href="polecenie1_2.php">PHP Info</a></li>
                        <li><a class="dropdown-item" href="polecenie2_1.php">Whoami</a></li>
                        <li><a class="dropdown-item" href="polecenie2_2.php">TOP – procesy</a></li>
                        <li><a class="dropdown-item" href="polecenie3_1.php">Lista plików</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">DNS</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="polecenie3_2.php">Rekordy DNS</a></li>
                        <li><a class="dropdown-item" href="polecenie3_3.php">Adresy IP i hosty</a></li>
                    </ul>
                </li>
                <?php endif; ?>
                <li class="nav-item"><a class="nav-link" href="geolokalizacja.php">Geolokalizacja IP</a></li>
                <?php if (is_admin()): ?>
                <li class="nav-item"><a class="nav-link" href="goscie.php">Historia wizyt</a></li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center gap-2 text-white">
                <img class="nav-avatar" src="uploads/<?= rawurlencode($navAvatar) ?>" alt="Awatar">
                <span><?= htmlspecialchars($navUsername, ENT_QUOTES, 'UTF-8') ?></span>
                <a class="btn btn-outline-light btn-sm" href="logout.php">Wyloguj</a>
            </div>
        </div>
    </div>
</nav>
