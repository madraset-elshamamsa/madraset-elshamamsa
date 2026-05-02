<?php
$countNavCategory = mysqli_num_rows($resultNavigationCategory);

if ($countNavCategory > 0) // There are similar mola5ast
{
    echo '<div class = "d-print-none">';
    echo '<h3 class=""><i class="fas fa-gift me-2"></i>آيات تانية فيها ' . $cat . '</h3>';

    echo '<div class="card-group mb-3">';
    $i = 0;
    while ($rowEntry = $resultNavigationCategory->fetch_assoc()) {
        // Display vertical column
        require($_SERVER['DOCUMENT_ROOT'] . "/cards/verse-nav-entry.php");
        $i++;
        if ($i == 3) break;
    }
    echo '</div>';
    if ($countNavCategory > 3) // There are similar mola5ast
    {
        echo '<a class="btn btn-secondary btn-rounded btn-lg btn-block lift-landkit ripple-surface" href="https://madraset-elshamamsa.com/verseOfTheDay.php?q=' . $cat . '">آيات تانية</a>';
    }
    echo '</div>';
}
