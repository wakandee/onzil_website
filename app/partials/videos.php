<?php
$clips = action_videos($business);
$context = $page[1] ?? '';
if (in_array($context, ['gallery', 'truck-hire', 'transport'], true)) {
    $extraClips = action_videos(['videos' => $business['supporting_clips'] ?? []]);
    if ($context === 'gallery') {
        $clips += $extraClips;
    } else {
        $featured = $context === 'truck-hire' ? 'tipper-walkaround' : 'tipper-on-site';
        $clips = array_slice(array_intersect_key($extraClips, [$featured => true]) + $clips, 0, 3, true);
    }
}
if (isset($detailServiceId) && ($page[1] ?? 'service-detail') === 'service-detail') {
    $clips = array_filter($clips, static fn($clip) => in_array($detailServiceId, $clip[2], true));
}
if ($clips): ?>
<section class="content-section action-films" aria-labelledby="films-title">
<p class="eyebrow">ONZIL in action</p>
<h2 id="films-title"><?= count($clips) === 1 ? 'On site' : (isset($extraClips) ? 'Tipper trucks on site' : 'Loading and delivery') ?></h2>
<?php if (count($clips)>1): ?><div class="clip-controls" hidden><button type="button" aria-label="Previous video">&#8592;</button><span aria-live="polite">1 / <?= count($clips) ?></span><button type="button" aria-label="Next video">&#8594;</button></div><?php endif; ?>
<div class="film-grid">
<?php foreach ($clips as $slug => [$description, $duration]):
    $base = site_url($config, '/assets/videos/' . $slug); ?>
<figure>
<video loading="lazy" controls playsinline preload="none" poster="<?= e($base) ?>.webp" aria-label="<?= e($description) ?>">
<source src="<?= e($base) ?>.mp4" type="video/mp4">
<a href="<?= e($base) ?>.mp4">Watch video</a>
</video>
<figcaption><strong><?php if (isset($business['video_pages'][$slug])): ?><a href="<?= e(site_url($config, '/gallery/' . $slug)) ?>"><?= e($description) ?></a><?php else: ?><?= e($description) ?><?php endif; ?></strong><small><?= e($duration) ?> s · Silent</small><?php if (($page[1] ?? '') === 'gallery' && ($target = service_page_path($business, $clips[$slug][2][0] ?? ''))): ?>
<a href="<?= e(site_url($config, $target)) ?>"><?= e(enquiry_service($business, $clips[$slug][2][0])['name']) ?> &#8594;</a>
<?php endif; ?></figcaption>
</figure>
<?php endforeach; ?>
</div>
<?php if (($page[1] ?? '') !== 'gallery'): ?><a href="<?= e(site_url($config, '/gallery')) ?>">View gallery &#8594;</a><?php endif; ?>
</section>
<?php endif; ?>
