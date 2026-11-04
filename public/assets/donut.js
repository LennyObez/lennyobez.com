/* ============================================================
   PRECISION NOIR · donut <-> legend hover link (CSP-safe, additive).
   Hovering a segment highlights its legend row and vice versa, linked
   by index (segment order matches legend order).
   ============================================================ */
(function () {
  'use strict';
  document.querySelectorAll('.breakdown-viz').forEach((viz) => {
    const segs = Array.prototype.slice.call(viz.querySelectorAll('.donut circle'));
    const rows = Array.prototype.slice.call(viz.querySelectorAll('.pie-legend li'));
    function link(i, on) {
      if (segs[i]) segs[i].classList.toggle('is-hot', on);
      if (rows[i]) rows[i].classList.toggle('is-hot', on);
    }
    segs.forEach((s, i) => {
      s.addEventListener('mouseenter', () => { link(i, true); });
      s.addEventListener('mouseleave', () => { link(i, false); });
    });
    rows.forEach((r, i) => {
      r.addEventListener('mouseenter', () => { link(i, true); });
      r.addEventListener('mouseleave', () => { link(i, false); });
    });
  });
})();
