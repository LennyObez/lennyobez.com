/* ============================================================
   PRECISION NOIR · themed page transition: a click into another world (read from the
   localized path) gets a wipe in the destination accent, cleared on arrival by wipe-arrive.js.
   Both covers paint the same accent, so the native crossfade around it stays invisible.
   ============================================================ */
(() => {
  'use strict';
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  /* localized first/second path segments that identify each world */
  const WORLD_SLUGS = {
    development: ['development', 'developpement', 'ontwikkeling', 'entwicklung'],
    photography: ['photography', 'photographie', 'fotografie'],
    explore: ['explore', 'exploration', 'verkennen', 'erkunden'],
  };

  /* Wipe colours come from the theme tokens, so a palette retune propagates here. The
     neutral slate exists only as --accent-dark inside [data-section='neutral'], so it is
     read off a throwaway probe element. Cached: tokens are static per page. */
  const TOKEN = { development: '--color-dev', photography: '--color-photo', explore: '--color-explore' };
  const colorCache = {};
  const wipeColor = (world) => {
    if (world in colorCache) return colorCache[world];
    let v;
    if (TOKEN[world]) {
      v = getComputedStyle(document.documentElement).getPropertyValue(TOKEN[world]).trim();
    } else {
      const probe = document.createElement('div');
      probe.setAttribute('data-section', 'neutral');
      document.body.appendChild(probe);
      v = getComputedStyle(probe).getPropertyValue('--accent-dark').trim();
      probe.remove();
    }
    colorCache[world] = v;
    return v;
  };

  /* Worst-case running time in ms of el's (or a pseudo-element's) CSS animation:
     max(duration) + max(delay) over comma lists, so JS fallback timers follow the
     stylesheet. 0 when none applies, so callers can use `|| DEFAULT`. */
  const animMs = (el, pseudo) => {
    const cs = getComputedStyle(el, pseudo || null);
    const maxMs = (list) => {
      let out = 0;
      String(list || '').split(',').forEach((v) => {
        let n = parseFloat(v);
        if (Number.isNaN(n)) return;
        if (!/ms/.test(v)) n *= 1000;
        if (n > out) out = n;
      });
      return out;
    };
    return maxMs(cs.animationDuration) + maxMs(cs.animationDelay);
  };

  /* find the world for a pathname by scanning its segments (skips the locale) */
  const worldOf = (pathname) => {
    const segs = pathname.split('/').filter(Boolean);
    for (const seg of segs) {
      const s = decodeURIComponent(seg).toLowerCase();
      for (const w in WORLD_SLUGS) {
        if (WORLD_SLUGS[w].includes(s)) return w;
      }
    }
    return 'neutral';
  };

  const current = worldOf(location.pathname);

  /* arrival: a blocking head script (wipe-arrive.js) already painted the
     cover via html.pn-arriving; reveal it upward, then clean up. */
  const rootEl = document.documentElement;
  const clearWipe = () => { rootEl.classList.remove('pn-arriving', 'pn-reveal'); };
  if (rootEl.classList.contains('pn-arriving')) {
    const once = (e) => {
      if (e.animationName === 'wipe-reveal') {
        clearWipe();
        document.removeEventListener('animationend', once);
      }
    };
    document.addEventListener('animationend', once);
    requestAnimationFrame(() => {
      rootEl.classList.add('pn-reveal');
      /* safety net: never leave the page under the cover if the reveal's animationend is
         missed. Armed after .pn-reveal lands (the animation only exists under it), at the
         real computed duration + 400ms; 500 mirrors wipe-reveal if it cannot be resolved. */
      setTimeout(clearWipe, (animMs(rootEl, '::before') || 500) + 400);
    });
  }
  /* bfcache restore (back/forward) does not re-run scripts: clear any stuck cover */
  window.addEventListener('pageshow', (e) => { if (e.persisted) clearWipe(); });
  try { sessionStorage.removeItem('pn-wipe'); } catch { /* storage unavailable: nothing to clear */ }

  document.addEventListener('click', (e) => {
    const a = e.target.closest('a');
    if (!a) return;
    if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button) return;
    if (a.target === '_blank' || a.hasAttribute('download')) return;
    const href = a.getAttribute('href') || '';
    if (!href || href.startsWith('#') || /^(mailto:|tel:|https?:)/.test(href)) return;

    const destPath = href.split('#')[0].split('?')[0];
    const world = worldOf(destPath);
    if (world === current) return;   // animate any context change (incl. world <-> neutral)

    e.preventDefault();
    e.stopPropagation();   // own world-change clicks entirely; no other click logic should double-handle them
    const color = wipeColor(world);
    /* if the token could not be resolved (never expected), skip the custom
       property and the arrival handoff: the stylesheet's var() fallbacks
       colour the departure cover, and wipe-arrive simply paints nothing */
    try { if (color) sessionStorage.setItem('pn-wipe', color); } catch { /* storage unavailable: skip the handoff */ }
    const wipe = document.createElement('div');
    wipe.className = 'world-wipe is-in';
    if (color) wipe.style.setProperty('--wipe', color);
    document.body.appendChild(wipe);
    let done = false;
    const go = () => { if (done) return; done = true; window.location.href = href; };
    wipe.addEventListener('animationend', go);
    /* fallback only fires if animationend is missed: the REAL computed
       cover duration (+120ms margin) instead of a hand-synced constant;
       400 mirrors the stylesheet's wipe-cover if it cannot be resolved */
    setTimeout(go, (animMs(wipe) || 400) + 120);
  }, true);   // capture phase: this handler must win over any bubble-phase click logic
})();
