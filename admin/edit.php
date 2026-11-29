<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/ui.php';

admin_require_login();

if (!function_exists('admin_one_line')) {
	function admin_one_line(string $value): string {
		return trim(preg_replace('/\s+/', ' ', $value) ?? '');
	}
}

if (!function_exists('admin_slugify')) {
	function admin_slugify(string $value): string {
		$slug = strtolower($value);
		$slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
		return trim($slug, '-');
	}
}

if (!function_exists('admin_unique_slug')) {
	function admin_unique_slug(string $base): string {
		$base = $base ?: 'post-' . date('Ymd-His');
		$slug = $base;
		$count = 2;
		while (is_file(posts_directory() . '/' . $slug . '.md')) {
			$slug = $base . '-' . $count;
			$count++;
		}
		return $slug;
	}
}

$image_keys = array('hero', 'about', 'courses', 'seminar', 'webinar', 'conference', 'tech');

$slug = is_string($_POST['slug'] ?? null) ? $_POST['slug'] : ($_GET['slug'] ?? '');
$slug = is_string($slug) ? preg_replace('/[^a-z0-9-]/', '', strtolower($slug)) : '';
$post = null;

foreach (load_posts() as $existing) {
	if ($existing['slug'] === $slug) {
		$post = $existing;
		break;
	}
}

$values = array(
	'title'    => $post['title'] ?? '',
	'date'     => $post['date'] ?? date('Y-m-d'),
	'category' => $post['category'] ?? 'Insights',
	'excerpt'  => $post['excerpt'] ?? '',
	'image'    => $post['image'] ?? 'seminar',
	'alt'      => $post['alt'] ?? '',
	'body'     => $post['body'] ?? '',
);

$error = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
	verify_csrf();

	foreach ($values as $key => $unused) {
		if ($key === 'body') {
			$values[$key] = is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
		} else {
			$values[$key] = trim(is_string($_POST[$key] ?? null) ? $_POST[$key] : '');
		}
	}

	if ($values['title'] === '' || strlen($values['title']) > 140) {
		$error = 'Enter a title of up to 140 characters.';
	} elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $values['date']) || !strtotime($values['date'])) {
		$error = 'Enter a valid date in YYYY-MM-DD format.';
	} elseif ($values['category'] === '' || strlen($values['category']) > 60) {
		$error = 'Enter a category of up to 60 characters.';
	} elseif ($values['excerpt'] === '' || strlen($values['excerpt']) > 300) {
		$error = 'Enter a short summary of up to 300 characters.';
	} elseif (!in_array($values['image'], $image_keys, true)) {
		$error = 'Choose a valid image.';
	} elseif ($values['alt'] === '' || strlen($values['alt']) > 160) {
		$error = 'Enter image alt text of up to 160 characters.';
	} elseif (trim($values['body']) === '' || strlen($values['body']) > 50000) {
		$error = 'Enter article text of up to 50,000 characters.';
	} else {
		$final_slug = $post ? $slug : admin_unique_slug(admin_slugify($values['title']));
		$body = str_replace("\r\n", "\n", $values['body']);
		$body = preg_replace('/^\s*---\s*$/m', '- - -', $body) ?? $body;

		$content  = 'title: ' . admin_one_line($values['title']) . "\n";
		$content .= 'date: ' . admin_one_line($values['date']) . "\n";
		$content .= 'category: ' . admin_one_line($values['category']) . "\n";
		$content .= 'excerpt: ' . admin_one_line($values['excerpt']) . "\n";
		$content .= 'image: ' . admin_one_line($values['image']) . "\n";
		$content .= 'alt: ' . admin_one_line($values['alt']) . "\n";
		$content .= "---\n" . trim($body) . "\n";

		$file = posts_directory() . '/' . $final_slug . '.md';
		$saved = file_put_contents($file, $content, LOCK_EX);

		if ($saved === false) {
			$error = 'Could not save the post. Check that content/posts is writable.';
		} else {
			@chmod($file, 0644);
			admin_flash($post ? 'Post updated.' : 'Post created.');
			header('Location: ' . site_url('admin/'), true, 302);
			exit;
		}
	}
}

admin_header($post ? 'Edit Post' : 'New Post');
?>
<div class="admin-panel">
	<h1><?php echo $post ? 'Edit post' : 'New post'; ?></h1>
	<p class="admin-hint">Use <code>##</code> or <code>###</code> for headings, <code>-</code> for bullet lists and <code>**bold**</code> for emphasis.</p>

	<?php if ($error) : ?>
		<div class="admin-error"><?php echo e($error); ?></div>
	<?php endif; ?>

	<form method="post" action="<?php echo e(site_url('admin/edit.php')); ?>">
		<?php csrf_field(); ?>
		<input type="hidden" name="slug" value="<?php echo e($slug); ?>">

		<div class="admin-grid">
			<div class="admin-field admin-full">
				<label for="title">Title</label>
				<input id="title" name="title" type="text" maxlength="140" value="<?php echo e($values['title']); ?>" required>
			</div>
			<div class="admin-field">
				<label for="date">Date</label>
				<input id="date" name="date" type="date" value="<?php echo e($values['date']); ?>" required>
			</div>
			<div class="admin-field">
				<label for="category">Category</label>
				<input id="category" name="category" type="text" maxlength="60" value="<?php echo e($values['category']); ?>" required>
			</div>
			<div class="admin-field admin-full">
				<label for="excerpt">Short summary</label>
				<input id="excerpt" name="excerpt" type="text" maxlength="300" value="<?php echo e($values['excerpt']); ?>" required>
			</div>
			<div class="admin-field">
				<label for="image">Image</label>
				<select id="image" name="image" required>
					<?php foreach ($image_keys as $key) : ?>
						<option value="<?php echo e($key); ?>"<?php echo $values['image'] === $key ? ' selected' : ''; ?>><?php echo e($key); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="admin-field">
				<label for="alt">Image alt text</label>
				<input id="alt" name="alt" type="text" maxlength="160" value="<?php echo e($values['alt']); ?>" required>
			</div>
			<div class="admin-field admin-full">
				<label for="body">Article text</label>
				<textarea id="body" name="body" required><?php echo e($values['body']); ?></textarea>
			</div>
		</div>

		<button class="admin-button" type="submit"><?php echo $post ? 'Save changes' : 'Create post'; ?></button>
		<a class="admin-button admin-button--dark" href="<?php echo e(site_url('admin/')); ?>">Cancel</a>
	</form>
</div>
<?php
admin_footer();
