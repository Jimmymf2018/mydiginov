<?php 
 
require_once('db_connect.php');
 
if(isset($_POST['projects']))
{
   $project = $_POST['projects'];
   $find=mysqli_query($conn,"select d_kpi,d_unit,d_baseline  from project_do where project_id=$project"); 
    while($row=mysqli_fetch_array($find))
    {
        $row1=array();
        $row1['projects'] = $_POST['projects']; 
        $d_kpi= $row['d_kpi'];
        $d_baseline=$row['d_baseline'];
        $d_unit=$row['d_unit'];

        $row1['d_kpi']= $_POST['d_kpi'];
        $row1['d_baseline']= $_POST['d_baseline'];
        $row1['d_unit']= $_POST['d_unit'];
        echo json_encode($row1);
    }
    // exit();
  //die(json_encode($row1));
}
/* 
require_once('db_connect.php');
 
if(isset($_POST['projects']))
{  
    $projects = strip_tags($_POST['projects']);  

    $row1=array();
	$qry3 = "SELECT d_kpi,d_unit,d_baseline FROM  project_do
 	         WHERE project_id='$projects'"; 
	 $rs = $conn->query($qry3); 
	 while($row3 = $rs->fetch_array(MYSQLI_ASSOC)):    
        $row1[] = $row3;    
    endwhile;              
	 
        echo  $row1[0] ; 
	$rs->close();  
	$conn->close();   
 }  */
?>  