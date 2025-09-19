<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>
<?php 
ini_set('memory_limit', '-1');
	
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
            $standard=$_POST['standard'];   

            $mon_project_y=isset($_POST['f_project'])? $_POST['f_project']:''; 
            $mon_project_unit=isset($_POST['f_unit'])? $_POST['f_unit']:''; 
            $mon_project_baseline=$_POST['f_baseline']; 
            $mon_project_target=$_POST['f_target'];  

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
            
            $approve_final=''; 
            $date_approve_final='';  
		      	$desc_final1='';       
               
            $fname = strtotime(date('y-m-d H:i')).'_'.$fileName;
            $move = move_uploaded_file($fileTmpPath,'assets/uploads/file/'. $fname);  
            
                $sql = "INSERT INTO project_final(project_final,project_id, project_y, project_unit, project_baseline, project_target, project_result, project_achievement, standard, cost_before, cost_after, cost_saving, mon_project_y, mon_project_unit, mon_project_baseline, mon_project_target, month1_project, month2_project, month3_project, month4_project, month5_project, month6_project, month7_project, month8_project, month9_project, month10_project, month11_project, month12_project, file_dok, approve_final, date_approve_final, desc_final1, status_final, date_created) 
                        VALUES ('$project_final','$project_id','$project_y', '$project_unit', '$project_baseline', '$project_target', '$project_result', '$project_achievement', '$standard', '$cost_before', '$cost_after', '$cost_saving', '$mon_project_y', '$mon_project_unit', '$mon_project_baseline', '$mon_project_target', '$month1_project', '$month2_project', '$month3_project', '$month4_project', '$month5_project', '$month6_project', '$month7_project', '$month8_project', '$month9_project', '$month10_project', '$month11_project', '$month12_project', '$fname', '$approve_final', '$date_approve_final', '$desc_final1', 1, '".date('Y-m-d H:i:s')."')";
                 $move=mysqli_query($conn, $sql);                
 
                        if($move){     
                            echo "<script type='text/javascript'>
                             $(document).ready(function() {
                             Swal.fire({
                              title: 'Saving Final Successfully',
                              text: 'Saving Final Success',
                              imageUrl: '../assets/img/logo_login.png', 
                              text: 'Great Job ',
                              imageWidth: 400,
                              imageHeight: 100,
                              imageAlt: 'ILC',
                              animation: false
                            }).then(function() { 
                              window.location.href = 'index_team.php?page=project_final_sub_approve&projects=$project_id&code=$project_final&pages=8';
                              })}); 
                            </script>";	 
                         } 
                         else 
                         {
                              echo "Error: " . $sql . "<br>" . $conn->error;
                         }   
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