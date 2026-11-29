<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
	$secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
	session_set_cookie_params(array(
		'lifetime' => 0,
		'path'     => '/',
		'secure'   => $secure,
		'httponly' => true,
		'samesite' => 'Lax',
	));
	session_start();
}

function admin_password_file(): string {
	return __DIR__ . '/.password';
}

function admin_setup_token_file(): string {
	return __DIR__ . '/.setup-token';
}

function admin_has_password(): bool {
	return is_file(admin_password_file());
}

function admin_require_login(): void {
	if (empty($_SESSION['admin_logged_in'])) {
		header('Location: ' . site_url('admin/login.php'), true, 302);
		exit;
	}
}

function csrf_token(): string {
	if (empty($_SESSION['csrf_token'])) {
		$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
	}
	return $_SESSION['csrf_token'];
}

function csrf_field(): void {
	echo '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void {
	$token = is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : '';
	if (!hash_equals(csrf_token(), $token)) {
		http_response_code(403);
		exit('Invalid security token. Please refresh the page and try again.');
	}
}

function admin_flash(string $message): void {
	$_SESSION['flash'] = $message;
}

function admin_take_flash(): ?string {
	$message = $_SESSION['flash'] ?? null;
	unset($_SESSION['flash']);
	return is_string($message) ? $message : null;
}
