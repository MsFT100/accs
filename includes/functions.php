<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * Render a full page: header, content partial, footer.
 */
function render_page(string $partial, array $data = []): void {
	extract($data, EXTR_SKIP);
	include __DIR__ . '/seo.php';
	include __DIR__ . '/header.php';
	include __DIR__ . '/../content/' . $partial . '.php';
	include __DIR__ . '/footer.php';
}

/**
 * NITA certificate helpers.
 *
 * The certificate is optional: until the file at NITA_CERTIFICATE_PATH
 * exists the site shows a request link instead of a download that would 404.
 */
function nita_certificate_path(): string {
	return __DIR__ . '/../' . NITA_CERTIFICATE_PATH;
}

function nita_certificate_available(): bool {
	return is_file(nita_certificate_path());
}

function nita_certificate_url(): string {
	$url = site_url(NITA_CERTIFICATE_PATH);
	$path = nita_certificate_path();

	return is_file($path) ? $url . '?v=' . filemtime($path) : $url;
}

function nita_certificate_extension(): string {
	return strtolower((string) pathinfo(NITA_CERTIFICATE_PATH, PATHINFO_EXTENSION));
}

function nita_certificate_is_image(): bool {
	return in_array(nita_certificate_extension(), ['jpg', 'jpeg', 'png', 'webp'], true);
}

function nita_certificate_is_pdf(): bool {
	return nita_certificate_extension() === 'pdf';
}

/**
 * Flat-file blog helpers.
 */
function posts_directory(): string {
	return __DIR__ . '/../content/posts';
}

function load_posts(): array {
	$dir  = posts_directory();
	$posts = [];

	foreach (glob($dir . '/*.md') ?: [] as $file) {
		$raw    = file_get_contents($file);
		$parts  = preg_split('/\r?\n---\r?\n/', $raw, 2);
		$meta   = [];

		foreach (explode("\n", trim($parts[0])) as $line) {
			if (strpos($line, ':') === false) {
				continue;
			}
			[$key, $value] = explode(':', $line, 2);
			$meta[trim($key)] = trim($value);
		}

		$meta['slug'] = pathinfo($file, PATHINFO_FILENAME);
		$meta['body'] = $parts[1] ?? '';
		$posts[] = $meta;
	}

	usort($posts, static function ($a, $b) {
		return strcmp($b['date'] ?? '', $a['date'] ?? '');
	});

	return $posts;
}

function load_post(string $slug): ?array {
	$slug = preg_replace('/[^a-z0-9-]/', '', strtolower($slug));
	$file = posts_directory() . '/' . $slug . '.md';

	if (!is_file($file)) {
		return null;
	}

	foreach (load_posts() as $post) {
		if ($post['slug'] === $slug) {
			return $post;
		}
	}

	return null;
}

function post_url(array $post): string {
	return site_url('blog-post.php?slug=' . rawurlencode($post['slug']));
}

function post_canonical_url(array $post): string {
	return canonical_url('blog-post.php?slug=' . rawurlencode($post['slug']));
}

/**
 * Tiny Markdown subset: headings, lists, links and bold.
 */
function markdown(string $text): string {
	$lines   = explode("\n", trim($text));
	$html    = [];
	$list    = false;

	foreach ($lines as $line) {
		$line = rtrim($line);

		if (preg_match('/^-\s+(.*)$/', $line, $m)) {
			if (!$list) {
				$html[] = '<ul>';
				$list   = true;
			}
			$html[] = '<li>' . inline_markdown($m[1]) . '</li>';
			continue;
		}

		if ($list) {
			$html[] = '</ul>';
			$list   = false;
		}

		if ($line === '') {
			continue;
		}

		if (preg_match('/^###\s+(.*)$/', $line, $m)) {
			$html[] = '<h3>' . inline_markdown($m[1]) . '</h3>';
		} elseif (preg_match('/^##\s+(.*)$/', $line, $m)) {
			$html[] = '<h2>' . inline_markdown($m[1]) . '</h2>';
		} else {
			$html[] = '<p>' . inline_markdown($line) . '</p>';
		}
	}

	if ($list) {
		$html[] = '</ul>';
	}

	return implode("\n", $html);
}

function inline_markdown(string $text): string {
	$text = e($text);
	$text = preg_replace('/\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/', '<a href="$2" target="_blank" rel="noopener">$1</a>', $text);
	$text = preg_replace('/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $text);
	return $text;
}
