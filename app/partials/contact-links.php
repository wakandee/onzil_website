<?php
$phone = contact_number($business['phone']);
$whatsapp = whatsapp_url($business);
$email = filter_var($business['email'], FILTER_VALIDATE_EMAIL) ? $business['email'] : '';
?>
<?php if ($phone || $whatsapp || $email): ?>
<div class="contact-links">
<?php if ($phone): ?><a class="button" href="tel:<?= e($phone) ?>">Call <?= e(display_phone($phone)) ?></a><?php endif; ?>
<?php if ($whatsapp): ?><a class="button secondary" href="<?= e($whatsapp) ?>">WhatsApp</a><?php endif; ?>
<?php if ($email): ?><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a><?php endif; ?>
</div>
<?php endif; ?>
