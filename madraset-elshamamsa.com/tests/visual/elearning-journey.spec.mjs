import { expect, test } from "@playwright/test";
import { readFileSync } from "node:fs";
import { dirname, resolve } from "node:path";
import { fileURLToPath } from "node:url";

const root = resolve(dirname(fileURLToPath(import.meta.url)), "../..");
const journeyCss = resolve(root, "elearning/css/elearning-journey.css");
const journeyJs = resolve(root, "elearning/js/elearning-journey.js");
const asset = (name) => `data:image/webp;base64,${readFileSync(resolve(root, `elearning/assets/journeys/coptic-primary-1-2/${name}`)).toString("base64")}`;

const images = {
  day: asset("world-day-v2.webp"),
  night: asset("world-night-v2.webp"),
  purpose: asset("landmark-why-coptic.webp"),
  numbers: asset("landmark-numbers.webp"),
  letters: asset("landmark-letters.webp"),
  conversation: asset("landmark-conversation.webp"),
  generic: asset("landmark-generic.webp"),
};

const scenarios = [
  { name: "desktop-day", width: 1366, height: 900, theme: "light" },
  { name: "desktop-night", width: 1366, height: 900, theme: "dark" },
  { name: "mobile-day", width: 390, height: 844, theme: "light" },
  { name: "mobile-night", width: 390, height: 844, theme: "dark" },
];

for (const viewport of [
  { width: 1280, height: 720, theme: "light" },
  { width: 1366, height: 768, theme: "light" },
  { width: 1440, height: 732, theme: "dark" },
  { width: 2560, height: 1080, theme: "dark" },
]) {
  test(`three-lesson journey keeps illustrated landmarks at ${viewport.width}x${viewport.height}`, async ({ page }) => {
    await page.setViewportSize(viewport);
    await page.emulateMedia({ reducedMotion: "reduce", colorScheme: viewport.theme });
    await page.setContent(markup(viewport.theme));
    await page.evaluate(({ numbers }) => {
      const map = document.querySelector("#el-journey-map");
      map.insertAdjacentHTML("beforeend", `<a class="el-journey-stop" href="/lesson/numbers" data-lesson-id="103" style="--journey-x:85.29;--journey-y:26.89" aria-label="المحطة 3: الأرقام"><img class="el-journey-stop__art" src="${numbers}" alt=""><span class="el-journey-stop__copy"><span class="el-journey-stop__number">3</span><span class="el-journey-stop__title">الأرقام</span><span class="el-journey-stop__status" data-journey-status>متاح</span></span></a>`);
      window.ElearningJourney = { courseId: 42, worldGeometry: { width: 1672, height: 941 } };
    }, images);
    await page.addStyleTag({ path: journeyCss });
    await page.addScriptTag({ path: journeyJs });
    await page.evaluate(() => new Promise((resolve) => requestAnimationFrame(() => requestAnimationFrame(resolve))));

    const root = page.locator("#el-journey");
    await expect(root).not.toHaveClass(/is-vertical/);
    await expect(page.locator("#el-journey-route-path")).toHaveAttribute("d", /^M /);

    const landmarkSizes = await page.locator(".el-journey-stop__art").evaluateAll((nodes) =>
      nodes.map((node) => node.getBoundingClientRect().height)
    );
    const expectedSize = Math.min(136, Math.max(80, viewport.height * 0.1));
    for (const size of landmarkSizes) expect(Math.abs(size - expectedSize)).toBeLessThan(1);

    if (viewport.width === 1280 || viewport.width === 1440) {
      await page.getByRole("button", { name: "ابدأ الرحلة" }).click();
      await page.screenshot({
        fullPage: true,
        animations: "disabled",
        path: test.info().outputPath(`short-wide-${viewport.theme}.png`),
      });
    }
  });
}

test("short-wide landmarks retain next-stop motion and hover lift", async ({ page }) => {
  await page.setViewportSize({ width: 1366, height: 768 });
  await page.emulateMedia({ reducedMotion: "no-preference" });
  await page.setContent(markup("light"));
  await page.evaluate(({ numbers }) => {
    const map = document.querySelector("#el-journey-map");
    map.insertAdjacentHTML("beforeend", `<a class="el-journey-stop" href="/lesson/numbers" data-lesson-id="103" style="--journey-x:85.29;--journey-y:26.89" aria-label="المحطة 3: الأرقام"><img class="el-journey-stop__art" src="${numbers}" alt=""><span class="el-journey-stop__copy"><span class="el-journey-stop__number">3</span><span class="el-journey-stop__title">الأرقام</span><span class="el-journey-stop__status" data-journey-status>متاح</span></span></a>`);
    window.ElearningJourney = { courseId: 42, worldGeometry: { width: 1672, height: 941 } };
    window.ElearningApi = { loadSession: () => Promise.resolve({ authenticated: false }) };
  }, images);
  await page.addStyleTag({ path: journeyCss });
  await page.addScriptTag({ path: journeyJs });
  await expect(page.locator("#el-journey")).not.toHaveClass(/is-vertical/);

  const nextStop = page.locator(".el-journey-stop.is-next");
  await expect(nextStop).toHaveCount(1);
  await expect(nextStop).toHaveCSS("animation-name", "el-journey-breathe-desktop");
  await page.getByRole("button", { name: "ابدأ الرحلة" }).click();

  const availableStop = page.locator(".el-journey-stop").nth(1);
  const beforeHover = await availableStop.boundingBox();
  await availableStop.hover();
  await expect.poll(async () => (await availableStop.boundingBox()).y).toBeLessThan(beforeHover.y - 3);
});

for (const viewport of [{ width: 1920, height: 1080 }, { width: 3440, height: 1440 }, { width: 768, height: 1024 }]) {
  test(`landmarks share background coordinates at ${viewport.width}px`, async ({ page }) => {
    await page.setViewportSize(viewport);
    await page.emulateMedia({ reducedMotion: 'reduce' });
    await page.setContent(markup('light'));
    await page.addStyleTag({ path: journeyCss });
    await page.evaluate(() => {
      window.ElearningJourney = { courseId: 42, worldGeometry: { width: 1672, height: 941 } };
    });
    await page.addScriptTag({ path: journeyJs });
    await page.evaluate(() => new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve))));
    for (const art of await page.locator('.el-journey-stop__art').all()) await expect(art).toHaveCSS('transform', 'none');
    const geometry = await page.evaluate(() => {
      const root = document.querySelector('#el-journey');
      const world = root.getBoundingClientRect();
      const scale = Math.max(world.width / 1672, world.height / 941);
      return { vertical: root.classList.contains('is-vertical'), points: [...root.querySelectorAll('.el-journey-stop')].map(stop => {
        const art = stop.querySelector('img').getBoundingClientRect();
        return { actualX: art.left + art.width / 2, actualY: art.bottom,
          expectedX: world.left + (world.width - 1672 * scale) / 2 + (1 - Number(stop.style.getPropertyValue('--journey-x')) / 100) * 1672 * scale,
          expectedY: world.top + (world.height - 941 * scale) / 2 + Number(stop.style.getPropertyValue('--journey-y')) / 100 * 941 * scale };
      }) };
    });
    if (viewport.width === 768) {
      expect(geometry.vertical).toBe(true);
      await expect(page.locator('#el-journey-route-path')).toHaveAttribute('d', '');
    } else {
      expect(geometry.vertical).toBe(false);
      for (const point of geometry.points) {
        expect(Math.abs(point.actualX - point.expectedX)).toBeLessThan(2);
        expect(Math.abs(point.actualY - point.expectedY)).toBeLessThan(2);
      }
      const route = await page.locator('#el-journey-route-path').getAttribute('d');
      expect(route).toMatch(/^M /);
      const map = await page.locator('#el-journey-map').boundingBox();
      const start = route.match(/^M ([\d.-]+) ([\d.-]+)/);
      expect(Math.abs(Number(start[1]) + map.x - geometry.points[0].actualX)).toBeLessThan(2);
      expect(Math.abs(Number(start[2]) + map.y - geometry.points[0].actualY)).toBeLessThan(2);
    }
    await page.setViewportSize({ width: 390, height: 844 });
    await expect(page.locator('#el-journey-route-path')).toHaveAttribute('d', '');
    await page.setViewportSize({ width: 1920, height: 1080 });
    await expect(page.locator('#el-journey')).not.toHaveClass(/is-vertical/);
    await expect(page.locator('#el-journey-route-path')).toHaveAttribute('d', /^M /);
    await page.screenshot({ fullPage: true, animations: 'disabled', path: test.info().outputPath('alignment-wide.png') });
  });
}

test('labelled journey controls have comfortable horizontal padding', async ({ page }) => {
  await page.setContent(markup('light'));
  await page.addStyleTag({ path: journeyCss });
  for (const selector of ['.el-journey__back', '#el-journey-list-toggle']) {
    const padding = await page.locator(selector).evaluate(node => parseFloat(getComputedStyle(node).paddingInlineStart));
    expect(padding).toBeGreaterThanOrEqual(16);
  }
});

test('first-visit sound control reflects playback', async ({ page }) => {
  await page.emulateMedia({ reducedMotion: 'reduce' });
  await page.setContent(markup('light'));
  await page.addStyleTag({ path: journeyCss });
  await page.evaluate(() => { window.ElearningJourney = { courseId: 42, worldGeometry: { width: 1672, height: 941 } }; });
  await page.addScriptTag({ path: journeyJs });
  await page.getByRole('button', { name: 'ابدأ الرحلة' }).click();
  await expect(page.locator('#el-journey-sound')).toHaveAttribute('aria-pressed', 'true');
  await expect(page.locator('#el-journey-sound')).toHaveAttribute('aria-label', 'كتم صوت الرحلة');
});

test('reduced motion stops root atmosphere and long-course start stays in the viewport', async ({ page }) => {
  await page.emulateMedia({ reducedMotion: 'reduce' });
  await page.setViewportSize({ width: 390, height: 844 });
  await page.setContent(markup('light', 16));
  await page.addStyleTag({ path: journeyCss });
  await page.evaluate(() => { window.ElearningJourney = { courseId: 42, worldGeometry: { width: 1672, height: 941 } }; });
  await page.addScriptTag({ path: journeyJs });
  const motion = await page.locator('#el-journey').evaluate((root) => {
    const style = getComputedStyle(root, '::after');
    return { duration: style.animationDuration, count: style.animationIterationCount };
  });
  expect(motion.count).not.toBe('infinite');
  const start = await page.locator('#el-journey-start-button').boundingBox();
  expect(start.y + start.height).toBeLessThanOrEqual(844);
});

for (const failure of [false, true]) {
  test(`progress hydration preserves enabled links ${failure ? 'during API failure' : 'for authenticated learners'}`, async ({ page }) => {
    await page.setContent(markup('light'));
    await page.addStyleTag({ path: journeyCss });
    await expect(page.locator('#el-journey-list')).toBeVisible();
    await page.evaluate((failure) => {
      window.ElearningJourney = { courseId: 42, worldGeometry: { width: 1672, height: 941 } };
      window.ElearningApi = {
        loadSession: () => Promise.resolve({ authenticated: true }),
        getJson: () => failure ? Promise.reject(new Error('offline')) : Promise.resolve({ completed_lessons: [101], in_progress_lessons: [102] }),
      };
    }, failure);
    await page.addScriptTag({ path: journeyJs });
    await page.getByRole('button', { name: 'ابدأ الرحلة' }).click();
    await expect(page.locator('.el-journey-stop[aria-current="step"]')).toHaveAttribute('data-lesson-id', failure ? '101' : '102');
    if (!failure) await expect(page.locator('.el-journey-stop.is-completed')).toHaveAttribute('href', '/lesson/letters');
    await page.locator('#el-journey-list-toggle').click();
    await expect(page.locator('#el-journey-list')).toBeVisible();
    await expect(page.locator('#el-journey-list a').first()).toBeFocused();
    await expect(page.locator('.el-journey-stop').last()).toHaveAttribute('href', '/lesson/conversation');
  });
}

test('returning muted zero-volume visit persists preferences and survives unavailable Web Audio', async ({ page }) => {
  await page.route('https://journey.test/', (route) => route.fulfill({ contentType: 'text/html', body: markup('dark') }));
  await page.goto('https://journey.test/');
  await page.addStyleTag({ path: journeyCss });
  await page.evaluate(() => {
    localStorage.setItem('elJourneyAudio:v1', JSON.stringify({ started: true, muted: true, volume: 0 }));
    window.AudioContext = undefined;
    window.webkitAudioContext = undefined;
    window.ElearningJourney = { courseId: 42, worldGeometry: { width: 1672, height: 941 } };
  });
  await page.addScriptTag({ path: journeyJs });
  await expect(page.locator('#el-journey-start')).toBeHidden();
  await expect(page.locator('#el-journey-volume')).toHaveValue('0');
  await page.locator('#el-journey-sound').click();
  await expect(page.locator('#el-journey-sound-panel')).toBeVisible();
  await page.locator('#el-journey-volume').fill('0.5');
  expect(await page.evaluate(() => JSON.parse(localStorage.getItem('elJourneyAudio:v1')).volume)).toBe(0.5);
  await page.keyboard.press('Escape');
  await expect(page.locator('#el-journey-sound-panel')).toBeHidden();
  await expect(page.locator('#el-journey-sound')).toBeDisabled();
});

for (const scenario of scenarios) {
  test(`course journey ${scenario.name}`, async ({ page }) => {
    await page.setViewportSize({ width: scenario.width, height: scenario.height });
    await page.setContent(markup(scenario.theme));
    await page.addStyleTag({ path: journeyCss });
    await page.evaluate(() => {
      window.ElearningJourney = {
        courseId: 42, worldGeometry: { width: 1672, height: 941 },
        courseSlug: "coptic-primary-1-2",
        soundscape: { defaultVolume: 0.25, breeze: 0, birds: 0, bells: 0 },
      };
      window.ElearningApi = { loadSession: () => Promise.resolve({ authenticated: false }) };
    });
    await page.addScriptTag({ path: journeyJs });
    await page.getByRole("button", { name: "ابدأ الرحلة" }).click();

    await expect(page.getByRole("heading", { name: "قبطي أولى وثانية" })).toBeVisible();
    await expect(page.locator(".el-journey-stop")).toHaveCount(2);
    await expect(page.locator(".el-journey-stop").first()).toHaveAttribute("href", "/lesson/letters");

    const overflow = await page.evaluate(() => document.documentElement.scrollWidth > document.documentElement.clientWidth + 1);
    expect(overflow).toBe(false);

    await page.screenshot({
      fullPage: true,
      animations: "disabled",
      path: test.info().outputPath(`${scenario.name}.png`),
    });
  });
}

for (const scenario of scenarios) {
  test(`full curriculum journey ${scenario.name}`, async ({ page }) => {
    await page.setViewportSize({ width: scenario.width, height: scenario.height });
    await page.setContent(markup(scenario.theme));
    await page.evaluate(({ purpose, numbers }) => {
      const map = document.querySelector('#el-journey-map');
      const stop = (key, title, image, x, y, id) => `<a class="el-journey-stop" href="/lesson/${key}" data-lesson-id="${id}" style="--journey-x:${x};--journey-y:${y}" aria-label="${title}"><img class="el-journey-stop__art" src="${image}" alt=""><span class="el-journey-stop__copy"><span class="el-journey-stop__title">${title}</span><span data-journey-status class="el-journey-stop__status">متاح</span></span></a>`;
      map.querySelector('.el-journey-stop').insertAdjacentHTML('beforebegin', stop('purpose', 'ليه أتعلم قبطي؟', purpose, 23.68, 86.29, 100));
      map.insertAdjacentHTML('beforeend', stop('numbers', 'الأرقام بالقبطي', numbers, 85.29, 26.89, 103));
      const nodes = map.querySelectorAll('.el-journey-stop');
      nodes[1].style.cssText = '--journey-x:40.61;--journey-y:60.68';
      nodes[2].style.cssText = '--journey-x:69.86;--journey-y:37.62';
      window.ElearningJourney = { courseId: 42, worldGeometry: { width: 1672, height: 941 }, soundscape: { defaultVolume: 0.25 } };
      window.ElearningApi = { loadSession: () => Promise.resolve({ authenticated: false }) };
    }, images);
    await page.addStyleTag({ path: journeyCss });
    await page.addScriptTag({ path: journeyJs });
    await page.getByRole('button', { name: 'ابدأ الرحلة' }).click();
    await expect(page.locator('.el-journey-stop')).toHaveCount(4);
    await expect(page.locator('.el-journey-stop').first()).toHaveAttribute('href', '/lesson/purpose');
    await expect(page.locator('.el-journey-stop').last()).toHaveAttribute('href', '/lesson/numbers');
    await page.screenshot({ fullPage: true, animations: 'disabled', path: test.info().outputPath(`curriculum-${scenario.name}.png`) });
  });
}

for (const width of [1366, 390]) {
  test(`course journey extended path keeps six lessons separate at ${width}px`, async ({ page }) => {
    await page.setViewportSize({ width, height: 900 });
    await page.setContent(markup("light", 6));
    await page.addStyleTag({ path: journeyCss });
    await page.evaluate(() => {
      window.ElearningJourney = { courseId: 42, worldGeometry: { width: 1672, height: 941 }, soundscape: { defaultVolume: 0.25 } };
      window.ElearningApi = { loadSession: () => Promise.resolve({ authenticated: false }) };
    });
    await page.addScriptTag({ path: journeyJs });
    await page.getByRole("button", { name: "ابدأ الرحلة" }).click();

    const stops = page.locator(".el-journey-stop");
    await expect(stops).toHaveCount(6);
    for (let i = 0; i < 6; i++) {
      await expect(stops.nth(i)).toHaveAttribute("href", `/lesson/${i < 2 ? ["letters", "conversation"][i] : `extra-${i + 1}`}`);
    }
    const boxes = await stops.evaluateAll((nodes) => nodes.map((node) => {
      const rect = node.getBoundingClientRect();
      return { top: rect.top, bottom: rect.bottom };
    }));
    for (let i = 1; i < boxes.length; i++) {
      expect(boxes[i].top, `stop ${i + 1} should follow stop ${i}`).toBeGreaterThanOrEqual(boxes[i - 1].bottom - 1);
    }
    await page.screenshot({ fullPage: true, animations: "disabled", path: test.info().outputPath(`extended-${width}.png`) });
  });
}

function markup(theme, count = 2) {
  const extras = Array.from({ length: Math.max(0, count - 2) }, (_, index) => {
    const number = index + 3;
    return `<a class="el-journey-stop" href="/lesson/extra-${number}" data-lesson-id="${100 + number}" style="--journey-x:40.61;--journey-y:60.68" aria-label="المحطة ${number}: درس إضافي ${number}"><img class="el-journey-stop__art" src="${images.generic}" alt=""><span class="el-journey-stop__copy"><span class="el-journey-stop__number">${number}</span><span class="el-journey-stop__title">درس إضافي ${number}</span><span class="el-journey-stop__status" data-journey-status>متاح</span></span></a>`;
  }).join("");
  return `<!doctype html>
  <html lang="ar" dir="rtl" data-mdb-theme="${theme}">
  <head><style>*, *::before, *::after { box-sizing: border-box; }</style></head>
  <body class="el-journey-page">
    <main id="el-journey" class="el-journey${count > 4 ? " is-long" : ""}" style="--el-journey-world-day:url('${images.day}');--el-journey-world-night:url('${images.night}')">
      <header class="el-journey__bar">
        <a class="el-journey__back" href="#"><span aria-hidden="true">←</span><span class="el-journey__back-label">الرجوع إلى قبطي</span></a>
        <div class="el-journey__identity"><p class="el-journey__eyebrow">مدرسة الشمامسة</p><h1 class="el-journey__title">قبطي أولى وثانية</h1></div>
        <div class="el-journey__tools" aria-label="أدوات الرحلة">
          <button id="el-journey-list-toggle" class="el-journey__tool" type="button" aria-controls="el-journey-list" aria-expanded="false" aria-pressed="false"><span aria-hidden="true">☰</span><span class="el-journey__tool-label">قائمة الدروس</span></button>
          <button id="el-journey-sound" class="el-journey__tool" type="button" aria-pressed="false" aria-label="تشغيل صوت الرحلة"><i aria-hidden="true"></i><span aria-hidden="true">♪</span></button>
        </div>
      </header>
      <div id="el-journey-sound-panel" class="el-journey__sound-panel" hidden><label for="el-journey-volume">مستوى الصوت</label><input id="el-journey-volume" class="el-journey__volume" type="range" min="0" max="1" step="0.05" value="0.25"></div>
      <div class="el-journey__progress"><span id="el-journey-progress-text">ابدأ أول محطة</span><div class="el-journey__progress-track" role="progressbar" aria-label="تقدم الكورس" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><div id="el-journey-progress-bar" class="el-journey__progress-bar"></div></div></div>
      <section id="el-journey-map" class="el-journey__map" aria-label="خريطة رحلة الدروس">
        <svg class="el-journey__route" aria-hidden="true" preserveAspectRatio="none"><path id="el-journey-route-path"></path></svg>
        <a class="el-journey-stop" href="/lesson/letters" data-lesson-id="101" style="--journey-x:40.61;--journey-y:60.68" aria-label="المحطة 1: الحروف القبطية"><img class="el-journey-stop__art" src="${images.letters}" alt=""><span class="el-journey-stop__copy"><span class="el-journey-stop__number">1</span><span class="el-journey-stop__title">الحروف القبطية</span><span class="el-journey-stop__meta">12 دقيقة</span><span class="el-journey-stop__status" data-journey-status>متاح</span></span></a>
        <a class="el-journey-stop" href="/lesson/conversation" data-lesson-id="102" style="--journey-x:69.86;--journey-y:37.62" aria-label="المحطة 2: كلمات للمحادثة"><img class="el-journey-stop__art" src="${images.conversation}" alt=""><span class="el-journey-stop__copy"><span class="el-journey-stop__number">2</span><span class="el-journey-stop__title">كلمات للمحادثة</span><span class="el-journey-stop__meta">10 دقائق</span><span class="el-journey-stop__status" data-journey-status>متاح</span></span></a>
        ${count === 4 ? '' : extras}
      </section>
      <section id="el-journey-list" class="el-journey__list-panel" aria-label="قائمة الدروس"><h2>كل محطات الرحلة</h2><a href="/lesson/letters">الحروف القبطية</a><a href="/lesson/conversation">كلمات للمحادثة</a></section>
      <section id="el-journey-start" class="el-journey__start" hidden aria-labelledby="el-journey-start-title"><div class="el-journey__start-card"><h2 id="el-journey-start-title">جاهز نبدأ؟</h2><p>امشِ بين محطات القبطي واسمع أصوات الحديقة الهادية.</p><button id="el-journey-start-button" class="el-journey__start-button" type="button">ابدأ الرحلة</button></div></section>
      <p id="el-journey-live" class="el-journey__live" aria-live="polite"></p>
    </main>
  </body></html>`;
}
