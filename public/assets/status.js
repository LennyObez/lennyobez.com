/* PRECISION NOIR · status page enhancement (the page is complete without it):
   arrow-key navigation across day cells (roving tabindex) and tap-to-focus so
   touch devices get the tooltip. CSP-safe: no inline handlers, no eval. */
(function () {
  'use strict';

  const bars = document.querySelectorAll('.st-days');

  bars.forEach((bar) => {
    const cells = Array.from(bar.children);
    if (!cells.length) return;

    /* roving tabindex: today (last cell) is the entry point */
    cells.forEach((c, i) => {
      c.setAttribute('tabindex', i === cells.length - 1 ? '0' : '-1');
    });

    function moveTo(next) {
      if (!next) return;
      cells.forEach((c) => { c.setAttribute('tabindex', '-1'); });
      next.setAttribute('tabindex', '0');
      next.focus();
    }

    bar.addEventListener('keydown', (ev) => {
      const i = cells.indexOf(document.activeElement);
      if (i === -1) return;
      /* navigate only across cells the responsive CSS actually shows,
         otherwise focus would land on hidden days */
      const visible = cells.filter((c) => c.offsetParent !== null);
      const vi = visible.indexOf(document.activeElement);
      switch (ev.key) {
        case 'ArrowLeft': ev.preventDefault(); moveTo(visible[Math.max(0, vi - 1)]); break;
        case 'ArrowRight': ev.preventDefault(); moveTo(visible[Math.min(visible.length - 1, vi + 1)]); break;
        case 'Home': ev.preventDefault(); moveTo(visible[0]); break;
        case 'End': ev.preventDefault(); moveTo(visible[visible.length - 1]); break;
      }
    });

    /* touch: tapping a cell focuses it, which shows the tooltip */
    bar.addEventListener('click', (ev) => {
      const cell = ev.target.closest('.d');
      if (cell) moveTo(cell);
    });
  });
})();
