<?php  
include 'db_connect.php';

use PHPMailer\PHPMailer\PHPMailer; 
use PHPMailer\PHPMailer\Exception;  
require('../dist/PHPMailer/src/PHPMailer.php');
require('../dist/PHPMailer/src/Exception.php'); 
require('../dist/PHPMailer/src/POP3.php');
require('../dist/PHPMailer/src/SMTP.php'); 


$date_created=date('Y-m-d H:i:s');   
$teams_id=$_POST['teams'];
                    $pgsql1 = mysqli_query($conn, "SELECT *  FROM project_list a 
                                                  LEFT JOIN team_list c ON a.teams_id=c.teams_id  
                                                  LEFT JOIN company d ON a.company_id=d.company_id
                                                   LEFT JOIN employee e ON c.leader_id = e.employee_id
                                                  WHERE  c.teams_id='$teams_id'");
                    $row = mysqli_fetch_array($pgsql1);  
                    $mentor=isset($row['mentor']) ? $row['mentor']: '';
                    $employee_name=isset($row['employee_name']) ? $row['employee_name']: ''; 
                    $teams_name=isset($row['teams_name']) ? $row['teams_name']: ''; 
                    $company_name=isset($row['company_sub_name']) ? $row['company_sub_name']: ''; 
                    $email=isset($row['employee_email']) ? $row['employee_email']: '';	  
                    $project_id=isset($row['project_id']) ? $row['project_id']: ''; 				 
                     
                    $laporan="https://192.168.66.81/buninjo_innovation/assets/img/logo_korindo.png";
                    $laporan="<h5><b>Perihal : Project Approval</b></h5>";
                    $laporan ="<br/>";
                    $laporan .="<br/>";
                    $laporan .="<table width=\"100%\" border=\"1\" align=\"center\" cellpadding=\"3\" cellspacing=\"0\">";
                    $laporan .="<tr style=\"bgcolor: blue;\">";
                    $laporan .="<th style=\"background-color:#b8deff\">Teams</th><th style=\"background-color:#b8deff\">Project Name</th><th style=\"background-color:#b8deff\">Promotor Name</th><th style=\"background-color:#b8deff\">Date Created</th>";
                    $laporan .="</tr>"; 
                    $laporan .="<tr>";
                    $laporan .="<td>$teams_name</td><td>$company_name</td><td>$employee_name</td><td>$date_created</td>";
                    $laporan .="</tr>"; 
                    $laporan .="</table>";  
                    $laporan .="<p>Silahkan memberikan persetujuan Project Register pada aplikasi IPROMIS , <a href='http://192.168.66.81/buninjo_innovation/index_email.php?page=project_new_register&project=$project_id&emp_id=$mentor'><b>disini</b></a></p>";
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
                    $mail->SMTPDebug = 0;
                    $mail->Host = "smtp.gmail.com";        //smtp.mail.yahoo.com //smtp.gmail.com 
                    $mail->Username = "jimbeamgunz09@gmail.com";   //jimbeamgunz09@gmail.com //jimmy_m_f@yahoo.com
                    $mail->Password = "xzeu nsas czqa hdyf";  
                    $mail->SMTPSecure = 'tls';   
               // $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         
                    $mail->Port = 587;    //465        //587   
                    
                    
                    $mail->setFrom($email, 'Reminder : Approval Project <do-not-reply>');  
                    $mail->Sender='jimbeamgunz09@gmail.com';  
                    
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
                     $mail->addAddress('jimbeamgunz09@gmail.com'); 
                   // $mail->addAddress($email); 
                    $mail->isHTML(true); 
                    
                    $mail->Subject = 'IPROMIS - Reminder : Approval'; 
                    
                    // Mail body content 
                    $bodyContent = '<h4>Reminder to Approve</h4>'; 
                    $bodyContent .= '<b>'.$company_name.'</b></p>';  
                    //$bodyContent .= '<p>Password anda akan berakhir dalam $asss hari lagi';
                    $bodyContent .=$laporan;
                    $bodyContent .="<h5><a href='#'> Copyright 2023</a></h5>";
                    $mail->Body    = $bodyContent; 
                    
                              // Send email 
                              if(!$mail->send()) { 
                                   echo 'Message could not be sent. Mailer Error: '.$mail->ErrorInfo; 
                              } else { 
                                  // echo 'Message has been sent.'; 
                              }    
                                 
?>