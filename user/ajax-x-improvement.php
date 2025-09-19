 
 <?php 
require_once('db_connect.php');
 


if(isset($_POST['projects']))
{ 

  $projects =  strip_tags($_POST['projects']); 
	$qry = "SELECT  x_no,x_problem,x_improvement,x_when,x_action FROM  x_problem_plan   
 	WHERE project_id='".$projects."'";
 
	 $rs = $conn->query($qry);
 
	 while($row = $rs->fetch_array(MYSQLI_ASSOC)): 
    
   $no[] = $row['x_improvement'];  
    $createTable = '';  
    foreach( $no as $val) {  
      $createTable .= '<textarea type="text"  style="display:block; height: 45px;"  class="w3-select"    name="x_improvement_data[]"  id="x_improvement_data" value="">'.$val.'</textarea>'; 
    }  
   
    endwhile; 
     
        
	echo $createTable; 
	$rs->close();  
	$conn->close();    }
?> 