import assert from "node:assert/strict";
import { readFileSync } from "node:fs";
import { test } from "node:test";

const aiBetaPhp = readFileSync(new URL("../chatbot/ai-beta.php", import.meta.url), "utf8");
const aiBetaJs = readFileSync(new URL("../chatbot/ai-beta.js", import.meta.url), "utf8");
const aiBetaMessagePhp = readFileSync(new URL("../chatbot/ai-beta-message.php", import.meta.url), "utf8");
const chatbotPhp = readFileSync(new URL("../chatbot/chatbot.php", import.meta.url), "utf8");
const chatbotJs = readFileSync(new URL("../chatbot/chatbot.js", import.meta.url), "utf8");
const contactPhp = readFileSync(new URL("../contactus.php", import.meta.url), "utf8");
const arabicCounter400 = "\u0645\u062a\u0628\u0642\u064a 400 \u0645\u0646 400 \u062d\u0631\u0641";
const arabicName = "\u0627\u0633\u0645";
const arabicBook = "\u0633\u0641\u0631";
const arabicPlace = "\u0645\u0643\u0627\u0646";

test("ai beta page exposes page view, chat view, controls, inline feedback, and sound toggle", () => {
  assert.match(aiBetaPhp, /ai-beta-page-view/);
  assert.match(aiBetaPhp, /ai-beta-chat-view/);
  assert.match(aiBetaPhp, /id="aiBetaStartChat"/);
  assert.match(aiBetaPhp, /id="aiBetaCloseChat"/);
  assert.match(aiBetaPhp, /ai-beta-usage-list/);
  assert.match(aiBetaPhp, /ai-beta-disclaimer/);
  assert.match(aiBetaPhp, /ai-beta-page-feedback/);
  assert.match(aiBetaPhp, /contact-us-form\.php/);
  assert.match(aiBetaPhp, /validate-forms\.js/);
  assert.match(aiBetaPhp, /id="aiBetaSoundToggle"/);
  assert.doesNotMatch(aiBetaPhp, /contactus\.php\?source=ai-chat#contact-form/);
});

test("ai beta script keeps sound opt-in and remembers the selected page/chat view", () => {
  assert.match(aiBetaJs, /madraset-assistant-sound-enabled/);
  assert.match(aiBetaJs, /madraset-assistant-beta-view/);
  assert.match(aiBetaJs, /aiBetaStartChat/);
  assert.match(aiBetaJs, /aiBetaCloseChat/);
  assert.match(aiBetaJs, /AudioContext|webkitAudioContext/);
  assert.match(aiBetaJs, /aiBetaSoundToggle/);
  assert.match(aiBetaJs, /playAssistantCue/);
});

test("ai beta script scrolls the chat thread into view when a message is submitted", () => {
  assert.match(aiBetaJs, /scrollThreadIntoViewOnSubmit/);
  assert.match(aiBetaJs, /thread.scrollIntoView/);
  assert.match(aiBetaJs, /block: "start"/);
  assert.match(aiBetaJs, /prefersReducedMotion\(\) \? "auto" : "smooth"/);
});

test("ai beta frontend uses the site proxy and exposes the prompt character limit", () => {
  assert.match(aiBetaPhp, /400[\s\S]{0,24}400/);
  assert.match(aiBetaPhp, /maxlength="400"/);
  assert.match(aiBetaPhp, /id="aiBetaCharacterCounter"/);
  assert.match(aiBetaJs, /Number\(config\.maxMessageChars\) \|\| 400/);
  assert.match(aiBetaJs, /\/chatbot\/ai-beta-message\.php/);
  assert.match(aiBetaJs, /aiBetaCharacterCounter/);
  assert.doesNotMatch(aiBetaPhp, /betaAccessToken/);
  assert.doesNotMatch(aiBetaJs, /x-assistant-beta-token/);
  assert.doesNotMatch(aiBetaPhp, /maxMessageChars'\s*=>\s*800/);
  assert.doesNotMatch(aiBetaPhp, /maxlength="800"/);
});

test("ai beta proxy sanitizes prompts and keeps the worker token server-side", () => {
  assert.match(aiBetaMessagePhp, /ASSISTANT_BETA_ACCESS_TOKEN/);
  assert.match(aiBetaMessagePhp, /const MAX_MESSAGE_CHARS = 400;/);
  assert.match(aiBetaMessagePhp, /strip_tags/);
  assert.match(aiBetaMessagePhp, /preg_replace/);
  assert.match(aiBetaMessagePhp, /x-assistant-beta-token/);
});

test("ai beta page gives users a subtle retrieval-quality hint", () => {
  assert.match(aiBetaPhp, /ai-beta-context-hint/);
  assert.ok(aiBetaPhp.includes(arabicName));
  assert.ok(aiBetaPhp.includes(arabicBook));
  assert.ok(aiBetaPhp.includes(arabicPlace));
});

test("ai beta chat view keeps the AI warning visible while chatting", () => {
  assert.match(aiBetaPhp, /ai-beta-persistent-warning/);
  assert.match(aiBetaPhp, /ai-beta-ai-warning/);
  assert.match(aiBetaPhp, /data-ai-beta-open-feedback/);
});

test("contact page is not coupled to AI chat feedback", () => {
  assert.doesNotMatch(contactPhp, /source.*ai-chat/s);
  assert.doesNotMatch(contactPhp, /AI chat feedback/);
  assert.match(contactPhp, /form-contact-message/);
});

test("ai beta checks quota status on load and can lock the composer", () => {
  assert.match(aiBetaJs, /request_type: "quota_status"/);
  assert.match(aiBetaJs, /initializeQuotaStatus/);
  assert.match(aiBetaJs, /ai-beta-quota-status/);
  assert.match(aiBetaJs, /quotaLocked/);
  assert.match(aiBetaJs, /assistant_available === false/);
  assert.match(aiBetaMessagePhp, /quota_status/);
  assert.match(aiBetaMessagePhp, /api\/assistant\/quota-status/);
});

test("ai beta appends quota message after the last allowed answer", () => {
  assert.match(aiBetaJs, /if \(isQuotaExhausted\(quota\)\) \{[\s\S]*appendQuotaLockedWelcome\(data\);[\s\S]*lockQuotaComposer\(\);/);
});
