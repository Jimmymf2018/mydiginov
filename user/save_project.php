<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>
<?php  
include 'db_connect.php';
// Check connection

use PHPMailer\PHPMailer\PHPMailer; 
use PHPMailer\PHPMailer\Exception;  
require('../dist/PHPMailer/src/PHPMailer.php');
require('../dist/PHPMailer/src/Exception.php'); 
require('../dist/PHPMailer/src/POP3.php');
require('../dist/PHPMailer/src/SMTP.php'); 

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
if($_POST['submit']) {  
               
       /* $name       = $_FILES['img']['name'];  
        $temp_name  = $_FILES['img']['tmp_name']; */ 
   // if($name && !empty($name)){ 
               
              //  $code= substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length);  
              //  $code1= substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length);  
             //   $code2= substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length);  
               // $project_id=$project_id;
              //  $target_id=$code1;   
              //  $schedule_id=$code2;    
                $teams_id=$_POST['teams_id']; 
                $mentor=$_POST['mentor']; 
                $fea=$_POST['fea']; 
                $company_id=$_POST['company_id']; 
                $project_id=$_POST['project_id'];//isset ($_GET['project_id']) ? $_GET['project_id']:''; 
                $project_name=$_POST['project_name'];
                $description=$_POST['description'];  
                $cost=$_POST['cost'];  
             //   $mentor=implode(',', $_POST['mentor']);  
                $approve1=0;
                $date_approve1='';
                $description1='';
                $approve2=0;
                $date_approve2='';
                $description2='';
                $reject1=0;
                $date_reject1='';
                $desc_reject1='';
                $reject2=0;
                $date_reject2='';
                $desc_reject2='';

                /*$effect1=$_POST['effect1']; 
                $effect2=$_POST['effect2']; 
                $effect3=$_POST['effect3']; 
                $effect4=$_POST['effect4']; 
                $effect5=$_POST['effect5']; 
                $effect6=$_POST['effect6']; */
                $effect1= isset ($_POST['effect1']) ? $_POST['effect1']:'';
                $effect2= isset ($_POST['effect2']) ? $_POST['effect2']:'';
                $effect3= isset ($_POST['effect3']) ? $_POST['effect3']:'';
                $effect4= isset ($_POST['effect4']) ? $_POST['effect4']:'';
                $effect5= isset ($_POST['effect5']) ? $_POST['effect5']:'';
                $effect6= isset ($_POST['effect6']) ? $_POST['effect6']:'';
                
             /*  $chk="";  
               foreach($effect as $efct1)  
               {  
               $chk .= $efct1.",";  
               }  */
              /* $target_id=$code1;
                $indicator=$_POST['target_indicator']; 
                $unit=$_POST['target_unit']; 
                $baseline=$_POST['target_baseline'];   
                $target=$_POST['target_target'];   
                $ratio=$_POST['target_ratio'];   
*/
               // $schedule_id=$code2; 
                $plan=$_POST['schedule_plan'];   
                $do=$_POST['schedule_do'];   
                $check=$_POST['schedule_action'];          
                $final=$_POST['schedule_final'];        
                
                 
            
                $qry = "SELECT  *  FROM  team_list a    
                WHERE a.teams_id='$teams_id'  GROUP BY a.teams_id"; 
                $rs = $conn->query($qry); 
                while($row = $rs->fetch_array(MYSQLI_ASSOC)): 
                
                  $facilitator_id=$row['facilitator_id'];  
                  $leader_id=$row['leader_id']; 
                  $manager_id=$row['management_id']; 
                /*
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
			$move = move_uploaded_file($_FILES['img']['tmp_name'],'assets/uploads/'. $fname); 
               */ 
              //for ($i=0; $i<sizeof($effect);$i++) 
                $sql = "INSERT INTO project_list(project_id, project_name, company_id, teams_id,mentor, fea,leader,descrip, financial_cost,manager_id, approve1, date_approve1, description1,reject1,date_reject1, desc_reject1, facilitator_id, approve2, date_approve2, description2,  reject2, date_reject2, desc_reject2, status_project,date_created) 
                        VALUES ('$project_id','$project_name','$company_id','$teams_id','$mentor','$fea','$leader_id','$description','$cost','$manager_id','$approve1','$date_approve1','$description1','$reject1','$date_reject1', '$desc_reject1','$facilitator_id','$approve2','$date_approve2','$description2','$reject2','$date_reject2','$desc_reject2', 1,'".date('Y-m-d H:i:s')."')";
               $pro=mysqli_query($conn, $sql);
               
                 /* $sql1 = "INSERT INTO project_target(target_id, project_id,target_indicator, target_unit, target_baseline,target_target, target_ratio,date_target) 
                 VALUES ('$target_id','$project_id','$indicator','$unit','$baseline','$target','$ratio','".date('Y-m-d H:i:s')."')";
                 mysqli_query($conn, $sql1);*/
 
                 $sql2 = "INSERT INTO schedule_time(project_id, schedule_plan, schedule_do, schedule_action,schedule_final,date_schedule) 
                          VALUES('$project_id','$plan','$do','$check','$final','".date('Y-m-d H:i:s')."')"; 
                 $sch=mysqli_query($conn, $sql2);/* */
                  /*
                 $sql3 = "INSERT INTO schedule_time_plan(project_id, schedule_plan, schedule_do, schedule_action,schedule_final,date_schedule) 
                           VALUES('$project_id','$plan','$do','$check','$final','".date('Y-m-d H:i:s')."')"; 
                   $sch=mysqli_query($conn, $sql3); 

                  $sql4 = "INSERT INTO schedule_time_do(project_id, schedule_plan, schedule_do, schedule_action,schedule_final,date_schedule) 
                          VALUES('$project_id','$plan','$do','$check','$final','".date('Y-m-d H:i:s')."')"; 
                    $sch=mysqli_query($conn, $sql4); */

                  $sqla= "INSERT INTO effect(teams_id, project_id,effect1,effect2,effect3,effect4,effect5,effect6, date_effect) 
                          VALUES ('$teams_id', '$project_id','$effect1','$effect2','$effect3','$effect4','$effect5','$effect6','".date('Y-m-d H:i:s')."')";
                  mysqli_query($conn, $sqla);  

                 /* $sqlb= "INSERT INTO project_schedule (project_id,schedule_p,schedule_d,schedule_c,schedule_f,schedule_r, date_schedule) 
                  VALUES ('$project_id',0,0,0,0,0,'".date('Y-m-d H:i:s')."')";
                  mysqli_query($conn, $sqlb);  */
                /* $sqlp="UPDATE teams_sheet SET project_id='$project_id' WHERE teams_id='$teams_id'";
                  $scp=mysqli_query($conn, $sqlp);*/

                if($pro==1){ 
                     /*echo '<script>alert("Project added successfully!");</script>';
                     header("Location: {$_SERVER['HTTP_REFERER']}");
                     exit;*/
                     echo "<script type='text/javascript'>
                     $(document).ready(function() {
                     Swal.fire({
                      title: '성공적으로',
                      text: 'Saving Project Success',
                      imageUrl: '../assets/img/Logo_Login.png', 
                      text: 'Saving Project Success $project_id',
                      imageWidth: 400,
                      imageHeight: 100,
                      imageAlt: 'ILC',
                      animation: false
                    }).then(function() {  
                      window.location.href = 'index_team.php?page=project_home&pages=8';
                      })}); 
                    </script>";	

                    
                    $date_created=date('Y-m-d H:i:s');   
                     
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
                     
                    $laporan="http://10.12.1.60/mydiginov/assets/img/logo_korindo.png";
                    $laporan="<h5><b>Perihal : Project Approval</b></h5>";
                    $laporan ="<br/>";
                    $laporan .="<br/>";
                    $laporan .="<table width=\"100%\" border=\"1\" align=\"center\" cellpadding=\"3\" cellspacing=\"0\">";
                    $laporan .="<tr style=\"bgcolor: blue;\">";
                    $laporan .="<th style=\"background-color:#b8deff\">Teams</th><th style=\"background-color:#b8deff\">Project Name</th><th style=\"background-color:#b8deff\">Promotor Name</th><th style=\"background-color:#b8deff\">Date Created</th>";
                    $laporan .="</tr>"; 
                    $laporan .="<tr>";
                    $laporan .="<td>$teams_name</td><td>$project_name</td><td>$employee_name</td><td>$date_created</td>";
                    $laporan .="</tr>"; 
                    $laporan .="</table>";  
                    $laporan .="<p>Silahkan memberikan persetujuan Project Register pada aplikasi MyDiginov , <a href='http://10.12.1.60/mydiginov/index_email.php?page=project_new_register&project=$project_id&emp_id=$mentor'><b>disini</b></a></p>";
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
                    
                    $mail->setFrom('korindolic@gmail.com', 'Reminder : Approval Project <do-not-reply>');  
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
                    // $mail->addAddress('jimbeamgunz09@gmail.com'); 
                    $mail->addAddress($email); 
                    $mail->addAddress('noviadiedwar@korindo.co.id');                     
                    $mail->isHTML(true); 
                    
                    $mail->Subject = 'MyDiginov - Reminder : Approval'; 
                    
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
                                 
                   } 
                   else 
                   {
                       // echo "<script>alert('File Size Not > 300kb');
                       //   window.location.href='./index_team.php?page=team_register&pages=8';</script>";
                        echo "<script>Swal.fire({
                             title: '<i>Danger</i>', 
                             html: 'Project cant created,please check and created again',  
                             confirmButtonText: 'Back', 
                           });</script>";
                          
                   }    
                   endwhile; 
                } 
                else 
                { 
                     echo "<script>Swal.fire({
                      title: '<i>Danger</i>', 
                      html: 'Project cant created,please check and created again</b>',  
                      confirmButtonText: 'Back', 
                    });</script>";
                   
                      exit;
                } 
     
           
    //    } 
    
$conn->close();  
 /* VALUES ('".$dept_id."','".$jabat_id."','".$company_id."','".$management_id."','".$facilitator_id."','".$secretary_id."','".$teams_id."','".$teams_name."','".$slogan_teams."','".$approve1."','".$date_approve1."','".$description1."','".$leader_id."','".$approve2."','".$date_approve2."','".$description2."','".$approve3."','".$date_approve3."','".$description3."','".$file_dok."','".date('Y-m-d H:i:s')."')";*/
     
?>