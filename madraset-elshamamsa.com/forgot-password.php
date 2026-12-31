<?php
/* Use new MDB package */
$useMdbNew = 1;
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';
// Close connection to DB
mysqli_close($db);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include 'common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "نسيت كلمة المرور | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";
    $pageDescription = 'نسيت ال password؟ 🔑<br> مافيش مشكلة! دخّل ال email بتاعك و هنبعت لك رابط لتغيير ال password';
    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "نسيت كلمة المرور"; // Nesting level 2
    ?>
    <title> <?php echo $pageTitle; ?> </title>
    <meta name="description" content=" <?php echo $pageDescription; ?> ">
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/general-v2-head.php'; ?>
</head>

<body class="home-v2 lib-v2 gen-v2 lv-all">
    <header>
        <?php include("common/top-navbar.php"); ?>
    </header>
    <!-- Start breadcrumb -->
    <?php include("common/breadcrumb.php"); ?>
    <!-- End breadcrumb -->

    <!--Main layout-->
    <main class="gen-key lib-elearning">

        <!-- Start announcement -->
        <?php include("common/announcement.php"); ?>
        <!-- End announcement -->

        <!-- Start Intro Section -->
        <section class="container card lv-hero mt-3">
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
        <section class="container card gen-form">
            <div class="alert alert-info">
                تنبيهات سريعة: 💡
                <ul>
                    <li>هنبعت لك رابط على ال email اللي سجّلت به</li>
                    <li>الرابط هيكون صالح لمدة يوم واحد فقط</li>
                    <li>لو ماوصلكش ال email، اتأكد من ال spam folder</li>
                </ul>
            </div>

            <form id="forgotPasswordForm" onsubmit="requestPasswordReset(event); return false;">
                <?php require_once $_SERVER['DOCUMENT_ROOT'] . "/php/security_helpers/csrf.php"; echo csrf_field('forgot_password'); ?>
                <article class="my-5">
                    <div data-mdb-input-init class="form-outline">
                        <input type="email" id="form-forgot-email" name="email"
                            class="form-control form-control-lg" autocomplete="username" required />
                        <label class="form-label" for="form-forgot-email"><i class="fas fa-envelope me-1"></i>Email*
                        </label>
                        <div class="invalid-feedback">من فضلك دخّل ال email</div>
                    </div>
                </article>

                <div class="alert d-none mt-3 d-flex justify-content-between" role="alert" id="account-form-toast">
                    <div id="account-form-toast-message">
                    </div>
                </div>

                <button type="submit" id="forgotPasswordBtn" class="btn btn-rounded btn-lg btn-dark bg-dark-blue w-100 my-3">ابعت رابط التغيير</button>
            </form>

            <div class="text-center my-3">
                <a href="login.php" class="text-muted">رجوع لصفحة تسجيل الدخول</a>
            </div>
        </section>
        <!-- End Intro Section -->

        <!-- Start Contact Us Section -->
        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/home/v2/cast-bishoy.webp?v=1" alt="" loading="lazy">
        <?php
        $stringForContactUs = "هل واجهتك أي مشاكل؟";
        include 'common/contact-us-form.php'; ?>
        </div>
        <!-- End Contact Us Section-->

    </main>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <!-- SCRIPTS -->
    <?php include 'common/script-includes.php'; ?>

    <!-- See https://developers.cloudflare.com/speed/optimization/content/rocket-loader/ignore-javascripts/ -->
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/validate-forms.js'); ?>"></script>

    <script>

        function requestPasswordReset(event) {
            if (event) {
                event.preventDefault();
            }
            
            let accountFormToast = document.getElementById('account-form-toast');
            let accountFormToastMessage = document.getElementById('account-form-toast-message');
            let forgotPasswordBtn = document.getElementById('forgotPasswordBtn');

            // 1 - Validate email is correct
            var email = document.getElementById('form-forgot-email').value;
            var isCorrect = validateEmail(email);
            if (isCorrect != true) {
                accountFormToast.classList.add('d-none');
                accountFormToast.classList.remove('alert-info');
                accountFormToast.classList.remove('alert-success');
                accountFormToast.classList.add('alert-danger');
                accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + 'من فضلك اتأكد من ال email' + '<span>';
                accountFormToast.classList.remove('d-none');
                return false;
            }

            // Show loading state
            forgotPasswordBtn.disabled = true;
            accountFormToast.classList.add('d-none');
            accountFormToast.classList.remove('alert-danger');
            accountFormToast.classList.remove('alert-success');
            accountFormToast.classList.add('alert-info');
            accountFormToastMessage.innerHTML = '<div class="spinner-border me-2" role="status"><span class="visually-hidden">Loading...</span></div><span class="fw-bold text-large">جاري الإرسال...</span>';
            accountFormToast.classList.remove('d-none');

            // 2 - Send request to API using FormData
            const form = document.getElementById('forgotPasswordForm');
            const formData = new FormData(form);
            
            $.ajax({
                url: "api/index.php/forgot-password",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function (data, textStatus, jqXHR) {
                    forgotPasswordBtn.disabled = false;
                    if (data.code == 1) {
                        accountFormToast.classList.add('d-none');
                        accountFormToast.classList.remove('alert-danger');
                        accountFormToast.classList.remove('alert-info');
                        accountFormToast.classList.add('alert-success');
                        accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-check me-3"></i>' + data.message + '<span>';
                        accountFormToast.classList.remove('d-none');
                        
                        // Clear the email field
                        document.getElementById('form-forgot-email').value = '';
                    } else {
                        accountFormToast.classList.add('d-none');
                        accountFormToast.classList.remove('alert-info');
                        accountFormToast.classList.remove('alert-success');
                        accountFormToast.classList.add('alert-danger');
                        accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + data.message + '<span>';
                        accountFormToast.classList.remove('d-none');
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    forgotPasswordBtn.disabled = false;
                    accountFormToast.classList.add('d-none');
                    accountFormToast.classList.remove('alert-info');
                    accountFormToast.classList.remove('alert-success');
                    accountFormToast.classList.add('alert-danger');
                    const message = jqXHR.status === 403
                        ? 'انتهت صلاحية النموذج. <a class="alert-link" href="">حدّث الصفحة</a> وحاول تاني.'
                        : 'حصل خطأ في طلب تغيير كلمة المرور. حاول تاني.';
                    accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + message + '</span>';
                    accountFormToast.classList.remove('d-none');
                }
            });
        }
    </script>
</body>

</html>
