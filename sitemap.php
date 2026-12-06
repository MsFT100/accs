<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/xml; charset=UTF-8');

function xml_escape(string $value): string {
	return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

$entries = array(
	array('loc' => canonical_url(), 'lastmod' => '2026-12-05', 'changefreq' => 'weekly', 'priority' => '1.0'),
	array('loc' => canonical_url('about.php'), 'lastmod' => '2026-12-05', 'changefreq' => 'monthly', 'priority' => '0.8'),
	array('loc' => canonical_url('services.php'), 'lastmod' => '2026-12-05', 'changefreq' => 'monthly', 'priority' => '0.9'),
	array('loc' => canonical_url('policy-development.php'), 'lastmod' => '2026-12-05', 'changefreq' => 'monthly', 'priority' => '0.8'),
	array('loc' => canonical_url('product.php'), 'lastmod' => '2026-12-05', 'changefreq' => 'monthly', 'priority' => '0.8'),
	array('loc' => canonical_url('blog.php'), 'lastmod' => '2026-11-29', 'changefreq' => 'weekly', 'priority' => '0.8'),
	array('loc' => canonical_url('tech-hub-program.php'), 'lastmod' => '2026-11-29', 'changefreq' => 'monthly', 'priority' => '0.7'),
	array('loc' => canonical_url('contact.php'), 'lastmod' => '2026-12-05', 'changefreq' => 'yearly', 'priority' => '0.6'),
	array('loc' => canonical_url('downloads.php'), 'lastmod' => '2026-12-05', 'changefreq' => 'monthly', 'priority' => '0.5'),
);

foreach (load_posts() as $post) {
	$entries[] = array(
		'loc'        => post_canonical_url($post),
		'lastmod'    => $post['date'] ?? '2026-11-29',
		'changefreq' => 'monthly',
		'priority'   => '0.6',
	);
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($entries as $entry) {
	echo '  <url>' . "\n";
	echo '    <loc>' . xml_escape($entry['loc']) . '</loc>' . "\n";
	echo '    <lastmod>' . xml_escape($entry['lastmod']) . '</lastmod>' . "\n";
	echo '    <changefreq>' . xml_escape($entry['changefreq']) . '</changefreq>' . "\n";
	echo '    <priority>' . xml_escape($entry['priority']) . '</priority>' . "\n";
	echo '  </url>' . "\n";
}
echo '</urlset>' . "\n";
