<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/rss+xml; charset=UTF-8');

function rss_escape(string $value): string {
	return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

$posts = load_posts();
$newest = $posts[0]['date'] ?? null;
$timestamp = $newest ? strtotime((string) $newest) : false;
$last_build = $timestamp ? date(DATE_RSS, $timestamp) : date(DATE_RSS);

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<rss version="2.0">
<channel>
<title><?php echo rss_escape(SITE_NAME . ' Blog'); ?></title>
<link><?php echo rss_escape(canonical_url('blog.php')); ?></link>
<description><?php echo rss_escape('Insights, trends and expert opinions from Africa Centre for Corporate Studies.'); ?></description>
<language>en-ke</language>
<lastBuildDate><?php echo rss_escape($last_build); ?></lastBuildDate>
<managingEditor><?php echo rss_escape(SITE_EMAIL . ' (' . SITE_NAME . ')'); ?></managingEditor>
<webMaster><?php echo rss_escape(SITE_EMAIL . ' (' . SITE_NAME . ')'); ?></webMaster>
<ttl>1440</ttl>
<?php foreach ($posts as $post) :
	$post_timestamp = strtotime((string) ($post['date'] ?? ''));
	$pub_date = $post_timestamp ? date(DATE_RSS, $post_timestamp) : date(DATE_RSS);
	$url = post_canonical_url($post);
?>
<item>
<title><?php echo rss_escape($post['title'] ?? 'Untitled'); ?></title>
<link><?php echo rss_escape($url); ?></link>
<guid isPermaLink="true"><?php echo rss_escape($url); ?></guid>
<pubDate><?php echo rss_escape($pub_date); ?></pubDate>
<description><?php echo rss_escape($post['excerpt'] ?? ''); ?></description>
<category><?php echo rss_escape($post['category'] ?? 'Insights'); ?></category>
</item>
<?php endforeach; ?>
</channel>
</rss>
