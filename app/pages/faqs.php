<p class="eyebrow">Before you order</p><h1>Frequently Asked Questions</h1>
<p class="lead">Practical answers to help you describe your requirements and plan your next delivery or service.</p>
<?php $faqs = $business['faqs']; require __DIR__ . '/../partials/faq-list.php'; ?>
<p class="content-section">Availability, costs and timelines are confirmed in the quotation. Have another question? <a href="<?= e(site_url($config, '/contact')) ?>">Contact ONZIL</a>.</p>
<?php require __DIR__ . '/../partials/cta.php'; ?>
