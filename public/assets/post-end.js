/* ============================================================
   PRECISION NOIR · End-of-article copy link: copies the canonical URL (else
   location.href, else execCommand) and shows the localized data-copied-label
   for 2.2s. Without JS the button does nothing and the band stays complete.
   ============================================================ */
(function () {
  'use strict';

  const btn = document.querySelector('[data-copylink]');
  if (!btn) return;

  const label = btn.querySelector('[data-copylink-label]');
  const idle = label ? label.textContent : '';
  const done = btn.getAttribute('data-copied-label') || 'copied';
  // Timeout handle so a second click restarts the 2.2s window cleanly.
  let timer = null;

  function url() {
    const canonical = document.querySelector('link[rel="canonical"]');
    return (canonical && canonical.href) || location.href;
  }

  function copied() {
    btn.classList.add('is-copied');
    if (label) label.textContent = done;
    clearTimeout(timer);
    timer = setTimeout(() => {
      btn.classList.remove('is-copied');
      if (label) label.textContent = idle;
    }, 2200);
  }

  /* Legacy path for contexts without the async Clipboard API
     (insecure origins, older engines): an off-screen textarea
     plus execCommand still copies synchronously. */
  function fallback(text) {
    const ta = document.createElement('textarea');
    ta.value = text;
    ta.setAttribute('readonly', '');
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    try { document.execCommand('copy'); } catch (e) { /* noop */ }
    document.body.removeChild(ta);
    copied();
  }

  btn.addEventListener('click', () => {
    const text = url();
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(copied, () => { fallback(text); });
    } else {
      fallback(text);
    }
  });
})();
