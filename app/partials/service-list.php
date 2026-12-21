<?php
$serviceImageSizes = 'auto, (min-width: 1280px) ' . match (count($services)) {
    4 => '280px', 3 => '380px', default => '580px',
} . ', (min-width: 640px) calc((100vw - 60px) / 2), calc(100vw - 40px)';
?>
<div class="service-grid service-grid-<?= count($services) ?>">
<?php foreach ($services as $service):
$icon = match ($service['category']) {
    'Transport and Site Services' => '<path d="M3 7h14v13H3zM17 12h5l4 5v3h-9M6 7V4h8v3"/><circle cx="8" cy="21" r="3"/><circle cx="22" cy="21" r="3"/>',
    'Equipment and Formwork' => '<path d="M5 5h22v22H5zM5 12h22M12 5v22M20 12v15M5 20h22"/>',
    default => '<path d="M3 7h26v18H3zM3 16h26M12 7v9M22 7v9M8 16v9M19 16v9"/>',
};
?>
<article class="service-card" id="<?= e($service['id']) ?>">
<?php $serviceImage = local_image($service['image']); if ($serviceImage && !empty($service['image_alt'])): ?>
<img class="service-photo" src="<?= e(site_url($config, $service['image'])) ?>" srcset="<?= e(responsive_image_srcset($config, $service['image'])) ?>" sizes="<?= e($serviceImageSizes) ?>" alt="<?= e($service['image_alt']) ?>" width="<?= $serviceImage['width'] ?>" height="<?= $serviceImage['height'] ?>" loading="lazy" decoding="async">
<?php else: ?><div class="service-symbol" aria-hidden="true"><svg width="40" height="40" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><?= $icon ?></svg></div>
<?php endif; ?>

<h3><?= e($service['name']) ?></h3>
<p><?= e($service['description']) ?></p>
<?php if ($applications = clean_text_list($service['applications'] ?? [])): ?><details class="service-applications"><summary>Typical applications</summary><ul><?php foreach ($applications as $application): ?><li><?= e($application) ?></li><?php endforeach; ?></ul><?php if ($serviceImage && !empty($service['image_caption'])): ?><p class="photo-caption"><?= e($service['image_caption']) ?></p><?php endif; ?></details><?php endif; ?>
<?php foreach (['specifications' => 'Confirmed specifications', 'equipment_arrangements' => 'Confirmed arrangements'] as $key => $label): if ($items = clean_text_list($business[$key][$service['id']] ?? [])): ?><div class="service-applications"><p><?= e($label) ?></p><ul><?php foreach ($items as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul></div><?php endif; endforeach; ?>
<div class="card-actions">
<?php if ($detailPath = service_page_path($business, $service['id'])): ?><a class="service-detail-link" href="<?= e(site_url($config, $detailPath)) ?>" aria-label="<?= e('Details for ' . $service['name']) ?>">Details</a><?php endif; ?>
<a aria-label="<?= e('Request a quote for ' . $service['name']) ?>" class="service-quote" href="<?= e(site_url($config, '/contact') . '?service=' . rawurlencode($service['id'])) ?>">Request a Quote <span aria-hidden="true">&#8599;</span></a>
</div>
</article>
<?php endforeach; ?>
</div>
