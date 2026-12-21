<div class="photo-grid">
<?php foreach ($photos as $photo): $image = local_image($photo['src']); ?>
<figure><a class="gallery-image" href="<?= e(site_url($config, $photo['src'])) ?>" data-caption="<?= e($photo['caption']) ?>" aria-label="<?= e('View photo: ' . $photo['caption']) ?>"><img srcset="<?= e(responsive_image_srcset($config, $photo['src'])) ?>" sizes="auto, (min-width: 1024px) 380px, calc(100vw - 40px)" src="<?= e(site_url($config, $photo['src'])) ?>" alt="<?= e($photo['alt']) ?>" width="<?= $image['width'] ?>" height="<?= $image['height'] ?>" loading="lazy" decoding="async"></a><figcaption><?= e($photo['caption']) ?></figcaption></figure>
<?php endforeach; ?>
</div>
