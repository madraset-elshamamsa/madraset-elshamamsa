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
    'messageEndpoint' => '/chatbot/ai-beta-message.php',
    'userId' => $assistantUserId,
    'maxMessageChars' => 400,
];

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
    <!-- Specific parts -->
    <?php
    $pageTitle = "AI Chat مدرسة الشمامسة | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "AI Chat مدرسة الشمامسة"; // Nesting level 2
    ?>
    <title><?php echo $pageTitle; ?></title>
    <!-- TODO: remove this meta tag when the page is ready to be indexed -->
    <meta name="robots" content="noindex,nofollow">

    <?php $pageDescription = "اسأل chatbot مدرسة الشمامسة عن الحاجات الموجودة على الموقع، ولو الإجابة موجودة هيقولها مع مراجع تساعدك تكمل قراءة ومراجعة.";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>

    <link rel="stylesheet" href="https://assets.madraset-elshamamsa.com/static-js-css/chatbot/ai-beta.css?v=1">
</head>

<body class="ai-beta-view-page">
    <header>
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/top-navbar.php'; ?>
    </header>

    <main>
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/breadcrumb.php'; ?>
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/announcement.php'; ?>
        <div class="ai-beta-page-view" id="aiBetaPageView">
            <!-- Start title and description -->
            <section class="container card mt-1 mb-3 ai-beta-intro">
                <!--<div class="text-center">
                    <div class="badge rounded-pill bg-warning">
                        نسخة خاصة للتجربة
                    </div>
                </div>-->
                <div class="divider-new mt-2 mb-2">
                    <h1 class="text-center mx-3 fw-light">
                        <?php echo $pageShortTitle; ?>
                    </h1>
                </div>
                <div class="row">
                    <div class="col-12 col-lg-10 offset-lg-1">
                        <p class="lead fw-normal text-center">
                            اسأل AI Chat مدرسة الشمامسة عن الحاجات الموجودة على الموقع (حالياً الكتاب المقدس و الطقس و
                            تاريخ الكنيسة) ،
                            ولو الإجابة موجودة هيقولها
                            مع
                            مراجع تساعدك تكمل قراءة ومراجعة.
                        </p>
                        <ul class="ai-beta-usage-list" aria-label="طريقة استخدام ال AI Chat">
                            <li><i class="fas fa-search" aria-hidden="true"></i><span>اسأل أسئلة في الطقس و الكتاب
                                    المقدس و تاريخ الكنيسة</span></li>
                            <li><i class="fas fa-link" aria-hidden="true"></i><span>راجع المصادر التي بتظهر مع
                                    الإجابة.</span></li>
                            <li><i class="fas fa-info-circle" aria-hidden="true"></i><span>لو المعلومة مش موجودة أو مش
                                    مؤكدة، ال AI Chat هيقول لك بدل ما يخمّن.</span></li>
                        </ul>
                        <p class="ai-beta-context-hint">
                            <i class="fas fa-lightbulb" aria-hidden="true"></i>
                            <span>لإجابة أدق، اكتب تفاصيل أكتر: اسم الشخص أو الموضوع أو السفر أو المكان اللي عايز تعرف
                                عنه</span>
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
            <!-- End title and description -->
            <section class="ai-beta-page-feedback" id="ai-beta-page-feedback" aria-label="ملاحظات عن ال AI Chat">
                <?php
                $stringForContactUs = "لو قابلتك مشكلة كبيرة في ال AI Chat أو عندك اقتراح لتحسينه، ابعت لنا التفاصيل هنا.";
                include $_SERVER['DOCUMENT_ROOT'] . '/common/contact-us-form.php'; ?>
            </section>
        </div>

        <div class="ai-beta-chat-view" id="aiBetaChatView" hidden>
            <section class="container card p-0 mb-5 ai-beta-chat" aria-label="AI Chat">
                <div class="ai-beta-chat-tools" aria-label="Settings">
                    <span><i class="fas fa-comments" aria-hidden="true"></i> AI Chat</span>
                    <div class="ai-beta-chat-actions">
                        <button class="ai-beta-sound-toggle" id="aiBetaSoundToggle" type="button" aria-pressed="false">
                            <i class="fas fa-volume-mute" aria-hidden="true"></i>
                            <span>الصوت مقفول</span>
                        </button>
                        <button class="ai-beta-close-chat" id="aiBetaCloseChat" type="button"
                            aria-label="الرجوع للصفحة">
                            <i class="fas fa-times" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
                <div class="ai-beta-thread" id="aiBetaThread" aria-live="polite">
                    <article class="ai-beta-message ai-beta-message-assistant">
                        <div class="ai-beta-message-body">
                            <p>أهلاً بيك 👋. اكتب سؤالك بالعربي، وأنا هحاول أجاوبك من مصادر الموقع.</p>
                        </div>
                    </article>
                </div>

                <form class="ai-beta-form" id="aiBetaForm">
                    <label class="visually-hidden" for="aiBetaInput">اكتب سؤالك</label>
                    <textarea id="aiBetaInput" rows="3" maxlength="400" placeholder="مثلاً: يعني إيه الطريق الداخلي؟"
                        required></textarea>
                    <div class="ai-beta-character-limit" id="aiBetaCharacterCounter" aria-live="polite">فاضل 400 من 400
                        حرف
                    </div>
                    <button class="ai-beta-send" type="submit" aria-label="إرسال السؤال">
                        <i class="fas fa-paper-plane" aria-hidden="true"></i>
                        <span>اسأل</span>
                    </button>
                </form>
                <p class="ai-beta-context-hint ai-beta-persistent-warning">
                    <i class="fas fa-lightbulb" aria-hidden="true"></i>
                    <span>لإجابة أدق، اكتب تفاصيل أكتر: اسم الشخص أو الموضوع أو السفر أو المكان اللي عايز تعرف
                        عنه</span>
                </p>
                <p class="ai-beta-disclaimer ai-beta-ai-warning">
                    <i class="fas fa-info-circle" aria-hidden="true"></i>
                    <span>ده AI و ممكن يغلط. راجع المصادر، واستخدم 👍 / 👎 لتقييم الإجابات. للمشاكل الكبيرة أو
                        اقتراحات التحسين، <a href="#ai-beta-page-feedback" data-ai-beta-open-feedback>ابعت لنا من
                            هنا</a>.</span>
                </p>
            </section>
        </div>
    </main>

    <div>
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/footer.php'; ?>
    </div>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
    <script>
        window.MadrasetAssistantBeta = <?php echo json_encode($assistantConfig, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
    </script>
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js"></script>
    <script src="https://assets.madraset-elshamamsa.com/static-js-css/chatbot/ai-beta.js?v=2" defer></script>
</body>

</html>