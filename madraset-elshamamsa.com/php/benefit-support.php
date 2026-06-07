<div class="container py-1 my-3 bg-light">
    <ul class="nav nav-pills nav-justified my-3" id="ex1" role="tablist">
        <li class="nav-item mx-2" role="presentation">
            <a data-mdb-pill-init class="nav-link active" id="benefit-tab" data-mdb-toggle="pill" href="#benefit-pills"
                role="tab" aria-controls="benefit-pills" aria-selected="true">
                <span class="h6"><i class="fas fa-gift me-2"></i>استفد من الموقع</span>
            </a>
        </li>
        <li class="nav-item mx-2" role="presentation">
            <a data-mdb-pill-init class="nav-link h1" id="help-tab" data-mdb-toggle="pill" href="#help-pills" role="tab"
                aria-controls="help-pills" aria-selected="false">
                <span class="h6"><i class="fas fa-hands-helping me-2"></i>ساعد الموقع</span>
            </a>
        </li>
    </ul>
    <!-- Pills navs -->
    <!-- End Main Navigation -->

    <hr class="mb-3">

    <!-- Pills content -->
    <div class="tab-content bg-white">
        <div class="tab-pane fade show active text-large" id="benefit-pills" role="tabpanel"
            aria-labelledby="benefit-tab">
            <p class="lead">
                4 حاجات ممكن تعملها عشان تحقق أقصى استفادة من الموقع
            </p>
            <ul class="list-unstyled">
                <li class="mt-4">
                    <span class="badge badge-rounded-circle bg-success-soft">
                        <i class="fa fa-check"></i>
                    </span>
                    ادخل على
                    <a href="https://madraset-elshamamsa.com/page-of-the-day.php">صفحة اليوم</a>
                    هتلاقي موضوع مناسب لكل يوم 💡 ... مع آية و سنكسار اليوم 📅
                </li>
                <li class="mt-4">
                    <span class="badge badge-rounded-circle bg-success-soft">
                        <i class="fa fa-check"></i>
                    </span>
                    اعمل bookmark 🔖 للموقع على جهازك
                    و اشترك في ال notifications 🔔
                    من
                    <a href="https://madraset-elshamamsa.com/my-notifications.php">هنا</a>
                </li>
                <li class="mt-4">
                    <span class="badge badge-rounded-circle bg-success-soft">
                        <i class="fa fa-check"></i>
                    </span>
                    لو بتدوّر على حاجة أو موضوع معيّن
                    ادخل على صفحة
                    <a href="https://madraset-elshamamsa.com/search.php">البحث</a>
                    🔎
                </li>
                <?php
                if ($userLoggedIn === 1)
                    echo '
                        <li class="mt-4">
                            <span class="badge badge-rounded-circle bg-success-soft">
                                <i class="fa fa-check"></i>
                            </span>
                            ادخل على صفحة
                            <a href="https://madraset-elshamamsa.com/">حسابي</a>
                            و شوف الصفحات اللي عجبتك ⭐ و دولاب بطولاتك 🏆
                        </li>
                        ';
                else
                    echo '
                        <li class="mt-4">
                            <span class="badge badge-rounded-circle bg-success-soft">
                                <i class="fa fa-check"></i>
                            </span>
                            ادخل على حسابك على الموقع من
                            <a href="https://madraset-elshamamsa.com/myAccount.php">هنا</a>
                            و شوف الصفحات اللي عجبتك ⭐ و دولاب بطولاتك 🏆
                        </li>
                        ';
                ?>
            </ul>
        </div>
        <div class="tab-pane fade" id="help-pills" role="tabpanel" aria-labelledby="help-tab">
            <p class="lead">
                3 حاجات ممكن تعملها عشان تساعد هذه الخدمة
            </p>
            <ul class="list-unstyled">
                <li class="mt-4">
                    <span class="badge badge-rounded-circle bg-success-soft">
                        <i class="fa fa-check"></i>
                    </span>
                    الصلاة من أجل هذه الخدمة عشان ربنا يبارك فيها 🙏
                </li>
                <li class="mt-4">
                    <span class="badge badge-rounded-circle bg-success-soft">
                        <i class="fa fa-check"></i>
                    </span>
                    اعمل share للصفحات اللي عجبتك و استخدمها في خدمتك 🔗
                </li>
                <li class="mt-4">
                    <span class="badge badge-rounded-circle bg-success-soft">
                        <i class="fa fa-check"></i>
                    </span>
                    كلمنا و قل لنا رأيك و اقتراحاتك من خلال ال form اللي في كل صفحة ✏️
                </li>
            </ul>
        </div>
    </div>
</div>