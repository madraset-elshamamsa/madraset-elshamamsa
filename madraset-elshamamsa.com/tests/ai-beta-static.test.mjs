import assert from "node:assert/strict";
import { readFileSync } from "node:fs";
import { test } from "node:test";

const aiBetaPhp = readFileSync(new URL("../chatbot/ai-beta.php", import.meta.url), "utf8");
const aiBetaJs = readFileSync(new URL("../chatbot/ai-beta.js", import.meta.url), "utf8");
const contactPhp = readFileSync(new URL("../contactus.php", import.meta.url), "utf8");

test("ai beta page exposes usage guidance, warning, feedback link, and sound toggle", () => {
  assert.match(aiBetaPhp, /ai-beta-usage-list/);
  assert.match(aiBetaPhp, /ai-beta-disclaimer/);
  assert.match(aiBetaPhp, /ai-beta-ai-warning/);
  assert.match(aiBetaPhp, /contactus\.php\?source=ai-chat#contact-form/);
  assert.match(aiBetaPhp, /id="aiBetaSoundToggle"/);
});

test("ai beta script keeps sound opt-in and local only", () => {
  assert.match(aiBetaJs, /madraset-assistant-sound-enabled/);
  assert.match(aiBetaJs, /AudioContext|webkitAudioContext/);
  assert.match(aiBetaJs, /aiBetaSoundToggle/);
  assert.match(aiBetaJs, /playAssistantCue/);
});

test("contact page can prefill AI chat feedback context from query string", () => {
  assert.match(contactPhp, /source.*ai-chat/s);
  assert.match(contactPhp, /AI chat feedback/);
  assert.match(contactPhp, /form-contact-message/);
});
