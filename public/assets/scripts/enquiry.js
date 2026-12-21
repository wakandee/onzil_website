(() => {
  'use strict';
  const form = document.getElementById('enquiry-form');
  if (!form) return;
  const fields = Object.fromEntries(['name', 'phone', 'email', 'message'].map(key => [key, form.elements.namedItem(key)]));
  const limits = {name: 100, phone: 32, email: 254, message: 2000};
  const button = document.getElementById('enquiry-submit');
  const notice = document.getElementById('form-notice');
  const whatsapp = document.getElementById('enquiry-whatsapp');
  const emailDraft = document.getElementById('enquiry-email-draft');
  if (emailDraft) {
    const base = emailDraft.href;
    emailDraft.addEventListener('click', event => {
      event.preventDefault();
      const body = ['Name: '+fields.name.value,'Phone: '+fields.phone.value,'Email: '+fields.email.value,'',fields.message.value].join('\n');
      window.location.assign(base + '&body=' + encodeURIComponent(body));
    });
  }
  let pending = false;
  function normalisePhone(value) {
    const compact = value.replace(/[\s()-]+/g, '');
    if (/^0[17]\d{8}$/.test(compact)) return '+254' + compact.slice(1);
    return /^\+254[17]\d{8}$/.test(compact) ? compact : null;
  }
  function validEmail(value) {
    const parts = value.split('@');
    if (parts.length !== 2) return false;
    const [local, domain] = parts;
    return local.length <= 64 && domain.length <= 253
      && /^[a-zA-Z0-9.!#$%&'*+\/=?^_`{|}~-]+$/.test(local)
      && !local.startsWith('.') && !local.endsWith('.') && !local.includes('..')
      && /^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?(?:\.[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?)+$/i.test(domain);
  }
  function fieldError(key, message) {
    document.getElementById(key + '-error').textContent = message || '';
    if (message) fields[key].setAttribute('aria-invalid', 'true');
    else fields[key].removeAttribute('aria-invalid');
  }
  function showNotice(message) {
    notice.textContent = message;
    notice.hidden = false;
    notice.focus();
  }
  function updateWhatsapp() {
    if (!whatsapp) return;
    const name = fields.name.value.trim();
    const message = fields.message.value.trim();
    const text = 'Hello ONZIL, I would like a quote.' + (name ? '\nMy name is ' + name + '.' : '') + (message ? '\n' + message : '');
    whatsapp.href = whatsapp.dataset.whatsappBase + encodeURIComponent(text);
  }
  Object.entries(fields).forEach(([key, input]) => input.addEventListener('input', () => {
    fieldError(key, '');
    updateWhatsapp();
  }));
  updateWhatsapp();
  if (button.hidden) {
    form.addEventListener('submit', e=>e.preventDefault());
    return;
  }
  window.addEventListener('pageshow', () => {
    pending = false;
    button.disabled = false;
    button.textContent = 'Send enquiry';
    form.removeAttribute('aria-busy');
    updateWhatsapp();
  });
  form.addEventListener('submit', async event => {
    event.preventDefault();
    if (pending) return;
    delete notice.dataset.ok;
    const errors = {};
    for (const [key, input] of Object.entries(fields)) {
      const value = input.value.trim();
      if ([...input.value].length > limits[key]) errors[key] = 'Use ' + limits[key] + ' characters or fewer.';
      else if (key === 'name' && !value) errors[key] = 'Enter your full name.';
      else if (key === 'phone' && !normalisePhone(value)) errors[key] = 'Enter a Kenyan number starting with 07, 01 or +254.';
      else if (key === 'email' && value && (!validEmail(value) || input.validity.typeMismatch)) errors[key] = 'Enter a valid email address, or leave it blank.';
      else if (key === 'message' && !value) errors[key] = 'Briefly describe what you need.';
      fieldError(key, errors[key]);
    }
    if (Object.keys(errors).length) {
      notice.textContent = 'Please check the highlighted fields.';
      notice.hidden = false;
      fields[Object.keys(errors)[0]].focus();
      return;
    }
    // Keep the displayed values intact; normalise only the submitted phone.
    const payload = new FormData(form);
    payload.set('phone', normalisePhone(fields.phone.value));
    pending = true;
    button.disabled = true;
    button.textContent = 'Sending…';
    form.setAttribute('aria-busy', 'true');
    notice.hidden = true;
    const controller = new AbortController();
    const timeout = window.setTimeout(() => controller.abort(), 20000);
    try {
      const response = await fetch(form.action, {
        method: 'POST', body: payload, credentials: 'same-origin',
        headers: {'Accept': 'application/json'}, signal: controller.signal
      });
      if (!(response.headers.get('content-type') || '').includes('application/json')) throw new Error('Unexpected response');
      const result = await response.json();
      if (result.csrf) form.elements.namedItem('csrf_token').value = result.csrf;
      if (result.submission) form.elements.namedItem('submission_token').value = result.submission;
      for (const key of Object.keys(fields)) fieldError(key, result.errors?.[key]);
      if (response.ok && result.ok === true) {
        Object.values(fields).forEach(field=>{field.value=''});
        updateWhatsapp();
        notice.dataset.ok = 'true';
        form.dispatchEvent(new Event('onzil-accepted'));
        showNotice(result.notice);
        return;
      }
      form.dispatchEvent(new Event('onzil-failed'));
      showNotice(result.notice || "We couldn't send your enquiry. Your details are still here. Please try again, call us or use WhatsApp.");
    } catch {
      showNotice("We couldn't confirm that your enquiry was sent. Your details are still here. Please try again, call us or use WhatsApp.");
    } finally {
      window.clearTimeout(timeout);
      pending = false;
      button.disabled = false;
      button.textContent = 'Send enquiry';
      form.removeAttribute('aria-busy');
    }
  });
})();
