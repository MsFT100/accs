<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/auth.php';

admin_require_login();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
	header('Location: ' . site_url('admin/'), true, 302);
	exit;
}

verify_csrf();

$slug = is_string($_POST['slug'] ?? null) ? $_POST['slug'] : '';
$slug = preg_replace('/[^a-z0-9-]/', '', strtolower($slug));
$file = posts_directory() . '/' . $slug . '.md';

if ($slug !== '' && is_file($file)) {
	unlink($file);
	admin_flash('Post deleted.');
} else {
	admin_flash('Post not found.');
}

header('Location: ' . site_url('admin/'), true, 302);
exit;
