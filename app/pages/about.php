<p class="eyebrow">Built around your project</p><h1>About <?= e($business['name']) ?></h1>
<p class="lead"><?= e($business['tagline']) ?></p>
<div class="content-split"><div><h2>Dependable supply and site support</h2><p>ONZIL LIMITED supplies construction materials and provides transport and site services for individual and commercial projects in the Kisii area.</p><p>We work with homeowners, fundis, contractors, developers and commercial project managers who need materials and practical support for their builds. <a href="<?= e(site_url($config, '/materials-and-services')) ?>">Explore our materials and services</a>, then tell us your site location and what the project needs.</p></div><div class="info-panel"><h2>Our mission</h2><p>To provide quality materials, reliable transport and dependable service for individual and commercial construction projects.</p></div></div>
<section class="content-section"><h2>What guides our work</h2><div class="value-grid">
<article><h3>Quality</h3><p>Understand the material requirements and confirm the specifications needed for the job.</p></article>
<article><h3>Reliability</h3><p>Agree on supply, transport and service arrangements before work proceeds.</p></article>
<article><h3>Honest pricing</h3><p>Explain the quotation based on the material, quantity, destination and site requirements.</p></article>
<article><h3>Timely delivery</h3><p>Plan delivery around confirmed availability, site access and an agreed schedule.</p></article>
</div></section>
<?php require __DIR__ . '/../partials/service-areas.php'; require __DIR__ . '/../partials/process.php'; require __DIR__ . '/../partials/cta.php'; ?>
