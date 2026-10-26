<?php
$form = $enquiry ?? [
    'values' => \Onzil\EnquiryForm::initial($business['services'], $serviceId),
    'errors' => [], 'notice' => '', 'csrf' => '', 'submission' => '',
];
$values = $form['values'];
$fieldErrors = $form['errors'];
$whatsappDraft = whatsapp_url($business, 'Hello ONZIL, I would like a quote.' . ($values['name'] !== '' ? "\nMy name is " . $values['name'] . '.' : '') . ($values['message'] !== '' ? "\n" . $values['message'] : ''));
?>
<section class="enquiry-panel" aria-labelledby="enquiry-title">
<h2 id="enquiry-title">Send your requirements</h2>
<p>Name, phone number and message are required. Email is optional.</p>
<form id="enquiry-form" method="post" action="<?= e(site_url($config, '/contact')) ?>" novalidate>
<input type="hidden" name="csrf_token" value="<?= e($form['csrf']) ?>">
<input type="hidden" name="submission_token" value="<?= e($form['submission']) ?>">
<div class="form-notice" id="form-notice" role="alert" tabindex="-1"<?= $form['notice'] === '' ? ' hidden' : '' ?>><?= e($form['notice']) ?></div>
<div class="form-grid">
<div class="form-field">
<label for="enquiry-name">Full name <span aria-hidden="true">*</span></label>
<input id="enquiry-name" name="name" type="text" autocomplete="name" required maxlength="100" value="<?= e($values['name']) ?>" aria-describedby="name-error"<?= isset($fieldErrors['name']) ? ' aria-invalid="true"' : '' ?>>
<span class="field-error" id="name-error"><?= e($fieldErrors['name'] ?? '') ?></span>
</div>
<div class="form-field">
<label for="enquiry-phone">Phone number <span aria-hidden="true">*</span></label>
<input id="enquiry-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required maxlength="32" value="<?= e($values['phone']) ?>" aria-describedby="phone-help phone-error"<?= isset($fieldErrors['phone']) ? ' aria-invalid="true"' : '' ?>>
<span class="field-help" id="phone-help">Use 07…, 01… or +254… format.</span>
<span class="field-error" id="phone-error"><?= e($fieldErrors['phone'] ?? '') ?></span>
</div>
<div class="form-field form-wide">
<label for="enquiry-email">Email address <span class="optional">(optional)</span></label>
<input id="enquiry-email" name="email" type="email" inputmode="email" autocomplete="email" maxlength="254" value="<?= e($values['email']) ?>" aria-describedby="email-help email-error"<?= isset($fieldErrors['email']) ? ' aria-invalid="true"' : '' ?>>
<span class="field-help" id="email-help">Add your email if you would like us to contact you there.</span>
<span class="field-error" id="email-error"><?= e($fieldErrors['email'] ?? '') ?></span>
</div>
<div class="form-field form-wide">
<label for="enquiry-message">Message <span aria-hidden="true">*</span></label>
<textarea id="enquiry-message" name="message" rows="6" required maxlength="2000" aria-describedby="message-help message-error"<?= isset($fieldErrors['message']) ? ' aria-invalid="true"' : '' ?>><?= e($values['message']) ?></textarea>
<span class="field-help" id="message-help">Tell us what you need, the quantity if you know it, and where it should be delivered. Up to 2,000 characters.</span>
<span class="field-error" id="message-error"><?= e($fieldErrors['message'] ?? '') ?></span>
</div>
</div>
<p class="field-help">We use your details to respond to your request. <a href="<?= e(site_url($config, '/privacy')) ?>">Privacy Notice</a>.</p>
<div class="form-actions">
<button class="button" type="submit" id="enquiry-submit">Send enquiry</button>
<?php if ($whatsappDraft): ?><a class="button secondary" id="enquiry-whatsapp" data-whatsapp-base="<?= e(whatsapp_url($business, '')) ?>" href="<?= e($whatsappDraft) ?>" aria-describedby="whatsapp-help">Send on WhatsApp instead</a><?php endif; ?>
</div>
<?php if ($whatsappDraft): ?><p class="field-help" id="whatsapp-help">Your name and message open in WhatsApp. Review them and tap Send. Opening WhatsApp does not submit this form.</p><?php endif; ?>
</form>
</section>
