 
 <?php 
require_once('db_connect.php');
 


if(isset($_POST['projects']))
{ 

  $projects =  strip_tags($_POST['projects']); 
	$qry = "SELECT  x_no,x_problem,x_improvement,x_when,x_action FROM  x_problem_plan   
 	WHERE project_id='".$projects."'";
 
	 $rs = $conn->query($qry);
 
	 while($row = $rs->fetch_array(MYSQLI_ASSOC)): 
    
   $x_action[] = $row['x_action'];   
    $createTable = '';  
    foreach( $x_action as $val) {  
      $createTable .= '<textarea type="date"  style="height: 45px;" class="w3-select" name="x_action_data[]"  id="x_action_data" value="" >'.$val.'</textarea>';  
    
    }  
   
    endwhile; 
     
        
	echo $createTable; 
	$rs->close();  
	$conn->close();    }
?> 
<script>
  
var d = new Date(),
    month = d.getMonth() + 1,
    date = d.getDate(),
    year = d.getFullYear(),
    area = document.getElementsByTagName("textarea")[0];

area.value = date +"/"+ month +"/"+ year;
</script>