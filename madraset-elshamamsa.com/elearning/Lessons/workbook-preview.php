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
// A fixed asset route keeps the existing font same-origin for canvas exports.
// It is covered by the loopback/dev-only gate above; query values never form paths.
if (isset($_GET['font'])) {
    if ($_GET['font'] !== 'coptic') {
        http_response_code(404);
        exit;
    }
    $fontHash = '0b7d07dda59ad6aec0cdf6c817387e07ddd63f34e6de195fb578642aa64d5e73';
    $fontPath = dirname(__DIR__, 4) . '/madraset-elshamamsa-content/public/elearning/assets/' . $fontHash . '.ttf';
    $fontBytes = is_file($fontPath) ? file_get_contents($fontPath) : @file_get_contents(
        'https://assets.madraset-elshamamsa.com/content/elearning/assets/' . $fontHash . '.ttf',
        false,
        stream_context_create(['http' => ['timeout' => 8, 'follow_location' => 0]])
    );
    if ($fontBytes === false || !hash_equals($fontHash, hash('sha256', $fontBytes))) {
        http_response_code(503);
        exit('Preview font unavailable.');
    }
    header('Content-Type: font/ttf');
    echo $fontBytes;
    exit;
}
define('ELEARNING_PATTERN_LIBRARY_PREVIEW', true);
require dirname(__DIR__) . '/pattern-library/workbook-examples.php';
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
    <title>W04 · ورشة الكلمات المتقاطعة القبطية</title>
    <?php if ($cssUrl): ?><link rel="stylesheet" href="<?= htmlspecialchars($cssUrl, ENT_QUOTES, 'UTF-8') ?>"><?php endif; ?>
    <link rel="stylesheet" href="/elearning/css/elearning-workbook.css">
    <script src="/elearning/js/elearning-pattern-library.js" defer></script>
    <script type="module" src="/elearning/js/elearning-workbook.js"></script>
</head>
<body>
<header class="border-bottom bg-body"><div class="container py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <a class="text-body fw-bold" href="pattern-library-preview.php">مدرسة الشمامسة / مكتبة أفكار الدروس</a>
    <button type="button" class="btn btn-outline-primary btn-sm" data-theme-toggle>الوضع الداكن</button>
</div></header>
<main class="container py-4" id="workbook-app">
    <div class="mb-4"><span class="badge text-bg-secondary">W04 · معاينة محلية</span>
        <h1 class="h2 mt-3">ورشة الكلمات المتقاطعة القبطية</h1>
        <p class="lead">اختَر درسًا، جهّز الورقة، وخُدها معاك للكراسة.</p>
        <p class="text-body-secondary">ثلاث تجارب منفصلة من المنهج. الكلمات والتلميحات محتاجة مراجعتك قبل استخدامها مع الأولاد.</p>
    </div>
    <noscript><p class="note note-warning">تحتاج الورشة إلى JavaScript لبناء الشبكة وتصدير الورقة.</p></noscript>
    <?php if (!$cssUrl): ?><p class="note note-warning">شغّل npm run build من مجلد الموقع لتحميل تنسيق MDB المحلي.</p><?php endif; ?>
    <div class="row g-4">
    <section class="col-lg-5" aria-labelledby="editor-title">
        <h2 class="h4" id="editor-title">حضّر الجولة</h2>
        <label for="wb-example" class="form-label">ابدأ بمثال من درس</label>
        <select id="wb-example" class="form-select mb-2"><option value="L3">L3 · الأرقام · ٤ كلمات قصيرة</option><option value="L4">L4 · الضمائر · ٦ كلمات</option><option value="L5">L5 · المحادثة · ٨ تعبيرات</option></select>
        <button type="button" id="wb-load-example" class="btn btn-outline-primary btn-sm mb-3">تحميل المثال</button>
        <p class="small text-body-secondary">تحميل مثال يستبدل التعديلات الحالية. احفظ الجولة أولًا لو عايز ترجع لها.</p>
        <form id="wb-form">
            <label for="wb-title" class="form-label">عنوان الورقة</label><input id="wb-title" class="form-control mb-3" maxlength="120" required>
            <div class="row g-2 mb-3"><div class="col-3"><label for="wb-level" class="form-label">المستوى</label><select id="wb-level" class="form-select"><option>L3</option><option>L4</option><option>L5</option></select></div>
            <div class="col-9"><label for="wb-lesson" class="form-label">الدرس / صفحة المصدر</label><input id="wb-lesson" class="form-control" maxlength="160" required></div></div>
            <label for="wb-instructions" class="form-label">تعليمات للمتعلّم</label><textarea id="wb-instructions" class="form-control mb-3" rows="3" maxlength="350" required></textarea>
            <label for="wb-support" class="form-label">المساعدة المطبوعة</label><select id="wb-support" class="form-select mb-3"><option value="bank">بنك كلمات</option><option value="initial">أول حرف من كل إجابة</option><option value="none">بدون مساعدة إضافية</option></select>
            <p class="small text-body-secondary">استخدم كلمات الدرس الحالي أو دروسًا سابقة من نفس المستوى. اكتب مصدر كل إجابة؛ لا تُضف كلمات من دروس لاحقة.</p>
            <div id="wb-entries"></div>
            <div class="d-flex flex-wrap gap-2 my-3"><button id="wb-add" type="button" class="btn btn-outline-primary btn-sm">إضافة كلمة</button><button class="btn btn-primary" type="submit">بناء ومعاينة الورقة</button></div>
        </form>
        <div class="border-top pt-3 d-flex flex-wrap gap-2"><button id="wb-save" class="btn btn-outline-primary btn-sm" type="button">حفظ الجولة JSON</button><label for="wb-import" class="btn btn-outline-primary btn-sm mb-0">فتح جولة محفوظة</label><input id="wb-import" type="file" accept=".json,application/json" class="visually-hidden"></div>
        <details class="mt-3"><summary>المصادر وقواعد الشبكة</summary><p class="small mt-2">L3: كتاب الصفين الثالث والرابع، الأرقام ص 59. L4: كتاب الصفين الخامس والسادس، الضمائر ص 58. L5: كتاب الإعدادي، كلمات للمحادثة ص 48–49. كل مثال من درسه فقط.</p><p class="small">القبطي أفقيًا من اليسار لليمين ورأسيًا من أعلى لأسفل. العلامة مع حرفها في مربع واحد. المسافات لا تأخذ مربعات؛ الأطوال بين قوسين توضح طول كل كلمة. التصدير ينتظر تحميل الخط القبطي.</p></details>
    </section>
    <section class="col-lg-7" aria-labelledby="preview-title">
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3"><h2 class="h4 mb-0" id="preview-title">الورقة جاهزة للمراجعة</h2><select id="wb-view" class="form-select w-auto" aria-label="نوع الورقة"><option value="student">ورقة المتعلّم</option><option value="key">مفتاح الإجابة</option></select></div>
        <div id="wb-status" class="note note-info mb-3" role="status" aria-live="polite">جارٍ تحميل الخط وتجهيز المثال…</div>
        <div class="border rounded p-3 mb-3" aria-label="اختيار حروف المساعدة">
            <div class="d-flex flex-wrap gap-2 align-items-center"><button id="wb-hint-mode" type="button" class="btn btn-outline-primary btn-sm" aria-pressed="false" aria-describedby="wb-hint-help" disabled>اختيار حروف المساعدة</button><button id="wb-clear-hints" type="button" class="btn btn-link btn-sm" disabled>مسح حروف المساعدة</button></div>
            <p id="wb-hint-help" class="small mt-2 mb-1">فعّل الاختيار ثم اضغط مربعًا في ورقة المتعلّم لإظهار حرفه أو إخفائه. الحروف تُحفظ مع الجولة وتظهر في الصورة والطباعة. راجع التعليمات لو غيّرت مساعدة أول حرف.</p>
            <p id="wb-hint-count" class="small mb-2" role="status" aria-live="polite"></p>
            <details><summary>اختيار الحروف بالأزرار / لوحة المفاتيح</summary><div id="wb-hint-list" class="mt-3"></div></details>
        </div>
        <div class="d-flex flex-wrap gap-2 mb-3"><button id="wb-png" class="btn btn-primary" type="button" disabled>حفظ صورة PNG</button><button id="wb-print" class="btn btn-outline-primary" type="button" disabled>طباعة / حفظ PDF</button></div>
        <p class="small text-body-secondary">صورة A4 بدقة 2480 × 3508 بكسل (حوالي 300 dpi). صدّر ورقة المتعلّم والمفتاح كلًا على حدة، ثم أدخل الصورة في Word.</p>
        <div class="wb-paper border shadow-sm"><canvas id="wb-canvas" width="2480" height="3508" role="img" aria-describedby="wb-hint-help" aria-label="معاينة ورقة الكلمات المتقاطعة"></canvas></div>
        <details class="mt-3"><summary>قراءة نصية للتلميحات</summary><div id="wb-text" class="mt-2"></div></details>
    </section>
    </div>
</main>
<div id="wb-print-area" aria-hidden="true"></div>
<script type="application/json" id="wb-examples"><?= json_encode(elearning_workbook_examples(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
</body></html>
