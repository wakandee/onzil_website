<?php
$controlPhone = contact_number($business['phone']);
$controlMessage = 'Hello ONZIL, I would like a quote.';
$controlService = is_string($_GET['service'] ?? null) ? $_GET['service'] : '';
foreach ($business['services'] as $service) {
    if ($service['id'] === $controlService) {
        $controlMessage = 'Hello ONZIL, I would like a quote for ' . $service['name'];
        break;
    }
}
$controlWhatsapp = whatsapp_url($business, $controlMessage);
?>
<nav class="mobile-contact-bar" aria-label="Quick contact">
<?php if ($controlPhone): ?><a href="tel:<?= e($controlPhone) ?>"><span aria-hidden="true">&#9742;</span>Call</a><?php endif; ?>
<?php if ($controlWhatsapp): ?><a href="<?= e($controlWhatsapp) ?>"><span aria-hidden="true">&#9993;</span>WhatsApp</a><?php endif; ?>
<a class="bar-quote" href="<?= e(site_url($config, '/contact')) ?>"><span aria-hidden="true">&#8599;</span>Get a Quote</a>
</nav>
<?php if ($controlWhatsapp): ?>
<a class="desktop-whatsapp" href="<?= e($controlWhatsapp) ?>" aria-label="Chat with ONZIL on WhatsApp" title="WhatsApp">
<svg viewBox="0 0 32 32" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M27 15.5a11 11 0 0 1-16 9.8L5 27l1.8-5.8A11 11 0 1 1 27 15.5Z"/><path d="M12 10c-3 2 1 9 5 11 2 1 4 0 4-2l-4-2-1 1c-2-1-3-2-3-4l1-1Z"/></svg>
</a>
<?php endif; ?>
