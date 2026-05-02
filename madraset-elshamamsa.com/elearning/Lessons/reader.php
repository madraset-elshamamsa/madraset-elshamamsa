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

// --- Validate lesson ID ---
$lessonId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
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

$courseId = (int) $lesson['course_id'];

// --- Fetch ALL lessons in this course (for sidebar) ---
$siblingsStmt = $db_pdo->prepare(
    'SELECT id, name, url, section_id, sort_order, estimated_minutes
     FROM el_lessons
     WHERE course_id = :cid AND to_publish = 1
     ORDER BY sort_order ASC, id ASC'
);
$siblingsStmt->execute([':cid' => $courseId]);
$allLessons = $siblingsStmt->fetchAll(PDO::FETCH_ASSOC);

// Build prev/next lesson navigation
$currentIndex = null;
foreach ($allLessons as $i => $l) {
    if ((int)$l['id'] === $lessonId) { $currentIndex = $i; break; }
}
$prevLesson = ($currentIndex > 0) ? $allLessons[$currentIndex - 1] : null;
$nextLesson = ($currentIndex !== null && $currentIndex < count($allLessons) - 1) ? $allLessons[$currentIndex + 1] : null;

// Section labels for sidebar grouping
$courseSections = json_decode($lesson['course_sections'] ?? '[]', true) ?: [];
$outline        = json_decode($lesson['outline'] ?? '[]', true) ?: [];
$references     = json_decode($lesson['references'] ?? '[]', true) ?: [];

// Compute lesson content (from CDN/filesystem path or placeholder)
$lessonContent = '';
if ($lesson['content_path']) {
    $localPath = $_SERVER['DOCUMENT_ROOT'] . '/../cdn/content/' . ltrim($lesson['content_path'], '/');
    if (file_exists($localPath)) {
        $lessonContent = file_get_contents($localPath);
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>

    <?php
    $pageTitle       = htmlspecialchars($lesson['name']) . ' | ' . htmlspecialchars($lesson['course_name']);
    $pageDescription = $lesson['summary'] ?? $lesson['name'];
    $libraryContainer = 'Elearning';
    $pageShortTitle  = htmlspecialchars($lesson['name']);
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title"       content="<?php echo $pageTitle; ?>" />
    <meta name="description"        content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta property="og:url"         content="https://madraset-elshamamsa.com/elearning/Lessons/reader.php?id=<?php echo $lessonId; ?>" />

    <link rel="stylesheet" href="https://madraset-elshamamsa.com/elearning/css/elearning.css?v=2" />
    <style>
        /* ── Reader Layout ───────────────────────────────────────────── */
        .el-reader-wrap {
            display: grid;
            /* Force LTR grid to guarantee physical column positioning regardless of browser RTL bugs */
            direction: ltr;
            /* Left column: 1fr (content), Right column: 300px (sidebar) */
            grid-template-columns: 1fr 300px;
            grid-template-areas: "content sidebar";
            gap: 0;
            min-height: calc(100vh - 120px);
            align-items: start;
        }
        .el-reader-wrap.sidebar-hidden {
            grid-template-columns: 1fr 0;
        }

        /* ── Main Content Area ──────────────────────────────────────── */
        .el-reader-main {
            grid-area: content;
            direction: rtl; /* restore text direction */
            padding: 2rem 2.5rem 0;
            min-width: 0; /* prevent grid blowout */
        }

        /* ── Lesson Header ───────────────────────────────────────────── */
        .el-reader-main > header h1 {
            color: var(--madrasa-dark, #243a51);
            font-weight: 300;
        }

        /* ── Lesson Content Typography ──────────────────────────────── */
        .el-lesson-content {
            font-size: 1.1rem;
            line-height: 1.95;
            color: #2d3748;
        }
        .el-lesson-content h2 {
            font-size: 1.35rem;
            margin-top: 2rem;
            color: var(--madrasa-dark, #243a51);
            border-bottom: 2px solid var(--el-accent, #f7b801);
            padding-bottom: .35rem;
        }
        .el-lesson-content h3 {
            font-size: 1.15rem;
            margin-top: 1.5rem;
            color: var(--madrasa-light, #4673a2);
        }
        .el-lesson-content p { margin-bottom: 1.25rem; }

        /* RTL blockquote: accent bar on the RIGHT */
        .el-lesson-content blockquote {
            border-right: 4px solid var(--el-secondary, #7678ed);
            border-left: none;
            padding: .75rem 1.25rem .75rem 1rem;
            background: #f0f0ff;
            border-radius: 0 6px 6px 0;
            color: var(--madrasa-dark, #243a51);
        }

        /* ── Sidebar ─────────────────────────────────────────────────── */
        .el-reader-sidebar {
            grid-area: sidebar;
            direction: rtl; /* restore text direction */
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            /* Sidebar is on the right; border faces the content on its left */
            background: #f4f6f9;
            border-left: 1px solid #d8dde6;
            border-right: none;
            transition: width .3s ease, opacity .3s ease;
        }
        .el-reader-wrap.sidebar-hidden .el-reader-sidebar {
            width: 0;
            opacity: 0;
            pointer-events: none;
        }
        .el-reader-sidebar .p-3.border-bottom {
            background: var(--madrasa-dark, #243a51);
            color: white;
            border-bottom: 1px solid rgba(255,255,255,.12) !important;
        }
        .el-reader-sidebar .p-3.border-bottom h2 {
            color: white !important;
            font-size: .95rem;
        }
        .el-reader-sidebar .p-3.border-bottom .text-muted {
            color: rgba(255,255,255,.7) !important;
        }
        /* Progress bar inside dark sidebar header */
        .el-reader-sidebar .el-progress-wrap {
            background: rgba(255,255,255,.2);
        }
        .el-reader-sidebar .el-progress__bar {
            background: var(--el-accent, #f7b801);
        }

        /* ── Sidebar Lesson List ────────────────────────────────────── */
        .el-sidebar-lesson {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .6rem 1rem;
            text-decoration: none;
            color: #3d4a5c;
            border-bottom: 1px solid #e4e8ef;
            font-size: .875rem;
            transition: background .15s, color .15s;
        }
        .el-sidebar-lesson:hover {
            background: #eaeff7;
            color: var(--madrasa-dark, #243a51);
        }
        .el-sidebar-lesson.active {
            background: linear-gradient(90deg, #e8edf8 0%, #f0f4fc 100%);
            color: var(--madrasa-dark, #243a51);
            font-weight: 600;
            border-right: 3px solid var(--el-primary, #3d348b);
        }
        .el-sidebar-lesson.completed { color: #1a7a4a; }

        .el-sidebar-section {
            padding: .4rem 1rem;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--madrasa-light, #4673a2);
            background: #e8edf7;
            border-bottom: 1px solid #d8dde6;
            border-top: 1px solid #d8dde6;
        }

        /* Back-to-course link at sidebar bottom */
        .el-reader-sidebar .p-3.border-top {
            background: #f4f6f9;
        }

        /* ── Desktop Sidebar Toggle Button ─────────────────────────── */
        /*
         * Sidebar is on the RIGHT. Toggle tab hangs off its LEFT edge.
         * right: 300px = 300px from the viewport's right edge = sidebar's left edge.
         * A pill rounded on its left side (50% 0 0 50%) extending leftward.
         */
        .el-sidebar-toggle {
            position: fixed;
            top: 50%;
            right: 300px;
            transform: translateY(-50%);
            z-index: 200;
            background: var(--madrasa-dark, #243a51);
            color: white;
            border: none;
            border-radius: 50% 0 0 50%; /* rounds the left (exposed) side */
            width: 1.75rem;
            height: 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: -3px 0 8px rgba(0,0,0,.2);
            transition: right .3s ease, background .2s;
        }
        .el-sidebar-toggle:hover { background: var(--madrasa-light, #4673a2); }
        /* When hidden, sidebar width = 0, toggle moves to far right edge */
        .el-reader-wrap.sidebar-hidden .el-sidebar-toggle { right: 0; }

        /* ── Footer CTA Bar ─────────────────────────────────────────── */
        .el-reader-cta {
            position: sticky;
            bottom: 0;
            background: white;
            border-top: 3px solid var(--el-primary, #3d348b);
            padding: .85rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            z-index: 100;
            box-shadow: 0 -4px 16px rgba(61, 52, 139, .1);
        }

        /* ── Status badge ────────────────────────────────────────────── */
        #el-reader-status-label { font-size: .8rem; }

        /* ── Mobile: sidebar as right-side drawer ───────────────────── */
        @media (max-width: 768px) {
            .el-reader-wrap {
                grid-template-columns: 1fr;
                grid-template-areas: "content";
            }
            .el-reader-main { padding: 1.25rem 1rem 0; }
            .el-reader-sidebar {
                position: fixed;
                top: 0;
                right: -100%;  /* off-screen to the right; slides in from right */
                left: auto;
                width: 82vw;
                max-width: 320px;
                height: 100vh;
                z-index: 1050;
                transition: right .3s ease;
                border-left: none;
                box-shadow: -4px 0 20px rgba(0,0,0,.2);
            }
            .el-reader-wrap.sidebar-open .el-reader-sidebar { right: 0; }
            .el-sidebar-toggle { display: none !important; }
            .el-mobile-toggle { display: flex !important; }
        }
        .el-mobile-toggle { display: none; }

        .el-sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.45);
            z-index: 1040;
        }
        .el-reader-wrap.sidebar-open .el-sidebar-overlay { display: block; }

        /* ── Outline / References cards ──────────────────────────────── */
        .el-lesson-content .card.bg-light {
            background: #f0f4fc !important;
            border: 1px solid #d4dff0 !important;
        }
        .el-lesson-content .card.bg-light h2 {
            color: var(--madrasa-dark, #243a51);
            border-bottom: none;
            padding-bottom: 0;
            font-size: 1rem;
        }
    </style>
</head>

<body>

<header>
    <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"; ?>
</header>

<!-- Breadcrumb + Mobile sidebar toggle -->
<div class="container-fluid px-3 py-2 d-flex align-items-center gap-3 border-bottom bg-light">
    <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"; ?>
    <button class="btn btn-outline-secondary btn-sm ms-auto el-mobile-toggle" id="el-sidebar-open" aria-label="قائمة الدروس">
        <i class="fas fa-list-ul"></i>
    </button>
</div>

<div class="el-reader-wrap" id="el-reader-wrap">

    <!-- ===================== MAIN CONTENT ===================== -->
    <main class="el-reader-main">

        <!-- Lesson Header -->
        <header class="mb-4">
            <h1 class="fw-light mb-1"><?php echo htmlspecialchars($lesson['name']); ?></h1>
            <div class="text-muted small d-flex align-items-center gap-3 flex-wrap">
                <span><i class="fas fa-layer-group ms-1"></i> <?php echo htmlspecialchars($lesson['course_name']); ?></span>
                <?php if ($lesson['estimated_minutes']): ?>
                <span><i class="fas fa-clock ms-1"></i> <?php echo (int)$lesson['estimated_minutes']; ?> دقيقة</span>
                <?php endif; ?>
                <span id="el-reader-status-label" class="badge bg-secondary">بدأت قراءتها</span>
            </div>
        </header>

        <!-- Media (if any) -->
        <?php if ($lesson['media_url']): ?>
        <div class="ratio ratio-16x9 mb-4 rounded overflow-hidden">
            <iframe src="<?php echo htmlspecialchars($lesson['media_url']); ?>"
                    allowfullscreen loading="lazy"
                    title="<?php echo htmlspecialchars($lesson['name']); ?>"></iframe>
        </div>
        <?php endif; ?>

        <!-- Lesson Content -->
        <article class="el-lesson-content mb-5" id="el-lesson-content">
            <?php if ($lessonContent): ?>
                <?php echo $lessonContent; /* trusted CDN content */ ?>
            <?php elseif ($lesson['summary']): ?>
                <p class="lead"><?php echo htmlspecialchars($lesson['summary']); ?></p>
                <p class="text-muted fst-italic">المحتوى التفصيلي لهذا الدرس قيد الإعداد.</p>
            <?php else: ?>
                <p class="text-muted fst-italic text-center py-5">
                    <i class="fas fa-hourglass-half fa-2x d-block mb-3"></i>
                    محتوى هذا الدرس قيد التحضير.
                </p>
            <?php endif; ?>

            <!-- PDF Attachment -->
            <?php if ($lesson['pdf_path']): ?>
            <div class="alert alert-light border mt-4">
                <i class="fas fa-file-pdf text-danger ms-2"></i>
                <a href="<?php echo htmlspecialchars($lesson['pdf_path']); ?>" target="_blank" rel="noopener">
                    تحميل ملف PDF للدرس
                </a>
            </div>
            <?php endif; ?>

            <!-- Outline -->
            <?php if (!empty($outline)): ?>
            <div class="card border-0 bg-light p-3 mt-4">
                <h2 class="h6 fw-bold mb-2"><i class="fas fa-list ms-2"></i> محتويات الدرس</h2>
                <ol class="mb-0 ps-3">
                    <?php foreach ($outline as $item): ?>
                    <li><?php echo htmlspecialchars($item['title'] ?? $item); ?></li>
                    <?php endforeach; ?>
                </ol>
            </div>
            <?php endif; ?>

            <!-- References -->
            <?php if (!empty($references)): ?>
            <div class="mt-4">
                <h2 class="h6 fw-bold mb-2"><i class="fas fa-book ms-2"></i> المصادر والمراجع</h2>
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

        <!-- CTA Footer -->
        <div class="el-reader-cta">
            <?php if ($prevLesson): ?>
            <a href="/elearning/Lessons/reader.php?id=<?php echo (int)$prevLesson['id']; ?>"
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right ms-1"></i>
                الدرس السابق
            </a>
            <?php endif; ?>

            <div class="flex-fill text-center">
                <!-- Logged-in: Mark as complete button -->
                <button id="el-mark-complete-btn"
                        class="btn btn-success btn-lg px-4"
                        data-lesson-id="<?php echo $lessonId; ?>"
                        data-next-url="<?php echo $nextLesson ? '/elearning/Lessons/reader.php?id=' . (int)$nextLesson['id'] : ''; ?>"
                        style="display:none;">
                    <i class="fas fa-check-circle ms-2"></i>
                    أتممت الدرس وأريد المتابعة
                </button>
                <!-- Logged-out: prompt to login -->
                <a id="el-login-prompt"
                   href="/login.php?redirect=<?php echo urlencode('/elearning/Lessons/reader.php?id=' . $lessonId); ?>"
                   class="btn btn-outline-primary btn-lg px-4"
                   style="display:none;">
                    <i class="fas fa-sign-in-alt ms-2"></i>
                    سجّل دخولك لحفظ تقدّمك
                </a>
            </div>

            <?php if ($nextLesson): ?>
            <a href="/elearning/Lessons/reader.php?id=<?php echo (int)$nextLesson['id']; ?>"
               class="btn btn-outline-primary">
                الدرس القادم
                <i class="fas fa-arrow-left me-1"></i>
            </a>
            <?php endif; ?>
        </div>

    </main>
    <!-- ===================== END MAIN CONTENT ===================== -->

    <!-- ===================== SIDEBAR ===================== -->
    <aside class="el-reader-sidebar" id="el-reader-sidebar" aria-label="قائمة دروس الكورس">

        <!-- Sidebar Header -->
        <div class="p-3 border-bottom">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <h2 class="h6 fw-bold mb-0"><?php echo htmlspecialchars($lesson['course_name']); ?></h2>
                <button class="btn btn-sm btn-outline-light d-md-none" id="el-sidebar-close" aria-label="إغلاق القائمة">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <!-- Course progress bar: hydrated by JS -->
            <div class="el-progress-wrap" id="el-sidebar-progress-wrap">
                <div class="el-skeleton__bar"></div>
            </div>
            <small class="text-muted" id="el-sidebar-progress-text"></small>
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
            <a href="/elearning/Lessons/reader.php?id=<?php echo (int)$sib['id']; ?>"
               class="el-sidebar-lesson<?php echo ((int)$sib['id'] === $lessonId ? ' active' : ''); ?>"
               id="el-sidebar-item-<?php echo (int)$sib['id']; ?>"
               data-lesson-id="<?php echo (int)$sib['id']; ?>">
                <span class="el-sidebar-icon" id="el-sidebar-icon-<?php echo (int)$sib['id']; ?>">
                    <?php if ((int)$sib['id'] === $lessonId): ?>
                    <i class="fas fa-circle-dot text-primary"></i>
                    <?php else: ?>
                    <i class="fas fa-circle text-muted" style="font-size:.5rem;"></i>
                    <?php endif; ?>
                </span>
                <span class="flex-fill"><?php echo htmlspecialchars($sib['name']); ?></span>
                <?php if ($sib['estimated_minutes']): ?>
                <small class="text-muted"><?php echo (int)$sib['estimated_minutes']; ?>د</small>
                <?php endif; ?>
            </a>
            <?php endforeach; ?>
        </nav>

        <!-- Back to course link -->
        <div class="p-3 border-top">
            <a href="/elearning/Lessons/?course_id=<?php echo $courseId; ?>"
               class="btn btn-outline-secondary btn-sm w-100">
                <i class="fas fa-th-list ms-1"></i>
                كل دروس الكورس
            </a>
        </div>

    </aside>
    <!-- ===================== END SIDEBAR ===================== -->

    <!-- Desktop sidebar toggle -->
    <!-- RTL: sidebar is on the RIGHT, so initial icon points right = "collapse" -->
    <button class="el-sidebar-toggle d-none d-md-flex" id="el-sidebar-toggle" aria-label="إخفاء/إظهار القائمة">
        <i class="fas fa-chevron-right" id="el-sidebar-toggle-icon"></i>
    </button>

    <!-- Mobile overlay -->
    <div class="el-sidebar-overlay" id="el-sidebar-overlay"></div>

</div><!-- .el-reader-wrap -->

<?php require $_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"; ?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>

<script>
(function () {
    'use strict';

    const lessonId  = <?php echo $lessonId; ?>;
    const courseId  = <?php echo $courseId; ?>;

    // ─── Sidebar Toggle ───────────────────────────────────────────
    const wrap          = document.getElementById('el-reader-wrap');
    const toggleBtn     = document.getElementById('el-sidebar-toggle');
    const toggleIcon    = document.getElementById('el-sidebar-toggle-icon');
    const openBtn       = document.getElementById('el-sidebar-open');
    const closeBtn      = document.getElementById('el-sidebar-close');
    const overlay       = document.getElementById('el-sidebar-overlay');

    function openSidebar()   { wrap.classList.add('sidebar-open');    wrap.classList.remove('sidebar-hidden'); }
    function closeSidebar()  { wrap.classList.remove('sidebar-open'); }
    function toggleDesktop() {
        wrap.classList.toggle('sidebar-hidden');
        const hidden = wrap.classList.contains('sidebar-hidden');
        // RTL: sidebar on right → hidden means arrow points LEFT ("open"), visible means arrow points RIGHT ("collapse")
        toggleIcon.className = 'fas fa-chevron-' + (hidden ? 'left' : 'right');
    }

    if (toggleBtn) toggleBtn.addEventListener('click', toggleDesktop);
    if (openBtn)   openBtn.addEventListener('click', openSidebar);
    if (closeBtn)  closeBtn.addEventListener('click', closeSidebar);
    if (overlay)   overlay.addEventListener('click', closeSidebar);

    // ─── Auth + Progress Hydration ────────────────────────────────
    const hasCsrf = !!document.querySelector('meta[name="csrf-token"]');

    function clearSkeletons() {
        const prog = document.getElementById('el-sidebar-progress-wrap');
        if (prog && prog.querySelector('.el-skeleton__bar')) prog.innerHTML = '';
    }

    if (!hasCsrf) {
        clearSkeletons();
        const loginPrompt = document.getElementById('el-login-prompt');
        if (loginPrompt) loginPrompt.style.display = 'inline-flex';
        return;
    }

    // Show mark-complete button for logged-in users immediately
    const markBtn = document.getElementById('el-mark-complete-btn');
    if (markBtn) markBtn.style.display = 'inline-flex';

    // Fetch course-level progress to hydrate sidebar icons + progress bar
    fetch('/api/index.php/elearning/progress?course_id=' + courseId, {
        credentials: 'include'
    })
    .then(res => res.ok ? res.json() : Promise.reject(res.status))
    .then(data => {
        clearSkeletons();

        const completed   = new Set(data.completed_lessons || []);
        const inProgress  = new Set(data.in_progress_lessons || []);
        const total       = data.total_lessons || 0;
        const completedN  = completed.size;
        const pct         = total > 0 ? Math.round((completedN / total) * 100) : 0;

        // Sidebar progress bar
        const bar = document.getElementById('el-sidebar-progress-wrap');
        if (bar) bar.innerHTML = '<div class="el-progress__bar" style="width:' + pct + '%"></div>';
        const txt = document.getElementById('el-sidebar-progress-text');
        if (txt) txt.textContent = completedN + ' / ' + total + ' درس (' + pct + '%)';

        // Per-lesson icons in sidebar
        document.querySelectorAll('.el-sidebar-lesson').forEach(function(item) {
            const lid = parseInt(item.dataset.lessonId, 10);
            const icon = document.getElementById('el-sidebar-icon-' + lid);
            if (!icon) return;
            if (completed.has(lid)) {
                icon.innerHTML = '<i class="fas fa-check-circle text-success"></i>';
                item.classList.add('completed');
            } else if (inProgress.has(lid)) {
                icon.innerHTML = '<i class="fas fa-circle-half-stroke text-warning"></i>';
            }
        });

        // Auto-scroll sidebar to current lesson
        const activeItem = document.getElementById('el-sidebar-item-' + lessonId);
        if (activeItem) {
            const sidebar = document.getElementById('el-reader-sidebar');
            if (sidebar) sidebar.scrollTop = activeItem.offsetTop - 100;
        }

        // Update status label if already completed
        const statusLabel = document.getElementById('el-reader-status-label');
        if (completed.has(lessonId)) {
            if (statusLabel) { statusLabel.className = 'badge bg-success'; statusLabel.textContent = 'مكتملة ✓'; }
            if (markBtn) { markBtn.disabled = true; markBtn.classList.replace('btn-success', 'btn-secondary'); markBtn.innerHTML = '<i class="fas fa-check-circle ms-2"></i> تم إتمام هذا الدرس'; }
        } else if (inProgress.has(lessonId)) {
            if (statusLabel) { statusLabel.className = 'badge bg-warning text-dark'; statusLabel.textContent = 'قيد التقدّم'; }
        }
    })
    .catch(function(err) {
        console.error('Reader progress hydration failed:', err);
        clearSkeletons();
    });

    // ─── Scroll → IN_PROGRESS ────────────────────────────────────
    let inProgressFired = false;
    const content = document.getElementById('el-lesson-content');

    function checkScrollProgress() {
        if (inProgressFired || !content) return;
        const rect   = content.getBoundingClientRect();
        const total  = content.offsetHeight;
        const scrolled = Math.max(0, -rect.top + window.innerHeight);
        if (scrolled / total >= 0.7) {
            inProgressFired = true;
            fetch('/api/index.php/elearning/mark_progress', {
                method: 'POST',
                credentials: 'include',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ lesson_id: lessonId, status: 'in_progress' })
            }).catch(function(e) { console.warn('IN_PROGRESS save failed:', e); });
        }
    }
    window.addEventListener('scroll', checkScrollProgress, { passive: true });

    // ─── Mark as Complete ─────────────────────────────────────────
    if (markBtn) {
        markBtn.addEventListener('click', function () {
            markBtn.disabled = true;
            markBtn.innerHTML = '<span class="spinner-border spinner-border-sm ms-2"></span> جارٍ الحفظ...';

            fetch('/api/index.php/elearning/mark_progress', {
                method: 'POST',
                credentials: 'include',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ lesson_id: lessonId, status: 'completed' })
            })
            .then(res => res.ok ? res.json() : Promise.reject(res.status))
            .then(function () {
                // Micro-feedback
                markBtn.innerHTML = '<i class="fas fa-check-circle ms-2"></i> أُتمّ الدرس ✓';
                markBtn.classList.replace('btn-success', 'btn-secondary');

                // Update sidebar icon
                const icon = document.getElementById('el-sidebar-icon-' + lessonId);
                if (icon) icon.innerHTML = '<i class="fas fa-check-circle text-success"></i>';
                const sidebarItem = document.getElementById('el-sidebar-item-' + lessonId);
                if (sidebarItem) sidebarItem.classList.add('completed');

                // Update status label
                const statusLabel = document.getElementById('el-reader-status-label');
                if (statusLabel) { statusLabel.className = 'badge bg-success'; statusLabel.textContent = 'مكتملة ✓'; }

                // Navigate to next lesson after short delay
                const nextUrl = markBtn.dataset.nextUrl;
                if (nextUrl) {
                    setTimeout(function () { window.location.href = nextUrl; }, 1200);
                }
            })
            .catch(function (err) {
                console.error('Mark complete failed:', err);
                markBtn.disabled = false;
                markBtn.innerHTML = '<i class="fas fa-check-circle ms-2"></i> أتممت الدرس وأريد المتابعة';
                alert('حدث خطأ. تأكد من اتصالك بالإنترنت وحاول مرة أخرى.');
            });
        });
    }

})();
</script>
</body>
</html>
