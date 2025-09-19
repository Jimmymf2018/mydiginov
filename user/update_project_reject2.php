<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>

<?php
include 'db_connect.php'; 
session_start();   	
 
use PHPMailer\PHPMailer\PHPMailer; 
use PHPMailer\PHPMailer\Exception;  
require('../dist/PHPMailer/src/PHPMailer.php');
require('../dist/PHPMailer/src/Exception.php'); 
require('../dist/PHPMailer/src/POP3.php');
require('../dist/PHPMailer/src/SMTP.php'); 

if (isset($_POST['project_id'])) {
	$project_id = strip_tags($_POST['project_id']);
	$leader_id = $_POST['leader_id'];
	$description = strip_tags(htmlspecialchars($_POST['desc_reject'])); 
    $query="UPDATE project_list SET  approve2=0,reject2=1,date_reject2='".date('Y-m-d H:i:s')."',desc_reject2='".$description."' WHERE project_id='".$project_id."'";
    $exec= mysqli_query($conn,$query);  
    if($exec){        
        echo "<script type='text/javascript'>
        $(document).ready(function() {
        swal({ 
            title: '거부하다',
            allowOutsideClick: false,
            imageUrl: '../assets/img/logo_login.png',
            text: 'Reject Project Success',
            type: 'error' 
        }).then(function() { 
            window.location.href = 'index_team.php?page=project_home&pages=26';
            })}); 
        </script>";   

               
          /*  $query2="INSERT INTO progress_schedule(project_id,schedule_p,schedule_d,schedule_c,schedule_f,schedule_r,date_schedule)VALUES('$project_id','','','','','','".date('Y-m-d H:i:s')."')";
            $exec= mysqli_query($conn,$query2);*/
            $date_created=date('Y-m-d H:i:s');   
              
            $pgsql1 = mysqli_query($conn, "SELECT * FROM project_list  a 
                                          LEFT JOIN employee b ON a.leader = b.employee_id
                                          LEFT JOIN team_list c ON a.teams_id=c.teams_id
                                          LEFT JOIN m_dept d ON c.dept_id=c.dept_id 
                                          WHERE  a.manager_id='".$_SESSION['login_emp']."' and a.project_id='$project_id' GROUP BY a.project_id");
            $row = mysqli_fetch_array($pgsql1);  
            $employee_id=isset($row['employee_id']) ? $row['employee_id']: '';
            $employee_name=isset($row['employee_name']) ? $row['employee_name']: ''; 
            $email=isset($row['employee_email']) ? $row['employee_email']: '';	    				 
            $dept_name=isset($row['dept_name']) ? $row['dept_name']: '';		  				 
            $teams_id=isset($row['teams_id']) ? $row['teams_id']: '';				 
            $project_name=isset($row['project_name']) ? $row['project_name']: '';
            $project_id=isset($row['project_id']) ? $row['project_id']: ''; 
            $teams_name=isset($row['teams_name']) ? $row['teams_name']: '';

            
            $pro= $conn->query("SELECT  *  FROM project_list a left join employee b ON b.employee_id = a.manager_id WHERE a.project_id='$project_id'"); 
            while($r1w= $pro->fetch_assoc()):

              $manager_id=$r1w['employee_name'];
        
            $pre= $conn->query("SELECT  *  FROM project_list a left join employee b ON b.employee_id = a.leader WHERE a.project_id='$project_id'"); 
            while($r2w= $pre->fetch_assoc()): 
              $leader=$r2w['employee_name'];
            
      $laporan="http://10.12.1.60/mydiginov/assets/img/logo_korindo.png";
            $laporan="<h5><b>Perihal : Project Rejected</b></h5>";
            $laporan ="<br/>";
            $laporan .="<br/>";
            $laporan .="<table width=\"100%\" border=\"1\" align=\"center\" cellpadding=\"3\" cellspacing=\"0\">";
            $laporan .="<tr style=\"bgcolor: blue;\">";
            $laporan .="<th style=\"background-color:#F7CACA\">Project ID</th><th style=\"background-color:#F7CACA\">Project Name</th><th style=\"background-color:#F7CACA\">Teams</th><th style=\"background-color:#F7CACA\">Leader Name</th><th style=\"background-color:#F7CACA\">Promotor Name</th><th style=\"background-color:#F7CACA\">Date Created</th><th style=\"background-color:#F7CACA\">Status</th>";
            $laporan .="</tr>"; 
            $laporan .="<tr>";
            $laporan .="<td>$project_id</td><td>$project_name</td><td>$teams_name</td><td>$leader</td><td>$manager_id</td><td>$date_created</td><td>Rejected by Promotor</td>";
            $laporan .="</tr>"; 
            $laporan .="</table>";  
            $laporan .="<p>Silahkan memberikan persetujuan Project pada aplikasi Innovation , <a href='http://192.168.66.81/buninjo_innovation/index_team.php?page=project_new_register&projects=$project_id'><b>disini</b></a></p>";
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
            $mail->Username = "korindolic@gmail.com";   //jimbeamgunz09@gmail.com //jimmy_m_f@yahoo.com
            $mail->Password = "miao ltvj zksx jdyp";  
            $mail->SMTPSecure = 'tls';   
        // $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         
            $mail->Port = 587;    //465        //587   
                            
            $mail->SMTPOptions = array(
              'ssl' => array(
                   'verify_peer' => false,
                   'verify_peer_name' => false,
                   'allow_self_signed' => true
              )
              ); 
            
            
      
     // $mail->setFrom('jimmymf@korindo.co.id', 'Reminder : Approval Do <do-not-reply>');  
     $mail->setFrom('korindolic@gmail.com', 'Reminder : Project Rejected <do-not-reply>');  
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
          // $mail->addAddress('jimmymf@korindo.co.id'); 
           // $mail->addAddress('jimbeamgunz09@gmail.com'); 
            $mail->addAddress($email);  
            $mail->isHTML(true); 
            
            $mail->Subject = 'Innovation - Reminder : Project Rejected'; 
            
            // Mail body content 
            $bodyContent = '<h4>Reminder Project to Rejected</h4>'; 
            $bodyContent .= '<b>'.$dept_name.'</b></p>';  
            //$bodyContent .= '<p>Password anda akan berakhir dalam $asss hari lagi';
            $bodyContent .=$laporan;
            $bodyContent .="<h5><a href='#'> Copyright 2023</a></h5>";
            $mail->Body    = $bodyContent; 
            
                      // Send email 
                      if(!$mail->send()) { 
                            echo 'Message could not be sent. Mailer Error: '.$mail->ErrorInfo; 
                      } else { 
                            echo 'Message has been sent '.$teams_id; 
                      }     
                    endwhile;
                   endwhile;
    }
    else
    {
        $msg= "Error: " . $query . "<br>" . mysqli_error($conn);
        echo $msg; 
    }
    die;
}
?>