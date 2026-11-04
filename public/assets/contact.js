/* ============================================================
   PRECISION NOIR · Contact / Booking form validation (CSP-safe, deferred).
   Native required attributes work with JS off; this adds inline per-field
   errors, an announced summary and an in-page success panel.
   ============================================================ */
(function () {
  'use strict';
  const form = document.getElementById('contact-form');
  if (!form) return;
  const success = document.getElementById('contact-success');

  /* visually-hidden live region for the error-count summary */
  const liveRegion = document.createElement('span');
  liveRegion.className = 'sr-only';
  liveRegion.setAttribute('aria-live', 'polite');
  liveRegion.setAttribute('role', 'status');
  form.insertBefore(liveRegion, form.firstChild);

  function fieldOf(input) { return input.closest('.field'); }
  function showError(input, msg) {
    const f = fieldOf(input); if (!f) return;
    f.classList.add('field--error');
    /* reassigned when the error node has to be created lazily */
    let e = f.querySelector('.field__error');
    if (!e) {
      e = document.createElement('span');
      e.className = 'field__error';
      e.id = `${input.id || input.name || 'field'}-err`;
      e.setAttribute('role', 'alert');
      f.appendChild(e);
    }
    if (msg) e.textContent = msg;
    input.setAttribute('aria-invalid', 'true');
    if (!input.getAttribute('aria-describedby') || input.getAttribute('aria-describedby') !== e.id) {
      input.setAttribute('aria-describedby', e.id);
    }
  }
  function clearError(input) {
    const f = fieldOf(input); if (!f) return;
    f.classList.remove('field--error');
    input.removeAttribute('aria-invalid');
    const e = f.querySelector('.field__error');
    if (e) e.textContent = '';
  }
  function validateEmail(v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v); }

  function validateField(input) {
    const v = (input.value || '').trim();
    if (input.hasAttribute('required') && !v) { showError(input, input.getAttribute('data-error-required') || 'This field is required.'); return false; }
    if (input.type === 'email' && v && !validateEmail(v)) { showError(input, input.getAttribute('data-error-email') || 'Please enter a valid email.'); return false; }
    clearError(input);
    return true;
  }

  form.querySelectorAll('input, textarea, select').forEach((input) => {
    input.addEventListener('blur', () => { validateField(input); });
    input.addEventListener('input', () => { if (fieldOf(input) && fieldOf(input).classList.contains('field--error')) validateField(input); });
  });

  function showSuccess() {
    form.hidden = true;
    if (success) { success.hidden = false; success.focus(); }
  }

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    /* anti-spam: honeypot must stay empty. A bot that filled it gets a fake
       success and nothing is sent. The time-trap is enforced server-side
       (TimeTrap), so no silent client gate is needed. */
    const hp = form.querySelector('.hp input');
    if (hp && hp.value.trim() !== '') { showSuccess(); return; }

    let ok = true;
    let firstBad = null;
    form.querySelectorAll('input, textarea, select').forEach((input) => {
      if (input.closest('.hp')) return;
      if (!validateField(input)) { ok = false; if (!firstBad) firstBad = input; }
    });
    if (!ok) {
      const count = form.querySelectorAll('.field--error').length;
      const tmpl = form.getAttribute('data-errors-found') || 'Please correct :count error(s).';
      liveRegion.textContent = '';
      /* force re-announcement even if text is the same */
      requestAnimationFrame(() => {
        liveRegion.textContent = tmpl.replace(':count', String(count));
      });
      if (firstBad) firstBad.focus();
      return;
    }

    /* Valid → submit via fetch to keep the in-page success panel. On a server
       rejection (rate-limit / spam / validation) or transport failure, fall back to
       a native POST for the server's localized message; success shows only on a 200. */
    const btn = form.querySelector('[type="submit"]');
    if (btn) { btn.disabled = true; btn.setAttribute('aria-busy', 'true'); btn.classList.add('is-loading'); }
    function btnIdle() {
      if (btn) { btn.disabled = false; btn.removeAttribute('aria-busy'); btn.classList.remove('is-loading'); }
    }
    fetch(form.action, {
      method: 'POST',
      body: new FormData(form),
      headers: { 'X-Requested-With': 'fetch' },
      credentials: 'same-origin',
    }).then((r) => {
      if (r.ok) { btnIdle(); showSuccess(); }
      else { form.submit(); }
    }).catch(() => {
      form.submit();
    });
  });
})();
