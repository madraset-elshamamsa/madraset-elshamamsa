<?php
if (!defined('ELEARNING_PATTERN_LIBRARY_PREVIEW')) {
    http_response_code(404);
    exit;
}

function elearning_pattern_examples(): array
{
    // All paths are maintained in code; request values never become file paths.
    return [
        'coptic-articles-compare' => ['title' => 'لاحظ الفرق، صلّح، وفسّر', 'marker' => 'coptic-articles-compare', 'file' => 'coptic-articles.html', 'js' => 'elearning-coptic-articles.js'],
        'holy-week' => ['title' => 'طقس أسبوع الآلام — أبني المسار', 'marker' => 'holy-week', 'file' => 'holy-week.html', 'css' => 'elearning-holy-week.css', 'js' => 'elearning-holy-week.js', 'sequence' => true],
        'letters' => ['title' => 'الحروف', 'marker' => 'letters', 'file' => 'letters.html', 'css' => 'elearning-letters.css', 'js' => 'elearning-letters.js'],
        'conversation' => ['title' => 'كلمات للمحادثة', 'marker' => 'conversation', 'file' => 'conversation.html', 'css' => 'elearning-conversation.css', 'js' => 'elearning-conversation.js'],
        'iconostasis' => ['title' => 'حامل الأيقونات', 'marker' => 'iconostasis', 'file' => 'iconostasis.html', 'css' => 'elearning-iconostasis.css', 'js' => 'elearning-iconostasis.js'],
    ];
}

function elearning_pattern_example_content(array $example): ?string
{
    $path = dirname(__DIR__, 3) . '/content/elearning/activities/' . $example['file'];
    if (!is_file($path)) {
        return null;
    }
    $content = file_get_contents($path);
    if ($content === false || !preg_match('/data-elearning-activity\s*=\s*([\'"])' . preg_quote($example['marker'], '/') . '\1/', $content)) {
        return null;
    }
    return $content;
}
