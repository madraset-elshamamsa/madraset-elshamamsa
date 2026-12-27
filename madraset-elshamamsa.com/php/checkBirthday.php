<?php
// File to authenticate with DB
include("Config.php");
include("resend/send-mail.php");

// Greetings go out a day early. Use the birthday date for both the query and the design.
$birthday = new DateTimeImmutable('tomorrow');
$tomorrow = $birthday->format('m-d');
echo $tomorrow . "\r\n";

// Get name, birth date, and e-mail from DB where their birthday is tomorrow
$sql = "SELECT UserID, FirstName, Mail FROM BasicInfo WHERE BirthDate LIKE '%$tomorrow'";
//$sql = "SELECT UserID, FirstName, Mail FROM BasicInfo WHERE UserID = 1";
$result = $db->query($sql);
echo $result->num_rows . "\r\n";

if ($result->num_rows > 0) {
    $template = $birthday->format('Y-m-d') < '2027-01-01'
        ? 'birthdayTemplate-2026.html'
        : 'birthdayTemplate.html';
    $message = file_get_contents(__DIR__ . '/' . $template);
    if ($message === false || trim($message) === '') {
        throw new RuntimeException("Missing or empty birthday template: $template");
    }

    while ($row = $result->fetch_assoc()) {
        // Customize and send them mails if this is the case
        $subject = "  🎉 Happy Birthday, " . $row['FirstName'] . "! 🎂 ";
        $recipient = $row['Mail'];
        if ($recipient) {
            // Send mail
            $mailheader = "From: contactus@madraset-elshamamsa.com \r\n";
            $mailheader .= "MIME-Version: 1.0\r\n";
            $mailheader .= "Content-Type: text/html; charset=utf-8\r\n";
            $res = resend_send(
                $recipient,
                $subject,
                $message,
                'birthday@madraset-elshamamsa.com'
            );

            //mail($recipient, $subject, $message, $mailheader) or die("Error!");
            echo $row['FirstName'] . "\r\n";
        } else
            echo $row['UserID'];
    }
}
