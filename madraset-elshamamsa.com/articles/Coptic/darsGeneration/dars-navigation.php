<?php
if (!isset($resultNavigationCategory))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Tari5Kenisa.php"); </script>';
?>



<div class="container card p-0 d-print-none my-3">
    <div class="accordion mb-3" id="ArticleNavigationSection">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingArticleNavigation">
                <button data-mdb-collapse-init class="accordion-button bg-coptic" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseArticleNavigation" aria-expanded="true" aria-controls="collapseArticleNavigation">
                    <i class="fas fa-graduation-cap me-2"></i>
                    الدرس القادم
                </button>
            </h2>
            <div id="collapseArticleNavigation" class="accordion-collapse collapse show" aria-labelledby="headingArticleNavigation" data-mdb-parent="#ArticleNavigationSection">
                <div class="accordion-body accordion-Navigation">
                    <div class="form-check text-large">
                        <label class="form-check-label" for="dars7efzSelect">
                            اتعلمت الدرس؟
                        </label>
                        <input class="form-check-input" type="checkbox" value="" id="dars7efzSelect" onclick="dars7efzChange();" <?php if ($userExists == 0) echo 'disabled'; ?> />
                    </div>
                    <p class="small">
                        ده معناه إنك هتقدر تستخدمه بعد كده و أنت بتصلي بالقبطي
                        <br>
                        لو كده يبقى يبقى احتفل لأنك عملت حاجة كويسة 🎉
                    </p>
                    <div class="alert d-none my-3 d-flex justify-content-between" role="alert" id="dars-learn-toast">
                        <div id="dars-learn-toast-message">
                        </div>
                    </div>
                    <?php
                    if ($userExists == 0)
                        echo '
                        <p class="text-info text-large">
                        عشان نعرف نسجّل الدروس اللي اتعلمتها، يا ريت تعمل
                        <a href = "https://madraset-elshamamsa.com/login.php">log in</a>
                        لو عندك account
                        ، أو 
                        <a href = "https://madraset-elshamamsa.com/signup.php">sign up</a>
                        لو ماعندكش
                        </p>
                        ';
                    ?>

                    <?php
                    $countNavCategory = mysqli_num_rows($resultNavigationCategory);

                    if ($countNavCategory > 0) // There are similar mola5ast
                    {
                        $rowEntry = $resultNavigationCategory->fetch_assoc();
                        echo "<div class='my-5'>";
                        include($_SERVER['DOCUMENT_ROOT'] . "/cards/copticEntry.php");
                        echo "</div>";
                    }
                    echo '
                        </div>
                    </div>
                </div>
            </div>
        </div>
        ';
                    ?>