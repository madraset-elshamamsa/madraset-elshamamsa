<section id="el-gamification-section" class="el-gamification mb-5" aria-labelledby="el-gamification-title"
    hidden>
    <div class="el-gamification__header">
        <div>
            <h2 id="el-gamification-title" class="h4 mb-1">رحلتك في التعلّم</h2>
            <p class="mb-0">إكمال درس أو إرسال اختبار بيتحسب يوم تعلّم. اليوم الواحد بيتحسب مرة، مهما كانت نتيجة الاختبار.</p>
        </div>
        <div class="el-streak-summary" aria-label="ملخص الاستمرار">
            <span><i class="fas fa-fire" aria-hidden="true"></i> الحالي: <strong id="el-current-streak">0</strong></span>
            <span>الأفضل: <strong id="el-best-streak">0</strong> أسبوع</span>
        </div>
    </div>

    <div class="el-gamification__body">
        <div class="el-weekly-goal">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                <div>
                    <h3 class="h5 mb-1">هدف الأسبوع</h3>
                    <p id="el-week-range" class="el-gamification__muted mb-0"></p>
                </div>
                <strong id="el-weekly-count" class="el-weekly-goal__count">0 / 3 أيام</strong>
            </div>

            <div id="el-weekly-progress" class="el-progress-wrap" role="progressbar" aria-label="تقدم هدف الأسبوع"
                aria-valuemin="0" aria-valuemax="3" aria-valuenow="0">
                <div id="el-weekly-progress-bar" class="el-progress__bar" style="width: 0%"></div>
            </div>
            <p id="el-weekly-message" class="mt-3 mb-0" aria-live="polite"></p>

            <form id="el-weekly-goal-form" class="el-goal-form mt-4">
                <label for="el-weekly-target" class="form-label fw-bold">عدد أيام التعلّم كل أسبوع</label>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <select id="el-weekly-target" class="form-select" name="target_days">
                        <?php for ($days = 1; $days <= 7; $days++): ?>
                            <option value="<?php echo $days; ?>">
                                <?php echo $days === 1 ? 'يوم واحد' : ($days === 2 ? 'يومين' : $days . ' أيام'); ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                    <button type="submit" class="btn btn-primary">حفظ الهدف القادم</button>
                </div>
                <p id="el-goal-pending" class="el-gamification__muted mt-2 mb-0" aria-live="polite"></p>
            </form>
        </div>

        <div class="el-achievements" aria-labelledby="el-achievements-title">
            <div class="d-flex justify-content-between align-items-baseline gap-3 mb-3">
                <h3 id="el-achievements-title" class="h5 mb-0">إنجازاتك</h3>
                <span id="el-badge-count" class="el-gamification__muted"></span>
            </div>
            <ul id="el-badge-list" class="el-badge-list list-unstyled mb-0"></ul>
        </div>
    </div>
</section>
