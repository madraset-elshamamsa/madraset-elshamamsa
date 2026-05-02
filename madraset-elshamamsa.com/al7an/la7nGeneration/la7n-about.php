<!-- La7n Card -->
<?php
// If the data of the la7n is not passed
if (!isset($la7nData))
    // Cannot proceed --> redirect to maktabet el al7an
    echo '<script> location.replace("http://madraset-elshamamsa.com/al7an"); </script>';
?>
<!-- Format:
{
    "LoghetElLa7n": "اللحن بيتقال بالقبطي",
    "Byet2alEmta":
    [
        "يُصلى في نهاية رفع بخور باكر وقبل صلوات السواعي واختيار الحمل فى الأيام السنوى ",
        "قبل قراءة سفر الرؤيا فى ليلة أبوغالمسيس يوم سبت الفرح",
        "في طقس تكريس و تدشين الكنائس الجديدة",
        "في طقس تكريس الميرون المقدس"
    ],
    "MeenBey2olElLa7n": "الشمامسة و الشعب",
    "MostawaSo3obetElLa7n": "2",
    "CommentOnMostawaSo3obetElLa7n": "مش كل الناس عارفاه، لكن مش صعب يتحفظ (كهزّات و كلام)"
}
-->

<?php

$cardObject = json_decode($la7nData["la7nCard"]);
$LoghetElLa7n = $cardObject->{'LoghetElLa7n'};
$Byet2alEmta = $cardObject->{'Byet2alEmta'};
$MeenBey2olElLa7n = $cardObject->{'MeenBey2olElLa7n'};
$MostawaSo3obetElLa7n = $la7nData['DifficultyLevel'];
$CommentOnMostawaSo3obetElLa7n = $cardObject->{'CommentOnMostawaSo3obetElLa7n'};

?>
<section class="container bg-white mt-1 mb-2 px-0">
    <div class="accordion mb-3" id="aboutSection">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingAboutSection">
                <button data-mdb-collapse-init class="accordion-button bg-al7an" type="button"
                    data-mdb-toggle="collapse" data-mdb-target="#collapseAboutSection" aria-expanded="true"
                    aria-controls="collapseAboutSection">
                    <i class="fas fa-info me-2"></i>
                    عن اللحن
                </button>
            </h2>
            <div id="collapseAboutSection" class="accordion-collapse collapse show"
                aria-labelledby="headingAboutSection" data-mdb-parent="#aboutSection">
                <div class="accordion-body text-large">
                    <div class="clearfix">
                        <div class="float-md-end col-12 col-md-6 text-center">
                            <?php echo '
                              <img id="la7nImage" data-lazysrc="' . $la7nData["imageURL"] . '" class="img-fluid mx-auto mx-md-2 mb-3 shadow-2" alt="">';
                            ?>
                        </div>
                        <div class="text-readable">
                            <ul class="list-unstyled">
                                <li class="mb-3">
                                    <i class="fas fa-language me-1 text-secondary fa-lg"></i>
                                    <span class="fw-bold">
                                        لغة اللحن:
                                    </span>
                                    <?php echo $LoghetElLa7n; ?>
                                </li>
                                <li class="mb-3">
                                    <i class="fas fa-clock me-1 text-secondary fa-lg"></i>
                                    <span class="fw-bold">
                                        بيتقال امتى؟
                                    </span>
                                    <?php
                                    if (sizeof($Byet2alEmta) == 1)
                                        echo $Byet2alEmta[0];
                                    else {
                                        echo '<ul>';
                                        for ($loopCounter = 0; $loopCounter < sizeof($Byet2alEmta); $loopCounter++)
                                            echo '<li>' . $Byet2alEmta[$loopCounter] . '</li>';
                                        echo '</ul>';
                                    }
                                    ?>
                                </li>
                                <li class="mb-3">
                                    <i class="fas fa-user me-1 text-secondary fa-lg"></i>
                                    <span class="fw-bold">
                                        مين بيقول اللحن؟
                                    </span>
                                    <?php echo $MeenBey2olElLa7n; ?>
                                </li>
                                <li class="mb-3">
                                    <i class="fas fa-star me-1 text-secondary fa-lg"></i>
                                    <span class="fw-bold">
                                        مستوى الصعوبة:
                                    </span>
                                    <?php
                                    require 'la7n-level.php';
                                    echo ' - ' . $CommentOnMostawaSo3obetElLa7n;
                                    ?>
                                </li>
                                <li>
                                    <i class="fas fa-lightbulb me-1 text-secondary fa-lg"></i>
                                    <span class="fw-bold">
                                        تأمل على اللحن:
                                    </span>
                                </li>
                            </ul>
                        </div>
                        <div class="text-large text-readable">
                            <?php echo $la7nData["la7nTa2amol"]; ?>
                        </div>
                    </div>
                    <?php
                    if ($taqsArticleId > 0) //
                    {
                        echo '<div class="row mt-3 bg-light">';
                        while ($rowEntry = $resultRelevantTaqs->fetch_assoc()) {
                            // Display vertical column
                            require($_SERVER['DOCUMENT_ROOT'] . "/cards/taqsEntry.php");
                        }
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>