<section class="page-hero">
	<div class="container">
		<p class="kicker">What we do</p>
		<h1>Corporate Training &amp; Consulting Services</h1>
		<p>Practical, industry-focused services for organisations across Africa.</p>
	</div>
</section>

<nav class="service-jump" aria-label="Our services">
	<div class="container service-jump__inner">
		<a href="#corporate-training">Corporate Training</a>
		<a href="#tech-innovations">Tech Innovations</a>
		<a href="#smart-tech">Smart Tech Solutions</a>
		<a href="#seminars">Seminars &amp; Conferences</a>
		<a href="#iso">ISO Certification Support</a>
		<a class="service-jump__featured" href="<?php echo e(site_url('policy-development.php')); ?>">Policy Development Services</a>
	</div>
</nav>

<section class="section">
	<div class="container">
		<div class="card-grid">
			<article class="card" id="corporate-training">
				<span class="card__number">01</span>
				<h3>Corporate Training</h3>
				<p>Customized corporate training covering leadership &amp; management, business strategy &amp; growth, customer service excellence, and technical &amp; ICT skills.</p>
				<a href="<?php echo e(site_url('contact.php')); ?>">Enquire</a>
			</article>
			<article class="card" id="tech-innovations">
				<span class="card__number">02</span>
				<h3>Tech Innovations</h3>
				<p>Our Tech Hub Innovation Program nurtures IT and software development talent, with a focus on the online gaming industry and emerging technologies.</p>
				<a href="<?php echo e(site_url('tech-hub-program.php')); ?>">Explore Tech-HUB</a>
			</article>
			<article class="card">
				<span class="card__number">03</span>
				<h3>Smart Tech Solutions</h3>
				<p>In partnership with Crone-Tech Limited, we provide cutting-edge Smart Tech Solutions designed to enhance business operations and drive digital transformation.</p>
				<a href="<?php echo e(site_url('services.php#smart-tech')); ?>">Explore solutions</a>
			</article>
			<article class="card">
				<span class="card__number">04</span>
				<h3>Seminars &amp; Conferences</h3>
				<p>High-impact seminars, workshops, and conferences tailored to different industries and designed for meaningful knowledge sharing.</p>
				<a href="<?php echo e(site_url('contact.php?service=' . rawurlencode('Seminars & Conferences') . '&intent=proposal')); ?>">Request a Proposal</a>
			</article>
		</div>

		<div class="featured-service">
			<div>
				<p class="kicker">Consultancy services</p>
				<h2>Policy Development Services</h2>
				<p>We help organisations develop, review and update practical policy frameworks that strengthen governance, clarify accountability and improve operational effectiveness.</p>
				<a class="btn btn--green" href="<?php echo e(site_url('policy-development.php')); ?>">Explore the service</a>
			</div>
			<nav class="featured-service__links" aria-label="Policy development capabilities">
				<a href="<?php echo e(site_url('policy-development.php#policy-development')); ?>"><span>01</span>Policy Development</a>
				<a href="<?php echo e(site_url('policy-development.php#policy-review')); ?>"><span>02</span>Policy Review &amp; Updating</a>
				<a href="<?php echo e(site_url('policy-development.php#policy-frameworks')); ?>"><span>03</span>Policy Frameworks &amp; Procedures</a>
				<a href="<?php echo e(site_url('policy-development.php#policy-implementation')); ?>"><span>04</span>Policy Implementation Support</a>
			</nav>
		</div>
	</div>
</section>

<section class="section" id="corporate-training-detail">
	<div class="container about-grid">
		<div>
			<p class="kicker">Corporate Training</p>
			<h2>Customized Training for Lasting Impact</h2>
			<p class="lead">We offer customized corporate training solutions covering:</p>
			<ul class="list-clean">
				<li>Leadership &amp; Management</li>
				<li>Business Strategy &amp; Growth</li>
				<li>Customer Service Excellence</li>
				<li>Technical &amp; ICT Skills</li>
			</ul>
			<p>Every programme is tailored to your organization&rsquo;s context, people and performance goals, with practical tools your teams can apply immediately.</p>
			<a class="btn btn--green" href="<?php echo e(site_url('contact.php?service=' . rawurlencode('Corporate Training'))); ?>">Request Corporate Training</a>
		</div>
		<div class="about-image">
			<img src="<?php echo e(image('conference')); ?>" alt="ACCS corporate training and strategy session" loading="lazy">
		</div>
	</div>
</section>

<?php
$nita_variant = 'bar';
include __DIR__ . '/partials/nita.php';
?>

<section class="section section--dark" id="smart-tech">
	<div class="container">
		<div class="smart-tech__intro">
			<div>
				<p class="kicker">Smart Tech Solutions</p>
				<h2>Smart Technology for Smarter Operations</h2>
			</div>
			<p class="lead">In partnership with <a class="partner-link" href="<?php echo e(CRONE_URL); ?>" target="_blank" rel="noopener"><?php echo e(CRONE_NAME); ?></a>, we provide connected monitoring and management solutions that give organizations real-time visibility, control and confidence across their operations.</p>
		</div>

		<div class="solution-grid">
			<article class="solution-card">
				<span class="solution-card__icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
						<path d="M3 22h12"/>
						<path d="M4 22V4a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v18"/>
						<path d="M4 10h10"/>
						<path d="M14 13h2a2 2 0 0 1 2 2v2a2 2 0 0 0 4 0V9l-3-3"/>
					</svg>
				</span>
				<h3>Smart Fuel Management</h3>
				<p>A web-based system for remotely monitoring and managing fuel operations at petrol stations, giving managers clear visibility of activity without being on site.</p>
				<a href="<?php echo e(site_url('contact.php?service=' . rawurlencode('Smart Tech Solutions') . '&solution=' . rawurlencode('Smart Fuel Management'))); ?>">Discuss this solution</a>
			</article>

			<article class="solution-card">
				<span class="solution-card__icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
						<path d="m12 14 4-4"/>
						<path d="M3.34 19a10 10 0 1 1 17.32 0"/>
					</svg>
				</span>
				<h3>Smart Meter Management</h3>
				<p>Goes beyond token top-ups and low-unit alerts, giving property and facility managers remote visibility and control of electricity meters across their sites.</p>
				<a href="<?php echo e(site_url('contact.php?service=' . rawurlencode('Smart Tech Solutions') . '&solution=' . rawurlencode('Smart Meter Management'))); ?>">Discuss this solution</a>
			</article>

			<article class="solution-card">
				<span class="solution-card__icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
						<path d="M12 22a7 7 0 0 0 7-7c0-2-1-3.9-3-5.5s-3.5-4-4-6.5c-.5 2.5-2 4.9-4 6.5C6 11.1 5 13 5 15a7 7 0 0 0 7 7z"/>
					</svg>
				</span>
				<h3>Smart Water Management</h3>
				<p>A web-based system for monitoring water supply and distribution, helping operators spot problems early, reduce losses and run a more resilient service.</p>
				<a href="<?php echo e(site_url('contact.php?service=' . rawurlencode('Smart Tech Solutions') . '&solution=' . rawurlencode('Smart Water Management'))); ?>">Discuss this solution</a>
			</article>

			<article class="solution-card">
				<span class="solution-card__icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
						<path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/>
						<path d="M17 18h1"/>
						<path d="M12 18h1"/>
						<path d="M7 18h1"/>
					</svg>
				</span>
				<h3>Smart Factory Management</h3>
				<p>Captures factory information accurately and relays it in real time, giving production and engineering teams remote visibility for faster decisions.</p>
				<a href="<?php echo e(site_url('contact.php?service=' . rawurlencode('Smart Tech Solutions') . '&solution=' . rawurlencode('Smart Factory Management'))); ?>">Discuss this solution</a>
			</article>

			<article class="solution-card">
				<span class="solution-card__icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
						<path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/>
						<path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/>
						<path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/>
						<path d="M10 6h4"/>
						<path d="M10 10h4"/>
						<path d="M10 14h4"/>
						<path d="M10 18h4"/>
					</svg>
				</span>
				<h3>Building Management Systems</h3>
				<p>Uses high-grade data capture, control and communication to monitor real-time electrical and mechanical parameters across a building.</p>
				<a href="<?php echo e(site_url('contact.php?service=' . rawurlencode('Smart Tech Solutions') . '&solution=' . rawurlencode('Building Management Systems'))); ?>">Discuss this solution</a>
			</article>

			<article class="solution-card">
				<span class="solution-card__icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
						<path d="M2 12h20"/>
						<path d="M12 2v20"/>
						<path d="m20 16-4-4 4-4"/>
						<path d="m4 8 4 4-4 4"/>
						<path d="m16 4-4 4-4-4"/>
						<path d="m8 20 4-4 4 4"/>
					</svg>
				</span>
				<h3>Cold-Chain Management</h3>
				<p>Remote monitoring, recording and reporting for cold rooms and refrigerated trucks, helping protect temperature-sensitive goods and maintain an audit trail.</p>
				<a href="<?php echo e(site_url('contact.php?service=' . rawurlencode('Smart Tech Solutions') . '&solution=' . rawurlencode('Cold-Chain Management'))); ?>">Discuss this solution</a>
			</article>
		</div>

		<div class="partner-strip">
			<p><strong>Technology partner:</strong> <?php echo e(CRONE_NAME); ?>, an industrial engineering and smart-solutions firm.</p>
			<a href="<?php echo e(CRONE_URL); ?>" target="_blank" rel="noopener">Visit www.crone-tech.co.ke</a>
		</div>
	</div>
</section>

<section class="section section--tinted" id="seminars">
	<div class="container about-grid">
		<div>
			<img src="<?php echo e(image('seminar')); ?>" alt="An ACCS industry seminar in session" loading="lazy">
		</div>
		<div>
			<p class="kicker">Industry Seminars</p>
			<h2>Insight-Led Seminars</h2>
			<p class="lead">We organise and facilitate high-impact seminars, leadership forums, workshops, webinars, and networking conferences tailored to different industries.</p>
			<p>Our events bring together industry experts, professionals, and thought leaders to share insights, trends, and best practices.</p>
			<a class="btn btn--green" href="<?php echo e(site_url('contact.php?service=' . rawurlencode('Seminars & Conferences') . '&intent=proposal')); ?>">Request a Proposal</a>
		</div>
	</div>
</section>

<section class="section section--dark" id="iso">
	<div class="container iso-grid">
		<div>
			<p class="kicker">ISO Certification Support</p>
			<h2>Achieve Global Standards</h2>
			<p>We support businesses in achieving internationally recognized ISO Certification standards through training and consultancy. Our ISO training and consultancy services help organizations improve compliance, enhance efficiency, and boost customer confidence.</p>
			<a class="btn btn--gold" href="<?php echo e(site_url('contact.php?service=' . rawurlencode('ISO Certification Support'))); ?>">Discuss Certification</a>
		</div>
		<div class="standard-grid">
			<div><strong>ISO 9001:2015</strong><span>Quality Management Systems</span></div>
			<div><strong>ISO 14001:2015</strong><span>Environmental Management</span></div>
			<div><strong>ISO 45001:2018</strong><span>Occupational Health &amp; Safety</span></div>
			<div><strong>ISO 22000:2018</strong><span>Food Safety Management</span></div>
		</div>
	</div>
</section>
