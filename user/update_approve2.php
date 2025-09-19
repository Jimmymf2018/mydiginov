<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>

<?php
include 'db_connect.php'; 
if (isset($_POST['teams_id'])) {
	$teams_id = strip_tags($_POST['teams_id']);
	$teams_name = strip_tags($_POST['teams_name']);
	$management_id = $_POST['management_id']; 
	$description = strip_tags(htmlspecialchars($_POST['description'])); 
    $query="UPDATE team_list SET  approve2=1,date_approve2='".date('Y-m-d H:i:s')."',description2='".$description."' WHERE teams_id='".$teams_id."'";
    $exec= mysqli_query($conn,$query);  
    if($exec){        
        //echo "<h5><b>Team Approved Successfully '$management_id' </b></h5>";   
        echo " <script type='text/javascript'>
        $(document).ready(function() {
        Swal.fire({
        title: 'Approved  ',
        text: 'Successfully', 
        imageUrl: '../assets/img/logo_step.png',
        text: '$teams_id - $teams_name ',
        imageWidth: 400,
        imageHeight: 100,
        imageAlt: 'ILC',
        animation: false
          }).then(function() { 
            window.location.href = './index_team.php?page=team_home&pages=8';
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