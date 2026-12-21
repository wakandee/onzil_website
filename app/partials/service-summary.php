<?php
$summaryGroups = [];
foreach ($business['services'] as $entry) { $summaryGroups[$entry['category']][] = $entry; }
?>
<div class="service-summary-grid">
<?php foreach ($summaryGroups as $category => $entries): ?>
<article class="service-summary">
<?php $cover = $entries[0]; if ($size = local_image($cover['image'])): ?>
<a class="group-photo" href="<?= e(site_url($config, service_page_path($business, $cover['id']))) ?>" aria-label="<?= e($cover['name']) ?>"><img srcset="<?= e(responsive_image_srcset($config, $cover['image'])) ?>" sizes="auto, (min-width: 1024px) 380px, calc(100vw - 40px)" src="<?= e(site_url($config, $cover['image'])) ?>" alt="<?= e($cover['image_alt']) ?>" loading="lazy" decoding="async" width="<?= $size['width'] ?>" height="<?= $size['height'] ?>"></a>
<?php endif; ?>
<h3><?= e($category) ?></h3>
<ul>
<?php foreach ($entries as $entry): ?>
<?php $entryPath = service_page_path($business, $entry['id']); ?>
<li><a href="<?= e($entryPath ? site_url($config, $entryPath) : site_url($config, '/materials-and-services') . '#' . $entry['id']) ?>"><?= e($entry['name']) ?></a></li>
<?php endforeach; ?>
</ul>
<a class="service-quote" href="<?= e(site_url($config, '/materials-and-services') . '#' . $entries[0]['id']) ?>">Explore services <span aria-hidden="true">&#8594;</span></a>
</article>
<?php endforeach; ?>
</div>
