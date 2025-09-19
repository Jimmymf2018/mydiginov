<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>

<?php
include 'db_connect.php'; 
if (isset($_POST['project_id'])) {
	$project_id = strip_tags($_POST['project_id']);
  $teams_id=$_POST['teams_id']; 
  $mentor=$_POST['mentor']; 
  $management_id=$_POST['management_id'];  
  $description=$_POST['description'];  
  $leader_id=$_POST['leader_id']; 
  $facilitator_id=$_POST['facilitator_id']; 
  $fea=$_POST['fea'];  
  $company_id=$_POST['company_id']; 
  $project_name=$_POST['project_name'];  

  $schedule_plan=$_POST['schedule_plan'];  
  $schedule_do=$_POST['schedule_do'];  
  $schedule_action=$_POST['schedule_action'];  
  $schedule_final=$_POST['schedule_final'];  
  
  
  
  
    $query="UPDATE project_list SET project_name='$project_name',teams_id='$teams_id',manager_id='$management_id',facilitator_id='$facilitator_id',leader='$leader_id',mentor='$mentor',fea='$fea',descrip='$description',approve1=0,approve2=0,description1='',description2='',reject1=0,reject2=0, desc_reject1='',desc_reject2='',date_created='".date('Y-m-d H:i:s')."' WHERE project_id='".$project_id."'";
    $exec= mysqli_query($conn,$query);  

    $query2="UPDATE schedule_time SET schedule_plan='$schedule_plan',schedule_do='$schedule_do',schedule_action='$schedule_action',schedule_final='$schedule_final' WHERE project_id='".$project_id."'";
    $exec2= mysqli_query($conn,$query2);  
    if($exec && $exec2){        
        echo "<script type='text/javascript'>
        $(document).ready(function() {
        swal({ 
            title: '거부하다',
            allowOutsideClick: false,
            imageUrl: 'assets/img/logo_login.png',
            text: 'Update Project Success',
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
 