<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

render_page('services', [
	'page_title'       => 'Corporate Training & Consulting Services in Kenya | ACCS',
	'page_description' => 'Explore ACCS corporate training, tech innovation, smart tech solutions and seminars and conferences for organisations across Africa.',
	'page_image'       => image('seminar'),
	'page_image_alt'   => 'An ACCS industry seminar in session',
	'canonical_path'   => 'services.php',
	'active_nav'       => 'services',
]);
