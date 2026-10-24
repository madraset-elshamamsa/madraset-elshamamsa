<section id="home-catalog" class="home-view home-details" role="tabpanel" aria-labelledby="home-tab-catalog" tabindex="0" hidden>
    <div class="catalog-heading position-relative overflow-hidden p-4 p-md-5">
        <div class="position-relative"><h2 class="h2 mb-2" id="el-lesson-search-heading">استكشف المناهج</h2><p class="mb-0">اختار اللي تحب تتعلّمه.</p></div>
        <img src="/elearning/assets/journeys/coptic-primary-1-2/world-day-v2.webp" class="catalog-heading__art home-art-day" width="1672" height="941" alt="" loading="lazy">
        <img src="/elearning/assets/journeys/coptic-primary-1-2/world-night-v2.webp" class="catalog-heading__art home-art-night" width="1672" height="941" alt="" loading="lazy">
    </div>
    <section class="p-3 p-md-4" id="el-lesson-search" aria-labelledby="el-lesson-search-heading">
        <div class="catalog-controls rounded-3 p-3 p-md-4 mb-4">
            <div role="search" class="position-relative">
                <label class="visually-hidden" for="el-lesson-search-input">اسم المنهج أو الدرس</label>
                <i class="fas fa-search catalog-search-icon" aria-hidden="true"></i>
                <input class="form-control form-control-lg w-100 catalog-search-input" id="el-lesson-search-input" name="q" type="search" dir="rtl" maxlength="100" autocomplete="off" aria-controls="el-lesson-search-results" aria-describedby="el-lesson-search-status" placeholder="بتدوّر على إيه؟">
            </div>
            <div class="d-flex flex-wrap align-items-center gap-3 mt-3">
                <input id="el-search-kind" type="hidden" value="courses">
                <fieldset class="catalog-kind d-flex gap-1 p-1 rounded-3 m-0"><legend class="visually-hidden">نوع النتائج</legend>
                    <label class="catalog-choice flex-fill"><input class="visually-hidden" type="radio" name="catalog-kind" value="courses" checked><span class="d-flex align-items-center justify-content-center gap-2 rounded-3 px-3"><i class="fas fa-book-open" aria-hidden="true"></i> مناهج</span></label>
                    <label class="catalog-choice flex-fill"><input class="visually-hidden" type="radio" name="catalog-kind" value="lessons"><span class="d-flex align-items-center justify-content-center gap-2 rounded-3 px-3"><i class="far fa-file-alt" aria-hidden="true"></i> دروس</span></label>
                </fieldset>
                <input id="el-search-school" type="hidden" value="">
                <fieldset class="catalog-subjects d-flex flex-wrap gap-2 m-0"><legend class="visually-hidden">المادة</legend>
                    <label class="catalog-choice"><input class="visually-hidden" type="radio" name="catalog-school" value="" checked><span class="rounded-pill px-3">الكل</span></label>
                    <label class="catalog-choice" data-subject="taqs"><input class="visually-hidden" type="radio" name="catalog-school" value="taqs"><span class="rounded-pill px-3"><i class="fas fa-church me-1" aria-hidden="true"></i> طقس</span></label>
                    <label class="catalog-choice" data-subject="al7an"><input class="visually-hidden" type="radio" name="catalog-school" value="al7an"><span class="rounded-pill px-3"><i class="fas fa-music me-1" aria-hidden="true"></i> ألحان</span></label>
                    <label class="catalog-choice" data-subject="coptic"><input class="visually-hidden" type="radio" name="catalog-school" value="coptic"><span class="rounded-pill px-3"><span class="home-coptic-letter me-1" aria-hidden="true">Ϯ</span> قبطي</span></label>
                </fieldset>
                <label class="catalog-level ms-md-auto"><span class="visually-hidden">المرحلة</span><select id="el-search-level" class="form-select" aria-label="المرحلة"><option value="">كل المراحل</option><?php foreach ($homeStages as $stage): ?><option value="<?= htmlspecialchars($stage['key']) ?>"><?= htmlspecialchars($stage['label']) ?></option><?php endforeach; ?></select></label>
            </div>
        </div>
        <div class="d-flex align-items-baseline justify-content-between flex-wrap gap-2 mb-3"><p class="small home-muted mb-0" id="el-lesson-search-status" role="status" aria-live="polite">بنجهّز المناهج…</p><button class="btn btn-link px-0" type="button" data-search-reset hidden>امسح الاختيارات</button></div>
        <button class="btn btn-outline-primary mb-3" type="button" data-search-retry hidden>حاول البحث تاني</button>
        <div id="catalog-empty" class="catalog-empty text-center p-4 p-md-5 rounded-3 mb-3" hidden><i class="fas fa-search mb-3" aria-hidden="true"></i><h3 class="h5" id="catalog-empty-title">هنلاقي حاجة نتعلّمها</h3><p class="home-muted mb-0" id="catalog-empty-copy"></p></div>
        <ul class="catalog-results list-unstyled mb-4" id="el-lesson-search-results" aria-label="نتائج المناهج والدروس"></ul>
        <nav data-search-pagination aria-label="صفحات نتائج البحث" hidden><div class="d-flex align-items-center justify-content-center gap-3 flex-wrap"><button class="btn btn-outline-primary" type="button" data-search-prev>السابق</button><span data-search-page></span><button class="btn btn-outline-primary" type="button" data-search-next>التالي</button></div></nav>
        <noscript><p>فعّل JavaScript للبحث، أو استكشف المدارس من الروابط التالية.</p></noscript>
        <div class="catalog-school-links d-flex flex-wrap align-items-center gap-3 pt-4 mt-4 border-top"><span class="small home-muted">استكشف المدارس</span><?php foreach ($schools as $school): ?><a href="/elearning/<?= htmlspecialchars($school['url']) ?>/" class="small"><?= htmlspecialchars($school['name']) ?></a><?php endforeach; ?></div>
    </section>
</section>
