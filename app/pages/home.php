<section class="hero hero-with-photo">
<div class="hero-copy">
<p class="eyebrow">Construction supply &amp; site services</p>
<h1>Quality Construction Materials.<br><span>Delivered to Your Site.</span></h1>
<p class="lead">From sand and ballast to transport and equipment services, ONZIL LIMITED helps you keep your construction project moving.</p>
<div class="contact-links hero-actions">
<a class="button" href="<?= e(site_url($config, '/contact')) ?>">Request a Quote <span aria-hidden="true">&#8599;</span></a>
<a class="button secondary" href="<?= e(site_url($config, '/materials-and-services')) ?>">Explore Our Services</a>
<?php if ($whatsapp = whatsapp_url($business)): ?><a class="hero-whatsapp" href="<?= e($whatsapp) ?>">Talk to us on WhatsApp <span aria-hidden="true">&#8594;</span></a><?php endif; ?>
</div>
</div>
<?php if (($heroImage = local_image($business['hero_image'] ?? '')) && !empty($business['hero_image_alt'])): ?>
<img class="hero-photo" src="<?= e(site_url($config, $business['hero_image'])) ?>" srcset="<?= e(site_url($config, '/assets/images/hero-loading-640.webp')) ?> 640w, <?= e(site_url($config, '/assets/images/hero-loading-960.webp')) ?> 960w, <?= e(site_url($config, '/assets/images/hero-loading-1600.webp')) ?> 1600w" sizes="(min-width: 1024px) 550px, calc(100vw - 40px)" alt="<?= e($business['hero_image_alt']) ?>" width="<?= $heroImage['width'] ?>" height="<?= $heroImage['height'] ?>" loading="eager" fetchpriority="high" decoding="async">
<?php endif; ?>
<div class="hero-brand-line"><span aria-hidden="true" class="brand-line-symbol">+</span><p><?= e($business['tagline']) ?></p><span class="hero-label">ONZIL LIMITED</span></div>
</section>
<section class="services-section" aria-labelledby="services-title">
<div class="section-heading"><div><p class="eyebrow">What we do</p><h2 id="services-title">The right support.<br>From the ground up.</h2></div><p>Materials for your build. Transport to your site. Services to help the work move forward.</p></div>
<?php require __DIR__ . '/../partials/service-summary.php'; ?>
</section>

<section class="content-section content-split"><div><p class="eyebrow">About ONZIL</p><h2>Supply, transport and service. Working together.</h2></div><div><p>ONZIL LIMITED supplies construction materials and provides transport and site services for individual and commercial projects in Kenya.</p><p>Whether you are building a home, working as a fundi or coordinating a larger development, tell us what the job needs.</p><a href="<?= e(site_url($config, '/about-us')) ?>">Get to know ONZIL <span aria-hidden="true">&#8594;</span></a></div></section>
<section class="content-section"><p class="eyebrow">Why choose ONZIL</p><h2>Dependable support for your build.</h2><div class="value-grid">
<article><h3>Quality materials</h3><p>Discuss the materials and specifications your project needs.</p></article>
<article><h3>Reliable transport</h3><p>Plan material movement around the destination and site access.</p></article>
<article><h3>Clear communication</h3><p>Understand the quotation and agree on the next steps.</p></article>
<article><h3>Dependable service</h3><p>Coordinate supply, delivery and site requirements with ONZIL.</p></article>
</div></section>
<?php require __DIR__ . '/../partials/process.php'; require __DIR__ . '/../partials/service-areas.php'; ?>
<?php if ($allPhotos = verified_photos($business)): ?><section class="content-section"><h2>ONZIL in pictures</h2><?php $photos = array_slice($allPhotos, 0, 3); require __DIR__ . '/../partials/photo-grid.php'; ?><a href="<?= e(site_url($config, '/gallery')) ?>">Explore the Gallery</a></section><?php endif; ?>
<section class="content-section"><p class="eyebrow">A few useful answers</p><h2>Planning your next step?</h2><?php $faqs = array_slice($business['faqs'], 0, 4); require __DIR__ . '/../partials/faq-list.php'; ?><p><a href="<?= e(site_url($config, '/faqs')) ?>">Read all FAQs <span aria-hidden="true">&#8594;</span></a></p></section>
<?php $testimonials = array_filter($business['testimonials'], static fn(array $item): bool => ($item['approved'] ?? false) === true && !empty($item['quote']) && !empty($item['name'])); if ($testimonials): ?>
<section class="content-section"><h2>From our customers</h2><div class="value-grid">
<?php foreach ($testimonials as $item): ?><figure><blockquote><p><?= e($item['quote']) ?></p></blockquote><figcaption><?= e($item['name']) ?></figcaption></figure><?php endforeach; ?>
</div></section><?php endif; ?>
<?php require __DIR__ . '/../partials/cta.php'; ?>
