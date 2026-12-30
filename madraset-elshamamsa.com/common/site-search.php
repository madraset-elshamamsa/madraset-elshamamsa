<!-- Opened by the search icon in the top bar. Without JavaScript the icon still goes to search.php. -->
<div class="position-relative">
    <!-- MDB has no dropdown for an input with suggestions: these rules only place and size the panel. -->
    <style>
        #site-search { position: absolute; inset-block-start: 0; inset-inline: 0; margin-inline: auto; max-inline-size: 640px; z-index: 5; }
        #site-search-list { max-block-size: min(50vh, 26rem); overflow-y: auto; }
        #site-search-all { text-transform: none; }
        #site-search [aria-selected="true"] { background-color: var(--mdb-secondary-bg); }
    </style>
    <div id="site-search" class="card shadow-3 p-2" dir="rtl" hidden>
        <form action="/search.php" role="search" class="mb-0">
            <input type="search" name="q" class="form-control form-control-lg fs-6 mb-0" placeholder="بتدوّر على إيه؟"
                aria-label="ابحث في الموقع" autocomplete="off" role="combobox" aria-autocomplete="list"
                aria-expanded="false" aria-controls="site-search-list" enterkeyhint="search">
        </form>
        <div id="site-search-list" class="list-group list-group-flush" role="listbox" aria-label="اقتراحات" hidden></div>
        <a id="site-search-all" href="/search.php" class="btn btn-primary fs-6 w-100 mt-2 d-flex align-items-center justify-content-center gap-2">
            <i class="fas fa-search flex-shrink-0" aria-hidden="true"></i>
            <span class="text-truncate">افتح صفحة البحث</span>
        </a>
    </div>
</div>
<script type="module" src="https://madraset-elshamamsa.com/js/site-search.js?v=1"></script>
