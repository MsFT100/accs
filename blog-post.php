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
		'page_image_alt'   => 'Africa Centre for Corporate Studies',
		'canonical_path'   => 'blog-post.php',
		'page_robots'      => 'noindex, follow',
		'active_nav'       => 'blog',
	]);
	exit;
}

$title    = $post['title'] ?? 'Article';
$category = $post['category'] ?? 'Insights';

render_page('blog-post', [
	'post'              => $post,
	'page_title'        => $title . ' | ACCS Blog',
	'page_description'  => $post['excerpt'] ?? 'Read the latest ACCS insight.',
	'page_image'        => image($post['image'] ?? 'seminar'),
	'page_image_alt'    => $post['alt'] ?? $title,
	'canonical_path'    => 'blog-post.php?slug=' . rawurlencode($post['slug']),
	'page_og_type'      => 'article',
	'page_headline'     => $title,
	'page_published'    => $post['date'] ?? null,
	'page_modified'     => $post['date'] ?? null,
	'page_section'      => $category,
	'page_author'       => SITE_NAME,
	'page_breadcrumbs'  => [
		['name' => 'Home', 'url' => canonical_url()],
		['name' => 'Blog', 'url' => canonical_url('blog.php')],
		['name' => $title, 'url' => post_canonical_url($post)],
	],
	'active_nav'        => 'blog',
]);
