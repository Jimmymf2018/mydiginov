 <?php 
require_once('db_connect.php');
 
if(isset($_POST['projects']))
{ 
    $projects = strip_tags($_POST['projects']); 
	$qry = "SELECT  *  FROM  project_list  
 	WHERE project_id='$projects'"; 
	 $rs = $conn->query($qry); 
	 while($row = $rs->fetch_array(MYSQLI_ASSOC)):  
              $createTable = $row['project_id'];  
    endwhile;              
	echo $createTable; 
	$rs->close();  
	$conn->close();   
 }
?>  