<?php
// If the data of the wa3za is not passed
if (!isset($cartoonData))
    // Cannot proceed --> redirect to maktabet el wa3zat
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Cartoon.php"); </script>';
?>
<!-- Format:
{
    "Shahed": "",
    "Verses":
    [
        "",
        ""
    ]
}
-->

<?php
$bibleObject = json_decode($cartoonData["BibleText"]);
if ($bibleObject != null) {
    echo '
        <div class="container card p-0">
            <div class="accordion mb-3" id="BibleSection">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingSefrBible">
                        <button data-mdb-collapse-init class="accordion-button bg-cartoon-dark" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseSefrBible" aria-expanded="true" aria-controls="collapseSefrBible">
                            <i class="fas fa-bible me-2"></i>
                            من الكتاب المقدس
                        </button>
                    </h2>
                    <div id="collapseSefrBible" class="accordion-collapse collapse show" aria-labelledby="headingSefrBible" data-mdb-parent="#BibleSection">
                        <div class="accordion-body row gx-0">
                            <div class="col-12 col-md-10 offset-md-1 cartoon-bible">
                                <blockquote class="blockquote mx-3">
                                <span class="badge bg-wa3za">' . $bibleObject->{'Shahed'} . '</span>';
    $versesArray = $bibleObject->{'Verses'};
    for ($i = 0; $i < sizeof($versesArray); $i++) {
        if ($i % 2 == 0)
            echo '
                                        <p class="mb-0">' . $versesArray[$i] . '</p>';
        else
            echo '
                                        <p class="text-wa3za mb-0">' . $versesArray[$i] . '</p>';
    }
    echo '
                                </blockquote>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>';
}
?>