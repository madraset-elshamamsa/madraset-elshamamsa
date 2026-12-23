<?php
// Production markup shared with the isolated local preview. No private server-rendered data.
$homeStages = require __DIR__ . '/../journeys/learning-stages.php';
?>
<div id="el-home" class="el-home" aria-busy="false">
    <nav class="home-nav nav nav-tabs d-flex align-items-center gap-2" role="tablist" aria-label="التعلّم">
        <button type="button" id="home-tab-journey" class="nav-link home-nav__link is-current" role="tab" aria-controls="home-journey" aria-selected="true" tabindex="0" data-view="journey"><i class="fas fa-road" aria-hidden="true"></i> رحلتي</button>
        <button type="button" id="home-tab-catalog" class="nav-link home-nav__link" role="tab" aria-controls="home-catalog" aria-selected="false" tabindex="-1" data-view="catalog"><i class="fas fa-book-open" aria-hidden="true"></i> كل المناهج</button>
        <button type="button" id="home-tab-quizzes" class="nav-link home-nav__link" role="tab" aria-controls="home-quizzes" aria-selected="false" tabindex="-1" data-view="quizzes"><i class="fas fa-clipboard-check" aria-hidden="true"></i> اختباراتي</button>
        <button type="button" id="home-tab-achievements" class="nav-link home-nav__link" role="tab" aria-controls="home-achievements" aria-selected="false" tabindex="-1" data-view="achievements"><i class="fas fa-award" aria-hidden="true"></i> إنجازاتي</button>
        <button type="button" id="home-tab-saved" class="nav-link home-nav__link" role="tab" aria-controls="home-saved" aria-selected="false" tabindex="-1" data-view="saved"><i class="far fa-bookmark" aria-hidden="true"></i> دروسي</button>
        <button type="button" id="home-tab-class" class="nav-link home-nav__link" role="tab" aria-controls="home-class" aria-selected="false" tabindex="-1" data-view="class" hidden><i class="fas fa-chalkboard-teacher" aria-hidden="true"></i> فصلي</button>
        <button type="button" id="home-tab-settings" class="nav-link home-nav__link" role="tab" aria-controls="home-settings" aria-selected="false" tabindex="-1" data-view="settings"><i class="fas fa-cog" aria-hidden="true"></i> الإعدادات</button>
    </nav>
    <?php require __DIR__ . '/learner-settings.php'; ?>
    <section id="home-journey" class="home-view" role="tabpanel" aria-labelledby="home-tab-journey" tabindex="0">
    <?php require __DIR__ . "/learner-onboarding.php"; ?>
    <div id="learner-road-content">
    <section class="home-banner position-relative overflow-hidden" aria-labelledby="home-title">
        <div class="home-banner__copy position-relative">
            <div class="d-flex align-items-center gap-3 mb-3">
                <a id="learner-profile-shortcut" class="learner-profile-shortcut" href="#home-profile" hidden><span id="learner-shortcut-avatar" class="learner-avatar" aria-hidden="true"></span><span class="visually-hidden">افتح ملفي</span></a>
                <div id="el-hero-logged-in" style="display:none"><p class="home-greeting mb-0">أهلاً يا <span id="el-user-name"></span></p></div>
            </div>
            <h1 id="home-title">رحلة في أساسيات عالم الشمامسة</h1><p class="mb-0">كل درس خطوة، وكل مستوى حكاية جديدة.</p>
            <div id="home-quick-resume" class="mt-3" hidden><p id="home-quick-title" class="small mb-2"></p><a id="home-quick-link" class="btn btn-primary" href="#learning-road">كمّل رحلتك ←</a></div>
            <div id="el-hero-logged-out" style="display:none" class="mt-2"><a href="/login.php?redirect=%2Felearning%2F">سجّل دخولك عشان تحفظ رحلتك ←</a></div>
            <p id="el-hero-summary" class="visually-hidden"></p><span id="el-hero-skeleton" class="visually-hidden">بنحمّل رحلتك…</span>
        </div>
        <div class="h2-sky" aria-hidden="true">
            <div class="h2-stars"></div><div class="h2-sun"></div>
            <svg class="h2-cloud home-cloud-a" viewBox="0 0 120 60"><path d="M22 52 Q4 52 6 38 Q8 26 22 28 Q24 10 44 12 Q56 0 72 10 Q92 6 96 26 Q116 26 114 40 Q112 52 98 52Z"/></svg>
            <svg class="h2-cloud home-cloud-b" viewBox="0 0 120 60"><path d="M22 52 Q4 52 6 38 Q8 26 22 28 Q24 10 44 12 Q56 0 72 10 Q92 6 96 26 Q116 26 114 40 Q112 52 98 52Z"/></svg>
        </div>
        <svg class="h2-hills" viewBox="0 0 1440 190" preserveAspectRatio="none" aria-hidden="true">
            <path class="h2-hill-back" d="M0 120 C 240 40, 480 60, 720 110 S 1200 160, 1440 80 V190 H0Z"/>
            <path class="h2-hill-front" d="M0 150 C 300 90, 600 120, 900 150 S 1300 140, 1440 120 V190 H0Z"/>
        </svg>
        <img class="home-banner__cast" src="https://assets.madraset-elshamamsa.com/images/home/v2/cast-group.webp?v=1" alt="" width="700" height="535" fetchpriority="high">
    </section>
    <?php require __DIR__ . "/learner-profile.php"; ?>
    <section class="home-years" aria-labelledby="home-years-title">
        <div class="d-flex justify-content-between align-items-center gap-3 mb-3"><div><h2 id="home-years-title" class="h5 mb-1">رحلتي عبر المستويات</h2><p class="home-muted small mb-0">اختار أي مستوى واستكشفه</p></div><button id="home-years-toggle" class="btn btn-outline-primary btn-sm d-sm-none" type="button" aria-expanded="false" aria-controls="home-stages">كل المستويات</button><button id="home-return" class="btn btn-outline-primary btn-sm" type="button" hidden>ارجع لمستواي ←</button></div>
        <div id="home-stages" class="home-stage-road" role="group" aria-label="مستويات التعلّم">
            <?php foreach ($homeStages as $stage): ?>
            <a class="home-stage" href="?stage=<?= htmlspecialchars($stage['key']) ?>#learning-road" data-stage="<?= htmlspecialchars($stage['key']) ?>"><span class="home-stage__circle"><i class="<?= htmlspecialchars($stage['icon']) ?>" aria-hidden="true"></i></span><span class="home-stage__name"><?= htmlspecialchars($stage['level_label']) ?></span><span class="home-stage__state small"></span></a>
            <?php endforeach; ?>
        </div>
        <details class="mt-3 small home-muted"><summary>إزاي المستويات بتتقسم؟</summary><p class="mt-2 mb-2">المستويات بترتّب رحلة التعلّم. اختار البداية المناسبة ليك، وتقدر تستكشف أي مستوى في أي وقت.</p><ul class="mb-0">
            <?php foreach ($homeStages as $stage): ?><li><?= htmlspecialchars($stage['level_label']) ?>: <?= htmlspecialchars($stage['label']) ?></li><?php endforeach; ?>
        </ul></details>
    </section>
    <div id="home-onboarding" class="home-onboarding p-3 d-flex align-items-center gap-3 flex-wrap" hidden>
        <i class="fas fa-map-signs fa-lg" aria-hidden="true"></i><div class="flex-grow-1"><strong id="home-choice-title">خلّي دي بداية رحلتك</strong><p id="home-choice-copy" class="mb-0 small">تقدر تستكشف أي مستوى، وتختار مستواك عشان ترجع له كل مرة.</p></div><button id="home-save-stage" type="button" class="btn btn-primary">ده مستواي</button>
    </div>
    <p id="home-status" class="home-muted small px-3 mt-2" role="status" aria-live="polite">بنجهّز خطوات رحلتك…</p><button id="home-retry" class="btn btn-outline-primary mx-3 mb-3" type="button" hidden>حاول تاني</button>
    <div class="row g-4 home-columns">
        <section id="learning-road" class="col-lg-9 home-path-column" aria-labelledby="home-path-title" tabindex="-1"><div class="home-path">
            <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap mb-3"><div><h2 id="home-path-title" class="h4 mb-2">خطوات رحلتك</h2><p id="home-path-description" class="home-muted small mb-0">ابدأ بخطوة، وكمّل على مهلك.</p></div><label class="home-stage-select"><span class="visually-hidden">استكشف مستوى</span><select id="home-stage-select" class="form-select"><?php foreach ($homeStages as $stage): ?><option value="<?= htmlspecialchars($stage['key']) ?>"><?= htmlspecialchars($stage['level_label']) ?></option><?php endforeach; ?></select></label></div>
            <div id="home-subjects" class="home-subjects d-flex" role="group" aria-label="مادة التعلّم"><button type="button" class="home-subject" data-subject="taqs" aria-pressed="true"><i class="fas fa-church" aria-hidden="true"></i> طقس</button><button type="button" class="home-subject" data-subject="al7an" aria-pressed="false"><i class="fas fa-music" aria-hidden="true"></i> ألحان</button><button type="button" class="home-subject" data-subject="coptic" aria-pressed="false"><span aria-hidden="true" class="home-coptic-letter">Ϯ</span> قبطي</button></div>
            <section id="home-journey-enrollment" class="note note-info my-3 p-3" aria-label="الاشتراك في المنهج" hidden><div id="home-journey-courses" class="d-grid gap-3"></div><p id="home-journey-enrollment-status" class="small mb-0" role="status" aria-live="polite"></p></section>
            <div id="home-lessons" class="home-lessons" aria-label="خطوات التعلّم"><div class="home-loading py-5 text-center"><i class="fas fa-book-open fa-2x mb-3" aria-hidden="true"></i><p>كل رحلة بتبدأ بخطوة صغيرة.</p></div></div>
            <div id="home-next-stage" class="home-next-stage p-3 mt-3" hidden></div><p class="home-freedom small mb-0 mt-3"><i class="fas fa-info-circle me-1" aria-hidden="true"></i> تقدر تفتح أي درس في أي وقت.</p><noscript><p>فعّل JavaScript لعرض رحلتك الشخصية، أو تصفّح مناهج <a href="/elearning/taqs/">طقس</a>، <a href="/elearning/al7an/">ألحان</a>، و<a href="/elearning/coptic/">قبطي</a>.</p></noscript>
        </div></section>
        <aside class="col-lg-3 home-companion" aria-label="تقدّمي وإنجازاتي"><?php require __DIR__ . '/gamification-panel.php'; ?>
            <section class="home-note p-3"><i class="fas fa-seedling mb-2" aria-hidden="true"></i><h2 class="h6">خطوة صغيرة كل مرة</h2><p class="small mb-0">اتعلّم على مهلك. كل حاجة بتفهمها بتفضل معاك في رحلتك.</p></section>
            <a class="home-utility d-flex align-items-center gap-3 p-3" href="#home-quizzes"><i class="fas fa-clipboard-check" aria-hidden="true"></i><span><strong class="d-block">راجع اختباراتي</strong><small>فرصة أفهم وأتعلّم أكتر</small></span><i class="fas fa-chevron-left ms-auto" aria-hidden="true"></i></a>
        </aside>
    </div>

    </div>
    </section>
    <?php require __DIR__ . '/learning-catalog.php'; ?>
    <section id="home-quizzes" class="home-view home-details" role="tabpanel" aria-labelledby="home-tab-quizzes" tabindex="0" hidden><div class="home-view-heading p-3 p-md-4"><h2 class="h4 mb-2">اختباراتي</h2><p class="home-muted mb-0">راجع محاولاتك، واكتشف اللي اتعلّمته.</p></div><div class="p-3 p-md-4"><?php require __DIR__ . '/quiz-history-panel.php'; ?><p id="home-quizzes-empty" class="home-muted">نتائج اختباراتك هتظهر هنا بعد أول محاولة.</p><p id="home-quizzes-signin" hidden><a href="/login.php?redirect=%2Felearning%2F">سجّل دخولك عشان تشوف نتائجك.</a></p></div></section>
    <?php $homeGamificationPanelMode = 'achievements'; require __DIR__ . '/gamification-panel.php'; unset($homeGamificationPanelMode); ?>
    <section id="home-saved" class="home-view home-details" role="tabpanel" aria-labelledby="home-tab-saved" tabindex="0" hidden>
        <div class="home-view-heading p-3 p-md-4"><h2 id="home-saved-title" class="h4 mb-2">دروسي</h2><p class="home-muted mb-0">الدروس اللي حابب ترجع لها، كلها في مكان واحد.</p></div>
        <div class="p-3 p-md-4">
            <nav id="home-library-tabs" class="nav nav-tabs gap-2 mb-4" role="tablist" aria-label="دروسي"><button id="home-library-courses-tab" class="nav-link active" type="button" role="tab" aria-selected="true" aria-controls="home-library-courses" tabindex="0" data-library-view="courses">مناهجي</button><button id="home-library-saved-tab" class="nav-link" type="button" role="tab" aria-selected="false" aria-controls="home-library-saved" tabindex="-1" data-library-view="saved">الدروس المحفوظة</button></nav>
            <section id="home-library-courses" role="tabpanel" aria-labelledby="home-library-courses-tab"><p id="home-courses-status" class="small home-muted" role="status" aria-live="polite">بنحمّل مناهجك…</p><ul id="home-courses-list" class="catalog-results list-unstyled"></ul><a href="#home-catalog" class="btn btn-outline-primary">استكشف المناهج</a></section>
            <section id="home-library-saved" role="tabpanel" aria-labelledby="home-library-saved-tab" hidden>
            <form id="home-saved-filters" class="row g-3 mb-4" role="search" aria-label="ابحث في دروسي المحفوظة">
                <div class="col-12 col-md-6"><label for="home-saved-query" class="form-label small">بتدوّر على درس؟</label><input id="home-saved-query" type="search" class="form-control" maxlength="100" placeholder="اكتب اسم الدرس…" autocomplete="off"></div>
                <div class="col-6 col-md-3"><label for="home-saved-subject" class="form-label small">المادة</label><select id="home-saved-subject" class="form-select"><option value="">كل المواد</option><option value="taqs">طقس</option><option value="al7an">ألحان</option><option value="coptic">قبطي</option></select></div>
                <div class="col-6 col-md-3"><label for="home-saved-stage" class="form-label small">المستوى</label><select id="home-saved-stage" class="form-select"><option value="">كل المستويات</option><?php foreach ($homeStages as $stage): ?><option value="<?= htmlspecialchars($stage['key']) ?>"><?= htmlspecialchars($stage['level_label']) ?></option><?php endforeach; ?></select></div>
            </form>
            <p id="home-saved-status" class="small home-muted" role="status" aria-live="polite">افتح القسم عشان نحمّل دروسك المحفوظة.</p>
            <div id="home-saved-table" class="table-responsive" hidden><table class="table table-striped table-hover align-middle home-saved-table mb-0" aria-labelledby="home-saved-title"><thead><tr><th scope="col">الدرس</th><th class="home-saved-context" scope="col">المادة</th><th class="home-saved-context" scope="col">المستوى</th><th scope="col" class="text-center">افتح</th></tr></thead><tbody id="home-saved-list"></tbody></table></div>
            <button id="home-saved-more" class="btn btn-outline-primary mt-3" type="button" hidden>دروس أكتر</button><button id="home-saved-retry" class="btn btn-outline-primary mt-3" type="button" hidden>حاول تاني</button>
            </section>
        </div>
    </section>
    <section id="home-class" class="home-view home-details" role="tabpanel" aria-labelledby="home-tab-class" tabindex="0" hidden>
        <?php require __DIR__ . '/../Staff/staff-view.php'; ?>
    </section>
</div>
