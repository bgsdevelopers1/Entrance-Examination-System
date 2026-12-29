<?php
$isAdminLoginPage = true;
require_once __DIR__ . '/inc/bootstrap.php';
require_once __DIR__ . '/../classes/Admin.php';

$ad = new Admin();
$adminData = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $adminData = $ad->getAdminData($_POST);
}

include __DIR__ . '/inc/loginheader.php';
?>
<div class="main">
<h1>Admin Login</h1>
<div class="adminlogin">
	<form action="" method="post">
		<?php echo csrf_field(); ?>
		<table>
			<tr>
				<td>Username</td>
				<td><input type="text" name="adminUser" required /></td>
			</tr>
			<tr>
				<td>Password</td>
				<td><input type="password" name="adminPass" required /></td>
			</tr>
			<tr>
				<td></td>
				<td><input type="submit" name="login" value="Login" /></td>
			</tr>
			<tr>
				<td colspan="2">
					<?php if ($adminData !== null) { echo $adminData; } ?>
				</td>
			</tr>
		</table>
	</form>
	<p style="margin-top:12px;font-size:13px;"><a href="../index.php">&larr; Back to Student Login</a></p>
</div>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
