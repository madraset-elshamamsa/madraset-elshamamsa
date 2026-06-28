import assert from "node:assert/strict";
import { readFileSync } from "node:fs";
import { test } from "node:test";

const aiBetaPhp = readFileSync(new URL("../chatbot/ai-beta.php", import.meta.url), "utf8");
const aiBetaJs = readFileSync(new URL("../chatbot/ai-beta.js", import.meta.url), "utf8");
const aiBetaMessagePhp = readFileSync(new URL("../chatbot/ai-beta-message.php", import.meta.url), "utf8");
const contactPhp = readFileSync(new URL("../contactus.php", import.meta.url), "utf8");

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

test("ai beta frontend uses the site proxy and exposes the prompt character limit", () => {
  assert.match(aiBetaPhp, /maxlength="800"/);
  assert.match(aiBetaPhp, /id="aiBetaCharacterCounter"/);
  assert.match(aiBetaPhp, /800/);
  assert.match(aiBetaJs, /\/chatbot\/ai-beta-message\.php/);
  assert.match(aiBetaJs, /aiBetaCharacterCounter/);
  assert.doesNotMatch(aiBetaPhp, /betaAccessToken/);
  assert.doesNotMatch(aiBetaJs, /x-assistant-beta-token/);
});

test("ai beta proxy sanitizes prompts and keeps the worker token server-side", () => {
  assert.match(aiBetaMessagePhp, /ASSISTANT_BETA_ACCESS_TOKEN/);
  assert.match(aiBetaMessagePhp, /MAX_MESSAGE_CHARS/);
  assert.match(aiBetaMessagePhp, /strip_tags/);
  assert.match(aiBetaMessagePhp, /preg_replace/);
  assert.match(aiBetaMessagePhp, /x-assistant-beta-token/);
});

test("contact page is not coupled to AI chat feedback", () => {
  assert.doesNotMatch(contactPhp, /source.*ai-chat/s);
  assert.doesNotMatch(contactPhp, /AI chat feedback/);
  assert.match(contactPhp, /form-contact-message/);
});
