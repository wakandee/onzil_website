<p class="eyebrow">Before you order</p><h1>Frequently Asked Questions</h1>
<p class="lead">Practical answers to help you describe your requirements and plan your next delivery or service.</p>
<p>Preparing a materials or truck-hire enquiry? <a href="<?= e(site_url($config, '/delivery-and-site-preparation')) ?>">Use the delivery and site preparation guide</a> to gather the details and questions for ONZIL.</p>
<?php
$faqGroups = [];
foreach ($business['faqs'] as $faq) { $faqGroups[$faq['category'] ?? 'Ordering and quotations'][] = $faq; }
?>
<nav class="service-jump-links" aria-label="FAQ topics">
<?php foreach ($faqGroups as $category => $items): ?>
<a href="#faq-<?= e(strtolower(str_replace(' ', '-', $category))) ?>"><?= e($category) ?></a>
<?php endforeach; ?>
</nav>
<?php foreach ($faqGroups as $category => $faqs): ?>
<section class="faq-category" aria-labelledby="faq-<?= e(strtolower(str_replace(' ', '-', $category))) ?>">
<h2 id="faq-<?= e(strtolower(str_replace(' ', '-', $category))) ?>"><?= e($category) ?></h2>
<?php require __DIR__ . '/../partials/faq-list.php'; ?>
</section>
<?php endforeach; ?>
<p class="content-section">Availability, costs and timelines are confirmed in the quotation. Have another question? <a href="<?= e(site_url($config, '/contact')) ?>">Contact ONZIL</a>.</p>
<?php require __DIR__ . '/../partials/cta.php'; ?>
