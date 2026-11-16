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
require dirname(__DIR__) . '/pattern-library/crossword-quiz-examples.php';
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
    <title>معاينة اختبار الكلمات المتقاطعة</title>
    <?php if ($cssUrl): ?><link rel="stylesheet" href="<?= htmlspecialchars($cssUrl, ENT_QUOTES, 'UTF-8') ?>"><?php endif; ?>
    <link rel="stylesheet" href="/elearning/css/elearning-coptic-writing.css">
    <link rel="stylesheet" href="/elearning/css/elearning-crossword.css">
    <link rel="stylesheet" href="/elearning/css/elearning-crossword-quiz.css">
    <script src="/elearning/js/elearning-device-preferences.js?v=1" defer></script>
    <script src="/elearning/js/elearning-exercise-feedback.js?v=1" defer></script>
    <script src="/elearning/js/elearning-pattern-library.js" defer></script>
    <script src="/elearning/js/coptic-keyboard.js" defer></script>
    <script src="/elearning/js/elearning-crossword-quiz.js" type="module"></script>
</head>
<body class="crossword-preview">
<header class="border-bottom bg-body"><div class="container py-3 d-flex flex-wrap justify-content-between align-items-center gap-3"><a href="crossword-preview.php" class="text-body fw-bold">مدرسة الشمامسة / ورشة الكلمات المتقاطعة</a><button type="button" class="btn btn-outline-primary btn-sm" data-theme-toggle>الوضع الداكن</button></div></header>
<main id="crossword-quiz-app" class="el-crossword container py-4">
    <span class="badge text-bg-secondary">معاينة محلية · اختبار تجريبي</span>
    <h1 class="h2 mt-3">اختبار الكلمات المتقاطعة</h1>
    <p class="lead">حلّ الشبكة، راجع كتابتك، ثم سلّم إجاباتك.</p>
    <p class="small text-body-secondary">الدرجة هنا للتجربة فقط ولا تُسجّل في حساب المتعلّم.</p>
    <noscript><p class="note note-warning">تحتاج المعاينة إلى JavaScript.</p></noscript>
    <div class="row g-3 align-items-end mb-3"><div class="col-md-8"><label for="cq-example" class="form-label">اختَر تجربة جديدة</label><select id="cq-example" class="form-select"><optgroup label="القبطي"><option value="coptic-L3">L3 · أرقام جديدة · ٤ كلمات</option><option value="coptic-L4">L4 · الكلمات القبطية واليونانية · ٦ كلمات</option><option value="coptic-L5">L5 · صيغ الأرقام · ٨ كلمات</option></optgroup><optgroup label="الطقس"><option value="taqs-L3">L3 · أعياد الكنيسة · ٤ كلمات</option><option value="taqs-L4">L4 · مقارنة بين القداسات · ٦ كلمات</option><option value="taqs-L5">L5 · تسبحة نصف الليل · ٨ كلمات</option></optgroup></select></div><div class="col-md-4 d-flex gap-2"><button id="cq-load" type="button" class="btn btn-outline-primary">تحميل المثال</button><button id="cq-reset" type="button" class="btn btn-outline-primary">جولة جديدة — مسح النتيجة</button></div></div>
    <p id="cq-lesson" class="fw-bold"></p><p id="cq-phase" class="badge text-bg-secondary"></p><p id="cq-progress" class="small"></p>
    <section id="cq-setup" class="border rounded p-3 mb-4 bg-body" aria-label="إعداد الاختبار وقواعده">
        <h2 class="h4">قبل ما تبدأ</h2>
        <ul><li>كل كلمة لها نفس الوزن: الدرجة = الكلمات الصحيحة ÷ الكلمات المُقيّمة × 100، لأقرب منزلة عشرية.</li><li>تقدر تعدّل كتابتك قبل التسليم. مفيش تصحيح فوري أو كشف حروف أثناء الاختبار.</li><li>الكلمات المعطاة بالكامل خارج الدرجة. دقة الحروف معلومة إضافية، وليست درجة الكلمات.</li><li>في القبطي، الجنكم الناقص يُذكر منفصلًا دون خصم؛ الجنكم الزائد يحتاج تصحيحًا. في العربي، التشكيل والتطويل اختياريان.</li><li>بعد التسليم، النتيجة ثابتة وتقدر تتدرّب على التصحيح من غير تغييرها.</li></ul>
        <label for="cq-teacher" class="form-label">معاينة المعلّم قبل المحاولة</label><select id="cq-teacher" class="form-select mb-2"><option value="student">ما سيراه المتعلّم</option><option value="key">مفتاح الإجابة</option><option value="hints">اختيار الحروف المعطاة — اضغط المربعات</option></select>
        <div class="d-flex flex-wrap gap-2 mb-3"><button id="cq-clear-hints" type="button" class="btn btn-outline-primary btn-sm">مسح الحروف المعطاة</button><button id="cq-save" type="button" class="btn btn-outline-primary btn-sm">حفظ إعداد الاختبار JSON</button><label for="cq-import" class="btn btn-outline-primary btn-sm mb-0">فتح إعداد محفوظ</label><input id="cq-import" type="file" accept=".json,application/json" class="visually-hidden"></div>
        <p id="cq-setup-status" role="status" aria-live="polite" class="small"></p><button id="cq-start" type="button" class="btn btn-primary">ابدأ الاختبار</button>
    </section>
    <section id="cq-result" class="note note-info mb-4" aria-labelledby="cq-result-title" hidden>
        <h2 id="cq-result-title" class="h3">نتيجة التسليم الأصلي</h2><p id="cq-score" class="h2" dir="ltr"></p><p id="cq-summary"></p><p id="cq-letter-score" class="small"></p>
        <button id="cq-practise" type="button" class="btn btn-outline-primary mb-3">أتدرّب على أخطائي — الدرجة ثابتة</button>
        <details><summary>راجع إجاباتك ومفتاح التصحيح</summary><ol id="cq-answers" class="mt-3"></ol></details>
    </section>
    <h2 class="h4">الشبكة والتلميحات</h2><p id="cq-rules-direction" class="small text-body-secondary"></p>
    <div class="row g-4"><section id="cq-grid-panel" class="col-lg-7" aria-label="شبكة الاختبار"><div class="cw-grid-scroll border rounded p-2"><div id="cq-grid" class="cw-grid" role="group" aria-label="مربعات الكلمات المتقاطعة" dir="ltr"></div></div></section><section class="col-lg-5" aria-label="تلميحات الاختبار"><div id="cq-clues"></div></section></div>
    <section id="cq-dock" class="border rounded p-2 bg-body" aria-label="لوحة كتابة الاختبار" hidden><p id="cq-active-clue" class="fw-bold small mb-1"></p><p id="cq-feedback" role="status" aria-live="polite" aria-atomic="true" class="small mb-2"></p><p id="cq-pending" class="small" hidden>الجنكم جاهز؛ اكتب الحرف الذي يحمل العلامة.</p><div class="d-flex flex-wrap gap-2 mb-2"><button id="cq-submit" type="button" class="btn btn-primary" disabled>تسليم الاختبار وتثبيت النتيجة</button><button id="cq-show-keyboard" type="button" class="btn btn-link btn-sm">إظهار لوحة الحروف</button></div><div id="cq-keyboard" class="el-writing__keyboard card shadow-0 border"></div></section>
    <details class="mt-4"><summary>المصدر وحدود التجربة</summary><p id="cq-source" class="mt-2"></p><p class="small">الكلمات جديدة مقارنة بالأمثلة السابقة. صياغة الأسئلة والصعوبة تحتاج مراجعة المعلّم. هذه محاكاة محلية للاختبار؛ لا تغيّر إكمال الدرس أو محاولات الاختبارات الرسمية. إعادة تحميل الصفحة تمسح المحاولة والنتيجة.</p></details>
    <p class="mt-4"><a href="crossword-preview.php">ارجع لنشاط التدريب وإعداد الكلمات</a></p><div id="cq-dock-space" aria-hidden="true"></div>
    <script type="application/json" id="cq-examples"><?= json_encode(elearning_crossword_quiz_examples(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
</main></body></html>
