<?php
        echo '<div class="row align-items-center">
            <div class="col-md-4 mb-4">
                <div class="rounded text-center">
                    <img src="'.$rowEntry["ImageURL"].'" class="img-fluid" alt="">
                </div>
            </div>
            <div class="col-md-8">';
                echo'
                <h6><a class="teal-text fw-bold" onclick="searchTable(\''.$rowEntry["Category"].'\');"><i class="fas fa-tag me-2"></i>'.$rowEntry["Category"].'</a></h6>
                <h4 class="mb-4 font-weight-bold">'.$rowEntry["Title"].'</h4>
                <p class="lead fw-normal">'.$rowEntry["Summary"].'</p>
                <a class="btn btn-dark bg-dark-blue btn-rounded btn-lg btn-block lift-landkit" href="'.$rowEntry["URL"].'">التفاصيل</a>
            </div>
        </div>';
?>