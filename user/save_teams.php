<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>
<?php 
//ini_set('memory_limit', '-1');
	
include 'db_connect.php';

session_start();   
use PHPMailer\PHPMailer\PHPMailer; 
use PHPMailer\PHPMailer\Exception;  
require('../dist/PHPMailer/src/PHPMailer.php');
require('../dist/PHPMailer/src/Exception.php'); 
require('../dist/PHPMailer/src/POP3.php');
require('../dist/PHPMailer/src/SMTP.php'); 

                //window.location.href = 'index_team.php?page=team_register&pages=26'; 
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
if($_POST['submit']) {  
     if($_FILES['img']['name']==null) { 
          echo "<script type='text/javascript'>
            $(document).ready(function() {
            swal({ 
                title: 'No Picture',
                allowOutsideClick: false,
                imageUrl: '../assets/img/logo_login.png',
                text: 'Picture is Empty',
                type: 'error' 
            }).then(function(isConfirm) { 
               location.reload();
          } else {
                window.location.href = 'index_team.php?page=team_register'; 
               } })}); 
            </script>";   
     }
     else
     {  
        $name       = $_FILES['img']['name'];  
        $temp_name  = $_FILES['img']['tmp_name'];  
          if($name && !empty($name)){
               $length = 15;    
               $count= $conn->query("SELECT count(*)as tot  FROM team_list"); 
               while($pow= $count->fetch_assoc()):
               $ngen = $pow['tot'];
               $run = sprintf("%'.05d\n", $ngen+1);
               $comp= $_SESSION['login_inov_company_subname_title'] ;  
               $code= substr(('T'.$comp.date("y").$run),0,$length);

                //$code= substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length);  
                $dept_id=$_POST['dept_id'];
                $jabat_id='';
                $company_id=$_POST['company_id'];
                $user_id=$_POST['id'];
                $management_id=$_POST['management_id'];
                $facilitator_id=$_POST['facilitator_id'];
                $secretary_id=$_POST['secretary_id'];
                $leader_id=$_POST['leader_id'];
                $teams_id=trim($code);
                $teams_name=$_POST['teams_name'];
                $slogan_teams=$_POST['slogan_teams'];  
              //  $teams_member = implode(',', $_POST['teams_member']);
                $approve1=0;
                $date_approve1='';
                $description1='';
                $approve2=0;
                $date_approve2='';
                $description2='';
                $approve3=0;
                $date_approve3='';
                $description3='';    

              //  $emplist=$_POST['emplist'];
                $project_id='';
               // $emp=$_POST['emp1']; 
                $emp1= !empty($_POST['emp1']) ? $_POST['emp1'] : '';   
                $emp2= !empty($_POST['emp2']) ? $_POST['emp2'] : '';   
                $emp3= !empty($_POST['emp3']) ? $_POST['emp3'] : '';   
                $emp4= !empty($_POST['emp4']) ? $_POST['emp4'] : '';   
                $emp5= !empty($_POST['emp5']) ? $_POST['emp5'] : '';   
                $emp6= !empty($_POST['emp6']) ? $_POST['emp6'] : '';   
                $emp7= !empty($_POST['emp7']) ? $_POST['emp7'] : '';   
                $emp8= !empty($_POST['emp8']) ? $_POST['emp8'] : '';   
                $emp9= !empty($_POST['emp9']) ? $_POST['emp9'] : '';   
                $emp10= !empty($_POST['emp10']) ? $_POST['emp10'] : '';   
              /*  $emp2=$_POST['emp2']; 
                $emp3=$_POST['emp3']; 
                $emp4=$_POST['emp4']; 
                $emp5=$_POST['emp5']; 
                $emp6=$_POST['emp6']; 
                $emp7=$_POST['emp7']; 
                $emp8=$_POST['emp8']; 
                $emp9=$_POST['emp9']; 
                $emp10=$_POST['emp10'];    */

             //  $tgl = date($date_created,'Y-m-d');
              // $date =  $_POST['date_created'];
              // $tgl = strtotime('Y-m-d', $date);   
			 $fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
			 $move = move_uploaded_file($_FILES['img']['tmp_name'],'assets/uploads/tim/'. $fname); 
                if ($_FILES['img']['size'] < 307200) 
                {                     
                  $sql = "INSERT INTO team_list(dept_id, company_id, management_id, facilitator_id, secretary_id, teams_id, teams_name, slogan_teams, approve1, date_approve1, description1, leader_id,  emp1, emp2, emp3, emp4, emp5, emp6, emp7, emp8, emp9, emp10,approve2, date_approve2, description2, approve3, date_approve3, description3, file_image,user_id,status_team,date_created) 
                        VALUES ('$dept_id','$company_id','$management_id','$facilitator_id','$secretary_id','$teams_id','$teams_name','$slogan_teams','$approve1','$date_approve1','$description1','$leader_id','$emp1','$emp2', '$emp3', '$emp4', '$emp5', '$emp6', '$emp7', '$emp8', '$emp9', '$emp10','$approve2','$date_approve2','$description2','$approve3','$date_approve3','$description3','$fname','$user_id',1,'".date('Y-m-d H:i:s')."')";
                 mysqli_query($conn, $sql);                

                /* $sql2 = "INSERT INTO approved_team(teams_id, facilitator_id, dept_id, company_id, date_approved, approved_status) 
                          VALUES ('$teams_id','$facilitator_id','$dept_id','$company_id','$date_approve1','$approve1')";
                 mysqli_query($conn, $sql2);*/
                 
                 $sqlfac = "INSERT INTO teams_sheet(teams_id, project_id,company_id, emp,level_emp, date_teams,status_team) 
                 VALUES ('$teams_id', '$project_id','$company_id', '$facilitator_id',2,'".date('Y-m-d H:i:s')."',1)";
                 mysqli_query($conn, $sqlfac);  

                 $sqlsec = "INSERT INTO teams_sheet(teams_id, project_id,company_id, emp, level_emp,date_teams,status_team) 
                 VALUES ('$teams_id', '$project_id','$company_id', '$secretary_id',3,'".date('Y-m-d H:i:s')."',1)";
                 mysqli_query($conn, $sqlsec); 

                 $sqlmag = "INSERT INTO teams_sheet(teams_id, project_id,company_id, emp, level_emp,date_teams,status_team) 
                 VALUES ('$teams_id', '$project_id','$company_id', '$management_id',1,'".date('Y-m-d H:i:s')."',1)";
                 mysqli_query($conn, $sqlmag); 

                 $sqllea = "INSERT INTO teams_sheet(teams_id, project_id,company_id, emp,level_emp, date_teams,status_team) 
                 VALUES ('$teams_id', '$project_id','$company_id', '$leader_id',4,'".date('Y-m-d H:i:s')."',1)";
                 mysqli_query($conn, $sqllea); 

                 $query5="UPDATE employee SET employee_status=2 WHERE employee_id='".$leader_id."'";
                 $exec= mysqli_query($conn,$query5); 
                 $query6="UPDATE employee SET employee_status=2 WHERE employee_id='".$secretary_id."'";
                 $exec= mysqli_query($conn,$query6); 

                 $querya="UPDATE employee SET employee_status=2 WHERE employee_id='".$emp1."'";
                 $exec= mysqli_query($conn,$querya); 
                 $queryb="UPDATE employee SET employee_status=2 WHERE employee_id='".$emp2."'";
                 $exec= mysqli_query($conn,$queryb); 
                 $queryc="UPDATE employee SET employee_status=2 WHERE employee_id='".$emp3."'";
                 $exec= mysqli_query($conn,$queryc); 
                 $queryd="UPDATE employee SET employee_status=2 WHERE employee_id='".$emp4."'";
                 $exec= mysqli_query($conn,$queryd); 
                 $querye="UPDATE employee SET employee_status=2 WHERE employee_id='".$emp5."'";
                 $exec= mysqli_query($conn,$querye); 
                 $queryf="UPDATE employee SET employee_status=2 WHERE employee_id='".$emp6."'";
                 $exec= mysqli_query($conn,$queryf); 
                 $queryg="UPDATE employee SET employee_status=2 WHERE employee_id='".$emp7."'";
                 $exec= mysqli_query($conn,$queryg); 
                 $queryh="UPDATE employee SET employee_status=2 WHERE employee_id='".$emp8."'";
                 $exec= mysqli_query($conn,$queryh); 
                 $queryi="UPDATE employee SET employee_status=2 WHERE employee_id='".$emp9."'";
                 $exec= mysqli_query($conn,$queryi); 
                 $queryj="UPDATE employee SET employee_status=2 WHERE employee_id='".$emp10."'";
                 $exec= mysqli_query($conn,$queryj); 
                 
/**//*
                    if($emp1>0 ) //||$emp2>0 || $emp3>0 || $emp4>0 || $emp5>0 || $emp6>0 ||$emp7>0 || $emp8>0 || $emp9>0 || $emp10>0 
                    { 
                          $sql1 = "INSERT INTO teams_sheet(teams_id, project_id,company_id, emp,level_emp, date_teams,status_team) 
                         VALUES ('$teams_id', '$project_id','$company_id', '$emp1',5,'".date('Y-m-d H:i:s')."',1)";
                         mysqli_query($conn, $sql1);  
                    }else{}
                    if($emp2>0){ 
                         $sql2 = "INSERT INTO teams_sheet(teams_id, project_id,company_id, emp,level_emp, date_teams,status_team) 
                        VALUES ('$teams_id', '$project_id','$company_id', '$emp2',5,'".date('Y-m-d H:i:s')."',1)";
                        mysqli_query($conn, $sql2);   
                    }else{}

                    if($emp3>0){ 
                         $sql3 = "INSERT INTO teams_sheet(teams_id, project_id,company_id, emp,level_emp, date_teams,status_team) 
                         VALUES ('$teams_id', '$project_id','$company_id', '$emp3',5,'".date('Y-m-d H:i:s')."',1)";
                         mysqli_query($conn, $sql3);  
                    }else{}
    
                    if($emp4>0){ 
                         $sql4 = "INSERT INTO teams_sheet(teams_id, project_id,company_id, emp,level_emp, date_teams,status_team) 
                         VALUES ('$teams_id', '$project_id','$company_id', '$emp4',5,'".date('Y-m-d H:i:s')."',1)";
                         mysqli_query($conn, $sql4);  
                    }else{}
  
                    if($emp5>0){ 
                         $sql5 = "INSERT INTO teams_sheet(teams_id, project_id,company_id, emp,level_emp, date_teams,status_team) 
                         VALUES ('$teams_id', '$project_id','$company_id', '$emp5',5,'".date('Y-m-d H:i:s')."',1)";
                         mysqli_query($conn, $sql5);  
                    }else{}
  
                    if($emp6>0){ 
                         $sql6 = "INSERT INTO teams_sheet(teams_id, project_id,company_id, emp,level_emp, date_teams,status_team) 
                         VALUES ('$teams_id', '$project_id','$company_id', '$emp6',5,'".date('Y-m-d H:i:s')."',1)";
                         mysqli_query($conn, $sql6);  
                    }else{}
 
                    if($emp7>0){ 
                         $sql7 = "INSERT INTO teams_sheet(teams_id, project_id,company_id, emp,level_emp, date_teams,status_team) 
                         VALUES ('$teams_id', '$project_id','$company_id', '$emp7',5,'".date('Y-m-d H:i:s')."',1)";
                         mysqli_query($conn, $sql7);  
                         
                    }else{}

                    if($emp8>0){ 
                    $sql8 = "INSERT INTO teams_sheet(teams_id, project_id,company_id, emp,level_emp, date_teams,status_team) 
                         VALUES ('$teams_id', '$project_id','$company_id', '$emp8',5,'".date('Y-m-d H:i:s')."',1)";
                         mysqli_query($conn, $sql8); 
                    }else{}
  
                    if($emp9>0){ 
                         $sql9 = "INSERT INTO teams_sheet(teams_id, project_id,company_id, emp,level_emp, date_teams,status_team) 
                         VALUES ('$teams_id', '$project_id','$company_id', '$emp9',5,'".date('Y-m-d H:i:s')."',1)";
                         mysqli_query($conn, $sql9);  
                    }else{}
    
                    if($emp10>0){ 
                         $sql10 = "INSERT INTO teams_sheet(teams_id, project_id,company_id, emp,level_emp, date_teams,status_team) 
                         VALUES ('$teams_id', '$project_id','$company_id', '$emp10',5,'".date('Y-m-d H:i:s')."',1)";
                         mysqli_query($conn, $sql10);  
                    }else{}
                         */

                   /* foreach($emplist as $key=>$un){  
                         $sql10 = "INSERT INTO teams_sheet(teams_id, project_id,company_id, emp,level_emp, date_teams,status_team) 
                         VALUES ('$teams_id', '$project_id','$company_id', '$emplist[$key]',5,'".date('Y-m-d H:i:s')."',1)";
                         mysqli_query($conn, $sql10);  
                    }
                         */      /*   for($i=0;$i<count($_POST['emp1']);$i++){
                                   $emp = $_POST['emp1'][$i];
                                   if($emp==0){ 
                                        }
                                   else{ 
                                        $sql2 = "INSERT INTO teams_sheet(teams_id, project_id,company_id, emp,level_emp, date_teams,status_team) 
                                        VALUES ('$teams_id', '$project_id','$company_id', '$emp',5,'".date('Y-m-d H:i:s')."',1)";
                                        mysqli_query($conn, $sql2);  
                                   }
                              }*/ 

                 if($move){     
                              // echo "<script>alert('The $tgl Team $teams_id has been $secretary_id saved $facilitator_id and neatly $emp3 arranged  $emp1');
                              // window.location.href='./index_team.php?page=team_home&pages=7';</script>";
                              // header("Location: {$_SERVER['HTTP_REFERER']}");
                              // header("Location:http://localhost/buninjo_innovation/index_mng.php?page=team_list");
                             echo "<script type='text/javascript'>
                             $(document).ready(function() {
                             Swal.fire({
                              title: 'Successfully',
                              text: 'Saving Success',
                              imageUrl: '../assets/img/logo_login.png', 
                              text: 'Nice Job ',
                              imageWidth: 400,
                              imageHeight: 100,
                              imageAlt: 'ILC',
                              animation: false
                            }).then(function() { 
                              window.location.href = 'index_team.php?page=team_new_edit&teams=$teams_id&pages=8';
                              })}); 
                            </script>";	
                            
                                   
                         } 
                         else 
                         {
                              echo "Error: " . $sql . "<br>" . $conn->error;
                         }  
                  

                     $date_created=date('Y-m-d H:i:s');   
                     
                     $pgsql1 = mysqli_query($conn, "SELECT * FROM team_list  a 
                                                   LEFT JOIN employee b ON a.facilitator_id = b.employee_id
                                                   LEFT JOIN m_dept c ON a.dept_id=c.dept_id
                                                   WHERE  a.facilitator_id='$facilitator_id'");
                     $row = mysqli_fetch_array($pgsql1);  
                     $employee_id=isset($row['employee_id']) ? $row['employee_id']: '';
                     $employee_name=isset($row['employee_name']) ? $row['employee_name']: ''; 
                     $email=isset($row['employee_email']) ? $row['employee_email']: '';	  				 
                     $dept_name=isset($row['dept_name']) ? $row['dept_name']: '';
                     $laporan="http://10.12.1.60/mydiginov/assets/img/logo_korindo.png";
                     $laporan="<h5><b>Perihal : Team Approval</b></h5>";
                     $laporan ="<br/>";
                     $laporan .="<br/>";
                     $laporan .="<table width=\"100%\" border=\"1\" align=\"center\" cellpadding=\"3\" cellspacing=\"0\">";
                     $laporan .="<tr style=\"bgcolor: blue;\">";
                     $laporan .="<th style=\"background-color:#b8deff\">Teams ID</th><th style=\"background-color:#b8deff\">Teams Name</th><th style=\"background-color:#b8deff\">Facilitator Name</th><th style=\"background-color:#b8deff\">Date Created</th>";
                     $laporan .="</tr>"; 
                     $laporan .="<tr>";
                     $laporan .="<td>$teams_id</td><td>$teams_name</td><td>$employee_name</td><td>$date_created</td>";
                     $laporan .="</tr>"; 
                     $laporan .="</table>";  
                     $laporan .="<p>Silahkan memberikan persetujuan Team Register pada aplikasi  IPROMIS , <a href='http://10.12.1.60/mydiginov/index_team.php?page=team_new_register&teams=$teams_id'><b>disini</b></a></p>";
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
                      
                     $mail->setFrom('korindolic@gmail.com', 'Reminder : Approval Team <do-not-reply>');  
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
                      //$mail->addAddress('jimmymf@korindo.co.id'); 
                     $mail->addAddress($email); 
                     $mail->isHTML(true); 
                     
                     $mail->Subject = 'IPROMIS - Reminder : Approval'; 
                     
                     // Mail body content 
                     $bodyContent = '<h4>Reminder to Approve</h4>'; 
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
                        // echo "<script>alert('File Size Not > 300kb');
                        //   window.location.href='./index_team.php?page=team_register&pages=8';</script>";
                        /* echo "<script>Swal.fire({
                              title: '<i>Danger</i>', 
                              html: 'File Size Not >  <b>300kb</b>',  
                              confirmButtonText: 'Back', 
                            });</script>";*/
                           /* echo '<script language="javascript">
                                swal("danger" ,"<b>File Size Not > 300kb</b>").then(() => { 
                              window.history.back(); });
                              </script>';*/ 

                              echo "<script type='text/javascript'>
                              $(document).ready(function() {
                              Swal.fire({
                               title: 'Warning',
                               text: 'File Size Not > 300kb,Try Again',
                               imageUrl: 'assets/img/logo_login.png',  
                               imageWidth: 400,
                               imageHeight: 100,
                               imageAlt: 'ILC',
                               animation: false
                             }).then(function() {window.history.back();})}); 
                             </script>";	

                            /*  echo '<script type="text/javascript">
                                  $(document).ready(function() {
                                      swal({
                                          title: "Team created!",
                                          text: "File Size Not > 300kb ",
                                          icon: "danger",
                                          button: "Ok",
                                          timer: 5000
                                      });
                                  });
                              </script>';*/
                    }  
               endwhile;
                    }
        exit;
}
}
    
$conn->close();  
 /* VALUES ('".$dept_id."','".$jabat_id."','".$company_id."','".$management_id."','".$facilitator_id."','".$secretary_id."','".$teams_id."','".$teams_name."','".$slogan_teams."','".$approve1."','".$date_approve1."','".$description1."','".$leader_id."','".$approve2."','".$date_approve2."','".$description2."','".$approve3."','".$date_approve3."','".$description3."','".$file_dok."','".date('Y-m-d H:i:s')."')";*/

?>