import { expect, test } from "@playwright/test";

const betaUrl = process.env.AI_BETA_URL || "http://localhost:8080/ask-zico.php";

const questions = [
  "مين هو ملشيصادق؟ و أين ذُكِر في الكتاب المقدس؟",
  "إيه ترتيب تسبحة عشية؟",
  "إيه معنى رئيس هذا العالم يأتي وليس له فيّ شيء؟",
];

test.use({
  viewport: { width: 1080, height: 1920 },
  video: { mode: "on", size: { width: 1080, height: 1920 } },
  colorScheme: "light",
});

test("records the Ask Zico launch demonstration", async ({ page }) => {
  test.setTimeout(180_000);

  await page.goto(betaUrl, { waitUntil: "domcontentloaded" });
  await page.getByRole("button", { name: /ابدأ/ }).click();

  const input = page.locator("#aiBetaInput");
  const submit = page.locator("#aiBetaForm button[type=submit]");
  const assistantMessages = page.locator(
    ".ai-beta-message-assistant:not(.ai-beta-loading):not(.ai-beta-message-error)"
  );

  for (const question of questions) {
    const assistantMessageCount = await assistantMessages.count();

    await input.fill(question);
    await submit.click();
    await expect(page.locator(".ai-beta-message-user").last()).toHaveText(question);

    await expect
      .poll(() => assistantMessages.count(), { timeout: 60_000 })
      .toBe(assistantMessageCount + 1);

    const answer = assistantMessages.last();
    await expect(answer.locator(".ai-beta-typed-answer")).not.toHaveClass(/is-typing/, {
      timeout: 60_000,
    });
    await answer.locator(".ai-beta-citations").scrollIntoViewIfNeeded();
    await page.waitForTimeout(2_500);
  }
});
