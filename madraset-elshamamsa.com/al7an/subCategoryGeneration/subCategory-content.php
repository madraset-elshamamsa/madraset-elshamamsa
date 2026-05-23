<div id="la7n-text-section" class="d-flex flex-column justify-content-center align-items-center">
    <?php
    while ($rowEntry = $resultAl7an2->fetch_assoc()) {
        echo "<div class='col-12 container bg-white my-5 anchor-offset' id='la7n" . $rowEntry['La7nID'] . "'>";
        $la7nId = $rowEntry['La7nID'];
        require $_SERVER['DOCUMENT_ROOT'] . "/al7an/la7nGeneration/generateLa7nForSubCategory.php";
        echo '<a class="btn btn-secondary bg-al7an bg-gradient btn-rounded btn-lg btn-block lift-landkit d-print-none my-5" href="' . $rowEntry["URL"] . '">سماع اللحن و معلومات عنه</a>';
        echo "</div>";
    }
    ?>
</div>