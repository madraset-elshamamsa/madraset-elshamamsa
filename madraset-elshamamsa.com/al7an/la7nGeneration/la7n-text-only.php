<?php
// Only the authenticated preview controller supplies this document. Public query parameters cannot enable it.
if (isset($contentPreviewDocument)) {
    require_once $_SERVER['DOCUMENT_ROOT'].'/php/content/ContentRenderer.php';
    echo \MadrasetElShamamsa\Content\ContentRenderer::body($contentPreviewDocument);
    return;
}
?>
<?php
// If the data of the la7n is not passed
if (!isset($la7nData))
    // Cannot proceed --> redirect to maktabet el al7an
    echo '<script> location.replace("http://madraset-elshamamsa.com/al7an"); </script>';
?>
<!-- Format:
{
    "la7nCoptic":
    [
        "Tenovw2t `m`fiwt `nte piovwini : nem pe423ri `mmonojen3c : nem pipnevma `mparakl3ton : 5triac `n`omoovcioc"
    ],
    "la7nMo3arrab":
    [
        "تين أوؤشت ام افيوت انتى بي اواؤيني : نيم بيف شيري اممونوجنيس : نبم بي بنفما امباراكليتون : تى ترياس ان اوموسيوس"
    ],
    "la7nArabic":
    [
        "نسجد للآب النور، وابنه الوحيد، والروح المعزي، الثالوث المساوي"
    ],
    "OtherLanguage":
    {
        "Language": "اللحن باليونانية",
        "OtherLanguageText":
        [
            "Other Lang 1"
        ],
        "OtherLanguageMo3arrabText":
        [
            "اللغة التانية"
        ]
    }
}
-->

<!-- Format:
{
    "Hazzat":
    [
        "https://madraset-elshamamsa.com/images/TaiShory1.jpg"
    ],
    "Comments":
    [
        "*ثم يكمل اللحن بطريقة طاي شوري السنوي من أول (إن كاثاروس)"
    ]
}
-->

<?php
$la7nObject = json_decode($la7nData["la7nText"]);
$copticText = $la7nObject->{'la7nCoptic'};
$mo3arrabText = $la7nObject->{'la7nMo3arrab'};
$arabicText = $la7nObject->{'la7nArabic'};
$otherLang = $la7nObject->{'OtherLanguage'};

// Check if la7n is available in both languages or only arabic
if ($copticText != "") {
    if ($otherLang != null) {
        echo '<p class="my-1">بالقبطي:</p>';
    }
    // La7n is available in coptic --> available in all languages
    // Parse, dividing to 3 cols
    echo '<div class="row la7n-verses mx-auto">';
    for ($loopCounter = 0; $loopCounter < sizeof($arabicText); $loopCounter++) {
        if ($arabicText[$loopCounter] != "")
            echo '
                <div class="col-12 col-md text-readable text-al7an mx-0 p-3 p-lg-4 mt-0 mb-3 border rounded rounded-lg la7n-text-arabic text-la7n" style="display:none;">' .
                $arabicText[$loopCounter] . '</div>';
        if ($mo3arrabText[$loopCounter] != "")
            echo '
                <div class="col-12 col-md text-readable text-al7an mx-0 p-3 p-lg-4 mt-0 mb-3 border rounded rounded-lg la7n-text-mo3arrab text-dark-blue" style="display:none;">' .
                $mo3arrabText[$loopCounter] . '</div>';
        if ($copticText[$loopCounter] != "")
            echo '
                <div class="col-12 col-md text-readable text-left coptic-text text-al7an mx-0 p-3 p-lg-4 mt-0 mb-3 border rounded rounded-lg la7n-text-coptic fw-bold" dir="ltr" style="display:none;">' .
                $copticText[$loopCounter] . '</div>';
        echo '<div class="w-100"></div>';
    }
    echo '</div>';
    if ($otherLang != null) {
        $Language = $otherLang->{'Language'};
        echo '<p class="my-1">' . $Language . ':</p>';
        $OtherLanguageText = $otherLang->{'OtherLanguageText'};
        $OtherLanguageMo3arrabText = $otherLang->{'OtherLanguageMo3arrabText'};
        $OtherLanguageArabicText = $otherLang->{'OtherLanguageArabicText'};
        if ($OtherLanguageArabicText != null)
            $OtherArabic = $OtherLanguageArabicText;
        else
            $OtherArabic = $arabicText;
        echo '<div class="row la7n-verses mx-auto">';
        for ($loopCounter = 0; $loopCounter < sizeof($OtherArabic); $loopCounter++) {
            if ($OtherArabic[$loopCounter] != "")
                echo '
                    <div class="col-12 col-md text-readable text-al7an mx-0 p-3 p-lg-4 mt-0 mb-3 border rounded rounded-lg la7n-text-arabic text-la7n" style="display:none;">' .
                    $OtherArabic[$loopCounter] . '</div>';
            if ($OtherLanguageMo3arrabText[$loopCounter] != "")
                echo '
                    <div class="col-12 col-md text-readable text-al7an mx-0 p-3 p-lg-4 mt-0 mb-3 border rounded rounded-lg la7n-text-mo3arrab text-dark-blue" style="display:none;">' .
                    $OtherLanguageMo3arrabText[$loopCounter] . '</div>';
            if ($OtherLanguageText[$loopCounter] != "")
                echo '
                    <div class="col-12 col-md text-readable text-left coptic-text text-al7an mx-0 p-3 p-lg-4 mt-0 mb-3 border rounded rounded-lg la7n-text-coptic fw-bold" dir="ltr" style="display:none;">' .
                    $OtherLanguageText[$loopCounter] . '</div>';
            echo '<div class="w-100"></div>';
        }
        echo '</div>';
    }
}
// Else, la7n is in arabic only
else {
    // Echo la7n text in arabic only
    // Add class never-hidden so that arabic is never hidden
    echo '<div class="row la7n-verses mx-auto">';
    for ($loopCounter = 0; $loopCounter < sizeof($arabicText); $loopCounter++) {
        if ($arabicText[$loopCounter] != "")
            echo '
                <div class="col-12 text-readable text-al7an mx-0 p-3 p-lg-4 mt-0 mb-3 border rounded rounded-lg la7n-text-arabic never-hidden text-la7n" style="display:block;">' .
                $arabicText[$loopCounter] . '</div>';
    }
    echo '</div>';
}

?>