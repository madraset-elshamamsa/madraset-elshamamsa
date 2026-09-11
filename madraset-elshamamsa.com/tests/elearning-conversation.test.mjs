import assert from 'node:assert/strict';
import test from 'node:test';
import { readFile } from 'node:fs/promises';
import { chromium } from '@playwright/test';
import { contrastFailures } from './helpers/conversation-contrast.mjs';

const root = new URL('../', import.meta.url);
export async function fixture(options = {}, prepare = () => {}) {
    let fragment = await readFile(new URL('../../content/elearning/activities/conversation.html', import.meta.url), 'utf8');
    const { audioFixture = false, ...browserOptions } = options;
    if (audioFixture) fragment = fragment.replace(/<audio\b[\s\S]*?<\/audio>/g, '').replace(/(<article\b[^>]*data-phrase="hello"[^>]*>)/, '$1<audio controls preload="none" src="http://conversation.test/recording.wav"></audio>');
    const css = await Promise.all(['css/mdb.rtl.min.css', 'css/cairo-font.css', 'css/landkit.styles.reduced.css', 'css/shamamsa-mef-common.css', 'css/shamamsa-dark-theme.css', 'elearning/css/elearning.css', 'elearning/css/elearning-reader.css', 'elearning/css/elearning-conversation.css'].map(path => readFile(new URL(path, root), 'utf8')));
    const js = await readFile(new URL('elearning/js/elearning-conversation.js', root), 'utf8');
    const browser = await chromium.launch({ headless: true, ...(process.platform === 'win32' ? { channel: 'msedge' } : {}) });
    const page = await browser.newPage({ viewport: { width: 390, height: 844 }, reducedMotion: 'reduce', ...browserOptions });
    await prepare(page);
    await page.route('**/*', route => route.request().url() === 'http://conversation.test/'
        ? route.fulfill({ contentType: 'text/html', body: `<html lang="ar" dir="rtl"><meta charset="utf-8"><style>${css.join('\n')}</style><main id="el-reader-wrap" data-el-coptic-font="avva"><article class="el-lesson-content">${fragment}</article></main><script>${js}</script></html>` })
        : route.abort());
    await page.goto('http://conversation.test/');
    return { browser, page };
}

test('All nine book phrases and contextual passages remain readable without JavaScript', async () => {
    const { browser, page } = await fixture({ javaScriptEnabled: false });
    try {
        assert.equal(await page.locator('[data-phrase]').count(), 9);
        assert.equal(await page.locator('[data-cartoon] svg[role="img"][aria-label]').count(), 9);
        assert.equal(await page.locator('[data-cartoon-replay]:visible').count(), 0);
        assert.doesNotMatch(await page.textContent('body'), /في الكتاب|الكتاب بيقول|نطق الكتاب|من كتابنا/);
        for (const phrase of await page.locator('[data-phrase]').all()) assert.equal(await phrase.isVisible(), true);
        assert.match(await page.textContent('body'), /خلاصي و مجدي هما بإلهي/);
        assert.match(await page.textContent('body'), /أرباع الناقوس/);
        assert.equal(await page.locator('[data-audio-start]').count(), 0);
        assert.equal(await page.locator('[data-match-game]').isVisible(), false);
        assert.equal(await page.locator('audio[controls][preload="none"]').count(), 7);
    } finally { await browser.close(); }
});

test('Cartoons animate briefly in view, replay by keyboard, and respect reduced motion', async () => {
    const { browser, page } = await fixture({ reducedMotion: 'no-preference' });
    try {
        const visual = page.locator('[data-phrase="hello"] [data-cartoon]');
        await visual.scrollIntoViewIfNeeded();
        await page.waitForFunction(() => document.querySelector('[data-phrase="hello"] [data-cartoon]').classList.contains('is-playing'));
        assert.equal(await visual.locator('.cv-wave').first().evaluate(el => getComputedStyle(el).animationIterationCount), '2');
        await page.waitForTimeout(3400);
        assert.equal(await visual.evaluate(el => el.getAnimations({ subtree: true }).filter(a => a.playState === 'running').length), 0);
        await visual.locator('button').focus();
        await page.keyboard.press('Enter');
        assert.ok(await visual.evaluate(el => el.getAnimations({ subtree: true }).some(a => a.playState === 'running')));
        await page.emulateMedia({ reducedMotion: 'reduce' });
        await page.waitForFunction(() => document.querySelector('[data-cartoon-replay]').hidden);
        assert.equal(await visual.locator('.cv-wave').first().evaluate(el => getComputedStyle(el).animationName), 'none');
        assert.equal(await page.locator('[data-cartoon] svg').count(), 9);
    } finally { await browser.close(); }
});

test('Matching supports keyboard selection, mistakes, all rounds, reverse selection and replay', async () => {
    const { browser, page } = await fixture();
    try {
        await page.locator('[data-side="meaning"][data-pair="hello"]').focus();
        await page.keyboard.press('Enter');
        await page.locator('[data-side="coptic"][data-pair="thanks"]').click();
        assert.match(await page.textContent('[data-match-status]'), /جرّب/);
        for (const ids of [['hello', 'goodbye', 'thanks'], ['morning', 'night', 'excuse-boy', 'excuse-girl'], ['saint-boy', 'saint-girl']]) {
            for (const id of ids) {
                await page.locator(`[data-side="coptic"][data-pair="${id}"]`).click();
                await page.locator(`[data-side="meaning"][data-pair="${id}"]`).click();
            }
            assert.match(await page.textContent('[data-match-status]'), /وصلت/);
            if (ids[0] !== 'saint-boy') await page.locator('[data-round-next]').click();
        }
        await page.locator('[data-match-reset]').click();
        assert.equal(await page.locator('[data-matched="true"]').count(), 0);
        assert.match(await page.textContent('[data-round-label]'), /١/);
    } finally { await browser.close(); }
});

test('Scenes allow retries and reveal explanations, without completion API calls', async () => {
    const { browser, page } = await fixture();
    try {
        assert.equal(await page.locator('[data-scene] [role="status"]').first().evaluate(el => getComputedStyle(el).display !== 'none'), true);
        const requests = [];
        page.on('request', request => requests.push(request.url()));
        for (const scene of await page.locator('[data-scene]').all()) {
            const answer = await scene.getAttribute('data-answer');
            await scene.locator(`button[data-answer-id]:not([data-answer-id="${answer}"])`).first().click();
            assert.match(await scene.locator('[role="status"]').textContent(), /جرّب/);
            await scene.locator(`button[data-answer-id="${answer}"]`).click();
            assert.match(await scene.locator('[role="status"]').textContent(), /بالظبط/);
        }
        assert.equal(requests.some(url => /complete|progress|points/.test(url)), false);
        assert.equal(await page.locator('audio').count(), 7);
    } finally { await browser.close(); }
});

test('Desktop dragging, mobile layout, theme states and reduced motion', async () => {
    const { browser, page } = await fixture({ viewport: { width: 1280, height: 900 } });
    try {
        await page.locator('[data-side="meaning"][data-pair="hello"]').dragTo(page.locator('[data-side="coptic"][data-pair="hello"]'));
        assert.equal(await page.locator('[data-pair="hello"][data-matched="true"]').count(), 2);
        for (const theme of ['light', 'dark']) {
            await page.evaluate(value => document.documentElement.dataset.mdbTheme = value, theme);
            for (const width of [360, 390, 1280]) {
                await page.setViewportSize({ width, height: 900 });
                assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth), true);
            }
        }
        assert.equal(await page.locator('.el-conversation').evaluate(el => getComputedStyle(el).animationName), 'none');
    } finally { await browser.close(); }
});

test('Rendered text contrast passes across themes, sizes, selected, matched, hover and feedback states', async () => {
    const { browser, page } = await fixture();
    try {
        await page.locator('[data-side="meaning"][data-pair="hello"]').click();
        await page.locator('[data-side="coptic"][data-pair="hello"]').click();
        await page.locator('[data-side="meaning"][data-pair="thanks"]').click();
        await page.locator('[data-scene]').first().locator('[data-answer-id="thanks"]').click();
        await page.evaluate(() => document.querySelectorAll('details').forEach(el => el.open = true));
        for (const theme of ['light', 'dark']) {
            await page.evaluate(value => document.documentElement.dataset.mdbTheme = value, theme);
            for (const width of [390, 1280]) {
                await page.setViewportSize({ width, height: 900 });
                await page.locator('[data-match-reset]').hover();
                assert.deepEqual(await contrastFailures(page), [], `${theme}, ${width}`);
            }
        }
    } finally { await browser.close(); }
});

test('Optional audio counts down, cancels, retries blocked playback and handles unavailable recordings', async () => {
    const { browser, page } = await fixture({ audioFixture: true }, async page => {
        await page.clock.install();
        await page.addInitScript(() => {
            window.audioAttempts = 0;
            HTMLMediaElement.prototype.play = function () { window.audioAttempts++; return Promise.reject(new DOMException('Gesture required', 'NotAllowedError')); };
            HTMLMediaElement.prototype.pause = function () {};
        });
    });
    try {
        assert.equal(await page.evaluate(() => window.audioAttempts), 0);
        await page.locator('[data-audio-start]').click();
        await page.clock.fastForward(1000);
        assert.match(await page.textContent('[data-audio-tools] [role="status"]'), /٢/);
        await page.getByRole('button', { name: 'نوقف الصوت', exact: true }).click();
        await page.clock.fastForward(4000);
        assert.equal(await page.evaluate(() => window.audioAttempts), 0);
        await page.locator('[data-audio-start]').click();
        await page.clock.runFor(3100);
        assert.equal(await page.evaluate(() => window.audioAttempts), 1);
        assert.match(await page.textContent('[data-audio-tools] [role="status"]'), /اضغط تشغيل/);
        await page.locator('audio').dispatchEvent('error');
        assert.match(await page.textContent('[data-audio-tools] [role="status"]'), /الصوت مش متاح/);
    } finally { await browser.close(); }
});
