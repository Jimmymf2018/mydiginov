<?php 
ini_set('memory_limit', '-1');
error_reporting(E_ALL);
error_reporting(1);
set_time_limit(300);

include 'db_connect.php'; 
session_start();   

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
if($_POST['submit']) {  
                
                $dept_id=$_POST['deptid']; 
                $dept_name=$_POST['dept_name']; 
                $dept_sub=$_POST['dept_sub'];  
               
  
                    $sql2 = "INSERT INTO m_dept(dept_id,dept_name, dept_sub, dept_company) 
                             VALUES ('$dept_id','$dept_name', '$dept_sub','".$_SESSION['login_inov_company_id']."')";
                             mysqli_query($conn, $sql2);
                 if($sql2){   
                              echo '<script>alert("Department added successfully!")</script>';
                             // header("Location: {$_SERVER['HTTP_REFERER']}");
                              //header("Location:http://localhost/buninjo_innovation/index_mng.php?page=user_list");
                              header("Location:./index_team.php?page=dept_list");
                                    
                         } 
                         else 
                         {
                              echo "Error: " . $sql . "<br>" . $conn->error;
                         }  
                      
        exit;
}
    
$conn->close();  
 /* VALUES ('".$dept_id."','".$jabat_id."','".$company_id."','".$management_id."','".$facilitator_id."','".$secretary_id."','".$teams_id."','".$teams_name."','".$slogan_teams."','".$approve1."','".$date_approve1."','".$description1."','".$leader_id."','".$approve2."','".$date_approve2."','".$description2."','".$approve3."','".$date_approve3."','".$description3."','".$file_dok."','".date('Y-m-d H:i:s')."')";*/

?>