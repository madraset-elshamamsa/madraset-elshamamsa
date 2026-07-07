(function () {
  const config = window.MadrasetAssistantBeta || {};
  const messageEndpoint = String(config.messageEndpoint || "/chatbot/ai-beta-message.php");
  const maxMessageChars = Number(config.maxMessageChars) || 400;
  let userId = normalizeUserId(config.userId);
  let userIdPromise = null;
  const thread = document.getElementById("aiBetaThread");
  const form = document.getElementById("aiBetaForm");
  const input = document.getElementById("aiBetaInput");
  const soundToggle = document.getElementById("aiBetaSoundToggle");
  const characterCounter = document.getElementById("aiBetaCharacterCounter");
  const pageView = document.getElementById("aiBetaPageView");
  const chatView = document.getElementById("aiBetaChatView");
  const startChatButton = document.getElementById("aiBetaStartChat");
  const closeChatButton = document.getElementById("aiBetaCloseChat");
  const pageFeedback = document.getElementById("ai-beta-page-feedback");
  const soundPreferenceKey = "madraset-assistant-sound-enabled";
  const betaViewPreferenceKey = "madraset-assistant-beta-view";
  const defaultPlaceholder = input ? input.getAttribute("placeholder") || "" : "";

  if (!thread || !form || !input) {
    return;
  }

  const sessionId = getOrCreateSessionId();
  const conversationId = getOrCreateConversationId();
  const assistantDeviceId = getOrCreateDeviceId();
  let lastResponse = null;
  let activeFollowUp = null;
  let followUpBanner = null;
  let quotaBanner = null;
  let quotaLocked = false;
  let quotaWelcomeShown = false;
  let soundEnabled = readSoundPreference();
  let audioContext = null;
  let isSending = false;

  initializeFollowUpBanner();
  initializeSoundToggle();
  initializeViewToggle();
  initializeInlineFeedbackForm();
  initializeQuotaBanner();
  void initializeQuotaStatus();

  form.addEventListener("submit", function (event) {
    event.preventDefault();
    void submitMessage();
  });

  input.maxLength = maxMessageChars;
  input.addEventListener("input", function () {
    syncInputHeight();
    updateCharacterCounter();
  });
  updateCharacterCounter();

  input.addEventListener("keydown", function (event) {
    if (event.key === "Enter" && !event.shiftKey && window.innerWidth >= 760) {
      event.preventDefault();
      void submitMessage();
    }
  });

  async function submitMessage() {
    const message = input.value.trim();
    if (!message || isSending || quotaLocked) {
      return;
    }

    if (!messageEndpoint) {
      appendAssistantError("فيه مشكلة في ال settings.");
      return;
    }

    if (message.length > maxMessageChars) {
      appendAssistantError("الرسالة أطول من الحد المسموح. من فضلك اختصرها شوية.");
      return;
    }

    const followUpForRequest = activeFollowUp;

    isSending = true;
    setFormDisabled(true);
    appendUserMessage(message);
    playAssistantCue("send");
    input.value = "";
    syncInputHeight();
    updateCharacterCounter();
    scrollThreadIntoViewOnSubmit();
    const loadingMessage = appendLoadingMessage();

    try {
      const resolvedUserId = await getResolvedUserId();
      const response = await fetch(messageEndpoint, {
        method: "POST",
        credentials: "same-origin",
        headers: {
          "content-type": "application/json",
        },
        body: JSON.stringify({
          session_id: sessionId,
          conversation_id: conversationId,
          assistant_device_id: assistantDeviceId,
          user_id: resolvedUserId,
          message: message,
          ...(followUpForRequest ? { follow_up: followUpForRequest } : {}),
          page_context: {
            url: window.location.href,
            title: document.title,
          },
          locale: "ar",
        }),
      });

      if (!response.ok) {
        throw new Error("message_request_failed");
      }

      const data = await response.json();
      lastResponse = data;
      loadingMessage.remove();
      clearFollowUpContext();
      await appendAssistantResponse(data, message);
      applyQuotaState(data, { initial: false });
      playAssistantCue("receive");
    } catch (_error) {
      loadingMessage.remove();
      appendAssistantError("معلش حصلت مشكلة، جرّب تاني كمان شوية و اتأكد إنك واصل بالإنترنت.");
      playAssistantCue("error");
    } finally {
      isSending = false;
      setFormDisabled(false);
      if (!quotaLocked) {
        input.focus();
      }
    }
  }

  async function getResolvedUserId() {
    if (!userIdPromise) {
      userIdPromise = fetchRuntimeUserId();
    }

    try {
      const runtimeUserId = await userIdPromise;
      if (runtimeUserId) {
        userId = runtimeUserId;
      }
    } catch (_error) {
      userIdPromise = null;
    }

    return userId;
  }

  async function fetchRuntimeUserId() {
    const response = await fetch("/api/index.php/users?t=" + Date.now(), {
      method: "GET",
      cache: "no-store",
      credentials: "include",
      headers: {
        "content-type": "application/json",
      },
    });

    if (!response.ok) {
      return null;
    }

    const data = await response.json();
    if (!data || data.isLoggedIn !== true) {
      return null;
    }

    return normalizeUserId(data.UserID || data.user_id);
  }

  function initializeQuotaBanner() {
    quotaBanner = createElement("div", "ai-beta-quota-status");
    quotaBanner.setAttribute("aria-live", "polite");
    quotaBanner.hidden = true;
    form.parentNode.insertBefore(quotaBanner, form);
  }

  async function initializeQuotaStatus() {
    if (!messageEndpoint) {
      return;
    }

    try {
      const resolvedUserId = await getResolvedUserId();
      const response = await fetch(messageEndpoint, {
        method: "POST",
        credentials: "same-origin",
        headers: {
          "content-type": "application/json",
        },
        body: JSON.stringify({
          request_type: "quota_status",
          session_id: sessionId,
          assistant_device_id: assistantDeviceId,
          user_id: resolvedUserId,
        }),
      });

      if (!response.ok) {
        return;
      }

      const data = await response.json();
      applyQuotaState(data, { initial: true });
    } catch (_error) {
      // Fail open: quota status is helpful UX, but the chat should remain usable if the status check fails.
    }
  }

  function applyQuotaState(data, options) {
    const quota = data && data.quota ? data.quota : null;
    updateQuotaBanner(quota);

    if (isQuotaBlocked(data)) {
      lockQuotaComposer();
      if (options && options.initial) {
        appendQuotaLockedWelcome(data);
      }
      return;
    }

    if (isQuotaExhausted(quota)) {
      appendQuotaLockedWelcome(data);
      lockQuotaComposer();
    }
  }

  function updateQuotaBanner(quota) {
    if (!quotaBanner) {
      return;
    }

    const window = quota && quota.device_daily;
    if (!window || !isFiniteNumber(window.limit)) {
      quotaBanner.hidden = true;
      quotaBanner.textContent = "";
      return;
    }

    const remaining = Math.max(0, Number(window.remaining) || 0);
    const limit = Math.max(0, Number(window.limit) || 0);
    quotaBanner.hidden = false;
    quotaBanner.classList.toggle("is-empty", remaining <= 0);
    quotaBanner.textContent = "فاضل " + remaining + " من " + limit + " أسئلة النهاردة";
  }

  function lockQuotaComposer() {
    quotaLocked = true;
    clearFollowUpContext();
    input.value = "";
    input.setAttribute("placeholder", "استخدم بحث الموقع لحد ما يتجدد الحد اليومي");
    syncInputHeight();
    updateCharacterCounter();
    setFormDisabled(false);
  }

  function appendQuotaLockedWelcome(data) {
    if (quotaWelcomeShown) {
      return;
    }
    quotaWelcomeShown = true;

    const article = createElement("article", "ai-beta-message ai-beta-message-assistant ai-beta-message-quota");
    const body = createElement("div", "ai-beta-message-body");
    const answer = createElement("div", "ai-beta-typed-answer");
    answer.appendChild(renderMarkdown("وصلت للحد اليومي للأسئلة. تقدر تستخدم بحث الموقع أو ترجع للمكتبات لغاية بكرة."));
    body.appendChild(answer);
    body.appendChild(renderSuggestedActions(quotaFallbackActions(data)));
    article.appendChild(body);
    appendToThread(article);
  }

  function quotaFallbackActions(data) {
    const actions = Array.isArray(data && data.suggested_actions) ? data.suggested_actions : [];
    if (actions.length) {
      return actions;
    }
    return [
      { type: "navigate_to_url", label: "بحث في الموقع", url: "/search.php" },
      { type: "navigate_to_url", label: "المكتبات", url: "/#categoriesSection" },
    ];
  }

  function isQuotaBlocked(data) {
    if (!data) {
      return false;
    }
    return data.assistant_available === false || Boolean(data.quota && data.quota.block_reason);
  }

  function isQuotaExhausted(quota) {
    if (!quota || quota.exempt) {
      return false;
    }
    return [quota.device_daily, quota.global_daily, quota.global_monthly, quota.monthly_budget].some(function (window) {
      return window && isFiniteNumber(window.limit) && Number(window.remaining) <= 0;
    });
  }

  function isFiniteNumber(value) {
    return typeof value === "number" && Number.isFinite(value);
  }


  function scrollThreadIntoViewOnSubmit() {
    if (typeof thread.scrollIntoView !== "function") {
      return;
    }

    window.setTimeout(function () {
      thread.scrollIntoView({ behavior: prefersReducedMotion() ? "auto" : "smooth", block: "start" });
    }, 0);
  }

  function syncInputHeight() {
    input.style.height = "auto";
    input.style.height = Math.min(input.scrollHeight, 160) + "px";
  }


  function initializeViewToggle() {
    if (!pageView || !chatView) {
      return;
    }

    applyBetaView(readBetaViewPreference(), { persist: false });

    if (startChatButton) {
      startChatButton.addEventListener("click", function () {
        applyBetaView("chat", { focusInput: true, persist: true });
      });
    }

    if (closeChatButton) {
      closeChatButton.addEventListener("click", function () {
        applyBetaView("page", { persist: true });
      });
    }

    document.querySelectorAll("[data-ai-beta-open-feedback]").forEach(function (link) {
      link.addEventListener("click", function (event) {
        event.preventDefault();
        applyBetaView("page", { persist: true, scrollFeedback: true });
      });
    });
  }

  function applyBetaView(view, options) {
    const normalizedView = view === "chat" ? "chat" : "page";
    const isChatView = normalizedView === "chat";
    const settings = options || {};

    pageView.hidden = isChatView;
    chatView.hidden = !isChatView;
    document.body.classList.toggle("ai-beta-view-chat", isChatView);
    document.body.classList.toggle("ai-beta-view-page", !isChatView);

    if (isChatView) {
      document.body.classList.remove("show-chatbot");
    }

    if (settings.persist !== false) {
      storeBetaViewPreference(normalizedView);
    }

    if (isChatView && settings.focusInput) {
      window.setTimeout(function () {
        input.focus();
      }, 80);
    }

    if (!isChatView && settings.scrollFeedback && pageFeedback) {
      window.setTimeout(function () {
        pageFeedback.scrollIntoView({ behavior: prefersReducedMotion() ? "auto" : "smooth", block: "start" });
        const message = document.getElementById("form-contact-message");
        if (message) {
          message.focus({ preventScroll: true });
        }
      }, 80);
    }
  }

  function readBetaViewPreference() {
    try {
      return localStorage.getItem(betaViewPreferenceKey) === "chat" ? "chat" : "page";
    } catch (_error) {
      return "page";
    }
  }

  function storeBetaViewPreference(value) {
    try {
      localStorage.setItem(betaViewPreferenceKey, value === "chat" ? "chat" : "page");
    } catch (_error) {
      // View persistence is optional; ignore storage failures.
    }
  }

  function initializeInlineFeedbackForm() {
    const subject = document.getElementById("form-contact-subject");
    if (subject) {
      subject.value = "AI chat feedback";
    }
  }

  function initializeSoundToggle() {
    if (!soundToggle) {
      return;
    }

    updateSoundToggle();
    soundToggle.addEventListener("click", function () {
      soundEnabled = !soundEnabled;
      storeSoundPreference(soundEnabled);
      updateSoundToggle();
      if (soundEnabled) {
        playAssistantCue("enable");
      }
    });
  }

  function updateSoundToggle() {
    if (!soundToggle) {
      return;
    }

    soundToggle.setAttribute("aria-pressed", soundEnabled ? "true" : "false");
    soundToggle.setAttribute("aria-label", soundEnabled ? "إيقاف الصوت" : "تشغيل الصوت");
    soundToggle.innerHTML = soundEnabled
      ? '<i class="fas fa-volume-up" aria-hidden="true"></i><span>الصوت شغال</span>'
      : '<i class="fas fa-volume-mute" aria-hidden="true"></i><span>الصوت مقفول</span>';
  }

  function readSoundPreference() {
    try {
      return localStorage.getItem(soundPreferenceKey) === "1";
    } catch (_error) {
      return false;
    }
  }

  function storeSoundPreference(value) {
    try {
      localStorage.setItem(soundPreferenceKey, value ? "1" : "0");
    } catch (_error) {
      // Sound is optional; ignore storage failures.
    }
  }

  function playAssistantCue(type) {
    if (!soundEnabled) {
      return;
    }

    const AudioCtor = window.AudioContext || window.webkitAudioContext;
    if (!AudioCtor) {
      return;
    }

    try {
      if (!audioContext) {
        audioContext = new AudioCtor();
      }

      const now = audioContext.currentTime;
      const oscillator = audioContext.createOscillator();
      const gain = audioContext.createGain();
      const frequency = type === "error" ? 180 : type === "receive" ? 520 : 420;
      const duration = type === "error" ? 0.16 : 0.08;

      oscillator.type = "sine";
      oscillator.frequency.setValueAtTime(frequency, now);
      gain.gain.setValueAtTime(0.0001, now);
      gain.gain.exponentialRampToValueAtTime(0.035, now + 0.01);
      gain.gain.exponentialRampToValueAtTime(0.0001, now + duration);
      oscillator.connect(gain).connect(audioContext.destination);
      oscillator.start(now);
      oscillator.stop(now + duration + 0.02);
    } catch (_error) {
      // Keep chat usable if audio is blocked by the browser.
    }
  }
  function updateCharacterCounter() {
    if (!characterCounter) {
      return;
    }
    const remaining = Math.max(0, maxMessageChars - input.value.length);
    const usageRatio = maxMessageChars > 0 ? input.value.length / maxMessageChars : 0;
    characterCounter.hidden = usageRatio <= 0.75 && remaining > 0;
    characterCounter.textContent = "فاضل " + remaining + " من " + maxMessageChars + " حرف";
    characterCounter.classList.toggle("is-over-limit", remaining <= 0);
  }

  function normalizeUserId(value) {
    if (value === null || value === undefined) {
      return null;
    }

    const normalized = String(value).trim();
    return normalized ? normalized : null;
  }

  function appendUserMessage(message) {
    const article = createElement("article", "ai-beta-message ai-beta-message-user");
    const body = createElement("div", "ai-beta-message-body");
    body.textContent = message;
    article.appendChild(body);
    appendToThread(article);
  }

  function appendLoadingMessage() {
    const article = createElement("article", "ai-beta-message ai-beta-message-assistant ai-beta-loading");
    const body = createElement("div", "ai-beta-message-body");
    body.innerHTML = "<span></span><span></span><span></span>";
    article.appendChild(body);
    appendToThread(article);
    return article;
  }

  async function appendAssistantResponse(data, userMessage) {
    const article = createElement("article", "ai-beta-message ai-beta-message-assistant");
    const body = createElement("div", "ai-beta-message-body");
    const answerContainer = createElement("div", "ai-beta-typed-answer");
    const answer = typeof data.answer === "string" && data.answer.trim()
      ? data.answer
      : "مش لاقي في المصادر المتاحة إجابة مؤكدة على السؤال ده. الأفضل تراجع صفحة المصدر أو تسأل خادم مختص عشان المعلومة تكون دقيقة.";

    body.appendChild(answerContainer);
    article.appendChild(body);
    appendToThread(article);
    await typeAssistantAnswer(answerContainer, answer);

    if (Array.isArray(data.citations) && data.citations.length > 0) {
      body.appendChild(renderCitations(data.citations));
    }

    if (Array.isArray(data.suggested_actions) && data.suggested_actions.length > 0) {
      body.appendChild(renderSuggestedActions(data.suggested_actions));
    }

    body.appendChild(renderFollowUpControls(data, userMessage, answer));
    body.appendChild(renderFeedbackControls(data));
    scrollThreadToBottom();
  }

  function appendAssistantError(message) {
    const article = createElement("article", "ai-beta-message ai-beta-message-assistant ai-beta-message-error");
    const body = createElement("div", "ai-beta-message-body");
    body.textContent = message;
    article.appendChild(body);
    appendToThread(article);
  }

  function renderMarkdown(markdown) {
    const fragment = document.createDocumentFragment();
    const lines = markdown.split(/\r?\n/);
    let list = null;

    lines.forEach(function (rawLine) {
      const line = rawLine.trim();
      if (!line) {
        list = null;
        return;
      }

      if (/^[-*]\s+/.test(line)) {
        if (!list) {
          list = document.createElement("ul");
          list.className = "ai-beta-answer-list";
          fragment.appendChild(list);
        }
        const item = document.createElement("li");
        item.innerHTML = formatInlineMarkdown(line.replace(/^[-*]\s+/, ""));
        list.appendChild(item);
        return;
      }

      list = null;
      const paragraph = document.createElement("p");
      paragraph.innerHTML = formatInlineMarkdown(line);
      fragment.appendChild(paragraph);
    });

    return fragment;
  }

  function renderCitations(citations) {
    const section = createElement("section", "ai-beta-citations");
    const title = createElement("h2", "");
    title.textContent = "المصادر";
    section.appendChild(title);

    citations.slice(0, 4).forEach(function (citation) {
      if (!citation || !citation.url) {
        return;
      }

      const link = createElement("a", "ai-beta-citation");
      link.href = citation.url;
      link.target = "_blank";
      link.rel = "noopener";

      const label = createElement("strong", "");
      label.textContent = citation.title || "مصدر";
      link.appendChild(label);

      if (citation.snippet) {
        const snippet = createElement("span", "");
        snippet.textContent = citation.snippet;
        link.appendChild(snippet);
      }

      section.appendChild(link);
    });

    return section;
  }

  function renderSuggestedActions(actions) {
    const section = createElement("section", "ai-beta-suggested");
    actions.slice(0, 3).forEach(function (action) {
      if (!action || action.type !== "navigate_to_url" || !action.url) {
        return;
      }

      const link = createElement("a", "ai-beta-suggested-link");
      link.href = action.url;
      link.target = "_blank";
      link.rel = "noopener";
      link.textContent = action.label || "افتح المصدر";
      section.appendChild(link);
    });
    return section;
  }

  function initializeFollowUpBanner() {
    followUpBanner = createElement("div", "ai-beta-follow-up-context");
    followUpBanner.setAttribute("aria-live", "polite");
    followUpBanner.hidden = true;

    const text = createElement("span", "ai-beta-follow-up-text");
    followUpBanner.appendChild(text);

    const clearButton = document.createElement("button");
    clearButton.type = "button";
    clearButton.className = "ai-beta-follow-up-clear";
    clearButton.setAttribute("aria-label", "إلغاء المتابعة");
    clearButton.innerHTML = '<i class="fas fa-times" aria-hidden="true"></i><span>سؤال جديد</span>';
    clearButton.addEventListener("click", clearFollowUpContext);
    followUpBanner.appendChild(clearButton);

    form.parentNode.insertBefore(followUpBanner, form);
  }

  function renderFollowUpControls(data, userMessage, answer) {
    const controls = createElement("div", "ai-beta-answer-actions");
    const reply = document.createElement("button");
    reply.type = "button";
    reply.className = "ai-beta-follow-up-button";
    reply.innerHTML = '<i class="fas fa-reply" aria-hidden="true"></i><span>متابعة على الإجابة دي</span>';
    reply.addEventListener("click", function () {
      setFollowUpContext(data, userMessage, answer);
    });
    controls.appendChild(reply);
    return controls;
  }

  function setFollowUpContext(data, userMessage, answer) {
    const messageId = typeof data.message_id === "string" ? data.message_id : null;
    if (!messageId) {
      return;
    }

    activeFollowUp = {
      parent_message_id: messageId,
      previous_user_message: String(userMessage || "").trim(),
      previous_assistant_answer: String(answer || "").trim(),
      previous_cited_chunk_ids: citedChunkIdsFromResponse(data),
    };

    updateFollowUpBanner();
    input.focus();
  }

  function clearFollowUpContext() {
    activeFollowUp = null;
    updateFollowUpBanner();
  }

  function updateFollowUpBanner() {
    if (!followUpBanner) {
      return;
    }

    if (!activeFollowUp) {
      followUpBanner.hidden = true;
      input.setAttribute("placeholder", defaultPlaceholder);
      return;
    }

    const label = followUpBanner.querySelector(".ai-beta-follow-up-text");
    if (label) {
      label.textContent = "متابعة على الإجابة السابقة";
    }
    followUpBanner.hidden = false;
    input.setAttribute("placeholder", "اكتب سؤالك كمتابعة للإجابة اللي فاتت...");
  }

  function citedChunkIdsFromResponse(data) {
    const chunks = Array.isArray(data.retrieved_chunks) ? data.retrieved_chunks : [];
    const citationUrls = new Set(
      (Array.isArray(data.citations) ? data.citations : [])
        .map(function (citation) { return citation && citation.url; })
        .filter(function (url) { return typeof url === "string" && url.trim(); })
    );

    if (!citationUrls.size) {
      return [];
    }

    return uniqueStrings(chunks
      .filter(function (chunk) { return chunk && citationUrls.has(chunk.url); })
      .map(function (chunk) { return chunk.chunk_id; }));
  }

  function renderFeedbackControls(data) {
    const controls = createElement("div", "ai-beta-feedback");
    controls.setAttribute("aria-label", "تقييم الإجابة");

    const up = createFeedbackButton("up", "إجابة مفيدة", "fas fa-thumbs-up", data);
    const down = createFeedbackButton("down", "إجابة غير مفيدة", "fas fa-thumbs-down", data);
    controls.appendChild(up);
    controls.appendChild(down);
    return controls;
  }

  function createFeedbackButton(rating, label, iconClass, data) {
    const button = document.createElement("button");
    button.type = "button";
    button.className = "ai-beta-feedback-button";
    button.setAttribute("aria-label", label);
    button.innerHTML = '<i class="' + iconClass + '" aria-hidden="true"></i>';
    button.addEventListener("click", function () {
      void sendFeedback(button, rating, data);
    });
    return button;
  }

  async function sendFeedback(button, rating, data) {
    if (!lastResponse || button.disabled) {
      return;
    }

    const controls = button.closest(".ai-beta-feedback");
    const buttons = controls ? Array.from(controls.querySelectorAll("button")) : [button];
    buttons.forEach(function (item) {
      item.disabled = true;
      item.classList.toggle("is-selected", item === button);
    });

    try {
      const chunks = Array.isArray(data.retrieved_chunks) ? data.retrieved_chunks : [];
      const citations = Array.isArray(data.citations) ? data.citations : [];
      const response = await fetch(messageEndpoint, {
        method: "POST",
        credentials: "same-origin",
        headers: {
          "content-type": "application/json",
        },
        body: JSON.stringify({
          request_type: "feedback",
          session_id: sessionId,
          message_id: data.message_id,
          conversation_id: data.conversation_id || conversationId,
          rating: rating,
          confidence: data.confidence,
          doc_ids: uniqueStrings(chunks.map(function (chunk) { return chunk.doc_id; })),
          chunk_ids: uniqueStrings(chunks.map(function (chunk) { return chunk.chunk_id; })),
          citation_urls: uniqueStrings(citations.map(function (citation) { return citation.url; })),
          created_at: new Date().toISOString(),
        }),
      });

      if (!response.ok) {
        throw new Error("feedback_failed");
      }

      const saved = createElement("span", "ai-beta-feedback-status");
      saved.textContent = "اتسجل التقييم";
      controls.appendChild(saved);
    } catch (_error) {
      buttons.forEach(function (item) {
        item.disabled = false;
        item.classList.remove("is-selected");
      });
      const failed = createElement("span", "ai-beta-feedback-status is-error");
      failed.textContent = "التقييم متسجلش";
      controls.appendChild(failed);
    }
  }

  async function typeAssistantAnswer(container, markdown) {
    if (prefersReducedMotion() || markdown.length > 4500) {
      container.appendChild(renderMarkdown(markdown));
      return;
    }

    container.classList.add("is-typing");
    const lines = markdown.split(/\r?\n/);
    let list = null;

    for (const rawLine of lines) {
      const line = rawLine.trim();
      if (!line) {
        list = null;
        continue;
      }

      if (/^[-*]\s+/.test(line)) {
        if (!list) {
          list = document.createElement("ul");
          list.className = "ai-beta-answer-list";
          container.appendChild(list);
        }
        const item = document.createElement("li");
        list.appendChild(item);
        await typeTextInto(item, line.replace(/^[-*]\s+/, ""));
        continue;
      }

      list = null;
      const paragraph = document.createElement("p");
      container.appendChild(paragraph);
      await typeTextInto(paragraph, line);
    }

    container.classList.remove("is-typing");
    container.replaceChildren(renderMarkdown(markdown));
  }

  async function typeTextInto(element, text) {
    const tokens = text.match(/\S+\s*/g) || [text];
    let rendered = "";

    for (let index = 0; index < tokens.length;) {
      const groupSize = pickTypingGroupSize(tokens, index);
      const group = tokens.slice(index, index + groupSize).join("");
      rendered += group;
      element.textContent = rendered;
      index += groupSize;
      scrollThreadToBottom();
      await sleep(getTypingDelay(group, index >= tokens.length));
    }
  }

  function pickTypingGroupSize(tokens, index) {
    const remaining = tokens.length - index;
    const current = tokens[index] || "";

    if (remaining <= 1 || /[.!?؟،:؛]\s*$/.test(current)) {
      return 1;
    }

    return Math.min(remaining, current.length <= 3 ? 2 : 1);
  }

  function getTypingDelay(chunk, isLastChunk) {
    if (isLastChunk) {
      return 0;
    }

    if (/[.!?؟]\s*$/.test(chunk)) {
      return 150;
    }

    if (/[،:؛]\s*$/.test(chunk)) {
      return 95;
    }

    return chunk.length <= 8 ? 48 : 62;
  }

  function formatInlineMarkdown(value) {
    return escapeHtml(value).replace(/\*\*(.+?)\*\*/g, "<strong>$1</strong>");
  }

  function escapeHtml(value) {
    return String(value)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }

  function createElement(tag, className) {
    const element = document.createElement(tag);
    if (className) {
      element.className = className;
    }
    return element;
  }

  function appendToThread(element) {
    thread.appendChild(element);
    scrollThreadToBottom();
  }

  function scrollThreadToBottom() {
    thread.scrollTo({ top: thread.scrollHeight, behavior: "smooth" });
  }

  function sleep(milliseconds) {
    return new Promise(function (resolve) {
      window.setTimeout(resolve, milliseconds);
    });
  }

  function prefersReducedMotion() {
    return window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  }

  function setFormDisabled(disabled) {
    const locked = disabled || quotaLocked;
    input.disabled = locked;
    const button = form.querySelector("button");
    if (button) {
      button.disabled = locked;
    }
    form.classList.toggle("is-quota-locked", quotaLocked);
  }

  function getOrCreateSessionId() {
    return getOrCreateStoredId("madraset-assistant-session-id");
  }

  function getOrCreateConversationId() {
    return getOrCreateStoredId("madraset-assistant-conversation-id");
  }

  function getOrCreateDeviceId() {
    return getOrCreateStoredId("madraset-assistant-device-id");
  }

  function getOrCreateStoredId(key) {
    try {
      const existing = localStorage.getItem(key);
      if (existing) {
        return existing;
      }
      const value = crypto.randomUUID ? crypto.randomUUID() : String(Date.now());
      localStorage.setItem(key, value);
      return value;
    } catch (_error) {
      return crypto.randomUUID ? crypto.randomUUID() : String(Date.now());
    }
  }

  function uniqueStrings(values) {
    return Array.from(new Set(values.filter(function (value) {
      return typeof value === "string" && value.trim();
    })));
  }
}());
