/**
 * Live favicon: the L-in-O mark drawn on a canvas and written to the tab icon (no network),
 * tinted per world. Modes: DRAW (external arrival), WORLDS (accent morph), PROG (leaving), SPIN (idle).
 * The static <link rel=icon> set stays in the SSR HTML for crawlers; reduced motion keeps it static.
 */
(() => {
  'use strict';
  const D = document, root = D.documentElement;

  // The mark's monochrome, matching the hardcoded #E2E8F0 glyph in draw(): tile and
  // glyph are fixed brand constants (always the dark tile), so this stays local
  // instead of following a theme token that flips in light mode.
  const MONO = [226, 232, 240];

  // '#rgb' / '#rrggbb' -> [r, g, b], or null when missing/unparseable.
  const hexRgb = (v) => {
    const m = /^#([0-9a-f]{3}|[0-9a-f]{6})$/i.exec(String(v).trim());
    if (!m) return null;
    const h = m[1].length === 3 ? m[1].replace(/./g, (c) => c + c) : m[1];
    return [parseInt(h.slice(0, 2), 16), parseInt(h.slice(2, 4), 16), parseInt(h.slice(4, 6), 16)];
  };

  // World accents come from the theme tokens, so a palette retune reaches the tab icon.
  // Safe this early: the script is deferred and app.min.css is render-blocking, so :root
  // is final. An unresolvable token falls back to the monochrome mark instead of throwing.
  const rootStyle = getComputedStyle(root);
  const token = (name) => hexRgb(rootStyle.getPropertyValue(name)) || MONO;
  const ACCENT = {
    development: token('--color-dev'),
    photography: token('--color-photo'),
    explore:     token('--color-explore'),
    neutral:     MONO, // monochrome (white) mark
  };
  const section = root.dataset.section || 'neutral';
  const world = ACCENT[section] ? section : 'neutral';

  // Per-world static swap: works even with reduced motion / canvas disabled.
  const svgLink = D.querySelector('link[rel~="icon"][type="image/svg+xml"]');
  if (svgLink) svgLink.href = world === 'neutral' ? '/favicon-mono.svg' : `/favicon-${world}.svg`;

  const reduce = matchMedia('(prefers-reduced-motion: reduce)');
  if (reduce.matches) return; // static per-world favicon is enough

  // ---- geometry (32-unit space) ----
  const RC = { x: 19, y: 15.5, r: 4.9, lw: 3.2 };
  const TOP = -Math.PI / 2;
  const ease = (t) => (t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2);
  const lerp = (a, b, t) => a.map((v, i) => v + (b[i] - v) * t);
  const rgb = (c) => `rgb(${c[0] | 0},${c[1] | 0},${c[2] | 0})`;

  function tile(ctx) {
    const r = 6;
    ctx.beginPath();
    ctx.moveTo(r, 0); ctx.arcTo(32, 0, 32, 32, r); ctx.arcTo(32, 32, 0, 32, r);
    ctx.arcTo(0, 32, 0, 0, r); ctx.arcTo(0, 0, 32, 0, r); ctx.closePath();
    ctx.fillStyle = '#0D0D1A'; ctx.fill();
  }
  function lPath(ctx) {
    ctx.beginPath();
    ctx.moveTo(7, 9); ctx.lineTo(10.5, 9); ctx.lineTo(10.5, 18.5);
    ctx.lineTo(15, 18.5); ctx.lineTo(15, 22); ctx.lineTo(7, 22); ctx.closePath();
  }

  function draw(ctx, size, acc, mode, ms, prog) {
    const t = ms / 1000;
    ctx.clearRect(0, 0, size, size);
    ctx.save();
    ctx.scale(size / 32, size / 32);
    tile(ctx);
    const a = rgb(acc);
    ctx.lineCap = 'round'; ctx.lineJoin = 'round'; ctx.lineWidth = RC.lw;

    if (mode === 'draw') {
      const e = ease(Math.min(1, prog / 0.82));
      if (e > 0.001) { ctx.beginPath(); ctx.arc(RC.x, RC.y, RC.r, TOP, TOP + e * Math.PI * 2); ctx.strokeStyle = a; ctx.stroke(); }
      const lp = Math.max(0, Math.min(1, (e - 0.35) / 0.65));
      if (lp > 0) { ctx.save(); ctx.beginPath(); ctx.rect(7, 22 - 13 * lp, 8, 13 * lp); ctx.clip(); lPath(ctx); ctx.fillStyle = '#E2E8F0'; ctx.fill(); ctx.restore(); }
      ctx.restore();
      return;
    }

    // full ring track
    ctx.beginPath(); ctx.arc(RC.x, RC.y, RC.r, 0, Math.PI * 2);
    ctx.strokeStyle = a;
    if (mode === 'spin') { ctx.globalAlpha = 0.16; ctx.stroke(); ctx.globalAlpha = 1; } else { ctx.stroke(); }

    if (mode === 'spin') {
      const rot = (t * 1.4) % (Math.PI * 2);
      ctx.beginPath(); ctx.arc(RC.x, RC.y, RC.r, rot, rot + Math.PI * 1.35); ctx.strokeStyle = a; ctx.stroke();
    } else if (mode === 'prog') {
      if (prog > 0.001) { ctx.beginPath(); ctx.arc(RC.x, RC.y, RC.r, TOP, TOP + prog * Math.PI * 2); ctx.strokeStyle = a; ctx.stroke(); }
    }
    // 'worlds' just shows the full ring while the accent morphs.

    lPath(ctx); ctx.fillStyle = '#E2E8F0'; ctx.fill();
    ctx.restore();
  }

  // ---- runtime ----
  const cv = D.createElement('canvas'); cv.width = cv.height = 64;
  const ctx = cv.getContext('2d');

  // Static links already served their SEO purpose in the SSR HTML; drive one
  // runtime PNG link so the live tab animates (browsers prefer SVG otherwise).
  [...D.querySelectorAll('link[rel~="icon"]')].forEach((l) => l.remove());
  const link = D.createElement('link'); link.rel = 'icon'; link.type = 'image/png';
  D.head.appendChild(link);

  const accent = ACCENT[world];
  let prevWorld = null;
  try { prevWorld = sessionStorage.getItem('lo:world'); sessionStorage.setItem('lo:world', world); } catch (e) { /* private mode */ }

  let internal = false;
  try { internal = !!D.referrer && new URL(D.referrer).origin === location.origin; } catch (e) { /* opaque referrer */ }

  // Entry mode (played once after load), then settle into SPIN.
  const entry = !internal ? 'draw' : (prevWorld && prevWorld !== world ? 'worlds' : 'spin');
  const fromAccent = (entry === 'worlds' && prevWorld && ACCENT[prevWorld]) ? ACCENT[prevWorld] : accent;
  const ENTRY_MS = entry === 'draw' ? 1700 : entry === 'worlds' ? 1100 : 0;

  let loadingOut = false;
  let loaded = D.readyState === 'complete';
  addEventListener('load', () => { loaded = true; phaseStart = performance.now(); }, { once: true });
  addEventListener('beforeunload', () => { loadingOut = true; });

  // Hovering a world link (home tri-zones, nav identities) morphs the accent
  // toward that world: the WORLDS transition, live in the tab.
  let hoverAccent = null;
  D.addEventListener('mouseover', (e) => {
    const a = e.target.closest && e.target.closest('a[data-world]');
    if (a && ACCENT[a.dataset.world]) hoverAccent = ACCENT[a.dataset.world];
  });
  D.addEventListener('mouseout', (e) => {
    const a = e.target.closest && e.target.closest('a[data-world]');
    if (a && !(e.relatedTarget && a.contains(e.relatedTarget))) hoverAccent = null;
  });

  const shown = (entry === 'worlds' ? fromAccent : accent).slice();
  let phaseStart = performance.now();
  let lastWrite = 0;
  let lastFrame = performance.now();

  function frame(now) {
    if (!D.hidden) {
      let mode, desired = accent, prog = 0;
      const since = now - phaseStart;

      if (loadingOut || !loaded) {
        mode = 'prog';
        // indeterminate: ease asymptotically toward ~0.9 while we wait.
        prog = 0.9 * (1 - Math.exp(-since / 900));
      } else if (since < ENTRY_MS) {
        mode = entry;
        const p = since / ENTRY_MS;
        if (entry === 'draw') prog = p;
        else if (entry === 'worlds') desired = lerp(fromAccent, accent, ease(p));
      } else {
        mode = 'spin';
      }
      if (hoverAccent) desired = hoverAccent;

      // chase the desired accent every frame so hover/world changes morph smoothly
      const dt = Math.min(100, now - lastFrame);
      const k = 1 - Math.exp(-dt / 120);
      for (let i = 0; i < 3; i++) shown[i] += (desired[i] - shown[i]) * k;

      if (now - lastWrite > 100) { // ~10/s: browsers coalesce favicon repaints at a low rate anyway, so writing faster only burns CPU for no visual gain
        lastWrite = now;
        draw(ctx, 64, shown, mode, now - phaseStart, prog);
        link.href = cv.toDataURL('image/png');
      }
    }
    lastFrame = now;
    requestAnimationFrame(frame);
  }
  // Defer all canvas/toDataURL work until after load: the static <link rel=icon> covers
  // the tab meanwhile, so the PNG encoding never weighs on TBT or LCP. The load-time
  // progress mode is skipped as a result; entry + spin still play once started.
  const startFavicon = () => {
    phaseStart = performance.now();
    lastFrame = performance.now();
    requestAnimationFrame(frame);
  };
  const deferFavicon = window.requestIdleCallback || ((cb) => setTimeout(cb, 1));
  if (D.readyState === 'complete') {
    deferFavicon(startFavicon);
  } else {
    addEventListener('load', () => deferFavicon(startFavicon), { once: true });
  }
})();
