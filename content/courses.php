<section class="page-hero">
	<div class="container">
		<p class="kicker">Our programs</p>
		<h1>Professional Short Courses for Career Growth</h1>
		<p>Industry-specific courses for individuals, teams, and corporate organizations.</p>
	</div>
</section>

<section class="section">
	<div class="container courses-grid">
		<div><img src="<?php echo e(image('courses')); ?>" alt="Professionals attending an ACCS course" loading="lazy"></div>
		<div>
			<p class="kicker">Course areas</p>
			<h2>Build Skills That Move Careers Forward</h2>
			<p class="lead">We offer industry-specific courses in:</p>
			<ul class="list-clean">
				<li>Management &amp; Leadership</li>
				<li>Finance &amp; Investment</li>
				<li>ICT &amp; Digital Skills</li>
				<li>Technical &amp; Engineering Training</li>
				<li>ISO Certification Training</li>
			</ul>
			<p>Our courses are designed for individuals, teams, and corporate organizations looking to stay competitive in their fields.</p>
			<a class="btn btn--green" href="<?php echo e(site_url('contact.php')); ?>">Request a Course</a>
		</div>
	</div>
</section>

<?php
$nita_variant = 'bar';
include __DIR__ . '/partials/nita.php';
?>

<section class="section section--tinted">
	<div class="container">
		<p class="kicker">Certification</p>
		<h2>ISO Certification Training &amp; Consultancy</h2>
		<div class="standard-grid" style="border-color: var(--line);">
			<div style="border-color: var(--line);"><strong>ISO 9001:2015</strong><span>Quality Management Systems</span></div>
			<div style="border-color: var(--line);"><strong>ISO 14001:2015</strong><span>Environmental Management</span></div>
			<div style="border-color: var(--line);"><strong>ISO 45001:2018</strong><span>Occupational Health &amp; Safety</span></div>
			<div style="border-color: var(--line);"><strong>ISO 22000:2018</strong><span>Food Safety Management</span></div>
		</div>
		<p>Our ISO training and consultancy services help organizations improve compliance, enhance efficiency, and boost customer confidence.</p>
		<div class="section-actions">
			<a class="btn btn--green" href="<?php echo e(site_url('contact.php?service=' . rawurlencode('ISO Certification Support'))); ?>">Discuss Certification</a>
		</div>
	</div>
</section>
