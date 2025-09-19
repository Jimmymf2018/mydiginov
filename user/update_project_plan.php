<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>
<?php
ini_set('memory_limit', '-1');

include 'db_connect.php'; 
session_start();   	

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }
if($_POST['submit']) {     
    if (isset($_FILES['uploadedFile']) || $_FILES["uploadedFile"]['error'] == '4' && $_FILES['uploadedFile']['error'] === UPLOAD_ERR_OK) { 
  
        $fileTmpPath = $_FILES['uploadedFile']['tmp_name'];
        $fileName = $_FILES['uploadedFile']['name'];
        $fileSize = $_FILES['uploadedFile']['size'];
        $fileType = $_FILES['uploadedFile']['type'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

  $project_id = strip_tags($_POST['project_namex']);
  $project_plan = strip_tags($_POST['project_plan']);
  $desc_plan=$_POST['desc_plan'];
  $p_kpi=$_POST['p_kpi'];
  $p_unit=$_POST['p_unit'];
  $p_baseline=$_POST['p_baseline'];
  $p_target=$_POST['p_target'];
 // $project_y=$_POST['project_y'];
  $p_plan=isset($_POST['p_plan']) ? $_POST['p_plan']: ''; 
  $p_do=isset($_POST['p_do']) ? $_POST['p_do']: ''; 
  $p_check=isset($_POST['p_check']) ? $_POST['p_check']: ''; 
  $p_final=isset($_POST['p_final']) ? $_POST['p_final']: ''; 
  $a_plan=$_POST['a_plan'];
  $a_do=$_POST['a_do'];
  $a_check=$_POST['a_check'];
  $a_final=$_POST['a_final']; 
  
  $x_no=$_POST['x_no'];
  $x_problem=$_POST['x_problem'];
  $x_improvement=$_POST['x_improvement'];
  $x_when=$_POST['x_when']; 

  $fname = strtotime(date('y-m-d H:i')).'_'.$fileName;
  $move = move_uploaded_file($fileTmpPath,'assets/uploads/file/'. $fname);  

    $query="UPDATE project_plan SET  desc_plan='$desc_plan',p_kpi='$p_kpi',p_unit='$p_unit',p_baseline='$p_baseline',p_target='$p_target',p_plan='$p_plan',p_do='$p_do',p_check='$p_check',p_final='$p_final',a_plan='$a_plan',a_do='$a_do',a_check='$a_check',a_final='$a_final',file_dok='$fname',reject=0,reject1=0,reject2=0   WHERE project_id='".$project_id."'";
    $exec= mysqli_query($conn,$query);  

    /* */

    if($exec){    

        foreach($x_no as $key=>$un){    
            $conn->query("UPDATE x_problem_plan SET  x_problem='$x_problem[$key]', x_improvement='$x_improvement[$key]', x_when='$x_when[$key]'    WHERE  project_id='$project_id' and project_plan='$project_plan' and x_no='$un'");
         } 
    
        echo "<script type='text/javascript'>
        $(document).ready(function() {
        swal({ 
            title: '거부하다',
            allowOutsideClick: false,
            imageUrl: '../assets/img/logo_login.png',
            text: 'Update Plan Success',
            type: 'success' 
        }).then(function() { 
            window.location.href = 'index_team.php?page=project_progress&pages=26';
            })}); 
        </script>";   
    }
    else
    {
        $msg= "Error: " . $query . "<br>" . mysqli_error($conn);
        echo $msg; 
    } 
} else 
            { 
                  echo "<script>Swal.fire({
                      title: '<i>Danger</i>', 
                      html: 'Check Saving',  
                      confirmButtonText: 'Back', 
                    });</script>";
                    echo '<script language="javascript">
                        swal("Astaga!","Message!","Check can not be saving").then(() => { 
                      window.history.back(); });
                      </script>';/**/  
            }   
        
        exit; 
}
?>
 