<?php

// Render through pwa_render_legacy so cookie/session suppression is shared.
// Direct requests to this helper are not an additional public entry point.
if (empty($pwaRenderingPublicCopy)) {
    http_response_code(404);
    return;
}
require $_SERVER['DOCUMENT_ROOT'] . '/php/page-of-the-day-start.php';
$displayDate = date('Y') . '-' . $neededMonth . '-' . $neededDay;
$cards = [
    'La7n' => 'la7nEntry', 'La7nTa2amol' => 'la7nTa2amolEntry', 'Taqs' => 'taqsEntry',
    'Coptic' => 'copticEntry', 'Tari5' => 'tari5Entry', 'BibleSummary' => 'bibleSummaryEntry',
    'Cartoon' => 'cartoonEntry', 'Wa3za' => 'wa3zaEntry', 'Mola5as' => 'mola5asEntry',
    'GeneralInfo' => 'generalInfoEntry', 'A3iad' => 'a3iadEntry', 'AqwalAba2' => 'quoteEntry',
];
?>
<!doctype html><html lang="ar" dir="rtl"><head><title>صفحة اليوم</title></head><body><main>
<h1>صفحة اليوم</h1>
<p>المحتوى بتاريخ <time datetime="<?= pwa_escape($displayDate) ?>"><?= pwa_escape($displayDate) ?></time></p>
<?php if (isset($cards[$postOfTheDayType]) && !empty($rowEntry)): ?>
<section><h2>موضوع اليوم</h2>
<p><?= $postOfTheDayComment ?? '' ?></p>
<?php require $_SERVER['DOCUMENT_ROOT'] . '/cards/' . $cards[$postOfTheDayType] . '.php'; ?>
</section>
<?php elseif ($postOfTheDayType === 'Verse' && !empty($rowEntry)): ?>
<section><h2>موضوع اليوم</h2>
<?php $dailyVerse = $rowVerse; $rowVerse = $rowEntry;
require $_SERVER['DOCUMENT_ROOT'] . '/cards/verseEntry.php';
$rowVerse = $dailyVerse; ?>
</section>
<?php endif; ?>
<?php if (!empty($rowVerse)): ?>
<section><h2>آية اليوم</h2>
<?php require $_SERVER['DOCUMENT_ROOT'] . '/cards/verseEntry.php'; ?>
</section>
<?php endif; ?>
<?php if (!empty($rowSeneksar)): ?>
<section><h2>سنكسار اليوم</h2>
<?php require $_SERVER['DOCUMENT_ROOT'] . '/cards/seneksarEntry.php'; ?>
</section>
<?php endif; ?>
</main></body></html>
