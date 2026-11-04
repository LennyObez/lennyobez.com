/* ============================================================
   PRECISION NOIR · Article reading enhancements over .pbody (CSP-safe,
   deferred): progress bar, heading anchors, inline TOC for 3+ h2 and
   [data-readtime] reading time. The article is complete without JS.
   ============================================================ */
(function () {
  'use strict';
  const body = document.querySelector('.pbody, .post__body');
  if (!body) return;
  const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* Localized micro-strings come from data-* on the article container, so
     resources/lang stays the single source of truth; English fallbacks cover a
     missing attribute. The read-time template's :minutes is filled in here. */
  const L = {
    toc: body.getAttribute('data-toc-label') || 'On this page',
    anchor: body.getAttribute('data-anchor-label') || 'Copy link to this section',
    copied: body.getAttribute('data-copied-label') || 'Link copied',
    min: body.getAttribute('data-readtime-tmpl') || ':minutes min read'
  };

  /* dynamic reading time from the article body (~200 wpm), only where the
     markup provides the slot */
  const rt = document.querySelector('[data-readtime]');
  if (rt) {
    const words = (body.innerText.trim().match(/\S+/g) || []).length;
    rt.textContent = L.min.replace(':minutes', String(Math.max(1, Math.round(words / 200))));
  }

  /* ---- reading progress · thin fixed bar (styles live in screens.css) ---- */
  const progress = document.createElement('div');
  progress.className = 'read-progress';
  progress.setAttribute('aria-hidden', 'true');
  const bar = document.createElement('div');
  bar.className = 'read-progress__bar';
  progress.appendChild(bar);
  document.body.appendChild(progress);

  function onScroll() {
    const rect = body.getBoundingClientRect();
    const total = body.offsetHeight - window.innerHeight;
    const passed = Math.min(Math.max(-rect.top, 0), Math.max(total, 1));
    bar.style.inlineSize = (total > 0 ? (passed / total) * 100 : 0) + '%';
  }
  /* rAF-throttle so rapid scroll/resize bursts cause at most one layout read per frame */
  let ticking = false;
  function requestTick() { if (!ticking) { ticking = true; requestAnimationFrame(() => { onScroll(); ticking = false; }); } }
  window.addEventListener('scroll', requestTick, { passive: true });
  window.addEventListener('resize', requestTick, { passive: true });
  onScroll();

  /* ---- heading ids + ¶ anchors (hover to reveal, click copies the link) ---- */
  function slugify(text) {
    return text.normalize('NFD').replace(/[̀-ͯ]/g, '')
      .toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
  }
  const headings = [...body.querySelectorAll('h2, h3')];
  headings.forEach((h, i) => {
    if (!h.id) {
      const base = slugify(h.textContent) || `section-${i + 1}`;
      let id = base, n = 2;
      while (document.getElementById(id)) { id = `${base}-${n}`; n++; }
      h.id = id;
    }
    const a = document.createElement('a');
    a.className = 'hanchor';
    a.href = `#${h.id}`;
    a.textContent = '¶';
    a.setAttribute('aria-label', L.anchor);
    a.addEventListener('click', () => {
      /* the default navigation updates the hash and scrolls; on top of it,
         copy the absolute deep link and confirm briefly on the glyph */
      const url = `${location.origin}${location.pathname}${location.search}#${h.id}`;
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(() => {
          a.classList.add('is-copied');
          a.setAttribute('aria-label', L.copied);
          setTimeout(() => {
            a.classList.remove('is-copied');
            a.setAttribute('aria-label', L.anchor);
          }, 1400);
        }).catch(() => {});
      }
    });
    h.appendChild(document.createTextNode(' '));
    h.appendChild(a);
  });

  /* ---- inline table of contents · only when the article carries 3+ h2 ---- */
  const h2s = headings.filter((h) => h.tagName === 'H2');
  const tocLinks = [];
  if (h2s.length >= 3) {
    const toc = document.createElement('nav');
    toc.className = 'post-toc';
    toc.setAttribute('aria-label', L.toc);
    const lbl = document.createElement('p');
    lbl.className = 'post-toc__label';
    lbl.textContent = L.toc;
    const list = document.createElement('ol');
    list.className = 'post-toc__list';
    h2s.forEach((h) => {
      const li = document.createElement('li');
      const link = document.createElement('a');
      link.href = `#${h.id}`;
      link.textContent = h.textContent.replace(/\s*¶\s*$/, '');
      li.appendChild(link);
      list.appendChild(li);
      tocLinks.push(link);
    });
    toc.appendChild(lbl);
    toc.appendChild(list);
    body.parentNode.insertBefore(toc, body);
  }

  /* active-section highlight on the TOC via IntersectionObserver */
  if (tocLinks.length && 'IntersectionObserver' in window) {
    const map = {};
    tocLinks.forEach((a) => { map[a.getAttribute('href').slice(1)] = a; });
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => {
        if (en.isIntersecting) {
          tocLinks.forEach((a) => { a.removeAttribute('aria-current'); });
          const a = map[en.target.id];
          if (a) a.setAttribute('aria-current', 'true');
        }
      });
    }, { rootMargin: '-20% 0px -70% 0px' });
    h2s.forEach((h) => { io.observe(h); });
  }

  /* honour a deep link that pointed at a JS-assigned id (the id did not exist
     at native scroll time, so re-target it once) */
  if (location.hash.length > 1) {
    let target = null;
    try { target = document.getElementById(decodeURIComponent(location.hash.slice(1))); } catch (e) {}
    if (target) target.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
  }
})();
