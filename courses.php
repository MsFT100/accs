<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

header('Location: ' . site_url('product.php'), true, 301);
exit;
