import { expect, test } from "@playwright/test";

const betaUrl = process.env.AI_BETA_URL || "http://localhost:8080/chatbot/ai-beta.php";

const cases = [
  { name: "desktop-light", width: 1366, height: 900, theme: "light" },
  { name: "desktop-dark", width: 1366, height: 900, theme: "dark" },
  { name: "mobile-light", width: 390, height: 844, theme: "light" },
  { name: "mobile-dark", width: 390, height: 844, theme: "dark" },
];

for (const scenario of cases) {
  test(`ai beta ${scenario.name}`, async ({ page }) => {
    await page.setViewportSize({ width: scenario.width, height: scenario.height });
    await page.addInitScript((theme) => {
      window.localStorage.setItem("madraset-theme", theme);
    }, scenario.theme);

    await page.goto(betaUrl, { waitUntil: "domcontentloaded" });

    const nav = page.locator(".fixed-top").first();
    const intro = page.locator(".ai-beta-intro").first();
    const chat = page.locator(".ai-beta-chat").first();
    const thread = page.locator("#aiBetaThread");
    const input = page.locator("#aiBetaInput");

    await expect(nav).toBeVisible();
    await expect(intro).toBeVisible();
    await expect(chat).toBeVisible();
    await expect(thread).toBeVisible();
    await expect(input).toBeVisible();

    const layout = await page.evaluate(() => {
      const navBox = document.querySelector(".fixed-top").getBoundingClientRect();
      const introBox = document.querySelector(".ai-beta-intro").getBoundingClientRect();
      const chatBox = document.querySelector(".ai-beta-chat").getBoundingClientRect();
      const bodyWidth = document.documentElement.scrollWidth;
      const viewportWidth = document.documentElement.clientWidth;

      return {
        navBottom: navBox.bottom,
        introTop: introBox.top,
        chatTop: chatBox.top,
        chatWidth: chatBox.width,
        navWidth: navBox.width,
        hasHorizontalOverflow: bodyWidth > viewportWidth + 1,
      };
    });

    expect(layout.introTop).toBeGreaterThanOrEqual(layout.navBottom - 1);
    expect(layout.chatTop).toBeGreaterThan(layout.introTop);
    expect(layout.chatWidth).toBeLessThanOrEqual(layout.navWidth + 1);
    expect(layout.hasHorizontalOverflow).toBe(false);

    await page.screenshot({
      fullPage: true,
      path: test.info().outputPath(`${scenario.name}.png`),
    });
  });
}
