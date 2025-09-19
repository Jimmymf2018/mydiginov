<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>

<?php include('db_connect.php') ?>
<?php
 if($_SESSION['login_inov_login'] == 1 )
 {  
  $qur=$conn->query("SELECT * FROM users a 
                     LEFT JOIN employee b ON a.employee_id=b.employee_id
                    LEFT JOIN m_jabat c ON a.jabatan=c.jabat_id 
                    WHERE a.employee_id =".$_SESSION['login_inov_emp']);	
      while($row= $qur->fetch_assoc()): 
         $login_username= $row['username'];
   echo "Your session is running " . $row['jabat_name'];  
 // echo $_SESSION['login_inov_login'] ;
 // echo $_SESSION['login_inov_emp'] ;
  
$query="UPDATE users SET login=0 WHERE employee_id='".$_SESSION['login_inov_emp']."'";
$exec= mysqli_query($conn,$query);  
   // header("location:index.php?page=home.php");
   // include("index_team.php?page=home.php"); 
   //  header("location: index.php?page=login.php"); 
   echo " <script type='text/javascript'>
   $(document).ready(function() {
   Swal.fire({
   title: '또 뵙겠습니다',
   text: 'Your Session being use', 
   imageUrl: 'assets/img/logo_step.png',
   text: 'Your Session $login_username being use ',
   imageWidth: 250,
   imageHeight: 70,
   imageAlt: 'ILC',
   animation: false
     }).then(function() { 
       window.location.href = './login_standby.php';
       })}); 
   </script>";	
     exit(); 
      endwhile;
 }
else 
{    
    session_abort();
   exit(); 
}
?> 