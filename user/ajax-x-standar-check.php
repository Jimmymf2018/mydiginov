<?php /*
require_once('db_connect.php');
 


if(isset($_POST['projects']))
{ 

  $projects =  strip_tags($_POST['projects']); 
	$qry = "SELECT  * FROM  x_itemstandar_check   
 	WHERE project_id='".$projects."'";
 
	 $rs = $conn->query($qry);
 
	 while($row = $rs->fetch_array(MYSQLI_ASSOC)): 
    
   $no[] = $row['standar'];  
    $createTable = '';  
    foreach( $no as $val) {    
        $createTable .=''  ; 
      $createTable .=  $val;//'<input type="text" style="display:block; height: 45px;" readonly name="standar[]"  id="standar"  class="w3-select" value="">'.$val.'</input>'; 
    }  
   
    endwhile; 
     
        
	echo $createTable; 
	$rs->close();  
	$conn->close();    }*/
?>  

<?php /*
require_once('db_connect.php');
 
//if(isset($_GET['teams_id']) && is_numeric($_GET['customer_id']))
if(isset($_POST['projects']))
{ 
	$createTable='';
	$projects = $_POST['projects']; 
	$qry = "SELECT  standar  FROM  x_itemstandar_check   
 	WHERE project_id='$projects'";
 
	 $rs = $conn->query($qry);
 
	 while($row = $rs->fetch_array(MYSQLI_ASSOC)): 
    $allRows[] = $row; 
    
    foreach( $allRows as $value) {
      $createTable .= $value['standar'];
      }  
    endwhile; 
	echo $createTable;  
	$rs->close(); 
	$conn->close();  
  }*/
?>    
 
 <?php 
require_once('db_connect.php');
 


if(isset($_POST['projects']))
{ 

  $projects =  strip_tags($_POST['projects']); 
	$qry = "SELECT   nos,standar,descrip FROM  x_itemstandar_check   
 	WHERE project_id='".$projects."'";
 
	 $rs = $conn->query($qry);
 
	 while($row = $rs->fetch_array(MYSQLI_ASSOC)): 
    
   $no[] = $row['standar'];  
    $createTable = '';  
    foreach( $no as $val) {  
		$createTable .= '<textarea type="text"  style="display:block; height: 45px;"  class="w3-select"    name="standar[]"  id="standar" value="" readonly>'.$val.'</textarea>'; 
	}  
   
    endwhile; 
     
        
	echo $createTable; 
	$rs->close();  
	$conn->close();    }
?> 