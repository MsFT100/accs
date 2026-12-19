<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

render_page('tech-hub', [
	'page_title'       => 'Tech-HUB Innovation Program | African Pool Pros | ACCS',
	'page_description' => 'ACCS Tech Hub nurtures IT and gaming talent in Africa. Discover African Pool Pros, our online pool platform with tournaments and rewards.',
	'page_keywords'    => 'ACCS Tech Hub, IT talent Africa, gaming Africa, African Pool Pros, online pool tournaments',
	'page_image'       => image('tech'),
	'page_image_alt'   => 'ACCS Tech-HUB innovation program',
	'canonical_path'   => 'tech-hub-program.php',
	'active_nav'       => 'tech',
]);
