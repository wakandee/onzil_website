<?php
$detailServiceId = $page[3];
$detail = $business['service_pages'][$detailServiceId];
$detailService = enquiry_service($business, $detailServiceId);
$detailEnquiry = site_url($config, '/contact') . '?service=' . rawurlencode($detailServiceId);
$detailWhatsapp = whatsapp_url($business, 'Hello ONZIL, I would like a quote for ' . $detailService['name']);
?>
<?php require __DIR__ . '/../partials/breadcrumbs.php'; ?>

<section class="service-intro" aria-labelledby="service-title">
<div class="service-intro-copy">
<p class="eyebrow"><?= e($detailService['category']) ?></p>
<h1 id="service-title"><?= e($detail['heading']) ?></h1>
<p class="lead"><?= e($detail['intro']) ?></p>
<div class="contact-links">
<a class="button" href="<?= e($detailEnquiry) ?>" aria-label="<?= e('Request a quote for ' . $detailService['name']) ?>">Enquire About This Service</a>
<?php if ($detailWhatsapp): ?><a class="button secondary" href="<?= e($detailWhatsapp) ?>" aria-label="<?= e('WhatsApp ONZIL about ' . $detailService['name']) ?>">Discuss on WhatsApp</a><?php endif; ?>
<?php if ($detailPhone = contact_number($business['phone'])): ?><a class="service-call" href="tel:<?= e($detailPhone) ?>">Call ONZIL</a><?php endif; ?>
</div>
</div>
<?php if (($detailImage = local_image($detailService['image'] ?? '')) && !empty($detailService['image_alt'])): ?>
<figure class="service-intro-photo">
<img src="<?= e(site_url($config, $detailService['image'])) ?>" srcset="<?= e(responsive_image_srcset($config, $detailService['image'])) ?>" sizes="(min-width: 1220px) 507px, (min-width: 1024px) calc((100vw - 80px) / 2.25), calc(100vw - 40px)" alt="<?= e($detailService['image_alt']) ?>" width="<?= $detailImage['width'] ?>" height="<?= $detailImage['height'] ?>" loading="eager" decoding="async">
<figcaption class="photo-caption"><?= e($detailService['image_caption'] ?? 'Illustrative service image. Availability and arrangements are confirmed for your enquiry.') ?></figcaption>
</figure>
<?php endif; ?>
</section>

<div class="service-detail-layout">
<div class="service-detail-copy">
<?php foreach ($detail['sections'] as $section): ?>
<section class="content-section"><h2><?= e($section['heading']) ?></h2>
<?php foreach ($section['paragraphs'] as $paragraph): ?><p><?= e($paragraph) ?></p><?php endforeach; ?>
</section>
<?php endforeach; ?>
<section class="content-section"><h2>Typical applications</h2><ul>
<?php foreach ($detailService['applications'] as $application): ?><li><?= e($application) ?></li><?php endforeach; ?>
</ul></section>
</div>
<aside class="service-enquiry-details" aria-labelledby="enquiry-details-title">
<h2 id="enquiry-details-title">What to include in your enquiry</h2><ul>
<?php foreach ($detail['enquiry_details'] as $detailItem): ?><li><?= e($detailItem) ?></li><?php endforeach; ?>
</ul><p>Share your site location in the Kisii area so ONZIL can confirm availability and arrangements.</p>
<p><a href="<?= e(site_url($config, '/delivery-and-site-preparation')) ?>">Plan your delivery or site service</a> with the enquiry checklist.</p>
<a class="button" href="<?= e($detailEnquiry) ?>">Start Your Enquiry</a>
</aside>
</div>

<?php require __DIR__ . '/../partials/videos.php'; ?>
<section class="content-section" aria-labelledby="service-faqs-title"><h2 id="service-faqs-title">Questions about <?= e(lcfirst($detailService['name'])) ?></h2>
<?php $faqs = $detail['faqs']; require __DIR__ . '/../partials/faq-list.php'; ?>
</section>
<?php $relatedServiceId = $detailServiceId; require __DIR__ . '/../partials/related-services.php'; ?>
