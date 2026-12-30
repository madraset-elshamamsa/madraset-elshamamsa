<?php
    // If the data of the wa3za is not passed
    if (!isset($cartoonData))
        // Cannot proceed --> redirect to maktabet el wa3zat
        echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Cartoon.php"); </script>';
?>
<?php
    echo '
    <div class="av-cinema d-print-none">
    <div id="cartoonVideo" class="ratio ratio-16x9 video-container">
    <iframe
        src="' . $cartoonData["VideoURL"] . '"
        title="'.$cartoonData["CartoonTitle"].'"
        allowfullscreen
    ></iframe>
    </div>
    </div>
    ';
?>