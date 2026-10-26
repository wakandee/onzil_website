(() => {
  'use strict';
  const header = document.querySelector('.site-header');
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('#main-navigation');
  if (!header || !toggle || !nav) return;
  const desktop = window.matchMedia('(min-width: 80rem)');
  function setOpen(open, restoreFocus = false) {
    toggle.setAttribute('aria-expanded', String(open));
    header.classList.toggle('menu-open', open);
    if (restoreFocus) toggle.focus();
  }
  // Navigation stays visible if JavaScript is unavailable.
  header.classList.add('menu-ready');
  toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
  header.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
      setOpen(false, true);
    }
  });
  document.addEventListener('click', (event) => {
    if (!header.contains(event.target)) setOpen(false);
  });
  header.addEventListener('focusout', () => {
    requestAnimationFrame(() => {
      if (!header.contains(document.activeElement)) setOpen(false);
    });
  });
  nav.addEventListener('click', (event) => {
    if (event.target.closest('a')) setOpen(false);
  });
  desktop.addEventListener('change', () => {
    if (!desktop.matches && nav.contains(document.activeElement)) toggle.focus();
    setOpen(false);
  });
})();

(() => {
  const dialog = document.querySelector('.photo-dialog');
  const links = Array.from(document.querySelectorAll('.gallery-image'));
  if (!dialog || typeof dialog.showModal !== 'function' || !links.length) return;
  const image = dialog.querySelector('.dialog-image');
  const caption = dialog.querySelector('#photo-caption');
  const previous = dialog.querySelector('[data-photo-prev]');
  const next = dialog.querySelector('[data-photo-next]');
  const close = dialog.querySelector('[data-photo-close]');
  let active = 0;
  let trigger = null;
  function show(index) {
    active = (index + links.length) % links.length;
    const thumbnail = links[active].querySelector('img');
    image.src = links[active].href;
    image.alt = thumbnail.alt;
    image.width = thumbnail.width;
    image.height = thumbnail.height;
    caption.textContent = links[active].dataset.caption;
  }
  previous.hidden = next.hidden = links.length < 2;
  links.forEach((link, index) => link.addEventListener('click', event => {
    if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    trigger = link;
    show(index);
    dialog.showModal();
    document.documentElement.classList.add('photo-dialog-open');
    close.focus();
  }));
  close.addEventListener('click', () => dialog.close());
  previous.addEventListener('click', () => show(active - 1));
  next.addEventListener('click', () => show(active + 1));
  dialog.addEventListener('keydown', event => {
    if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
      event.preventDefault();
      show(active + (event.key === 'ArrowLeft' ? -1 : 1));
    }
  });
  dialog.addEventListener('close', () => {
    document.documentElement.classList.remove('photo-dialog-open');
    if (trigger) trigger.focus();
    image.removeAttribute('src');
  });
})();
