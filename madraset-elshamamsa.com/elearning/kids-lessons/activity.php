<?php
/**
 * Kids lesson journey (Taqs KG, course 113).
 *
 * Renders a reviewed lesson material file as an interactive journey plus a
 * "مراجعة الدرس" review that is recorded as the lesson quiz for enrolled learners. The canonical lesson fragment is not
 * modified; reader.php shows it below this activity.
 *
 * Expects $kidsLessonMaterialFile (absolute path to an allowlisted JSON file).
 */
if (empty($kidsLessonMaterialFile) || !is_file($kidsLessonMaterialFile)) {
    return;
}
$kidsLessonMaterial = json_decode((string) file_get_contents($kidsLessonMaterialFile), true, 64, JSON_THROW_ON_ERROR);
$kidsLessonJson = json_encode(
    $kidsLessonMaterial,
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
);
$kidsEscape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
<link rel="stylesheet" href="/elearning/css/elearning-kids-lesson.css?v=7">
<link rel="stylesheet" href="/elearning/css/elearning-kids-sequence.css?v=3">
<link rel="stylesheet" href="/elearning/css/elearning-kids-focus.css?v=1">
<link rel="stylesheet" href="/elearning/css/elearning-kids-stations.css?v=1">
<link rel="stylesheet" href="/elearning/css/elearning-kids-diagram.css?v=1">
<section id="el-kids-lesson" class="el-kids" dir="rtl" aria-label="<?= $kidsEscape($kidsLessonMaterial['title'] ?? 'الدرس') ?>">
    <div class="el-kids__tiles" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span><span></span></div>
    <div class="el-kids__sparkles" aria-hidden="true"></div>
    <nav class="el-kids__tabs" role="tablist" aria-label="أجزاء الدرس">
        <button type="button" class="el-kids__tab" role="tab" aria-selected="true" data-kids-view="learn">📖 يلا نتعلم</button>
        <button type="button" class="el-kids__tab" role="tab" aria-selected="false" data-kids-view="review">🎉 مراجعة الدرس</button>
    </nav>
    <div class="el-kids__stage" data-kids-root>
        <noscript><p class="el-kids__card">محتاج تشغّل JavaScript عشان تلعب الدرس. نص الدرس كامل تحت.</p></noscript>
    </div>
    <script type="application/json" id="el-kids-lesson-data"><?= $kidsLessonJson ?></script>
</section>
<script src="/elearning/js/elearning-kids-lesson.js?v=12" defer></script>
<script src="/elearning/js/elearning-kids-focus.js?v=1" defer></script>
