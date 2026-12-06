<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

render_page('home', [
	'page_title'       => 'Africa Centre for Corporate Studies | Corporate Training & Consulting in Kenya',
	'page_description' => 'ACCS is a NITA-recognised corporate training and consulting provider in Kenya, delivering courses, policy development, smart tech, seminars and ISO support.',
	'page_image'       => image('hero'),
	'page_image_alt'   => 'ACCS training and consulting in Africa',
	'canonical_path'   => '',
	'active_nav'       => 'home',
]);
