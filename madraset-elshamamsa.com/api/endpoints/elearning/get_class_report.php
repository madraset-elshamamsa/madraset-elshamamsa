<?php
require_once __DIR__.'/staff_common.php';
staff_api(['GET'],static function ($actor,$classes,$reports) {
    $class=staff_id('class_year_id');
    return isset($_GET['quiz_id'])?$reports->report($actor,$class,staff_id('quiz_id'),staff_offset()):$reports->lessons($actor,$class);
});
