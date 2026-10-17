<?php
require_once __DIR__.'/staff_common.php';
staff_api(['POST'],static fn($actor,$classes,$reports,$input)=>(new ClassRosterService($classes))->mutate($actor,'staff',$input));
