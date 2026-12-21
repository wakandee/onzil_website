<?php
$successfulPage = http_response_code() === false || http_response_code() === 200;
$pageTitle = $page[0] . ' | ' . $business['name'];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#17252e">
<link rel="icon" type="image/png" sizes="192x192" href="<?= e(site_url($config, '/assets/images/onzil-icon.png')) ?>">
<link rel="apple-touch-icon" sizes="180x180" href="<?= e(site_url($config, '/assets/images/onzil-touch.png')) ?>">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($page[2]) ?>">
<?php if ($successfulPage): ?>
<link rel="canonical" href="<?= e(absolute_url($config, $path)) ?>">
<meta property="og:type" content="<?= $page[1] === 'buying-guide' ? 'article' : 'website' ?>">
<meta property="og:locale" content="en_KE">
<meta property="og:site_name" content="<?= e($business['name']) ?>">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($page[2]) ?>">
<meta property="og:url" content="<?= e(absolute_url($config, $path)) ?>">
<?php if (($shareImage = local_image($business['share_image'] ?? '')) && !empty($business['share_image_alt'])): ?>
<meta name="twitter:card" content="summary_large_image">
<meta property="og:image" content="<?= e(absolute_url($config, $business['share_image'])) ?>">
<meta property="og:image:alt" content="<?= e($business['share_image_alt']) ?>">
<meta property="og:image:width" content="<?= $shareImage['width'] ?>">
<meta property="og:image:height" content="<?= $shareImage['height'] ?>">
<?php endif; ?>
<script type="application/ld+json"><?= $schemaJson ?></script>
<?php endif; ?>
<link rel="stylesheet" href="<?= e(asset_url($config, '/assets/styles/site.css')) ?>">
<script src="<?= e(asset_url($config, '/assets/scripts/site.js')) ?>" defer></script>
<?php if ($path === '/contact'): ?><script src="<?= e(asset_url($config, '/assets/scripts/enquiry.js')) ?>" defer></script><?php endif; ?>
<?php if ($analytics['enabled'] ?? false): ?>
<script id="onzil-analytics" src="<?= e(asset_url($config, '/assets/scripts/analytics.js')) ?>" defer
 data-measurement-id="<?= e($analytics['measurement_id']) ?>" data-page-location="<?= e($analytics['page_location']) ?>"
 data-page-title="<?= e($analytics['page_title']) ?>" data-test="<?= $analytics['test'] ? 'true' : 'false' ?>"
 data-service="<?= e($analytics['service']) ?>" data-truck="<?= e($analytics['truck']) ?>"
 data-services="<?= e(implode(',', $analytics['services'])) ?>" data-trucks="<?= e(implode(',', $analytics['trucks'])) ?>"
 data-phone="<?= e($analytics['phone']) ?>" data-whatsapp="<?= e($analytics['whatsapp']) ?>"></script>
<?php endif; ?>
</head>
<body id="top">
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header">
<div class="container header-inner">
<a class="brand" href="<?= e(site_url($config)) ?>" aria-label="<?= e($business['name']) ?> — Home"><?php if ($logo = local_image($business['logo'])): ?><img class="brand-logo" src="<?= e(site_url($config, $business['logo'])) ?>" alt="" width="<?= $logo['width'] ?>" height="<?= $logo['height'] ?>"><?php else: ?><span class="brand-mark" aria-hidden="true">O</span><?php endif; ?><span><?= e(explode(' ', $business['name'], 2)[0]) ?><?php if (str_contains($business['name'], ' ')): ?><small><?= e(explode(' ', $business['name'], 2)[1]) ?></small><?php endif; ?></span></a>
<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-navigation"><span class="menu-icon" aria-hidden="true"></span><span class="menu-label">Menu</span></button>
<nav id="main-navigation" class="main-navigation" aria-label="Main navigation">
<?php
$labels = ['/gallery' => 'Gallery', '/faqs' => 'FAQs', '/' => 'Home', '/materials-and-services' => 'Services', '/transport-and-equipment' => 'Transport & Equipment', '/tipper-truck-hire' => 'Tipper Hire', '/about-us' => 'About', '/contact' => 'Get a Quote'];
$menuRoutes = navigation_routes($business);
$menuRoutes = array_diff_key($menuRoutes, ['/contact' => true]) + ['/contact' => $menuRoutes['/contact']];
foreach ($menuRoutes as $route => $item):
    if ($route === '/privacy') { continue; }
    $navCurrent = $path === $route ? 'page' : (($page[1] === 'service-detail' && $route === '/materials-and-services') || ($page[1] === 'watch' && $route === '/gallery') ? 'location' : '');
?>
<a class="<?= $route === '/contact' ? 'button nav-quote' : 'nav-link' ?>" href="<?= e(site_url($config, $route)) ?>"<?= $navCurrent !== '' ? ' aria-current="' . $navCurrent . '"' : '' ?>><?= navigation_icon($route) ?><span><?= e($labels[$route] ?? $item[0]) ?></span></a>
<?php if ($route === '/materials-and-services'): ?>
<details class="service-picker"><summary aria-label="Browse individual services"><span class="picker-label">Browse all nine services</span><span class="picker-chevron" aria-hidden="true"></span></summary>
<div><?php foreach ($business['services'] as $option): ?>
<a href="<?= e(site_url($config, service_page_path($business, $option['id']))) ?>"><?= e($option['name']) ?></a>
<?php endforeach; ?></div></details>
<?php endif; ?>
<?php endforeach; ?>
</nav>
</div>
</header>
<main id="main" class="container" tabindex="-1">
