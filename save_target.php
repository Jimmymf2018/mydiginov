<?php 
include 'db_connect.php';
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
if($_POST['submit']) {  
               
       /* $name       = $_FILES['img']['name'];  
        $temp_name  = $_FILES['img']['tmp_name']; */ 
   // if($name && !empty($name)){
                $length = 10;    
                $code1= substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length);  
               
                $target_id=$code1;
                $indicator=$_POST['target_indicator']; 
                $unit=$_POST['target_unit']; 
                $baseline=$_POST['target_baseline'];   
                $target=$_POST['target_target'];   
                $ratio=$_POST['target_ratio'];   
 
               /*
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
			$move = move_uploaded_file($_FILES['img']['tmp_name'],'assets/uploads/'. $fname); 
               */
                if($project_id){
                $sql1 = "INSERT INTO project_target(target_id, project_id,target_indicator, target_unit, target_baseline,target_target, target_ratio,user_id,date_created) 
                 VALUES ('$target_id','$project_id','$indicator','$unit','$baseline','$target','$ratio','$user_id','".date('Y-m-d H:i:s')."')";
                 mysqli_query($conn, $sql1);
                

                if($project_id){ 
                     echo '<script>alert("Target added successfully!");</script>';
                     header("Location: {$_SERVER['HTTP_REFERER']}");
                     exit;
                } 
                else 
                {
                     echo "Error: " . $sql . "<br>" . $conn->error;
                }
            }    
     
           
    //    }
}
    
$conn->close();  
 /* VALUES ('".$dept_id."','".$jabat_id."','".$company_id."','".$management_id."','".$facilitator_id."','".$secretary_id."','".$teams_id."','".$teams_name."','".$slogan_teams."','".$approve1."','".$date_approve1."','".$description1."','".$leader_id."','".$approve2."','".$date_approve2."','".$description2."','".$approve3."','".$date_approve3."','".$description3."','".$file_dok."','".date('Y-m-d H:i:s')."')";*/
     
?>