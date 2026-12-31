<?php
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';
$accountSettings = '/myAccount.php?q=myInformation';
$loginUrl = '/login.php?redirect=' . rawurlencode($accountSettings);
$requestEmail = 'mailto:contactus@madraset-elshamamsa.com?subject=' . rawurlencode('طلب حذف حساب مدرسة الشمامسة');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <title>حذف الحساب | مدرسة الشمامسة</title>
    <?php
    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "حذف الحساب"; // Nesting level 2
    ?>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/general-v2-head.php'; ?>
</head>
<body class="home-v2 lib-v2 gen-v2 lv-all">
    <header>
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/top-navbar.php'; ?>
    </header>
    <main class="gen-delete lib-elearning">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/breadcrumb.php'; ?>
        <section class="container card lv-hero mt-1 mb-2">
            <div class="divider-new">
                <h1 class="mx-3">حذف حسابك في مدرسة الشمامسة</h1>
            </div>
        </section>
        <div class="container gen-paper">
            <article class="gen-text">

                <h2 class="h4 mt-4">لو تقدر تدخل على حسابك</h2>
                <p>افتح «حسابي»، وبعدها «بياناتي». اختار «عايز أحذف حسابي» وأكّد الحذف بكلمة المرور.</p>
                <p><a href="<?= htmlspecialchars($loginUrl, ENT_QUOTES, 'UTF-8') ?>">سجّل الدخول لفتح بياناتك</a>
                    أو <a href="<?= htmlspecialchars($accountSettings, ENT_QUOTES, 'UTF-8') ?>">افتح بياناتك لو أنت مسجّل الدخول</a>.</p>

                <h2 class="h4 mt-4">اطلب الحذف من غير ما تسجّل دخول</h2>
                <p>لو عايز تطلب حذف حسابك والبيانات المرتبطة بيه، ابعت لنا على <a href="<?= htmlspecialchars($requestEmail, ENT_QUOTES, 'UTF-8') ?>" dir="ltr">contactus@madraset-elshamamsa.com</a>
                    أو استخدم <a href="/contactus.php">نموذج التواصل</a>. ولو حذفت حسابك قبل كده وعايز تتابع حذف بياناتك، تقدر تتواصل معانا بنفس الطريقة.</p>
                <p>في رسالتك، اكتب البريد الإلكتروني اللي استخدمته في الحساب. ممكن نطلب منك معلومات تانية عشان نتأكد إن الحساب بتاعك. ما تبعتش كلمة المرور.</p>

                <p>بعد ما يتحذف الحساب، مش هتقدر تدخل عليه تاني، وأي جلسات تسجيل دخول مرتبطة بيه هتنتهي. لو عايز تعرف أكتر عن بياناتك، شوف <a href="/privacy.php">سياسة الخصوصية</a>.</p>
            </article>
        </div>
    </main>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <!-- SCRIPTS -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
</body>
</html>
