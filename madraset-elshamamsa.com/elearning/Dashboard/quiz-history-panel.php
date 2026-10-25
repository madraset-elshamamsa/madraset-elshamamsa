<section id="my-quizzes" class="mb-5" aria-labelledby="el-quizzes-title" hidden>
    <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-2 mb-3">
        <h3 id="el-quizzes-title" class="h6 mb-0">اختار اختبارك</h3>
        <p id="el-quizzes-summary" class="small mb-0"></p>
    </div>
    <p class="small home-muted mb-3">اختار مستواك، وجرّب اللي اتعلّمته على مهلك.</p>
    <p id="el-quizzes-status" role="status" aria-live="polite">بنحمّل نتائجك...</p>
    <div id="el-quizzes-overview">
        <?php $quizStages = require __DIR__ . '/../journeys/learning-stages.php'; $quizSubjects=['taqs'=>'طقس','al7an'=>'ألحان','coptic'=>'قبطي']; ?>
        <p class="small home-muted mb-2">المستوى</p>
        <nav id="el-quiz-stages" class="nav nav-pills gap-2 mb-3" role="tablist" aria-label="مستويات الاختبارات">
            <?php foreach ($quizStages as $stage): ?><button id="quiz-tab-<?= $stage['key'] ?>" class="nav-link px-3 py-2" type="button" role="tab" aria-label="<?= $stage['level_label'] ?>" aria-selected="false" tabindex="-1" aria-controls="quiz-stage-<?= $stage['key'] ?>" data-quiz-stage="<?= $stage['key'] ?>"><?= $stage['short_level_label'] ?></button><?php endforeach; ?>
        </nav>
        <div class="d-flex flex-wrap gap-3 small home-muted mb-3" aria-label="معنى حالة الاختبار"><span>✅ اجتزته</span><span>✖️ حاول تاني</span><span>➖ لم تبدأ</span></div>
        <p class="home-quiz-swipe small home-muted mb-2">اسحب بين المواد ←</p>
        <?php foreach ($quizStages as $stage): ?>
            <section id="quiz-stage-<?= $stage['key'] ?>" class="home-quiz-stage" role="tabpanel" aria-labelledby="quiz-tab-<?= $stage['key'] ?>" tabindex="0" hidden>
                <div class="home-quiz-scroll" tabindex="0" role="region" aria-label="اختبارات المواد — <?= $stage['level_label'] ?>">
                    <div class="home-quiz-columns">
                        <?php foreach ($quizSubjects as $school=>$label): ?>
                            <section class="home-quiz-column card p-3" data-subject="<?= $school ?>" aria-labelledby="quiz-heading-<?= $stage['key'].'-'.$school ?>">
                                <h4 id="quiz-heading-<?= $stage['key'].'-'.$school ?>" class="h6 fw-bold pb-3 mb-0 border-bottom"><?php if ($school==='coptic'): ?><span class="home-coptic-letter me-2" aria-hidden="true">Ϯ</span><?php else: ?><i class="fas <?= $school==='taqs'?'fa-church':'fa-music' ?> me-2" aria-hidden="true"></i><?php endif; ?><?= $label ?></h4>
                                <ul id="quiz-list-<?= $stage['key'].'-'.$school ?>" class="list-unstyled mb-0"></ul>
                                <p id="quiz-empty-<?= $stage['key'].'-'.$school ?>" class="small home-muted py-4 mb-0">لسه مفيش اختبارات هنا.</p>
                            </section>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php endforeach; ?>
        <details id="el-quiz-archive" class="mt-4"><summary class="small home-muted py-2">اختبارات أخرى وسابقة</summary><p id="el-quiz-archive-status" class="small mt-2" role="status" aria-live="polite"></p><ul id="el-quiz-archive-list" class="list-unstyled mb-0"></ul><button id="el-quiz-archive-more" type="button" class="btn btn-outline-primary mt-2" hidden>نتائج سابقة أكتر</button><button id="el-quiz-archive-retry" type="button" class="btn btn-outline-primary mt-2" hidden>حاول تاني</button></details>
    </div>
    <div id="el-quiz-detail" hidden></div>
    <button id="el-quizzes-more" type="button" class="btn btn-outline-primary btn-lg mt-3" hidden>اختبارات أكتر</button>
    <button id="el-quizzes-retry" type="button" class="btn btn-outline-primary btn-lg mt-3" hidden>حاول تاني</button>
</section>
