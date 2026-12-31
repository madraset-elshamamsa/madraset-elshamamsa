<?php
/* Use new MDB package */
$useMdbNew = 1;
$skipPageAnalytics = true;
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';
header('Referrer-Policy: no-referrer');
// Close connection to DB
mysqli_close($db);

// Get token from URL
$token = isset($_GET['token']) ? htmlspecialchars($_GET['token']) : '';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include 'common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "تغيير كلمة المرور | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";
    $pageDescription = 'دخّل ال password الجديدة 🔐<br> اختار password قوية و سهلة تفتكرها';
    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "تغيير كلمة المرور"; // Nesting level 2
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

            <?php if (empty($token)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    الرابط غير صالح. من فضلك اطلب رابط جديد من <a href="forgot-password.php">هنا</a>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    تنبيهات سريعة: 💡
                    <ul>
                        <li>ال password لازم تكون على الأقل حرفين</li>
                        <li>بعد تغيير ال password، هتحتاج تسجل دخول تاني</li>
                    </ul>
                </div>

                <form id="resetPasswordForm" onsubmit="resetPassword(event); return false;">
                    <?php require_once $_SERVER['DOCUMENT_ROOT'] . "/php/security_helpers/csrf.php"; echo csrf_field('reset_password'); ?>
                    <input type="hidden" id="reset-token" name="token" value="<?php echo $token; ?>">

                    <article class="my-5 d-flex align-items-start gap-2">
                        <div data-mdb-input-init class="form-outline flex-grow-1">
                            <input type="password" id="form-new-password" name="password"
                                class="form-control form-control-lg" autocomplete="new-password" required />
                            <label class="form-label" for="form-new-password"><i class="fas fa-lock me-1"></i>Password الجديدة*
                            </label>
                            <div class="invalid-feedback">من فضلك دخّل ال password</div>
                        </div>
                        <button type="button" class="btn btn-outline-secondary btn-lg px-3"
                            data-password-toggle="form-new-password" aria-controls="form-new-password"
                            aria-label="إظهار كلمة المرور" hidden>
                            <i class="fas fa-eye" aria-hidden="true"></i>
                        </button>
                    </article>

                    <article class="my-5 d-flex align-items-start gap-2">
                        <div data-mdb-input-init class="form-outline flex-grow-1">
                            <input type="password" id="form-confirm-password" name="confirm_password"
                                class="form-control form-control-lg" autocomplete="new-password" required />
                            <label class="form-label" for="form-confirm-password"><i class="fas fa-lock me-1"></i>تأكيد ال Password*
                            </label>
                            <div class="invalid-feedback">من فضلك أكد ال password</div>
                        </div>
                        <button type="button" class="btn btn-outline-secondary btn-lg px-3"
                            data-password-toggle="form-confirm-password" aria-controls="form-confirm-password"
                            aria-label="إظهار كلمة المرور" hidden>
                            <i class="fas fa-eye" aria-hidden="true"></i>
                        </button>
                    </article>

                    <div class="alert d-none mt-3 d-flex justify-content-between" role="alert" id="account-form-toast">
                        <div id="account-form-toast-message">
                        </div>
                    </div>

                    <button type="submit" id="resetPasswordBtn" class="btn btn-rounded btn-lg btn-dark bg-dark-blue w-100 my-3">غيّر ال Password</button>
                </form>
            <?php endif; ?>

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

        function resetPassword(event) {
            if (event) {
                event.preventDefault();
            }
            
            let accountFormToast = document.getElementById('account-form-toast');
            let accountFormToastMessage = document.getElementById('account-form-toast-message');
            let resetPasswordBtn = document.getElementById('resetPasswordBtn');

            // 1 - Validate password is set
            var password = document.getElementById('form-new-password').value;
            var isCorrect = validateString(password);
            if (isCorrect != true) {
                accountFormToast.classList.add('d-none');
                accountFormToast.classList.remove('alert-info');
                accountFormToast.classList.remove('alert-success');
                accountFormToast.classList.add('alert-danger');
                accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + 'ال password لازم تكون على الأقل حرفين' + '<span>';
                accountFormToast.classList.remove('d-none');
                return false;
            }

            // 2 - Validate passwords match
            var confirmPassword = document.getElementById('form-confirm-password').value;
            if (password !== confirmPassword) {
                accountFormToast.classList.add('d-none');
                accountFormToast.classList.remove('alert-info');
                accountFormToast.classList.remove('alert-success');
                accountFormToast.classList.add('alert-danger');
                accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>ال password مش متطابقة<span>';
                accountFormToast.classList.remove('d-none');
                return false;
            }

            // Get token
            var token = document.getElementById('reset-token').value;
            if (!token) {
                accountFormToast.classList.add('d-none');
                accountFormToast.classList.remove('alert-info');
                accountFormToast.classList.remove('alert-success');
                accountFormToast.classList.add('alert-danger');
                accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>رابط غير صالح<span>';
                accountFormToast.classList.remove('d-none');
                return false;
            }

            // Show loading state
            resetPasswordBtn.disabled = true;
            accountFormToast.classList.add('d-none');
            accountFormToast.classList.remove('alert-danger');
            accountFormToast.classList.remove('alert-success');
            accountFormToast.classList.add('alert-info');
            accountFormToastMessage.innerHTML = '<div class="spinner-border me-2" role="status"><span class="visually-hidden">Loading...</span></div><span class="fw-bold text-large">جاري تغيير ال password...</span>';
            accountFormToast.classList.remove('d-none');

            // 3 - Send request to API using FormData
            const form = document.getElementById('resetPasswordForm');
            const formData = new FormData(form);
            
            $.ajax({
                url: "api/index.php/reset-password",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function (data, textStatus, jqXHR) {
                    if (data.code == 1) {
                        window.location.replace('login.php?password-reset=1');
                    } else {
                        resetPasswordBtn.disabled = false;
                        accountFormToast.classList.add('d-none');
                        accountFormToast.classList.remove('alert-info');
                        accountFormToast.classList.remove('alert-success');
                        accountFormToast.classList.add('alert-danger');
                        accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + data.message + '<span>';
                        accountFormToast.classList.remove('d-none');
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    resetPasswordBtn.disabled = false;
                    accountFormToast.classList.add('d-none');
                    accountFormToast.classList.remove('alert-info');
                    accountFormToast.classList.remove('alert-success');
                    accountFormToast.classList.add('alert-danger');
                    const message = jqXHR.status === 403
                        ? 'انتهت صلاحية النموذج. <a class="alert-link" href="">حدّث الصفحة</a> وحاول تاني.'
                        : 'حصل خطأ في تغيير كلمة المرور. حاول تاني.';
                    accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + message + '</span>';
                    accountFormToast.classList.remove('d-none');
                }
            });
        }
    </script>
</body>

</html>
