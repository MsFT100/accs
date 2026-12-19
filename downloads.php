<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

render_page('downloads', [
	'page_title'       => 'Downloads | NITA Certificate & ACCS Documents',
	'page_description' => 'Download the ACCS NITA training provider certificate. Public documents and certifications from Africa Centre for Corporate Studies.',
	'page_keywords'    => 'NITA certificate, ACCS documents, training provider certification Kenya',
	'page_image'       => image('about'),
	'page_image_alt'   => 'ACCS NITA training provider certificate download',
	'canonical_path'   => 'downloads.php',
	'active_nav'       => 'downloads',
	'page_breadcrumbs' => [
		['name' => 'Home', 'url' => canonical_url()],
		['name' => 'Downloads', 'url' => canonical_url('downloads.php')],
	],
]);
