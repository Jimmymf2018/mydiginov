<?php 
ini_set('memory_limit', '-1');
	   
include 'db_connect.php'; 
use PHPMailer\PHPMailer\PHPMailer; 
use PHPMailer\PHPMailer\Exception;  

require('./dist/PHPMailer/src/PHPMailer.php');
require('./dist/PHPMailer/src/Exception.php');
//require('./dist/PHPMailer/src/OAuth.php');
require('./dist/PHPMailer/src/POP3.php');
require('./dist/PHPMailer/src/SMTP.php'); 
 
$mail = new PHPMailer(); // create a new object
$mail->IsSMTP(); // enable SMTP
$mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
$mail->SMTPAuth = true; // authentication enabled
$mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for Gmail
$mail->Host = "smtp.gmail.com";
$mail->Port = 465; // or 587
$mail->IsHTML(true);
$mail->Username = "jimbeamgunz09@gmail.com";
$mail->Password = "xzeu nsas czqa hdyf";
$mail->SetFrom("jimbeamgunz09@gmail.com");
$mail->Subject = "Test Email";
$mail->Body = "hello Test Email";
$mail->AddAddress("noviadiedwar@korindo.co.id");
$mail->AddAddress("jimmymf@korindo.co.id");
//$mail->AddAddress("didiksupriyadi4718@gmail.com");
//$mail->AddAddress("gunawanpn@korindo.co.id");
//$mail->AddAddress("gunawanpn@gmail.com");

 if(!$mail->Send()) {
    echo "Mailer Error: " . $mail->ErrorInfo;
 } else {
    echo "Message has been sent";
 }