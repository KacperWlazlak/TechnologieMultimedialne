<?php require_once __DIR__ . '/auth.php'; require_once __DIR__ . '/helpers.php'; ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top"><div class="container-fluid">
<a class="navbar-brand" href="dysk.php">☁ LAB 5 – MyCloud</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main_nav" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="main_nav"><ul class="navbar-nav me-auto"><li class="nav-item"><a class="nav-link" href="dysk.php">Mój dysk</a></li><li class="nav-item"><a class="nav-link" href="geolokalizacja.php">Geolokalizacja IP</a></li><li class="nav-item"><a class="nav-link" href="goscie.php">Historia wizyt i logowań</a></li></ul>
<div class="d-flex align-items-center gap-2 text-white"><img class="nav-avatar" src="avatar.php" alt="Awatar"><span><?= e($_SESSION['username']) ?></span><form action="logout.php" method="post" class="m-0"><?= csrf_field() ?><button class="btn btn-outline-light btn-sm">Wyloguj</button></form></div></div></div></nav>
