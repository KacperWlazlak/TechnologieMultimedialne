<?php
declare(strict_types=1);
require_once __DIR__ . '/session.php';
if (empty($_SESSION['loggedin']) || empty($_SESSION['user_id']) || empty($_SESSION['username'])) {
    header('Location: index.php'); exit;
}
