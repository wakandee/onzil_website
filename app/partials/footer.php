</main>
<footer class="site-footer">
<div class="container">
<div class="footer-grid">
<div><p class="brand"><?= e($business['name']) ?></p><p><?= e($business['tagline']) ?></p><p class="footer-intro">Construction materials, transport and site services for your next project.</p>
<?php if ($footerAreas = clean_text_list($business['service_areas'])): ?><p>Service area: <?= e(implode(', ', $footerAreas)) ?>. <a href="<?= e(site_url($config, '/contact') . '#service-areas') ?>">Discuss your site location</a>.</p><?php endif; ?>
<p><a href="<?= e(site_url($config, '/delivery-and-site-preparation')) ?>">Delivery and Site Preparation Guide</a></p></div>
<div><h2>Explore</h2><nav class="footer-navigation" aria-label="Footer navigation">
<?php foreach (navigation_routes($business) as $route => $item): ?>
<a href="<?= e(site_url($config, $route)) ?>"><?= navigation_icon($route) ?><span><?= e($route === '/contact' ? 'Contact' : ($labels[$route] ?? $item[0])) ?></span></a>
<?php endforeach; ?>
</nav></div>
<div><h2>Let's talk about your project</h2><?php require __DIR__ . '/contact-links.php'; require __DIR__ . '/social-links.php'; ?></div>
</div>
<details class="photo-credits"><summary>Photo credits</summary>
<p>Images illustrate the services offered. Materials, equipment and truck availability are confirmed for your enquiry.</p>
<ul><?php foreach (json_decode(file_get_contents(__DIR__ . '/../config/photo-credits.json'), true, 512, JSON_THROW_ON_ERROR) as $credit): ?>
<li><?php if ($creditSource = safe_external_url($credit['source'] ?? '')): ?><a href="<?= e($creditSource) ?>" rel="noopener noreferrer"><?= e($credit['title']) ?></a><?php else: ?><?= e($credit['title']) ?><?php endif; ?> &mdash; <?= e($credit['author']) ?>. <?php if ($creditLicense = safe_external_url($credit['license_url'] ?? '')): ?><a href="<?= e($creditLicense) ?>" rel="noopener noreferrer"><?= e($credit['license']) ?></a><?php else: ?><?= e($credit['license']) ?><?php endif; ?>. <?= e($credit['changes']) ?></li>
<?php endforeach; ?></ul></details>
<a class="to-top" href="#top">Back to top &#8593;</a><p class="copyright">&copy; <?= date('Y') ?> <?= e($business['name']) ?></p>
<?php if ($analytics['enabled'] ?? false): ?><p><button class="analytics-settings" type="button" data-analytics-settings aria-controls="analytics-consent" aria-expanded="false" hidden>Analytics preferences</button></p><?php endif; ?>
</div>
</footer>
<?php require __DIR__ . '/contact-controls.php'; ?>
<?php require __DIR__ . '/analytics-consent.php'; ?>
</body>
</html>
