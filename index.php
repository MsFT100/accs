<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

render_page('home', [
	'page_title'       => 'Africa Centre for Corporate Studies | Corporate Training & Consulting in Kenya',
	'page_description' => 'ACCS delivers corporate training, tech innovation, seminars and ISO certification support in Kenya. Established 2012, serving 100+ corporate clients.',
	'page_image'       => image('hero'),
	'page_image_alt'   => 'ACCS training and consulting in Africa',
	'canonical_path'   => '',
	'active_nav'       => 'home',
]);
