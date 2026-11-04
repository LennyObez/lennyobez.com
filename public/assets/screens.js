/* ============================================================
   PRECISION NOIR · Shared behaviour (ES module, implicit defer): theme, nav,
   drawer, filters, reveal, counters, command palette, mega menu, custom select,
   syntax highlight. Every feature guards for reduced motion and support.
   ============================================================ */
import { prefersReducedMotion, supportsViewTransitions, focusablesIn } from './util.js';

/* ---------- screen behaviour (theme, nav, filters, reveal…) ---------- */
(() => {
  'use strict';
  const root = document.documentElement;
  const META = document.querySelector('meta[name="theme-color"]');
  const COLORS = { dark: '#0D0D1A', light: '#FFFFFF' };

  // Dark is always set on <html> (default or light) so the selector is explicit.
  const applyTheme = (mode) => {
    root.setAttribute('data-theme', mode === 'light' ? 'light' : 'dark');
    if (META) META.setAttribute('content', COLORS[mode] || COLORS.dark);
    // stateful label: describe the action the button performs next
    document.querySelectorAll('[data-toggle-theme]').forEach((b) => {
      const label = mode === 'light' ? b.getAttribute('data-label-dark') : b.getAttribute('data-label-light');
      if (label) b.setAttribute('aria-label', label);
    });
  };
  const currentMode = () => (root.getAttribute('data-theme') === 'light' ? 'light' : 'dark');

  // The server renders data-theme from the `theme` cookie (dark default), so the theme is
  // right before first paint with no inline script (strict CSP). This persists the choice;
  // not HttpOnly, it holds only a theme tag. OS prefers-color-scheme is deliberately NOT followed.
  const writeThemeCookie = (mode) => {
    try {
      document.cookie = `theme=${mode}; path=/; max-age=31536000; samesite=lax`
        + (location.protocol === 'https:' ? '; secure' : '');
    } catch { /* cookies blocked: the choice just won't persist */ }
  };
  const hasThemeCookie = () => /(?:^|;\s*)theme=(?:light|dark)(?:;|$)/.test(document.cookie);

  // A choice stored only in localStorage, with no cookie yet, is honored once
  // (apply + backfill the cookie so the server matches).
  let stored = null;
  try { stored = localStorage.getItem('pn-theme'); } catch { /* storage blocked */ }
  if (!hasThemeCookie() && (stored === 'light' || stored === 'dark')) {
    if (stored !== currentMode()) applyTheme(stored);
    writeThemeCookie(stored);
  }

  // Sync the theme-color meta + toggle labels to the server-rendered theme, then
  // wire the toggle; the CSS transition on <body> eases the swap.
  applyTheme(currentMode());
  document.querySelectorAll('[data-toggle-theme]').forEach((b) => {
    b.addEventListener('click', () => {
      const n = currentMode() === 'light' ? 'dark' : 'light';
      applyTheme(n);
      try { localStorage.setItem('pn-theme', n); } catch { /* storage blocked */ }
      writeThemeCookie(n);
    });
  });

  /* favicon (per-world colour + animation) lives in /assets/favicon.js */
  const nav = document.querySelector('.main-nav');
  const onScroll = () => {
    if (!nav) return;
    if ((window.scrollY || document.documentElement.scrollTop) > 24) nav.classList.add('main-nav--scrolled');
    else nav.classList.remove('main-nav--scrolled');
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* generic toggle: [data-toggle="#id"] shows/hides the target and sets aria-expanded.
     Initial focus and the Tab trap use the shared focusablesIn (util.js), which skips
     disabled controls. */
  let lastFocus = null;
  /* While a modal drawer is open, everything outside it becomes inert so
     focus and screen-reader reading cannot land behind it. The Tab trap
     below stays as the fallback where inert is unsupported. */
  const INERT_OK = typeof HTMLElement !== 'undefined' && 'inert' in HTMLElement.prototype;
  const setBackgroundInert = (el, on) => {
    if (!INERT_OK) return;
    let node = el;
    while (node && node !== document.body && node.parentElement) {
      const parent = node.parentElement;
      [...parent.children].forEach((sib) => {
        if (sib === node || sib.tagName === 'SCRIPT' || sib.tagName === 'STYLE') return;
        if (on) sib.setAttribute('inert', '');
        else sib.removeAttribute('inert');
      });
      node = parent;
    }
  };
  document.querySelectorAll('[data-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const el = document.querySelector(btn.getAttribute('data-toggle'));
      if (!el) return;
      const willOpen = el.hasAttribute('hidden');
      if (willOpen) {
        lastFocus = btn;
        el.removeAttribute('hidden');
        setBackgroundInert(el, true);
        const f = focusablesIn(el)[0];
        if (f) f.focus();
      } else {
        el.setAttribute('hidden', '');
        setBackgroundInert(el, false);
        if (lastFocus) lastFocus.focus();
      }
      btn.setAttribute('aria-expanded', String(willOpen));
    });
  });
  /* close drawer/mega on scrim click, [data-close], or Escape; trap focus */
  document.querySelectorAll('[data-close]').forEach((el) => {
    el.addEventListener('click', () => {
      const t = document.querySelector(el.getAttribute('data-close'));
      if (t) { t.setAttribute('hidden', ''); setBackgroundInert(t, false); }
      if (lastFocus) lastFocus.focus();
      document.querySelectorAll(`[data-toggle="${el.getAttribute('data-close')}"]`).forEach((b) => { b.setAttribute('aria-expanded', 'false'); });
    });
  });
  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape' && e.key !== 'Tab') return;
    const open = document.querySelector('.drawer-host:not([hidden])');
    if (!open) return;
    if (e.key === 'Escape') {
      open.setAttribute('hidden', '');
      setBackgroundInert(open, false);
      if (lastFocus) lastFocus.focus();
      /* only reset the triggers of THIS drawer, not every expanded widget */
      const sel = open.id ? `[data-toggle="#${open.id}"]` : '[data-toggle]';
      document.querySelectorAll(sel).forEach((b) => { b.setAttribute('aria-expanded', 'false'); });
      return;
    }
    /* focus trap */
    const f = focusablesIn(open);
    if (!f.length) return;
    const first = f[0], last = f[f.length - 1];
    if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
    else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
  });

  /* aria-current="page" on the drawer's nav links. The header identities and
     the section bar compute the active state server-side; the drawer template
     does not, so mark the link matching the current path here. */
  (() => {
    const here = location.pathname.replace(/\/+$/, '') || '/';
    document.querySelectorAll('.mobile-drawer__nav a[href]').forEach((a) => {
      let p;
      try { p = new URL(a.getAttribute('href'), location.href).pathname.replace(/\/+$/, '') || '/'; } catch { return; }
      if (p === here) a.setAttribute('aria-current', 'page');
    });
  })();

  /* language switcher: write the (non-HttpOnly) locale cookie BEFORE the link navigates,
     so an explicit pick overrides a stale cookie with no ?lang= in the URL; document.cookie
     is synchronous, so the cookie rides on the navigation that follows. */
  document.querySelectorAll('.lang-switcher').forEach((group) => {
    group.addEventListener('click', (e) => {
      const opt = e.target.closest('.lang-switcher__option');
      if (!opt) return;
      const lang = opt.getAttribute('data-lang');
      if (lang) {
        const secure = location.protocol === 'https:' ? '; Secure' : '';
        document.cookie = `locale=${lang}; Path=/; Max-Age=31536000; SameSite=Lax${secure}`;
      }
      group.querySelectorAll('.lang-switcher__option').forEach((o) => { o.classList.remove('lang-switcher__option--active'); });
      opt.classList.add('lang-switcher__option--active');
    });
  });

  /* compact language dropdown (small viewports): the native <details> handles
     open/close on the summary; this adds what browsers omit: close on
     outside-click and on Escape (returning focus to the summary). */
  document.querySelectorAll('[data-lang-pop]').forEach((pop) => {
    document.addEventListener('click', (e) => {
      if (pop.open && !pop.contains(e.target)) pop.open = false;
    });
    pop.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && pop.open) {
        pop.open = false;
        const s = pop.querySelector('summary');
        if (s) s.focus();
      }
    });
  });

  /* print trigger (CV download) */
  document.querySelectorAll('[data-print]').forEach((b) => {
    b.addEventListener('click', () => { window.print(); });
  });

  /* contact cloaking · email and phone are kept out of the served HTML
     and reassembled here, so scrapers find no literal address or tel:
     link. With JS off, the element's fallback text stays readable. */
  document.querySelectorAll('.cloak-mail').forEach((el) => {
    const u = el.getAttribute('data-u'), d = el.getAttribute('data-d');
    if (!u || !d) return;
    const addr = `${u}@${d}`;
    el.textContent = addr;
    if (el.tagName === 'A') el.setAttribute('href', `mailto:${addr}`);
  });
  document.querySelectorAll('.cloak-tel').forEach((el) => {
    const n = el.getAttribute('data-n');
    if (!n) return;
    const pretty = '+' + n.replace(/^(\d{2})(\d{3})(\d{2})(\d{2})(\d{2})$/, '$1 $2 $3 $4 $5');
    el.textContent = pretty;
    if (el.tagName === 'A') el.setAttribute('href', `tel:+${n}`);
  });

  /* code-block copy buttons */
  document.querySelectorAll('[data-code-copy]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const block = btn.closest('.code-block');
      if (!block) return;
      const code = block.querySelector('code');
      const text = code ? code.innerText : '';
      if (navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(text);
      const prev = btn.textContent; btn.textContent = 'Copied';
      setTimeout(() => { btn.textContent = prev; }, 1200);
    });
  });

  /* project / collection filtering: .filter-pill[data-filter] in [data-filters="#grid"] matches
     cards' data-tags. Optional: [data-filter-count], [data-filter-empty] + [data-filter-reset],
     [data-filter-group] (+ -count). The filter mirrors into the URL hash, so a view can be shared. */
  document.querySelectorAll('[data-filters]').forEach((group) => {
    const grid = document.querySelector(group.getAttribute('data-filters'));
    if (!grid) return;
    const cards = grid.querySelectorAll('[data-tags]');
    const blocks = grid.querySelectorAll('[data-filter-group]');
    const count = group.querySelector('[data-filter-count]');
    const empty = grid.parentElement ? grid.parentElement.querySelector('[data-filter-empty]') : null;
    const pad = (n) => (n < 10 ? '0' : '') + n;

    const apply = (f) => {
      // Live read per pass (shared util.js helper): flipping the OS motion
      // preference mid-session takes effect on the next filter click instead
      // of staying frozen at page-load time.
      const noMotion = prefersReducedMotion();
      let shown = 0;
      const kept = [];
      cards.forEach((c) => {
        const show = !f || f === 'all' || ` ${c.getAttribute('data-tags')} `.includes(` ${f} `);
        if (show) { shown++; kept.push(c); }
        if (noMotion) {
          c.style.display = show ? '' : 'none';
          return;
        }
        if (show) {
          if (c.style.display === 'none') {
            // Re-enter with a soft rise; double rAF so the transition runs.
            c.style.display = '';
            c.classList.add('is-filtering');
            requestAnimationFrame(() => {
              requestAnimationFrame(() => { c.classList.remove('is-filtering'); });
            });
          }
        } else if (c.style.display !== 'none') {
          c.classList.add('is-filtering');
          setTimeout(() => {
            if (c.classList.contains('is-filtering')) {
              c.style.display = 'none';
              c.classList.remove('is-filtering');
            }
          }, 160);
        }
      });
      /* register / family wrappers: a block disappears when none of its
         cards match, and its own mono counter mirrors the NN / NN idiom
         (computed from this pass, not from the animated DOM state). */
      blocks.forEach((b) => {
        const members = b.querySelectorAll('[data-tags]');
        let vis = 0;
        members.forEach((m) => { if (kept.includes(m)) vis++; });
        b.style.display = vis === 0 ? 'none' : '';
        const bc = b.querySelector('[data-filter-group-count]');
        if (bc) bc.textContent = (!f || f === 'all') ? pad(members.length) : `${pad(vis)} / ${pad(members.length)}`;
      });
      if (count) count.textContent = `${pad(shown)} / ${pad(cards.length)}`;
      if (empty) empty.hidden = shown !== 0;
    };

    const activate = (pill, updateHash) => {
      group.querySelectorAll('.filter-pill').forEach((x) => { x.classList.remove('filter-pill--active'); });
      pill.classList.add('filter-pill--active');
      const f = pill.getAttribute('data-filter');
      apply(f);
      if (updateHash) {
        try {
          history.replaceState(null, '', (!f || f === 'all')
            ? location.pathname + location.search
            : `#${encodeURIComponent(f)}`);
        } catch { /* history API unavailable */ }
      }
    };

    group.querySelectorAll('.filter-pill').forEach((p) => {
      p.addEventListener('click', () => { activate(p, true); });
    });

    // The empty state's reset button simply re-triggers the "all" pill.
    const reset = empty ? empty.querySelector('[data-filter-reset]') : null;
    const allPill = group.querySelector('.filter-pill[data-filter="all"]');
    if (reset && allPill) reset.addEventListener('click', () => { allPill.click(); });

    // Restore a shared/reloaded #tag; otherwise start on the full count.
    let initial = null;
    if (location.hash.length > 1) {
      try { initial = group.querySelector(`.filter-pill[data-filter="${CSS.escape(decodeURIComponent(location.hash.slice(1)))}"]`); } catch { /* malformed hash */ }
    }
    if (initial) activate(initial, false);
    else if (count) count.textContent = `${pad(cards.length)} / ${pad(cards.length)}`;
  });

  /* reveal · enhancement only, never permanently hides content.
     One-time read is fine here: the observer strategy is wired once at load. */
  const reduce = prefersReducedMotion();
  const items = document.querySelectorAll('.r');
  const revealAll = () => { items.forEach((el) => { el.classList.add('in'); }); };
  if (reduce || !('IntersectionObserver' in window)) {
    revealAll();
  } else {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
    }, { rootMargin: '0px 0px -6% 0px', threshold: 0.06 });
    items.forEach((el) => { io.observe(el); });
    window.setTimeout(revealAll, 1200);
  }

  /* easter egg · Konami code toggles a night-vision mode (site-wide) */
  (() => {
    const seq = ['ArrowUp', 'ArrowUp', 'ArrowDown', 'ArrowDown', 'ArrowLeft', 'ArrowRight', 'ArrowLeft', 'ArrowRight', 'b', 'a'];
    let pos = 0;
    const toast = (msg) => {
      const t = document.createElement('div');
      t.className = 'eg-toast'; t.setAttribute('role', 'status'); t.textContent = msg;
      document.body.appendChild(t);
      requestAnimationFrame(() => { t.classList.add('show'); });
      setTimeout(() => { t.classList.remove('show'); setTimeout(() => { t.remove(); }, 400); }, 2400);
    };
    window.addEventListener('keydown', (e) => {
      if (e.key.toLowerCase() === seq[pos].toLowerCase()) {
        pos++;
        if (pos === seq.length) { pos = 0; const on = document.documentElement.classList.toggle('nightvision'); toast(on ? 'NIGHT VISION · ENGAGED' : 'NIGHT VISION · OFF'); }
      } else { pos = (e.key === seq[0]) ? 1 : 0; }
    });
  })();
})();

/* ---------- progressive enhancements (view transitions, glow, cmdk…) ---------- */

const reduce = prefersReducedMotion();

/* Skipped view transitions (native cross-document ones on reduced motion or rapid
   navigation, the command palette's startViewTransition) reject with "Transition was
   skipped". Expected and harmless, so only that specific rejection is swallowed. */
window.addEventListener('unhandledrejection', (e) => {
  const msg = e && e.reason && (e.reason.message || e.reason);
  if (typeof msg === 'string' && msg.indexOf('Transition was skipped') !== -1) e.preventDefault();
});

/* JS flag (enables progressive image fade etc. only when JS runs) */
document.documentElement.classList.add('js');

/* progressive image decode fade for the .media pattern */
document.querySelectorAll('.media > img, .media > picture > img').forEach((img) => {
  if (img.complete) { img.classList.add('is-loaded'); return; }
  img.addEventListener('load', () => img.classList.add('is-loaded'), { once: true });
  img.addEventListener('error', () => img.classList.add('is-loaded'), { once: true });
});

/* ---------------------------------------------------------------
   1 · View Transitions · cross-document and declarative (@view-transition
   in screens.css), no JS. World-change clicks belong to the wipe (world-transition.js,
   capture phase), whose identical covers keep the wrapping crossfade invisible.
   --------------------------------------------------------------- */

/* ---------------------------------------------------------------
   2 · Cursor-reactive glow · the ambient glow tracks the pointer
   on fine-pointer devices; falls back to the centered glow.
   --------------------------------------------------------------- */
(function cursorGlow() {
  if (reduce || !window.matchMedia('(pointer: fine)').matches) return;
  const glows = document.querySelectorAll('.page__glow, .home-glow');
  if (!glows.length) return;
  // target follows the pointer; current trails it each frame (inertia)
  let tx = 50, ty = 8, cx = 50, cy = 8, running = false;
  function loop() {
    cx += (tx - cx) * 0.12;          // ease toward target → trailing drift
    cy += (ty - cy) * 0.12;
    glows.forEach((g) => { g.style.setProperty('--glow-x', cx.toFixed(2) + '%'); g.style.setProperty('--glow-y', cy.toFixed(2) + '%'); });
    if (Math.abs(tx - cx) > 0.1 || Math.abs(ty - cy) > 0.1) { requestAnimationFrame(loop); }
    else { running = false; }
  }
  window.addEventListener('pointermove', (e) => {
    tx = (e.clientX / window.innerWidth) * 100;
    ty = (e.clientY / window.innerHeight) * 100;
    if (!running) { running = true; requestAnimationFrame(loop); }
  }, { passive: true });
})();

/* ---------------------------------------------------------------
   2b · EXIF ticker · auto-scroll with eased hover-pause + drag
   --------------------------------------------------------------- */
(function exifTicker() {
  document.querySelectorAll('.exif-ticker').forEach((box) => {
    const track = box.querySelector('.exif-ticker__track');
    if (!track) return;
    const half = () => track.scrollWidth / 2;     // content is duplicated
    const baseSpeed = reduce ? 0 : 0.4;
    let pos = 0, factor = reduce ? 0 : 1, target = reduce ? 0 : 1;
    let vel = -baseSpeed;                          // current px/frame (carries fling momentum)
    let dragging = false, startX = 0, startPos = 0, lastX = 0, lastDX = 0;
    function frame() {
      factor += (target - factor) * 0.06;          // eased pause / resume
      if (!dragging) {
        const cruise = -baseSpeed * factor;        // normal scrolling velocity
        vel += (cruise - vel) * 0.045;             // inertia eases back to cruise
        pos += vel;
      }
      const h = half();
      if (h > 0) { if (pos <= -h) pos += h; if (pos > 0) pos -= h; }
      track.style.transform = 'translateX(' + pos.toFixed(2) + 'px)';
      requestAnimationFrame(frame);
    }
    requestAnimationFrame(frame);
    box.addEventListener('pointerenter', () => { target = 0; });
    box.addEventListener('pointerleave', () => { if (!dragging) target = reduce ? 0 : 1; });
    box.addEventListener('pointerdown', (e) => { dragging = true; startX = lastX = e.clientX; startPos = pos; lastDX = 0; box.classList.add('is-dragging'); box.setPointerCapture(e.pointerId); });
    box.addEventListener('pointermove', (e) => { if (!dragging) return; lastDX = e.clientX - lastX; lastX = e.clientX; pos = startPos + (e.clientX - startX); });
    box.addEventListener('pointerup', (e) => {
      dragging = false; box.classList.remove('is-dragging');
      vel = Math.max(-60, Math.min(60, lastDX));   // fling: momentum from the last move
      target = box.matches(':hover') ? 0 : (reduce ? 0 : 1);
      try { box.releasePointerCapture(e.pointerId); } catch (x) {}
    });
  });
})();

/* ---------------------------------------------------------------
   2c · Client logo marquee · CSS auto-scroll + drag-to-scrub with
   inertia (fling), on EVERY .logo-marquee (home + world overviews).
   Progressive enhancement: no-JS / reduced-motion keep the CSS loop.
   --------------------------------------------------------------- */
(function logoMarquee() {
  if (prefersReducedMotion()) return;
  document.querySelectorAll('.logo-marquee').forEach((marquee) => {
    if (marquee.dataset.marqueeReady) return;
    const track = marquee.querySelector('.logo-marquee__track');
    if (!track) return;
    marquee.dataset.marqueeReady = '1';
    track.style.animation = 'none';
    let half = 0, BASE = 0, pos = 0, vel = 0, last = null;
    let dragging = false, lastX = 0, lastT = 0, dragVel = 0, moved = 0;
    function tick(now) {
      if (!half) { half = (track.scrollWidth / 2) || 1; BASE = -half / 48000; vel = BASE; }
      if (last === null) last = now;
      const dt = now - last; last = now;
      if (!dragging) { vel += (BASE - vel) * Math.min(1, dt * 0.004); pos += vel * dt; }
      while (pos <= -half) pos += half;
      while (pos > 0) pos -= half;
      track.style.transform = 'translate3d(' + pos.toFixed(2) + 'px,0,0)';
      requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
    marquee.addEventListener('pointerdown', (e) => {
      dragging = true; lastX = e.clientX; lastT = e.timeStamp; dragVel = 0; moved = 0;
      try { marquee.setPointerCapture(e.pointerId); } catch (_) {}
      marquee.classList.add('is-grabbing');
    });
    marquee.addEventListener('pointermove', (e) => {
      if (!dragging) return;
      const dx = e.clientX - lastX, dt = Math.max(1, e.timeStamp - lastT);
      pos += dx; dragVel = dx / dt; lastX = e.clientX; lastT = e.timeStamp; moved += Math.abs(dx);
    });
    function release() {
      if (!dragging) return;
      dragging = false; marquee.classList.remove('is-grabbing');
      vel = dragVel; if (Math.abs(vel) < Math.abs(BASE)) vel = BASE;
    }
    marquee.addEventListener('pointerup', release);
    marquee.addEventListener('pointercancel', release);
    marquee.addEventListener('click', (e) => { if (moved > 6) { e.preventDefault(); e.stopPropagation(); } }, true);
  });
})();

/* ---------------------------------------------------------------
   3 · Scroll-driven reveal · if CSS scroll-timeline is available,
   the .r animation is declarative (see screens.css); otherwise
   the IIFE above's IntersectionObserver already handles it.
   --------------------------------------------------------------- */
if (CSS && CSS.supports && CSS.supports('animation-timeline: view()') && !reduce) {
  document.documentElement.classList.add('has-scroll-timeline');
}

/* pointer-spotlight on cards: a soft light tracks the cursor */
if (!reduce && window.matchMedia('(pointer: fine)').matches) {
  document.querySelectorAll('.cap, .project-card, .entry, .article-card').forEach((c) => {
    c.addEventListener('pointermove', (e) => {
      const r = c.getBoundingClientRect();
      c.style.setProperty('--mx', ((e.clientX - r.left) / r.width * 100).toFixed(1) + '%');
      c.style.setProperty('--my', ((e.clientY - r.top) / r.height * 100).toFixed(1) + '%');
    });
  });
}

/* scroll progress drives a fill on the section-bar */
(function scrollTint() {
  const bar = document.querySelector('.section-bar');
  // reading progress only on content-rich pages (e.g. blog articles), never home/general
  if (!bar || !document.querySelector('.post__body')) return;
  function onScroll() {
    const h = document.documentElement;
    const max = h.scrollHeight - h.clientHeight;
    const p = max > 0 ? (h.scrollTop || window.scrollY) / max : 0;
    bar.style.setProperty('--sb-progress', (p * 100).toFixed(1) + '%');
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
})();

/* count-up stats when scrolled into view */
(function counters() {
  const els = document.querySelectorAll('.stat__value, .metric__value');
  if (!els.length) return;
  if (reduce || !('IntersectionObserver' in window)) return;
  const run = (el) => {
    const m = el.textContent.match(/^(\D*)([\d.,]+)(.*)$/s);
    if (!m) return;
    const pre = m[1], rest = m[3];
    const hasComma = m[2].indexOf(',') !== -1;
    const target = parseFloat(m[2].replace(/,/g, ''));
    if (!isFinite(target)) return;
    const dur = 1100, t0 = performance.now();
    const fmt = (n) => hasComma ? Math.round(n).toLocaleString('en-US') : (Number.isInteger(target) ? String(Math.round(n)) : n.toFixed(1));
    function step(t) {
      const k = Math.min(1, (t - t0) / dur);
      const e = 1 - Math.pow(1 - k, 3);
      el.textContent = pre + fmt(target * e) + rest;
      if (k < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  };
  const io = new IntersectionObserver((ents) => {
    ents.forEach((en) => { if (en.isIntersecting) { run(en.target); io.unobserve(en.target); } });
  }, { threshold: 0.4 });
  els.forEach((el) => io.observe(el));
})();

/* 3b · The platform-aware shortcut hint lives in head-init.js: it must swap
   the glyph before first paint. */

/* ---------------------------------------------------------------
   4 · Command palette · Cmd/Ctrl-K, or click [data-command-open]
   --------------------------------------------------------------- */
(function commandPalette() {
  /* Localized destinations come from the server-built #site-nav island
     (labels translated, hrefs already localized). No hard-coded English map. */
  let NAV = null;
  try { const el = document.getElementById('site-nav'); if (el) NAV = JSON.parse(el.textContent || '{}'); } catch (e) { NAV = null; }
  if (!NAV || !Array.isArray(NAV.pages)) return;
  const LBL = NAV.labels || {};

  const DESTINATIONS = NAV.pages.map((p) => [p.label, p.href, p.world]);
  const GROUP = { recent: LBL.recent || 'Recently viewed', neutral: '', development: '', photography: '', explore: '', general: '' };
  (NAV.worlds || []).forEach((w) => { GROUP[w.key] = w.label; });

  /* record this page into recent history (full localized path, most-recent first) */
  function recentHrefs() { try { return JSON.parse(localStorage.getItem('pn-recent') || '[]'); } catch (e) { return []; } }
  (function record() {
    const cur = location.pathname || '/';
    let r = recentHrefs().filter((x) => x !== cur); r.unshift(cur);
    try { localStorage.setItem('pn-recent', JSON.stringify(r.slice(0, 6))); } catch (e) {}
  })();

  const root = document.createElement('div');
  root.className = 'cmdk'; root.id = 'cmdk'; root.hidden = true;
  root.setAttribute('role', 'dialog'); root.setAttribute('aria-modal', 'true'); root.setAttribute('aria-label', LBL.paletteLabel || 'Command palette');
  root.innerHTML =
    '<div class="cmdk__scrim" data-cmdk-close></div>' +
    '<div class="cmdk__panel" role="document">' +
      '<div class="cmdk__bar"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4-4" stroke-linecap="round"/></svg>' +
      '<input class="cmdk__input" type="text" role="combobox" aria-expanded="true" aria-controls="cmdk-list" aria-autocomplete="list" aria-label="' + (LBL.placeholder || 'Jump to a page...') + '" placeholder="' + (LBL.placeholder || 'Jump to a page...') + '" autocomplete="off"><kbd class="cmdk__esc">Esc</kbd></div>' +
      '<ul class="cmdk__list" id="cmdk-list" role="listbox"></ul>' +
    '</div>';
  document.body.appendChild(root);

  const input = root.querySelector('.cmdk__input');
  const list = root.querySelector('#cmdk-list');
  let active = 0, results = DESTINATIONS, lastFocus = null;

  function paint() {
    let html = '', lastWorld = null;
    results.forEach((d, i) => {
      if (d[2] !== lastWorld) { html += '<li class="cmdk__group" role="presentation">' + GROUP[d[2]] + '</li>'; lastWorld = d[2]; }
      html += '<li class="cmdk__item' + (i === active ? ' cmdk__item--active' : '') + '" role="option" id="cmdk-opt-' + i + '" aria-selected="' + (i === active) + '" data-href="' + d[1] + '">' +
        '<span class="cmdk__dot cmdk__dot--' + d[2] + '"></span><span class="cmdk__label">' + d[0] + '</span>' +
        '<span class="cmdk__world">' + d[2] + '</span></li>';
    });
    list.innerHTML = html || '<li class="cmdk__empty">' + (LBL.empty || 'No match') + '</li>';
    input.setAttribute('aria-activedescendant', results.length ? 'cmdk-opt-' + active : '');
  }
  function filter(q) {
    q = q.trim().toLowerCase();
    if (q) { results = DESTINATIONS.filter((d) => d[0].toLowerCase().includes(q) || d[2].includes(q)); }
    else {
      const cur = location.pathname || '/';
      const rec = recentHrefs().filter((h) => h !== cur)
        .map((h) => DESTINATIONS.find((d) => d[1] === h)).filter(Boolean)
        .map((d) => [d[0], d[1], 'recent']);
      results = rec.concat(DESTINATIONS);
    }
    active = 0; paint();
  }
  function open() {
    lastFocus = document.activeElement;
    root.hidden = false; document.body.style.overflow = 'hidden';
    input.value = ''; filter(''); input.focus();
  }
  function close() {
    root.hidden = true; document.body.style.overflow = '';
    if (lastFocus && lastFocus.focus) lastFocus.focus();
  }
  function go(i) {
    const item = results[i]; if (!item) return;
    if (supportsViewTransitions() && !reduce) {
      const vt = document.startViewTransition(() => { location.href = item[1]; });
      if (vt && vt.finished) vt.finished.catch(() => {});
    } else location.href = item[1];
  }

  document.addEventListener('keydown', (e) => {
    if ((e.metaKey || e.ctrlKey) && (e.key === 'k' || e.key === 'K')) { e.preventDefault(); root.hidden ? open() : close(); return; }
    if (root.hidden) return;
    if (e.key === 'Escape') { e.preventDefault(); close(); }
    else if (e.key === 'ArrowDown') { e.preventDefault(); active = Math.min(active + 1, results.length - 1); paint(); }
    else if (e.key === 'ArrowUp') { e.preventDefault(); active = Math.max(active - 1, 0); paint(); }
    else if (e.key === 'Enter') { e.preventDefault(); go(active); }
    else if (e.key === 'Tab') {
      const f = focusablesIn(root); if (!f.length) return;
      const first = f[0], last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });
  input.addEventListener('input', () => filter(input.value));
  list.addEventListener('click', (e) => {
    const li = e.target.closest('.cmdk__item'); if (!li) return;
    go(results.findIndex((d) => d[1] === li.getAttribute('data-href')));
  });
  root.querySelector('[data-cmdk-close]').addEventListener('click', close);
  root.querySelector('.cmdk__esc').addEventListener('click', close);
  document.querySelectorAll('[data-command-open]').forEach((b) => b.addEventListener('click', open));
})();

/* ---------------------------------------------------------------
   5 · Mega menu · server-rendered panels (.megahost > .megamenu) open
   on hover/focus via CSS, so they work without JS. This only adds arrow
   keys + Escape and never builds panels: one panel per world.
   --------------------------------------------------------------- */
(function megaMenu() {
  const hosts = document.querySelectorAll('.main-nav__identities .megahost');
  if (!hosts.length) return;

  hosts.forEach((host) => {
    const link = host.querySelector('.main-nav__identity');
    const panel = host.querySelector('.megamenu');
    if (!link || !panel) return;
    const items = () => [...panel.querySelectorAll('.megamenu__featured, .megamenu__item')];

    /* the panel reveals on hover / focus-within (CSS); mirror that visible
       state into aria-expanded on the trigger so AT announces it. */
    let hovered = false, focused = false;
    const sync = () => link.setAttribute('aria-expanded', String(hovered || focused));
    host.addEventListener('pointerenter', () => { hovered = true; sync(); });
    host.addEventListener('pointerleave', () => { hovered = false; sync(); });
    host.addEventListener('focusin', () => { focused = true; sync(); });
    host.addEventListener('focusout', (e) => { if (!host.contains(e.relatedTarget)) { focused = false; sync(); } });

    link.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowDown') { e.preventDefault(); const f = items()[0]; if (f) f.focus(); }
    });
    panel.addEventListener('keydown', (e) => {
      const list = items();
      const i = list.indexOf(document.activeElement);
      if (e.key === 'ArrowDown') { e.preventDefault(); (list[i + 1] || list[0]).focus(); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); (list[i - 1] || link).focus(); }
      else if (e.key === 'Escape') { e.preventDefault(); link.focus(); }
    });
  });
})();

/* ---------------------------------------------------------------
   6 · Custom select · the native option popup cannot be styled, so
   enhance each <select> into an accessible listbox. The native
   <select> is kept (visually hidden) for form submit + no-JS.
   --------------------------------------------------------------- */
(function customSelect() {
  document.querySelectorAll('.field select').forEach((sel) => {
    if (sel.dataset.enhanced) return;
    sel.dataset.enhanced = '1';
    const field = sel.closest('.field');
    const labelId = (field && field.querySelector('.field__label')) ? (field.querySelector('.field__label').id || ('lbl-' + Math.random().toString(36).slice(2, 7))) : '';
    if (field && field.querySelector('.field__label') && !field.querySelector('.field__label').id) field.querySelector('.field__label').id = labelId;

    const wrap = document.createElement('div');
    wrap.className = 'cselect';
    const btn = document.createElement('button');
    btn.type = 'button'; btn.className = 'cselect__btn';
    btn.setAttribute('aria-haspopup', 'listbox'); btn.setAttribute('aria-expanded', 'false');
    // Label = field label + the button's own content (the selected value);
    // btn.id must exist BEFORE the reference or the second id is empty.
    btn.id = 'cs-btn-' + Math.random().toString(36).slice(2, 7);
    if (labelId) btn.setAttribute('aria-labelledby', labelId + ' ' + btn.id);
    const listId = 'cs-list-' + Math.random().toString(36).slice(2, 7);
    const list = document.createElement('ul');
    list.className = 'cselect__list'; list.id = listId; list.setAttribute('role', 'listbox'); list.hidden = true;
    if (labelId) list.setAttribute('aria-labelledby', labelId);
    btn.setAttribute('aria-controls', listId);

    const opts = [...sel.options];
    let activeIdx = Math.max(0, sel.selectedIndex);
    btn.innerHTML = '<span class="cselect__value">' + opts[sel.selectedIndex].text + '</span><svg class="cselect__caret" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 9l6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    opts.forEach((o, i) => {
      const li = document.createElement('li');
      li.className = 'cselect__opt'; li.setAttribute('role', 'option'); li.id = listId + '-' + i;
      li.setAttribute('aria-selected', String(i === sel.selectedIndex));
      li.textContent = o.text;
      li.addEventListener('click', () => { choose(i); closeList(); btn.focus(); });
      list.appendChild(li);
    });

    function paintActive() {
      [...list.children].forEach((li, i) => li.classList.toggle('cselect__opt--active', i === activeIdx));
      const el = list.children[activeIdx];
      if (el) { list.setAttribute('aria-activedescendant', el.id); el.scrollIntoView({ block: 'nearest' }); }
    }
    function choose(i) {
      sel.selectedIndex = i; activeIdx = i;
      btn.querySelector('.cselect__value').textContent = opts[i].text;
      [...list.children].forEach((li, k) => li.setAttribute('aria-selected', String(k === i)));
      sel.dispatchEvent(new Event('change', { bubbles: true }));
    }
    function openList() { list.hidden = false; btn.setAttribute('aria-expanded', 'true'); activeIdx = sel.selectedIndex < 0 ? 0 : sel.selectedIndex; paintActive(); }
    function closeList() { list.hidden = true; btn.setAttribute('aria-expanded', 'false'); }
    function toggle() { list.hidden ? openList() : closeList(); }

    btn.addEventListener('click', toggle);
    btn.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowDown' || e.key === 'Enter' || e.key === ' ') { e.preventDefault(); if (list.hidden) openList(); else { activeIdx = Math.min(activeIdx + 1, opts.length - 1); paintActive(); } }
      else if (e.key === 'ArrowUp') { e.preventDefault(); if (!list.hidden) { activeIdx = Math.max(activeIdx - 1, 0); paintActive(); } }
      else if (e.key === 'Escape') { closeList(); }
    });
    list.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowDown') { e.preventDefault(); activeIdx = Math.min(activeIdx + 1, opts.length - 1); paintActive(); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); activeIdx = Math.max(activeIdx - 1, 0); paintActive(); }
      else if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); choose(activeIdx); closeList(); btn.focus(); }
      else if (e.key === 'Escape') { e.preventDefault(); closeList(); btn.focus(); }
    });
    document.addEventListener('click', (e) => { if (!wrap.contains(e.target)) closeList(); });

    sel.parentNode.insertBefore(wrap, sel);
    wrap.appendChild(btn); wrap.appendChild(list); wrap.appendChild(sel);
    sel.classList.add('cselect__native');
    sel.setAttribute('tabindex', '-1'); sel.setAttribute('aria-hidden', 'true');
  });
})();

/* ---------------------------------------------------------------
   7 · Syntax highlighting · dependency-free, CSP-safe. Highlights
   <pre><code data-lang="..."> blocks that contain raw text (skips
   any block that already has child elements / manual tokens).
   --------------------------------------------------------------- */
(function highlight() {
  const KW = {
    php: 'abstract|and|array|as|bool|break|callable|case|catch|class|const|continue|declare|default|do|echo|else|elseif|enum|extends|final|finally|float|fn|for|foreach|function|global|if|implements|instanceof|int|interface|match|namespace|new|or|print|private|protected|public|readonly|return|self|static|string|switch|throw|trait|try|use|var|void|while|yield',
    rust: 'as|async|await|break|const|continue|crate|dyn|else|enum|extern|false|fn|for|if|impl|in|let|loop|match|mod|move|mut|pub|ref|return|self|Self|static|struct|super|trait|true|type|unsafe|use|where|while|Some|None|Ok|Err|String|Vec',
    js: 'async|await|break|case|catch|class|const|continue|default|delete|do|else|export|extends|false|finally|for|from|function|if|import|in|instanceof|let|new|null|of|return|super|switch|this|throw|true|try|typeof|var|void|while|yield',
    ts: 'any|as|async|await|boolean|break|case|catch|class|const|continue|declare|default|do|else|enum|export|extends|false|finally|for|from|function|if|implements|import|in|instanceof|interface|let|namespace|new|null|number|of|private|public|readonly|return|string|super|switch|this|throw|true|try|type|typeof|var|void|while|yield',
    bash: 'if|then|elif|else|fi|for|in|do|done|while|until|case|esac|function|echo|export|local|return|source|set|cd',
    nginx: 'server|location|listen|root|index|server_name|proxy_pass|add_header|ssl_certificate|ssl_certificate_key|include|http|events|worker_processes|gzip|return|rewrite|try_files|fastcgi_pass'
  };
  const esc = (s) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

  // Precompile one keyword regex per language from the static KW table above.
  // Inputs are hardcoded constants (never request/user data), so this is not a
  // ReDoS surface; compiling once also avoids rebuilding the regex on every call.
  const KW_RE = {};
  for (const k in KW) { KW_RE[k] = new RegExp('\\b(' + KW[k] + ')\\b', 'g'); }

  function highlightCLike(raw, lang) {
    const kw = KW_RE[lang] || KW_RE.js;
    // tokens captured first as comments/strings so we don't recolor inside them
    const re = /(\/\*[\s\S]*?\*\/|\/\/[^\n]*|#[^\n]*)|("(?:\\.|[^"\\])*"|'(?:\\.|[^'\\])*'|`(?:\\.|[^`\\])*`)|(\b0x[0-9a-fA-F]+\b|\b\d+\.?\d*\b)/g;
    let out = '', last = 0, m;
    function plain(t) {
      // keywords + function-calls in a non-comment/string segment
      return esc(t)
        .replace(kw, '<span class="tok-key">$1</span>')
        .replace(/\b([A-Za-z_][\w]*)(\s*\()/g, '<span class="tok-fn">$1</span>$2');
    }
    while ((m = re.exec(raw)) !== null) {
      out += plain(raw.slice(last, m.index));
      if (m[1]) out += '<span class="tok-com">' + esc(m[1]) + '</span>';
      else if (m[2]) out += '<span class="tok-str">' + esc(m[2]) + '</span>';
      else if (m[3]) out += '<span class="tok-num">' + esc(m[3]) + '</span>';
      last = re.lastIndex;
    }
    out += plain(raw.slice(last));
    return out;
  }
  function highlightCss(raw) {
    const re = /(\/\*[\s\S]*?\*\/)|("(?:\\.|[^"\\])*"|'(?:\\.|[^'\\])*')|(#[0-9a-fA-F]{3,8}\b)|(@[\w-]+)|(--[\w-]+)|(\b\d+\.?\d*(?:px|rem|em|%|vh|vw|s|ms|deg|fr|ch)?\b)/g;
    let out = '', last = 0, m;
    while ((m = re.exec(raw)) !== null) {
      out += esc(raw.slice(last, m.index));
      if (m[1]) out += '<span class="tok-com">' + esc(m[1]) + '</span>';
      else if (m[2]) out += '<span class="tok-str">' + esc(m[2]) + '</span>';
      else if (m[3]) out += '<span class="tok-num">' + esc(m[3]) + '</span>';
      else if (m[4]) out += '<span class="tok-key">' + esc(m[4]) + '</span>';
      else if (m[5]) out += '<span class="tok-attr">' + esc(m[5]) + '</span>';
      else if (m[6]) out += '<span class="tok-num">' + esc(m[6]) + '</span>';
      last = re.lastIndex;
    }
    out += esc(raw.slice(last));
    return out;
  }
  function highlightHtml(raw) {
    // single pass over the escaped source; never re-scans inserted markup
    const e = esc(raw);
    const re = /(&lt;!--[\s\S]*?--&gt;)|(&lt;\/?)([a-zA-Z][\w-]*)|(\s[a-zA-Z-]+)(=)("[^"]*")/g;
    let out = '', last = 0, m;
    while ((m = re.exec(e)) !== null) {
      out += e.slice(last, m.index);
      if (m[1] !== undefined) out += '<span class="tok-com">' + m[1] + '</span>';
      else if (m[3] !== undefined) out += m[2] + '<span class="tok-tag">' + m[3] + '</span>';
      else if (m[4] !== undefined) out += '<span class="tok-attr">' + m[4] + '</span>' + m[5] + '<span class="tok-str">' + m[6] + '</span>';
      last = re.lastIndex;
    }
    out += e.slice(last);
    return out;
  }

  document.querySelectorAll('pre code[data-lang]').forEach((code) => {
    const lang = code.getAttribute('data-lang');
    const fn = lang === 'css' ? highlightCss : (lang === 'html' ? highlightHtml : (r) => highlightCLike(r, lang));
    const lines = code.querySelectorAll('.ln');
    if (lines.length) { lines.forEach((ln) => { ln.innerHTML = fn(ln.textContent); }); }
    else { code.innerHTML = fn(code.textContent); }
  });
})();

/* ---------------------------------------------------------------
   8 · Link preview · hover/focus of an in-content link shows the target
   page's generated Open Graph card (window.LINK_CARDS maps path -> card id).
   Pure enhancement; touch devices skip the hover.
   --------------------------------------------------------------- */
(function linkPreview() {
  const DATA = window.LINK_CARDS;
  const main = document.getElementById('main');
  if (!DATA || !main) return;
  const fine = window.matchMedia('(pointer: fine)').matches;
  const LOCALE = (document.documentElement.lang || 'en').slice(0, 2);

  const norm = (p) => (p.length > 1 && p.endsWith('/')) ? p.slice(0, -1) : p;
  const isRoot = (p) => p === '/' || /^\/(en|fr|nl|de)$/.test(p);
  function idFor(a) {
    // The development entry hub draws its own SVG page-preview per card, so the
    // hover link-card is suppressed there (no redundant double preview).
    if (a.closest('.hub-path')) return null;
    // The entry page suppresses previews on its big world zones; only the client
    // logo marquee opts back in.
    if (document.body.hasAttribute('data-home') && !a.closest('.logo-marquee')) return null;
    let url; try { url = new URL(a.href, location.href); } catch (e) { return null; }
    if (url.origin !== location.origin) return null;
    const p = norm(url.pathname);
    if (p === norm(location.pathname)) return null;            // no self-preview
    if (DATA[p]) return DATA[p];
    // fall back to the nearest ancestor section card so detail/article links
    // still preview the area they belong to, but never the bare home/root.
    const parts = p.split('/');
    while (parts.length > 2) {
      parts.pop();
      const parent = parts.join('/');
      if (isRoot(parent)) break;
      if (DATA[parent]) return DATA[parent];
    }
    return null;
  }

  const tip = document.createElement('div');
  tip.className = 'linktip'; tip.setAttribute('aria-hidden', 'true'); tip.hidden = true;
  const picture = document.createElement('picture');
  const srcAvif = document.createElement('source'); srcAvif.type = 'image/avif';
  const srcWebp = document.createElement('source'); srcWebp.type = 'image/webp';
  const img = document.createElement('img');
  img.className = 'linktip__img'; img.alt = ''; img.decoding = 'async';
  img.width = 1200; img.height = 630;
  picture.appendChild(srcAvif); picture.appendChild(srcWebp); picture.appendChild(img);
  tip.appendChild(picture);
  const cta = document.createElement('span');
  cta.className = 'linktip__cta';
  cta.textContent = document.documentElement.getAttribute('data-linkcta') || 'Open';
  tip.appendChild(cta);
  document.body.appendChild(tip);

  let current = null, hideTimer = 0;
  function place(a) {
    const r = a.getBoundingClientRect();
    tip.hidden = false;                                        // unhide to measure
    const tw = tip.offsetWidth, th = tip.offsetHeight, gap = 10, pad = 12;
    const left = Math.max(pad, Math.min(r.left, window.innerWidth - tw - pad));
    let top = r.bottom + gap;
    if (top + th > window.innerHeight - pad) top = r.top - th - gap;   // flip above
    tip.style.left = left + 'px';
    tip.style.top = Math.max(pad, top) + 'px';
  }
  function show(a, id) {
    clearTimeout(hideTimer);
    current = a;
    const base = '/assets/og/' + id + '.' + LOCALE;
    if (img.getAttribute('src') !== base + '.png') {
      srcAvif.srcset = base + '.avif';
      srcWebp.srcset = base + '.webp';
      img.setAttribute('src', base + '.png');
    }
    place(a);
    requestAnimationFrame(() => { tip.classList.add('is-shown'); });
  }
  function hide() {
    current = null;
    tip.classList.remove('is-shown');
    hideTimer = setTimeout(() => { tip.hidden = true; }, 260);
  }

  main.addEventListener('pointerover', (e) => {
    if (!fine) return;
    const a = e.target.closest('a[href]');
    if (!a || a === current || !main.contains(a)) return;
    const id = idFor(a);
    if (id) show(a, id);
  });
  main.addEventListener('pointerout', (e) => {
    if (!fine) return;
    const a = e.target.closest('a[href]');
    if (a && a === current && !a.contains(e.relatedTarget)) hide();
  });
  main.addEventListener('focusin', (e) => {
    const a = e.target.closest('a[href]');
    if (!a || !main.contains(a)) return;
    const id = idFor(a);
    if (id) show(a, id);
  });
  main.addEventListener('focusout', (e) => {
    const a = e.target.closest('a[href]');
    if (a && a === current) hide();
  });
  /* keep the card glued to its link while scrolling (so keyboard focus, which
     scrolls the link into view, doesn't flash it away); drop it once the link
     leaves the viewport. rAF-throttled to one layout read per frame. */
  let raf = 0;
  window.addEventListener('scroll', () => {
    if (!current || raf) return;
    raf = requestAnimationFrame(() => {
      raf = 0;
      if (!current) return;
      const r = current.getBoundingClientRect();
      if (r.bottom < 0 || r.top > window.innerHeight) { hide(); return; }
      place(current);
    });
  }, { passive: true });

  /* Preload the distinct OG cards for this page's links once, on idle, so the
     first hover of each is instant (no per-hover fetch delay). */
  (() => {
    const run = () => {
      const seen = {};
      main.querySelectorAll('a[href]').forEach((a) => {
        const id = idFor(a);
        if (id && !seen[id]) { seen[id] = 1; const im = new Image(); im.decoding = 'async'; im.src = `/assets/og/${id}.${LOCALE}.webp`; }
      });
    };
    if ('requestIdleCallback' in window) requestIdleCallback(run, { timeout: 3000 });
    else setTimeout(run, 1200);
  })();
})();
