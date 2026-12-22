<?php
$slug = $page[3];
[$caption, $seconds, $related] = $business['videos'][$slug] ?? $business['supporting_clips'][$slug];
$base = site_url($config, '/assets/videos/' . $slug);
require __DIR__ . '/../partials/breadcrumbs.php';
?>
<article class="watch-page">
<h1><?= e($page[0]) ?></h1>
<div class="watch-layout">
<div class="film-grid">
<video controls playsinline preload="none" poster="<?= e($base) ?>.webp" aria-label="<?= e($caption) ?>">
<source src="<?= e($base) ?>.mp4" type="video/mp4">
<a href="<?= e($base) ?>.mp4">Open video</a>
</video>
</div>
<div>
<p class="eyebrow"><?= (int)$seconds ?> seconds &middot; Silent video</p>
<p class="lead"><?= e($page[2]) ?></p>
<a class="button" href="<?= e(site_url($config, '/contact') . '?service=' . rawurlencode($related[0])) ?>">Request a Quote &#8599;</a>
<h2>Related services</h2>
<ul>
<?php foreach ($related as $id): if (!($target = service_page_path($business, $id))) continue; ?>
<li><a href="<?= e(site_url($config, $target)) ?>"><?= e(enquiry_service($business, $id)['name']) ?></a></li>
<?php endforeach; ?>
</ul>
<a href="<?= e(site_url($config, '/gallery')) ?>">View all videos &#8594;</a>
</div>
</div>
</article>
