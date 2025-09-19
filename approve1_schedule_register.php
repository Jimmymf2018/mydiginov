<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>
<?php
include 'db_connect.php'; 
if (isset($_POST['project_id'])) {
	$schedule_register = strip_tags($_POST['schedule_register']);
	$project_id = $_POST['project_id'];
	$description = strip_tags(htmlspecialchars($_POST['description'])); 
    $query="UPDATE project_schedule SET schedule_register='".$schedule_register."',approve2=1,date_approve2='".date('Y-m-d H:i:s')."',description2='".$description."' WHERE project_id='".$project_id."'";
    $exec= mysqli_query($conn,$query);  
    if($exec){      
             $msg= "Success Approved"; 
             echo "<script type='text/javascript'>
             $(document).ready(function() {
             Swal.fire({
             title: '성공적으로',
             text: 'Approved Register Success',
             imageUrl: 'assets/img/logo_login.png', 
             text: 'Approved Register Success',
             imageWidth: 250,
             imageHeight: 60,
             imageAlt: 'ILC',
             animation: false
           }).then(function() { 
             window.location.href = 'index_team.php?page=project_home&pages=8';
             })}); 
           </script>";	 
    }
    else
    { 
        echo "<script type='text/javascript'>
        $(document).ready(function() {
        swal({ 
            title: 'Approved Register Denied',
            allowOutsideClick: false,
            imageUrl: 'assets/img/logo_login.png',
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