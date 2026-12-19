<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

render_page('contact', [
	'page_title'       => 'Contact ACCS | Nairobi Corporate Training Enquiries',
	'page_description' => 'Contact Africa Centre for Corporate Studies in Nairobi for customized training, ISO support and partnerships. Call +254 722 786 910.',
	'page_keywords'    => 'contact ACCS, corporate training Nairobi, ISO support Kenya, customized training enquiry',
	'page_image'       => image('conference'),
	'page_image_alt'   => 'ACCS team at a corporate event',
	'canonical_path'   => 'contact.php',
	'active_nav'       => 'contact',
]);
