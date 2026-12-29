<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_once __DIR__ . '/../classes/Exam.php';

$exm = new Exam();
$delQue = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delque'])) {
    require_csrf();
    $quesno = (int) $_POST['delque'];
    $delQue = $exm->delQuestion($quesno);
}

$getData = $exm->getQueByOrder();
include __DIR__ . '/inc/header.php';
?>

<div class="main">
	<h1>Admin Panel - Question List</h1>

	<?php if ($delQue !== null) { echo $delQue; } ?>

<div class="quelist">
	<table class="tblone">
		<tr>
			<th width="10%">No</th>
			<th width="12%">Ques No</th>
			<th width="58%">Questions</th>
			<th width="20%">Action</th>
		</tr>
		<?php
		if (!empty($getData)) {
		    $i = 0;
		    foreach ($getData as $result) {
		        $i++;
		?>
		<tr>
			<td><?php echo e($i); ?></td>
			<td><?php echo e($result['quesNo']); ?></td>
			<td style="text-align:left;"><?php echo e($result['ques']); ?></td>
			<td>
				<form method="post" action="" style="display:inline;" onsubmit="return confirm('Are You Sure to Remove?');">
					<?php echo csrf_field(); ?>
					<input type="hidden" name="delque" value="<?php echo e($result['quesNo']); ?>" />
					<button type="submit" style="background:none;border:none;color:#c0392b;cursor:pointer;text-decoration:underline;font-size:14px;">Remove</button>
				</form>
			</td>
		</tr>
		<?php }
		} else { ?>
		<tr>
			<td colspan="4">No questions found.</td>
		</tr>
		<?php } ?>
	</table>
</div>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
