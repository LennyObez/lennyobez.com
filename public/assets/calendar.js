/* ============================================================
   PRECISION NOIR · Shared calendar (dev + photography) + photo quote pricing,
   over a hidden date input. The grid is a labelled role=group of buttons, not an
   ARIA grid, which would demand role=row and forbid aria-pressed (axe: aria-required-parent).
   ============================================================ */
import { isoDate, isDoubleRate, prefersReducedMotion, tweenValue, tweenReset, quoteMinibar } from './util.js';

// Month/day names come from Intl on the <html> lang; UI micro-strings come from
// data-label-* on each [data-calendar] root, so resources/lang stays the source of
// truth. Jan 1 2024 was a Monday, so the weekday list runs Mon..Sun like the grid.
const LANG = (document.documentElement.lang || 'en').slice(0, 2);
const capitalize = (s) => s.charAt(0).toUpperCase() + s.slice(1);
const monthLabel = (d) => capitalize(d.toLocaleDateString(LANG, { month: 'long', year: 'numeric' }));
const longDate = (d) => d.toLocaleDateString(LANG, { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
const DOW = Array.from({ length: 7 }, (_, i) => capitalize(new Date(2024, 0, 1 + i).toLocaleDateString(LANG, { weekday: 'short' })));

// Build each calendar during idle time: deferring this below-the-fold, DOM-heavy
// construction keeps Total Blocking Time low, and the 2 s timeout guarantees it
// is ready before a user could scroll to it.
const whenIdle = (fn) => ('requestIdleCallback' in window ? requestIdleCallback(fn, { timeout: 2000 }) : setTimeout(fn, 200));

document.querySelectorAll('[data-calendar]').forEach((root) => whenIdle(() => {
  // Server-emitted localized strings per calendar root, English fallbacks if one is
  // missing. ':days' is the i18n placeholder left verbatim by @t() and filled in below.
  const attr = (name, fallback) => root.getAttribute(name) || fallback;
  const L = {
    selected: attr('data-label-selected', 'Selected'),
    dbl: attr('data-label-double', 'double rate'),
    std: attr('data-label-standard', 'standard rate'),
    prev: attr('data-label-prev', 'Previous month'),
    next: attr('data-label-next', 'Next month'),
    sunday: attr('data-label-sunday', 'Sunday / public holiday, charged x2'),
    toosoon: attr('data-label-too-soon', 'Too soon: I cannot deliver a project inside :days days'),
  };
  const today = new Date(); today.setHours(0, 0, 0, 0);
  let view = new Date(today.getFullYear(), today.getMonth(), 1);
  let selected = null;
  let focusDay = new Date(today);              // roving focus target
  const hidden = document.querySelector(root.getAttribute('data-target') || '');
  const out = root.querySelector('[data-cal-out]');
  const noRate = root.hasAttribute('data-no-rate');
  const leadDays = parseInt(root.getAttribute('data-min-lead') || '0', 10);
  const minDate = new Date(today); minDate.setDate(minDate.getDate() + leadDays);
  // open on the first selectable month (after the lead time), not a fully-blocked current month
  view = new Date(minDate.getFullYear(), minDate.getMonth(), 1);
  focusDay = new Date(minDate);

  const head = document.createElement('div'); head.className = 'cal__head';
  const label = document.createElement('div'); label.className = 'cal__month'; label.id = `cal-label-${Math.random().toString(36).slice(2, 7)}`;
  const nav = document.createElement('div'); nav.className = 'cal__nav';
  const prev = mkNav(L.prev, 'M15 5l-7 7 7 7');
  const next = mkNav(L.next, 'M9 5l7 7-7 7');
  nav.appendChild(prev); nav.appendChild(next);
  head.appendChild(label); head.appendChild(nav);
  const grid = document.createElement('div'); grid.className = 'cal__grid';
  grid.setAttribute('role', 'group'); grid.setAttribute('aria-labelledby', label.id);
  root.appendChild(head); root.appendChild(grid);
  const legend = document.createElement('div'); legend.className = 'cal__legend';
  // Legend text comes from data attributes, so it is inserted as text
  // nodes (never innerHTML) to keep the DOM injection-proof by construction.
  const legendRow = (mod, text) => {
    const s = document.createElement('span'); const i = document.createElement('i');
    if (mod) i.className = mod;
    s.appendChild(i); s.appendChild(document.createTextNode(` ${text}`));
    legend.appendChild(s); root.appendChild(legend);
  };
  if (!noRate) legendRow('', L.sunday);
  else if (leadDays) legendRow('cal__legend-blocked', L.toosoon.replace(':days', String(leadDays)));
  if (out) root.appendChild(out);

  function mkNav(t, path) {
    const b = document.createElement('button');
    b.type = 'button'; b.className = 'btn btn--icon'; b.setAttribute('aria-label', t);
    // Static local markup only (the path constant above), never external input.
    b.innerHTML = `<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="${path}" stroke-linecap="round" stroke-linejoin="round"/></svg>`;
    return b;
  }

  function render() {
    label.textContent = monthLabel(view);
    grid.innerHTML = '';
    // Weekday initials are visual column captions only; each day button
    // announces its full localized date, so screen readers skip this row.
    DOW.forEach((d) => { const c = document.createElement('div'); c.className = 'cal__dow'; c.setAttribute('aria-hidden', 'true'); c.textContent = d; grid.appendChild(c); });
    const first = new Date(view.getFullYear(), view.getMonth(), 1);
    const startPad = (first.getDay() + 6) % 7;
    for (let p = 0; p < startPad; p++) { const pad = document.createElement('div'); pad.className = 'cal__day cal__pad'; pad.setAttribute('aria-hidden', 'true'); grid.appendChild(pad); }
    const days = new Date(view.getFullYear(), view.getMonth() + 1, 0).getDate();
    const focusInView = focusDay.getFullYear() === view.getFullYear() && focusDay.getMonth() === view.getMonth();
    for (let n = 1; n <= days; n++) {
      const date = new Date(view.getFullYear(), view.getMonth(), n);
      const btn = document.createElement('button');
      btn.type = 'button'; btn.className = 'cal__day'; btn.textContent = n;
      const dbl = isDoubleRate(date) && !noRate;
      const past = date < today;
      const blocked = leadDays > 0 && date < minDate;
      if (dbl) btn.classList.add('cal__day--double');
      if (blocked) btn.classList.add('cal__day--blocked');
      if (past || blocked) btn.disabled = true;
      btn.setAttribute('aria-label', longDate(date) + (dbl ? `, ${L.dbl}` : ''));
      btn.setAttribute('aria-pressed', selected && isoDate(selected) === isoDate(date) ? 'true' : 'false');
      // roving tabindex: exactly one focusable day
      const isFocus = focusInView ? n === focusDay.getDate() : (n === 1);
      btn.tabIndex = (isFocus && !btn.disabled) ? 0 : -1;
      btn._date = date; btn._dbl = dbl;
      btn.addEventListener('click', () => select(date, dbl));
      grid.appendChild(btn);
    }
  }

  function dayButtons() { return [...grid.querySelectorAll('.cal__day:not(.cal__pad)')]; }
  function focusDate(d) {
    focusDay = d;
    if (d.getFullYear() !== view.getFullYear() || d.getMonth() !== view.getMonth()) { view = new Date(d.getFullYear(), d.getMonth(), 1); render(); }
    const target = dayButtons().find((b) => b._date && isoDate(b._date) === isoDate(d) && !b.disabled);
    if (target) { dayButtons().forEach((b) => (b.tabIndex = -1)); target.tabIndex = 0; target.focus(); }
  }

  grid.addEventListener('keydown', (e) => {
    if (!e.target.classList.contains('cal__day')) return;
    const cur = e.target._date; if (!cur) return;
    const d = new Date(cur); let handled = true;
    switch (e.key) {
      case 'ArrowRight': d.setDate(d.getDate() + 1); break;
      case 'ArrowLeft': d.setDate(d.getDate() - 1); break;
      case 'ArrowDown': d.setDate(d.getDate() + 7); break;
      case 'ArrowUp': d.setDate(d.getDate() - 7); break;
      case 'Home': d.setDate(d.getDate() - ((d.getDay() + 6) % 7)); break;
      case 'End': d.setDate(d.getDate() + (6 - ((d.getDay() + 6) % 7))); break;
      case 'PageUp': d.setMonth(d.getMonth() - 1); break;
      case 'PageDown': d.setMonth(d.getMonth() + 1); break;
      case 'Enter': case ' ': select(cur, e.target._dbl); return;
      default: handled = false;
    }
    if (handled) { e.preventDefault(); if (d >= today) focusDate(d); }
  });

  function select(date, dbl) {
    selected = date; focusDay = date;
    if (hidden) hidden.value = isoDate(date);
    if (out) {
      // Same reason as the legend: attribute-sourced strings go in as text
      // nodes; only the <b> around the date is created structurally.
      out.textContent = '';
      out.appendChild(document.createTextNode(`${L.selected}: `));
      const b = document.createElement('b'); b.textContent = longDate(date); out.appendChild(b);
      if (!noRate) out.appendChild(document.createTextNode(` · ${dbl ? L.dbl : L.std}`));
    }
    root.setAttribute('data-double', dbl ? '1' : '0');
    render();
    root.dispatchEvent(new CustomEvent('cal:select', { bubbles: true, detail: { date: isoDate(date), double: dbl } }));
  }

  prev.addEventListener('click', () => { view.setMonth(view.getMonth() - 1); render(); });
  next.addEventListener('click', () => { view.setMonth(view.getMonth() + 1); render(); });
  render();
}));

/* ---- photography quote pricing: base + options, additive usage rights, schedule
   multiplier, on-site travel -> net / VAT / gross + a 30% deposit of gross (terms
   of sale art. C.1.1). Indicative only. ---- */
const pqForm = document.getElementById('pq-form');
if (pqForm) {
  const live = document.getElementById('pq-live'); if (live) live.hidden = false;
  const noscript = document.getElementById('pq-noscript'); if (noscript) noscript.hidden = true;
  const netEl = document.getElementById('pq-net');
  const vatEl = document.getElementById('pq-vat');
  const grossEl = document.getElementById('pq-gross');
  const depositEl = document.getElementById('pq-deposit');
  const breakdown = document.getElementById('pq-breakdown');
  const estNet = document.getElementById('pq-est-net');
  const estGross = document.getElementById('pq-est-gross');
  const estType = document.getElementById('pq-est-type');
  const estOpts = document.getElementById('pq-est-options');
  const estUsage = document.getElementById('pq-est-usage');
  const estSched = document.getElementById('pq-est-schedule');
  const estTravel = document.getElementById('pq-est-travel');
  const estPersons = document.getElementById('pq-est-persons');
  const EUR = (n) => '\u20ac' + Math.round(n).toLocaleString('en-US');
  const DASH = '\u2014';
  /* Money outputs count-tween toward the new figure (~250ms, instant under
     reduced motion); "off" resets to the dash so the next tween starts fresh. */
  const setMoney = (el, on, n) => { if (!el) return; if (on) tweenValue(el, Math.round(n), EUR); else tweenReset(el, DASH); };
  /* Sticky mobile minibar mirroring the net total (CSS hides it >= 901px). */
  const minibar = quoteMinibar(pqForm, document.querySelector('.quote__summary'));

  function compute() {
    const lines = [];
    const type = pqForm.querySelector('input[name="ptype"]:checked');
    const base = type ? (parseFloat(type.getAttribute('data-price')) || 0) : 0;
    if (type) lines.push([type.getAttribute('data-label'), base]);
    let opts = 0;
    pqForm.querySelectorAll('input[name="popt"]:checked').forEach((c) => {
      const p = parseFloat(c.getAttribute('data-price')) || 0; opts += p; lines.push([c.getAttribute('data-label'), p]);
    });
    const sub = base + opts;
    const usage = pqForm.querySelector('input[name="pusage"]:checked');
    const uplift = usage ? (parseFloat(usage.getAttribute('data-uplift')) || 0) : 0;
    const upAmt = Math.round(sub * uplift);
    if (upAmt) lines.push([usage.getAttribute('data-label'), upAmt]);
    const sched = pqForm.querySelector('input[name="pschedule"]:checked');
    const mult = sched ? (parseFloat(sched.getAttribute('data-mult')) || 1) : 1;
    const scaled = (sub + upAmt) * mult;
    if (mult !== 1 && sched) lines.push([sched.getAttribute('data-label'), Math.round(scaled - (sub + upAmt))]);
    /* Per-person surcharge for ID photos only (the session covers one person):
       a quantity, like kilometres, not a fixed-price option. */
    let persons = 0;
    let personsAmt = 0;
    const pField = document.getElementById('pq-persons-field');
    const pIn = pqForm.querySelector('input[name="extra_persons"]');
    const isId = !!type && type.value === 'idphoto';
    if (pField) pField.hidden = !isId;
    if (pIn && isId) {
      persons = Math.max(0, Math.min(20, parseInt(pIn.value, 10) || 0));
      personsAmt = persons * (parseFloat(pIn.getAttribute('data-per-person')) || 0);
      if (personsAmt) lines.push([`${pqForm.getAttribute('data-bd-persons') || 'Extra'} (${persons})`, personsAmt]);
    }
    let travel = 0;
    let km = 0;
    const tIn = pqForm.querySelector('input[name="travel_km"]');
    if (tIn) {
      km = Math.max(0, Math.min(2000, parseInt(tIn.value, 10) || 0));
      travel = km * (parseFloat(tIn.getAttribute('data-per-km')) || 0);
      if (travel) lines.push([`${pqForm.getAttribute('data-bd-travel') || 'Travel'} (${km} km)`, travel]);
    }
    const sel = {
      type: type ? type.value : '',
      options: Array.from(pqForm.querySelectorAll('input[name="popt"]:checked')).map((c) => c.value),
      usage: usage ? usage.value : '',
      schedule: sched ? sched.value : '',
      km: km,
      persons: persons,
    };
    return { net: Math.round(scaled + travel), lines, sel };
  }

  function render() {
    const r = compute(); const on = r.net > 0;
    const vat = r.net * 0.21, gross = r.net * 1.21;
    setMoney(netEl, on, r.net);
    setMoney(vatEl, on, vat);
    setMoney(grossEl, on, gross);
    setMoney(depositEl, on, gross * 0.3);
    if (minibar) minibar.set(on ? EUR(r.net) : DASH);
    if (breakdown) {
      breakdown.textContent = '';
      r.lines.forEach((l) => {
        const row = document.createElement('div'); row.className = 'breakdown__row';
        const a = document.createElement('span'); a.textContent = l[0];
        const b = document.createElement('span'); b.textContent = EUR(l[1]);
        row.appendChild(a); row.appendChild(b); breakdown.appendChild(row);
      });
    }
    // Carry a STRUCTURED snapshot of the estimator into the enquiry form (ASCII
    // keys + integers only, no free-text blob) so the server recalls every selection
    // from trivially validated scalars. Empty for no-JS / zero.
    if (estNet) estNet.value = on ? String(Math.round(r.net)) : '';
    if (estGross) estGross.value = on ? String(Math.round(gross)) : '';
    if (estType) estType.value = on ? r.sel.type : '';
    if (estOpts) estOpts.value = on ? r.sel.options.join(',') : '';
    if (estUsage) estUsage.value = on ? r.sel.usage : '';
    if (estSched) estSched.value = on ? r.sel.schedule : '';
    if (estTravel) estTravel.value = on ? String(r.sel.km) : '';
    if (estPersons) estPersons.value = on ? String(r.sel.persons) : '';
  }

  pqForm.addEventListener('input', render);
  pqForm.addEventListener('change', render);
  pqForm.addEventListener('submit', (e) => e.preventDefault());
  render();
}
