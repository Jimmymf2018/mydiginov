<?php
include 'db_connect.php'; 
if (isset($_POST['user_teams'])) {
	$user_teams = strip_tags($_POST['user_teams']);
	$leader_id = $_POST['leader_id'];
	$description = strip_tags(htmlspecialchars($_POST['description'])); 
    $query="UPDATE team_list SET approve2=2,date_approve2='".date('Y-m-d H:i:s')."',description2='".$description."' WHERE user_teams='".$user_teams."'";
    $exec= mysqli_query($conn,$query);  
    if($exec){        
        echo "<h5><b>Team Reject Successfully '$user_teams' </b></h5>";   
    }
    else
    {
        $msg= "Error: " . $query . "<br>" . mysqli_error($conn);
        echo $msg; 
    }
    die;
}
?>