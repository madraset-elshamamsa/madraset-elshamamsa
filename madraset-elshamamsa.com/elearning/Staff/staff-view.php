<?php // Inert shared shell: private staff data is fetched after authorization. ?>
        <div class="mb-4" id="el-staff-app">
            <h2 class="h4 fw-bold mb-2">أهلاً بك في فصلك</h2>
            <p id="staff-status" role="status" aria-live="polite">بنحمّل الفصول المتاحة لك...</p>
            <button id="staff-retry" class="btn btn-outline-primary btn-lg mb-3" type="button" hidden>حاول التحميل
                تاني</button>
            <noscript>
                <p>فعّل JavaScript لعرض قائمة الفصل والتقارير.</p>
            </noscript>
            <section id="staff-preview-picker" class="card p-3 p-md-4 mb-4" hidden aria-labelledby="staff-preview-heading">
                <h3 id="staff-preview-heading" class="h5 fw-bold">العرض كما يراه المدرّس</h3>
                <p class="small text-body-secondary">اختَر مدرّساً لمراجعة فصوله ونتائجه. هذا العرض للقراءة فقط.</p>
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-5"><label for="staff-preview-search" class="form-label">ابحث باسم المدرّس</label><input id="staff-preview-search" class="form-control form-control-lg" type="search" maxlength="100" placeholder="اسم المدرّس"></div>
                    <div class="col-12 col-md-5"><label for="staff-preview-teacher" class="form-label">المدرّس</label><select id="staff-preview-teacher" class="form-select form-select-lg"></select></div>
                    <div class="col-12 col-md-2"><button id="staff-preview-start" type="button" class="btn btn-outline-primary btn-lg" disabled>عرض الفصل</button></div>
                </div>
            </section>
            <div id="staff-preview-banner" class="note note-warning p-3 mb-4" role="status" hidden>
                <p id="staff-preview-name" class="fw-bold mb-2"></p>
                <p class="small mb-3">عرض للقراءة فقط؛ الإضافة والتعديل غير متاحين.</p>
                <button id="staff-preview-exit" class="btn btn-outline-primary" type="button">الخروج من عرض المدرّس</button>
            </div>
            <div id="staff-content" hidden>
                <p id="staff-role" class="visually-hidden"></p>
                <nav id="staff-admin-nav" class="d-flex flex-wrap gap-2 mb-4" aria-label="إدارة الفصول" hidden>
                    <button id="staff-class-tab" type="button" class="btn btn-primary btn-lg" aria-pressed="true" aria-controls="staff-class-mode staff-enrolled-panel">الفصول</button>
                    <button id="staff-teachers-tab" type="button" class="btn btn-outline-primary btn-lg" aria-pressed="false" aria-controls="staff-coordinator">المدرّسون والصلاحيات</button>
                    <button id="staff-course-tab" type="button" class="btn btn-outline-primary btn-lg" aria-pressed="false" aria-controls="staff-course-mode">التقارير السابقة</button>
                </nav>
<section id="staff-tools" hidden class="mb-4">
                <label for="staff-mode" class="visually-hidden">نوع المتابعة</label>
                <select id="staff-mode" class="form-select" hidden>
                    <option value="course">تقارير اختبارات المنهج</option>
                    <option value="class">الفصل وقائمة المخدومين</option><option value="teachers">المدرّسون والصلاحيات</option>
                </select>
                <section id="staff-course-mode" aria-labelledby="staff-course-report-heading" class="staff-legacy-course card p-3 p-md-4 mb-4">
                    <h2 id="staff-course-report-heading" class="h4 fw-bold">التقارير السابقة للمنهج</h2>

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
                            <div class="col-12 col-md-6"><label for="staff-course-report-search" class="form-label">ابحث عن مخدوم</label><input id="staff-course-report-search" type="search" class="form-control form-control-lg" placeholder="ابحث عن مخدوم" aria-describedby="staff-course-report-loaded"></div>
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
                <details id="staff-class-setup" aria-labelledby="staff-scope-title" class="card p-3 p-md-4 mb-4">
                    <summary id="staff-scope-title" class="h5 fw-bold py-2">إعداد الفصول: السنة والمنهج والمدرّسون</summary>
                    <p id="staff-setup-hint" class="mt-3">اختر السنة والفصل، ثم افتح قائمة المخدومين أو تقرير الاختبار.</p>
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
                        <section id="staff-course-setup" class="col-12 col-lg-4" hidden>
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
                                <button id="staff-setup-teachers" class="btn btn-outline-primary btn-lg mt-3" type="button">٤. إسناد المدرّسين للفصل</button>
                                <p id="staff-add-course-status" class="mt-3 mb-0" role="status" aria-live="polite"></p>
                            </fieldset>
                        </section>
                    </div>
                </details>
                <section id="staff-actions" class="card p-3 p-md-4 mb-4" hidden aria-labelledby="staff-actions-title">
                    <h2 id="staff-actions-title" class="h5">متابعة الفصل المختار</h2>
                    <p id="staff-boundaries" class="mb-3"></p>
                    <button type="button" id="staff-roster-button" class="btn btn-outline-primary btn-lg mb-3" disabled>إدارة
                        قائمة المخدومين</button>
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
                            <div class="col-12 col-md-6"><label for="staff-report-search" class="form-label">ابحث عن مخدوم</label><input id="staff-report-search" type="search" class="form-control form-control-lg" placeholder="ابحث عن مخدوم" aria-describedby="staff-report-loaded"></div>
                            <p id="staff-report-loaded" class="col-12 small text-body-secondary mb-0" role="status" aria-live="polite"></p>
                        </div>
                        <div id="staff-report-cards" class="d-md-none"></div>
                    <div class="table-responsive d-none d-md-block" tabindex="0" role="region"
                        aria-label="نتائج مخدومين الفصل">
                        <table class="table align-middle">
                            <caption class="visually-hidden">كل مخدومين الفصل، بما فيهم المخدومين غير المرتبطين بحساب
                            </caption>
                            <thead>
                                <tr>
                                    <th scope="col">المخدوم</th>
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
                    <button id="staff-report-more" class="btn btn-outline-primary btn-lg mb-3" type="button" hidden>مخدومين
                        أكتر</button>
                    <details id="staff-questions">
                        <summary class="fw-bold py-3">ملخص إجابات الأسئلة</summary>
                        <p>أول محاولة في السنة لكل مخدوم مرتبط بحساب. المخدومين غير المرتبطين أو الذين لم يسلّموا لا يدخلون
                            في العدد. النسخ المختلفة تظهر منفصلة.</p>
                        <button id="staff-questions-load" class="btn btn-outline-primary btn-lg mb-3"
                            type="button">تحميل ملخص الأسئلة</button>
                        <div id="staff-questions-body"></div>
                    </details>
                    <div id="staff-student" class="mt-4"></div>
                </section>
                <section id="staff-roster" class="mb-4" aria-labelledby="staff-roster-title" hidden>
                    <h2 id="staff-roster-title" class="h4" tabindex="-1">قائمة المخدومين وربط الحسابات</h2>
                    <p>استخدم رقم الحساب الذي يقدّمه المخدوم. راجع الاسم المعروض قبل تأكيد الربط. تصحيح الربط يغيّر
                        التقرير فقط؛ المحاولات تظل ملك صاحب الحساب.</p>
                    <form id="staff-add-student" class="row g-3 align-items-end mb-4">
                        <div class="col-12 col-md-8"><label for="staff-new-name" class="form-label">اسم المخدوم في قائمة
                                الفصل</label><input id="staff-new-name" name="name" class="form-control form-control-lg"
                                maxlength="200" required></div>
                        <div class="col-12 col-md-4"><button class="btn btn-primary btn-lg" type="submit">إضافة
                                مخدوم</button></div>
                    </form>
                    <div id="staff-roster-rows"></div>
                    <button id="staff-roster-more" class="btn btn-outline-primary btn-lg" type="button" hidden>مخدومين
                        أكتر</button>
                </section>
                </div>
                </section>
                <section id="staff-enrolled-panel" class="card p-3 p-md-4 mb-4" aria-labelledby="staff-enrolled-heading">
<h3 id="staff-enrolled-heading" class="h5 fw-bold mb-3">مخدومين الفصل</h3>
<div class="row g-3 mb-3">
<div class="col-12"><p id="staff-course-choices-label" class="form-label fw-bold mb-2">١. اختَر الفصل</p><div id="staff-course-choices" class="d-flex flex-wrap gap-2" role="group" aria-labelledby="staff-course-choices-label"></div><label class="visually-hidden" for="staff-enrolled-course">الفصل المختار</label><select id="staff-enrolled-course" hidden></select></div>
<div class="col-6 col-md-4"><label class="form-label fw-bold" for="staff-enrolled-class">٢. السنة الدراسية</label><select id="staff-enrolled-class" class="form-select form-select-lg" disabled></select></div>
<div class="col-6 col-md-4"><label class="form-label fw-bold" for="staff-enrolled-quiz">الدرس</label><select id="staff-enrolled-quiz" class="form-select form-select-lg" disabled></select></div>
<div class="col-12 col-md-4"><label class="form-label" for="staff-enrolled-score-basis">النتيجة المعروضة</label><select id="staff-enrolled-score-basis" class="form-select form-select-lg"><option value="best">أفضل محاولة</option><option value="first">أول محاولة</option></select></div>
<div class="col-6 col-md-8"><label class="form-label" for="staff-enrolled-search">ابحث عن مخدوم</label><input id="staff-enrolled-search" type="search" class="form-control form-control-lg" placeholder="اسم المخدوم" maxlength="100"></div>
<div class="col-6 col-md-4"><label class="form-label" for="staff-enrolled-admission">الفصل</label><select id="staff-enrolled-admission" class="form-select form-select-lg"><option value="all">كل المخدومين</option><option value="admitted">في الفصل</option><option value="not_admitted">خارج الفصل</option></select></div>
</div>
<p id="staff-enrolled-status" role="status" aria-live="polite">اختر الفصل والسنة الدراسية.</p>
<p id="staff-enrolled-table-hint" class="small text-body-secondary mb-2" hidden>اسحب أفقياً لبقية الدروس. اضغط النتيجة للمحاولات والإجابات. — لم يسلّم؛ لا يدخل في المتوسط.</p>
<div class="table-responsive staff-enrolled-scroll" tabindex="0" role="region" aria-label="درجات مخدومين الفصل" aria-describedby="staff-enrolled-table-hint">
<table class="table align-middle staff-enrolled-table staff-results-table"><caption class="visually-hidden">درجات المخدومين حسب الدرس، ومتوسط النتائج المسلّمة ونسبة التغطية</caption><thead id="staff-enrolled-head"></thead><tbody id="staff-enrolled-rows"></tbody><tfoot id="staff-enrolled-averages"></tfoot></table></div>
<button id="staff-enrolled-more" class="btn btn-outline-primary mt-3" type="button" hidden>مخدومين أكثر</button>
<details id="staff-enrolled-questions" class="mt-3" hidden><summary class="fw-bold py-3">ملخص إجابات الأسئلة</summary><p class="small">حسب أول محاولة</p><button id="staff-enrolled-question-load" class="btn btn-outline-primary" type="button" disabled>عرض الملخص</button><div id="staff-enrolled-question-body" class="mt-3"></div></details>
<div id="staff-enrolled-student" class="mt-4"></div>
</section>
                <section id="staff-coordinator" class="card p-3 p-md-4 mb-4" hidden aria-labelledby="staff-coordinator-title">
                    <h2 id="staff-coordinator-title" class="h4 fw-bold">المدرّسون والصلاحيات</h2>
                    <p class="small text-body-secondary">فعّل المدرّس، وامنحه المنهج، ثم أسند له الفصول المطلوبة صراحةً. صلاحية المنهج وحدها لا تمنح الوصول لأي فصل.</p>
                    <label for="staff-teacher-search" class="form-label">ابحث عن مدرّس بالاسم</label>
                    <input id="staff-teacher-search" class="form-control form-control-lg mb-3" type="search" maxlength="100" placeholder="اسم المدرّس">
                    <p id="staff-teacher-count" class="small" role="status" aria-live="polite"></p>
                    <div id="staff-teacher-directory" class="row g-3 mb-4"></div>
                    <section class="border-top pt-4 mb-4">
                        <h3 class="h5 fw-bold">منح أو إلغاء صلاحية منهج</h3>
                        <p id="staff-course-grant-availability"></p>
                        <form id="staff-course-grant-form" class="row g-3 mb-4">
                            <div class="col-12 col-md-4"><label for="staff-course-grant-teacher" class="form-label">المدرّس</label><select id="staff-course-grant-teacher" name="account_id" class="form-select form-select-lg" required></select></div>
                            <div class="col-12 col-md-4"><label for="staff-course-grant-course" class="form-label">المنهج</label><select id="staff-course-grant-course" name="course_id" class="form-select form-select-lg" required></select></div>
                            <div class="col-12 col-md-4"><label for="staff-course-grant-active" class="form-label">الوصول للمنهج</label><select id="staff-course-grant-active" name="active" class="form-select form-select-lg"><option value="true">منح / تفعيل</option><option value="false">إلغاء</option></select></div>
                            <div class="col-12"><button class="btn btn-primary btn-lg" type="submit" disabled>حفظ صلاحية المنهج</button></div>
                        </form>
                        <div id="staff-course-grants" hidden></div>
                    </section>
                    <section class="border-top pt-4">
                        <h3 class="h5 fw-bold">تفعيل المدرّس وصلاحية الفصل</h3>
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
                            <div class="col-12"><label for="staff-assignment-class" class="form-label">الفصل الذي تُمنح له الصلاحية</label><select id="staff-assignment-class" name="class_year_id" class="form-select form-select-lg" required></select></div>
                            <div class="col-12 col-md-6"><label for="staff-assignment-id"
                                    class="form-label">المدرّس</label><select id="staff-assignment-id" name="account_id"
                                    class="form-select" required></select></div>
                            <div class="col-12 col-md-6"><label for="staff-assignment-active" class="form-label">الوصول
                                    للفصل المحدد</label><select id="staff-assignment-active" name="active"
                                    class="form-select">
                                    <option value="true">منح</option>
                                    <option value="false">إلغاء</option>
                                </select></div>
                            <div class="col-12"><button class="btn btn-outline-primary btn-lg" type="submit">حفظ صلاحية
                                    الفصل</button></div>
                        </form>
                        <div id="staff-grants" hidden></div>
                    </section>
                </section>
            </div>
            <dialog id="staff-admit" class="rounded-4 border p-3 p-md-4" aria-labelledby="staff-admit-title" aria-describedby="staff-admit-help">
                <h2 id="staff-admit-title" class="h5 fw-bold">أضف المخدوم لفصلك</h2>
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
