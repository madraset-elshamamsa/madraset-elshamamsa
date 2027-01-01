<?php
/**
 * elearning/_templates/course.php
 * TEMPLATE: Course page — lists all Lessons for a given Course (el_lessons WHERE course_id = X).
 *
 * Included by: elearning/Lessons/index.php which sets $_GET['course_id'].
 *
 * Hierarchy: /elearning/ → /elearning/Taqs/ → /elearning/Lessons/?course_id=X → /elearning/Lessons/reader.php?id=Y
 *
 * Shows:
 *  - Course name + description
 *  - Course progress (AJAX-hydrated per-lesson for logged-in users)
 *  - Ordered list of lessons with status indicators
 */
require __DIR__ . "/../elearning-start.php";

// --- Validate course ID ---
$courseId = isset($_GET['course_id']) ? (int) $_GET['course_id'] : 0;
if ($courseId <= 0) {
    header('Location: /elearning/');
    exit;
}

// --- Fetch course data (with its parent school for breadcrumb) ---
$db_pdo = connect();
$courseStmt = $db_pdo->prepare(
    'SELECT c.id, c.name, c.description, c.url, c.image_url, c.level, c.sections,
            s.id AS school_id, s.name AS school_name, s.url AS school_url
     FROM el_courses c
     LEFT JOIN el_schools s ON s.id = c.school_id
     WHERE c.id = :id LIMIT 1'
);
$courseStmt->execute([':id' => $courseId]);
$courseData = $courseStmt->fetch(PDO::FETCH_ASSOC);

if (!$courseData) {
    header('Location: /elearning/');
    exit;
}

// --- Fetch all lessons for this course (ordered) ---
$lessonsStmt = $db_pdo->prepare(
    'SELECT id, name, url, image_url, summary, section_id, sort_order, content_path, media_url, estimated_minutes
     FROM el_lessons
     WHERE course_id = :cid AND to_publish = 1
     ORDER BY sort_order ASC, id ASC'
);
$lessonsStmt->execute([':cid' => $courseId]);
$lessons = $lessonsStmt->fetchAll(PDO::FETCH_ASSOC);
require_once __DIR__ . '/../lesson-routing.php';
require_once __DIR__ . '/../journeys/course-journeys.php';

$journeyConfig = elearning_course_journey((string) $courseData['url']);

// --- Parse sections for grouping ---
$sections = json_decode($courseData['sections'] ?? '[]', true) ?: [];
$levelLabels = [1 => 'مبتدئ', 2 => 'متوسط', 3 => 'متقدّم'];
$levelColors = [1 => 'success', 2 => 'warning', 3 => 'danger'];
$level = (int) ($courseData['level'] ?? 0);

// Group lessons once so the enhanced and standard views share the same order.
$grouped = [];
if (!empty($sections)) {
    foreach ($sections as $sec) {
        $grouped[$sec] = [];
    }
    $grouped['أخرى'] = [];
    foreach ($lessons as $lesson) {
        $sec = $lesson['section_id'] ?: 'أخرى';
        $grouped[$sec][] = $lesson;
    }
    $grouped = array_filter($grouped, static function ($group) {
        return !empty($group);
    });
} else {
    $grouped[''] = $lessons;
}

$journeyLessons = [];
if ($journeyConfig) {
    $route = array_column($journeyConfig['curriculum'], 'point');
    $fallback = $journeyConfig['fallback'];
    $usedPoints = [];
    foreach ($lessons as $index => $lesson) {
        $unit = elearning_journey_match_unit($journeyConfig, $lesson);
        $presentation = $unit ?? $fallback;
        $point = $unit['point'] ?? null;
        $pointKey = $point ? $point['x'] . ':' . $point['y'] : '';
        if (!$point || isset($usedPoints[$pointKey])) {
            foreach ($route as $candidate) {
                $candidateKey = $candidate['x'] . ':' . $candidate['y'];
                if (!isset($usedPoints[$candidateKey])) {
                    $point = $candidate;
                    $pointKey = $candidateKey;
                    break;
                }
            }
        }
        $point ??= ['x' => 50, 'y' => 50];
        $usedPoints[$pointKey] = true;
        $journeyLessons[] = [
            'id' => (int) $lesson['id'],
            'slug' => (string) $lesson['url'],
            'name' => (string) $lesson['name'],
            'summary' => (string) ($lesson['summary'] ?? ''),
            'section' => (string) ($lesson['section_id'] ?? ''),
            'minutes' => (int) ($lesson['estimated_minutes'] ?? 0),
            'href' => elearning_lesson_href($lesson),
            'landmark' => (string) $presentation['landmark'],
            'shortLabel' => (string) ($presentation['shortLabel'] ?? $lesson['name']),
            'x' => max(0, min(100, (float) $point['x'])),
            'y' => max(0, min(100, (float) $point['y'])),
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Generic parts -->
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>

    <?php
    $pageTitle = htmlspecialchars($courseData['name']) . ' | ' . htmlspecialchars($courseData['school_name'] ?? 'المدرسة الإلكترونية');
    $pageDescription = $courseData['description'] ?? 'دروس كورس ' . $courseData['name'];
    $libraryContainer = 'Elearning';
    $pageShortTitle = htmlspecialchars($courseData['name']);
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta property="og:url"
        content="https://madraset-elshamamsa.com/elearning/Lessons/?course_id=<?php echo $courseId; ?>" />
    <?php if ($courseData['image_url']): ?>
        <meta property="og:image" content="<?php echo htmlspecialchars($courseData['image_url']); ?>" />
    <?php endif; ?>

    <link rel="stylesheet" href="https://madraset-elshamamsa.com/elearning/css/elearning.css?v=5" />
    <?php if ($journeyConfig): ?>
        <link rel="stylesheet" href="/elearning/css/elearning-journey.css?v=4" />
    <?php endif; ?>
</head>

<body<?php echo $journeyConfig ? ' class="el-journey-page"' : ''; ?>>

    <?php if ($journeyConfig): ?>
        <?php
        $worldDay = htmlspecialchars($journeyConfig['worlds']['day'], ENT_QUOTES, 'UTF-8');
        $worldNight = htmlspecialchars($journeyConfig['worlds']['night'], ENT_QUOTES, 'UTF-8');
        $palette = $journeyConfig['palette'];
        ?>
        <main id="el-journey" class="el-journey<?php echo count($journeyLessons) > count($journeyConfig['curriculum']) ? ' is-long' : ''; ?>" style="--el-journey-world-day:url(<?php echo $worldDay; ?>);--el-journey-world-night:url(<?php echo $worldNight; ?>);--el-journey-coptic:<?php echo htmlspecialchars($palette['coptic'], ENT_QUOTES, 'UTF-8'); ?>;--el-journey-school:<?php echo htmlspecialchars($palette['school'], ENT_QUOTES, 'UTF-8'); ?>;--el-journey-gold:<?php echo htmlspecialchars($palette['gold'], ENT_QUOTES, 'UTF-8'); ?>;--el-journey-leaf:<?php echo htmlspecialchars($palette['leaf'], ENT_QUOTES, 'UTF-8'); ?>;">
            <header class="el-journey__bar">
                <a class="el-journey__back" href="/elearning/<?php echo htmlspecialchars((string) ($courseData['school_url'] ?? '')); ?>/">
                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    <span class="el-journey__back-label">الرجوع إلى <?php echo htmlspecialchars((string) ($courseData['school_name'] ?? 'المدرسة الإلكترونية')); ?></span>
                </a>
                <div class="el-journey__identity">
                    <p class="el-journey__eyebrow">مدرسة الشمامسة</p>
                    <h1 class="el-journey__title"><?php echo htmlspecialchars($courseData['name']); ?></h1>
                </div>
                <div class="el-journey__tools" aria-label="أدوات الرحلة">
                    <button id="el-journey-list-toggle" class="el-journey__tool" type="button" aria-controls="el-journey-list" aria-expanded="false" aria-pressed="false">
                        <i class="fas fa-list" aria-hidden="true"></i>
                        <span class="el-journey__tool-label">قائمة الدروس</span>
                    </button>
                    <button id="el-journey-sound" class="el-journey__tool" type="button" aria-controls="el-journey-sound-panel" aria-expanded="false" aria-pressed="false" aria-label="تشغيل صوت الرحلة">
                        <i class="fas fa-volume-mute" aria-hidden="true"></i>
                    </button>
                </div>
            </header>

            <div id="el-journey-sound-panel" class="el-journey__sound-panel" hidden>
                <label for="el-journey-volume">مستوى الصوت</label>
                <input id="el-journey-volume" class="el-journey__volume" type="range" min="0" max="1" step="0.05" value="<?php echo htmlspecialchars((string) $journeyConfig['soundscape']['defaultVolume']); ?>">
            </div>

            <div class="el-journey__progress">
                <span id="el-journey-progress-text">ابدأ أول محطة</span>
                <div class="el-journey__progress-track" role="progressbar" aria-label="تقدم الكورس" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                    <div id="el-journey-progress-bar" class="el-journey__progress-bar"></div>
                </div>
            </div>

            <?php if (empty($journeyLessons)): ?>
                <section class="el-journey__list-panel" aria-live="polite">
                    <p class="mb-0 text-center">مفيش دروس في الكورس ده حالياً</p>
                </section>
            <?php else: ?>
                <section id="el-journey-map" class="el-journey__map" aria-label="خريطة رحلة الدروس">
                    <svg class="el-journey__route" aria-hidden="true" preserveAspectRatio="none">
                        <path id="el-journey-route-path"></path>
                    </svg>
                    <?php foreach ($journeyLessons as $index => $journeyLesson): ?>
                        <a class="el-journey-stop" href="<?php echo htmlspecialchars($journeyLesson['href']); ?>"
                            data-lesson-id="<?php echo $journeyLesson['id']; ?>"
                            data-journey-label="المحطة <?php echo $index + 1; ?>: <?php echo htmlspecialchars($journeyLesson['name']); ?>"
                            style="--journey-x:<?php echo $journeyLesson['x']; ?>;--journey-y:<?php echo $journeyLesson['y']; ?>;--journey-index:<?php echo $index; ?>;"
                            aria-label="المحطة <?php echo $index + 1; ?>: <?php echo htmlspecialchars($journeyLesson['name']); ?>">
                            <img class="el-journey-stop__art" src="<?php echo htmlspecialchars($journeyLesson['landmark']); ?>" alt="" width="256" height="256"<?php echo $index > 1 ? ' loading="lazy"' : ''; ?>>
                            <span class="el-journey-stop__copy">
                                <span class="el-journey-stop__number"><?php echo $index + 1; ?></span>
                                <span class="el-journey-stop__title"><?php echo htmlspecialchars($journeyLesson['name']); ?></span>
                                <?php if ($journeyLesson['minutes'] > 0): ?>
                                    <span class="el-journey-stop__meta"><?php echo $journeyLesson['minutes']; ?> دقائق</span>
                                <?php endif; ?>
                                <span class="el-journey-stop__status" data-journey-status>متاح</span>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </section>
            <?php endif; ?>

            <section id="el-journey-list" class="el-journey__list-panel" aria-label="قائمة الدروس">
                <h2 class="h5 mb-3">كل محطات الرحلة</h2>
                <div class="list-group el-lessons-list">
                    <?php foreach ($journeyLessons as $index => $journeyLesson): ?>
                        <a href="<?php echo htmlspecialchars($journeyLesson['href']); ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 el-lesson-item" id="el-lesson-item-<?php echo $journeyLesson['id']; ?>" data-lesson-id="<?php echo $journeyLesson['id']; ?>">
                            <span class="el-lesson-status" id="el-lesson-status-<?php echo $journeyLesson['id']; ?>">
                                <span class="badge rounded-circle bg-light text-secondary border"><?php echo $index + 1; ?></span>
                            </span>
                            <span class="flex-fill fw-medium"><?php echo htmlspecialchars($journeyLesson['name']); ?></span>
                            <i class="fas fa-chevron-left text-muted" aria-hidden="true"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>

            <section id="el-journey-start" class="el-journey__start" hidden aria-labelledby="el-journey-start-title">
                <div class="el-journey__start-card">
                    <h2 id="el-journey-start-title">جاهز نبدأ؟</h2>
                    <p>امشِ بين محطات القبطي واسمع أصوات الحديقة الهادية.</p>
                    <button id="el-journey-start-button" class="el-journey__start-button" type="button">
                        <i class="fas fa-play" aria-hidden="true"></i>
                        ابدأ الرحلة
                    </button>
                </div>
            </section>
            <p id="el-journey-live" class="el-journey__live" aria-live="polite"></p>
        </main>

    <?php else: ?>

    <header>
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"; ?>
    </header>

    <main>
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"; ?>
        <?php include $_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"; ?>

        <div class="container el-main-surface mt-1 mb-5">

            <!-- Course Hero Card -->
            <section class="el-page-band mb-4">
                <div class="divider-new">
                    <h1 class="text-center mx-3 fw-light">
                        <?php echo htmlspecialchars($courseData['name']); ?>
                        <?php if ($level && isset($levelLabels[$level])): ?>
                            <span class="badge bg-<?php echo $levelColors[$level]; ?> fs-6 ms-2 align-middle">
                                <?php echo $levelLabels[$level]; ?>
                            </span>
                        <?php endif; ?>
                    </h1>
                </div>

                <div class="row">
                    <div class="col-12 col-lg-8 offset-lg-2 text-center">
                        <?php if ($courseData['description']): ?>
                            <p class="lead fw-normal"><?php echo htmlspecialchars($courseData['description']); ?></p>
                        <?php endif; ?>

                        <!-- Back to school link -->
                        <?php if ($courseData['school_url']): ?>
                            <a href="https://madraset-elshamamsa.com/elearning/<?php echo htmlspecialchars($courseData['school_url']); ?>/"
                                class="btn btn-outline-secondary btn-sm mb-3">
                                <i class="fas fa-arrow-right mx-1"></i>
                                عودة لـ <?php echo htmlspecialchars($courseData['school_name']); ?>
                            </a>
                        <?php endif; ?>

                        <!-- Overall course progress (logged-in only, AJAX-hydrated) -->
                        <div id="el-course-progress-wrap" class="mb-3" style="display:none;">
                            <p id="el-course-progress-text" class="mb-1 text-muted small"></p>
                            <div class="el-progress-wrap mx-auto" style="max-width:400px;">
                                <div id="el-course-progress-bar" class="el-progress__bar" style="width:0%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Lessons List -->
            <section class="py-3">
                <?php if (empty($lessons)): ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle mx-2"></i>
                        مفيش دروس في الكورس ده حالياً
                    </div>
                <?php else: ?>

                    <?php $lessonNumber = 0; ?>

                    <div class="list-group el-lessons-list">
                        <?php foreach ($grouped as $sectionName => $sectionLessons): ?>
                            <?php if ($sectionName !== ''): ?>
                                <div class="list-group-item list-group-item-secondary fw-bold py-2 px-3 el-lesson-section-header">
                                    <i class="fas fa-layer-group mx-2"></i>
                                    <?php echo htmlspecialchars($sectionName); ?>
                                </div>
                            <?php endif; ?>

                            <?php foreach ($sectionLessons as $lesson):
                                $lessonNumber++;
                                $lessonId = (int) $lesson['id'];
                                ?>
                                <a href="<?php echo htmlspecialchars(elearning_lesson_href($lesson)); ?>"
                                    class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 el-lesson-item"
                                    id="el-lesson-item-<?php echo $lessonId; ?>" data-lesson-id="<?php echo $lessonId; ?>">

                                    <!-- Status Icon: skeleton shown, replaced by JS -->
                                    <span class="el-lesson-status" id="el-lesson-status-<?php echo $lessonId; ?>">
                                        <span class="badge rounded-circle bg-light text-secondary border"
                                            style="width:2rem;height:2rem;line-height:1.4rem;font-size:.85rem;">
                                            <?php echo $lessonNumber; ?>
                                        </span>
                                    </span>

                                    <span class="flex-fill">
                                        <span class="fw-medium"><?php echo htmlspecialchars($lesson['name']); ?></span>
                                    </span>
                                    <?php if ($lesson['media_url']): ?>
                                        <span class="badge bg-secondary me-1" title="يحتوي على وسائط">
                                            <i class="fas fa-play"></i>
                                        </span>
                                    <?php endif; ?>

                                    <i class="fas fa-chevron-left text-muted"></i>
                                </a>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

        </div>

        <?php
        $stringForContactUs = "إيه رأيك في كورس " . htmlspecialchars($courseData['name']) . "؟";
        require $_SERVER['DOCUMENT_ROOT'] . '/common/contact-us-form.php';
        ?>
    </main>

    <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"; ?>
    <?php endif; ?>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
    <script src="/elearning/js/elearning-api.js?v=1"></script>

    <?php if ($journeyConfig): ?>
        <script>
            window.ElearningJourney = <?php echo json_encode([
                'courseId' => $courseId,
                'courseSlug' => $courseData['url'],
                'worldGeometry' => $journeyConfig['worldGeometry'],
                'soundscape' => $journeyConfig['soundscape'],
                'lessons' => $journeyLessons,
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        </script>
        <?php // This view has no top navbar, which loads the reading history on the other pages. ?>
        <script src="/js/recent-history.js?v=<?= hash_file('sha256', $_SERVER['DOCUMENT_ROOT'] . '/js/recent-history.js') ?>"></script>
        <script src="/elearning/js/elearning-journey.js?v=5"></script>
    <?php else: ?>
        <script>
            window.ElearningPage = <?php echo json_encode(['type' => 'course', 'courseId' => $courseId], JSON_UNESCAPED_SLASHES); ?>;
        </script>
        <script src="/elearning/js/elearning-course.js?v=1"></script>
    <?php endif; ?>

</body>

</html>
