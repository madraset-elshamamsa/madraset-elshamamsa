<?php
/**
 * elearning/_templates/school.php
 * TEMPLATE: School page — lists all Courses for a given School (el_courses WHERE school_id = X).
 *
 * Included by school SEO entry points (Taqs/index.php, Al7an/index.php, etc.)
 * which set $schoolSlug before requiring this file.
 *
 * Hierarchy: /elearning/ → /elearning/Taqs/ → /elearning/Lessons/?course_id=X
 */
require __DIR__ . "/../elearning-start.php";

// --- Lookup school by slug ---
if (empty($schoolSlug)) {
    header('Location: /elearning/');
    exit;
}

$db_pdo = connect();
$schoolStmt = $db_pdo->prepare(
    'SELECT id, name, description, url, image_url, library_url
     FROM el_schools WHERE url = :slug LIMIT 1'
);
$schoolStmt->execute([':slug' => $schoolSlug]);
$schoolData = $schoolStmt->fetch(PDO::FETCH_ASSOC);

if (!$schoolData) {
    header('Location: /elearning/');
    exit;
}

$schoolId = (int) $schoolData['id'];

// --- Fetch courses for this school ---
$coursesStmt = $db_pdo->prepare(
    'SELECT id, name, description, url, image_url, level
     FROM el_courses
     WHERE school_id = :sid
     ORDER BY sort_order ASC, id ASC'
);
$coursesStmt->execute([':sid' => $schoolId]);
$courses = $coursesStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>

    <?php
    $pageTitle       = htmlspecialchars($schoolData['name']) . ' | المدرسة الإلكترونية | مدرسة الشمامسة';
    $pageDescription = $schoolData['description'] ?? 'كورسات ' . $schoolData['name'] . ' في المدرسة الإلكترونية';
    $libraryContainer = 'Elearning';
    $pageShortTitle  = htmlspecialchars($schoolData['name']);
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title"       content="<?php echo $pageTitle; ?>" />
    <meta name="description"        content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta property="og:url"         content="https://madraset-elshamamsa.com/elearning/<?php echo htmlspecialchars($schoolSlug); ?>/" />
    <?php if ($schoolData['image_url']): ?>
    <meta property="og:image"       content="<?php echo htmlspecialchars($schoolData['image_url']); ?>" />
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

        <!-- School Hero -->
        <section class="container card mt-1 mb-4">
            <div class="divider-new">
                <h1 class="text-center mx-3 fw-light"><?php echo htmlspecialchars($schoolData['name']); ?></h1>
            </div>
            <div class="row">
                <div class="col-12 col-lg-10 offset-lg-1 text-center">
                    <?php if ($schoolData['description']): ?>
                    <p class="lead fw-normal"><?php echo htmlspecialchars($schoolData['description']); ?></p>
                    <?php endif; ?>

                    <!-- Overall school progress (logged-in only, AJAX-hydrated) -->
                    <div id="el-school-progress-wrap" class="mb-3" style="display:none;">
                        <p id="el-school-progress-text" class="mb-1 text-muted small"></p>
                        <div class="el-progress-wrap mx-auto" style="max-width:400px;">
                            <div id="el-school-progress-bar" class="el-progress__bar" style="width:0%"></div>
                        </div>
                    </div>

                    <?php if ($schoolData['library_url']): ?>
                    <a href="<?php echo htmlspecialchars($schoolData['library_url']); ?>"
                       class="btn btn-outline-secondary btn-sm"
                       target="_blank" rel="noopener">
                        <i class="fas fa-book-open ms-1"></i>
                        المكتبة ذات الصلة
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Courses Grid -->
        <section class="container py-3 mb-5">
            <?php if (empty($courses)): ?>
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle ms-2"></i>
                مفيش كورسات في المدرسة دي حالياً
            </div>
            <?php else: ?>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <?php foreach ($courses as $course): ?>
                <div class="col">
                    <?php require __DIR__ . "/../Dashboard/course-card.php"; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </section>

        <?php
        $stringForContactUs = "إيه رأيك في دورات " . htmlspecialchars($schoolData['name']) . "؟";
        require $_SERVER['DOCUMENT_ROOT'] . '/common/contact-us-form.php';
        ?>
    </main>

    <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"; ?>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        'use strict';

        const schoolId = <?php echo $schoolId; ?>;

        function clearSkeletons() {
            document.querySelectorAll('.el-progress-wrap').forEach(function(wrap) {
                if (wrap.querySelector('.el-skeleton__bar')) wrap.innerHTML = '';
            });
        }

        const hasCsrf = !!document.querySelector('meta[name="csrf-token"]');
        if (!hasCsrf) { clearSkeletons(); return; }

        fetch('/api/index.php/elearning/progress?school_id=' + schoolId, {
            method: 'GET',
            credentials: 'include'
        })
        .then(res => res.ok ? res.json() : Promise.reject(res.status))
        .then(data => {
            clearSkeletons();

            const pct = data.course_progress_percentage || 0;
            const completedCount = (data.completed_lessons || []).length;
            const totalCount = data.total_lessons || 0;

            const bar  = document.getElementById('el-school-progress-bar');
            const txt  = document.getElementById('el-school-progress-text');
            const wrap = document.getElementById('el-school-progress-wrap');
            if (bar) bar.style.width = pct + '%';
            if (txt) txt.textContent = 'أتممت ' + completedCount + ' من ' + totalCount + ' درس (' + pct + '%)';
            if (wrap) wrap.style.display = 'block';

            // Per-course progress bars
            const courseProgress = (data.progress || {}).courses || {};
            Object.entries(courseProgress).forEach(([cid, cpct]) => {
                const courseWrap = document.getElementById('el-course-progress-' + cid);
                if (courseWrap) courseWrap.innerHTML = '<div class="el-progress__bar" style="width:' + cpct + '%"></div>';
                const label = document.getElementById('el-course-progress-label-' + cid);
                if (label) label.textContent = cpct + '% مكتمل';
            });
        })
        .catch(function(err) {
            console.error('School progress hydration failed:', err);
            clearSkeletons();
        });
    });
    </script>

</body>
</html>
