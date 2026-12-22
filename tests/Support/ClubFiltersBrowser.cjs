// Standalone Chromium regression. All routes, including navigation, stay in memory.
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const {chromium} = require(process.env.PLAYWRIGHT_MODULE || 'playwright');

const read = file => fs.readFileSync(path.resolve(__dirname, '../..', file), 'utf8');
const landing = read('booking/cyklisticke_krouzky.php');
const script = landing.slice(landing.lastIndexOf('(() => {'), landing.lastIndexOf('</script>'));
assert.ok(script.includes('filter-day'), 'missing catalog script');
const catalog = `<meta charset="utf-8">
  <select id="filter-day"><option value="">All</option><option value="1">Mon</option></select>
  <input id="filter-age" type="number"><input id="filter-text">
  <button id="filter-reset">Reset</button><output id="filter-count"></output>
  <div class="club-entry" data-days="1" data-age-min="6" data-age-max="9" data-search="dráha & kolo">
    <a href="rychla_prihlaska.php?product_id=8&amp;variant_id=1">Year</a>
    <a href="rychla_prihlaska.php?product_id=8&amp;variant_id=2">Term</a>
  </div>
  <div class="club-entry" data-days="2" data-age-min="10" data-age-max="12" data-search="silnice"></div>
  <script>${script}</script>`;
const form = `<form id="prihlaska"><input name="jmeno"><input name="prijmeni"><input name="email">
  <a id="club-return" href="cyklisticke_krouzky.php#nabidka">Back</a>
  <div id="steps-nav"><button></button><button></button></div>
  <div id="step-title"></div><div id="review-person"></div></form>
  <script>${read('assets/journey-steps.js')}</script>`;

async function run() {
  const browser = await chromium.launch({executablePath: process.env.KIS_UX_CHROMIUM});
  try {
    const page = await browser.newPage();
    const errors = [];
    page.on('pageerror', e => errors.push(e.message));
    const base = 'https://test.invalid/booking/';
    await page.route('**/*', route => {
      const url = new URL(route.request().url());
      const body = url.pathname.endsWith('/cyklisticke_krouzky.php') ? catalog : form;
      return route.fulfill({contentType:'text/html; charset=utf-8', body});
    });
    for (const width of [390, 1366]) {
      await page.setViewportSize({width, height:844});
      await page.goto(base + 'cyklisticke_krouzky.php');
      await page.selectOption('#filter-day', '1');
      await page.fill('#filter-age', '7');
      await page.fill('#filter-text', 'x');
      await page.fill('#filter-text', 'Dráha & kolo');
      await page.click('text=Term');
      assert.equal(new URL(page.url()).search, '?product_id=8&variant_id=2');
      await page.click('#club-return');
      assert.equal(await page.inputValue('#filter-day'), '1');
      assert.equal(await page.inputValue('#filter-age'), '7');
      assert.equal(await page.inputValue('#filter-text'), 'Dráha & kolo');
      assert.equal(await page.innerText('#filter-count'), 'Zobrazeno 1 z 2 kroužků');
      await page.click('#filter-reset');
      await page.click('text=Year');
      assert.equal(new URL(page.url()).search, '?product_id=8&variant_id=1');
      await page.click('#club-return');
      for (const id of ['day', 'age', 'text']) assert.equal(await page.inputValue('#filter-' + id), '');
      assert.equal(await page.innerText('#filter-count'), 'Zobrazeno 2 z 2 kroužků');
      assert.deepEqual(errors, []);
      console.log('PASS', width);
    }
  } finally {
    await browser.close();
  }
}
run().catch(error => { console.error(error); process.exitCode = 1; });
