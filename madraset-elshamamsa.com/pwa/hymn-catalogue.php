<?php

function pwa_hymn_subcategories(?string $occasion = null, ?int $id = null): array
{
    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/db.php';
    $statement = db()->getConnection()->prepare(
        'SELECT s.* FROM Al7anSubcategories s WHERE (? IS NULL OR s.Monasba = ?)
         AND (? IS NULL OR s.subCatId = ?) AND EXISTS
         (SELECT 1 FROM Al7an a WHERE a.Monasba = s.Monasba AND a.SubCategory = s.SubCategory AND a.toPublish = 1)
         ORDER BY s.OrderOfSubCat, s.subCatId'
    );
    $statement->execute([$occasion, $occasion, $id, $id]);
    return $statement->fetchAll();
}

function pwa_hymn_group_navigation(string $occasion): string
{
    $html = '<nav aria-label="مجموعات الألحان"><ul class="nav nav-pills">';
    foreach (pwa_hymn_subcategories($occasion) as $category) {
        $path = '/al7an/' . (int) $category['subCatId'] . '.php';
        if (is_file(dirname(__DIR__) . $path)) {
            $html .= '<li class="nav-item"><a class="nav-link" href="' . $path . '">'
                . pwa_escape($category['SubCategory']) . '</a></li>';
        }
    }
    return $html . '</ul></nav>';
}

function pwa_hymn_subcategory(int $id, string $key, array &$assets): array
{
    $category = pwa_hymn_subcategories(null, $id)[0] ?? null;
    if (!$category) {
        throw new RuntimeException('Published hymn group missing');
    }
    $statement = db()->getConnection()->prepare(
        'SELECT * FROM Al7an WHERE Monasba = ? AND SubCategory = ? AND toPublish = 1 ORDER BY OrderInSubCategory, La7nID'
    );
    $statement->execute([$category['Monasba'], $category['SubCategory']]);
    $hymns = $statement->fetchAll();
    $title = $category['SubCategory'];
    $html = '<main><h1>' . pwa_escape($title) . '</h1><p>' . pwa_escape($category['Monasba']) . '</p>';
    $occasionPath = array_search($category['Monasba'], PWA_HYMN_CATALOGUES, true);
    if ($occasionPath !== false) {
        $html .= '<p><a href="' . pwa_escape($occasionPath) . '">ألحان ' . pwa_escape($category['Monasba']) . '</a></p>';
    }
    $html .= pwa_hymn_group_navigation($category['Monasba']) . '<nav aria-label="ألحان المجموعة"><ul>';
    foreach ($hymns as $hymn) {
        $html .= '<li><a href="#la7n' . (int) $hymn['La7nID'] . '">' . pwa_escape($hymn['La7nTitle']) . '</a></li>';
    }
    $html .= '</ul></nav>';
    foreach ($hymns as $la7nData) {
        $html .= '<section id="la7n' . (int) $la7nData['La7nID'] . '"><h2>' . pwa_escape($la7nData['La7nTitle']) . '</h2>';
        ob_start();
        try {
            require dirname(__DIR__) . '/al7an/la7nGeneration/la7n-text-only.php';
            $html .= ob_get_contents();
        } finally {
            ob_end_clean();
        }
        $html .= '<p><a href="' . pwa_escape($la7nData['URL']) . '">سماع اللحن و معلومات عنه</a></p></section>';
    }
    return pwa_project_document('<title>' . pwa_escape($title) . '</title>' . $html . '</main>', $key, '', 'reading', $assets);
}

function pwa_hymn_catalogue(string $key): array
{
    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/db.php';
    $occasion = PWA_HYMN_CATALOGUES[$key];
    $title = $occasion ?? 'اتعلم ألحان';
    $statement = db()->getConnection()->prepare(
        'SELECT La7nTitle, URL, Monasba, SubCategory, DifficultyLevel FROM Al7an
         WHERE toPublish = 1 AND (? IS NULL OR Monasba = ?)'
        . ($occasion === null ? ' ORDER BY DifficultyLevel, Monasba, SubCategory, OrderInSubCategory, La7nID'
            : ' ORDER BY SubCategory, OrderInSubCategory, La7nID')
    );
    $statement->execute([$occasion, $occasion]);
    $html = '<section data-pwa-lesson><h1>' . pwa_escape($title) . '</h1>'
        . '<p>تشغيل التسجيلات، متابعة الحفظ والإحصائيات الشخصية تحتاج إلى اتصال بالإنترنت.</p>';
    if ($occasion === null) {
        $html .= '<nav aria-label="المناسبات"><ul>';
        foreach (PWA_HYMN_CATALOGUES as $path => $label) {
            if ($label !== null) {
                $html .= '<li><a href="' . pwa_escape($path) . '">' . pwa_escape($label) . '</a></li>';
            }
        }
        $html .= '</ul></nav>';
    } else {
        $html .= pwa_hymn_group_navigation($occasion);
    }
    $group = null;
    foreach ($statement->fetchAll() as $hymn) {
        $path = pwa_link($hymn['URL'], $key);
        // Only published, first-party hymn readers belong in this public list.
        if (!$path || !str_starts_with($path, '/al7an/php/')) {
            continue;
        }
        $heading = ($occasion === null ? 'المستوى ' . $hymn['DifficultyLevel'] . ' · ' . $hymn['Monasba'] . ' · ' : '')
            . ($hymn['SubCategory'] ?: $title);
        if ($group !== $heading) {
            $html .= ($group !== null ? '</ul></section>' : '') . '<section class="mb-4"><h2>'
                . pwa_escape($heading) . '</h2><ul class="list-group">';
            $group = $heading;
        }
        $html .= '<li class="list-group-item" data-pwa-lesson-entry><a href="' . pwa_escape($path) . '">'
            . pwa_escape($hymn['La7nTitle']) . '</a></li>';
    }
    $html .= $group !== null ? '</ul></section>' : '<p>لا توجد ألحان منشورة لهذه المناسبة.</p>';
    return [$title, $html . '</section>'];
}
