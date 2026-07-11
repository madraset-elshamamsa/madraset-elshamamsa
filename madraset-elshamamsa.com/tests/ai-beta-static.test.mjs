import assert from "node:assert/strict";
import { readFileSync } from "node:fs";
import { test } from "node:test";

const aiChatPhp = readFileSync(new URL("../ai-chat.php", import.meta.url), "utf8");
const aiChatPagePhp = readFileSync(new URL("../chatbot/ai-chat-page.php", import.meta.url), "utf8");
const aiBetaPhp = readFileSync(new URL("../chatbot/ai-beta.php", import.meta.url), "utf8");
const aiBetaJs = readFileSync(new URL("../chatbot/ai-beta.js", import.meta.url), "utf8");
const aiBetaCss = readFileSync(new URL("../chatbot/ai-beta.css", import.meta.url), "utf8");
const aiBetaMessagePhp = readFileSync(new URL("../chatbot/ai-beta-message.php", import.meta.url), "utf8");
const chatbotPhp = readFileSync(new URL("../chatbot/chatbot.php", import.meta.url), "utf8");
const chatbotJs = readFileSync(new URL("../chatbot/chatbot.js", import.meta.url), "utf8");
const contactPhp = readFileSync(new URL("../contactus.php", import.meta.url), "utf8");
const arabicCounter400 = "\u0645\u062a\u0628\u0642\u064a 400 \u0645\u0646 400 \u062d\u0631\u0641";
const arabicName = "\u0627\u0633\u0645";
const arabicBook = "\u0633\u0641\u0631";
const arabicPlace = "\u0645\u0643\u0627\u0646";

test("public ai chat route exposes page view, chat view, controls, inline feedback, and sound toggle", () => {
  assert.match(aiChatPhp, /chatbot\/ai-chat-page\.php/);
  assert.match(aiChatPagePhp, /ai-beta-page-view/);
  assert.match(aiChatPagePhp, /ai-beta-chat-view/);
  assert.match(aiChatPagePhp, /id="aiBetaStartChat"/);
  assert.match(aiChatPagePhp, /id="aiBetaCloseChat"/);
  assert.match(aiChatPagePhp, /ai-beta-usage-list/);
  assert.match(aiChatPagePhp, /ai-beta-page-feedback/);
  assert.match(aiChatPagePhp, /contact-us-form\.php/);
  assert.match(aiChatPagePhp, /validate-forms\.js/);
  assert.match(aiChatPagePhp, /id="aiBetaSoundToggle"/);
  assert.match(aiChatPagePhp, /ai-beta\.css\?v=9/);
  assert.match(aiChatPagePhp, /ai-beta\.js\?v=9/);
  assert.doesNotMatch(aiChatPagePhp, /contactus\.php\?source=ai-chat#contact-form/);
});

test("old ai beta route redirects to public ai chat route", () => {
  assert.match(aiBetaPhp, /Location:\s*\/ai-chat\.php/);
  assert.match(aiBetaPhp, /http_response_code\(302\)|header\([^;]+302/);
  assert.match(aiBetaPhp, /exit/);
});

test("ai chat toolbar uses chat widgets instead of the old title", () => {
  assert.doesNotMatch(aiChatPagePhp, /ai-beta-chat-title/);
  assert.match(aiChatPagePhp, /ai-beta-chat-actions-primary/);
  assert.match(aiChatPagePhp, /ai-beta-zico-header d-flex align-items-center/);
  assert.match(aiChatPagePhp, /ai-beta-chat-actions-primary d-flex align-items-center/);
  assert.match(aiChatPagePhp, /ai-beta-chat-actions-secondary d-flex align-items-center/);
  assert.match(aiChatPagePhp, /aiBetaNewChat/);
  assert.match(aiChatPagePhp, /aiBetaHistoryToggle/);
  assert.match(aiChatPagePhp, /ai-beta-chat-actions-secondary/);
  assert.match(aiBetaCss, /grid-template-areas: "left center right"/);
  assert.match(aiBetaCss, /\.ai-beta-zico-header \{[\s\S]*grid-area: center[\s\S]*align-self: center/);
  assert.match(aiBetaCss, /\.ai-beta-chat-actions-primary \{[\s\S]*grid-area: right/);
  assert.match(aiBetaCss, /\.ai-beta-chat-actions-secondary \{[\s\S]*grid-area: left/);
  assert.match(aiBetaCss, /direction: ltr;[\s\S]*justify-content: flex-start/);
  assert.match(aiBetaCss, /\.ai-beta-history-panel {[\s\S]*direction: rtl/);
  assert.match(aiBetaCss, /translateX\(-1rem\)/);
});

test("ai beta script keeps sound opt-in and remembers the selected page/chat view", () => {
  assert.match(aiBetaJs, /madraset-assistant-sound-enabled/);
  assert.match(aiBetaJs, /madraset-assistant-beta-view/);
  assert.match(aiBetaJs, /aiBetaStartChat/);
  assert.match(aiBetaJs, /aiBetaCloseChat/);
  assert.match(aiBetaJs, /AudioContext|webkitAudioContext/);
  assert.match(aiBetaJs, /aiBetaSoundToggle/);
  assert.match(aiBetaJs, /playAssistantCue/);
  assert.match(aiBetaJs, /audioContext\.resume/);
  assert.match(aiBetaJs, /audioContext\.state === "suspended"/);
  assert.match(aiBetaJs, /playAssistantCue\("enable", \{ force: true \}\)/);
  assert.match(aiBetaJs, /function playTone/);
  assert.match(aiBetaJs, /volume: 0\.13/);
});

test("ai beta script scrolls the chat thread into view when a message is submitted", () => {
  assert.match(aiBetaJs, /scrollThreadIntoViewOnSubmit/);
  assert.match(aiBetaJs, /thread.scrollIntoView/);
  assert.match(aiBetaJs, /block: "start"/);
  assert.match(aiBetaJs, /prefersReducedMotion\(\) \? "auto" : "smooth"/);
});

test("ai chat composer keeps the textarea and send button aligned and does not auto-grow", () => {
  assert.match(aiBetaCss, /--ai-beta-composer-control-size: 3rem/);
  assert.match(aiBetaCss, /align-items: center/);
  assert.match(aiBetaCss, /height: var\(--ai-beta-composer-control-size\)/);
  assert.match(aiBetaCss, /min-height: var\(--ai-beta-composer-control-size\)/);
  assert.match(aiBetaCss, /max-height: var\(--ai-beta-composer-control-size\)/);
  assert.match(aiBetaCss, /grid-row: 1/);
  assert.match(aiBetaCss, /--ai-beta-composer-control-size: 2\.75rem/);
  assert.doesNotMatch(aiBetaJs, /input\.scrollHeight/);
});

test("ai chat frontend uses the site proxy and exposes the prompt character limit only near the limit", () => {
  assert.match(aiChatPagePhp, /400[\s\S]{0,24}400/);
  assert.match(aiChatPagePhp, /maxlength="400"/);
  assert.match(aiChatPagePhp, /id="aiBetaCharacterCounter"/);
  assert.match(aiBetaJs, /Number\(config\.maxMessageChars\) \|\| 400/);
  assert.match(aiBetaJs, /\/chatbot\/ai-beta-message\.php/);
  assert.match(aiBetaJs, /aiBetaCharacterCounter/);
  assert.match(aiBetaJs, /0\.75/);
  assert.match(aiBetaJs, /characterCounter\.hidden/);
  assert.doesNotMatch(aiChatPagePhp, /betaAccessToken/);
  assert.doesNotMatch(aiBetaJs, /x-assistant-beta-token/);
  assert.doesNotMatch(aiChatPagePhp, /maxMessageChars'\s*=>\s*800/);
  assert.doesNotMatch(aiChatPagePhp, /maxlength="800"/);
});

test("ai beta proxy sanitizes prompts and keeps the worker token server-side", () => {
  assert.match(aiBetaMessagePhp, /ASSISTANT_BETA_ACCESS_TOKEN/);
  assert.match(aiBetaMessagePhp, /const MAX_MESSAGE_CHARS = 400;/);
  assert.match(aiBetaMessagePhp, /strip_tags/);
  assert.match(aiBetaMessagePhp, /preg_replace/);
  assert.match(aiBetaMessagePhp, /x-assistant-beta-token/);
});

test("ai chat page gives users a retrieval-quality hint without pinning it below the composer", () => {
  assert.match(aiChatPagePhp, /ai-beta-context-hint/);
  assert.match(aiChatPagePhp, /ai-beta-welcome-hint/);
  assert.doesNotMatch(aiChatPagePhp, /ai-beta-persistent-warning/);
  assert.ok(aiChatPagePhp.includes(arabicName));
  assert.ok(aiChatPagePhp.includes(arabicBook));
  assert.ok(aiChatPagePhp.includes(arabicPlace));
});

test("ai beta new chat control starts a fresh chat", () => {
  assert.ok(aiBetaJs.includes('newChatButton.addEventListener("click", handleNewChatClick)'));
  assert.ok(aiBetaJs.includes("function handleNewChatClick(event)"));
  assert.ok(aiBetaJs.includes("event.preventDefault()"));
  assert.ok(aiBetaJs.includes("function startNewConversation()"));
  assert.ok(aiBetaJs.includes("setConversationId(createStoredId())"));
  assert.ok(aiBetaJs.includes("clearDynamicThread()"));
  assert.ok(aiBetaJs.includes('applyBetaView("chat", { focusInput: true, persist: true })'));
});

test("ai beta keeps one history entry per standalone question", () => {
  assert.match(aiBetaJs, /currentConversationHasSavedMessages/);
  assert.match(aiBetaJs, /prepareStandaloneConversation/);
  assert.ok(aiBetaJs.includes("if (!followUpForRequest && currentConversationHasSavedMessages())"));
  assert.match(aiBetaJs, /conversation\.messages\.push\(\{[\s\S]*role: "user"[\s\S]*conversation\.messages\.push\(\{[\s\S]*role: "assistant"/);
});

test("ai beta does not default to following up on the previous answer", () => {
  assert.doesNotMatch(aiBetaJs, /setFollowUpFromStoredConversation/);
  assert.match(aiBetaJs, /renderFollowUpControls/);
  assert.match(aiBetaJs, /renderStoredFollowUpControls/);
});

test("ai chat view has a Zico header identity and persistent bottom AI warning", () => {
  assert.match(aiChatPagePhp, /ai-beta-zico-header/);
  assert.match(aiChatPagePhp, /ai-beta-zico-avatar/);
  assert.match(aiChatPagePhp, /ai-beta-welcome-note/);
  assert.match(aiChatPagePhp, /ai-beta-bottom-warning/);
  assert.match(aiChatPagePhp, /ai-beta-ai-warning/);
  assert.match(aiChatPagePhp, /data-ai-beta-open-feedback/);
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
