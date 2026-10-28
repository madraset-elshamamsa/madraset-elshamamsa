<?php
require_once __DIR__.'/staff_common.php';
$courseRoute=$elearning_endpoint;
staff_api(['GET'],static function ($actor,$classes,$reports,$input,$courses) use ($courseRoute) {
    $course=staff_id('course_id');
    if ($courseRoute==='course_report' && !isset($_GET['quiz_id'])) return $courses->lessons($actor,$course);
    $quiz=staff_id('quiz_id');
    $year=isset($_GET['academic_year_id'])?staff_id('academic_year_id'):null;
    $class=isset($_GET['class_year_id'])?staff_id('class_year_id'):null;
    if ($courseRoute==='course_report') return $courses->report($actor,$course,$quiz,$year,staff_offset(),$class);
    if ($courseRoute==='course_questions') return $courses->questions($actor,$course,$quiz,$year,$class);
    return $courses->student($actor,$course,$quiz,$year,staff_id('account_id'),isset($_GET['attempt_id'])?staff_id('attempt_id'):null,$class);
});
