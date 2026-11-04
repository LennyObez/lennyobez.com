/* ============================================================
   PRECISION NOIR · line-draw on scroll: any [data-draw] path (or container
   of paths) draws in when it scrolls into view, with --len set to the real
   path length so the dash maths is exact. Instant under reduced motion.
   ============================================================ */
(function () {
  'use strict';
  const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const nodes = document.querySelectorAll('[data-draw]');
  if (!nodes.length) return;

  nodes.forEach((node) => {
    const paths = node.tagName.toLowerCase() === 'path' ? [node] : node.querySelectorAll('path');
    paths.forEach((p) => {
      /* getTotalLength throws on detached/zero-geometry paths; the CSS
         fallback dash value then applies instead of an exact --len */
      try { const L = Math.ceil(p.getTotalLength()); p.style.setProperty('--len', L); } catch (e) {}
      p.classList.add('draw-on');
    });
    node.classList.add('draw-on');
  });

  if (reduce || !('IntersectionObserver' in window)) {
    nodes.forEach((n) => { n.classList.add('is-drawn'); });
    return;
  }
  const io = new IntersectionObserver((entries) => {
    entries.forEach((en) => {
      if (en.isIntersecting) {
        const node = en.target;
        const paths = node.tagName.toLowerCase() === 'path' ? [node] : node.querySelectorAll('path');
        node.classList.add('is-drawn');
        paths.forEach((p, i) => { p.style.transitionDelay = `${i * 60}ms`; p.classList.add('is-drawn'); });
        io.unobserve(node);
      }
    });
  }, { rootMargin: '0px 0px -12% 0px', threshold: 0.12 });
  nodes.forEach((n) => { io.observe(n); });
})();
