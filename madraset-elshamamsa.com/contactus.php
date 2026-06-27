<?php include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php'; ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include 'common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $isAiChatFeedback = isset($_GET['source']) && $_GET['source'] === 'ai-chat';
    $pageTitle = $isAiChatFeedback ? "AI chat feedback | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي" : "كلّمنا | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "كلّمنا"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>

    <?php $pageDescription = "ابعت لنا رسالة و إحنا نردّ على ال email";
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

        <!-- Start Contact Us Section -->
        <?php
        $stringForContactUs = $isAiChatFeedback
            ? "لو قابلتك مشكلة كبيرة في مساعد الذكاء الاصطناعي أو عندك اقتراح لتحسينه، ابعت لنا التفاصيل هنا."
            : "إيه رأيك في موقعنا؟ هل هو مفيد لك؟ ...";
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
        window.onload = function () {
            const contactMessage = document.getElementById("form-contact-message");
            const contactSubject = document.getElementById("form-contact-subject");
            <?php if ($isAiChatFeedback) { ?>
                if (contactSubject) {
                    contactSubject.value = "AI chat feedback";
                }
                if (contactMessage && !contactMessage.value.trim()) {
                    contactMessage.value = "ملاحظات على مساعد الذكاء الاصطناعي:\n";
                }
            <?php } ?>
            contactMessage.focus();
            $('html, body').animate({
                scrollTop: $("#contact-form").offset().top - 100
            }, 'fast');
        }
    </script>

</body>

</html>