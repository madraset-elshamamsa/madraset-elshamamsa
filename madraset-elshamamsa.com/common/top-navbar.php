<link rel="stylesheet" href="/css/top-bar.css?v=1" />
<!-- Modal -->
<div class="modal fade" id="LogOutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                متأكد إنك عايز تعمل Log Out؟
                <br>
                <small>
                    في أي وقت تقدر تعمل Log In تاني
                </small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="handleLogout(event)">نعم</button>
                <button type="button" class="btn btn-dark bg-dark-blue" data-mdb-dismiss="modal">لا</button>
            </div>
        </div>
    </div>
</div>

<?php if (empty($pwaRenderingPublicCopy)): ?>
    <div class="modal fade" id="pwaInstallInstructions" tabindex="-1" aria-hidden="true" aria-labelledby="pwaInstallInstructionsTitle" dir="rtl">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="pwaInstallInstructionsTitle">تثبيت التطبيق</h2>
                    <button type="button" class="btn-close" data-mdb-dismiss="modal" aria-label="إغلاق"></button>
                </div>
                <div class="modal-body">
                    <?php require __DIR__ . '/pwa-install-instructions.php'; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<section class="container px-0 fixed-top d-print-none">
    <!-- Start Secondary navbar -->
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light py-2 d-flex align-items-center justify-content-between">

        <!-- Navbar brand -->
        <a class="navbar-brand float-start mx-1 py-0" href="https://madraset-elshamamsa.com/">
            <img src="https://madraset-elshamamsa.com/apple-touch-icon.webp" width="40" height="40"
                alt="شعار مدرستنا" />
            <span class="d-none d-md-inline">مدرسة شمامسة مار أفرام السرياني</span>
        </a>

        <?php
        if (!empty($librarySearchShortcut))
            echo '
                    <a href="#library-search-query" class="btn btn-outline-secondary px-2 px-sm-3 py-2" data-library-search-shortcut aria-label="ابحث في المكتبة">
                        <i class="fas fa-search me-1" aria-hidden="true"></i> ابحث<span class="d-none d-sm-inline"> في المكتبة</span>
                    </a>
                ';
        elseif (isset($searchBoxInNav) && $searchBoxInNav == 1)
            echo '
                    <div class="input-group rounded w-auto align-items-center">
                        <label for="search-box" class="d-none" id="search-addon">
                            <i class="fas fa-search fa-lg"></i>
                        </label>
                        <input type="search" id="search-box" name="search-box" class="form-control rounded mx-1 my-0 py-0" style="height: 40px; font-size: 1em;" placeholder="' . $searchBoxText . '" />
                    </div>
                ';
        ?>

        <!-- Left side -->
        <ul class="navbar-nav d-flex flex-row float-end align-items-center">
            <?php if (empty($pwaRenderingPublicCopy)): ?>
                <li class="px-1" data-pwa-menu hidden></li>
                <li>
                    <button type="button" class="btn btn-link btn-sm px-2 text-body" data-pwa-install data-pwa-install-tooltip
                        aria-label="تثبيت التطبيق" title="تثبيت التطبيق" hidden>
                        <i class="fas fa-download fa-lg" aria-hidden="true"></i>
                    </button>
                </li>
            <?php endif; ?>
            <li class="px-1">
                <a href="https://madraset-elshamamsa.com/search.php" data-site-search-open aria-label="الذهاب لصفحة البحث">
                    <i class="fa-brands fa-searchengin text-success fa-xl my-0 py-0"></i>
                </a>
            </li>
            <!-- Theme Toggle -->
            <li class="px-1">
                <a href="#" onclick="toggleTheme(); return false;" aria-label="Light / Dark Mode Switch"
                    title="Light / Dark Mode Switch">
                    <i id="theme-icon-moon" class="fas fa-moon fa-xl my-0 py-0"
                        style="color: #6c757d; display: none;"></i>
                    <i id="theme-icon-sun" class="fas fa-sun fa-xl my-0 py-0"
                        style="color: #ffc107; display: none;"></i>
                </a>
            </li>

            <li class="nav-item dropdown dropstart px-1">
                <a aria-label="الاختيارات الخاصة بالحساب"
                    class="nav-link dropdown-toggle d-flex align-items-center py-0" href="#" id="navbarDropdownMenuLink"
                    role="button" data-mdb-toggle="dropdown" data-mdb-dropdown-init aria-expanded="false">
                    <div id="fetch-user-image" style="width: 32px; height: 32px;">
                        <div class="rounded-circle d-flex justify-content-center align-items-center"
                            style="width: 100%; height: 100%;">
                        </div>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-start" aria-labelledby="navbarDropdownMenuLink"
                    id="fetch-user-menu">
                </ul>
            </li>
        </ul>
    </nav>
    <!-- End Secondary navbar -->

    <?php if (empty($pwaRenderingPublicCopy) && empty($isFromGloablSearchLib)) require __DIR__ . '/site-search.php'; ?>

    <?php if (empty($pwaRenderingPublicCopy)): ?>
        <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/pwa/reading-copy.php'; ?>
        <script src="<?= pwa_escape(pwa_history_script()) ?>" defer></script>
        <script src="<?= pwa_escape(pwa_client_script()) ?>" defer></script>
    <?php endif; ?>

    <!-- Start Primary navbar -->
    <article id="primary-nav">
        <nav class="navbar navbar-expand-lg py-0 navbar-dark bg-nav">
            <ul class="navbar-nav d-flex flex-row justify-content-between w-100">
                <li class="nav-item dropdown w-100 d-flex align-items-center border-end">
                    <a aria-label="مكتبات الألحان"
                        class="nav-link dropdown-toggle hidden-arrow text-white bg-nav w-100 text-center" href="#"
                        id="navbar1Dropdown" role="button" data-mdb-toggle="dropdown" data-mdb-dropdown-init
                        data-mdb-ripple-init aria-expanded="false">
                        <i class="fas fa-lg fa-headphones"></i>
                        <span class="d-none d-md-inline h5 ms-1">ألحان</span>
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbar1Dropdown">
                        <li><a class="dropdown-item" href="https://madraset-elshamamsa.com/al7an">مكتبة
                                الألحان</a></li>
                        <li><a class="dropdown-item"
                                href="https://madraset-elshamamsa.com/articles/html/Al7an.php">تأملات في
                                الألحان</a></li>
                    </ul>
                </li>
                <li class="nav-item w-100 dropdown d-flex align-items-center border-end">
                    <a aria-label="مكتبات العلوم الكنسية"
                        class="nav-link dropdown-toggle hidden-arrow text-white bg-nav w-100 text-center" href="#"
                        id="navbar2Dropdown" role="button" data-mdb-toggle="dropdown" data-mdb-dropdown-init
                        data-mdb-ripple-init aria-expanded="false">
                        <i class="fas fa-lg fa-church"></i>
                        <span class="d-none d-md-inline h5 ms-1">علوم كنسية</span>
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbar2Dropdown">
                        <li><a class="dropdown-item"
                                href="https://madraset-elshamamsa.com/articles/html/Taqs.php">طقس</a></li>
                        <li><a class="dropdown-item"
                                href="https://madraset-elshamamsa.com/articles/html/Coptic.php">قبطي</a></li>
                        <li><a class="dropdown-item"
                                href="https://madraset-elshamamsa.com/articles/html/Tari5Kenisa.php">تاريخ
                                كنيسة</a></li>
                    </ul>
                </li>
                <li class="nav-item w-100 dropdown d-flex align-items-center border-end">
                    <a aria-label="مكتبات الكتاب المقدس"
                        class="nav-link dropdown-toggle hidden-arrow text-white bg-nav w-100 text-center" href="#"
                        id="navbar3Dropdown" role="button" data-mdb-toggle="dropdown" data-mdb-dropdown-init
                        data-mdb-ripple-init aria-expanded="false">
                        <i class="fas fa-lg fa-bible"></i>
                        <span class="d-none d-md-inline h5 ms-1">كتاب مقدس</span>
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbar3Dropdown">
                        <li><a class="dropdown-item"
                                href="https://madraset-elshamamsa.com/articles/html/bibleSummary.php">ملخص
                                الكتاب المقدس</a></li>
                        <li><a class="dropdown-item" href="https://madraset-elshamamsa.com/verseOfTheDay.php">تأملات على
                                الآيات</a>
                        </li>
                        <li><a class="dropdown-item"
                                href="https://madraset-elshamamsa.com/articles/html/Cartoon.php">كارتون الكتاب
                                المقدس</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item w-100 dropdown d-flex align-items-center border-end">
                    <a aria-label="مكتبات تانية"
                        class="nav-link dropdown-toggle hidden-arrow text-white bg-nav w-100 text-center" href="#"
                        id="navbar4Dropdown" role="button" data-mdb-toggle="dropdown" data-mdb-dropdown-init
                        data-mdb-ripple-init aria-expanded="false">
                        <i class="fas fa-lg fa-bookmark"></i>
                        <span class="d-none d-md-inline h5 ms-1">المكتبة</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-start" aria-labelledby="navbar4Dropdown">
                        <li><a class="dropdown-item"
                                href="https://madraset-elshamamsa.com/articles/html/Wa3zat.php">وعظات</a></li>
                        <li><a class="dropdown-item"
                                href="https://madraset-elshamamsa.com/articles/html/Mola5asat.php">كتب و
                                مقالات</a></li>
                        <li><a class="dropdown-item"
                                href="https://madraset-elshamamsa.com/articles/html/General.php">معلومات
                                عامة</a></li>
                        <li><a class="dropdown-item flex align-items-center"
                                href="https://madraset-elshamamsa.com/articles/html/AqwalAba2.php">
                                <span> أقوال آباء </span>
                                <!--<span class="badge badge-danger ms-1">جديد</span>-->
                            </a></li>
                    </ul>
                </li>
                <li class="nav-item w-100 dropdown d-flex align-items-center">
                    <a aria-label="صفحات المدرسة"
                        class="nav-link dropdown-toggle hidden-arrow text-white bg-nav w-100 text-center" href="#"
                        id="navbar5Dropdown" role="button" data-mdb-toggle="dropdown" data-mdb-dropdown-init
                        data-mdb-ripple-init aria-expanded="false">
                        <i class="fas fa-lg fa-info-circle"></i>
                        <span class="d-none d-md-inline h5 ms-1">المدرسة</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-start" aria-labelledby="navbar5Dropdown">
                        <li><a class="dropdown-item" href="https://madraset-elshamamsa.com/Aboutus.php">عن
                                المدرسة</a></li>
                        <li><a class="dropdown-item" href="https://madraset-elshamamsa.com/manhag/Books.php">الكتب و
                                المناهج</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
    </article>
    <!-- End Primary navbar -->

    <!-- SCRIPTS -->
    <script>
        function handleLogout(event) {
            if (event) event.preventDefault();
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'https://madraset-elshamamsa.com/api/auth/logout.php';

            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = 'csrf_token';

            // Try to get hydrated token from meta tag first (for cached pages)
            const metaToken = document.querySelector('meta[name="csrf-token"]');
            const phpToken = '<?php require_once $_SERVER["DOCUMENT_ROOT"] . "/php/security_helpers/csrf.php";
            echo csrf_token("logout"); ?>';

            csrfInput.value = (metaToken && metaToken.content) ? metaToken.content : phpToken;

            form.appendChild(csrfInput);
            document.body.appendChild(form);
            form.submit();
        }
    </script>
    <?php if (empty($pwaRenderingPublicCopy)): ?>
        <div data-pwa-connection hidden dir="rtl"></div>
    <?php endif; ?>
</section>
