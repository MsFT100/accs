<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$slug = is_string($_GET['slug'] ?? null) ? $_GET['slug'] : '';
$post = load_post($slug);

if (!$post) {
	http_response_code(404);
	render_page('not-found', [
		'page_title'       => 'Article not found | ACCS',
		'page_description' => 'The requested ACCS article could not be found.',
		'page_image'       => image('hero'),
		'canonical_path'   => 'blog-post.php',
		'active_nav'       => 'blog',
	]);
	exit;
}

render_page('blog-post', [
	'post'             => $post,
	'page_title'       => ($post['title'] ?? 'Article') . ' | ACCS Blog',
	'page_description' => $post['excerpt'] ?? 'Read the latest ACCS insight.',
	'page_image'       => image($post['image'] ?? 'seminar'),
	'canonical_path'   => 'blog-post.php?slug=' . rawurlencode($post['slug']),
	'active_nav'       => 'blog',
]);
