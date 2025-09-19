
<?php 
require_once('db_connect.php');
 
//if(isset($_GET['teams_id']) && is_numeric($_GET['customer_id']))
if(isset($_POST['projects']))
{ 
	$createTable='';
	$projects = $_POST['projects']; 
	$qry = "SELECT  *  FROM  x_problem_plan   
 	WHERE project_id='$projects'";
 
	 $rs = $conn->query($qry);
 
	 while($row = $rs->fetch_array(MYSQLI_ASSOC)): 
    $allRows[] = $row; 
    
    foreach( $allRows as $value) {
      $createTable .= $value['x_improvement'];
      }  
    endwhile; 
	echo $createTable;  
	$rs->close(); 
	$conn->close();  
  }
?>  