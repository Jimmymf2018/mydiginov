 <?php 
require_once('db_connect.php');
 

//Submit data or extra rows
if(isset($_REQUEST['action']) and $_REQUEST['action']=="saveAddMore"){
    extract($_REQUEST);
    $project_id=  isset($_POST['project_id']);
    $item=  isset($_POST['item']);
    $m1=  isset($_POST['m1']);
    $m2=  isset($_POST['m2']);
    $m3=  isset($_POST['m3']);
    $m4=  isset($_POST['m4']);
    $m5=  isset($_POST['m5']);
    $m6=  isset($_POST['m6']);
    $m7=  isset($_POST['m7']);
    $m8=  isset($_POST['m8']);
    $m9=  isset($_POST['m9']);
    $m10=  isset($_POST['m10']);
    $m11=  isset($_POST['m11']);
    $m12=  isset($_POST['m12']);
    foreach($users as $key=>$un){
         $result =   $conn->query("SELECT * FROM y_monitoring WHERE id ='$un'");
         while($vol  =   $result->fetch_assoc()){ 
               $conn->query('INSERT INTO y_monitoring (project_id, item, date_input,m1, m2,m3,m4,m5,m6,m7,m8,m9,m10,m11,m12) VALUES ("'.$project_id.'","'.$item.'","'.date('Y-m-d H:i:s').'","'.$m1.'","'.$m2.'","'.$m3.'","'.$m4.'","'.$m5.'","'.$m6.'","'.$m7.'","'.$m8.'","'.$m9.'","'.$m10.'","'.$m11.'","'.$m12.'") ');
         }
    }
    echo '<div class="alert alert-success"><i class="fa fa-fw fa-thumbs-up"></i> User added successfully!</div>|***|add';
}/**/
 
?>  