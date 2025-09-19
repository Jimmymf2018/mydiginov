<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>

<?php
include 'db_connect.php'; 
if (isset($_POST['project_do'])) {

	$project_do = strip_tags($_POST['project_do']);
  $teams_id=$_POST['teams_id']; 
  $desc_do=$_POST['desc_do']; 
  $d_kpi=$_POST['d_kpi'];  
  $d_unit=$_POST['d_unit']; 
  $d_baseline=$_POST['d_baseline']; 
  $d_target=$_POST['d_target'];  
  $project_y=$_POST['project_y']; 
  $x1_problem=$_POST['x1_problem'];  
  $file_dok=$_POST['file_dok'];  
  $x1_improvement=$_POST['$x1_improvement'];
  $x1_when=$_POST['x1_when']; 
  $d_plan=$_POST['d_plan'];
  $d_do=$_POST['d_do']; 
  $d_check=$_POST['d_check'];
  $d_final=$_POST['d_final'];
 $a_plan=$_POST['a_plan'];
$a_do=$_POST['a_do'];
 $a_check=$_POST['a_check'];
  $a_final=$_POST['a_final'];

 $query="UPDATE project_do SET desc_do='$desc_do',d_kpi='$d_kpi',d_unit='$d_unit',d_baseline='$d_baseline',d_target='$d_target',project_y='$project_y',x1_problem='$x1_problem',x1_improvement='$x1_improvement',x1_when='$x1_when',d_plan='$d_plan',d_do='$d_do',d_check='$d_check',d_final='$d_final',a_plan='$a_plan',a_do='$a_do',a_check='$a_check',a_final='$a_final',file_dok='$file_dok',status_do=1,date_created='".date('Y-m-d H:i:s')."' WHERE project_do='".$project_do."'";
    $exec= mysqli_query($conn,$query);  
    if($exec){        
        echo "<script type='text/javascript'>
        $(document).ready(function() {
        swal({ 
            title: '거부하다',
            allowOutsideClick: false,
            imageUrl: '../assets/img/logo_login.png',
            text: 'Update Do Success',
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
    die;
}
?>
 