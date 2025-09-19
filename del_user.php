<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>

<?php
include 'db_connect.php';  
  
 
	$emp_id = $_GET['emp_id'];     
    $query="DELETE FROM users WHERE employee_id ='$emp_id'";
    $exec= mysqli_query($conn,$query);  
    if($exec){         
        echo " <script type='text/javascript'>
        $(document).ready(function() {
        Swal.fire({
          title: '성공적으로',
          text: 'Delete Success',
        imageUrl: 'assets/img/logo_step.png',
        text: 'Delete Success',
        imageWidth: 400,
        imageHeight: 100,
        imageAlt: 'ILC',
        animation: false
          }).then(function() { 
            window.location.href = './index_team.php?page=user_list_view&pages=8';
            })}); 
      </script>";	 
       
    }
    else
    {
        $msg= "Error: " . $query . "<br>" . mysqli_error($conn);
        echo $msg; 
    }
    die; 
?>