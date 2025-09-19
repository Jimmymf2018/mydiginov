 <?php 
require_once('db_connect.php');
 
if(isset($_POST['employee_id']))
{ 
    $employee_id = strip_tags($_POST['employee_id']); 
	$qry = "SELECT  *  FROM  employee   
 	WHERE employee_id='$employee_id'"; 
	 $rs = $conn->query($qry); 
	 while($row = $rs->fetch_array(MYSQLI_ASSOC)):  
              $createTable = $row['employee_email'];  
    endwhile;              
	echo $createTable; 
	$rs->close();  
	$conn->close();   
 }
?>  