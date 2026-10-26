<?php $socials = array_filter($business['social_links'], static fn($link, $label): bool => is_string($label) && trim($label) !== '' && is_string($link) && safe_external_url($link) !== null, ARRAY_FILTER_USE_BOTH); ?>
<?php if ($socials): ?><nav class="social-links" aria-label="Social media">
<?php foreach ($socials as $label => $href): ?><a href="<?= e($href) ?>" rel="noopener noreferrer"><?= e($label) ?></a><?php endforeach; ?>
</nav><?php endif; ?>
