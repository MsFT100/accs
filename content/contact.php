<?php
$service_options = [
	'Corporate Training',
	'Policy Development Services',
	'Tech Innovations',
	'Smart Tech Solutions',
	'Seminars & Conferences',
	'ISO Certification Support',
];

$selected_service = is_string($_GET['service'] ?? null) ? $_GET['service'] : '';
if (!in_array($selected_service, $service_options, true)) {
	$selected_service = '';
}

$solution_raw = is_string($_GET['solution'] ?? null) ? $_GET['solution'] : '';
$solution = preg_replace('/[^A-Za-z0-9 &-]/', '', $solution_raw);
$solution = trim(substr((string) $solution, 0, 80));
$message_prefill = $solution !== '' ? 'I would like to learn more about ' . $solution . '.' : '';

$intent = is_string($_GET['intent'] ?? null) ? $_GET['intent'] : '';
if ($intent === 'proposal' && $selected_service !== '') {
	$message_prefill = 'I would like to request a proposal for ' . $selected_service . '.';
}
?>

<section class="page-hero">
	<div class="container">
		<p class="kicker">Contact us</p>
		<h1>Let&apos;s Connect!</h1>
		<p>Have questions? Need customized training? We&rsquo;d love to hear from you!</p>
		<p>Whether you need customized training, consulting support or certification guidance, our team is ready to help.</p>
	</div>
</section>

<section class="section section--tinted">
	<div class="container contact-layout">
		<div>
			<div class="contact-card">
				<h3>Head Office</h3>
				<div class="contact-details">
					<div class="contact-details__item">
						<span>
							<svg class="contact-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
								<path d="M20 10c0 4.99-5.54 10.19-7.4 11.8a1 1 0 0 1-1.2 0C9.54 20.19 4 14.99 4 10a8 8 0 0 1 16 0" />
								<circle cx="12" cy="10" r="3" />
							</svg>
							Address
						</span>
						Red Commercial Complex<br>Duldul Phase 1, Mombasa Road<br>Nairobi, Kenya
					</div>
					<div class="contact-details__item">
						<span>
							<svg class="contact-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
								<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z" />
							</svg>
							Call
						</span>
						<a href="<?php echo e(SITE_PHONE_1_LINK); ?>"><?php echo e(SITE_PHONE_1); ?></a><br>
						<a href="<?php echo e(SITE_PHONE_2_LINK); ?>"><?php echo e(SITE_PHONE_2); ?></a>
					</div>
					<div class="contact-details__item">
						<span>
							<svg class="contact-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
								<rect width="20" height="16" x="2" y="4" rx="2" />
								<path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
							</svg>
							Email
						</span>
						<a href="mailto:<?php echo e(SITE_EMAIL); ?>"><?php echo e(SITE_EMAIL); ?></a><br>
						<a href="mailto:<?php echo e(SITE_EMAIL_2); ?>"><?php echo e(SITE_EMAIL_2); ?></a>
					</div>
					<div class="contact-details__item">
						<span>
							<svg class="contact-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
								<circle cx="12" cy="12" r="10" />
								<polyline points="12 6 12 12 16 14" />
							</svg>
							Hours
						</span>
						Monday &ndash; Friday, 8:00 AM &ndash; 4:30 PM
					</div>
				</div>

				<div class="map-card">
					<iframe
						title="ACCS location on Google Maps"
						src="https://www.google.com/maps?q=<?php echo rawurlencode(SITE_ADDRESS); ?>&output=embed"
						loading="lazy"
						referrerpolicy="no-referrer-when-downgrade"></iframe>
				</div>
			</div>
		</div>

		<div class="contact-form">
			<h3>Send Us a Message</h3>

			<?php if (isset($_GET['sent'])) : ?>
				<p class="form-status form-status--ok">Thank you. Your message has been sent.</p>
			<?php endif; ?>

			<?php if (isset($_GET['error'])) : ?>
				<p class="form-status form-status--error">Please check the highlighted fields and try again.</p>
			<?php endif; ?>

			<form action="<?php echo e(site_url('contact-send.php')); ?>" method="post">
				<div class="honeypot" aria-hidden="true">
					<label for="website">Leave this field empty</label>
					<input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
				</div>

				<div class="form-grid">
					<div class="form-field">
						<label for="full_name">Your name</label>
						<input id="full_name" name="full_name" type="text" placeholder="Your full name" required>
					</div>
					<div class="form-field">
						<label for="email">Email address</label>
						<input id="email" name="email" type="email" placeholder="you@company.com" required>
					</div>
					<div class="form-field">
						<label for="phone">Phone number</label>
						<input id="phone" name="phone" type="tel" placeholder="+254 7XX XXX XXX">
					</div>
					<div class="form-field">
						<label for="service">Our services</label>
						<select id="service" name="service" required>
							<option value="" disabled <?php echo $selected_service === '' ? 'selected' : ''; ?>>Select a service...</option>
							<?php foreach ($service_options as $service_option) : ?>
								<option value="<?php echo e($service_option); ?>"<?php echo $selected_service === $service_option ? ' selected' : ''; ?>><?php echo e($service_option); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="form-field form-field--full">
						<label for="message">Your message</label>
						<textarea id="message" name="message" placeholder="Tell us how we can help..." required><?php echo e($message_prefill); ?></textarea>
					</div>
					<div class="form-field form-field--full">
						<button class="btn btn--gold" type="submit" style="border-radius:6px;">Send Message</button>
					</div>
				</div>
			</form>
		</div>
	</div>
</section>
