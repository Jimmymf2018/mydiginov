<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>

<?php
include 'db_connect.php';  
  

if (isset($_GET['emp_id'])) { 
	$emp_id = strip_tags($_GET['emp_id']);    
	//$leader  = strip_tags($_POST['leader_id']); 
    $query="DELETE FROM users WHERE employee_id ='".$emp_id."' and login=0";
    $exec= mysqli_query($conn,$query);  
    $query2="DELETE FROM employee WHERE employee_id ='".$emp_id."' and employee_status=1";
    $exec2= mysqli_query($conn,$query2);  
    if($exec){        
        //echo "<h5><b>Team Approved Successfully '$management_id' </b></h5>";   
        echo " <script type='text/javascript'>
        $(document).ready(function() {
        Swal.fire({
          title: '성공적으로',
          text: 'Delete Success',
        imageUrl: '../assets/img/logo_step.png',
        text: 'Delete Success  ',
        imageWidth: 400,
        imageHeight: 100,
        imageAlt: 'ILC',
        animation: false
          }).then(function() { 
            window.location.href = './index_team.php?page=user_list_view&pages=8';
            })}); 
      </script>";	 
      
      /*
      $date_created=date('Y-m-d H:i:s');   
        
      $pgsql1 = mysqli_query($conn, "SELECT * FROM project_do  a  
                                    LEFT  JOIN  project_list b ON b.project_id=a.project_id
                                    LEFT JOIN employee c ON b.manager_id = c.employee_id
                                    LEFT JOIN team_list d ON d.teams_id=b.teams_id
                                    LEFT JOIN m_dept e ON e.dept_id=d.dept_id
                                    WHERE b.mentor='".$_SESSION['login_emp']."' and a.project_do='$project_do' GROUP BY a.project_do");
      $row = mysqli_fetch_array($pgsql1);  
      $employee_id=isset($row['employee_id']) ? $row['employee_id']: '';
      $employee_name=isset($row['employee_name']) ? $row['employee_name']: ''; 
      $email=isset($row['employee_email']) ? $row['employee_email']: '';	    				 
      $dept_name=isset($row['dept_name']) ? $row['dept_name']: '';		  				 
      $teams_id=isset($row['teams_id']) ? $row['teams_id']: '';					 
      $teams_name=isset($row['teams_name']) ? $row['teams_name']: '';	 		 
      $project_name=isset($row['project_name']) ? $row['project_name']: '';			 
      $desc_do=isset($row['desc_do']) ? $row['desc_do']: '';				 
      $project_id=isset($row['project_id']) ? $row['project_id']: '';				 
      $code=isset($row['project_do']) ? $row['project_do']: '';	 		 
      
      
      $pro= $conn->query("SELECT  *  FROM project_list a left join employee b ON b.employee_id = a.facilitator_id WHERE a.project_id='$project_id'"); 
      while($row= $pro->fetch_assoc()):

      $facilitator_id=$row['facilitator_id'];
      $mentor=$row['mentor'];
 
      $pre= $conn->query("SELECT  *  FROM  employee   WHERE  employee_id='$leader'"); 
      while($r2w= $pre->fetch_assoc()): 
       $leader_name=$r2w['employee_name'];         

      $laporan="http://192.168.66.81/buninjo_innovation/assets/img/logo_korindo.png";
      $laporan="<h5><b>Perihal : Do Approval</b></h5>";
      $laporan ="<br/>";
      $laporan .="<br/>";
      $laporan .="<table width=\"100%\" border=\"1\" align=\"center\" cellpadding=\"3\" cellspacing=\"0\">";
      $laporan .="<tr style=\"bgcolor: blue;\">";
      $laporan .="<th style=\"background-color:#b8deff\">Teams</th><th style=\"background-color:#b8deff\">Project Name</th><th style=\"background-color:#b8deff\">Description</th><th style=\"background-color:#b8deff\">Leader Name</th><th style=\"background-color:#b8deff\">Date Created</th><th style=\"background-color:#b8deff\">Status</th>";
      $laporan .="</tr>"; 
      $laporan .="<tr>";
      $laporan .="<td>$teams_name</td><td>$project_name</td><td>$desc_do</td><td>$leader_name</td><td>$date_created</td><td>Approved by Mentor</td>";
      $laporan .="</tr>"; 
      $laporan .="</table>";  
      $laporan .="<p>Silahkan memberikan persetujuan Phase Do pada aplikasi IPROMIS , <a href='http://192.168.66.81/buninjo_innovation/index_team.php?page=project_do_email_approve&projects=$project_id&code=$code'><b>disini</b></a></p>";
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
      
      
      //$mail->setFrom('jimmymf@korindo.co.id', 'Reminder : Approval Plan <do-not-reply>');  
      $mail->setFrom('jimbeamgunz09@gmail.com', 'Reminder : Approval Plan <do-not-reply>'); 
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

                      * /
      //$mail->addCC('cc@example.com'); 
      //$mail->addBCC('bcc@example.com');  
      //$mail->addAddress('jimbeamgunz09@gmail.com'); 
       $mail->addAddress($email); 
      //$mail->addAddress($email); 
      $mail->isHTML(true); 
      
      $mail->Subject = 'IPROMIS - Reminder : Do Approval'; 
      
      // Mail body content 
      $bodyContent = '<h4>Reminder Do to Approve</h4>'; 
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
       endwhile;*/
    }
    else
    {
        echo " <script type='text/javascript'>
        $(document).ready(function() {
        Swal.fire({
          title: '성공적으로',
          text: 'Cant Delete User',
        imageUrl: '../assets/img/logo_step.png',
        text: 'Delete Error  ',
        type: 'error' 
        imageWidth: 400,
        imageHeight: 100,
        imageAlt: 'ILC',
        animation: false
          }).then(function() { 
            window.location.href = './index_team.php?page=user_list_view&pages=8';
            })}); 
      </script>";	 
    }
    die;
}
?>