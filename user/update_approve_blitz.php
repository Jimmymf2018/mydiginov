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

if (isset($_POST['code_blitz'])) {  
	$code_blitz = strip_tags($_POST['code_blitz']);   
	$facilitator = strip_tags($_POST['facilitator']);   
	$description = strip_tags(htmlspecialchars($_POST['description'])); 
    $query="UPDATE  blitz_improvement SET  approve_blitz1=1,reject_blitz1=0,date_approve_blitz1='".date('Y-m-d H:i:s')."',desc_blitz1='".$description."' WHERE code_blitz='".$code_blitz."'";
    $exec= mysqli_query($conn,$query);  
    if($exec){        
        //echo "<h5><b>Team Approved Successfully '$management_id' </b></h5>";   
        echo " <script type='text/javascript'>
        $(document).ready(function() {
        Swal.fire({
          title: '성공적으로',
          text: 'Approved Improvement Success',
        imageUrl: '../assets/img/logo_step.png',
        text: 'Approved Blitz Improvement Success ,Blitz ID - $code_blitz ',
        imageWidth: 400,
        imageHeight: 100,
        imageAlt: 'ILC',
        animation: false
          }).then(function() { 
            window.location.href = './index_team.php?page=dashboard&pages=8';
            })}); 
      </script>";	 
      
      
      $date_created=date('Y-m-d H:i:s');   
        
      $pgsql1 = mysqli_query($conn, "SELECT * FROM blitz_improvement  a 
                                    LEFT JOIN employee b ON a.fea = b.employee_id  
                                    WHERE a.fea='$fea' and  a.code_blitz='$code_blitz'");
      $row = mysqli_fetch_array($pgsql1);  
      $employee_id=isset($row['employee_id']) ? $row['employee_id']: '';
      $employee_name=isset($row['employee_name']) ? $row['employee_name']: ''; 
      $email=isset($row['employee_email']) ? $row['employee_email']: ''; 
      $problem=isset($row['problem']) ? $row['problem']: '';				 
      $improvement=isset($row['improvement']) ? $row['improvement']: ''; 		 
      $impact=isset($row['impact']) ? $row['impact']: ''; 
      $saving_cost=isset($row['saving_cost']) ? $row['saving_cost']: ''; 
      
       
      $laporan="http://10.12.1.60/mydiginov/assets/img/logo_korindo.png";
      $laporan="<h5><b>Perihal : Blitz Improvement Approval</b></h5>";
      $laporan ="<br/>";
      $laporan .="<br/>";
      $laporan .="<table width=\"100%\" border=\"1\" align=\"center\" cellpadding=\"3\" cellspacing=\"0\">";
      $laporan .="<tr style=\"bgcolor: blue;\">";
      $laporan .="<th style=\"background-color:#b8deff\">Blitz ID</th><th style=\"background-color:#b8deff\">Problem</th><th style=\"background-color:#b8deff\">Improvement</th><th style=\"background-color:#b8deff\">Impact</th><th style=\"background-color:#b8deff\">Date Created</th><th style=\"background-color:#b8deff\">Status</th>";
      $laporan .="</tr>"; 
      $laporan .="<tr>";
      $laporan .="<td>$code_blitz</td><td>$problem</td><td>$improvement</td><td>$impact</td><td>$date_created</td><td>Approved by Facilitator</td>";
      $laporan .="</tr>"; 
      $laporan .="</table>";  
      $laporan .="<p>Silahkan memberikan persetujuan Phase Blitz Improvement pada aplikasi MyDiginov , <a href='http://192.168.66.81/buninjo_MyDiginov/index_email.php?page=blitz_improvement_approve&code=$code_blitz&fea=$fea'><b>disini</b></a></p>";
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
                            
      $mail->SMTPOptions = array(
        'ssl' => array(
             'verify_peer' => false,
             'verify_peer_name' => false,
             'allow_self_signed' => true
        )
        );
      
      
      
      //$mail->setFrom('jimmymf@korindo.co.id', 'Reminder : Approval Plan <do-not-reply>');  
      $mail->setFrom('jimbeamgunz09@gmail.com', 'Reminder : Approval Blitz Improvement <do-not-reply>'); 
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
    //  $mail->addAddress($email); 
      //$mail->addAddress($email); 
      $mail->isHTML(true); 
      
      $mail->Subject = 'MyDiginov - Reminder : Check Approval'; 
      
      // Mail body content 
      $bodyContent = '<h4>Reminder Blitz Improvement to Approve</h4>'; 
      $bodyContent .= '<b>'.$dept_name.'</b></p>';  
      //$bodyContent .= '<p>Password anda akan berakhir dalam $asss hari lagi';
      $bodyContent .=$laporan;
      $bodyContent .="<h5><a href='#'> Copyright 2023</a></h5>";
      $mail->Body    = $bodyContent; 
      
                // Send email 
                if(!$mail->send()) { 
                      echo 'Message could not be sent. Mailer Error: '.$mail->ErrorInfo; 
                } else { 
                    //  echo 'Message has been sent '.$teams_id; 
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