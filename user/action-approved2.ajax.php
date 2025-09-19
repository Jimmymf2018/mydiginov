<?php
include('db_connect.php');  
        if(isset($_POST['userTeams'])){
            $userTeams= $_POST['userTeams'];
            update_data($conn,$userTeams);
        }
        function update_data($conn, $userTeams){
        //   $userTeams= legal_input($_POST['userTeams']); 
            $query="UPDATE team_list SET approve2=1,date_approve2='".date('Y-m-d H:i:s')."'   WHERE user_teams='$userTeams'";
            $exec= mysqli_query($conn,$query);  
            if($exec){        
                echo "<h3><b>Approved Successfully</b></h3>";  
            }
            else
            {
                $msg= "Error: " . $query . "<br>" . mysqli_error($conn);
                echo $msg; 
            }
        }
     
?>