<?php require ("elearning-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "المدرسة الإلكترونية | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";
    
    // For breadcrumb
    $libraryContainer = ""; // Top level of eLearning
    $pageShortTitle = "المدرسة الإلكترونية"; 
    $pageDescription = "اتعلّم مناهج طقس وألحان الكنيسة و لغتها القبطية online من مرحلة حضانة لحد ثانوي.";
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />
    <meta name="keywords" content="تعليم الطقس, تعليم ألحان, تعليم القبطي, المدرسة الإلكترونية, شمامسة">
    <meta name="description" content="<?php echo $pageDescription; ?>">
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/elearning/" />
    <!-- Image -->
    <meta property="og:image" content="https://madraset-elshamamsa.com/apple-touch-icon.png" />

    <link rel="stylesheet" href="https://madraset-elshamamsa.com/elearning/css/elearning.css?v=3" />
</head>

<body>

    <header>
        <?php require ($_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"); ?>
    </header>

    <main>
        <!-- Start breadcrumb -->
        <?php require ($_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->
        <?php include ($_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"); ?>

        <!-- Start Dashboard Hero Section -->
        <section class="container mt-2 mb-4">
            <div class="el-hero py-5 px-3">
                
                <!-- Logged-out state -->
                <div id="el-hero-logged-out" style="display: none;">
                    <div class="fw-light mb-3 h1">أهلاً بك في المدرسة الإلكترونية</div>
                    <p class="lead mb-4"><?php echo $pageDescription; ?></p>
                    <a href="https://madraset-elshamamsa.com/login.php"
                       class="btn btn-light btn-lg text-primary">
                        <i class="fas fa-sign-in-alt ms-2"></i>
                        سجّل دخولك عشان تبدأ
                    </a>
                </div>

                <!-- Logged-in state (hidden by default; hydrated via JS) -->
                <div id="el-hero-logged-in" style="display: none;">
                    <div class="fw-light mb-3 h1">
                        أهلاً بك يا <span id="el-user-name"></span> 👋
                    </div>
                    <p class="lead mb-0" id="el-hero-summary"></p>
                </div>

                <!-- Skeleton Loader -->
                <div id="el-hero-skeleton">
                    <div class="spinner-border text-light" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>

            </div>
        </section>
        <!-- End Dashboard Hero Section -->

        <!-- Start "Continue Learning" Widget (Most Critical Block) -->
        <section class="container mb-5" id="el-resume-section" style="display: none;">
            <div class="card bg-light border-0 shadow-sm">
                <div class="card-body p-4 row align-items-center">
                    <div class="col-12 col-md-3 mb-3 mb-md-0 text-center text-md-end">
                        <img id="el-resume-img" src="" alt="Lesson Thumbnail" class="img-fluid rounded" style="max-height: 120px;" />
                    </div>
                    <div class="col-12 col-md-6 text-center text-md-end">
                        <h2 class="h5 text-primary mb-1">
                            <i class="fas fa-play-circle ms-2"></i>
                            كمّل المنهج من مكان ما وقفت
                        </h2>
                        <h3 class="h4 mb-1" id="el-resume-course"></h3>
                        <p class="text-muted mb-0"><small id="el-resume-school"></small> - <span id="el-resume-lesson"></span></p>
                    </div>
                    <div class="col-12 col-md-3 text-center text-md-start mt-3 mt-md-0">
                        <a id="el-resume-btn" href="#" class="btn btn-primary btn-lg">
                            كمّل الدرس
                            <i class="fas fa-arrow-left me-2 text-white"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        <!-- End "Continue Learning" Widget -->

        <!-- Start Schools Catalog -->
        <section class="container py-3 mb-5">
            <div class="divider-new">
                <h2 class="text-center mx-3 fw-light">المدارس</h2>
            </div>
            
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mt-2">
                <?php foreach ($schools as $school): ?>
                    <div class="col">
                        <?php require "Dashboard/school-card.php"; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        <!-- End Schools Catalog -->

        <!-- Start Contact Us Section -->
        <?php
        $stringForContactUs = "إيه رأيك في نظام المدرسة الإلكترونية؟ هل بيساعدك تتعلّم بصورة أفضل؟ ...";
        require $_SERVER['DOCUMENT_ROOT'] . '/common/contact-us-form.php'; 
        ?>
        <!-- End Contact Us Section-->

    </main>

    <?php require ($_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"); ?>

    <!-- SCRIPTS -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js"></script>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        'use strict';

        const hasCsrf = !!document.querySelector('meta[name="csrf-token"]');

        function clearSkeletons() {
            // Hide hero skeleton
            const heroSkeleton = document.getElementById('el-hero-skeleton');
            if (heroSkeleton) heroSkeleton.style.display = 'none';

            // Clear skeletons from all individual school cards
            document.querySelectorAll('.el-progress-wrap').forEach(function(wrap) {
                if (wrap.querySelector('.el-skeleton__bar')) {
                    wrap.innerHTML = '';
                }
            });
        }

        if (!hasCsrf) {
            document.getElementById('el-hero-logged-out').style.display = 'block';
            clearSkeletons();
            return;
        }

        // Show skeleton while loading
        document.getElementById('el-hero-logged-out').style.display = 'none';
        document.getElementById('el-hero-skeleton').style.display = 'block';

        fetch('/api/index.php/elearning/dashboard', {
            method: 'GET',
            credentials: 'include'
        })
        .then(res => res.ok ? res.json() : Promise.reject(res.status))
        .then(data => {
            clearSkeletons();
            
            if (!data.user_first_name) {
                // If the dynamic API says no user, show logged-out view
                document.getElementById('el-hero-logged-out').style.display = 'block';
                return;
            }

            document.getElementById('el-hero-logged-in').style.display = 'block';
            document.getElementById('el-user-name').textContent = data.user_first_name || '';

            const completed = data.total_completed_lessons || 0;
            const inProg = data.courses_in_progress || 0;
            let summaryText = 'كمّلت ' + completed + ' درس';
            if (inProg > 0) summaryText += ' • ' + inProg + ' كورس عندك';
            document.getElementById('el-hero-summary').textContent = summaryText;

            // Resume widget
            if (data.resume_lesson) {
                const rl = data.resume_lesson;
                document.getElementById('el-resume-school').textContent = rl.school_name || '';
                document.getElementById('el-resume-course').textContent = rl.course_name || '';
                document.getElementById('el-resume-lesson').textContent = rl.lesson_name || '';
                document.getElementById('el-resume-btn').setAttribute('href', rl.lesson_url || '#');
                if (rl.image_url) {
                    const imgEl = document.getElementById('el-resume-img');
                    imgEl.src = rl.image_url;
                    imgEl.alt = rl.lesson_name || '';
                } else {
                    document.getElementById('el-resume-img').style.display = 'none';
                }
                document.getElementById('el-resume-section').style.display = 'block';
            }

            // School progress bars
            const schoolProgress = (data.progress || {}).schools || {};
            Object.entries(schoolProgress).forEach(([schoolId, pct]) => {
                const wrap = document.getElementById('el-school-progress-' + schoolId);
                if (wrap) {
                    wrap.innerHTML = '<div class="el-progress__bar" role="progressbar" aria-valuenow="' + pct + '" aria-valuemin="0" aria-valuemax="100" style="width: ' + pct + '%"></div>';
                }
            });
        })
        .catch(err => {
            console.error('LMS Hydration failed:', err);
            clearSkeletons();
            document.getElementById('el-hero-logged-out').style.display = 'block';
        });
    });
    </script>
</body>

</html>
