import assert from 'node:assert/strict';
import test from 'node:test';
import { readFile } from 'node:fs/promises';
import { chromium } from '@playwright/test';

const fragment = new URL('../../content/elearning/activities/letters.html', import.meta.url);
const script = new URL('../elearning/js/elearning-letters.js', import.meta.url);
const stylesheet = new URL('../elearning/css/elearning-letters.css', import.meta.url);
async function fixture(options = {}) {
    const html = await readFile(fragment, 'utf8');
    const css = await readFile(stylesheet, 'utf8');
    const js = await readFile(script, 'utf8');
    const sharedTheme = await readFile(new URL('../css/shamamsa-dark-theme.css', import.meta.url), 'utf8');
    const browser = await chromium.launch({ headless: true, ...(process.platform === 'win32' ? { channel: 'msedge' } : {}) });
    const context = await browser.newContext({ viewport: { width: 390, height: 844 }, reducedMotion: 'reduce', ...options });
    const page = await context.newPage();
    await page.context().route('**/*', route => route.request().url().startsWith('http://letters.test/')
        ? route.fulfill({ contentType: 'text/html', body: `<html lang="ar" dir="rtl"><meta charset="utf-8"><style>${sharedTheme}\n${css}</style>${html}<script>${js}</script></html>` })
        : route.abort());
    await page.goto('http://letters.test/');
    return { browser, page };
}

test('Every book entry opens, has solvable activities and completes independently', async () => {
    const { browser, page } = await fixture();
    try {
        const tiles = page.locator('[data-letter-link]');
        assert.equal(await tiles.count(), 32);
        const ids = await tiles.evaluateAll(items => items.map(item => item.dataset.letterLink));
        for (const id of ids) {
            await page.locator(`[data-letter-link="${id}"]`).click();
            const detail = page.locator(`[data-letter="${id}"]`);
            await detail.locator('[data-next]').click();
            await detail.locator('[data-choice="wrong"]').first().click();
            assert.equal(await detail.locator('[data-next]').isDisabled(), true);
            await detail.locator('[data-choice="correct"]').click();
            await detail.locator('[data-next]').click();
            const targets = detail.locator('[data-find="correct"]');
            assert.ok(await targets.count() > 0, id);
            await targets.first().click();
            await targets.first().click();
            if (await targets.count() > 1) assert.equal(await detail.locator('[data-next]').isDisabled(), true);
            for (const target of await targets.all()) await target.click();
            await detail.locator('[data-next]').click();
            await detail.locator('[data-next]').click();
            await detail.locator('[data-next]').click();
            assert.equal(await detail.locator('[data-finish]').isVisible(), true);
            await detail.locator('[data-finish]').click();
            assert.match(await page.locator(`[data-letter-link="${id}"]`).innerText(), /اكتشفناه/);
        }
    } finally { await browser.close(); }
});

test('Optional tracing rejects blank/off-guide marks, accepts close coverage, and clears on form change', async () => {
    const { browser, page } = await fixture();
    try {
        await page.locator('[data-letter-link="alpha"]').click();
        const detail = page.locator('[data-letter="alpha"]');
        await detail.locator('[data-next]').click();
        await detail.locator('[data-choice="correct"]').click();
        await detail.locator('[data-next]').click();
        for (const target of await detail.locator('[data-find="correct"]').all()) await target.click();
        await detail.locator('[data-next]').click();
        await detail.locator('[data-tracing] summary').click();
        await page.waitForFunction(() => document.querySelector('[data-letter="alpha"] [data-trace-canvas]').dataset.ready === 'true');
        await detail.locator('[data-trace-check]').click();
        assert.equal(await detail.locator('[data-trace-feedback]').getAttribute('data-result'), 'empty');
        const canvas = detail.locator('canvas');
        // Pointer events exercise the same coordinate mapping for mouse and touch.
        await canvas.evaluate(c => {
            const box = c.getBoundingClientRect();
            const fire = (type, x, y) => c.dispatchEvent(new PointerEvent(type, { pointerId: 4, pointerType: 'touch', clientX: box.left+x*box.width/360, clientY:box.top+y*box.height/300, bubbles:true }));
            fire('pointerdown', 5, 5); fire('pointermove', 350, 5); fire('pointerup',350,5);
        });
        await detail.locator('[data-trace-check]').click();
        assert.equal(await detail.locator('[data-trace-feedback]').getAttribute('data-result'), 'try');
        assert.equal(await detail.locator('[data-next]').isEnabled(), true);
        await detail.locator('[data-trace-clear]').click();
        await canvas.evaluate(c => {
            const {data} = c.getContext('2d').getImageData(0,0,360,300);
            const box=c.getBoundingClientRect();
            const fire=(type,x,y)=>c.dispatchEvent(new PointerEvent(type,{pointerId:5,pointerType:'mouse',clientX:box.left+x*box.width/360,clientY:box.top+y*box.height/300,bubbles:true}));
            // Trace horizontal runs of the visible guide, leaving background untouched.
            for(let y=0;y<300;y+=6){let start=-1;for(let x=0;x<=360;x++){
                const i=(y*360+x)*4;const guide=x<360&&data[i+3]>0&&data[i]<245;
                if(guide&&start<0)start=x;
                if(!guide&&start>=0){fire('pointerdown',start,y);fire('pointermove',x-1,y);fire('pointerup',x-1,y);start=-1;}
            }}
        });
        await detail.locator('[data-trace-check]').click();
        assert.equal(await detail.locator('[data-trace-feedback]').getAttribute('data-result'), 'close');
        await detail.locator('[data-trace-form]').last().click();
        await detail.locator('[data-trace-check]').click();
        assert.equal(await detail.locator('[data-trace-feedback]').getAttribute('data-result'), 'empty');
    } finally { await browser.close(); }
});

test('Deep links, browser Back, session restoration, replay and keyboard navigation', async () => {
    const { browser, page } = await fixture();
    try {
        const alpha = page.locator('[data-letter-link="alpha"]');
        await alpha.focus(); await page.keyboard.press('Enter');
        assert.match(page.url(), /#letter-alpha$/);
        const detail = page.locator('[data-letter="alpha"]');
        await detail.locator('[data-next]').click();
        await detail.locator('[data-choice="correct"]').click();
        await page.reload();
        assert.equal(await detail.locator('[data-next]').isEnabled(), true);
        assert.equal(await detail.locator('[data-stage="1"]').isVisible(), true);
        await detail.locator('[data-replay]').click();
        await detail.locator('[data-next]').click();
        assert.equal(await detail.locator('[data-next]').isDisabled(), true);
        await page.goBack();
        assert.equal(await page.locator('[data-letters-home]').isVisible(), true);
        await page.goto('http://letters.test/#letter-soou');
        assert.equal(await page.locator('[data-letter="soou"]').isVisible(), true);
        await page.goto('http://letters.test/#letter-missing');
        assert.equal(await page.locator('[data-letters-home]').isVisible(), true);
    } finally { await browser.close(); }
});

test('Responsive grid and no-JavaScript reading fallback', async () => {
    const { browser, page } = await fixture({ javaScriptEnabled: false });
    try {
        assert.equal(await page.locator('[data-letter]:visible').count(), 32);
        assert.equal(await page.locator('[data-controls]:visible').count(), 0);
        for (const width of [320, 390, 768, 1280]) {
            await page.setViewportSize({ width, height: 900 });
            assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth), true);
        }
    } finally { await browser.close(); }
});

test('Book pictures are retained and home motion respects reduced motion', async () => {
    const { browser, page } = await fixture({ reducedMotion: 'no-preference' });
    try {
        assert.equal(await page.locator('.el-letters__word-picture img').count(), 29);
        assert.equal(await page.locator('[data-letter="vita"] .el-letters__word-picture img').getAttribute('src'),
            'https://assets.madraset-elshamamsa.com/content/elearning/assets/49b644b7088392f0ee27e303ef0a35fa68da4ce2dbb9406d3c645dd47ddcb800.jpeg');
        assert.equal(await page.locator('.el-letters__welcome-art span').first().evaluate(el => getComputedStyle(el).animationName), 'el-letter-welcome');
        await page.emulateMedia({ reducedMotion: 'reduce' });
        assert.equal(await page.locator('.el-letters__welcome-art span').first().evaluate(el => getComputedStyle(el).animationName), 'none');
        assert.equal(await page.locator('[data-animate-home]').isVisible(), false);
        assert.equal(await page.locator('[data-letter-link]').count(), 32);
    } finally { await browser.close(); }
});

// Measure rendered colors against composited ancestor backgrounds, including the
// real shared theme that previously overrode lesson text on light surfaces.
async function contrastFailures(page) {
    return page.evaluate(() => {
        const rgb = value => (value.match(/[\d.]+/g) || []).map(Number);
        const luminance = color => color.slice(0, 3).map(value => {
            value /= 255;
            return value <= .04045 ? value / 12.92 : ((value + .055) / 1.055) ** 2.4;
        }).reduce((sum, value, i) => sum + value * [.2126, .7152, .0722][i], 0);
        const failures = [];
        for (const element of document.querySelectorAll('.el-letters *')) {
            if (!element.getClientRects().length || ![...element.childNodes].some(node => node.nodeType === 3 && node.textContent.trim())) continue;
            const style = getComputedStyle(element);
            let background = [255, 255, 255];
            const ancestors = [];
            for (let parent = element; parent; parent = parent.parentElement) ancestors.push(parent);
            for (const parent of ancestors.reverse()) {
                const color = rgb(getComputedStyle(parent).backgroundColor);
                const alpha = color[3] ?? 1;
                background = background.map((value, i) => color[i] * alpha + value * (1 - alpha));
            }
            const color = rgb(style.color);
            const alpha = color[3] ?? 1;
            const foreground = luminance(color.map((value, i) => value * alpha + background[i] * (1 - alpha)));
            const back = luminance(background);
            const ratio = (Math.max(foreground, back) + .05) / (Math.min(foreground, back) + .05);
            const large = parseFloat(style.fontSize) >= 24 || (parseFloat(style.fontSize) >= 18.667 && parseInt(style.fontWeight) >= 700);
            if (ratio < (large ? 3 : 4.5)) failures.push({ text: element.textContent.trim().slice(0, 45), ratio });
        }
        return failures;
    });
}

test('Light and dark themes retain AA text contrast across all tours and answer states', async () => {
    const { browser, page } = await fixture();
    try {
        for (const mode of ['light', 'dark']) {
            await page.evaluate(mode => {
                document.documentElement.dataset.mdbTheme = mode;
                document.querySelectorAll('.el-letters [hidden]').forEach(element => element.removeAttribute('hidden'));
                document.querySelectorAll('.el-letters details').forEach(element => element.open = true);
            }, mode);
            for (const width of [390, 1280]) {
                await page.setViewportSize({ width, height: 900 });
                for (const selected of [false, true]) {
                    await page.evaluate(selected => {
                        document.querySelectorAll('[data-letter-link]').forEach(element => element.dataset.explored = String(selected));
                        document.querySelectorAll('[data-choice], [data-find], [data-trace-form]').forEach(element => element.setAttribute('aria-pressed', String(selected)));
                        document.querySelectorAll('[data-next]').forEach(element => element.disabled = !selected);
                        document.querySelectorAll('[data-trace-feedback]').forEach(element => { element.dataset.result = selected ? 'close' : 'try'; element.textContent = 'خد وقتك'; });
                    }, selected);
                    await page.locator('[data-letter-link="alpha"]').hover();
                    await page.waitForTimeout(350); // Shared theme color transitions must settle.
                    assert.deepEqual(await contrastFailures(page), [], `${mode}, ${width}, selected=${selected}`);
                }
            }
        }
    } finally { await browser.close(); }
});

test('Completed letters survive a new tab, migrate from session storage, and merge across tabs', async () => {
    const { browser, page } = await fixture();
    try {
        await page.evaluate(() => sessionStorage.setItem('el-letters-session-v1', JSON.stringify({ letters: { alpha: { completed: true } } })));
        await page.reload();
        assert.deepEqual(await page.evaluate(() => JSON.parse(localStorage.getItem('el-letters-completed-v1'))), ['alpha']);
        await page.evaluate(() => sessionStorage.clear());
        const next = await page.context().newPage();
        // Reopening the lesson starts a fresh session with only durable storage.
        await page.reload();
        assert.equal(await page.locator('[data-letter-link="alpha"]').getAttribute('data-explored'), 'true');
        await next.goto('http://letters.test/');
        assert.equal(await next.locator('[data-letter-link="alpha"]').getAttribute('data-explored'), 'true');
        await next.evaluate(() => localStorage.setItem('el-letters-completed-v1', JSON.stringify(['alpha', 'vita', 'unknown'])));
        await page.waitForFunction(() => document.querySelector('[data-letter-link="vita"]').dataset.explored === 'true');
        await page.locator('[data-letter-link="alpha"]').click();
        await page.locator('[data-letter="alpha"] [data-replay]').click();
        assert.deepEqual(await page.evaluate(() => JSON.parse(localStorage.getItem('el-letters-completed-v1'))), ['alpha', 'vita']);
        await page.close();
        await next.close();
    } finally { await browser.close(); }
});

test('Malformed or blocked durable storage does not prevent learning', async () => {
    for (const blocked of [false, true]) {
        const { browser, page } = await fixture();
        try {
            if (blocked) await page.addInitScript(() => Object.defineProperty(window, 'localStorage', { get() { throw new DOMException('Blocked', 'SecurityError'); } }));
            else await page.evaluate(() => localStorage.setItem('el-letters-completed-v1', '{invalid'));
            await page.reload();
            await page.locator('[data-letter-link="alpha"]').click();
            await page.locator('[data-letter="alpha"] [data-next]').click();
            assert.equal(await page.locator('[data-letter="alpha"] [data-stage="1"]').isVisible(), true);
        } finally { await browser.close(); }
    }
});
