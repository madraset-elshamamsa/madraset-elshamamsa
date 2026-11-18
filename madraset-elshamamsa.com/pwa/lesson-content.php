<?php

// These legacy lessons keep their public content in JavaScript literals on R2.
// Read the data without evaluating JavaScript or replaying the online scripts.
function pwa_lesson_data(string $markup, string $variable): array
{
    if (!preg_match('~\b(?:let|const|var)\s+' . preg_quote($variable, '~') . '\s*=\s*(\[)~', $markup, $start, PREG_OFFSET_CAPTURE)) {
        throw new RuntimeException('Public lesson data is missing');
    }
    $offset = $start[1][1];
    $depth = 0;
    $json = '';
    do {
        // Only JSON values, literal object keys, whitespace and comments are
        // accepted. Calls, interpolation and executable expressions fail closed.
        $pattern = '~\G(?:\s+|//[^\r\n]*|/\*[\s\S]*?\*/|"(?:[^"\\\\]|\\\\.)*"|[A-Za-z_$][A-Za-z0-9_$]*|-?\d+(?:\.\d+)?|[\[\]{},:])~';
        if (!preg_match($pattern, $markup, $token, 0, $offset)) {
            throw new RuntimeException('Unsupported public lesson data');
        }
        $value = $token[0];
        $offset += strlen($value);
        if (trim($value) === '' || str_starts_with($value, '//') || str_starts_with($value, '/*')) {
            continue;
        }
        if ($value === '[' || $value === '{') {
            $depth++;
            if ($depth > 32) {
                throw new RuntimeException('Public lesson data is too deeply nested');
            }
        } elseif ($value === ']' || $value === '}') {
            $depth--;
            $json = rtrim($json, ',');
        } elseif (preg_match('/^[A-Za-z_$]/', $value) && !in_array($value, ['true', 'false', 'null'], true)) {
            $value = json_encode($value, JSON_THROW_ON_ERROR);
        }
        $json .= $value;
    } while ($depth > 0 && strlen($json) < 1048576);
    $data = json_decode($json, true, 32, JSON_THROW_ON_ERROR);
    if (!is_array($data) || !$data) {
        throw new RuntimeException('Public lesson data is empty');
    }
    return $data;
}

function pwa_lesson_paragraph(string $html): string
{
    // Lesson values contain links and emphasis as well as plain text.
    $dom = new DOMDocument();
    $safe = preg_replace('~<(script|style)\b[^>]*>[\s\S]*?</\1\s*>~i', '', $html);
    $dom->loadHTML('<?xml encoding="UTF-8"><div>' . $safe . '</div>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
    return $dom->saveHTML($dom->getElementsByTagName('div')->item(0));
}

function pwa_lesson_content(string $markup, string $key): ?string
{
    if ($key === '/articles/Ketab/Afra75amasin.php') {
        require_once __DIR__ . '/seasonal-lesson.php';
        return pwa_holy_fifty_content();
    }
    if ($key === '/articles/Ma3lomat/AdraInBible.php') {
        $categories = pwa_lesson_data($markup, 'categories');
        $summary = pwa_lesson_data($markup, 'summary');
        $html = '<section data-pwa-lesson>';
        foreach ($summary as $category) {
            $html .= '<h2>' . pwa_escape($categories[$category['categoryIndex']]) . '</h2>';
            foreach ($category['entries'] as $entry) {
                $html .= '<details open class="card mb-3" data-pwa-lesson-entry><summary class="card-header">'
                    . pwa_escape($entry['adraTitle']) . '</summary><div class="card-body">';
                if (!empty($entry['imagePath'])) {
                    $html .= '<img class="img-fluid rounded mb-3" src="' . pwa_escape($entry['imagePath'])
                        . '" alt="' . pwa_escape($entry['adraTitle']) . '">';
                }
                foreach ($entry['biblePassages'] ?? [] as $passage) {
                    $html .= '<blockquote>' . pwa_lesson_paragraph($passage['Text']) . '<p>'
                        . pwa_escape($passage['Shahed']) . '</p></blockquote>';
                }
                foreach ($entry['adraExplanation'] ?? [] as $explanation) {
                    $html .= pwa_lesson_paragraph($explanation);
                }
                foreach (['al7an' => 'الألحان', 'taqs' => 'الطقس'] as $field => $label) {
                    if (!empty($entry[$field])) {
                        $html .= '<h3>' . $label . '</h3><ul>';
                        foreach ($entry[$field] as $reference) {
                            $html .= '<li>' . (!empty($reference['url']) ? '<a href="' . pwa_escape($reference['url']) . '">' : '')
                                . pwa_escape($reference['title']) . (!empty($reference['url']) ? '</a>' : '') . '</li>';
                        }
                        $html .= '</ul>';
                    }
                }
                $html .= '</div></details>';
            }
        }
        return $html . '</section>';
    }
    if ($key === '/articles/Ma3lomat/ApostlesPreach.php') {
        $countries = pwa_lesson_data($markup, 'keraza');
        $html = '<section data-pwa-lesson><div id="pwa-apostles-map" class="mb-4"'
            . ' role="img" aria-label="خريطة بلاد كرازة الرسل، وتفاصيلها في الجدول التالي"></div>'
            . '<div class="table-responsive"><table class="table table-bordered"><thead><tr>'
            . '<th scope="col">البلد</th><th scope="col">الرسل والكرازة</th></tr></thead><tbody>';
        foreach ($countries as $country) {
            $html .= '<tr id="pwa-country-' . pwa_escape($country['countryCode']) . '" data-pwa-lesson-entry><th scope="row">'
                . pwa_escape($country['countryName']) . '</th><td><ul>';
            foreach ($country['apostles'] as $apostle) {
                $html .= '<li><strong>' . pwa_escape($apostle['name']) . '</strong>'
                    . (!empty($apostle['link']) ? '<p><a href="' . pwa_escape($apostle['link']) . '">'
                        . pwa_escape($apostle['reference']) . '</a></p>' : '')
                    . pwa_lesson_paragraph($apostle['comment'] ?? '') . '</li>';
            }
            $html .= '</ul></td></tr>';
        }
        return $html . '</tbody></table></div></section>';
    }
    return null;
}

function pwa_adapt_fasting_lesson(DOMDocument $dom, DOMXPath $xpath): void
{
    $timeline = $xpath->query('//*[@id="elsm-timeline-mode"]')->item(0);
    if (!$timeline) {
        throw new RuntimeException('Public fasting lesson timeline is missing');
    }
    $timeline->setAttribute('data-pwa-lesson', '');
    foreach ($xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " elsm-controls ")]'
        . ' | //*[@id="elsm-game-mode" or @id="elsm-list-mode"]') as $unused) {
        $unused->parentNode->removeChild($unused);
    }
    $labels = ['success' => 'صاموا ونجحوا', 'danger' => 'مثال سلبي', 'prophet' => 'نبي أو حكيم', 'special' => 'السيد المسيح'];
    foreach ($xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " elsm-entry ")]') as $entry) {
        $header = $xpath->query('.//*[contains(concat(" ", normalize-space(@class), " "), " elsm-entry-header ")]', $entry)->item(0);
        $body = $xpath->query('.//*[contains(concat(" ", normalize-space(@class), " "), " elsm-entry-content ")]', $entry)->item(0);
        if (!$header || !$body) {
            throw new RuntimeException('Public fasting lesson entry is incomplete');
        }
        foreach ($header->getElementsByTagName('i') as $icon) {
            $icon->parentNode->removeChild($icon);
        }
        $details = $dom->createElement('details');
        $details->setAttribute('open', '');
        $details->setAttribute('class', 'card mb-3');
        $details->setAttribute('data-pwa-lesson-entry', '');
        $summary = $dom->createElement('summary');
        $summary->setAttribute('class', 'card-header');
        $summary->appendChild($dom->createTextNode(trim($header->textContent) . ' · ' . ($labels[$entry->getAttribute('data-type')] ?? '')));
        $details->appendChild($summary);
        $body->setAttribute('class', 'card-body');
        $details->appendChild($body);
        $entry->parentNode->replaceChild($details, $entry);
    }
}
