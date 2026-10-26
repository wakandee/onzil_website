<?php
$selected = null;
$serviceId = is_string($_GET['service'] ?? null) ? $_GET['service'] : '';
foreach ($business['services'] as $service) {
    if ($service['id'] === $serviceId) { $selected = $service; break; }
}
?>
<p class="eyebrow">Start a conversation</p><h1>Contact and Request a Quote</h1>
<p class="lead">Tell us what you need for your project.</p>
<p>Send your requirements for a quotation, or speak to us directly by phone or WhatsApp.</p>
<div class="contact-layout">
<?php require __DIR__ . '/../partials/enquiry-form.php'; ?>
<aside class="contact-sidebar" aria-labelledby="direct-contact-title">
<h2 id="direct-contact-title">Speak to ONZIL</h2>
<?php require __DIR__ . '/../partials/contact-links.php'; ?>
<div class="info-panel"><h2>Helpful details</h2><ul><li>Material or service needed</li><li>Approximate quantity, if known</li><li>Delivery town and site location</li><li>Preferred timing and access restrictions</li></ul><p>Unsure about quantities? Describe your project and ask for guidance.</p></div>
<?php if (trim($business['address']) !== ''): ?><section class="content-section"><h2>Address</h2><p><?= e($business['address']) ?></p></section><?php endif; ?>
<?php if (trim($business['yard_location']) !== ''): ?><section class="content-section"><h2>Yard location</h2><p><?= e($business['yard_location']) ?></p></section><?php endif; ?>
<?php if (($business['address'] !== '' || $business['yard_location'] !== '') && ($map = safe_external_url($business['map_url']))): ?><p><a class="button secondary" href="<?= e($map) ?>" rel="noopener noreferrer">View location on map</a></p><?php endif; ?>
<?php $hours = clean_text_list($business['business_hours']); if ($hours): ?><section class="content-section"><h2>Business hours</h2><ul><?php foreach ($hours as $hour): ?><li><?= e($hour) ?></li><?php endforeach; ?></ul></section><?php endif; ?>
<?php require __DIR__ . '/../partials/service-areas.php'; require __DIR__ . '/../partials/social-links.php'; ?>
<?php if (($business['payment_information']['approved'] ?? false) === true && ($payment = clean_text_list($business['payment_information']['details'] ?? []))): ?>
<section class="content-section"><h2>Payment arrangements</h2><ul><?php foreach ($payment as $detail): ?><li><?= e($detail) ?></li><?php endforeach; ?></ul></section>
<?php endif; ?>
</aside>
</div>
<p class="muted">Availability, delivery charges and timelines are confirmed when we respond. <a href="<?= e(site_url($config, '/privacy')) ?>">Read our Privacy Notice</a>.</p>
