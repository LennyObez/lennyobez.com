/* ============================================================
   PRECISION NOIR · Development entry hub behaviour: sizes the rail to the end
   node's centre, staggered scroll-in reveal (with a safety net so content never
   stays hidden), CTA cursor-follow glow. The section is fully usable without JS.
   ============================================================ */
(function () {
  'use strict';
  const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---- C · guided path: precise line + staggered scroll-in ---- */
  (function () {
    const path = document.querySelector('.hub-path');
    if (!path) return;
    const line = path.querySelector('.hub-path__line');

    // size the rail so it runs from the first node's centre to the end node's centre
    function sizeLine() {
      if (!line) return;
      const nodes = path.querySelectorAll('.hub-path__node');
      if (nodes.length < 2) return;
      const pr = path.getBoundingClientRect();
      const fr = nodes[0].getBoundingClientRect();
      const lr = nodes[nodes.length - 1].getBoundingClientRect();
      const top = (fr.top - pr.top) + fr.height / 2;
      const bottom = (lr.top - pr.top) + lr.height / 2;
      line.style.insetBlockStart = `${top}px`;
      line.style.insetBlockEnd = 'auto';
      line.style.height = `${Math.max(0, bottom - top)}px`;
    }
    sizeLine();
    window.addEventListener('resize', sizeLine);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(sizeLine);

    if (reduce || !('IntersectionObserver' in window)) return;

    path.setAttribute('data-anim', '');
    if (line) { line.style.transformOrigin = 'top'; line.style.transform = 'scaleY(0)'; line.style.transition = 'transform .8s cubic-bezier(.22,.61,.36,1)'; }
    function reveal() {
      if (path.classList.contains('is-in')) return;
      sizeLine();
      path.classList.add('is-in');
      if (line) line.style.transform = 'scaleY(1)';
    }
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => { if (en.isIntersecting) { reveal(); io.disconnect(); } });
    }, { threshold: 0.15 });
    io.observe(path);
    // safety net: never leave the content hidden if the observer doesn't fire
    setTimeout(() => { reveal(); }, 1600);
  })();

  /* ---- C · CTA experimental hover: cursor-follow glow ---- */
  (function () {
    const cta = document.querySelector('.hub-path__cta');
    if (!cta || reduce) return;
    cta.addEventListener('pointermove', (e) => {
      const r = cta.getBoundingClientRect();
      cta.style.setProperty('--gx', `${(e.clientX - r.left) / r.width * 100}%`);
      cta.style.setProperty('--gy', `${(e.clientY - r.top) / r.height * 100}%`);
    });
  })();
})();
