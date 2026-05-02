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

<div id="fetch-announcement" style="min-height: 80px;">
</div>

<!-- Chatbot -->
<button class="chatbot-toggler animated pulse infinite d-print-none" aria-labelledby="chatbot">
    <span class="material-symbols-rounded"><i class="fa-solid fa-comments fa-lg"></i></span>
    <span class="material-symbols-outlined"><i class="fa-solid fa-circle-xmark fa-lg"></i></span>
</button>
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