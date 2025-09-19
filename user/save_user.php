<?php  

error_reporting(E_ALL);
ini_set('display_errors',1); 
ini_set('log_errors',1);
ini_set('memory_limit', '32M');
ini_set('post_max_size', '16M');
ini_set('upload_max_filesize', '16M');


include 'db_connect.php'; 
session_start();   

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
if($_POST['submit']) {  
               
        $name       = $_FILES['img']['name'];  
        $temp_name  = $_FILES['img']['tmp_name'];  
          if($name && !empty($name)){ 
                $dept_id=$_POST['dept_id'];
                $jabat_id=$_POST['jabat_id']; 
                $password=$_POST['password'];
                $employee_id=$_POST['emp_id']; 
                $emp_name=$_POST['emp_name']; 
                $email=$_POST['email']; 
                $comp=$_SESSION['login_inov_company_id'];
               

                $fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
                $move = move_uploaded_file($_FILES['img']['tmp_name'],'assets/uploads/user/'. $fname); 

                if($fname){
                    $sql = "INSERT INTO users(employee_id,username, email, password, jabatan, dept, company_id,avatar,date_created) 
                            VALUES ('$employee_id','$emp_name','$email','".md5($password)."','$jabat_id','$dept_id','".$comp."','$fname','".date('Y-m-d H:i:s')."')";
                            mysqli_query($conn, $sql);

                    $sql2 = "INSERT INTO employee(employee_id,employee_name, employee_jabat, employee_dept, employee_company,employee_email, employee_status) 
                             VALUES ('$employee_id','$emp_name','$jabat_id','$dept_id','".$comp."','$email',1)";
                             mysqli_query($conn, $sql2);
                 if($move){   
                              echo '<script>alert("User added successfully!")</script>';
                             // header("Location: {$_SERVER['HTTP_REFERER']}");
                              //header("Location:http://localhost/buninjo_innovation/index_mng.php?page=user_list");
                              header("Location:./index_team.php?page=user_list_view");
                                    
                         } 
                         else 
                         {
                              echo "Error: " . $sql . "<br>" . $conn->error;
                         }  
                     
                    }    
                }
        exit;
}
    
$conn->close();  
 /* VALUES ('".$dept_id."','".$jabat_id."','".$company_id."','".$management_id."','".$facilitator_id."','".$secretary_id."','".$teams_id."','".$teams_name."','".$slogan_teams."','".$approve1."','".$date_approve1."','".$description1."','".$leader_id."','".$approve2."','".$date_approve2."','".$description2."','".$approve3."','".$date_approve3."','".$description3."','".$file_dok."','".date('Y-m-d H:i:s')."')";*/

?>