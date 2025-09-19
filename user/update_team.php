<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>
<?php 
error_reporting(E_ALL);
		 
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
	
include 'db_connect.php'; 

if($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
if($_POST['submit']) {  

     /*echo $_POST['teams_id'];
     echo $_POST['emp2'];
     echo $_POST['file_dok']; */
               $name = $_FILES['img']['name'];  
               $temp_name = $_FILES['img']['tmp_name'];   

                $dept_id=$_POST['dept_id']; 
                $company_id=$_POST['company_id'];   
                $facilitator_id=$_POST['facilitator_id'];
                $secretary_id=$_POST['secretary_id'];
                $leader_id=$_POST['leader_id'];
                $teams_id=$_POST['teams_id'];
                $teams_name=$_POST['teams_name']; 
                $file_dok=$_POST['file_dok'];
                $slogan_teams=$_POST['slogan_teams'];  
                $tgl_dev=$_POST['tgl_dev'];   
                $management_id=$_POST['management_id']; 
              //  $emplist=$_POST['emplist'];
               // $empx=implode(',',$_POST['emplist']);
               
               $emp1 = isset($_POST['emp1']) ? (int)$_POST['emp1'] : 0;
                $emp2 = isset($_POST['emp2']) ? (int)$_POST['emp2'] : 0;
                $emp3 = isset($_POST['emp3']) ? (int)$_POST['emp3'] : 0;
                $emp4 = isset($_POST['emp4']) ? (int)$_POST['emp4'] : 0;
                $emp5 = isset($_POST['emp5']) ? (int)$_POST['emp5'] : 0;
                $emp6 = isset($_POST['emp6']) ? (int)$_POST['emp6'] : 0;
                $emp7 = isset($_POST['emp7']) ? (int)$_POST['emp7'] : 0;
                $emp8 = isset($_POST['emp8']) ? (int)$_POST['emp8'] : 0;
                $emp9 = isset($_POST['emp9']) ? (int)$_POST['emp9'] : 0;
                $emp10 = isset($_POST['emp10']) ? (int)$_POST['emp10'] : 0; 
               /*  
                $emp1 =  $_POST['emp1'];
                $emp2 = $_POST['emp2'];
                $emp3 = $_POST['emp3'];
                $emp4 = $_POST['emp4'];
                $emp5 = $_POST['emp5'];
                $emp6 = $_POST['emp6'];
                $emp7 = $_POST['emp7'];
                $emp8 = $_POST['emp8'];
                $emp9 = $_POST['emp9'];
                $emp10 =$_POST['emp10']; */
                $pic =$_FILES['img']['name'];
               // echo $empx;

              /*  $qry = $conn->query("SELECT  * FROM teams_sheet WHERE teams_id='$teams_id'  and emp in('$empx') and level_emp='5'");
                while($row= $qry->fetch_assoc()): 
                $lemp = $row['emp'];

                    if($lemp==''){
                      foreach($emplist as $key=>$un){  
                          $sql10 = "INSERT INTO teams_sheet(teams_id, project_id,company_id, emp,level_emp, date_teams,status_team) 
                          VALUES ('$teams_id', '','$company_id', '$emplist[$key]',5,'".date('Y-m-d H:i:s')."',1)";
                          mysqli_query($conn, $sql10);  
                        }
                    }else{
                        foreach($emplist as $key=>$un){  
                          $sql11 = "UPDATE teams_sheet SET  emp='$emplist[$key]' WHERE teams_id='$teams_id'  and company_id='$company_id'";
                          mysqli_query($conn, $sql11);  
                        }
                    }
                 endwhile;*/

           if(!empty($pic)){
                $fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
                $move = move_uploaded_file($_FILES['img']['tmp_name'],'assets/uploads/tim/'. $fname); 
                
               
                //if($fname){
              

                 if($move){     
                  $sql ="UPDATE team_list SET dept_id='$dept_id',management_id='$management_id',facilitator_id='$facilitator_id',secretary_id='$secretary_id', teams_name='$teams_name',file_image='$fname',slogan_teams='$slogan_teams',leader_id='$leader_id',emp1='$emp1',emp2='$emp2',emp3='$emp3',emp4='$emp4',emp5='$emp5',emp6='$emp6',emp7='$emp7',emp8='$emp8',emp9='$emp9',emp10='$emp10',date_created='$tgl_dev' WHERE teams_id='$teams_id' and company_id='$company_id' and dept_id='$dept_id'";
                  mysqli_query($conn, $sql);
  
                
                              /*echo '<script>alert("Team Update successfully!")</script>';
                             // header("Location: {$_SERVER['HTTP_REFERER']}"); 
                             header("Location:http://localhost/buninjo_innovation/index_team.php?page=team_home");*/
                             echo " <script type='text/javascript'>
                             $(document).ready(function() {
                             Swal.fire({
                             title: '환영',
                             text: 'Success Update', 
                             imageUrl: 'assets/img/logo_step.png',
                             text: 'Good Job  ',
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
                              echo "Error: " . $sql . "<br>" . $conn->error;
                         }  
                     
                  // }    
               }
               else
               { 
                echo $emp4;
                echo $teams_id;
                echo $dept_id;
                echo $management_id;
                echo $facilitator_id;
                echo $secretary_id;

                        $sql2 ="UPDATE team_list SET management_id='$management_id',facilitator_id='$facilitator_id',secretary_id='$secretary_id', teams_name='$teams_name',slogan_teams='$slogan_teams',leader_id='$leader_id',emp1='$emp1',emp2='$emp2',emp3='$emp3',emp4='".$emp4."',emp5='$emp5',emp6='$emp6',emp7='$emp7',emp8='$emp8',emp9='$emp9',emp10='$emp10', date_created='$tgl_dev' WHERE teams_id='".$teams_id."' and company_id='".$company_id."' and dept_id='".$dept_id."'";
                         // $sql2 ="UPDATE team_list SET emp4='".$emp4."',emp5='$emp5',emp6='$emp6',emp7='$emp7',emp8='$emp8',emp9='$emp9',emp10='$emp10',date_created='$tgl_dev' WHERE teams_id='".$teams_id."' and company_id='".$company_id."' and dept_id='".$dept_id."'";
                         mysqli_query($conn, $sql2);
                          
                           if($sql2){   
                                      /*  echo '<script>alert("Team Update successfully!")</script>';
                                       // header("Location: {$_SERVER['HTTP_REFERER']}"); 
                                       header("Location:http://localhost/buninjo_innovation/index_team.php?page=team_home");*/
                                       echo " <script type='text/javascript'>
                                       $(document).ready(function() {
                                       Swal.fire({
                                       title: '환영',
                                       text: 'Success Update', 
                                       imageUrl: 'assets/img/logo_step.png',
                                       text: 'Good Job  ',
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
                                        echo "Error: 2 " . $sql2 . "<br>" . $conn->error;
                                   }  
                               
                               
               }
                
        exit;
}
    
$conn->close();  
 /* VALUES ('".$dept_id."','".$jabat_id."','".$company_id."','".$management_id."','".$facilitator_id."','".$secretary_id."','".$teams_id."','".$teams_name."','".$slogan_teams."','".$approve1."','".$date_approve1."','".$description1."','".$leader_id."','".$approve2."','".$date_approve2."','".$description2."','".$approve3."','".$date_approve3."','".$description3."','".$file_dok."','".date('Y-m-d H:i:s')."')";*/

?>