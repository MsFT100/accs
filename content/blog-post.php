<section class="page-hero">
	<div class="container">
		<p class="kicker"><?php echo e($post['category'] ?? 'Insights'); ?></p>
		<h1><?php echo e($post['title']); ?></h1>
		<p><?php echo e(date('j M Y', strtotime($post['date']))); ?></p>
	</div>
</section>

<section class="section">
	<div class="container">
		<article class="post">
			<?php echo markdown($post['body']); ?>
			<div class="hero__actions"><a class="btn btn--green" href="<?php echo e(site_url('blog.php')); ?>">&larr; Back to all articles</a></div>
		</article>
	</div>
</section>
