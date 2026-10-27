<?php
require_once __DIR__.'/staff_common.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/php/elearning/StaffEnrollmentService.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/php/elearning/PdoStaffEnrollmentRepository.php';
staff_api(['GET'],function($actor,$classes) {
    $q=$_GET['q']??''; $admission=$_GET['admission']??'all'; $view=$_GET['view']??'report'; $basis=$_GET['score_basis']??'best';
    if (!is_string($q) || !is_string($admission) || !is_string($view) || !is_string($basis)) throw new QuizException('Invalid filter',400);
    return (new StaffEnrollmentService($classes,new PdoStaffEnrollmentRepository(db()->getConnection())))->report($actor,staff_id('course_id'),staff_id('class_year_id'),isset($_GET['quiz_id'])?staff_id('quiz_id'):null,$q,$admission,staff_offset(),$view,$basis);
});
