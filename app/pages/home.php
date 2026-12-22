<section class="hero hero-with-photo">
<div class="hero-copy">
<p class="eyebrow">Kisii, Kenya</p>
<h1>Building Materials &amp; <span>Tipper Hire in Kisii</span></h1>
<p class="lead">Order sand, ballast, murram, stones or bricks for delivery to your site. Already have the materials? Hire a tipper for transport only.</p>
<div class="contact-links hero-actions">
<a class="button" href="<?= e(site_url($config, '/contact')) ?>">Get a Quote &#8599;</a>
<a class="button secondary" href="#services-title">View services</a>
</div>
</div>
<?php if (($heroImage = local_image($business['hero_image'] ?? '')) && !empty($business['hero_image_alt'])): ?>
<?php
$heroSources = [];
foreach ($business['hero_image_sources'] ?? [] as $heroSource) {
    if ($sourceSize = local_image($heroSource)) { $heroSources[] = site_url($config, $heroSource) . ' ' . $sourceSize['width'] . 'w'; }
}
?>
<div class="hero-visual">
<img class="hero-photo" src="<?= e(site_url($config, $business['hero_image'])) ?>"<?php if ($heroSources): ?> srcset="<?= e(implode(', ', $heroSources)) ?>" sizes="(min-width: 1024px) 550px, calc(100vw - 40px)"<?php endif; ?> alt="<?= e($business['hero_image_alt']) ?>" width="<?= $heroImage['width'] ?>" height="<?= $heroImage['height'] ?>" loading="eager" fetchpriority="high" decoding="async">
<?php if (!empty($business['hero_image_caption'])): ?><p class="hero-photo-caption"><?= e($business['hero_image_caption']) ?></p><?php endif; ?>
</div>
<?php endif; ?>
<div class="hero-brand-line"><span aria-hidden="true" class="brand-line-symbol">+</span><p><?= e($business['tagline']) ?></p><span class="hero-label">ONZIL LIMITED</span></div>
</section>
<section class="services-section" aria-labelledby="services-title">
<div class="section-heading"><div><p class="eyebrow">Our services</p><h2 id="services-title">What do you need?</h2></div><a href="<?= e(site_url($config, '/materials-and-services')) ?>">All services &#8594;</a></div>
<?php require __DIR__ . '/../partials/service-summary.php'; ?>
</section>

<section class="content-section truck-feature" aria-labelledby="truck-hire-title">
<div><p class="eyebrow">Isuzu tipper truck hire</p><h2 id="truck-hire-title">Hire an Isuzu FVZ or FVR90</h2>
<p>Tell us what you need moved, the destination and your preferred date. We’ll check availability and site access.</p></div>
<a class="button" href="<?= e(site_url($config, '/tipper-truck-hire')) ?>">Compare tippers</a>
</section>

<section class="content-section content-split"><div><p class="eyebrow">About ONZIL</p><h2>Supply, transport and service. Working together.</h2></div><div><p>ONZIL LIMITED supplies construction materials and provides transport and site services for individual and commercial projects in the Kisii area.</p><p>Whether you are building a home, working as a fundi or coordinating a larger development, tell us what the job needs.</p><a href="<?= e(site_url($config, '/about-us')) ?>">Get to know ONZIL <span aria-hidden="true">&#8594;</span></a></div></section>
<section class="content-section"><p class="eyebrow">Why choose ONZIL</p><h2>Dependable support for your build.</h2><div class="value-grid">
<article><h3>Quality materials</h3><p>Discuss the materials and specifications your project needs.</p></article>
<article><h3>Reliable transport</h3><p>Plan material movement around the destination and site access.</p></article>
<article><h3>Clear communication</h3><p>Understand the quotation and agree on the next steps.</p></article>
<article><h3>Dependable service</h3><p>Coordinate supply, delivery and site requirements with ONZIL.</p></article>
</div></section>
<?php require __DIR__ . '/../partials/videos.php'; ?>
<?php require __DIR__ . '/../partials/highlights.php'; ?>
<?php require __DIR__ . '/../partials/process.php'; require __DIR__ . '/../partials/service-areas.php'; ?>
<aside class="info-panel content-section"><h2>Plan your next delivery or site service</h2><p>Prepare your materials list, site location and access notes before getting in touch. <a href="<?= e(site_url($config, '/delivery-and-site-preparation')) ?>">Read the delivery and site preparation guide</a>.</p></aside>
<?php if ($allPhotos = verified_photos($business)): ?><section class="content-section"><h2>ONZIL in pictures</h2><?php $photos = array_slice($allPhotos, 0, 3); require __DIR__ . '/../partials/photo-grid.php'; ?><a href="<?= e(site_url($config, '/gallery')) ?>">Explore the Gallery</a></section><?php endif; ?>
<section class="content-section"><p class="eyebrow">A few useful answers</p><h2>Planning your next step?</h2><?php $faqs = array_slice($business['faqs'], 0, 4); require __DIR__ . '/../partials/faq-list.php'; ?><p><a href="<?= e(site_url($config, '/faqs')) ?>">Read all FAQs <span aria-hidden="true">&#8594;</span></a></p></section>
<?php $testimonials = array_filter($business['testimonials'], static fn(array $item): bool => ($item['approved'] ?? false) === true && !empty($item['quote']) && !empty($item['name'])); if ($testimonials): ?>
<section class="content-section"><h2>From our customers</h2><div class="value-grid">
<?php foreach ($testimonials as $item): ?><figure><blockquote><p><?= e($item['quote']) ?></p></blockquote><figcaption><?= e($item['name']) ?></figcaption></figure><?php endforeach; ?>
</div></section><?php endif; ?>


<?php require __DIR__ . '/../partials/buying-guides.php'; ?>
<?php require __DIR__ . '/../partials/cta.php'; ?>
