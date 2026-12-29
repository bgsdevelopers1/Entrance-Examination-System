<?php
$isAdminLoginPage = true;
require_once __DIR__ . '/bootstrap.php';

if (!headers_sent()) {
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: Mon, 6 Dec 1977 00:00:00 GMT');
}
?>
<!doctype html>
<html lang="en">
<head>
	<title>Admin Login - Online Exam System</title>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="stylesheet" href="css/login.css" />
</head>
<body>
<div class="phpcoding">
	<section class="headeroption"></section>
	<section class="maincontent">
