<?php
require_once __DIR__ . '/common/vite.php';
$accountSettings = '/myAccount.php?q=myInformation';
$loginUrl = '/login.php?redirect=' . rawurlencode($accountSettings);
$requestEmail = 'mailto:contactus@madraset-elshamamsa.com?subject=' . rawurlencode('طلب حذف حساب مدرسة الشمامسة');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>حذف الحساب | مدرسة الشمامسة</title>
    <?php vite_head_tags(); ?>
</head>
<body>
    <main class="container py-4">
        <div class="row justify-content-center">
            <article class="col-12 col-lg-8">
                <a href="/">مدرسة الشمامسة</a>
                <h1 class="my-3">حذف حسابك في مدرسة الشمامسة</h1>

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
</body>
</html>
