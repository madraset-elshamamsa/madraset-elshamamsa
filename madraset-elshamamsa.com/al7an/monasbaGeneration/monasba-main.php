<?php
// If the monasba is not passed
if (!isset($monasba))
    // Cannot proceed --> redirect to maktabet el al7an
    echo '<script> location.replace("https://madraset-elshamamsa.com/al7an/"); </script>';
?>
<!-- Start Articles search -->
<div dir='ltr' class="container bg-light card py-5 mb-5">
    <table dir='rtl' class='table-lg w-100' id='articleTable'>
        <thead class="mb-5">
            <tr class='d-none'>
                <td>Shown text</td>
                <td>Tags</td>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($rowEntry = $resultMonasba->fetch_assoc()) {
                echo "<tr><td scope='row' class='border-top border-bottom py-5'>";
                require $_SERVER['DOCUMENT_ROOT'] . "/cards/la7nEntry.php";
                echo "</td>";
                echo "<td class='d-none'>" . phpProcessSearchStr($rowEntry["la7nText"]) . phpProcessSearchStr($rowEntry["SubCategory"]) . phpProcessSearchStr($rowEntry["Keywords"]) . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>
<!-- End Articles search -->