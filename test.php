<?php
require_once __DIR__ . '/inc/bootstrap.php';
Session::checkSession();

if (isset($_GET['q'])) {
    $number = (int) $_GET['q'];
} else {
    header('Location: exam.php');
    exit();
}

$processMsg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $processMsg = $pro->processData($_POST);
}

$total = $exm->getTotalRows();
$question = $exm->getQuesByNumber($number);
if ($question === null) {
    header('Location: exam.php');
    exit();
}
$position = $exm->getQuestionPosition($number);
$answers = $exm->getAnswer($number);

include __DIR__ . '/inc/header.php';
?>
<div class="main">
<h1>Question <?php echo e($position); ?> of <?php echo e($total); ?></h1>
	<div class="test">
		<?php if ($processMsg !== null) { echo $processMsg; } ?>
		<form method="post" action="">
			<?php echo csrf_field(); ?>
		<table>
			<tr>
				<td colspan="2">
				 <h3>Que <?php echo e($question['quesNo']); ?>: <?php echo e($question['ques']); ?></h3>
				</td>
			</tr>
			<?php foreach ($answers as $result) { ?>
			<tr>
				<td>
				 <label style="cursor:pointer;">
				   <input type="radio" name="ans" value="<?php echo e($result['id']); ?>" required />
				   <?php echo e($result['ans']); ?>
				 </label>
				</td>
			</tr>
			<?php } ?>
			<tr>
			  <td>
				<input type="submit" name="submit" value="Next Question" />
				<input type="hidden" name="number" value="<?php echo e($number); ?>" />
			  </td>
			</tr>
		</table>
	</form>
</div>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
