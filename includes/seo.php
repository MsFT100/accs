<?php
/**
 * SEO head output. Page data is supplied by render_page().
 *
 * Supported optional page data:
 *   page_title, page_description, page_keywords, page_image, page_image_alt,
 *   canonical_path, page_og_type, page_published, page_modified,
 *   page_headline, page_section, page_author, page_robots, page_breadcrumbs
 */

if (!function_exists('seo_date')) {
	function seo_date($value): ?string {
		if (!$value) {
			return null;
		}
		$timestamp = strtotime((string) $value);
		return $timestamp ? date(DATE_ATOM, $timestamp) : null;
	}
}

$title       = $page_title ?? SITE_NAME . ' | ' . SITE_TAGLINE;
$description = $page_description ?? 'ACCS is a NITA-recognised corporate training and consulting provider in Kenya, delivering courses, policy development, smart tech, seminars and ISO support.';
$share_image = $page_image ?? image('hero');
$share_alt   = $page_image_alt ?? SITE_NAME;

// Use the public canonical image URL for social/schema metadata so crawlers
// see the production URL even during local preview.
$share_image_canonical = $share_image;
$uploads_prefix = SITE_URL . '/uploads/site/';
if (strpos($share_image, $uploads_prefix) === 0) {
	$share_image_canonical = CANONICAL_URL . '/uploads/site/' . substr($share_image, strlen($uploads_prefix));
}
$canonical   = canonical_url($canonical_path ?? '');
$og_type     = $page_og_type ?? 'website';
$robots      = $page_robots ?? 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1';
$published   = seo_date($page_published ?? null);
$modified    = seo_date($page_modified ?? ($page_published ?? null));
$headline    = $page_headline ?? $title;
$section     = $page_section ?? null;
$author      = $page_author ?? SITE_NAME;

$image_path = __DIR__ . '/../' . ltrim((string) parse_url($share_image, PHP_URL_PATH), '/');
$image_info = is_file($image_path) ? @getimagesize($image_path) : false;
$image_width  = is_array($image_info) ? ($image_info[0] ?? null) : null;
$image_height = is_array($image_info) ? ($image_info[1] ?? null) : null;

$nav_labels = array(
	'about'    => 'About Us',
	'services' => 'Services',
	'courses'  => 'Courses',
	'downloads' => 'Downloads',
	'blog'     => 'Blog',
	'tech'     => 'Tech-HUB Program',
	'contact'  => 'Contact Us',
);

$breadcrumbs = $page_breadcrumbs ?? null;
if ($breadcrumbs === null) {
	$breadcrumbs = array(array('name' => 'Home', 'url' => canonical_url()));
	$nav_key = $active_nav ?? '';
	if ($nav_key !== '' && $nav_key !== 'home') {
		$breadcrumbs[] = array(
			'name' => $nav_labels[$nav_key] ?? SITE_NAME,
			'url'  => $canonical,
		);
	}
}
$has_breadcrumbs = count($breadcrumbs) > 1;

$organization = array(
	'@type'       => 'Organization',
	'@id'         => canonical_url() . '#organization',
	'name'        => SITE_NAME,
	'description' => SITE_TAGLINE,
	'url'         => canonical_url(),
	'email'       => SITE_EMAIL,
	'telephone'   => '+254722786910',
	'identifier'  => array(
		array(
			'@type'      => 'PropertyValue',
			'propertyID' => 'NITA registration number',
			'value'      => NITA_REG_NO,
		),
	),
	'hasCredential' => array(
		'@type'              => 'EducationalOccupationalCredential',
		'name'               => 'NITA-recognised training provider',
		'credentialCategory' => 'Accreditation',
		'identifier'         => NITA_REG_NO,
		'recognizedBy'       => array(
			'@type' => 'Organization',
			'name'  => NITA_NAME,
			'url'   => NITA_URL,
		),
	),
	'logo'        => array('@id' => canonical_url() . '#logo'),
	'address'     => array(
		'@type'           => 'PostalAddress',
		'streetAddress'   => 'Red Commercial Complex, Duldul Phase 1, Mombasa Road',
		'addressLocality' => 'Nairobi',
		'addressCountry'  => 'KE',
	),
	'contactPoint' => array(
		array(
			'@type'          => 'ContactPoint',
			'telephone'      => '+254722786910',
			'email'          => SITE_EMAIL,
			'contactType'    => 'customer service',
			'areaServed'     => 'Kenya',
			'availableLanguage' => 'English',
		),
	),
);

$logo = array(
	'@type'  => 'ImageObject',
	'@id'    => canonical_url() . '#logo',
	'url'    => canonical_url('uploads/site/logo.png'),
	'caption' => SITE_NAME,
);

$website = array(
	'@type'       => 'WebSite',
	'@id'         => canonical_url() . '#website',
	'url'         => canonical_url(),
	'name'        => SITE_NAME,
	'description' => SITE_TAGLINE,
	'publisher'   => array('@id' => canonical_url() . '#organization'),
	'inLanguage'  => 'en-KE',
);

$primary_image = array(
	'@type'   => 'ImageObject',
	'@id'     => $canonical . '#primaryimage',
	'url'     => $share_image_canonical,
	'caption' => $share_alt,
);
if ($image_width && $image_height) {
	$primary_image['width']  = (int) $image_width;
	$primary_image['height'] = (int) $image_height;
}

$webpage = array(
	'@type'             => 'WebPage',
	'@id'               => $canonical . '#webpage',
	'url'               => $canonical,
	'name'              => $title,
	'description'       => $description,
	'isPartOf'          => array('@id' => canonical_url() . '#website'),
	'about'             => array('@id' => canonical_url() . '#organization'),
	'primaryImageOfPage'=> array('@id' => $canonical . '#primaryimage'),
	'inLanguage'        => 'en-KE',
);
if ($published) {
	$webpage['datePublished'] = $published;
	$webpage['dateModified']  = $modified ?: $published;
}
if ($has_breadcrumbs) {
	$webpage['breadcrumb'] = array('@id' => $canonical . '#breadcrumb');
}

$graph = array($organization, $logo, $website, $primary_image, $webpage);

if (!empty($page_service) && is_array($page_service)) {
	$graph[] = array_merge(
		array(
			'@type'      => 'Service',
			'@id'        => $canonical . '#service',
			'provider'   => array('@id' => canonical_url() . '#organization'),
			'areaServed' => 'Kenya',
			'url'        => $canonical,
		),
		$page_service
	);
}

if ($og_type === 'article' && $published) {
	$graph[] = array(
		'@type'            => 'BlogPosting',
		'@id'              => $canonical . '#article',
		'headline'         => $headline,
		'description'      => $description,
		'image'            => array('@id' => $canonical . '#primaryimage'),
		'datePublished'    => $published,
		'dateModified'     => $modified ?: $published,
		'author'           => array(
			'@type' => 'Organization',
			'name'  => $author,
			'url'   => canonical_url(),
		),
		'publisher'        => array('@id' => canonical_url() . '#organization'),
		'mainEntityOfPage' => array('@id' => $canonical . '#webpage'),
		'inLanguage'       => 'en-KE',
		'articleSection'   => $section ?: 'Insights',
		'keywords'         => $section ?: 'Corporate training, Kenya',
	);
}

if ($has_breadcrumbs) {
	$items = array();
	foreach ($breadcrumbs as $index => $crumb) {
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $index + 1,
			'name'     => $crumb['name'],
			'item'     => $crumb['url'],
		);
	}
	$graph[] = array(
		'@type'           => 'BreadcrumbList',
		'@id'             => $canonical . '#breadcrumb',
		'itemListElement' => $items,
	);
}

$schema = array('@context' => 'https://schema.org', '@graph' => $graph);
$json_flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo e($title); ?></title>
<meta name="description" content="<?php echo e($description); ?>">
<?php if (!empty($page_keywords)) : ?>
<meta name="keywords" content="<?php echo e($page_keywords); ?>">
<?php endif; ?>
<meta name="robots" content="<?php echo e($robots); ?>">
<meta name="author" content="<?php echo e($author); ?>">
<meta name="theme-color" content="#123b32">
<link rel="canonical" href="<?php echo e($canonical); ?>">
<link rel="alternate" hreflang="en" href="<?php echo e($canonical); ?>">
<link rel="alternate" hreflang="x-default" href="<?php echo e($canonical); ?>">
<link rel="alternate" type="application/rss+xml" title="ACCS Blog" href="<?php echo e(canonical_url('feed.php')); ?>">

<meta property="og:locale" content="en_KE">
<meta property="og:type" content="<?php echo e($og_type); ?>">
<meta property="og:site_name" content="<?php echo e(SITE_NAME); ?>">
<meta property="og:title" content="<?php echo e($title); ?>">
<meta property="og:description" content="<?php echo e($description); ?>">
<meta property="og:url" content="<?php echo e($canonical); ?>">
<meta property="og:image" content="<?php echo e($share_image_canonical); ?>">
<meta property="og:image:alt" content="<?php echo e($share_alt); ?>">
<?php if ($image_width && $image_height) : ?>
<meta property="og:image:width" content="<?php echo (int) $image_width; ?>">
<meta property="og:image:height" content="<?php echo (int) $image_height; ?>">
<?php endif; ?>

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo e($title); ?>">
<meta name="twitter:description" content="<?php echo e($description); ?>">
<meta name="twitter:image" content="<?php echo e($share_image_canonical); ?>">
<meta name="twitter:image:alt" content="<?php echo e($share_alt); ?>">

<?php if ($og_type === 'article' && $published) : ?>
<meta property="article:published_time" content="<?php echo e($published); ?>">
<meta property="article:modified_time" content="<?php echo e($modified ?: $published); ?>">
<meta property="article:author" content="<?php echo e($author); ?>">
<meta property="article:section" content="<?php echo e($section ?: 'Insights'); ?>">
<meta property="article:tag" content="<?php echo e($section ?: 'Corporate training'); ?>">
<?php endif; ?>

<link rel="icon" href="<?php echo e(image('favicon')); ?>" sizes="any">
<link rel="stylesheet" href="<?php echo e(asset('site.css') . '?v=' . filemtime(__DIR__ . '/../assets/site.css')); ?>">
<script type="application/ld+json">
<?php echo json_encode($schema, $json_flags); ?>
</script>
