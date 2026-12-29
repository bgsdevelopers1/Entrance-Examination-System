<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_once __DIR__ . '/../classes/Admin.php';

$ad = new Admin();
$stats = $ad->getDashboardStats();

include __DIR__ . '/inc/header.php';
?>
<style>
.adminpanel{width: 680px;color: #555;margin: 20px auto 0;padding: 25px;border: 1px solid #ddd;}
.stats-grid{display:flex;gap:12px;margin:15px 0;}
.stat-card{flex:1;background:#f8f8f8;border:1px solid #ddd;padding:12px;text-align:center;border-radius:4px;}
.stat-card strong{display:block;font-size:22px;color:#333;margin-bottom:4px;}
.stat-card span{font-size:13px;color:#666;}
</style>

<div class="main">
<h1>Admin Panel</h1>

<div class="adminpanel">
	<h2>Welcome To Control Admin Panel</h2>
	<p style="font-size:14px;margin-top:6px;">Manage students, questions, and review recent exam submissions.</p>

	<div class="stats-grid">
		<div class="stat-card">
			<strong><?php echo e($stats['total_users']); ?></strong>
			<span>Total Users (<?php echo e($stats['active_users']); ?> active)</span>
		</div>
		<div class="stat-card">
			<strong><?php echo e($stats['total_questions']); ?></strong>
			<span>Total Questions</span>
		</div>
		<div class="stat-card">
			<strong><?php echo e($stats['total_attempts']); ?></strong>
			<span>Exam Attempts</span>
		</div>
	</div>

	<?php if (!empty($stats['recent_results'])) { ?>
		<h3 style="font-size:15px;margin-top:15px;">Recent Exam Submissions</h3>
		<table class="tblone">
			<tr>
				<th>Student</th>
				<th>Score</th>
				<th>Percentage</th>
				<th>Submitted</th>
			</tr>
			<?php foreach ($stats['recent_results'] as $row) { ?>
			<tr>
				<td><?php echo e($row['name']); ?> (<?php echo e($row['username']); ?>)</td>
				<td><?php echo e($row['score']); ?> / <?php echo e($row['total_questions']); ?></td>
				<td><?php echo e($row['percentage']); ?>%</td>
				<td><?php echo e($fm->formatDate((string) $row['submitted_at'])); ?></td>
			</tr>
			<?php } ?>
		</table>
	<?php } ?>
</div>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
