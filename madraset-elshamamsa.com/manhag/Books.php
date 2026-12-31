<?php require("php/manhag-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "الكتب و المناهج | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "الكتب و المناهج"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta name="keywords"
        content="كتب مدرسة الشمامسة، منهج مدرسة الشمامسة، كتب طقس و ألحان و قبطي، تعليم الطقس و الألحان و القبطي">

    <?php $pageDescription = "كتب و مراجع مدرسة الشمامسة بكنيسة السيدة العذراء بالدقي <br> مناهجنا مكتوبة بلغة سهلة و بالصور عشان تسهّل القراية و توصّل المعلومة";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/manhag/Books.php" />

    <!-- Image -->
    <meta property="og:image" content="https://assets.madraset-elshamamsa.com/images/manhag/General.jpg" />

    <!-- Specific CSS for this page -->
    <style>
        .book {
            padding: 15px 0 0 0;
            margin: auto;
        }

        .book>a:before {
            content: '';
            display: block;
            width: 80%;
            height: 1em;
            background: rgba(0, 0, 0, .35);
            border-radius: 50%;
            position: absolute;
            bottom: -10px;
            -webkit-filter: blur(5px);
            filter: blur(5px);
            z-index: -5;
        }

        .shelf {
            border-bottom: 30px solid #a5a5a5;
            border-left: 20px solid transparent;
            border-right: 20px solid transparent;
            top: -15px;
            z-index: -10;
            width: 100%;
            position: relative;
            min-height: 1px;
            margin-right: 10px;
            margin-left: 10px;
            margin-bottom: 15px;
        }

        .shelf:after {
            content: '';
            background: #686868;
            height: 20px;
            width: calc(100% + 40px);
            position: absolute;
            top: 30px;
            left: 0;
            right: 0;
            z-index: 1;
            margin: 0 -20px;
        }
    </style>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/general-v2-head.php'; ?>
</head>

<body class="home-v2 lib-v2 gen-v2 lv-all">

    <header>
        <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/top-navbar.php'; ?>
    </header>

    <main class="gen-books lib-kotob">
        <!-- Start breadcrumb -->
        <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/breadcrumb.php'; ?>
        <!-- End breadcrumb -->

        <!-- Start announcement -->
        <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/announcement.php'; ?>
        <!-- End announcement -->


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
        <!-- Start local navigation -->
        <div class="container my-3 px-0">
            <ul class="nav nav-tabs nav-justified text-large" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <a data-mdb-tab-init class="nav-link active" id="pills-al7an-tab" href="#pills-al7an" role="tab"
                        aria-controls="pills-al7an" aria-selected="true">
                        <i class="fas fa-file-pdf fa-lg me-2"></i>
                        الكتب
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a data-mdb-tab-init class="nav-link" id="pills-manaheg-tab" href="#pills-manaheg" role="tab"
                        aria-controls="pills-manaheg" aria-selected="false">
                        <i class="fas fa-list fa-lg me-2"></i>
                        المناهج
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a data-mdb-tab-init class="nav-link" id="pills-about-tab" href="#pills-about" role="tab"
                        aria-controls="pills-about" aria-selected="false">
                        <i class="fas fa-book fa-lg me-2"></i>
                        المراجع
                    </a>
                </li>
            </ul>
            <!-- End local navigation -->
        </div>
        <!-- Tab content -->
        <div class="tab-content container py-3 mb-5" id="v-pills-tabContent">
            <!-- Start Al7an tab -->
            <section class="tab-pane fade show active px-5" id="pills-al7an" role="tabpanel"
                aria-labelledby="pills-al7an-tab">
                <div class="note note-success">
                    تقدر تنزّل الكتب و تطبعها أو تستخدمها (أو أجزاء منها) بأي طريقة في تحضيرك أو خدمتك ... ربنا يبارك كل
                    خدمة 🙏
                </div>
                <div class="accordion mb-3" id="aboutSection">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingAboutSection">
                            <button data-mdb-collapse-init class="accordion-button" type="button"
                                data-mdb-toggle="collapse" data-mdb-target="#collapseAboutSection" aria-expanded="true"
                                aria-controls="collapseAboutSection">
                                <i class="fas fa-star me-2"></i>
                                الكتب الأساسية
                            </button>
                        </h2>
                        <div id="collapseAboutSection" class="accordion-collapse collapse show"
                            aria-labelledby="headingAboutSection" data-mdb-parent="#aboutSection">
                            <div class="accordion-body text-large">

                                <div class="row">
                                    <div class="col-xs-12 col-md-4 text-center text-large my-3">
                                        <a
                                            href="https://assets.madraset-elshamamsa.com/downloads/manhag/2026/L1-KG_v4.pdf">المستوى
                                            1 - حضانة <br> <img
                                                src="https://assets.madraset-elshamamsa.com/images/manhag/L1-KG_2026-2027.jpg"
                                                class="img-fluid book"></a>
                                    </div>
                                    <div class="col-xs-12 col-md-4 text-center text-large my-3">
                                        <a
                                            href="https://assets.madraset-elshamamsa.com/downloads/manhag/2026/L2-Primary-1&2_v7.pdf">المستوى
                                            2 - أولى و تانية ابتدائي <br> <img
                                                src="https://assets.madraset-elshamamsa.com/images/manhag/L2-Primary-1&2_2026-2027.jpg"
                                                class="img-fluid book"></a>
                                    </div>
                                    <div class="col-xs-12 col-md-4 text-center text-large my-3">
                                        <a
                                            href="https://assets.madraset-elshamamsa.com/downloads/manhag/2026/L3-Primary-3&4_v5.pdf">المستوى
                                            3 - تالتة و رابعة ابتدائي <br> <img
                                                src="https://assets.madraset-elshamamsa.com/images/manhag/L3-Primary-3&4_2026-2027.jpg"
                                                class="img-fluid book"></a>
                                    </div>
                                    <div class="col-xs-12 shelf"></div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-12 col-md-4 text-center text-large my-3">
                                        <a
                                            href="https://assets.madraset-elshamamsa.com/downloads/manhag/2026/L4-Primary-5&6_v6.pdf">المستوى
                                            4 - خامسة و سادسة ابتدائي <br> <img
                                                src="https://assets.madraset-elshamamsa.com/images/manhag/L4-Primary-5&6_2026-2027.jpg"
                                                class="img-fluid book"></a>
                                    </div>
                                    <div class="col-xs-12 col-md-4 text-center text-large my-3">
                                        <a
                                            href="https://assets.madraset-elshamamsa.com/downloads/manhag/2026/L5-E3dady_v3.pdf">المستوى
                                            5 - إعدادي و ثانوي <br> <img
                                                src="https://assets.madraset-elshamamsa.com/images/manhag/L5-E3dady.jpg"
                                                class="img-fluid book"></a>
                                    </div>
                                    <div class="col-xs-12 col-md-4 text-center text-large my-3">
                                    </div>
                                    <div class="col-xs-12 shelf"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="accordion mb-3" id="activitySection">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingActivitySection">
                            <button data-mdb-collapse-init class="accordion-button" type="button"
                                data-mdb-toggle="collapse" data-mdb-target="#collapseActivitySection"
                                aria-expanded="true" aria-controls="collapseActivitySection">
                                <i class="fas fa-pencil-alt me-2"></i>
                                كتب الأنشطة
                            </button>
                        </h2>
                        <div id="collapseActivitySection" class="accordion-collapse collapse show"
                            aria-labelledby="headingActivitySection" data-mdb-parent="#activitySection">
                            <div class="accordion-body text-large">
                                <li>
                                    <a
                                        href="https://assets.madraset-elshamamsa.com/downloads/manhag/2026/L1%20-%20Coptic%20Workbook_v3.pdf">المستوى
                                        الأول - قبطي</a>
                                </li>
                                <li>
                                    <a
                                        href="https://assets.madraset-elshamamsa.com/downloads/manhag/2026/L2%20-%20Coptic%20Workbook.pdf">المستوى
                                        التاني - قبطي</a>
                                </li>
                                <li>
                                    <a
                                        href="https://assets.madraset-elshamamsa.com/downloads/manhag/2026/L3%20-%20Coptic%20Workbook_v1.pdf">المستوى
                                        التالت - قبطي</a>
                                </li>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- End Al7an tab -->

            <!-- Start 3an el maktaba section -->
            <section class="tab-pane bg-light card fade p-3" id="pills-manaheg" role="tabpanel"
                aria-labelledby="pills-manaheg-tab">
                <div class="table-responsive">
                    <table class="table caption-top table-bordered">
                        <caption>
                            مناهج مدرسة الشمامسة 2026-2027
                        </caption>
                        <thead>
                            <tr class="table-primary">
                                <th scope="col">المستوى</th>
                                <th scope="col">طقس</th>
                                <th scope="col">قبطي</th>
                                <th scope="col">ألحان</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>الأول: حضانة</td>
                                <td>
                                    <ol>
                                        <li>رشم الصليب</li>
                                        <li>الاستعداد لحضور القداس</li>
                                        <li>الاستعداد للتناول</li>
                                        <li>أواني المذبح</li>
                                        <li>أسرار الكنيسة</li>
                                        <li>مبنى الكنيسة و رموزها</li>
                                    </ol>
                                </td>
                                <td>
                                    <ol>
                                        <li>ليه أتعلم قبطي؟</li>
                                        <li>الحروف</li>
                                        <li>كلمات المحادثة</li>
                                        <li>الأرقام</li>
                                    </ol>
                                </td>
                                <td>
                                    <ol>
                                        <li>مرد إنجيل كيهك (أول و تاني أحد)</li>
                                        <li>بشفاعات والدة الإله</li>
                                        <li>تي هيريني</li>
                                        <li>ثوك تي تي جوم</li>
                                        <li>كرحمتك يا رب</li>
                                        <li>كما كان (أوس بيرين)</li>
                                        <li>بركتهم المقدسة (إريبو إسمو)</li>
                                        <li>سوتيس أمين</li>
                                        <li>الشاروبيم يسجدون لك</li>
                                        <li>آمين آمين آمين طون ثاناطون</li>
                                        <li>الليلويا فاي بي</li>
                                        <li>راشي ني (أول ربع)</li>
                                        <li>مرد مزمور عيد الميلاد</li>
                                    </ol>
                                </td>
                            </tr>
                            <tr>
                                <td>التاني: أولى و تانية ابتدائي</td>
                                <td>
                                    <ol>
                                        <li>ليه الصليب؟</li>
                                        <li>الاستعداد لحضور القداس</li>
                                        <li>حامل الأيقونات</li>
                                        <li>البخور</li>
                                        <li>المعمودية</li>
                                        <li>الميرون</li>
                                        <li>كتب القراءات الكنسية</li>
                                        <li>ملابس الخدمة</li>
                                        <li>الأجبية و صلاة باكر</li>
                                        <li>رفع بخور عشية و باكر</li>
                                        <li>احترام القداس</li>
                                    </ol>
                                </td>
                                <td>
                                    <ol>
                                        <li>ليه أتعلم قبطي؟</li>
                                        <li>الحروف</li>
                                        <li>كلمات المحادثة</li>
                                        <li>الأرقام</li>
                                    </ol>
                                </td>
                                <td>
                                    <ol>
                                        <li>الهيتنيات</li>
                                        <li>تي شوري السنوي</li>
                                        <li>أجيوس السنوي</li>
                                        <li>آمين آمين آمين طون ثاناطون</li>
                                        <li>أو كيريوس ميطاسو</li>
                                        <li>مرد إنجيل كيهك (تالت و رابع أحد)</li>
                                        <li>مرد الإبركسيس السنوي (شيري ني ماريا)</li>
                                        <li>كرحمتك يا رب</li>
                                        <li>مرد المزمور 150 الكيهكي في الهوس الرابع</li>
                                        <li>سوماطوس</li>
                                        <li>راشي ني</li>
                                        <li>ثوك تي تي جوم</li>
                                        <li>محير القيامة (باشويس إيسوس)</li>
                                        <li>فلنسبح الرب</li>
                                        <li>هيتين ني ابرسفيا (غريغوري)</li>
                                        <li>ذكصولوجية العدرا (عشية)</li>
                                        <li>بي ابنيفما (أول ربع)</li>
                                    </ol>

                                </td>
                            </tr>
                            <tr>
                                <td>التالت: تالتة و رابعة ابتدائي</td>
                                <td>
                                    <ol>
                                        <li>الاستعداد لحضور القداس</li>
                                        <li>سر التوبة و الاعتراف</li>
                                        <li>سر الإفخارستيا</li>
                                        <li>صلاة التالتة و السادسة و التاسعة</li>
                                        <li>طقس الصوم الكبير</li>
                                        <li>القربانة</li>
                                        <li>الخمر (الأباركة)</li>
                                        <li>إيه هو قداس الموعوظين؟</li>
                                        <li>القراءات</li>
                                        <li>الصلوات السرية</li>
                                        <li>ألحان قداس الموعوظين</li>
                                        <li>دورة البولس</li>
                                        <li>دورة الإبركسيس</li>
                                        <li>السنكسار و أوشية الإنجيل</li>
                                        <li>الإنجيل و صلاة الحجاب</li>
                                        <li>أعياد الكنيسة</li>
                                        <li>أصوام الكنيسة</li>
                                    </ol>
                                </td>
                                <td>
                                    <ol>
                                        <li>ليه أتعلم قبطي؟</li>
                                        <li>الحروف</li>
                                        <li>رشم الصليب</li>
                                        <li>كلمات للمحادثة</li>
                                        <li>أبانا الذي</li>
                                        <li>الأرقام</li>
                                        <li>الفارق بين الكلمات القبطية و اليونانية</li>
                                        <li>أدوات التعريف و التنكير</li>
                                        <li>أدوات ربط المفعول به</li>
                                        <li>الضمائر الشخصية المنفصلة</li>
                                    </ol>
                                </td>
                                <td>
                                    <ol>
                                        <li>مرد إنجيل عيد النيروز</li>
                                        <li>ذكصولوجية العدرا (باكر)</li>
                                        <li>مرد إنجيل عيد الميلاد</li>
                                        <li>أجيوس الفرايحي (القيامة)</li>
                                        <li>افرحي يا مريم</li>
                                        <li>تين أوأوشت (لحن البركة)</li>
                                        <li>طون سينا</li>
                                        <li>تين جوشت الكبيرة</li>
                                        <li>محير عيد الميلاد</li>
                                        <li>هيتنيات عيد الميلاد</li>
                                        <li>الليلويا إي إي إيخون</li>
                                        <li>فول إيفول</li>
                                        <li>أرباع الناقوس (سنوي)</li>
                                        <li>الكاثوليكون (قبطي)</li>
                                        <li>الأسبسمس الواطس السنوي</li>
                                        <li>مرد قطع الساعة السادسة من الجمعة العظيمة</li>
                                        <li>مرد قطع الساعة التاسعة من الجمعة العظيمة</li>
                                    </ol>
                                </td>
                            </tr>
                            <tr>
                                <td>الرابع: خامسة و سادسة ابتدائي</td>
                                <td>
                                    <ol>
                                        <li>سر مسحة المرضى</li>
                                        <li>سر الزيجة</li>
                                        <li>سر الكهنوت</li>
                                        <li>طقس مناسبات الكنيسة</li>
                                        <li>صلاة الغروب و النوم</li>
                                        <li>صلاة الصلح</li>
                                        <li>الأنافورا (ارفعوا قلوبكم) قدوس</li>
                                        <li>تجسد و تأنس</li>
                                        <li>التقديس</li>
                                        <li>الأواشي و المجمع و الترحيم</li>
                                        <li>القسمة</li>
                                        <li>الاعتراف</li>
                                        <li>مقارنة بين القداسات</li>
                                </td>
                                <td>
                                    <ol>
                                        <li>ليه أتعلم قبطي؟</li>
                                        <li>الحروف</li>
                                        <li>أدوات ربط الإضافة</li>
                                        <li>الضمائر الشخصية المنفصلة</li>
                                        <li>روابط الكينونة</li>
                                        <li>الفارق بين الكلمات القبطية و اليونانية</li>
                                        <li>أدوات الإشارة للقريب</li>
                                        <li>كلمات للمحادثة</li>
                                        <li>أبانا الذي</li>
                                        <li>الأرقام</li>
                                        <li>الاختصارات</li>
                                        <li>صفات الملكية</li>
                                        <li>أدوات التعريف و التنكير</li>
                                    </ol>
                                </td>
                                <td>
                                    <ol>
                                        <li>مرد إبركسيس القيامة</li>
                                        <li>خين أوشوت</li>
                                        <li>تين أويه إنسوك</li>
                                        <li>الليلويا طواف المزمور الكيهكي</li>
                                        <li>مرد ابركسيس عيد الغطاس</li>
                                        <li>طاي شوري (السنوي)</li>
                                        <li>أيها الابن الوحيد الجنس</li>
                                        <li>شيري ماريا تي أورو</li>
                                        <li>شاري افنوتي</li>
                                        <li>ذكصولوجية الرسل (قبطي)</li>
                                        <li>افلوجيمينوس</li>
                                        <li>الإبركسيس (قبطي)</li>
                                        <li>أنا أعرف</li>
                                        <li>بي أويك</li>
                                        <li>أفريك إتفي (أول ربع)</li>
                                        <li>ذكصولوجية عيد الميلاد</li>
                                        <li>مرد الكاثوليكون (أبتجيك إيفول)</li>
                                        <li>أرباع الناقوس الفرايحي (الخماسين)</li>
                                    </ol>
                                </td>
                            </tr>
                            <tr>
                                <td>الخامس: إعدادي و ثانوي</td>
                                <td>
                                    <ol>
                                        <li>طقس القداس</li>
                                        <li>طقس أسبوع الآلام</li>
                                        <li>طقس تسبحة نصف الليل</li>

                                    </ol>
                                </td>
                                <td>
                                    <ol>
                                        <li>ليه أتعلم قبطي؟</li>
                                        <li>الحروف</li>
                                        <li>الفارق بين الكلمات القبطية و اليونانية</li>
                                        <li>الأرقام</li>
                                        <li>أدوات التعريف و التنكير</li>
                                        <li>الضمائر الشخصية المنفصلة</li>
                                        <li>روابط الكينونة</li>
                                        <li>أدوات الإشارة للقريب</li>
                                        <li>زمن الحاضر الأول</li>
                                        <li>طرق النفي</li>
                                        <li>تكوين الجملة الفعلية</li>
                                        <li>الماضي التام</li>
                                        <li>أدوات ربط المفعول به</li>
                                        <li>الاختصارات</li>
                                        <li>رشم الصليب</li>
                                        <li>كلمات للمحادثة</li>
                                        <li>أبانا الذي</li>
                                    </ol>
                                </td>
                                <td>
                                    <ol>
                                        <li>كي ايبيرتو</li>
                                        <li>نيم غار</li>
                                        <li>مزمور سنجاري الميلاد</li>
                                        <li>تي شوري الحزايني</li>
                                        <li>بي نيشتي</li>
                                        <li>مرد قطع الساعة السادسة من الجمعة العظيمة</li>
                                        <li>مرد إنجيل سبوت و آحاد الصوم الكبير (الطويل)</li>
                                        <li>توليثو</li>
                                        <li>محير القيامة (باشويس إيسوس)</li>
                                        <li>أجيوس الحزايني</li>
                                        <li>كرحمتك يا رب (الطويلة)</li>
                                        <li>البولس (قبطي)</li>
                                        <li>أطاي بارثينوس</li>
                                        <li>أجيوس الفرايحي (القيامة)</li>
                                        <li>مرد إبركسيس عيد الصعود</li>
                                        <li>مرد إبركسيس صوم الرسل</li>
                                        <li>سيموتي</li>
                                    </ol>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
            <!-- End manaheg section -->

            <!-- Start 3an el maktaba section -->
            <section class="tab-pane bg-light card fade p-3" id="pills-about" role="tabpanel"
                aria-labelledby="pills-about-tab">
                <div class="row gx-3 text-large">
                    <div class="col-xs-12 col-sm-6 col-md-4 my-3">
                        <h3 class="text-center">قبطي</h3>
                        <img class="img-rounded img-fluid my-3"
                            src="https://assets.madraset-elshamamsa.com/images/CopticCross.png" alt="">
                        <h5><strong> المراجع</strong></h5>
                        <ul class="list-unstyled">
                            <li class="mt-2"><i class="fas fa-book me-2"></i><a
                                    href="https://assets.madraset-elshamamsa.com/downloads/manhag/References/%D9%85%D9%86%D9%87%D8%AC%20%D8%A7%D9%84%D9%84%D8%BA%D8%A9%20%D8%A7%D9%84%D9%82%D8%A8%D8%B7%D9%8A%D8%A9%20-%20%D8%AD%D8%B6%D8%A7%D9%86%D8%A9%20-%20%D8%A7%D8%A8%D8%AA%D8%AF%D8%A7%D8%A6%D9%8A%20-%20%D8%A7%D9%84%D8%AC%D8%B2%D8%A1%20%D8%A7%D9%84%D8%A3%D9%88%D9%84%20-%20%D9%85%D9%86%20%D8%B4%D9%87%D8%B1%20%D8%AA%D9%88%D8%AA%20%D8%A5%D9%84%D9%8A%20%D8%A3%D9%85%D8%B4%D9%8A%D8%B1%20-%20%D9%85%D9%86%D8%A7%D9%87%D8%AC%20%D8%A7%D9%84%D8%AA%D8%B1%D8%A8%D9%8A%D8%A9%20%D8%A7%D9%84%D9%83%D9%86%D8%B3%D9%8A%D8%A9%20-%20%D8%A7%D9%84%D9%85%D8%AC%D9%85%D8%B9%20%D8%A7%D9%84%D9%85%D9%82%D8%AF%D8%B3%202014%D9%85.pdf">
                                    مناهج التربية الكنيسة - المجمع المقدس (حضانة و ابتدائي - ج1)</a></li>
                            <li class="mt-2"><i class="fas fa-book me-2"></i><a
                                    href="https://assets.madraset-elshamamsa.com/downloads/manhag/References/%D9%85%D9%86%D9%87%D8%AC%20%D9%82%D8%A8%D8%B7%D9%8A%20%D8%AD%D8%B6%D8%A7%D9%86%D8%A9%20%D9%88%D8%A7%D8%A8%D8%AA%D8%AF%D8%A7%D8%A6%D9%8A%20_%D8%A7%D9%84%D8%AC%D8%B2%D8%A1%20%D8%A7%D9%84%D8%AB%D8%A7%D9%86%D9%8A%20-%20%D9%85%D9%86%20%D8%B4%D9%87%D8%B1%20%D8%B7%D9%88%D8%A8%D8%A9%D8%A5%D9%84%D9%8A%20%D8%A8%D8%B1%D9%85%D9%88%D8%AF%D8%A9%20%20-%20%D9%85%D9%86%D8%A7%D9%87%D8%AC%20%D8%A7%D9%84%D8%AA%D8%B1%D8%A8%D9%8A%D8%A9%20%D8%A7%D9%84%D9%83%D9%86%D8%B3%D9%8A%D8%A9%20-%20%D8%A7%D9%84%D9%85%D8%AC%D9%85%D8%B9%20%D8%A7%D9%84%D9%85%D9%82%D8%AF%D8%B3%202014%D9%85.pdf">
                                    مناهج التربية الكنيسة - المجمع المقدس (حضانة و ابتدائي - ج2)</a></li>
                            <li class="mt-2"><i class="fas fa-book me-2"></i><a
                                    href="https://madraset-elshamamsa.com/manhag/coptic/e3dady-1.pdf">
                                    مناهج التربية الكنيسة - المجمع المقدس (إعدادي - ج1)</a></li>
                            <li class="mt-2"><i class="fas fa-book me-2"></i><a
                                    href="https://assets.madraset-elshamamsa.com/downloads/manhag/References/%D9%85%D9%86%D9%87%D8%AC%20%D9%82%D8%A8%D8%B7%D9%8A%20%D8%A5%D8%B9%D8%AF%D8%A7%D8%AF%D9%8A%20_%D8%A7%D9%84%D8%AC%D8%B2%D8%A1%20%D8%A7%D9%84%D8%AB%D8%A7%D9%86%D9%8A%20-%20%D9%85%D9%86%20%D8%B4%D9%87%D8%B1%20%D8%B7%D9%88%D8%A8%D8%A9%D8%A5%D9%84%D9%8A%20%D8%A8%D8%B1%D9%85%D9%88%D8%AF%D8%A9%20%20-%20%D9%85%D9%86%D8%A7%D9%87%D8%AC%20%D8%A7%D9%84%D8%AA%D8%B1%D8%A8%D9%8A%D8%A9%20%D8%A7%D9%84%D9%83%D9%86%D8%B3%D9%8A%D8%A9%20-%20%D8%A7%D9%84%D9%85%D8%AC%D9%85%D8%B9%20%D8%A7%D9%84%D9%85%D9%82%D8%AF%D8%B3%202014%D9%85.pdf">
                                    مناهج التربية الكنيسة - المجمع المقدس (إعدادي - ج2)</a></li>
                        </ul>
                        <h5> <strong>الأساسيات</strong></h5>
                        <ul class="list-unstyled">
                            <li class="mt-2"><i class="fas fa-bookmark me-2"></i><a
                                    href="https://madraset-elshamamsa.com/manhag/coptic/alphabet.jpg">الحروف</a></li>
                        </ul>
                    </div>
                    <div class="col-xs-12 col-sm-6 col-md-4 my-3">
                        <h3 class="text-center">طقس</h3>
                        <img class="img-rounded img-fluid my-3"
                            src="https://assets.madraset-elshamamsa.com/images/articles/Ma3lomaFekra.jpg" alt="">
                        <h5> <strong>المراجع</strong></h5>
                        <ul class="list-unstyled">
                            <li class="mt-2"><i class="fas fa-book me-2"></i><a
                                    href="https://assets.madraset-elshamamsa.com/downloads/manhag/References/%D9%83%D9%86%D9%8A%D8%B3%D8%AA%D9%89%20%D8%A7%D9%84%D8%A7%D8%B1%D8%AB%D9%88%D8%B0%D9%83%D8%B3%D9%8A%D8%A9%20%D9%85%D8%A7%20%D8%A7%D8%AC%D9%85%D9%84%D9%83%20-%20%D8%A7%D9%84%D9%82%D8%B3%20%D8%A8%D9%8A%D8%B4%D9%88%D9%8A%20%D8%AD%D9%84%D9%85%D9%8A.pdf">كنيستي
                                    الأورثذكسية .. ما أجملك (أبونا بيشوي حلمي)</a></li>
                        </ul>
                    </div>
                    <div class="col-xs-12 col-sm-6 col-md-4 my-3">
                        <h3 class="text-center">ألحان</h3>
                        <img class="img-rounded img-fluid my-3"
                            src="https://assets.madraset-elshamamsa.com/images/Al7anMusic.jpg" alt="">
                        <h5> <strong>المراجع</strong></h5>
                        <ul class="list-unstyled">
                            <li class="mt-2"><i class="fas fa-book me-2"></i><a
                                    href="https://assets.madraset-elshamamsa.com/downloads/manhag/References/%D8%A7%D9%84%D8%AE%D9%88%D9%84%D8%A7%D8%AC%D9%8A.pdf">الخولاجي
                                    (الأغنسطس عماد إسحق)</a>
                            </li>
                        </ul>
                        <h5> <strong>مراجع أخرى</strong></h5>
                        <ul class="list-unstyled">
                            <li class="mt-2"><i class="fas fa-search me-2"></i><a
                                    href="https://assets.madraset-elshamamsa.com/downloads/manhag/References/coptichymnody.pdf">كتاب
                                    الألحان القبطية .. روحانيتها و موسيقاها (أستاذ جورج كيرلس)</a></li>
                        </ul>
                    </div>
                </div>
            </section>
            <!-- End 3an el maktaba section -->
        </div>

        <!-- Start Contact Us Section -->
        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/library/v2/cast-fady.webp?v=1" alt="" loading="lazy">
        <?php
        $stringForContactUs = "إيه رأيك في المناهج و طريقة كتابتها؟ هل مناسبة لكل مرحلة عمرية و شيّقة و مفيدة للتعليم؟ ...";
        require $_SERVER['DOCUMENT_ROOT'] . '/common/contact-us-form.php'; ?>
        </div>
        <!-- End Contact Us Section-->

    </main>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <!-- SCRIPTS -->
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js"></script>
</body>

</html>
