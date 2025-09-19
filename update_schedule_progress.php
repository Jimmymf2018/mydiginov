<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>

<?php
include 'db_connect.php';    
if (isset($_POST['project_id'])) {
	$project_id = strip_tags($_POST ['project_id']);    
 // echo $project_id;
$sch1= isset ($_POST['sch1']) ? $_POST['sch1']:'';
  $sch2= isset ($_POST['sch2']) ? $_POST['sch2']:'';
  $sch3= isset ($_POST['sch3']) ? $_POST['sch3']:'';
  $sch4= isset ($_POST['sch4']) ? $_POST['sch4']:'';
  $sch5= isset ($_POST['sch5']) ? $_POST['sch5']:'';

 /*
$sch1= $_POST['sch1'];
$sch2= $_POST['sch2'];
$sch3= $_POST['sch3'];
$sch4= $_POST['sch4'];
$sch5= $_POST['sch5'];*/
/**/ 
 /*$sch1 = isset($_POST['sch1']);
$sch2 = isset($_POST['sch2']);
$sch3 = isset($_POST['sch3']);
$sch4 = isset($_POST['sch4']);
$sch5 = isset($_POST['sch5']);*/
/*
  $sch1 = !empty($sch_1[0]);
  $sch2 = $sch_2[0];
  $sch3 = $sch_3[0];
  $sch4 = $sch_4[0];
  $sch5 = $sch_5[0];*/

  //if(!empty($sch1)){
     $query="UPDATE progress_schedule SET schedule_p='$sch1',schedule_d='$sch2',schedule_c='$sch3',schedule_f='$sch4',schedule_r='$sch5',date_schedule='".date('Y-m-d H:i:s')."' WHERE project_id='".$project_id."'";
    //$query="INSERT INTO progress_schedule(project_id,schedule_p,schedule_d,schedule_c,schedule_f,schedule_r,date_schedule)VALUES('$project_id','$sch1','$sch2','$sch3','$sch4','$sch5','".date('Y-m-d H:i:s')."')";
    $exec= mysqli_query($conn,$query);  
    if($exec){        
        //echo "<h5><b>Team Approved Successfully '$management_id' </b></h5>";   
        echo " <script type='text/javascript'>
        $(document).ready(function() {
        Swal.fire({
        title: '진전',
        text: 'Successfully', 
        imageUrl: '../assets/img/logo_step.png',
        text: 'Nice Job ID Project : $project_id',
        imageWidth: 400,
        imageHeight: 100,
        imageAlt: 'ILC',
        animation: false
          }).then(function() { 
            window.location.href = './index_team.php?page=project_progress&pages=8';
            })}); 
      </script>";	
    }
    else
    {
        $msg= "Error: " . $query . "<br>" . mysqli_error($conn);
        echo $msg; 
        echo "<script type='text/javascript'>
        $(document).ready(function() {
        swal({ 
            title: 'Approved Denied',
            allowOutsideClick: false,
            imageUrl: '../assets/img/logo_login.png',
            text: 'You cant Approved',
            type: 'error' 
          }).then(function() { 
            window.location.href = './login.php';
            })}); 
        </script>";
    }
    die;
}
?>