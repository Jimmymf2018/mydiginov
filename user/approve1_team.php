<?php
ini_set('memory_limit', '-1');
include 'db_connect.php'; 

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

//if (isset($_POST['teams_id']) && isset($_POST['description'])) {  
	$teams_id = $_POST['teams_id']; 
	$description =$_POST['description']; 
    $query="UPDATE team_list SET  approve1=1,date_approve1='".date('Y-m-d H:i:s')."',description1='".$description."' WHERE teams_id='".$teams_id."'";
    mysqli_query($conn,$query);  

    $query2="UPDATE approved_team SET  approved_status=1,date_approved='".date('Y-m-d H:i:s')."' WHERE teams_id='".$teams_id."'";
    mysqli_query($conn,$query2);  

    if($conn->query($query) === TRUE && $conn->query($query2) === TRUE){      
             $msg= "Success Approved";    
            /* header("Location:./index_mng.php?page=team_list&pages=7");
             echo "<script>alert('The Team has been Approved and neatly arranged');
             window.location.href='./index_mng.php?page=team_list&pages=7';</script>";*/
             
              echo '<script>alert("Approved successfully!")</script>';
              // header("Location: {$_SERVER['HTTP_REFERER']}");
             header("Location:http://localhost/buninjo_innovation/index_mng.php?page=team_list");
    }
    else
    {
        $msg= "Error: " . $query . "<br>" . mysqli_error($conn);
        
    } 
    $conn->close();  
//}
?>