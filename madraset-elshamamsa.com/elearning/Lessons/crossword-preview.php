<?php
if (PHP_SAPI !== 'cli-server' || getenv('ELEARNING_PATTERN_PREVIEW') !== '1'
    || !in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    http_response_code(404);
    exit('Not found.');
}
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
define('ELEARNING_PATTERN_LIBRARY_PREVIEW', true);
require dirname(__DIR__) . '/pattern-library/crossword-examples.php';
$cssUrl = null;
$manifestPath = dirname(__DIR__, 2) . '/build/manifest.json';
if (is_file($manifestPath)) {
    $manifest = json_decode(file_get_contents($manifestPath), true);
    $css = $manifest['frontend/app.js']['css'][0] ?? null;
    if (is_string($css) && preg_match('/^[a-zA-Z0-9_.-]+\.css$/', $css)
        && is_file(dirname(__DIR__, 2) . '/build/' . $css)) {
        $cssUrl = '/build/' . $css;
    }
}
?>
<!doctype html>
<html lang="ar" dir="rtl" data-mdb-theme="light">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>A15 · كلمات متقاطعة للقبطي والطقس</title>
    <?php if ($cssUrl): ?><link rel="stylesheet" href="<?= htmlspecialchars($cssUrl, ENT_QUOTES, 'UTF-8') ?>"><?php endif; ?>
    <link rel="stylesheet" href="/elearning/css/elearning-coptic-writing.css">
    <link rel="stylesheet" href="/elearning/css/elearning-crossword.css">
    <script src="/elearning/js/elearning-device-preferences.js?v=1" defer></script>
    <script src="/elearning/js/elearning-exercise-feedback.js?v=1" defer></script>
    <script src="/elearning/js/elearning-pattern-library.js" defer></script>
    <script src="/elearning/js/coptic-keyboard.js" defer></script>
    <script src="/elearning/js/elearning-crossword.js" type="module"></script>
</head>
<body class="crossword-preview">
<header class="border-bottom bg-body"><div class="container py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <a href="pattern-library-preview.php" class="text-body fw-bold">مدرسة الشمامسة / مكتبة أفكار الدروس</a>
    <button class="btn btn-outline-primary btn-sm" type="button" data-theme-toggle>الوضع الداكن</button>
</div></header>
<main class="el-crossword container py-4" id="crossword-app">
    <span class="badge text-bg-secondary">A15 · معاينة محلية</span>
    <h1 class="h2 mt-3">كلمات متقاطعة للقبطي والطقس</h1>
    <p><a href="crossword-quiz-preview.php">جرّب نسخة الاختبار بدرجة وكلمات جديدة</a></p>
    <p class="lead">اقرأ التلميح، افتكر الكلمة، وكمّل الشبكة.</p>
    <p class="text-body-secondary">تدريب بدون درجات رسمية. جرّب براحتك؛ المساعدة متاحة وقت ما تحتاجها.</p>
    <noscript><p class="note note-warning">تحتاج اللعبة إلى JavaScript. مصادر الكلمات متاحة أسفل الصفحة.</p></noscript>
    <div class="row g-3 align-items-end mb-4"><div class="col-md-8"><label for="cw-example" class="form-label">اختَر تجربة</label><select id="cw-example" class="form-select"><optgroup label="القبطي"><option value="L3">L3 · كلمات العائلة · ٤ كلمات قصيرة</option><option value="L4">L4 · المحادثة · ٦ تعبيرات</option><option value="L5">L5 · أبانا الذي · ٨ كلمات</option></optgroup><optgroup label="الطقس — إجابات بالعربي"><option value="taqs-L3">L3 · القراءات · ٤ أسماء</option><option value="taqs-L4">L4 · صلاة الصلح · ٦ كلمات</option><option value="taqs-L5">L5 · أسبوع الآلام · ٨ كلمات</option></optgroup></select></div>
    <div class="col-md-4 d-flex gap-2"><button id="cw-load" type="button" class="btn btn-primary">ابدأ التجربة</button><button id="cw-restart" type="button" class="btn btn-outline-primary">ابدأ من جديد</button></div></div>
    <p id="cw-lesson" class="fw-bold"></p>
    <p id="cw-progress" class="small text-body-secondary" aria-live="polite"></p>
    <div class="d-flex flex-wrap gap-3 align-items-center mb-3"><label for="cw-mode" class="form-label mb-0">طريقة العرض</label><select id="cw-mode" class="form-select w-auto"><option value="practice">جرّب النشاط</option><option value="key">إعداد النشاط · مفتاح الإجابة</option><option value="hints">إعداد النشاط · اختيار الحروف الظاهرة</option></select></div>
    <section id="cw-author" class="border rounded p-3 mb-4 bg-body" aria-label="إعداد النشاط" hidden>
        <h2 class="h4">إعداد النشاط</h2>
        <p class="small">مفتاح الإجابة للمعلم فقط. في وضع اختيار الحروف، اضغط المربعات لإظهار حروفها للمتعلم أو إخفائها. تغيير الإعدادات يبدأ محاولة جديدة عند الرجوع للتدريب.</p>
        <p id="cw-author-status" role="status" aria-live="polite" class="small"></p>
        <div class="d-flex flex-wrap gap-2 mb-3"><button id="cw-clear-prefill" type="button" class="btn btn-outline-primary btn-sm">مسح الحروف الظاهرة</button><button id="cw-save" type="button" class="btn btn-outline-primary btn-sm">حفظ الجولة JSON</button><label for="cw-import" class="btn btn-outline-primary btn-sm mb-0">فتح جولة محفوظة</label><input id="cw-import" type="file" accept=".json,application/json" class="visually-hidden"></div>
        <details><summary>تعديل التلميحات والإجابات</summary>
            <form id="cw-author-form" class="mt-3">
                <label for="cw-edit-title" class="form-label">عنوان النشاط</label><input id="cw-edit-title" class="form-control mb-2" maxlength="120" required>
                <label for="cw-edit-lesson" class="form-label">الدرس / المصدر</label><input id="cw-edit-lesson" class="form-control mb-2" maxlength="160" required>
                <label for="cw-edit-instructions" class="form-label">التعليمات</label><textarea id="cw-edit-instructions" class="form-control mb-2" maxlength="350" required></textarea>
                <label for="cw-edit-support" class="form-label">المساعدة</label><select id="cw-edit-support" class="form-select mb-3"><option value="bank">حروف للاختيار منها</option><option value="word-bank">كلمات للاختيار منها</option><option value="initial">إتاحة مساعدة أول حرف</option><option value="none">بدون مساعدة إضافية</option></select>
                <div id="cw-edit-entries"></div>
                <div class="d-flex flex-wrap gap-2"><button id="cw-add-entry" type="button" class="btn btn-outline-primary btn-sm">إضافة إجابة</button><button type="submit" class="btn btn-primary btn-sm">تطبيق التعديلات وإعادة البناء</button></div>
            </form>
        </details>
    </section>
    <section id="cw-complete" class="note note-success mb-4" tabindex="-1" hidden aria-labelledby="cw-complete-title"><h2 id="cw-complete-title" class="h4">أحسنت! كمّلت الكلمات 🎉</h2><p id="cw-complete-detail" class="mb-0"></p></section>
    <h2 class="h4 mb-3">الشبكة والتلميحات</h2>
    <p class="small text-body-secondary" id="cw-directions"></p>
    <div class="row g-4"><section id="cw-grid-panel" class="col-lg-7" aria-label="شبكة الكلمات"><div class="cw-grid-scroll border rounded p-2"><div id="cw-grid" class="cw-grid" role="group" aria-label="شبكة الكلمات المتقاطعة" dir="ltr"></div></div></section>
    <section id="cw-clue-panel" class="col-lg-5" aria-label="قائمة التلميحات"><div id="cw-clues"></div></section></div>
    <section id="cw-dock" class="border rounded p-2 bg-body" aria-label="لوحة إدخال الحروف">
        <p id="cw-dock-clue" class="small fw-bold mb-1"></p>
        <p id="cw-feedback" role="status" aria-live="polite" aria-atomic="true" class="small mb-2">اختَر مربعًا في الشبكة واكتب فيه.</p>
        <div class="d-flex flex-wrap gap-2 mb-2"><button id="cw-hint" type="button" class="btn btn-outline-primary btn-sm">ساعدني بحرف</button><button id="cw-initials" type="button" class="btn btn-outline-primary btn-sm" hidden>إظهار أول حرف من كل إجابة</button><button id="cw-show-keyboard" type="button" class="btn btn-link btn-sm">إظهار لوحة الحروف</button></div>
        <p id="cw-pending" class="small" hidden>الجنكم جاهز؛ اكتب الحرف الذي يحمل العلامة.</p>
        <p id="cw-arabic-help" class="small mb-1" hidden>اكتب بالعربي في المربع المحدد باستخدام لوحة جهازك. التشكيل اختياري؛ الهمزة والتاء المربوطة حرفان مميزان.</p>
        <div id="cw-bank-panel" class="mb-2" hidden><p id="cw-bank-label" class="small mb-1">حروف مساعدة للإجابة المحددة، بترتيب مختلف:</p><div id="cw-bank" class="d-flex flex-wrap gap-2" dir="ltr"></div></div>
        <div id="cw-keyboard" class="el-writing__keyboard card shadow-0 border"></div>
    </section>
    <details class="mt-4"><summary>المصدر وطريقة التدريب</summary><p id="cw-source" class="mt-2"></p><p class="small">الكلمات من الدرس المحدد فقط. التلميحات الجديدة محتاجة مراجعة المعلّم. في القبطي نوضح الجنكم الناقص بشكل مستقل. في العربي نتجاهل التشكيل والتطويل مع الحفاظ على اختلافات الحروف. المساعدة لا تُحسب كحل مستقل؛ لا يوجد تسجيل إكمال أو درجة في حسابك. تغيير التجربة أو تحديث الصفحة يبدأ محاولة جديدة.</p></details>
    <p class="mt-4"><a href="workbook-preview.php">W04 · ارجع لورشة النسخة المطبوعة</a></p>
    <div id="cw-dock-space" aria-hidden="true"></div>
    <script type="application/json" id="cw-examples"><?= json_encode(elearning_crossword_examples(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
</main>
</body></html>
