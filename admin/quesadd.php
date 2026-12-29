<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_once __DIR__ . '/../classes/Exam.php';

$exm = new Exam();
$addQue = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $addQue = $exm->addQuestions($_POST);
}

$next = $exm->getNextQuesNo();
include __DIR__ . '/inc/header.php';
?>
<style>
.adminpanel{width: 520px;color: #666;margin: 20px auto 0;padding: 25px;border: 1px solid #ddd;}
</style>

<div class="main">
<h1>Admin Panel - Add Question</h1>

<?php if ($addQue !== null) { echo $addQue; } ?>

<div class="adminpanel">
	<form action="" method="post">
		<?php echo csrf_field(); ?>
		<table>
			<tr>
				<td>Question No</td>
				<td>:</td>
				<td><input type="number" min="1" value="<?php echo e($next); ?>" name="quesNo" required /></td>
			</tr>
			<tr>
				<td>Question</td>
				<td>:</td>
				<td><input type="text" name="ques" placeholder="Enter Question..." required /></td>
			</tr>
			<tr>
				<td>Choice One</td>
				<td>:</td>
				<td><input type="text" name="ans1" placeholder="Enter Choice One..." required /></td>
			</tr>
			<tr>
				<td>Choice Two</td>
				<td>:</td>
				<td><input type="text" name="ans2" placeholder="Enter Choice Two..." required /></td>
			</tr>
			<tr>
				<td>Choice Three</td>
				<td>:</td>
				<td><input type="text" name="ans3" placeholder="Enter Choice Three..." required /></td>
			</tr>
			<tr>
				<td>Choice Four</td>
				<td>:</td>
				<td><input type="text" name="ans4" placeholder="Enter Choice Four..." required /></td>
			</tr>
			<tr>
				<td>Correct No.</td>
				<td>:</td>
				<td><input type="number" min="1" max="4" name="rightAns" placeholder="1-4" required /></td>
			</tr>
			<tr>
				<td colspan="3" align="center">
					<input type="submit" value="Add A Question" />
				</td>
			</tr>
		</table>
	</form>
</div>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
