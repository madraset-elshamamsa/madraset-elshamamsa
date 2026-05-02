<?php
    // If the data of the wa3za is not passed
    if (!isset($cartoonData))
        // Cannot proceed --> redirect to maktabet el wa3zat
        echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Cartoon.php"); </script>';
?>
<?php
    echo '
    <div id="cartoonVideo" class="ratio ratio-16x9 d-print-none container my-5 video-container">
    <iframe
        src="' . $cartoonData["VideoURL"] . '"
        title="'.$cartoonData["CartoonTitle"].'"
        allowfullscreen
    ></iframe>
    </div>
    ';
?>