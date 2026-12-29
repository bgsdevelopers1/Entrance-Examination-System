<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

require_csrf();

$name = (string) ($_POST['name'] ?? '');
$username = (string) ($_POST['username'] ?? '');
$password = (string) ($_POST['password'] ?? '');
$email = (string) ($_POST['email'] ?? '');

$usr->userRegistration($name, $username, $password, $email);
