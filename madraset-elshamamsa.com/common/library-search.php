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
</style>
<section class="card p-3 shadow-1-soft mb-3" data-library-search aria-labelledby="library-search-label">
    <div role="search" aria-labelledby="library-search-label">
        <label id="library-search-label" for="library-search-query" class="form-label fw-bold">ابحث في المكتبة</label>
        <textarea id="library-search-query" class="form-control fs-6" rows="2" dir="auto"
            style="field-sizing: content; min-block-size: 3.5rem; max-block-size: 12rem;"
            placeholder="بتدوّر على إيه؟" aria-controls="library-search-results"></textarea>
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
