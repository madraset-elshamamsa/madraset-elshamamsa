<?php
/**
 * elearning/Lessons/reader.php
 * Lesson Reader — the core view where users consume lesson content.
 * URL: /elearning/Lessons/reader.php?id={lesson_id}
 *
 * Hierarchy: /elearning/ → /elearning/Taqs/ → /elearning/Lessons/?course_id=X → reader.php?id=Y
 *
 * Layout:
 *   - Top: site navbar + breadcrumb
 *   - Right Sidebar (RTL): course progress + lesson list
 *   - Main content area: lesson title, content, prev/next + mark-complete CTA
 *
 * Completion State Machine (JS):
 *   NOT_STARTED → IN_PROGRESS (scroll past 70%) → COMPLETED (CTA click)
 */
require __DIR__ . '/../elearning-start.php';
require_once __DIR__ . '/../lesson-routing.php';
require_once __DIR__ . '/../hymn-lesson-content.php';
require_once __DIR__ . '/../coptic-crossword-practice.php';

// --- Validate lesson ID ---
$lessonId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$hasPriesthoodIntro = $lessonId === 1098;
if ($lessonId <= 0) {
    header('Location: /elearning/');
    exit;
}

// --- Fetch the lesson with its course and school ---
$db_pdo = connect();
$stmt = $db_pdo->prepare(
    'SELECT l.id, l.name, l.summary, l.content_path, l.media_url, l.pdf_path,
            l.outline, l.`references`, l.estimated_minutes, l.to_publish,
            c.id AS course_id, c.name AS course_name, c.url AS course_url, c.sections AS course_sections,
            s.id AS school_id, s.name AS school_name, s.url AS school_url
     FROM el_lessons l
     JOIN el_courses c ON c.id = l.course_id
     LEFT JOIN el_schools s ON s.id = c.school_id
     WHERE l.id = :id LIMIT 1'
);
$stmt->execute([':id' => $lessonId]);
$lesson = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$lesson || !$lesson['to_publish']) {
    header('Location: /elearning/');
    exit;
}

$externalContentUrl = elearning_external_content_url($lesson['content_path'] ?? null);
if ($externalContentUrl) {
    header('Location: ' . $externalContentUrl, true, 302);
    exit;
}

$courseId = (int) $lesson['course_id'];

// Kids lesson journey for Taqs KG (course 113). The registry lists each lesson's
// course, canonical content path and material file. A lesson that is not yet live
// shows only with ?preview=kids (teacher review).
$kidsLessonMaterials = require __DIR__ . '/../kids-lessons/registry.php';
$kidsLesson = $kidsLessonMaterials[$lessonId] ?? null;
$kidsLessonMaterialFile = null;
if ($kidsLesson && $kidsLesson['course'] === $courseId
    && ($lesson['content_path'] ?? '') === $kidsLesson['path']
    && (!empty($kidsLesson['live']) || ($_GET['preview'] ?? '') === 'kids')) {
    $kidsLessonMaterialFile = __DIR__ . '/../kids-lessons/' . $kidsLesson['file'];
}

// --- Fetch ALL lessons in this course (for sidebar) ---
$siblingsStmt = $db_pdo->prepare(
    'SELECT id, name, url, section_id, sort_order, content_path, estimated_minutes
     FROM el_lessons
     WHERE course_id = :cid AND to_publish = 1
     ORDER BY sort_order ASC, id ASC'
);
$siblingsStmt->execute([':cid' => $courseId]);
$allLessons = $siblingsStmt->fetchAll(PDO::FETCH_ASSOC);

// Build prev/next lesson navigation
$currentIndex = null;
foreach ($allLessons as $i => $l) {
    if ((int) $l['id'] === $lessonId) {
        $currentIndex = $i;
        break;
    }
}
$prevLesson = ($currentIndex > 0) ? $allLessons[$currentIndex - 1] : null;
$nextLesson = ($currentIndex !== null && $currentIndex < count($allLessons) - 1) ? $allLessons[$currentIndex + 1] : null;

// Section labels for sidebar grouping
$courseSections = json_decode($lesson['course_sections'] ?? '[]', true) ?: [];
$outline = json_decode($lesson['outline'] ?? '[]', true) ?: [];
$references = json_decode($lesson['references'] ?? '[]', true) ?: [];
if ($lessonId === 1020) {
    // This legacy article is intentionally removed from the interactive Iconostasis lesson.
    $references = array_values(array_filter($references, static function ($reference) {
        return !is_array($reference)
            || ($reference['url'] ?? $reference['target'] ?? '') !== 'https://madraset-elshamamsa.com/articles/Ma3lomat/7amelElAyqonat.php';
    }));
}

// Compute lesson content (from CDN/filesystem path or placeholder)
$lessonContent = '';
$hymnSourceId = elearning_hymn_source_id($lesson['content_path'] ?? null);
if ($hymnSourceId !== null) {
    try {
        $hymn = elearning_fetch_hymn_lesson($db_pdo, $hymnSourceId) ?? [];
    } catch (Throwable $error) {
        error_log('Unable to load eLearning hymn source ' . $hymnSourceId . ': ' . $error->getMessage());
        $hymn = [];
    }
    $lessonContent = elearning_render_hymn_lesson($hymn);
} elseif ($lesson['content_path']) {
    $lessonPath = 'https://assets.madraset-elshamamsa.com/content/' . ltrim($lesson['content_path']);
    $lessonContent = file_get_contents($lessonPath);
}
$lessonContent = is_string($lessonContent) ? $lessonContent : '';
$lessonImagePuzzle = null;
$puzzleHelper = __DIR__ . '/../lesson-image-puzzle-activities.php';
// An incremental upload can install this reader before the optional helper.
if (in_array($lessonId, [1003, 1068], true) && is_file($puzzleHelper)) {
    require_once $puzzleHelper;
    $lessonImagePuzzle = elearning_lesson_image_puzzle($lessonId, $lesson, $lessonContent);
}
if (($lesson['school_url'] ?? '') === 'al7an') {
    $lessonContent = elearning_apply_al7an_coptic_direction($lessonContent);
}
$crosswordPractice=elearning_coptic_crossword_practice($lessonId,$lesson,$lessonContent);
$taqsPracticeLessons = [
    1076 => ['taqs-primary-3-4', 'readings'],
    1100 => ['taqs-primary-5-6', 'reconciliation-prayer'],
    1019 => ['taqs-e3dady', 'holy-week-rite'],
];
$taqsPracticeLesson = $taqsPracticeLessons[$lessonId] ?? null;
if (($lesson['school_url'] ?? '') === 'taqs' && $taqsPracticeLesson !== null && trim(strip_tags($lessonContent)) !== '') {
    [$course, $topic] = $taqsPracticeLesson;
    if (($lesson['course_url'] ?? '') === $course
        && ($lesson['content_path'] ?? '') === "elearning/{$course}/{$course}-{$topic}.html") {
        $crosswordPractice = json_decode(file_get_contents(__DIR__ . "/../taqs-crossword-{$lessonId}-practice.json"), true, 64, JSON_THROW_ON_ERROR);
    }
}
// The quiz API controls whether the graded tab is offered to this learner.
$crosswordQuizLessons = [
    1061 => ['coptic', 'coptic-e3dady', 'numbers'],
    1166 => ['coptic', 'coptic-primary-3-4', 'numbers'],
    1175 => ['coptic', 'coptic-primary-5-6', 'coptic-greek-words'],
    1091 => ['taqs', 'taqs-primary-3-4', 'church-feasts'],
    1004 => ['taqs', 'taqs-e3dady', 'midnight-praise-rite'],
    1101 => ['taqs', 'taqs-primary-5-6', 'liturgies-comparison'],
    1193 => ['taqs', 'taqs-primary-5-6', 'kiahk-tasbeha'],
];
$crosswordQuizLesson = $crosswordQuizLessons[$lessonId] ?? null;
$hasCrosswordQuizTab = $crosswordQuizLesson !== null
    && ($lesson['school_url'] ?? '') === $crosswordQuizLesson[0]
    && ($lesson['course_url'] ?? '') === $crosswordQuizLesson[1]
    && ($lesson['content_path'] ?? '') === "elearning/{$crosswordQuizLesson[1]}/{$crosswordQuizLesson[1]}-{$crosswordQuizLesson[2]}.html";
$hasCrosswordAssets = $crosswordPractice !== null || $hasCrosswordQuizTab;
$hasAlphaActivity = preg_match('/\bdata-elearning-activity\s*=\s*([\'"])alpha\1/', $lessonContent) === 1;
$hasLettersActivity = preg_match('/\bdata-elearning-activity\s*=\s*([\'"])letters\1/', $lessonContent) === 1;
$hasConversationActivity = preg_match('/\bdata-elearning-activity\s*=\s*([\'"])conversation\1/', $lessonContent) === 1;
$hasCopticArticlesActivity = $lessonId === 1008
    && preg_match('/\bdata-elearning-activity\s*=\s*([\'"])coptic-articles-compare\1/', $lessonContent) === 1;
$hasNumbersActivity = preg_match('/\bdata-elearning-activity\s*=\s*([\'"])numbers\1/', $lessonContent) === 1;
$hasReadyForLiturgyActivity = preg_match('/\bdata-elearning-activity\s*=\s*([\'"])ready-for-liturgy\1/', $lessonContent) === 1;
$hasServiceVestmentsActivity = preg_match('/\bdata-elearning-activity\s*=\s*([\'"])service-vestments\1/', $lessonContent) === 1;
$hasIconostasisActivity = preg_match('/\bdata-elearning-activity\s*=\s*([\'"])iconostasis\1/', $lessonContent) === 1;
$hasIconostasisQuizTab = $lessonId === 1020 && $hasIconostasisActivity;
$compareRepairLessons = [
    1076 => ['taqs', 'taqs-primary-3-4', 'readings', 'taqs-readings'],
    1089 => ['coptic', 'coptic-primary-5-6', 'possessive-adjectives', 'coptic-possessives'],
];
$compareRepairLesson = $compareRepairLessons[$lessonId] ?? null;
$compareRepairContent = '';
if ($compareRepairLesson !== null && trim(strip_tags($lessonContent)) !== '') {
    [$school, $course, $topic, $activity] = $compareRepairLesson;
    if (($lesson['school_url'] ?? '') === $school && ($lesson['course_url'] ?? '') === $course
        && ($lesson['content_path'] ?? '') === "elearning/{$course}/{$course}-{$topic}.html") {
        $compareRepairContent = file_get_contents(__DIR__ . "/../activities/{$activity}.html");
    }
}
$hasCompareRepairActivity = is_string($compareRepairContent) && $compareRepairContent !== '';
$hasLessonQuizTab = $hasCrosswordQuizTab || $hasIconostasisQuizTab
    || ($lessonId === 1008 && $hasCopticArticlesActivity)
    || $hasCompareRepairActivity
    // Kids lesson not live yet: normal lesson, quiz on its own tab.
    || ($kidsLesson && !$kidsLessonMaterialFile && $kidsLesson['course'] === $courseId
        && ($lesson['content_path'] ?? '') === $kidsLesson['path']);
$hasIncenseActivity = preg_match('/\bdata-elearning-activity\s*=\s*([\'"])incense\1/', $lessonContent) === 1;
$hasLiturgicalBooksActivity = preg_match('/\bdata-elearning-activity\s*=\s*([\'"])liturgical-books\1/', $lessonContent) === 1;
$hasMarriageActivity = preg_match('/\bdata-elearning-activity\s*=\s*([\'"])marriage\1/', $lessonContent) === 1;
$hasPronounsActivity = preg_match('/\bdata-elearning-activity\s*=\s*([\'"])pronouns\1/', $lessonContent) === 1;
$hasCopticGreekActivity = preg_match('/\bdata-elearning-activity\s*=\s*([\'"])coptic-greek\1/', $lessonContent) === 1;
$hasHolyWeekActivity = preg_match('/\bdata-elearning-activity\s*=\s*([\'"])holy-week\1/', $lessonContent) === 1;
$hasSequenceActivity = preg_match('/\bdata-elearning-sequence\s*=\s*([\'"])(?:holy-week-four-events|marriage-prayer-[12])\1/', $lessonContent) === 1;
require_once $_SERVER['DOCUMENT_ROOT'] . '/elearning/coptic-writing-activities.php';
$copticWritingActivity = elearning_coptic_writing_activity($lessonId);
$hasCopticContent = $copticWritingActivity !== null || preg_match('/[\x{2C80}-\x{2CFF}]/u', $lessonContent) === 1
    || str_contains($lessonContent, 'el-coptic');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>

    <?php
    $pageTitle = htmlspecialchars($lesson['name']) . ' | ' . htmlspecialchars($lesson['course_name']);
    $pageDescription = $lesson['summary'] ?? $lesson['name'];
    $libraryContainer = 'Elearning';
    $pageShortTitle = htmlspecialchars($lesson['name']);
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta property="og:url"
        content="https://madraset-elshamamsa.com/elearning/Lessons/reader.php?id=<?php echo $lessonId; ?>" />

    <link rel="stylesheet" href="https://madraset-elshamamsa.com/elearning/css/elearning.css?v=6" />
    <link rel="stylesheet" href="/elearning/css/elearning-reader.css?v=18" />
    <?php if ($lessonImagePuzzle !== null): ?>
        <link rel="stylesheet" href="/elearning/css/elearning-lesson-image-puzzle.css?v=2" />
    <?php endif; ?>
    <?php if ($hasPriesthoodIntro): ?>
        <link rel="stylesheet" href="/elearning/css/elearning-priesthood-intro.css?v=3" />
    <?php endif; ?>
    <?php if ($hasCrosswordAssets || $hasLessonQuizTab): ?>
        <link rel="stylesheet" href="/elearning/css/elearning-lesson-crossword.css?v=10" />
    <?php endif; ?>
    <?php if ($hasAlphaActivity): ?>
        <link rel="stylesheet" href="/elearning/css/elearning-alpha.css?v=1" />
    <?php endif; ?>
    <?php if ($hasLettersActivity): ?>
        <link rel="stylesheet" href="/elearning/css/elearning-letters.css?v=2" />
    <?php endif; ?>
    <?php if ($hasConversationActivity): ?>
        <link rel="stylesheet" href="/elearning/css/elearning-conversation.css?v=1" />
    <?php endif; ?>
    <?php if ($hasNumbersActivity): ?>
        <link rel="stylesheet" href="/elearning/css/elearning-numbers.css?v=3" />
    <?php endif; ?>
    <?php if ($hasReadyForLiturgyActivity): ?>
        <link rel="stylesheet" href="https://assets.madraset-elshamamsa.com/static-js-css/elearning/elearning-ready-for-liturgy.css?v=2" />
    <?php endif; ?>
    <?php if ($hasServiceVestmentsActivity): ?>
        <link rel="stylesheet" href="https://assets.madraset-elshamamsa.com/static-js-css/elearning/elearning-service-vestments.css?v=1" />
    <?php endif; ?>
    <?php if ($hasIconostasisActivity): ?>
        <link rel="stylesheet" href="https://assets.madraset-elshamamsa.com/static-js-css/elearning/elearning-iconostasis.css?v=6" />
    <?php endif; ?>
    <link rel="stylesheet"
        href="https://assets.madraset-elshamamsa.com/content/elearning/elearning-content.css" />
    <?php if ($hasLiturgicalBooksActivity): ?>
        <link rel="stylesheet" href="https://assets.madraset-elshamamsa.com/static-js-css/elearning/elearning-liturgical-books.css?v=1" />
    <?php endif; ?>
    <?php if ($hasIncenseActivity): ?>
        <link rel="stylesheet" href="https://assets.madraset-elshamamsa.com/static-js-css/elearning/elearning-incense.css?v=2" />
    <?php endif; ?>
    <?php if ($hasMarriageActivity): ?>
        <link rel="stylesheet" href="https://assets.madraset-elshamamsa.com/static-js-css/elearning/elearning-marriage.css?v=3" />
    <?php endif; ?>
    <?php if ($hasPronounsActivity): ?>
        <link rel="stylesheet" href="https://assets.madraset-elshamamsa.com/static-js-css/elearning/elearning-pronouns.css?v=2" />
    <?php endif; ?>
    <?php if ($hasCopticGreekActivity): ?>
        <link rel="stylesheet" href="https://assets.madraset-elshamamsa.com/static-js-css/elearning/elearning-coptic-greek.css?v=2" />
    <?php endif; ?>
    <?php if ($hasSequenceActivity): ?>
        <link rel="stylesheet" href="https://assets.madraset-elshamamsa.com/static-js-css/elearning/elearning-sequence.css?v=1" />
    <?php endif; ?>
    <?php if ($hasHolyWeekActivity): ?>
        <link rel="stylesheet" href="https://assets.madraset-elshamamsa.com/static-js-css/elearning/elearning-holy-week.css?v=1" />
    <?php endif; ?>
    <?php if ($copticWritingActivity !== null): ?>
        <link rel="stylesheet" href="/elearning/css/elearning-coptic-writing.css?v=2" />
    <?php endif; ?>
</head>

<body class="el-reader-page">

    <header>
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"; ?>
    </header>

    <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"; ?>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/announcement.php'; ?>

    <div class="el-reader-wrap<?php echo ($lesson['school_url'] ?? '') === 'al7an' ? ' el-reader-wrap--al7an' : ''; ?>" id="el-reader-wrap" data-el-coptic-font="avva">

        <!-- ===================== MAIN CONTENT ===================== -->
        <main class="container el-reader-main el-main-surface">

            <!-- Lesson Header -->
            <header class="mb-4">
                <h1 class="display-5 fw-bold mb-1"><?php echo htmlspecialchars($lesson['name']); ?></h1>
                <div class="text-muted small d-flex align-items-center gap-3 flex-wrap">
                    <span><i class="fas fa-layer-group mx-1"></i>
                        <?php echo htmlspecialchars($lesson['course_name']); ?></span>
                    <?php if ($lesson['estimated_minutes']): ?>
                        <span><i class="fas fa-clock mx-1"></i> <?php echo (int) $lesson['estimated_minutes']; ?>
                            دقيقة</span>
                    <?php endif; ?>
                    <span id="el-reader-status-label" class="badge bg-secondary">بدأت قراءتها</span>
                </div>
                <?php
                $lessonShareUrl = 'https://madraset-elshamamsa.com/elearning/Lessons/reader.php?id=' . $lessonId;
                $lessonShareText = $lesson['name'] . ' | مدرسة الشمامسة';
                ?>
                <section class="mt-3 d-print-none" data-el-lesson-social data-lesson-id="<?php echo $lessonId; ?>"
                    data-share-url="<?php echo htmlspecialchars($lessonShareUrl, ENT_QUOTES, 'UTF-8'); ?>"
                    aria-label="الإعجاب بالدرس ومشاركته">
                    <div class="bg-light text-center py-3 d-print-none">
                        <ul class="list-unstyled list-inline mb-0">
                            <li class="list-inline-item">
                                <span class="badge rounded-pill badge-notification bg-danger" style="z-index: 100;" data-social-count="nbLikes" hidden></span>
                                <button class="btn btn-warning btn-md btn-floating lift-landkit" type="button" data-social-like aria-pressed="false"
                                    aria-label="الإعجاب بالدرس وحفظه" title="الإعجاب بالدرس وحفظه" disabled>
                                    <i class="far fa-star fa-lg" data-social-like-icon aria-hidden="true"></i>
                                    <span class="visually-hidden" data-social-like-label>إعجاب وحفظ</span>
                                </button>
                            </li>
                            <li class="list-inline-item">
                                <span class="badge rounded-pill badge-notification bg-danger" style="z-index: 100;" data-social-count="nbWhatsapp" hidden></span>
                                <a class="btn btn-success btn-md btn-floating lift-landkit" data-social-share="whatsapp" target="_blank" rel="noopener noreferrer"
                                    href="https://wa.me/?text=<?php echo rawurlencode($lessonShareText . ' ' . $lessonShareUrl); ?>" aria-label="مشاركة الدرس على واتساب" title="مشاركة الدرس على واتساب">
                                    <i class="fab fa-whatsapp fa-lg" aria-hidden="true"></i>
                                </a>
                            </li>
                            <li class="list-inline-item">
                                <span class="badge rounded-pill badge-notification bg-danger" style="z-index: 100;" data-social-count="nbFb" hidden></span>
                                <a class="btn btn-primary btn-md btn-floating lift-landkit" data-social-share="fb" target="_blank" rel="noopener noreferrer"
                                    href="https://www.facebook.com/sharer/sharer.php?u=<?php echo rawurlencode($lessonShareUrl); ?>&amp;quote=<?php echo rawurlencode($lessonShareText); ?>" aria-label="مشاركة الدرس على فيسبوك" title="مشاركة الدرس على فيسبوك">
                                    <i class="fab fa-facebook fa-lg" aria-hidden="true"></i>
                                </a>
                            </li>
                            <li class="list-inline-item">
                                <span class="badge rounded-pill badge-notification bg-danger" style="z-index: 100;" data-social-count="nbTwitter" hidden></span>
                                <a class="btn btn-dark btn-md btn-floating lift-landkit" data-social-share="twitter" target="_blank" rel="noopener noreferrer"
                                    href="https://twitter.com/intent/tweet?url=<?php echo rawurlencode($lessonShareUrl); ?>&amp;text=<?php echo rawurlencode($lessonShareText); ?>" aria-label="مشاركة الدرس على إكس" title="مشاركة الدرس على إكس">
                                    <i class="fab fa-x-twitter fa-lg" aria-hidden="true"></i>
                                </a>
                            </li>
                            <li class="list-inline-item">
                                <a class="btn btn-info btn-md btn-floating lift-landkit" data-social-books href="https://madraset-elshamamsa.com/manhag/Books.php" aria-label="تحميل الكتب والمناهج" title="تحميل الكتب والمناهج">
                                    <i class="fas fa-download fa-lg" aria-hidden="true"></i>
                                </a>
                            </li>
                            <li class="list-inline-item">
                                <button class="btn btn-secondary btn-md btn-floating lift-landkit" type="button" data-social-copy aria-label="نسخ رابط الدرس" title="نسخ رابط الدرس" hidden>
                                    <i class="fas fa-link fa-lg" aria-hidden="true"></i>
                                </button>
                            </li>
                        </ul>
                    </div>
                    <p class="visually-hidden" data-social-status role="status" aria-live="polite"></p>
                    <a data-social-login class="btn btn-outline-secondary btn-lg mt-2" hidden
                        href="/login.php?redirect=<?php echo rawurlencode('/elearning/Lessons/reader.php?id=' . $lessonId); ?>">سجّل دخولك لحفظ الدرس</a>
                    <button data-social-retry class="btn btn-outline-secondary btn-lg mt-2" type="button" hidden>حاول تحميل الإعجابات تاني</button>
                    <noscript><p class="small mt-2">فعّل JavaScript للإعجاب بالدرس وحفظه. روابط المشاركة متاحة.</p></noscript>
                </section>
                <?php if ($hasCopticContent || in_array($lesson['school_url'] ?? '', ['coptic', 'al7an'], true)): ?>
                    <a class="btn btn-link btn-sm mt-2" href="/elearning/#home-settings">إعدادات الخط القبطي</a>
                <?php endif; ?>
                <div class="d-print-none mt-2" id="el-reader-feedback-control" hidden>
                    <div class="form-check form-switch d-inline-block">
                        <input class="form-check-input" type="checkbox" role="switch" id="el-reader-feedback-sound">
                        <label class="form-check-label" for="el-reader-feedback-sound">أصوات التمارين</label>
                    </div>
                </div>
            </header>

            <?php if ($crosswordPractice !== null && !$hasLessonQuizTab): ?>
                <div class="el-crossword-reading-frame">
                <nav class="d-flex flex-wrap gap-2 mb-4" aria-label="مراحل الدرس" data-crossword-nav hidden>
                    <a id="el-crossword-lesson-tab" class="btn btn-primary" href="#lesson" aria-current="page" aria-controls="lesson">أقرأ الدرس</a>
                    <a id="el-crossword-solve-tab" class="btn btn-outline-primary" href="#crossword" aria-controls="crossword">أجرب أحل</a>
                </nav>
                <div id="lesson" role="region" aria-labelledby="el-crossword-lesson-tab" tabindex="-1">
            <?php elseif ($hasLessonQuizTab): ?>
                <div<?php if (!$hasIconostasisQuizTab): ?> class="el-crossword-reading-frame"<?php endif; ?>>
                <nav class="d-flex flex-wrap gap-2 mb-4 d-print-none" aria-label="مراحل الدرس" data-crossword-quiz-nav hidden>
                    <a id="el-crossword-quiz-lesson-tab" class="btn btn-primary" href="#lesson" aria-current="page" aria-controls="lesson">أقرأ الدرس</a>
                    <?php if ($crosswordPractice !== null): ?>
                        <a id="el-crossword-solve-tab" class="btn btn-outline-primary" href="#crossword" aria-controls="crossword">أجرب أحل</a>
                    <?php endif; ?>
                    <a id="el-crossword-quiz-tab" hidden class="btn btn-outline-primary" href="#quiz" aria-controls="quiz"><?php echo $hasIconostasisQuizTab ? 'أمتحن' : 'اختبار الدرس'; ?></a>
                </nav>
                <div id="lesson" role="region" aria-labelledby="el-crossword-quiz-lesson-tab" tabindex="-1">
            <?php endif; ?>
            <?php if ($copticWritingActivity !== null): ?>
                <nav class="el-writing-nav d-flex flex-wrap gap-2 mb-4" aria-label="مراحل الدرس" data-writing-nav hidden>
                    <a id="el-writing-lesson-tab" class="btn btn-outline-primary" href="#el-writing-lesson-panel" data-writing-stage="lesson" aria-current="step" aria-controls="el-writing-lesson-panel">أقرأ الدرس</a>
                    <a id="el-writing-tab" class="btn btn-outline-primary" href="#writing" data-writing-stage="writing" aria-controls="el-writing-panel">أجرّب الكتابة</a>
                </nav>
                <div id="el-writing-lesson-panel" role="region" aria-labelledby="el-writing-lesson-tab" tabindex="-1">
            <?php endif; ?>
            <?php if ($hasPriesthoodIntro): ?>
                <?php require __DIR__ . '/intro-1098.php'; ?>
                <div id="priesthood-lesson-panel">
            <?php endif; ?>
            <?php if ($lessonImagePuzzle !== null): ?>
                <nav class="a14-nav el-lesson-content d-flex flex-wrap gap-2 mb-3 d-print-none<?= $hasLettersActivity ? ' a14-letters-frame' : '' ?>"
                     aria-label="مراحل الدرس" data-a14-nav>
                    <a id="a14-read-tab" href="#lesson" class="btn btn-primary"
                       aria-current="page" aria-controls="lesson">أقرأ الدرس</a>
                    <a id="a14-try-tab" href="#lesson-image-puzzle" class="btn btn-outline-primary"
                       aria-controls="lesson-image-puzzle">أجرّب</a>
                </nav>
                <div id="lesson" role="region" aria-labelledby="a14-read-tab" tabindex="-1" data-a14-reading>
            <?php endif; ?>
            <!-- Media (if any) -->
            <?php if ($lesson['media_url']): ?>
                <div class="ratio ratio-16x9 mb-4 rounded overflow-hidden">
                    <iframe src="<?php echo htmlspecialchars($lesson['media_url']); ?>" allowfullscreen loading="lazy"
                        title="<?php echo htmlspecialchars($lesson['name']); ?>"></iframe>
                </div>
            <?php endif; ?>

            <!-- Lesson Content -->
            <article class="el-lesson-content mb-5" id="el-lesson-content">
                <?php if ($hasCopticArticlesActivity): ?>
                    <p><a class="btn btn-outline-primary" href="#coptic-articles-practice">جرّب لاحظ الفرق، صلّح، وفسّر</a></p>
                <?php endif; ?>
                <?php if ($hasCompareRepairActivity): ?>
                    <p><a class="btn btn-outline-primary" href="#compare-repair-practice">جرّب المقارنة والتصحيح</a></p>
                <?php endif; ?>
                <!-- Outline -->
                <?php if (!empty($outline) && !$hasLettersActivity && !$hasConversationActivity && !$hasNumbersActivity && !$hasReadyForLiturgyActivity && !$hasServiceVestmentsActivity && !$hasIconostasisActivity && !$hasIncenseActivity && !$hasLiturgicalBooksActivity && !$hasMarriageActivity && !$hasPronounsActivity && !$hasCopticGreekActivity && !$hasHolyWeekActivity): ?>
                    <nav id="el-lesson-outline" class="el-lesson-outline" aria-label="محتويات الدرس">
                        <p class="el-lesson-outline__title">
                            <i class="fas fa-list mx-2" aria-hidden="true"></i>
                            محتويات الدرس
                        </p>
                        <ol class="el-lesson-outline__list">
                            <?php foreach ($outline as $item):
                                $outlineTitle = is_array($item) ? ($item['title'] ?? '') : (string) $item;
                                ?>
                                <li>
                                    <a href="#" data-outline-title="<?php echo htmlspecialchars($outlineTitle); ?>">
                                        <?php echo htmlspecialchars($outlineTitle); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </nav>
                <?php endif; ?>

                <?php if ($kidsLessonMaterialFile): ?>
                    <?php require __DIR__ . '/../kids-lessons/activity.php'; ?>
                    <details class="my-3"><summary>نص الدرس كاملًا</summary><?= $lessonContent ?></details>
                <?php elseif ($lessonContent): ?>
                    <?php echo $lessonContent; /* trusted CDN content */ ?>
                    <?php if ($hasCompareRepairActivity): ?>
                        <?php echo $compareRepairContent; /* fixed repository activity fragment */ ?>
                    <?php endif; ?>
                <?php elseif ($lesson['summary']): ?>
                    <p class="lead"><?php echo htmlspecialchars($lesson['summary']); ?></p>
                    <p class="text-muted fst-italic">المحتوى التفصيلي لهذا الدرس قيد الإعداد.</p>
                <?php else: ?>
                    <p class="text-muted fst-italic text-center py-5">
                        <i class="fas fa-hourglass-half fa-2x d-block mb-3"></i>
                        محتوى هذا الدرس قيد التحضير.
                    </p>
                <?php endif; ?>

                <?php if ($lessonImagePuzzle !== null): ?>
                    <div class="d-flex justify-content-end mt-4 d-print-none">
                        <a class="btn btn-primary py-2" href="#lesson-image-puzzle" aria-controls="lesson-image-puzzle">
                            التالي: أجرّب <span aria-hidden="true">←</span>
                        </a>
                    </div>
                <?php endif; ?>

                <!-- PDF Attachment -->
                <?php if ($lesson['pdf_path']): ?>
                    <div class="alert alert-light border mt-4">
                        <i class="fas fa-file-pdf text-danger mx-2"></i>
                        <a href="<?php echo htmlspecialchars($lesson['pdf_path']); ?>" target="_blank" rel="noopener">
                            تحميل ملف PDF للدرس
                        </a>
                    </div>
                <?php endif; ?>

                <!-- References -->
                <?php if (!empty($references)): ?>
                    <div class="mt-4">
                        <h2 class="h6 fw-bold mb-2"><i class="fas fa-book mx-2"></i> المصادر والمراجع</h2>
                        <ul class="list-unstyled mb-0">
                            <?php foreach ($references as $ref): ?>
                                <li class="mb-1">
                                    <?php if (!empty($ref['url'])): ?>
                                        <a href="<?php echo htmlspecialchars($ref['url']); ?>" target="_blank" rel="noopener">
                                            <?php echo htmlspecialchars($ref['title'] ?? $ref['url']); ?>
                                        </a>
                                    <?php else: ?>
                                        <?php echo htmlspecialchars($ref['title'] ?? $ref); ?>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </article>
            <?php if ($lessonImagePuzzle !== null): ?>
                </div>
                <?php elearning_render_lesson_image_puzzle($lessonId, $lessonImagePuzzle, $hasLettersActivity); ?>
            <?php endif; ?>
            <?php if ($hasPriesthoodIntro): ?>
                </div>
            <?php endif; ?>

            <?php if ($crosswordPractice !== null): ?>
                <div class="d-flex justify-content-end mb-4 d-print-none">
                    <a class="btn btn-primary" href="#crossword" data-crossword-lesson-cta>أجرب أحل <span aria-hidden="true">←</span></a>
                </div>
            <?php endif; ?>
            <?php if ($hasLessonQuizTab): ?>
                <div class="text-end mb-4 d-print-none" data-crossword-quiz-cta hidden>
                    <a class="btn btn-primary" href="#quiz"><?php echo $hasIconostasisQuizTab ? 'أمتحن' : 'اختبار الدرس'; ?> <span aria-hidden="true">←</span></a>
                </div>
            <?php endif; ?>
            <?php if ($copticWritingActivity !== null): ?>
                    <a class="btn btn-primary mb-4" href="#writing" data-writing-stage="writing" hidden>أجرّب الكتابة ←</a>
                </div>
                <?php elearning_render_coptic_writing($copticWritingActivity); ?>
            <?php endif; ?>
            <section id="el-reader-invitation" class="note note-info p-3 p-md-4 mb-4 d-print-none" hidden
                aria-label="تابع رحلتك في المنهج">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <p id="el-reader-invitation-copy" class="mb-0"></p>
                    <button id="el-reader-join" type="button" class="btn btn-primary" data-enrollment-action="join" hidden>انضم للمنهج</button>
                    <a id="el-login-prompt"
                        href="/login.php?redirect=<?php echo rawurlencode('/elearning/Lessons/reader.php?id=' . $lessonId); ?>"
                        class="btn btn-primary" hidden>
                        <span class="d-inline-flex align-items-center gap-2"><i class="fas fa-sign-in-alt" aria-hidden="true"></i><span>سجّل دخولك</span></span>
                    </a>
                </div>
                <p id="el-enrollment-status" class="small mb-0 mt-2" role="status" aria-live="polite"></p>
            </section>

            <?php if ($crosswordPractice !== null): ?>
                </div>
                <?php if (!$hasLessonQuizTab): ?></div><?php endif; ?>
                <section id="crossword"<?php if ($hasLessonQuizTab): ?> hidden<?php endif; ?> class="container-fluid mb-5" role="region" aria-labelledby="el-crossword-solve-tab" tabindex="-1">
                    <div class="card"><div class="card-body" id="el-crossword-practice"></div></div>
                    <script type="application/json" id="el-crossword-practice-data"><?php echo json_encode($crosswordPractice,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR); ?></script>
                </section>
            <?php endif; ?>
            <?php if ($hasLessonQuizTab): ?>
                <?php if ($crosswordPractice === null): ?></div><?php endif; ?>
                <section id="quiz" role="region" aria-labelledby="el-crossword-quiz-tab" tabindex="-1" hidden></section>
                </div>
            <?php endif; ?>
            <!-- Quiz Panel -->
            <section id="el-quiz-panel" class="<?php echo $hasLessonQuizTab ? 'el-lesson-content' : 'el-quiz-panel container-fluid'; ?> mb-5" style="display:none;">
                <div<?php if (!$hasLessonQuizTab): ?> class="card border-0 shadow-sm"<?php endif; ?>>
                    <div<?php if (!$hasLessonQuizTab): ?> class="card-body p-4"<?php endif; ?>>
                        <h2 class="h5 mb-2" id="el-quiz-heading"><i class="fas fa-question-circle mx-2 text-primary" aria-hidden="true"></i>اختبار الدرس
                        </h2>
                        <p class="small mb-3">جرّب اللي اتعلّمته على مهلك. الاختبار اختياري ومش بيكمّل الدرس بدل منك.</p>
                        <div id="el-quiz-content">
                            <!-- Hydrated by JS -->
                            <div class="text-center py-3" role="status" aria-label="بنحمّل الاختبار">
                                <div class="spinner-border text-primary" role="status"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CTA Footer -->
            <div class="el-reader-cta">
                <?php if ($prevLesson): ?>
                    <a href="/elearning/Lessons/reader.php?id=<?php echo (int) $prevLesson['id']; ?>"
                        class="btn btn-outline-secondary px-2 px-md-4" aria-label="الدرس السابق">
                        <i class="fas fa-arrow-right mx-1" aria-hidden="true"></i>
                        <span class="d-none d-md-inline">الدرس السابق</span>
                    </a>
                <?php endif; ?>

                <div class="flex-fill text-center">
                    <!-- Logged-in: Mark as complete button -->
                    <button id="el-mark-complete-btn" class="btn btn-success btn-lg px-2 px-md-4"
                        data-lesson-id="<?php echo $lessonId; ?>"
                        data-next-url="<?php echo $nextLesson ? '/elearning/Lessons/reader.php?id=' . (int) $nextLesson['id'] : ''; ?>"
                        style="display:none;">
                        <i class="fas fa-check-circle mx-2"></i>
                        كملت الدرس
                    </button>
                </div>

                <?php if ($nextLesson): ?>
                    <a href="/elearning/Lessons/reader.php?id=<?php echo (int) $nextLesson['id']; ?>"
                        class="btn btn-outline-primary px-2 px-md-4" aria-label="الدرس القادم">
                        <span class="d-none d-md-inline">الدرس القادم</span>
                        <i class="fas fa-arrow-left mx-1" aria-hidden="true"></i>
                    </a>
                <?php endif; ?>
            </div>

        </main>
        <!-- ===================== END MAIN CONTENT ===================== -->

        <!-- ===================== SIDEBAR ===================== -->
        <aside class="el-reader-sidebar" id="el-reader-sidebar" aria-label="قائمة دروس الكورس" aria-hidden="true" inert>

            <!-- Sidebar Header -->
            <div class="el-sidebar-header">
                <h2 class="h6 fw-bold"><?php echo htmlspecialchars($lesson['course_name']); ?></h2>
                <button type="button" class="el-sidebar-close-btn" id="el-sidebar-close" aria-label="إغلاق القائمة"
                    aria-controls="el-reader-sidebar">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <!-- Course progress bar: hydrated by JS -->
            <div class="el-sidebar-meta">
                <div class="el-progress-wrap" id="el-sidebar-progress-wrap">
                    <div class="el-skeleton__bar"></div>
                </div>
                <small class="el-sidebar-progress-text" id="el-sidebar-progress-text"></small>
            </div>

            <!-- Lesson List -->
            <nav>
                <?php
                $lastSection = null;
                foreach ($allLessons as $sib):
                    $sibSection = $sib['section_id'] ?: '';
                    if ($sibSection !== $lastSection && $sibSection !== ''):
                        $lastSection = $sibSection;
                        ?>
                        <div class="el-sidebar-section"><?php echo htmlspecialchars($sibSection); ?></div>
                    <?php endif; ?>
                    <a href="<?php echo htmlspecialchars(elearning_lesson_href($sib)); ?>"
                        class="el-sidebar-lesson<?php echo ((int) $sib['id'] === $lessonId ? ' active' : ''); ?>"
                        id="el-sidebar-item-<?php echo (int) $sib['id']; ?>"
                        data-lesson-id="<?php echo (int) $sib['id']; ?>">
                        <span class="el-sidebar-icon" id="el-sidebar-icon-<?php echo (int) $sib['id']; ?>">
                            <?php if ((int) $sib['id'] === $lessonId): ?>
                                <i class="fas fa-circle-dot text-primary"></i>
                            <?php else: ?>
                                <i class="fas fa-circle text-muted" style="font-size:.5rem;"></i>
                            <?php endif; ?>
                        </span>
                        <span class="flex-fill"><?php echo htmlspecialchars($sib['name']); ?></span>
                        <?php if ($sib['estimated_minutes']): ?>
                            <small class="text-muted"><?php echo (int) $sib['estimated_minutes']; ?>د</small>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <!-- Back to course link -->
            <div class="el-sidebar-footer">
                <a href="/elearning/Lessons/?course_id=<?php echo $courseId; ?>"
                    class="btn btn-outline-secondary btn-sm w-100">
                    <i class="fas fa-th-list mx-1"></i>
                    كل دروس الكورس
                </a>
            </div>

        </aside>
        <!-- ===================== END SIDEBAR ===================== -->

        <!-- Unified drawer toggle tab — always visible on the right edge -->
        <button type="button" class="el-sidebar-toggle-tab" id="el-sidebar-toggle"
            aria-label="إخفاء أو إظهار قائمة الدروس" aria-controls="el-reader-sidebar" aria-expanded="false">
            <i class="fas fa-chevron-left" id="el-sidebar-toggle-icon"></i>
        </button>

        <!-- Mobile overlay -->
        <div class="el-sidebar-overlay" id="el-sidebar-overlay" aria-hidden="true"></div>

    </div><!-- .el-reader-wrap -->

    <div id="el-achievement-toast" class="el-achievement-toast" role="status" aria-live="polite" hidden>
        <span class="el-achievement-toast__icon" aria-hidden="true">
            <i id="el-achievement-toast-icon" class="fas fa-award"></i>
        </span>
        <span>
            <strong>إنجاز جديد</strong>
            <span id="el-achievement-toast-name" class="d-block"></span>
        </span>
    </div>

    <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"; ?>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
    <script src="/elearning/js/elearning-api.js?v=2"></script>
    <script src="/elearning/js/elearning-enrollment.js?v=2"></script>
    <script>
        window.ElearningPage = <?php echo json_encode([
            'type' => 'reader',
            'lessonId' => $lessonId,
            'courseId' => $courseId,
            'nextUrl' => $nextLesson ? '/elearning/Lessons/reader.php?id=' . (int) $nextLesson['id'] : null,
            'loginUrl' => '/login.php?redirect=' . urlencode('/elearning/Lessons/reader.php?id=' . $lessonId)
        ], JSON_UNESCAPED_SLASHES); ?>;
    </script>
    <script src="/elearning/js/elearning-device-preferences.js?v=1"></script>
    <script src="/elearning/js/elearning-exercise-feedback.js?v=1"></script>
    <script src="/elearning/js/elearning-quiz-celebration.js?v=1"></script>
    <?php if ($hasCrosswordAssets): ?>
        <script src="/elearning/js/coptic-keyboard.js?v=2"></script>
        <script src="/elearning/js/elearning-lesson-crossword.js?v=10"></script>
    <?php endif; ?>
    <script src="/elearning/js/elearning-reader.js?v=25"></script>
    <?php if ($hasPriesthoodIntro): ?>
        <script type="module" src="/elearning/js/elearning-priesthood-intro.js?v=3"></script>
    <?php endif; ?>
    <?php if ($copticWritingActivity !== null): ?>
        <?php if (!$hasCrosswordAssets): ?><script src="/elearning/js/coptic-keyboard.js?v=2" defer></script><?php endif; ?>
        <script src="/elearning/js/elearning-coptic-writing.js?v=3" defer></script>
    <?php endif; ?>
    <script src="/elearning/js/elearning-social.js?v=4"></script>
    <?php if ($hasAlphaActivity): ?>
        <script src="/elearning/js/elearning-alpha.js?v=2" defer></script>
    <?php endif; ?>
    <?php if ($hasLettersActivity): ?>
        <script src="/elearning/js/elearning-letters.js?v=4" defer></script>
    <?php endif; ?>
    <?php if ($lessonImagePuzzle !== null): ?>
        <script src="/elearning/js/elearning-lesson-image-puzzle.js?v=3" defer></script>
    <?php endif; ?>
    <?php if ($hasNumbersActivity): ?>
        <script src="/elearning/js/elearning-numbers.js?v=4" defer></script>
    <?php endif; ?>
    <?php if ($hasConversationActivity): ?>
        <script src="/elearning/js/elearning-conversation.js?v=2" defer></script>
    <?php endif; ?>
    <?php if ($hasCompareRepairActivity): ?>
        <script src="/elearning/js/elearning-compare-repair.js?v=2" defer></script>
    <?php endif; ?>
    <?php if ($hasCopticArticlesActivity): ?>
        <script src="/elearning/js/elearning-coptic-articles.js?v=2" defer></script>
    <?php endif; ?>
    <?php if ($hasReadyForLiturgyActivity): ?>
        <script src="https://assets.madraset-elshamamsa.com/static-js-css/elearning/elearning-ready-for-liturgy.js?v=3" defer></script>
    <?php endif; ?>
    <?php if ($hasServiceVestmentsActivity): ?>
        <script src="https://assets.madraset-elshamamsa.com/static-js-css/elearning/elearning-service-vestments.js?v=2" defer></script>
    <?php endif; ?>
    <?php if ($hasIconostasisActivity): ?>
        <script src="https://assets.madraset-elshamamsa.com/static-js-css/elearning/elearning-iconostasis.js?v=8" defer></script>
    <?php endif; ?>
    <?php if ($hasLiturgicalBooksActivity): ?>
        <script src="https://assets.madraset-elshamamsa.com/static-js-css/elearning/elearning-liturgical-books.js?v=2" defer></script>
    <?php endif; ?>
    <?php if ($hasIncenseActivity): ?>
        <script src="https://assets.madraset-elshamamsa.com/static-js-css/elearning/elearning-incense.js?v=5" defer></script>
    <?php endif; ?>
    <?php if ($hasMarriageActivity): ?>
        <script src="https://assets.madraset-elshamamsa.com/static-js-css/elearning/elearning-marriage.js?v=4" defer></script>
    <?php endif; ?>
    <?php if ($hasPronounsActivity): ?>
        <script src="https://assets.madraset-elshamamsa.com/static-js-css/elearning/elearning-pronouns.js?v=2" defer></script>
    <?php endif; ?>
    <?php if ($hasCopticGreekActivity): ?>
        <script src="https://assets.madraset-elshamamsa.com/static-js-css/elearning/elearning-coptic-greek.js?v=2" defer></script>
    <?php endif; ?>
    <?php if ($hasSequenceActivity): ?>
        <script src="https://assets.madraset-elshamamsa.com/static-js-css/elearning/elearning-sequence.js?v=3" defer></script>
    <?php endif; ?>
    <?php if ($hasHolyWeekActivity): ?>
        <script src="https://assets.madraset-elshamamsa.com/static-js-css/elearning/elearning-holy-week.js?v=2" defer></script>
    <?php endif; ?>
</body>

</html>
