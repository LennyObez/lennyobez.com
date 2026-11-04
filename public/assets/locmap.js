/* ============================================================
   PRECISION NOIR · interactive locations map: pulsing pins, a route line and a
   detail card that follows pin selection, over the static list below. Kept as
   an IIFE (not a module) so it stays a plain deferred script.
   ============================================================ */
(function () {
  'use strict';
  const map = document.querySelector('[data-locmap]');
  if (!map) return;
  const pins = Array.from(map.querySelectorAll('.locmap__pin'));
  const card = document.querySelector('[data-locmap-card]');
  if (!card) return;
  const nameEl = card.querySelector('[data-loc-name]');
  const typeEl = card.querySelector('[data-loc-type]');
  const descEl = card.querySelector('[data-loc-desc]');
  const lightEl = card.querySelector('[data-loc-light]');
  const accessEl = card.querySelector('[data-loc-access]');
  const noEl = card.querySelector('[data-loc-no]');

  function select(pin) {
    pins.forEach((p) => { p.classList.remove('is-active'); p.setAttribute('aria-pressed', 'false'); });
    pin.classList.add('is-active'); pin.setAttribute('aria-pressed', 'true');
    if (noEl) noEl.textContent = pin.getAttribute('data-no') || '';
    if (nameEl) nameEl.textContent = pin.getAttribute('data-name') || '';
    if (typeEl) typeEl.textContent = pin.getAttribute('data-type') || '';
    if (descEl) descEl.textContent = pin.getAttribute('data-desc') || '';
    if (lightEl) lightEl.textContent = pin.getAttribute('data-light') || '';
    if (accessEl) accessEl.textContent = pin.getAttribute('data-access') || '';
  }
  pins.forEach((pin) => {
    pin.setAttribute('role', 'button');
    pin.setAttribute('tabindex', '0');
    pin.setAttribute('aria-pressed', 'false');
    pin.addEventListener('click', () => { select(pin); });
    pin.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); select(pin); } });
  });
  if (pins[0]) select(pins[0]);
})();
