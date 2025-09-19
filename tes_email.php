<?php

	     
include 'db_connect.php';

use PHPMailer\PHPMailer\PHPMailer; 
use PHPMailer\PHPMailer\Exception;  
require('./dist/PHPMailer/src/PHPMailer.php');
require('./dist/PHPMailer/src/Exception.php'); 
require('./dist/PHPMailer/src/POP3.php');
require('./dist/PHPMailer/src/SMTP.php'); 

    $date_created=date('Y-m-d H:i:s');   

    $pgsql1 = mysqli_query($conn, "SELECT * FROM team_list  a 
            LEFT JOIN employee b ON a.facilitator_id = b.employee_id
            LEFT JOIN m_dept c ON a.dept_id=c.dept_id
            WHERE  a.facilitator_id='20060018' and a.company_id='112'");
    $row = mysqli_fetch_array($pgsql1);  
    $employee_id=isset($row['employee_id']) ? $row['employee_id']: '';
    $employee_name=isset($row['employee_name']) ? $row['employee_name']: ''; 
    $email=isset($row['employee_email']) ? $row['employee_email']: '';	  				 
    $dept_name=isset($row['dept_name']) ? $row['dept_name']: '';

    $laporan="http://10.12.1.60/mydiginov/assets/img/logo_korindo.png";
    $laporan="<h5><b>Perihal : Team Approval</b></h5>";
    $laporan ="<br/>";
    $laporan .="<div> Yang Terhormat Bapak/Ibu di tempat,melalui ini kami sampaikan untuk melakukan Approval untuk Team sebagai berikut : ";
    $laporan .="<br/>";
    $laporan .="<table width=\"100%\" border=\"1\" align=\"center\" cellpadding=\"3\" cellspacing=\"0\">";
    $laporan .="<tr style=\"bgcolor: blue;\">";
    $laporan .="<th style=\"background-color:#b8deff\">Teams ID</th><th style=\"background-color:#b8deff\">Teams Name</th><th style=\"background-color:#b8deff\">Facilitator Name</th><th style=\"background-color:#b8deff\">Date Created</th>";
    $laporan .="</tr>"; 
    $laporan .="<tr>";
    $laporan .="<td>$teams_id</td><td><a href='http://10.12.1.60/mydiginov/index_mng.php?page=approve_team&teams_id=$teams_id'>$teams_name</a> </td><td>$employee_name</td><td>$date_created</td>";
    $laporan .="</tr>"; 
    $laporan .="</table>";  
    $laporan .="<p>Segera lakukan Approval pada aplikasi Bunimjo Innovation anda.</p>";
    $laporan .="<br/>";
    $laporan .="<br/>";
    $laporan .="<div> Terima Kasih";
    $laporan .="<br/>";
    $laporan .="<br/>";
    $laporan .="<br/>";


    $mail = new PHPMailer;  
    $mail->isSMTP();                   
    $mail->SMTPAuth = true;   
    $mail->SMTPAutoTLS = true;           
    $mail->SMTPDebug = 2;
    $mail->Host = "smtp.gmail.com";        //smtp.mail.yahoo.com //smtp.gmail.com 
    $mail->Username = "korindolic@gmail.com";   //jimbeamgunz09@gmail.com //jimmy_m_f@yahoo.com
    $mail->Password = "miao ltvj zksx jdyp";  
    $mail->SMTPSecure = 'tls';   
    
    // $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         
    $mail->Port = 587;    //465        //587   


    $mail->setFrom('jimmymf@korindo.co.id', 'Reminder : Approval Team <do-not-reply>');  
    $mail->Sender='korindolic@gmail.com';  

    /* $sqld=mysqli_query($conn, "SELECT * FROM employee WHERE employee_id='$employee_id'");
    $row = mysqli_fetch_array($sqld); 
    $email2 =isset($row['employee_email']) ? $row['employee_email']: '';	

    if($email=='')
    {  
    $mail->addAddress($email2);  
    }
    else
    { 
    $mail->addAddress($email); 
    $mail->addAddress($email2);  
    } 

    */
    //$mail->addCC('cc@example.com'); 
    //$mail->addBCC('bcc@example.com'); 
    $mail->addAddress('jimmymf@korindo.co.id'); 
    $mail->isHTML(true); 

    $mail->Subject = 'Bunimjo Innovation - Reminder : Approval'; 
    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );
    // Mail body content 
    $bodyContent = '<h4>Bunimjo Innovation - Reminder</h4>'; 
    $bodyContent .= '<b>'.$dept_name.'</b></p>';  
    //$bodyContent .= '<p>Password anda akan berakhir dalam $asss hari lagi';
    $bodyContent .=$laporan;
    $bodyContent .="<h5><a href='#'> Copyright 2023</a></h5>";
    $mail->Body    = $bodyContent; 

    // Send email 
    if(!$mail->send()) { 
    echo 'Message could not be sent. Mailer Error: '.$mail->ErrorInfo; 
    } else { 
    echo 'Message has been sent.'; 
    }   
    mysqli_close($conn);