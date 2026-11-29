<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function admin_header(string $title): void {
	$logged_in = !empty($_SESSION['admin_logged_in']);
	?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo e($title . ' | ACCS Blog Admin'); ?></title>
<link rel="icon" href="<?php echo e(image('favicon')); ?>" sizes="any">
<link rel="stylesheet" href="<?php echo e(asset('admin.css')); ?>">
</head>
<body>
<header class="admin-header">
	<div class="admin-wrap admin-header__inner">
		<a class="admin-brand" href="<?php echo e(site_url('admin/')); ?>">ACCS Blog Admin</a>
		<nav class="admin-nav">
			<?php if ($logged_in) : ?>
				<a href="<?php echo e(site_url('admin/')); ?>">Posts</a>
				<a href="<?php echo e(site_url('admin/edit.php')); ?>">New Post</a>
				<a href="<?php echo e(site_url('blog.php')); ?>" target="_blank" rel="noopener">View Blog</a>
				<a href="<?php echo e(site_url('admin/logout.php')); ?>">Log Out</a>
			<?php else : ?>
				<a href="<?php echo e(site_url()); ?>" target="_blank" rel="noopener">View Site</a>
			<?php endif; ?>
		</nav>
	</div>
</header>

<main class="admin-wrap admin-main">
	<?php $flash = admin_take_flash(); ?>
	<?php if ($flash) : ?>
		<div class="admin-flash"><?php echo e($flash); ?></div>
	<?php endif; ?>
<?php
}

function admin_footer(): void {
	?>
</main>
</body>
</html>
<?php
}
