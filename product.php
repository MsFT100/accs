<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

render_page('courses', [
	'page_title'       => 'Professional Short Courses in Kenya | ACCS',
	'page_description' => 'Browse ACCS professional short courses in management, finance, ICT, technical training and ISO certification. Delivered by a NITA-recognised provider.',
	'page_keywords'    => 'professional short courses Kenya, management courses Nairobi, finance courses, ICT training, ISO certification courses, NITA approved courses',
	'page_image'       => image('courses'),
	'page_image_alt'   => 'Professionals attending an ACCS course',
	'canonical_path'   => 'product.php',
	'active_nav'       => 'courses',
]);
