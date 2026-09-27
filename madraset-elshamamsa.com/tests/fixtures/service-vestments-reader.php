<?php
// CLI-only test renderer. Executes the real reader's activity detection and view,
// substituting data acquisition; no connect(), SQL, or CDN request is performed.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$_SERVER['DOCUMENT_ROOT'] = dirname(__DIR__, 2);
$_SERVER['REQUEST_URI'] = '/elearning/Lessons/reader.php?id=1013';
$skipCookie = true;
$lessonId = 1013;
$courseId = 1;
$lesson = [
    'name' => 'ملابس الخدمة', 'summary' => '', 'course_name' => 'طقس · أولى وتانية ابتدائي',
    'course_url' => 'taqs-primary-1-2', 'school_name' => 'طقس', 'school_url' => 'taqs',
    'estimated_minutes' => 0, 'media_url' => '', 'pdf_path' => '',
];
$allLessons = [];
$prevLesson = null;
$nextLesson = null;
$outline = [['title' => 'ملابس الخدمة']];
$references = [];
$lessonContent = file_get_contents(dirname($_SERVER['DOCUMENT_ROOT']) . '/content/elearning/activities/service-vestments.html');
$source = file_get_contents($_SERVER['DOCUMENT_ROOT'] . '/elearning/Lessons/reader.php');
$offset = strpos($source, '$lessonContent = is_string($lessonContent)');
if ($offset === false) { throw new RuntimeException('Reader fixture boundary changed'); }
$view = substr($source, $offset);
// The reader head/style stack, lesson view, font selector, sidebar, completion
// controls and real reader scripts remain intact. Unrelated global navigation,
// analytics-dependent footer and app-wide script bootstrap are not test subjects.
$view = preg_replace('~<\?php (?:require|include) \$_SERVER\[\x27DOCUMENT_ROOT\x27\] \. [\x27\x22]/common/(?:top-navbar|breadcrumb|footer|script-includes)\.php[\x27\x22]; \?>~', '', $view);
eval($view);
