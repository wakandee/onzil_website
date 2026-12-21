<?php if ($analytics['enabled'] ?? false): ?>
<section class="analytics-consent" id="analytics-consent" aria-labelledby="analytics-consent-title" hidden>
<h2 id="analytics-consent-title">Website analytics</h2>
<p>With your permission, we use Google Analytics to understand page visits, video plays, enquiry activity and contact clicks. You can change your choice at any time. <a href="<?= e(site_url($config, '/privacy') . '#website-analytics') ?>">Read about analytics</a>.</p>
<p class="muted" data-analytics-status aria-live="polite"></p>
<div class="analytics-actions"><button type="button" class="button secondary" data-analytics-choice="granted">Allow analytics</button><button type="button" class="button secondary" data-analytics-choice="denied">Reject analytics</button></div>
</section>
<?php endif; ?>
