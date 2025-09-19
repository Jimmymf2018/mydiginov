<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>
	<link rel="shortcut icon" href="assets/img/logo.ico">
<?php
/*session_start();

require "Util.php";
$util = new Util();

//Clear Session
$_SESSION["member_id"] = "";
session_destroy();

// clear cookies
$util->clearAuthCookie();

header("Location: ./");*/
 
session_start();
include('db_connect.php');
$login_username= $_SESSION['login_inov_username']; 
$jabat_name=$_SESSION['login_inov_jabatan']; 
//session_destroy();
unset($_SESSION["login_inov_email"]);
unset($_SESSION["login_inov_password"]);
unset($_SESSION["login_inov_emp"]);
unset($_SESSION["login_inov_jabatan"]);
//header("Location:login.php"); 
 

// Finally, destroy the session. 

$query="UPDATE users SET login=0 WHERE employee_id='".$_SESSION['login_inov_emp']."'";
$exec= mysqli_query($conn,$query);  
if($exec){   
echo " <script type='text/javascript'>
$(document).ready(function() {
Swal.fire({
title: '또 뵙겠습니다',
text: 'Have a nice to meet you.. thanks', 
imageUrl: 'assets/img/logo_step.png',
text: 'Have a nice to meet you.. Thanks $login_username',
imageWidth: 250,
imageHeight: 70,
imageAlt: 'ILC',
animation: false
  }).then(function() { 
    window.location.href = 'index.php';
    })}); 
</script>";	
  }

  
// Unset all of the session variables.
$_SESSION = array();

// If it's desired to kill the session, also delete the session cookie.
// Note: This will destroy the session, and not just the session data!
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

?>