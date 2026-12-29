<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_once __DIR__ . '/../classes/User.php';

$usr = new User();
$actionMsg = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = validate_allowed_route((string) ($_POST['user_action'] ?? ''), ['disable', 'enable', 'delete'], '');
    $targetId = (int) ($_POST['userid'] ?? 0);

    if ($targetId > 0 && $action === 'disable') {
        $actionMsg = $usr->disableUser($targetId);
    } elseif ($targetId > 0 && $action === 'enable') {
        $actionMsg = $usr->enableUser($targetId);
    } elseif ($targetId > 0 && $action === 'delete') {
        $actionMsg = $usr->deleteUser($targetId);
    }
}

$search = trim((string) ($_GET['search'] ?? ''));
$userData = $usr->getAllUser($search);
include __DIR__ . '/inc/header.php';
?>

<div class="main">
	<h1>Admin Panel - Manage User</h1>

	<?php if ($actionMsg !== null) { echo $actionMsg; } ?>

	<form method="get" action="" style="margin: 10px 0 15px;">
		<input type="text" name="search" value="<?php echo e($search); ?>" placeholder="Search by name, username, or email..." style="width:280px;padding:6px;margin-bottom:0;" />
		<input type="submit" value="Search" />
		<?php if ($search !== '') { ?>
			<a href="users.php" style="margin-left:8px;font-size:14px;">Reset</a>
		<?php } ?>
	</form>

<div class="manageuser">
	<table class="tblone">
		<tr>
			<th>No</th>
			<th>Name</th>
			<th>Username</th>
			<th>Email</th>
			<th>Status</th>
			<th>Action</th>
		</tr>
		<?php
		if (!empty($userData)) {
		    $i = 0;
		    foreach ($userData as $result) {
		        $i++;
		        $isDisabled = ((int) $result['status'] === 1);
		?>
		<tr>
			<td>
				<?php if ($isDisabled) { ?>
					<span class="error"><?php echo e($i); ?></span>
				<?php } else {
				    echo e($i);
				} ?>
			</td>
			<td><?php echo e($result['name']); ?></td>
			<td><?php echo e($result['username']); ?></td>
			<td><?php echo e($result['email']); ?></td>
			<td><?php echo $isDisabled ? '<span class="error">Disabled</span>' : '<span class="success">Active</span>'; ?></td>
			<td>
				<?php if (!$isDisabled) { ?>
					<form method="post" action="" style="display:inline;" onsubmit="return confirm('Are You Sure to Disable?');">
						<?php echo csrf_field(); ?>
						<input type="hidden" name="user_action" value="disable" />
						<input type="hidden" name="userid" value="<?php echo e($result['userid']); ?>" />
						<button type="submit" style="background:none;border:none;color:#3399FF;cursor:pointer;text-decoration:underline;font-size:14px;">Disable</button>
					</form>
				<?php } else { ?>
					<form method="post" action="" style="display:inline;" onsubmit="return confirm('Are You Sure to Enable?');">
						<?php echo csrf_field(); ?>
						<input type="hidden" name="user_action" value="enable" />
						<input type="hidden" name="userid" value="<?php echo e($result['userid']); ?>" />
						<button type="submit" style="background:none;border:none;color:#27ae60;cursor:pointer;text-decoration:underline;font-size:14px;">Enable</button>
					</form>
				<?php } ?>
				||
				<form method="post" action="" style="display:inline;" onsubmit="return confirm('Are You Sure to Remove?');">
					<?php echo csrf_field(); ?>
					<input type="hidden" name="user_action" value="delete" />
					<input type="hidden" name="userid" value="<?php echo e($result['userid']); ?>" />
					<button type="submit" style="background:none;border:none;color:#c0392b;cursor:pointer;text-decoration:underline;font-size:14px;">Remove</button>
				</form>
			</td>
		</tr>
		<?php }
		} else { ?>
		<tr>
			<td colspan="6">No users found.</td>
		</tr>
		<?php } ?>
	</table>
</div>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
