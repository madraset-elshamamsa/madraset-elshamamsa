<?php
require_once __DIR__.'/staff_common.php';
staff_api(['GET'],static fn($actor,$classes,$reports)=>$reports->questions($actor,staff_id('class_year_id'),staff_id('quiz_id')));
