'use strict';
const assert = require('node:assert/strict');
const fs = require('node:fs');
const {chromium} = require('playwright');

const local = process.argv[2] === '--local';
const origin = local ? 'http://127.0.0.1:18971' : 'https://kis.kovopraha.cz';
const login = '/booking/prihlaseni.php';
const roles = {parent: '/booking/sportovni_prehled.php', athlete: '/booking/muj_sport.php'};
let phase = 'start';

function allowed(url, method, pagePath, loginSent) {
  const u = new URL(url);
  if (u.origin !== origin || u.username || u.password) return false;
  if (method === 'POST') return u.pathname === login && !loginSent;
  return method === 'GET' && (u.pathname === pagePath || u.pathname === login ||
    u.pathname.startsWith('/assets/') || u.pathname === '/favicon.ico');
}

async function run() {
  assert.ok(local || process.argv[2] === '--production');
  const input = JSON.parse(fs.readFileSync(process.argv[3], 'utf8'));
  const {tag, start} = input;
  assert.match(tag, /^ux[0-9]{6,20}$/);
  assert.ok(Number.isInteger(start) && start * 1000 > Date.now() && start * 1000 < Date.now() + 300000);
  const credentials = JSON.parse(fs.readFileSync(process.argv[4], 'utf8'));
  const browser = await chromium.launch(local ? {executablePath:process.env.KIS_UX_CHROMIUM} : {});
  const sessions = [];
  try {
    for (const [role, path] of Object.entries(roles)) {
      phase = role + '-login';
      const ctx = await browser.newContext({locale:'cs-CZ', serviceWorkers:'block', viewport:{width:390,height:844}});
      const page = await ctx.newPage();
      const state = {role, path, page, sent:0, errors:0, anchors:[]};
      sessions.push(state);
      page.on('pageerror', () => state.errors++);
      await ctx.route('**/*', route => {
        const r = route.request();
        if (!allowed(r.url(), r.method(), path, state.sent)) {
          if (r.method() !== 'GET' || r.isNavigationRequest()) state.errors++;
          return route.abort();
        }
        if (r.method() === 'POST') state.sent++;
        return route.continue();
      });
      const res = await page.goto(origin + path);
      assert.equal(res.status(), 200);
      assert.equal(new URL(page.url()).pathname, login);
      assert.equal(await page.locator('#athlete-only').isChecked(), role === 'athlete');
      await page.locator('#login-email').fill(role === 'parent' ? tag + '@example.invalid' : tag);
      await page.locator('#login-password').fill(credentials[role]);
      await Promise.all([page.waitForURL(u => u.origin === origin && u.pathname === path),
        page.locator('form:has(#login-email) button[type=submit]').click()]);
      assert.equal(state.sent,1);
      console.log(role + ' login PASS');
    }
    for (const opened of [true,false]) {
      if (!opened) await new Promise(resolve => setTimeout(resolve, Math.max(0, start*1000 + 2000 - Date.now())));
      for (const state of sessions) {
        const {page,role,path,anchors} = state;
        const family = role === 'parent';
        phase = role + (opened ? '-before' : '-after');
        const res = await page.goto(origin + path);
        assert.equal(res.status(),200);
        assert.equal(new URL(page.url()).pathname,path);
        assert.equal(await page.locator('[id^="training-rsvp-"]').count(),opened ? 2 : 1);
        for (const width of [390,1366]) {
          await page.setViewportSize({width,height:width === 390 ? 844 : 900});
          assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth+1));
          for (const i of [0,1]) {
            const label = 'TEST - ' + tag + ' ' + (i ? 'B' : 'A');
            const form = page.locator('[id^="training-rsvp-"]').filter({has:page.getByText(label,{exact:true})});
            const available = opened || i===1;
            assert.equal(await form.count(), Number(available));
            if (family) {
              const item = page.locator('.list-group-item').filter({hasText:'Rodinný trénink'}).filter({hasText:label});
              assert.equal(await item.count(),1);
              assert.equal(await item.getByRole('link',{name:'Účast na tréninku',exact:true}).count(),Number(available));
            }
            if (available) {
              assert.ok(await form.isVisible());
              assert.equal(await form.locator('input[name=revision]').count(),1);
              assert.equal(await form.locator('button[name=response][value=going]').count(),1);
              assert.equal(await form.locator('button[name=response][value=not_going]').count(),1);
              const id = await form.getAttribute('id');
              assert.match(id, family ? /^training-rsvp-\d+-\d+$/ : /^training-rsvp-\d+$/);
              if (!anchors[i]) anchors[i]=id;
              assert.equal(anchors[i],id);
              assert.ok(await page.locator('a[href$="#'+id+'"]').count());
            } else {
              assert.equal(await page.locator('a[href$="#'+anchors[i]+'"]').count(),0);
            }
          }
        }
        const target = opened ? 0 : 1;
        const jump = family
          ? page.getByRole('link',{name:'Účast na tréninku',exact:true}).and(page.locator('a[href$="#'+anchors[target]+'"]'))
          : page.locator('a[href$="#'+anchors[target]+'"]').first();
        assert.equal(await jump.count(),1);
        await Promise.all([page.waitForURL(u=>u.pathname===path && u.hash==='#'+anchors[target]), jump.click()]);
        assert.ok(await page.locator('#'+anchors[target]+' form').isVisible());
        if (family) assert.equal(await page.locator('#training-child').inputValue(),anchors[target].split('-').at(-1));
        assert.equal(state.sent,1);
        assert.equal(state.errors,0);
        const delta = Math.floor(Date.now()/1000)-start;
        assert.ok(opened ? delta<0 : delta>=0);
        console.log(JSON.stringify({role,opened,delta,widths:[390,1366],forms:opened?2:1,posts:state.sent,errors:state.errors}));
      }
    }
    for(const i of [0,1]) assert.equal(sessions[0].anchors[i].split('-')[2],sessions[1].anchors[i].split('-')[2]);
    console.log('PASS matching training targets, no RSVP submitted');
  } finally { await browser.close(); }
}

run().catch(error=>{
  console.error(JSON.stringify({phase,error:error.name,code:error.code || 'failed'}));
  process.exitCode=1;
});
