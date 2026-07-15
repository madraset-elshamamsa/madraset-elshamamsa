<?php
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/secrets_loader.php';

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
$assistantConfig = [
    'messageEndpoint' => '/chatbot/ask-zico-message.php',
    'userId' => $assistantUserId,
    'maxMessageChars' => 400,
    'turnstileSiteKey' => (string) site_secret('ASSISTANT_TURNSTILE_SITE_KEY', ''),
];
$zicoAvatarUrl = 'https://assets.madraset-elshamamsa.com/images/chatbot/ZicoAvatarSmall.png';
$zicoAvatarFullUrl = 'https://assets.madraset-elshamamsa.com/images/chatbot/ZicoAvatarFull.png';

if (!function_exists('esc')) {
    function esc($string)
    {
        return htmlspecialchars((string) $string, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <?php
    $pageTitle = "Ask Zico | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";
    $libraryContainer = "";
    $pageShortTitle = "Ask Zico";
    ?>
    <title><?php echo $pageTitle; ?></title>
    <link rel="canonical" href="https://madraset-elshamamsa.com/ask-zico.php">
    <?php $pageDescription = "اسأل ذيكو عن الحاجات الموجودة على موقع مدرسة الشمامسة، ولو الإجابة موجودة هيقولها مع مراجع تساعدك تكمل قراءة ومراجعة.";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>
    <meta property="og:url" content="https://madraset-elshamamsa.com/ask-zico.php" />
    <meta property="og:image" content="https://assets.madraset-elshamamsa.com/images/chatbot/ZicoAvatarFull.png" />
    <link rel="stylesheet" href="https://assets.madraset-elshamamsa.com/static-js-css/chatbot/ai-beta.css?v=13">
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
                <div class="divider-new mt-2 mb-2">
                    <h1 class="text-center mx-3 fw-light"><?php echo $pageShortTitle; ?></h1>
                </div>
                <div class="row">
                    <div class="col-12 col-lg-10 offset-lg-1">
                        <div class="ai-beta-page-zico my-2" aria-label="ذيكو مساعد مدرسة الشمامسة">
                            <div class="ai-beta-page-zico-avatar-wrap" aria-hidden="true">
                                <img class="ai-beta-page-zico-avatar" src="<?php echo esc($zicoAvatarFullUrl); ?>"
                                    width="160" height="160" alt="" loading="lazy">
                            </div>
                            <div class="ai-beta-page-zico-copy">
                                <strong>ذيكو جاهز يساعدك</strong>
                                <span>اسأل سؤال واضح، وهو يدور في مصادر الموقع ويعرض لك المراجع المتاحة.</span>
                            </div>
                        </div>
                        <p class="lead fw-normal text-center">
                            اسأل ذيكو عن الحاجات الموجودة على الموقع (حالياً الكتاب المقدس و الطقس و تاريخ الكنيسة)،
                            ولو الإجابة موجودة هيقولها مع مراجع تساعدك تكمل قراءة ومراجعة.
                        </p>
                        <ul class="ai-beta-usage-list" aria-label="طريقة استخدام Ask Zico">
                            <li><i class="fas fa-search" aria-hidden="true"></i><span>اسأل أسئلة في الطقس و الكتاب
                                    المقدس و تاريخ الكنيسة.</span></li>
                            <li><i class="fas fa-link" aria-hidden="true"></i><span>راجع المصادر التي بتظهر مع الإجابة
                                    للمزيد من السياق.</span></li>
                            <li><i class="fas fa-info-circle" aria-hidden="true"></i><span>لو المعلومة مش موجودة أو مش
                                    مؤكدة، ذيكو هيقول لك بدل ما يخمّن.</span></li>
                        </ul>
                        <p class="ai-beta-context-hint">
                            <i class="fas fa-lightbulb" aria-hidden="true"></i>
                            <span>لإجابة أدق، اكتب تفاصيل أكتر: اسم الشخص أو الموضوع أو السفر أو المكان اللي عايز تعرف
                                عنه، واسأل سؤال واحد في وقت واحد.</span>
                        </p>
                        <div class="text-center mt-3">
                            <button class="btn btn-dark bg-dark-blue btn-rounded btn-lg fw-bold ai-beta-start-chat"
                                id="aiBetaStartChat" type="button">
                                <i class="fas fa-comments me-1" aria-hidden="true"></i>
                                ابدأ 🚀
                            </button>
                        </div>
                    </div>
                </div>
            </section>
            <section class="ai-beta-page-feedback" id="ai-beta-page-feedback" aria-label="ملاحظات عن Ask Zico">
                <?php
                $stringForContactUs = "لو قابلتك مشكلة كبيرة في Ask Zico أو عندك اقتراح لتحسينه، ابعت لنا التفاصيل هنا.";
                include $_SERVER['DOCUMENT_ROOT'] . '/common/contact-us-form.php'; ?>
            </section>
        </div>

        <div class="ai-beta-chat-view" id="aiBetaChatView" hidden>
            <section class="container card p-0 mb-5 ai-beta-chat" aria-label="Ask Zico">
                <div class="ai-beta-chat-tools align-items-center" aria-label="أدوات المحادثة">
                    <div class="ai-beta-zico-header d-flex align-items-center justify-content-center gap-2"
                        aria-label="ذيكو">
                        <img class="ai-beta-zico-avatar" src="<?php echo esc($zicoAvatarUrl); ?>" width="40" height="40"
                            alt="ذيكو" loading="lazy">
                        <span>ذيكو</span>
                    </div>
                    <div
                        class="ai-beta-chat-actions ai-beta-chat-actions-primary d-flex align-items-center justify-content-end gap-2">
                        <button class="ai-beta-new-chat" id="aiBetaNewChat" type="button" aria-label="سؤال جديد"
                            title="سؤال جديد">
                            <i class="fas fa-pen-to-square" aria-hidden="true"></i>
                        </button>
                        <button class="ai-beta-history-toggle" id="aiBetaHistoryToggle" type="button"
                            aria-expanded="false" aria-controls="aiBetaHistoryDrawer" aria-label="History"
                            title="History">
                            <i class="fas fa-clock-rotate-left" aria-hidden="true"></i>
                            <span>History</span>
                        </button>
                    </div>
                    <div
                        class="ai-beta-chat-actions ai-beta-chat-actions-secondary d-flex align-items-center justify-content-start gap-2">
                        <button class="ai-beta-sound-toggle" id="aiBetaSoundToggle" type="button" aria-pressed="false">
                            <i class="fas fa-volume-mute" aria-hidden="true"></i>
                            <span>الصوت مقفول</span>
                        </button>
                        <button class="ai-beta-close-chat" id="aiBetaCloseChat" type="button" aria-label="الرجوع للصفحة"
                            title="الرجوع للصفحة">
                            <i class="fas fa-times" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
                <aside class="ai-beta-history-drawer" id="aiBetaHistoryDrawer" aria-label="History" hidden>
                    <div class="ai-beta-history-panel" role="dialog" aria-modal="false"
                        aria-labelledby="aiBetaHistoryTitle">
                        <div class="ai-beta-history-header">
                            <div>
                                <h2 id="aiBetaHistoryTitle">History</h2>
                                <p>آخر 50 chat هتفضل موجودة هنا.</p>
                            </div>
                            <button class="ai-beta-history-close" id="aiBetaHistoryClose" type="button"
                                aria-label="Close History">
                                <i class="fas fa-times" aria-hidden="true"></i>
                            </button>
                        </div>
                        <div class="ai-beta-history-list" id="aiBetaHistoryList" role="list"></div>
                        <div class="ai-beta-history-empty" id="aiBetaHistoryEmpty" hidden>
                            <i class="fas fa-comments" aria-hidden="true"></i>
                            <span>لسه مفيش أسئلة محفوظة.</span>
                        </div>
                        <div class="ai-beta-history-footer">
                            <button class="ai-beta-history-clear" id="aiBetaHistoryClear" type="button">
                                <i class="fas fa-trash" aria-hidden="true"></i>
                                <span>مسح كل ال chats القديمة</span>
                            </button>
                        </div>
                    </div>
                    <button class="ai-beta-history-backdrop" id="aiBetaHistoryBackdrop" type="button"
                        aria-label="Close History"></button>
                </aside>
                <div class="ai-beta-thread" id="aiBetaThread" aria-live="polite">
                    <article class="ai-beta-message ai-beta-message-assistant">
                        <div class="ai-beta-message-body">
                            <p>أهلاً بيك 👋. اكتب سؤالك بالعربي، وأنا هحاول أجاوبك من مصادر الموقع.</p>
                            <p class="ai-beta-context-hint ai-beta-welcome-hint">
                                <i class="fas fa-lightbulb" aria-hidden="true"></i>
                                <span>لإجابة أدق، اكتب تفاصيل أكتر: اسم الشخص أو الموضوع أو السفر أو المكان اللي عايز
                                    تعرف عنه، واسأل سؤال واحد في وقت واحد.</span>
                            </p>
                        </div>
                    </article>
                </div>

                <form class="ai-beta-form align-items-end" id="aiBetaForm">
                    <label class="visually-hidden" for="aiBetaInput">اكتب سؤالك</label>
                    <textarea id="aiBetaInput" rows="1" maxlength="400" placeholder="مثلاً: مين هو برزلاي الجلعادي؟"
                        required></textarea>
                    <div class="ai-beta-character-limit" id="aiBetaCharacterCounter" aria-live="polite">فاضل 400 من 400
                        حرف</div>
                    <button class="ai-beta-send" type="submit" aria-label="إرسال السؤال">
                        <i class="fas fa-paper-plane" aria-hidden="true"></i>
                        <span>اسأل</span>
                    </button>
                </form>
                <p class="ai-beta-bottom-warning ai-beta-ai-warning" aria-live="polite">
                    <i class="fas fa-info-circle" aria-hidden="true"></i>
                    <span>ده AI و ممكن يغلط. راجع المصادر، واستخدم 👍 / 👎 لتقييم الإجابات. للمشاكل الكبيرة
                        أو اقتراحات التحسين، <a href="#ai-beta-page-feedback" data-ai-beta-open-feedback>ابعت لنا من
                            هنا</a>.</span>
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
    <script src="https://assets.madraset-elshamamsa.com/static-js-css/chatbot/ai-beta.js?v=13" defer></script>
</body>

</html>