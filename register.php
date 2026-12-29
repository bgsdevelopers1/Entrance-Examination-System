<?php
require_once __DIR__ . '/inc/bootstrap.php';
Session::checkLogin();
include __DIR__ . '/inc/header.php';
?>
<div class="main">
<h1>Online Exam System - User Registration</h1>
	<div class="segment" style="margin-right:30px;">
		<img src="img/regi.png" alt="Register" />
	</div>
	<div class="segment">
	<form action="" method="post">
		<?php echo csrf_field(); ?>
		<table>
		<tr>
           <td>Name</td>
           <td><input type="text" name="name" id="name" required /></td>
         </tr>
		<tr>
           <td>Username</td>
           <td><input name="username" type="text" id="username" required /></td>
         </tr>
         <tr>
           <td>Password</td>
           <td><input type="password" name="password" id="password" minlength="6" required /></td>
         </tr>
         <tr>
           <td>E-mail</td>
           <td><input name="email" type="email" id="email" required /></td>
         </tr>
         <tr>
           <td></td>
           <td><input type="submit" id="regsubmit" value="Signup" /></td>
         </tr>
       </table>
	   </form>
	   <p>Already Registered? <a href="index.php">Login</a> Here</p>
     <span id="state"></span>
	</div>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
