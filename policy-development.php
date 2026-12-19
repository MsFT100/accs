<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

render_page('policy-development', [
	'page_title'       => 'Policy Development Services in Kenya | ACCS',
	'page_description' => 'ACCS develops, reviews and updates organisational policies, frameworks, SOPs and implementation plans that strengthen governance and operational performance.',
	'page_keywords'    => 'policy development Kenya, organisational policies, SOP development, governance frameworks, policy review, implementation plans',
	'page_image'       => image('conference'),
	'page_image_alt'   => 'Stakeholders consulting on organisational policy development',
	'canonical_path'   => 'policy-development.php',
	'active_nav'       => 'services',
	'page_breadcrumbs' => [
		['name' => 'Home', 'url' => canonical_url()],
		['name' => 'Services', 'url' => canonical_url('services.php')],
		['name' => 'Policy Development Services', 'url' => canonical_url('policy-development.php')],
	],
	'page_service'     => [
		'name'        => 'Policy Development Services',
		'serviceType' => 'Policy development and governance consulting',
		'description' => 'Development, review and updating of organisational policies, policy frameworks, standard operating procedures and implementation support.',
		'areaServed'  => ['@type' => 'Country', 'name' => 'Kenya'],
		'provider'    => ['@id' => canonical_url() . '#organization'],
		'url'         => canonical_url('policy-development.php'),
	],
]);
