import assert from "node:assert/strict";
import { existsSync, readFileSync } from "node:fs";
import { test } from "node:test";

const askZicoPhp = readFileSync(new URL("../ask-zico.php", import.meta.url), "utf8");
const askZicoPagePhp = readFileSync(new URL("../chatbot/ask-zico-page.php", import.meta.url), "utf8");
const aiBetaJs = readFileSync(new URL("../chatbot/ai-beta.js", import.meta.url), "utf8");
const aiBetaCss = readFileSync(new URL("../chatbot/ai-beta.css", import.meta.url), "utf8");
const askZicoMessagePhp = readFileSync(new URL("../chatbot/ask-zico-message.php", import.meta.url), "utf8");
const askZicoWorkerClientPhp = readFileSync(new URL("../php/ask_zico_worker_client.php", import.meta.url), "utf8");
const assistantSecurityPhp = readFileSync(new URL("../php/assistant_security.php", import.meta.url), "utf8");
const contactPhp = readFileSync(new URL("../contactus.php", import.meta.url), "utf8");

const oldAiChatRoute = new URL("../ai-chat.php", import.meta.url);
const oldAiChatPage = new URL("../chatbot/ai-chat-page.php", import.meta.url);
const oldAiBetaRoute = new URL("../chatbot/ai-beta.php", import.meta.url);
const oldAiBetaMessage = new URL("../chatbot/ai-beta-message.php", import.meta.url);

function has(source, text) {
  assert.ok(source.includes(text), "expected source to include: " + text);
}

function lacks(source, text) {
  assert.equal(source.includes(text), false, "expected source not to include: " + text);
}

test("public Ask Zico route exposes page view, chat view, controls, inline feedback, and sound toggle", () => {
  has(askZicoPhp, "/chatbot/ask-zico-page.php");
  has(askZicoPagePhp, "Ask Zico");
  has(askZicoPagePhp, "ai-beta-page-view");
  has(askZicoPagePhp, "ai-beta-chat-view");
  has(askZicoPagePhp, "id=\"aiBetaStartChat\"");
  has(askZicoPagePhp, "id=\"aiBetaCloseChat\"");
  has(askZicoPagePhp, "ai-beta-usage-list");
  has(askZicoPagePhp, "ai-beta-page-feedback");
  has(askZicoPagePhp, "contact-us-form.php");
  has(askZicoPagePhp, "validate-forms.js");
  has(askZicoPagePhp, "id=\"aiBetaSoundToggle\"");
  has(askZicoPagePhp, "ai-beta.css?v=17");
  has(askZicoPagePhp, "ai-beta.js?v=17");
  lacks(askZicoPagePhp, "contactus.php?source=ai-chat#contact-form");
});

test("old AI chat public routes were removed for the unpublished Ask Zico route", () => {
  assert.equal(existsSync(oldAiChatRoute), false);
  assert.equal(existsSync(oldAiChatPage), false);
  assert.equal(existsSync(oldAiBetaRoute), false);
  assert.equal(existsSync(oldAiBetaMessage), false);
  has(askZicoPagePhp, "https://madraset-elshamamsa.com/ask-zico.php");
  has(askZicoPagePhp, "/chatbot/ask-zico-message.php");
});

test("Ask Zico toolbar uses widgets and the provided Zico avatar", () => {
  lacks(askZicoPagePhp, "ai-beta-chat-title");
  has(askZicoPagePhp, "ai-beta-chat-actions-primary");
  has(askZicoPagePhp, "ai-beta-zico-header d-flex align-items-center");
  has(askZicoPagePhp, "ZicoAvatarSmall.png");
  has(askZicoPagePhp, "ZicoAvatarFull.png");
  has(askZicoPagePhp, "ai-beta-page-zico");
  has(aiBetaCss, "ai-beta-page-zico-avatar-wrap");
  has(askZicoPagePhp, "aiBetaNewChat");
  has(askZicoPagePhp, "aiBetaHistoryToggle");
  has(aiBetaCss, "grid-template-areas: \"left center right\"");
  has(aiBetaCss, "grid-area: center");
  has(aiBetaCss, "grid-area: right");
  has(aiBetaCss, "grid-area: left");
  has(aiBetaCss, "direction: ltr");
  has(aiBetaCss, "direction: rtl");
});

test("Ask Zico script keeps sound opt-in and remembers the selected page/chat view", () => {
  has(aiBetaJs, "madraset-ask-zico-sound-enabled");
  has(aiBetaJs, "madraset-ask-zico-view");
  has(aiBetaJs, "aiBetaStartChat");
  has(aiBetaJs, "aiBetaCloseChat");
  assert.match(aiBetaJs, /AudioContext|webkitAudioContext/);
  has(aiBetaJs, "aiBetaSoundToggle");
  has(aiBetaJs, "playAssistantCue");
  has(aiBetaJs, "audioContext.resume");
  has(aiBetaJs, "audioContext.state === \"suspended\"");
  has(aiBetaJs, "playAssistantCue(\"enable\", { force: true })");
  has(aiBetaJs, "function primeAudioContext");
  has(aiBetaJs, "context.createBuffer(1, 1, 22050)");
});

test("Ask Zico scrolls the chat thread into view when a message is submitted", () => {
  has(aiBetaJs, "scrollThreadIntoViewOnSubmit");
  has(aiBetaJs, "thread.scrollIntoView");
  has(aiBetaJs, "block: \"start\"");
  has(aiBetaJs, "prefersReducedMotion() ? \"auto\" : \"smooth\"");
});

test("Ask Zico stops typing auto-scroll when the user scrolls the thread", () => {
  has(aiBetaJs, "initializeThreadScrollInterruption");
  has(aiBetaJs, "isTypingAssistantAnswer");
  has(aiBetaJs, "typingAutoScrollInterrupted");
  has(aiBetaJs, "pendingThreadScrollIntent");
  has(aiBetaJs, '["wheel", "touchmove"]');
  has(aiBetaJs, "thread.addEventListener(eventName, markThreadScrollIntent");
  has(aiBetaJs, 'thread.addEventListener("scroll"');
  has(aiBetaJs, "resetTypingAutoScroll()");
  has(aiBetaJs, "if (!typingAutoScrollInterrupted) {");
});

test("Ask Zico composer autosizes the textarea while keeping the send button aligned", () => {
  has(aiBetaCss, "--ai-beta-composer-control-size: 3rem");
  has(aiBetaCss, "align-items: end");
  has(aiBetaCss, "min-height: var(--ai-beta-composer-control-size)");
  has(aiBetaCss, "max-height: 11rem");
  has(aiBetaCss, "grid-row: 1");
  has(aiBetaCss, "--ai-beta-composer-control-size: 2.75rem");
  has(aiBetaJs, "input.scrollHeight");
  has(aiBetaJs, "input.style.height = \"auto\"");
});

test("Ask Zico frontend uses the site proxy and exposes the prompt character limit only near the limit", () => {
  has(askZicoPagePhp, "maxlength=\"400\"");
  has(askZicoPagePhp, "id=\"aiBetaCharacterCounter\"");
  has(aiBetaJs, "Number(config.maxMessageChars) || 400");
  has(aiBetaJs, "/chatbot/ask-zico-message.php");
  has(aiBetaJs, "aiBetaCharacterCounter");
  has(aiBetaJs, "0.75");
  has(aiBetaJs, "characterCounter.hidden");
  lacks(askZicoPagePhp, "betaAccessToken");
  lacks(aiBetaJs, "x-assistant-beta-token");
  lacks(askZicoPagePhp, "maxlength=\"800\"");
});

test("Ask Zico proxy sanitizes prompts and keeps the worker token server-side", () => {
  has(askZicoMessagePhp, "ASSISTANT_PROXY_TOKEN");
  has(askZicoMessagePhp, "const MAX_MESSAGE_CHARS = 400;");
  has(askZicoMessagePhp, "strip_tags");
  has(askZicoMessagePhp, "preg_replace");
  has(askZicoWorkerClientPhp, "x-assistant-proxy-token");
  has(askZicoWorkerClientPhp, "x-ask-zico-contract-version");
  has(askZicoMessagePhp, "actor_id");
  has(askZicoMessagePhp, "network_id");
  lacks(askZicoMessagePhp, "resolve_user_id");
  lacks(aiBetaJs, "assistant_device_id:");
  lacks(aiBetaJs, "user_id:");
  has(assistantSecurityPhp, "hash_equals");
  has(assistantSecurityPhp, "HTTP_CF_CONNECTING_IP");
  has(assistantSecurityPhp, "ASSISTANT_ANON_COOKIE");
});

test("Ask Zico page gives users a retrieval-quality hint without pinning it below the composer", () => {
  has(askZicoPagePhp, "ai-beta-context-hint");
  has(askZicoPagePhp, "ai-beta-welcome-hint");
  lacks(askZicoPagePhp, "ai-beta-persistent-warning");
  has(askZicoPagePhp, "اسم");
  has(askZicoPagePhp, "السفر");
  has(askZicoPagePhp, "المكان");
});

test("Ask Zico new chat control starts a fresh chat", () => {
  has(aiBetaJs, 'newChatButton.addEventListener("click", handleNewChatClick)');
  has(aiBetaJs, "function handleNewChatClick(event)");
  has(aiBetaJs, "event.preventDefault()");
  has(aiBetaJs, "function startNewConversation()");
  has(aiBetaJs, "setConversationId(createStoredId())");
  has(aiBetaJs, "clearDynamicThread()");
  has(aiBetaJs, 'applyBetaView("chat", { focusInput: true, persist: true })');
});

test("Ask Zico keeps the current thread unless the user explicitly starts a new chat", () => {
  lacks(aiBetaJs, "if (!followUpForRequest && currentConversationHasSavedMessages())");
  has(aiBetaJs, "const followUpForRequest = activeFollowUp");
  has(aiBetaJs, "role: \"user\"");
  has(aiBetaJs, "role: \"assistant\"");
});

test("Ask Zico does not default to following up and explains independent questions", () => {
  lacks(aiBetaJs, "setFollowUpFromStoredConversation");
  has(aiBetaJs, "renderFollowUpControls");
  has(aiBetaJs, "renderStoredFollowUpControls");
  has(aiBetaJs, "السؤال الجديد مستقل");
  has(aiBetaCss, ".ai-beta-follow-up-context:not(.is-active)");
  lacks(aiBetaCss, ".ai-beta-follow-up-button span {\n    position: absolute");
});

test("Ask Zico history keeps the last 50 conversations and uses better dates", () => {
  has(aiBetaJs, "maxStoredConversations = 50");
  has(aiBetaJs, "historyStorageKeyPrefix");
  has(aiBetaJs, "conversationStorageKeyPrefix");
  has(aiBetaJs, "Intl.RelativeTimeFormat(\"ar-EG\"");
  has(aiBetaJs, "Intl.DateTimeFormat(\"ar-EG\"");
  has(aiBetaJs, "dateStyle: \"medium\"");
  has(aiBetaJs, "timeStyle: \"short\"");
  has(aiBetaJs, "ai-beta-message-time");
  lacks(aiBetaJs, "historyRetentionMs");
  lacks(aiBetaJs, "expiresAt");
});

test("Ask Zico chat view has a Zico header identity and persistent bottom AI warning", () => {
  has(askZicoPagePhp, "ai-beta-zico-header");
  has(askZicoPagePhp, "ai-beta-zico-avatar");
  has(askZicoPagePhp, "ai-beta-bottom-warning");
  has(askZicoPagePhp, "ai-beta-ai-warning");
  has(askZicoPagePhp, "data-ai-beta-open-feedback");
});

test("contact page is not coupled to Ask Zico feedback", () => {
  assert.doesNotMatch(contactPhp, /source.*ai-chat/s);
  lacks(contactPhp, "AI chat feedback");
  has(contactPhp, "form-contact-message");
});

test("Ask Zico checks quota status on load and can lock the composer", () => {
  has(aiBetaJs, "request_type: \"quota_status\"");
  has(aiBetaJs, "initializeQuotaStatus");
  has(aiBetaJs, "ai-beta-quota-status");
  has(aiBetaJs, "quotaLocked");
  has(aiBetaJs, "assistant_available === false");
  has(askZicoMessagePhp, "quota_status");
  has(askZicoMessagePhp, "api/assistant/quota-status");
});

test("Ask Zico refreshes the quota after every completed question", () => {
  has(aiBetaJs, "async function refreshQuotaStatus(options)");
  has(aiBetaJs, "await refreshQuotaStatus()");
});

test("Ask Zico keeps the quota banner visible after starting a new chat", () => {
  has(aiBetaJs, "lastQuotaState");
  has(aiBetaJs, "if (quota) {");
  has(aiBetaJs, "lastQuotaState = quota");
  has(aiBetaJs, "updateQuotaBanner(effectiveQuota)");
  has(aiBetaJs, "const effectiveQuota = quota || lastQuotaState");
  has(aiBetaJs, "function refreshQuotaBanner()");
  has(aiBetaJs, "updateQuotaBanner(lastQuotaState)");
  has(aiBetaJs, "refreshQuotaBanner()");
});

test("Ask Zico appends quota message after the last allowed answer", () => {
  has(aiBetaJs, "const effectiveQuota = quota || lastQuotaState");
  has(aiBetaJs, "if (isQuotaExhausted(effectiveQuota))");
  has(aiBetaJs, "appendQuotaLockedWelcome(data)");
  has(aiBetaJs, "lockQuotaComposer()");
});

test("Ask Zico source files keep readable Arabic instead of mojibake or replacement text", () => {
  for (const [name, source] of [
    ["page", askZicoPagePhp],
    ["script", aiBetaJs],
    ["css", aiBetaCss],
  ]) {
    assert.doesNotMatch(source, /Ã˜|Ã™|Ãƒ|Ã°Å¸|ï¿½/, name);
    assert.doesNotMatch(source, /\?\?\?\?\?/, name);
  }
});

test("Ask Zico appends its quota fallback immediately after a quota-status block", () => {
  const blockedQuotaBranch = aiBetaJs.slice(
    aiBetaJs.indexOf("if (isQuotaBlocked(data))"),
    aiBetaJs.indexOf("if (isQuotaExhausted(effectiveQuota))"),
  );

  assert.match(blockedQuotaBranch, /appendQuotaLockedWelcome\(data\)/);
  assert.doesNotMatch(blockedQuotaBranch, /options && options\.initial/);
});
