<?php if (gallery_videos($business)): ?>
<h1>Loading and delivery gallery</h1>
<p class="lead">Watch a tipper being loaded and unloading ballast and red soil. Take a closer look at the truck body and tailgate, then choose a service to request a quote for your site in the Kisii area.</p>
<?php require __DIR__ . '/../partials/videos.php'; ?>
<?php else: ?><h1>Gallery</h1><?php endif; ?>
<?php if (verified_photos($business)): ?>
<p class="lead">Photographs supplied and approved by ONZIL.</p>
<?php $photos = verified_photos($business); require __DIR__ . '/../partials/photo-grid.php'; ?>
<dialog class="photo-dialog" aria-labelledby="photo-caption">
<div class="photo-toolbar"><button type="button" data-photo-prev aria-label="Previous photo">&#8592;</button><button type="button" data-photo-next aria-label="Next photo">&#8594;</button><button type="button" data-photo-close>Close <span aria-hidden="true">&times;</span></button></div>
<img alt="" class="dialog-image"><p id="photo-caption" aria-live="polite"></p>
</dialog>
<?php endif; ?>
<?php require __DIR__ . '/../partials/cta.php'; ?>
