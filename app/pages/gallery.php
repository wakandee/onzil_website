<p class="eyebrow">ONZIL in pictures</p><h1>Gallery</h1>
<p class="lead">Photographs supplied and approved by ONZIL.</p>
<?php $photos = verified_photos($business); require __DIR__ . '/../partials/photo-grid.php'; ?>
<dialog class="photo-dialog" aria-labelledby="photo-caption">
<div class="photo-toolbar"><button type="button" data-photo-prev aria-label="Previous photo">&#8592;</button><button type="button" data-photo-next aria-label="Next photo">&#8594;</button><button type="button" data-photo-close>Close <span aria-hidden="true">&times;</span></button></div>
<img alt="" class="dialog-image"><p id="photo-caption" aria-live="polite"></p>
</dialog>
<?php require __DIR__ . '/../partials/cta.php'; ?>
