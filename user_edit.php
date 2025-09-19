<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>
<?php
error_reporting(E_ALL);
error_reporting(1);
set_time_limit(300);

include 'db_connect.php'; 
session_start();   	
  
if($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
if($_POST['submit']) {  
   
  $pic =$_FILES['img']['name']; 
  $temp_name = $_FILES['img']['tmp_name'];   


	$employee_id = $_POST['emp_nik'];
	$dept_id = $_POST['dept_id'];
	$jabat_id = $_POST['jabat_id'];
	$email = strip_tags(htmlspecialchars($_POST['emp_email']));

  if(!empty($pic)){
    $fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
    $move = move_uploaded_file($_FILES['img']['tmp_name'],'user/assets/uploads/user/'. $fname);  

     if($move){     
    $query="UPDATE users SET dept='".$dept_id."',jabatan='".$jabat_id."',email='".$email."',avatar='$fname' WHERE employee_id='".$employee_id."'";
    $exec= mysqli_query($conn,$query);  
    if($exec){      
             $msg= "Success User Updated"; 
             echo "<script type='text/javascript'>
             $(document).ready(function() {
             Swal.fire({
             title: '성공적으로',
             text: 'User Updated Success',
             imageUrl: 'assets/img/logo_login.png', 
             text: 'User Updated Success',
             imageWidth: 250,
             imageHeight: 60,
             imageAlt: 'ILC',
             animation: false
           }).then(function() { 
             window.location.href = 'index_team.php?page=user_list_view&pages=8';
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
            title: 'User Updated Denied',
            allowOutsideClick: false,
            imageUrl: 'assets/img/logo_login.png',
            text: 'You cant Updated',
            type: 'error' 
          }).then(function() { 
            window.location.href = './user_list_view.php';
            })}); 
        </script>";
    }
    die;
  }}} 
?>