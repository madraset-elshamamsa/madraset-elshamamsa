<?php include("php/about-us-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include 'common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "عن المدرسة | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "عن المدرسة"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta name="keywords" content="أهداف مدرسة الشمامسة، نظام الدراسة في مدرسة الشمامسة، خدام مدرسة مار أفرام السرياني">

    <?php $pageDescription = "إيه هي مدرسة شمامسة مار أفرام السرياني؟ مين هم خدامها؟ إيه نظام الدراسة فيها؟ إيه رسالتها و قِيَمها؟";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>

    <style>
        .carousel-control-next-icon,
        .carousel-control-prev-icon {
            color: darkblue;
        }
    </style>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/general-v2-head.php'; ?>
</head>

<body class="home-v2 lib-v2 gen-v2 lv-all">

    <header>
        <?php include("common/top-navbar.php"); ?>
    </header>

    <main class="gen-about lib-elearning">
        <!-- Start breadcrumb -->
        <?php include("common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->
        <?php include("common/announcement.php"); ?>

        <!-- Start title and description -->
        <section class="container card lv-hero mt-1 mb-2">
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

        <!-- Start E7na meen section -->
        <section class="container card py-3 mb-2 bg-light">
            <div class="row">
                <div class="col-12 col-lg-10 offset-lg-1">
                    <h1 class="text-nav fw-light mb-3">إحنا مين؟</h1>
                    <p class="lead fw-normal">
                        إحنا مجموعة من الشباب و الشابات (من ثانوي لحد الخريجين)،
                        بدأنا المدرسة من 2016 بهدف تعليم أولادنا و بناتنا (مخدومين مدارس الأحد) من مرحلة حضانة
                        و حتى سن الشباب إزاي
                        يستمتعوا بصلوات الكنيسة ... بطقسها و لغتها القبطية و ألحانها
                    </p>
                    <p class="alert alert-primary lead">
                        <i class="fas fa-lightbulb text-warning me-2"></i>
                        و عملنا الموقع ده عشان يزوّد دروس و مواضيع تانية، و يساعد أي حد مش بيحضر فصول المدرسة
                    </p>
                </div>
            </div>
        </section>
        <!-- End E7na meen section -->

        <!-- Start Nezam el madrasa section -->
        <section class="container card p-3 px-md-5 mb-5">
            <div class="col-12 col-lg-10 offset-lg-1">
                <h1 class="text-nav fw-light mb-3">رسالة المدرسة</h1>
                <div class="row card shadow-2-strong p-3 p-md-5 bg-light">
                    <p class="lead fw-normal">
                        مدرستي هاتعلّمني حاجات جديدة ... لكن الهدف مش إنّي أعرف معلومات جديدة ..
                        <span class="fw-bold">
                            الهدف إنّي أعيش اللي كنيستي عايزة توصلّه لي
                        </span>
                        ... بطقسها و صلواتها و ألحانها و لغتها
                    </p>
                    <p class="lead fw-normal">
                        الكنيسة عايزة توصّل لي الحياة:
                        <span class="fw-bold">
                            شخص ربنا يسوع
                        </span>
                        ... إنّي أعيش فيه و بيه و معاه
                    </p>
                    <p class="lead fw-normal">
                        و عشان ده يحصل، بتقدّم لي وسائط نعمة ... أسرار و أصوام و صلوات و ألحان و طقوس ... و ده اللي
                        هانتعلّمه في المدرسة
                    </p>
                    <br>
                    <p class="lead fw-normal">
                        لكن الأهم من المعلومات و الامتحانات و التقديرات هو:
                        <span class="fw-bold">
                            أنا حياتي بتتغيّر؟
                        </span>
                    </p>
                    <p class="lead fw-normal">
                        بقيت من فهمي لطقوس الكنيسة،
                        <span class="fw-bold">
                            عايش صلواتها
                        </span>
                        و أصوامها و أعيادها، مش مجرّد باحضر أو باسمع بس؟
                    </p>
                    <p class="lead fw-normal">
                        هل و أنا باقول أو باسمع كلام بالقبطي،
                        <span class="fw-bold">
                            فاهم الكلام ده كويس
                        </span>
                        و مُدرك دقة الألفاظ؟
                    </p>
                    <p class="lead fw-normal">
                        هل و أنا باقول لحن
                        <span class="fw-bold">
                            باصلّي بالروح و الذهن أيضاً؟
                        </span>
                        فاهم و عايش الكلام ده و عارف هو بيتقال هنا ليه؟
                    </p>
                    <br>
                    <p class="lead fw-normal">
                        هو ده هدفنا اللي نِفسِنا بنعمة ربنا نوصّله لشعبنا و كنيستنا
                    </p>
                    <p class="lead fw-normal">
                        و هو ده الهدف اللي دايماً بنقيس عليها نجاحنا .. و نجاحك
                    </p>
                    <p class="lead fw-normal">
                        و هو ده شعارنا:
                    </p>
                    <p class="display-4 text-center text-success">
                        صلي ... سبح ... استمتع
                    </p>
                </div>
            </div>
        </section>
        <!-- End Nezam el madrasa section -->

        <!-- Start El manaheg section -->
        <section class="container card py-3 mb-5 bg-light">
            <div class="col-12 col-lg-10 offset-lg-1 mb-3">
                <h1 class="text-nav fw-light mb-3">مناهج المدرسة</h1>
                <div class="row">
                    <p class="lead fw-normal">
                        مناهجنا بتركّز (بطريقة سهلة و بسيطة) على 3 حاجات لازم كل شماس يبقى عارفهم كويس
                    </p>
                </div>

                <div class="row">
                    <div class="col-md-4">
                <h2>الألحان</h2>
                <ul class="list-unstyled text-large">
                    <li class="mb-2">
                        <span class="badge badge-rounded-circle bg-success-soft">
                            <i class="fa fa-check"></i>
                        </span>
                        مناسبة لكل مرحلة عمرية
                    </li>
                    <li class="mb-2">
                        <span class="badge badge-rounded-circle bg-success-soft">
                            <i class="fa fa-check"></i>
                        </span>
                        من معظم مناسبات الكنيسة
                    </li>
                </ul>
                    </div>
                    <div class="col-md-4">
                <h2>الطقس</h2>
                <ul class="list-unstyled text-large">
                    <li class="mb-2">
                        <span class="badge badge-rounded-circle bg-success-soft">
                            <i class="fa fa-check"></i>
                        </span>
                        المبادئ و السلوكيات البسيطة و أسرار الكنيسة
                    </li>
                    <li class="mb-2">
                        <span class="badge badge-rounded-circle bg-success-soft">
                            <i class="fa fa-check"></i>
                        </span>
                        طقس مناسبات الكنيسة المختلفة
                    </li>
                    <li class="mb-2">
                        <span class="badge badge-rounded-circle bg-success-soft">
                            <i class="fa fa-check"></i>
                        </span>
                        الأجبية و الصلاة بها
                    </li>
                    <li class="mb-2">
                        <span class="badge badge-rounded-circle bg-success-soft">
                            <i class="fa fa-check"></i>
                        </span>
                        بعض الموضوعات من كتاب (كنيستي الأرثوذكسية، ما أجملك)
                    </li>
                </ul>
                    </div>
                    <div class="col-md-4">
                <h2>القبطي</h2>
                <ul class="list-unstyled text-large">
                    <li class="mb-2">
                        <span class="badge badge-rounded-circle bg-success-soft">
                            <i class="fa fa-check"></i>
                        </span>
                        الحروف و رشم الصليب
                    </li>
                    <li class="mb-2">
                        <span class="badge badge-rounded-circle bg-success-soft">
                            <i class="fa fa-check"></i>
                        </span>
                        (أبانا الذي) و بعض القواعد البسيطة
                    </li>
                    <li class="mb-2">
                        <span class="badge badge-rounded-circle bg-success-soft">
                            <i class="fa fa-check"></i>
                        </span>
                        بعض القواعد المتقدمة
                    </li>
                </ul>
                    </div>
                </div>
                <a href="https://madraset-elshamamsa.com/manhag/Books.php"
                    class="btn btn-secondary btn-rounded btn-lg w-100 lift-landkit">
                    تحميل كتب المدرسة</a>
            </div>
        </section>
        <!-- End El manaheg section -->

        <!-- Start Nezam el madrasa section -->
        <section class="container card py-3 mb-5">
            <div class="col-12 col-lg-10 offset-lg-1 mb-3">
                <h1 class="text-nav fw-light mb-3">نظام المدرسة</h1>
                <ul class="list-unstyled text-large">
                    <li class="mb-2">
                        <span class="badge badge-rounded-circle bg-success-soft">
                            <i class="fa fa-check"></i>
                        </span>
                        المدرسة بتخدم المخدومين من مدارس أحد كنيستنا من مرحلة الحضانة حتى إعدادي
                    </li>
                    <li class="mb-2">
                        <span class="badge badge-rounded-circle bg-success-soft">
                            <i class="fa fa-check"></i>
                        </span>
                        الدراسة طول العام
                    </li>
                    <li class="mb-2">
                        <span class="badge badge-rounded-circle bg-success-soft">
                            <i class="fa fa-check"></i>
                        </span>
                        الدراسة في كنيستنا
                        <a href="https://goo.gl/maps/TDwck7mREF4Zb22x6">
                            (كنيسة السيدة العذراء بشارع الأنصار، الدقي)
                        </a>
                        ... توزيع الفصول حسب المرحلة العمرية
                    </li>
                    <li class="mb-2">
                        <span class="badge badge-rounded-circle bg-success-soft">
                            <i class="fa fa-check"></i>
                        </span>
                        الدراسة مرة واحدة أسبوعياً يوم الخميس من 6 ل 7 مساءً
                    </li>
                    <!--
                    <li class="mb-2">
                        <span class="badge badge-rounded-circle bg-success-soft">
                            <i class="fa fa-check"></i>
                        </span>
                        رسوم الاشتراك: 30 جنيه سنوياً
                    </li>
    -->
                </ul>
            </div>
        </section>
        <!-- End Nezam el madrasa section -->

        <!-- Start E7na meen section -->
        <section class="container card py-3 mb-5 bg-light">
            <div class="col-12 col-lg-10 offset-lg-1 mb-3">
                <h1 class="text-nav fw-light mb-3">فريق المدرسة</h1>

                <!-- Card for category 1 -->
                <h2><i class="fas fa-hands-helping me-1"></i>راعي خدمتنا</h2>
                <div class="text-center">
                    <figure class="figure mx-auto mb-3">
                        <img src="https://assets.madraset-elshamamsa.com/images/5odam/AbonaYasho3.jpeg"
                            class="figure-img img-fluid rounded shadow-3" alt="صورة أبونا يشوع تيمور - راعي خدمتنا" />
                        <figcaption class="figure-caption">أبونا يشوع تيمور - راعي خدمتنا</figcaption>
                    </figure>
                </div>

                <h2><i class="fas fa-users me-2"></i>أمانة خدمتنا</h2>
                <div id="mas2olinCarousel" class="carousel slide" data-mdb-ride="carousel" data-mdb-carousel-init
                    data-mdb-interval="50000">
                    <div class="carousel-inner">
                        <div class="carousel-item active text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/FrancisAbadir.jpg"
                                    class="figure-img img-fluid rounded shadow-3"
                                    alt="صورة الدياكون فرنسيس أبادير - أمين خدمتنا" />
                                <figcaption class="figure-caption text-start">الدياكون فرنسيس أبادير - أمين خدمتنا
                                </figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/MiriamAsaad.jpeg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس ميريام أسعد" />
                                <figcaption class="figure-caption text-start">
                                    ميس ميريام أسعد - مساعد أمين خدمتنا
                                </figcaption>
                            </figure>
                        </div>
                    </div>
                    <!-- Left and right controls -->
                    <a class="carousel-control-prev" data-mdb-target="#mas2olinCarousel" role="button"
                        data-mdb-slide="prev">
                        <span class="carousel-control-next-icon text-muted" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </a>
                    <a class="carousel-control-next" data-mdb-target="#mas2olinCarousel" role="button"
                        data-mdb-slide="next">
                        <span class="carousel-control-prev-icon text-muted" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </a>
                </div>

                <h2><i class="fas fa-music me-2"></i>فريق الألحان</h2>
                <div id="al7anCarousel" class="carousel slide" data-mdb-ride="carousel" data-mdb-carousel-init
                    data-mdb-interval="50000">
                    <div class="carousel-inner">
                        <div class="carousel-item active text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Al7an/ElM3allem.jpg"
                                    class="figure-img img-fluid rounded shadow-3"
                                    alt="صورة المعلم عماد - معلم كنيستنا" />
                                <figcaption class="figure-caption text-start">المعلم عماد - معلم كنيستنا</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Al7an/MinaNabil.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل مينا نبيل" />
                                <figcaption class="figure-caption text-start">أنكل مينا نبيل</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Al7an/MinaNashaat.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل مينا نشأت" />
                                <figcaption class="figure-caption text-start">أنكل مينا نشأت</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/BeshoySamy.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل بيشوي سامي" />
                                <figcaption class="figure-caption text-start">أنكل بيشوي سامي</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Al7an/MathiewBotros.jpeg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل ماتيو بطرس" />
                                <figcaption class="figure-caption text-start">أنكل ماتيو بطرس</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Al7an/MarkMedhat.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل مارك مدحت" />
                                <figcaption class="figure-caption text-start">أنكل مارك مدحت</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Al7an/MarioBotros.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل ماريو بطرس" />
                                <figcaption class="figure-caption text-start">أنكل ماريو بطرس</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Al7an/MarianReda.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس ماريان رضا" />
                                <figcaption class="figure-caption text-start">ميس ماريان رضا</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Al7an/MikhailRagai.jpeg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل ميخائيل رجائي" />
                                <figcaption class="figure-caption text-start">أنكل ميخائيل رجائي</figcaption>
                            </figure>
                        </div>
                    </div>
                    <!-- Left and right controls -->
                    <a class="carousel-control-prev" data-mdb-target="#al7anCarousel" role="button"
                        data-mdb-slide="prev">
                        <span class="carousel-control-next-icon text-muted" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </a>
                    <a class="carousel-control-next" data-mdb-target="#al7anCarousel" role="button"
                        data-mdb-slide="next">
                        <span class="carousel-control-prev-icon text-muted" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </a>
                </div>

                <h2><i class="fas fa-key me-2"></i>فريق القبطي</h2>
                <div id="copticCarousel" class="carousel slide" data-mdb-ride="carousel" data-mdb-carousel-init
                    data-mdb-interval="50000">
                    <div class="carousel-inner">
                        <div class="carousel-item active text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Coptic/JanetGhaly.jpg"
                                    class="figure-img img-fluid rounded shadow-3"
                                    alt="صورة ميس جانيت غالي - قائدة فريق الفبطي" />
                                <figcaption class="figure-caption text-start">ميس جانيت غالي - قائدة فريق الفبطي
                                </figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Coptic/GeorgeMagdy.jpeg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة جورج مجدي" />
                                <figcaption class="figure-caption text-start">جورج مجدي</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Coptic/AmalMikhail.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس أمال ميخائيل" />
                                <figcaption class="figure-caption text-start">ميس أمال ميخائيل</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Coptic/MargyYoussef.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس مارجي يوسف" />
                                <figcaption class="figure-caption text-start">ميس مارجي يوسف</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Nezam/SaraSelim.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس سارة سليم" />
                                <figcaption class="figure-caption text-start">ميس سارة سليم</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Coptic/MariaFaisal.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ماريا فيصل" />
                                <figcaption class="figure-caption text-start">ماريا فيصل</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Coptic/MaryMoheb.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس ماري محب" />
                                <figcaption class="figure-caption text-start">ميس ماري محب</figcaption>
                            </figure>
                        </div>
                    </div>
                    <!-- Left and right controls -->
                    <a class="carousel-control-prev" data-mdb-target="#copticCarousel" role="button"
                        data-mdb-slide="prev">
                        <span class="carousel-control-next-icon text-muted" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </a>
                    <a class="carousel-control-next" data-mdb-target="#copticCarousel" role="button"
                        data-mdb-slide="next">
                        <span class="carousel-control-prev-icon text-muted" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </a>
                </div>

                <h2><i class="fas fa-list-ul me-2"></i>فريق الطقس</h2>
                <div id="taqsCarousel" class="carousel slide" data-mdb-ride="carousel" data-mdb-carousel-init
                    data-mdb-interval="50000">
                    <div class="carousel-inner">
                        <div class="carousel-item active text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/JohnAdel.jpg"
                                    class="figure-img img-fluid rounded shadow-3"
                                    alt="صورة أنكل جون عادل - قائد فريق الطقس" />
                                <figcaption class="figure-caption text-start">أنكل جون عادل - قائد فريق الطقس
                                </figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/JacklineIbrahim.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس جاكلين إيراهيم" />
                                <figcaption class="figure-caption text-start">ميس جاكلين إيراهيم</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/RamezIbrahim.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل رامز إبراهيم" />
                                <figcaption class="figure-caption text-start">أنكل رامز إبراهيم</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/DianaKhairy.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس ديانا خيري" />
                                <figcaption class="figure-caption text-start">ميس ديانا خيري</figcaption>
                            </figure>
                        </div>
                    </div>
                    <!-- Left and right controls -->
                    <a class="carousel-control-prev" data-mdb-target="#taqsCarousel" role="button"
                        data-mdb-slide="prev">
                        <span class="carousel-control-next-icon text-muted" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </a>
                    <a class="carousel-control-next" data-mdb-target="#taqsCarousel" role="button"
                        data-mdb-slide="next">
                        <span class="carousel-control-prev-icon text-muted" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </a>
                </div>

                <h2><i class="fas fa-map-signs me-2"></i>فريق النظام</h2>
                <div id="nezamCarousel" class="carousel slide" data-mdb-ride="carousel" data-mdb-carousel-init
                    data-mdb-interval="50000">
                    <div class="carousel-inner">
                        <div class="carousel-item active text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/MiriamAsaad.jpeg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس ميريام أسعد" />
                                <figcaption class="figure-caption text-start">
                                    ميس ميريام أسعد
                                </figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Nezam/MariamAnshail.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس مريم أنشيل" />
                                <figcaption class="figure-caption text-start">ميس مريم أنشيل</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Nezam/GeorgeNadhi.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل جورج ندهي" />
                                <figcaption class="figure-caption text-start">أنكل جورج ندهي</figcaption>
                            </figure>
                        </div>
                    </div>
                    <!-- Left and right controls -->
                    <a class="carousel-control-prev" data-mdb-target="#nezamCarousel" role="button"
                        data-mdb-slide="prev">
                        <span class="carousel-control-next-icon text-muted" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </a>
                    <a class="carousel-control-next" data-mdb-target="#nezamCarousel" role="button"
                        data-mdb-slide="next">
                        <span class="carousel-control-prev-icon text-muted" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </a>
                </div>

                <h2><i class="fas fa-heart me-2"></i>دايماً معانا</h2>
                <p class="text-center lead">
                    حتى لو فرّقنا المكان أو ظروف الخدمات المختلفة ... كل واحد فيكم ساهم بشكل كبير جداً في المدرسة 😍
                </p>
                <div id="m3anaCarousel" class="carousel slide" data-mdb-ride="carousel" data-mdb-carousel-init
                    data-mdb-interval="50000">
                    <div class="carousel-inner">
                        <div class="carousel-item active text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Nezam/MinaGeorgy.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل مينا جرجس" />
                                <figcaption class="figure-caption text-start">أنكل مينا جرجس - أحد مؤسسي المدرسة ... و
                                    في
                                    كلمة: مثل أعلى لينا دايماً</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Al7an/FadyEhab.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل فادي إيهاب" />
                                <figcaption class="figure-caption text-start">أنكل فادي إيهاب - أحد مؤسسي المدرسة ... و
                                    في
                                    كلمة: مثل أعلى لينا دايماً</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Multimedia/AndrewRamses.jpg"
                                    class="figure-img img-fluid rounded shadow-3"
                                    alt="صورة أنكل أندرو أسامة - أحد مؤسسي المدرسة" />
                                <figcaption class="figure-caption text-start">أنكل أندرو أسامة - أحد مؤسسي المدرسة
                                </figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Al7an/MekhailAtef.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل ميخائيل عاطف" />
                                <figcaption class="figure-caption text-start">أنكل ميخائيل عاطف - دور رائع في تسجيل و
                                    تجميع
                                    الألحان و في كتب المدرسة</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Coptic/TasoniMonica.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة تاسوني مونيكا" />
                                <figcaption class="figure-caption text-start">تاسوني مونيكا</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/MadonnaBassem.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس مادونا باسم" />
                                <figcaption class="figure-caption text-start">ميس مادونا باسم</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/HelanaAtef.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس هيلانة عاطف" />
                                <figcaption class="figure-caption text-start">ميس هيلانة عاطف</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Coptic/SimaHany.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس سيما هاني" />
                                <figcaption class="figure-caption text-start">ميس سيما هاني</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/MarioYousry.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل ماريو يسري" />
                                <figcaption class="figure-caption text-start">أنكل ماريو يسري</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/KirollosMagdi.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل كيرلس مجدي" />
                                <figcaption class="figure-caption text-start">أنكل كيرلس مجدي</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/KirolosSamy.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل كيرلس سامي" />
                                <figcaption class="figure-caption text-start">أنكل كيرلس سامي</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Al7an/ArsanyOsama.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل أرساني أسامة" />
                                <figcaption class="figure-caption text-start">أنكل أرساني أسامة</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Al7an/BeshoyYasser.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل بيشوي ياسر" />
                                <figcaption class="figure-caption text-start">أنكل بيشوي ياسر</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/MinaAdel.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل مينا عادل" />
                                <figcaption class="figure-caption text-start">أنكل مينا عادل</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Al7an/AndrewAdel.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل أندرو عادل" />
                                <figcaption class="figure-caption text-start">أنكل أندرو عادل</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Al7an/JosephNaeem.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل جوزيف نعيم" />
                                <figcaption class="figure-caption text-start">أنكل جوزيف نعيم</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Al7an/FliopateerSafwat.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل فيلوباتير صفوت" />
                                <figcaption class="figure-caption text-start">أنكل فيلوباتير صفوت</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Al7an/LucyIbrahim.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس لوسي إبراهيم" />
                                <figcaption class="figure-caption text-start">ميس لوسي إبراهيم</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Al7an/NardeenIbrahim.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس ناردين إبراهيم" />
                                <figcaption class="figure-caption text-start">ميس ناردين إبراهيم</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Al7an/SeyoniahSabry.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس ثيونية صبري" />
                                <figcaption class="figure-caption text-start">ميس ثيونية صبري</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Al7an/MariaRaouf.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس ماريا رؤوف" />
                                <figcaption class="figure-caption text-start">ميس ماريا رؤوف</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Coptic/HebaNabil.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس هبة نبيل" />
                                <figcaption class="figure-caption text-start">ميس هبة نبيل</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Coptic/SandraSabry.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس ساندرا صبري" />
                                <figcaption class="figure-caption text-start">ميس ساندرا صبري</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/SarahIbrahim.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس سارة إبراهيم" />
                                <figcaption class="figure-caption text-start">ميس سارة إبراهيم</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Nezam/MarinaAdel.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس مارينا عادل" />
                                <figcaption class="figure-caption text-start">ميس مارينا عادل</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Coptic/NancyAdel.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس نانسي عادل" />
                                <figcaption class="figure-caption text-start">ميس نانسي عادل</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Nezam/HaidySamir.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس هايدي سمير" />
                                <figcaption class="figure-caption text-start">ميس هايدي سمير</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Coptic/FebroniaHany.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس فيبرونيا هاني" />
                                <figcaption class="figure-caption text-start">ميس فيبرونيا هاني</figcaption>
                            </figure>
                        </div>
                        <!--<div class="carousel-item text-center">
                        <figure class="figure mb-3">
                            <img src="https://assets.madraset-elshamamsa.com/images/5odam/Coptic/NerminRobeil.jpg" class="figure-img img-fluid rounded shadow-3" alt="صورة نرمين روبيل" />
                            <figcaption class="figure-caption text-start">نرمين روبيل</figcaption>
                        </figure>
                    </div>-->
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Nezam/MarinaWagih.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس مارينا وجيه" />
                                <figcaption class="figure-caption text-start">ميس مارينا وجيه</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Nezam/ChristineRafik.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس كريستين رفيق" />
                                <figcaption class="figure-caption text-start">ميس كريستين رفيق</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Coptic/MayarNabil.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس ميار نبيل" />
                                <figcaption class="figure-caption text-start">ميس ميار نبيل</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Coptic/MariamLatif.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس مريم لطيف" />
                                <figcaption class="figure-caption text-start">ميس مريم لطيف</figcaption>
                            </figure>
                        </div>
                        <!--<div class="carousel-item text-center">
                        <figure class="figure mb-3">
                            <img src="https://assets.madraset-elshamamsa.com/images/5odam/Mosa3da/MariamYasser.jpg" class="figure-img img-fluid rounded shadow-3" alt="صورة مريم ياسر" />
                            <figcaption class="figure-caption text-start">مريم ياسر</figcaption>
                        </figure>
                    </div>-->
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Coptic/MariaAshraf.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس ماريا أشرف" />
                                <figcaption class="figure-caption text-start">ميس ماريا أشرف</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Coptic/BishoyAttif.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل بيشوي عاطف" />
                                <figcaption class="figure-caption text-start">أنكل بيشوي عاطف</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/SandraAdel.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس ساندرا عادل" />
                                <figcaption class="figure-caption text-start">ميس ساندرا عادل</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/MarinaRafik.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس مارينا رفيق" />
                                <figcaption class="figure-caption text-start">ميس مارينا رفيق</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/YousefOsama.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل يوسف أسامة" />
                                <figcaption class="figure-caption text-start">أنكل يوسف أسامة</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/MiraAtia.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس ميرا عطية" />
                                <figcaption class="figure-caption text-start">ميس ميرا عطية</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Nezam/FadiMaher.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل فادي ماهر" />
                                <figcaption class="figure-caption text-start">أنكل فادي ماهر</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/MarioAshraf.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل ماريو أشرف" />
                                <figcaption class="figure-caption text-start">أنكل ماريو أشرف</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Nezam/KirolosAdel.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل كيرلس عادل" />
                                <figcaption class="figure-caption text-start">أنكل كيرلس عادل</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/AndrewAshraf.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل أندرو أشرف" />
                                <figcaption class="figure-caption text-start">أنكل أندرو أشرف</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/BaselSamir.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل باسل سمير" />
                                <figcaption class="figure-caption text-start">أنكل باسل سمير</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/KarimSamir.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل كريم سمير" />
                                <figcaption class="figure-caption text-start">أنكل كريم سمير</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/BrixamRomany.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس بريكسام روماني" />
                                <figcaption class="figure-caption text-start">ميس بريكسام روماني</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/MinaFawzy.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل مينا فوزي" />
                                <figcaption class="figure-caption text-start">أنكل مينا فوزي</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/MinaRaafat.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل مينا رأفت" />
                                <figcaption class="figure-caption text-start">أنكل مينا رأفت</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/RamyHany.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل رامي هاني" />
                                <figcaption class="figure-caption text-start">أنكل رامي هاني</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/MariamAwad.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس مريم عوض" />
                                <figcaption class="figure-caption text-start">ميس مريم عوض</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/MarieRagaie.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس ماري رجائي" />
                                <figcaption class="figure-caption text-start">ميس ماري رجائي</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/PeterEssam.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل بيتر عصام" />
                                <figcaption class="figure-caption text-start">أنكل بيتر عصام</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Nezam/NevenFawzy.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس نيفين فوزي" />
                                <figcaption class="figure-caption text-start">ميس نيفين فوزي</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Nezam/DinaIbrahim.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس دينا إبراهيم" />
                                <figcaption class="figure-caption text-start">ميس دينا إبراهيم</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Nezam/GrorgeAdel.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل جورج عادل" />
                                <figcaption class="figure-caption text-start">أنكل جورج عادل</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Nezam/MinaNagy.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل مينا ناجي" />
                                <figcaption class="figure-caption text-start">أنكل مينا ناجي</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/MarcosAttia.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل مرقس عطية" />
                                <figcaption class="figure-caption text-start">أنكل مرقس عطية</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Coptic/PoulaElhamy.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل بولا إلهامي" />
                                <figcaption class="figure-caption text-start">أنكل بولا إلهامي</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/AlaaSayed.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل علاء سيد" />
                                <figcaption class="figure-caption text-start">أنكل علاء سيد</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Nezam/MenaFayez.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل مينا فايز" />
                                <figcaption class="figure-caption text-start">أنكل مينا فايز - مثل أعلى لكل شماس
                                </figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Nezam/MarinaGergis.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس مارينا جرجس" />
                                <figcaption class="figure-caption text-start">ميس مارينا جرجس</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Mosa3da/BeshoyMagdy.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل بيشوي مجدي" />
                                <figcaption class="figure-caption text-start">أنكل بيشوي مجدي</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Coptic/EngyNabil.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس إنجي نبيل" />
                                <figcaption class="figure-caption text-start">ميس إنجي نبيل</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Al7an/JohnAssim.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل جون عاصم" />
                                <figcaption class="figure-caption text-start">أنكل جون عاصم</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Al7an/MariaAssim.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس ماريا عاصم" />
                                <figcaption class="figure-caption text-start">ميس ماريا عاصم</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Coptic/MourineMichel.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة ميس مورين ميشيل" />
                                <figcaption class="figure-caption text-start">ميس مورين ميشيل</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Al7an/AymanSamir.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل أيمن سمير" />
                                <figcaption class="figure-caption text-start">أنكل أيمن سمير</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Taqs/RagaiSafwat.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل رجائي صفوت" />
                                <figcaption class="figure-caption text-start">أنكل رجائي صفوت</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Coptic/PeterNoshy.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل بيتر نصحي" />
                                <figcaption class="figure-caption text-start">أنكل بيتر نصحي</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Mosa3da/MinaMichel.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل مينا ميشيل" />
                                <figcaption class="figure-caption text-start">أنكل مينا ميشيل</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Multimedia/MarioMilad.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل ماريو ميلاد" />
                                <figcaption class="figure-caption text-start">أنكل ماريو ميلاد</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Nezam/BeshoySamowil.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل بيشوي صموئيل" />
                                <figcaption class="figure-caption text-start">أنكل بيشوي صموئيل</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Mosa3da/BemenAlber.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل بيمن ألبير" />
                                <figcaption class="figure-caption text-start">أنكل بيمن ألبير</figcaption>
                            </figure>
                        </div>
                        <div class="carousel-item text-center">
                            <figure class="figure mb-3">
                                <img src="https://assets.madraset-elshamamsa.com/images/5odam/Mosa3da/KerolosMansour.jpg"
                                    class="figure-img img-fluid rounded shadow-3" alt="صورة أنكل كيرلس منصور" />
                                <figcaption class="figure-caption text-start">أنكل كيرلس منصور</figcaption>
                            </figure>
                        </div>
                    </div>
                    <!-- Left and right controls -->
                    <a class="carousel-control-prev" data-mdb-target="#m3anaCarousel" role="button"
                        data-mdb-slide="prev">
                        <span class="carousel-control-next-icon text-muted" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </a>
                    <a class="carousel-control-next" data-mdb-target="#m3anaCarousel" role="button"
                        data-mdb-slide="next">
                        <span class="carousel-control-prev-icon text-muted" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </a>
                </div>
            </div>
        </section>
        <!-- End E7na meen section -->

        <!-- Start Contact Us Section -->
        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/home/v2/cast-mariam.webp?v=1" alt="" loading="lazy">
        <?php
        $stringForContactUs = "إيه رأيك في نظام مدرستنا و أهدافها؟ هل هي دي الطريقة الصح اللي تخلي المدرسة مطلوبة و مفيدة للكنيسة و ولادها؟ ...";
        include 'common/contact-us-form.php'; ?>
        </div>
        <!-- End Contact Us Section-->

    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <!-- SCRIPTS -->
    <?php include 'common/script-includes.php'; ?>
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/validate-forms.js'); ?>"></script>

    <script>

    </script>

</body>

</html>