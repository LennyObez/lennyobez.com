/* ============================================================
   PRECISION NOIR · gentle scroll parallax: [data-parallax] elements drift at
   a fraction of scroll speed (data-parallax="0.15" = 15%), rAF-throttled and
   transform-only. Off under reduced motion.
   ============================================================ */
(function () {
  'use strict';
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const nodes = Array.from(document.querySelectorAll('[data-parallax]'));
  if (!nodes.length) return;

  const items = nodes.map((el) => ({ el, speed: parseFloat(el.getAttribute('data-parallax')) || 0.15, base: 0 }));
  items.forEach((it) => { it.el.style.willChange = 'transform'; });

  // rAF gate: at most one scheduled frame per scroll burst.
  let ticking = false;
  function update() {
    ticking = false;
    const vh = window.innerHeight;
    items.forEach((it) => {
      const r = it.el.getBoundingClientRect();
      const mid = r.top + r.height / 2;
      const fromCenter = (mid - vh / 2) / vh;        // -1..1 across the viewport
      const shift = -fromCenter * it.speed * 100;    // px
      it.el.style.transform = `translate3d(0,${shift.toFixed(1)}px,0)`;
    });
  }
  function onScroll() { if (!ticking) { ticking = true; requestAnimationFrame(update); } }
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll);
  update();
})();

/* parallax: the fixed grid motif (development world) drifts upward at a
   fraction of scroll speed, looping on the 64px cell via --motif-y without a visible seam. */
(function motifParallax() {
  'use strict';
  const motif = document.querySelector('.page__motif');
  if (!motif || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) return;
  // Holds the pending rAF id; 0 means no frame scheduled.
  let raf = 0;
  function upd() {
    raf = 0;
    const y = (window.scrollY || document.documentElement.scrollTop) * 0.35;
    motif.style.setProperty('--motif-y', `${(-(y % 64)).toFixed(1)}px`);
  }
  window.addEventListener('scroll', () => { if (!raf) raf = requestAnimationFrame(upd); }, { passive: true });
  upd();
})();
