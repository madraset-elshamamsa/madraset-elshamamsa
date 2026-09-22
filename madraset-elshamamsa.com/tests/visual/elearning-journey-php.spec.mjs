import { expect, test } from '@playwright/test';
import { startJourneyPhpPreview } from '../helpers/journey-php-preview.mjs';

let preview;
test.beforeAll(async () => { preview = await startJourneyPhpPreview(); });
test.afterAll(() => preview?.close());

test('real PHP template emits four curriculum stops, assets and normal routing', async ({ page }) => {
  const errors = [];
  page.on('pageerror', (error) => errors.push(error.message));
  await page.route('https://madraset-elshamamsa.com/**', (route) => route.abort());
  await page.goto(`${preview.url}?course_id=104`);
  await page.getByRole('button', { name: 'ابدأ الرحلة' }).click();
  await expect(page.locator('.el-journey-stop')).toHaveCount(4);
  await expect(page.locator('.el-journey-stop').nth(1)).toHaveAttribute('href', '/elearning/Lessons/reader.php?id=1003');
  expect(await page.locator('.el-journey-stop img').evaluateAll((images) => images.every((img) => img.complete && img.naturalWidth > 0))).toBe(true);
  const contract = await page.evaluate(() => window.ElearningJourney);
  expect(contract.courseSlug).toBe('coptic-primary-1-2');
  expect(contract.worldGeometry).toEqual({ width: 1672, height: 941 });
  expect(contract.lessons[1].x).toBe(40.61);
  expect(contract.lessons).toHaveLength(4);
  expect(contract.lessons[0].landmark).toContain('landmark-why-coptic.webp');
  expect(contract.lessons[3].landmark).toContain('landmark-numbers.webp');
  expect(errors).toEqual([]);
  await page.screenshot({ fullPage: true, animations: 'disabled', path: test.info().outputPath('php-desktop.png') });
});

test('real PHP template keeps extended courses and unconfigured courses usable', async ({ page }) => {
  await page.route('https://madraset-elshamamsa.com/**', (route) => route.abort());
  await page.setViewportSize({ width: 390, height: 844 });
  await page.goto(`${preview.url}?course_id=104&stops=6`);
  await page.getByRole('button', { name: 'ابدأ الرحلة' }).click();
  await expect(page.locator('#el-journey')).toHaveClass(/is-long/);
  await expect(page.locator('.el-journey-stop')).toHaveCount(6);
  await page.screenshot({ fullPage: true, animations: 'disabled', path: test.info().outputPath('php-mobile-extended.png') });
  await page.goto(`${preview.url}?course_id=999`);
  await expect(page.locator('#el-journey')).toHaveCount(0);
  await expect(page.locator('.el-lesson-item')).toHaveCount(4);
  expect(preview.logs()).not.toMatch(/PHP (?:Warning|Fatal|Parse)/);
});

test('real PHP template serves its lesson list without JavaScript', async ({ browser }) => {
  const context = await browser.newContext({ javaScriptEnabled: false });
  const page = await context.newPage();
  await page.route('https://madraset-elshamamsa.com/**', (route) => route.abort());
  await page.goto(`${preview.url}?course_id=104`);
  await expect(page.locator('#el-journey-list')).toBeVisible();
  await expect(page.locator('#el-journey-list a')).toHaveCount(4);
  await context.close();
});
