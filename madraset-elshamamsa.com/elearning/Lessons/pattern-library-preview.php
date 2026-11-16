<?php
// Deliberately available only on an explicitly enabled loopback PHP dev server.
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
require dirname(__DIR__) . '/pattern-library/catalog.php';
require dirname(__DIR__) . '/pattern-library/examples.php';

function pattern_h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function pattern_query(string $key): string
{
    if (isset($_GET[$key]) && !is_string($_GET[$key])) {
        http_response_code(400);
        exit('Invalid query.');
    }
    return trim($_GET[$key] ?? '');
}

$patterns = elearning_pattern_catalog();
$labels = elearning_pattern_labels();
$pilots = elearning_pattern_pilots();
$examples = elearning_pattern_examples();
$exampleKey = pattern_query('example');
$example = null;
$exampleContent = null;
if ($exampleKey !== '') {
    if (!isset($examples[$exampleKey])) {
        http_response_code(404);
        exit('Example not found.');
    }
    $example = $examples[$exampleKey];
    $exampleContent = elearning_pattern_example_content($example);
    if ($exampleContent === null) {
        http_response_code(503);
    }
}
$filters = [];
foreach (['kind', 'subjects', 'audiences', 'objective'] as $key) {
    $value = pattern_query($key);
    $filters[$key] = isset($labels[$key][$value]) ? $value : '';
}
$query = pattern_query('q');
$matches = static function (array $p) use ($filters, $query, $labels): bool {
    foreach ($filters as $key => $value) {
        if ($value !== '' && !in_array($value, (array) $p[$key], true)) {
            return false;
        }
    }
    $text = $p['id'] . ' ' . $p['title'] . ' ' . $p['description'] . ' ' . $p['inputs'] . ' ' . $labels['objective'][$p['objective']];
    return $query === '' || stripos($text, $query) !== false;
};
$count = count(array_filter($patterns, $matches));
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
$referenceLinks = [
    'R01' => ['دروسنا الحالية', '#pilots'],
    'R02' => ['Master.dev', 'https://master.dev/features/'],
    'R03' => ['Coursera', 'https://www.coursera.org/learn/learning-how-to-learn'],
    'R04' => ['Khan Academy Kids', 'https://www.khanacademy.org/kids'],
    'R05' => ['PBS KIDS', 'https://pbskids.org/games'],
    'R06' => ['ABCmouse', 'https://www.abcmouse.com/learn/games'],
];
?>
<!doctype html>
<html lang="ar" dir="rtl" data-mdb-theme="light" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= $example ? pattern_h($example['title']) . ' — ' : '' ?>مكتبة أفكار الدروس | مدرسة الشمامسة</title>
    <?php if ($cssUrl): ?><link rel="stylesheet" href="<?= pattern_h($cssUrl) ?>"><?php endif; ?>
    <?php if ($example): ?>
        <link rel="stylesheet" href="/elearning/css/elearning.css">
        <link rel="stylesheet" href="/elearning/css/elearning-reader.css">
        <link rel="stylesheet" href="https://assets.madraset-elshamamsa.com/content/elearning/elearning-content.css">
        <?php if (isset($example['css'])): ?>
            <link rel="stylesheet" href="/elearning/css/<?= pattern_h($example['css']) ?>">
        <?php endif; ?>
        <?php if (!empty($example['sequence'])): ?><link rel="stylesheet" href="/elearning/css/elearning-sequence.css"><?php endif; ?>
    <?php endif; ?>
    <link rel="stylesheet" href="/elearning/css/elearning-pattern-library.css">
    <script src="/elearning/js/elearning-device-preferences.js?v=1" defer></script>
    <script src="/elearning/js/elearning-exercise-feedback.js?v=1" defer></script>
    <script src="/elearning/js/elearning-pattern-library.js" defer></script>
</head>
<body class="pattern-library">
<a class="pattern-library__skip" href="#main">انتقل للمحتوى</a>
<header class="border-bottom bg-body">
    <div class="container py-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <a class="fw-bold text-body" href="pattern-library-preview.php">مدرسة الشمامسة <span class="text-body-secondary fw-normal">/ أفكار الدروس</span></a>
        <div class="d-flex align-items-center gap-3">
            <span class="badge text-bg-secondary">معاينة محلية</span>
            <button class="btn btn-outline-primary btn-sm" type="button" data-theme-toggle aria-pressed="false">الوضع الداكن</button>
        </div>
    </div>
</header>
<?php if ($example): ?>
    <main id="main" class="container py-4">
        <a class="btn btn-outline-primary mb-3" href="pattern-library-preview.php#pilots">العودة لمكتبة الأفكار</a>
        <h1 class="h3"><?= pattern_h($example['title']) ?></h1>
        <p class="text-body-secondary">جرّب التفاعل الموجود في الدرس. هذه معاينة تدريب؛ لا تُسجّل درجة أو إكمالًا رسميًا.</p>
        <?php if ($exampleContent === null): ?>
            <div class="note note-warning" role="alert">ملف المثال المحلي غير متاح أو لا يطابق الدرس. ارجع للمكتبة واختر مثالًا آخر.</div>
        <?php else: ?>
            <p class="small text-body-secondary">الصور والصوت والخطوط تستخدم أصول الدرس الحالية؛ بعض الوسائط تحتاج اتصالًا بالإنترنت.</p>
            <div id="el-reader-wrap" class="el-reader-wrap" data-el-coptic-font="avva">
                <article id="el-lesson-content" class="el-lesson-content"><?= $exampleContent /* Trusted, allowlisted repository fragment only. */ ?></article>
            </div>
            <script src="/elearning/js/<?= pattern_h($example['js']) ?>" defer></script>
            <?php if (!empty($example['sequence'])): ?><script src="/elearning/js/elearning-sequence.js" defer></script><?php endif; ?>
        <?php endif; ?>
    </main>
<?php else: ?>
<main id="main" class="container py-4 py-lg-5">
    <section class="pattern-library__intro mb-5" aria-labelledby="library-title">
        <p class="text-primary fw-bold mb-2">من هدف التعلّم إلى تجربة مناسبة</p>
        <h1 id="library-title">مكتبة أفكار الدروس</h1>
        <p class="lead mt-3">عايز المتعلّم يعرف، يفهم، ولا يجرّب؟ اختَر فكرة تناسب هدف الدرس وسنّه، وشوف مثالها قبل ما تبنيها.</p>
        <div class="d-flex flex-wrap gap-2 mt-4">
            <a class="btn btn-primary" href="?example=conversation">جرّب درس المحادثة</a>
            <a class="btn btn-outline-primary" href="#catalog">تصفّح الـ 24 فكرة</a>
            <a class="btn btn-link" href="#pilots">تجارب الدروس</a>
        </div>
        <p class="small text-body-secondary mt-3 mb-0">الوصفات مقترحة لإعادة الاستخدام. وجود مثال سابق لا يعني اعتماد كل تطبيق جديد.</p>
    </section>
    <?php if (!$cssUrl): ?><div class="note note-warning mb-4" role="status">تنسيق MDB المحلي غير جاهز. شغّل بناء أصول الموقع ثم أعد تحميل الصفحة. المحتوى والروابط ما زالت متاحة.</div><?php endif; ?>
    <section id="catalog" aria-labelledby="catalog-title">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-3">
            <div><h2 id="catalog-title" class="h3 mb-1">اختَر الفكرة</h2><p class="text-body-secondary mb-0">قالب للدرس كله، نشاط داخله، أو طريقة للسؤال.</p></div>
            <a class="small" href="#support-note">ما المتاح في الاختبارات؟</a>
        </div>
        <form method="get" class="border rounded-3 p-3 p-lg-4 bg-body-tertiary mb-4" data-pattern-filters>
            <div class="row g-3">
                <div class="col-lg-4"><label class="form-label" for="pattern-search">ابحث عن فكرة</label><input class="form-control" id="pattern-search" name="q" type="search" value="<?= pattern_h($query) ?>" placeholder="مثلًا: مطابقة، مقارنة، T01" autocomplete="off"></div>
                <?php foreach (['objective' => 'هدف التعلّم', 'kind' => 'نوع الفكرة', 'subjects' => 'المادة', 'audiences' => 'المتعلّم'] as $key => $title): ?>
                    <div class="col-sm-6 col-lg-2"><label class="form-label" for="filter-<?= $key ?>"><?= $title ?></label>
                        <select class="form-select" id="filter-<?= $key ?>" name="<?= $key ?>"><option value="">الكل</option>
                        <?php foreach ($labels[$key] as $value => $label): ?><option value="<?= $value ?>"<?= $filters[$key] === $value ? ' selected' : '' ?>><?= pattern_h($label) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-3 mt-3">
                <button class="btn btn-primary btn-sm" type="submit">اعرض الأفكار</button>
                <a class="btn btn-link btn-sm" href="pattern-library-preview.php#catalog" data-reset-filters>مسح الاختيارات</a>
                <p class="mb-0 small" role="status" aria-live="polite" aria-atomic="true" data-result-count><?= $count ?> من 24 فكرة</p>
            </div>
        </form>
        <div class="row g-4" data-pattern-list>
        <?php foreach ($patterns as $p): $pilot = $pilots[$p['pilot']]; ?>
            <article id="pattern-<?= $p['id'] ?>" class="col-md-6 col-xl-4" data-pattern-card
                data-kind="<?= $p['kind'] ?>" data-objective="<?= $p['objective'] ?>" data-subjects="<?= implode(' ', $p['subjects']) ?>" data-audiences="<?= implode(' ', $p['audiences']) ?>"
                data-search="<?= pattern_h($p['id'] . ' ' . $p['title'] . ' ' . $p['description'] . ' ' . $p['inputs'] . ' ' . $labels['objective'][$p['objective']]) ?>"<?= !$matches($p) ? ' hidden' : '' ?>>
                <div class="pattern-library__card border rounded-3 p-4 h-100 bg-body">
                    <div class="d-flex justify-content-between align-items-center mb-3"><span class="small fw-bold text-primary"><?= $labels['kind'][$p['kind']] ?></span><span class="small text-body-secondary" dir="ltr"><?= $p['id'] ?></span></div>
                    <h3 class="h5 mb-2"><?= pattern_h($p['title']) ?></h3>
                    <p class="mb-3"><?= pattern_h($p['description']) ?></p>
                    <p class="small text-body-secondary mb-2"><?= pattern_h(implode(' · ', array_map(static fn($s) => $labels['subjects'][$s], $p['subjects']))) ?> / <?= $labels['objective'][$p['objective']] ?></p>
                    <?php if ($p['kind'] === 'quiz'): ?><p class="small fw-bold <?= $p['extension'] ? 'text-warning-emphasis' : 'text-body' ?>"><?= $p['extension'] ? 'يحتاج دعم تصحيح جديد' : 'يناسب صيغة الاختيار الواحد الحالية' ?></p><?php endif; ?>
                    <details class="mt-3">
                        <summary class="fw-bold">شوف الوصفة <span class="visually-hidden">: <?= pattern_h($p['title']) ?></span></summary>
                        <div class="pt-3 small">
                            <p><strong>الخطوات:</strong> <?= pattern_h($p['flow']) ?></p>
                            <p><strong>تحتاج:</strong> <?= pattern_h($p['inputs']) ?></p>
                            <p><strong>الإتاحة والبديل:</strong> <?= pattern_h($p['fallback']) ?></p>
                            <p><strong>مناسب لـ:</strong> <?= pattern_h(implode('، ', array_map(static fn($a) => $labels['audiences'][$a], $p['audiences']))) ?></p>
                            <p><strong>درس التجربة:</strong> <?= pattern_h($pilot['title']) ?> <span dir="ltr"><?= $p['pilot'] ?></span> — <?= pattern_h($pilot['state']) ?></p>
                            <p class="mb-0"><strong>مصادر الفكرة:</strong>
                            <?php foreach (explode(',', $p['references']) as $reference): [$name, $url] = $referenceLinks[$reference]; ?><a class="d-inline-block me-2" href="<?= pattern_h($url) ?>"><?= pattern_h($name) ?></a><?php endforeach; ?>
                            </p>
                        </div>
                    </details>
                    <div class="mt-4 pt-3 border-top">
                        <?php if ($p['example']): ?><a class="btn btn-outline-primary btn-sm" href="?example=<?= $p['example'] ?><?= $p['example'] === 'holy-week' ? '#hw-sequence' : '' ?>">جرّب مثال الدرس <span class="visually-hidden">: <?= pattern_h($p['title']) ?></span></a>
                        <?php else: ?><a class="small" href="#pilot-<?= $p['pilot'] ?>">شوف خطة التجربة</a><?php endif; ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
        </div>
        <div class="note note-info mt-3" data-empty-state<?= $count !== 0 ? ' hidden' : '' ?>><h3 class="h5">مفيش فكرة مطابقة للاختيارات دي</h3><p class="mb-0">جرّب توسّع الفئة العمرية، أو امسح أحد الفلاتر. ممكن تبدأ بهدف التعلّم وحده.</p></div>
    </section>
    <section id="support-note" class="note note-info my-5" aria-labelledby="support-title">
        <h2 id="support-title" class="h5">التدريب غير الاختبار</h2>
        <p>التدريب يشرح فورًا ويسمح بتكرار المحاولة. الاختبار اختياري، وتصحيحه يُسجَّل بعد التسليم. إكمال الدرس قرار منفصل.</p>
        <p class="mb-0">النص والصورة والصوت والموقف أربع طرق لعرض سؤال اختيار واحد. الترتيب والمطابقة المُقيّمة والاختيار المتعدد والإجابة القصيرة أفكار تحتاج تصميم تصحيح جديد؛ مش اختبارات عاملة في المعرض.</p>
    </section>
    <section id="pilots" aria-labelledby="pilots-title">
        <h2 id="pilots-title" class="h3">تجارب الدروس</h2>
        <div class="row g-4">
        <?php foreach ($pilots as $id => $pilot): if ($id === 'P07') continue; ?>
            <div class="col-md-6" id="pilot-<?= $id ?>"><div class="border-top pt-3">
                <div class="d-flex gap-3 align-items-baseline"><span class="small text-body-secondary" dir="ltr"><?= $id ?></span><h3 class="h5"><?= pattern_h($pilot['title']) ?></h3></div>
                <p class="small text-primary fw-bold"><?= pattern_h($pilot['state']) ?><?= $pilot['lesson'] ? ' · درس ' . $pilot['lesson'] : '' ?></p>
                <p><?= pattern_h($pilot['note']) ?></p>
                <?php if ($pilot['example']): ?><a class="btn btn-outline-primary btn-sm" href="?example=<?= $pilot['example'] ?><?= $pilot['example'] === 'holy-week' ? '#hw-sequence' : '' ?>">جرّب <?= pattern_h($pilot['title']) ?></a><?php endif; ?>
            </div></div>
        <?php endforeach; ?>
        </div>
        <div class="mt-4 border-top pt-3" id="pilot-P07"><p class="small mb-0"><strong>متابعة لاحقة — الكتابة القبطية 1052:</strong> نشاط محلي لبناء الجملة. ليس ضمن تجارب الدروس الأولى، وإضافة تصحيح مسجّل تحتاج مراجعة مستقلة.</p></div>
    </section>
    <footer class="border-top mt-5 pt-3 small text-body-secondary">معرض للمراجعة والتجربة المحلية · المحتوى الأصلي للدروس يظل في مصادره المعتمدة.</footer>
</main>
<?php endif; ?>
</body>
</html>
