<?php
require_once __DIR__ . '/inc/bootstrap.php';
Session::checkSession();

// Reset active attempt state when starting a new test
$_SESSION['score'] = 0;
$_SESSION['answered_ques'] = [];

$question = $exm->getQuestion();
$total = $exm->getTotalRows();
include __DIR__ . '/inc/header.php';
?>
<div class="main">
<h1>Welcome to Online Exam</h1>
	<div class="starttest">
		<h2>Test your knowledge</h2>
		<p>This is a multiple choice quiz to test your knowledge.</p>

		<ul>
			<li><strong>Number of Questions:</strong> <?php echo e($total); ?></li>
			<li><strong>Question Type:</strong> Multiple Choice</li>
		</ul>

		<?php if ($question !== null && $total > 0) { ?>
			<a href="test.php?q=<?php echo e($question['quesNo']); ?>">Start Test</a>
		<?php } else { ?>
			<p class="error" style="margin-top:15px;">No questions are currently available. Please check back later.</p>
		<?php } ?>
	</div>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
