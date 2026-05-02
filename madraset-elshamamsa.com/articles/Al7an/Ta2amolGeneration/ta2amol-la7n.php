<?php
if ($articleData["La7nID"] > 0) {
    $rowEntry = $la7nData;
    echo '
    <section class="container bg-light card my-2 py-3 mb-5 bg-light">
        <div class="p-2">
            <div class="d-print-none">
                <h3 class=""><i class="fas fa-music me-2"></i>سماع اللحن</h3>';
    require($_SERVER['DOCUMENT_ROOT'] . '/cards/la7nEntry.php');
    echo '  </div>
        </div>
    </section>';
}
?>