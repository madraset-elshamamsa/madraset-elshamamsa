<?php

if ($rowSeneksar !== null) {    
    $seneksarLinkByIdId = $seneksarId;
    
    echo '<div class = "d-print-none"><h3 class="">
                <i class="fas fa-history me-2"></i>
                سنكسار القديس</h3>';
    include ($_SERVER['DOCUMENT_ROOT'] . "/cards/seneksarEntry.php");
    echo '</div>';
}