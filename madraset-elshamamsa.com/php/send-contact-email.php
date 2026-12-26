<?php

// Include dependencies to match common-start.php environment
require_once $_SERVER['DOCUMENT_ROOT'] . "/php/security_helpers/db.php"; 
require_once $_SERVER['DOCUMENT_ROOT'] . "/php/security_helpers/SessionManager.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/php/security_helpers/security.php";
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/csrf.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/contact_form_limit.php';
  
  // Read and decode JSON input ONCE to avoid stream consumption issues
  $input = file_get_contents('php://input');
  $jsonObject = json_decode($input);
  $data = json_decode($input, true); // Associative array for CSRF

  // CSRF Protection removed as per user request due to issues with caching/nested pages

  $name = trim($jsonObject->{'name'});
  $email = trim($jsonObject->{'email'});
  $message = trim($jsonObject->{'message'});
  $subject = trim($jsonObject->{'subject'});

  if (is_null($name) || $name == ''){
    print 1;
    exit();
  }
  if (is_null($email) || $email == ''){
    print 2;
    exit();
  } else {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)){
        print 3;
        exit();
    }
  }
  if (is_null($subject) || $subject == ''){
    print 4;
    exit();
  }
  if (is_null($message) || $message == ''){
    print 5;
    exit();
  }

  // The forms show their "try again later" message for 6.
  if (mb_strlen($name) > 100 || mb_strlen($subject) > 200 || mb_strlen($message) > 10000) {
    print 6;
    exit();
  }
  $networkKey = contact_limit_network_key($_SERVER);
  if ($networkKey !== null
    && !contact_limit_allows($networkKey, sys_get_temp_dir() . '/madraset-contact-limit', time())) {
    print 6;
    exit();
  }


$subject = mb_encode_mimeheader($subject, 'UTF-8', 'B', "\r\n");
$content="From: $name \n Email: $email \n Message: $message";
$recipient = "contactus@madraset-elshamamsa.com";
$mailheader = "From: Madraset Elshamamsa <contactus@madraset-elshamamsa.com>\r\n";
$mailheader .= "Reply-To: $email\r\n";
$mailheader .= "MIME-Version: 1.0\r\n";
$mailheader .= "Content-Type: text/plain; charset=UTF-8\r\n";
if (mail($recipient, $subject, $content, $mailheader))
print 0;
else print 6;
exit();
?>