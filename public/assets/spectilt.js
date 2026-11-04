/* ============================================================
   PRECISION NOIR · spec-panel pointer tilt + dynamic light: the 3D lean follows
   the cursor ANYWHERE on screen (one window listener + rAF), with a specular
   highlight (--lx/--ly). Fine pointers only, off under reduced motion.
   ============================================================ */
(function () {
  'use strict';
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  if (!window.matchMedia('(pointer: fine)').matches) return;
  const panels = Array.from(document.querySelectorAll('.spec-panel, .quote__summary, .triptych__overlay'));
  if (!panels.length) return;
  panels.forEach((el) => { el.style.transition = 'transform 120ms linear'; });

  // Last known pointer position plus the pending rAF id (0 = none scheduled),
  // shared by the single pointermove listener below.
  let px = 0, py = 0, raf = 0;
  function apply() {
    raf = 0;
    const vw = window.innerWidth, vh = window.innerHeight;
    panels.forEach((el) => {
      const r = el.getBoundingClientRect();
      const cx = r.left + r.width / 2, cy = r.top + r.height / 2;
      const dx = Math.max(-1, Math.min(1, (px - cx) / (vw / 2)));
      const dy = Math.max(-1, Math.min(1, (py - cy) / (vh / 2)));
      // The home triptych overlay leans harder than the flat spec panels.
      const strong = el.classList.contains('triptych__overlay');
      const fy = strong ? 18 : 14, fx = strong ? 13 : 10, D = strong ? 16 : 13;
      el.style.setProperty('--ry', `${(dx * fy).toFixed(2)}deg`);
      el.style.setProperty('--rx', `${(-dy * fx).toFixed(2)}deg`);
      el.style.setProperty('--lx', `${(55 - dx * 45).toFixed(1)}%`);
      el.style.setProperty('--ly', `${(-10 - dy * 45).toFixed(1)}%`);
      // solid thickness follows the tilt: it shows on the receding side
      const ry = (-10 + dx * fy) * Math.PI / 180, rx = (-dy * fx) * Math.PI / 180;
      el.style.setProperty('--ex', (-Math.sin(ry) * D).toFixed(2));
      el.style.setProperty('--ey', (Math.sin(rx) * D).toFixed(2));
    });
  }
  window.addEventListener('pointermove', (e) => {
    px = e.clientX; py = e.clientY;
    if (!raf) raf = requestAnimationFrame(apply);
  }, { passive: true });
})();
