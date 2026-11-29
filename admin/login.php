<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/ui.php';

if (!admin_has_password()) {
	header('Location: ' . site_url('admin/setup.php'), true, 302);
	exit;
}

$error = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
	verify_csrf();

	$now = time();
	if (empty($_SESSION['login_first_attempt']) || $now - (int) $_SESSION['login_first_attempt'] > 600) {
		$_SESSION['login_first_attempt'] = $now;
		$_SESSION['login_attempts'] = 0;
	}

	if ((int) ($_SESSION['login_attempts'] ?? 0) >= 5) {
		$error = 'Too many attempts. Please wait 10 minutes and try again.';
	} else {
		$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
		$hash = trim((string) file_get_contents(admin_password_file()));

		if (password_verify($password, $hash)) {
			session_regenerate_id(true);
			$_SESSION['admin_logged_in'] = true;
			unset($_SESSION['login_attempts'], $_SESSION['login_first_attempt']);
			admin_flash('Signed in successfully.');
			header('Location: ' . site_url('admin/'), true, 302);
			exit;
		}

		$_SESSION['login_attempts'] = (int) ($_SESSION['login_attempts'] ?? 0) + 1;
		$error = 'That password is incorrect.';
	}
}

admin_header('Sign in');
?>
<div class="admin-panel admin-login">
	<h1>Sign in</h1>
	<p class="admin-hint">Manage ACCS blog posts.</p>

	<?php if ($error) : ?>
		<div class="admin-error"><?php echo e($error); ?></div>
	<?php endif; ?>

	<form method="post" action="<?php echo e(site_url('admin/login.php')); ?>">
		<?php csrf_field(); ?>
		<div class="admin-field">
			<label for="password">Password</label>
			<input id="password" name="password" type="password" autocomplete="current-password" required autofocus>
		</div>
		<button class="admin-button" type="submit">Sign in</button>
	</form>
</div>
<?php
admin_footer();
