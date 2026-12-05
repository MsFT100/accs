</main>

<footer class="site-footer">
	<div class="container footer-grid">
		<div class="footer-brand">
			<img src="<?php echo e(image('logo')); ?>" alt="ACCS logo">
			<strong>Africa Centre for Corporate Studies</strong>
			<p><?php echo e(SITE_TAGLINE); ?></p>
		</div>

		<div>
			<h3>Explore</h3>
			<a href="<?php echo e(site_url()); ?>">Home</a>
			<a href="<?php echo e(site_url('about.php')); ?>">About Us</a>
			<a href="<?php echo e(site_url('services.php')); ?>">Services</a>
			<a href="<?php echo e(site_url('product.php')); ?>">Courses</a>
			<a href="<?php echo e(site_url('blog.php')); ?>">Blog</a>
			<a href="<?php echo e(site_url('tech-hub-program.php')); ?>">African Pool Pros</a>
			<a href="<?php echo e(site_url('contact.php')); ?>">Contact</a>
		</div>

		<div>
			<h3>What We Do</h3>
			<span>Corporate Training</span>
			<span>Tech Innovations</span>
			<span>Smart Tech Solutions</span>
			<span>Seminars &amp; Conferences</span>
			<span>ISO Certification Support</span>
		</div>

		<div>
			<h3>Get In Touch</h3>
			<address>
				Red Commercial Complex<br>
				Duldul Phase 1, Mombasa Road<br>
				Nairobi, Kenya
			</address>
			<a href="<?php echo e(SITE_PHONE_1_LINK); ?>"><?php echo e(SITE_PHONE_1); ?></a>
			<a href="<?php echo e(SITE_PHONE_2_LINK); ?>"><?php echo e(SITE_PHONE_2); ?></a>
			<a href="mailto:<?php echo e(SITE_EMAIL); ?>"><?php echo e(SITE_EMAIL); ?></a>
			<a href="mailto:<?php echo e(SITE_EMAIL_2); ?>"><?php echo e(SITE_EMAIL_2); ?></a>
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
