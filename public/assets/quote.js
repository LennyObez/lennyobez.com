/* ============================================================
   PRECISION NOIR · Development quote calculator (ES module, CSP-safe). Without JS
   the form is a plain enquiry; this adds the live net / VAT / gross estimate from
   data-* prices, and the controller RECOMPUTES authoritatively on submit.
   ============================================================ */
import { tweenValue, tweenReset, quoteMinibar } from './util.js';

(function () {
  'use strict';
  const form = document.getElementById('quote-form');
  if (!form) return;

  const live = document.getElementById('quote-live');
  if (live) live.hidden = false;            // reveal the live panel only when JS runs
  const noscript = document.getElementById('quote-noscript');
  if (noscript) noscript.hidden = true;

  const netEl = document.getElementById('q-net');
  const vatEl = document.getElementById('q-vat');
  const grossEl = document.getElementById('q-gross');
  const maintEl = document.getElementById('q-maint');
  const maintRow = document.getElementById('q-maint-row');
  const depositSigningEl = document.getElementById('q-deposit-signing');
  const depositDesignEl = document.getElementById('q-deposit-design');
  const depositLaunchEl = document.getElementById('q-deposit-launch');
  const breakdown = document.getElementById('quote-breakdown');

  const VAT = 0.21;
  // Locale-aware currency from <html lang>: NL and EN prefix the symbol (€1,350), FR and
  // DE suffix it (1 350 €) with each locale's group separator; FR thousands use the narrow
  // no-break space (U+202F). Only the display format changes, never the numeric values.
  const LANG = (document.documentElement.lang || 'en').slice(0, 2);
  const EUR = (n) => {
    n = Math.round(n);
    if (LANG === 'fr') return n.toLocaleString('fr-FR').replace(/ /g, ' ') + ' €';
    if (LANG === 'de') return n.toLocaleString('de-DE') + ' €';
    if (LANG === 'nl') return '€' + n.toLocaleString('nl-NL');
    return '€' + n.toLocaleString('en-US');
  };
  const DASH = '—';

  /* Money outputs count-tween toward the new figure (~250ms, instant under
     reduced motion); "off" resets to the dash so the next tween starts fresh. */
  function setMoney(el, on, n) {
    if (!el) return;
    if (on) tweenValue(el, Math.round(n), EUR);
    else tweenReset(el, DASH);
  }

  /* Sticky mobile minibar mirroring the net total (CSS hides it >= 901px). */
  const minibar = quoteMinibar(form, document.querySelector('.quote__summary'));

  function compute() {
    const lines = [];
    // base, add and mult are accumulated across the sections below, so they
    // stay let while everything read once is const.
    let base = 0, add = 0, mult = 1;

    // base: project type
    const type = form.querySelector('input[name="type"]:checked');
    const isEcom = !!type && type.value === 'ecommerce';
    const isCorp = !!type && type.value === 'corporate';
    if (type) { base = parseFloat(type.getAttribute('data-price')) || 0; lines.push([type.getAttribute('data-label'), base]); }

    // scope add-ons; payment is included with an e-commerce base, the CMS with a corporate base
    form.querySelectorAll('input[name="scope[]"]:checked').forEach((c) => {
      const free = (c.value === 'pay' && isEcom) || (c.value === 'cms' && isCorp);
      const p = free ? 0 : (parseFloat(c.getAttribute('data-price')) || 0);
      if (p) { add += p; lines.push([c.getAttribute('data-label'), p]); }
    });
    const payNote = form.querySelector('[data-pay-note]');
    if (payNote) payNote.hidden = !isEcom;
    const cmsNote = form.querySelector('[data-cms-note]');
    if (cmsNote) cmsNote.hidden = !isCorp;

    // extra languages
    const loc = form.querySelector('input[name="locales"]:checked');
    if (loc) {
      const n = parseInt(loc.value, 10) || 0;
      if (n > 0) { add += n * 450; lines.push([`${form.getAttribute('data-bd-languages') || 'Languages'} (${n} × ${EUR(450)})`, n * 450]); }
    }

    // design
    const design = form.querySelector('input[name="design"]:checked');
    if (design) { const dp = parseFloat(design.getAttribute('data-price')) || 0; if (dp) { add += dp; lines.push([design.getAttribute('data-label'), dp]); } }

    // pages: charged beyond the first 5
    const pagesInput = form.querySelector('input[name="pages"]');
    if (pagesInput) {
      const pages = parseInt(pagesInput.value, 10) || 1;
      const out = form.querySelector('[data-pages-out]');
      if (out) out.textContent = pages + (pages === 1 ? ' page' : ' pages');
      const extra = Math.max(0, pages - 5) * 120;
      if (extra) { add += extra; lines.push([`${form.getAttribute('data-bd-pages') || 'Extra pages'} (${pages - 5} × ${EUR(120)})`, extra]); }
    }

    // timeline multiplier
    const timeline = form.querySelector('input[name="timeline"]:checked');
    if (timeline) mult = parseFloat(timeline.getAttribute('data-mult')) || 1;

    const oneOff = (base + add) * mult;
    if (mult !== 1 && timeline) lines.push([`Timeline (${timeline.getAttribute('data-label')}, ×${mult})`, oneOff - (base + add)]);

    // on-site travel
    const travelInput = form.querySelector('input[name="travel_km"]');
    let travel = 0;
    if (travelInput) {
      const km = Math.max(0, Math.min(2000, parseInt(travelInput.value, 10) || 0));
      travel = km * (parseFloat(travelInput.getAttribute('data-per-km')) || 0);
      if (travel) lines.push([`${form.getAttribute('data-bd-travel') || 'On-site travel'} (${km} km)`, travel]);
    }

    const net = Math.round(oneOff + travel);

    // maintenance (monthly, billed separately)
    const maint = form.querySelector('input[name="maintenance"]:checked');
    const monthly = maint ? (parseFloat(maint.getAttribute('data-monthly')) || 0) : 0;

    // audience -> show VAT-status sub-choice + decide which line leads
    const audience = form.querySelector('input[name="audience"]:checked');
    const isBusiness = !audience || audience.value === 'b2b';
    const regime = form.querySelector('[data-regime]');
    if (regime) regime.hidden = !isBusiness;

    return { net, monthly, lines, isBusiness };
  }

  function render() {
    const r = compute();
    const on = r.net > 0;
    const vat = r.net * VAT, gross = r.net * (1 + VAT);

    setMoney(netEl, on, r.net);
    setMoney(vatEl, on, vat);
    setMoney(grossEl, on, gross);
    if (minibar) minibar.set(on ? EUR(r.net) : DASH);

    if (maintRow && maintEl) {
      if (r.monthly > 0) { setMoney(maintEl, true, r.monthly); maintRow.hidden = false; }
      else { maintRow.hidden = true; }
    }

    const onSigning = Math.round(gross * 0.40), onDesign = Math.round(gross * 0.30);
    setMoney(depositSigningEl, on, onSigning);
    setMoney(depositDesignEl, on, onDesign);
    setMoney(depositLaunchEl, on, gross - onSigning - onDesign);

    if (breakdown) {
      breakdown.textContent = '';
      if (!r.lines.length) {
        const empty = document.createElement('p');
        empty.className = 'breakdown__empty';
        empty.textContent = 'Choose a project type to start the estimate.';
        breakdown.appendChild(empty);
      } else {
        r.lines.forEach((l) => {
          const row = document.createElement('div'); row.className = 'breakdown__row';
          const label = document.createElement('span'); label.textContent = l[0];
          const amt = document.createElement('span'); amt.textContent = EUR(l[1]);
          row.appendChild(label); row.appendChild(amt); breakdown.appendChild(row);
        });
      }
    }
  }

  form.addEventListener('input', render);
  form.addEventListener('change', render);

  // Guided presets: prefill the common project shape, then let the user adjust.
  const PRESETS = {
    audit: { type: 'audit_standard', scope: [], design: 'system', pages: 5 },
    vitrine: { type: 'vitrine', scope: [], design: 'system', pages: 5 },
    corporate: { type: 'corporate', scope: ['cms'], design: 'custom', pages: 12 },
    ecommerce: { type: 'ecommerce', scope: ['cms', 'pay'], design: 'custom', pages: 15 },
    app: { type: 'app', scope: ['cms', 'api'], design: 'custom', pages: 10 }
  };
  function setRadio(name, val) {
    const el = form.querySelector(`input[name="${name}"][value="${val}"]`);
    if (el) el.checked = true;
  }
  function applyPreset(key) {
    const p = PRESETS[key];
    if (!p) return;
    setRadio('type', p.type);
    setRadio('design', p.design);
    form.querySelectorAll('input[name="scope[]"]').forEach((c) => { c.checked = p.scope.indexOf(c.value) !== -1; });
    const pages = form.querySelector('input[name="pages"]');
    if (pages) pages.value = p.pages;
    render();
  }
  form.querySelectorAll('.qpreset').forEach((btn) => {
    btn.addEventListener('click', () => {
      form.querySelectorAll('.qpreset').forEach((b) => { b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'); });
      applyPreset(btn.getAttribute('data-preset'));
    });
  });

  // The form submits natively (POST /quote): the controller recomputes, sends the
  // estimate, and re-renders with the success toast. No preventDefault, so the
  // estimate actually reaches the server.
  render();
})();
