</main>

<footer class="site-footer">
	<div class="container footer-grid">
		<div class="footer-brand">
			<img src="<?php echo e(image('logo')); ?>" alt="ACCS logo">
			<strong>Africa Centre for Corporate Studies</strong>
			<p><?php echo e(SITE_TAGLINE); ?></p>
			<div class="footer-accreditation">
				<strong>NITA-recognised training provider</strong>
				<span>Registration No. <?php echo e(NITA_REG_NO); ?></span>
				<a href="<?php echo e(site_url('about.php#accreditation')); ?>">View accreditation &amp; certificate</a>
			</div>
		</div>

		<div>
			<h3>Explore</h3>
			<a href="<?php echo e(site_url()); ?>">Home</a>
			<a href="<?php echo e(site_url('about.php')); ?>">About Us</a>
			<a href="<?php echo e(site_url('services.php')); ?>">Services</a>
			<a href="<?php echo e(site_url('product.php')); ?>">Courses</a>
			<a href="<?php echo e(site_url('blog.php')); ?>">Blog</a>
			<a href="<?php echo e(site_url('downloads.php')); ?>">Downloads</a>
			<a href="<?php echo e(site_url('tech-hub-program.php')); ?>">African Pool Pros</a>
			<a href="<?php echo e(site_url('contact.php')); ?>">Contact</a>
		</div>

		<div>
			<h3>What We Do</h3>
			<span>Corporate Training</span>
			<span>Tech Innovations</span>
			<a href="<?php echo e(site_url('services.php#smart-tech')); ?>">Smart Tech Solutions</a>
			<span>Seminars &amp; Conferences</span>
			<span>ISO Certification Support</span>
			<a href="<?php echo e(site_url('policy-development.php')); ?>">Policy Development</a>
		</div>

		<div>
			<h3>Get In Touch</h3>
			<address class="footer-contact-address">
				<svg class="contact-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
					<path d="M20 10c0 4.99-5.54 10.19-7.4 11.8a1 1 0 0 1-1.2 0C9.54 20.19 4 14.99 4 10a8 8 0 0 1 16 0" />
					<circle cx="12" cy="10" r="3" />
				</svg>
				<span>Red Commercial Complex<br>Duldul Phase 1, Mombasa Road<br>Nairobi, Kenya</span>
			</address>
			<a class="footer-contact-link" href="<?php echo e(SITE_PHONE_1_LINK); ?>">
				<svg class="contact-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
					<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z" />
				</svg>
				<?php echo e(SITE_PHONE_1); ?>
			</a>
			<a class="footer-contact-link" href="<?php echo e(SITE_PHONE_2_LINK); ?>">
				<svg class="contact-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
					<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z" />
				</svg>
				<?php echo e(SITE_PHONE_2); ?>
			</a>
			<a class="footer-contact-link" href="mailto:<?php echo e(SITE_EMAIL); ?>">
				<svg class="contact-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
					<rect width="20" height="16" x="2" y="4" rx="2" />
					<path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
				</svg>
				<?php echo e(SITE_EMAIL); ?>
			</a>
			<a class="footer-contact-link" href="mailto:<?php echo e(SITE_EMAIL_2); ?>">
				<svg class="contact-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
					<rect width="20" height="16" x="2" y="4" rx="2" />
					<path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
				</svg>
				<?php echo e(SITE_EMAIL_2); ?>
			</a>
		</div>
	</div>

	<div class="footer-bottom">
		<div class="container">
			<span>&copy; <?php echo date('Y'); ?> <?php echo e(SITE_NAME); ?>. All rights reserved.</span>
			<span>Training &nbsp;&bull;&nbsp; Consulting &nbsp;&bull;&nbsp; Innovation</span>
		</div>
	</div>

	<script src="<?php echo e(asset('site.js') . '?v=' . filemtime(__DIR__ . '/../assets/site.js')); ?>" defer></script>
</footer>
