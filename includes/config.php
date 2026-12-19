<?php
declare(strict_types=1);

/**
 * Central site configuration.
 *
 * To change a photo, replace the matching file in /uploads/site/ with the
 * same filename. No page code needs to be edited.
 *
 * SITE_URL is the current request URL (used for local preview links).
 * CANONICAL_URL is the public production URL (used for SEO, sitemap and feed).
 * Override CANONICAL_URL with the SITE_CANONICAL_URL environment variable if
 * the site is ever served from a different public domain.
 */

$host      = $_SERVER['HTTP_HOST'] ?? '127.0.0.1:8082';
$forwarded = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '';
$is_https  = $forwarded === 'https' || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

if (!defined('SITE_URL')) {
	define('SITE_URL', ($is_https ? 'https' : 'http') . '://' . $host);
}

$canonical_base = getenv('SITE_CANONICAL_URL') ?: 'https://accskenya.org';
define('CANONICAL_URL', rtrim($canonical_base, '/'));

define('SITE_NAME', 'Africa Centre for Corporate Studies');
define('SITE_TAGLINE', 'Promoting Excellence in Corporate Performance');
define('SITE_EMAIL', 'ujumbe@accskenya.org');
define('SITE_EMAIL_2', 'accs.co.ke@gmail.com');
define('SITE_PHONE_1', '+254 722 786 910');
define('SITE_PHONE_1_LINK', 'tel:+254722786910');
define('SITE_PHONE_2', '+254 20 266 3120');
define('SITE_PHONE_2_LINK', 'tel:+254202663120');
define('SITE_ADDRESS', 'Red Commercial Complex, Duldul Phase 1, Mombasa Road, Nairobi, Kenya');

/**
 * Institutional accreditation and technology partnership details.
 *
 * Update the NITA values here once the certificate and the exact public
 * wording have been confirmed. The certificate button only becomes a
 * download link when the certificate file exists at NITA_CERTIFICATE_PATH.
 */
define('NITA_NAME', 'National Industrial Training Authority');
define('NITA_ABBR', 'NITA');
define('NITA_REG_NO', 'NITA/TRN/924');
define('NITA_URL', 'https://www.nita.go.ke/');
define('NITA_STATEMENT', 'ACCS is a NITA-recognised training provider, accredited to offer industrial training services in Kenya.');
define('NITA_CERTIFICATE_PATH', 'downloads/AfricanCentreforCorporateStudies.PDF');

define('CRONE_NAME', 'Crone-Tech Limited');
define('CRONE_URL', 'https://www.crone-tech.co.ke/');

$images = array(
	'hero'        => 'hero.jpg',
	'about'       => 'about.jpg',
	'courses'     => 'courses.jpg',
	'seminar'     => 'seminar.jpg',
	'webinar'     => 'webinar.jpg',
	'conference'  => 'conference.jpg',
	'tech'        => 'tech.jpg',
	'nita'        => 'nita-logo.png',
	'logo'        => 'logo.png',
	'favicon'     => 'favicon.ico',
);

if (!function_exists('e')) {
	function e(string $value): string {
		return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
	}
}

if (!function_exists('asset')) {
	function asset(string $path): string {
		return SITE_URL . '/assets/' . ltrim($path, '/');
	}
}

if (!function_exists('image')) {
	function image(string $key): string {
		global $images;
		return SITE_URL . '/uploads/site/' . ($images[$key] ?? $key);
	}
}

if (!function_exists('canonical_image')) {
	function canonical_image(string $key): string {
		global $images;
		return CANONICAL_URL . '/uploads/site/' . ($images[$key] ?? $key);
	}
}

if (!function_exists('site_url')) {
	function site_url(string $path = ''): string {
		return SITE_URL . '/' . ltrim($path, '/');
	}
}

if (!function_exists('canonical_url')) {
	function canonical_url(string $path = ''): string {
		return CANONICAL_URL . '/' . ltrim($path, '/');
	}
}
