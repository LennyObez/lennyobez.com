// Usage: npm run build:css (minify only) or npm run build:css:purge (production build, strips unused rules).
// Sources stay readable in public/assets/; *.min.css and *.min.js are generated next to them.
// A class built by concatenation or a new content source must be added to SAFELIST or CONTENT, or the purge drops it.

import postcss from 'postcss'
import postcssCustomMedia from 'postcss-custom-media'
import cssnano from 'cssnano'
import { minify as terserMinify } from 'terser'
import { readFileSync, writeFileSync, existsSync, readdirSync } from 'fs'

const DIR = 'public/assets/'
const PURGE = process.argv.includes('--purge')

// Site-wide, in cascade order. utilities must stay last: its single-class helpers win ties against component
// rules by source order rather than !important, so anything placed after it would beat them.
const GLOBALS = ['fonts', 'theme', 'components', 'screens', 'utilities']
// Page-specific extras loaded conditionally.
const PAGES = ['home', 'calendar', 'press', 'resume', 'entry-hub-path', 'gallery-empty', 'delivery', 'post-end', 'explore-middle', 'projects-index', 'local-seo', 'case-study', 'status', 'competitor-alt', 'discipline']
// Bundles that must skip the purge; every page bundle is served and purged normally.
const NO_PURGE = new Set()

// Literal class names in CONTENT files are found by the extractor; the safelist covers names built by
// concatenation or interpolation ('client--' + slug, u-ar-{{ ratio }}) and JS-driven widget families.
const SAFELIST = {
  standard: [
    'in', 'r--eager', 'is-in', 'is-active', 'is-grabbing', 'is-dragging', 'is-drawn', 'is-shown',
    'is-zoomed', 'is-loaded', 'is-hot', 'is-today', 'is-down', 'is-degraded',
    'is-visible', 'is-copied', 'is-loading', 'is-filtering', 'is-wide', 'show',
    'has-scroll-timeline', 'js', 'draw-on', 'eg-toast', 'field--error',
    'field__error', 'filter-pill--active', 'lang-switcher__option--active',
    'cselect__opt--active', 'cal__pad', 'cal__day--blocked', 'cal__day--double',
    'sr-only', 'contact__success', 'hanchor', 'nightvision', 'theme-anim',
    'main-nav--scrolled', 'hd-frame', 'cloak-mail', 'world-wipe',
    'pn-arriving', 'pn-reveal', 'inert',
  ],
  greedy: [
    /^statusbar__b--/, /^status-incidents__state--/, /^status-row__state(--|\.)/, /^footer__sys--/,
    /^gallery__grid--/, /^r--d[0-9]/, /^cselect/, /^cal__/, /^breakdown__/, /^cmdk/,
    /^pulsar-managed-challenge/, /^data-pmc/,
    // interpolated in templates: client--{{ slug }}, dot--{{ key }}, u-ar-{{ ratio }}
    /^client--/, /^dot--/, /^u-ar-/,
    // JS-built widgets and page blocks, kept as insurance against refactors
    /^qminibar/, /^read-progress/, /^post-toc/, /^linktip/, /^tok-/, /^cd-sec-h/,
    /^pn(__|-)/, /^signoff/, /^post-end/, /^flog/, /^fnotes/, /^loct/,
    /^frame(__|$)/, /^lic(__|$)/, /^dlv-/, /^feat(__|--|-grid|$)/, /^arch/, /^reg-label/,
    /^search-(result|empty|results)/, /^drawer-host/, /^mobile-drawer/,
    // article body blocks: these classes live in database content, which CONTENT does not scan
    /^calc-card/, /^post-donut/,
    // reviews reassurance button: keep the whole family (forced-state .is-hover/
    // .is-focus demos + the server-set --compact variant) even before it is placed.
    /^reviews-button/,
  ],
  // named by animation rules and JS (world-transition.js listens for animationName === 'wipe-reveal')
  keyframes: ['reveal-up', 'wipe-reveal'],
}

const kb = (s) => (Buffer.byteLength(s, 'utf8') / 1024).toFixed(1) + 'K'

// The @custom-media breakpoints live in theme.css; page files are processed in isolation, so the definitions are
// prepended to every input and resolved away, and browsers only receive standard media queries.
const CUSTOM_MEDIA = (readFileSync(DIR + 'theme.css', 'utf8')
  .replace(/\/\*[\s\S]*?\*\//g, '') // the word @custom-media also appears in comments
  .match(/@custom-media\s+--[\w-]+\s+[^;]+;/g) || []).join('\n')

async function minify(css) {
  return (await postcss([postcssCustomMedia({ preserve: false }), cssnano({ preset: 'default' })])
    .process(CUSTOM_MEDIA + '\n' + css, { from: undefined })).css
}

async function purge(css, content) {
  const { PurgeCSS } = await import('purgecss')
  // variables stays false: templates use custom properties in inline <style> blocks the purge cannot see.
  // fontFace stays false: fonts are applied through var(--font-*), which the purge does not count as usage,
  // so it would strip every @font-face rule.
  const res = await new PurgeCSS().purge({ content, css: [{ raw: css }], safelist: SAFELIST, variables: false, keyframes: true, fontFace: false })
  return res[0].css
}

// Everything that can put a class name into served HTML: templates, JS, lang strings that embed HTML, and
// app/ PHP that emits classes from code.
const CONTENT = [
  'resources/views/**/*.pulse.php',
  'resources/lang/**/*.php',
  'app/**/*.php',
  'public/assets/**/*.js',
]

// --- transversal ---
let combined = GLOBALS.map((f) => readFileSync(DIR + f + '.css', 'utf8')).join('\n')
const before = kb(combined)
if (PURGE) combined = await purge(combined, CONTENT)
const app = await minify(combined)
writeFileSync(DIR + 'app.min.css', app)
console.log(`app.min.css        ${kb(app)}  (from ${before}${PURGE ? ', purged' : ''})`)

// --- per-page ---
for (const f of PAGES) {
  const src = DIR + f + '.css'
  if (!existsSync(src)) { console.log(`${f}: skip (missing)`); continue }
  let css = readFileSync(src, 'utf8')
  const b = kb(css)
  if (PURGE && !NO_PURGE.has(f)) css = await purge(css, CONTENT)
  const out = await minify(css)
  writeFileSync(DIR + f + '.min.css', out)
  console.log(`${(f + '.min.css').padEnd(18)} ${kb(out)}  (from ${b})`)
}

// --- JS (terser) ---
// Top-level scan only, so og/_*.js (generated data) is excluded by construction.
const ES_MODULE = /^\s*(import|export)\b/m
const jsFiles = readdirSync(DIR).filter((f) => f.endsWith('.js') && !f.endsWith('.min.js'))
for (const f of jsFiles) {
  let src = readFileSync(DIR + f, 'utf8')
  const b = kb(src)
  // Point relative static imports at the minified neighbours (./util.js ->
  // ./util.min.js) so module pages never pull a readable file.
  src = src.replace(/(from\s*['"])(\.\/[\w-]+)\.js(['"])/g, '$1$2.min.js$3')
  const esModule = ES_MODULE.test(src)
  const min = await terserMinify(src, { module: esModule, sourceMap: false })
  const out = f.replace(/\.js$/, '.min.js')
  writeFileSync(DIR + out, min.code)
  console.log(`${out.padEnd(18)} ${kb(min.code)}  (from ${b}${esModule ? ', module' : ''})`)
}
console.log('done.')
