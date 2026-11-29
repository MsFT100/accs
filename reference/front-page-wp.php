<?php
/**
 * Front page template for Africa Centre for Corporate Studies.
 */

get_header();

$image_base = content_url( '/uploads/2026/11/' );
$hero_img   = $image_base . 'WhatsApp%20Image%202026-11-28%20at%2020.34.36%20%281%29.jpeg';
$about_img  = $image_base . 'WhatsApp%20Image%202026-11-28%20at%2020.34.37.jpeg';
$course_img = $image_base . 'WhatsApp%20Image%202026-11-28%20at%2020.34.36%20%282%29.jpeg';
?>

<main id="primary" class="accs-site-main">
	<section class="accs-hero" aria-labelledby="accs-hero-title">
		<div class="accs-hero__image" style="background-image: url('<?php echo esc_url( $hero_img ); ?>');"></div>
		<div class="accs-hero__overlay"></div>
		<div class="accs-container accs-hero__content">
			<p class="accs-eyebrow">Training &amp; Consulting in Africa</p>
			<h1 id="accs-hero-title">Welcome to Africa Centre for Corporate Studies</h1>
			<p class="accs-hero__lead">Promoting Excellence in Corporate Performance<br>At Africa Centre for Corporate Studies (ACCS), we are committed to equipping professionals and organizations with the knowledge, skills, and innovations they need to thrive in today&rsquo;s dynamic business environment.</p>
			<div class="accs-hero__actions">
				<a class="accs-button accs-button--gold" href="#courses">Explore Courses</a>
				<a class="accs-button accs-button--outline" href="#contact">Contact Us</a>
			</div>
		</div>
	</section>

	<section class="accs-trust" aria-label="Key facts">
		<div class="accs-container accs-trust__grid">
			<div><strong>2012</strong><span>Established in Kenya</span></div>
			<div><strong>100+</strong><span>Corporate clients served</span></div>
			<div><strong>4</strong><span>Core service areas</span></div>
			<div><strong>Kenya</strong><span>Serving organizations across Africa</span></div>
		</div>
	</section>

	<section class="accs-section" id="about">
		<div class="accs-container accs-about">
			<div class="accs-about__copy">
				<p class="accs-kicker">Who we are</p>
				<h2>Who We Are</h2>
				<p>Africa Centre for Corporate Studies is a premier Corporate Training and Consulting Organization established in 2012 in Kenya. We specialize in providing short courses, capacity-building programs, and strategic consulting services to organizations across diverse industries.</p>
				<div class="accs-about__mission">
					<div><h3>Our Vision</h3><p>To be the leading institution in promoting excellent professional practices for economic independence and social transformation in Africa.</p></div>
					<div><h3>Our Mission</h3><p>To provide world-class corporate training services and solutions that drive sustainable growth and excellence.</p></div>
				</div>
			</div>
			<div class="accs-about__image">
				<img src="<?php echo esc_url( $about_img ); ?>" alt="Participants in an ACCS capacity-building workshop">
				<div class="accs-about__badge"><strong>100+</strong><span>Trusted corporate clients</span></div>
			</div>
		</div>
	</section>

	<section class="accs-section accs-section--tinted" id="services">
		<div class="accs-container">
			<div class="accs-section-heading">
				<div><p class="accs-kicker">What we do</p><h2>Our Core Services</h2></div>
			</div>
			<div class="accs-card-grid">
				<article class="accs-card"><span class="accs-card__number">01</span><h3>Industry Seminars</h3><p>Insight-led seminars that keep teams current on industry trends and best practice.</p><a href="#events">See seminars &rarr;</a></article>
				<article class="accs-card"><span class="accs-card__number">02</span><h3>Leadership Forums</h3><p>Focused forums where leaders exchange ideas on strategy, people and growth.</p><a href="#events">Explore forums &rarr;</a></article>
				<article class="accs-card"><span class="accs-card__number">03</span><h3>Workshops &amp; Webinars</h3><p>Practical, hands-on sessions designed to build skills and deliver results.</p><a href="#courses">Browse workshops &rarr;</a></article>
				<article class="accs-card"><span class="accs-card__number">04</span><h3>Networking Conferences</h3><p>Connect with peers, partners and industry experts at our conferences.</p><a href="#events">See events &rarr;</a></article>
			</div>
		</div>
	</section>

	<section class="accs-section" id="courses">
		<div class="accs-container accs-courses">
			<div class="accs-courses__image">
				<img src="<?php echo esc_url( $course_img ); ?>" alt="Professionals attending an ACCS course">
			</div>
			<div class="accs-courses__copy">
				<p class="accs-kicker">Professional courses</p>
				<h2>Professional Short Courses for Career Growth</h2>
				<ul class="accs-list">
					<li>Management &amp; Leadership</li>
					<li>Finance &amp; Investment</li>
					<li>ICT &amp; Digital Skills</li>
					<li>Technical &amp; Engineering Training</li>
					<li>ISO Certification Training</li>
				</ul>
				<p>Our courses are designed for individuals, teams, and corporate organizations looking to stay competitive in their fields.</p>
				<a class="accs-button accs-button--green" href="#contact">Request a Course</a>
			</div>
		</div>
	</section>

	<section class="accs-section accs-iso" id="iso">
		<div class="accs-container accs-iso__grid">
			<div>
				<p class="accs-kicker accs-kicker--light">ISO Certification Support</p>
				<h2>Achieve Global Standards with Our ISO Training &amp; Consultancy</h2>
				<p>Our ISO training and consultancy services help organizations improve compliance, enhance efficiency, and boost customer confidence.</p>
				<a class="accs-button accs-button--gold" href="#contact">Discuss Certification</a>
			</div>
			<div class="accs-standard-grid" aria-label="ISO standards">
				<div><strong>ISO 9001:2015</strong><span>Quality Management Systems</span></div>
				<div><strong>ISO 14001:2015</strong><span>Environmental Management</span></div>
				<div><strong>ISO 45001:2018</strong><span>Occupational Health &amp; Safety</span></div>
				<div><strong>ISO 22000:2018</strong><span>Food Safety Management</span></div>
			</div>
		</div>
	</section>

	<section class="accs-section" id="events">
		<div class="accs-container accs-events">
			<div class="accs-section-heading">
				<div><p class="accs-kicker">Events</p><h2>Upcoming Training &amp; Corporate Events</h2></div>
				<p>We bring together industry experts, professionals, and thought leaders to share insights, trends, and best practices.</p>
			</div>
			<div class="accs-event-row">
				<div><span>01</span><h3>Industry Seminars</h3></div>
				<div><span>02</span><h3>Leadership Forums</h3></div>
				<div><span>03</span><h3>Workshops &amp; Webinars</h3></div>
				<div><span>04</span><h3>Networking Conferences</h3></div>
			</div>
		</div>
	</section>

	<section class="accs-section accs-section--pool" id="pool-pros">
		<div class="accs-container accs-pool">
			<div>
				<p class="accs-kicker accs-kicker--gold">African Pool Pros</p>
				<h2>The Home of Africa&rsquo;s 8 Ball Pool Champions</h2>
				<p>Born in Africa, built for the world &mdash; African Pool Pros is a skill-based online 8 Ball Pool game connecting players across Africa and beyond. Play. Win. Withdraw. Repeat.</p>
				<p>Compete in tournaments and ranked matches, earn rewards, climb leaderboards and enjoy real-time challenges with an authentic African vibe. Powered by The TechHub Innovation Program.</p>
				<div class="accs-pool__tags">
					<a href="https://africanpoolpros.com/home/leaderboard" target="_blank" rel="noopener">Leaderboards</a>
					<a href="https://africanpoolpros.com/home/live-events" target="_blank" rel="noopener">Live &amp; Events</a>
					<a href="https://africanpoolpros.com/home/tutorials" target="_blank" rel="noopener">Tutorials</a>
					<a href="https://africanpoolpros.com/home/faqs" target="_blank" rel="noopener">FAQs</a>
				</div>
				<div class="accs-hero__actions">
					<a class="accs-button accs-button--gold" href="https://africanpoolpros.com" target="_blank" rel="noopener">Visit African Pool Pros</a>
					<a class="accs-button accs-button--outline" href="https://africanpoolpros.com/downloads/AfricanPoolPros.apk" target="_blank" rel="noopener">Download Game</a>
				</div>
			</div>
			<div class="accs-pool__mark" aria-hidden="true"><span>8</span></div>
		</div>
	</section>

	<section class="accs-contact" id="contact">
		<div class="accs-container accs-contact__grid">
			<div>
				<p class="accs-kicker accs-kicker--light">Contact us</p>
				<h2>Let&apos;s Connect!</h2>
				<p>Have questions? Need customized training? We&rsquo;d love to hear from you!</p>
			</div>
			<div class="accs-contact__details">
				<p><span>Visit</span>Red Commercial Complex, Duldul Phase 1,<br>Mombasa Road, Nairobi, Kenya</p>
				<p><span>Call</span><a href="tel:+254722786910">+254 722-78 69 10</a><br><a href="tel:+254202663120">+254 20 266 31 20</a></p>
				<p><span>Email</span><a href="mailto:ujumbe@accskenya.org">ujumbe@accskenya.org</a><br><a href="mailto:accs.co.ke@gmail.com">accs.co.ke@gmail.com</a></p>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
