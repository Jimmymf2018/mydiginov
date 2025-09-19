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
    
 
	$dept_id = $_POST['dept_id'];
	$dept_name = $_POST['dept_name']; 

  //if(!empty($pic)){
  //  $fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
   // $move = move_uploaded_file($_FILES['img']['tmp_name'],'assets/uploads/user/'. $fname);  
 
    $query="UPDATE m_dept SET dept_id='".$dept_id."',dept_name='".$dept_name."' WHERE dept_id='".$dept_id."' AND dept_company='".$_SESSION['login_company_id']."'";
    $exec= mysqli_query($conn,$query);  
    if($exec){      
             $msg= "Success Dept Updated"; 
             
             header("Location:./index_team.php?page=dept_list");
          /*   echo "<script type='text/javascript'>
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
           </script>";	*/
 
         
    }
    else
    {
        $msg= "Error: " . $query . "<br>" . mysqli_error($conn);
        echo $msg; 
      /*  echo "<script type='text/javascript'>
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
        </script>";*/
    }
    exit;
  } 
  $conn->close();  
?>