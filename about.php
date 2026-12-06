<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

render_page('about', [
	'page_title'       => 'About ACCS | Corporate Training Since 2012 in Kenya',
	'page_description' => 'Learn about Africa Centre for Corporate Studies, a NITA-recognised training provider with 100+ corporate clients, plus our vision, mission and core values.',
	'page_image'       => image('about'),
	'page_image_alt'   => 'Participants in an ACCS capacity-building workshop',
	'canonical_path'   => 'about.php',
	'active_nav'       => 'about',
]);
