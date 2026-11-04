/* ============================================================
   PRECISION NOIR · shared ES module utilities for screens.js,
   calendar.js and quote.js. No side effects on import.
   ============================================================ */

export const prefersReducedMotion = () =>
  window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

export const supportsViewTransitions = () => typeof document.startViewTransition === 'function';

/**
 * Read a CSS custom property (design token) as a trimmed string, from :root
 * by default. Returns '' when it is not defined, so callers supply a fallback.
 */
export const cssVar = (name, el = document.documentElement) =>
  getComputedStyle(el).getPropertyValue(name).trim();

/**
 * Read a CSS time token ('250ms', '0.25s', unitless = ms) as milliseconds.
 * Returns 0 when missing or unparseable, so callers can use `|| DEFAULT`.
 */
export function cssTimeMs(name, el = document.documentElement) {
  const m = /^(-?\d*\.?\d+)\s*(ms|s)?$/i.exec(cssVar(name, el));
  if (!m) return 0;
  return parseFloat(m[1]) * (m[2] && m[2].toLowerCase() === 's' ? 1000 : 1);
}

/* ---- Belgian public holidays (shared by calendar + anywhere) ---- */
export function easterSunday(y) {
  const a = y % 19, b = Math.floor(y / 100), c = y % 100;
  const d = Math.floor(b / 4), e = b % 4, f = Math.floor((b + 8) / 25);
  const g = Math.floor((b - f + 1) / 3), h = (19 * a + b - d - g + 15) % 30;
  const i = Math.floor(c / 4), k = c % 4;
  const l = (32 + 2 * e + 2 * i - h - k) % 7;
  const m = Math.floor((a + 11 * h + 22 * l) / 451);
  const month = Math.floor((h + l - 7 * m + 114) / 31);
  const day = ((h + l - 7 * m + 114) % 31) + 1;
  return new Date(y, month - 1, day);
}
export const isoDate = (d) =>
  d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
const addDays = (d, n) => { const r = new Date(d); r.setDate(r.getDate() + n); return r; };

const holidayCache = {};
export function belgianHolidays(y) {
  if (holidayCache[y]) return holidayCache[y];
  const e = easterSunday(y);
  const set = {};
  [[0, 1], [4, 1], [6, 21], [7, 15], [10, 1], [10, 11], [11, 25]].forEach((md) => {
    set[isoDate(new Date(y, md[0], md[1]))] = true;
  });
  set[isoDate(addDays(e, 1))] = true;   // Easter Monday
  set[isoDate(addDays(e, 39))] = true;  // Ascension
  set[isoDate(addDays(e, 50))] = true;  // Whit Monday
  holidayCache[y] = set;
  return set;
}
export function isDoubleRate(d) {
  if (d.getDay() === 0) return true;
  return !!belgianHolidays(d.getFullYear())[isoDate(d)];
}

/* ---- focus trap helper ---- */
export function focusablesIn(el) {
  return el.querySelectorAll(
    'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
  );
}

/* ---- numeric count tween (quote totals etc.) ----
   Eases el's text to `to` over ~250ms through fmt(n); first paint and reduced
   motion are instant. State lives on the element, so concurrent tweens cancel. */
export function tweenValue(el, to, fmt, dur = 250) {
  if (!el) return;
  const from = typeof el._twFrom === 'number' ? el._twFrom : null;
  el._twFrom = to;
  if (el._twRaf) { cancelAnimationFrame(el._twRaf); el._twRaf = 0; }
  if (from === null || from === to || dur <= 0 || prefersReducedMotion()) {
    el.textContent = fmt(to);
    return;
  }
  const t0 = performance.now();
  const step = (t) => {
    const k = Math.min(1, (t - t0) / dur);
    const e = 1 - Math.pow(1 - k, 3); /* ease-out cubic */
    el.textContent = fmt(from + (to - from) * e);
    el._twRaf = k < 1 ? requestAnimationFrame(step) : 0;
  };
  el._twRaf = requestAnimationFrame(step);
}
/* Stop any running tween and show static text (the dash placeholder). */
export function tweenReset(el, text) {
  if (!el) return;
  if (el._twRaf) { cancelAnimationFrame(el._twRaf); el._twRaf = 0; }
  el._twFrom = null;
  el.textContent = text;
}

/* ---- quote calculators: shared sticky mobile minibar ----
   Mirrors the live net total at the bottom of small viewports (hidden >= 901px) while
   the form is on screen and the summary is not; tapping scrolls to it. Returns { set(text) }. */
export function quoteMinibar(form, summary) {
  if (!form || !summary || !('IntersectionObserver' in window)) return null;
  const bar = document.createElement('button');
  bar.type = 'button';
  bar.className = 'qminibar';
  bar.hidden = true;
  const label = document.createElement('span');
  label.className = 'qminibar__label';
  const src = summary.querySelector('.quote__summary-bar');
  label.textContent = src ? src.textContent : '';
  const val = document.createElement('span');
  val.className = 'qminibar__val';
  val.textContent = '—';
  bar.appendChild(label);
  bar.appendChild(val);
  document.body.appendChild(bar);
  bar.addEventListener('click', () => {
    summary.scrollIntoView({ behavior: prefersReducedMotion() ? 'auto' : 'smooth', block: 'start' });
  });
  let formOn = false, summaryOn = false;
  const io = new IntersectionObserver((ents) => {
    ents.forEach((en) => {
      if (en.target === form) formOn = en.isIntersecting;
      if (en.target === summary) summaryOn = en.isIntersecting;
    });
    bar.hidden = !formOn || summaryOn;
  }, { threshold: 0 });
  io.observe(form);
  io.observe(summary);
  return { set(text) { val.textContent = text; } };
}
