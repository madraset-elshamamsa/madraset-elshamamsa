<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/security.php';
// No private roster or account data is embedded in this cacheable page shell.
$pageTitle = 'متابعة الطلاب | المدرسة الإلكترونية';
$libraryContainer = '';
$pageShortTitle = 'متابعة الطلاب';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="/elearning/css/elearning-staff.css?v=2">
    <meta name="robots" content="noindex, nofollow">
</head>

<body>
    <header><?php require $_SERVER['DOCUMENT_ROOT'] . '/common/top-navbar.php'; ?></header>
    <main>
        <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/breadcrumb.php'; ?>
        <div class="container mt-2 mb-5" id="el-staff-app">
            <p class="text-body-secondary small mb-1">مساحة الخادم</p>
            <h1 class="h2 fw-bold mb-2">متابعة الطلاب</h1>
            <p class="text-body-secondary">كل طالب، وخطوته الجاية.</p>
            <p>نتائج الاختبارات للمتابعة والتعلّم، وليست درجات سنوية رسمية.</p>
            <p id="staff-status" role="status" aria-live="polite">بنحمّل الفصول المتاحة لك...</p>
            <button id="staff-retry" class="btn btn-outline-primary btn-lg mb-3" type="button" hidden>حاول التحميل
                تاني</button>
            <noscript>
                <p>فعّل JavaScript لعرض قائمة الفصل والتقارير.</p>
            </noscript>
            <div id="staff-content" hidden>
                <p id="staff-role" class="note note-info"></p>
                <div id="staff-preview-control" class="form-check mb-3" hidden>
                    <input id="staff-teacher-preview" class="form-check-input" type="checkbox">
                    <label for="staff-teacher-preview" class="form-check-label">عرض واجهة المدرّس بحسابي الحالي</label>
                </div>
                <section class="card p-3 p-md-4 mb-4" aria-labelledby="staff-enrolled-heading">
<h2 id="staff-enrolled-heading" class="h4 fw-bold">طلاب المنهج</h2>
<div class="row g-3 mb-3">
<div class="col-12 col-md-4"><label class="form-label" for="staff-enrolled-course">المنهج</label><select id="staff-enrolled-course" class="form-select form-select-lg"></select></div>
<div class="col-12 col-md-4"><label class="form-label" for="staff-enrolled-class">السنة الدراسية</label><select id="staff-enrolled-class" class="form-select form-select-lg" disabled></select></div>
<div class="col-12 col-md-4"><label class="form-label" for="staff-enrolled-quiz">الدرس</label><select id="staff-enrolled-quiz" class="form-select form-select-lg" disabled></select></div>
<div class="col-12 col-md-8"><label class="form-label" for="staff-enrolled-search">ابحث عن طالب</label><input id="staff-enrolled-search" type="search" class="form-control form-control-lg" placeholder="ابحث عن طالب" maxlength="100"></div>
<div class="col-12 col-md-4"><label class="form-label" for="staff-enrolled-admission">الفصل</label><select id="staff-enrolled-admission" class="form-select form-select-lg"><option value="all">كل الطلاب</option><option value="admitted">في الفصل</option><option value="not_admitted">خارج الفصل</option></select></div>
</div>
<p id="staff-enrolled-status" role="status" aria-live="polite">اختر المنهج والسنة الدراسية.</p>
<div class="table-responsive staff-enrolled-scroll" tabindex="0" role="region" aria-label="طلاب المنهج ونتائج الدرس">
<table class="table align-middle staff-enrolled-table"><caption class="visually-hidden">طلاب المنهج ونتائج الدرس المختار</caption><thead><tr><th scope="col">الطالب</th><th scope="col">الفصل</th><th scope="col">أول نتيجة</th><th scope="col">أفضل نتيجة</th><th scope="col">المحاولات</th><th scope="col">التفاصيل</th></tr></thead><tbody id="staff-enrolled-rows"></tbody></table></div>
<button id="staff-enrolled-more" class="btn btn-outline-primary mt-3" type="button" hidden>طلاب أكثر</button>
<details id="staff-enrolled-questions" class="mt-3"><summary class="fw-bold py-3">ملخص إجابات الأسئلة</summary><p class="small">حسب أول محاولة</p><button id="staff-enrolled-question-load" class="btn btn-outline-primary" type="button" disabled>عرض الملخص</button><div id="staff-enrolled-question-body" class="mt-3"></div></details>
<div id="staff-enrolled-student" class="mt-4"></div>
</section>
<details id="staff-tools" hidden class="mb-4"><summary class="fw-bold py-3">إعداد الفصل والتقارير السابقة</summary><nav class="d-flex flex-wrap gap-2 mb-4" aria-label="نوع المتابعة">
                    <button id="staff-class-tab" type="button" class="btn btn-outline-primary btn-lg rounded-pill" aria-pressed="false" aria-controls="staff-class-mode">فصلي</button>
                    <button id="staff-course-tab" type="button" class="btn btn-primary btn-lg rounded-pill" aria-pressed="true" aria-controls="staff-course-mode">متعلمو المنهج</button>
                </nav>
                <label for="staff-mode" class="visually-hidden">نوع المتابعة</label>
                <select id="staff-mode" class="form-select" hidden>
                    <option value="course">تقارير اختبارات المنهج</option>
                    <option value="class">الفصل وقائمة الطلاب</option>
                </select>
                <section id="staff-course-mode" aria-labelledby="staff-course-report-heading" class="staff-legacy-course card p-3 p-md-4 mb-4">
                    <h2 id="staff-course-report-heading" class="h4 fw-bold">متعلمو المنهج</h2>

                    <p id="staff-course-report-status" role="status" aria-live="polite"></p>
                    <fieldset id="staff-course-report-controls" disabled>
                        <legend class="visually-hidden">اختر المنهج والاختبار والفترة</legend>
                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-6">
                                <label for="staff-report-course" class="form-label">المنهج</label>
                                <select id="staff-report-course" class="form-select form-select-lg"></select>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="staff-report-year" class="form-label">الفترة</label>
                                <select id="staff-report-year" class="form-select form-select-lg"><option value="">كل الوقت</option></select>
                            </div>
                            <div class="col-12 col-md-8">
                                <label for="staff-report-quiz" class="form-label">الدرس والاختبار</label>
                                <select id="staff-report-quiz" class="form-select form-select-lg" disabled></select>
                            </div>
                            <div class="col-12 col-md-4 d-flex align-items-end">
                                <button id="staff-course-report-load" type="button" class="btn btn-primary btn-lg" disabled>عرض التقرير</button>
                            </div>
                        </div>
                    </fieldset>
                    <section id="staff-course-report" aria-labelledby="staff-course-report-title" hidden>
                        <h3 id="staff-course-report-title" class="h5" tabindex="-1">نتائج الحسابات التي سلّمت</h3>
                        <p id="staff-course-report-summary"></p>
                        <p id="staff-course-report-period"></p>

                        <div class="row g-2 align-items-end mb-3">
                            <div class="col-12 col-md-6"><label for="staff-course-report-search" class="form-label">ابحث عن طالب</label><input id="staff-course-report-search" type="search" class="form-control form-control-lg" placeholder="ابحث عن طالب" aria-describedby="staff-course-report-loaded"></div>
                            <p id="staff-course-report-loaded" class="col-12 small text-body-secondary mb-0" role="status" aria-live="polite"></p>
                        </div>
                        <div id="staff-course-report-cards" class="d-md-none"></div>
                        <div class="table-responsive d-none d-md-block" tabindex="0" role="region" aria-label="نتائج الحسابات التي سلّمت الاختبار">
                            <table class="table align-middle">
                                <caption>الحسابات التي سلّمت خلال الفترة المختارة فقط</caption>
                                <thead><tr>
                                    <th scope="col">الحساب</th><th scope="col">أول نتيجة في الفترة</th>
                                    <th scope="col">أفضل نتيجة في الفترة</th><th scope="col">محاولات الفترة</th>
                                    <th scope="col">آخر تسليم</th><th scope="col">المستخدمة / المتبقية طوال الوقت</th>
                                    <th scope="col">التفاصيل والمتابعة</th>
                                </tr></thead>
                                <tbody id="staff-course-report-rows"></tbody>
                            </table>
                        </div>
                        <p id="staff-course-report-empty" hidden>لا توجد حسابات سلّمت الاختبار خلال الفترة المختارة.</p>
                        <button id="staff-course-report-more" type="button" class="btn btn-outline-primary btn-lg mb-3" hidden>حسابات أكتر</button>
                        <details id="staff-course-questions">
                            <summary class="fw-bold py-3">ملخص إجابات الأسئلة</summary>
                            <p>أول محاولة خلال الفترة لكل حساب سلّم. تظهر نسخ الاختبار المختلفة منفصلة.</p>
                            <button id="staff-course-questions-load" type="button" class="btn btn-outline-primary btn-lg mb-3">تحميل ملخص الأسئلة</button>
                            <div id="staff-course-questions-body"></div>
                        </details>
                        <div id="staff-course-student" class="mt-4"></div>
                    </section>
                </section>
                <div id="staff-class-mode" hidden>
                <section aria-labelledby="staff-scope-title" class="card p-3 p-md-4 mb-4">
                    <h2 id="staff-scope-title" class="h4">اختر فصلك</h2>
                    <p id="staff-setup-hint">اختر السنة والفصل، ثم افتح قائمة الطلاب أو تقرير الاختبار.</p>
                    <div class="row g-4">
                        <div class="col-12 col-lg-4">
                            <fieldset class="h-100">
                                <legend class="h5">١. السنة الدراسية</legend>
                                <label for="staff-year" class="form-label">السنة</label>
                                <select id="staff-year" class="form-select form-select-lg"></select>
                                <details id="staff-new-year" class="mt-3" hidden>
                                    <summary class="fw-bold py-3">إضافة سنة جديدة</summary>
                                    <form id="staff-add-year">
                                        <label for="staff-year-label" class="form-label">اسم السنة الدراسية</label>
                                        <input id="staff-year-label" name="label"
                                            class="form-control form-control-lg mb-3" maxlength="200" required>
                                        <label for="staff-year-start" class="form-label">أول يوم مشمول</label>
                                        <input id="staff-year-start" name="starts_on" type="date"
                                            class="form-control form-control-lg mb-3" min="2000-01-01" max="2100-12-31"
                                            required>
                                        <label for="staff-year-end" class="form-label">أول يوم غير مشمول في نهاية
                                            السنة</label>
                                        <input id="staff-year-end" name="ends_before" type="date"
                                            class="form-control form-control-lg mb-3" min="2000-01-01" max="2100-12-31"
                                            required>
                                        <p class="small">بتوقيت القاهرة. تظل التواريخ ثابتة بعد الإنشاء.</p>
                                        <button class="btn btn-primary btn-lg" type="submit">إنشاء السنة
                                            والمتابعة</button>
                                    </form>
                                </details>
                                <p id="staff-add-year-status" class="mt-3 mb-0" role="status" aria-live="polite"></p>
                            </fieldset>
                        </div>
                        <div class="col-12 col-lg-4">
                            <fieldset id="staff-class-step" class="h-100" disabled>
                                <legend class="h5">٢. الفصل</legend>
                                <label for="staff-class" class="form-label">الفصل في السنة المختارة</label>
                                <select id="staff-class" class="form-select form-select-lg"></select>
                                <details id="staff-new-class" class="mt-3" hidden>
                                    <summary class="fw-bold py-3">إضافة فصل جديد</summary>
                                    <form id="staff-add-class">
                                        <p id="staff-class-context" class="small"></p>
                                        <label for="staff-class-name" class="form-label">اسم الفصل</label>
                                        <input id="staff-class-name" name="name"
                                            class="form-control form-control-lg mb-3" maxlength="200" required>
                                        <button class="btn btn-primary btn-lg" type="submit">إنشاء الفصل
                                            والمتابعة</button>
                                    </form>
                                </details>
                                <p id="staff-add-class-status" class="mt-3 mb-0" role="status" aria-live="polite"></p>
                            </fieldset>
                        </div>
                        <details id="staff-course-setup" class="col-12 col-lg-4" hidden>
                            <summary class="fw-bold py-3">إعداد مناهج الفصل</summary>
                            <fieldset id="staff-course-step" class="h-100" disabled>
                                <legend class="h5">٣. المنهج</legend>
                                <p id="staff-course-context">اختر الفصل أولاً.</p>
                                <ul id="staff-course-list" class="list-group list-group-flush mb-3"></ul>
                                <form id="staff-add-course">
                                    <label for="staff-course" class="form-label">أضف منهجاً لهذا الفصل</label>
                                    <select id="staff-course" name="course_id" class="form-select form-select-lg mb-3"
                                        required></select>
                                    <button class="btn btn-primary btn-lg" type="submit">إضافة المنهج</button>
                                </form>
                                <p id="staff-add-course-status" class="mt-3 mb-0" role="status" aria-live="polite"></p>
                            </fieldset>
                        </details>
                    </div>
                </section>
                <section id="staff-actions" class="card p-3 p-md-4 mb-4" hidden aria-labelledby="staff-actions-title">
                    <h2 id="staff-actions-title" class="h5">متابعة الفصل المختار</h2>
                    <p id="staff-boundaries" class="mb-3"></p>
                    <button type="button" id="staff-roster-button" class="btn btn-outline-primary btn-lg mb-3" disabled>إدارة
                        قائمة الطلاب</button>
                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-md-8"><label for="staff-quiz" class="form-label">الدرس
                                والاختبار</label><select id="staff-quiz" class="form-select form-select-lg"
                                disabled></select></div>
                        <div class="col-12 col-md-4"><button type="button" id="staff-report-button"
                                class="btn btn-primary btn-lg" disabled>عرض تقرير الفصل</button></div>
                    </div>
                    <p id="staff-quiz-status" class="mt-3 mb-0" role="status" aria-live="polite"></p>
                </section>
                <section id="staff-report" class="card p-3 p-md-4 mb-4" aria-labelledby="staff-report-title" hidden>
                    <h2 id="staff-report-title" class="h4" tabindex="-1">تقرير الفصل</h2>
                    <p id="staff-report-summary"></p>

                    <div class="row g-2 align-items-end mb-3">
                            <div class="col-12 col-md-6"><label for="staff-report-search" class="form-label">ابحث عن طالب</label><input id="staff-report-search" type="search" class="form-control form-control-lg" placeholder="ابحث عن طالب" aria-describedby="staff-report-loaded"></div>
                            <p id="staff-report-loaded" class="col-12 small text-body-secondary mb-0" role="status" aria-live="polite"></p>
                        </div>
                        <div id="staff-report-cards" class="d-md-none"></div>
                    <div class="table-responsive d-none d-md-block" tabindex="0" role="region"
                        aria-label="نتائج طلاب الفصل">
                        <table class="table align-middle">
                            <caption class="visually-hidden">كل طلاب الفصل، بما فيهم الطلاب غير المرتبطين بحساب
                            </caption>
                            <thead>
                                <tr>
                                    <th scope="col">الطالب</th>
                                    <th scope="col">الحالة</th>
                                    <th scope="col">أول نتيجة</th>
                                    <th scope="col">أفضل نتيجة</th>
                                    <th scope="col">محاولات السنة</th>
                                    <th scope="col">آخر تسليم</th>
                                    <th scope="col">المستخدمة / المتبقية طوال الوقت</th>
                                    <th scope="col">التفاصيل والمتابعة</th>
                                </tr>
                            </thead>
                            <tbody id="staff-report-rows"></tbody>
                        </table>
                    </div>
                    <button id="staff-report-more" class="btn btn-outline-primary btn-lg mb-3" type="button" hidden>طلاب
                        أكتر</button>
                    <details id="staff-questions">
                        <summary class="fw-bold py-3">ملخص إجابات الأسئلة</summary>
                        <p>أول محاولة في السنة لكل طالب مرتبط بحساب. الطلاب غير المرتبطين أو الذين لم يسلّموا لا يدخلون
                            في العدد. النسخ المختلفة تظهر منفصلة.</p>
                        <button id="staff-questions-load" class="btn btn-outline-primary btn-lg mb-3"
                            type="button">تحميل ملخص الأسئلة</button>
                        <div id="staff-questions-body"></div>
                    </details>
                    <div id="staff-student" class="mt-4"></div>
                </section>
                <section id="staff-roster" class="mb-4" aria-labelledby="staff-roster-title" hidden>
                    <h2 id="staff-roster-title" class="h4" tabindex="-1">قائمة الطلاب وربط الحسابات</h2>
                    <p>استخدم رقم الحساب الذي يقدّمه الطالب. راجع الاسم المعروض قبل تأكيد الربط. تصحيح الربط يغيّر
                        التقرير فقط؛ المحاولات تظل ملك صاحب الحساب.</p>
                    <form id="staff-add-student" class="row g-3 align-items-end mb-4">
                        <div class="col-12 col-md-8"><label for="staff-new-name" class="form-label">اسم الطالب في قائمة
                                الفصل</label><input id="staff-new-name" name="name" class="form-control form-control-lg"
                                maxlength="200" required></div>
                        <div class="col-12 col-md-4"><button class="btn btn-primary btn-lg" type="submit">إضافة
                                طالب</button></div>
                    </form>
                    <div id="staff-roster-rows"></div>
                    <button id="staff-roster-more" class="btn btn-outline-primary btn-lg" type="button" hidden>طلاب
                        أكتر</button>
                </section>
                </div>
                </details><details id="staff-coordinator" class="card p-3 p-md-4 mb-4" hidden>
                    <summary id="staff-coordinator-title" class="h5 fw-bold py-2">إدارة المنسّق: صلاحيات المدرّسين</summary>
                    <p>الصلاحيات تُمنح لحساب محدد، ثم تُحدّد المناهج أو الفصول المسموح بها كلٌ على حدة. حساب المنسّق يُجهّز بواسطة مسؤول
                        الموقع.</p>
                    <details class="mb-3">
                        <summary class="fw-bold py-3">صلاحيات تقارير المناهج</summary>
                        <p>الوصول لتقارير المنهج مستقل عن صلاحيات الفصول. فعّل صلاحية المدرّس أولاً من القسم التالي.</p>
                        <p id="staff-course-grant-availability"></p>
                        <form id="staff-course-grant-form" class="row g-3 mb-4">
                            <div class="col-12 col-md-4"><label for="staff-course-grant-teacher" class="form-label">المدرّس</label><select id="staff-course-grant-teacher" name="account_id" class="form-select form-select-lg" required></select></div>
                            <div class="col-12 col-md-4"><label for="staff-course-grant-course" class="form-label">المنهج</label><select id="staff-course-grant-course" name="course_id" class="form-select form-select-lg" required></select></div>
                            <div class="col-12 col-md-4"><label for="staff-course-grant-active" class="form-label">الوصول للمنهج</label><select id="staff-course-grant-active" name="active" class="form-select form-select-lg"><option value="true">منح / تفعيل</option><option value="false">إلغاء</option></select></div>
                            <div class="col-12"><button class="btn btn-primary btn-lg" type="submit" disabled>حفظ صلاحية المنهج</button></div>
                        </form>
                        <div id="staff-course-grants"></div>
                    </details>
                    <details>
                        <summary class="fw-bold py-3">صلاحيات المدرّسين والفصول</summary>
                        <form id="staff-teacher-form" class="row g-3 mb-4">
                            <div class="col-12 col-md-6"><label for="staff-teacher-id" class="form-label">رقم حساب
                                    المدرّس</label><input id="staff-teacher-id" name="account_id" class="form-control"
                                    type="number" min="1" max="2147483647" required></div>
                            <div class="col-12 col-md-6"><label for="staff-teacher-active" class="form-label">صلاحية
                                    المدرّس</label><select id="staff-teacher-active" name="active" class="form-select">
                                    <option value="true">منح / تفعيل</option>
                                    <option value="false">إلغاء</option>
                                </select></div>
                            <div class="col-12"><button class="btn btn-primary btn-lg" type="submit">حفظ صلاحية
                                    المدرّس</button></div>
                        </form>
                        <form id="staff-assignment-form" class="row g-3 mb-4">
                            <p id="staff-assignment-context" class="mb-0"></p>
                            <div class="col-12 col-md-6"><label for="staff-assignment-id"
                                    class="form-label">المدرّس</label><select id="staff-assignment-id" name="account_id"
                                    class="form-select" required></select></div>
                            <div class="col-12 col-md-6"><label for="staff-assignment-active" class="form-label">الوصول
                                    للفصل المختار أعلاه</label><select id="staff-assignment-active" name="active"
                                    class="form-select">
                                    <option value="true">منح</option>
                                    <option value="false">إلغاء</option>
                                </select></div>
                            <div class="col-12"><button class="btn btn-outline-primary btn-lg" type="submit">حفظ صلاحية
                                    الفصل</button></div>
                        </form>
                        <div id="staff-grants"></div>
                    </details>
                </details>
            </div>
            <dialog id="staff-admit" class="rounded-4 border p-3 p-md-4" aria-labelledby="staff-admit-title" aria-describedby="staff-admit-help">
                <h2 id="staff-admit-title" class="h5 fw-bold">أضف الطالب لفصلك</h2>
                <p id="staff-admit-name" class="fw-bold my-3"></p>
                <p id="staff-admit-course" class="text-body-secondary small"></p>
                <form id="staff-admit-form">
                    <label for="staff-admit-year" class="form-label">السنة الدراسية</label>
                    <select id="staff-admit-year" class="form-select mb-3" required></select>
                    <label for="staff-admit-class" class="form-label">الفصل المتاح لك في السنة المختارة</label>
                    <select id="staff-admit-class" class="form-select mb-3" required></select>
                    <p id="staff-admit-help" class="small text-body-secondary">ستضيف هذا الحساب لقائمة الفصل المختار. التعلّم والاختبارات أونلاين متاحان بشكل مستقل عن الإضافة للفصل.</p>
                    <p id="staff-admit-status" role="status" aria-live="polite"></p>
                    <div class="d-flex flex-wrap gap-2">
                        <button id="staff-admit-confirm" class="btn btn-primary btn-lg" type="submit">تأكيد الإضافة للفصل</button>
                        <button id="staff-admit-close" class="btn btn-outline-primary btn-lg" type="button">إلغاء</button>
                    </div>
                </form>
            </dialog>
        </div>
    </main>
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/footer.php'; ?>
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
    <script src="/elearning/js/elearning-staff.js?v=5"></script>
</body>

</html>
