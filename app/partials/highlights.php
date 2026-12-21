<?php
$projects = array_filter($business['projects'] ?? [], static fn($x) =>
    ($x['approved'] ?? false) === true && !empty($x['title']) && !empty($x['location']) && local_image($x['image'] ?? ''));
$figures = array_filter($business['figures'] ?? [], static fn($x) =>
    ($x['approved'] ?? false) === true && !empty($x['label']) && isset($x['value']) && trim((string)$x['value']) !== '');
$guides = array_filter($business['guides'] ?? [], static fn($x) =>
    ($x['approved'] ?? false) === true && !empty($x['title']) && isset(routes($business)[$x['path'] ?? '']));
if ($projects): ?>
<section class="content-section"><h2>Recent deliveries</h2><div class="photo-grid">
<?php foreach ($projects as $job): $dims = local_image($job['image']); ?>
<figure><img srcset="<?= e(responsive_image_srcset($config, $job['image'])) ?>" sizes="auto, (min-width: 1024px) 380px, calc(100vw - 40px)" loading="lazy" width="<?= $dims['width'] ?>" height="<?= $dims['height'] ?>" src="<?= e(site_url($config,$job['image'])) ?>" alt="<?= e($job['alt'] ?? $job['title']) ?>"><figcaption><?= e($job['title']) ?> · <?= e($job['location']) ?></figcaption></figure>
<?php endforeach; ?></div></section><?php endif; ?>
<?php if ($figures): ?><section class="content-section"><h2>ONZIL in numbers</h2><div class="value-grid">
<?php foreach ($figures as $figure): ?><article><h3><?= e((string)$figure['value']) ?></h3><p><?= e($figure['label']) ?></p></article><?php endforeach; ?>
</div></section><?php endif; ?>
<?php if ($guides): ?><section class="content-section"><h2>Construction guides</h2><ul>
<?php foreach ($guides as $guide): ?><li><a href="<?= e(site_url($config,$guide['path'])) ?>"><?= e($guide['title']) ?></a></li><?php endforeach; ?>
</ul></section><?php endif; ?>
