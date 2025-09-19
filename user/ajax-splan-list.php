 <?php 
require_once('db_connect.php');
 
if(isset($_POST['projects']))
{  
    $projects = strip_tags($_POST['projects']); 
	$qry2 = "SELECT  *  FROM  schedule_time
 	WHERE project_id='$projects'"; 
	 $rs = $conn->query($qry2); 
	 while($row2 = $rs->fetch_array(MYSQLI_ASSOC)):   
              $createTable = $row2['schedule_plan'];  
    endwhile;              
	echo $createTable; 
	$rs->close();  
	$conn->close();   
 }
?>  