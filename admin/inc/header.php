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
	<title>Admin - Online Exam System</title>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="stylesheet" href="css/admin.css" />
</head>
<body>
<div class="phpcoding">
	<section class="headeroption"></section>
	<section class="maincontent">
		<div class="menu">
		<ul>
			<li><a href="index.php">Home</a></li>
			<li><a href="users.php">Manage User</a></li>
			<li><a href="quesadd.php">Add Ques</a></li>
			<li><a href="queslist.php">Ques List</a></li>
			<li><a href="?action=logout">Logout</a></li>
		</ul>
		<span style="float: right;color: #555;font-size:14px;">
			Admin: <strong><?php echo e(Session::get('adminUser')); ?></strong>
		</span>
	 </div>
