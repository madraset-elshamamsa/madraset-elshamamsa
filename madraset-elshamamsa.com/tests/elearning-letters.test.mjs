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
    const browser = await chromium.launch({ headless: true, ...(process.platform === 'win32' ? { channel: 'msedge' } : {}) });
    const page = await browser.newPage({ viewport: { width: 390, height: 844 }, reducedMotion: 'reduce', ...options });
    await page.route('**/*', route => route.request().url().startsWith('http://letters.test/')
        ? route.fulfill({ contentType: 'text/html', body: `<html lang="ar" dir="rtl"><meta charset="utf-8"><style>${css}</style>${html}<script>${js}</script></html>` })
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
