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
//Submit data or extra rows
if(isset($_REQUEST['action']) and $_REQUEST['action']=="saveAddMore"){
    extract($_REQUEST);
    $project_id= $_POST['project_id'];
    $item =  $_POST['item'];
    $m1=  $_POST['m1'];
    $m2=  $_POST['m2'];
    $m3=  $_POST['m3'];
    $m4=  $_POST['m4'];
    $m5=  $_POST['m5'];
    $m6=  $_POST['m6'];
    $m7=  $_POST['m7'];
    $m8=  $_POST['m8'];
    $m9=  $_POST['m9'];
    $m10=  $_POST['m10'];
    $m11=  $_POST['m11'];
    $m12=  $_POST['m12'];
    foreach($users as $key=>$un){
         $result =   $conn->query("SELECT * FROM y_monitoring WHERE id ='$un'");
         while($vol  =   $result->fetch_assoc()){ 
               $conn->query('INSERT INTO y_monitoring (project_id, item, date_input,m1, m2,m3,m4,m5,m6,m7,m8,m9,m10,m11,m12) VALUES ("'.$project_id.'","'.$item.'","'.date('Y-m-d H:i:s').'","'.$m1.'","'.$m2.'","'.$m3.'","'.$m4.'","'.$m5.'","'.$m6.'","'.$m7.'","'.$m8.'","'.$m9.'","'.$m10.'","'.$m11.'","'.$m12.'") ');
         }
    }
    echo '<div class="alert alert-success"><i class="fa fa-fw fa-thumbs-up"></i> User added successfully!</div>|***|add';
}/**/
 ?>