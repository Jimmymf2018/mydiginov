<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>

<?php 
//ini_set('memory_limit', '-1');
  error_reporting(E_ALL); 
  ini_set('display_errors',1); 
  ini_set('log_errors',1);

session_start();   
	
include 'db_connect.php';
 
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
if (isset($_POST['project_id'])) {    

echo $_POST['project_y_result'];   
echo $_POST['project_id'];   
echo $_POST['result_target'];   

            $project_id=$_POST['project_id'];     
            $project_y=$_POST['project_y'];    
            
            $project_y_result=$_POST['project_y_result'];   
            $result_target=$_POST['result_target'];   
                  if($project_y_result==1){
                    $query="UPDATE y_monitoring SET  m1='$result_target'  WHERE project_id='".$project_id."'";
                    $exec= mysqli_query($conn,$query); 
                    }else{}

                  if($project_y_result==2){
                    $query="UPDATE y_monitoring SET  m2='$result_target'  WHERE project_id='".$project_id."'";
                    $exec= mysqli_query($conn,$query); 
                    }else{}

                  if($project_y_result==3){
                    $query="UPDATE y_monitoring SET  m3='$result_target'  WHERE project_id='".$project_id."'";
                    $exec= mysqli_query($conn,$query); 
                    }else{}

                  if($project_y_result==4){
                    $query="UPDATE y_monitoring SET  m4='$result_target'  WHERE project_id='".$project_id."'";
                    $exec= mysqli_query($conn,$query); 
                    }else{}
                  
                  if($project_y_result==5){
                    $query="UPDATE y_monitoring SET  m5='$result_target'  WHERE project_id='".$project_id."'";
                    $exec= mysqli_query($conn,$query); 
                    }else{}      

                  if($project_y_result==6){
                    $query="UPDATE y_monitoring SET  m6='$result_target'  WHERE project_id='".$project_id."'";
                    $exec= mysqli_query($conn,$query); 
                    }else{}     

                  if($project_y_result==7){
                    $query="UPDATE y_monitoring SET  m7='$result_target'  WHERE project_id='".$project_id."'";
                    $exec= mysqli_query($conn,$query); 
                    }else{}     

                  if($project_y_result==8){
                    $query="UPDATE y_monitoring SET  m8='$result_target'  WHERE project_id='".$project_id."'";
                    $exec= mysqli_query($conn,$query); 
                    }else{} 

                  if($project_y_result==9){
                    $query="UPDATE y_monitoring SET  m9='$result_target'  WHERE project_id='".$project_id."'";
                    $exec= mysqli_query($conn,$query); 
                    }else{}

                  if($project_y_result==10){
                    $query="UPDATE y_monitoring SET  m10='$result_target'  WHERE project_id='".$project_id."'";
                    $exec= mysqli_query($conn,$query); 
                    }else{} 

                  if($project_y_result==11){
                    $query="UPDATE y_monitoring SET  m11='$result_target'  WHERE project_id='".$project_id."'";
                    $exec= mysqli_query($conn,$query); 
                    }else{} 

                  if($project_y_result==12){
                    $query="UPDATE y_monitoring SET  m12='$result_target'  WHERE project_id='".$project_id."'";
                    $exec= mysqli_query($conn,$query); 
                    }else{} 

                    if($exec){   header("Location: index_team.php?page=y_chart_target&projects=$project_id");
                      echo "<script type='text/javascript'>
                              $(document).ready(function() {
                              Swal.fire({
                              title: 'Saving Y's Successfully',
                              text: 'Saving Y's Success',
                              imageUrl: '../assets/img/logo_login.png', 
                              text: 'Great Job ',
                              imageWidth: 400,
                              imageHeight: 100,
                              imageAlt: 'ILC',
                              animation: false
                            }).then(function() { 
                              window.location.href = 'index_team.php?page=y_chart_target&projects=$project_id';
                              })}); 
                            </script>";	 
                      } 
                      else 
                      {
                          echo "Error: " . $sql . "<br>" . $conn->error;
                          echo "<script>Swal.fire({
                            title: '<i>Danger</i>', 
                            html: 'Final Saving',  
                            confirmButtonText: 'Back', 
                          });</script>";
                          echo '<script language="javascript">
                              swal("Error!","Message!","Final can not be saving").then(() => { 
                            window.history.back(); });
                            </script>';/**/  
                      }   
                    } 
                    else 
                    { 
                         echo "<script>Swal.fire({
                              title: '<i>Danger</i>', 
                              html: 'Final Saving',  
                              confirmButtonText: 'Back', 
                            });</script>";
                            echo '<script language="javascript">
                                swal("Astaga!","Message!","Final can not be saving").then(() => { 
                              window.history.back(); });
                              </script>';/**/  
                   }
         mysqli_close($conn);
                   
 /* VALUES ('".$dept_id."','".$jabat_id."','".$company_id."','".$management_id."','".$facilitator_id."','".$secretary_id."','".$teams_id."','".$teams_name."','".$slogan_teams."','".$approve1."','".$date_approve1."','".$description1."','".$leader_id."','".$approve2."','".$date_approve2."','".$description2."','".$approve3."','".$date_approve3."','".$description3."','".$file_dok."','".date('Y-m-d H:i:s')."')";*/

?>