<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/ui.php';

if (admin_has_password()) {
	header('Location: ' . site_url('admin/login.php'), true, 302);
	exit;
}

$error = '';
$token_file = admin_setup_token_file();
$has_token = is_file($token_file);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
	verify_csrf();

	$token   = trim(is_string($_POST['token'] ?? null) ? $_POST['token'] : '');
	$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
	$confirm  = is_string($_POST['confirm'] ?? null) ? $_POST['confirm'] : '';
	$expected = $has_token ? trim((string) file_get_contents($token_file)) : '';

	if (!$expected || !hash_equals($expected, $token)) {
		$error = 'The setup code is incorrect.';
	} elseif (strlen($password) < 10) {
		$error = 'Use a password of at least 10 characters.';
	} elseif ($password !== $confirm) {
		$error = 'The passwords do not match.';
	} else {
		$hash = password_hash($password, PASSWORD_DEFAULT);
		$saved = file_put_contents(admin_password_file(), $hash . "\n", LOCK_EX);
		if ($saved === false) {
			$error = 'Could not save the password. Check that the admin folder is writable.';
		} else {
			@chmod(admin_password_file(), 0600);
			session_regenerate_id(true);
			$_SESSION['admin_logged_in'] = true;
			admin_flash('Password saved. You can now add blog posts.');
			header('Location: ' . site_url('admin/'), true, 302);
			exit;
		}
	}
}

admin_header('Set up password');
?>
<div class="admin-panel admin-login">
	<h1>Set up password</h1>
	<p class="admin-hint">One-time setup for the ACCS blog editor.</p>

	<?php if (!$has_token) : ?>
		<div class="admin-error">Setup code file is missing. Upload <code>admin/.setup-token</code> from the original deployment zip.</div>
	<?php endif; ?>

	<?php if ($error) : ?>
		<div class="admin-error"><?php echo e($error); ?></div>
	<?php endif; ?>

	<form method="post" action="<?php echo e(site_url('admin/setup.php')); ?>">
		<?php csrf_field(); ?>
		<div class="admin-field">
			<label for="token">Setup code</label>
			<input id="token" name="token" type="text" autocomplete="off" required>
		</div>
		<div class="admin-field">
			<label for="password">New password</label>
			<input id="password" name="password" type="password" autocomplete="new-password" minlength="10" required>
		</div>
		<div class="admin-field">
			<label for="confirm">Confirm password</label>
			<input id="confirm" name="confirm" type="password" autocomplete="new-password" minlength="10" required>
		</div>
		<button class="admin-button" type="submit">Save password</button>
	</form>
</div>
<?php
admin_footer();
