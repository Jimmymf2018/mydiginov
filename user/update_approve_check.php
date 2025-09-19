<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>
<?php
include 'db_connect.php'; 
if(isset($_POST['project_id'])){
	$project_id = strip_tags($_POST['project_id']);
	$project_check = strip_tags($_POST['project_check']);
/*	$management_id = $_POST['management_id'];*/
	$description = strip_tags(htmlspecialchars($_POST['desc_check'])); 
    $query="UPDATE project_check SET  approve_check=1,a_check='".date('Y-m-d')."',date_approve_check='".date('Y-m-d H:i:s')."',desc_check='".$description."',status_check=1 WHERE project_id='".$project_id."' and project_check='$project_check'";
    $exec= mysqli_query($conn,$query);  
    if($exec){      
                    echo "<script type='text/javascript'>
                    $(document).ready(function() {
                    Swal.fire({
                    title: '성공적으로',
                    text: 'Approved Check Success',
                    imageUrl: '../assets/img/logo_login.png', 
                    text: 'Aproved Success',
                    imageWidth: 250,
                    imageHeight: 60,
                    imageAlt: 'ILC',
                    animation: false
                  }).then(function() { 
                    window.location.href = 'index_team.php?page=project_progress&pages=8';
                    })}); 
                  </script>";	

                          
    /*  $query2="INSERT INTO progress_schedule(project_id,schedule_p,schedule_d,schedule_c,schedule_f,schedule_r,date_schedule)VALUES('$project_id','','','','','','".date('Y-m-d H:i:s')."')";
      $exec= mysqli_query($conn,$query2);*/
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
            window.location.href = './index_team.php?pages=project_checkaction_sub_approve&projects=<?php echo $project_id;?>&code=<?php echo $project_check;?>';
            })}); 
        </script>";
    }
    die;
}
?>