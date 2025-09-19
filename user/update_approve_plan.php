<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>

<?php
include 'db_connect.php';  
 
use PHPMailer\PHPMailer\PHPMailer; 
use PHPMailer\PHPMailer\Exception;  
require('../dist/PHPMailer/src/PHPMailer.php');
require('../dist/PHPMailer/src/Exception.php'); 
require('../dist/PHPMailer/src/POP3.php');
require('../dist/PHPMailer/src/SMTP.php'); 

if (isset($_POST['project_id'])) { 
	$project_id = strip_tags($_POST['project_id']);  
	$project_plan = strip_tags($_POST['project_plan']);  
	$description = strip_tags(htmlspecialchars($_POST['description'])); 
    $query="UPDATE project_plan SET  approve_plan=1,a_plan='".date('Y-m-d H:i:s')."',date_approve_plan='".date('Y-m-d')."',desc_plan1='".$description."' WHERE project_plan='".$project_plan."'";
    $exec= mysqli_query($conn,$query);  
    if($exec){        
        //echo "<h5><b>Team Approved Successfully '$management_id' </b></h5>";   
        echo " <script type='text/javascript'>
        $(document).ready(function() {
        Swal.fire({
          title: '성공적으로',
          text: 'Approved Plan Success',
        imageUrl: 'assets/img/logo_step.png',
        text: 'Project ID - $project_id ',
        imageWidth: 400,
        imageHeight: 100,
        imageAlt: 'ILC',
        animation: false
          }).then(function() { 
            window.location.href = './index_team.php?page=project_progress&pages=8';
            })}); 
      </script>";	  
     
      $date_created=date('Y-m-d H:i:s');   
        
      $pgsql1 = mysqli_query($conn, "SELECT * FROM project_list  a 
                                    LEFT JOIN employee b ON a.leader = b.employee_id 
                                    LEFT JOIN team_list c ON a.teams_id=c.teams_id
                                    LEFT JOIN m_dept d ON c.dept_id=c.dept_id
                                    LEFT  JOIN project_final e ON a.project_id=e.project_id
                                    WHERE  a.project_id='".$project_id."' GROUP BY a.project_id");
      $row = mysqli_fetch_array($pgsql1);  
      $employee_id=isset($row['employee_id']) ? $row['employee_id']: '';
      $employee_name=isset($row['employee_name']) ? $row['employee_name']: ''; 
      $email=isset($row['employee_email']) ? $row['employee_email']: '';	    				 
      $dept_name=isset($row['dept_name']) ? $row['dept_name']: '';		  				 
      $teams_id=isset($row['teams_id']) ? $row['teams_id']: '';			  				 
      $leader_id=isset($row['leader_id']) ? $row['leader_id']: '';				 
      $project_name=isset($row['project_name']) ? $row['project_name']: '';			 
      $standard=isset($row['standard']) ? $row['standard']: '';	
      
      $pgsql2 = mysqli_query($conn, "SELECT * FROM project_plan  a  
                                    LEFT  JOIN  project_list b ON b.project_id=a.project_id
                                    LEFT JOIN employee c ON b.mentor=c.employee_id
                                    LEFT JOIN team_list d ON d.teams_id=b.teams_id
                                    LEFT JOIN m_dept e ON e.dept_id=d.dept_id
                                    WHERE   a.project_plan='$project_plan' GROUP BY a.project_plan");
      $r1w = mysqli_fetch_array($pgsql2);  
      $email2=isset($r1w['employee_email']) ? $r1w['employee_email']: '';	


      $laporan="http://10.12.1.60/mydiginov/assets/img/logo_korindo.png";
      $laporan="<h5><b>Perihal : Approval Plan </b></h5>";
      $laporan ="<br/>";
      $laporan .="<br/>";
      $laporan .="<table width=\"100%\" border=\"1\" align=\"center\" cellpadding=\"3\" cellspacing=\"0\">";
      $laporan .="<tr style=\"bgcolor: blue;\">";
      $laporan .="<th style=\"background-color:#b8deff\">Final ID</th><th style=\"background-color:#b8deff\">Project Name</th><th style=\"background-color:#b8deff\">Description</th><th style=\"background-color:#b8deff\">Leader Name</th><th style=\"background-color:#b8deff\">Date Approved</th><th style=\"background-color:#b8deff\">Status</th>";
      $laporan .="</tr>"; 
      $laporan .="<tr>";
      $laporan .="<td>$project_plan</td><td>$project_name</td><td>$standard</td><td>$employee_name</td><td>$date_created</td><td>Approved by Mentor</td>";
      $laporan .="</tr>"; 
      $laporan .="</table>";  
      $laporan .="<p>Silahkan memberikan persetujuan Phase Plan pada aplikasi MyDiginov , <a href='http://10.12.1.60/mydiginov'><b>disini </b></a></p>";
      $laporan .="<br/>";
      $laporan .="<br/>";
      $laporan .="<div> Terima Kasih";
      $laporan .="<br/>";
      $laporan .="<br/>";
      $laporan .="<p>Password : <b>123</b> (default) </p>";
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
       
      $mail->setFrom('korindolic@gmail.com', 'Reminder : Plan Approval <do-not-reply>');  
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
      $mail->addAddress($email); 
      $mail->addAddress('noviadiedwar@korindo.co.id');
      $mail->isHTML(true); 
      
      $mail->Subject = 'MyDiginov : Approval Plan '; 
      
      // Mail body content 
      $bodyContent = '<h4>Approve Plan</h4>'; 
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
    }
    else
    {
        $msg= "Error: " . $query . "<br>" . mysqli_error($conn);
        echo $msg; 
    }
    die;
}
?>