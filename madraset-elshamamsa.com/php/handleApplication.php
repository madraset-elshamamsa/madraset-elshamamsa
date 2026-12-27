<?php
    // Database authentication file
    include($_SERVER['DOCUMENT_ROOT']."/php/Config.php");
    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/csrf.php';

    // CSRF Protection
    CSRF::protectRoute('application');

    // Input capturing
    $address = $_POST['address'];
    $mobile = $_POST['mobile'];
    $homePhone = $_POST['homePhone'];
    $mar7ala = $_POST['mar7ala'];
    $mobileWalyAmr = $_POST['mobileWalyAmr'];
    $selatQaraba = $_POST['selatQaraba'];
    $fbAccount = $_POST['fbAccount'];
    $mailParent = $_POST['mailParent'];
    $madrasa = $_POST['madrasa'];
    $rotba = $_POST['rotba'];
    
    header('Content-Type: application/json');    

    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
    
    // Get user ID from session
    $id = SessionManager::getUserId();
    
    // Check if the user already has an account
    if(!$id)
    {
        print json_encode(array('message' => 'معلش حصلت مشكلة في عمل الحساب، حاول في وقت تاني', 'code' => 0));
        exit();
    }

    $sql = 'SELECT * FROM Applications WHERE UserID = ?';
    $sqlParams = [$id];
    $resultAppl = db_query($db, $sql, $sqlParams);
    $countAppl = mysqli_num_rows($resultAppl);
    if($countAppl > 0)
    {
        // User already applied before ==> just update
        $sql = 'UPDATE Applications SET Address=?,
        Mobile=?,
        HomePhone=?,
        SanaDeraseya=?,
        MobileWalyAmr=?,
        MailParent=?,
        SelatQaraba=?,
        FbAccount=?,
        Madrasa=?,
        Rotba=?
        WHERE UserID = ?';
        $sqlParams = [$address, $mobile, $homePhone, $mar7ala, $mobileWalyAmr, $mailParent, $selatQaraba, $fbAccount, $madrasa, $rotba, $id];
        if (db_query($db, $sql, $sqlParams) === TRUE)
        {
            print json_encode(array('message' => ' تمام، تحديث بيانات التقديم', 'code' => 1));
            exit();
        }
        else
        {
            print json_encode(array('message' => 'معلش حصلت مشكلة في تحديث البيانات، حاول في وقت تاني', 'code' => 0));
            exit();
        }
        
    }
    else
    {
        $sql = 'INSERT INTO Applications(UserID,Address,Mobile,HomePhone,SanaDeraseya,MobileWalyAmr,MailParent,SelatQaraba,FbAccount,Madrasa,Rotba,isAccepted)
        Values(?,?,?,?,?,?,?,?, ?, ?, ?, 0)';
        $sqlParams = [$id, $address, $mobile, $homePhone, $mar7ala, $mobileWalyAmr, $mailParent, $selatQaraba, $fbAccount, $madrasa, $rotba];
        $result = db_query($db, $sql, $sqlParams);
        $sql = 'SELECT * FROM Applications WHERE UserId = ?';
        $sqlParams = [$id];
        $result = db_query($db, $sql, $sqlParams);
        $count = mysqli_num_rows($result);		
        if($count > 0) 
        {
            print json_encode(array('message' => 'تمام، انت كده قدّمت للترم الجديد', 'code' => 1));
            exit();
        }
        else 
        {
            print json_encode(array('message' => 'معلش حصلت مشكلة في التقديم، حاول في وقت تاني', 'code' => 0));
            exit();
        }
    }
    
    // Close connection to DB
    mysqli_close($db);
?>