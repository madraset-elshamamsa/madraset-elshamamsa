<?php
require_once __DIR__.'/staff_common.php';
staff_api(['GET'],static function ($actor,$classes) {
    CSRF::init();
    $token=CSRF::getToken('elearning-staff');
    if (!$token || !CSRF::validateToken($token,'elearning-staff',false)) $token=CSRF::generateToken('elearning-staff');
    return (new ClassRosterService($classes))->context($actor)+['csrf_token'=>$token];
});
