<section class="page-hero">
	<div class="container">
		<p class="kicker">Contact us</p>
		<h1>Let&apos;s Connect!</h1>
		<p>Have questions? Need customized training? We&rsquo;d love to hear from you!</p>
	</div>
</section>

<section class="section section--tinted">
	<div class="container contact-layout">
		<div>
			<div class="contact-card">
				<h3>Visit Us</h3>
				<div class="contact-details">
					<div class="contact-details__item">
						<span>Visit</span>
						Red Commercial Complex<br>Duldul Phase 1, Mombasa Road<br>Nairobi, Kenya
					</div>
					<div class="contact-details__item">
						<span>Call</span>
						<a href="<?php echo e(SITE_PHONE_1_LINK); ?>"><?php echo e(SITE_PHONE_1); ?></a><br>
						<a href="<?php echo e(SITE_PHONE_2_LINK); ?>"><?php echo e(SITE_PHONE_2); ?></a>
					</div>
					<div class="contact-details__item">
						<span>Email</span>
						<a href="mailto:<?php echo e(SITE_EMAIL); ?>"><?php echo e(SITE_EMAIL); ?></a><br>
						<a href="mailto:<?php echo e(SITE_EMAIL_2); ?>"><?php echo e(SITE_EMAIL_2); ?></a>
					</div>
					<div class="contact-details__item">
						<span>Hours</span>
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
							<option value="" disabled selected>Select a service...</option>
							<option>Corporate Training</option>
							<option>Tech Innovations</option>
							<option>Smart Tech Solutions</option>
							<option>Seminars &amp; Conferences</option>
							<option>ISO Certification Support</option>
						</select>
					</div>
					<div class="form-field form-field--full">
						<label for="message">Your message</label>
						<textarea id="message" name="message" placeholder="Tell us how we can help..." required></textarea>
					</div>
					<div class="form-field form-field--full">
						<button class="btn btn--gold" type="submit" style="border-radius:6px;">Send Message</button>
					</div>
				</div>
			</form>
		</div>
	</div>
</section>
