<?php
require_once __DIR__.'/monitor.php'; monitor_post();
$input=monitor_input(); if (!$input) monitor_redirect('Nieprawidłowy host lub port.');
monitor_add($link,$input[0],$input[1],(int)$_SESSION['user_id']);
