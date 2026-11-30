<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';
if (!is_admin()) {
    http_response_code(403);
    exit('Ta strona jest dostępna tylko dla administratora.');
}
