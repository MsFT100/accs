<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

/**
 * Contact form handler.
 *
 * Delivers using PHP mail(), which works on Namecheap shared hosting without
 * storing SMTP credentials in the project. Recipients are configured in
 * includes/config.php (SITE_EMAIL and SITE_EMAIL_2).
 */

function redirect_with(string $query): void {
	header('Location: ' . site_url('contact.php?' . $query), true, 303);
	exit;
}

function clean_header(string $value): string {
	return str_replace(["\r", "\n", "\0", '<', '>'], '', $value);
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
	redirect_with('error=1');
}

// Honeypot: bots see success, humans never fill this field.
if (!empty($_POST['website'])) {
	redirect_with('sent=1');
}

$name    = trim((string) ($_POST['full_name'] ?? ''));
$email   = trim((string) ($_POST['email'] ?? ''));
$phone   = trim((string) ($_POST['phone'] ?? ''));
$service = trim((string) ($_POST['service'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

$services = [
	'Corporate Training',
	'Tech Innovations',
	'Smart Tech Solutions',
	'Seminars & Conferences',
	'ISO Certification Support',
];

$valid = $name !== ''
	&& strlen($name) <= 100
	&& filter_var($email, FILTER_VALIDATE_EMAIL) !== false
	&& strlen($email) <= 150
	&& strlen($phone) <= 40
	&& in_array($service, $services, true)
	&& $message !== ''
	&& strlen($message) <= 5000;

if (!$valid) {
	redirect_with('error=1');
}

$host = preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? 'accskenya.org'));
$host = preg_replace('/[^a-z0-9.-]/i', '', $host ?: 'accskenya.org');
if (!$host) {
	$host = 'accskenya.org';
}

$from       = 'no-reply@' . $host;
$subject    = 'New website enquiry from ' . clean_header($name) . ' - ACCS';
$safe_name  = clean_header($name);
$safe_email = clean_header($email);

$body  = "New enquiry submitted through the ACCS website.\r\n\r\n";
$body .= "Name: {$safe_name}\r\n";
$body .= "Email: {$safe_email}\r\n";
$body .= 'Phone: ' . ($phone !== '' ? clean_header($phone) : 'Not provided') . "\r\n";
$body .= "Service: {$service}\r\n\r\n";
$body .= "Message:\r\n{$message}\r\n";

$headers  = 'From: Africa Centre for Corporate Studies <' . $from . ">\r\n";
$headers .= 'Reply-To: <' . $safe_email . ">\r\n";
$headers .= 'Cc: ' . SITE_EMAIL_2 . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$sent = mail(SITE_EMAIL, $subject, $body, $headers, '-f' . $from);

redirect_with($sent ? 'sent=1' : 'error=1');
