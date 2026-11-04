/* ============================================================
   PRECISION NOIR · Case-study detail: metric count-up when the band enters view,
   scroll-spy for the side TOC. Enhancement only: without JS the numbers are in the
   markup and the TOC keeps its first item highlighted.
   ============================================================ */
(function () {
  'use strict';

  /* Both enhancements are decorative, so under reduced motion they are
     skipped outright instead of being toned down. */
  const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---- metric count-up ---- */
  const counters = Array.from(document.querySelectorAll('.cs-cnt'));
  function fmt(n, comma) {
    /* en-US grouping on every locale: the thousands comma is part of the
       display design, not a localisation concern. */
    const r = Math.round(n);
    return comma ? r.toLocaleString('en-US') : String(r);
  }
  function run(el) {
    const to = +el.getAttribute('data-to');
    const comma = el.hasAttribute('data-comma');
    if (reduce) { el.textContent = fmt(to, comma); return; }
    let t0 = null;
    const dur = 1400;
    /* Named function expression, not an arrow: it must reference itself
       to schedule the next frame. */
    requestAnimationFrame(function step(ts) {
      if (!t0) t0 = ts;
      let p = Math.min(1, (ts - t0) / dur);
      p = 1 - Math.pow(1 - p, 3); /* ease-out cubic */
      el.textContent = fmt(to * p, comma);
      if (p < 1) requestAnimationFrame(step);
    });
  }
  const band = document.querySelector('.ca__metrics');
  if (band && counters.length && 'IntersectionObserver' in window && !reduce) {
    /* One-shot: the numbers must not re-animate when the band scrolls
       back into view, so the observer disconnects after the first hit. */
    let fired = false;
    const io = new IntersectionObserver((es) => {
      es.forEach((e) => {
        if (e.isIntersecting && !fired) { fired = true; counters.forEach(run); io.disconnect(); }
      });
    }, { threshold: 0.4 });
    io.observe(band);
  }

  /* ---- side-TOC scroll-spy ---- */
  const toc = Array.from(document.querySelectorAll('.cs-toc a'));
  const targets = toc
    .map((a) => document.querySelector(a.getAttribute('href')))
    .filter(Boolean);
  if (toc.length && targets.length && 'IntersectionObserver' in window) {
    /* The narrow rootMargin band means exactly one section heading sits
       in the trigger zone at a time, so the last intersecting entry wins. */
    const spy = new IntersectionObserver((es) => {
      es.forEach((e) => {
        if (!e.isIntersecting) return;
        const id = `#${e.target.id}`;
        toc.forEach((a) => { a.classList.toggle('is-active', a.getAttribute('href') === id); });
      });
    }, { rootMargin: '-18% 0px -72% 0px' });
    targets.forEach((t) => { spy.observe(t); });
  }
})();
