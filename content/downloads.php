<?php
$certificate_available = nita_certificate_available();
$certificate_url       = nita_certificate_url();
$certificate_request   = 'mailto:' . SITE_EMAIL . '?subject=' . rawurlencode('NITA accreditation certificate request');
$certificate_type      = strtoupper(nita_certificate_extension());
$certificate_size      = $certificate_available ? filesize(nita_certificate_path()) : 0;
$certificate_size_label = $certificate_size > 0 ? number_format($certificate_size / 1024, 0) . ' KB' : '';
?>

<section class="page-hero">
	<div class="container">
		<p class="kicker">Downloads</p>
		<h1>Documents &amp; Certificates</h1>
		<p>Download public ACCS documents, including our NITA training provider certification.</p>
	</div>
</section>

<section class="section">
	<div class="container download-layout">
		<div>
			<p class="kicker">Accreditation</p>
			<h2>NITA Training Provider Certificate</h2>
			<p class="lead">Download the certificate confirming that <?php echo e(SITE_NAME); ?> is recognised by the National Industrial Training Authority (NITA) to offer industrial training services in Kenya.</p>
			<dl class="download-meta">
				<div>
					<dt>Authority</dt>
					<dd><a href="<?php echo e(NITA_URL); ?>" target="_blank" rel="noopener"><?php echo e(NITA_NAME); ?> (<?php echo e(NITA_ABBR); ?>)</a></dd>
				</div>
				<div>
					<dt>Registration number</dt>
					<dd><?php echo e(NITA_REG_NO); ?></dd>
				</div>
				<div>
					<dt>Recognition</dt>
					<dd>Training provider &mdash; industrial training services</dd>
				</div>
				<?php if ($certificate_available) : ?>
					<div>
						<dt>File</dt>
						<dd><?php echo e($certificate_type); ?><?php echo $certificate_size_label !== '' ? ' &middot; ' . e($certificate_size_label) : ''; ?></dd>
					</div>
				<?php endif; ?>
			</dl>
			<div class="section-actions">
				<?php if ($certificate_available) : ?>
					<a class="btn btn--green" href="<?php echo e($certificate_url); ?>" download>Download certificate<?php echo $certificate_type !== '' ? ' (' . e($certificate_type) . ')' : ''; ?></a>
				<?php else : ?>
					<a class="btn btn--green" href="<?php echo e($certificate_request); ?>">Request the certificate</a>
				<?php endif; ?>
				<a class="link-arrow" href="<?php echo e(NITA_URL); ?>" target="_blank" rel="noopener">Verify with NITA</a>
			</div>
			<p class="download-note"><?php echo e(NITA_STATEMENT); ?></p>
		</div>

		<aside class="download-card" aria-label="NITA certificate file">
			<img class="download-card__logo" src="<?php echo e(image('nita')); ?>" alt="National Industrial Training Authority (NITA) logo">
			<p class="download-card__label">Certification</p>
			<strong class="download-card__title">NITA Training Provider Certificate</strong>
			<span class="download-card__authority"><?php echo e(NITA_NAME); ?></span>
			<div class="download-card__file">
				<span class="file-badge"><?php echo $certificate_available && $certificate_type !== '' ? e($certificate_type) : 'FILE'; ?></span>
				<div>
					<strong><?php echo $certificate_available ? basename(NITA_CERTIFICATE_PATH) : 'Available on request'; ?></strong>
					<span><?php echo $certificate_size_label !== '' ? e($certificate_size_label) . ' &middot; ' : ''; ?>Registration No. <?php echo e(NITA_REG_NO); ?></span>
				</div>
			</div>
			<?php if ($certificate_available) : ?>
				<a class="btn btn--green" href="<?php echo e($certificate_url); ?>" download>Download now</a>
			<?php else : ?>
				<a class="btn btn--green" href="<?php echo e($certificate_request); ?>">Request by email</a>
			<?php endif; ?>
		</aside>
	</div>
</section>

<section class="section section--tinted">
	<div class="container download-help">
		<div>
			<p class="kicker">Need another document?</p>
			<h2>Looking for a Different Document?</h2>
			<p>For company profiles, training calendars, proposals or any other ACCS document, contact our team and we will assist you.</p>
		</div>
		<div class="download-help__actions">
			<a class="btn btn--green" href="<?php echo e(site_url('contact.php')); ?>">Contact ACCS</a>
			<a class="link-arrow" href="mailto:<?php echo e(SITE_EMAIL); ?>">Email us</a>
		</div>
	</div>
</section>
