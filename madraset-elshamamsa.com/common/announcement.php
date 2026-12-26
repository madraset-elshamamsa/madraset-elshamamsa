<!--
<div class="alert alert-warning container text-center d-print-none" role="alert">
    <span class="badge rounded-pill bg-warning">
        <i>#كتاب_الكارتون</i>
    </span>
    أجمل قصص الكتاب المقدس في
    <a href="https://madraset-elshamamsa.com/articles/Cartoon/BibleBook/index.php">
        كتاب كارتون
    </a>
    📖
</div>
-->

<div id="fetch-announcement" class="announcement-banner container position-relative px-0 mx-auto mb-3 d-print-none" dir="rtl"
    role="region" aria-label="إعلانات الأسبوع" aria-busy="true">
</div>

<!-- Chatbot -->
<button class="chatbot-toggler animated pulse infinite d-print-none" aria-controls="chatbot" aria-expanded="false"
    aria-label="افتح ذيكو">
    <img class="chatbot-toggler-avatar" src="https://assets.madraset-elshamamsa.com/images/chatbot/ZicoAvatarSmall.png"
        width="44" height="44" alt="" loading="lazy">
    <span class="chatbot-toggler-close material-symbols-outlined" aria-hidden="true"><i
            class="fa-solid fa-circle-xmark fa-lg"></i></span>
</button>
<?php
// Only pages with their own content; lists and personal pages have none of these.
// Reflections on hymns load their hymn too, so articles are checked first.
$zicoPageKind = isset($articleData) || isset($cartoonData) ? 'article' : (isset($sefrData) ? 'bible' : (isset($la7nData) ? 'hymn' : ''));
if ($zicoPageKind !== '') {
    $zicoPageQuery = http_build_query([
        'about' => $pageShortTitle,
        'kind' => $zicoPageKind,
        'page' => parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH),
    ]);
    ?>
    <a class="chatbot-page-link d-print-none" dir="rtl" href="/ask-zico.php?<?php echo esc($zicoPageQuery); ?>">اسألني عن الصفحة دي</a>
<?php } ?>
<div class="chatbot" id="chatbot">
    <header>
        <h4 class="text-light" onclick="closeChatbot();">ذيكو</h4>
        <span class="close-btn material-symbols-outlined"><i class="fa-solid fa-circle-xmark fa-lg"></i></span>
    </header>
    <ul class="chatbox">
    </ul>
    <div class="chat-input d-none">
        <textarea placeholder="دخّل رسالتك ..." spellcheck="false" required disabled></textarea>
        <span id="send-btn" class="material-symbols-rounded"><i class="fa-solid fa-paper-plane"></i></span>
    </div>
</div>
