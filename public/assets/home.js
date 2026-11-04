/* ============================================================
   PRECISION NOIR · Home behaviour (CSP-safe, deferred). Hovering or
   focusing a world swaps the frame's data-section, so the ambient glow,
   links, rings, kickers and selection re-tint with that accent.
   ============================================================ */
(function () {
  'use strict';

  document.querySelectorAll('.hd-frame').forEach((frame) => {
    const base = frame.getAttribute('data-default-section') || frame.getAttribute('data-section') || 'development';
    const worlds = frame.querySelectorAll('[data-world]');

    function setSection(s) { frame.setAttribute('data-section', s); }

    worlds.forEach((el) => {
      const s = el.getAttribute('data-world');
      el.addEventListener('mouseenter', () => { setSection(s); });
      el.addEventListener('focus', () => { setSection(s); });
    });

    /* revert to the frame's neutral accent when the pointer leaves the
       interactive group and focus is not on a world */
    frame.addEventListener('mouseleave', () => {
      if (!frame.querySelector('[data-world]:focus')) setSection(base);
    });
    frame.addEventListener('focusout', () => {
      /* defer one tick so :focus reflects the element that just received it */
      window.setTimeout(() => {
        if (!frame.querySelector('[data-world]:focus') && !frame.matches(':hover')) setSection(base);
      }, 0);
    });
  });

  /* The footer accent (the "three disciplines" em and the contact CTA) follows the
     world pointed at anywhere on home (card, header or mega-menu link, footer column)
     via the footer's data-section, reverting to neutral off every world affordance. */
  const footer = document.querySelector('.footer');
  if (footer) {
    const footerBase = footer.getAttribute('data-section'); // null: inherits neutral
    let current;
    const worldOf = (node) => {
      if (!node || !node.closest) return null;
      const w = node.closest('[data-world]');
      if (w) return w.getAttribute('data-world');
      const m = node.closest('.megamenu[data-section]');
      return m ? m.getAttribute('data-section') : null;
    };
    const tint = (world) => {
      if (world === current) return;
      current = world;
      if (world) footer.setAttribute('data-section', world);
      else if (footerBase) footer.setAttribute('data-section', footerBase);
      else footer.removeAttribute('data-section');
    };
    document.addEventListener('pointerover', (e) => { tint(worldOf(e.target)); });
    document.addEventListener('focusin', (e) => { tint(worldOf(e.target)); });
    /* pointer left the document with no subsequent over event to reset it */
    document.addEventListener('pointerout', (e) => { if (!e.relatedTarget) tint(null); });
  }

  /* Reveal is an enhancement and must never leave content hidden: when an outer
     container scrolls an embedding iframe, the observer never fires for below-fold
     items, so a full reveal is also guaranteed shortly after load. */
  const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const items = document.querySelectorAll('.hr');
  function revealAll() { items.forEach((el) => { el.classList.add('in'); }); }
  if (reduce || !('IntersectionObserver' in window)) {
    revealAll();
  } else {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
      });
    }, { rootMargin: '0px 0px -6% 0px', threshold: 0.06 });
    items.forEach((el) => { io.observe(el); });
    window.setTimeout(revealAll, 1200);
  }
})();

/* The client logo marquee drag lives in screens.js, which applies it to every .logo-marquee. */
