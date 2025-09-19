<?php
include('db_connect.php');  
        if(isset($_POST['project_id'])){
            $project_id= $_POST['project_id'];
            update_data($conn,$project_id);
        }
        function update_data($conn, $project_id){ 
            $query="UPDATE project_list SET approve1=1,status_project=1,date_approve1='".date('Y-m-d H:i:s')."'  WHERE project_id='$project_id'";
            $exec= mysqli_query($conn,$query);  
            if($exec){        
                echo "<h3><b>Project Approved Successfully Project ID : '$project_id' </b></h3>";  
            }
            else
            {
                $msg= "Error: " . $query . "<br>" . mysqli_error($conn);
                echo $msg; 
            }
        }
     
?>