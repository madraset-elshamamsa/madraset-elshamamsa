<section id="home-settings" class="home-view home-details" role="tabpanel" aria-labelledby="home-tab-settings" tabindex="0" hidden>
    <div class="home-view-heading p-3 p-md-4">
        <h2 class="h4 mb-0">الإعدادات</h2>
    </div>
    <div class="p-3 p-md-4">
        <section class="pb-4 mb-4 border-bottom" aria-labelledby="learner-sound-heading">
            <h3 class="h5" id="learner-sound-heading">أصوات التمارين</h3>
            <p class="home-muted small mb-3" id="learner-sound-help">نغمات قصيرة للإجابات وإكمال التمرين. بتتحفظ على المتصفح ده.</p>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="learner-feedback-sound" aria-describedby="learner-sound-help" checked>
                <label class="form-check-label" for="learner-feedback-sound">تشغيل أصوات التمارين</label>
            </div>
        </section>

        <fieldset class="pb-4 mb-4 border-bottom" id="learner-font-options" aria-describedby="learner-font-help">
            <legend class="h5">الخط القبطي</legend>
            <p class="home-muted small mb-3" id="learner-font-help">اختار الخط اللي تفضّل تقرأ بيه في الدروس على المتصفح ده.</p>
            <div class="learner-font-choices d-flex flex-wrap gap-3">
                <label class="learner-choice">
                    <input type="radio" name="learner_coptic_font" value="avva" checked>
                    <span class="learner-choice__body">
                        <bdi class="learner-font-sample" data-font="avva" lang="cop" dir="ltr">Ⲁ Ⲑ Ϣ Ϯ ⲙ̀</bdi>
                        <strong>Avva Shenouda</strong>
                    </span>
                </label>
                <label class="learner-choice">
                    <input type="radio" name="learner_coptic_font" value="noto">
                    <span class="learner-choice__body">
                        <bdi class="learner-font-sample" data-font="noto" lang="cop" dir="ltr">Ⲁ Ⲑ Ϣ Ϯ ⲙ̀</bdi>
                        <strong>Noto Sans Coptic</strong>
                    </span>
                </label>
            </div>
        </fieldset>

        <section aria-labelledby="learner-settings-level">
            <h3 class="h5" id="learner-settings-level">مستواي الحالي</h3>
            <p id="learner-settings-loading" class="home-muted small">بنحمّل مستواك…</p>
            <div id="learner-settings-unavailable" hidden>
                <p class="home-muted small">مستواك مش متاح دلوقتي.</p>
                <button class="btn btn-outline-primary btn-sm" id="learner-settings-retry" type="button">حاول تاني</button>
            </div>
            <p id="learner-settings-guest" class="home-muted small" hidden>
                <a href="/login.php?redirect=%2Felearning%2F%23home-settings">سجّل دخولك</a> عشان تختار مستواك وتحفظه على حسابك.
            </p>
            <form id="learner-settings-stage" hidden>
                <fieldset aria-describedby="learner-settings-level-help">
                    <legend class="visually-hidden">اختار مستوى</legend>
                    <p class="home-muted small" id="learner-settings-level-help">رحلتك بتفتح على المستوى اللي تحفظه. تقدر تستكشف باقي المستويات في أي وقت.</p>
                    <div class="learner-stage-choices my-3">
                        <?php foreach ($homeStages as $stage): ?>
                            <label class="learner-choice">
                                <input type="radio" name="settings_stage" value="<?= htmlspecialchars($stage['key']) ?>">
                                <span class="learner-choice__body">
                                    <i class="<?= htmlspecialchars($stage['icon']) ?>" aria-hidden="true"></i>
                                    <strong><?= htmlspecialchars($stage['level_label']) ?></strong>
                                    <span class="small"><?= htmlspecialchars($stage['label']) ?></span>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <button class="btn btn-primary" type="submit" disabled>احفظ مستواي</button>
                </fieldset>
            </form>
            <p id="learner-settings-status" class="home-muted small mb-0 mt-3" role="status"></p>
        </section>
    </div>
</section>
