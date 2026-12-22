// Run against the disposable localhost catalog, never real accounts.
const assert = require('node:assert/strict');
const {chromium} = require(process.env.PLAYWRIGHT_MODULE || 'playwright');
const origin = new URL(process.env.APP_BASE_URL).origin;
assert.equal(new URL(origin).hostname, '127.0.0.1');

async function checkCache(browser) {
  const context = await browser.newContext();
  try {
    const page = await context.newPage();
    await page.goto(origin + '/booking/cyklisticke_krouzky.php');
    const url = await page.locator('.club-card img').first().evaluate(img => img.src);
    assert.equal(new URL(url).origin, origin);
    assert.equal(new URL(url).pathname, '/booking/club_image.php');
    for (const method of ['GET', 'HEAD']) {
      const response = await context.request.fetch(url, {method, maxRedirects:0});
      assert.equal(response.status(), 200);
      const h = response.headers();
      assert.equal(h['content-type'], 'image/jpeg');
      assert.equal(h['cache-control'], 'public, max-age=3600');
      assert.ok(Math.abs(Date.parse(h.expires) - Date.parse(h.date) - 3600000) <= 1000);
      assert.ok(Number(h['content-length']) > 0);
      assert.equal((await response.body()).length, method === 'HEAD' ? 0 : Number(h['content-length']));
    }
    const next = await context.newPage();
    const cdp = await context.newCDPSession(next);
    await cdp.send('Network.enable');
    let cached = false;
    cdp.on('Network.responseReceived', ({response}) => {
      if (response.url === url) cached = response.fromDiskCache;
    });
    await next.goto(origin + '/booking/cyklisticke_krouzky.php');
    await next.locator('.club-card img').first().evaluate(img => img.decode());
    assert.equal(cached, true);
    console.log(JSON.stringify({cache:'PASS', methods:['GET','HEAD'], disk:true}));
  } finally { await context.close(); }
}

async function sample(browser, width, path) {
  const page = await browser.newPage({viewport: {width, height: width === 390 ? 844 : 900}, locale:'cs-CZ'});
  const cdp = await page.context().newCDPSession(page);
  await cdp.send('Network.enable');
  await cdp.send('Network.setCacheDisabled', {cacheDisabled:true});
  await cdp.send('Network.emulateNetworkConditions', {
    offline:false, latency:60, downloadThroughput:625000, uploadThroughput:250000
  });
  const errors = [];
  page.on('pageerror', e => errors.push(e.message));
  page.on('response', r => {if (r.status()>=400) errors.push(new URL(r.url()).pathname);});
  await page.route('**/*', route => {
    const req = route.request();
    return req.url().startsWith(origin + '/') && req.method() === 'GET' ? route.continue() : route.abort();
  });
  const response = await page.goto(origin + '/booking/' + path, {waitUntil:'domcontentloaded'});
  assert.equal(response.status(), 200);
  const cards = page.locator('.club-entry');
  assert.equal(await cards.count(), 26);
  await page.waitForFunction(() => document.getElementById('filter-count')?.innerText.includes('26 z 26'));
  const ready = await page.evaluate(() => performance.now());
  await page.waitForFunction(() => [...document.querySelectorAll('.club-card img')].every(e =>
    e.getBoundingClientRect().top >= innerHeight || (e.complete && e.naturalWidth > 0)));
  const visible = await page.evaluate(() => performance.now());
  await page.waitForLoadState('load');
  await page.waitForLoadState('networkidle');
  const metrics = () => page.evaluate(() => {
    const n = performance.getEntriesByType('navigation')[0];
    const imgs = performance.getEntriesByType('resource').filter(e =>
      /\/(uploads\/shop-products\/|assets\/clubs\/|booking\/club_image\.php)/.test(e.name));
    return {ttfb:Math.round(n.responseStart-n.requestStart), load:Math.round(n.loadEventEnd),
      requests:imgs.length, bytes:imgs.reduce((a,e)=>a+e.encodedBodySize,0),
      imagesDone:Math.round(Math.max(...imgs.map(e=>e.responseEnd)))};
  });
  assert.ok(await page.locator('.club-card img').evaluateAll(imgs =>
    imgs.length === 26 && imgs.every(e => e.alt && getComputedStyle(e).objectFit === 'contain' &&
      e.getBoundingClientRect().height === (innerWidth < 992 ? 135 : 148))));
  const start = await metrics();
  assert.ok(start.bytes > 0);
  assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth));
  const last = await cards.last().locator('h3').innerText();
  await page.locator('#filter-text').fill(last);
  await page.waitForFunction(() => [...document.querySelectorAll('.club-card img')].some(e =>
    e.offsetWidth && e.complete && e.naturalWidth));
  await page.locator('#filter-reset').click();
  await page.evaluate(async () => {
    const imgs = [...document.querySelectorAll('.club-card img, .club-hero-photo img')];
    for (const img of imgs) img.loading = 'eager';
    await Promise.all(imgs.map(img => img.decode()));
    document.querySelector('.club-hero-photo').scrollIntoView();
  });
  await page.waitForLoadState('networkidle');
  const full = await metrics();
  assert.ok(full.requests >= 26);
  assert.deepEqual(errors, []);
  if (path === 'cyklisticke_krouzky.php') {
    assert.equal(await page.locator('.club-card img[src^="club_image.php?id="]').count(), 26);
    assert.ok(full.bytes < 1600000, 'check cache and GD support');
  }
  await page.close();
  return {path,width,filter:Math.round(ready),visible:Math.round(visible), ...start,fullBytes:full.bytes,fullRequests:full.requests};
}
(async()=>{
  const browser = await chromium.launch({executablePath:process.env.KIS_UX_CHROMIUM});
  try {
    console.log(JSON.stringify({version:browser.version()}));
    for (let i=0; i<Number(process.argv[2] || 5); i++) {
      const pages = ['baseline.php', 'cyklisticke_krouzky.php'];
      if (i % 2) pages.reverse();
      for (const width of [390,1366]) {
        for (const path of pages) console.log(JSON.stringify(await sample(browser,width,path)));
      }
    }
    await checkCache(browser);
  } finally { await browser.close(); }
})().catch(err=>{console.error(err); process.exitCode=1;});
