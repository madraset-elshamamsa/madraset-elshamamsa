<?php
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/secrets_loader.php';

const ASSISTANT_ASSET_REVISION = '19';

if (!function_exists('esc')) {
    function esc($string)
    {
        return htmlspecialchars((string) $string, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('assistant_negotiate_locale')) {
    function assistant_negotiate_locale(string $header): string
    {
        $supported = ['ar', 'en'];
        $candidates = [];
        foreach (preg_split('/\s*,\s*/', strtolower($header), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $position => $entry) {
            $parts = preg_split('/\s*;\s*/', $entry) ?: [];
            $language = explode('-', trim((string) ($parts[0] ?? '')))[0];
            if (!in_array($language, $supported, true)) {
                continue;
            }
            $quality = 1.0;
            foreach (array_slice($parts, 1) as $parameter) {
                if (str_starts_with($parameter, 'q=')) {
                    $quality = max(0.0, min(1.0, (float) substr($parameter, 2)));
                }
            }
            if ($quality > 0 && (!isset($candidates[$language]) || $quality > $candidates[$language]['quality'])) {
                $candidates[$language] = ['quality' => $quality, 'position' => $position];
            }
        }
        uasort($candidates, static function (array $left, array $right): int {
            return $right['quality'] <=> $left['quality'] ?: $left['position'] <=> $right['position'];
        });
        return (string) (array_key_first($candidates) ?? 'ar');
    }
}

if (!function_exists('assistant_localize_contact_html')) {
    function assistant_localize_contact_html(string $html, array $copy): string
    {
        return str_replace(
            [
                'حابب يوصلك كل جديد؟',
                '>اشترك في ال Notifications من هنا</a>',
                '<i class="fas fa-user me-1"></i>الاسم (ثنائي)</label>',
                'class="fas fa-pencil-alt me-1"></i>الرسالة</label>',
                '>ابعت</button>',
            ],
            [
                esc($copy['contactNotifications']),
                '>' . esc($copy['contactNotificationsLink']) . '</a>',
                '<i class="fas fa-user me-1"></i>' . esc($copy['contactName']) . '</label>',
                'class="fas fa-pencil-alt me-1"></i>' . esc($copy['contactMessage']) . '</label>',
                '>' . esc($copy['contactSend']) . '</button>',
            ],
            $html
        );
    }
}

$assistantUserId = null;
if (isset($session) && is_array($session) && isset($session['user_id'])) {
    $assistantUserId = $session['user_id'];
} else {
    try {
        $assistantUserId = SessionManager::getUserId();
    } catch (Throwable $e) {
        $assistantUserId = null;
    }
}
$assistantInitialLocale = assistant_negotiate_locale((string) ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''));
$assistantMessages = [
    'ar' => [
        'pageTitle' => 'Ask Zico | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي',
        'description' => 'اسأل ذيكو عن الحاجات الموجودة على موقع مدرسة الشمامسة، ولو الإجابة موجودة هيقولها مع مراجع تساعدك تكمل قراءة ومراجعة.',
        'introTitle' => 'Ask Zico',
        'zicoLabel' => 'ذيكو مساعد مدرسة الشمامسة',
        'zicoReady' => 'ذيكو جاهز يساعدك',
        'zicoIntro' => 'اسأل سؤال واضح، وهو يدور في مصادر الموقع ويعرض لك المراجع المتاحة.',
        'introLead' => 'اسأل ذيكو عن الحاجات الموجودة على الموقع، ولو الإجابة موجودة هيقولها مع مراجع تساعدك تكمل قراءة ومراجعة.',
        'usageLabel' => 'طريقة استخدام Ask Zico',
        'usageAsk' => 'اسأل أسئلة في مواضيع ومكتبات المدرسة.',
        'usageSources' => 'راجع المصادر التي بتظهر مع الإجابة للمزيد من السياق.',
        'usageHonesty' => 'لو المعلومة مش موجودة أو مش مؤكدة، ذيكو هيقول لك بدل ما يخمّن.',
        'qualityHint' => 'لإجابة أدق، اكتب تفاصيل أكتر: اسم الشخص أو الموضوع أو السفر أو المكان اللي عايز تعرف عنه، واسأل سؤال واحد في وقت واحد.',
        'startChat' => 'ابدأ 🚀',
        'feedbackSection' => 'ملاحظات عن Ask Zico',
        'feedbackIntro' => 'لو قابلتك مشكلة كبيرة في Ask Zico أو عندك اقتراح لتحسينه، ابعت لنا التفاصيل هنا.',
        'feedbackLike' => 'إيه اللي عاجبك وحابب نركّز عليه أكتر؟',
        'feedbackImprove' => 'إيه اللي محتاج يتحسن؟ وإزاي نقدر نطوره؟',
        'feedbackValue' => 'أي تعليق أو اقتراح هيفيدنا جداً.',
        'contactName' => 'الاسم (ثنائي)',
        'contactMessage' => 'الرسالة',
        'contactSend' => 'ابعت',
        'contactNotifications' => 'حابب يوصلك كل جديد؟',
        'contactNotificationsLink' => 'اشترك في الإشعارات من هنا',
        'chatLabel' => 'Ask Zico',
        'chatTools' => 'أدوات المحادثة',
        'zicoName' => 'ذيكو',
        'newChat' => 'سؤال جديد',
        'history' => 'السجل',
        'historyDescription' => 'آخر 50 محادثة هتفضل موجودة هنا.',
        'historyClose' => 'إغلاق السجل',
        'historyEmpty' => 'لسه مفيش أسئلة محفوظة.',
        'historyClear' => 'مسح كل المحادثات القديمة',
        'soundOff' => 'الصوت مقفول',
        'backToPage' => 'الرجوع للصفحة',
        'welcome' => 'أهلاً بيك 👋. اكتب سؤالك بالعربي أو بالإنجليزي، وأنا هحاول أجاوبك من مصادر الموقع.',
        'inputLabel' => 'اكتب سؤالك',
        'placeholder' => 'مثلاً: مين هو برزلاي الجلعادي؟',
        'characterInitial' => 'فاضل 400 من 400 حرف',
        'send' => 'اسأل',
        'aiWarning' => 'ده AI وممكن يغلط. راجع المصادر، واستخدم 👍 / 👎 لتقييم الإجابات. للمشاكل الكبيرة أو اقتراحات التحسين،',
        'feedbackLink' => 'ابعت لنا من هنا',
        'languageSwitcher' => 'لغة الواجهة',
        'arabic' => 'العربية',
        'english' => 'English',
    ],
    'en' => [
        'pageTitle' => 'Ask Zico | Deacons School | St. Mary Church, Dokki',
        'description' => 'Ask Zico about content published by Deacons School and get grounded answers with references for further reading.',
        'introTitle' => 'Ask Zico',
        'zicoLabel' => 'Zico, the Deacons School assistant',
        'zicoReady' => 'Zico is ready to help',
        'zicoIntro' => 'Ask a clear question and Zico will search the site sources and show the available references.',
        'introLead' => 'Ask Zico about content on the site. When an answer is available, you will get references for further reading and review.',
        'usageLabel' => 'How to use Ask Zico',
        'usageAsk' => 'Ask about topics and libraries available through Deacons School.',
        'usageSources' => 'Review the sources shown with each answer for more context.',
        'usageHonesty' => 'If information is missing or uncertain, Zico will say so instead of guessing.',
        'qualityHint' => 'For a more accurate answer, add details such as the person, topic, Bible book, or place, and ask one question at a time.',
        'startChat' => 'Start 🚀',
        'feedbackSection' => 'Ask Zico feedback',
        'feedbackIntro' => 'If you find a serious problem in Ask Zico or have an improvement idea, send us the details here.',
        'feedbackLike' => 'What works well, and what should we focus on more?',
        'feedbackImprove' => 'What needs improvement, and how can we make it better?',
        'feedbackValue' => 'Every comment or suggestion helps us improve.',
        'contactName' => 'Name',
        'contactMessage' => 'Message',
        'contactSend' => 'Send',
        'contactNotifications' => 'Want to hear about new content?',
        'contactNotificationsLink' => 'Subscribe to notifications here',
        'chatLabel' => 'Ask Zico',
        'chatTools' => 'Chat tools',
        'zicoName' => 'Zico',
        'newChat' => 'New question',
        'history' => 'History',
        'historyDescription' => 'Your latest 50 chats will stay here.',
        'historyClose' => 'Close history',
        'historyEmpty' => 'No saved questions yet.',
        'historyClear' => 'Clear all old chats',
        'soundOff' => 'Sound off',
        'backToPage' => 'Back to page',
        'welcome' => 'Welcome 👋. Ask in Arabic or English, and I will answer from the site sources.',
        'inputLabel' => 'Write your question',
        'placeholder' => 'For example: Who is Barzillai the Gileadite?',
        'characterInitial' => '400 of 400 characters left',
        'send' => 'Ask',
        'aiWarning' => 'AI can make mistakes. Review the sources and use 👍 / 👎 to rate answers. For serious problems or improvement ideas,',
        'feedbackLink' => 'send us feedback here',
        'languageSwitcher' => 'Interface language',
        'arabic' => 'العربية',
        'english' => 'English',
    ],
];
$assistantCopy = $assistantMessages[$assistantInitialLocale];
$assistantConfig = [
    'messageEndpoint' => '/chatbot/ask-zico-message.php',
    'userId' => $assistantUserId,
    'maxMessageChars' => 400,
    'locale' => $assistantInitialLocale,
    'messages' => $assistantMessages,
    'turnstileSiteKey' => (string) site_secret('ASSISTANT_TURNSTILE_SITE_KEY', ''),
];
$zicoAvatarUrl = 'https://assets.madraset-elshamamsa.com/images/chatbot/ZicoAvatarSmall.png';
$zicoAvatarFullUrl = 'https://assets.madraset-elshamamsa.com/images/chatbot/ZicoAvatarFull.png';

?>

<!DOCTYPE html>
<html lang="<?php echo $assistantInitialLocale; ?>"
    dir="<?php echo $assistantInitialLocale === "en" ? "ltr" : "rtl"; ?>">

<head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <?php
    $pageTitle = $assistantCopy['pageTitle'];
    $libraryContainer = "";
    $pageShortTitle = $assistantCopy['introTitle'];
    ?>
    <title><?php echo $pageTitle; ?></title>
    <link rel="canonical" href="https://madraset-elshamamsa.com/ask-zico.php">
    <?php $pageDescription = $assistantCopy['description'];
    echo '<meta name="description" content="' . esc($pageDescription) . '">'; ?>
    <meta property="og:url" content="https://madraset-elshamamsa.com/ask-zico.php" />
    <meta property="og:image" content="https://assets.madraset-elshamamsa.com/images/chatbot/ZicoAvatarFull.png" />
    <link rel="stylesheet" href="https://assets.madraset-elshamamsa.com/static-js-css/chatbot/ai-beta.css?v=<?php echo ASSISTANT_ASSET_REVISION; ?>">
</head>

<body class="ai-beta-view-page ask-zico-page">
    <header>
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/top-navbar.php'; ?>
    </header>

    <main>
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/breadcrumb.php'; ?>
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/announcement.php'; ?>
        <div class="ai-beta-page-view" id="aiBetaPageView">
            <section class="container card mt-1 mb-3 ai-beta-intro">
                <div class="ai-beta-intro-toolbar">
                    <div class="ai-beta-language-switcher" role="group"
                        data-ai-beta-i18n-aria-label="languageSwitcher"
                        aria-label="<?php echo esc($assistantCopy['languageSwitcher']); ?>">
                        <button type="button" data-ai-beta-locale="ar"
                            aria-pressed="<?php echo $assistantInitialLocale === 'ar' ? 'true' : 'false'; ?>">العربية</button>
                        <button type="button" data-ai-beta-locale="en"
                            aria-pressed="<?php echo $assistantInitialLocale === 'en' ? 'true' : 'false'; ?>">English</button>
                    </div>
                </div>
                <div class="divider-new mt-2 mb-2">
                    <h1 class="text-center mx-3 fw-light" data-ai-beta-i18n="introTitle"><?php echo esc($pageShortTitle); ?></h1>
                </div>
                <div class="row">
                    <div class="col-12 col-lg-10 offset-lg-1">
                        <div class="ai-beta-page-zico my-2" data-ai-beta-i18n-aria-label="zicoLabel"
                            aria-label="<?php echo esc($assistantCopy['zicoLabel']); ?>">
                            <div class="ai-beta-page-zico-avatar-wrap" aria-hidden="true">
                                <img class="ai-beta-page-zico-avatar" src="<?php echo esc($zicoAvatarFullUrl); ?>"
                                    width="160" height="160" alt="" loading="lazy">
                            </div>
                            <div class="ai-beta-page-zico-copy">
                                <strong data-ai-beta-i18n="zicoReady"><?php echo esc($assistantCopy['zicoReady']); ?></strong>
                                <span data-ai-beta-i18n="zicoIntro"><?php echo esc($assistantCopy['zicoIntro']); ?></span>
                            </div>
                        </div>
                        <p class="lead fw-normal text-center" data-ai-beta-i18n="introLead"><?php echo esc($assistantCopy['introLead']); ?></p>
                        <ul class="ai-beta-usage-list" data-ai-beta-i18n-aria-label="usageLabel"
                            aria-label="<?php echo esc($assistantCopy['usageLabel']); ?>">
                            <li><i class="fas fa-search" aria-hidden="true"></i><span data-ai-beta-i18n="usageAsk"><?php echo esc($assistantCopy['usageAsk']); ?></span></li>
                            <li><i class="fas fa-link" aria-hidden="true"></i><span data-ai-beta-i18n="usageSources"><?php echo esc($assistantCopy['usageSources']); ?></span></li>
                            <li><i class="fas fa-info-circle" aria-hidden="true"></i><span data-ai-beta-i18n="usageHonesty"><?php echo esc($assistantCopy['usageHonesty']); ?></span></li>
                        </ul>
                        <p class="ai-beta-context-hint">
                            <i class="fas fa-lightbulb" aria-hidden="true"></i>
                            <span data-ai-beta-i18n="qualityHint"><?php echo esc($assistantCopy['qualityHint']); ?></span>
                        </p>
                        <div class="text-center mt-3">
                            <button class="btn btn-dark bg-dark-blue btn-rounded btn-lg fw-bold ai-beta-start-chat"
                                id="aiBetaStartChat" type="button">
                                <i class="fas fa-comments me-1" aria-hidden="true"></i>
                                <span data-ai-beta-i18n="startChat"><?php echo esc($assistantCopy['startChat']); ?></span>
                            </button>
                        </div>
                    </div>
                </div>
            </section>
            <section class="ai-beta-page-feedback" id="ai-beta-page-feedback"
                data-ai-beta-i18n-aria-label="feedbackSection" aria-label="<?php echo esc($assistantCopy['feedbackSection']); ?>">
                <div class="container card ai-beta-feedback-localized-copy" aria-labelledby="aiBetaFeedbackCopyTitle">
                    <h2 class="h4" id="aiBetaFeedbackCopyTitle" data-ai-beta-i18n="feedbackSection"><?php echo esc($assistantCopy['feedbackSection']); ?></h2>
                    <p><span aria-hidden="true">🤔</span><span data-ai-beta-i18n="feedbackIntro"><?php echo esc($assistantCopy['feedbackIntro']); ?></span></p>
                    <p><span aria-hidden="true">🥰</span><span data-ai-beta-i18n="feedbackLike"><?php echo esc($assistantCopy['feedbackLike']); ?></span></p>
                    <p><span aria-hidden="true">💡</span><span data-ai-beta-i18n="feedbackImprove"><?php echo esc($assistantCopy['feedbackImprove']); ?></span></p>
                    <p class="text-success fw-bold"><span data-ai-beta-i18n="feedbackValue"><?php echo esc($assistantCopy['feedbackValue']); ?></span></p>
                </div>
                <?php
                $stringForContactUs = $assistantCopy['feedbackIntro'];
                ob_start();
                include $_SERVER['DOCUMENT_ROOT'] . '/common/contact-us-form.php';
                $assistantContactHtml = (string) ob_get_clean();
                echo assistant_localize_contact_html($assistantContactHtml, $assistantCopy); ?>
            </section>
        </div>

        <div class="ai-beta-chat-view" id="aiBetaChatView" hidden>
            <section class="container card p-0 mb-5 ai-beta-chat" data-ai-beta-i18n-aria-label="chatLabel"
                aria-label="<?php echo esc($assistantCopy['chatLabel']); ?>">
                <div class="ai-beta-chat-tools align-items-center" data-ai-beta-i18n-aria-label="chatTools"
                    aria-label="<?php echo esc($assistantCopy['chatTools']); ?>">
                    <div class="ai-beta-zico-header d-flex align-items-center justify-content-center gap-2"
                        data-ai-beta-i18n-aria-label="zicoName" aria-label="<?php echo esc($assistantCopy['zicoName']); ?>">
                        <img class="ai-beta-zico-avatar" src="<?php echo esc($zicoAvatarUrl); ?>" width="40" height="40"
                            data-ai-beta-i18n-alt="zicoName" alt="<?php echo esc($assistantCopy['zicoName']); ?>" loading="lazy">
                        <span data-ai-beta-i18n="zicoName"><?php echo esc($assistantCopy['zicoName']); ?></span>
                    </div>
                    <div
                        class="ai-beta-chat-actions ai-beta-chat-actions-primary d-flex align-items-center justify-content-end gap-2">
                        <button class="ai-beta-new-chat" id="aiBetaNewChat" type="button"
                            data-ai-beta-i18n-aria-label="newChat" data-ai-beta-i18n-title="newChat"
                            aria-label="<?php echo esc($assistantCopy['newChat']); ?>" title="<?php echo esc($assistantCopy['newChat']); ?>">
                            <i class="fas fa-pen-to-square" aria-hidden="true"></i>
                        </button>
                        <button class="ai-beta-history-toggle" id="aiBetaHistoryToggle" type="button"
                            aria-expanded="false" aria-controls="aiBetaHistoryDrawer"
                            data-ai-beta-i18n-aria-label="history" data-ai-beta-i18n-title="history"
                            aria-label="<?php echo esc($assistantCopy['history']); ?>" title="<?php echo esc($assistantCopy['history']); ?>">
                            <i class="fas fa-clock-rotate-left" aria-hidden="true"></i>
                            <span data-ai-beta-i18n="history"><?php echo esc($assistantCopy['history']); ?></span>
                        </button>
                    </div>
                    <div
                        class="ai-beta-chat-actions ai-beta-chat-actions-secondary d-flex align-items-center justify-content-start gap-2">
                        <div class="ai-beta-language-switcher ai-beta-language-switcher-chat" role="group"
                            data-ai-beta-i18n-aria-label="languageSwitcher"
                            aria-label="<?php echo esc($assistantCopy['languageSwitcher']); ?>">
                            <button type="button" data-ai-beta-locale="ar"
                                data-ai-beta-i18n-aria-label="arabic"
                                aria-label="<?php echo esc($assistantCopy['arabic']); ?>"
                                aria-pressed="<?php echo $assistantInitialLocale === 'ar' ? 'true' : 'false'; ?>">ع</button>
                            <button type="button" data-ai-beta-locale="en"
                                data-ai-beta-i18n-aria-label="english"
                                aria-label="<?php echo esc($assistantCopy['english']); ?>"
                                aria-pressed="<?php echo $assistantInitialLocale === 'en' ? 'true' : 'false'; ?>">EN</button>
                        </div>
                        <button class="ai-beta-sound-toggle" id="aiBetaSoundToggle" type="button" aria-pressed="false">
                            <i class="fas fa-volume-mute" aria-hidden="true"></i>
                            <span data-ai-beta-i18n="soundOff"><?php echo esc($assistantCopy['soundOff']); ?></span>
                        </button>
                        <button class="ai-beta-close-chat" id="aiBetaCloseChat" type="button"
                            data-ai-beta-i18n-aria-label="backToPage" data-ai-beta-i18n-title="backToPage"
                            aria-label="<?php echo esc($assistantCopy['backToPage']); ?>" title="<?php echo esc($assistantCopy['backToPage']); ?>">
                            <i class="fas fa-arrow-left" aria-hidden="true"></i>
                            <span data-ai-beta-i18n="backToPage"><?php echo esc($assistantCopy['backToPage']); ?></span>
                        </button>
                    </div>
                </div>
                <aside class="ai-beta-history-drawer" id="aiBetaHistoryDrawer" data-ai-beta-i18n-aria-label="history"
                    aria-label="<?php echo esc($assistantCopy['history']); ?>" hidden>
                    <div class="ai-beta-history-panel" role="dialog" aria-modal="false"
                        aria-labelledby="aiBetaHistoryTitle">
                        <div class="ai-beta-history-header">
                            <div>
                                <h2 id="aiBetaHistoryTitle" data-ai-beta-i18n="history"><?php echo esc($assistantCopy['history']); ?></h2>
                                <p data-ai-beta-i18n="historyDescription"><?php echo esc($assistantCopy['historyDescription']); ?></p>
                            </div>
                            <button class="ai-beta-history-close" id="aiBetaHistoryClose" type="button"
                                data-ai-beta-i18n-aria-label="historyClose" aria-label="<?php echo esc($assistantCopy['historyClose']); ?>">
                                <i class="fas fa-times" aria-hidden="true"></i>
                            </button>
                        </div>
                        <div class="ai-beta-history-list" id="aiBetaHistoryList" role="list"></div>
                        <div class="ai-beta-history-empty" id="aiBetaHistoryEmpty" hidden>
                            <i class="fas fa-comments" aria-hidden="true"></i>
                            <span data-ai-beta-i18n="historyEmpty"><?php echo esc($assistantCopy['historyEmpty']); ?></span>
                        </div>
                        <div class="ai-beta-history-footer">
                            <button class="ai-beta-history-clear" id="aiBetaHistoryClear" type="button">
                                <i class="fas fa-trash" aria-hidden="true"></i>
                                <span data-ai-beta-i18n="historyClear"><?php echo esc($assistantCopy['historyClear']); ?></span>
                            </button>
                        </div>
                    </div>
                    <button class="ai-beta-history-backdrop" id="aiBetaHistoryBackdrop" type="button"
                        data-ai-beta-i18n-aria-label="historyClose" aria-label="<?php echo esc($assistantCopy['historyClose']); ?>"></button>
                </aside>
                <div class="ai-beta-thread" id="aiBetaThread" aria-live="polite">
                    <article class="ai-beta-message ai-beta-message-assistant">
                        <div class="ai-beta-message-body">
                            <p data-ai-beta-i18n="welcome"><?php echo esc($assistantCopy['welcome']); ?></p>
                            <p class="ai-beta-context-hint ai-beta-welcome-hint">
                                <i class="fas fa-lightbulb" aria-hidden="true"></i>
                                <span data-ai-beta-i18n="qualityHint"><?php echo esc($assistantCopy['qualityHint']); ?></span>
                            </p>
                        </div>
                    </article>
                </div>

                <form class="ai-beta-form align-items-end" id="aiBetaForm">
                    <label class="visually-hidden" for="aiBetaInput" data-ai-beta-i18n="inputLabel"><?php echo esc($assistantCopy['inputLabel']); ?></label>
                    <textarea id="aiBetaInput" rows="1" maxlength="400" data-ai-beta-i18n-placeholder="placeholder"
                        placeholder="<?php echo esc($assistantCopy['placeholder']); ?>"
                        required></textarea>
                    <div class="ai-beta-character-limit" id="aiBetaCharacterCounter" aria-live="polite"><?php echo esc($assistantCopy['characterInitial']); ?></div>
                    <button class="ai-beta-send" type="submit" data-ai-beta-i18n-aria-label="send"
                        aria-label="<?php echo esc($assistantCopy['send']); ?>">
                        <i class="fas fa-paper-plane" aria-hidden="true"></i>
                        <span data-ai-beta-i18n="send"><?php echo esc($assistantCopy['send']); ?></span>
                    </button>
                </form>
                <p class="ai-beta-bottom-warning ai-beta-ai-warning" aria-live="polite">
                    <i class="fas fa-info-circle" aria-hidden="true"></i>
                    <span><span data-ai-beta-i18n="aiWarning"><?php echo esc($assistantCopy['aiWarning']); ?></span>
                        <a href="#ai-beta-page-feedback" data-ai-beta-open-feedback data-ai-beta-i18n="feedbackLink"><?php echo esc($assistantCopy['feedbackLink']); ?></a>.</span>
                </p>
            </section>
        </div>
    </main>

    <div class="ai-beta-page-footer">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/footer.php'; ?>
    </div>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
    <script>
        window.MadrasetAssistantBeta = <?php echo json_encode($assistantConfig, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
    </script>
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js"></script>
    <script src="https://assets.madraset-elshamamsa.com/static-js-css/chatbot/ai-beta.js?v=<?php echo ASSISTANT_ASSET_REVISION; ?>" defer></script>
</body>

</html>
