<?php
require_once __DIR__.'/staff_common.php';
staff_api(['GET','POST'],static function ($actor,$classes,$reports,$input) {
    $service=new ClassRosterService($classes);
    if ($_SERVER['REQUEST_METHOD']==='POST') return $service->mutate($actor,'roster',$input);
    $class=staff_id('class_year_id');
    return isset($_GET['account_id'])?['account'=>$service->account($actor,$class,staff_id('account_id'))]:$service->roster($actor,$class,staff_offset());
});
