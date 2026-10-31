<?php
require_once __DIR__ . '/../shared/local-search/LocalSearch.php';

/** Local library metadata; retain field boundaries when concatenating table cells. */
function phpLocalSearchText($value)
{
    return ' ' . LocalSearch::normalize(html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8')) . ' ';
}

// Legacy database/index spelling: keep stable for php/search-page.php.
function phpProcessSearchStr($inputStr)
{
    /* https://www.asalhi.info/paper10.pdf Table III */
    
    $outputStr = $inputStr;

    // Group 1
    $outputStr = str_replace('ص','س',$outputStr);
    $outputStr = str_replace('ش','س',$outputStr);
    $outputStr = str_replace('ض','د',$outputStr);

    // Group 2
    $outputStr = str_replace('ظ','ط',$outputStr);

    // Group 3
    $outputStr = str_replace('غ','ع',$outputStr);

    // Group 4
    $outputStr = str_replace('ق','ك',$outputStr);

    // Group 5
    $outputStr = str_replace('ذ','د',$outputStr);
    $outputStr = str_replace('ز','د',$outputStr);

    // Group 6
    $outputStr = str_replace('أ','ا',$outputStr);
    $outputStr = str_replace('آ','ا',$outputStr);
    $outputStr = str_replace('إ','ا',$outputStr);

    // Group 7
    $outputStr = str_replace('ئ','ء',$outputStr);

    // Group 8
    $outputStr = str_replace('ة','ه',$outputStr);

    // Group 9
    $outputStr = str_replace('ث','ت',$outputStr);
    $outputStr = str_replace('ط','ت',$outputStr);
    
    // Group 11
    $outputStr = str_replace('ح','ج',$outputStr);
    $outputStr = str_replace('خ','ج',$outputStr);

    // Group 13
    $outputStr = str_replace('ؤ','و',$outputStr);

    // Group 15
    $outputStr = str_replace('ى','ي',$outputStr);

    return $outputStr;
}

?>
