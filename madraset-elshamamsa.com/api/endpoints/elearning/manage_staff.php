<?php
require_once __DIR__.'/staff_common.php';
staff_api(['POST'],static function ($actor,$classes,$reports,$input) {
    if (($input['action']??null)==='course') return (new CourseStaffService($classes))->mutate($actor,$input);
    return (new ClassRosterService($classes))->mutate($actor,'staff',$input);
});
