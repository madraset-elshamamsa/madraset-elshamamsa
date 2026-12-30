<?php include "php/landing-page-start.php"; ?>
<?php include $_SERVER['DOCUMENT_ROOT'] . "/common/library-store.php"; ?>
<?php
$pwaProjectHome = empty($pwaRenderingPublicCopy) && ($_SERVER['HTTP_X_PWA_NAVIGATION'] ?? '') === '1'
    && parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) === '/';
if ($pwaProjectHome) {
    require_once __DIR__ . '/pwa/reading-copy.php';
    ob_start();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include 'common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <link rel="stylesheet" href="https://madraset-elshamamsa.com/css/home-v2.css?v=4">
    <link rel="stylesheet" href="https://madraset-elshamamsa.com/css/home-start.css?v=1">
    <?php
    $pageTitle = "الصفحة الرئيسية | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";
    echo '<title>' . $pageTitle . '</title>';
    ?>
    <meta name="keywords" content="مدرسة الشمامسة،
        منهج طقس الكنيسة، تعليم اللغة القبطية، مكتبة ألحان الكنيسة، كنيسة السيدة العذراء بالدقي">
    <meta name="description" content="مدرسة شمامسة مار إفرام السرياني بكنيسة العدرا الدقي ...
        هدفنا تعليم شمامستنا و شعبنا من مختلف الأعمار الاستمتاع بصلوات الكنيسة .. بطقسها و لغتها القبطية و ألحانها.
    ادخل على صفحتنا عشان تشوف مناهجنا و كتبنا و دروسنا لكل المراحل العمرية.">

    <style>
        /* Keep the launch screen styled before the app bundle is ready. */
        #pwa-launch-screen {
            position: fixed;
            inset: 0;
            z-index: 1100;
            display: grid;
            place-items: center;
            background: #4673a2;
        }

        #pwa-launch-screen img {
            width: min(84vw, 84vh);
            height: auto;
        }

        #post-of-the-day-ad {
            margin-top: 110px;
        }

        .animation {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-fill-mode: both;
            animation-fill-mode: both;
        }

        @media (prefers-reduced-motion) {
            .animation {
                -webkit-transition: none !important;
                transition: none !important;
                -webkit-animation: unset !important;
                animation: unset !important
            }
        }

        @-webkit-keyframes pulse {
            0% {
                -webkit-transform: scaleX(1);
                transform: scaleX(1)
            }

            50% {
                -webkit-transform: scale3d(1.05, 1.05, 1.05);
                transform: scale3d(1.05, 1.05, 1.05)
            }

            to {
                -webkit-transform: scaleX(1);
                transform: scaleX(1)
            }
        }

        @keyframes pulse {
            0% {
                -webkit-transform: scaleX(1);
                transform: scaleX(1)
            }

            50% {
                -webkit-transform: scale3d(1.05, 1.05, 1.05);
                transform: scale3d(1.05, 1.05, 1.05)
            }

            to {
                -webkit-transform: scaleX(1);
                transform: scaleX(1)
            }
        }

        .pulse {
            -webkit-animation-name: pulse;
            animation-name: pulse;
            /* EAS */
            animation-iteration-count: infinite;
            animation-duration: 2s;
        }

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
    </style>
    <link rel="stylesheet" href="/css/coptic-font.css?v=1">

</head>

<body class="home-v2">
    <template id="pwa-launch-template">
        <div id="pwa-launch-screen" aria-hidden="true">
            <img src="https://assets.madraset-elshamamsa.com/images/icons/icon-512x512.png" alt="" width="512" height="512">
        </div>
    </template>
    <script>
        (() => {
            const launchUrl = new URL(location.href);
            if (launchUrl.searchParams.get('pwa_launch') !== '1') return;

            launchUrl.searchParams.delete('pwa_launch');
            history.replaceState(history.state, '', launchUrl);

            const isAndroid = navigator.userAgentData?.platform === 'Android'
                || /\bAndroid\b/.test(navigator.userAgent);
            if (!isAndroid || !matchMedia('(display-mode: standalone)').matches) return;

            const screen = document.getElementById('pwa-launch-template').content.firstElementChild.cloneNode(true);
            document.body.prepend(screen);

            const timeout = setTimeout(dismiss, 2500);
            function dismiss() {
                clearTimeout(timeout);
                screen.remove();
            }

            const pageReady = new Promise(resolve => {
                document.addEventListener('DOMContentLoaded', resolve, { once: true });
            });
            // Give the decoded logo a brief moment on screen, even when the page loads quickly.
            const logoShown = screen.querySelector('img').decode().then(
                () => new Promise(resolve => setTimeout(resolve, 250))
            );
            Promise.all([pageReady, logoShown]).then(dismiss, dismiss);
        })();
    </script>
    <header>
        <?php include("common/top-navbar.php"); ?>
    </header>

    <main class="h2-home">
        <?php $homeArt = 'https://assets.madraset-elshamamsa.com/images/home/v2/'; ?>
        <!-- Post of the day -->
        <div class="container px-0 h2-top">
            <a id="post-of-the-day-ad" class="h2-day" href="https://madraset-elshamamsa.com/page-of-the-day.php">
                <span class="h2-day-text"><b id="fetch-post-of-the-day">صفحة اليوم</b><small>مع آية و سنكسار و سؤال اليوم</small></span>
                <i class="fas fa-arrow-left h2-day-go" aria-hidden="true"></i>
            </a>
        </div>

        <!-- The visitor's libraries: hidden until the visitor answers "ابدأ من هنا" (js/home-start.js) -->
        <section class="container px-0 h2-start d-print-none" id="h2-start" aria-labelledby="h2-start-title" hidden>
            <div class="h2-start-head">
                <h2 id="h2-start-title">مكتباتك</h2>
                <button type="button" class="h2-guide-round" data-guide-open aria-label="غيّر اختياراتك"><i class="fas fa-sliders" aria-hidden="true"></i></button>
            </div>
            <div class="h2-start-libs"></div>
        </section>
        <script>
            // Keep its place before the module loads, so the page doesn't jump.
            try { document.getElementById('h2-start').hidden = !localStorage.getItem('shamamsa-start-v1'); } catch { /* No storage. */ }
        </script>

        <?php include("common/announcement.php"); ?>

        <!-- Hero -->
        <section class="h2-hero">
            <div class="h2-sky" aria-hidden="true">
                <div class="h2-stars"></div><div class="h2-sun"></div>
                <svg class="h2-cloud" style="top:120px;left:2%;width:100px" viewBox="0 0 120 60"><path d="M22 52 Q4 52 6 38 Q8 26 22 28 Q24 10 44 12 Q56 0 72 10 Q92 6 96 26 Q116 26 114 40 Q112 52 98 52Z"/></svg>
                <svg class="h2-cloud" style="top:26px;left:30%;width:90px;animation-duration:55s" viewBox="0 0 120 60"><path d="M22 52 Q4 52 6 38 Q8 26 22 28 Q24 10 44 12 Q56 0 72 10 Q92 6 96 26 Q116 26 114 40 Q112 52 98 52Z"/></svg>
            </div>
            <div class="container h2-hero-grid">
                <div class="h2-hero-text">
                    <span class="h2-pill">صلّي .. سبّح .. استمتع</span>
                    <h1>مدرسة شمامسة<br>مار أفرام السرياني</h1>
                    <div class="h2-church">كنيسة السيدة العذراء بالدقي</div>
                    <p class="h2-lead">مدرسة و مكتبة إلكترونية هدفها خدمة شمامسة و شعب الكنيسة من كل الأعمار عشان نستمتع بكل حاجة كنيستنا الرائعة بتقدّمها لنا</p>
                    <p class="h2-typed">🎁 <span class="typed-element"></span></p>
                    <div class="h2-ctas">
                        <a class="h2-btn h2-btn-green" href="#categoriesSection" data-guide-open>ابدأ من هنا <i class="fas fa-play" aria-hidden="true"></i></a>
                        <a class="h2-btn" href="https://madraset-elshamamsa.com/page-of-the-day.php">صفحة اليوم <i class="fas fa-sun" aria-hidden="true"></i></a>
                    </div>
                </div>
                <div class="h2-hero-art">
                    <div class="h2-glow"></div>
                    <figure class="h2-photo"><img src="https://assets.madraset-elshamamsa.com/images/hero-image-md.webp?v=1" alt="صورة أبونا يشوع تيمور مع المخدومين في حصة طقس" width="544" height="383" fetchpriority="high"></figure>
                    <img class="h2-cast" src="<?php echo $homeArt; ?>cast-group.webp?v=1" alt="" width="700" height="535">
                </div>
            </div>
            <svg class="h2-hills" viewBox="0 0 1440 190" preserveAspectRatio="none" aria-hidden="true">
                <path class="h2-hill-back" d="M0 120 C 240 40, 480 60, 720 110 S 1200 160, 1440 80 V190 H0Z"/>
                <path class="h2-hill-front" d="M0 150 C 300 90, 600 120, 900 150 S 1300 140, 1440 120 V190 H0Z"/>
                <path class="h2-hill-paper" d="M0 190 V178 C 400 170, 1000 172, 1440 178 V190Z"/>
            </svg>
        </section>

        <div class="h2-path" aria-hidden="true"><svg viewBox="0 0 120 130"><path d="M60 0 C 10 40, 110 70, 60 130"/></svg><span class="h2-flag" style="background:#27ae60;color:#fff"><i class="fas fa-location-dot"></i></span></div>

        <?php include 'php/home/learn-section.php'; ?>

        <div class="h2-path" aria-hidden="true"><svg viewBox="0 0 120 130"><path d="M60 0 C 110 40, 10 70, 60 130"/></svg><span class="h2-flag" style="background:#ffc83d;color:#2b2346"><i class="fas fa-star"></i></span></div>

        <!-- New pages (filled by js/home-v2.js) -->
        <section class="container h2-newp h2-reveal" id="fetch-new-articles" hidden aria-labelledby="h2-newp-title">
            <h2 class="h2-title" id="h2-newp-title">صفحات جديدة</h2>
            <div class="h2-rail" id="h2-rail"></div>
            <div class="h2-rail-nav"><button type="button" data-d="1" aria-label="اللي قبل"><i class="fas fa-arrow-right"></i></button><button type="button" data-d="-1" aria-label="اللي بعد"><i class="fas fa-arrow-left"></i></button></div>
        </section>

        <div class="h2-path" aria-hidden="true"><svg viewBox="0 0 120 130"><path d="M60 0 C 10 40, 110 70, 60 130"/></svg><span class="h2-flag" style="background:#4673a2;color:#fff"><i class="fas fa-users"></i></span></div>

        <!-- About -->
        <section class="container h2-about h2-reveal" aria-labelledby="h2-about-title">
            <h2 class="h2-title" id="h2-about-title">عن المدرسة</h2>
            <div class="h2-about-grid">
                <figure class="h2-polaroid">
                    <div class="h2-tape"></div>
                    <img src="https://assets.madraset-elshamamsa.com/images/MadrasaTeam.jpg" alt="صورة لمجموعة من خدّام المدرسة في حفلة البداية سنة 2016" width="960" height="640" loading="lazy">
                    <figcaption>حفلة البداية 2016</figcaption>
                    <img class="h2-peek" src="<?php echo $homeArt; ?>cast-mariam.webp?v=1" alt="" loading="lazy">
                </figure>
                <div>
                    <ul class="h2-facts">
                        <li style="--c:#4673a2"><i class="fas fa-users" aria-hidden="true"></i>إحنا مجموعة من الخدام من شباب و شابات كنيسة العدرا الدقي</li>
                        <li style="--c:#27ae60"><i class="fas fa-hands-helping" aria-hidden="true"></i>بدأت خدمتنا في سبتمبر 2016 بمباركة و تشجيع كهنة و خدّام كنيستنا</li>
                        <li style="--c:#e8505b"><i class="fas fa-bullseye" aria-hidden="true"></i>هدفنا تعليم ولادنا و بناتنا من الصغر (من مرحلة حضانة) يستمتعوا بصلوات الكنيسة</li>
                        <li style="--c:#e4a11b"><i class="fas fa-grin-beam" aria-hidden="true"></i>مناهجنا مكتوبة بلغة سهلة و بالصور عشان تسهّل القراية و توصّل المعلومة</li>
                    </ul>
                    <div class="h2-btns">
                        <a class="h2-btn" href="https://madraset-elshamamsa.com/Aboutus.php">معلومات أكتر عن المدرسة <i class="fas fa-arrow-left" aria-hidden="true"></i></a>
                        <a class="h2-btn h2-btn-navy" href="https://madraset-elshamamsa.com/manhag/Books.php"><i class="fas fa-download" aria-hidden="true"></i> تحميل كتب المدرسة</a>
                    </div>
                </div>
            </div>
        </section>

        <div class="h2-path" aria-hidden="true"><svg viewBox="0 0 120 130"><path d="M60 0 C 110 40, 10 70, 60 130"/></svg><span class="h2-flag" style="background:#e8505b;color:#fff"><i class="fas fa-heart"></i></span></div>

        <?php include 'php/home/benefit-cards.php'; ?>

        <div class="h2-path" aria-hidden="true"><svg viewBox="0 0 120 130"><path d="M60 0 C 10 40, 110 70, 60 130"/></svg><span class="h2-flag" style="background:#9b7bff;color:#fff"><i class="fas fa-comment"></i></span></div>

        <!-- Contact -->
        <div class="h2-contact h2-reveal">
            <img class="h2-contact-kid" src="<?php echo $homeArt; ?>cast-mina.webp?v=1" alt="" loading="lazy">
            <?php
            $stringForContactUs = "يهمنا نعرف رأيك في الموقع و المدرسة عموماً ...";
            include 'common/contact-us-form.php'; ?>
        </div>
    </main>

    <?php include 'php/home/start-guide.php'; ?>

    <div class="h2-footer">
        <svg class="h2-foot-hills" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0 H1440 V40 C 1100 110, 800 20, 480 70 S 120 60, 0 90Z"/></svg>
        <img class="h2-walk" src="<?php echo $homeArt; ?>cast-group.webp?v=1" alt="" loading="lazy">
        <?php include("common/footer.php"); ?>
    </div>

    <!-- SCRIPTS -->
    <script type="module" src="https://madraset-elshamamsa.com/js/api/post-of-the-day.js"></script>
    <script type="module" src="https://madraset-elshamamsa.com/js/home-v2.js?v=2"></script>
    <script type="module" src="https://madraset-elshamamsa.com/js/home-start.js?v=1"></script>
    <?php include 'common/script-includes.php'; ?>
    <!--<script type="module">
        import { userLoggedIn } from 'https://madraset-elshamamsa.com/js/api/users.js';
        console.log(userLoggedIn);
    </script>-->
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/validate-forms.js'); ?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/typed.js/2.0.12/typed.min.js"></script>

    <script>
        var typed = new Typed('.typed-element', {
            strings: [
                'مناسب للأجهزة المختلفة',
                'طريقة كتابة بسيطة لجميع الأعمار',
                'معظمه من خدام وشمامسة كنيستنا',
                'موقع حي (يتم تحديثه باستمرار)'
            ],
            typeSpeed: 80,
            startDelay: 500,
            backSpeed: 20,
            shuffle: false,
            backDelay: 1500,
            loop: true
        });

        // Reload images async
        function ReLoadImages() {
            $('img[data-lazysrc]').each(function () {
                //* set the img src from data-src
                $(this).attr('src', $(this).attr('data-lazysrc'));
            });
        }

        document.addEventListener('readystatechange', event => {
            if (event.target.readyState === "interactive") { //or at "complete" if you want it to execute in the most last state of window.
                ReLoadImages();
            }
        });
    </script>

</body>

</html>
<?php if ($pwaProjectHome) { echo pwa_publish_home_projection(ob_get_clean()); } ?>
