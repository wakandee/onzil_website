<?php
$summaryGroups = [];
foreach ($business['services'] as $entry) { $summaryGroups[$entry['category']][] = $entry; }
?>
<div class="service-summary-grid">
<?php foreach ($summaryGroups as $category => $entries): ?>
<article class="service-summary">
<h3><?= e($category) ?></h3>
<ul>
<?php foreach ($entries as $entry): ?>
<li><a href="<?= e(site_url($config, '/materials-and-services') . '#' . $entry['id']) ?>"><?= e($entry['name']) ?></a></li>
<?php endforeach; ?>
</ul>
<a class="service-quote" href="<?= e(site_url($config, '/materials-and-services') . '#' . $entries[0]['id']) ?>">Explore services <span aria-hidden="true">&#8594;</span></a>
</article>
<?php endforeach; ?>
</div>
