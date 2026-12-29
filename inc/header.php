<?php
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
	<title>Online Exam System</title>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>" />
	<link rel="stylesheet" href="css/main.css" />
	<script src="js/jquery.js"></script>
	<script src="js/main.js"></script>
</head>
<body>
<div class="phpcoding">
	<section class="headeroption"></section>
	<section class="maincontent">
		<div class="menu">
		<ul>
			<?php
			$login = Session::get('login');
			if ($login === true) { ?>
			<li><a href="profile.php">Profile</a></li>
			<li><a href="exam.php">Exam</a></li>
			<li><a href="?action=logout">Logout</a></li>
			<?php } else { ?>
			<li><a href="register.php">Register</a></li>
			<li><a href="index.php">Login</a></li>
			<li><a href="admin/login.php">Admin</a></li>
			<?php } ?>
		</ul>
		<?php if ($login === true) { ?>
		<span style="float: right;color: #555;">
			Welcome <strong><?php echo e(Session::get('name')); ?></strong>
		</span>
		<?php } ?>
		</div>
