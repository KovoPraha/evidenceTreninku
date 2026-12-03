const assert = require('node:assert/strict');
const {runFixture, signIn, launchBrowser, origin, reportFailure} = require('./FamilyBrowser.cjs');
const fixture = (...args) => runFixture('FamilyCalendarBrowserFixture.php', ...args);

async function calendar(page, data, account, expected) {
    const urlWeb = origin + '/booking/sportovni_prehled.php?week=' + data.future + '#rodinny-program';
    const response = page.url() === urlWeb ? await page.reload() : await page.goto(urlWeb);
    assert.equal(response.status(), 200);
    const section = page.locator('#rodinny-program');
    assert.ok(await section.isVisible(), 'signed-in family program');
    assert.equal(await section.locator('.alert-warning').count(), 0, 'agenda has no load error');
    const rows = await section.locator('.list-group-item').filter({hasText: data.targetName}).allTextContents();
    assert.equal(rows.length, expected.length, 'exact number of target lesson rows');
    const preview = await page.locator('#tydenni-souhrn pre').innerText();
    const lines = preview.split(/\r?\n/).filter(line => line.includes(data.targetName));
    assert.equal(lines.length, expected.length, 'same number of target lessons in the weekly preview');
    const url = new URL('/booking/rodinny_kalendar.php', origin);
    url.search = new URLSearchParams({token: account.token, from: data.future, to: data.future}).toString();
    const feed = await page.request.get(url.toString());
    assert.equal(feed.status(), 200);
    assert.ok(feed.headers()['content-type'].startsWith('text/calendar'), 'private calendar feed opened');
    const text = (await feed.text()).replace(/\r?\n[ \t]/g, '');
    const events = (text.match(/BEGIN:VEVENT[\s\S]*?END:VEVENT/g) || []).filter(event => event.includes(data.targetName));
    assert.equal(events.length, rows.length, 'same number of target events in the feed');
    for (const {child, makeup} of expected) {
        const name = child + ' ' + data.run;
        const byChild = rows.filter(row => row.includes(name));
        assert.equal(byChild.length, 1, 'one web row for the child');
        assert.equal(byChild[0].includes('Náhrada'), makeup, 'web marker');
        assert.ok(byChild[0].includes(data.venueName) && byChild[0].includes('15:00'), 'venue and local start');
        const previewRows = lines.filter(line => line.includes(name));
        assert.equal(previewRows.length, 1, 'one weekly preview row for the child');
        assert.equal(previewRows[0].includes('Náhrada'), makeup, 'weekly preview marker');
        const byUid = events.filter(event => event.includes('UID:family-training-' + data.plan + '-person-' +
            data.people[child] + '@data.kovopraha.cz'));
        assert.equal(byUid.length, 1, 'one stable UID for the child');
        assert.ok(byUid[0].includes(name) && byUid[0].includes('LOCATION:' + data.venueName), 'ICS child and venue');
        assert.ok(byUid[0].includes('DTSTART:' + data.startUtc) && byUid[0].includes('DTEND:' + data.endUtc), 'ICS UTC interval');
        assert.equal(byUid[0].includes('Náhrada'), makeup, 'ICS marker');
    }
}

async function changeReservation(page, data, action) {
    const response = await page.goto(origin + '/booking/nahrady.php?person_id=' + data.people.Guest);
    assert.equal(response.status(), 200);
    const form = page.locator('form').filter({has: page.locator('input[name="action"][value="' + action + '"]')});
    const selected = action === 'reserve' ?
        form.filter({has: page.locator('input[name="plan_id"][value="' + data.plan + '"]')}) : form;
    assert.equal(await selected.count(), 1);
    const [post] = await Promise.all([
        page.waitForResponse(r => r.url().includes('/booking/nahrady.php') && r.request().method() === 'POST'),
        selected.getByRole('button').click()
    ]);
    assert.equal(post.status(), 303, 'action accepted by the normal browser form');
}

async function main() {
    const browser = await launchBrowser();
    try {
        const data = JSON.parse(fixture('--seed'));
        const {family, second, foreign} = data.accounts;
        const firstPage = await signIn(browser, family, {width: 390, height: 844});
        const otherParent = await signIn(browser, second, {width: 1280, height: 800});
        const foreignPage = await signIn(browser, foreign, {width: 390, height: 844});
        const sibling = {child: 'Sibling', makeup: false};
        const guest = {child: 'Guest', makeup: true};
        await calendar(firstPage, data, family, [sibling]);
        await changeReservation(firstPage, data, 'reserve');
        await calendar(firstPage, data, family, [guest, sibling]);
        await calendar(otherParent, data, second, [guest]);
        await calendar(foreignPage, data, foreign, []);
        await changeReservation(firstPage, data, 'cancel');
        await calendar(firstPage, data, family, [sibling]);
        await changeReservation(firstPage, data, 'reserve');
        await calendar(firstPage, data, family, [guest, sibling]);
        fixture('--revoke', data.run);
        await calendar(firstPage, data, family, [sibling]);
        await calendar(otherParent, data, second, [guest]);
        fixture('--join-target', data.run);
        await calendar(otherParent, data, second, [guest]);
        await changeReservation(otherParent, data, 'cancel');
        await calendar(otherParent, data, second, [{child:'Guest', makeup:false}]);
        await calendar(firstPage, data, family, [sibling]);
        console.log(JSON.stringify({status:'PASS', browser:browser.version(), views:['390x844','1280x800'],
            realLogins:3, assertions:['available credit only','reservation','two siblings','foreign family','cancellation',
                'rebooking with stable UID','revoked guardian on existing session and token','independent second guardian',
                'one marked event after joining the target team','one unmarked regular event with the same UID after cancellation'],
            outputs:['family web agenda','weekly preview','fresh private ICS']}));
    } finally {
        await browser.close();
    }
}

main().catch(reportFailure);
