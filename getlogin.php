<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

require_csrf();

$email = (string) ($_POST['email'] ?? '');
$password = (string) ($_POST['password'] ?? '');
$usr->userLogin($email, $password);
