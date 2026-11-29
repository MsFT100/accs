<?php
$active = $active_nav ?? '';
$nav = [
	'home'     => ['Home', site_url()],
	'about'    => ['About Us', site_url('about.php')],
	'services' => ['Services', site_url('services.php')],
	'courses'  => ['Courses', site_url('product.php')],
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
			<a href="<?php echo e(SITE_PHONE_1_LINK); ?>"><?php echo e(SITE_PHONE_1); ?></a>
			<a href="mailto:<?php echo e(SITE_EMAIL); ?>"><?php echo e(SITE_EMAIL); ?></a>
			<span>Mon &ndash; Fri, 8:00 AM &ndash; 4:30 PM</span>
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
				<a class="btn btn--gold btn--sharp" href="<?php echo e(site_url('contact.php')); ?>">Get Started</a>
			</nav>
		</div>
	</div>
</header>

<main id="main">
