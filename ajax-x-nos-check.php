<?php 
require_once('db_connect.php');

if(isset($_POST['projects']))
{ 

  $projects =  strip_tags($_POST['projects']); 
	$qry = "SELECT  * FROM  x_itemstandar_check   
 	WHERE project_id='".$projects."'";
 
	 $rs = $conn->query($qry);
 
	 while($row = $rs->fetch_array(MYSQLI_ASSOC)): 
    
   $no[] = $row['nos'];  
    $createTable = '';  
    foreach( $no as $val) {  
      $createTable .= '<textarea type="text"  style="display:block; height: 45px;"  class="w3-select"    name="nos[]"  id="nos" value="" readonly>'.$val.'</textarea>'; 
    }  
   
    endwhile;      
        
	echo $createTable; 
	$rs->close();  
	$conn->close();    }
?>  
