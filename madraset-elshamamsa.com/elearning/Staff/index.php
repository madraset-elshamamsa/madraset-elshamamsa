<?php
// No private roster or account data is embedded in this cacheable page shell.
$pageTitle='متابعة الفصل | المدرسة الإلكترونية';
$libraryContainer=''; $pageShortTitle='متابعة الفصل';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <?php require $_SERVER['DOCUMENT_ROOT'].'/common/head-includes.php'; ?>
    <title><?php echo $pageTitle; ?></title>
    <meta name="robots" content="noindex, nofollow">
</head>
<body>
<header><?php require $_SERVER['DOCUMENT_ROOT'].'/common/top-navbar.php'; ?></header>
<main class="container my-4 mb-5" id="el-staff-app">
    <?php require $_SERVER['DOCUMENT_ROOT'].'/common/breadcrumb.php'; ?>
    <h1 class="h3 mb-3">متابعة الفصل</h1>
    <p>قائمة الفصل كاملة ونتائج اختبارات الدروس خلال السنة الدراسية. النتائج للمتابعة والتعلّم، وليست درجات سنوية رسمية.</p>
    <p id="staff-status" role="status" aria-live="polite">بنحمّل الفصول المتاحة لك...</p>
    <button id="staff-retry" class="btn btn-outline-primary btn-lg mb-3" type="button" hidden>حاول التحميل تاني</button>
    <noscript><p>فعّل JavaScript لعرض قائمة الفصل والتقارير.</p></noscript>
    <div id="staff-content" hidden>
        <section aria-labelledby="staff-scope-title" class="mb-4">
            <h2 id="staff-scope-title" class="h5">اختر السنة والفصل</h2>
            <div class="row g-3">
                <div class="col-12 col-md-4"><label for="staff-year" class="form-label">السنة الدراسية</label><select id="staff-year" class="form-select form-select-lg"></select></div>
                <div class="col-12 col-md-4"><label for="staff-class" class="form-label">الفصل</label><select id="staff-class" class="form-select form-select-lg"></select></div>
                <div class="col-12 col-md-4"><label for="staff-quiz" class="form-label">الدرس والاختبار</label><select id="staff-quiz" class="form-select form-select-lg"></select></div>
            </div>
            <p id="staff-boundaries" class="mt-3 mb-2"></p>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" id="staff-report-button" class="btn btn-primary btn-lg">عرض تقرير الفصل</button>
                <button type="button" id="staff-roster-button" class="btn btn-outline-primary btn-lg">إدارة قائمة الطلاب</button>
            </div>
        </section>
        <section id="staff-report" class="mb-4" aria-labelledby="staff-report-title" hidden>
            <h2 id="staff-report-title" class="h4" tabindex="-1">تقرير الفصل</h2>
            <p id="staff-report-summary"></p>
            <p>أول وأفضل نتيجة وعدد المحاولات وتاريخ آخر تسليم تخص السنة المختارة. المحاولات المستخدمة والمتبقية تخص الحساب والاختبار طوال الوقت.</p>
            <div id="staff-report-cards" class="d-md-none"></div>
            <div class="table-responsive d-none d-md-block" tabindex="0" role="region" aria-label="نتائج طلاب الفصل">
                <table class="table align-middle"><caption class="visually-hidden">كل طلاب الفصل، بما فيهم الطلاب غير المرتبطين بحساب</caption><thead><tr>
                    <th scope="col">الطالب</th><th scope="col">الحالة</th><th scope="col">أول نتيجة</th><th scope="col">أفضل نتيجة</th><th scope="col">محاولات السنة</th><th scope="col">آخر تسليم</th><th scope="col">المستخدمة / المتبقية طوال الوقت</th><th scope="col">التفاصيل</th>
                </tr></thead><tbody id="staff-report-rows"></tbody></table>
            </div>
            <button id="staff-report-more" class="btn btn-outline-primary btn-lg mb-3" type="button" hidden>طلاب أكتر</button>
            <details id="staff-questions"><summary class="fw-bold py-3">ملخص إجابات الأسئلة</summary>
                <p>أول محاولة في السنة لكل طالب مرتبط بحساب. الطلاب غير المرتبطين أو الذين لم يسلّموا لا يدخلون في العدد. النسخ المختلفة تظهر منفصلة.</p>
                <button id="staff-questions-load" class="btn btn-outline-primary btn-lg mb-3" type="button">تحميل ملخص الأسئلة</button>
                <div id="staff-questions-body"></div>
            </details>
            <div id="staff-student" class="mt-4"></div>
        </section>
        <section id="staff-roster" class="mb-4" aria-labelledby="staff-roster-title" hidden>
            <h2 id="staff-roster-title" class="h4" tabindex="-1">قائمة الطلاب وربط الحسابات</h2>
            <p>استخدم رقم الحساب الذي يقدّمه الطالب. راجع الاسم المعروض قبل تأكيد الربط. تصحيح الربط يغيّر التقرير فقط؛ المحاولات تظل ملك صاحب الحساب.</p>
            <form id="staff-add-student" class="row g-3 align-items-end mb-4">
                <div class="col-12 col-md-8"><label for="staff-new-name" class="form-label">اسم الطالب في قائمة الفصل</label><input id="staff-new-name" name="name" class="form-control form-control-lg" maxlength="200" required></div>
                <div class="col-12 col-md-4"><button class="btn btn-primary btn-lg" type="submit">إضافة طالب</button></div>
            </form>
            <div id="staff-roster-rows"></div>
            <button id="staff-roster-more" class="btn btn-outline-primary btn-lg" type="button" hidden>طلاب أكتر</button>
        </section>
        <section id="staff-coordinator" class="mb-4" aria-labelledby="staff-coordinator-title" hidden>
            <h2 id="staff-coordinator-title" class="h4">إدارة المنسّق</h2>
            <p>الصلاحيات تُمنح لحساب محدد، ثم تُحدّد الفصول المسموح بها. حساب المنسّق يُجهّز بواسطة مسؤول الموقع.</p>
            <details class="mb-3"><summary class="fw-bold py-3">السنوات والفصول والمناهج</summary>
                <form id="staff-add-year" class="row g-3 mb-4">
                    <div class="col-12"><label for="staff-year-label" class="form-label">اسم السنة الدراسية</label><input id="staff-year-label" name="label" class="form-control" maxlength="200" required></div>
                    <div class="col-12 col-md-6"><label for="staff-year-start" class="form-label">أول يوم مشمول</label><input id="staff-year-start" name="starts_on" type="date" class="form-control" min="2000-01-01" max="2100-12-31" required></div>
                    <div class="col-12 col-md-6"><label for="staff-year-end" class="form-label">أول يوم غير مشمول في نهاية السنة</label><input id="staff-year-end" name="ends_before" type="date" class="form-control" min="2000-01-01" max="2100-12-31" required></div>
                    <div class="col-12"><p>التواريخ بتوقيت القاهرة، وتظل ثابتة بعد إنشاء السنة.</p><button class="btn btn-primary btn-lg" type="submit">إنشاء السنة</button></div>
                </form>
                <form id="staff-add-class" class="row g-3 mb-4">
                    <div class="col-12 col-md-6"><label for="staff-create-year" class="form-label">السنة الدراسية</label><select id="staff-create-year" name="academic_year_id" class="form-select" required></select></div>
                    <div class="col-12 col-md-6"><label for="staff-class-name" class="form-label">اسم الفصل</label><input id="staff-class-name" name="name" class="form-control" maxlength="200" required></div>
                    <div class="col-12"><button class="btn btn-primary btn-lg" type="submit">إنشاء الفصل</button></div>
                </form>
                <form id="staff-add-course" class="row g-3 mb-4">
                    <div class="col-12"><p>إضافة منهج للفصل المختار أعلاه. المناهج المضافة تبقى ضمن نطاق التقرير.</p><label for="staff-course" class="form-label">المنهج</label><select id="staff-course" name="course_id" class="form-select" required></select></div>
                    <div class="col-12"><button class="btn btn-outline-primary btn-lg" type="submit">إضافة المنهج للفصل</button></div>
                </form>
            </details>
            <details><summary class="fw-bold py-3">صلاحيات المدرّسين والفصول</summary>
                <form id="staff-teacher-form" class="row g-3 mb-4">
                    <div class="col-12 col-md-6"><label for="staff-teacher-id" class="form-label">رقم حساب المدرّس</label><input id="staff-teacher-id" name="account_id" class="form-control" type="number" min="1" max="2147483647" required></div>
                    <div class="col-12 col-md-6"><label for="staff-teacher-active" class="form-label">صلاحية المدرّس</label><select id="staff-teacher-active" name="active" class="form-select"><option value="true">منح / تفعيل</option><option value="false">إلغاء</option></select></div>
                    <div class="col-12"><button class="btn btn-primary btn-lg" type="submit">حفظ صلاحية المدرّس</button></div>
                </form>
                <form id="staff-assignment-form" class="row g-3 mb-4">
                    <div class="col-12 col-md-6"><label for="staff-assignment-id" class="form-label">المدرّس</label><select id="staff-assignment-id" name="account_id" class="form-select" required></select></div>
                    <div class="col-12 col-md-6"><label for="staff-assignment-active" class="form-label">الوصول للفصل المختار أعلاه</label><select id="staff-assignment-active" name="active" class="form-select"><option value="true">منح</option><option value="false">إلغاء</option></select></div>
                    <div class="col-12"><button class="btn btn-outline-primary btn-lg" type="submit">حفظ صلاحية الفصل</button></div>
                </form>
                <div id="staff-grants"></div>
            </details>
        </section>
    </div>
</main>
<?php require $_SERVER['DOCUMENT_ROOT'].'/common/footer.php'; ?>
<?php require $_SERVER['DOCUMENT_ROOT'].'/common/script-includes.php'; ?>
<script src="/elearning/js/elearning-staff.js?v=1"></script>
</body>
</html>
