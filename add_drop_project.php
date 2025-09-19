<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>
<?php 
ini_set('memory_limit', '-1');
	
include 'db_connect.php';
 
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
if (isset($_POST['project_idx'])) {
       echo $_POST['project_idx'];
                $project_id=$_POST['project_idx'];
                $description_drop=$_POST['description'];  
                  $sql = "INSERT INTO project_drop(project_id, description_drop,drop_status,date_drop) 
                          VALUES ('$project_id','$description_drop',1,'".date('Y-m-d H:i:s')."')";
                 $exec=mysqli_query($conn, $sql);                
                 if($exec){        
                    echo "<script type='text/javascript'>
                    $(document).ready(function() {
                    swal({ 
                        title: '떨어지다',
                        allowOutsideClick: false,
                        imageUrl: 'assets/img/logo_login.png',
                        text: 'Drop Success',
                        type: 'warning'  
                    }).then(function() { 
                        window.location.href = 'index_team.php?page=project_drop&pages=26';
                        })}); 
                    </script>"; 
                     
                }
                else
                {
                    $msg= "Error: " . $query . "<br>" . mysqli_error($conn);
                    echo $msg; 
                }
        exit;
} 
    
$conn->close();  
 /* VALUES ('".$dept_id."','".$jabat_id."','".$company_id."','".$management_id."','".$facilitator_id."','".$secretary_id."','".$teams_id."','".$teams_name."','".$slogan_teams."','".$approve1."','".$date_approve1."','".$description1."','".$leader_id."','".$approve2."','".$date_approve2."','".$description2."','".$approve3."','".$date_approve3."','".$description3."','".$file_dok."','".date('Y-m-d H:i:s')."')";*/

?>