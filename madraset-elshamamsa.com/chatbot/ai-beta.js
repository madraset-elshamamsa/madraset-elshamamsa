(function () {
  const config = window.MadrasetAssistantBeta || {};
  const messageEndpoint = String(config.messageEndpoint || "/chatbot/ask-zico-message.php");
  const maxMessageChars = Number(config.maxMessageChars) || 400;
  const turnstileSiteKey = String(config.turnstileSiteKey || "");
  const localePreferenceKey = "madraset-ask-zico-locale";
  const configuredMessages = config.messages && typeof config.messages === "object" ? config.messages : {};
  const uiMessages = {
    ar: {
      ...(configuredMessages.ar || {}),
      settingsError: "فيه مشكلة في الإعدادات.",
      messageTooShort: "اكتب سؤالاً يحتوي على حرفين أو رقمين على الأقل.",
      messageTooLong: "الرسالة أطول من الحد المسموح. من فضلك اختصرها شوية.",
      networkError: "معلش حصلت مشكلة. جرّب تاني كمان شوية واتأكد إنك متصل بالإنترنت.",
      historyConfirmClear: "مسح كل محادثات Ask Zico المحفوظة على الجهاز ده؟",
      historyFallbackTitle: "سؤال قديم",
      historyDelete: "مسح السؤال",
      historyNow: "دلوقتي",
      historyAgo: "من {amount} {unit}",
      quotaRemaining: "فاضل {remaining} من {limit} أسئلة النهاردة",
      quotaPlaceholder: "استخدم بحث الموقع لحد ما يتجدد الحد اليومي",
      quotaFallbackAnswer: "وصلت للحد المتاح من الأسئلة دلوقتي. تقدر تستخدم بحث الموقع لحد ما يتجدد الحد.",
      searchSite: "بحث في الموقع",
      libraries: "المكتبات",
      noGroundedAnswer: "مش لاقي في المصادر المتاحة إجابة مؤكدة على السؤال ده. الأفضل تراجع صفحة المصدر أو تسأل خادم مختص عشان المعلومة تكون دقيقة.",
      sourcesTitle: "المصادر",
      sourceFallback: "مصدر",
      openSource: "افتح المصدر",
      hymnPdf: "كلمات اللحن PDF",
      hymnMoreRecordings: "باقي التسجيلات",
      handoverMain: "ابعت سؤالي لخادم",
      handoverOption: "عايز رد من خادم؟",
      handoverIntro: "خادم من المدرسة هيشوف سؤالك ويرد عليك على الإيميل.",
      handoverQuestion: "سؤالك",
      handoverName: "الاسم",
      handoverEmail: "الإيميل",
      handoverSend: "ابعت السؤال",
      handoverCancel: "إلغاء",
      handoverIncomplete: "من فضلك اكتب سؤالك واسمك وإيميل صحيح.",
      handoverSending: "ببعت سؤالك...",
      handoverSent: "وصل! الرد هيجيلك على الإيميل.",
      handoverFailed: "معلش، السؤال ماتبعتش. جرّب تاني كمان شوية.",
      progressSearching: "بدوّر في مصادر الموقع...",
      progressWriting: "بجهّز الإجابة من المصادر...",
      progressSlow: "السؤال ده محتاج شوية وقت زيادة...",
      unansweredMessage: "مش لاقي إجابة مؤكدة على السؤال ده في مصادر الموقع. جرّب تكتب تفاصيل أكتر، أو دوّر في الموقع، أو اسأل خادم مختص.",
      pageTopicLabel: "بتسأل عن: {title}",
      pageTopicClear: "اسأل عن حاجة تانية",
      pageTopicSuffix: "(عن «{title}»)",
      pageTopicPlaceholder: "اكتب سؤالك عن الصفحة دي...",
      pageTopic_hymn_1: "بيتقال إمتى؟",
      pageTopic_hymn_2: "إيه معنى كلماته؟",
      pageTopic_bible_1: "بيتكلم عن إيه؟",
      pageTopic_bible_2: "أتعلّم منه إيه؟",
      pageTopic_article_1: "إيه أهم النقاط؟",
      pageTopic_article_2: "اشرحها لي ببساطة",
      pageTopic_verse_1: "معناها إيه؟",
      pageTopic_verse_2: "إيه التأمل عليها؟",
      pageTopic_lesson_1: "اشرحه لي ببساطة",
      pageTopic_lesson_2: "إيه أهم النقاط؟",
      pageTopic_seneksar_1: "مين قديسين اليوم ده؟",
      pageTopic_seneksar_2: "إيه اللي حصل في اليوم ده؟",
      followUpLatest: "متابعة على آخر إجابة",
      followUpAction: "متابعة على الإجابة دي",
      followUpCancel: "إلغاء المتابعة",
      followUpNewQuestion: "سؤال جديد",
      followUpIndependent: "السؤال الجديد مستقل، إلا لو كان رد قصير زي «اشرح أكتر». لو عايز تربطه بإجابة، اضغط متابعة على الإجابة دي.",
      followUpActive: "متابعة على الإجابة السابقة",
      followUpPlaceholder: "اكتب سؤالك كمتابعة للإجابة اللي فاتت...",
      feedbackLabel: "تقييم الإجابة",
      feedbackUseful: "إجابة مفيدة",
      feedbackNotUseful: "إجابة غير مفيدة",
      feedbackSaved: "اتسجل التقييم",
      feedbackFailed: "التقييم متسجلش",
      characterRemaining: "فاضل {remaining} من {limit} حرف",
      soundOn: "الصوت شغال",
      soundOff: "الصوت مقفول",
      soundEnable: "تشغيل الصوت",
      soundDisable: "إيقاف الصوت",
      contactTitle: "كلّمنا",
      contactName: "الاسم (ثنائي)",
      contactMessage: "الرسالة",
      contactSend: "ابعت",
      contactNotifications: "حابب يوصلك كل جديد؟",
      contactNotificationsLink: "اشترك في الإشعارات من هنا",
      contactValidationName: "من فضلك اكتب اسمك ثنائي.",
      contactValidationEmail: "من فضلك اكتب بريد إلكتروني صحيح.",
      contactValidationMessage: "من فضلك اكتب رسالة من 10 إلى 500 حرف.",
      contactSending: "بنبعت الرسالة...",
      contactSuccess: "شكراً ليك على رسالتك، هانرد عليك في أقرب وقت :)",
      contactFailed: "معلش حصلت مشكلة وماعرفناش نبعت الرسالة. حاول كمان شوية.",
    },
    en: {
      ...(configuredMessages.en || {}),
      settingsError: "There is a problem with the assistant settings.",
      messageTooShort: "Please enter at least two letters or digits.",
      messageTooLong: "Your message is over the allowed length. Please shorten it.",
      networkError: "Something went wrong. Try again shortly and check your internet connection.",
      historyConfirmClear: "Clear every Ask Zico chat saved on this device?",
      historyFallbackTitle: "Older question",
      historyDelete: "Delete question",
      historyNow: "Just now",
      historyAgo: "{amount} {unit} ago",
      quotaRemaining: "{remaining} of {limit} questions left today",
      quotaPlaceholder: "Use site search until your daily limit renews",
      quotaFallbackAnswer: "You have reached the available question limit. You can use site search until it renews.",
      searchSite: "Search the site",
      libraries: "Libraries",
      noGroundedAnswer: "I could not find a confirmed answer in the available sources. Review a source page or ask a knowledgeable servant for an accurate answer.",
      sourcesTitle: "Sources",
      sourceFallback: "Source",
      openSource: "Open source",
      hymnPdf: "Hymn lyrics PDF",
      hymnMoreRecordings: "More recordings",
      handoverMain: "Send my question to a servant",
      handoverOption: "Want a servant to reply?",
      handoverIntro: "A servant from the school will read your question and reply by email.",
      handoverQuestion: "Your question",
      handoverName: "Name",
      handoverEmail: "Email",
      handoverSend: "Send question",
      handoverCancel: "Cancel",
      handoverIncomplete: "Please enter your question, your name and a valid email.",
      handoverSending: "Sending your question...",
      handoverSent: "Sent! The reply will come to your email.",
      handoverFailed: "Your question was not sent. Please try again shortly.",
      progressSearching: "Searching the site sources...",
      progressWriting: "Preparing the answer from the sources...",
      progressSlow: "This one needs a little more time...",
      unansweredMessage: "I could not find a confirmed answer to this in the site sources. Try adding more detail, search the site, or ask a knowledgeable servant.",
      pageTopicLabel: "Asking about: {title}",
      pageTopicClear: "Ask about something else",
      pageTopicSuffix: "(about «{title}»)",
      pageTopicPlaceholder: "Write your question about this page...",
      pageTopic_hymn_1: "When is it sung?",
      pageTopic_hymn_2: "What do its words mean?",
      pageTopic_bible_1: "What is it about?",
      pageTopic_bible_2: "What can I learn from it?",
      pageTopic_article_1: "What are the main points?",
      pageTopic_article_2: "Explain it simply",
      pageTopic_verse_1: "What does it mean?",
      pageTopic_verse_2: "What is the reflection on it?",
      pageTopic_lesson_1: "Explain it simply",
      pageTopic_lesson_2: "What are the main points?",
      pageTopic_seneksar_1: "Which saints are remembered on this day?",
      pageTopic_seneksar_2: "What happened on this day?",
      followUpLatest: "Follow up on the last answer",
      followUpAction: "Follow up on this answer",
      followUpCancel: "Cancel follow-up",
      followUpNewQuestion: "New question",
      followUpIndependent: "A new question is independent, unless it is a short reply such as “tell me more”. To connect it to an answer, choose Follow up on this answer.",
      followUpActive: "Following up on the previous answer",
      followUpPlaceholder: "Write a follow-up question about the previous answer...",
      feedbackLabel: "Rate this answer",
      feedbackUseful: "Helpful answer",
      feedbackNotUseful: "Unhelpful answer",
      feedbackSaved: "Rating saved",
      feedbackFailed: "Rating was not saved",
      characterRemaining: "{remaining} of {limit} characters left",
      soundOn: "Sound on",
      soundOff: "Sound off",
      soundEnable: "Turn sound on",
      soundDisable: "Turn sound off",
      contactTitle: "Contact us",
      contactName: "Name",
      contactMessage: "Message",
      contactSend: "Send",
      contactNotifications: "Want to hear about new content?",
      contactNotificationsLink: "Subscribe to notifications here",
      contactValidationName: "Please enter at least your first and last name.",
      contactValidationEmail: "Please enter a valid email address.",
      contactValidationMessage: "Please write a message between 10 and 500 characters.",
      contactSending: "Sending your message...",
      contactSuccess: "Thank you for your message. We will reply as soon as we can.",
      contactFailed: "We could not send your message. Please try again shortly.",
    },
  };
  let currentLocale = readLocalePreference();
  let userId = normalizeUserId(config.userId);
  const thread = document.getElementById("aiBetaThread");
  const form = document.getElementById("aiBetaForm");
  const input = document.getElementById("aiBetaInput");
  const soundToggle = document.getElementById("aiBetaSoundToggle");
  const characterCounter = document.getElementById("aiBetaCharacterCounter");
  const pageView = document.getElementById("aiBetaPageView");
  const chatView = document.getElementById("aiBetaChatView");
  const startChatButton = document.getElementById("aiBetaStartChat");
  const closeChatButton = document.getElementById("aiBetaCloseChat");
  const newChatButton = document.getElementById("aiBetaNewChat");
  const historyToggle = document.getElementById("aiBetaHistoryToggle");
  const historyDrawer = document.getElementById("aiBetaHistoryDrawer");
  const historyClose = document.getElementById("aiBetaHistoryClose");
  const historyBackdrop = document.getElementById("aiBetaHistoryBackdrop");
  const historyList = document.getElementById("aiBetaHistoryList");
  const historyEmpty = document.getElementById("aiBetaHistoryEmpty");
  const historyClear = document.getElementById("aiBetaHistoryClear");
  const pageFeedback = document.getElementById("ai-beta-page-feedback");
  const localizedSurfaces = Array.from(document.querySelectorAll("[data-ai-beta-localized-surface]"));
  const soundPreferenceKey = "madraset-ask-zico-sound-enabled";
  const betaViewPreferenceKey = "madraset-ask-zico-view";
  const legacyHistoryStorageKey = "madraset-assistant-chat-history-v1";
  const historyStorageKeyPrefix = "madraset-ask-zico-chat-history-v1";
  const conversationStorageKeyPrefix = "madraset-ask-zico-conversation-id";
  const maxStoredConversations = 50;
  const maxStoredAnswerChars = 4200;
  const maxTypingSteps = 30;
  const typingStepMs = 24;

  if (!thread || !form || !input) {
    return;
  }

  // True when a message names no topic of its own ("طيب بيقول ايه", "نعم", "tell me more"),
  // so it only makes sense as a follow-up to the last answer. One topic word makes it independent.
  const WORDS_WITHOUT_A_TOPIC = new Set((
    "طيب طب ماشي نعم ايوه ايوا اه اها لا لأ اوك تمام و او يعني معني معناه معناها قصدك تقصد قصده المقصود بمعني " +
    "ايه اي ليه لماذا ماذا ما مين من ازاي كيف فين اين امتي متي كام هل اللي الذي " +
    "هو هي هم ده دي دا دول هذا هذه ذلك كده كدا فيه فيها منه منها عنه عنها له لها ليه بيه بيها في عن علي ان " +
    "بيقول بتقول يقول قال قالت بيحصل حصل بعد بعدها بعدين بعد قبل قبلها " +
    "عايز عاوز عايزه عاوزه محتاج ممكن اعرف افهم قول قولي قوللي احكي احكيلي اشرح اشرحلي اشرحها اشرحه وضح وضحلي فسر كمل كملي زود زودني " +
    "كلام كلامك تفاصيل تفصيل توضيح شرح مثال امثله معلومات حاجه حاجات شويه اكتر اكثر كمان تاني تانيه ثاني زياده ايضا بس فقط باختصار ببساطه السبب " +
    "yes yeah yep ok okay no so and but then also why how what when where who which is are was were does do did it its he she they them him her his this that these those " +
    "the a an of in on about for to mean means meaning tell me give more please explain elaborate continue go on example examples details detail further again else i want simpler short"
  ).split(" ").map(normalizeForFollowUp));
  const MAX_WORDS = 6;

  const sessionId = getOrCreateSessionId();
  const assistantDeviceId = getOrCreateDeviceId();
  let conversationId = getOrCreateConversationId();
  let lastResponse = null;
  let activeFollowUp = null;
  let latestFollowUp = null;
  let isAutomaticFollowUp = false;
  let automaticFollowUpDismissed = false;
  let automaticFollowUpTimer = 0;
  let followUpBanner = null;
  let pageTopic = pageTopicFromLink();
  let pageTopicBanner = null;
  let quotaBanner = null;
  let lastQuotaState = null;
  let quotaLocked = false;
  let quotaWelcomeShown = false;
  let isTypingAssistantAnswer = false;
  let typingAutoScrollInterrupted = false;
  let pendingThreadScrollIntent = false;
  let threadScrollIntentTimer = 0;
  let soundEnabled = readSoundPreference();
  let audioContext = null;
  let isSending = false;
  let currentConversation = getStoredConversation(conversationId) || createConversation(conversationId);

  initializeLocaleSwitcher();
  initializePageTopicBanner();
  initializeFollowUpBanner();
  initializeSoundToggle();
  initializeViewToggle();
  initializeExampleQuestions();
  initializeHistoryDrawer();
  initializeThreadScrollInterruption();
  restoreConversationIfNeeded();
  initializeInlineFeedbackForm();
  initializeQuotaBanner();
  void initializeQuotaStatus();

  form.addEventListener("submit", function (event) {
    event.preventDefault();
    void submitMessage();
  });

  input.maxLength = maxMessageChars;
  input.addEventListener("input", function () {
    input.setCustomValidity("");
    syncInputHeight();
    updateCharacterCounter();
    window.clearTimeout(automaticFollowUpTimer);
    automaticFollowUpTimer = window.setTimeout(syncAutomaticFollowUp, 400);
  });
  updateCharacterCounter();

  input.addEventListener("keydown", function (event) {
    if (event.key === "Enter" && !event.shiftKey && window.innerWidth >= 760) {
      event.preventDefault();
      void submitMessage();
    }
  });

  function readLocalePreference() {
    let locale = normalizeLocale(config.locale);
    try {
      const savedLocale = localStorage.getItem(localePreferenceKey);
      if (savedLocale === "ar" || savedLocale === "en") {
        locale = savedLocale;
      }
    } catch (_error) {
      // The server-negotiated locale remains available when storage is blocked.
    }
    return locale;
  }

  function normalizeLocale(value) {
    return value === "en" ? "en" : "ar";
  }

  function localeDirection(locale) {
    return normalizeLocale(locale) === "en" ? "ltr" : "rtl";
  }

  function persistLocalePreference(locale) {
    try {
      localStorage.setItem(localePreferenceKey, normalizeLocale(locale));
    } catch (_error) {
      // The selection still applies for this page view when storage is blocked.
    }
  }

  function localeTag() {
    return currentLocale === "en" ? "en-US" : "ar-EG";
  }

  function translate(key, replacements) {
    const catalog = uiMessages[currentLocale] || uiMessages.ar;
    const fallback = uiMessages.ar || {};
    let value = String(catalog[key] ?? fallback[key] ?? key);
    Object.entries(replacements || {}).forEach(function (entry) {
      value = value.replaceAll("{" + entry[0] + "}", String(entry[1]));
    });
    return value;
  }

  function initializeLocaleSwitcher() {
    applyLocale(currentLocale);
    document.querySelectorAll("[data-ai-beta-locale]").forEach(function (button) {
      button.addEventListener("click", function () {
        const locale = normalizeLocale(button.dataset.aiBetaLocale);
        persistLocalePreference(locale);
        applyLocale(locale);
      });
    });
  }

  function applyLocale(locale) {
    currentLocale = normalizeLocale(locale);
    locale = currentLocale;
    config.locale = currentLocale;
    localizedSurfaces.forEach(function (surface) {
      surface.setAttribute("lang", locale);
      surface.setAttribute("dir", localeDirection(locale));
    });

    forEachLocalizedElement("[data-ai-beta-locale]", function (button) {
      button.setAttribute("aria-pressed", String(button.dataset.aiBetaLocale === currentLocale));
    });
    forEachLocalizedElement("[data-ai-beta-i18n]", function (element) {
      element.textContent = translate(element.dataset.aiBetaI18n);
    });
    forEachLocalizedElement("[data-ai-beta-i18n-aria-label]", function (element) {
      element.setAttribute("aria-label", translate(element.dataset.aiBetaI18nAriaLabel));
    });
    forEachLocalizedElement("[data-ai-beta-i18n-title]", function (element) {
      element.setAttribute("title", translate(element.dataset.aiBetaI18nTitle));
    });
    forEachLocalizedElement("[data-ai-beta-i18n-placeholder]", function (element) {
      element.setAttribute("placeholder", translate(element.dataset.aiBetaI18nPlaceholder));
    });
    forEachLocalizedElement("[data-ai-beta-i18n-alt]", function (element) {
      element.setAttribute("alt", translate(element.dataset.aiBetaI18nAlt));
    });

    refreshLocalizedDynamicUi();
    renderHistoryList();
    updateSoundToggle();
    updateCharacterCounter();
    renderPageTopicBanner();
    updateFollowUpBanner();
    if (quotaLocked) input.setAttribute("placeholder", translate("quotaPlaceholder"));
    refreshQuotaBanner();
  }

  function forEachLocalizedElement(selector, callback) {
    localizedSurfaces.forEach(function (surface) {
      surface.querySelectorAll(selector).forEach(callback);
    });
  }

  function refreshLocalizedDynamicUi() {
    forEachLocalizedElement("[data-ai-beta-locale-message-key]", function (element) {
      const message = translate(element.dataset.aiBetaLocaleMessageKey);
      if (element.classList.contains("ai-beta-typed-answer")) {
        element.replaceChildren(renderMarkdown(message));
      } else {
        element.textContent = message;
      }
    });
    forEachLocalizedElement("[data-ai-beta-locale-action-key]", function (element) {
      element.textContent = translate(element.dataset.aiBetaLocaleActionKey);
    });
    forEachLocalizedElement("[data-ai-beta-timestamp]", function (element) {
      element.textContent = formatExactTimestamp(element.dataset.aiBetaTimestamp);
    });
  }

  async function submitMessage() {
    let message = input.value.trim();
    if (!message || isSending || quotaLocked) {
      return;
    }

    if ((message.match(/[\p{L}\p{N}]/gu) || []).length < 2) {
      input.setCustomValidity(translate("messageTooShort"));
      input.reportValidity();
      return;
    }
    input.setCustomValidity("");

    syncAutomaticFollowUp();
    automaticFollowUpDismissed = false;

    // Name the page in the question itself, so the visitor sees what is sent and search can find it.
    if (pageTopic && !activeFollowUp && !message.includes(pageTopic.title)) {
      message += " " + translate("pageTopicSuffix", { title: pageTopic.title });
    }
    if (pageTopic) {
      pageTopic.asked = true;
      renderPageTopicBanner();
    }

    if (!messageEndpoint) {
      appendAssistantError(translate("settingsError"), "settingsError");
      return;
    }

    if (message.length > maxMessageChars) {
      appendAssistantError(translate("messageTooLong"), "messageTooLong");
      return;
    }

    const followUpForRequest = activeFollowUp;
    const userCreatedAt = new Date().toISOString();

    isSending = true;
    setFormDisabled(true);
    const userArticle = appendUserMessage(message, userCreatedAt);
    playAssistantCue("send");
    input.value = "";
    syncInputHeight();
    updateCharacterCounter();
    scrollThreadIntoViewOnSubmit();
    const loadingMessage = appendLoadingMessage();

    try {
      const requestPayload = buildMessageRequestPayload({
        sessionId: sessionId,
        conversationId: conversationId,
        message: message,
        followUp: followUpForRequest,
        pageUrl: pageTopic ? pageTopic.url : window.location.href,
        pageTitle: pageTopic ? pageTopic.title : document.title,
        isAboutPage: Boolean(pageTopic) && !followUpForRequest,
        locale: currentLocale,
      });
      let response = await postAssistant(requestPayload);
      if (response.status === 429 && turnstileSiteKey) {
        const challenge = await response.clone().json().catch(function () { return null; });
        if (challenge && challenge.error === "turnstile_required") {
          const turnstileToken = await requestTurnstileToken();
          response = await postAssistant({ ...requestPayload, turnstile_token: turnstileToken });
        }
      }

      const data = await response.json().catch(function () { return null; });
      if (!response.ok) {
        const requestError = new Error("message_request_failed");
        requestError.userMessage = safeAssistantErrorMessage(data);
        requestError.assistantMessageKey = requestError.userMessage === translate("networkError") ? "networkError" : "";
        throw requestError;
      }
      if (!data) {
        throw new Error("invalid_message_response");
      }
      lastResponse = data;
      const displayData = {
        ...displayResponse(data),
        followUpQuestion: questionForFollowUp(message, followUpForRequest),
      };
      removeLoadingMessage(loadingMessage);
      clearFollowUpContext();
      const assistantCreatedAt = new Date().toISOString();
      await appendAssistantResponse(displayData, message, assistantCreatedAt, userArticle);
      saveConversationTurn(message, displayData, {
        userCreatedAt: userCreatedAt,
        assistantCreatedAt: assistantCreatedAt,
      });
      renderHistoryList();
      const quotaRefreshed = await refreshQuotaStatus();
      if (!quotaRefreshed) {
        applyQuotaState(data, { initial: false });
      }
      playAssistantCue("receive");
    } catch (_error) {
      removeLoadingMessage(loadingMessage);
      const hasUserMessage = Boolean(_error && _error.userMessage);
      const messageKey = hasUserMessage ? _error.assistantMessageKey : "networkError";
      const message = hasUserMessage ? _error.userMessage : translate(messageKey);
      appendAssistantError(message, messageKey);
      playAssistantCue("error");
    } finally {
      isSending = false;
      setFormDisabled(false);
      // On phones, focusing reopens the keyboard and covers the answer.
      if (!quotaLocked && window.innerWidth >= 760) {
        input.focus({ preventScroll: true });
      }
    }
  }

  function safeAssistantErrorMessage(data) {
    const allowedErrors = new Set(["unsupported_language", "translation_unavailable"]);
    if (data && allowedErrors.has(data.error) && typeof data.message === "string" && data.message.trim()) {
      return data.message.trim().slice(0, 600);
    }
    return translate("networkError");
  }

  function buildMessageRequestPayload(input) {
    return {
      session_id: input.sessionId,
      conversation_id: input.conversationId,
      message: input.message,
      ...(input.followUp ? { follow_up: input.followUp } : {}),
      page_context: {
        url: input.pageUrl,
        title: input.pageTitle,
        // Tells the Worker that the question is about this page, not only sent from it.
        ...(input.isAboutPage ? { is_subject: true } : {}),
      },
      locale: input.locale,
    };
  }

  function initializeHistoryDrawer() {
    renderHistoryList();

    if (historyToggle) {
      historyToggle.addEventListener("click", function () {
        if (historyDrawer && !historyDrawer.hidden) {
          closeHistoryDrawer();
          return;
        }
        openHistoryDrawer();
      });
    }

    [historyClose, historyBackdrop].forEach(function (button) {
      if (button) {
        button.addEventListener("click", closeHistoryDrawer);
      }
    });

    if (historyClear) {
      historyClear.addEventListener("click", function () {
        if (!readHistory().length) {
          return;
        }

        if (!window.confirm(translate("historyConfirmClear"))) {
          return;
        }

        writeHistory([]);
        startNewConversation();
      });
    }

    if (newChatButton) {
      newChatButton.addEventListener("click", handleNewChatClick);
    }

    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape") {
        closeHistoryDrawer();
      }
    });
  }

  function restoreConversationIfNeeded() {
    if (!currentConversation || !Array.isArray(currentConversation.messages) || !currentConversation.messages.length) {
      return;
    }

    renderConversation(currentConversation);
  }

  function openHistoryDrawer() {
    if (!historyDrawer) {
      return;
    }

    renderHistoryList();
    historyDrawer.hidden = false;
    historyToggle && historyToggle.setAttribute("aria-expanded", "true");
    document.body.classList.add("ai-beta-history-open");

    window.setTimeout(function () {
      const firstConversation = historyList ? historyList.querySelector("button") : null;
      const closeButton = historyClose || firstConversation;
      if (closeButton) {
        closeButton.focus();
      }
    }, 0);
  }

  function closeHistoryDrawer() {
    if (!historyDrawer) {
      return;
    }

    historyDrawer.hidden = true;
    historyToggle && historyToggle.setAttribute("aria-expanded", "false");
    document.body.classList.remove("ai-beta-history-open");
  }


  function handleNewChatClick(event) {
    event.preventDefault();
    startNewConversation();
  }

  function startNewConversation() {
    setConversationId(createStoredId());
    currentConversation = createConversation(conversationId);
    lastResponse = null;
    clearFollowUpContext();
    clearDynamicThread();
    input.value = "";
    syncInputHeight();
    updateCharacterCounter();
    renderHistoryList();
    refreshQuotaBanner();
    closeHistoryDrawer();
    applyBetaView("chat", { focusInput: true, persist: true });
  }

  function saveConversationTurn(userMessage, data, timestamps) {
    const now = new Date().toISOString();
    const assistantText = answerTextFromData(data);
    const history = readHistory();
    const existing = history.find(function (item) { return item && item.id === conversationId; });
    const conversation = existing || currentConversation || createConversation(conversationId);

    conversation.title = conversation.title || trimConversationTitle(userMessage);
    conversation.createdAt = conversation.createdAt || now;
    conversation.updatedAt = timestamps && timestamps.assistantCreatedAt || now;
    conversation.messages = Array.isArray(conversation.messages) ? conversation.messages : [];
    conversation.messages.push({
      role: "user",
      text: String(userMessage || "").trim(),
      createdAt: timestamps && timestamps.userCreatedAt || now,
    });
    conversation.messages.push({
      role: "assistant",
      text: assistantText.slice(0, maxStoredAnswerChars),
      citations: sanitizeStoredCitations(data && data.citations),
      suggestedActions: sanitizeStoredActions(data && data.suggested_actions),
      messageId: typeof data.message_id === "string" ? data.message_id : null,
      confidence: data && data.confidence,
      citedChunkIds: citedChunkIdsFromResponse(data),
      unanswered: Boolean(data && data.unanswered),
      followUpQuestion: data && data.followUpQuestion,
      createdAt: timestamps && timestamps.assistantCreatedAt || now,
    });

    currentConversation = conversation;
    upsertStoredConversation(conversation);
  }

  function renderHistoryList() {
    if (!historyList || !historyEmpty) {
      return;
    }

    const conversations = readHistory();
    historyList.replaceChildren();
    historyEmpty.hidden = conversations.length > 0;
    if (historyClear) {
      historyClear.disabled = conversations.length === 0;
    }

    conversations.forEach(function (conversation) {
      const row = createElement("div", "ai-beta-history-row");
      row.setAttribute("role", "listitem");
      row.classList.toggle("is-active", conversation.id === conversationId);

      const openButton = document.createElement("button");
      openButton.type = "button";
      openButton.className = "ai-beta-history-item";
      openButton.addEventListener("click", function () {
        loadConversation(conversation.id);
      });

      const title = createElement("span", "ai-beta-history-item-title");
      title.textContent = conversation.title || translate("historyFallbackTitle");
      openButton.appendChild(title);

      const meta = createElement("span", "ai-beta-history-item-meta");
      meta.textContent = formatHistoryDate(conversation.updatedAt);
      openButton.appendChild(meta);

      const deleteButton = document.createElement("button");
      deleteButton.type = "button";
      deleteButton.className = "ai-beta-history-delete";
      deleteButton.setAttribute("aria-label", translate("historyDelete"));
      deleteButton.innerHTML = '<i class="fas fa-trash" aria-hidden="true"></i>';
      deleteButton.addEventListener("click", function () {
        deleteConversation(conversation.id);
      });

      row.appendChild(openButton);
      row.appendChild(deleteButton);
      historyList.appendChild(row);
    });
  }

  function loadConversation(id) {
    const conversation = getStoredConversation(id);
    if (!conversation) {
      renderHistoryList();
      return;
    }

    setConversationId(conversation.id);
    currentConversation = conversation;
    renderConversation(conversation);
    renderHistoryList();
    closeHistoryDrawer();
    applyBetaView("chat", { focusInput: true, persist: true });
  }

  function deleteConversation(id) {
    const remaining = readHistory().filter(function (item) { return item && item.id !== id; });
    writeHistory(remaining);

    if (id === conversationId) {
      startNewConversation();
      return;
    }

    renderHistoryList();
  }

  function renderConversation(conversation) {
    clearDynamicThread();
    clearFollowUpContext();

    let previousUserMessage = "";
    (conversation.messages || []).forEach(function (message) {
      if (!message || !message.role) {
        return;
      }

      if (message.role === "user") {
        previousUserMessage = message.text || "";
        appendUserMessage(previousUserMessage, message.createdAt);
        return;
      }

      if (message.role === "assistant") {
        appendStoredAssistantMessage(message, previousUserMessage);
        latestFollowUp = message.unanswered ? null : storedFollowUpContext(message, previousUserMessage);
      }
    });
    updateFollowUpBanner();
    const userArticles = thread.querySelectorAll(".ai-beta-message-user");
    scrollThreadToArticle(userArticles[userArticles.length - 1]);
  }

  function appendStoredAssistantMessage(message, previousUserMessage) {
    const article = createElement("article", "ai-beta-message ai-beta-message-assistant");
    const body = createElement("div", "ai-beta-message-body");
    const answerContainer = createElement("div", "ai-beta-typed-answer");
    answerContainer.appendChild(renderMarkdown(message.text || ""));
    body.appendChild(answerContainer);

    appendSources(body, message.citations, message.suggestedActions);
    appendMessageTimestamp(body, message.createdAt);
    const controls = message.unanswered
      ? createElement("div", "ai-beta-answer-actions")
      : renderStoredFollowUpControls(message, previousUserMessage);
    body.appendChild(controls);
    appendHandover(controls, previousUserMessage, message.text, Boolean(message.unanswered));
    article.appendChild(body);
    appendToThread(article);
  }

  function renderStoredFollowUpControls(message, previousUserMessage) {
    const controls = createElement("div", "ai-beta-answer-actions");
    const reply = document.createElement("button");
    reply.type = "button";
    reply.className = "ai-beta-follow-up-button";
    reply.innerHTML = '<i class="fas fa-reply" aria-hidden="true"></i><span>' + escapeHtml(translate("followUpAction")) + '</span>';
    reply.querySelector("span").dataset.aiBetaI18n = "followUpAction";
    reply.addEventListener("click", function () {
      setStoredFollowUpContext(message, previousUserMessage);
    });
    controls.appendChild(reply);
    return controls;
  }

  function setStoredFollowUpContext(message, previousUserMessage) {
    activateFollowUp(storedFollowUpContext(message, previousUserMessage));
  }

  function storedFollowUpContext(message, previousUserMessage) {
    if (!message || !message.messageId) {
      return null;
    }

    return {
      parent_message_id: message.messageId,
      previous_user_message: String(message.followUpQuestion || previousUserMessage || "").trim(),
      previous_assistant_answer: answerForFollowUp(message.text),
      previous_cited_chunk_ids: uniqueStrings(Array.isArray(message.citedChunkIds) ? message.citedChunkIds : []),
    };
  }

  function findPreviousUserMessage(messages, assistantIndex) {
    for (let index = assistantIndex - 1; index >= 0; index -= 1) {
      if (messages[index] && messages[index].role === "user") {
        return messages[index].text || "";
      }
    }
    return "";
  }

  function clearDynamicThread() {
    while (thread.children.length > 1) {
      thread.removeChild(thread.lastElementChild);
    }
    latestFollowUp = null;
  }

  function createConversation(id) {
    const now = new Date().toISOString();
    return {
      id: id,
      title: "",
      createdAt: now,
      updatedAt: now,
      messages: [],
    };
  }

  function getStoredConversation(id) {
    if (!id) {
      return null;
    }

    return readHistory().find(function (item) { return item && item.id === id; }) || null;
  }

  function upsertStoredConversation(conversation) {
    const conversations = readHistory().filter(function (item) { return item && item.id !== conversation.id; });
    conversations.unshift(conversation);
    writeHistory(conversations);
  }

  function readHistory() {
    try {
      const key = historyStorageKey();
      const raw = localStorage.getItem(key) || localStorage.getItem(legacyHistoryStorageKey);
      const parsed = raw ? JSON.parse(raw) : [];
      if (!Array.isArray(parsed)) {
        return [];
      }

      const valid = parsed
        .filter(function (item) { return item && typeof item.id === "string"; })
        .sort(function (a, b) {
          return Date.parse(b.updatedAt || b.createdAt || "") - Date.parse(a.updatedAt || a.createdAt || "");
        })
        .slice(0, maxStoredConversations);

      if (valid.length !== parsed.length || !localStorage.getItem(key)) {
        writeHistory(valid);
      }

      return valid;
    } catch (_error) {
      return [];
    }
  }

  function writeHistory(conversations) {
    try {
      localStorage.setItem(historyStorageKey(), JSON.stringify(conversations.slice(0, maxStoredConversations)));
    } catch (_error) {
      // Local history is a convenience feature; storage failures should not block chat.
    }
  }

  function setConversationId(value) {
    conversationId = value;
    try {
      localStorage.setItem(conversationStorageKey(), value);
    } catch (_error) {
      // Conversation continuity is optional when storage is unavailable.
    }
  }

  function createStoredId() {
    return crypto.randomUUID ? crypto.randomUUID() : String(Date.now());
  }

  function trimConversationTitle(value) {
    const text = String(value || "").replace(/\s+/g, " ").trim();
    if (text.length <= 56) {
      return text || translate("historyFallbackTitle");
    }
    return text.slice(0, 53).trim() + "...";
  }

  function formatHistoryDate(value) {
    const timestamp = Date.parse(value || "");
    if (!timestamp) {
      return "";
    }

    const ageMs = Math.max(0, Date.now() - timestamp);
    if (ageMs < 60 * 1000) {
      return translate("historyNow");
    }

    const units = [
      { name: "week", ms: 7 * 24 * 60 * 60 * 1000 },
      { name: "day", ms: 24 * 60 * 60 * 1000 },
      { name: "hour", ms: 60 * 60 * 1000 },
      { name: "minute", ms: 60 * 1000 },
    ];
    const unit = units.find(function (item) { return ageMs >= item.ms; }) || units[units.length - 1];
    const amount = Math.max(1, Math.floor(ageMs / unit.ms));

    try {
      return new Intl.RelativeTimeFormat(localeTag(), { numeric: "auto" }).format(-amount, unit.name);
    } catch (_error) {
      return translate("historyAgo", { amount: amount, unit: unit.name });
    }
  }

  function formatExactTimestamp(value) {
    const date = value instanceof Date ? value : new Date(Date.parse(value || ""));
    if (!date || Number.isNaN(date.getTime())) {
      return "";
    }

    try {
      return new Intl.DateTimeFormat(localeTag(), {
        dateStyle: "medium",
        timeStyle: "short",
      }).format(date);
    } catch (_error) {
      return date.toLocaleString();
    }
  }

  function sanitizeStoredCitations(citations) {
    return (Array.isArray(citations) ? citations : []).slice(0, 4).map(function (citation) {
      return {
        title: String(citation && citation.title || translate("sourceFallback")).slice(0, 140),
        url: String(citation && citation.url || ""),
        snippet: String(citation && citation.snippet || "").slice(0, 500),
      };
    }).filter(function (citation) { return citation.url; });
  }

  function sanitizeStoredActions(actions) {
    return (Array.isArray(actions) ? actions : []).slice(0, 3).map(function (action) {
      return {
        type: action && action.type,
        label: String(action && action.label || translate("openSource")).slice(0, 90),
        url: String(action && action.url || ""),
      };
    }).filter(function (action) { return action.type === "navigate_to_url" && action.url; });
  }

  function answerTextFromData(data) {
    return typeof data.answer === "string" && data.answer.trim()
      ? data.answer
      : translate("noGroundedAnswer");
  }
  function postAssistant(payload) {
    return fetch(messageEndpoint, {
      method: "POST",
      credentials: "same-origin",
      headers: { "content-type": "application/json" },
      body: JSON.stringify(payload),
    });
  }

  function loadTurnstile() {
    if (window.turnstile) return Promise.resolve(window.turnstile);
    return new Promise(function (resolve, reject) {
      const existing = document.querySelector('script[data-ask-zico-turnstile]');
      if (existing) {
        existing.addEventListener("load", function () { resolve(window.turnstile); }, { once: true });
        existing.addEventListener("error", reject, { once: true });
        return;
      }
      const script = document.createElement("script");
      script.src = "https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit";
      script.async = true;
      script.defer = true;
      script.dataset.askZicoTurnstile = "1";
      script.onload = function () { resolve(window.turnstile); };
      script.onerror = reject;
      document.head.appendChild(script);
    });
  }

  async function requestTurnstileToken() {
    const turnstile = await loadTurnstile();
    return new Promise(function (resolve, reject) {
      const container = createElement("div", "ai-beta-turnstile");
      container.setAttribute("aria-live", "polite");
      form.parentNode.insertBefore(container, form);
      let widgetId;
      const cleanup = function () {
        if (widgetId !== undefined) turnstile.remove(widgetId);
        container.remove();
      };
      const timer = window.setTimeout(function () {
        cleanup();
        reject(new Error("turnstile_timeout"));
      }, 120000);
      widgetId = turnstile.render(container, {
        sitekey: turnstileSiteKey,
        action: "ask_zico",
        appearance: "interaction-only",
        callback: function (token) {
          window.clearTimeout(timer);
          cleanup();
          resolve(token);
        },
        "error-callback": function () {
          window.clearTimeout(timer);
          cleanup();
          reject(new Error("turnstile_failed"));
        },
        "expired-callback": function () {
          window.clearTimeout(timer);
          cleanup();
          reject(new Error("turnstile_expired"));
        },
      });
    });
  }

  function initializeQuotaBanner() {
    quotaBanner = createElement("div", "ai-beta-quota-status");
    quotaBanner.setAttribute("aria-live", "polite");
    quotaBanner.hidden = true;
    form.parentNode.insertBefore(quotaBanner, form);
  }

  async function initializeQuotaStatus() {
    await refreshQuotaStatus({ initial: true });
  }

  async function refreshQuotaStatus(options) {
    if (!messageEndpoint) {
      return false;
    }

    try {
      const response = await fetch(messageEndpoint, {
        method: "POST",
        credentials: "same-origin",
        headers: {
          "content-type": "application/json",
        },
        body: JSON.stringify({
          request_type: "quota_status",
          session_id: sessionId,
        }),
      });

      if (!response.ok) {
        return false;
      }

      const data = await response.json();
      applyQuotaState(data, options);
      return true;
    } catch (_error) {
      // Fail open: quota status is helpful UX, but the chat should remain usable if the status check fails.
      return false;
    }
  }

  function applyQuotaState(data, options) {
    const quota = data && data.quota ? data.quota : null;
    if (quota) {
      lastQuotaState = quota;
    }

    const effectiveQuota = quota || lastQuotaState;
    updateQuotaBanner(effectiveQuota);

    if (isQuotaBlocked(data)) {
      appendQuotaLockedWelcome(data);
      lockQuotaComposer();
      return;
    }

    if (isQuotaExhausted(effectiveQuota)) {
      appendQuotaLockedWelcome(data);
      lockQuotaComposer();
    }
  }

  function refreshQuotaBanner() {
    updateQuotaBanner(lastQuotaState);
  }

  function updateQuotaBanner(quota) {
    if (!quotaBanner) {
      return;
    }

    const effectiveQuota = quota || lastQuotaState;
    const window = effectiveQuota && effectiveQuota.device_daily;
    if (!window || !isFiniteNumber(window.limit)) {
      quotaBanner.hidden = true;
      quotaBanner.textContent = "";
      return;
    }

    const remaining = Math.max(0, Number(window.remaining) || 0);
    const limit = Math.max(0, Number(window.limit) || 0);
    quotaBanner.hidden = false;
    quotaBanner.classList.toggle("is-empty", remaining <= 0);
    quotaBanner.textContent = translate("quotaRemaining", { remaining: remaining, limit: limit });
  }

  function lockQuotaComposer() {
    quotaLocked = true;
    clearFollowUpContext();
    input.value = "";
    input.setAttribute("placeholder", translate("quotaPlaceholder"));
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
    answer.dataset.aiBetaLocaleMessageKey = "quotaFallbackAnswer";
    answer.appendChild(renderMarkdown(translate("quotaFallbackAnswer")));
    body.appendChild(answer);
    body.appendChild(renderSuggestedActions(quotaFallbackActions(data), { quota: true }));
    article.appendChild(body);
    thread.appendChild(article);
  }

  function quotaFallbackActions(data) {
    const actions = Array.isArray(data && data.suggested_actions) ? data.suggested_actions : [];
    if (actions.length) {
      return actions;
    }
    return [
      { type: "navigate_to_url", label: translate("searchSite"), url: "/search.php" },
      { type: "navigate_to_url", label: translate("libraries"), url: "/#categoriesSection" },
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

  function initializeThreadScrollInterruption() {
    ["wheel", "touchmove"].forEach(function (eventName) {
      thread.addEventListener(eventName, markThreadScrollIntent, { passive: true });
    });

    thread.addEventListener("pointerdown", markThreadScrollIntent, { passive: true });
    thread.addEventListener("scroll", function () {
      if (isTypingAssistantAnswer && pendingThreadScrollIntent) {
        typingAutoScrollInterrupted = true;
      }
    }, { passive: true });

    thread.addEventListener("keydown", function (event) {
      if (["ArrowUp", "ArrowDown", "PageUp", "PageDown", "Home", "End", " "].includes(event.key)) {
        markThreadScrollIntent();
      }
    });
  }

  function markThreadScrollIntent() {
    pendingThreadScrollIntent = true;
    if (isTypingAssistantAnswer) {
      typingAutoScrollInterrupted = true;
    }

    window.clearTimeout(threadScrollIntentTimer);
    threadScrollIntentTimer = window.setTimeout(function () {
      pendingThreadScrollIntent = false;
    }, 1200);
  }

  function resetTypingAutoScroll() {
    typingAutoScrollInterrupted = false;
    pendingThreadScrollIntent = false;
    window.clearTimeout(threadScrollIntentTimer);
  }

  function syncInputHeight() {
    input.style.height = "auto";
    const maxHeight = window.innerWidth < 620 ? 132 : 176;
    const nextHeight = Math.min(input.scrollHeight, maxHeight);
    input.style.height = nextHeight + "px";
    input.style.overflowY = input.scrollHeight > maxHeight ? "auto" : "hidden";
  }


  function initializeViewToggle() {
    if (!pageView || !chatView) {
      return;
    }

    applyBetaView(pageTopic ? "chat" : readBetaViewPreference(), { persist: false });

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

  function initializeExampleQuestions() {
    thread.querySelectorAll("[data-ai-beta-example]").forEach(function (button) {
      button.addEventListener("click", function () {
        if (isSending || quotaLocked) {
          return;
        }
        input.value = button.textContent.trim();
        void submitMessage();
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
      return localStorage.getItem(betaViewPreferenceKey) === "page" ? "page" : "chat";
    } catch (_error) {
      return "chat";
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
      subject.value = "Ask Zico feedback";
    }
    window.validateContactForm = handleAskZicoFeedbackSubmit;
  }

  async function handleAskZicoFeedbackSubmit(event) {
    if (event) event.preventDefault();
    const contactForm = document.getElementById("contact-form");
    const name = document.getElementById("form-contact-name");
    const email = document.getElementById("form-contact-email");
    const subject = document.getElementById("form-contact-subject");
    const message = document.getElementById("form-contact-message");
    const csrf = contactForm && contactForm.querySelector('input[name="csrf_token"]');
    const button = document.getElementById("contact-form-button");
    if (!contactForm || !name || !email || !message || !button) return false;

    const fullName = name.value.trim();
    if (fullName.split(/\s+/).filter(function (part) { return part.length >= 2; }).length < 2) {
      renderContactStatus("validationName");
      return false;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
      renderContactStatus("validationEmail");
      return false;
    }
    const messageText = message.value.trim();
    if (messageText.length < 10 || messageText.length > 500) {
      renderContactStatus("validationMessage");
      return false;
    }

    button.disabled = true;
    renderContactStatus("sending");
    try {
      const response = await fetch("/php/send-contact-email.php", {
        method: "POST",
        credentials: "same-origin",
        headers: { "content-type": "application/json" },
        body: JSON.stringify({
          name: fullName,
          email: email.value.trim(),
          subject: subject ? subject.value.trim() : "Ask Zico feedback",
          message: messageText,
          csrf_token: csrf ? csrf.value : "",
        }),
      });
      const responseCode = (await response.text()).trim();
      if (!response.ok || responseCode !== "0") throw new Error("contact_request_failed");
      renderContactStatus("success");
      message.disabled = true;
    } catch (_error) {
      renderContactStatus("failed");
      button.disabled = false;
    }
    return false;
  }

  function renderContactStatus(status) {
    const toast = document.getElementById("contact-form-toast");
    const message = document.getElementById("contact-form-toast-message");
    if (!toast || !message || !status) return;
    toast.dataset.aiBetaContactStatus = status;
    toast.classList.remove("d-none", "alert-danger", "alert-info", "alert-success");
    const isSuccess = status === "success";
    const isSending = status === "sending";
    toast.classList.add(isSuccess ? "alert-success" : isSending ? "alert-info" : "alert-danger");
    message.replaceChildren();
    const icon = createElement("i", isSuccess
      ? "fas fa-check me-2"
      : isSending ? "spinner-border spinner-border-sm me-2" : "fas fa-exclamation-triangle me-2");
    icon.setAttribute("aria-hidden", "true");
    const copy = createElement("span", "fw-bold");
    copy.textContent = contactStatusText(status);
    message.appendChild(icon);
    message.appendChild(copy);
  }

  function contactStatusText(status) {
    const catalog = uiMessages.ar;
    if (status === "validationName") return catalog.contactValidationName;
    if (status === "validationEmail") return catalog.contactValidationEmail;
    if (status === "validationMessage") return catalog.contactValidationMessage;
    if (status === "sending") return catalog.contactSending;
    if (status === "success") return catalog.contactSuccess;
    return catalog.contactFailed;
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
        void playAssistantCue("enable", { force: true });
      }
    });
  }

  function updateSoundToggle() {
    if (!soundToggle) {
      return;
    }

    soundToggle.setAttribute("aria-pressed", soundEnabled ? "true" : "false");
    soundToggle.setAttribute("aria-label", soundEnabled ? translate("soundDisable") : translate("soundEnable"));
    soundToggle.innerHTML = soundEnabled
      ? '<i class="fas fa-volume-up" aria-hidden="true"></i><span>' + escapeHtml(translate("soundOn")) + '</span>'
      : '<i class="fas fa-volume-mute" aria-hidden="true"></i><span>' + escapeHtml(translate("soundOff")) + '</span>';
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

  async function getAudioContext() {
    const AudioCtor = window.AudioContext || window.webkitAudioContext;
    if (!AudioCtor) {
      return null;
    }

    if (!audioContext) {
      audioContext = new AudioCtor();
    }

    if (audioContext.state === "suspended" && typeof audioContext.resume === "function") {
      await audioContext.resume();
    }

    return audioContext;
  }

  function toneSettings(type) {
    if (type === "error") {
      return { frequencies: [180, 145], duration: 0.18, volume: 0.11 };
    }
    if (type === "receive") {
      return { frequencies: [520, 660], duration: 0.11, volume: 0.09 };
    }
    if (type === "enable") {
      return { frequencies: [440, 660], duration: 0.16, volume: 0.13 };
    }
    return { frequencies: [420], duration: 0.1, volume: 0.08 };
  }

  function playTone(context, type) {
    const settings = toneSettings(type);
    const now = context.currentTime;

    settings.frequencies.forEach(function (frequency, index) {
      const start = now + index * Math.max(0.045, settings.duration * 0.55);
      const oscillator = context.createOscillator();
      const gain = context.createGain();

      oscillator.type = "sine";
      oscillator.frequency.setValueAtTime(frequency, start);
      gain.gain.setValueAtTime(0.0001, start);
      gain.gain.exponentialRampToValueAtTime(settings.volume, start + 0.012);
      gain.gain.exponentialRampToValueAtTime(0.0001, start + settings.duration);
      oscillator.connect(gain).connect(context.destination);
      oscillator.start(start);
      oscillator.stop(start + settings.duration + 0.025);
    });
  }

  async function playAssistantCue(type, options) {
    if (!soundEnabled && !(options && options.force)) {
      return;
    }

    try {
      const context = await getAudioContext();
      if (!context || context.state === "suspended") {
        return;
      }

      primeAudioContext(context);
      playTone(context, type);
    } catch (_error) {
      // Keep chat usable if audio is blocked by the browser.
    }
  }
  function primeAudioContext(context) {
    if (!context || context.__askZicoPrimed) {
      return;
    }

    try {
      const source = context.createBufferSource();
      source.buffer = context.createBuffer(1, 1, 22050);
      source.connect(context.destination);
      source.start(0);
      context.__askZicoPrimed = true;
    } catch (_error) {
      // Some iOS/WebKit builds reject silent unlock buffers; the tone path remains best-effort.
    }
  }

  function updateCharacterCounter() {
    if (!characterCounter) {
      return;
    }
    const remaining = Math.max(0, maxMessageChars - input.value.length);
    const usageRatio = maxMessageChars > 0 ? input.value.length / maxMessageChars : 0;
    characterCounter.hidden = usageRatio <= 0.75 && remaining > 0;
    characterCounter.textContent = translate("characterRemaining", { remaining: remaining, limit: maxMessageChars });
    characterCounter.classList.toggle("is-over-limit", remaining <= 0);
  }

  function normalizeUserId(value) {
    if (value === null || value === undefined) {
      return null;
    }

    const normalized = String(value).trim();
    return normalized ? normalized : null;
  }

  function appendUserMessage(message, createdAt) {
    const article = createElement("article", "ai-beta-message ai-beta-message-user");
    const body = createElement("div", "ai-beta-message-body");
    const text = createElement("span", "ai-beta-message-text");
    text.textContent = message;
    body.appendChild(text);
    appendMessageTimestamp(body, createdAt);
    article.appendChild(body);
    appendToThread(article);
    return article;
  }

  function appendLoadingMessage() {
    const article = createElement("article", "ai-beta-message ai-beta-message-assistant ai-beta-loading");
    const body = createElement("div", "ai-beta-message-body");
    body.innerHTML = '<span class="ai-beta-loading-dots" aria-hidden="true"><i></i><i></i><i></i></span><span class="ai-beta-loading-text"></span>';
    const label = body.querySelector(".ai-beta-loading-text");
    const showStep = function (key) {
      label.dataset.aiBetaI18n = key;
      label.textContent = translate(key);
    };
    // The proxy returns one final response, so these steps follow typical timings.
    showStep("progressSearching");
    article.progressTimers = [
      window.setTimeout(showStep, 4500, "progressWriting"),
      window.setTimeout(showStep, 12000, "progressSlow"),
    ];
    article.appendChild(body);
    appendToThread(article);
    return article;
  }

  function removeLoadingMessage(article) {
    (article.progressTimers || []).forEach(function (timer) { window.clearTimeout(timer); });
    article.remove();
  }

  function displayResponse(data) {
    const answerDebug = data && data.debug && data.debug.answer;
    if (!answerDebug || answerDebug.mode !== "handoff") {
      return data;
    }

    const searchAction = { type: "navigate_to_url", label: translate("searchSite"), url: "/search.php" };
    // Without sources, the reply asks what the visitor meant and may suggest a page.
    if (data.answer && !(data.citations || []).length) {
      return {
        ...data,
        unanswered: true,
        citations: [],
        suggested_actions: (data.suggested_actions || []).concat(searchAction),
      };
    }

    // Sources attached to an unanswered question are only nearest matches, often unrelated.
    return {
      ...data,
      unanswered: true,
      answer: translate("unansweredMessage"),
      citations: [],
      suggested_actions: [searchAction],
    };
  }

  async function appendAssistantResponse(data, userMessage, createdAt, userArticle) {
    const article = createElement("article", "ai-beta-message ai-beta-message-assistant");
    const body = createElement("div", "ai-beta-message-body");
    const answerContainer = createElement("div", "ai-beta-typed-answer");
    const answer = answerTextFromData(data);
    resetTypingAutoScroll();

    body.appendChild(answerContainer);
    article.appendChild(body);
    thread.setAttribute("aria-busy", "true");
    thread.appendChild(article);
    await typeAssistantAnswer(answerContainer, answer);

    appendSources(body, data.citations, data.suggested_actions);
    appendMessageTimestamp(body, createdAt);
    const controls = data.unanswered
      ? createElement("div", "ai-beta-answer-actions")
      : renderFollowUpControls(data, userMessage, answer);
    body.appendChild(controls);
    appendHandover(controls, userMessage, answer, Boolean(data.unanswered));
    // Rate against the original response so logged sources stay accurate.
    body.appendChild(renderFeedbackControls(lastResponse));
    thread.removeAttribute("aria-busy");
    latestFollowUp = data.unanswered ? null : followUpContext(data, userMessage, answer);
    updateFollowUpBanner();
    if (!typingAutoScrollInterrupted) {
      scrollThreadToArticle(userArticle);
    }
  }

  function appendHandover(controls, question, answer, isMain) {
    const open = document.createElement("button");
    open.type = "button";
    open.className = isMain ? "btn btn-primary btn-rounded" : "ai-beta-follow-up-button";
    open.dataset.aiBetaI18n = isMain ? "handoverMain" : "handoverOption";
    open.textContent = translate(open.dataset.aiBetaI18n);
    open.addEventListener("click", function () {
      open.hidden = true;
      const panel = renderHandoverForm(question, answer, function () {
        panel.remove();
        open.hidden = false;
        open.focus();
      });
      controls.after(panel);
      panel.querySelector("textarea").focus({ preventScroll: true });
      panel.scrollIntoView({ behavior: prefersReducedMotion() ? "auto" : "smooth", block: "nearest" });
    });
    controls.appendChild(open);
  }

  function renderHandoverForm(question, answer, onCancel) {
    const panel = createElement("form", "ai-beta-handover");
    panel.noValidate = true;
    const localized = function (tag, className, key) {
      const element = createElement(tag, className);
      element.dataset.aiBetaI18n = key;
      element.textContent = translate(key);
      return element;
    };
    const field = function (tag, type, key, value) {
      const label = createElement("label", "");
      label.appendChild(localized("span", "", key));
      const control = createElement(tag, "form-control");
      if (type) control.type = type;
      control.value = value || "";
      label.appendChild(control);
      panel.appendChild(label);
      return control;
    };
    // The page's contact form is prefilled for signed-in visitors.
    const known = function (id) {
      const source = document.getElementById(id);
      return source ? source.value.trim() : "";
    };

    panel.appendChild(localized("p", "", "handoverIntro"));
    const questionInput = field("textarea", "", "handoverQuestion", question);
    questionInput.rows = 2;
    questionInput.maxLength = 500;
    const nameInput = field("input", "text", "handoverName", known("form-contact-name"));
    nameInput.autocomplete = "name";
    nameInput.maxLength = 80;
    const emailInput = field("input", "email", "handoverEmail", known("form-contact-email"));
    emailInput.autocomplete = "email";
    emailInput.dir = "ltr";

    const status = createElement("p", "ai-beta-handover-status");
    status.setAttribute("role", "status");
    const showStatus = function (key) {
      status.dataset.aiBetaI18n = key;
      status.textContent = translate(key);
    };
    const buttons = createElement("div", "ai-beta-answer-actions");
    const send = localized("button", "btn btn-primary btn-rounded", "handoverSend");
    send.type = "submit";
    const cancel = localized("button", "ai-beta-follow-up-button", "handoverCancel");
    cancel.type = "button";
    cancel.addEventListener("click", onCancel);
    buttons.appendChild(send);
    buttons.appendChild(cancel);
    panel.appendChild(status);
    panel.appendChild(buttons);

    panel.addEventListener("submit", async function (event) {
      event.preventDefault();
      const text = questionInput.value.trim();
      const name = nameInput.value.trim();
      const email = emailInput.value.trim();
      if (text.length < 2 || name.length < 2 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        showStatus("handoverIncomplete");
        return;
      }
      send.disabled = true;
      showStatus("handoverSending");
      try {
        const response = await fetch("/php/send-contact-email.php", {
          method: "POST",
          credentials: "same-origin",
          headers: { "content-type": "application/json" },
          body: JSON.stringify({
            name: name,
            email: email,
            subject: "سؤال من Ask Zico",
            message: text + "\n\nرد ذيكو:\n" + String(answer || "").slice(0, 1200),
          }),
        });
        if (!response.ok || (await response.text()).trim() !== "0") {
          throw new Error("handover_failed");
        }
        showStatus("handoverSent");
        panel.classList.add("is-sent");
        panel.replaceChildren(status);
      } catch (_error) {
        send.disabled = false;
        showStatus("handoverFailed");
      }
    });
    return panel;
  }

  function appendSources(body, citations, actions) {
    const sources = Array.isArray(citations) ? citations : [];
    const sourceUrls = new Set(sources.map(function (citation) { return citation && citation.url; }));
    const extraActions = (Array.isArray(actions) ? actions : []).filter(function (action) {
      return action && !sourceUrls.has(action.url);
    });
    if (sources.length > 0) {
      body.appendChild(renderCitations(sources));
    }
    if (extraActions.length > 0) {
      body.appendChild(renderSuggestedActions(extraActions));
    }
  }

  function plainSnippet(value, title) {
    const text = String(value || "")
      .replace(/^\s*#{1,6}\s*/gm, "")
      .replace(/\s#{1,6}\s+/g, " ")
      .replace(/\*\*|__|`/g, "")
      .replace(/^\s*[-*>]\s+/gm, "")
      .replace(/\s+/g, " ")
      .trim();
    const heading = String(title || "").trim();
    return heading && text.startsWith(heading + " ") ? text.slice(heading.length).trim() : text;
  }

  function appendAssistantError(message, messageKey) {
    const article = createElement("article", "ai-beta-message ai-beta-message-assistant ai-beta-message-error");
    const body = createElement("div", "ai-beta-message-body");
    if (messageKey) body.dataset.aiBetaLocaleMessageKey = messageKey;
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
    title.dataset.aiBetaI18n = "sourcesTitle";
    title.textContent = translate("sourcesTitle");
    section.appendChild(title);

    let hymnCount = 0;
    citations.slice(0, 4).forEach(function (citation) {
      if (!citation || !citation.url) {
        return;
      }

      const link = createElement("a", "ai-beta-citation");
      link.href = citation.url;
      link.target = "_blank";
      link.rel = "noopener";
      link.setAttribute("lang", "ar");
      link.setAttribute("dir", "rtl");

      const label = createElement("strong", "");
      label.textContent = citation.title || translate("sourceFallback");
      if (!citation.title) label.dataset.aiBetaI18n = "sourceFallback";
      link.appendChild(label);

      const snippetText = plainSnippet(citation.snippet, citation.title);
      if (snippetText) {
        const snippet = createElement("span", "");
        snippet.textContent = snippetText;
        link.appendChild(snippet);
      }

      section.appendChild(link);
      const hymnPage = hymnPageFromUrl(citation.url);
      if (hymnPage && hymnCount < 2) {
        hymnCount += 1;
        void appendHymnMedia(link, hymnPage, citation);
      }
    });

    return section;
  }

  function hymnPageFromUrl(value) {
    try {
      const url = new URL(value, window.location.href);
      return url.hostname === "madraset-elshamamsa.com" && /^\/al7an\/php\/.+\.php$/.test(url.pathname) ? url.pathname : null;
    } catch (_error) {
      return null;
    }
  }

  // An answer stays complete without its recordings, so a failed request adds nothing.
  async function appendHymnMedia(link, hymnPage, citation) {
    let media;
    try {
      const response = await fetch("/chatbot/hymn-media.php?page=" + encodeURIComponent(hymnPage));
      if (!response.ok) {
        return;
      }
      media = await response.json();
    } catch (_error) {
      return;
    }
    const recordings = Array.isArray(media.recordings) ? media.recordings : [];
    if (!recordings.length && !media.pdf) {
      return;
    }

    const block = createElement("div", "ai-beta-hymn-media");
    recordings.slice(0, 2).forEach(function (recording) {
      const label = createElement("span", "");
      label.textContent = recording.label;
      const player = document.createElement("audio");
      player.controls = true;
      player.preload = "none";
      player.src = recording.src;
      player.setAttribute("aria-label", (citation.title || "") + " - " + recording.label);
      player.addEventListener("play", pauseOtherRecordings);
      player.addEventListener("error", function () {
        label.remove();
        player.remove();
      });
      block.append(label, player);
    });

    const links = createElement("div", "ai-beta-hymn-links");
    if (media.pdf) {
      links.appendChild(hymnLink(media.pdf, "hymnPdf", "fa-file-pdf"));
    }
    if (recordings.length > 2) {
      links.appendChild(hymnLink(citation.url, "hymnMoreRecordings", "fa-headphones"));
    }
    block.appendChild(links);
    link.after(block);
  }

  function hymnLink(url, messageKey, iconClass) {
    const link = createElement("a", "ai-beta-suggested-link");
    link.href = url;
    link.target = "_blank";
    link.rel = "noopener";
    const icon = createElement("i", "fas " + iconClass + " me-1");
    icon.setAttribute("aria-hidden", "true");
    const text = createElement("span", "");
    text.dataset.aiBetaI18n = messageKey;
    text.textContent = translate(messageKey);
    link.append(icon, text);
    return link;
  }

  function pauseOtherRecordings(event) {
    document.querySelectorAll(".ai-beta-hymn-media audio").forEach(function (player) {
      if (player !== event.currentTarget) {
        player.pause();
      }
    });
  }

  function renderSuggestedActions(actions, options) {
    const section = createElement("section", "ai-beta-suggested");
    actions.slice(0, 3).forEach(function (action) {
      if (!action || action.type !== "navigate_to_url" || !action.url) {
        return;
      }

      const link = createElement("a", "ai-beta-suggested-link");
      link.href = action.url;
      link.target = "_blank";
      link.rel = "noopener";
      const quotaActionKey = options && options.quota ? quotaActionLocaleKey(action) : "";
      link.textContent = options && options.quota
        ? localizedQuotaActionLabel(action)
        : action.label || translate("openSource");
      if (quotaActionKey) {
        link.dataset.aiBetaLocaleActionKey = quotaActionKey;
      } else if (!action.label) {
        link.dataset.aiBetaI18n = "openSource";
      }
      section.appendChild(link);
    });
    return section;
  }

  function localizedQuotaActionLabel(action) {
    const key = quotaActionLocaleKey(action);
    if (key) return translate(key);
    return action && action.label || translate("openSource");
  }

  function quotaActionLocaleKey(action) {
    if (!action || typeof action.url !== "string") return "";
    try {
      const target = new URL(action.url, window.location.origin);
      if (target.origin !== window.location.origin) return "";
      if (target.pathname === "/search.php") return "searchSite";
      if (target.pathname === "/" && target.hash === "#categoriesSection") return "libraries";
    } catch (_error) {
      return "";
    }
    return "";
  }

  function pageTopicFromLink() {
    const params = new URLSearchParams(window.location.search);
    const title = (params.get("about") || "").replace(/\s+/g, " ").trim().slice(0, 120);
    if (!title) {
      return null;
    }
    const kind = params.get("kind");
    const page = params.get("page") || "";
    return {
      title: title,
      kind: ["hymn", "bible", "verse", "lesson", "seneksar"].includes(kind) ? kind : "article",
      url: window.location.origin + (/^\/(?!\/)/.test(page) ? page : "/ask-zico.php"),
    };
  }

  function initializePageTopicBanner() {
    if (!pageTopic) {
      return;
    }
    pageTopicBanner = createElement("div", "ai-beta-page-topic");
    form.parentNode.insertBefore(pageTopicBanner, form);
    input.maxLength = maxMessageChars - pageTopic.title.length - 12;
    renderPageTopicBanner();
  }

  function renderPageTopicBanner() {
    if (!pageTopicBanner) {
      return;
    }
    const label = createElement("strong", "ai-beta-page-topic-title");
    label.textContent = translate("pageTopicLabel", { title: pageTopic.title });
    const clear = createElement("button", "ai-beta-follow-up-clear");
    clear.type = "button";
    clear.setAttribute("aria-label", translate("pageTopicClear"));
    clear.innerHTML = '<i class="fas fa-times" aria-hidden="true"></i>';
    clear.addEventListener("click", clearPageTopic);
    pageTopicBanner.replaceChildren(label, clear);
    // The examples help with the first question; afterwards the space goes to the answer.
    if (pageTopic.asked) {
      return;
    }
    [1, 2].forEach(function (number) {
      const example = createElement("button", "ai-beta-suggested-link");
      example.type = "button";
      example.textContent = translate("pageTopic_" + pageTopic.kind + "_" + number);
      example.addEventListener("click", function () {
        if (isSending || quotaLocked) {
          return;
        }
        clearFollowUpContext();
        input.value = example.textContent;
        void submitMessage();
      });
      pageTopicBanner.appendChild(example);
    });
  }

  function clearPageTopic() {
    pageTopic = null;
    pageTopicBanner.remove();
    pageTopicBanner = null;
    input.maxLength = maxMessageChars;
    window.history.replaceState(null, "", window.location.pathname);
    updateFollowUpBanner();
    input.focus();
  }

  function initializeFollowUpBanner() {
    followUpBanner = createElement("div", "ai-beta-follow-up-context");
    followUpBanner.setAttribute("aria-live", "polite");
    followUpBanner.hidden = true;

    const text = createElement("span", "ai-beta-follow-up-text");
    followUpBanner.appendChild(text);

    const latestButton = document.createElement("button");
    latestButton.type = "button";
    latestButton.className = "ai-beta-follow-up-button ai-beta-follow-up-latest";
    latestButton.innerHTML = '<i class="fas fa-reply" aria-hidden="true"></i><span></span>';
    latestButton.addEventListener("click", function () { activateFollowUp(latestFollowUp); });
    followUpBanner.appendChild(latestButton);

    const clearButton = document.createElement("button");
    clearButton.type = "button";
    clearButton.className = "ai-beta-follow-up-clear";
    clearButton.setAttribute("aria-label", translate("followUpCancel"));
    clearButton.innerHTML = '<i class="fas fa-times" aria-hidden="true"></i><span>' + escapeHtml(translate("followUpNewQuestion")) + '</span>';
    clearButton.querySelector("span").dataset.aiBetaI18n = "followUpNewQuestion";
    clearButton.addEventListener("click", function () {
      automaticFollowUpDismissed = isAutomaticFollowUp;
      clearFollowUpContext();
      input.focus();
    });
    followUpBanner.appendChild(clearButton);

    form.parentNode.insertBefore(followUpBanner, form);
    updateFollowUpBanner();
  }

  function renderFollowUpControls(data, userMessage, answer) {
    const controls = createElement("div", "ai-beta-answer-actions");
    const reply = document.createElement("button");
    reply.type = "button";
    reply.className = "ai-beta-follow-up-button";
    reply.innerHTML = '<i class="fas fa-reply" aria-hidden="true"></i><span>' + escapeHtml(translate("followUpAction")) + '</span>';
    reply.querySelector("span").dataset.aiBetaI18n = "followUpAction";
    reply.addEventListener("click", function () {
      setFollowUpContext(data, userMessage, answer);
    });
    controls.appendChild(reply);
    return controls;
  }

  function setFollowUpContext(data, userMessage, answer) {
    activateFollowUp(followUpContext(data, userMessage, answer));
  }

  function followUpContext(data, userMessage, answer) {
    const messageId = typeof data.message_id === "string" ? data.message_id : null;
    if (!messageId) {
      return null;
    }

    return {
      parent_message_id: messageId,
      previous_user_message: String(data.followUpQuestion || userMessage || "").trim(),
      previous_assistant_answer: answerForFollowUp(answer),
      previous_cited_chunk_ids: citedChunkIdsFromResponse(data),
    };
  }

  // A follow-up such as "why?" names no topic, so the question that started the topic goes first.
  function questionForFollowUp(message, followUp) {
    const question = message.replace(/\s+/g, " ").trim();
    return followUp ? followUp.previous_user_message.split("\n")[0] + "\n" + question : question;
  }

  // The proxy drops a follow-up whose answer is longer. Array.from keeps emoji whole.
  function answerForFollowUp(answer) {
    return Array.from(String(answer || "").trim()).slice(0, 1200).join("");
  }

  function activateFollowUp(context) {
    if (!context || quotaLocked) {
      return;
    }

    activeFollowUp = context;
    isAutomaticFollowUp = false;
    updateFollowUpBanner();
    input.focus();
  }

  // A short reply that names no topic continues the last answer. The banner shows it, and the visitor can cancel.
  function syncAutomaticFollowUp() {
    window.clearTimeout(automaticFollowUpTimer);
    if (isSending || quotaLocked) {
      return;
    }
    if (!input.value.trim()) {
      automaticFollowUpDismissed = false;
    }
    // The first question from a page link is about that page, not an older answer.
    const isAboutNewPage = pageTopic && !pageTopic.asked;
    const continuesLastAnswer = !isAboutNewPage && needsLastAnswer(input.value);
    if (activeFollowUp) {
      if (isAutomaticFollowUp && !continuesLastAnswer) {
        clearFollowUpContext();
      }
    } else if (latestFollowUp && continuesLastAnswer && !automaticFollowUpDismissed) {
      activeFollowUp = latestFollowUp;
      isAutomaticFollowUp = true;
      updateFollowUpBanner();
    }
  }

  function normalizeForFollowUp(value) {
    return value.normalize("NFKC").toLowerCase()
      .replace(/[\u064B-\u065F\u0640]/g, "")
      .replace(/[إأآٱ]/g, "ا").replace(/ؤ/g, "و").replace(/ئ/g, "ي").replace(/ى/g, "ي").replace(/ة/g, "ه")
      .replace(/[^\p{L}\p{N}]+/gu, " ").trim();
  }

  function needsLastAnswer(message) {
    const words = normalizeForFollowUp(message).split(" ").filter(Boolean);
    return words.length > 0 && words.length <= MAX_WORDS &&
      words.every((word) => WORDS_WITHOUT_A_TOPIC.has(word) || (word.startsWith("و") && WORDS_WITHOUT_A_TOPIC.has(word.slice(1))));
  }

  function clearFollowUpContext() {
    activeFollowUp = null;
    isAutomaticFollowUp = false;
    updateFollowUpBanner();
  }

  function updateFollowUpBanner() {
    if (!followUpBanner) {
      return;
    }

    const label = followUpBanner.querySelector(".ai-beta-follow-up-text");
    const latestButton = followUpBanner.querySelector(".ai-beta-follow-up-latest");
    const clearButton = followUpBanner.querySelector(".ai-beta-follow-up-clear");
    const isActive = Boolean(activeFollowUp);

    followUpBanner.classList.toggle("is-active", isActive);
    followUpBanner.hidden = quotaLocked || (!isActive && !latestFollowUp);
    label.hidden = !isActive;
    label.textContent = translate("followUpActive");
    latestButton.hidden = isActive;
    latestButton.title = translate("followUpIndependent");
    latestButton.querySelector("span").textContent = translate("followUpLatest");
    clearButton.hidden = !isActive;
    clearButton.setAttribute("aria-label", translate("followUpCancel"));
    if (!quotaLocked) {
      input.setAttribute("placeholder", translate(isActive ? "followUpPlaceholder" : pageTopic ? "pageTopicPlaceholder" : "placeholder"));
    }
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

  function appendMessageTimestamp(body, createdAt) {
    const label = formatExactTimestamp(createdAt);
    if (!label) {
      return;
    }

    const time = createElement("time", "ai-beta-message-time");
    time.dateTime = new Date(Date.parse(createdAt)).toISOString();
    time.dataset.aiBetaTimestamp = createdAt;
    time.textContent = label;
    body.appendChild(time);
  }

  function renderFeedbackControls(data) {
    const controls = createElement("div", "ai-beta-feedback");
    controls.dataset.aiBetaI18nAriaLabel = "feedbackLabel";
    controls.setAttribute("aria-label", translate("feedbackLabel"));

    const up = createFeedbackButton("up", translate("feedbackUseful"), "fas fa-thumbs-up", data);
    const down = createFeedbackButton("down", translate("feedbackNotUseful"), "fas fa-thumbs-down", data);
    controls.appendChild(up);
    controls.appendChild(down);
    return controls;
  }

  function createFeedbackButton(rating, label, iconClass, data) {
    const button = document.createElement("button");
    button.type = "button";
    button.className = "ai-beta-feedback-button";
    button.setAttribute("aria-label", label);
    button.dataset.aiBetaI18nAriaLabel = rating === "up" ? "feedbackUseful" : "feedbackNotUseful";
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
      saved.dataset.aiBetaI18n = "feedbackSaved";
      saved.textContent = translate("feedbackSaved");
      controls.appendChild(saved);
    } catch (_error) {
      buttons.forEach(function (item) {
        item.disabled = false;
        item.classList.remove("is-selected");
      });
      const failed = createElement("span", "ai-beta-feedback-status is-error");
      failed.dataset.aiBetaI18n = "feedbackFailed";
      failed.textContent = translate("feedbackFailed");
      controls.appendChild(failed);
    }
  }

  async function typeAssistantAnswer(container, markdown) {
    if (prefersReducedMotion() || markdown.length > 4500) {
      container.appendChild(renderMarkdown(markdown));
      return;
    }

    isTypingAssistantAnswer = true;
    container.classList.add("is-typing");
    const lines = markdown.split(/\r?\n/);
    // Reveal any answer in about the same short time, however long it is.
    const groupSize = Math.max(1, Math.ceil((markdown.match(/\S+/g) || []).length / maxTypingSteps));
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
        await typeTextInto(item, line.replace(/^[-*]\s+/, ""), groupSize);
        continue;
      }

      list = null;
      const paragraph = document.createElement("p");
      container.appendChild(paragraph);
      await typeTextInto(paragraph, line, groupSize);
    }

    container.classList.remove("is-typing");
    container.replaceChildren(renderMarkdown(markdown));
    isTypingAssistantAnswer = false;
  }

  async function typeTextInto(element, text, groupSize) {
    const tokens = text.match(/\S+\s*/g) || [text];
    let rendered = "";

    for (let index = 0; index < tokens.length; index += groupSize) {
      rendered += tokens.slice(index, index + groupSize).join("");
      element.textContent = rendered;
      if (!typingAutoScrollInterrupted) {
        scrollThreadToArticle(lastUserArticle());
      }
      await sleep(typingStepMs);
    }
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

  function lastUserArticle() {
    const articles = thread.querySelectorAll(".ai-beta-message-user");
    return articles[articles.length - 1] || null;
  }

  // Keep the question at the top so its answer is read from the first line.
  function scrollThreadToArticle(article) {
    if (!article) {
      return;
    }
    const offset = article.getBoundingClientRect().top - thread.getBoundingClientRect().top;
    thread.scrollTo({ top: thread.scrollTop + offset - 8, behavior: prefersReducedMotion() ? "auto" : "smooth" });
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
    return getOrCreateStoredId(conversationStorageKey());
  }

  function storageOwnerKey() {
    const normalized = normalizeUserId(userId);
    return normalized ? "user:" + normalized : "device:" + assistantDeviceId;
  }

  function historyStorageKey() {
    return historyStorageKeyPrefix + ":" + storageOwnerKey();
  }

  function conversationStorageKey() {
    return conversationStorageKeyPrefix + ":" + storageOwnerKey();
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
