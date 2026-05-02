    <!--Panel 1-->
    <?php

    $bibleSummaryFound = 0;

    // Get raqam el es7a7
    if (preg_match_all('!\d+!', $row['Shahed'], $matches))
        $es7a7Number = $matches[0][0];
    else
        $es7a7Number = 0;

    if ($resultBibleSummary->num_rows > 0) {
        while ($rowTemp = mysqli_fetch_assoc($resultBibleSummary)) {
            $matched = preg_match_all('!\d+!', $rowTemp['Title'], $matches);
            if ($matched == true && sizeof($matches[0]) == 2) {
                if ($es7a7Number >= $matches[0][0] && $es7a7Number <= $matches[0][1]) {
                    $rowEntry = $rowTemp;
                    $bibleSummaryFound = 1;
                    break;
                }
            } else {
                $rowEntry = $rowTemp;
                $bibleSummaryFound = 1;
                break;
            }
        }

        //$rowEntry = $resultBibleSummary->fetch_assoc();
        if ($bibleSummaryFound == 1) {

            echo '<div class = "d-print-none"><h3 class="">
                <i class="fas fa-bible me-2"></i>
                ملخص السفر</h3>';
            include("cards/bibleSummaryEntry.php");
            echo '</div>';
        }
    }
    ?>