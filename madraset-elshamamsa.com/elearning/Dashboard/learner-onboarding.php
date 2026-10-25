<?php $learnerAvatars = require __DIR__ . '/../journeys/learner-avatars.php'; ?>
<section id="learner-setup" class="learner-setup home-details p-3 p-md-4 mb-4" aria-labelledby="learner-setup-title" hidden>
    <div class="d-flex justify-content-between align-items-center mb-3 gap-3"><h2 id="learner-setup-title" class="h5 mb-0">مين شبهك؟</h2><button id="learner-cancel" class="btn btn-link" type="button">استكشف دلوقتي</button></div>
    <form id="learner-form">
        <fieldset id="learner-avatar-step" class="border-0 p-0 m-0">
            <legend class="visually-hidden">مين شبهك؟</legend>
            <div class="learner-avatar-choices my-3">
                <?php foreach ($learnerAvatars as $key => $avatar): ?>
                <label class="learner-choice"><input type="radio" name="learner_avatar" value="<?= htmlspecialchars($key) ?>"><span class="learner-choice__body"><span class="learner-avatar" data-avatar="<?= htmlspecialchars($key) ?>" aria-hidden="true"></span><strong><?= htmlspecialchars($avatar['label']) ?></strong></span></label>
                <?php endforeach; ?>
            </div>
            <button id="learner-next" type="button" class="btn btn-primary w-100">كمّل ←</button>
            <button id="learner-skip-avatar" type="button" class="btn btn-link w-100 mt-2">أختارها بعدين</button>
        </fieldset>
        <fieldset id="learner-stage-step" class="border-0 p-0 m-0" hidden>
            <legend class="visually-hidden">هنبدأ من أي مستوى؟</legend>
            <button id="learner-back" type="button" class="btn btn-link px-0 mb-2">→ رجوع</button>
            <div class="learner-stage-choices my-3">
                <?php foreach ($homeStages as $stage): ?>
                <label class="learner-choice"><input type="radio" name="learner_stage" value="<?= htmlspecialchars($stage['key']) ?>"><span class="learner-choice__body"><i class="<?= htmlspecialchars($stage['icon']) ?>" aria-hidden="true"></i><strong><?= htmlspecialchars($stage['level_label']) ?></strong></span></label>
                <?php endforeach; ?>
            </div>
            <button id="learner-confirm" type="submit" class="btn btn-primary w-100" disabled>ده مستواي · نبدأ الرحلة ←</button>
        </fieldset>
        <p id="learner-save-status" class="small home-muted mt-3 mb-0" role="status" aria-live="polite"></p>
    </form>
</section>
