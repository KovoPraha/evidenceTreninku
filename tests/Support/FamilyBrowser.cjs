// Windows B1 sandbox. Run with KIS_BROWSER_UAT=SYNTHETIC-ONLY, a Playwright install
// (or PLAYWRIGHT_MODULE) and optionally CHROME_PATH / PHP_BINARY. Only the report is public.
const {execFileSync} = require('node:child_process');
const path = require('node:path');
const assert = require('node:assert/strict');
const {chromium} = require(process.env.PLAYWRIGHT_MODULE || 'playwright');
const origin = 'http://127.0.0.1:18086';

function runFixture(file, ...args) {
    const fixturePath = path.join(__dirname, file);
    return execFileSync(process.env.PHP_BINARY || 'php', [fixturePath, ...args],
        {encoding: 'utf8', windowsHide: true, stdio: ['ignore', 'pipe', 'pipe']});
}

async function signIn(browser, account, viewport, startPath = '/booking/prihlaseni.php') {
    const context = await browser.newContext({viewport});
    await context.route('**/*', route =>
        new URL(route.request().url()).origin === origin ? route.continue() : route.abort());
    const page = await context.newPage();
    await page.goto(origin + startPath);
    assert.equal(new URL(page.url()).pathname, '/booking/prihlaseni.php');
    await page.locator('input[name="email"]').fill(account.email);
    await page.locator('input[name="heslo"]').fill(account.password);
    await Promise.all([page.waitForURL(url => !url.pathname.endsWith('/prihlaseni.php')),
        page.locator('button[type="submit"]').click()]);
    return page;
}

async function launchBrowser() {
    assert.equal(process.env.KIS_BROWSER_UAT, 'SYNTHETIC-ONLY');
    return chromium.launch({channel: 'chrome', executablePath: process.env.CHROME_PATH, headless: true});
}

function reportFailure(error) {
    const message = String(error.stderr || error.message).replace(/(token=)[^\s&"']*/gi, '$1[redacted]');
    console.error(message.slice(0, 900));
    process.exitCode = 1;
}

module.exports = {runFixture, signIn, launchBrowser, origin, reportFailure};
