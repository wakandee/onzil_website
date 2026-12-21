<div class="catalog-intro">
<div><p class="eyebrow">Kisii, Kenya</p>
<h1>Materials and Services</h1>
<p class="lead">Choose what you need for your site, from building materials to tipper hire and equipment.</p></div>
<aside><h2>How to get a quote</h2><p>Choose a service and tell us how much you need and where your site is. We’ll confirm availability and cost.</p></aside>
</div>
<nav class="service-jump-links" aria-label="Service categories">
<?php foreach (array_unique(array_column($business['services'], 'category')) as $category): ?>
<a href="#<?= e(strtolower(str_replace(' ', '-', $category))) ?>"><?= e($category) ?></a>
<?php endforeach; ?>
</nav>
<?php require __DIR__ . '/../partials/service-groups.php'; ?>
<p>Planning a lorry or tipper load? Tell us the material and destination. The suitable load, availability and delivery arrangements are confirmed when we respond.</p>
<p><a href="<?= e(site_url($config, '/delivery-and-site-preparation') . '#materials-list') ?>">Prepare your materials list and delivery details</a> before starting your enquiry.</p>
<?php require __DIR__ . '/../partials/videos.php'; ?>
<?php require __DIR__ . '/../partials/cta.php'; ?>
