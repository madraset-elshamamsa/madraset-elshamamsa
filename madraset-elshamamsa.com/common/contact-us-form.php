<div class="container card my-5 py-5 card bg-white d-print-none">
    <!-- Header -->
    <div class="divider-new">
        <h1 class="text-center mx-3 h4"><strong>كلّمنا</strong></h1>
    </div>

    <div class="row">
        <div class="col-12 col-lg-10 offset-lg-1">
            <p class="fw-normal lead mx-auto mb-4">
                🤔
                <?php echo $stringForContactUs; ?>
                <br>
                🥰
                إيه اللي عاجبك و حابب نركّز عليه أكتر؟
                <br>
                💡
                إيه اللي مش عاجبك و حاسس إننا لازم نعمله أحسن؟ إزاي نطور و
                نحسن نفسنا؟
                <br>
                <span class="text-center text-success fw-bold">
                    أي تعليق أو اقتراح هيفيدنا جداً
                </span>
            </p>
            <div class="alert alert-light border shadow-0 mb-4" role="alert">
                <i class="fas fa-bell me-2 text-warning"></i>
                حابب يوصلك كل جديد؟ 
                <a href="https://madraset-elshamamsa.com/my-notifications.php" class="text-dark fw-bold">اشترك في ال Notifications من هنا</a>
            </div>
        </div>
    </div>


    <form class="card-body form" id="contact-form" name="contact-form" onsubmit="validateContactForm(event); return false;">
        <?php require_once $_SERVER['DOCUMENT_ROOT'] . "/php/security_helpers/csrf.php"; echo csrf_field('contact_us'); ?>
        
        <!-- Hydration Placeholder for Login Status -->
        <div id="contact-form-disclaimer"></div>

        <!-- Grid row -->
        <div class="row" id="contact-form-identity">
            <!-- Grid column -->
            <div class="col-12 col-md-6 bg-white mb-3">
                <div data-mdb-input-init class="form-outline">
                    <input type="text" id="form-contact-name" name="form-contact-name" class="form-control form-control-lg" autocomplete="name" />
                    <label class="form-label" for="form-contact-name"><i class="fas fa-user me-1"></i>الاسم (ثنائي)</label>
                </div>
            </div>
            <!-- Grid column -->
            <!-- Grid column -->
            <div class="col-12 col-md-6 bg-white mb-3">
                <div data-mdb-input-init class="form-outline">
                    <input type="email" id="form-contact-email" name="form-contact-email" class="form-control form-control-lg" autocomplete="email" />
                    <label class="form-label" for="form-contact-email"><i class="fas fa-envelope me-1"></i>Email</label>
                </div>
            </div>
            <!-- Grid column -->
        </div>
        <!-- Grid row -->

        <?php
        // Anyway, fill the subject field with the page title
        echo '
    <input type="text" id="form-contact-subject" name="form-contact-subject" class="form-control form-control-lg d-none"
    disabled value="' . $pageTitle . '" />
    <label class="form-label d-none" for="form-contact-subject">الموضوع</label>
    ';
        ?>
        <!-- Grid row -->
        <div class="row">
            <div class="bg-white mb-3">
                <div data-mdb-input-init class="form-outline border">
                    <textarea id="form-contact-message" name="form-contact-message" class="form-control form-control-lg"
                        rows="3"></textarea>
                    <label class="form-label" for="form-contact-message"><i
                            class="fas fa-pencil-alt me-1"></i>الرسالة</label>
                </div>
            </div>
        </div>
        <!-- Grid row -->
        <!-- Grid row -->
        <div class="alert d-none mt-3 d-flex justify-content-between" role="alert" id="contact-form-toast">
            <div id="contact-form-toast-message">
            </div>
        </div>

        <button type="submit" id="contact-form-button"
            class="btn btn-dark bg-dark-blue btn-rounded w-100 btn-lg lift-landkit fw-bold p-3 mt-3">ابعت</button>

    </form>
</div>