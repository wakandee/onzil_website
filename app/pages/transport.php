<p class="eyebrow">Moving materials. Supporting site work.</p><h1>Transport and Equipment</h1>
<p class="lead">Discuss transport, excavation, loading and concrete work with ONZIL. We review the destination and site requirements before confirming arrangements.</p>
<section class="content-section"><h2>Services for your site</h2>
<?php $services = array_values(array_filter($business['services'], static fn(array $service): bool =>
in_array($service['id'], ['transport-tippers', 'excavation-loading', 'mixer-vibrator', 'formwork'], true)));
require __DIR__ . '/../partials/service-list.php'; ?>
</section>
<section class="content-section"><h2>What affects the quotation?</h2><dl class="detail-grid">
<div><dt>Material and quantity</dt><dd>What needs to be moved and the approximate amount, if known.</dd></div>
<div><dt>Distance and destination</dt><dd>The delivery location, route and site conditions.</dd></div>
<div><dt>Site access</dt><dd>Gate width, approach roads, turning space, ground conditions and unloading access.</dd></div>
<div><dt>Work and duration</dt><dd>The task, expected duration and the equipment or support required.</dd></div>
</dl></section>
<aside class="info-panel"><h2>Confirm the arrangements first</h2><p>Tell us your preferred timing and describe the work. Equipment availability, specifications, service arrangements and any operator requirements are confirmed in your quotation.</p><p>Do not assume a vehicle or machine can access the site before discussing restrictions with ONZIL.</p></aside>
<?php require __DIR__ . '/../partials/cta.php'; ?>
