 
 <?php /* 
require_once('db_connect.php');
 


if(isset($_POST['projects']))
{ 

  $projects =  strip_tags($_POST['projects']); 
	$qry = "SELECT   standar,descrip FROM  x_itemstandar_check   
 	WHERE project_id='".$projects."'";
 
	 $rs = $conn->query($qry);
 
	 while($row = $rs->fetch_array(MYSQLI_ASSOC)): 
    
   $no[] = $row['descrip'];   
    foreach( $no as $val) {    
      $createTable .= $val;//'<textarea type="text" style="display:block; height: 45px;" readonly name="descrip[]"  id="standar"  class="w3-select" value="">'.$val.'</textarea>'; 
    } 
   
    endwhile; 
     
        
	echo $createTable; 
	$rs->close();  
	$conn->close();    }*/
?>  
<?php 
require_once('db_connect.php');



if(isset($_POST['projects']))
{ 

 $projects =  strip_tags($_POST['projects']); 
   $qry = "SELECT  nos,standar,descrip FROM  x_itemstandar_check   
    WHERE project_id='".$projects."'";

    $rs = $conn->query($qry);

    while($row = $rs->fetch_array(MYSQLI_ASSOC)): 
   
  $no[] = $row['descrip'];  
   $createTable = '';  
   foreach( $no as $val) {  
    $createTable .= '<textarea type="text"  style="display:block; height: 45px;"  class="w3-select"    name="descrip[]"  id="descrip" value="" readonly>'.$val.'</textarea>'; 
  }  
  
   endwhile; 
    
       
   echo $createTable; 
   $rs->close();  
   $conn->close();    }
?> 