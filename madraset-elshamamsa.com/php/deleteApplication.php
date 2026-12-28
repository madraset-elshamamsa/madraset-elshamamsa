<?php
    // Database authentication file
    include("Config.php");
    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/csrf.php';

    // CSRF Protection
    CSRF::protectRoute('default');
    
    header('Content-Type: application/json');    

    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
    
    // Get user ID from session
    $id = SessionManager::getUserId();
    
    // Check if the user already has an account
    if(!$id)
    {
        print json_encode(array('message' => 'معلش حصلت مشكلة، حاول في وقت تاني', 'code' => 0));
        exit();
    }

    $sql = 'DELETE FROM Applications WHERE UserID = ?';
    $sqlParams = [$id];
    if (db_query($db, $sql, $sqlParams) === TRUE)
    {
        print json_encode(array('message' => ' تمام، كده تقديمك للسنة الجديدة اتشال', 'code' => 1));
        exit();
    }
    else
    {
        print json_encode(array('message' => 'معلش حصلت مشكلة، حاول في وقت تاني', 'code' => 0));
        exit();
    }
?>