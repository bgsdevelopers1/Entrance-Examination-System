<?php
require_once __DIR__ . '/inc/bootstrap.php';
Session::checkSession();
include __DIR__ . '/inc/header.php';
?>
<div class="main">
<h1>You are done!</h1>
<div class="starttest">
	<p>Congrats! You have just completed the test.</p>
	<p>Final Score:
		<strong>
		<?php
		if (isset($_SESSION['last_score'])) {
		    echo e($_SESSION['last_score']) . ' / ' . e($_SESSION['last_total'] ?? 0) . ' (' . e($_SESSION['last_percentage'] ?? 0) . '%)';
		    unset($_SESSION['last_score'], $_SESSION['last_total'], $_SESSION['last_percentage']);
		} elseif (isset($_SESSION['score'])) {
		    echo e($_SESSION['score']);
		    unset($_SESSION['score']);
		} else {
		    echo '0';
		}
		?>
		</strong>
	</p>
	<a href="viewans.php">View Answers</a>
	<a href="starttest.php">Start Again</a>
</div>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
