<?php $areas = clean_text_list($business['service_areas']); if ($areas): ?>
<section class="content-section"><h2>Service areas</h2><ul class="area-list">
<?php foreach ($areas as $area): ?><li><?= e($area) ?></li><?php endforeach; ?>
</ul><p>Don't see your area? Contact us to confirm delivery.</p></section>
<?php endif; ?>
