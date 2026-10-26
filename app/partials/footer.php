</main>
<footer class="site-footer">
<div class="container">
<div class="footer-grid">
<div><p class="brand"><?= e($business['name']) ?></p><p><?= e($business['tagline']) ?></p><p class="footer-intro">Construction materials, transport and site services for your next project.</p></div>
<div><h2>Explore</h2><nav class="footer-navigation" aria-label="Footer navigation">
<?php foreach (routes($business) as $route => $item): ?>
<a href="<?= e(site_url($config, $route)) ?>"><?= navigation_icon($route) ?><span><?= e($item[0]) ?></span></a>
<?php endforeach; ?>
</nav></div>
<div><h2>Let's talk about your project</h2><?php require __DIR__ . '/contact-links.php'; require __DIR__ . '/social-links.php'; ?></div>
</div>
<details class="photo-credits"><summary>Photo credits</summary>
<p>Service photos are illustrative. They do not show ONZIL-owned projects, stock or equipment.</p>
<ul><?php foreach (json_decode(file_get_contents(__DIR__ . '/../config/photo-credits.json'), true, 512, JSON_THROW_ON_ERROR) as $credit): ?>
<li><a href="<?= e($credit['source']) ?>" rel="noopener noreferrer"><?= e($credit['title']) ?></a> &mdash; <?= e($credit['author']) ?>. <a href="<?= e($credit['license_url']) ?>" rel="noopener noreferrer"><?= e($credit['license']) ?></a>. <?= e($credit['changes']) ?></li>
<?php endforeach; ?></ul></details>
<p class="copyright">&copy; <?= date('Y') ?> <?= e($business['name']) ?></p>
</div>
</footer>
<?php require __DIR__ . '/contact-controls.php'; ?>
</body>
</html>
