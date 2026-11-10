<?php
// If the monasba is not passed
if (!isset($monasba))
    // Cannot proceed --> redirect to maktabet el al7an
    echo '<script> location.replace("https://madraset-elshamamsa.com/al7an/"); </script>';
?>
<section class="container mt-3">
    <?php
    require_once __DIR__ . '/../php/library-search-record.php';
    $librarySearchCopticKeyboard = true;
    require $_SERVER['DOCUMENT_ROOT'] . '/common/library-search.php';
    ?>
    <div data-article-library-browse="لحن" data-coptic-search dir="ltr" class="card p-3 mb-5">
        <table dir="rtl" class="table-lg w-100" id="articleTable">
            <thead class="d-none">
                <tr><th>اللحن</th></tr>
            </thead>
            <tbody>
                <?php
                while ($rowEntry = $resultMonasba->fetch_assoc()) {
                    $record = hymnLibrarySearchRecord($rowEntry);
                    $record['keywords'] = trim(($record['keywords'] ?? '') . ' ' . ($rowEntry['SubCategory'] ?? ''));
                    $searchRecord = $encodeLibrarySearchRecord($record);
                    echo '<tr data-library-record="' . $searchRecord . '"><td class="border-top border-bottom py-4">';
                    require $_SERVER['DOCUMENT_ROOT'] . '/cards/la7nEntry.php';
                    echo '</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</section>
