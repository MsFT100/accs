<?php
/**
 * Reusable NITA accreditation block.
 *
 * Set $nita_variant to 'full' before including this file for the About page
 * section, or leave it unset / set it to 'bar' for the slim site-wide strip.
 */
$nita_variant = $nita_variant ?? 'bar';
$nita_logo = image('nita');
?>

<?php if ($nita_variant === 'full') : ?>
	<section class="section section--dark" id="accreditation">
		<div class="container accreditation">
			<div class="accreditation__copy">
				<p class="kicker">Accreditation</p>
				<h2>Recognised by NITA</h2>
				<p class="lead"><?php echo e(NITA_STATEMENT); ?></p>
				<p>NITA is the national authority responsible for industrial training in Kenya. Our recognition gives corporate clients confidence that our training is delivered by a provider that meets national standards.</p>
				<div class="accreditation__actions">
					<a class="btn btn--gold" href="<?php echo e(site_url('downloads.php')); ?>">Download NITA certificate</a>
					<a class="accreditation__verify" href="<?php echo e(NITA_URL); ?>" target="_blank" rel="noopener">Visit the NITA website</a>
				</div>
			</div>
			<aside class="credential-card" aria-label="NITA registration details">
				<div class="credential-card__brand">
					<img src="<?php echo e($nita_logo); ?>" alt="National Industrial Training Authority (NITA) logo">
				</div>
				<p class="credential-card__label">Registration details</p>
				<dl class="credential-list">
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
					<div>
						<dt>Certificate</dt>
						<dd><a href="<?php echo e(site_url('downloads.php')); ?>">Download from the downloads page</a></dd>
					</div>
				</dl>
			</aside>
		</div>
	</section>
<?php else : ?>
	<section class="accreditation-bar" aria-label="NITA accreditation">
		<div class="container accreditation-bar__inner">
			<span class="accreditation-bar__logo">
				<img src="<?php echo e($nita_logo); ?>" alt="NITA logo">
			</span>
			<p class="accreditation-bar__text">
				<strong>NITA-recognised training provider</strong>
				<span>Registration No. <?php echo e(NITA_REG_NO); ?> &middot; Accredited to offer industrial training services in Kenya.</span>
			</p>
			<a class="accreditation-bar__link" href="<?php echo e(site_url('about.php#accreditation')); ?>">View accreditation &amp; certificate</a>
		</div>
	</section>
<?php endif; ?>
