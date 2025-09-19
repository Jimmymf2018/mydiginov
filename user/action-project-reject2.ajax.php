<?php
include('db_connect.php');
 
if(isset($_POST['userProjects'])){
    $userProjects= $_POST['userProjects'];
    update_data($conn,$userProjects);
 }
function update_data($conn, $userProjects){
   //   $userTeams= legal_input($_POST['userTeams']); 
      $query="UPDATE project_list SET approve2=2,date_approve2='".date('Y-m-d H:i:s')."' WHERE name='$userProjects'";
      $exec= mysqli_query($conn,$query);  
      if($exec){        
         echo "<h3><b>Project Reject Successfully</b></h3>";  
      }
      else
      {
         $msg= "Error: " . $query . "<br>" . mysqli_error($conn);
         echo $msg; 
      }
}
    
?>