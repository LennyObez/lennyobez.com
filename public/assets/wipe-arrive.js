/* Blocking head script, tiny on purpose: cover the page on first paint when arriving from a
   world transition, so nothing flashes before the reveal. Reduced motion skips it; try/catch
   because sessionStorage can throw (blocked storage). */
(function () {
  try {
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const c = sessionStorage.getItem('pn-wipe');
    if (!c) return;
    const r = document.documentElement;
    r.style.setProperty('--pn-wipe', c);
    r.classList.add('pn-arriving');
  } catch (e) {}
})();
