<?php

const PWA_LANDINGS = [
    '/' => 'index.php',
    '/Aboutus.php' => 'Aboutus.php',
    '/manhag/Books.php' => 'manhag/Books.php',
    '/al7an/' => 'al7an/index.php',
    '/articles/html/Al7an.php' => 'articles/html/Al7an.php',
    '/articles/html/Taqs.php' => 'articles/html/Taqs.php',
    '/articles/html/Coptic.php' => 'articles/html/Coptic.php',
    '/articles/html/Tari5Kenisa.php' => 'articles/html/Tari5Kenisa.php',
    '/articles/html/bibleSummary.php' => 'articles/html/bibleSummary.php',
    '/verseOfTheDay.php' => 'verseOfTheDay.php',
    '/articles/html/Cartoon.php' => 'articles/html/Cartoon.php',
    '/articles/html/Wa3zat.php' => 'articles/html/Wa3zat.php',
    '/articles/html/Mola5asat.php' => 'articles/html/Mola5asat.php',
    '/articles/html/General.php' => 'articles/html/General.php',
    '/articles/html/AqwalAba2.php' => 'articles/html/AqwalAba2.php',
    '/elearning/' => 'elearning/index.php',
];

const PWA_STANDALONE = [
    '/articles/html/Maktabty.php',
    '/Seneksar.php',
];

const PWA_HYMN_CATALOGUES = [
    '/al7an/Learn.php' => null,
    '/al7an/Osbo3ElAlam.php' => 'أسبوع الآلام',
    '/al7an/Tasbe7a.php' => 'التسبحة',
    '/al7an/5amasin.php' => 'الخمسين المقدسة',
    '/al7an/ElSomElKebir.php' => 'الصوم الكبير',
    '/al7an/Odas.php' => 'القداس',
    '/al7an/Monasbat.php' => 'المناسبات',
    '/al7an/MiladGhotas.php' => 'الميلاد و الغطاس',
    '/al7an/Raf3B5or.php' => 'رفع بخور باكر و عشية',
    '/al7an/SomElRosol.php' => 'صوم الرسل',
    '/al7an/SomEl3adra.php' => 'صوم العدرا',
    '/al7an/Nayroz.php' => 'عيد النيروز',
    '/al7an/Keyahk.php' => 'كيهك',
];

// These tables back the corresponding public library listings. Only exact
// canonical URLs in published rows can make a legacy PHP entry eligible.
const PWA_LIBRARIES = [
    'al7an/php' => ['Al7an'],
    'articles/Al7an' => ['Ta2amolatAl7an'],
    'articles/AqwalAba2' => ['AqwalAba2'],
    'articles/Cartoon' => ['BibleCartoon'],
    'articles/Coptic' => ['CopticLessons'],
    'articles/Ketab' => ['BibleSummary', 'KotobWTa2amolat', 'BibleCartoon'],
    'articles/Ma3lomat' => ['Ma3lomat3amma', 'TaqsArticles', 'KotobWTa2amolat'],
    'articles/Taqs' => ['TaqsArticles'],
    'articles/Tari5Kenisa' => ['Tari5Kenisa'],
    'articles/wa3zat' => ['Wa3zat'],
];

function pwa_resolve_route(string $key): ?array
{
    if (preg_match('~^/al7an/([1-9][0-9]{0,9})\.php$~D', $key)) {
        return [ltrim($key, '/'), [], 'reading'];
    }
    if ($key === '/page-of-the-day.php') {
        return ['pwa/daily-page.php', [], 'reading'];
    }
    if (preg_match('~^/page-of-the-day\.php\?m=([1-9]|1[0-2])&d=([1-9]|[12][0-9]|3[01])$~D', $key, $parts)
        && checkdate((int) $parts[1], (int) $parts[2], (int) date('Y'))) {
        return ['pwa/daily-page.php', ['m' => $parts[1], 'd' => $parts[2]], 'reading'];
    }
    if (array_key_exists($key, PWA_HYMN_CATALOGUES)) {
        return [ltrim($key, '/'), [], 'reading'];
    }
    if (isset(PWA_LANDINGS[$key])) {
        return [PWA_LANDINGS[$key], [], 'landings'];
    }
    if (in_array($key, PWA_STANDALONE, true)) {
        return [ltrim($key, '/'), [], 'reading'];
    }
    if (preg_match('~^/(generateVerse\.php|elearning/Lessons/reader\.php)\?id=([1-9][0-9]{0,9})$~D', $key, $parts)) {
        return [$parts[1], ['id' => $parts[2]], 'reading'];
    }
    if (preg_match('~^/elearning/Lessons/\?course_id=([1-9][0-9]{0,9})$~D', $key, $parts)) {
        return ['elearning/Lessons/index.php', ['course_id' => $parts[1]], 'reading'];
    }
    if (preg_match('~^/Seneksar\.php\?q=([1-9][0-9]{0,2})$~D', $key, $parts) && (int) $parts[1] <= 366) {
        return ['Seneksar.php', ['q' => $parts[1]], 'reading'];
    }
    if (preg_match('~^/Seneksar\.php\?m=([1-9]|1[0-2])&d=([1-9]|[12][0-9]|3[01])(?:&y=(19[0-9]{2}|2[0-9]{3}|3000))?$~D', $key, $parts)
        && checkdate((int) $parts[1], (int) $parts[2], (int) ($parts[3] ?? 2000))) {
        $date = ['m' => $parts[1], 'd' => $parts[2]];
        if (isset($parts[3])) {
            $date['y'] = $parts[3];
        }
        return ['Seneksar.php', $date, 'reading'];
    }
    foreach (PWA_LIBRARIES as $directory => $tables) {
        if (preg_match('~^/' . preg_quote($directory, '~') . '(?:/[A-Za-z0-9_-]+)*/[A-Za-z0-9_.-]+\.php$~D', $key)) {
            return [ltrim($key, '/'), [], 'reading', $tables];
        }
    }
    return null;
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: public, no-cache');
    echo json_encode(array_keys(PWA_LANDINGS), JSON_THROW_ON_ERROR);
}
