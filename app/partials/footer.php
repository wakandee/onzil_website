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
<p class="copyright">&copy; <?= date('Y') ?> <?= e($business['name']) ?></p>
</div>
</footer>
<?php require __DIR__ . '/contact-controls.php'; ?>
</body>
</html>
