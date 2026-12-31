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
    $pageTitle = "تسجيل الدخول | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";
    $pageDescription = 'أهلاً بحضرتك على موقعنا 👋 <br> من فضلك دخّل اسمك و ال password ✏️';
    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "تسجيل الدخول"; // Nesting level 2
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
    <main class="gen-login lib-elearning">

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
            <form id="loginForm" onsubmit="login(event); return false;">
                <?php require_once 'php/security_helpers/csrf.php'; echo csrf_field('login'); ?>
                <?php if (($_GET['password-reset'] ?? '') === '1'): ?>
                    <div class="alert alert-success" role="status">
                        اتغيّرت كلمة المرور. سجّل الدخول بكلمة المرور الجديدة.
                    </div>
                <?php endif; ?>
                <article class="my-5">
                    <div data-mdb-input-init class="form-outline">
                        <input type="email" id="form-register-email" name="email"
                            class="form-control form-control-lg" autocomplete="username" required />
                        <label class="form-label" for="form-register-email"><i class="fas fa-envelope me-1"></i>Email*
                        </label>
                        <div class="invalid-feedback">من فضلك دخّل ال email</div>
                    </div>
                </article>

                <article class="my-5 d-flex align-items-start gap-2">
                    <div data-mdb-input-init class="form-outline flex-grow-1">
                        <input type="password" id="form-register-password" name="password"
                            class="form-control form-control-lg" autocomplete="current-password" required />
                        <label for="form-register-password" class="form-label"><i
                                class="fas fa-lock me-1"></i>Password*</label>
                        <div class="invalid-feedback">من فضلك دخّل ال password</div>
                    </div>
                    <button type="button" class="btn btn-outline-secondary btn-lg px-3"
                        data-password-toggle="form-register-password" aria-controls="form-register-password"
                        aria-label="إظهار كلمة المرور" hidden>
                        <i class="fas fa-eye" aria-hidden="true"></i>
                    </button>
                </article>

                <div class="alert d-none mt-3 d-flex justify-content-between" role="alert" id="account-form-toast">
                    <div id="account-form-toast-message">
                    </div>
                </div>

                <button type="submit" id="accountInfoNext" class="btn btn-rounded btn-lg btn-dark bg-dark-blue w-100 my-3">Log In</button>
            </form>
            <div class="alert alert-primary border-0 shadow-sm">
                <h5 class="alert-heading"><i class="fas fa-info-circle me-2"></i>تنبيهات سريعة:</h5>
                <p class="mb-2">لو ماعندكش حساب لسه، من فضلك اعمل حساب جديد عشان تقدر تستفيد بكل خدمات الموقع.</p>
                <hr>
                <div class="d-flex flex-wrap gap-2">
                    <a href="https://madraset-elshamamsa.com/signup.php" class="btn btn-primary btn-sm rounded-pill px-3">عمل حساب جديد</a>
                    <a href="https://madraset-elshamamsa.com/forgot-password.php" class="btn btn-outline-primary btn-sm rounded-pill px-3">نسيت ال password</a>
                </div>
            </div>
        </section>
        <!-- End Intro Section -->

        <!-- Start Contact Us Section -->
        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/library/v2/cast-kiro.webp?v=1" alt="" loading="lazy">
        <?php
        $stringForContactUs = "هل واجهتك أي مشاكل في تسجبل الدخول؟";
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
        function getSafeRedirectUrl() {
            var params = new URLSearchParams(window.location.search);
            var redirect = params.get('redirect');

            if (redirect && redirect.startsWith('/') && !redirect.startsWith('//')) {
                return redirect;
            }

            if (
                document.referrer.includes('madraset-elshamamsa.com') &&
                !document.referrer.includes('login.php') &&
                !document.referrer.includes('signup.php') &&
                !document.referrer.includes('forgot-password.php') &&
                !document.referrer.includes('reset-password.php')
            ) {
                return document.referrer;
            }

            return 'https://madraset-elshamamsa.com';
        }

        function login(event) {
            if (event) {
                event.preventDefault();
            }
            
            var errorStr;
            var isCorrect;

            let accountFormToast = document.getElementById('account-form-toast');
            let accountFormToastMessage = document.getElementById('account-form-toast-message');

            // 1 - Validate mail is correct
            var mail = document.getElementById('form-register-email').value;
            isCorrect = validateEmail(mail);
            if (isCorrect != true) {
                //toastr.error("من فضلك اتأكد من ال email");
                accountFormToast.classList.add('d-none');
                accountFormToast.classList.remove('alert-info');
                accountFormToast.classList.remove('alert-success');
                accountFormToast.classList.add('alert-danger');
                accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + 'من فضلك اتأكد من ال email' + '<span>';
                accountFormToast.classList.remove('d-none');

                return false;
            }

            // 2 - Validate password is set
            var password = document.getElementById('form-register-password').value;
            isCorrect = validateString(password);
            if (isCorrect != true) {
                //toastr.error("ال password لازم تكون على الأقل حرفين");
                accountFormToast.classList.add('d-none');
                accountFormToast.classList.remove('alert-info');
                accountFormToast.classList.remove('alert-success');
                accountFormToast.classList.add('alert-danger');
                accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + 'ال password لازم تكون على الأقل حرفين' + '<span>';
                accountFormToast.classList.remove('d-none');

                return false;
            }

            // 3 - Go to PHP using FormData
            const form = document.getElementById('loginForm');
            const formData = new FormData(form);
            
            $.ajax({
                url: "api/auth/login.php",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function (data, textStatus, jqXHR) {
                    if (data.code == 1) {
                        accountFormToast.classList.add('d-none');
                        accountFormToast.classList.remove('alert-danger');
                        accountFormToast.classList.remove('alert-info');
                        accountFormToast.classList.add('alert-success');
                        accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-check me-3"></i>' + data.message + '<span>';
                        accountFormToast.classList.remove('d-none');
                        location.replace(getSafeRedirectUrl());
                    } else {
                        //toastr.error(data.message);
                        accountFormToast.classList.add('d-none');
                        accountFormToast.classList.remove('alert-info');
                        accountFormToast.classList.remove('alert-success');
                        accountFormToast.classList.add('alert-danger');
                        accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + data.message + '<span>';
                        accountFormToast.classList.remove('d-none');
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    accountFormToast.classList.add('d-none');
                    accountFormToast.classList.remove('alert-info');
                    accountFormToast.classList.remove('alert-success');
                    accountFormToast.classList.add('alert-danger');
                    const message = jqXHR.status === 403
                        ? 'انتهت صلاحية النموذج. <a class="alert-link" href="">حدّث الصفحة</a> وحاول تاني.'
                        : 'حصل خطأ في تسجيل الدخول. حاول تاني.';
                    accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + message + '</span>';
                    accountFormToast.classList.remove('d-none');
                }
            });
        }
    </script>
</body>

</html>
