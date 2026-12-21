<p class="eyebrow">Moving materials. Supporting site work.</p><h1>Transport and Equipment</h1>
<p class="lead">Discuss transport, excavation, loading and concrete work in the Kisii area with ONZIL. Share the town or nearby landmark, site access and preferred timing so we can review arrangements.</p>
<aside class="info-panel" aria-labelledby="transport-trucks-title"><h2 id="transport-trucks-title">Isuzu FVZ and Isuzu FVR90 tipper truck hire</h2><p>Enquire about construction transport and material deliveries in the Kisii area. Availability and truck suitability are confirmed after reviewing your requirements.</p><a href="<?= e(site_url($config, '/tipper-truck-hire')) ?>">View the trucks and enquire by model</a></aside>
<nav class="service-jump-links" aria-label="Transport and equipment categories">
<a href="#transport-loading">Transport and loading</a>
<a href="#concrete-formwork">Concrete and formwork</a>
<a href="#site-access">Site access checklist</a>
</nav>
<section class="service-category" id="transport-loading"><h2>Transport and loading</h2>
<p>Move materials to your site and arrange support for excavation and loading.</p>
<?php $services = array_values(array_filter($business['services'], static fn(array $service): bool =>
in_array($service['id'], ['transport-tippers', 'excavation-loading'], true)));
require __DIR__ . '/../partials/service-list.php'; ?>
</section>
<section class="service-category" id="concrete-formwork"><h2>Concrete and formwork</h2>
<p>Discuss mixing, compaction and shuttering requirements for your concrete work.</p>
<?php $services = array_values(array_filter($business['services'], static fn(array $service): bool =>
in_array($service['id'], ['mixer-vibrator', 'formwork'], true)));
require __DIR__ . '/../partials/service-list.php'; ?>
</section>
<section class="content-section access-checklist" id="site-access" aria-labelledby="access-title">
<p class="eyebrow">Before a vehicle arrives</p><h2 id="access-title">Check your site access</h2>
<ul class="access-grid">
<li><strong>Approach road</strong><span>Describe narrow sections, steep slopes and rough or soft ground.</span></li>
<li><strong>Gate and clearance</strong><span>Mention restricted entrances, overhead cables and low branches.</span></li>
<li><strong>Turning space</strong><span>Tell us about limited room to manoeuvre or reverse.</span></li>
<li><strong>Unloading area</strong><span>Describe the ground and where materials should be placed.</span></li>
</ul>
<p>Share any restrictions when requesting a quote so access can be reviewed before delivery.</p>
<p>For the full enquiry checklist and questions to confirm before booking, <a href="<?= e(site_url($config, '/delivery-and-site-preparation') . '#delivery-access') ?>">read the delivery and site preparation guide</a>.</p>
</section>
<section class="content-section"><h2>What affects the quotation?</h2><dl class="detail-grid">
<div><dt>Material and quantity</dt><dd>What needs to be moved and the approximate amount, if known.</dd></div>
<div><dt>Distance and destination</dt><dd>The delivery location, route and site conditions.</dd></div>
<div><dt>Site access</dt><dd>Gate width, approach roads, turning space, ground conditions and unloading access.</dd></div>
<div><dt>Work and duration</dt><dd>The task, expected duration and the equipment or support required.</dd></div>
</dl></section>
<?php require __DIR__ . '/../partials/videos.php'; ?>
<aside class="info-panel"><h2>Confirm the arrangements first</h2><p>Tell us your preferred timing and describe the work. Equipment availability, specifications, service arrangements and any operator requirements are confirmed in your quotation.</p><p>Do not assume a vehicle or machine can access the site before discussing restrictions with ONZIL.</p></aside>
<?php require __DIR__ . '/../partials/cta.php'; ?>
