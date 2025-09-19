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
               
                $schedule_id=$code1;
                $schedule_plan=$_POST['schedule_plan']; 
                $schedule_do=$_POST['schedule_do']; 
                $schedule_action=$_POST['schedule_action'];   
                $user_id=$_POST['id'];    
 
               /*
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
			$move = move_uploaded_file($_FILES['img']['tmp_name'],'assets/uploads/'. $fname); 
               */
                if($project_id){
                $sql1 = "INSERT INTO schedule_time(schedule_id, schedule_plan,schedule_do, schedule_action,user_id,date_create) 
                 VALUES ('$schedule_id','$schedule_plan','$schedule_do','$schedule_action','$user_id','".date('Y-m-d H:i:s')."')";
                 mysqli_query($conn, $sql1);
                

                if($project_id){ 
                     echo '<script>alert("Schedule added successfully!");</script>';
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