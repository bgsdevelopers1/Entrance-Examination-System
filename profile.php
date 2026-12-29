<?php
require_once __DIR__ . '/inc/bootstrap.php';
Session::checkSession();
$userid = (int) Session::get('userid');

$updateUser = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $updateUser = $usr->updateUserData($userid, $_POST);
}

$result = $usr->getUserData($userid);
$history = $usr->getUserResults($userid);
include __DIR__ . '/inc/header.php';
?>
<style>
	.profile{width: 520px;margin: 0 auto;border: 1px solid #ddd;padding: 25px 40px 35px;}
</style>

<div class="main">
<h1>Your Profile</h1>
<div class="profile">
   <?php if (isset($updateUser)) { echo $updateUser; } ?>
	<form action="" method="post">
		<?php echo csrf_field(); ?>
	<?php if ($result !== null) { ?>
		<table class="tbl">
		     <tr>
			   <td>Name</td>
			   <td><input name="name" type="text" value="<?php echo e($result['name']); ?>" required /></td>
			 </tr>
			  <tr>
			   <td>Username</td>
			   <td><input name="username" type="text" value="<?php echo e($result['username']); ?>" required /></td>
			 </tr>
			 <tr>
			   <td>Email</td>
			   <td><input name="email" type="email" value="<?php echo e($result['email']); ?>" required /></td>
			 </tr>
			  <tr>
			  <td></td>
			   <td><input type="submit" value="Update" /></td>
			 </tr>
       </table>
   <?php } ?>
	   </form>

	<?php if (!empty($history)) { ?>
		<h2 style="margin-top:20px;font-size:16px;border-bottom:1px solid #ddd;padding-bottom:6px;">Recent Exam Attempts</h2>
		<table class="tblone">
			<tr>
				<th>Score</th>
				<th>Percentage</th>
				<th>Submitted At</th>
			</tr>
			<?php foreach ($history as $attempt) { ?>
			<tr>
				<td><?php echo e($attempt['score']); ?> / <?php echo e($attempt['total_questions']); ?></td>
				<td><?php echo e($attempt['percentage']); ?>%</td>
				<td><?php echo e($fm->formatDate((string) $attempt['submitted_at'])); ?></td>
			</tr>
			<?php } ?>
		</table>
	<?php } ?>
   </div>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
