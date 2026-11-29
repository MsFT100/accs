<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

render_page('about', [
	'page_title'       => 'About ACCS | Corporate Training Since 2012 in Kenya',
	'page_description' => 'Learn about Africa Centre for Corporate Studies: our vision, mission, core values and track record of serving over 100 corporate clients.',
	'page_image'       => image('about'),
	'page_image_alt'   => 'Participants in an ACCS capacity-building workshop',
	'canonical_path'   => 'about.php',
	'active_nav'       => 'about',
]);
