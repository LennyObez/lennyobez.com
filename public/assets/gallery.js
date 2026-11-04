/* ============================================================
   PRECISION NOIR · Gallery + immersive lightbox (CSP-safe, deferred).
   Without JS the grid is a set of linked figures; this adds grid switching
   and the full-screen lightbox (keyboard, focus trap, prev/next).
   ============================================================ */
(function () {
  'use strict';

  /* ---- grid direction switch ---- */
  const grid = document.getElementById('set-grid');
  const GRID_CLASSES = ['gallery__grid--masonry', 'gallery__grid--uniform', 'gallery__grid--editorial'];
  document.querySelectorAll('[data-grid]').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (!grid) return;
      const mode = btn.getAttribute('data-grid');
      GRID_CLASSES.forEach((c) => { grid.classList.remove(c); });
      grid.classList.add(`gallery__grid--${mode}`);
      document.querySelectorAll('[data-grid]').forEach((b) => { b.setAttribute('aria-pressed', 'false'); });
      btn.setAttribute('aria-pressed', 'true');
    });
  });

  /* ---- set switching: clicking a set updates the displayed set heading ---- */
  const setName = document.querySelector('[data-set-name]');
  const setTitle = document.querySelector('[data-set-title]');
  const setSub = document.querySelector('[data-set-sub]');
  document.querySelectorAll('.set[data-set]').forEach((s) => {
    s.addEventListener('click', () => {
      const name = s.getAttribute('data-set');
      const sub = s.getAttribute('data-sub') || '';
      if (setName) setName.textContent = name;
      if (setTitle) setTitle.textContent = name;
      if (setSub) setSub.textContent = sub;
      document.querySelectorAll('.set[data-set]').forEach((x) => { x.removeAttribute('aria-current'); });
      s.setAttribute('aria-current', 'true');
    });
  });

  /* ---- lightbox ---- */
  const lb = document.getElementById('lightbox');
  if (!lb) return;
  const items = Array.prototype.slice.call(document.querySelectorAll('.gallery__item'));
  const imgWrap = lb.querySelector('.lightbox__image');
  const counter = lb.querySelector('.lightbox__counter');
  const exif = lb.querySelector('.lightbox__exif');
  const captionEl = lb.querySelector('[data-lb-caption]');
  /* mutable viewer state: current slide and where to send focus back */
  let idx = 0;
  let lastFocus = null;
  const total = items.length;

  function dataFor(el) {
    return { cat: el.getAttribute('data-cat') || '', exif: el.getAttribute('data-exif') || '', title: el.getAttribute('data-title') || '' };
  }
  function paint() {
    const d = dataFor(items[idx]);
    if (counter) counter.textContent = `${String(idx + 1).padStart(2, '0')} / ${String(total).padStart(2, '0')}`;
    if (captionEl) captionEl.textContent = d.title;
    if (exif) exif.querySelector('[data-lb-exif]').textContent = d.exif;
    if (imgWrap) { imgWrap.style.animation = 'none'; void imgWrap.offsetWidth; imgWrap.style.animation = ''; }
  }
  function open(i) {
    idx = i; lastFocus = document.activeElement;
    paint();
    /* native <dialog>: free focus-trap, top-layer, Esc, inert background */
    if (typeof lb.showModal === 'function') lb.showModal(); else lb.setAttribute('open', '');
    document.body.style.overflow = 'hidden';
    const c = lb.querySelector('.lightbox__close'); if (c) c.focus();
  }
  function close() {
    if (typeof lb.close === 'function') lb.close(); else lb.removeAttribute('open');
    document.body.style.overflow = '';
    reset();
    if (lastFocus && lastFocus.focus) lastFocus.focus();
  }
  function step(d) { reset(); idx = (idx + d + total) % total; paint(); }

  /* ---- zoom / pan ---- */
  /* mutable transform state, reset per slide */
  let scale = 1, tx = 0, ty = 0, panning = false, sx = 0, sy = 0;
  function applyT() {
    if (!imgWrap) return;
    imgWrap.style.transform = `translate(${tx.toFixed(1)}px,${ty.toFixed(1)}px) scale(${scale.toFixed(3)})`;
    imgWrap.style.cursor = scale > 1 ? (panning ? 'grabbing' : 'grab') : 'zoom-in';
    lb.classList.toggle('is-zoomed', scale > 1);
  }
  function reset() { scale = 1; tx = 0; ty = 0; if (imgWrap) { imgWrap.style.transform = ''; imgWrap.style.cursor = ''; } lb.classList.remove('is-zoomed'); }
  if (imgWrap) {
    imgWrap.addEventListener('wheel', (e) => {
      e.preventDefault();
      const prev = scale;
      scale = Math.min(4, Math.max(1, scale - e.deltaY * 0.0015 * scale));
      if (scale === 1) { tx = 0; ty = 0; }
      else {
        /* zoom toward the cursor: keep the point under the pointer fixed */
        const r = imgWrap.getBoundingClientRect();
        const ox = e.clientX - (r.left + r.width / 2);
        const oy = e.clientY - (r.top + r.height / 2);
        const k = scale / prev;
        tx = ox - (ox - tx) * k; ty = oy - (oy - ty) * k;
      }
      applyT();
    }, { passive: false });
    imgWrap.addEventListener('dblclick', (e) => {
      e.preventDefault();
      if (scale > 1) reset(); else { scale = 2.4; applyT(); }
    });
    imgWrap.addEventListener('pointerdown', (e) => {
      if (scale <= 1) return;
      panning = true; sx = e.clientX - tx; sy = e.clientY - ty; imgWrap.setPointerCapture(e.pointerId); applyT();
    });
    imgWrap.addEventListener('pointermove', (e) => {
      if (!panning) return; tx = e.clientX - sx; ty = e.clientY - sy; applyT();
    });
    /* releasePointerCapture throws if capture was already lost (e.g. the
       pointer was cancelled); panning must still end cleanly */
    imgWrap.addEventListener('pointerup', (e) => { panning = false; try { imgWrap.releasePointerCapture(e.pointerId); } catch (x) {} applyT(); });
  }

  items.forEach((el, i) => {
    el.addEventListener('click', () => { open(i); });
  });
  lb.querySelector('.lightbox__close').addEventListener('click', close);
  lb.querySelector('.lightbox__prev').addEventListener('click', () => { step(-1); });
  lb.querySelector('.lightbox__next').addEventListener('click', () => { step(1); });
  /* backdrop click (dialog's click target is the element itself outside content) */
  lb.addEventListener('click', (e) => { if (e.target === lb) close(); });
  /* Esc handled natively by <dialog>; sync our state on cancel/close */
  lb.addEventListener('cancel', () => { document.body.style.overflow = ''; });
  lb.addEventListener('close', () => { document.body.style.overflow = ''; if (lastFocus && lastFocus.focus) lastFocus.focus(); });

  const exifToggle = lb.querySelector('[data-exif-toggle]');
  if (exifToggle && exif) {
    exifToggle.addEventListener('click', () => {
      const hidden = exif.hasAttribute('hidden');
      if (hidden) exif.removeAttribute('hidden'); else exif.setAttribute('hidden', '');
      exifToggle.setAttribute('aria-expanded', String(hidden));
    });
  }

  /* arrows for prev/next; Esc + focus-trap are native to <dialog> */
  document.addEventListener('keydown', (e) => {
    if (!lb.open) return;
    if (e.key === 'ArrowRight') { e.preventDefault(); step(1); }
    else if (e.key === 'ArrowLeft') { e.preventDefault(); step(-1); }
  });

  /* touch swipe */
  let x0 = null;
  lb.addEventListener('touchstart', (e) => { if (scale > 1) return; x0 = e.touches[0].clientX; }, { passive: true });
  lb.addEventListener('touchend', (e) => {
    if (x0 === null || scale > 1) { x0 = null; return; }
    const dx = e.changedTouches[0].clientX - x0;
    if (Math.abs(dx) > 50) step(dx < 0 ? 1 : -1);
    x0 = null;
  }, { passive: true });
})();
