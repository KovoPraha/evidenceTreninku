// Run only with an isolated, seeded demo. The browser may change its cart and staff workspace.
const assert = require('node:assert/strict');
const fs = require('node:fs');
const { chromium } = require('playwright');

async function run() {
  assert.equal(process.env.KIS_UX_FIXTURE, 'LOCALHOST-NEPLATIT');
  const base = new URL(process.env.APP_BASE_URL);
  assert.equal(base.hostname, '127.0.0.1');
  const seed = JSON.parse(fs.readFileSync(process.env.KIS_UX_SEED, 'utf8').replace(/^\uFEFF/, ''));
  const browser = await chromium.launch({executablePath: process.env.KIS_UX_CHROMIUM});
  try {
    const p = await browser.newPage({viewport: {width: 390, height: 844}, locale: 'cs-CZ'});
    const errors = [];
    p.on('pageerror', e => errors.push(e.message));
    await p.route('**/*', route => new URL(route.request().url()).origin === base.origin ? route.continue() : route.abort());
    const body = () => p.locator('body').innerText();
    async function go(path) {
      const response = await p.goto(new URL(path, base).href);
      assert.equal(response.status(), 200, path);
      assert.ok(await p.evaluate(() => document.documentElement.scrollWidth <= innerWidth), path);
    }
    async function login(type) {
      await p.context().clearCookies();
      await go({admin: 'login.php', child: 'booking/sportovec_prihlaseni.php', customer: 'booking/prihlaseni.php'}[type]);
      const name = type === 'admin' ? 'jmeno' : 'email';
      await p.locator('[name=' + name + ']').fill(seed[type + (type === 'customer' ? '_email' : '_login')]);
      await p.locator('[name=heslo]').fill(seed[type + '_password']);
      await p.locator('form:has([name=heslo]) button[type=submit]').click();
      await p.waitForLoadState();
    }
    async function role(code) {
      await go('pracovni_pozice.php');
      const f = p.locator('form:has(input[name=position][value="' + code + '"])').first();
      if (await f.count()) await Promise.all([p.waitForNavigation(), f.evaluate(e => e.requestSubmit())]);
    }
    await go('booking/eshop.php?skladem=1');
    const quick = await p.locator('a[href*="rychly_nakup.php"]').first().getAttribute('href');
    await go('booking/' + quick);
    await p.locator('#guest-quantity').fill('2');
    assert.match(await p.locator('#guest-total').innerText(), /498/);
    await p.locator('#guest-quantity').fill('0');
    assert.match(await p.locator('#guest-total').innerText(), /99/);
    await go('booking/rychla_prihlaska.php?product_id=5&variant_id=5');
    assert.match(await p.locator('a[href*="#varianta-"]').first().getAttribute('href'), /#varianta-5$/);
    async function fill(data) {
      for (const [name, value] of Object.entries(data)) await p.locator('[name=' + name + ']').fill(value);
    }
    await fill({parent_first_name: 'Test', parent_last_name: 'Rodina', email: 'demo@localhost.test', contact_phone: '777111222'});
    await p.locator('#steps-nav button:last-child').click();
    await fill({jmeno: 'Test', prijmeni: 'Dite', narozeni: '2017-01-01', address_street: 'Test',
      address_house_number: '45', address_postcode: '13000', address_city: 'Praha'});
    await p.locator('[name=has_czech_birth_number]').selectOption('0');
    if (await p.locator('#copy-address input').isVisible()) {
      await p.locator('#copy-address input').check();
      assert.equal(await p.locator('[name=billing_street]').inputValue(), 'Test 45');
    }
    await p.locator('#steps-nav button:last-child').click();
    assert.match(await p.locator('#step-title').innerText(), /3 ze 3/);
    await p.locator('#steps-nav button:first-child').click();
    assert.equal(await p.locator('[name=address_city]').inputValue(), 'Praha');
    await login('customer');
    await go('booking/produkt.php?id=5');
    const people = p.locator('[name="participants[]"]');
    await people.nth(1).check();
    await people.nth(2).check();
    await Promise.all([p.waitForNavigation(), people.nth(1).evaluate(e => e.form.requestSubmit())]);
    assert.match(await body(), /498,00/);
    assert.match(await body(), /Sportovec A/);
    assert.match(await body(), /Sportovec B/);
    console.log('PASS guest, family, cart');
    await go('booking/kalendar.php?misto=posilovna');
    assert.match(await p.locator('#terminy').innerText(), /Posilovna · lekce s trenérem/);
    await go('booking/moje_rezervace.php');
    assert.match(await body(), /Posilovna/);
    assert.equal(await p.locator('article').count(), 2);
    assert.match(await body(), /Splatnost/);
    const order = await p.locator('article a[href*="objednavka.php?code="]').getAttribute('href');
    await go('booking/' + order);
    assert.match(await body(), /250/);
    await go('booking/velodrom.php');
    assert.match(await body(), /Sdílená hodina/);
    console.log('PASS gym, track, order');
    async function checkTraining(path) {
      await go('booking/' + path);
      assert.equal(await p.locator('a[href="oznameni.php"]').count(), 0);
      const next = p.locator('a[href*="#training-rsvp-"]').first();
      await next.click();
      await p.waitForLoadState();
      assert.match(new URL(p.url()).hash, /^#training-rsvp-/);
      const target = p.locator(new URL(p.url()).hash);
      assert.ok(await target.isVisible());
      assert.equal(await target.locator('[name=revision]').count(), 1);
    }
    await go('booking/sportovni_prehled.php');
    const child = await p.locator('#training-child option').filter({hasText:'Sportovec A'}).getAttribute('value');
    const sibling = await p.locator('#training-child option').filter({hasText:'Sportovec B'}).getAttribute('value');
    await checkTraining('sportovni_prehled.php?dite=' + child);
    assert.equal(await p.locator('#training-child').inputValue(), child);
    await go('booking/sportovni_prehled.php?mesic=2027-01&dite=' + sibling);
    assert.ok(await p.getByText('Další měsíc', {exact:true}).count());
    assert.match(await body(), /nejsou další tréninky/);
    const agenda = p.getByRole('link', {name:'Účast na tréninku', exact:true});
    await agenda.first().click();
    await p.waitForLoadState();
    assert.equal(await p.locator('#training-child').inputValue(), child);
    const anchor = new URL(p.url()).hash;
    assert.ok(anchor.startsWith('#training-rsvp-') && anchor.endsWith('-' + child));
    assert.equal(await p.locator(anchor + ' [name=revision]').count(), 1);
    await login('child');
    await checkTraining('muj_sport.php');
    console.log('PASS parent, empty month, athlete');
    await login('admin');
    await role('coach');
    await go('individualni_lekce_sprava.php');
    await p.getByText('Detail rezervací', {exact:true}).first().click();
    await p.waitForLoadState();
    assert.match(await body(), /Nezaplaceno/);
    assert.ok(await p.evaluate(() => document.documentElement.scrollWidth <= innerWidth));
    await role('finance_manager');
    await go('eshop_payments_admin.php?q=%231');
    await p.locator('a[href="#lekce"]').first().click();
    assert.ok(await p.locator('#lekce').isVisible());
    const row = p.locator('#lekce details');
    assert.equal(await row.count(), 1);
    await row.locator('summary').click();
    assert.equal(await row.locator('form').evaluate(f => f.checkValidity()), false);
    assert.match(await row.innerText(), /250,00/);
    console.log('PASS coach detail and finance controls');
    assert.deepEqual(errors, []);
  } finally {
    await browser.close();
  }
}
run().catch(error => { console.error(error); process.exitCode = 1; });
