import assert from 'node:assert/strict';
import test from 'node:test';
import { readFile, mkdir } from 'node:fs/promises';
import { chromium } from '@playwright/test';
import { startPreview } from './helpers/numbers-preview-server.mjs';
import { contrastFailures } from './helpers/numbers-contrast.mjs';

test('Continuous sheep motion and frequent ambience retain unobtrusive pause controls', async () => {
  const preview = await startPreview();
  const browser = await chromium.launch({ headless: true, ...(process.platform === 'win32' ? { channel: 'msedge' } : {}) });
  try {
    const page = await browser.newPage();
    await page.addInitScript(() => {
      Math.random = () => 0;
      window.bleatVoices = 0;
      const create = AudioContext.prototype.createOscillator;
      AudioContext.prototype.createOscillator = function () { window.bleatVoices++; return create.call(this); };
    });
    await page.clock.install();
    await page.goto(preview.url);
    await page.locator('[data-meadow-settings]').scrollIntoViewIfNeeded();
    assert.equal(await page.locator('[data-sound]').isVisible(), false);
    await page.locator('[data-meadow-settings] summary').click();
    await page.evaluate(() => new Promise(resolve => {
      const observer = new IntersectionObserver(entries => {
        if (entries[0].isIntersecting) { observer.disconnect(); resolve(); }
      });
      observer.observe(document.querySelector('.el-numbers__pasture'));
    }));
    await page.clock.runFor(100);
    assert.equal(await page.locator('[data-ambience]').getAttribute('aria-pressed'), 'true');
    assert.equal(await page.locator('[data-sheep] svg').first().evaluate(el => getComputedStyle(el).animationIterationCount), 'infinite');
    await page.locator('[data-sound]').click();
    await page.locator('[data-motion]').click();
    await page.locator('[data-sheep]').first().click();
    assert.equal(await page.locator('[data-sheep] svg').first().evaluate(el => getComputedStyle(el).animationName), 'none');
    await page.locator('[data-recount]').click();
    await page.locator('[data-ambience]').click();
    assert.equal(await page.locator('[data-ambience]').getAttribute('aria-pressed'), 'true');
    await page.clock.runFor(3100);
    assert.equal(await page.evaluate(() => window.bleatVoices), 2, 'one quiet bleat plus its vibrato');
    await page.locator('[data-ambience]').click();
    assert.equal(await page.locator('[data-ambience]').getAttribute('aria-pressed'), 'false');
    await page.evaluate(() => {
      // Hold narration active to verify ambience suppression independently of clip duration.
      Object.defineProperty(HTMLMediaElement.prototype, 'paused', { get: () => false });
      HTMLMediaElement.prototype.play = () => Promise.resolve();
    });
    await page.locator('[data-sound]').click();
    await page.locator('[data-ambience]').click();
    await page.locator('[data-sheep]').first().click();
    await page.clock.runFor(5100);
    assert.equal(await page.evaluate(() => window.bleatVoices), 2, 'no ambience during narration');
    await page.locator('#numbers-practice').scrollIntoViewIfNeeded();
    await page.waitForFunction(() => document.querySelector('.el-numbers').dataset.meadowVisible === 'false');
    await page.clock.runFor(5100);
    assert.equal(await page.evaluate(() => window.bleatVoices), 2, 'no ambience offscreen');
    await page.emulateMedia({ reducedMotion: 'reduce' });
    await page.waitForFunction(() => document.querySelector('[data-motion]').disabled);
    assert.equal(await page.locator('[data-motion]').isDisabled(), true);
    assert.equal(await page.locator('summary').filter({ hasText: 'صورة الأرقام' }).count(), 0);
  } finally { await browser.close(); await preview.close(); }
});

test('Counting sound defaults on without autoplay, mute stops playback, and celebration replays without recounting', async () => {
  const preview = await startPreview();
  const browser = await chromium.launch({ headless: true, ...(process.platform === 'win32' ? { channel: 'msedge' } : {}) });
  try {
    const page = await browser.newPage({ reducedMotion: 'reduce' });
    await page.addInitScript(() => {
      window.soundStarts = 0;
      const original = AudioContext.prototype.createOscillator;
      AudioContext.prototype.createOscillator = function () {
        window.soundStarts++;
        return original.call(this);
      };
    });
    await page.goto(preview.url);
    await page.locator('[data-meadow-settings] summary').click();
    assert.equal(await page.locator('[data-sound]').getAttribute('aria-pressed'), 'true');
    await page.locator('[data-sound]').click();
    await page.locator('[data-herd="1"]').click();
    await page.locator('[data-sheep]').click();
    assert.equal(await page.evaluate(() => window.soundStarts), 0);
    await page.locator('[data-sound]').click();
    await page.waitForFunction(() => document.querySelector('[data-sound]').getAttribute('aria-pressed') === 'true');
    await page.locator('[data-celebrate]').click();
    await page.waitForFunction(() => window.soundStarts === 3);
    assert.equal(await page.locator('[data-total]').textContent(), '1');
    assert.equal(await page.locator('[data-sheep] svg').evaluate(el => getComputedStyle(el).animationName), 'none');
    await page.locator('[data-sound]').click();
    await page.locator('[data-celebrate]').click();
    assert.equal(await page.evaluate(() => window.soundStarts), 3);
    await page.reload();
    assert.equal(await page.locator('[data-sound]').getAttribute('aria-pressed'), 'true');
    await page.close();
    const unsupported = await browser.newPage();
    await unsupported.addInitScript(() => { window.AudioContext = undefined; window.webkitAudioContext = undefined; });
    await unsupported.goto(preview.url);
    assert.equal(await unsupported.locator('[data-sound]').isDisabled(), false, 'recordings work without synthesized effects');
    await unsupported.locator('[data-sheep]').first().click();
    assert.equal(await unsupported.locator('[data-total]').textContent(), '1');
  } finally { await browser.close(); await preview.close(); }
});

test('Supplied recordings decode, follow the selected word, never overlap and fail gracefully', async () => {
  const preview = await startPreview();
  const browser = await chromium.launch({ headless: true, ...(process.platform === 'win32' ? { channel: 'msedge' } : {}) });
  try {
    const page = await browser.newPage();
    await page.addInitScript(() => {
      window.recordingPlays = [];
      window.recordingPlayers = new Set();
      const play = HTMLMediaElement.prototype.play;
      HTMLMediaElement.prototype.play = function () {
        window.recordingPlays.push(this.src);
        window.recordingPlayers.add(this);
        return play.call(this);
      };
    });
    await page.goto(preview.url);
    await page.locator('[data-meadow-settings] summary').click();
    const decoded = await page.evaluate(async () => {
      const context = new AudioContext();
      try {
        const urls = [...document.querySelectorAll('[data-recording]')].map(el => el.dataset.recording);
        return await Promise.all(urls.map(async url => {
          const response = await fetch(url);
          if (!response.ok) throw new Error(url);
          const buffer = await context.decodeAudioData(await response.arrayBuffer());
          return buffer.duration;
        }));
      } finally { await context.close(); }
    });
    assert.equal(decoded.length, 20);
    assert.ok(decoded.every(seconds => seconds > .1 && seconds < 15));
    assert.equal(await page.evaluate(() => window.recordingPlays.length), 0, 'no audio before interaction');
    await page.locator('[data-sheep]').first().click();
    const masculine = await page.locator('[data-number="1"] [data-form="masculine"]').getAttribute('data-recording');
    assert.equal(await page.evaluate(() => window.recordingPlays.at(-1)), new URL(masculine, preview.url).href);
    for (const button of await page.locator('[data-recording]').all()) {
      await button.click();
      const url = await button.getAttribute('data-recording');
      assert.equal(await page.evaluate(() => window.recordingPlays.at(-1)), new URL(url, preview.url).href);
      assert.equal(await page.evaluate(() => [...window.recordingPlayers].length), 1);
    }
    await page.locator('[data-sound]').click();
    assert.equal(await page.evaluate(() => [...window.recordingPlayers].every(player => player.paused)), true);
    await page.evaluate(() => { HTMLMediaElement.prototype.play = () => Promise.reject(new Error('Unavailable')); });
    await page.locator('[data-recording]').first().click();
    await page.waitForFunction(() => document.querySelector('[data-audio-status]').textContent.includes('تعذّر'));
    await page.locator('[data-sheep]').nth(1).click();
    assert.equal(await page.locator('[data-total]').textContent(), '2');
  } finally { await browser.close(); await preview.close(); }
});

test('Numbers is delivered as an inert lesson with all ten reviewed entries', async () => {
  let html = '';
  try { html = await readFile(new URL('../../content/elearning/activities/numbers.html', import.meta.url), 'utf8'); } catch {}
  assert.ok(html.includes('data-elearning-activity="numbers"'));
  assert.equal((html.match(/data-number="/g) || []).length, 10);
  assert.doesNotMatch(html, /<(?:script|style|iframe)\b|\son[a-z]+\s*=/i);
});

test('Sheep count once, can be revisited, support keyboard and preserve completed groups', async () => {
  const preview = await startPreview({ authenticated: true });
  const browser = await chromium.launch({ headless: true, ...(process.platform === 'win32' ? { channel: 'msedge' } : {}) });
  try {
    const page = await browser.newPage();
    const errors = [];
    page.on('pageerror', error => errors.push(error.message));
    await page.goto(preview.url);
    assert.equal(await page.locator('[data-sheep]').count(), 10, 'ten sheep are the default');
    await page.locator('[data-herd="1"]').click();
    await page.locator('[data-sheep]').first().press('Enter');
    await page.locator('[data-next]').press('Enter');
    assert.equal(await page.locator('[data-sheep]').first().evaluate(el => el === document.activeElement), true);
    for (let round = 1; round <= 10; round++) {
      await page.locator(`[data-herd="${round}"]`).click();
      const sheep = page.locator('[data-sheep]');
      assert.equal(await sheep.count(), round);
      for (let i = round - 1; i >= 0; i--) {
        await sheep.nth(i).focus();
        await sheep.nth(i).press('Enter');
      }
      assert.equal(await page.locator('[data-total]').textContent(), String(round));
      await sheep.last().dblclick();
      assert.equal(await page.locator('[data-total]').textContent(), String(round));
      assert.equal(await page.locator('[data-current-number]').textContent(), '١');
      await page.locator('[data-recount]').click();
      assert.equal(await page.locator('[data-total]').textContent(), '0');
    }
    assert.deepEqual(await page.evaluate(() => JSON.parse(localStorage.getItem('el-numbers-completed-v1'))), ['1-3', '4-6', '7-10']);
    await page.reload();
    assert.equal(await page.locator('[data-group][data-completed="true"]').count(), 3);
    assert.equal(preview.marks.some(mark => mark.status === 'completed'), false);
    await page.locator('#el-mark-complete-btn').click();
    await page.waitForFunction(() => document.querySelector('#el-reader-status-label').textContent === 'Completed');
    assert.equal(preview.marks.filter(mark => mark.status === 'completed').length, 1);
    assert.deepEqual(errors, []);
  } finally { await browser.close(); await preview.close(); }
});

test('Matching supports either selection order, dragging, helpful retries and replay; MCQ stays retryable', async () => {
  const preview = await startPreview();
  const browser = await chromium.launch({ headless: true, ...(process.platform === 'win32' ? { channel: 'msedge' } : {}) });
  try {
    const page = await browser.newPage();
    await page.goto(preview.url);
    await page.locator('[data-match-round="0"] [data-side="quantity"][data-pair="1"]').click();
    await page.locator('[data-match-round="0"] [data-side="coptic"][data-pair="2"]').click();
    assert.match(await page.locator('[data-match-status]').textContent(), /جرّب/);
    for (let r = 0; r < 3; r++) {
      await page.locator(`[data-match-nav="${r}"]`).click();
      const pairs = page.locator(`[data-match-round="${r}"] [data-side="coptic"]`);
      for (const pair of await pairs.all()) {
        const n = await pair.getAttribute('data-pair');
        const target = page.locator(`[data-match-round="${r}"] [data-side="quantity"][data-pair="${n}"]`);
        if (r === 1) await pair.dragTo(target);
        else { await pair.press('Enter'); await target.press('Space'); }
      }
      assert.equal(await page.locator(`[data-match-round="${r}"] [data-matched="true"]`).count(), (await pairs.count()) * 2);
    }
    await page.locator('[data-match-reset]').click();
    assert.equal(await page.locator('[data-match-round="2"] [data-matched="true"]').count(), 0);
    for (const question of await page.locator('[data-question]').all()) {
      await question.locator('[data-choice][data-answer="false"]').first().click();
      assert.match(await question.locator('[role="status"]').textContent(), /جرّب/);
      await question.locator('[data-answer="true"]').click();
      assert.match(await question.locator('[role="status"]').textContent(), /صح/);
    }
  } finally { await browser.close(); await preview.close(); }
});

test('Saved group IDs merge across tabs and reject malformed or unknown stored values', async () => {
  const preview = await startPreview();
  const browser = await chromium.launch({ headless: true, ...(process.platform === 'win32' ? { channel: 'msedge' } : {}) });
  try {
    const context = await browser.newContext();
    const first = await context.newPage(), second = await context.newPage();
    await first.goto(preview.url);
    await first.evaluate(() => localStorage.setItem('el-numbers-completed-v1', '["1-3","unknown",7]'));
    await second.goto(preview.url);
    assert.equal(await second.locator('[data-group][data-completed="true"]').count(), 1);
    await first.evaluate(() => localStorage.setItem('el-numbers-completed-v1', '["4-6"]'));
    await second.waitForFunction(() => document.querySelectorAll('[data-group][data-completed="true"]').length === 2);
    await first.evaluate(() => localStorage.setItem('el-numbers-completed-v1', '{broken'));
    await first.reload();
    assert.equal(await first.locator('[data-group][data-completed="true"]').count(), 0);
    await first.locator('[data-sheep]').first().press('Space');
    assert.equal(await first.locator('[data-total]').textContent(), '1');
  } finally { await browser.close(); await preview.close(); }
});

test('Real reader is usable across themes, both fonts, mobile, reduced motion, no JS and unavailable storage', async () => {
  const preview = await startPreview();
  const browser = await chromium.launch({ headless: true, ...(process.platform === 'win32' ? { channel: 'msedge' } : {}) });
  try {
    const page = await browser.newPage({ reducedMotion: 'reduce' });
    await page.addInitScript(() => { Object.defineProperty(window, 'localStorage', { get() { throw new Error('unavailable'); } }); });
    await page.goto(preview.url);
    await page.locator('[data-herd="10"]').click();
    await page.locator('[data-sheep]').first().click();
    assert.equal(await page.locator('[data-total]').textContent(), '1');
    assert.equal(await page.locator('[data-sheep] svg').first().evaluate(el => getComputedStyle(el).animationName), 'none');
    await mkdir(new URL('../../.worktrees/numbers-review/', import.meta.url), { recursive: true });
    for (const theme of ['light', 'dark']) {
      await page.evaluate(theme => { document.documentElement.dataset.mdbTheme = theme; document.documentElement.dataset.bsTheme = theme; }, theme);
      for (const font of ['avva', 'noto']) {
        await page.selectOption('#el-coptic-font-select', font);
        await page.evaluate(() => document.fonts.ready);
        const family = font === 'avva' ? 'FreeSerifAvvaShenouda' : 'Noto Sans Coptic';
        assert.equal(await page.evaluate(async family => {
          const fonts = await document.fonts.load(`28px "${family}"`, 'ⲁ̅ ⲥ̀ⲛⲁⲩ');
          return fonts.length > 0 && fonts.every(font => font.status === 'loaded');
        }, family), true, `${family} actually loads`);
        for (const width of [360, 768, 1280]) {
          await page.setViewportSize({ width, height: 960 });
          assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth), true, `${theme}/${font}/${width}`);
          assert.deepEqual((await contrastFailures(page)).map(({text,ratio}) => ({text,ratio})), [], `${theme}/${font}/${width} contrast`);
          const boxes = await page.locator('[data-sheep]').evaluateAll(items => items.map(item => { const b = item.getBoundingClientRect(); return [b.width, b.height]; }));
          assert.ok(boxes.every(([w,h]) => w >= 44 && h >= 44));
          if (width < 992) {
            assert.equal(await page.locator('[data-pocket-word]').isVisible(), true);
            assert.ok((await page.locator('[data-pocket-word]').textContent()).includes('ⲟⲩⲁⲓ'));
          }
          if (font === 'avva' && width !== 768) await page.screenshot({ path: new URL(`../../.worktrees/numbers-review/${theme}-${width}.png`, import.meta.url).pathname.replace(/^\/(\w:)/, '$1'), fullPage: true });
          if (font === 'avva' && width !== 768) await page.locator('[data-counting]').screenshot({ path: new URL(`../../.worktrees/numbers-review/counting-${theme}-${width}.png`, import.meta.url).pathname.replace(/^\/(\w:)/, '$1') });
          if (width === 1280) await page.locator('[data-number="2"]').screenshot({ path: new URL(`../../.worktrees/numbers-review/coptic-${theme}-${font}.png`, import.meta.url).pathname.replace(/^\/(\w:)/, '$1') });
        }
      }
    }
    const nojs = await browser.newPage({ javaScriptEnabled: false });
    await nojs.goto(preview.url);
    assert.equal(await nojs.locator('[data-number]:visible').count(), 10);
    assert.equal(await nojs.locator('[data-counting]:visible').count(), 0);
    assert.ok((await nojs.locator('[data-number="8"]').innerText()).includes('318'));
  } finally { await browser.close(); await preview.close(); }
});
