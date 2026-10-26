<?php
$selected = null;
$serviceId = is_string($_GET['service'] ?? null) ? $_GET['service'] : '';
foreach ($business['services'] as $service) {
    if ($service['id'] === $serviceId) { $selected = $service; break; }
}
?>
<p class="eyebrow">Start a conversation</p><h1>Contact and Request a Quote</h1>
<p class="lead">Tell us what you need for your project.</p>
<p>Share your name, phone number, email if you wish, and a short description of the materials or services you need. ONZIL reviews your requirements and sends your quotation directly by phone, WhatsApp or email.</p>
<?php require __DIR__ . '/../partials/enquiry-form.php'; ?>
<?php require __DIR__ . '/../partials/contact-links.php'; ?>
<aside class="info-panel"><h2>What to tell us</h2><p>Tell us what you need, the quantity if you know it, and where it should be delivered. Include your preferred timing and any site access restrictions.</p><p>Not sure about the quantity? Describe your project and we will guide you.</p></aside>
<?php if (trim($business['address']) !== ''): ?><section class="content-section"><h2>Address</h2><p><?= e($business['address']) ?></p></section><?php endif; ?>
<?php if (trim($business['yard_location']) !== ''): ?><section class="content-section"><h2>Yard location</h2><p><?= e($business['yard_location']) ?></p></section><?php endif; ?>
<?php if (($business['address'] !== '' || $business['yard_location'] !== '') && ($map = safe_external_url($business['map_url']))): ?><p><a class="button secondary" href="<?= e($map) ?>" rel="noopener noreferrer">View location on map</a></p><?php endif; ?>
<?php $hours = clean_text_list($business['business_hours']); if ($hours): ?><section class="content-section"><h2>Business hours</h2><ul><?php foreach ($hours as $hour): ?><li><?= e($hour) ?></li><?php endforeach; ?></ul></section><?php endif; ?>
<?php require __DIR__ . '/../partials/service-areas.php'; require __DIR__ . '/../partials/social-links.php'; ?>
<?php if (($business['payment_information']['approved'] ?? false) === true && ($payment = clean_text_list($business['payment_information']['details'] ?? []))): ?>
<section class="content-section"><h2>Payment arrangements</h2><ul><?php foreach ($payment as $detail): ?><li><?= e($detail) ?></li><?php endforeach; ?></ul></section>
<?php endif; ?>
<p class="muted">Availability, delivery charges and timelines are confirmed when we respond. <a href="<?= e(site_url($config, '/privacy')) ?>">Read our Privacy Notice</a>.</p>
