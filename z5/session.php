<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('LAB5SESSID');
    session_set_cookie_params(['lifetime'=>0,'path'=>'/z5/','secure'=>true,'httponly'=>true,'samesite'=>'Lax']);
    session_start();
}
