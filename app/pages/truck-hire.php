<?php if (isset($path)): require __DIR__ . '/../partials/breadcrumbs.php'; endif; ?>
<p class="eyebrow">Construction material transport</p>
<h1>Tipper Truck Hire in the Kisii Area</h1>
<p class="lead">Enquire about Isuzu FVZ and Isuzu FVR90 tipper truck hire with ONZIL LIMITED.</p>
<p>Discuss moving sand, ballast, murram, building stones and other construction materials. Tell us the material, collection point, destination and preferred date so we can review the transport requirements.</p>
<div class="contact-links">
<?php if ($truckPhone = contact_number($business['phone'])): ?><a class="button" href="tel:<?= e($truckPhone) ?>">Call <?= e(display_phone($truckPhone)) ?></a><?php endif; ?>
<a class="button secondary" href="<?= e(site_url($config, '/contact') . '?service=transport-tippers') ?>">Enquire About Truck Hire</a>
</div>

<section class="content-section" aria-labelledby="truck-models-title">
<p class="eyebrow">Choose a model for your enquiry</p><h2 id="truck-models-title">Isuzu tipper trucks</h2>
<div class="truck-grid">
<?php foreach ($business['trucks'] as $truck):
    $truckEnquiry = site_url($config, '/contact') . '?' . http_build_query(['service' => 'transport-tippers', 'truck' => $truck['id']]);
    $truckWhatsapp = whatsapp_url($business, 'Hello ONZIL, I would like to enquire about ' . $truck['name'] . ' hire.');
?>
<article class="truck-card" id="<?= e($truck['id']) ?>">
<p class="eyebrow">Tipper truck hire</p><h3><?= e($truck['name']) ?></h3>
<?php if (($truckImage = local_image($truck['image'] ?? '')) && !empty($truck['image_alt'])): ?>
<figure class="truck-photo"><img src="<?= e(site_url($config, $truck['image'])) ?>" srcset="<?= e(responsive_image_srcset($config, $truck['image'])) ?>" sizes="auto, (min-width: 1220px) 528px, (min-width: 768px) calc((100vw - 164px) / 2), calc(100vw - 90px)" alt="<?= e($truck['image_alt']) ?>" width="<?= $truckImage['width'] ?>" height="<?= $truckImage['height'] ?>" loading="lazy" decoding="async"><?php if (!empty($truck['image_caption'])): ?><figcaption class="photo-caption"><?= e($truck['image_caption']) ?></figcaption><?php endif; ?></figure>
<?php endif; ?>
<p><?= e($truck['description']) ?></p>
<p class="muted">Availability, suitable load and hire arrangements are confirmed for your enquiry.</p>
<div class="contact-links">
<a class="button" href="<?= e($truckEnquiry) ?>" aria-label="<?= e('Enquire about ' . $truck['name'] . ' hire') ?>">Enquire About <?= e(str_replace(' tipper truck', '', $truck['name'])) ?></a>
<?php if ($truckWhatsapp): ?><a class="button secondary" href="<?= e($truckWhatsapp) ?>" data-analytics-service="transport-tippers" data-analytics-truck="<?= e($truck['id']) ?>" aria-label="<?= e('WhatsApp ONZIL about ' . $truck['name'] . ' hire') ?>">WhatsApp About This Truck</a><?php endif; ?>
</div>
</article>
<?php endforeach; ?>
</div>
</section>

<section class="content-section" aria-labelledby="truck-details-title">
<h2 id="truck-details-title">What to include in your truck hire enquiry</h2>
<p><a href="<?= e(site_url($config, '/delivery-and-site-preparation') . '#truck-and-equipment') ?>">Use the planning guide</a> to prepare your route, site and truck-hire questions.</p>
<ul class="access-grid">
<li><strong>Materials and quantity</strong><span>Describe what needs to be moved and the approximate quantity, if known.</span></li>
<li><strong>Collection and delivery</strong><span>Give the collection point, delivery town and site location.</span></li>
<li><strong>Preferred timing</strong><span>Share your preferred date and describe the work. Scheduling is confirmed when ONZIL responds.</span></li>
<li><strong>Site access</strong><span>Mention narrow entrances, slopes, soft ground, overhead restrictions and turning or unloading space.</span></li>
</ul>
<p><a href="<?= e(site_url($config, '/transport-and-equipment') . '#site-access') ?>">Read the site access checklist</a>.</p>
</section>

<section class="content-section faq-list" aria-labelledby="truck-faqs-title">
<h2 id="truck-faqs-title">Truck hire questions</h2>
<details><summary>Which tipper truck models can I enquire about?</summary><p>You can enquire about Isuzu FVZ and Isuzu FVR90 tipper truck hire. Use a model enquiry button to start an editable message, or contact ONZIL to discuss which truck suits your requirements.</p></details>
<details><summary>What capacity and hire arrangements apply?</summary><p>Ask ONZIL to confirm the suitable load, truck specifications, availability and any operator or fuel arrangements for your work. These details are confirmed per enquiry.</p></details>
<details><summary>Where is truck hire available?</summary><p>ONZIL serves the Kisii area. Share your collection and delivery locations so we can confirm arrangements for your route and site.</p></details>
<details><summary>How do I request a truck hire quotation?</summary><p>Choose a truck model and describe the material, approximate quantity, locations, preferred date and access restrictions. You can call or send these details on WhatsApp to discuss availability and a quotation.</p></details>
</section>

<section class="content-section" aria-labelledby="truck-related-title"><h2 id="truck-related-title">Materials and site services</h2>
<p>Explore <a href="<?= e(site_url($config, '/materials-and-services')) ?>">all nine ONZIL services</a>, including sand and ballast, building stones and bricks. For excavation, loading, concrete work and formwork, see <a href="<?= e(site_url($config, '/transport-and-equipment')) ?>">Transport and Equipment</a>.</p>
</section>
<?php require __DIR__ . '/../partials/videos.php'; ?>
<?php $relatedServiceId = 'transport-tippers'; require __DIR__ . '/../partials/related-services.php'; ?>
