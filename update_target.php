<?php 
ini_set('memory_limit', '-1');
	
include 'db_connect.php'; 

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
if (isset($_POST['target_id'])) {  
             //  echo $_POST['teams_id'];
              // echo $_POST['file_dok'];
 
                $target_id=$_POST['target_id'];
                $target_indicator=$_POST['target_indicator']; 
                $target_unit=$_POST['target_unit'];   
                $target_baseline=$_POST['target_baseline'];
                $target_target=$_POST['target_target']; 
                $target_ratio=$_POST['target_ratio'];  
                if($target_id){
                  $sql ="UPDATE project_target SET  target_indicator='$target_indicator',target_unit='$target_unit,target_baseline='$target_baseline,target_target='$target_target',target_ratio='$target_ratio' ,user_id='$id',date_created='".date('Y-m-d H:i:s')."' WHERE target_id='$target_id'";
                 mysqli_query($conn, $sql);
             
                 
                              echo '<script>alert("Target Update successfully!")</script>';
                             // header("Location: {$_SERVER['HTTP_REFERER']}"); 
                             header("Location:http://192.168.66.81/buninjo_innovation/index_team.php?page=project_list");
                                   
                         } 
                         else 
                         {
                              echo "Error: " . $sql . "<br>" . $conn->error;
                         }  
                     
                    }    
               
                
        exit; 
    
$conn->close();  
 /* VALUES ('".$dept_id."','".$jabat_id."','".$company_id."','".$management_id."','".$facilitator_id."','".$secretary_id."','".$teams_id."','".$teams_name."','".$slogan_teams."','".$approve1."','".$date_approve1."','".$description1."','".$leader_id."','".$approve2."','".$date_approve2."','".$description2."','".$approve3."','".$date_approve3."','".$description3."','".$file_dok."','".date('Y-m-d H:i:s')."')";*/

?>