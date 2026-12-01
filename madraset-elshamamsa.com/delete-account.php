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
                <p>افتح «بياناتي» في صفحة «حسابي». اختار «عايز أحذف حسابي» وأكّد الحذف بكلمة المرور.</p>
                <p><a href="<?= htmlspecialchars($loginUrl, ENT_QUOTES, 'UTF-8') ?>">سجّل الدخول لفتح بياناتك</a>
                    أو <a href="<?= htmlspecialchars($accountSettings, ENT_QUOTES, 'UTF-8') ?>">افتح بياناتك لو أنت مسجّل الدخول</a>.</p>

                <h2 class="h4 mt-4">اطلب الحذف من غير تسجيل دخول</h2>
                <p>ابعث طلب حذف الحساب والبيانات المرتبطة به إلى <a href="<?= htmlspecialchars($requestEmail, ENT_QUOTES, 'UTF-8') ?>" dir="ltr">contactus@madraset-elshamamsa.com</a>
                    أو استخدم <a href="/contactus.php">نموذج التواصل</a>. تقدر تتواصل معانا بنفس الطريقة لو كنت حذفت الحساب بالفعل وعايز تتابع حذف بياناتك.</p>
                <p>اذكر البريد الإلكتروني المرتبط بالحساب عشان نقدر نتابع معاك. ممكن نطلب معلومات إضافية للتحقق من ملكيتك للحساب. ما تبعتش كلمة المرور.</p>

                <p>بعد تأكيد الحذف، هتفقد الوصول للحساب وتنتهي جلسات تسجيل الدخول المرتبطة به. راجع <a href="/privacy.php">سياسة الخصوصية</a> لمعرفة تفاصيل البيانات.</p>
            </article>
        </div>
    </main>
</body>
</html>
