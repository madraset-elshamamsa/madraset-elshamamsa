import assert from 'node:assert/strict';
import test from 'node:test';
import { chromium } from '@playwright/test';
import { startPreview } from './helpers/conversation-preview-server.mjs';
import { contrastFailures } from './helpers/conversation-contrast.mjs';

test('Real PHP reader view: local styles, both fonts, themes, matching and independent completion', async () => {
    const preview = await startPreview({ authenticated: true });
    const browser = await chromium.launch({ headless: true, ...(process.platform === 'win32' ? { channel: 'msedge' } : {}) });
    try {
        const page = await browser.newPage({ viewport: { width: 1280, height: 900 }, reducedMotion: 'reduce' });
        const errors = []; page.on('pageerror', error => errors.push(error.message));
        await page.goto(preview.url);
        await page.locator('[data-match-game]').waitFor({ state: 'visible' });
        assert.equal(await page.locator('#el-lesson-outline').count(), 0);
        assert.equal(await page.locator('[data-phrase]').count(), 9);
        assert.equal(await page.locator('script[src*="elearning-letters"]').count(), 0);
        assert.equal(await page.locator('audio').count(), 7);
        assert.equal(await page.locator('[data-audio-start]').count(), 7);
        assert.equal(await page.locator('audio').evaluateAll(clips => clips.every(clip => clip.paused && clip.preload === 'none')), true);
        for (const clip of await page.locator('audio').all()) {
            const duration = await clip.evaluate(async audio => {
                await audio.play();
                const duration = audio.duration;
                audio.pause(); audio.currentTime = 0;
                return duration;
            });
            assert.ok(duration > 1 && duration < 10, 'Supplied MP3 must decode and play');
        }
        const hello = page.locator('[data-phrase="hello"]');
        await hello.locator('[data-audio-start]').click();
        await page.waitForFunction(() => !document.querySelector('[data-phrase="hello"] audio').paused);
        await hello.getByRole('button', { name: 'نوقف الصوت', exact: true }).click();
        assert.equal(await hello.locator('audio').evaluate(audio => audio.paused && audio.currentTime === 0), true);
        for (const theme of ['light', 'dark']) {
            await page.evaluate(theme => { document.documentElement.dataset.mdbTheme = theme; document.documentElement.dataset.bsTheme = theme; }, theme);
            for (const font of ['avva', 'noto']) {
                await page.selectOption('#el-coptic-font-select', font);
                await page.evaluate(() => document.fonts.ready);
                const fontName = font === 'avva' ? 'FreeSerifAvvaShenouda' : 'Noto Sans Coptic';
                assert.equal(await page.evaluate(async name => {
                    const loaded = await document.fonts.load(`24px "${name}"`, 'Ϧⲉⲛ');
                    return loaded.length > 0 && loaded.every(face => face.status === 'loaded');
                }, fontName), true, `${fontName} must actually load`);
                for (const width of [390, 1280]) {
                    await page.setViewportSize({ width, height: 900 });
                    assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth), true);
                    assert.deepEqual(await contrastFailures(page), [], `${theme}, ${font}, ${width}`);
                }
            }
        }
        await page.locator('[data-side="meaning"][data-pair="hello"]').click();
        await page.locator('[data-side="coptic"][data-pair="hello"]').click();
        assert.equal(preview.marks.some(mark => mark.status === 'completed'), false);
        await page.locator('#el-mark-complete-btn').click();
        await page.waitForFunction(() => document.querySelector('#el-reader-status-label').textContent === 'Completed');
        assert.equal(preview.marks.filter(mark => mark.status === 'completed').length, 1);
        assert.deepEqual(errors, []);
    } finally { await browser.close(); await preview.close(); }
});
