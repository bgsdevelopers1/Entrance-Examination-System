<?php
require_once __DIR__ . '/inc/bootstrap.php';
Session::checkSession();
$userid = (int) Session::get('userid');
$recentResults = $usr->getUserResults($userid);
include __DIR__ . '/inc/header.php';
?>
<div class="main">
<h1>Welcome to Online Exam - Start Now</h1>
	<div class="segment" style="margin-right:30px;">
		<img src="img/online_exam.png" alt="Online Exam" />
	</div>
	<div class="segment">
	<h2>Start Test</h2>
	<ul>
		<li><a href="starttest.php">Start Now...</a></li>
		<li><a href="profile.php">View Profile &amp; History</a></li>
	</ul>
	<?php if (!empty($recentResults)) { ?>
		<p style="margin-top: 15px; font-size: 14px; color: #555;">
			Last Score: <strong><?php echo e($recentResults[0]['score']); ?> / <?php echo e($recentResults[0]['total_questions']); ?></strong>
			(<?php echo e($recentResults[0]['percentage']); ?>%)
		</p>
	<?php } ?>
	</div>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
