<?php
/** Reviewed practice data; independent of published lesson content and LMS scores. */
function elearning_coptic_writing_activity(int $lessonId): ?array
{
    if ($lessonId !== 1052) {
        return null;
    }
    return [
        'id' => 'invocation-1052-v1',
        'translation' => 'باسم الآب والابن والروح القدس، إله واحد، آمين.',
        // Each word contains [Coptic segment, Arabic anatomy] pairs.
        'phrases' => [
            [
                [['Ϧⲉⲛ', 'بـ']],
                [['ⲫ̀', 'ال'], ['ⲣⲁⲛ', 'اسم']],
                [['ⲙ̀', 'لـ / الخاص بـ'], ['ⲫ̀', 'ال'], ['ⲓⲱⲧ', 'آب']],
            ],
            [[['ⲛⲉⲙ', 'و']], [['ⲡ̀', 'ال'], ['ϣⲏⲣⲓ', 'ابن']]],
            [[['ⲛⲉⲙ', 'و']], [['ⲡⲓ', 'ال'], ['ⲡ̀ⲛⲉⲩⲙⲁ', 'روح']], [['ⲉⲑⲟⲩⲁⲃ', 'القدس']]],
            [[['ⲟⲩⲛⲟⲩϯ', 'إله']], [['ⲛ̀ⲟⲩⲱⲧ', 'واحد']], [['ⲁⲙⲏⲛ', 'آمين']]],
        ],
    ];
}

function elearning_render_coptic_writing(array $activity): void
{
    ?>
    <section id="el-writing-panel" class="el-writing mb-5" role="region" aria-labelledby="el-writing-tab" tabindex="-1" hidden data-coptic-writing>
        <h2 class="h3" tabindex="-1">اكتب الجملة بالقبطي</h2>
        <p class="lead" data-writing-translation></p>
        <div class="d-flex flex-wrap gap-3 align-items-center mb-3">
            <p class="mb-0" data-writing-progress></p>
            <button type="button" class="btn btn-outline-secondary" data-writing-restart>ابدأ من جديد</button>
        </div>
        <div data-writing-phrases aria-label="أماكن حروف الجملة وتحليلها بالعربي"></div>
        <p class="mt-3 mb-2" data-writing-feedback role="status" aria-live="polite" aria-atomic="true"></p>
        <div class="alert alert-warning" data-writing-word-note hidden></div>
        <section class="card shadow-0 border mb-3" data-writing-summary hidden aria-labelledby="el-writing-summary-title">
            <div class="card-body">
                <h3 class="h5" id="el-writing-summary-title" tabindex="-1">أحسنت! كتبت الجملة كلها 🎉</h3>
                <p data-writing-result></p>
                <div data-writing-missing></div>
            </div>
        </section>
        <a class="btn btn-outline-primary mb-3" href="#el-writing-lesson-panel" data-writing-stage="lesson" hidden>أرجع للدرس</a>
        <div class="el-writing__confetti" data-writing-confetti aria-hidden="true"></div>
        <div class="el-writing__keyboard card shadow-0 border" data-writing-keyboard hidden></div>
        <script type="application/json" data-writing-definition><?php
            echo json_encode($activity, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR);
        ?></script>
    </section>
    <?php
}
