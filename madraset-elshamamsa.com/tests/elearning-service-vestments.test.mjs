import assert from 'node:assert/strict';
import test from 'node:test';
import { readFile, mkdir } from 'node:fs/promises';
import path from 'node:path';
import { chromium } from '@playwright/test';
import { startPreview, contentRoot } from './helpers/service-vestments-preview-server.mjs';
const launch = () => chromium.launch({ headless: true, ...(process.platform === 'win32' ? { channel: 'msedge' } : {}) });
const key = 'el-service-vestments-completed-v1';
const contrastFailures = page => page.evaluate(() => {
  const rgb = value => (value.match(/[\d.]+/g) || []).map(Number);
  const luminance = color => color.slice(0, 3).map(value => { value /= 255; return value <= .04045 ? value / 12.92 : ((value + .055) / 1.055) ** 2.4; }).reduce((sum, value, i) => sum + value * [.2126, .7152, .0722][i], 0);
  const failures = [];
  for (const element of document.querySelectorAll('.el-vestments *')) {
    if (!element.getClientRects().length || ![...element.childNodes].some(node => node.nodeType === 3 && node.textContent.trim())) continue;
    let background = [255, 255, 255]; const ancestors = [];
    for (let parent = element; parent; parent = parent.parentElement) ancestors.push(parent);
    for (const parent of ancestors.reverse()) { const color = rgb(getComputedStyle(parent).backgroundColor), alpha = color[3] ?? 1; background = background.map((value, i) => color[i] * alpha + value * (1 - alpha)); }
    const style = getComputedStyle(element), color = rgb(style.color), alpha = color[3] ?? 1;
    const foreground = luminance(color.map((value, i) => value * alpha + background[i] * (1 - alpha))), back = luminance(background);
    const ratio = (Math.max(foreground, back) + .05) / (Math.min(foreground, back) + .05);
    const large = parseFloat(style.fontSize) >= 24 || (parseFloat(style.fontSize) >= 18.667 && parseInt(style.fontWeight) >= 700);
    if (ratio < (large ? 3 : 4.5)) failures.push({ text: element.textContent.trim().slice(0, 40), ratio });
  }
  return failures;
});
const audioStub = () => {
  window.audioLog = []; window.audioFailure = false;
  HTMLMediaElement.prototype.play = function () { window.audioLog.push(['play', this.src]); return window.audioFailure ? Promise.reject(new Error('fixture failure')) : Promise.resolve(); };
  HTMLMediaElement.prototype.pause = function () { window.audioLog.push(['stop']); };
  HTMLMediaElement.prototype.load = function () {};
};
test('Empty deacon entry, seven markers, clear sequential navigation and shared user-action narration', async () => {
  const preview = await startPreview({ authenticated: true }); const browser = await launch();
  try {
    const page = await browser.newPage(); await page.addInitScript(audioStub); await page.goto(preview.url);
    assert.equal(await page.locator('#el-lesson-outline').count(), 0);
    assert.equal(await page.locator('[data-figure-choice="deacon"]').getAttribute('aria-pressed'), 'true');
    assert.equal(await page.locator('[data-garment-card]:visible').count(), 0);
    assert.equal(await page.locator('[data-open-card][aria-pressed="true"]').count(), 0);
    assert.equal(await page.evaluate(() => window.audioLog.length), 0);
    for (const figure of ['deacon', 'priest', 'bishop']) {
      await page.locator(`[data-figure-choice="${figure}"]`).click();
      assert.equal(await page.locator('[data-garment-card]:visible').count(), 0);
      const markers = page.locator(`[data-figure="${figure}"] [data-marker]`);
      for (let i = 0; i < await markers.count(); i++) {
        const marker = markers.nth(i), id = await marker.getAttribute('data-marker');
        await marker.focus(); await page.keyboard.press('Enter');
        assert.equal(await marker.evaluate(el => el === document.activeElement), true);
        assert.equal(await page.locator(`[data-garment-card="${id}"]`).isVisible(), true);
        assert.equal(await marker.getAttribute('aria-pressed'), 'true');
        assert.equal(await page.locator('[data-garment-card]:visible').count(), 1);
        await page.locator(`[data-figure="${figure}"] .el-vestments__labels [data-open-card="${id}"]`).click();
        await page.locator(`[data-garment-card="${id}"] [data-replay]`).click();
      }
    }
    assert.equal(await page.locator('audio').count(), 1);
    assert.equal(await page.locator('[data-sound], [data-stop], .el-vestments__settings').count(), 0);
    await page.evaluate(() => { window.audioFailure = true; }); await page.locator('[data-marker="bishop-crown"]').click();
    await page.waitForFunction(() => document.querySelector('[data-garment-card="bishop-crown"] [data-audio-status]').textContent.includes('لم نستطع'));
    assert.equal(await page.locator('[data-garment-card="bishop-crown"] [data-card-teaching]').isVisible(), true);
    await page.evaluate(() => { window.audioFailure = false; }); await page.locator('[data-garment-card="bishop-crown"] [data-replay]').click();
    await page.evaluate(() => window.dispatchEvent(new PageTransitionEvent('pagehide')));
    assert.equal(await page.evaluate(() => window.audioLog.at(-1)[0]), 'stop');
    await page.evaluate(() => { Object.defineProperty(document, 'hidden', { configurable: true, value: true }); document.dispatchEvent(new Event('visibilitychange')); });
    assert.equal(await page.evaluate(() => window.audioLog.at(-1)[0]), 'stop');
    await page.locator('[data-figure-choice="deacon"]').click();
    await page.locator('[data-next-figure="priest"]').click();
    assert.equal(await page.locator('[data-figure-choice="priest"]').evaluate(el => el === document.activeElement), true);
    await page.locator('[data-next-figure="bishop"]').click();
    await page.locator('[data-figure="bishop"] [data-stage-link="understand"]').click();
    assert.equal(await page.locator('#vestments-understand').isVisible(), true);
    assert.equal(await page.locator('[data-garment-card]:visible').count(), 0, 'Understand does not repeat explorer cards');
    await page.locator('#vestments-understand [data-stage-link="practice"]').click();
    await page.locator('#vestments-practice [data-stage-link="review"]').click();
    assert.equal(await page.locator('#vestments-review').isVisible(), true);
    assert.equal(preview.marks.some(mark => mark.status === 'completed'), false);
  } finally { await browser.close(); await preview.close(); }
});

test('Both MCQ activities give immediate feedback and unlimited retries without official completion', async () => {
  const preview = await startPreview({ authenticated: true }); const browser = await launch();
  try {
    for (const unavailable of [false, true]) {
      const page = await browser.newPage(); await page.addInitScript(audioStub);
      await page.addInitScript(({ key, unavailable }) => {
        if (unavailable) { Storage.prototype.getItem = () => { throw new Error('blocked'); }; Storage.prototype.setItem = () => { throw new Error('blocked'); }; }
        else if (!sessionStorage.getItem('vestments-test-initialized')) { localStorage.setItem(key, '{invalid'); sessionStorage.setItem('vestments-test-initialized', 'true'); }
      }, { key, unavailable });
      await page.goto(preview.url); await page.locator('.el-vestments__route [data-stage-link="practice"]').click();
      assert.equal(await page.locator('.el-vestments select, [data-check-matching], [data-check-questions], [data-progress], .el-vestments details').count(), 0);
      for (const field of await page.locator('#vestments-practice fieldset').all()) {
        const answer = await field.getAttribute('data-answer');
        const wrong = field.locator(`[data-answer-choice]:not([data-answer-choice="${answer}"])`).first();
        await wrong.click(); assert.equal(await field.getAttribute('data-correct'), 'false');
        assert.match(await field.locator('[data-answer-feedback]').textContent(), /جرّب/);
        assert.equal(await field.locator('[data-explanation]').isVisible(), false);
        const correct = field.locator(`[data-answer-choice="${answer}"]`);
        await correct.focus(); await page.keyboard.press('Enter');
        assert.equal(await field.getAttribute('data-correct'), 'true');
        assert.match(await field.locator('[data-answer-feedback]').textContent(), /بالظبط/);
        assert.equal(await correct.evaluate(el => el === document.activeElement), true);
      }
      if (!unavailable) {
        assert.deepEqual(await page.evaluate(key => JSON.parse(localStorage.getItem(key)), key), ['matching', 'questions']);
        await page.reload(); assert.deepEqual(await page.evaluate(key => JSON.parse(localStorage.getItem(key)), key), ['matching', 'questions']);
        await page.evaluate(key => { window.dispatchEvent(new StorageEvent('storage', { key, newValue: '["questions","unknown"]' })); }, key);
      }
      assert.equal(preview.marks.some(mark => mark.status === 'completed'), false); await page.close();
    }
  } finally { await browser.close(); await preview.close(); }
});

test('Actual reader fits all widths/themes; mobile cards overlay the image and remain scrollable and dismissible', async () => {
  const preview = await startPreview(); const browser = await launch();
  try {
    await mkdir('test-results/service-vestments', { recursive: true });
    for (const width of [360, 544, 768, 1280]) for (const theme of ['light', 'dark']) {
      const page = await browser.newPage({ viewport: { width, height: 900 }, reducedMotion: 'reduce', hasTouch: width < 768 });
      await page.addInitScript(audioStub); await page.goto(preview.url);
      await page.evaluate(theme => { document.documentElement.setAttribute('data-mdb-theme', theme); document.documentElement.setAttribute('data-bs-theme', theme); }, theme);
      await page.waitForTimeout(500); // Allow the existing reader theme transition to settle.
      for (const stage of ['explore','understand','practice','review']) {
        await page.locator(`.el-vestments__route [data-stage-link="${stage}"]`).click();
        assert.equal(await page.evaluate(() => document.documentElement.scrollWidth > innerWidth + 1), false, `${width} ${theme} ${stage}: no overflow`);
        assert.deepEqual(await contrastFailures(page), [], `${width} ${theme} ${stage}: readable text contrast`);
      }
      await page.locator('.el-vestments__route [data-stage-link="explore"]').click();
      for (const figure of ['deacon','priest','bishop']) {
        await page.locator(`[data-figure-choice="${figure}"]`).click();
        for (const marker of await page.locator(`[data-figure="${figure}"] [data-marker]`).all()) {
          const box = await marker.boundingBox(); assert.ok(box.width >= 44 && box.height >= 44);
          if (width < 768) await marker.tap(); else await marker.click();
          const panel = page.locator('[data-card-panel]');
          if (width < 768) {
            const image = await page.locator(`[data-figure="${figure}"] .el-vestments__illustration > img`).boundingBox(), overlay = await panel.boundingBox();
            assert.ok(overlay.y > image.y && overlay.y + overlay.height <= image.y + image.height + 1);
            assert.equal(await panel.evaluate(el => getComputedStyle(el).overflowY), 'auto');
            assert.equal(await marker.evaluate(el => { const r = el.getBoundingClientRect(); return el.contains(document.elementFromPoint(r.x + r.width / 2, r.y + r.height / 2)); }), true, 'Open overlay never obscures the focused marker');
            if (await panel.evaluate(el => el.scrollHeight > el.clientHeight)) {
              await panel.evaluate(el => { el.scrollTop = el.scrollHeight; });
              assert.ok(await panel.evaluate(el => el.scrollTop > 0), 'Long card content remains scrollable');
            }
          }
          if (width < 768) { await marker.focus(); await page.keyboard.press('Escape'); }
          else await page.locator('[data-close-card]').click();
          assert.equal(await marker.evaluate(el => el === document.activeElement), true);
          assert.equal(await page.locator('[data-garment-card]:visible').count(), 0);
          await page.keyboard.press('Tab'); await page.keyboard.press('Shift+Tab');
          assert.notEqual(await marker.evaluate(el => getComputedStyle(el).outlineStyle), 'none');
        }
      }
      await page.locator('[data-marker="bishop-breastpiece"]').click();
      assert.deepEqual(await contrastFailures(page), [], 'Selected card remains readable');
      await page.screenshot({ path: `test-results/service-vestments/reader-${width}-${theme}.png`, fullPage: true });
      await page.setViewportSize({ width: width < 768 ? 1280 : 360, height: 900 });
      assert.equal(await page.locator('[data-card-panel]').isVisible(), true, 'Panel survives responsive relocation');
      await page.close();
    }
    const page = await browser.newPage({ javaScriptEnabled: false, viewport: { width: 360, height: 900 } });
    await page.goto(preview.url); assert.equal(await page.locator('[data-garment-card]:visible').count(), 6);
    assert.equal(await page.locator('[data-stage]:visible').count(), 4);
    assert.equal(await page.locator('[data-source-image]').count(), 0);
    await page.waitForFunction(() => Array.from(document.querySelectorAll('.el-vestments img')).every(img => img.complete && img.naturalWidth > 0));
    assert.equal(await page.evaluate(() => document.documentElement.scrollWidth > innerWidth + 1), false);
    await page.close();
  } finally { await browser.close(); await preview.close(); }
});

test('Preview mirror matches the content fragment and manifest uses the existing two-asset delivery', async () => {
  const site = new URL('../', import.meta.url);
  const manifest = JSON.parse(await readFile(new URL('site-cdn-assets.json', site)));
  assert.equal(manifest.assets.filter(asset => asset.source.includes('service-vestments')).length, 2);
  const mirror = await readFile(new URL('../content/elearning/activities/service-vestments.html', site));
  const canonical = await readFile(path.join(contentRoot, 'content/elearning/activities/service-vestments.html'));
  assert.ok(mirror.equals(canonical));
});
