<p class="eyebrow">Construction materials &amp; site support</p>
<h1>Materials and Services</h1>
<p class="lead">Looking for building stones in Kenya, sand, ballast or materials for the next stage? Find the supplies and site services your project needs.</p>
<nav class="service-jump-links" aria-label="Service categories">
<?php foreach (array_unique(array_column($business['services'], 'category')) as $category): ?>
<a href="#<?= e(strtolower(str_replace(' ', '-', $category))) ?>"><?= e($category) ?></a>
<?php endforeach; ?>
</nav>
<aside class="info-panel"><h2>How quotations work</h2><p>We don't list prices online. Costs depend on the material, quantity, delivery location, transport needs and site access. Send us your details and we will send you a quotation.</p></aside>
<?php require __DIR__ . '/../partials/service-groups.php'; ?>
<p>Planning a lorry or tipper load? Tell us the material and destination. The suitable load, availability and delivery arrangements are confirmed when we respond.</p>
<?php require __DIR__ . '/../partials/cta.php'; ?>
