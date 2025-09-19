
 <?php 
require_once('db_connect.php');
 
//if(isset($_GET['teams_id']) && is_numeric($_GET['customer_id']))
if(isset($_POST['projects']))
{ 
    $projects = strip_tags($_POST['projects']); 
	$qry = "SELECT  *  FROM  project_plan    
 	WHERE project_id='$projects'"; 
	 $rs = $conn->query($qry); 
	 while($row = $rs->fetch_array(MYSQLI_ASSOC)): 
        $createTable = $row['p_baseline']; 
	echo $createTable; 
endwhile; 
	$rs->close(); 
	$conn->close();  
  }
?>  