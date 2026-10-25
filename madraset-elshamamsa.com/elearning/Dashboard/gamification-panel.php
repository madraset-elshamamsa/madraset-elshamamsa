<?php if (($homeGamificationPanelMode ?? 'summary') === 'summary'): ?>
<section id="el-gamification-section" class="home-habits p-3" aria-labelledby="el-gamification-title" hidden>
    <h2 id="el-gamification-title" class="h6 mb-3"><i class="fas fa-calendar-check me-2" aria-hidden="true"></i> هدف الأسبوع</h2>
    <p id="el-week-range" class="home-muted small mb-2"></p><strong id="el-weekly-count" class="d-block mb-3">٠ / ٣ أيام</strong>
    <div id="el-weekly-progress" class="progress" role="progressbar" aria-label="تقدم هدف الأسبوع" aria-valuemin="0" aria-valuemax="3" aria-valuenow="0"><div id="el-weekly-progress-bar" class="progress-bar" style="width:0%"></div></div>
    <p id="el-weekly-message" class="small mt-3 mb-0" aria-live="polite"></p>
    <a class="home-small-link d-inline-block mt-3" href="#home-achievements">شوف إنجازاتي ←</a>
    <details class="mt-3 home-goal-settings"><summary class="small">إعدادات هدفي</summary>
        <form id="el-weekly-goal-form" class="mt-3"><label for="el-weekly-target" class="form-label small">عدد أيام التعلّم كل أسبوع</label><select id="el-weekly-target" class="form-select mb-2" name="target_days">
            <?php for ($days=1; $days<=7; $days++): ?><option value="<?= $days ?>"><?= $days === 1 ? 'يوم واحد' : ($days === 2 ? 'يومين' : $days . ' أيام') ?></option><?php endfor; ?>
        </select><button type="submit" class="btn btn-outline-primary btn-sm w-100">حفظ الهدف القادم</button><p id="el-goal-pending" class="home-muted small mt-2 mb-0" aria-live="polite"></p></form>
        <p class="small mt-3 mb-0">الاستمرار الحالي: <strong id="el-current-streak">٠</strong> أسبوع · الأفضل: <strong id="el-best-streak">٠</strong></p>
        <p class="home-muted small mt-2 mb-0">إكمال درس أو إرسال اختبار بيتحسب يوم تعلّم. كل يوم بيتحسب مرة واحدة.</p>
    </details>
</section>
<?php else: ?>
    <section id="home-achievements" class="home-view home-details" role="tabpanel" aria-labelledby="home-tab-achievements" tabindex="0" hidden>
        <div class="home-view-heading p-3 p-md-4"><h2 class="h4 mb-2"><i class="fas fa-trophy me-2" aria-hidden="true"></i> خزانة إنجازاتي</h2><p class="home-muted mb-0">كل خطوة ليها مكان هنا.</p></div>
        <div class="p-3 p-md-4">
            <section class="home-trophy-cabinet p-3 p-md-4 mb-4" aria-labelledby="home-badges-title">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4"><h3 id="home-badges-title" class="h5 mb-0">شارات رحلتي</h3><span id="el-badge-count" class="badge rounded-pill bg-primary"></span></div>
                <div id="home-badge-filters" class="d-flex flex-wrap gap-2 mb-4" role="group" aria-label="فلتر الشارات"><button type="button" class="btn btn-outline-primary btn-sm active" data-badge-filter="all" aria-pressed="true">الكل</button><button type="button" class="btn btn-outline-primary btn-sm" data-badge-filter="earned" aria-pressed="false">حصلت عليها</button><button type="button" class="btn btn-outline-primary btn-sm" data-badge-filter="upcoming" aria-pressed="false">لسه قدامي</button></div>
                <ul id="el-badge-list" class="el-badge-list list-unstyled mb-0"><li class="home-muted">سجّل دخولك عشان تشوف شاراتك.</li></ul>
                <p id="home-badge-filter-status" class="small home-muted mt-3 mb-0" role="status" aria-live="polite"></p>
            </section>
            <div id="home-next-badge" class="home-note p-3 mb-4" hidden><h3 class="h6 mb-2"><i class="fas fa-seedling me-2" aria-hidden="true"></i> خطوة جاية أجربها</h3><p id="home-next-badge-text" class="small mb-0"></p></div>
            <h3 class="h5">مراحل أكملتها</h3><p class="home-muted small">إنجاز المرحلة يفضل معاك، حتى لو اتضافت دروس جديدة.</p>
            <div id="home-stage-awards" class="d-flex flex-wrap gap-3 mb-4"><p class="home-muted">سجّل دخولك عشان تشوف إنجازاتك.</p></div>
            <div class="home-note p-3 mt-4"><h3 class="h6">كؤوس قراءاتي في الموقع</h3><p class="home-muted small">كؤوس المكتبة لها حسابها الخاص.</p><a href="/myAccount.php">شوف كؤوس قراءاتي ←</a></div>
        </div>
    </section>
<?php endif; ?>
