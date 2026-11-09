<?php
// The library supplies filter names, labels, and value => label options.
$escapeLibrarySearch = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$encodeLibrarySearchRecord = static fn (array $record) => $escapeLibrarySearch(
    json_encode($record, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE)
);
?>
<style>
    #library-search-query:placeholder-shown {
        direction: rtl;
        text-align: start;
    }
    <?php if (!empty($librarySearchCopticKeyboard)): ?>
    @font-face {
        font-family: "FreeSerifAvvaShenouda";
        src: url("https://assets.madraset-elshamamsa.com/content/elearning/assets/0b7d07dda59ad6aec0cdf6c817387e07ddd63f34e6de195fb578642aa64d5e73.ttf") format("truetype");
        font-display: swap;
        unicode-range: U+0300, U+0305, U+03E2-03EF, U+2C80-2CFF;
    }
    #library-search-query, #library-search-results,
    [data-search-keyboard-toggle] [lang="cop"], #library-search-keyboard [lang="cop"] {
        font-family: "FreeSerifAvvaShenouda", Cairo, var(--mdb-font-sans-serif, sans-serif);
    }
    /* Keep the controls visible while the Coptic keys scroll on short screens. */
    [data-search-keyboard-toggle], #library-search-keyboard .btn {
        min-block-size: 44px;
        min-inline-size: 44px;
    }
    #library-search-keyboard .el-writing__keys {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(44px, 1fr));
        gap: .25rem;
        max-block-size: min(30vh, 15rem);
        max-block-size: min(30dvh, 15rem);
        overflow-y: auto;
    }
    #library-search-keyboard .el-writing__keys .btn {
        padding: .125rem;
        font-size: 1.25rem;
        text-transform: none;
    }
    #library-search-keyboard .el-writing__keyboard-tools .btn {
        padding-inline: .5rem;
    }
    #library-search-keyboard .el-writing__shortcut {
        display: block;
        font-size: .75rem;
    }
    #library-search-keyboard[data-shortcuts="false"] .el-writing__shortcut {
        display: none;
    }
    <?php endif; ?>
</style>
<section class="card p-3 shadow-1-soft mb-3" data-library-search aria-labelledby="library-search-label">
    <div role="search" aria-labelledby="library-search-label">
        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
            <label id="library-search-label" for="library-search-query" class="form-label fw-bold mb-0">ابحث في المكتبة</label>
            <?php if (!empty($librarySearchCopticKeyboard)): ?>
                <button type="button" class="btn btn-outline-secondary text-body px-2 d-none" data-search-keyboard-toggle
                    aria-label="لوحة مفاتيح قبطية" title="لوحة مفاتيح قبطية" aria-expanded="false" aria-controls="library-search-keyboard">
                    <span class="fs-5 lh-1" lang="cop" dir="ltr" aria-hidden="true">Ⲁ Ⲱ</span>
                </button>
            <?php endif; ?>
        </div>
        <textarea id="library-search-query" class="form-control fs-6" rows="2" dir="auto"
            style="field-sizing: content; min-block-size: 3.5rem; max-block-size: 12rem;"
            placeholder="بتدوّر على إيه؟" aria-controls="library-search-results"></textarea>
        <?php if (!empty($librarySearchCopticKeyboard)): ?>
            <div id="library-search-keyboard" class="border rounded mt-2" data-search-keyboard hidden></div>
        <?php endif; ?>
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2">
            <p class="small mb-0" role="status" data-search-status></p>
            <button type="button" class="btn btn-outline-secondary d-none" data-search-clear>مسح البحث</button>
        </div>
        <?php if (!empty($librarySearchFilters)): ?>
            <details class="mt-2">
                <summary class="py-2 fw-semibold">تصفية النتائج <span class="badge badge-secondary d-none" data-search-filter-count></span></summary>
                <div class="row g-2 mt-1">
                    <?php foreach ($librarySearchFilters as $name => $filter): ?>
                        <label class="col-12 col-md-6">
                            <span class="form-label"><?= $escapeLibrarySearch($filter['label']) ?></span>
                            <select class="form-select" data-search-filter="<?= $escapeLibrarySearch($name) ?>">
                                <option value="">الكل</option>
                                <?php foreach ($filter['options'] as $value => $label): ?>
                                    <option value="<?= $escapeLibrarySearch($value) ?>"><?= $escapeLibrarySearch($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                    <?php endforeach; ?>
                </div>
            </details>
        <?php endif; ?>
    </div>
</section>
<ul id="library-search-results" class="card list-group list-group-light shadow-1-soft overflow-hidden mb-4 d-none" aria-label="نتائج البحث"></ul>
