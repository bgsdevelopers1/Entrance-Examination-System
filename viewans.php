<?php
require_once __DIR__ . '/inc/bootstrap.php';
Session::checkSession();
$total = $exm->getTotalRows();
$getQues = $exm->getQueByOrder();
include __DIR__ . '/inc/header.php';
?>
<div class="main">
<h1>All Questions &amp; Answers: <?php echo e($total); ?></h1>
	<div class="viewans">
		<table>
			<?php foreach ($getQues as $question) {
			    $number = (int) $question['quesNo'];
			    $answers = $exm->getAnswer($number);
			?>
			<tr>
				<td colspan="2">
				 <h3>Que <?php echo e($question['quesNo']); ?>: <?php echo e($question['ques']); ?></h3>
				</td>
			</tr>
			<?php foreach ($answers as $result) { ?>
			<tr>
				<td>
				 <input type="radio" disabled <?php echo ((int) $result['rightAns'] === 1) ? 'checked' : ''; ?> />
				 <?php if ((int) $result['rightAns'] === 1) { ?>
				 	<span style="color:blue;font-weight:bold;"><?php echo e($result['ans']); ?></span>
				 <?php } else { ?>
				 	<?php echo e($result['ans']); ?>
				 <?php } ?>
				</td>
			</tr>
			<?php } ?>
			<?php } ?>
		</table>
		<a href="starttest.php">Start Again</a>
</div>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
