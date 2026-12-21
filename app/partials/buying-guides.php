<?php
$reading = $business['buying_guides'] ?? [];
if (isset($relatedServiceId)) {
    $reading = array_filter($reading, static fn($item) => in_array($relatedServiceId, $item['services'], true));
}
if ($reading): ?>
<section class="content-section buying-links" id="buying-guides" aria-labelledby="buying-title">
<p class="eyebrow">Before you order</p>
<h2 id="buying-title">Buying guides for Kisii projects</h2>
<ul class="related-service-links">
<?php foreach ($reading as $slug => $entry): ?>
<li><a href="<?= e(site_url($config, '/guides/' . $slug)) ?>"><?= e($entry['label']) ?><span aria-hidden="true">&#8594;</span></a></li>
<?php endforeach; ?>
</ul>
</section>
<?php endif; ?>
