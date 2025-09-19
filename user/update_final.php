<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>

<?php
include 'db_connect.php'; 
if (isset($_POST['project_id'])) {
	$project_id = strip_tags($_POST['project_id']);
    $code=$_POST['code']; 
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

    $query="UPDATE project_final SET project_y='$project_y',project_unit='$project_unit',project_baseline='$project_baseline',project_target='$project_target',project_result='$project_result',project_achievement='$project_achievement',cost_before='$cost_before',cost_after='$cost_after',cost_saving='$cost_saving'  WHERE project_id='".$project_id."' and  project_final='".$code."'";
    $exec= mysqli_query($conn,$query);  

    $query2="UPDATE project_final SET  approve_final2=0,approve_final3=0,reject_final1=0,reject_final2=0,date_approve_final2='".date('Y-m-d H:i:s')."',date_approve_final3='".date('Y-m-d H:i:s')."',status_final=1 WHERE project_id='".$project_id."' and project_final='$code'";
    $exec2= mysqli_query($conn,$query2);  
    if($exec){        
        echo "<script type='text/javascript'>
        $(document).ready(function() {
        swal({ 
            title: '거부하다',
            allowOutsideClick: false,
            imageUrl: '../assets/img/logo_login.png',
            text: 'Update Final Success',
            type: 'success' 
        }).then(function() { 
            window.location.href = 'index_team.php?page=project_home&pages=26';
            })}); 
        </script>";   
    }
    else
    {
        $msg= "Error: " . $query . "<br>" . mysqli_error($conn);
        echo $msg; 
    }
    die;
}
?>
 