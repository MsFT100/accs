<?php
$carousel_images = glob(__DIR__ . '/../uploads/corousel/*') ?: [];
$carousel_images = array_values(array_filter($carousel_images, static function ($path) {
	return is_file($path) && preg_match('/\.(?:jpe?g|png|webp)$/i', $path);
}));
usort($carousel_images, static function ($a, $b) {
	return strnatcasecmp(basename($a), basename($b));
});
?>

<section class="hero" data-carousel role="region" aria-roledescription="carousel" aria-labelledby="hero-title">
	<div class="hero__image">
		<?php if ($carousel_images) : ?>
			<?php foreach ($carousel_images as $index => $carousel_image) : ?>
				<div class="hero__slide<?php echo $index === 0 ? ' is-active' : ''; ?>" role="group" aria-roledescription="slide" aria-hidden="<?php echo $index === 0 ? 'false' : 'true'; ?>" aria-label="<?php echo e('Slide ' . ($index + 1) . ' of ' . count($carousel_images)); ?>">
					<img src="<?php echo e(site_url('uploads/corousel/' . rawurlencode(basename($carousel_image)))); ?>" alt="" loading="<?php echo $index === 0 ? 'eager' : 'lazy'; ?>">
				</div>
			<?php endforeach; ?>
		<?php else : ?>
			<div class="hero__slide is-active" aria-hidden="false">
				<img src="<?php echo e(image('hero')); ?>" alt="">
			</div>
		<?php endif; ?>
	</div>
	<div class="hero__overlay"></div>
	<div class="container hero__content">
		<p class="eyebrow">Training &amp; Consulting in Africa</p>
		<h1 id="hero-title">Welcome to Africa Centre for Corporate Studies</h1>
		<p class="hero__lead">
			<strong>Promoting Excellence in Corporate Performance</strong><br>
			At Africa Centre for Corporate Studies (ACCS), we are committed to equipping professionals and organizations with the knowledge, skills, and innovations they need to thrive in today&rsquo;s dynamic business environment.
		</p>
		<div class="hero__actions">
			<a class="btn btn--gold" href="#courses">Explore Courses</a>
			<a class="btn btn--outline" href="#contact">Contact Us</a>
		</div>
		<?php if (count($carousel_images) > 1) : ?>
			<div class="hero__carousel-controls">
				<div class="hero__carousel-indicators" role="group" aria-label="Choose a hero slide">
					<?php foreach ($carousel_images as $index => $carousel_image) : ?>
						<button class="hero__carousel-indicator<?php echo $index === 0 ? ' is-active' : ''; ?>" type="button" data-carousel-slide="<?php echo $index; ?>" aria-label="<?php echo e('Show slide ' . ($index + 1)); ?>" aria-current="<?php echo $index === 0 ? 'true' : 'false'; ?>"></button>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="trust" aria-label="Key facts">
	<div class="container trust__grid">
		<div><strong>2012</strong><span>Established in Kenya</span></div>
		<div><strong>100+</strong><span>Corporate clients served</span></div>
		<div><strong>4</strong><span>Core service areas</span></div>
		<div><strong>Kenya</strong><span>Serving organizations across Africa</span></div>
	</div>
</section>

<?php
$nita_variant = 'bar';
include __DIR__ . '/partials/nita.php';
?>

<section class="section" id="about">
	<div class="container about-grid">
		<div>
			<p class="kicker">Who we are</p>
			<h2>Who We Are</h2>
			<p class="lead">Africa Centre for Corporate Studies is a premier Corporate Training and Consulting Organization established in 2012 in Kenya. We specialize in providing short courses, capacity-building programs, and strategic consulting services to organizations across diverse industries.</p>
			<div class="mission-grid">
				<div><h3>Our Vision</h3><p>To be the leading institution in promoting excellent professional practices for economic independence and social transformation in Africa.</p></div>
				<div><h3>Our Mission</h3><p>To provide world-class corporate training services and solutions that drive sustainable growth and excellence.</p></div>
			</div>
		</div>
		<div class="about-image">
			<img src="<?php echo e(image('about')); ?>" alt="Participants in an ACCS capacity-building workshop" loading="lazy">
			<div class="about-badge"><strong>100+</strong><span>Trusted corporate clients</span></div>
		</div>
	</div>
</section>

<section class="section section--dark" id="consulting">
	<div class="container consult-grid">
		<div>
			<p class="kicker">Consultancy services</p>
			<h2>Policy Development Services</h2>
			<p class="lead">Developing policies. Strengthening governance. Improving organisational performance.</p>
			<p>We help organisations develop, review and update policies that provide clear direction, promote accountability and enhance operational effectiveness.</p>
			<div class="section-actions">
				<a class="btn btn--gold" href="<?php echo e(site_url('policy-development.php')); ?>">Explore Policy Development</a>
				<a class="btn btn--outline" href="<?php echo e(site_url('contact.php?service=' . rawurlencode('Policy Development Services') . '&intent=proposal')); ?>">Request a Proposal</a>
			</div>
		</div>
		<nav class="consult-panel" aria-label="Policy development capabilities">
			<a href="<?php echo e(site_url('policy-development.php#policy-development')); ?>"><span>01</span><strong>Policy Development</strong></a>
			<a href="<?php echo e(site_url('policy-development.php#policy-review')); ?>"><span>02</span><strong>Policy Review &amp; Updating</strong></a>
			<a href="<?php echo e(site_url('policy-development.php#policy-frameworks')); ?>"><span>03</span><strong>Policy Frameworks &amp; Procedures</strong></a>
			<a href="<?php echo e(site_url('policy-development.php#policy-implementation')); ?>"><span>04</span><strong>Policy Implementation Support</strong></a>
		</nav>
	</div>
</section>

<section class="section section--tinted" id="services">
	<div class="container">
		<div class="section-intro">
			<div>
				<p class="kicker">Our services</p>
				<h2>Solutions That Elevate Performance</h2>
			</div>
			<p class="lead">Our core services include corporate training, tech innovations, seminars and conferences, quality management and ISO certification support. Explore our courses, programs, and events designed to elevate your career and business performance.</p>
		</div>
		<div class="card-grid">
			<article class="card">
				<span class="card__number">01</span>
				<h3>Corporate Training</h3>
				<p>Empowering teams with cutting-edge leadership, strategy, customer service and technical skills.</p>
				<a href="<?php echo e(site_url('services.php#corporate-training')); ?>">Explore training</a>
			</article>
			<article class="card">
				<span class="card__number">02</span>
				<h3>Tech Innovations</h3>
				<p>Driving digital transformation through our Tech-HUB Innovation Program and smart technology partnerships.</p>
				<a href="<?php echo e(site_url('services.php#tech-innovations')); ?>">Explore innovation</a>
			</article>
			<article class="card">
				<span class="card__number">03</span>
				<h3>Seminars &amp; Conferences</h3>
				<p>Enhancing knowledge sharing through high-impact seminars, workshops, webinars and leadership forums.</p>
				<a href="<?php echo e(site_url('services.php#seminars')); ?>">Explore events</a>
			</article>
			<article class="card">
				<span class="card__number">04</span>
				<h3>ISO Certification Support</h3>
				<p>Achieving global quality standards through practical ISO training and consultancy.</p>
				<a href="<?php echo e(site_url('services.php#iso')); ?>">Explore certification</a>
			</article>
		</div>
		<div class="section-actions">
			<a class="btn btn--green" href="<?php echo e(site_url('services.php')); ?>">Explore All Services</a>
			<a class="link-arrow" href="<?php echo e(site_url('contact.php')); ?>">Let&rsquo;s build success together</a>
		</div>
	</div>
</section>

<section class="section" id="courses">
	<div class="container courses-grid">
		<div><img src="<?php echo e(image('courses')); ?>" alt="Professionals attending an ACCS course" loading="lazy"></div>
		<div>
			<p class="kicker">Professional courses</p>
			<h2>Professional Short Courses for Career Growth</h2>
			<ul class="list-clean">
				<li>Management &amp; Leadership</li>
				<li>Finance &amp; Investment</li>
				<li>ICT &amp; Digital Skills</li>
				<li>Technical &amp; Engineering Training</li>
				<li>ISO Certification Training</li>
			</ul>
			<p>Our courses are designed for individuals, teams, and corporate organizations looking to stay competitive in their fields.</p>
			<a class="btn btn--green" href="#contact">Request a Course</a>
		</div>
	</div>
</section>

<section class="section section--dark" id="iso">
	<div class="container iso-grid">
		<div>
			<p class="kicker">ISO Certification Support</p>
			<h2>Achieve Global Standards with Our ISO Training &amp; Consultancy</h2>
			<p>Our ISO training and consultancy services help organizations improve compliance, enhance efficiency, and boost customer confidence.</p>
			<a class="btn btn--gold" href="#contact">Discuss Certification</a>
		</div>
		<div class="standard-grid">
			<div><strong>ISO 9001:2015</strong><span>Quality Management Systems</span></div>
			<div><strong>ISO 14001:2015</strong><span>Environmental Management</span></div>
			<div><strong>ISO 45001:2018</strong><span>Occupational Health &amp; Safety</span></div>
			<div><strong>ISO 22000:2018</strong><span>Food Safety Management</span></div>
		</div>
	</div>
</section>

<section class="section" id="events">
	<div class="container">
		<div class="section-intro">
			<div>
				<p class="kicker">Events</p>
				<h2>Upcoming Training &amp; Corporate Events</h2>
			</div>
			<p class="lead">Stay updated on our latest industry seminars, leadership forums, workshops and webinars, and networking conferences. We bring together industry experts, professionals, and thought leaders to share insights, trends, and best practices.</p>
		</div>
		<div class="event-row">
			<div><span>01</span><h3>Industry Seminars</h3><p>Insight-led sessions on emerging trends, regulation and best practice.</p></div>
			<div><span>02</span><h3>Leadership Forums</h3><p>Focused discussions where leaders exchange ideas on strategy, people and growth.</p></div>
			<div><span>03</span><h3>Workshops &amp; Webinars</h3><p>Practical, hands-on learning designed to build skills and deliver immediate results.</p></div>
			<div><span>04</span><h3>Networking Conferences</h3><p>Connect with peers, partners and industry experts to share ideas and opportunities.</p></div>
		</div>
		<div class="section-actions">
			<a class="btn btn--green" href="<?php echo e(site_url('contact.php?service=' . rawurlencode('Seminars & Conferences') . '&intent=proposal')); ?>">Request a Proposal</a>
		</div>
	</div>
</section>

<section class="pool" id="pool-pros">
	<div class="container pool__grid">
		<div>
			<p class="kicker">African Pool Pros</p>
			<h2>The Ultimate Online Pool Game Experience</h2>
			<p>African Pool Pros is our innovative online pool gaming platform, connecting players across Africa. Compete in tournaments and ranked matches, earn rewards, climb leaderboards and enjoy real-time challenges with an authentic African vibe.</p>
			<ul class="pool__features">
				<li>Compete in tournaments &amp; ranked matches</li>
				<li>Earn rewards &amp; climb leaderboards</li>
				<li>Exciting gameplay with real-time challenges</li>
			</ul>
			<p>Whether you&rsquo;re a casual player or a competitive pro, African Pool Pros brings the thrill of billiards right to your fingertips. Powered by the ACCS Tech-HUB Innovation Program.</p>
			<p class="pool__hashtags">#AfricanPoolPros &nbsp; #RackEmAfricanStyle &nbsp; #PlaySmartWinBig &nbsp; #PureFairPlay</p>
			<div class="pool__tags">
				<a href="https://africanpoolpros.com/home/leaderboard" target="_blank" rel="noopener">Leaderboards</a>
				<a href="https://africanpoolpros.com/home/live-events" target="_blank" rel="noopener">Live &amp; Events</a>
				<a href="https://africanpoolpros.com/home/tutorials" target="_blank" rel="noopener">Tutorials</a>
				<a href="https://africanpoolpros.com/home/faqs" target="_blank" rel="noopener">FAQs</a>
			</div>
			<div class="hero__actions">
				<a class="btn btn--gold" href="https://africanpoolpros.com" target="_blank" rel="noopener">Visit African Pool Pros</a>
				<a class="btn btn--outline" href="https://play.google.com/store/apps/details?id=com.msft.africanpoolpros" target="_blank" rel="noopener">Get it on Google Play</a>
				<a class="btn btn--outline" href="https://africanpoolpros.com/downloads/AfricanPoolPros.apk" target="_blank" rel="noopener">Download Game</a>
			</div>
		</div>
		<div class="pool__logo">
			<img src="<?php echo e(site_url('uploads/2026/11/africanpoolpros_logo.jpg') . '?v=' . filemtime(__DIR__ . '/../uploads/2026/11/africanpoolpros_logo.jpg')); ?>" alt="African Pool Pros logo" loading="lazy">
		</div>
	</div>
</section>

<section class="home-contact" id="contact">
	<div class="container home-contact__grid">
		<div>
			<p class="kicker">Contact us</p>
			<h2>Let&apos;s Connect!</h2>
			<p class="home-contact__intro">Have questions? Need customized training? We&rsquo;d love to hear from you!</p>
		</div>
		<div class="home-contact__details">
			<p><span>Head office</span>Red Commercial Complex, Duldul Phase 1,<br>Mombasa Road, Nairobi, Kenya</p>
			<p><span>Call</span><a href="<?php echo e(SITE_PHONE_1_LINK); ?>"><?php echo e(SITE_PHONE_1); ?></a><br><a href="<?php echo e(SITE_PHONE_2_LINK); ?>"><?php echo e(SITE_PHONE_2); ?></a></p>
			<p><span>Email</span><a href="mailto:<?php echo e(SITE_EMAIL); ?>"><?php echo e(SITE_EMAIL); ?></a><br><a href="mailto:<?php echo e(SITE_EMAIL_2); ?>"><?php echo e(SITE_EMAIL_2); ?></a></p>
		</div>
	</div>
</section>
