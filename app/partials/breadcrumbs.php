<?php $breadcrumbs = \Onzil\Seo::breadcrumbs($config, $path); if ($breadcrumbs): ?>
<nav class="breadcrumbs" aria-label="Breadcrumb"><ol>
<?php foreach ($breadcrumbs as $position => $crumb): ?>
<li><?php if ($position === array_key_last($breadcrumbs)): ?><span aria-current="page"><?= e($crumb['name']) ?></span><?php else: ?><a href="<?= e(site_url($config, $crumb['path']) . (isset($crumb['fragment']) ? '#' . $crumb['fragment'] : '')) ?>"><?= e($crumb['name']) ?></a><?php endif; ?></li>
<?php endforeach; ?>
</ol></nav>
<?php endif; ?>
