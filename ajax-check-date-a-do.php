 <?php 
require_once('db_connect.php');
 
if(isset($_POST['projects']))
{  
    $projects = strip_tags($_POST['projects']);  

	$qry3 = "SELECT  *  FROM  schedule_time_do
        	 WHERE project_id='$projects'"; 
	 $rs = $conn->query($qry3); 
        while($row3 = $rs->fetch_array(MYSQLI_ASSOC)):   
                $createTable = $row3['schedule_do']; 
        endwhile;              
       
        if(empty($createTable)) {
            echo '';
        } else {
            echo $createTable;
        }  
	$rs->close();  
	$conn->close();   
 }
?>  