(() => {
  'use strict';
  const config = document.getElementById('onzil-analytics');
  const banner = document.getElementById('analytics-consent');
  const preferences = Array.from(document.querySelectorAll('[data-analytics-settings]'));
  if (!config || !banner || !/^G-[A-Z0-9]{10}$/.test(config.dataset.measurementId) || window.onzilAnalyticsReady) return;
  window.onzilAnalyticsReady = true;
  const data = config.dataset;
  const id = data.measurementId;
  const storageKey = 'onzil.analytics-consent.v1';
  const lifetime = 180 * 24 * 60 * 60 * 1000;
  const serviceIds = new Set(data.services.split(','));
  const truckIds = new Set(data.trucks.split(','));
  let choice = null, started = false, loaded = false, configured = false, viewed = false, opener = null;
  let pending = [];
  const denied = {analytics_storage:'denied', ad_storage:'denied', ad_user_data:'denied', ad_personalization:'denied'};
  const disableKey = 'ga-disable-' + id;
  const cookieOptions = {cookie_domain:'none', cookie_path:'/', cookie_expires:lifetime / 1000,
    cookie_update:false, cookie_flags:location.protocol === 'https:' ? 'SameSite=Lax;Secure' : 'SameSite=Lax'};

  function readChoice() {
    try {
      const saved = JSON.parse(localStorage.getItem(storageKey));
      return saved && saved.version === 1 && ['granted','denied'].includes(saved.value)
        && Number.isFinite(saved.expires) && saved.expires > Date.now() ? saved.value : null;
    } catch { return null; }
  }
  function remember(value) {
    try { localStorage.setItem(storageKey, JSON.stringify({version:1, value, expires:Date.now() + lifetime})); }
    catch { /* The choice still applies to this page when browser storage is unavailable. */ }
  }
  function showBanner() {
    const status = banner.querySelector('[data-analytics-status]');
    if (status) status.textContent = choice === 'granted' ? 'Analytics is currently allowed.'
      : choice === 'denied' ? 'Analytics is currently rejected.' : 'Analytics is off until you allow it.';
    banner.hidden = false;
    preferences.forEach(button => button.setAttribute('aria-expanded', 'true'));
  }
  function hideBanner() {
    const focusInside = banner.contains(document.activeElement);
    banner.hidden = true;
    preferences.forEach(button => button.setAttribute('aria-expanded', 'false'));
    if (opener) { opener.focus({preventScroll:true}); opener = null; }
    else if (focusInside) { document.getElementById('main')?.focus({preventScroll:true}); }
  }
  function clearCookies() {
    for (const name of ['_ga', '_ga_' + id.slice(2)]) {
      document.cookie = name + '=; Max-Age=0; Path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
      // Remove the parent-domain variant created by the prior production tag.
      if (location.hostname === 'www.onzil.co.ke' || location.hostname === 'onzil.co.ke') {
        document.cookie = name + '=; Max-Age=0; Path=/; Domain=onzil.co.ke; SameSite=Lax; Secure';
      }
    }
  }
  function referrerOrigin() {
    try {
      const url = new URL(document.referrer);
      return ['http:','https:'].includes(url.protocol) ? url.origin + '/' : '';
    } catch { return ''; }
  }
  function baseParameters() {
    const parameters = {send_to:id, page_location:data.pageLocation, page_title:data.pageTitle, page_referrer:referrerOrigin()};
    if (serviceIds.has(data.service)) parameters.service_id = data.service;
    if (truckIds.has(data.truck)) parameters.truck_model = data.truck;
    return parameters;
  }
  function activate() {
    if (choice !== 'granted' || !loaded) return;
    window[disableKey] = false;
    window.gtag('consent', 'update', {...denied, analytics_storage:'granted'});
    if (!configured) {
      configured = true;
      window.gtag('js', new Date());
      const options = {...baseParameters(), ...cookieOptions, send_page_view:false, allow_google_signals:false,
        allow_ad_personalization_signals:false};
      if (data.test === 'true') options.debug_mode = true;
      window.gtag('config', id, options);
    }
    if (!viewed) {
      viewed = true;
      window.gtag('event', 'page_view', baseParameters());
    }
    for (const item of pending) window.gtag('event', item.name, item.parameters);
    pending = [];
  }
  function startTag() {
    if (loaded) { activate(); return; }
    if (started) return;
    started = true;
    window[disableKey] = false;
    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { window.dataLayer.push(arguments); };
    window.gtag('consent', 'default', denied);
    window.gtag('set', 'ads_data_redaction', true);
    window.gtag('set', 'url_passthrough', false);
    // Apply storage settings before loading the tag or granting consent: the
    // consent update can trigger cookie creation before our config command runs.
    window.gtag('set', {...cookieOptions, page_location:data.pageLocation, page_title:data.pageTitle, page_referrer:referrerOrigin(),
      allow_google_signals:false, allow_ad_personalization_signals:false});
    const script = document.createElement('script');
    script.async = true;
    script.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(id);
    script.referrerPolicy = 'no-referrer';
    script.onload = () => { loaded = true; activate(); };
    script.onerror = () => { started = false; script.remove(); };
    document.head.appendChild(script);
  }
  function choose(value) {
    choice = value;
    remember(value);
    hideBanner();
    if (value === 'granted') startTag();
    else {
      window[disableKey] = true;
      pending = [];
      if (loaded) window.gtag('consent', 'update', denied);
      clearCookies();
    }
  }
  preferences.forEach(button => {
    button.hidden = false;
    button.addEventListener('click', () => {
      opener = button;
      showBanner();
      banner.querySelector('[data-analytics-choice]')?.focus({preventScroll:true});
    });
  });
  banner.querySelectorAll('[data-analytics-choice]').forEach(button => {
    button.addEventListener('click', () => choose(button.dataset.analyticsChoice));
  });
  banner.addEventListener('keydown', event => {
    if (event.key === 'Escape' && choice !== null) { event.preventDefault(); hideBanner(); }
  });

  document.addEventListener('click', event => {
    if (choice !== 'granted' || !(event.target instanceof Element)) return;
    const link = event.target.closest('a[href]');
    if (!link) return;
    const href = link.getAttribute('href');
    let name;
    if (href === 'tel:' + data.phone && data.phone) name = 'call_click';
    else {
      try {
        const target = new URL(href, location.href);
        if (target.origin === 'https://wa.me' && target.pathname === '/' + data.whatsapp.replace(/^\+/, '') && data.whatsapp) name = 'whatsapp_click';
      } catch { return; }
    }
    if (!name) return;
    const parameters = {...baseParameters(), placement:link.closest('.mobile-contact-bar') ? 'mobile_bar'
      : link.classList.contains('desktop-whatsapp') ? 'floating' : link.closest('footer') ? 'footer' : 'main'};
    // Explicit model attributes are public enum values. Never read link text, query strings or form fields.
    if (serviceIds.has(link.dataset.analyticsService)) parameters.service_id = link.dataset.analyticsService;
    if (truckIds.has(link.dataset.analyticsTruck)) parameters.truck_model = link.dataset.analyticsTruck;
    if (loaded) window.gtag('event', name, parameters);
    else if (pending.length < 10) pending.push({name, parameters});
    // Contact links retain their normal navigation and never wait for Analytics.
  });
  function record(name) {
    if (choice !== 'granted') return;
    const parameters = baseParameters();
    if (loaded) window.gtag('event', name, parameters);
    else if (pending.length < 10) pending.push({name, parameters});
  }
  const enquiry = document.querySelector('#enquiry-form');
  enquiry?.addEventListener('input',()=>record('quote_start'),{once:true});
  enquiry?.addEventListener('onzil-accepted',()=>record('quote_submit_success'));
  enquiry?.addEventListener('onzil-failed',()=>record('quote_submit_error'));
  document.querySelector('#enquiry-email-draft')?.addEventListener('click',()=>record('email_draft_click'));
  document.querySelectorAll('.film-grid video').forEach(v=>v.addEventListener('play',()=>record('video_play'),{once:true}));
  choice = readChoice();
  if (choice === 'granted') startTag();
  else {
    window[disableKey] = true;
    clearCookies();
    if (choice === null) showBanner();
  }
})();
