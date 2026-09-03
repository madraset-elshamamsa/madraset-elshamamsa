import assert from "node:assert/strict";
import { spawnSync } from "node:child_process";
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

function extractFunction(source, name, dependencies = {}) {
  const declaration = extractDeclaration(source, name);
  const names = Object.keys(dependencies);
  return Function(...names, declaration + "; return " + name + ";")(...names.map((key) => dependencies[key]));
}

function extractDeclaration(source, name) {
  const start = source.indexOf("function " + name + "(");
  assert.notEqual(start, -1, "missing function " + name);
  const brace = source.indexOf("{", start);
  let depth = 0;
  let quote = "";
  let escaped = false;
  for (let index = brace; index < source.length; index += 1) {
    const character = source[index];
    if (quote) {
      if (escaped) escaped = false;
      else if (character === "\\") escaped = true;
      else if (character === quote) quote = "";
      continue;
    }
    if (character === '"' || character === "'" || character === "`") {
      quote = character;
      continue;
    }
    if (character === "{") depth += 1;
    if (character === "}" && --depth === 0) {
      return source.slice(start, index + 1);
    }
  }
  throw new Error("unterminated function " + name);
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
  has(askZicoPagePhp, "ai-beta.css?v=<?php echo ASSISTANT_ASSET_REVISION; ?>");
  has(askZicoPagePhp, "ai-beta.js?v=<?php echo ASSISTANT_ASSET_REVISION; ?>");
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
  has(askZicoPagePhp, "اسم الشخص");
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
  has(aiBetaJs, "followUpIndependent");
  has(aiBetaCss, ".ai-beta-follow-up-context:not(.is-active)");
  lacks(aiBetaCss, ".ai-beta-follow-up-button span {\n    position: absolute");
});

test("Ask Zico history keeps the last 50 conversations and uses better dates", () => {
  has(aiBetaJs, "maxStoredConversations = 50");
  has(aiBetaJs, "historyStorageKeyPrefix");
  has(aiBetaJs, "conversationStorageKeyPrefix");
  has(aiBetaJs, "Intl.RelativeTimeFormat(localeTag()");
  has(aiBetaJs, "Intl.DateTimeFormat(localeTag()");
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
    assert.doesNotMatch(source, /[\u00c2\u00c3\u00d8\u00d9\ufffd]/, name);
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

test("Ask Zico negotiates the first UI locale from weighted Accept-Language values", () => {
  has(askZicoPagePhp, "function assistant_negotiate_locale");
  has(askZicoPagePhp, "HTTP_ACCEPT_LANGUAGE");
  has(askZicoPagePhp, "preg_split");
  has(askZicoPagePhp, "q=");
  has(askZicoPagePhp, "['ar', 'en']");
  lacks(askZicoPagePhp, 'str_starts_with($assistantLocaleHeader, "en")');
});

test("Ask Zico exposes an accessible AR and EN locale switcher with localized first paint", () => {
  assert.equal((askZicoPagePhp.match(/class="ai-beta-language-switcher/g) || []).length, 2);
  has(askZicoPagePhp, 'class="ai-beta-language-switcher ai-beta-language-switcher-chat"');
  has(askZicoPagePhp, 'role="group"');
  assert.equal((askZicoPagePhp.match(/data-ai-beta-locale="ar"/g) || []).length, 2);
  assert.equal((askZicoPagePhp.match(/data-ai-beta-locale="en"/g) || []).length, 2);
  has(askZicoPagePhp, "$assistantMessages");
  has(askZicoPagePhp, "$assistantCopy");
  has(askZicoPagePhp, 'data-ai-beta-i18n="introTitle"');
  has(askZicoPagePhp, 'data-ai-beta-i18n-aria-label="languageSwitcher"');
  has(askZicoPagePhp, "'messages' => $assistantMessages");
  has(aiBetaCss, ".ai-beta-language-switcher");
  has(aiBetaCss, ".ai-beta-language-switcher-chat");
  has(aiBetaCss, "position: static");
  has(aiBetaCss, '[aria-pressed="true"]');
  has(aiBetaCss, "inset-inline-end");
});

test("Ask Zico labels the chat exit as navigation instead of an unexplained close icon", () => {
  has(askZicoPagePhp, 'class="fas fa-arrow-left"');
  has(askZicoPagePhp, '<span data-ai-beta-i18n="backToPage"');
  has(aiBetaCss, '[dir="rtl"] .ai-beta-close-chat i');
});

test("Ask Zico keeps toolbar controls separated on narrow phones", () => {
  has(aiBetaCss, "@media (max-width: 420px)");
  has(aiBetaCss, 'grid-template-areas: "center center" "left right"');
});

test("Ask Zico history follows the active document direction", () => {
  has(aiBetaCss, ".ai-beta-history-drawer {\n  direction: inherit;");
  has(aiBetaCss, ".ai-beta-history-panel {\n  direction: inherit;");
  has(aiBetaCss, '[dir="rtl"] .ai-beta-history-panel');
  has(aiBetaCss, "ai-beta-history-panel-in-rtl");
  lacks(aiBetaCss, ".ai-beta-history-drawer {\n  direction: ltr;");
  lacks(aiBetaCss, ".ai-beta-history-panel {\n  direction: rtl;");
});

test("Ask Zico references a fresh CDN revision for its mutable page assets", () => {
  has(askZicoPagePhp, "const ASSISTANT_ASSET_REVISION = '19';");
  has(askZicoPagePhp, "ai-beta.css?v=<?php echo ASSISTANT_ASSET_REVISION; ?>");
  has(askZicoPagePhp, "ai-beta.js?v=<?php echo ASSISTANT_ASSET_REVISION; ?>");
});

test("Ask Zico persists either explicit locale and applies lang, dir, and all catalog copy", () => {
  has(aiBetaJs, 'const localePreferenceKey = "madraset-ask-zico-locale"');
  has(aiBetaJs, 'savedLocale === "ar" || savedLocale === "en"');
  has(aiBetaJs, "localStorage.setItem(localePreferenceKey, normalizeLocale(locale))");
  has(aiBetaJs, 'document.documentElement.setAttribute("lang", locale)');
  has(aiBetaJs, 'document.documentElement.setAttribute("dir", localeDirection(locale))');
  has(aiBetaJs, '[data-ai-beta-i18n]');
  has(aiBetaJs, '[data-ai-beta-i18n-aria-label]');
  has(aiBetaJs, "function translate(key, replacements)");
  lacks(aiBetaJs, "(function () {\n  const config = window.MadrasetAssistantBeta || {}, key");
});

test("Ask Zico sends the active UI locale and localizes dynamic chat chrome", () => {
  has(aiBetaJs, "buildMessageRequestPayload");
  has(aiBetaJs, "locale: currentLocale");
  lacks(aiBetaJs, 'locale: "ar"');
  for (const key of [
    "settingsError", "messageTooLong", "networkError", "historyConfirmClear",
    "historyFallbackTitle", "historyDelete", "quotaRemaining", "quotaPlaceholder",
    "sourcesTitle", "sourceFallback", "openSource", "followUpAction",
    "followUpIndependent", "followUpActive", "feedbackLabel", "feedbackUseful",
    "feedbackNotUseful", "feedbackSaved", "feedbackFailed", "characterRemaining",
  ]) {
    has(aiBetaJs, key + ":");
    has(aiBetaJs, 'translate("' + key + '"');
  }
});

test("Ask Zico leaves canonical Arabic citation metadata and URLs untouched in both UI locales", () => {
  has(aiBetaJs, "citation.title");
  has(aiBetaJs, "citation.snippet");
  has(aiBetaJs, "citation.url");
  lacks(aiBetaJs, "translateCitation");
  lacks(aiBetaJs, "translated_title");
  lacks(aiBetaJs, "translated_snippet");
});

test("Ask Zico parses provider errors and only displays approved Worker guidance", () => {
  const responseParse = aiBetaJs.indexOf("await response.json()");
  const responseCheck = aiBetaJs.indexOf("if (!response.ok)", aiBetaJs.indexOf("async function submitMessage"));
  assert.ok(responseParse < responseCheck, "response JSON must be parsed before the non-2xx check");
  has(aiBetaJs, "safeAssistantErrorMessage");
  has(aiBetaJs, '"unsupported_language"');
  has(aiBetaJs, '"translation_unavailable"');

  const safeMessage = extractFunction(aiBetaJs, "safeAssistantErrorMessage", {
    translate: () => "generic",
  });
  assert.equal(safeMessage({ error: "unsupported_language", message: "اكتب بالعربي أو الإنجليزي" }), "اكتب بالعربي أو الإنجليزي");
  assert.equal(safeMessage({ error: "translation_unavailable", message: "حاول تاني" }), "حاول تاني");
  assert.equal(safeMessage({ error: "internal_error", message: "secret detail" }), "generic");
  assert.equal(safeMessage({ error: "unsupported_language", message: "" }), "generic");
});

test("Ask Zico feedback localization keeps structured copy and owns localized form status UI", () => {
  has(askZicoPagePhp, "ai-beta-feedback-localized-copy");
  has(askZicoPagePhp, 'data-ai-beta-i18n="feedbackIntro"');
  has(askZicoPagePhp, 'data-ai-beta-i18n="feedbackLike"');
  has(askZicoPagePhp, 'data-ai-beta-i18n="feedbackImprove"');
  has(aiBetaCss, ".ai-beta-feedback-localized-copy");
  has(aiBetaCss, ".ai-beta-page-feedback > .container:not(.ai-beta-feedback-localized-copy) .lead");
  lacks(aiBetaJs, "feedbackIntro.textContent");
  lacks(aiBetaJs, "notification.replaceChildren");
  has(aiBetaJs, "handleAskZicoFeedbackSubmit");
  has(aiBetaJs, "renderContactStatus");
  for (const key of ["contactValidationName", "contactValidationEmail", "contactValidationMessage", "contactSending", "contactSuccess", "contactFailed"]) {
    has(aiBetaJs, key + ":");
    has(aiBetaJs, 'translate("' + key + '"');
  }
});

test("Ask Zico localizes only quota-owned search and library actions", () => {
  has(aiBetaJs, "localizedQuotaActionLabel");
  has(aiBetaJs, 'renderSuggestedActions(quotaFallbackActions(data), { quota: true })');
  has(aiBetaJs, "new URL(action.url, window.location.origin)");
  const browserWindow = { location: { origin: "https://madraset-elshamamsa.com" } };
  const quotaActionLocaleKey = extractFunction(aiBetaJs, "quotaActionLocaleKey", { window: browserWindow });
  const label = extractFunction(aiBetaJs, "localizedQuotaActionLabel", {
    translate: (key) => ({ searchSite: "Search", libraries: "Libraries" })[key],
    quotaActionLocaleKey,
  });
  assert.equal(label({ url: "/search.php", label: "بحث في الموقع" }), "Search");
  assert.equal(label({ url: "/#categoriesSection", label: "المكتبات" }), "Libraries");
  assert.equal(label({ url: "https://madraset-elshamamsa.com/search.php?q=mark", label: "بحث في الموقع" }), "Search");
  assert.equal(label({ url: "https://madraset-elshamamsa.com/#categoriesSection", label: "المكتبات" }), "Libraries");
  assert.equal(label({ url: "https://example.test/search.php", label: "بحث خارجي" }), "بحث خارجي");
  assert.equal(label({ url: "/articles/saint.php", label: "القديس مارمرقس" }), "القديس مارمرقس");
});

test("Ask Zico server-localizes visible shared contact controls before English first paint", () => {
  has(askZicoPagePhp, "function assistant_localize_contact_html");
  has(askZicoPagePhp, "ob_start()");
  has(askZicoPagePhp, "ob_get_clean()");
  has(askZicoPagePhp, "assistant_localize_contact_html($assistantContactHtml, $assistantCopy)");
  for (const [key, english] of [
    ["contactName", "Name"],
    ["contactMessage", "Message"],
    ["contactSend", "Send"],
    ["contactNotifications", "Want to hear about new content?"],
    ["contactNotificationsLink", "Subscribe to notifications here"],
  ]) {
    has(askZicoPagePhp, "'" + key + "' => '" + english + "'");
    has(askZicoPagePhp, "$copy['" + key + "']");
  }
  has(askZicoPagePhp, '<i class="fas fa-user me-1"></i>');
  has(askZicoPagePhp, 'class="fas fa-pencil-alt me-1"');
});

test("saved locale preference executes for both AR and EN", () => {
  const config = { locale: "en" };
  const normalizeLocale = extractFunction(aiBetaJs, "normalizeLocale");
  const readWith = (saved) => extractFunction(aiBetaJs, "readLocalePreference", {
    config,
    normalizeLocale,
    localePreferenceKey: "locale-key",
    localStorage: { getItem: () => saved },
  })();
  assert.equal(readWith("ar"), "ar");
  assert.equal(readWith("en"), "en");
  assert.equal(readWith("fr"), "en");

  const writes = [];
  const persistLocalePreference = extractFunction(aiBetaJs, "persistLocalePreference", {
    localePreferenceKey: "locale-key",
    localStorage: { setItem: (key, value) => writes.push([key, value]) },
    normalizeLocale,
  });
  persistLocalePreference("ar");
  persistLocalePreference("en");
  assert.deepEqual(writes, [["locale-key", "ar"], ["locale-key", "en"]]);
  has(aiBetaJs, "persistLocalePreference(locale)");
});

test("locale helpers execute lang, dir, request-locale, and citation-preservation contracts", () => {
  const normalizeLocale = extractFunction(aiBetaJs, "normalizeLocale");
  const localeDirection = extractFunction(aiBetaJs, "localeDirection", { normalizeLocale });
  assert.equal(normalizeLocale("en"), "en");
  assert.equal(normalizeLocale("ar"), "ar");
  assert.equal(normalizeLocale("fr"), "ar");
  assert.equal(localeDirection("en"), "ltr");
  assert.equal(localeDirection("ar"), "rtl");

  const buildMessageRequestPayload = extractFunction(aiBetaJs, "buildMessageRequestPayload");
  const payload = buildMessageRequestPayload({ sessionId: "s", conversationId: "c", message: "Hello", locale: "en", pageUrl: "/ask", pageTitle: "Ask" });
  assert.equal(payload.locale, "en");

  const sanitizeStoredCitations = extractFunction(aiBetaJs, "sanitizeStoredCitations", { translate: () => "Source" });
  const citation = { title: "مارمرقس", snippet: "نص عربي", url: "https://example.test/ar" };
  assert.deepEqual(sanitizeStoredCitations([citation]), [citation]);
});

test("weighted Accept-Language negotiation is table-driven when PHP is available", (t) => {
  const cases = [
    ["en-US,en;q=0.9,ar;q=0.8", "en"],
    ["en;q=0.4, ar-EG;q=0.9", "ar"],
    ["fr-FR, en;q=0.7", "en"],
    ["fr-FR, *;q=0.8", "ar"],
    ["en;q=0, ar;q=0.5", "ar"],
    ["en;q=0.8, ar;q=0.8", "en"],
    ["ar;q=0.8, en;q=0.8", "ar"],
  ];
  const declaration = extractDeclaration(askZicoPagePhp, "assistant_negotiate_locale");
  const code = declaration + '; $cases = json_decode(base64_decode($argv[1]), true); foreach ($cases as $case) { echo assistant_negotiate_locale($case[0]) . "\\n"; }';
  const result = spawnSync("php", ["-r", code, Buffer.from(JSON.stringify(cases)).toString("base64")], { encoding: "utf8" });
  if (result.error && result.error.code === "ENOENT") {
    t.skip("PHP CLI is not installed in this workspace");
    return;
  }
  assert.equal(result.status, 0, result.stderr);
  assert.deepEqual(result.stdout.trim().split(/\r?\n/), cases.map((item) => item[1]));
});

test("dynamic UI-only messages carry locale refresh markers", () => {
  has(aiBetaJs, "refreshLocalizedDynamicUi");
  has(aiBetaJs, "aiBetaLocaleMessageKey");
  has(aiBetaJs, "aiBetaLocaleActionKey");
  has(aiBetaJs, "aiBetaTimestamp");
  has(aiBetaJs, "aiBetaContactStatus");
});

test("Ask Zico proxy only forwards supported UI locales and never accepts retrieval overrides", () => {
  has(askZicoMessagePhp, "in_array($value, ['ar', 'en'], true)");
  lacks(askZicoMessagePhp, "retrieval_query");
});
