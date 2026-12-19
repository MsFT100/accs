<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

render_page('services', [
	'page_title'       => 'Corporate Training & Consulting Services in Kenya | ACCS',
	'page_description' => 'Explore ACCS corporate training, policy development, smart tech solutions, seminars and ISO support from a NITA-recognised provider in Kenya.',
	'page_keywords'    => 'corporate training services Kenya, consulting services Nairobi, policy development, smart tech solutions, seminars, ISO support, NITA training provider',
	'page_image'       => image('seminar'),
	'page_image_alt'   => 'An ACCS industry seminar in session',
	'canonical_path'   => 'services.php',
	'active_nav'       => 'services',
]);
