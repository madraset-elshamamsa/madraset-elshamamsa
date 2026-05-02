<?php
/* Use new MDB package */
$useMdbNew = 1;
$skipCookie = true; // SSG: prevent session/cookie headers for Cloudflare caching
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include 'common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "Notifications FAQ | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "Shortcut and Notifications"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta name="keywords" content="">

    <?php $pageDescription = "إزاي تشترك في notifications مدرسة الشمامسة و تعمل shortcut للموقع على جهازك";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>

    <style>
    </style>

</head>

<body>

    <header>
        <?php include("common/top-navbar.php"); ?>
    </header>

    <main>
        <!-- Start breadcrumb -->
        <?php include("common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->
        <?php include("common/announcement.php"); ?>

        <!-- Start title and description -->
        <section class="container card mt-1 mb-2">
            <div class="divider-new">
                <h1 class="text-center mx-3 fw-light"><?php echo $pageShortTitle; ?></h1>
            </div>
            <div class="row">
                <div class="col-12 col-lg-10 offset-lg-1">
                    <p class="lead fw-normal text-center">
                        <?php echo $pageDescription; ?>
                    </p>
                </div>
            </div>
        </section>
        <!-- End title and description -->

        <!-- Start post of the day section -->
        <section class="container card py-3 mb-5">
            <!--<h1 class="h2">عشان تشترك</h1>-->
            <p>
                الخطوات حسب الجهاز بتاعك
            </p>
            <div class="accordion mb-3" id="androidSubscribe">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="androidCard">
                        <button data-mdb-collapse-init class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapse2" aria-expanded="true" aria-controls="collapse2">
                            <i class="fab fa-android me-2"></i>
                            Android
                        </button>
                    </h2>
                    <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="androidCard" data-mdb-parent="#androidSubscribe">
                        <div class="accordion-body text-large text-readable">
                            استخدم
                            <span class="font-weight-bold">
                                Google Chrome
                            </span>
                            <br>
                            <img class="img-fluid mx-md-2 mb-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/Chrome.png">

                            <hr>

                            <h2 class="text-nav fw-light">لو عايز تشترك في ال notifications</h2>
                            <ol>
                                <li class="mt-4">
                                    ادخل على
                                    <a href="https://madraset-elshamamsa.com/" target="_blank">الصفحة الرئيسية</a>
                                </li>
                                <li class="mt-4">
                                    دوس على
                                    <span class="font-weight-bold">
                                        الجرس
                                    </span>
                                    اللي على الشمال تحت في صفحة الموقع و بعدين (عايز أشترك)
                                    <br>
                                    <img class="img-fluid mx-md-2 m-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/BellSubscribe.jpg">
                                </li>
                                <li class="mt-4">
                                    دوس على
                                    <span class="font-weight-bold">
                                        Allow
                                    </span>
                                    <br>
                                    <img class="img-fluid mx-md-2 m-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/ChromeNativeNotifications.jpg">
                                </li>
                                <li class="mt-4">
                                    هاتلاقي notification جات لك ترحب بك
                                    <br>
                                    <img class="img-fluid mx-md-2 mb-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/TestNotification.jpg">
                                </li>
                            </ol>

                            <p class="note note-success my-5">
                                <i class="fas fa-thumbs-up amber-text me-2"></i>
                                كده يبقى انت اشتركت
                            </p>

                            <hr class="my-5">

                            <h2 class="text-nav fw-light">لو عايز تعمل shortcut للموقع على جهازك</h2>
                            <p>
                                دي هاتعمل shortcut للموقع على جهازك بحيث تدخل عليه بسهولة بعد كده
                            </p>
                            <ol>
                                <li class="mt-4">
                                    ادخل على
                                    <a href="https://madraset-elshamamsa.com/" target="_blank">الصفحة الرئيسية</a>
                                    <br>
                                    و دوس على ال3 نقاط اللي عاليمين فوق في ال browser
                                    <br>
                                    و اختار
                                    <span class="fw-bold">Install app</span>
                                    <br>
                                    <img class="img-fluid mx-md-2 m-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/AndroidInstall.jpg">
                                </li>
                                <li class="mt-4">
                                    هاتلاقي shortcut تقدر تحطّها على home screen عشان تفتح منها بعد كده
                                    <br>
                                    <img class="img-fluid mx-md-2 m-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/Shortcut.JPG">
                                </li>
                            </ol>

                            <p class="note note-success my-5">
                                <i class="fas fa-thumbs-up amber-text me-2"></i>
                                كده بقى الموقع عندك كأنه application
                            </p>

                            <hr class="my-5">

                            <h2 class="text-nav fw-light">لو عايز تلغي اشتراكك في ال notifications</h2>
                            <ol>
                                <li class="mt-4">
                                    دوس على الجرس و اختار (مش دلوقتي)
                                    <br>
                                    <img class="img-fluid mx-md-2 m-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/Unsubscribe.jpg">
                                </li>
                            </ol>
                            <p class="note note-success my-5">
                                <i class="fas fa-thumbs-up amber-text me-2"></i>
                                كده مش هيجيلك notifications ... لو عايز يجيلك تاني، دوس على الجرس و اشترك تاني
                            </p>

                        </div>
                    </div>
                </div>
            </div>
            <div class="accordion mb-3" id="laptopSubscribe">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="laptopCard">
                        <button data-mdb-collapse-init class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            <i class="fab fa-windows me-2"></i>
                            Windows
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="laptopCard" data-mdb-parent="#laptopSubscribe">
                        <div class="accordion-body text-large text-readable">
                            استخدم
                            <span class="font-weight-bold">
                                Google Chrome
                            </span>
                            <br>
                            <img class="img-fluid mx-md-2 mb-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/Chrome.png">

                            <hr>

                            <h2 class="text-nav fw-light">لو عايز تشترك في ال notifications</h2>
                            <ol>
                                <li class="mt-4">
                                    ادخل على
                                    <a href="https://madraset-elshamamsa.com/" target="_blank">الصفحة الرئيسية</a>
                                </li>
                                <li class="mt-4">
                                    دوس على
                                    <span class="font-weight-bold">
                                        الجرس
                                    </span>
                                    اللي على الشمال تحت في صفحة الموقع و بعدين (عايز أشترك)
                                    <br>
                                    <img class="img-fluid mx-md-2 m-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/BellSubscribe.jpg">
                                </li>
                                <li class="mt-4">
                                    دوس على
                                    <span class="font-weight-bold">
                                        Allow
                                    </span>
                                    <br>
                                    <img class="img-fluid mx-md-2 m-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/ChromeNativeNotifications.jpg">
                                </li>
                                <li class="mt-4">
                                    هاتلاقي notification جات لك ترحب بك
                                    <br>
                                    <img class="img-fluid mx-md-2 mb-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/TestNotification.jpg">
                                </li>
                            </ol>

                            <p class="note note-success my-5">
                                <i class="fas fa-thumbs-up amber-text me-2"></i>
                                كده يبقى انت اشتركت
                            </p>

                            <hr class="my-5">

                            <h2 class="text-nav fw-light">لو عايز تعمل shortcut للموقع على جهازك</h2>
                            <p>
                                دي هاتعمل shortcut للموقع على جهازك بحيث تدخل عليه بسهولة بعد كده
                            </p>
                            <ol>
                                <li class="mt-4">
                                    ادخل على
                                    <a href="https://madraset-elshamamsa.com/" target="_blank">الصفحة الرئيسية</a>
                                    و اعمل install للموقع (العلامة اللي معمول عليها أصفر في الصورة)
                                    <br>
                                    <img class="img-fluid mx-md-2 m-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/ChromeInstall.JPG">
                                </li>
                                <li class="mt-4">
                                    اختار
                                    <span class="font-weight-bold">
                                        Install
                                    </span>
                                    <br>
                                    <img class="img-fluid mx-md-2 m-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/InstallApp.jpg">
                                </li>
                                <li class="mt-4">
                                    هاتلاقي الموقع فتح كأنه application و هاتلاقي shortcut على desktop عشان تفتح منها بعد كده
                                    <br>
                                    <img class="img-fluid mx-md-2 m-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/Shortcut.JPG">
                                </li>
                            </ol>

                            <p class="note note-success my-5">
                                <i class="fas fa-thumbs-up amber-text me-2"></i>
                                كده بقى الموقع عندك كأنه application
                            </p>

                            <hr class="my-5">

                            <h2 class="text-nav fw-light">لو عايز تلغي اشتراكك في ال notifications</h2>
                            <ol>
                                <li class="mt-4">
                                    دوس على الجرس و اختار (مش دلوقتي)
                                    <br>
                                    <img class="img-fluid mx-md-2 m-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/Unsubscribe.jpg">
                                </li>
                            </ol>
                            <p class="note note-success my-5">
                                <i class="fas fa-thumbs-up amber-text me-2"></i>
                                كده مش هيجيلك notifications ... لو عايز يجيلك تاني، دوس على الجرس و اشترك تاني
                            </p>

                        </div>
                    </div>
                </div>
            </div>

            <div class="accordion mb-3" id="appleSubscribe">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="appleCard">
                        <button data-mdb-collapse-init class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapse3" aria-expanded="true" aria-controls="collapse3">
                            <i class="fab fa-apple me-2"></i>
                            Apple
                        </button>
                    </h2>
                    <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="appleCard" data-mdb-parent="#appleSubscribe">
                        <div class="accordion-body text-large text-readable">
                            استخدم
                            <span class="font-weight-bold">
                                Safari
                            </span>
                            <img class="img-fluid mx-md-2 mb-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/Safari.jpg">
                            <br>
                            و لو على iPhone أو iPad لازم يبقى
                            <span class="font-weight-bold">
                                iOS 16.4 أو أحدث
                            </span>

                            <hr>

                            <h2 class="text-nav fw-light">اعمل shortcut للموقع على جهازك</h2>
                            <p>
                                دي هاتعمل shortcut للموقع على جهازك بحيث تدخل عليه بسهولة بعد كده ... و لازم عشان تستقبل notifications
                            </p>
                            <ol>
                                <li class="mt-4">
                                    ادخل على
                                    <a href="https://madraset-elshamamsa.com/" target="_blank">الصفحة الرئيسية</a>
                                    من Safari
                                    <br>
                                    لو Safari مش ال default browser ممكن تحتاج تخليه هو ال default browser
                                </li>
                                <li class="mt-4">
                                    و دوس على
                                    <span class="fw-bold">share</span>
                                    <br>
                                    <img class="img-fluid mx-md-2 m-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/SafariShare.jpg">
                                </li>
                                <li class="mt-4">
                                    اختار
                                    <span class="fw-bold">Add to Home Screen</span>
                                    <br>
                                    <img class="img-fluid mx-md-2 m-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/Safari-AddToHome.jpg">
                                </li>
                                <li class="mt-4">
                                    دوس
                                    <span class="fw-bold">Add</span>
                                    <br>
                                    <img class="img-fluid mx-md-2 m-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/Safari-Add.jpg">
                                </li>
                                <li class="mt-4">
                                    هاتلاقي shortcut تقدر تحطّها على home screen عشان تفتح منها بعد كده
                                    <br>
                                    <img class="img-fluid mx-md-2 m-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/Shortcut.JPG">
                                </li>
                            </ol>

                            <p class="note note-success my-5">
                                <i class="fas fa-thumbs-up amber-text me-2"></i>
                                كده بقى الموقع عندك كأنه application
                            </p>

                            <hr class="my-5">

                            <h2 class="text-nav fw-light">لو عايز تشترك في ال notifications</h2>
                            <ol>
                                <li class="mt-4">
                                    دوس على الshortcut اللي عملتها الخطوة اللي فاتت
                                </li>
                                <li class="mt-4">
                                    دوس على
                                    <span class="font-weight-bold">
                                        الجرس
                                    </span>
                                    اللي على الشمال تحت في صفحة الموقع و بعدين (عايز أشترك)
                                    <br>
                                    <img class="img-fluid mx-md-2 m-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/BellSubscribe.jpg">
                                </li>
                                <li class="mt-4">
                                    دوس على
                                    <span class="font-weight-bold">
                                        Allow
                                    </span>
                                    <br>
                                    <img class="img-fluid mx-md-2 m-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/Safari-Allow.jpg">
                                </li>
                                <li class="mt-4">
                                    هاتلاقي notification جات لك ترحب بك
                                    <br>
                                    <img class="img-fluid mx-md-2 mb-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/Safari-WelcomeNotification.jpg">
                                </li>
                            </ol>

                            <p class="note note-success my-5">
                                <i class="fas fa-thumbs-up amber-text me-2"></i>
                                كده يبقى انت اشتركت
                            </p>

                            <hr class="my-5">

                            <h2 class="text-nav fw-light">لو عايز تلغي اشتراكك في ال notifications</h2>
                            <ol>
                                <li class="mt-4">
                                    دوس على الجرس و اختار (مش دلوقتي)
                                    <br>
                                    <img class="img-fluid mx-md-2 m-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/Unsubscribe.jpg">
                                </li>
                            </ol>
                            <p class="note note-success my-5">
                                <i class="fas fa-thumbs-up amber-text me-2"></i>
                                كده مش هيجيلك notifications ... لو عايز يجيلك تاني، دوس على الجرس و اشترك تاني
                            </p>

                        </div>
                    </div>
                </div>
            </div>

        </section>
        <!-- End post of the day section -->
        <!-- Start post of the day section -->
        <!--
        <section class="container card py-3 mb-5" id="myNotifications">
            <h1 class="h2">My Notifications</h1>
            <div class="text-center d-flex justify-content-center align-items-center mb-3" id=loadingSpinner>
                بنحمّل اختياراتك السابقة
                <div class="spinner-border ms-2" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
            <div id="notificationsBanner" class="d-none">
                <p class="note note-warning my-5">
                    <i class="fas fa-info-circle me-2"></i>
                    حضرتك مش مشترك حالياً في ال notifications.
                    <br>
                    برجاء مراجعة التعليمات اللي في الصفحة دي
                </p>
            </div>
            <div id="notificationsSection" class="d-none">
                <p>
                    هنا تقدر تختار الحاجات اللي نبعتلك بيها notifications ... اختار و في الآخر دوس save
                </p>
                <div class="p-2">
                    <p class="note note-info">
                        <i class="fa me-2 fa-bell"></i>
                        نبعت لحضرتك كل يوم من <a href="https://madraset-elshamamsa.com/page-of-the-day.php" target="_blank">صفحة اليوم</a>؟
                    </p>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="dailySelect" />
                        <label class="form-check-label" for="dailySelect">اه، ابعتوا لي كل يوم</label>
                    </div>
                </div>
                <div class="p-2">
                    <p class="note note-info">
                        <i class="fa me-2 fa-bell"></i>
                        بالإضافة لكده، نبعت لحضرتك الصفحات الجديدة أو المناسبة لليوم من أنهي مكتبات؟
                    </p>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="al7anSelect" />
                        <label class="form-check-label" for="al7anSelect">
                            <a href="https://madraset-elshamamsa.com/al7an" target="_blank">
                                مكتبة الألحان
                            </a>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="ta2amolatSelect" />
                        <label class="form-check-label" for="ta2amolatSelect">
                            <a href="https://madraset-elshamamsa.com/articles/html/Al7an.php" target="_blank">
                                مكتبة تأملات الألحان
                            </a>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="taqsSelect" />
                        <label class="form-check-label" for="taqsSelect">
                            <a href="https://madraset-elshamamsa.com/articles/html/Taqs.php" target="_blank">
                                مكتبة الطقس
                            </a>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="copticSelect" />
                        <label class="form-check-label" for="copticSelect">
                            <a href="https://madraset-elshamamsa.com/articles/html/Coptic.php" target="_blank">
                                مكتبة القبطي
                            </a>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="tari5Select" />
                        <label class="form-check-label" for="tari5Select">
                            <a href="https://madraset-elshamamsa.com/articles/html/Coptic.php" target="_blank">
                                مكتبة تاريخ الكنيسة
                            </a>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="bibleSelect" />
                        <label class="form-check-label" for="bibleSelect">
                            <a href="https://madraset-elshamamsa.com/articles/html/bibleSummary.php" target="_blank">
                                مكتبة الكتاب المقدس
                            </a>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="verseSelect" />
                        <label class="form-check-label" for="verseSelect">
                            <a href="https://madraset-elshamamsa.com/verseOfTheDay.php" target="_blank">
                                مكتبة الآيات
                            </a>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="cartoonSelect" />
                        <label class="form-check-label" for="cartoonSelect">
                            <a href="https://madraset-elshamamsa.com/articles/html/Cartoon.php" target="_blank">
                                مكتبة كارتون الكتاب المقدس
                            </a>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="wa3zatSelect" />
                        <label class="form-check-label" for="wa3zatSelect">
                            <a href="https://madraset-elshamamsa.com/articles/html/Wa3zat.php" target="_blank">
                                مكتبة الوعظات
                            </a>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="mola5asatSelect" />
                        <label class="form-check-label" for="mola5asatSelect">
                            <a href="https://madraset-elshamamsa.com/articles/html/Mola5asat.php" target="_blank">
                                مكتبة الكتب
                            </a>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="generalSelect" />
                        <label class="form-check-label" for="generalSelect">
                            <a href="https://madraset-elshamamsa.com/articles/html/General.php" target="_blank">
                                مكتبة المعلومات
                            </a>
                        </label>
                    </div>
                </div>
                <button class="btn btn-lg btn-block btn-primary gradient btn-rounded mt-4 notification-section" onclick="updateNotifications();">Save</button>
            </div>

        </section>
                -->
        <!-- End post of the day section -->

        <!-- Start Contact Us Section -->
        <?php
        $stringForContactUs = "إيه رأيك في فكرة الnotifications؟ هل هي مفيدة ليك و بتفكّرك بالموقع؟ هل لقيت مشكلة إنك تشترك؟";
        include 'common/contact-us-form.php'; ?>
        </div>
        <!-- End Contact Us Section-->


    </main>

    <div>
        <?php include("common/footer.php"); ?>
    </div>

    <!-- SCRIPTS -->
    <?php include 'common/script-includes.php'; ?>
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js"></script>

    <script>
        // Every second, check on OneSignal's status
        let oneSignalTagsInterval = setInterval(() => {
            // When OneSignal is defined, initialize it
            if (typeof OneSignal !== 'undefined') {
                // Check if the user is subscribed to notifications
                if (OneSignal.User.PushSubscription.optedIn) {
                    // Show the notifications section and hide the loading spinner
                    const tags = OneSignal.User.getTags();
                    if (tags.daily === 'true') document.getElementById("dailySelect").checked = true;
                    /*if (tags.al7an === 'true') document.getElementById("al7anSelect").checked = true;
                    if (tags.ta2amolat === 'true') document.getElementById("ta2amolatSelect").checked = true;
                    if (tags.taqs === 'true') document.getElementById("taqsSelect").checked = true;
                    if (tags.coptic === 'true') document.getElementById("copticSelect").checked = true;
                    if (tags.tari5 === 'true') document.getElementById("tari5Select").checked = true;
                    if (tags.bible === 'true') document.getElementById("bibleSelect").checked = true;
                    if (tags.verse === 'true') document.getElementById("verseSelect").checked = true;
                    if (tags.cartoon === 'true') document.getElementById("cartoonSelect").checked = true;
                    if (tags.wa3zat === 'true') document.getElementById("wa3zatSelect").checked = true;
                    if (tags.mola5asat === 'true') document.getElementById("mola5asatSelect").checked = true;
                    if (tags.general === 'true') document.getElementById("generalSelect").checked = true;*/
                    // Hide the loading spinner and show the notifications section
                    //document.getElementById("loadingSpinner").classList.add("d-none");
                    //document.getElementById("notificationsSection").classList.remove("d-none");
                } else {
                    // Show the banner and hide the loading spinner
                    //document.getElementById("loadingSpinner").classList.add("d-none");
                    //document.getElementById("notificationsBanner").classList.remove("d-none");
                }
                // stop the interval
                clearInterval(oneSignalTagsInterval);
            } else {
                console.error("OneSignal is not defined.");
            }
        }, 1000);

        function updateNotifications() {
            //document.getElementById("loadingSpinner").classList.remove("d-none");
            //document.getElementById("notificationsSection").classList.add("d-none");
            OneSignal.User.removeTag("daily");
            /*OneSignal.User.removeTag("al7an");
            OneSignal.User.removeTag("ta2amolat");
            OneSignal.User.removeTag("taqs");
            OneSignal.User.removeTag("coptic");
            OneSignal.User.removeTag("tari5");
            OneSignal.User.removeTag("bible");
            OneSignal.User.removeTag("verse");
            OneSignal.User.removeTag("cartoon");
            OneSignal.User.removeTag("wa3zat");
            OneSignal.User.removeTag("mola5asat");
            OneSignal.User.removeTag("general");*/

            OneSignal.User.addTag("daily", document.getElementById("dailySelect").checked ? 'true' : 'false');
            /*OneSignal.User.addTag("al7an", document.getElementById("al7anSelect").checked ? 'true' : 'false');
            OneSignal.User.addTag("ta2amolat", document.getElementById("ta2amolatSelect").checked ? 'true' : 'false');
            OneSignal.User.addTag("taqs", document.getElementById("taqsSelect").checked ? 'true' : 'false');
            OneSignal.User.addTag("coptic", document.getElementById("copticSelect").checked ? 'true' : 'false');
            OneSignal.User.addTag("tari5", document.getElementById("tari5Select").checked ? 'true' : 'false');
            OneSignal.User.addTag("bible", document.getElementById("bibleSelect").checked ? 'true' : 'false');
            OneSignal.User.addTag("verse", document.getElementById("verseSelect").checked ? 'true' : 'false');
            OneSignal.User.addTag("cartoon", document.getElementById("cartoonSelect").checked ? 'true' : 'false');
            OneSignal.User.addTag("wa3zat", document.getElementById("wa3zatSelect").checked ? 'true' : 'false');
            OneSignal.User.addTag("mola5asat", document.getElementById("mola5asatSelect").checked ? 'true' : 'false');
            OneSignal.User.addTag("general", document.getElementById("generalSelect").checked ? 'true' : 'false');*/
            // Show success message
            Toastify({
                text: "تمام، سجلنا اختياراتك و هانبعتلك notifications على أساسها 👍",
                duration: 5000,
                destination: "",
                newWindow: false,
                close: true,
                gravity: "top", // `top` or `bottom`
                position: "right", // `left`, `center` or `right`
                stopOnFocus: true, // Prevents dismissing of toast on hover
                onClick: function() {} // Callback after click
            }).showToast();
            //document.getElementById("loadingSpinner").classList.add("d-none");
            //document.getElementById("notificationsSection").classList.remove("d-none");
        }
    </script>

</body>

</html>
