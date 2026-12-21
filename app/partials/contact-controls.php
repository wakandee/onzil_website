<?php
$controlPhone = contact_number($business['phone']);
$controlMessage = 'Hello ONZIL, I would like a quote.';
$controlService = is_string($_GET['service'] ?? null) ? $_GET['service'] : '';
$controlTruck = is_string($_GET['truck'] ?? null) ? $_GET['truck'] : '';
$pageServiceId = service_id_for_path($business, $path ?? '');
if ($controlService === '' && $pageServiceId !== null) { $controlService = $pageServiceId; }
$controlEnquiryUrl = site_url($config, '/contact') . ($pageServiceId !== null ? '?service=' . rawurlencode($pageServiceId) : '');
if ($controlSelected = enquiry_service($business, $controlService, $controlTruck)) {
    $controlMessage = 'Hello ONZIL, I would like a quote for ' . $controlSelected['name'];
}
$controlWhatsapp = whatsapp_url($business, $controlMessage);
?>
<nav class="mobile-contact-bar" aria-label="Quick contact">
<?php if ($controlPhone): ?><a href="tel:<?= e($controlPhone) ?>"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.1-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.8 2.1Z"/></svg>Call</a><?php endif; ?>
<?php if ($controlWhatsapp): ?><a href="<?= e($controlWhatsapp) ?>"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.5 11.5a9 9 0 0 1-13.1 8L2 21l1.5-5.2a9 9 0 1 1 17-4.3Z"/><path d="M8 7c-2 1 1 7 4 9 2 1 4 0 4-1l-3-2-1 1c-2-1-3-2-3-4l1-1Z"/></svg>WhatsApp</a><?php endif; ?>
<a class="bar-quote" href="<?= e($controlEnquiryUrl) ?>"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10"/></svg>Get a Quote</a>
</nav>
<?php if ($controlWhatsapp): ?>
<a class="desktop-whatsapp" href="<?= e($controlWhatsapp) ?>" aria-label="Chat with ONZIL on WhatsApp" title="WhatsApp">
<svg viewBox="0 0 32 32" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M27 15.5a11 11 0 0 1-16 9.8L5 27l1.8-5.8A11 11 0 1 1 27 15.5Z"/><path d="M12 10c-3 2 1 9 5 11 2 1 4 0 4-2l-4-2-1 1c-2-1-3-2-3-4l1-1Z"/></svg>
</a>
<?php endif; ?>
