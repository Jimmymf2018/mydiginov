<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>
<?php 
ini_set('memory_limit', '-1');
	
include 'db_connect.php';

session_start();   
use PHPMailer\PHPMailer\PHPMailer; 
use PHPMailer\PHPMailer\Exception;  
require('dist/PHPMailer/src/PHPMailer.php');
require('dist/PHPMailer/src/Exception.php'); 
require('dist/PHPMailer/src/POP3.php');
require('dist/PHPMailer/src/SMTP.php'); 

 
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
if($_POST['submit']) {    

  if (isset($_FILES['uploadedFile']) && $_FILES['uploadedFile']['error'] === UPLOAD_ERR_OK) { 

            $fileTmpPath = $_FILES['uploadedFile']['tmp_name'];
            $fileName = $_FILES['uploadedFile']['name'];
            $fileSize = $_FILES['uploadedFile']['size'];
            $fileType = $_FILES['uploadedFile']['type'];
            $fileNameCmps = explode(".", $fileName);
            $fileExtension = strtolower(end($fileNameCmps));

            $company_id=$_POST['company_id'];  
            $length = 15;    
            $count= $conn->query("SELECT count(*)as tot  FROM  blitz_improvement WHERE company_id='$company_id'"); 
            while($pow= $count->fetch_assoc()):
            $ngen = $pow['tot'];
            $run = sprintf("%'.05d\n", $ngen+1);
            $comp= $_SESSION['login_company_subname_title'] ;  
            $code= trim(substr(('BL'.$comp.date("y").$run),0,$length));

            $username=$_POST['username']; 		 
            $title=$_POST['title'];							  	
            $problem=$_POST['problem']; 
            $improvement=$_POST['improvement']; 
            $impact=$_POST['impact']; 
            $saving_cost=$_POST['saving_cost'];  
            $facilitator=$_POST['facilitator'];  
            $fea=$_POST['fea'];  
            $promotor=$_POST['manager_id'];    
            $dept_id=$_POST['dept_id'];  
            $approve_blitz1='';
            $approve_blitz2='';
            $approve_blitz3='';
            $reject_blitz1='';
            $reject_blitz2='';
            $reject_blitz3='';
            $status_blitz=''; 
            $date_created=date('Y-m-d');   
                
               $fname = strtotime(date('y-m-d H:i')).'_'.$fileName;
               $move = move_uploaded_file($fileTmpPath,'assets/uploads/file/blitz/'. $fname);  
    
                $sql = "INSERT INTO blitz_improvement(code_blitz,title,problem,improvement,impact,saving_cost,file_dok,username, facilitator,fea,promotor,company_id,dept_id,approve_blitz1, approve_blitz2,approve_blitz3,reject_blitz1, reject_blitz2,reject_blitz3, status_blitz, date_created) 
                        VALUES ( '$code', '$title','$problem', '$improvement', '$impact', '$saving_cost','$fname','$username','$facilitator','$fea','$promotor','$company_id','$dept_id','$approve_blitz1', '$approve_blitz2', '$approve_blitz3', '$reject_blitz1', '$reject_blitz2', '$reject_blitz3', 1,'".date('Y-m-d H:i:s')."')";
                 $move=mysqli_query($conn, $sql);      
 
                            if($move){     
    
                               
                                echo "<script type='text/javascript'>
                                $(document).ready(function() {
                                Swal.fire({
                                  title: 'Saving Blitz Improvement Successfully',
                                  text: 'Saving Blitz Improvement Success',
                                  imageUrl: 'assets/img/Logo_Login.png', 
                                  text: 'Great Job ',
                                  imageWidth: 400,
                                  imageHeight: 100,
                                  imageAlt: 'ILC',
                                  animation: false
                                }).then(function() { 
                                  window.location.href = 'index_team.php?page=blitz_improvement&code=$code&pages=8';
                                  })}); 
                                </script>";	
                              /*  foreach($x_no as $key=>$un){ 
                                  $conn->query('INSERT INTO x_problem_do (project_id, x_no, x_problem, x_improvement,x_when, date_created) VALUES ("'.$project_id.'","'.$un.'", "'.$x_problem[$key].'",  "'.$x_improvement[$key].'","'.$x_when[$key].'","'.date('Y-m-d H:i:s').'") ');
                                }     */ 
                                
                            } 
                            else 
                            {
                                  echo "Error: " . $sql . "<br>" . $conn->error;
                            }  

                                   
                     
                         $pgsql1 = mysqli_query($conn, "SELECT * FROM blitz_improvement  a 
                                                       LEFT JOIN employee b ON a.facilitator = b.employee_id  
                                                       WHERE  a.code_blitz='$code'");
                         $row = mysqli_fetch_array($pgsql1);  
                         $employee_id=isset($row['employee_id']) ? $row['employee_id']: '';
                         $employee_name=isset($row['employee_name']) ? $row['employee_name']: ''; 
                         $email=isset($row['employee_email']) ? $row['employee_email']: '';	    				 
                         $dept_name=isset($row['dept_name']) ? $row['dept_name']: '';	 				 
                         $title=isset($row['title']) ? $row['title']: '';							  				 
                         $problem=isset($row['problem']) ? $row['problem']: '';								 
                         $facilitator=isset($row['facilitator']) ? $row['facilitator']: '';				  
                         $impact=isset($row['improvement']) ? $row['improvement']: ''; 		 
                         $impact=isset($row['impact']) ? $row['impact']: ''; 
                         $saving_cost=isset($row['saving_cost']) ? $row['saving_cost']: ''; 

                         $pro= $conn->query("SELECT  *  FROM blitz_improvement a left join employee b ON b.employee_id = a.facilitator WHERE a.facilitator='$facilitator'"); 
                         while($r1w= $pro->fetch_assoc()): 
                         $employee_email1=$r1w['employee_email'];
                   /*
                         $pre= $conn->query("SELECT  *  FROM blitz_improvement a left join employee b ON b.employee_id = a.fea WHERE a.fea='$fea'"); 
                         while($r2w= $pre->fetch_assoc()): 
                         $employee_email2=$r2w['employee_email'];

                         $pra= $conn->query("SELECT  *  FROM blitz_improvement a left join employee b ON b.employee_id = a.promotor WHERE a.promotor='$promotor'"); 
                         while($r3w= $pra->fetch_assoc()): 
                        $employee_email3=$r3w['employee_email'];*/

                         $laporan="http://10.12.1.60/mydiginov/assets/img/logo_korindo.png";
                         $laporan="<h5><b>Perihal : Blitz Improvement</b></h5>";
                         $laporan ="<br/>";
                         $laporan .="<br/>";
                         $laporan .="<table width=\"100%\" border=\"1\" align=\"center\" cellpadding=\"3\" cellspacing=\"0\">";
                         $laporan .="<tr style=\"bgcolor: blue;\">";
                         $laporan .="<th style=\"background-color:#b8deff\">Blitz ID</th><th style=\"background-color:#b8deff\">Title</th><th style=\"background-color:#b8deff\">Problem</th><th style=\"background-color:#b8deff\">Impact</th><th style=\"background-color:#b8deff\">Saving Cost</th><th style=\"background-color:#b8deff\">Date Created</th>";
                         $laporan .="</tr>"; 
                         $laporan .="<tr>";
                         $laporan .="<td>$code</td><td>$title</td><td>$problem</td><td>$impact</td><td>$saving_cost</td><td>$date_created</td>";
                         $laporan .="</tr>"; 
                         $laporan .="</table>";  
                        // $laporan .="<p>Silahkan memberikan persetujuan Blitz Improvement pada aplikasi Innovation Promis , <a href='http://192.168.66.81/buninjo_innovation/index_team.php?page=blitz_improvement_approve&code=$code&facilitator=$facilitator'><b>disini</b></a></p>";
                         $laporan .="<br/>";
                         $laporan .="<br/>";
                        // $laporan .="<div> Terima Kasih";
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
                         $mail->setFrom('korindolic@gmail.com', 'Reminder : Approval Blitz Improvement <do-not-reply>');  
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
                         //  $mail->addAddress('jimmymf@korindo.co.id');  
                        $mail->addAddress('korindolic@gmail.com'); 
                      //  $mail->addAddress('jimmymf@korindo.co.id'); 
                         //$mail->addAddress($email); 
                         //$employee_email1 
                        $mail->addAddress($employee_email1); 
                         /*$mail->addAddress($employee_email2); 
                         $mail->addAddress($employee_email3); */
                         $mail->isHTML(true); 
                         
                         $mail->Subject = 'Innovation Promis - Reminder : Blitz Improvement Approval'; 
                         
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
                                        echo 'Message has been sent '.$code; 
                                   }   
    
                           endwhile;
                           endwhile; 
                } 
                else 
                { 
                     echo "<script>Swal.fire({
                          title: '<i>Danger</i>', 
                          html: 'Check Saving',  
                          confirmButtonText: 'Back', 
                        });</script>";
                        echo '<script language="javascript">
                            swal("Astaga!","Message!","Check can not be saving").then(() => { 
                          window.history.back(); });
                          </script>';/**/  
                }   
           
        exit; 
                
 /* VALUES ('".$dept_id."','".$jabat_id."','".$company_id."','".$management_id."','".$facilitator_id."','".$secretary_id."','".$teams_id."','".$teams_name."','".$slogan_teams."','".$approve1."','".$date_approve1."','".$description1."','".$leader_id."','".$approve2."','".$date_approve2."','".$description2."','".$approve3."','".$date_approve3."','".$description3."','".$file_dok."','".date('Y-m-d H:i:s')."')";*/
                  }
?>