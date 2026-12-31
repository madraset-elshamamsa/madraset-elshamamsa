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
    $pageTitle = "عمل حساب | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";
    $pageDescription = 'أهلاً بحضرتك على موقعنا 👋 <br> من فضلك دخّل بعض البيانات الأساسية عشان تعمل حساب على الموقع ✏️';
    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "عمل حساب"; // Nesting level 2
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

    <main class="gen-signup lib-elearning">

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
        <section class="container card gen-why">
            <div class="alert alert-warning my-2">
                لو حضرتك عندك حساب، اعمل تسجيل دخول من
                <a href="https://madraset-elshamamsa.com/login.php">هنا</a>
            </div>
            <div class="alert alert-primary border-0 shadow-sm">
                <h4 class="alert-heading mb-3"><i class="fas fa-magic me-2"></i>ليه تعمل حساب على مدرسة الشمامسة؟</h4>
                <div class="row row-cols-1 row-cols-md-2 g-3">
                    <div class="col">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-bookmark text-primary mt-1 me-3"></i>
                            <div>
                                <strong>مكتبتك الشخصية:</strong>
                                <p class="small mb-0 text-muted">احتفظ بكل المواضيع و الألحان اللي عجبتك في مكان واحد.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-chart-line text-success mt-1 me-3"></i>
                            <div>
                                <strong>تابع تقدمك:</strong>
                                <p class="small mb-0 text-muted">شوف إيه اللي ذاكرته في القبطي أو حفظته في الألحان.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-trophy text-warning mt-1 me-3"></i>
                            <div>
                                <strong>سؤال اليوم:</strong>
                                <p class="small mb-0 text-muted">جاوب على السؤال اليومي.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-bell text-info mt-1 me-3"></i>
                            <div>
                                <strong>تنبيهات خاصة:</strong>
                                <p class="small mb-0 text-muted">يوصلك كل جديد و آية اليوم مباشرة على جهازك.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Intro Section -->

        <section class="container card gen-form">
            <form id="saveForm" action="" enctype="multipart/form-data" method="post"
                class="needs-validation col-12 col-md-6" novalidate>
                <?php require_once 'php/security_helpers/csrf.php'; echo csrf_field('signup'); ?>
                <?php require $_SERVER['DOCUMENT_ROOT'] . "/php/user-info-form.php"; ?>
                <button type="submit" id="accountInfoNext"
                    class="btn btn-rounded btn-lg btn-dark bg-dark-blue w-100 my-3">عمل
                    حساب</button>
            </form>
        </section>
        <!-- Start Contact Us Section -->
        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/home/v2/cast-mariam.webp?v=1" alt="" loading="lazy">
        <?php
        $stringForContactUs = "هل واجهتك أي مشاكل في عمل الحساب؟";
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
        // Example starter JavaScript for disabling form submissions if there are invalid fields
        $(function () {
            'use strict';
            window.addEventListener('load', function () {
                // Fetch all the forms we want to apply custom Bootstrap validation styles to
                var forms = document.getElementsByClassName('needs-validation');
                // Loop over them and prevent submission
                var validation = Array.prototype.filter.call(forms, function (form) {
                    form.addEventListener('submit', function (event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })

        $(document).ready(function (e) {
            $("#saveForm").on('submit', (function (e) {
                e.preventDefault();

                var errorStr;
                var isCorrect;

                let accountFormToast = document.getElementById('account-form-toast');
                let accountFormToastMessage = document.getElementById('account-form-toast-message');

                // 1 - Validate name is correct
                var name = document.getElementById('name').value;
                errorStr = validateFullName(name);
                if (errorStr != "") {
                    //toastr.error(errorStr);
                    accountFormToast.classList.add('d-none');
                    accountFormToast.classList.remove('alert-info');
                    accountFormToast.classList.remove('alert-success');
                    accountFormToast.classList.add('alert-danger');
                    accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + errorStr + '<span>';
                    accountFormToast.classList.remove('d-none');

                    return false;
                }
                // 2 - Validate mail is correct
                var mail = document.getElementById('email').value;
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
                // 3 - Validate password is set
                var password = document.getElementById('password').value;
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

                // 4 - Validate date
                var date = document.getElementById('birthday').value;
                if (date) {
                    var todayDate = new Date();
                    var calcDate = new Date(date);
                    if (calcDate > todayDate) {
                        //toastr.error("من فضلك اتأكد من تاريخ الميلاد");
                        accountFormToast.classList.add('d-none');
                        accountFormToast.classList.remove('alert-info');
                        accountFormToast.classList.remove('alert-success');
                        accountFormToast.classList.add('alert-danger');
                        accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + 'من فضلك اتأكد من تاريخ الميلاد' + '<span>';
                        accountFormToast.classList.remove('d-none');
                        return false;
                    }
                }

                // Under 13: the parent ticks the box
                // Guard: a stale cached validate-forms.js may lack this; the server (age_check.php) still enforces consent
                if (typeof parentConsentMissing === 'function' && parentConsentMissing()) {
                    syncParentConsent();
                    accountFormToast.classList.add('d-none');
                    accountFormToast.classList.remove('alert-info');
                    accountFormToast.classList.remove('alert-success');
                    accountFormToast.classList.add('alert-danger');
                    accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + PARENT_CONSENT_MESSAGE + '<span>';
                    accountFormToast.classList.remove('d-none');
                    return false;
                }

                var place = document.getElementById('place').value;
                if (!place) {
                    //toastr.error("من فضلك اتأكد من تاريخ الميلاد");
                    accountFormToast.classList.add('d-none');
                    accountFormToast.classList.remove('alert-info');
                    accountFormToast.classList.remove('alert-success');
                    accountFormToast.classList.add('alert-danger');
                    accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + 'من فضلك اتأكد من المكان' + '<span>';
                    accountFormToast.classList.remove('d-none');
                    return false;
                }

                // 5 - Validate image
                /*var files = $('#picture').prop('files');
                if (files.length > 0) {
                    var file_data = files[0];
                    if (!file_data.type.includes("image")) {
                        //toastr.error("من فضلك اتأكد إنك مدخل صورة مظبوطة");
                        accountFormToast.classList.add('d-none');
                        accountFormToast.classList.remove('alert-info');
                        accountFormToast.classList.remove('alert-success');
                        accountFormToast.classList.add('alert-danger');
                        accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + 'من فضلك اتأكد إنك مدخل صورة مظبوطة' + '<span>';
                        accountFormToast.classList.remove('d-none');
                        return false;
                    }
                }*/

                //toastr.info("لحظات نتأكد من البيانات");
                accountFormToast.classList.add('d-none');
                accountFormToast.classList.remove('alert-danger');
                accountFormToast.classList.remove('alert-success');
                accountFormToast.classList.add('alert-info');
                accountFormToastMessage.innerHTML = '<div class="spinner-border me-2" role="status"><span class="visually-hidden">Loading...</span></div><span class="fw-bold text-large">لحظات نتأكد من البيانات</span>';
                accountFormToast.classList.remove('d-none');

                /*** PHP ***/
                // 4 - PHP validation
                var fname = name.substr(0, name.indexOf(' ')); // Before 1st space
                var lname = name.substr(name.indexOf(' ') + 1);
                formData = {
                    'fname': fname,
                    'lname': lname,
                    'mail': mail,
                    'password': password,
                    'place': place,
                    'birthday': date,
                    'parent_consent': document.getElementById('parentConsent') && document.getElementById('parentConsent').checked ? '1' : '',
                    'csrf_token': document.getElementsByName('csrf_token')[0].value
                };
                $.ajax({
                    url: "php/checkAccountInfo.php",
                    type: "POST",
                    data: formData,
                    success: function (data, textStatus, jqXHR) {
                        if (data.code == 1) {
                            $.ajax({
                                url: "api/auth/register.php",
                                type: "POST",
                                data: formData,
                                success: function (data, textStatus, jqXHR) {
                                    if (data.code) {
                                        accountFormToast.classList.add('d-none');
                                        accountFormToast.classList.remove('alert-danger');
                                        accountFormToast.classList.remove('alert-info');
                                        accountFormToast.classList.add('alert-success');
                                        accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-check me-3"></i>' + data.message + '<span>';
                                        accountFormToast.classList.remove('d-none');
                                        if (document.referrer.includes("madraset-elshamamsa.com"))
                                            location.replace(document.referrer);
                                        else
                                            window.location.href = 'https://madraset-elshamamsa.com';
                                    }
                                    else {
                                        if (data.parent_consent_required && typeof setParentConsentVisible === 'function') setParentConsentVisible(true);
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
                                    accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + jqXHR + '<span>';
                                    accountFormToast.classList.remove('d-none');
                                }
                            });
                        }
                        else {
                            if (data.code == 0) {
                                //toastr.error(data.message);
                                accountFormToast.classList.add('d-none');
                                accountFormToast.classList.remove('alert-info');
                                accountFormToast.classList.remove('alert-success');
                                accountFormToast.classList.add('alert-danger');
                                accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + data.message + '<span>';
                                accountFormToast.classList.remove('d-none');

                            }
                            if (data.code == 2) {
                                //toastr.error(data.message + "<br><a href='login.php'>دوس هنا لو عايز تعمل Log In</a>");
                                accountFormToast.classList.add('d-none');
                                accountFormToast.classList.remove('alert-info');
                                accountFormToast.classList.remove('alert-success');
                                accountFormToast.classList.add('alert-danger');
                                accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + data.message + "<br><a href='login.php'>دوس هنا لو عايز تعمل Log In</a>" + '<span>';
                                accountFormToast.classList.remove('d-none');
                            }
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        //toastr.error(jqXHR);
                        accountFormToast.classList.add('d-none');
                        accountFormToast.classList.remove('alert-info');
                        accountFormToast.classList.remove('alert-success');
                        accountFormToast.classList.add('alert-danger');
                        accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + jqXHR + '<span>';
                        accountFormToast.classList.remove('d-none');
                    }
                });

                return true;

            }));
        });
    </script>

</body>

</html>