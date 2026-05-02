<?php
if (!isset($cartoonData))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Cartoon.php"); </script>';
?>

<?php
$countNav = mysqli_num_rows($resultNavigation);

if ($countNav > 0) // There are similar cartoons
{
    echo '
        <div class="container card p-0 d-print-none">
            <div class="accordion mb-3" id="CartoonNavigationSection">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingCartoonNavigation">
                        <button data-mdb-collapse-init class="accordion-button bg-cartoon-dark" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseCartoonNavigation" aria-expanded="true" aria-controls="collapseCartoonNavigation">
                            <i class="fas fa-gift me-2"></i>
                            كارتون تاني
                        </button>
                    </h2>
                    <div id="collapseCartoonNavigation" class="accordion-collapse collapse show" aria-labelledby="headingCartoonNavigation" data-mdb-parent="#CartoonNavigationSection">
                        <div class="accordion-body accordion-Navigation">
            ';

    echo '<div class="row row-cols-1 row-cols-md-3 gx-0 card-group">';
    $i = 0;
    while ($rowEntry = $resultNavigation->fetch_assoc()) {
        // Display vertical column
        require($_SERVER['DOCUMENT_ROOT'] . "/cards/cartoon-nav-entry.php");

        $i++;
        if ($i == 3)
            break;
    }
    echo '</div>';
    echo '
                        </div>
                    </div>
                </div>
            </div>
        </div>
        ';
}

if ($countBibleResult > 0) //
{
    echo '
        <div class="container card p-0 d-print-none">
            <div class="accordion mb-3" id="SummaryNavigationSection">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingSummaryNavigation">
                        <button data-mdb-collapse-init class="accordion-button bg-cartoon-dark" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseSummaryNavigation" aria-expanded="true" aria-controls="collapseSummaryNavigation">
                            <i class="fas fa-book-reader me-2"></i>
                            من الكتاب المقدس
                        </button>
                    </h2>
                    <div id="collapseSummaryNavigation" class="accordion-collapse collapse show" aria-labelledby="headingSummaryNavigation" data-mdb-parent="#SummaryNavigationSection">
                        <div class="accordion-body accordion-Navigation">
            ';

    echo '<div class="row">';
    $rowEntry = $resultRelevantBible->fetch_assoc();
    // Display vertical column
    require($_SERVER['DOCUMENT_ROOT'] . "/cards/bibleSummaryEntry.php");
    echo '</div>';
    echo '
                        </div>
                    </div>
                </div>
            </div>
        </div>
        ';
}
?>