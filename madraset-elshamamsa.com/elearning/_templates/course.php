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
    'SELECT id, name, url, section_id, sort_order
     FROM el_lessons
     WHERE course_id = :cid
     ORDER BY sort_order ASC, id ASC'
);
$lessonsStmt->execute([':cid' => $courseId]);
$lessons = $lessonsStmt->fetchAll(PDO::FETCH_ASSOC);

// --- Parse sections for grouping ---
$sections = json_decode($courseData['sections'] ?? '[]', true) ?: [];
$levelLabels = [1 => 'مبتدئ', 2 => 'متوسط', 3 => 'متقدّم'];
$levelColors = [1 => 'success', 2 => 'warning', 3 => 'danger'];
$level = (int) ($courseData['level'] ?? 0);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Generic parts -->
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>

    <?php
    $pageTitle       = htmlspecialchars($courseData['name']) . ' | ' . htmlspecialchars($courseData['school_name'] ?? 'المدرسة الإلكترونية');
    $pageDescription = $courseData['description'] ?? 'دروس كورس ' . $courseData['name'];
    $libraryContainer = 'Elearning';
    $pageShortTitle  = htmlspecialchars($courseData['name']);
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title"       content="<?php echo $pageTitle; ?>" />
    <meta name="description"        content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta property="og:url"         content="https://madraset-elshamamsa.com/elearning/Lessons/?course_id=<?php echo $courseId; ?>" />
    <?php if ($courseData['image_url']): ?>
    <meta property="og:image"       content="<?php echo htmlspecialchars($courseData['image_url']); ?>" />
    <?php endif; ?>

    <link rel="stylesheet" href="https://madraset-elshamamsa.com/elearning/css/elearning.css?v=2" />
</head>

<body>

    <header>
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"; ?>
    </header>

    <main>
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"; ?>
        <?php include $_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"; ?>

        <!-- Course Hero Card -->
        <section class="container card mt-1 mb-4">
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
                        <i class="fas fa-arrow-right ms-1"></i>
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
        <section class="container py-3 mb-5">
            <?php if (empty($lessons)): ?>
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle ms-2"></i>
                مفيش دروس في الكورس ده حالياً
            </div>
            <?php else: ?>

            <?php
            // Group lessons by section if sections defined, else flat list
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
                // Remove empty section groups
                $grouped = array_filter($grouped, function($g) { return !empty($g); });
            } else {
                $grouped[''] = $lessons; // Single flat group
            }
            $lessonNumber = 0;
            ?>

            <div class="list-group el-lessons-list">
                <?php foreach ($grouped as $sectionName => $sectionLessons): ?>
                    <?php if ($sectionName !== ''): ?>
                    <div class="list-group-item list-group-item-secondary fw-bold py-2 px-3 el-lesson-section-header">
                        <i class="fas fa-layer-group ms-2"></i>
                        <?php echo htmlspecialchars($sectionName); ?>
                    </div>
                    <?php endif; ?>

                    <?php foreach ($sectionLessons as $lesson):
                        $lessonNumber++;
                        $lessonId = (int) $lesson['id'];
                    ?>
                    <a href="https://madraset-elshamamsa.com/elearning/Lessons/reader.php?id=<?php echo $lessonId; ?>"
                       class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 el-lesson-item"
                       id="el-lesson-item-<?php echo $lessonId; ?>"
                       data-lesson-id="<?php echo $lessonId; ?>">

                        <!-- Status Icon: skeleton shown, replaced by JS -->
                        <span class="el-lesson-status" id="el-lesson-status-<?php echo $lessonId; ?>">
                            <span class="badge rounded-circle bg-light text-secondary border" style="width:2rem;height:2rem;line-height:1.4rem;font-size:.85rem;">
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

        <?php
        $stringForContactUs = "إيه رأيك في كورس " . htmlspecialchars($courseData['name']) . "؟";
        require $_SERVER['DOCUMENT_ROOT'] . '/common/contact-us-form.php';
        ?>
    </main>

    <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"; ?>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        'use strict';

        const courseId = <?php echo $courseId; ?>;

        const hasCsrf = !!document.querySelector('meta[name="csrf-token"]');
        if (!hasCsrf) return; // Guest: leave default numbered circles as-is

        fetch('/api/index.php/elearning/progress?course_id=' + courseId, {
            method: 'GET',
            credentials: 'include'
        })
        .then(res => res.ok ? res.json() : Promise.reject(res.status))
        .then(data => {
            // Overall progress bar
            const pct = data.course_progress_percentage || 0;
            const completedCount = (data.completed_lessons || []).length;
            const totalCount = data.total_lessons || 0;

            const bar  = document.getElementById('el-course-progress-bar');
            const txt  = document.getElementById('el-course-progress-text');
            const wrap = document.getElementById('el-course-progress-wrap');
            if (bar) bar.style.width = pct + '%';
            if (txt) txt.textContent = 'أتممت ' + completedCount + ' من ' + totalCount + ' درس (' + pct + '%)';
            if (wrap) wrap.style.display = 'block';

            // Per-lesson status icons
            const completedSet = new Set(data.completed_lessons || []);
            const inProgressSet = new Set(data.in_progress_lessons || []);

            document.querySelectorAll('.el-lesson-item').forEach(function(item) {
                const lid = parseInt(item.dataset.lessonId, 10);
                const statusEl = document.getElementById('el-lesson-status-' + lid);
                if (!statusEl) return;

                if (completedSet.has(lid)) {
                    statusEl.innerHTML = '<span class="badge rounded-circle bg-success text-white" style="width:2rem;height:2rem;line-height:1.4rem;"><i class="fas fa-check"></i></span>';
                    item.classList.add('el-lesson--completed');
                } else if (inProgressSet.has(lid)) {
                    statusEl.innerHTML = '<span class="badge rounded-circle bg-warning text-dark" style="width:2rem;height:2rem;line-height:1.4rem;"><i class="fas fa-circle-half-stroke"></i></span>';
                }
                // else: keep the numbered circle (NOT_STARTED)
            });
        })
        .catch(function(err) {
            console.error('Lesson progress hydration failed:', err);
        });
    });
    </script>

</body>
</html>
