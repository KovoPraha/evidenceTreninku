// Uses the same disposable B1 configuration and local Chrome login as FamilyCalendarBrowser.cjs.
const assert = require('node:assert/strict');
const {runFixture, signIn, launchBrowser, origin, reportFailure} = require('./FamilyBrowser.cjs');
const fixture = (...args) => runFixture('FamilyProgramsBrowserFixture.php', ...args);
const programs = '/booking/moje_programy.php';

async function verifyPrograms(page, role, data, revoked) {
    const response = await page.goto(origin + programs);
    assert.equal(response.status(), 200);
    assert.equal(await page.getByRole('heading', {name:'Moje kroužky'}).count(), 1);
    const history = page.locator('section').filter({hasText:'Účasti a zařazení do soupisek'});
    const orders = page.locator('section').filter({hasText:'Přihlášky a objednaná období'});
    const html = await page.content();
    assert.ok(!html.includes(data.privateRef) && !html.includes(data.privateNote), 'internal finance markers absent');
    for (const [name, team] of [['Vanda','Nábor'], ['Dan','Skupina na dráze']]) {
        const external = name === 'Dan';
        const authorized = role !== 'foreign' && (external || role !== 'externalOnly');
        const row = history.locator('tbody tr').filter({hasText:data.run + ' ' + name});
        assert.equal(await row.count(), Number(authorized), 'one enrollment per authorized child');
        if (!authorized) continue;
        const text = (await row.innerText()).replace(/\s+/g, ' ');
        for (const value of ['Zkušební cyklistika', 'Zimní kroužek', data.from, data.to, 'Aktivní účast', team]) {
            assert.ok(text.includes(value), 'program, period, physical team and active enrollment');
        }
        if (external) {
            assert.ok(text.includes(revoked ? 'už neplatí' : 'Úhradu mimo e-shop potvrdil klub'), 'current external confirmation');
            assert.ok(!/aktivovat|zaplatit|dluží/i.test(text), 'no payment or activation requested');
            assert.equal(await row.locator('code, button, a[href*="objednavka.php"]').count(), 0, 'no invented order reference');
        }
    }
    for (const code of Object.values(data.codes)) {
        assert.equal(html.includes(code), role === 'owner', 'order codes visible only to the buyer');
    }
    if (role === 'owner') {
        const duplicate = orders.locator('tr').filter({hasText:data.codes.Dan});
        assert.equal(await duplicate.count(), 1);
        assert.ok(/Účast už je vedena/i.test(await duplicate.innerText()), 'duplicate has an explanation');
        assert.equal(await duplicate.getByRole('button').count(), 0, 'duplicate has no activation action');
    }
}

async function main() {
    const browser = await launchBrowser();
    try {
        const data = JSON.parse(fixture('--seed'));
        const pages = {};
        for (const [role, account] of Object.entries(data.accounts)) {
            pages[role] = await signIn(browser, account, {width:390,height:844}, programs);
        }
        const confirmed = fixture('--snapshot', data.run);
        for (const [role, page] of Object.entries(pages)) {
            await verifyPrograms(page, role, data, false);
            await verifyPrograms(page, role, data, false);
        }
        const link = pages.owner.locator('a[href$="sportovni_prehled.php#rodinny-program"]').first();
        await link.click();
        await pages.owner.locator('#rodinny-program').waitFor({state:'visible'});
        assert.equal(new URL(pages.owner.url()).hash, '#rodinny-program', 'family program link');
        assert.equal(fixture('--snapshot', data.run), confirmed, 'confirmed reads preserve financial and membership records');
        fixture('--revoke', data.run);
        const revoked = fixture('--snapshot', data.run);
        assert.notEqual(revoked, confirmed, 'explicit finance revocation changes the independent snapshot');
        for (const [role, page] of Object.entries(pages)) {
            await verifyPrograms(page, role, data, true);
            await verifyPrograms(page, role, data, true);
        }
        assert.equal(fixture('--snapshot', data.run), revoked, 'revoked reads preserve financial and membership records');
        console.log(JSON.stringify({status:'PASS',browser:browser.version(),viewport:'390x844',logins:4,
            authenticatedProgramReads:16,stages:['confirmed','revoked'],fingerprintsUnchangedDuringReads:true,
            assertions:['scope per child','correct physical teams','duplicate explanation','buyer-only order codes',
                'private finance markers absent','no payment or activation for externally confirmed enrollment','family agenda navigation']}));
    } finally {
        await browser.close();
    }
}

main().catch(reportFailure);
