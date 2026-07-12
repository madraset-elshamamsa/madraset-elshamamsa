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
$zicoAvatarDataUri = 'data:image/jpg;base64,/9j/4AAQSkZJRgABAQEAeAB4AAD/4RDiRXhpZgAATU0AKgAAAAgABAE7AAIAAAAIAAAISodpAAQAAAABAAAIUpydAAEAAAAQAAAQyuocAAcAAAgMAAAAPgAAAAAc6gAAAAgAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAADNvbWRhd3kAAAWQAwACAAAAFAAAEKCQBAACAAAAFAAAELSSkQACAAAAAzIyAACSkgACAAAAAzIyAADqHAAHAAAIDAAACJQAAAAAHOoAAAAIAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAyMDIzOjA4OjA1IDE1OjE5OjA2ADIwMjM6MDg6MDUgMTU6MTk6MDYAAAAzAG8AbQBkAGEAdwB5AAAA/+ELGmh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC8APD94cGFja2V0IGJlZ2luPSfvu78nIGlkPSdXNU0wTXBDZWhpSHpyZVN6TlRjemtjOWQnPz4NCjx4OnhtcG1ldGEgeG1sbnM6eD0iYWRvYmU6bnM6bWV0YS8iPjxyZGY6UkRGIHhtbG5zOnJkZj0iaHR0cDovL3d3dy53My5vcmcvMTk5OS8wMi8yMi1yZGYtc3ludGF4LW5zIyI+PHJkZjpEZXNjcmlwdGlvbiByZGY6YWJvdXQ9InV1aWQ6ZmFmNWJkZDUtYmEzZC0xMWRhLWFkMzEtZDMzZDc1MTgyZjFiIiB4bWxuczpkYz0iaHR0cDovL3B1cmwub3JnL2RjL2VsZW1lbnRzLzEuMS8iLz48cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0idXVpZDpmYWY1YmRkNS1iYTNkLTExZGEtYWQzMS1kMzNkNzUxODJmMWIiIHhtbG5zOnhtcD0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLyI+PHhtcDpDcmVhdGVEYXRlPjIwMjMtMDgtMDVUMTU6MTk6MDYuMjE4PC94bXA6Q3JlYXRlRGF0ZT48L3JkZjpEZXNjcmlwdGlvbj48cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0idXVpZDpmYWY1YmRkNS1iYTNkLTExZGEtYWQzMS1kMzNkNzUxODJmMWIiIHhtbG5zOmRjPSJodHRwOi8vcHVybC5vcmcvZGMvZWxlbWVudHMvMS4xLyI+PGRjOmNyZWF0b3I+PHJkZjpTZXEgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj48cmRmOmxpPjNvbWRhd3k8L3JkZjpsaT48L3JkZjpTZXE+DQoJCQk8L2RjOmNyZWF0b3I+PC9yZGY6RGVzY3JpcHRpb24+PC9yZGY6UkRGPjwveDp4bXBtZXRhPg0KICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIAogICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgCiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAKICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIAogICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgCiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAKICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIAogICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgCiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAKICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIAogICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgCiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAKICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIAogICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgCiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAKICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIAogICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgCiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAKICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIAogICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgCiAgICAgICAgICAgICAgICAgICAgICAgICAgICA8P3hwYWNrZXQgZW5kPSd3Jz8+/9sAQwAHBQUGBQQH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';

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
    <link rel="canonical" href="https://madraset-elshamamsa.com/ai-chat.php">
    <?php $pageDescription = "اسأل chatbot مدرسة الشمامسة عن الحاجات الموجودة على الموقع، ولو الإجابة موجودة هيقولها مع مراجع تساعدك تكمل قراءة ومراجعة.";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/ask-zico.php" />

    <!-- Image -->
    <meta property="og:image" content="https://assets.madraset-elshamamsa.com/images/chatbot/ZicoAvatarFull.png" />

    <link rel="stylesheet" href="https://assets.madraset-elshamamsa.com/static-js-css/chatbot/ai-beta.css?v=9">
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
                                عنه، و اسأل سؤال واحد في وقت واحد، مش كذا سؤال</span>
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
                <div class="ai-beta-chat-tools align-items-center" aria-label="Settings">
                    <div class="ai-beta-zico-header d-flex align-items-center justify-content-center gap-2"
                        aria-label="ذيكو">
                        <img class="ai-beta-zico-avatar" src="<?php echo esc($zicoAvatarDataUri); ?>" width="40"
                            height="40" alt="ذيكو" loading="lazy">
                        <span>ذيكو</span>
                    </div>
                    <div
                        class="ai-beta-chat-actions ai-beta-chat-actions-primary d-flex align-items-center justify-content-end gap-2">
                        <button class="ai-beta-new-chat" id="aiBetaNewChat" type="button" aria-label="سؤال جديد">
                            <i class="fas fa-pen-to-square" aria-hidden="true"></i>
                        </button>
                        <button class="ai-beta-history-toggle" id="aiBetaHistoryToggle" type="button"
                            aria-expanded="false" aria-controls="aiBetaHistoryDrawer" aria-label="الأسئلة السابقة">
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
                        <button class="ai-beta-close-chat" id="aiBetaCloseChat" type="button"
                            aria-label="الرجوع للصفحة">
                            <i class="fas fa-times" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
                <aside class="ai-beta-history-drawer" id="aiBetaHistoryDrawer" aria-label="الأسئلة السابقة" hidden>
                    <div class="ai-beta-history-panel" role="dialog" aria-modal="false"
                        aria-labelledby="aiBetaHistoryTitle">
                        <div class="ai-beta-history-header">
                            <div>
                                <h2 id="aiBetaHistoryTitle">الأسئلة السابقة</h2>
                                <p>بتتسجل على الجهاز ده لمدة 7 أيام.</p>
                            </div>
                            <button class="ai-beta-history-close" id="aiBetaHistoryClose" type="button"
                                aria-label="إغلاق السجل">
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
                                <span>مسح كل السجل</span>
                            </button>
                        </div>
                    </div>
                    <button class="ai-beta-history-backdrop" id="aiBetaHistoryBackdrop" type="button"
                        aria-label="إغلاق السجل"></button>
                </aside>
                <div class="ai-beta-thread" id="aiBetaThread" aria-live="polite">
                    <article class="ai-beta-message ai-beta-message-assistant">
                        <div class="ai-beta-message-body">
                            <p>أهلاً بيك 👋. اكتب سؤالك بالعربي، وأنا هحاول أجاوبك من مصادر الموقع.</p>
                            <p class="ai-beta-context-hint ai-beta-welcome-hint">
                                <i class="fas fa-lightbulb" aria-hidden="true"></i>
                                <span>لإجابة أدق، اكتب تفاصيل أكتر: اسم الشخص أو الموضوع أو السفر أو المكان اللي عايز
                                    تعرف
                                    عنه، و اسأل سؤال واحد في وقت واحد، مش كذا سؤال</span>
                            </p>
                            <p class="ai-beta-welcome-note">
                                <i class="fas fa-info-circle" aria-hidden="true"></i>
                                <span>ده AI و ممكن يغلط. راجع المصادر، واستخدم 👍 / 👎 لتقييم الإجابات. للمشاكل الكبيرة
                                    أو اقتراحات التحسين، <a href="#ai-beta-page-feedback"
                                        data-ai-beta-open-feedback>ابعت لنا من هنا</a>.</span>
                            </p>
                        </div>
                    </article>
                </div>

                <form class="ai-beta-form align-items-center" id="aiBetaForm">
                    <label class="visually-hidden" for="aiBetaInput">اكتب سؤالك</label>
                    <textarea id="aiBetaInput" rows="3" maxlength="400" placeholder="مثلاً: مين هو برزلاي الجلعادي؟"
                        required></textarea>
                    <div class="ai-beta-character-limit" id="aiBetaCharacterCounter" aria-live="polite">فاضل 400 من 400
                        حرف
                    </div>
                    <button class="ai-beta-send" type="submit" aria-label="إرسال السؤال">
                        <i class="fas fa-paper-plane" aria-hidden="true"></i>
                        <span>اسأل</span>
                    </button>
                </form>
                <p class="ai-beta-bottom-warning ai-beta-ai-warning" aria-live="polite">
                    <i class="fas fa-info-circle" aria-hidden="true"></i>
                    <span>ده AI و ممكن يغلط. راجع المصادر، واستخدم 👍 / 👎 لتقييم الإجابات.</span>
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
    <script src="https://assets.madraset-elshamamsa.com/static-js-css/chatbot/ai-beta.js?v=9" defer></script>
</body>

</html>