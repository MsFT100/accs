<?php
$active = $active_nav ?? '';
$nav = [
	'home'     => ['Home', site_url()],
	'about'    => ['About Us', site_url('about.php')],
	'services' => ['Services', site_url('services.php')],
	'courses'  => ['Courses', site_url('product.php')],
	'downloads' => ['Downloads', site_url('downloads.php')],
	'blog'     => ['Blog', site_url('blog.php')],
	'tech'     => ['Tech-HUB Program', site_url('tech-hub-program.php')],
	'contact'  => ['Contact Us', site_url('contact.php')],
];
?>
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>

<header class="site-header">
	<div class="utility-bar">
		<div class="container utility-bar__inner">
			<a href="<?php echo e(SITE_PHONE_1_LINK); ?>">
				<svg class="contact-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
					<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z" />
				</svg>
				<?php echo e(SITE_PHONE_1); ?>
			</a>
			<a href="mailto:<?php echo e(SITE_EMAIL); ?>">
				<svg class="contact-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
					<rect width="20" height="16" x="2" y="4" rx="2" />
					<path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
				</svg>
				<?php echo e(SITE_EMAIL); ?>
			</a>
			<span>
				<svg class="contact-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
					<circle cx="12" cy="12" r="10" />
					<polyline points="12 6 12 12 16 14" />
				</svg>
				Mon &ndash; Fri, 8:00 AM &ndash; 4:30 PM
			</span>
		</div>
	</div>

	<div class="nav-bar">
		<div class="container nav-bar__inner">
			<a class="brand" href="<?php echo e(site_url()); ?>" aria-label="<?php echo e(SITE_NAME); ?> home">
				<img src="<?php echo e(image('logo')); ?>" alt="ACCS logo">
				<span>Africa Centre for Corporate Studies</span>
			</a>

			<button class="nav-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false">
				<span></span><span></span><span></span>
			</button>

			<nav class="main-nav" aria-label="Main navigation">
				<?php foreach ($nav as $key => [$label, $url]) : ?>
					<a class="<?php echo $active === $key ? 'is-active' : ''; ?>" href="<?php echo e($url); ?>"><?php echo e($label); ?></a>
				<?php endforeach; ?>
			</nav>
		</div>
	</div>
</header>

<main id="main">
