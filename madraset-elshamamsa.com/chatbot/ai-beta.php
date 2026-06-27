<?php
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/secrets_loader.php';

$assistantWorkerBaseUrl = site_secret('ASSISTANT_WORKER_BASE_URL', 'http://localhost:8787');
$assistantBetaAccessToken = site_secret('ASSISTANT_BETA_ACCESS_TOKEN', '');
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
    'workerBaseUrl' => rtrim($assistantWorkerBaseUrl, '/'),
    'betaAccessToken' => $assistantBetaAccessToken,
    'userId' => $assistantUserId,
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
    $pageTitle = "Chatbot مدرسة الشمامسة | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "Chatbot مدرسة الشمامسة"; // Nesting level 2
    ?>
    <title><?php echo $pageTitle; ?></title>
    <!-- TODO: remove this meta tag when the page is ready to be indexed -->
    <meta name="robots" content="noindex,nofollow">

    <?php $pageDescription = "صفحة تجريبية خاصة لاختبار chatbot مدرسة الشمامسة مع إجابات موثقة بالمصادر. المساعد يجاوب من الصفحات العامة المتاحة في الموقع ويظهر المصادر التي اعتمد عليها.";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>

    <link rel="stylesheet" href="/chatbot/ai-beta.css">
</head>

<body>
    <header>
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/top-navbar.php'; ?>
    </header>

    <main>
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/breadcrumb.php'; ?>
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/announcement.php'; ?>

        <!-- Start title and description -->
        <section class="container card mt-1 mb-2 ai-beta-intro">
            <div class="text-center">
                <div class="badge rounded-pill bg-warning">
                    نسخة خاصة للتجربة
                </div>
            </div>
            <div class="divider-new mt-2 mb-2">
                <h1 class="text-center mx-3 fw-light">
                    <?php echo $pageShortTitle; ?>
                </h1>
            </div>
            <div class="row">
                <div class="col-12 col-lg-10 offset-lg-1">
                    <p class="lead fw-normal text-center">
                        اسأل مساعد مدرسة الشمامسة عن محتوى الموقع المدعوم، ولو عنده إجابة من المصادر المتاحة هيعرضها مع
                        روابط تساعدك تكمل قراءة ومراجعة.
                    </p>
                    <ul class="ai-beta-usage-list" aria-label="طريقة استخدام المساعد">
                        <li><i class="fas fa-search" aria-hidden="true"></i><span>اسأل عن موضوع موجود في محتوى الموقع
                                المدعوم.</span></li>
                        <li><i class="fas fa-link" aria-hidden="true"></i><span>راجع المصادر والروابط التي تظهر مع
                                الإجابة.</span></li>
                        <li><i class="fas fa-info-circle" aria-hidden="true"></i><span>لو المعلومة مش موجودة أو مش
                                مؤكدة، المساعد هيقول لك بدل ما يخمّن.</span></li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- End title and description -->

        <section class="container card p-0 mb-5 ai-beta-chat" aria-label="محادثة المساعد الذكي">
            <div class="ai-beta-chat-tools" aria-label="إعدادات المحادثة">
                <span><i class="fas fa-comments" aria-hidden="true"></i> محادثة مع محتوى الموقع</span>
                <button class="ai-beta-sound-toggle" id="aiBetaSoundToggle" type="button" aria-pressed="false">
                    <i class="fas fa-volume-mute" aria-hidden="true"></i>
                    <span>الصوت مغلق</span>
                </button>
            </div>
            <div class="ai-beta-thread" id="aiBetaThread" aria-live="polite">
                <article class="ai-beta-message ai-beta-message-assistant">
                    <div class="ai-beta-message-body">
                        <p>أهلاً بيك. اكتب سؤالك بالعربي، وأنا هحاول أجاوبك من مصادر الموقع مع روابطها.</p>
                    </div>
                </article>
            </div>

            <form class="ai-beta-form" id="aiBetaForm">
                <label class="visually-hidden" for="aiBetaInput">اكتب سؤالك</label>
                <textarea id="aiBetaInput" rows="3" placeholder="مثلاً: يعني إيه الطريق الداخلي؟" required></textarea>
                <button class="ai-beta-send" type="submit" aria-label="إرسال السؤال">
                    <i class="fas fa-paper-plane" aria-hidden="true"></i>
                    <span>إرسال</span>
                </button>
            </form>
            <p class="ai-beta-disclaimer ai-beta-ai-warning">
                <i class="fas fa-info-circle" aria-hidden="true"></i>
                <span>المساعد يستخدم AI وقد يخطئ. راجع المصادر، واستخدم 👍 / 👎 لتقييم الإجابات. للمشاكل الكبيرة أو
                    اقتراحات التحسين، <a href="/contactus.php?source=ai-chat#contact-form" target="_blank">ابعت لنا من
                        هنا</a>.</span>
            </p>
        </section>
    </main>

    <div>
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/footer.php'; ?>
    </div>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
    <script>
        window.MadrasetAssistantBeta = <?php echo json_encode($assistantConfig, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
    </script>
    <script src="/chatbot/ai-beta.js" defer></script>
</body>

</html>