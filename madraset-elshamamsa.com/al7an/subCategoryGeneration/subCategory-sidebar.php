<!-- Offcanvas Sidebar -->
<div class="offcanvas offcanvas-start" tabindex="-1" aria-labelledby="pageNavLabel" id="pageNav" data-bs-scroll="true"
    data-bs-backdrop="true" style="width: 260px;">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="pageNavLabel">الألحان</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <nav class="nav flex-column overflow-auto flex-nowrap border">
            <?php
            // For each la7n in $resultAl7an: echo its title and add a link to it
            $i = 1;
            while ($rowEntry = $resultAl7an->fetch_assoc()) {
                echo "<a class='nav-link border-bottom border-primary border-1' id='link-la7n-" . $rowEntry['La7nID']
                    . "' href='#la7n" . $rowEntry['La7nID'] . "' data-bs-dismiss='offcanvas'>"
                    . $i . " - "
                    . $rowEntry['La7nTitle'] .
                    "</a>";
                $i++;
            }
            ?>
        </nav>
    </div>
</div>

<!-- Offcanvas Sidebar -->
<div class="offcanvas offcanvas-end" tabindex="-1" aria-labelledby="pageNavSubCatLabel" id="pageNavSubCat"
    data-bs-scroll="true" data-bs-backdrop="true" style="width: 260px;">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="pageNavSubCatLabel"><a
                href="<?php echo $monasbaUrl; ?>"><?php echo $monasba; ?></a></h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <nav class="nav flex-column overflow-auto flex-nowrap border">
            <?php
            while ($rowEntry = $resultSubCatNav->fetch_assoc()) {
                if ($rowEntry['SubCategory'] == $monasbaSubCategory)
                    echo "<a class='nav-link text-reset border-bottom border-primary border-1' href='#' data-bs-dismiss='offcanvas'>"
                        . $rowEntry['SubCategory'] .
                        "</a>";
                else
                    echo "<a class='nav-link border-bottom border-primary border-1' href='https://madraset-elshamamsa.com/al7an/"
                        . $rowEntry['subCatId'] . ".php'>"
                        . $rowEntry['SubCategory'] .
                        "</a>";
            }
            ?>
        </nav>
    </div>
</div>