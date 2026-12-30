<?php

if ($rowTari5 !== null) {
    $rowEntry = $rowTari5;
    echo '
        <section class="container card av-related">
            <div class="p-2">
                <div class = "d-print-none">
                    <h3 class=""><i class="fas fa-history me-2"></i>عن القديس</h3>';
    include($_SERVER['DOCUMENT_ROOT'] . "/cards/tari5Entry.php");
    echo '       </div>
            </div>
        </section>';
} else if ($rowSeneksar !== null) {
    $seneksarLinkByIdId = $seneksarId;

    echo '
        <section class="container card av-related">
            <div class="p-2">
                <div class = "d-print-none">
                    <h3 class=""><i class="fas fa-history me-2"></i>عن القديس</h3>';
    include($_SERVER['DOCUMENT_ROOT'] . "/cards/seneksarEntry.php");
    echo '       </div>
            </div>
        </section>';
}
