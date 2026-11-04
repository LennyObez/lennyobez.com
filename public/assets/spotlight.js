/* ============================================================
   PRECISION NOIR · Spotlight entry points: hovering or focusing a sub-page row
   updates the preview caption. Without JS the first row's preview shows and
   every row is a working link.
   ============================================================ */
(function () {
  'use strict';
  document.querySelectorAll('[data-spotlight]').forEach((sp) => {
    const rows = Array.from(sp.querySelectorAll('.spotlight__row'));
    const capT = sp.querySelector('[data-sp-title]');
    const capM = sp.querySelector('[data-sp-meta]');
    if (!rows.length) return;
    function set(row) {
      rows.forEach((r) => { r.classList.remove('is-active'); });
      row.classList.add('is-active');
      if (capT) capT.textContent = row.getAttribute('data-title') || '';
      if (capM) capM.textContent = row.getAttribute('data-meta') || '';
    }
    rows.forEach((r) => {
      r.addEventListener('mouseenter', () => { set(r); });
      r.addEventListener('focus', () => { set(r); });
    });
  });
})();
