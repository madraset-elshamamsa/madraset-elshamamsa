<?php
if (!isset($articleId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Taqs.php"); </script>';
?>
<!-- Format:
{
  "Media":
    {
      "URL": "",
      "Description": "القداس الحبشي (بداية من صلاة الصُلح) تسجيل لأبونا المتنيّح استفانوس رزق",
	  "Type": "audio"
    }
}
-->

<?php


if ($articleData["Media"] != null) {
    $mediaObject = json_decode($articleData["Media"]);
    $mediaField = $mediaObject->{'Media'};

    echo '
    <div class="container bg-light d-print-none my-5">
        <div class="mx-auto">
    ';

    if ($mediaField->{"Type"} == "audio") {
        echo '
            <p class="my-1"><i class="fas fa-microphone me-2 text-muted"></i>' .
            $mediaField->{'Description'}. '
            </p>
            <div class="media-body col-10 col-md-11 mt-2">
                <audio controls class="w-100 la7n-audio">
                    <source src="' . $mediaField->{'URL'} .'" type="audio/mpeg">
                </audio>
            </div>
        ';
    }

    echo '
        </div>
    </div>';
}
?>