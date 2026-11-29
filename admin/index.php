<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/ui.php';

admin_require_login();
$posts = load_posts();

admin_header('Posts');
?>
<div class="admin-panel">
	<h1>Blog posts</h1>
	<p class="admin-hint">Create, edit and remove articles. Changes appear on the live blog immediately.</p>
	<p><a class="admin-button" href="<?php echo e(site_url('admin/edit.php')); ?>">New Post</a></p>

	<?php if (!$posts) : ?>
		<p>No posts yet. Click <strong>New Post</strong> to write the first one.</p>
	<?php else : ?>
		<table class="admin-table">
			<thead>
				<tr>
					<th>Title</th>
					<th>Date</th>
					<th>Category</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($posts as $post) : ?>
					<tr>
						<td>
							<strong><?php echo e($post['title'] ?? 'Untitled'); ?></strong><br>
							<span><?php echo e($post['excerpt'] ?? ''); ?></span>
						</td>
						<td><?php echo e($post['date'] ?? ''); ?></td>
						<td><?php echo e($post['category'] ?? ''); ?></td>
						<td>
							<div class="admin-actions">
								<a class="admin-button admin-button--dark" href="<?php echo e(site_url('admin/edit.php?slug=' . rawurlencode($post['slug']))); ?>">Edit</a>
								<a class="admin-button admin-button--dark" href="<?php echo e(post_url($post)); ?>" target="_blank" rel="noopener">View</a>
								<form method="post" action="<?php echo e(site_url('admin/delete.php')); ?>" onsubmit="return confirm('Delete this post permanently?');">
									<?php csrf_field(); ?>
									<input type="hidden" name="slug" value="<?php echo e($post['slug']); ?>">
									<button class="admin-button admin-button--danger" type="submit">Delete</button>
								</form>
							</div>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
</div>
<?php
admin_footer();
