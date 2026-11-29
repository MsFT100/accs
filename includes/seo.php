<?php
/** SEO head output. Page data is supplied by render_page(). */

$title       = $page_title ?? SITE_NAME . ' | ' . SITE_TAGLINE;
$description = $page_description ?? 'ACCS delivers corporate training, tech innovation, seminars and ISO certification support in Kenya. Established 2012, serving 100+ corporate clients.';
$share_image = $page_image ?? image('hero');
$canonical   = site_url($canonical_path ?? '');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo e($title); ?></title>
<meta name="description" content="<?php echo e($description); ?>">
<link rel="canonical" href="<?php echo e($canonical); ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?php echo e(SITE_NAME); ?>">
<meta property="og:title" content="<?php echo e($title); ?>">
<meta property="og:description" content="<?php echo e($description); ?>">
<meta property="og:url" content="<?php echo e($canonical); ?>">
<meta property="og:image" content="<?php echo e($share_image); ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo e($title); ?>">
<meta name="twitter:description" content="<?php echo e($description); ?>">
<meta name="twitter:image" content="<?php echo e($share_image); ?>">
<link rel="icon" href="<?php echo e(image('favicon')); ?>" sizes="any">
<link rel="stylesheet" href="<?php echo e(asset('site.css')); ?>">
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": <?php echo json_encode(SITE_NAME); ?>,
  "description": <?php echo json_encode(SITE_TAGLINE); ?>,
  "url": <?php echo json_encode(site_url()); ?>,
  "email": <?php echo json_encode(SITE_EMAIL); ?>,
  "telephone": "+254722786910",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Red Commercial Complex, Duldul Phase 1, Mombasa Road",
    "addressLocality": "Nairobi",
    "addressCountry": "KE"
  }
}
</script>
