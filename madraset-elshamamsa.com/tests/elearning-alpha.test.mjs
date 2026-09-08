import assert from 'node:assert/strict';
import test from 'node:test';
import { readFile } from 'node:fs/promises';
import { chromium } from '@playwright/test';

const fragmentUrl = new URL('../../content/elearning/activities/alpha.html', import.meta.url);
const scriptUrl = new URL('../elearning/js/elearning-alpha.js', import.meta.url);
const styleUrl = new URL('../elearning/css/elearning-alpha.css', import.meta.url);
const browserOptions = { headless: true, ...(process.platform === 'win32' ? { channel: 'msedge' } : {}) };

test('Alpha: retries, distinct discoveries, navigation, replay and keyboard access', async () => {
    const html = await readFile(fragmentUrl, 'utf8');
    const browser = await chromium.launch(browserOptions);
    try {
        const page = await browser.newPage({ viewport: { width: 390, height: 844 }, reducedMotion: 'reduce' });
        await page.route('https://**/*', route => route.abort());
        await page.setContent(html, { waitUntil: 'domcontentloaded' });
        await page.addStyleTag({ content: await readFile(styleUrl, 'utf8') });
        await page.addScriptTag({ content: await readFile(scriptUrl, 'utf8') });
        const next = page.locator('[data-alpha-next]');
        await next.click();
        await page.locator('[data-alpha-match="false"]').first().click();
        assert.equal(await next.isDisabled(), true);
        await page.locator('[data-alpha-match="true"]').focus();
        await page.keyboard.press('Enter');
        assert.equal(await next.isEnabled(), true);
        await next.click();
        const alphas = page.locator('[data-alpha-letter="true"]');
        await page.locator('[data-alpha-letter="false"]').first().click();
        await alphas.nth(0).click();
        await alphas.nth(0).click();
        assert.equal(await next.isDisabled(), true);
        await alphas.nth(1).click();
        assert.equal(await next.isEnabled(), true);
        await page.locator('[data-alpha-back]').click();
        assert.equal(await next.isEnabled(), true);
        await next.click();
        assert.equal(await next.isEnabled(), true);
        await next.click();
        await next.click();
        await next.click();
        assert.equal(await page.locator('[data-alpha-step]:visible').count(), 1);
        assert.equal(await page.locator('[data-alpha-replay]').isVisible(), true);
        await page.locator('[data-alpha-replay]').click();
        await next.click();
        assert.equal(await next.isDisabled(), true);
        assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth), true);
        assert.equal(await page.locator('[data-alpha-letter][aria-pressed="true"]').count(), 0);
        // Loading the script twice must not install duplicate navigation handlers.
        await page.addScriptTag({ content: await readFile(scriptUrl, 'utf8') });
        await page.locator('[data-alpha-back]').click();
        assert.equal(await page.locator('[data-alpha-step]:visible').getAttribute('data-alpha-step'), '0');
    } finally { await browser.close(); }
});

test('Without JavaScript all six stages are readable and navigation is hidden', { timeout: 20000 }, async () => {
    const browser = await chromium.launch(browserOptions);
    try {
        const page = await browser.newPage({ javaScriptEnabled: false });
        await page.route('https://**/*', route => route.abort());
        await page.setContent('<style>' + await readFile(styleUrl, 'utf8') + '</style>' + await readFile(fragmentUrl, 'utf8'), { waitUntil: 'domcontentloaded' });
        assert.equal(await page.locator('[data-alpha-step]:visible').count(), 6);
        assert.equal(await page.locator('[data-alpha-controls]:visible').count(), 0);
    } finally { await browser.close(); }
});

test('Reader content wrapper: responsive stages, reduced motion and no completion side effects', async () => {
    const browser = await chromium.launch(browserOptions);
    try {
        const page = await browser.newPage({ reducedMotion: 'reduce' });
        await page.route('https://**/*', route => route.abort());
        const readerCss = await readFile(new URL('../elearning/css/elearning-reader.css', import.meta.url), 'utf8');
        const css = readerCss + await readFile(styleUrl, 'utf8');
        await page.setContent('<style>' + css + '</style><main class="el-reader-wrap"><article class="el-lesson-content">'
            + await readFile(fragmentUrl, 'utf8') + '</article></main>', { waitUntil: 'domcontentloaded' });
        await page.evaluate(() => {
            window.apiCalls = [];
            window.ElearningApi = { postJson: (...args) => window.apiCalls.push(args) };
        });
        await page.addScriptTag({ content: await readFile(scriptUrl, 'utf8') });
        for (let stage = 0; stage < 6; stage++) {
            for (const width of [320, 390, 768, 1280]) {
                await page.setViewportSize({ width, height: 900 });
                assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth), true, `stage ${stage} at ${width}px`);
            }
            assert.equal(await page.locator('[data-alpha-step]:visible').evaluate(el => getComputedStyle(el).animationName), 'none');
            if (stage === 1) await page.locator('[data-alpha-match="true"]').click();
            if (stage === 2) {
                await page.locator('[data-alpha-letter="true"]').nth(0).click();
                await page.locator('[data-alpha-letter="true"]').nth(1).click();
            }
            if (stage < 5) await page.locator('[data-alpha-next]').click();
        }
        assert.deepEqual(await page.evaluate(() => window.apiCalls), []);
    } finally { await browser.close(); }
});
