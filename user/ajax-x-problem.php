 
 <?php 
require_once('db_connect.php');
 


if(isset($_POST['projects']))
{ 

  $projects =  strip_tags($_POST['projects']); 
	$qry = "SELECT  x_no,x_problem,x_improvement,x_when,x_action FROM  x_problem_plan   
 	WHERE project_id='".$projects."'";
 
	 $rs = $conn->query($qry);
 
	 while($row = $rs->fetch_array(MYSQLI_ASSOC)): 
    
   $no[] = $row['x_problem']; 
    /* $problem[] = $row['x_problem'];
    $improvement[] = $row['x_improvement'];
    $when[] = $row['x_when'];
*/
    $createTable = '';  
    foreach( $no as $val) {    
      $createTable .= '<textarea type="text" style="display:block; height: 45px;" readonly name="x_problem_data[]"  id="x_problem_data"  class="w3-select" value="">'.$val.'</textarea>'; 
    }  
   /* foreach( $problem as $vol) { 
      $createTable .= '<div class="col-sm-3">';
      $createTable .= '<input type="text"  class="w3-select" value="'.$vol.'" ></input>';
      $createTable .= '</div>';    
    }
    foreach( $improvement as $vil) { 
      $createTable .= '<div class="col-sm-3">';
      $createTable .= '<input type="text"  class="w3-select"  value="'.$vil.'"></input>';
      $createTable .= '</div>';   
    }
    foreach( $when as $vul) {   
      $createTable .= '<div class="col-sm-2">';
      $createTable .= '<input type="date"  class="center  w3-select inDate"  value="'.$vul.'"></input>';
      $createTable .= '</div> ';  
    }    
      $createTable .= '<div class="col-sm-2">';
      $createTable .= '<input type="date"  class="center  w3-select inDate"  value=""></input>';
      $createTable .= '</div> '; 
      $createTable .= '</div>'; 
      */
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