<?php
declare(strict_types=1);
use MadrasetElShamamsa\Content\ContentAccess;
require_once __DIR__.'/../../php/content/ContentAccess.php';
$workflow = ContentAccess::page();
if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
ContentAccess::privateHeaders();
header('Content-Type: text/html; charset=utf-8');
require_once __DIR__.'/../../common/vite.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow,noarchive">
    <meta name="referrer" content="no-referrer">
    <title>إدارة المحتوى — مسودات خاصة</title>
    <?php vite_head_tags(); ?>
</head>
<body data-content-editor>
<header class="container py-3"><a href="/">مدرسة الشمامسة</a></header>
<main class="container pb-5">
    <h1 class="divider-new">إدارة المحتوى</h1>
    <p class="note note-info">مسودات ومعاينات خاصة. الصفحات العامة ما زالت تستخدم مصادرها الحالية. لا يوجد نشر أو إرسال لمحركات البحث من هذه الواجهة.</p>
    <p id="content-status" role="status" aria-live="polite">جارٍ التحقق من صلاحية التحرير…</p>
    <section class="card p-3 my-3" aria-label="اختيار المحتوى">
        <p id="content-role"></p>
        <div id="content-items" class="d-flex flex-wrap gap-2"></div>
        <button id="content-more" class="btn btn-outline-secondary mt-3" type="button" hidden>المزيد</button>
        <div class="d-flex flex-wrap gap-2 mt-3">
            <button id="content-new-article" class="btn btn-outline-primary" type="button" disabled>مسودة المقال التجريبي 47</button>
            <button id="content-new-hymn" class="btn btn-outline-primary" type="button" disabled>مسودة اللحن التجريبي 40</button>
        </div>
    </section>
    <form id="content-form" class="card p-3" hidden autocomplete="off">
        <p id="content-identity" class="note note-info" dir="auto"></p>
        <label class="form-label" for="content-title">العنوان</label>
        <input id="content-title" class="form-control mb-3" maxlength="500" required>
        <div id="content-metadata"></div>
        <h2 class="h4">المحتوى</h2>
        <p class="small">كل كتلة لها رابط ثابت. تعديل النص يحافظ على التنسيق والروابط؛ استخدم أدوات النص لإضافة التأكيد والروابط.</p>
        <div id="content-blocks"></div>
        <div class="d-flex flex-wrap gap-2 my-3">
            <label class="form-label" for="content-block-type">كتلة جديدة</label>
            <select id="content-block-type" class="form-select w-auto">
                <option value="heading">عنوان قسم</option><option value="prose">نص</option>
                <option value="callout">ملاحظة</option><option value="media">صورة / صوت</option>
                <option value="passage">مقطع لحن متكامل</option>
            </select>
            <button id="content-add-block" class="btn btn-outline-primary" type="button">إضافة كتلة</button>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button id="content-save" class="btn btn-primary" type="submit">حفظ مسودة جديدة</button>
            <a id="content-preview" class="btn btn-outline-primary" target="_blank" rel="noreferrer noopener" hidden>معاينة النسخة المحفوظة</a>
            <button id="content-reload" class="btn btn-outline-secondary" type="button">إعادة تحميل أحدث نسخة</button>
            <button id="content-submit" class="btn btn-outline-primary" type="button" hidden>إرسال للمراجعة</button>
            <button id="content-approve" class="btn btn-outline-success" type="button" hidden>اعتماد النسخة</button>
        </div>
        <div id="content-override" class="my-3" hidden>
            <label class="form-label" for="content-override-reason">سبب تجاوز فصل المؤلف عن المراجع (للمسؤول عند الحاجة)</label>
            <input id="content-override-reason" class="form-control" maxlength="2000">
        </div>
        <h2 class="h4 mt-4">النسخ السابقة</h2>
        <p>فتح نسخة سابقة للمعاينة لا يستبدل المسودة. الاستعادة تنشئ مسودة جديدة تحتاج مراجعة.</p>
        <div id="content-history" class="d-flex flex-column gap-2"></div>
        <h2 class="h4 mt-4">سجل الإجراءات وحالة التسليم</h2>
        <pre id="content-audit" class="text-wrap" dir="auto"></pre>
    </form>
</main>
<?php require __DIR__.'/../../common/script-includes.php'; ?>
</body>
</html>
