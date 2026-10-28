<?php
require_once __DIR__.'/staff_common.php';
staff_api(['GET','POST'],static function ($actor,$classes,$reports,$input) {
    if ($_SERVER['REQUEST_METHOD']==='GET') return (new CourseStaffService($classes))->account($actor,staff_id('account_id'));
    if (($input['action']??null)==='course') return (new CourseStaffService($classes))->mutate($actor,$input);
    return (new ClassRosterService($classes))->mutate($actor,'staff',$input);
});
