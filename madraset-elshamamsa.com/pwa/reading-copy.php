<?php

const PWA_SITE = 'https://madraset-elshamamsa.com';
const PWA_ASSET_HOST = 'https://assets.madraset-elshamamsa.com';
const PWA_LEGACY_FONT = PWA_ASSET_HOST . '/fonts/Avva_Shenouda/avva_shenouda-webfont.woff2';
const PWA_COPTIC_FONT = '/fonts/avva-shenouda-unicode.woff2';
const PWA_UNICODE_FONT = PWA_ASSET_HOST . '/content/elearning/assets/0b7d07dda59ad6aec0cdf6c817387e07ddd63f34e6de195fb578642aa64d5e73.ttf';

const PWA_MAP_ROOT = 'https://cdn.jsdelivr.net/npm/jsvectormap@1.7.0/dist/';

require_once __DIR__ . '/lesson-content.php';

function pwa_escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function pwa_versioned_script(string $path): string
{
    $revision = hash_file('sha256', dirname(__DIR__) . $path);
    $versioned = '/pwa/versioned/' . basename($path, '.js') . '.' . $revision . '.js';
    return is_file(dirname(__DIR__) . $versioned) ? $versioned : $path . '?v=' . $revision;
}

function pwa_lesson_script(): string
{
    return pwa_versioned_script('/pwa/lesson.js');
}

function pwa_client_script(): string
{
    return pwa_versioned_script('/pwa/client.js');
}

function pwa_history_script(): string
{
    return pwa_versioned_script('/js/recent-history.js');
}

function pwa_link(string $value, string $key): ?string
{
    $value = trim($value);
    if ($value === '' || preg_match('/[\x00-\x20\\\\]/', $value) || str_starts_with($value, '//')) {
        return null;
    }
    if (preg_match('~^https?://madraset-elshamamsa\.com(/.*)?$~iD', $value, $matches)) {
        return '/' . ltrim($matches[1] ?? '/', '/');
    }
    $parts = parse_url($value);
    if (isset($parts['host']) && !isset($parts['user']) && !isset($parts['pass']) &&
        in_array($parts['scheme'] ?? '', ['http', 'https'], true) &&
        strtolower($parts['host'] . (isset($parts['port']) ? ':' . $parts['port'] : '')) === strtolower($_SERVER['HTTP_HOST'] ?? '')) {
        return ($parts['path'] ?? '/') . (isset($parts['query']) ? '?' . $parts['query'] : '')
            . (isset($parts['fragment']) ? '#' . $parts['fragment'] : '');
    }
    if ($value[0] === '#' || $value[0] === '/') {
        return $value;
    }
    if ($value[0] === '?') {
        return explode('?', $key, 2)[0] . $value;
    }
    if (filter_var($value, FILTER_VALIDATE_URL) && str_starts_with($value, 'https://')) {
        return $value;
    }
    if (!str_contains($value, ':')) {
        $path = explode('?', $key, 2)[0];
        return substr($path, 0, strrpos($path, '/') + 1) . $value;
    }
    return null;
}

function pwa_project(DOMNode $node, string $key, array &$assets, bool $illustrate): string
{
    if ($node instanceof DOMText) {
        return pwa_escape($node->nodeValue);
    }
    if (!($node instanceof DOMElement)) {
        return '';
    }
    if ($node->getAttribute('id') === 'la7n-global-player') {
        return '<p><small>تشغيل التسجيلات يتطلب اتصال بالإنترنت</small></p>';
    }
    if ($node->getAttribute('id') === 'chatbot' || $node->hasAttribute('data-library-search') ||
        $node->hasAttribute('data-article-search-shortcut')) {
        return '';
    }
    $name = strtolower($node->tagName);
    $classes = preg_split('/\s+/', trim($node->getAttribute('class')), -1, PREG_SPLIT_NO_EMPTY);
    if ($name === 'button' && in_array('accordion-button', $classes, true)) {
        return pwa_escape(trim($node->textContent));
    }
    if (in_array($name, ['script', 'style', 'form', 'button', 'input', 'select', 'textarea', 'iframe', 'svg',
        'audio', 'video', 'embed', 'object', 'template', 'noscript', 'dialog', 'canvas'], true)
        || preg_match('/(?:^|\s)(?:modal|d-print-none|visually-hidden)(?:\s|$)/', $node->getAttribute('class'))
        || $node->hasAttribute('hidden') || $node->getAttribute('aria-hidden') === 'true') {
        return '';
    }

    $attributes = '';
    foreach (['id', 'dir', 'lang', 'colspan', 'rowspan', 'scope', 'datetime', 'data-pwa-lesson', 'data-pwa-lesson-entry'] as $attribute) {
        if ($node->hasAttribute($attribute)) {
            $attributes .= ' ' . $attribute . '="' . pwa_escape($node->getAttribute($attribute)) . '"';
        }
    }
    $presentation = array_values(preg_grep('/^(?:container(?:-fluid)?|row|col(?:-(?:sm|md|lg|xl))?(?:-\d{1,2})?'
        . '|card(?:-body|-title|-text|-header)?|list-group(?:-item|-flush|-light)?|lead|table(?:-striped|-bordered|-responsive)?'
        . '|text-(?:center|start|end|secondary|muted|break)|fw-(?:light|normal|bold|semibold)'
        . '|accordion(?:-body|-item|-header)?|nav(?:-item|-link|-pills|-tabs)?|btn(?:-sm|-outline-primary)?'
        . '|img-fluid|w-100|d-flex|flex-wrap|align-items-center|justify-content-(?:center|between)'
        . '|[mp][trblxyse]?-(?:0|1|2|3|4|5)|m[trblxyse]?-auto|g(?:ap)?-[0-5]|rounded|border)$/D', $classes));
    if ($name === 'details' && $node->hasAttribute('open')) {
        $attributes .= ' open';
    }
    if (array_intersect(['coptic-text', 'la7n-text-coptic'], $classes)) {
        $presentation[] = 'pwa-legacy-coptic';
        $assets[PWA_LEGACY_FONT] = 'font';
        $assets[PWA_COPTIC_FONT] = 'font';
    } elseif ($node->getAttribute('lang') === 'cop' || array_intersect(['el-coptic', 'el-writing__cop'], $classes)) {
        $presentation[] = 'pwa-unicode-coptic';
        $assets[PWA_UNICODE_FONT] = 'font';
    }
    if ($presentation) {
        $attributes .= ' class="' . implode(' ', $presentation) . '"';
    }

    if ($name === 'img') {
        $source = $node->getAttribute('data-lazysrc') ?: $node->getAttribute('data-src') ?: $node->getAttribute('src');
        $src = pwa_link($source, $key);
        if ($src && preg_match('~^/articles/Ketab/SefrSummary/Daniel/([6-9]-Explanation\.JPG)$~D', $src, $diagram)) {
            $src = PWA_ASSET_HOST . '/images/articles/SefrSummary/Daniel/' . $diagram[1];
        }
        if (!$illustrate || !$src || !preg_match('~^(?:/(?!/)|' . preg_quote(PWA_ASSET_HOST, '~')
            . '/).+\.(?:png|jpe?g|gif|webp|avif|svg)(?:\?[^#]*)?$~iD', $src)) {
            return '';
        }
        $required = $node->hasAttribute('data-pwa-notation') ||
            (trim($node->getAttribute('alt')) !== '' && !str_contains($node->getAttribute('class'), 'card-img'));
        if ($required || !isset($assets[$src])) {
            $assets[$src] = $required ? 'image' : 'optional-image';
        }
        return '<img' . $attributes . ($required ? '' : ' data-pwa-optional-image')
            . ' src="' . pwa_escape($src) . '" alt="' . pwa_escape($node->getAttribute('alt')) . '">';
    }
    if (in_array($name, ['br', 'hr', 'wbr'], true)) {
        return '<' . $name . '>';
    }

    $body = '';
    foreach ($node->childNodes as $child) {
        $body .= pwa_project($child, $key, $assets, $illustrate);
    }
    if ($name === 'a') {
        $href = pwa_link($node->getAttribute('href'), $key);
        if (!$href || trim(strip_tags($body)) === '' || preg_match('~^/(?:api/|login\.php|myAccount\.php)~i', $href)) {
            return $body;
        }
        $online = preg_match('~\.(?:pdf|zip|docx?|pptx?|mp3|mp4)(?:[?#]|$)|/downloads/|^https://~i', $href);
        return '<a href="' . pwa_escape($href) . '"' . $attributes . ' rel="noreferrer">' . $body . '</a>'
            . ($online ? ' <small>يتطلب اتصال بالإنترنت</small>' : '');
    }
    if (in_array($name, ['ul', 'ol', 'li'], true) && trim($body) === '') {
        return '';
    }
    if (!in_array($name, ['article', 'section', 'div', 'span', 'p', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'bdi', 'bdo',
        'ul', 'ol', 'li', 'dl', 'dt', 'dd', 'strong', 'em', 'i', 'b', 'u', 'sub', 'sup', 'small', 'pre', 'code',
        'blockquote', 'q', 'table', 'caption', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'figure', 'figcaption',
        'details', 'summary', 'time', 'mark'], true)) {
        return $body;
    }
    return '<' . $name . $attributes . '>' . $body . '</' . $name . '>';
}
function pwa_project_document(string $markup, string $key, string $file, string $group, array &$assets): array
{
    $lesson = pwa_lesson_content($markup, $key);
    if ($lesson !== null) {
        if ($key === '/articles/Ma3lomat/ApostlesPreach.php') {
            $assets[PWA_MAP_ROOT . 'jsvectormap.min.css'] = 'style';
            $assets[PWA_MAP_ROOT . 'jsvectormap.min.js'] = 'script';
            $assets[PWA_MAP_ROOT . 'maps/world.js'] = 'script';
        }
        $assets[pwa_lesson_script()] = 'script';
    }
    // libxml's HTML4 parser can turn HTML strings inside JavaScript into text
    // nodes outside the script. Remove raw-text elements before parsing.
    $markup = preg_replace('~<(script|style)\b[^>]*>[\s\S]*?</\1\s*>~i', '', $markup);
    $dom = new DOMDocument();
    if (!$dom->loadHTML('<?xml encoding="UTF-8">' . $markup, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING)) {
        throw new RuntimeException('Public renderer returned invalid HTML');
    }
    $xpath = new DOMXPath($dom);
    if ($key === '/articles/Ma3lomat/ElSomFelKetab.php') {
        pwa_adapt_fasting_lesson($dom, $xpath);
        $assets[pwa_lesson_script()] = 'script';
    }
    if ($lesson !== null) {
        $fragment = new DOMDocument();
        $fragment->loadHTML('<?xml encoding="UTF-8">' . $lesson, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $content = $dom->importNode($fragment->getElementsByTagName('section')->item(0), true);
        $slotId = match ($key) {
            '/articles/Ma3lomat/AdraInBible.php' => 'content',
            '/articles/Ma3lomat/ApostlesPreach.php' => 'map',
            '/articles/Ketab/Afra75amasin.php' => 'dayContent',
        };
        $slot = $xpath->query('//*[@id="' . $slotId . '"]')->item(0);
        if (!$slot) {
            throw new RuntimeException('Public lesson content slot is missing');
        }
        if ($key !== '/articles/Ma3lomat/ApostlesPreach.php') {
            $slot->appendChild($content);
        } else {
            $slot->parentNode->replaceChild($content, $slot);
            foreach ($xpath->query('//*[@id="tableSummary"]/ancestor::article | //*[@id="keraza"]') as $unused) {
                $unused->parentNode->removeChild($unused);
            }
        }
    }
    $selector = $file === 'elearning/Lessons/reader.php' ? '//*[@id="el-lesson-content"]' : '//main';
    $main = $xpath->query($selector)->item(0);
    if (!$main || trim($main->textContent) === '') {
        throw new RuntimeException('Public renderer returned no reading content');
    }
    $title = trim(explode('|', $xpath->query('//title')->item(0)?->textContent ?? '', 2)[0]);
    $body = pwa_project($main, $key, $assets, $group === 'reading');
    if ($file === 'elearning/Lessons/reader.php') {
        $body = '<h1>' . pwa_escape($title) . '</h1>' . $body;
    }
    if ($file === 'verseOfTheDay.php') {
        $date = date('Y-m-d');
        $body = '<p>المحتوى بتاريخ <time datetime="' . $date . '">' . $date . '</time></p>' . $body;
    }
    return [$title, $body];
}

function pwa_metadata(string $title, string $group, array $assets): string
{
    $assets[pwa_client_script()] = 'script';
    $assets[pwa_history_script()] = 'script';
    return json_encode(['title' => $title, 'group' => $group, 'assets' => array_map(
        static fn(string $path, string $type): array => [
            'path' => $path, 'type' => $type === 'optional-image' ? 'image' : $type,
            'required' => $type !== 'optional-image',
        ],
        array_keys($assets), array_values($assets)
    )], JSON_HEX_TAG | JSON_THROW_ON_ERROR);
}

function pwa_publish_home_projection(string $markup): string
{
    $bodyEnd = strrpos($markup, '</body>');
    if (session_status() !== PHP_SESSION_NONE || preg_grep('/^(?:Set-Cookie|Location):/i', headers_list())
        || http_response_code() !== 200 || $bodyEnd === false) {
        return $markup;
    }
    try {
        $assets = [];
        $key = '/';
        [$title, $body] = pwa_project_document($markup, '/', 'index.php', 'landings', $assets);
        $metadata = pwa_metadata($title, 'landings', $assets);
        ob_start();
        require __DIR__ . '/reader-template.php';
        $reader = ob_get_clean();
        $payload = json_encode($reader, JSON_HEX_TAG | JSON_THROW_ON_ERROR);
        header('X-PWA-Public-Copy: /');
        header('X-PWA-Embedded-Reader: 1');
        header('Cache-Control: public, no-cache, max-age=0, must-revalidate');
        $script = '<script type="application/json" id="pwa-embedded-reader">' . $payload . '</script>';
        return substr_replace($markup, $script . "\n", $bodyEnd, 0);
    } catch (Throwable $error) {
        error_log('Homepage public reading projection failed: ' . $error->getMessage());
        return $markup;
    }
}
