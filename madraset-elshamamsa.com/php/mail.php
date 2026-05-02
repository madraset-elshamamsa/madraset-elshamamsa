<?php
  $name = $_POST['name'];
  $email = $_POST['email'];
  $message = $_POST['message'];
  $subject = $_POST['subject'];

  header('Content-Type: application/json');
  
  if ($name === ''){
    print json_encode(array('message' => 'من فضلك دخّل اسمك', 'code' => 0));
    exit();
  }
  if ($email === ''){
    print json_encode(array('message' => 'من فضلك دخّل الemail', 'code' => 0));
    exit();
  } else {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)){
        print json_encode(array('message' => 'من فضلك اتأكد إن الemail مكتوب صح', 'code' => 0));
        exit();
    }
  }
  if ($subject === ''){
    print json_encode(array('message' => 'من فضلك دخّل موضوع الرسالة', 'code' => 0));
    exit();
  }
  if ($message === ''){
    print json_encode(array('message' => 'من فضلك دخّل الرسالة', 'code' => 0));
    exit();
  }
  

$content="From: $name \n Email: $email \n Message: $message";
$recipient = "contactus@madraset-elshamamsa.com";
$mailheader = "From: contactus@madraset-elshamamsa.com \r\n";
mail($recipient, $subject, $content, $mailheader) or die("Error!");
print json_encode(array('message' => 'شكراً ليك على رسالتك، هانرد عليك في أقرب وقت :)', 'code' => 1));
exit();
?>