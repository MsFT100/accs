<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

render_page('blog', [
	'page_title'       => 'Insights, Trends & Expert Opinions | ACCS Blog',
	'page_description' => 'Read ACCS articles on corporate leadership, technology, productivity, ISO certification and career development in Africa.',
	'page_keywords'    => 'corporate training blog Kenya, leadership articles, ISO certification tips, career development Africa, productivity',
	'page_image'       => image('conference'),
	'page_image_alt'   => 'ACCS networking conference',
	'canonical_path'   => 'blog.php',
	'active_nav'       => 'blog',
]);
