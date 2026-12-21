<?php $relatedIds = $business['service_pages'][$relatedServiceId]['related'] ?? []; if ($relatedIds): ?>
<section class="content-section" aria-labelledby="related-services-title">
<h2 id="related-services-title">Related services</h2>
<ul class="related-service-links">
<?php foreach ($relatedIds as $relatedId):
    $relatedService = enquiry_service($business, $relatedId);
    $relatedPath = service_page_path($business, $relatedId);
    if (!$relatedService || !$relatedPath) { continue; }
?>
<li><a href="<?= e(site_url($config, $relatedPath)) ?>"><?= e($relatedService['name']) ?></a></li>
<?php endforeach; ?>
</ul>
<p><a href="<?= e(site_url($config, '/materials-and-services')) ?>">Explore all nine services</a>.</p>
</section>
<?php endif; ?>

<?php require __DIR__ . '/buying-guides.php'; ?>
