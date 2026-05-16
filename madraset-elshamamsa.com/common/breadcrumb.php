<div class="container px-0 d-print-none" id="breadcrumb">
    <nav class="navbar navbar-expand-lg navbar-light bg-light px-2">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="https://madraset-elshamamsa.com/" aria-label="الصفحة الرئيسية">
                        <i class="fas fa-home"></i>
                        <span class="d-none d-sm-inline ms-1">الصفحة الرئيسية</span>
                    </a>
                </li>
                <?php
                if ($libraryContainer != "") {
                    if ($libraryContainer == "BibleSummary") {
                        $secondLevelIcon = "book-reader";
                        $secondLevelStr = "ملخص الكتاب المقدس";
                        $secondLevelURL = "https://madraset-elshamamsa.com/articles/html/bibleSummary.php";
                    } else if ($libraryContainer == "Cartoon") {
                        $secondLevelIcon = "video";
                        $secondLevelStr = "كارتون الكتاب المقدس";
                        $secondLevelURL = "https://madraset-elshamamsa.com/articles/html/Cartoon.php";
                    } else if ($libraryContainer == "Al7an") {
                        $secondLevelIcon = "music";
                        $secondLevelStr = "مكتبة الألحان";
                        $secondLevelURL = "https://madraset-elshamamsa.com/al7an";
                    } else if ($libraryContainer == "Taqs") {
                        $secondLevelIcon = "list-ul";
                        $secondLevelStr = "طقس";
                        $secondLevelURL = "https://madraset-elshamamsa.com/articles/html/Taqs.php";
                    } else if ($libraryContainer == "General") {
                        $secondLevelIcon = "glasses";
                        $secondLevelStr = "معلومات عامة";
                        $secondLevelURL = "https://madraset-elshamamsa.com/articles/html/General.php";
                    } else if ($libraryContainer == "Wa3zat") {
                        $secondLevelIcon = "microphone";
                        $secondLevelStr = "وعظات";
                        $secondLevelURL = "https://madraset-elshamamsa.com/articles/html/Wa3zat.php";
                    } else if ($libraryContainer == "Mola5asat") {
                        $secondLevelIcon = "book";
                        $secondLevelStr = "كتب و مقالات";
                        $secondLevelURL = "https://madraset-elshamamsa.com/articles/html/Mola5asat.php";
                    } else if ($libraryContainer == "Al7anTa2amolat") {
                        $secondLevelIcon = "lightbulb";
                        $secondLevelStr = "تأملات في الألحان";
                        $secondLevelURL = "https://madraset-elshamamsa.com/articles/html/Al7an.php";
                    } else if ($libraryContainer == "Tari5Kenisa") {
                        $secondLevelIcon = "history";
                        $secondLevelStr = "تاريخ كنيسة";
                        $secondLevelURL = "https://madraset-elshamamsa.com/articles/html/Tari5Kenisa.php";
                    } else if ($libraryContainer == "Verses") {
                        $secondLevelIcon = "praying-hands";
                        $secondLevelStr = "تأملات على الآيات";
                        $secondLevelURL = "https://madraset-elshamamsa.com/verseOfTheDay.php";
                    } else if ($libraryContainer == "Coptic") {
                        $secondLevelIcon = "key";
                        $secondLevelStr = "قبطي";
                        $secondLevelURL = "https://madraset-elshamamsa.com/articles/html/Coptic.php";
                    } else if ($libraryContainer == "Quotes") {
                        $secondLevelIcon = "quote-right";
                        $secondLevelStr = "أقوال آباء";
                        $secondLevelURL = "http://madraset-elshamamsa.com/articles/html/AqwalAba2.php";
                    } else if ($libraryContainer == "Elearning") {
                        $secondLevelIcon = "chalkboard-user";
                        $secondLevelStr = "Elearning";
                        $secondLevelURL = "https://madraset-elshamamsa.com/elearning/";
                    }
                    echo '
                    <li class="breadcrumb-item">
                        <a href="' . $secondLevelURL . '" aria-label="' . $secondLevelStr . '">
                            <i class="fas fa-' . $secondLevelIcon . '"></i>
                            <span class="d-none d-sm-inline ms-1">' . $secondLevelStr . '</span>
                        </a>
                    </li>';
                }
                ?>
                <li class="breadcrumb-item active" aria-current="page">
                    <i class="fas fa-file"></i>
                    <span class="ms-1">
                        <?php echo esc($pageShortTitle); ?>
                    </span>
                </li>
            </ol>
        </nav>
    </nav>
</div>