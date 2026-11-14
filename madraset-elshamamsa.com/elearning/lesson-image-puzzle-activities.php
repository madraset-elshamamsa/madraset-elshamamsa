<?php
/** Optional A14 exercises for the two reviewed lesson bindings. */
function elearning_lesson_image_puzzle(int $lessonId, array $lesson, string $content): ?array
{
    $lessons = [
        1003 => [
            'course' => 'coptic-primary-1-2', 'slug' => 'letters', 'columns' => 2,
            'image' => '9edd8173b757b3545cf565f3708f23901947b448c1331c718b5c7ce4665fa453.jpeg', 'coptic' => true,
            'alt' => 'واجهة كنيسة ببرج طويل يعلوه صليب.',
            'question' => 'أنهي كلمة معناها كنيسة؟',
            'answers' => ['ⲃⲁⲕⲓ', 'ⲉⲕⲕⲗⲏⲥⲓⲁ'], 'correct' => 1,
        ],
        1068 => [
            'course' => 'taqs-primary-3-4', 'slug' => 'offering-bread', 'columns' => 3,
            'image' => '192b0987c948e09753e3c4889e65b3c0719fdfa6c86e962a5d3a9fbedb3f9c82.jpeg', 'coptic' => false,
            'alt' => 'ختم القربانة فيه صليب كبير في النص وحواليه ١٢ صليب صغير.',
            'question' => 'الصليب الكبير في النص بيرمز لمين؟',
            'answers' => ['السيد المسيح', 'الاثني عشر رسولًا'], 'correct' => 0,
        ],
    ];

    $activity = $lessons[$lessonId] ?? null;
    if ($activity === null || trim(strip_tags($content)) === '') {
        return null;
    }
    $course = $activity['course'];
    $school = $activity['coptic'] ? 'coptic' : 'taqs';
    $path = "elearning/{$course}/{$course}-{$activity['slug']}.html";
    if (($lesson['school_url'] ?? '') !== $school
        || ($lesson['course_url'] ?? '') !== $course
        || ($lesson['content_path'] ?? '') !== $path) {
        return null;
    }
    return $activity;
}

function elearning_render_lesson_image_puzzle(int $id, array $lesson, bool $lettersFrame = false): void
{
    $escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $src = 'https://assets.madraset-elshamamsa.com/content/elearning/assets/' . $lesson['image'];
    ?>
    <section id="lesson-image-puzzle" class="a14 el-lesson-content mb-5 d-print-none<?= $lettersFrame ? ' a14-letters-frame' : '' ?>" role="region"
             aria-labelledby="a14-try-tab" tabindex="-1" data-a14 data-columns="<?= $lesson['columns'] ?>">
        <h2 class="h4">ركّب صورة الدرس</h2>
        <p class="small text-body-secondary">تدريب اختياري من غير درجات.</p>
        <figure class="a14-picture mb-3">
            <img class="img-fluid rounded border" data-a14-image src="<?= $escape($src) ?>" loading="lazy" alt="<?= $escape($lesson['alt']) ?>" draggable="false">
        </figure>
        <p class="note note-warning" data-a14-image-error role="status" hidden>الصورة مش متاحة دلوقتي. ممكن تقرأ وصفها تحت.</p>
        <button type="button" class="btn btn-primary mb-3" data-a14-start hidden>ابدأ التركيب</button>
        <div data-a14-game hidden>
            <h3 class="h5" data-a14-instruction tabindex="-1">ركّب الصورة</h3>
            <p class="small">اسحب القطعة، أو اختارها وبعد كده اختار مكانها.</p>
            <details class="mb-3">
                <summary>الصورة المرجعية</summary>
                <img class="a14-picture img-fluid rounded border mt-2" src="<?= $escape($src) ?>" loading="lazy" alt="<?= $escape($lesson['alt']) ?>" draggable="false">
            </details>
            <div class="a14-game-layout">
                <div>
                    <h4 class="h6" id="a14-bank-<?= $id ?>">القطع</h4>
                    <div class="a14-bank" role="group" aria-labelledby="a14-bank-<?= $id ?>" data-a14-bank></div>
                </div>
                <div>
                    <h4 class="h6" id="a14-board-<?= $id ?>">الصورة</h4>
                    <div class="a14-board rounded" role="group" aria-labelledby="a14-board-<?= $id ?>" data-a14-board></div>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2 mt-3">
                <button type="button" class="btn btn-outline-primary" data-a14-hint>تلميح</button>
                <button type="button" class="btn btn-outline-primary" data-a14-reveal>شوف الصورة كاملة</button>
            </div>
            <p class="mt-2 mb-0" data-a14-feedback role="status" aria-live="polite"></p>
        </div>
        <div class="alert alert-success mb-3" role="alert" data-a14-celebration hidden></div>
        <div class="border rounded p-3 mb-3" data-a14-question hidden>
            <p class="small text-body-secondary mb-2" data-a14-outcome></p>
            <h3 class="h5" id="a14-question-<?= $id ?>" tabindex="-1"><?= $escape($lesson['question']) ?></h3>
            <div class="d-flex flex-wrap gap-2" role="group" aria-labelledby="a14-question-<?= $id ?>">
                <?php foreach ($lesson['answers'] as $index => $answer): ?>
                    <button type="button" class="btn btn-outline-primary" data-a14-answer<?= $index === $lesson['correct'] ? ' data-correct' : '' ?>>
                        <?php if ($lesson['coptic']): ?><bdi lang="cop" dir="ltr"><?= $escape($answer) ?></bdi><?php else: ?><?= $escape($answer) ?><?php endif; ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <p class="mt-2 mb-0" data-a14-answer-feedback role="status" aria-live="polite"></p>
        </div>
        <button type="button" class="btn btn-outline-secondary mt-3" data-a14-reset hidden>ابدأ من جديد</button>
        <details class="mt-3" data-a14-teaching>
            <summary>وصف الصورة والشرح</summary>
            <p class="mt-2 mb-1"><?= $escape($lesson['alt']) ?></p>
            <p class="mb-0" data-a14-explanation><?php if ($lesson['coptic']): ?><bdi lang="cop" dir="ltr">ⲉⲕⲕⲗⲏⲥⲓⲁ</bdi> معناها كنيسة، و<bdi lang="cop" dir="ltr">ⲃⲁⲕⲓ</bdi> معناها مدينة.<?php else: ?>الصليب الكبير في النص بيرمز للسيد المسيح، والـ١٢ صليب الصغيرين بيرمزوا للاثني عشر رسولًا.<?php endif; ?></p>
        </details>
    </section>
    <?php
}
