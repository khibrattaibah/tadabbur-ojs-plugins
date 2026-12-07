/*
 * Round-3 acceptance checks for Tadabbur Theme 2.3.x on the OJT staging site — READ ONLY.
 * Only GET page loads and one login (to view the backend). Nothing is saved or changed.
 *
 * Usage (credentials come from the environment, never from this file):
 *   STG_BASE=https://ojts.my.id/tadabbur-staging STG_JOURNAL=tadabburmag \
 *   STG_HTTP_USER=... STG_HTTP_PASS=... STG_ADMIN_USER=... STG_ADMIN_PASS=... \
 *   node tools/staging/round3_check.js [--json out.json]
 * Requires Playwright (preinstalled in the Claude cloud session).
 */
const { chromium, devices } = require('playwright');
const fs = require('fs');

const BASE = (process.env.STG_BASE || 'https://ojts.my.id/tadabbur-staging').replace(/\/$/, '');
const J = process.env.STG_JOURNAL || 'tadabburmag';
const http = process.env.STG_HTTP_USER ? { username: process.env.STG_HTTP_USER, password: process.env.STG_HTTP_PASS || '' } : undefined;
const results = [];
const ok = (id, pass, detail) => { results.push({ id, pass, detail }); console.log(`${pass ? 'PASS' : 'FAIL'}  ${id}  ${detail}`); };
const host = new URL(BASE).hostname;

(async () => {
  const b = await chromium.launch();
  const mk = async (opts) => { const c = await b.newContext({ ...opts, httpCredentials: http }); await c.route(u => u.hostname !== host, r => r.abort()); return c; };

  // 0. Installed version + server-compiled CSS (less.php) sanity
  const c0 = await mk({});
  const p0 = await c0.newPage();
  const ver = await (await p0.request.get(`${BASE}/plugins/themes/tadabbur/version.xml`)).text();
  const v = (ver.match(/<release>([^<]+)/) || [])[1] || '?';
  ok('theme-version', /^2\.3\.[1-9]/.test(v), `installed ${v}`);
  const css = await (await p0.request.get(`${BASE}/${J}/$$$call$$$/page/page/css?name=stylesheet`)).text();
  const ga = (css.match(/tdb-slide__text\{grid-area:([^;}]*)/) || [])[1];
  ok('less-grid-area', ga && /1\s*\/\s*1/.test(ga), `compiled .tdb-slide__text grid-area: ${ga}`);
  const gr = (css.match(/tdb-indexpanel__list\{[^}]*grid-row:([^;}]*)/) || [])[1];
  ok('less-grid-row', gr && /1\s*\/\s*span 2/.test(gr), `compiled .tdb-indexpanel__list grid-row: ${gr}`);
  await c0.close();

  for (const [vp, opts] of [['desktop', { viewport: { width: 1440, height: 900 } }], ['phone', devices['iPhone 13']]]) {
    const c = await mk(opts); const p = await c.newPage();
    const errs = []; p.on('pageerror', e => errs.push(e.message));
    // 3. Slideshow: captions inside the frame, single grid column, video stops when leaving
    await p.goto(`${BASE}/${J}/ar`, { waitUntil: 'load', timeout: 120000 });
    const sl = await p.evaluate(() => {
      const slides = [...document.querySelectorAll('.tdb-slide')]; const tr = document.querySelector('.tdb-slider__track');
      if (!slides.length || !tr) return { n: 0 };
      const T = tr.getBoundingClientRect();
      const res = slides.map((s, i) => { slides.forEach((x, j) => x.classList.toggle('is-active', i === j));
        const h = s.querySelector('.tdb-slide__text h2'); const r = h ? h.getBoundingClientRect() : null;
        return { cols: getComputedStyle(s).gridTemplateColumns.split(' ').length, inside: !!r && r.width > 40 && r.left >= T.left - 1 && r.right <= T.right + 1 && r.top >= T.top - 1 && r.bottom <= T.bottom + 1 }; });
      slides.forEach((x, j) => x.classList.toggle('is-active', j === 0));
      return { n: slides.length, res };
    });
    ok(`${vp}-slideshow`, sl.n > 0 && sl.res.every(r => r.cols === 1 && r.inside), `slides=${sl.n} ${JSON.stringify(sl.res || [])}`);
    // 4. SEO head on home, article, issue (ar + en)
    for (const path of ['ar', 'en', 'ar/issue/current', 'en/issue/current']) {
      await p.goto(`${BASE}/${J}/${path}`, { waitUntil: 'domcontentloaded', timeout: 120000 });
      const h = await p.evaluate(() => ({ canon: document.querySelectorAll('link[rel=canonical]').length, desc: document.querySelectorAll('meta[name=description]').length,
        og: document.querySelectorAll('meta[property^="og:"]').length, tw: document.querySelectorAll('meta[name^="twitter:"]').length,
        hreflang: document.querySelectorAll('link[hreflang]').length }));
      ok(`${vp}-seo-${path}`, h.canon === 1 && h.desc === 1 && h.og >= 4 && h.tw >= 2 && h.hreflang === 3, JSON.stringify(h));
    }
    const art = await p.evaluate(() => (document.querySelector('a[href*="/article/view/"]') || {}).href);
    if (art) {
      await p.goto(art.replace(/\/(ar|en)\//, '/ar/'), { waitUntil: 'domcontentloaded', timeout: 120000 });
      const h = await p.evaluate(() => ({ canon: document.querySelectorAll('link[rel=canonical]').length, desc: document.querySelectorAll('meta[name=description]').length,
        og: document.querySelectorAll('meta[property^="og:"]').length, ld: document.querySelectorAll('script[type="application/ld+json"]').length,
        crossmark: !!document.querySelector('[data-target="crossmark"]'), cite: document.querySelectorAll('meta[name^="citation_"]').length }));
      ok(`${vp}-seo-article`, h.canon === 1 && h.desc === 1 && h.og >= 4 && h.ld >= 1 && h.cite > 5, JSON.stringify(h));
      ok(`${vp}-crossmark`, h.crossmark, `crossmark button: ${h.crossmark}`);
    }
    // 2. Policies hub: items with text
    const ph = await p.goto(`${BASE}/${J}/ar/policies`, { waitUntil: 'domcontentloaded', timeout: 120000 });
    const hub = await p.evaluate(() => ({ items: document.querySelectorAll('.tdb-phub__item').length,
      withText: [...document.querySelectorAll('.tdb-phub__body')].filter(x => x.textContent.trim().length > 80).length,
      links: [...document.querySelectorAll('.tdb-phub__open a')].map(a => a.href) }));
    ok(`${vp}-policies-hub`, ph && ph.status() === 200 && hub.items >= 30 && hub.withText >= hub.items - 1, `items=${hub.items} withText=${hub.withText}`);
    if (vp === 'desktop') {
      let bad = [];
      for (const u of hub.links) { const r = await p.request.get(u).catch(() => null); if (!r || r.status() !== 200) bad.push(u.split('/').pop()); }
      ok('policy-urls', hub.links.length >= 30 && bad.length === 0, `checked=${hub.links.length} failing=${bad.join(',') || 'none'}`);
    }
    const sw = await p.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1);
    ok(`${vp}-no-horizontal-scroll`, sw, 'policies page width');
    // external CDNs (d3, MathJax) may be blocked in the checking environment; OJT's own ojtPlus script is reported separately
    const ojt = errs.filter(e => /addEventListener/.test(e)); const ours = errs.filter(e => !/d3 is not defined|MathJax|addEventListener/.test(e));
    ok(`${vp}-js-errors-theme`, ours.length === 0, ours.slice(0, 3).join(' | ') || 'none');
    ok(`${vp}-js-errors-ojt-footer`, ojt.length === 0, ojt.length ? 'ojtControlPanel/ojtPlus footer.js still throws (OJT side)' : 'none');
    await c.close();
  }

  // 1. Backend "Menu" button on a phone (one login, view only)
  if (process.env.STG_ADMIN_USER) {
    const c = await mk({ ...devices['iPhone 13'] }); const p = await c.newPage();
    await p.goto(`${BASE}/${J}/ar/login`, { waitUntil: 'domcontentloaded', timeout: 120000 });
    await p.fill('input[name=username]', process.env.STG_ADMIN_USER); await p.fill('input[name=password]', process.env.STG_ADMIN_PASS || '');
    await Promise.all([p.waitForNavigation({ timeout: 120000 }), p.click('.cmp_form button[type=submit], form.cmp_form button.submit')]);
    await p.goto(`${BASE}/${J}/ar/dashboard/editorial`, { waitUntil: 'networkidle', timeout: 120000 }).catch(() => {});
    const btn = await p.$('.tdb-be-toggle');
    let opens = false;
    if (btn) { await btn.click(); opens = await p.evaluate(() => getComputedStyle(document.getElementById('app-nav')).display !== 'none'); }
    const fits = await p.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1);
    ok('backend-menu-button', !!btn && opens, `button=${!!btn} opensMenu=${opens}`);
    ok('backend-no-horizontal-scroll', fits, 'dashboard width at 390px');
    await c.close();
  } else ok('backend-menu-button', false, 'skipped: STG_ADMIN_USER not set');

  await b.close();
  const failed = results.filter(r => !r.pass).length;
  console.log(`\n${results.length - failed}/${results.length} passed`);
  const i = process.argv.indexOf('--json'); if (i > 0) fs.writeFileSync(process.argv[i + 1], JSON.stringify({ when: new Date().toISOString(), base: BASE, results }, null, 2));
  process.exit(failed ? 1 : 0);
})();
