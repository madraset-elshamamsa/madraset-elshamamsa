<?php
declare(strict_types=1);
use MadrasetElShamamsa\Content\{ContentAccess,ContentSchema,ContentException,ContentRenderer};
require_once __DIR__.'/../../php/content/ContentAccess.php';
$workflow = ContentAccess::page();
try {
    ContentSchema::fields($_GET, ['itemId','revisionId'], ['format']);
    if (isset($_GET['format']) && $_GET['format'] !== 'upgrade') throw new ContentException('Unsupported preview format', 422);
    $id = ContentSchema::id($_GET['itemId']);
    if (!is_string($_GET['revisionId']) || !preg_match('/^[1-9][0-9]{0,9}$/D', $_GET['revisionId']) || (int)$_GET['revisionId'] > 2147483647) {
        throw new ContentException('Invalid revision ID', 422);
    }
    $view = $workflow->read($id, (int)$_GET['revisionId']);
    $contentPreviewDocument = $view['revision']['document'];
    if (($_GET['format'] ?? '') === 'upgrade') {
        // Read-only preparation. A subsequent ordinary draft save is the only write.
        if ($view['revision']['id'] !== $view['item']['head_revision_id']) throw new ContentException('Revision is no longer the editing head', 409);
        require_once __DIR__.'/../../php/content/ContentDocumentAdapter.php';
        $document = \MadrasetElShamamsa\Content\ContentDocumentAdapter::upgrade($contentPreviewDocument);
        if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
        ContentAccess::privateHeaders();
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['document'=>$document,'expectedVersion'=>$view['item']['version'],'revisionId'=>$view['revision']['id']], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        exit;
    }
    require_once __DIR__.'/../../php/content/ContentRenderer.php';
} catch (Throwable $error) {
    ContentAccess::failPage($error);
}
if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
ContentAccess::privateHeaders();
header('Content-Type: text/html; charset=utf-8');
require_once __DIR__.'/../../common/vite.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow,noarchive"><meta name="referrer" content="no-referrer">
    <title>معاينة خاصة — <?= ContentRenderer::escape($contentPreviewDocument['title']) ?></title>
    <?php vite_head_tags(); ?>
</head>
<body data-content-preview>
<header class="container py-3"><a href="/manage/content/">إدارة المحتوى</a></header>
<main class="container pb-5">
    <p class="note note-warning">معاينة خاصة للنسخة <?= (int)$view['revision']['id'] ?> — <?= ContentRenderer::escape($view['revision']['status']) ?>. ليست الصفحة العامة.</p>
    <h1 class="divider-new"><?= ContentRenderer::escape($contentPreviewDocument['title']) ?></h1>
    <?php if (isset($contentPreviewDocument['metadata']['summary'])): ?>
        <p class="lead"><?= ContentRenderer::escape($contentPreviewDocument['metadata']['summary']) ?></p>
    <?php endif; ?>
    <?php if (isset($contentPreviewDocument['metadata']['imageUrl'])): ?>
        <img class="img-fluid my-3" src="<?= ContentRenderer::escape($contentPreviewDocument['metadata']['imageUrl']) ?>" alt="<?= ContentRenderer::escape($contentPreviewDocument['title']) ?>" loading="lazy">
    <?php endif; ?>
    <dl class="card p-3">
    <?php foreach ($contentPreviewDocument['metadata'] as $key=>$value): ?>
        <?php if ($key === 'source') continue; ?>
        <dt><?= ContentRenderer::escape(['authors'=>$contentPreviewDocument['schemaVersion'] === 2 && $contentPreviewDocument['type'] === 'article' ? 'مؤلفو الملخص' : 'المؤلفون','speakers'=>'المتحدثون / مصدر الوعظة','library'=>'المكتبة','topics'=>'الموضوعات','sourceDate'=>'التاريخ الوارد بالمصدر — ليس تاريخ نشر مؤكداً','source'=>'المصدر','summary'=>'الملخص','imageUrl'=>'رابط الصورة','keywords'=>'الكلمات المفتاحية'][$key] ?? $key) ?></dt>
        <dd dir="auto"><?= ContentRenderer::escape(is_array($value) ? implode('، ', $value) : $value) ?></dd>
    <?php endforeach; ?>
    </dl>
    <details class="card p-3 mb-3" data-preview-provenance>
        <summary class="h6 mb-0">مصادر وبيانات المراجعة</summary>
        <dl class="mt-3 mb-0">
            <dt>المصدر</dt>
            <dd class="mb-0" dir="auto"><?= ContentRenderer::escape($contentPreviewDocument['metadata']['source']) ?></dd>
        </dl>
    </details>
    <p dir="ltr"><?= ContentRenderer::escape($contentPreviewDocument['url']) ?> · <?= ContentRenderer::escape($contentPreviewDocument['id']) ?></p>
    <div class="card p-3 my-3">
    <?php if ($contentPreviewDocument['type'] === 'article'): ?>
        <?php require __DIR__.'/../../articles/wa3zat/wa3zaGeneration/wa3za-outline.php'; ?>
        <?php require __DIR__.'/../../articles/wa3zat/wa3zaGeneration/wa3za-body.php'; ?>
    <?php else: ?>
        <fieldset class="d-flex flex-wrap gap-3 mb-3"><legend class="h5">لغات العرض</legend>
        <?php foreach (['arabic'=>'العربية','pronunciation'=>'النطق','coptic'=>'القبطية'] as $language=>$label): ?>
            <label class="form-check"><input class="form-check-input" type="checkbox" data-preview-language="<?= $language ?>" checked> <?= $label ?></label>
        <?php endforeach; ?>
        </fieldset>
        <?php require __DIR__.'/../../al7an/la7nGeneration/la7n-text-only.php'; ?>
    <?php endif; ?>
    </div>
</main>
<?php require __DIR__.'/../../common/script-includes.php'; ?>
</body>
</html>
