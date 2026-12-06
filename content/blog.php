<section class="page-hero">
	<div class="container">
		<p class="kicker">Insights</p>
		<h1>Insights, Trends &amp; Expert Opinions</h1>
		<p>Expert-driven content on corporate leadership, technology, productivity and career development.</p>
	</div>
</section>

<section class="section section--tinted">
	<div class="container">
		<div class="section-intro">
			<div>
				<p class="kicker">Topics we cover</p>
				<h2>Insights That Keep You Ahead</h2>
			</div>
			<p class="lead">Explore valuable articles on corporate leadership and strategy, technology and innovation, workplace productivity, and career development and upskilling.</p>
		</div>
		<ul class="audience-tags">
			<li>Corporate Leadership &amp; Strategy</li>
			<li>Technology &amp; Innovation</li>
			<li>Workplace Productivity</li>
			<li>Career Development &amp; Upskilling</li>
		</ul>
	</div>
</section>

<section class="section">
	<div class="container">
		<?php $posts = load_posts(); ?>
		<?php if (!$posts) : ?>
			<p>No articles have been published yet.</p>
		<?php else : ?>
			<div class="post-grid">
				<?php foreach ($posts as $post) : ?>
					<article class="post-card">
						<img src="<?php echo e(image($post['image'] ?? 'seminar')); ?>" alt="<?php echo e($post['alt'] ?? 'ACCS insight'); ?>" loading="lazy">
						<div class="post-card__body">
							<span class="post-card__meta"><?php echo e(date('j M Y', strtotime($post['date']))); ?> &nbsp;&bull;&nbsp; <?php echo e($post['category'] ?? 'Insights'); ?></span>
							<h3><?php echo e($post['title']); ?></h3>
							<p><?php echo e($post['excerpt'] ?? ''); ?></p>
							<a href="<?php echo e(post_url($post)); ?>">Read article</a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
