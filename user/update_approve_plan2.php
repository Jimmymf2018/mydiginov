<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>
<?php //error_reporting (E_ALL ^ E_NOTICE);?>
<?php
include 'db_connect.php';   
use PHPMailer\PHPMailer\PHPMailer; 
use PHPMailer\PHPMailer\Exception;  
require('./dist/PHPMailer/src/PHPMailer.php');
require('./dist/PHPMailer/src/Exception.php'); 
require('./dist/PHPMailer/src/POP3.php');
require('./dist/PHPMailer/src/SMTP.php'); 

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
//$project_plan= isset($_GET['project_plan']) ? $_GET['project_plan'] : '';
//$project_id=isset($_GET['project_id']) ? $_GET['project_id'] : ''; 

if (isset($_POST['project_plan'])) {
	$project_id = strip_tags($_POST['project_id']); 
	$project_plan = strip_tags($_POST['project_plan']); 
  //echo $project_id;
  //echo $project_plan; 
/*	$leader  = strip_tags($_POST['leader_id']);
	$mentor = strip_tags($_POST['mentor']);   
	$manager_id = strip_tags($_POST['manager_id']);  */
	$description = strip_tags(htmlspecialchars($_POST['description'])); 
    $query="UPDATE project_plan SET  approve_plan2=1,reject1=0,date_approve_plan2='".date('Y-m-d H:i:s')."',desc_plan2='".$description."' WHERE project_plan='".$project_plan."'";
    $exec= mysqli_query($conn,$query);  
    if($exec){        
        //echo "<h5><b>Team Approved Successfully '$management_id' </b></h5>";   
        echo " <script type='text/javascript'>
        $(document).ready(function() {
        Swal.fire({
          title: '성공적으로',
          text: 'Approved Plan Success',
        imageUrl: 'assets/img/logo_step.png',
        text: 'Approved Plan Success ,Project ID - $project_id ',
        imageWidth: 400,
        imageHeight: 100,
        imageAlt: 'ILC',
        animation: false
          }).then(function() { 
            window.location.href = './index_team.php?page=project_progress&pages=8';
            })}); 
      </script>";	 
      
      
      $date_created=date('Y-m-d H:i:s');   
        
      $pgsql1 = mysqli_query($conn, "SELECT * FROM project_plan  a  
                                    LEFT  JOIN  project_list b ON b.project_id=a.project_id
                                    LEFT JOIN employee c ON b.leader = c.employee_id  
                                    LEFT JOIN team_list d ON d.teams_id=b.teams_id
                                    LEFT JOIN m_dept e ON e.dept_id=d.dept_id
                                    WHERE   a.project_plan='$project_plan' GROUP BY a.project_plan");
      $row = mysqli_fetch_array($pgsql1);  
      $employee_id=isset($row['employee_id']) ? $row['employee_id']: '';
      $employee_name=isset($row['employee_name']) ? $row['employee_name']: ''; 
      $email=isset($row['employee_email']) ? $row['employee_email']: '';	    				 
      $dept_name=isset($row['dept_name']) ? $row['dept_name']: '';		  				 
      $teams_id=isset($row['teams_id']) ? $row['teams_id']: '';							 
      $teams_name=isset($row['teams_name']) ? $row['teams_name']: '';	  
      $project_name=isset($row['project_name']) ? $row['project_name']: '';			 
      $desc_plan=isset($row['desc_plan']) ? $row['desc_plan']: '';				 
      $project_id=isset($row['project_id']) ? $row['project_id']: '';				 
      $code=isset($row['project_plan']) ? $row['project_plan']: '';				 
      $project_id=isset($row['project_id']) ? $row['project_id']: '';	
      
      $pgsql2 = mysqli_query($conn, "SELECT * FROM project_plan  a  
                                    LEFT  JOIN  project_list b ON b.project_id=a.project_id
                                    LEFT JOIN employee c ON b.leader=c.employee_id
                                    LEFT JOIN team_list d ON d.teams_id=b.teams_id
                                    LEFT JOIN m_dept e ON e.dept_id=d.dept_id
                                    WHERE   a.project_plan='$project_plan' GROUP BY a.project_plan");
      $r1w = mysqli_fetch_array($pgsql2);  
      $email2=isset($r1w['employee_email']) ? $r1w['employee_email']: '';	    

      
      $pro= $conn->query("SELECT  *  FROM project_list a left join employee b ON b.employee_id = a.facilitator_id WHERE a.project_id='$project_id'"); 
      while($row= $pro->fetch_assoc()):

      $facilitator_id=$row['facilitator_id'];
      $mentor=$row['mentor'];
  
      $pre= $conn->query("SELECT  *  FROM project_list a left join employee b ON b.employee_id = a.leader WHERE a.project_id='$project_id'"); 
      while($r2w= $pre->fetch_assoc()): 
      $leader=$r2w['employee_name'];         

      $laporan="http://10.12.1.60/mydiginov/assets/img/logo_korindo.png";
      $laporan="<h5><b>Perihal : Plan Approval</b></h5>";
      $laporan ="<br/>";
      $laporan .="<br/>";
      $laporan .="<table width=\"100%\" border=\"1\" align=\"center\" cellpadding=\"3\" cellspacing=\"0\">";
      $laporan .="<tr style=\"bgcolor: blue;\">";
      $laporan .="<th style=\"background-color:#b8deff\">Teams</th><th style=\"background-color:#b8deff\">Project Name</th><th style=\"background-color:#b8deff\">Description</th><th style=\"background-color:#b8deff\">Leader Name</th><th style=\"background-color:#b8deff\">Date Approved</th><th style=\"background-color:#b8deff\">Status</th>";
      $laporan .="</tr>"; 
      $laporan .="<tr>";
      $laporan .="<td>$teams_name</td><td>$project_name</td><td>$desc_plan</td><td>$leader</td><td>$date_created</td><td>Approved by Mentor HO</td>";
      $laporan .="</tr>"; 
      $laporan .="</table>";  
      $laporan .="<p>Silahkan memberikan persetujuan Phase Plan pada aplikasi MyDiginov , <a href='http://10.12.1.60/mydiginov'><b>disini</b></a></p>";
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
       
      //$mail->setFrom('jimmymf@korindo.co.id', 'Reminder : Approval Plan <do-not-reply>');  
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
     //
      /* 
      $mail->addAddress($email2); */
      $mail->addAddress($email); 
       $mail->addAddress('noviadiedwar@korindo.co.id');  
      $mail->isHTML(true); 
      
      $mail->Subject = 'Innovation : Plan Approval'; 
      
      // Mail body content 
      $bodyContent = '<h4>Plan Approved</h4>'; 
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