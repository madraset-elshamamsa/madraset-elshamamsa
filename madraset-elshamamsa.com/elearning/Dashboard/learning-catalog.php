<section id="home-catalog" class="home-view home-details" role="tabpanel" aria-labelledby="home-tab-catalog" tabindex="0" hidden>
                <div class="home-view-heading p-3 p-md-4"><h2 class="h4 mb-2">كل المناهج</h2><p class="home-muted mb-0">استكشف أي درس أو مرحلة. اختيارك هنا مش بيغيّر مرحلتك الشخصية.</p></div>
                <div class="p-3 p-md-4">
            <section class="mb-4" id="el-lesson-search" aria-labelledby="el-lesson-search-heading">
                <h2 class="h4 mb-3" id="el-lesson-search-heading">استكشف منهج أو درس</h2>
                <div role="search">
                    <label class="visually-hidden" for="el-lesson-search-input">اسم المنهج أو الدرس</label>
                    <input class="form-control form-control-lg w-100 text-start" id="el-lesson-search-input" name="q" type="search" dir="rtl"
                        maxlength="100" autocomplete="off" aria-controls="el-lesson-search-results"
                        aria-describedby="el-lesson-search-status" placeholder="بتدوّر على إيه؟">
                </div>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <select id="el-search-kind" class="form-select w-auto" aria-label="نوع النتائج"><option value="courses">مناهج</option><option value="lessons">دروس</option></select>
                    <select id="el-search-school" class="form-select w-auto" aria-label="المادة"><option value="">كل المناهج</option><option value="taqs">طقس</option><option value="al7an">ألحان</option><option value="coptic">قبطي</option></select>
                    <select id="el-search-level" class="form-select w-auto" aria-label="المرحلة"><option value="">كل المراحل</option><?php foreach ($homeStages as $stage): ?><option value="<?= htmlspecialchars($stage['key']) ?>"><?= htmlspecialchars($stage['label']) ?></option><?php endforeach; ?></select>
                </div>
                <p class="small mt-3 mb-2" id="el-lesson-search-status" role="status" aria-live="polite">اكتب اسم المنهج أو الدرس.</p>
                <button class="btn btn-outline-secondary btn-lg mb-3" type="button" data-search-retry hidden>حاول البحث تاني</button>
                <ul class="list-unstyled mb-3" id="el-lesson-search-results" aria-label="نتائج البحث عن الدروس"></ul>
                <nav data-search-pagination aria-label="صفحات نتائج البحث" hidden>
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                    <button class="btn btn-outline-secondary btn-lg" type="button" data-search-prev>السابق</button>
                    <span data-search-page></span>
                    <button class="btn btn-outline-secondary btn-lg" type="button" data-search-next>التالي</button>
                    </div>
                </nav>
                <noscript><p>فعّل JavaScript للبحث، أو افتح المدرسة والمنهج من القائمة التالية.</p></noscript>
            </section>

            <!-- Start Schools Catalog -->
            <section class="py-3">
                <div class="divider-new">
                    <h2 class="text-center mx-3 fw-light">المدارس</h2>
                </div>

                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mt-2">
                    <?php foreach ($schools as $school): ?>
                        <div class="col">
                            <?php require __DIR__ . '/school-card.php'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <!-- End Schools Catalog -->
                </div>
            </section>
