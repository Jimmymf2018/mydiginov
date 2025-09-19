<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>
<?php 
//ini_set('memory_limit', '-1');
error_reporting(E_ALL);
ini_set('display_errors',1); 
ini_set('log_errors',1);
ini_set('memory_limit', '32M');
ini_set('post_max_size', '16M');
ini_set('upload_max_filesize', '16M');
session_start();   
	
 
use PHPMailer\PHPMailer\PHPMailer; 
use PHPMailer\PHPMailer\Exception;  
require('../dist/PHPMailer/src/PHPMailer.php');
require('../dist/PHPMailer/src/Exception.php'); 
require('../dist/PHPMailer/src/POP3.php');
require('../dist/PHPMailer/src/SMTP.php'); 
	
include 'db_connect.php'; 
 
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

            $project_id=$_POST['project_namex_final'];      
            $project_final=$_POST['code'];     
            $project_y=$_POST['project_y'];  
            $project_target=$_POST['project_target'];  
            $project_unit=$_POST['project_unit'];  
            $project_baseline=$_POST['project_baseline'];   
            $project_result=$_POST['project_result'];  
            $project_achievement=$_POST['project_achievement'];  

            $cost_before=$_POST['cost_before'];  
            $cost_after=$_POST['cost_after'];  
            $cost_saving=$_POST['cost_saving'];   
            //$standard=$_POST['standard'];   

            
            $nos=$_POST['nos'];    
            $standar=$_POST['standar'];    
            $descrip=$_POST['descrip'];    
            $next_title=$_POST['next_title'];    

            $mon_project_y=isset($_POST['xf_project'])? $_POST['xf_project']:''; 
            $mon_project_unit=isset($_POST['xf_unit'])? $_POST['xf_unit']:''; 
            $mon_project_baseline=$_POST['xf_baseline']; 
            $mon_project_target=$_POST['xf_target'];  

            $month1_project=$_POST['f_month1']; 
            $month2_project=$_POST['f_month2']; 
            $month3_project=$_POST['f_month3']; 
            $month4_project=$_POST['f_month4']; 
            $month5_project=$_POST['f_month5']; 
            $month6_project=$_POST['f_month6']; 
            $month7_project=$_POST['f_month7']; 
            $month8_project=$_POST['f_month8']; 
            $month9_project=$_POST['f_month9']; 
            $month10_project=$_POST['f_month10']; 
            $month11_project=$_POST['f_month11']; 
            $month12_project=$_POST['f_month12']; 
            
            $approve_final=0; 
            $date_approve_final=null;  
		  $desc_final1='';       
               

                $pro2= $conn->query("SELECT c.emp1,c.emp2,c.emp3,c.emp4,c.emp5,c.emp6,c.emp7,c.emp8,c.emp9,c.emp10 FROM project_list a  
                                   LEFT JOIN team_list c ON a.teams_id = c.teams_id
                                   WHERE a.project_id='$project_id'");  
                 while($row= $pro2->fetch_assoc()): 
                         $emp1=$row['emp1'];
                         $emp2=$row['emp2'];
                         $emp3=$row['emp3'];
                         $emp4=$row['emp4'];
                         $emp5=$row['emp5'];
                         $emp6=$row['emp6'];
                         $emp7=$row['emp7'];
                         $emp8=$row['emp8'];
                         $emp9=$row['emp9'];
                         $emp10=$row['emp10'];

                         $querya="UPDATE employee SET employee_status=1 WHERE employee_id='".$emp1."'";
                         $exec= mysqli_query($conn,$querya); 
                         $queryb="UPDATE employee SET employee_status=1 WHERE employee_id='".$emp2."'";
                         $exec= mysqli_query($conn,$queryb); 
                         $queryc="UPDATE employee SET employee_status=1 WHERE employee_id='".$emp3."'";
                         $exec= mysqli_query($conn,$queryc); 
                         $queryd="UPDATE employee SET employee_status=1 WHERE employee_id='".$emp4."'";
                         $exec= mysqli_query($conn,$queryd); 
                         $querye="UPDATE employee SET employee_status=1 WHERE employee_id='".$emp5."'";
                         $exec= mysqli_query($conn,$querye); 
                         $queryf="UPDATE employee SET employee_status=1 WHERE employee_id='".$emp6."'";
                         $exec= mysqli_query($conn,$queryf); 
                         $queryg="UPDATE employee SET employee_status=1 WHERE employee_id='".$emp7."'";
                         $exec= mysqli_query($conn,$queryg); 
                         $queryh="UPDATE employee SET employee_status=1 WHERE employee_id='".$emp8."'";
                         $exec= mysqli_query($conn,$queryh); 
                         $queryi="UPDATE employee SET employee_status=1 WHERE employee_id='".$emp9."'";
                         $exec= mysqli_query($conn,$queryi); 
                         $queryj="UPDATE employee SET employee_status=1 WHERE employee_id='".$emp10."'";
                         $exec= mysqli_query($conn,$queryj); 
               endwhile;

          $pro= $conn->query("SELECT  *  FROM project_list a left join employee b ON b.employee_id = a.facilitator_id WHERE a.project_id='$project_id'"); 
          while($row= $pro->fetch_assoc()):

          $facilitator_id=$row['facilitator_id'];
          $mentor=$row['mentor'];
     
          $pre= $conn->query("SELECT  *  FROM project_list a left join employee b ON b.employee_id = a.leader WHERE a.project_id='$project_id'"); 
          while($r2w= $pre->fetch_assoc()): 
          $leader=$r2w['employee_name'];                             

           $fname = strtotime(date('y-m-d H:i')).'_'.$fileName;
         /*  $fname=$_FILES["uploadedFile"]["name"];
               $destination_path = getcwd().DIRECTORY_SEPARATOR;
            $target_path = $destination_path . 'assets/uploads/file/'. basename( $_FILES["uploadedFile"]["name"]);
               @move_uploaded_file($_FILES['uploadedFile']['tmp_name'], $target_path);*/
            $move = move_uploaded_file($fileTmpPath,'assets/uploads/file/'. $fname);  
            
                $sql = "INSERT INTO project_final(project_id, project_final, project_y, project_unit, project_baseline, project_target, project_result, project_achievement, standard, cost_before, cost_after, cost_saving, mon_project_y, mon_project_unit, mon_project_baseline, mon_project_target, month1_project, month2_project, month3_project, month4_project, month5_project, month6_project, month7_project, month8_project, month9_project, month10_project, month11_project, month12_project, file_dok, approve_final, approve_final1, approve_final2, approve_final3, date_approve_final, date_approve_final1, date_approve_final2, date_approve_final3, desc_final, desc_final1, desc_final2, desc_final3, date_reject, date_reject1, date_reject2, date_reject3, reject_final, reject_final1, reject_final2, reject_final3, desc_reject, desc_reject1, desc_reject2, desc_reject3, next_title, status_final, date_created) 
                      VALUES ('$project_id','$project_final','$project_y','$project_unit','$project_baseline','$project_target','$project_result','$project_achievement','','$cost_before','$cost_after','$cost_saving','$mon_project_y','$mon_project_unit','$mon_project_baseline','$mon_project_target','$month1_project','$month2_project','$month3_project','$month4_project','$month5_project','$month6_project','$month7_project','$month8_project','$month9_project','$month10_project','$month11_project','$month12_project','$fname',0, 0, 0,0,NULL,NULL,NULL,NULL,'','','','',NULL,NULL,NULL,NULL,0,0,0,0,'','','','', '$next_title',1, '".date('Y-m-d H:i:s')."')";
                 $move=mysqli_query($conn, $sql);  
                 
                 
                 foreach($nos as $key=>$un){            
                    $conn->query("INSERT INTO  x_itemstandar_final(project_final,project_id, nos,standar, descrip,date_created) VALUES('".$project_final."','".$project_id."','".$un."','".$standar[$key]."', '".$descrip[$key]."','".date('Y-m-d H:i:s')."')");
               // $move2=mysqli_query($conn, $sql2);
                    } 

                    $sql3 = "INSERT INTO y_monitoring(project_id, item, date_input, m1, m2, m3, m4, m5, m6, m7, m8, m9, m10, m11, m12)
                    VALUES ('$project_id','$project_y', '".date('Y-m-d H:i:s')."', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0)";
                    $move3=mysqli_query($conn, $sql3); 
                     
                        if($move){                           
                 

                         $query="UPDATE project_list SET status_project=5 WHERE project_id='".$project_id."'";
                         $exec= mysqli_query($conn,$query);  
                         
                         $querya="UPDATE employee SET employee_status=1 WHERE employee_id='".$facilitator_id."'";
                         $exec= mysqli_query($conn,$querya); 
                         
                         $querya="UPDATE employee SET employee_status=1 WHERE employee_id='".$mentor."'";
                         $exec= mysqli_query($conn,$querya); 


                          if($_SESSION['login_jabatan']<>'208'){   
                            echo "<script type='text/javascript'>
                             $(document).ready(function() {
                             Swal.fire({
                              title: 'Saving Final Successfully',
                              text: 'Saving Final Success',
                              imageUrl: '../assets/img/logo-login.png', 
                              text: 'Great Job ',
                              imageWidth: 400,
                              imageHeight: 100,
                              imageAlt: 'ILC',
                              animation: false
                            }).then(function() { 
                              window.location.href = 'index_team.php?page=project_final_sub_approve&projects=$project_id&code=$project_final&pages=8';
                              })}); 
                            </script>";	 
                          }else{
                            echo "<script type='text/javascript'>
                            $(document).ready(function() {
                            Swal.fire({
                             title: 'Saving Final Successfully',
                             text: 'Saving Final Success',
                             imageUrl: '../assets/img/logo-login.png', 
                             text: 'Great Job ',
                             imageWidth: 400,
                             imageHeight: 100,
                             imageAlt: 'ILC',
                             animation: false
                           }).then(function() { 
                             window.location.href = 'index_team.php?page=project_final_sub_edit&projects=$project_id&code=$project_final&pages=8';
                             })}); 
                           </script>";	 
                          }

                          $date_created=date('Y-m-d H:i:s');   
                     
                          $pgsql1 = mysqli_query($conn, "SELECT * FROM project_list  a 
                                                        LEFT JOIN employee b ON a.mentor = b.employee_id
                                                        LEFT JOIN team_list c ON a.teams_id=c.teams_id
                                                        LEFT JOIN m_dept d ON c.dept_id=c.dept_id
                                                        LEFT  JOIN project_final e ON a.project_id=e.project_id
                                                        WHERE  a.mentor='$mentor' and a.project_id='$project_id'  GROUP BY e.project_final ");
                          $row = mysqli_fetch_array($pgsql1);  
                          $employee_id=isset($row['employee_id']) ? $row['employee_id']: '';
                          $employee_name=isset($row['employee_name']) ? $row['employee_name']: ''; 
                          $email=isset($row['employee_email']) ? $row['employee_email']: '';	    				 
                          $dept_name=isset($row['dept_name']) ? $row['dept_name']: '';		  				 
                          $teams_id=isset($row['teams_id']) ? $row['teams_id']: '';				  				 
                          $teams_name=isset($row['teams_name']) ? $row['teams_name']: '';		 
                          $project_name=isset($row['project_name']) ? $row['project_name']:''; 	 
                          $project_id=isset($row['project_id']) ? $row['project_id']:''; 	 
                          $code=isset($row['project_final']) ? $row['project_final']: ''; 
                        
                          $pro= $conn->query("SELECT  *  FROM project_list a left join employee b ON b.employee_id = a.facilitator_id WHERE a.project_id='$project_id'"); 
                          while($row= $pro->fetch_assoc()):
                          $facilitator_id=$row['facilitator_id'];
                          $mentor=$row['mentor'];
                    
                          $pre= $conn->query("SELECT  *  FROM project_list a left join employee b ON b.employee_id = a.leader WHERE a.project_id='$project_id'"); 
                          while($r2w= $pre->fetch_assoc()): 
                          $leader=$r2w['employee_name'];    


                          $laporan="http://10.12.1.60/mydiginov/assets/img/logo_korindo.png";
                          $laporan="<h5><b>Perihal : Final Approval</b></h5>";
                          $laporan ="<br/>";
                          $laporan .="<br/>";
                          $laporan .="<table width=\"100%\" border=\"1\" align=\"center\" cellpadding=\"3\" cellspacing=\"0\">";
                          $laporan .="<tr style=\"bgcolor: blue;\">";
                          $laporan .="<th style=\"background-color:#b8deff\">Teams</th><th style=\"background-color:#b8deff\">Project Name</th><th style=\"background-color:#b8deff\">Description</th><th style=\"background-color:#b8deff\">Leader Name</th><th style=\"background-color:#b8deff\">Date Created</th>";
                          $laporan .="</tr>"; 
                          $laporan .="<tr>";
                          $laporan .="<td>$teams_name</td><td>$project_name</td><td>$project_y</td><td>$leader</td><td>$date_created</td>";
                          $laporan .="</tr>"; 
                          $laporan .="</table>";  
                          $laporan .="<p>Silahkan memberikan persetujuan Phase Final pada aplikasi MyDiginov , <a href='http://10.12.1.60/mydiginov/index_team.php?page=project_final_email_approve&projects=$project_id&code=$code'><b>disini</b></a></p>";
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
                            
                          
                          $mail->setFrom('korindolic@gmail.com', 'Reminder : Approval Final <do-not-reply>');  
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
                         $mail->addAddress('noviadiedwar@korindo.co.id'); 
                          $mail->isHTML(true); 
                          
                          $mail->Subject = 'MyDiginov - Reminder : Final Approval'; 
                          
                          // Mail body content 
                          $bodyContent = '<h4>Reminder Final to Approve</h4>'; 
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
                              echo "Error: " . $sql . "<br>" . $conn->error;
                         }   
                    endwhile;
                    endwhile;
                    } 
                    else 
                    { 
                         echo "<script>Swal.fire({
                              title: '<i>Danger</i>', 
                              html: 'Final Saving',  
                              confirmButtonText: 'Back', 
                            });</script>";
                            echo '<script language="javascript">
                                swal("Astaga!","Message!","Final can not be saving").then(() => { 
                              window.history.back(); });
                              </script>';/**/  
                    }   
        exit; 
                }
                   
 /* VALUES ('".$dept_id."','".$jabat_id."','".$company_id."','".$management_id."','".$facilitator_id."','".$secretary_id."','".$teams_id."','".$teams_name."','".$slogan_teams."','".$approve1."','".$date_approve1."','".$description1."','".$leader_id."','".$approve2."','".$date_approve2."','".$description2."','".$approve3."','".$date_approve3."','".$description3."','".$file_dok."','".date('Y-m-d H:i:s')."')";*/

?>