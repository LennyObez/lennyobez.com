/* PRECISION NOIR · client delivery page
   Copy-to-clipboard for the credit line, status-dot confirmation. */
(function () {
  'use strict';

  document.addEventListener('click', (ev) => {
    const btn = ev.target.closest('[data-copy]');
    if (!btn) return;

    const text = btn.getAttribute('data-copy');
    const label = btn.querySelector('[data-copy-label]');
    const idle = label ? label.textContent : '';

    function done() {
      btn.classList.add('is-copied');
      if (label) label.textContent = btn.getAttribute('data-copied-label') || 'copied';
      clearTimeout(btn._t);
      btn._t = setTimeout(() => {
        btn.classList.remove('is-copied');
        if (label) label.textContent = idle;
      }, 2200);
    }

    function fallback() {
      const ta = document.createElement('textarea');
      ta.value = text;
      ta.setAttribute('readonly', '');
      ta.style.position = 'fixed';
      ta.style.opacity = '0';
      document.body.appendChild(ta);
      ta.select();
      /* execCommand may throw on locked-down browsers; the button feedback
         still runs so the UI never looks dead */
      try { document.execCommand('copy'); } catch (e) { /* noop */ }
      document.body.removeChild(ta);
      done();
    }

    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(done, fallback);
    } else {
      fallback();
    }
  });

  /* Frame anchors: clicking ¶ #NN navigates to the fragment AND copies the
     absolute frame URL, so a takedown notice can cite licence + exact image
     (…#licence + …#frame-NN) in two clicks. Without JS the href still works. */
  document.addEventListener('click', (ev) => {
    const a = ev.target.closest('.frame__anchor');
    if (!a) return;

    const url = `${location.origin}${location.pathname}${a.getAttribute('href')}`;
    const idle = a.textContent;

    function done() {
      a.classList.add('is-copied');
      a.textContent = a.getAttribute('data-copied-label') || 'copied';
      clearTimeout(a._t);
      a._t = setTimeout(() => {
        a.classList.remove('is-copied');
        a.textContent = idle;
      }, 2200);
    }

    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(url).then(done, () => { /* fragment still set */ });
    }
  });
})();
