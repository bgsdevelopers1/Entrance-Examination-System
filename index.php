<?php
require_once __DIR__ . '/inc/bootstrap.php';
Session::checkLogin();
include __DIR__ . '/inc/header.php';
?>
<div class="main">
<h1>Online Exam System - User Login</h1>
	<div class="segment" style="margin-right:30px;">
		<img src="img/test.png" alt="Online Exam" />
	</div>
	<div class="segment">
	<form action="" method="post">
		<?php echo csrf_field(); ?>
		<table class="tbl">
			 <tr>
			   <td>Email</td>
			   <td><input name="email" type="text" id="email" required /></td>
			 </tr>
			 <tr>
			   <td>Password</td>
			   <td><input name="password" type="password" id="password" required /></td>
			 </tr>
			  <tr>
			  <td></td>
			   <td><input type="submit" id="loginsubmit" value="Login" /></td>
			 </tr>
       </table>
	   </form>
	   <p>New User? <a href="register.php">Signup</a> Free</p>
	   <span class="empty" style="display: none;">Field must not be empty!</span>
	   <span class="error" style="display: none;">Email or Password not matched!</span>
	   <span class="disable" style="display: none;">User Id disabled!</span>
	</div>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
