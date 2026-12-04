<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}
verifyCsrf();
$_SESSION = [];
session_destroy();
redirect('login.php');
