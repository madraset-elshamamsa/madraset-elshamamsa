<?php include "php/page-of-the-day-start.php"; ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include 'common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "صفحة اليوم | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "صفحة اليوم"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta name="keywords"
        content="آية اليوم من الكتاب المقدس، سنكسار اليوم طبعة دير السريان، ما يناسب قراءات اليوم في الكنيسة">

    <?php $pageDescription = "موضوع مناسب لكل يوم من صفحات الموقع 💡 ... مع آية و سنكسار اليوم 📅";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>

    <style>
        #postOfTheDay img {
            max-height: 300px;
        }

        #verseOfTheDay img {
            max-height: 400px;
        }

        #seneksarOfTheDay img {
            max-height: 300px;
        }

        @font-face {
            font-family: 'CopticFont';
            src: url('https://assets.madraset-elshamamsa.com/fonts/Avva_Shenouda/Avva_Shenouda.ttf') format('truetype'),
                url('https://assets.madraset-elshamamsa.com/fonts/Avva_Shenouda/avva_shenouda-webfont.woff2') format('woff2'),
                url('https://assets.madraset-elshamamsa.com/fonts/Avva_Shenouda/avva_shenouda-webfont.woff') format('woff');
            /*unicode-range: U+0-10FFFF;*/
        }

        .coptic-text {
            font-family: 'CopticFont';
            direction: ltr;
        }
    </style>
    <link rel="stylesheet" href="/css/coptic-font.css?v=1">

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/general-v2-head.php'; ?>
</head>

<body class="home-v2 lib-v2 gen-v2 lv-all" onload="initializePage();">

    <header>
        <?php include("common/top-navbar.php"); ?>
    </header>

    <main class="gen-day">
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
                <!--
                <p class="alert alert-primary text-center">
                    <i class="fas fa-bell me-2"></i>
                    تحب نبعت لك notification بموضوع اليوم أو الأسبوع على جهازك؟ التفاصيل في
                    <a href="https://madraset-elshamamsa.com/my-notifications.php" target="_blank">الصفحة دي</a>
                </p>
                -->
            </div>
        </section>
        <!-- End title and description -->

        <!-- Start day navbar -->
        <div class="container px-0 mb-3" id="dayNav">
            <!-- Navbar -->
            <nav class="navbar navbar-light bg-light justify-content-between py-0">
                <button class="btn btn-dark bg-dark-blue btn-sm py-1 my-0" onclick="goToOffset(-1);"
                    aria-label="اليوم السابق">
                    <i class="fas fa-chevron-circle-right fa-2x"></i>
                </button>
                <div class="lead fw-bold" id="daySpan">

                </div>
                <button class="btn btn-dark bg-dark-blue btn-sm py-1 my-0" onclick="goToOffset(1);"
                    aria-label="اليوم القادم">
                    <i class="fas fa-chevron-circle-left fa-2x"></i>
                </button>
            </nav>
            <!-- Navbar -->
        </div>
        <!-- End day navbar -->


        <!-- Start post of the day section -->
        <?php
        $topicLibraries = ['La7n' => 'al7an', 'La7nTa2amol' => 'al7an', 'Taqs' => 'taqs', 'A3iad' => 'taqs', 'Coptic' => 'coptic', 'Tari5' => 'tari5', 'Seneksar' => 'tari5', 'BibleSummary' => 'bible', 'Verse' => 'verses', 'Cartoon' => 'cartoon', 'Wa3za' => 'wa3zat', 'Mola5as' => 'kotob', 'GeneralInfo' => 'general', 'AqwalAba2' => 'quotes'];
        ?>
        <section class="container card gen-topic lib-<?php echo $topicLibraries[$postOfTheDayType] ?? 'elearning'; ?>">
            <p>
                <span class="text-nav fw-light h2">موضوع اليوم</span>
                <span class="badge bg-primary-soft h3"><?php echo $badgeText; ?></span>
            </p>
            <?php
            if ($postOfTheDayComment != "")
                echo '
            <div class="row">
                <div class="col-12 col-lg-10 offset-lg-1 mb-3">
                    <p class="lead fw-normal">' . $postOfTheDayComment . '</p>
                </div>
            </div>';
            ?>
            <div id="postOfTheDay">
                <?php
                if ($postOfTheDayType == "La7n") {
                    include("cards/la7nEntry.php");
                } else if ($postOfTheDayType == "La7nTa2amol") {
                    include("cards/la7nTa2amolEntry.php");
                } else if ($postOfTheDayType == "Taqs") {
                    include("cards/taqsEntry.php");
                } else if ($postOfTheDayType == "Coptic") {
                    include("cards/copticEntry.php");
                } else if ($postOfTheDayType == "Tari5") {
                    include("cards/tari5Entry.php");
                } else if ($postOfTheDayType == "BibleSummary") {
                    include("cards/bibleSummaryEntry.php");
                } else if ($postOfTheDayType == "Verse") {
                    include("cards/verseEntry.php");
                } else if ($postOfTheDayType == "Cartoon") {
                    include("cards/cartoonEntry.php");
                } else if ($postOfTheDayType == "Wa3za") {
                    include("cards/wa3zaEntry.php");
                } else if ($postOfTheDayType == "Mola5as") {
                    include("cards/mola5asEntry.php");
                } else if ($postOfTheDayType == "GeneralInfo") {
                    include("cards/generalInfoEntry.php");
                } else if ($postOfTheDayType == "Seneksar") {
                    include("cards/seneksarEntry.php");
                } else if ($postOfTheDayType == "A3iad") {
                    include("cards/a3iadEntry.php");
                } else if ($postOfTheDayType == "AqwalAba2") {
                    include("cards/quoteEntry.php");
                }
                ?>
            </div>
        </section>
        <!-- End post of the day section -->

        <!-- Start Verse of the day section -->
        <?php
        // This section is only needed if the post of the day is not a verse
        if ($postOfTheDayType != "Verse") {
            echo '<section class="container card gen-half lib-verses">
                <h2 class="text-nav fw-light">آية اليوم</h2>
                <div id="verseOfTheDay">
                ';
            include("cards/verseEntry.php");
            echo '
                </div>
                </section>';
        }
        ?>
        <!-- End Verse of the day section -->

        <!-- Start Seneksar of the day section -->
        <?php
        // This section is only needed if the post of the day is not a seneksar
        if ($postOfTheDayType != "Seneksar") {
            echo '<section class="container card gen-half lib-tari5">
                <h2 class="text-nav fw-light">سنكسار اليوم</h2>
                <!--
                <p class="note note-info my-5">
                لا يُقرأ السنكسار في أسبوع الآلام لأن الكنيسة بتركّز على أحداث البسخة
                </p>
                <p class="note note-info my-5">
                لا يُقرأ السنكسار في الخمسين المقدسة بل يُستَبدَل بدورة القيامة لأن الكنيسة تحتفل بقيامة السيد المسيح
                </p>
                -->
                ';
            echo '
                <div id="seneksarOfTheDay">
                ';
            include("cards/seneksarEntry.php");
            echo '
                </div>';
            echo '
                </section>';
        }
        ?>
        <!-- End Seneksar of the day section -->

        <!-- Start question of the day section -->
        <?php
        //if ($neededDate == $todayDate) {
        echo '
                <section class="container card gen-question">
                <h2 class="text-nav fw-light">سؤال اليوم</h2>
                <div>
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <div class="bg-image hover-overlay ripple shadow-1-strong rounded text-center">
                                <img src="https://assets.madraset-elshamamsa.com/images/QuestionImage.jpg" class="img-fluid w-100" alt="">
                                <div class="mask" style="background-color: rgba(251, 251, 251, 0.2)"></div>
                            </div>
                        </div>
                ';
        include 'trophies/questions.html';
        echo '
                <div class="col-md-8 p-3">
                <form action="javascript:checkQuizAnswer();" id="quiz">
                    <div id="QuestionOfTheDay" class="fw-bold indigo-text mb-3">' . $Question . '</div>
                    <div class="form-check my-2">
                        <input type="radio" class="form-check-input" name="question-1-answers" id="answers-1" value="A" checked>
                        <label class="form-check-label" for="answers-1" id="Answer1">' . $Answer1 . '</label>
                    </div>
                    <div class="form-check my-2">
                        <input type="radio" class="form-check-input" name="question-1-answers" id="answers-2" value="B">
                        <label class="form-check-label" for="answers-2" id="Answer2">' . $Answer2 . '</label>
                    </div>
                    <div class="form-check my-2">
                        <input type="radio" class="form-check-input" name="question-1-answers" id="answers-3" value="C">
                        <label class="form-check-label" for="answers-3" id="Answer3">' . $Answer3 . '</label>
                    </div>
                    <div class="form-check mt-2 mb-3">
                        <input type="radio" class="form-check-input" name="question-1-answers" id="answers-4" value="D">
                        <label class="form-check-label" for="answers-4" id="Answer4">' . $Answer4 . '</label>
                    </div>';
        if ($hasAnswered == 1) {
            echo '<div id="answerExplanation" class="text-muted mb-3">' . $Illustration . '</div>';
        } else {
            echo '<div id="answerExplanation" class="text-muted mb-3 d-none">' . $Illustration . '</div>';
        }
        // No active user ==> show answer button
        if ($userLoggedIn == 0) {
            echo '<button type="submit" class="btn btn-dark bg-dark-blue btn-rounded btn-lg btn-block lift-landkit mb-5" id="ourButton">جاوب</button>';
            echo '
                    <div class="alert alert-primary" role="alert">
                        <i class="fas fa-lg fa-user-circle"></i>
                        انت حالياً مش logged in.
                        حافظ على ال score بتاعك
                        <br>
                        لو عندك حساب على الموقع تقدر تعمل
                        <a href="https://madraset-elshamamsa.com/login.php">Log in</a>
                        <br>
                        لو ماعندكش حساب تقدر تعمل
                        <a href="https://madraset-elshamamsa.com/signup.php">Sign up</a>
                        لو عايز
                    </div>';
        }
        // Else, there is a user logged in
        else {
            if ($hasAnswered == 1) {
                echo '<div class="text-primary my-2"><i class="fas fa-info-circle me-2"></i>انت جاوبت سؤال النهاردة</div>';
            } else {
                echo '<button type="submit" class="btn btn-dark bg-dark-blue btn-rounded btn-lg btn-block lift-landkit mb-5" id="ourButton">جاوب</button>';
            }
            if ($countAnswersOfUSer > 0) {
                echo '<div class="text-success my-2"><i class="fas fa-check me-2"></i>انت جاوبت
                        <span id="NbCorrectAnswersDiv">' . $rowQuestion['NumberCorrect'] . '</span>
                        سؤال صح</div>';
            }
        }
        echo '
                                </form>
                            </div>
                        </div>
                </section>
                ';
        //}
        ?>
        <!-- End question of the day section -->

        <!-- Start Contact Us Section -->
        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/home/v2/cast-mina.webp?v=1" alt="" loading="lazy">
        <?php
        $stringForContactUs = "إيه رأيك في الصفحة دي و فكرتها؟ هل هي مفيدة ليك و بتفكّرك بالأحداث اليومية اللي بتحتفل بيها الكنيسة؟ ...";
        include 'common/contact-us-form.php'; ?>
        </div>
        <!-- End Contact Us Section-->


    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <!-- SCRIPTS -->
    <?php include 'common/script-includes.php'; ?>
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/validate-forms.js'); ?>"></script>

    <script>
        var neededDay = <?php echo $neededDay; ?>;
        var neededMonth = <?php echo $neededMonth; ?> - 1;

        var hasAnsweredTheQuestion =
            <?php
            //if ($neededDate == $todayDate)
            echo $hasAnswered;
            //else echo 0;
            ?>;
        var correctAnswer = <?php echo $CorrectAnswer ?>;

        var d = new Date();

        function initializePage() {
            showDate();
            if (hasAnsweredTheQuestion == 1) markCorrectAnswer();
        }

        function searchTable(str) { }

        function showDate() {
            d.setMonth(neededMonth, neededDay);

            options = {
                weekday: 'long',
                month: 'short',
                day: 'numeric',
            };
            document.getElementById("daySpan").innerText = d.toLocaleDateString('ar-EG', options);
        }

        function goToOffset(offsetCount) {
            d.setDate(d.getDate() + offsetCount);
            window.location.href = "https://madraset-elshamamsa.com/page-of-the-day.php?m=" + (d.getMonth() + 1) + "&d=" + d.getDate();
        }

        function markCorrectAnswer() {
            var str1 = 'answers-';
            // Uncheck answer button and radio buttons
            document.getElementById("answers-1").checked = false;
            document.getElementById("answers-2").checked = false;
            document.getElementById("answers-3").checked = false;
            document.getElementById("answers-4").checked = false;
            // Disable answer button and radio buttons
            document.getElementById("answers-1").disabled = true;
            document.getElementById("answers-2").disabled = true;
            document.getElementById("answers-3").disabled = true;
            document.getElementById("answers-4").disabled = true;
            // Get correct answer and mark it
            document.getElementById(str1.concat(correctAnswer)).checked = true;
            document.getElementById(str1.concat(correctAnswer)).disabled = false;
        }

        function checkQuizAnswer() {
            // Disable answer button tp prevent multiple clicks
            document.getElementById("ourButton").disabled = true;

            // Variable to store whether answer is correct or not
            var isAnswerCorrect = 0;

            // In case of correct answer, play clapping audio
            var str1 = 'answers-';
            if (document.getElementById(str1.concat(correctAnswer)).checked) {
                isAnswerCorrect = 1;
                var audio = new Audio("https://assets.madraset-elshamamsa.com/audio/General/applause-01.mp3");
                audio.play();
            }

            // Otherwise (wrong answer)
            else {
                // Play "no" audio
                var audio = new Audio("https://assets.madraset-elshamamsa.com/audio/General/No-SoundBible.com-402355541.mp3");
                audio.play();

                // Mark the wrong answer with red
                if (document.getElementById(str1.concat("1")).checked)
                    document.getElementById("Answer1").classList.add("text-danger");
                else if (document.getElementById(str1.concat("2")).checked)
                    document.getElementById("Answer2").classList.add("text-danger");
                else if (document.getElementById(str1.concat("3")).checked)
                    document.getElementById("Answer3").classList.add("text-danger");
                else if (document.getElementById(str1.concat("4")).checked)
                    document.getElementById("Answer4").classList.add("text-danger");
            }

            // Mark the correct answer with greem
            document.getElementById("Answer" + correctAnswer).classList.add("text-success");
            document.getElementById("Answer" + correctAnswer).classList.add("fw-bold");

            // Show the illustration
            document.getElementById("answerExplanation").classList.remove("d-none");

            // Disable radio buttons
            document.getElementById("answers-1").disabled = true;
            document.getElementById("answers-2").disabled = true;
            document.getElementById("answers-3").disabled = true;
            document.getElementById("answers-4").disabled = true;

            formData = {
                'correct': isAnswerCorrect
            };

            var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function () {
                if (this.readyState == XMLHttpRequest.DONE) {
                    if (this.status === 0 || (this.status >= 200 && this.status < 400)) {
                        responseCode = this.responseText;

                        if (responseCode != -1) // User logged in
                        {
                            document.getElementById('NbCorrectAnswersDiv').innerText = responseCode;
                            if (isAnswerCorrect) {
                                if (responseCode == 1) {
                                    const myModalEl = document.getElementById('questions1')
                                    const modal = new mdb.Modal(myModalEl)
                                    modal.show()
                                } else if (responseCode == 50) {
                                    const myModalEl = document.getElementById('questions2')
                                    const modal = new mdb.Modal(myModalEl)
                                    modal.show()
                                } else if (responseCode == 200) {
                                    const myModalEl = document.getElementById('questions3')
                                    const modal = new mdb.Modal(myModalEl)
                                    modal.show()
                                } else if (responseCode == 500) {
                                    const myModalEl = document.getElementById('questions4')
                                    const modal = new mdb.Modal(myModalEl)
                                    modal.show()
                                } else if (responseCode == 1000) {
                                    const myModalEl = document.getElementById('questions5')
                                    const modal = new mdb.Modal(myModalEl)
                                    modal.show()
                                }
                            }
                        }
                    } else {
                        // TBD: error from server
                    }

                }
            };
            xmlhttp.open("POST", "https://madraset-elshamamsa.com/php/answer-question.php", true);
            xmlhttp.setRequestHeader("Content-type", "application/json")
            xmlhttp.send(JSON.stringify(formData));
        }
    </script>

</body>

</html>