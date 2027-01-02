<?php include("php/seneksar-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include 'common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "السنكسار | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";
    $pageDescription = 'سنكسار كل يوم (حسب دير السريان) ✏️ مع صورة لقديس اليوم و مواضيع مختلفة متعلّقة بالسنكسار من مكتبات المدرسة 📁';
    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "السنكسار"; // Nesting level 2

    // A page opened for one day gets its own title and description,
    // so that search engines don't treat the days as copies of each other.
    $metaTitle = $pageTitle;
    $metaDescription = $pageDescription;
    $saintTitles = [];
    foreach ($saintsArray as $saint) {
        $saintTitle = trim(preg_replace('/\s+/u', ' ', strip_tags($saint->{'Title'})));
        if ($saintTitle !== '') {
            $saintTitles[] = $saintTitle;
        }
    }
    if (isset($pageCanonicalUrl) && $saintTitles) {
        $monthNames = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
        $dayName = trim($rowSeneksar['DateEbty']) . ' (' . (int) $neededDay . ' ' . $monthNames[(int) $neededMonth - 1] . ')';
        $metaTitle = 'سنكسار ' . $dayName . ': ' . $saintTitles[0] . ' | مدرسة الشمامسة';
        $metaDescription = 'سنكسار يوم ' . $dayName . ': ' . implode('، ', $saintTitles) . '.';
    }
    $metaTitle = htmlspecialchars($metaTitle, ENT_QUOTES, 'UTF-8', false);
    $metaDescription = htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8', false);
    ?>
    <title> <?php echo $metaTitle; ?> </title>
    <meta property="og:title" content="<?php echo $metaTitle; ?>" />

    <meta name="keywords" content="السنكسار، سير القديسين، سنكسار اليوم">

    <!-- Description -->
    <meta name="description" content=" <?php echo $metaDescription; ?> ">
    <meta property="og:description" content="<?php echo $metaDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content="<?php echo $shareURL; ?>" />

    <meta property="og:image" content="<?php echo $pictureURL; ?> ">

    <style>
        @font-face {
            font-family: 'CopticFont';
            src: url('https://assets.madraset-elshamamsa.com/fonts/Avva_Shenouda/Avva_Shenouda.ttf') format('truetype'),
                url('https://assets.madraset-elshamamsa.com/fonts/Avva_Shenouda/avva_shenouda-webfont.woff2') format('woff2'),
                url('https://assets.madraset-elshamamsa.com/fonts/Avva_Shenouda/avva_shenouda-webfont.woff') format('woff');
            /*unicode-range: U+0-10FFFF;*/
        }

        .coptic-text {
            font-family: 'CopticFont';
            direction: ltr;
        }

        .text-large {
            font-size: 20px;
            line-height: 1.8;
        }
    </style>
    <link rel="stylesheet" href="/css/coptic-font.css?v=1">

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/general-v2-head.php'; ?>
</head>

<body class="home-v2 lib-v2 gen-v2 lv-all" onload="initializePage();">
    <header>
        <?php include("common/top-navbar.php"); ?>
    </header>

    <main class="gen-sen lib-tari5">
        <!-- Start breadcrumb -->
        <?php include("common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->

        <!-- Start announcement -->
        <?php include("common/announcement.php"); ?>
        <!-- End announcement -->

        <!-- Start title and description -->
        <section class="container card lv-hero mt-1 mb-2 pb-2">
            <div class="divider-new">
                <h1 class="text-center mx-3 fw-light"><?php echo $pageShortTitle; ?></h1>
            </div>
            <div class="row mb-3">
                <div class="col-12 col-lg-10 offset-lg-1">
                    <p class="lead fw-normal text-center">
                        <?php echo $pageDescription; ?>
                    </p>
                </div>
            </div>
            <div class="form-outline text-center">
                <label for="selectedDate" class="form-label"><i class="fas fa-calendar me-1"></i>اليوم</label>
                <input type="date" id="selectedDate" name="selectedDate" class="form-control-lg mx-2" value=""
                    min="1900-01-01" max="3000-12-31" onchange="handleDateChoice(event);" />
            </div>
        </section>

        <div class="container gen-paper">
            <div class="bg-light d-flex justify-content-between align-items-center py-3">
                <button class="btn btn-xs btn-info btn-rounded" onclick="goToOffset(-1);" aria-label="اليوم السابق"><i
                        class="mx-1 fas fa-angle-double-right"></i></button>
                <ul class="list-unstyled list-inline mb-0">
                    <li class="list-inline-item">
                        <span id="likeCounter" class="badge rounded-pill badge-notification bg-danger"
                            style="display:none; z-index: 100;"></span>
                        <a onclick="likeSeneksar();" class="btn btn-warning btn-md btn-floating lift-landkit"
                            role="button" aria-label="Like Seneksar">
                            <i id="likeFa" class="<?php echo $didUserLike ? 'fas' : 'far'; ?> fa-star fa-lg"> </i>
                        </a>
                    </li>
                    <li class="list-inline-item">
                        <span id="whCounter" class="badge rounded-pill badge-notification bg-danger"
                            style="display:none; z-index: 100;"></span>
                        <a onclick="shareArticleWhatsapp();" class="btn btn-success btn-md btn-floating lift-landkit"
                            role="button" aria-label="Whastapp share">
                            <i class="fab fa-whatsapp fa-lg"> </i>
                        </a>
                    </li>
                    <li class="list-inline-item">
                        <span id="fbCounter" class="badge rounded-pill badge-notification bg-danger"
                            style="display:none; z-index: 100;"></span>
                        <a onclick="shareArticleFb();" class="btn btn-primary btn-md btn-floating lift-landkit"
                            role="button" aria-label="Facebook share">
                            <i class="fab fa-facebook fa-lg"> </i>
                        </a>
                    </li>
                    <li class="list-inline-item">
                        <span id="twCounter" class="badge rounded-pill badge-notification bg-danger"
                            style="display:none; z-index: 100;"></span>
                        <a onclick="shareArticleTwitter();" class="btn btn-dark btn-md btn-floating lift-landkit"
                            role="button" aria-label="Twitter / X share">
                            <i class="fab fa-x-twitter fa-lg"> </i>
                        </a>
                    </li>
                    <li class="list-inline-item">
                        <span id="viewCounter" class="badge rounded-pill badge-notification bg-danger"
                            style="display:none; z-index: 100;"></span>
                        <a class="btn btn-secondary btn-md btn-floating">
                            <i class="fas fa-glasses fa-lg"> </i>
                        </a>
                    </li>
                </ul>
                <button class="btn btn-xs btn-info btn-rounded" onclick="goToOffset(1);" aria-label="اليوم التالي"><i
                        class="mx-1 fas fa-angle-double-left"></i></button>
            </div>
            <hr>
            <section class="text-center">
                <div class="text-center">
                    <div class="badge bg-tari5">
                        <?php
                        echo $rowSeneksar["DateEbty"];
                        ?>
                    </div>
                </div>
                <div class="divider-new my-2">
                    <h1 id="Day" class="mx-3 fw-light"><?= empty($pwaRenderingPublicCopy) ? 'Loading...' : 'السنكسار' ?></h1>
                </div>
                <!--
                <p class="note note-info my-5">
                    لا يُقرأ السنكسار في أسبوع الآلام لأن الكنيسة بتركّز على أحداث البسخة
                </p>
                <p class="note note-info my-5">
                    لا يُقرأ السنكسار في الخمسين المقدسة بل يُستَبدَل بدورة القيامة لأن الكنيسة تحتفل بقيامة السيد
                    المسيح
                </p>
                -->
                <div class="seneksar-div text-readable text-large mx-auto my-3" id="textSeneksar">
                    <div class="text-start card shadow-5 border p-3">
                        <?php if (!empty($pwaRenderingPublicCopy)): ?>
                            <?php
                            $pwaDate = isset($_GET['q']) ? $rowSeneksar['DateMilady'] :
                                ($monthParameter && $dayParameter
                                    ? date('Y-m-d', mktime(0, 0, 0, $monthParameter, $dayParameter, $yearParameter))
                                    : date('Y-m-d'));
                            $pwaDate = htmlspecialchars($pwaDate, ENT_QUOTES, 'UTF-8');
                            ?>
                            <h2 class="text-tari5">سير القديسين</h2>
                            <p>التاريخ <time datetime="<?= $pwaDate ?>"><?= $pwaDate ?></time></p>
                        <?php else: ?>
                            <h2 class="text-tari5"><i class="fas fa-users me-2"></i>سنكسار اليوم</h2>
                        <?php endif; ?>
                        <ul>
                    <?php
                    for ($i = 0; $i < sizeof($saintsArray); $i++) {
                        $currentSaint = $saintsArray[$i];
                        echo '<li><a href="#saint' . $i . '">' . $currentSaint->{'Title'} . '</a></li>';
                    }
                    echo '
                    </ul>
                    </div>
                    <hr class="my-5">';

                    for ($i = 0; $i < sizeof($saintsArray); $i++) {
                        $currentSaint = $saintsArray[$i];

                        echo '
                        <div id="saint' . $i . '">
                        <h3 class="mb-5 text-tari5">' . $currentSaint->{'Title'} . '</h3>';

                        if ($currentSaint->{'PictureURL'} != "")
                            echo '<div class = "clearfix">  <div class="float-lg-end col-12 text-center my-3 px-2" id="col-img-' . $i . '">
                                <img src="' . $currentSaint->{'PictureURL'} . '" class="rounded img-fluid mx-auto my-3" id="img-' . $i . '" alt="">
                                    </div>';

                        $textArray = $currentSaint->{'Text'};
                        echo "<div>";
                        for ($j = 0; $j < sizeof($textArray); $j++) {
                            if ($j < sizeof($textArray) - 1)
                                echo "<p class='text-start'>" . $textArray[$j] . "</p>";
                            else
                                echo "<p class='text-center'>" . $textArray[$j] . "</p>";
                        }
                        echo "</div>";

                        if ($currentSaint->{'PictureURL'} != "")
                            echo "</div>";

                        if (($siteArray[$i] ?? null) != null || ($quoteSaint && $i == $quoteSaintOrder)) {
                            echo "<h4 class='fw-bold lead text-start mb-2'><i class='fas fa-gifts me-2'></i>مواد إضافية</h4>";
                            echo "<ul class='text-start list-unstyled'>";
                            if (($siteArray[$i] ?? null) != null) {
                                $elementsArray = $siteArray[$i]->{'Elements'};
                                for ($j = 0; $j < sizeof($elementsArray); $j++) {
                                    echo '<li class="mt-2"><i class="fas fa-lightbulb text-warning me-2"></i><a href="' . $elementsArray[$j]->{'URL'} . '">' . $elementsArray[$j]->{'Caption'} . '</a></li>';
                                }
                            }
                            // Automatic link to AqwalAba2
                            // Add saint order of seneksar of the day to AqwalAba2, otherwise it will appear for all saints of this day
                            if ($quoteSaint && $i == $quoteSaintOrder) {
                                echo '<li class="mt-2"><i class="fas fa-lightbulb text-warning me-2"></i>
                                <a href="https://madraset-elshamamsa.com/articles/html/AqwalAba2.php?q=' . $quoteSaint . '"> نقدر نقرا تأمل على أقوال ' . $quoteSaint . '</a></li>';
                            }
                            echo '</ul>
                        </div>';
                        }
                        if ($i < sizeof($saintsArray) - 1)
                            echo '<hr class="my-5">';
                    }
                    ?>
                </div>
            </section>
        </div>

        <!-- Start Contact Us Section -->
        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/library/v2/cast-kiro.webp?v=1" alt="" loading="lazy">
        <?php
        $stringForContactUs = "إيه رأيك في الصفحة دي و فكرتها؟ هل طريقة عرض السنكسار كده أسهل في القراية و المتابعة؟ هل الصور و المواد الإضافية من الموقع مفيدة لفهم السنكسار؟ ...";
        include 'common/contact-us-form.php'; ?>
        </div>
        <!-- End Contact Us Section-->
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <!-- Trophy Modals -->
    <?php
    $isFromMyAccount = false;
    include $_SERVER['DOCUMENT_ROOT'] . "/trophies/seneksar.html";
    ?>

    <!-- SCRIPTS -->
    <?php include 'common/script-includes.php'; ?>
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/validate-forms.js'); ?>"></script>

    <script>
        var neededDay = <?php echo $neededDay; ?>;
        var neededMonth = <?php echo $neededMonth; ?> - 1;
        var neededYear = <?php echo $yearParameter; ?>;
        var seneksarId = <?php echo $seneksarId; ?>;
        var toLike = <?php echo $didUserLike ? 0 : 1; ?>;
        var d = new Date();

        function initializePage() {
            showDate();
            incrementViewsCounter();
            checkImagesSizes();
        }

        function checkImagesSizes() {
            var nbImages = <?php if ($saintsArray)
                echo sizeof($saintsArray);
            else
                echo 0; ?>;
            var i;
            for (i = 0; i < nbImages; i++) {
                if (document.getElementById("img-" + i)) {
                    var currentWidth = document.getElementById("img-" + i).width;
                    var currentHeight = document.getElementById("img-" + i).height;
                    if (currentWidth < 1.8 * currentHeight && currentWidth < 750) {
                        document.getElementById("col-img-" + i).classList.add("col-lg-6");
                    }
                }
            }
            //console.log(document.getElementById("img-3").width);

            // Loading here is done => we can change classes here
        }

        function showDate() {
            d.setFullYear(neededYear, neededMonth, neededDay)

            options = {
                weekday: 'long',
                month: 'short',
                day: 'numeric',
            };

            document.getElementById("Day").innerHTML = d.toLocaleDateString('ar-EG', options);
            document.getElementById("selectedDate").value = d.toISOString().split('T')[0];
        }

        function goToOffset(offsetCount) {
            d.setDate(d.getDate() + offsetCount);
            window.location.href = "https://madraset-elshamamsa.com/Seneksar.php?m=" + (d.getMonth() + 1) + "&d=" + d.getDate() + "&y=" + d.getFullYear();
        }

        function handleDateChoice(e) {
            if (e.target.value) {
                const neededDate = new Date(e.target.value);
                const year = neededDate.getFullYear();
                const month = neededDate.getMonth() + 1;
                const day = neededDate.getDate();
                window.location.href = "https://madraset-elshamamsa.com/Seneksar.php?m=" + month + "&d=" + day + "&y=" + year;
            }
        }

        // Social counters
        var nbLikes = <?php echo $nbLikes; ?>;
        var nbFb = <?php echo $nbFb; ?>;
        var nbTwitter = <?php echo $nbTwitter; ?>;
        var nbWhatsapp = <?php echo $nbWhatsapp; ?>;
        var nbDownload = <?php echo $nbDownload; ?>;
        setLikeCounter();
        setFbCounter();
        setTwitterCounter();
        setWhatsappCounter();

        function setLikeCounter() {
            if (nbLikes > 0) $("#likeCounter").css("display", "inline");
            else $("#likeCounter").css("display", "none");
            $("#likeCounter").text(nbLikes);
        }

        function setFbCounter() {
            if (nbFb > 0) $("#fbCounter").css("display", "inline");
            else $("#fbCounter").css("display", "none");
            $("#fbCounter").text(nbFb);
        }

        function setTwitterCounter() {
            if (nbTwitter > 0) $("#twCounter").css("display", "inline");
            else $("#twCounter").css("display", "none");
            $("#twCounter").text(nbTwitter);
        }

        function setWhatsappCounter() {
            if (nbWhatsapp > 0) $("#whCounter").css("display", "inline");
            else $("#whCounter").css("display", "none");
            $("#whCounter").text(nbWhatsapp);
        }

        // Social counters
        var nbViews = 0; // Placeholder

        setViewsCounter();

        function setViewsCounter() {
            if (nbViews > 0) $("#viewCounter").css("display", "inline");
            else $("#viewCounter").css("display", "none");
            $("#viewCounter").text(nbViews);
        }

        function incrementViewsCounter() {
            // This is now handled by the module hydration logic below
        }

        // Module Script for Hydration
    </script>
    <script type="module">
        import { hydrateStats, performStatsAction } from './js/api/stats_v3.js';

        // Expose to window for legacy onclick handlers
        window.hydrateStats = hydrateStats;
        window.performStatsAction = performStatsAction;

        // Hydrate stats immediately
        hydrateStats('seneksar', seneksarId);

        // Record view
        performStatsAction('seneksar', seneksarId, 'view');
    </script>
    <script>
        // FB share
        var ArticleURL = <?php echo "'https://madraset-elshamamsa.com/Seneksar.php?m=" . $neededMonth . "&d=" . $neededDay . "'"; ?>;
        var ArticleTitle = "سنكسار اليوم من مدرسة الشمامسة";

        window.fbAsyncInit = function () {
            FB.init({
                appId: '183500542062900',
                xfbml: true,
                version: 'v23.0'
            });
        };
        (function (d, s, id) {
            var js, fjs = d.getElementsByTagName(s)[0];
            if (d.getElementById(id)) {
                return;
            }
            js = d.createElement(s);
            js.id = id;
            js.src = "https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v23.0";
            fjs.parentNode.insertBefore(js, fjs);
        }(document, 'script', 'facebook-jssdk'));

        async function shareArticleFb() {
            // Share on FB
            FB.ui({
                method: 'share',
                href: ArticleURL,
                quote: ArticleTitle,
                display: 'dialog'
            });

            await performStatsAction('seneksar', seneksarId, 'share', { detail: 'fb' });
        }

        // Twitter share
        async function shareArticleTwitter() {
            var message = ArticleTitle + encodeURIComponent("\n");
            var twitter_url = "https://twitter.com/intent/tweet?text=" + message + "&url=" + encodeURIComponent(ArticleURL);

            // Share on Twitter
            window.open(twitter_url, '_blank');
            // Increment counter
            await performStatsAction('seneksar', seneksarId, 'share', { detail: 'twitter' });
        }

        // Whatsapp share
        async function shareArticleWhatsapp() {
            var message = ArticleTitle;

            // Increment counter
            await performStatsAction('seneksar', seneksarId, 'share', { detail: 'whatsapp' });

            // Share on Whatsapp
            if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
                var whatsapp_url = "whatsapp://send?text=" + encodeURIComponent(ArticleURL) + " \n" + message;
                window.location.href = whatsapp_url;
            } else {
                var whatsapp_url = "https://web.whatsapp.com/send?text=" + encodeURIComponent(ArticleURL) + " \n" + message;
                window.open(whatsapp_url, '_blank');
            }
        }

        async function likeSeneksar() {
            const data = await performStatsAction('seneksar', seneksarId, 'like', { toLike: toLike });

            if (!data) return;

            if (data.status === 'unauthorized') {
                Toastify({
                    text: data.message || "اعمل Log In عشان نقدر نحتفظ لك بصفحات السنكسار اللي بتحبها",
                    duration: 5000,
                    destination: "https://madraset-elshamamsa.com/login.php",
                    newWindow: false,
                    close: true,
                    gravity: "top",
                    position: "right",
                    stopOnFocus: true
                }).showToast();
                return;
            }

            if (data.code == 4) {
                Toastify({
                    text: "زودنا صفحة السنكسار في صفحة (حسابي)",
                    duration: 5000,
                    destination: "https://madraset-elshamamsa.com/myAccount.php",
                    newWindow: false,
                    close: true,
                    gravity: "top",
                    position: "right"
                }).showToast();

                toLike = 0;
                const myModalEl = document.getElementById(data.responseTrophy);
                const modal = new mdb.Modal(myModalEl);
                modal.show();
            } else if (data.code == 1) {
                Toastify({
                    text: "زودنا صفحة السنكسار في صفحة (حسابي)",
                    duration: 5000,
                    destination: "https://madraset-elshamamsa.com/myAccount.php",
                    newWindow: false,
                    close: true,
                    gravity: "top",
                    position: "right"
                }).showToast();
                toLike = 0;
            } else if (data.code == 2) {
                Toastify({
                    text: "شيلنا صفحة السنكسار من صفحة (حسابي)",
                    duration: 5000,
                    destination: "https://madraset-elshamamsa.com/myAccount.php",
                    newWindow: false,
                    close: true,
                    gravity: "top",
                    position: "right"
                }).showToast();
                toLike = 1;
            }
        }
    </script>

</body>

</html>
