<?php
$article = $business['buying_guides'][$page[3]];
$draftUrl = whatsapp_url($business, 'Hello ONZIL. ' . $article['draft']);
require __DIR__ . '/../partials/breadcrumbs.php';
?>
<article class="buying-guide">
<p class="eyebrow">Kisii buying guide</p>
<h1><?= e($article['heading']) ?></h1>
<p class="lead"><?= e($article['intro']) ?></p>
<div class="service-detail-layout">
<div>
<?php foreach ($article['sections'] as [$topic, $advice]): ?>
<section><h2><?= e($topic) ?></h2><p><?= e($advice) ?></p></section>
<?php endforeach; ?>
</div>
<aside class="service-enquiry-details">
<h2>Example enquiry</h2>
<blockquote><?= e($article['draft']) ?></blockquote>
<?php if ($draftUrl): ?>
<p>Replace the details in brackets before sending.</p>
<a class="button" href="<?= e($draftUrl) ?>">Edit in WhatsApp</a>
<?php endif; ?>
<h3>Choose a service</h3>
<ul>
<?php foreach ($article['services'] as $id):
    $service = enquiry_service($business, $id);
    $destination = service_page_path($business, $id);
    if (!$service || !$destination) continue; ?>
<li><a href="<?= e(site_url($config, $destination)) ?>"><?= e($service['name']) ?></a></li>
<?php endforeach; ?>
</ul>
<a href="<?= e(site_url($config, '/contact')) ?>">Contact ONZIL</a>
</aside>
</div>
<p><a href="<?= e(site_url($config, '/delivery-and-site-preparation')) ?>#buying-guides">See all buying guides</a></p>
</article>
