<?php $areas = clean_text_list($business['service_areas']); if ($areas): ?>
<section class="content-section" id="service-areas"><h2>Service areas</h2><ul class="area-list">
<?php foreach ($areas as $area): ?><li><?= e($area) ?></li><?php endforeach; ?>
</ul><p>Share your town or nearby landmark, site location and access details. ONZIL will confirm delivery or service arrangements for your enquiry.</p></section>
<?php endif; ?>
