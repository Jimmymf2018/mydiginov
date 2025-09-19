
 <?php 
require_once('db_connect.php');
 
//if(isset($_GET['teams_id']) && is_numeric($_GET['customer_id']))
if(isset($_POST['project']))
{ 
    $project = strip_tags($_POST['project']); 
	$qry = "SELECT  *  FROM  project_list  
 	WHERE  project_id='$project'";
 
	 $rs = $conn->query($qry);
 
	 while($row = $rs->fetch_array(MYSQLI_ASSOC)): 
 
        $project_id=$row['project_id'];   
        $project_name=$row['project_name'];   
        $teams_id=$row['teams_id'];      
        $descrption=$row['descrip'];        
        $date_created=$row['date_created']; ;
 
                $createTable = '<table  id="example" class="table table-striped table-hover dt-responsive display nowrap" width="100%" cellspacing="0"><tr>';  
                $createTable .= ' <thead class="w3-teal"><tr>';   
                $createTable .= '<th>Project Name</th>';   
                $createTable .= '<th>Description</th>';  
                $createTable .= '<th>Team</th>';  
                $createTable .= '<th>Date</th>';  
                $createTable .= '</tr></thead>';   
                $createTable .= '<tr>';   
                $createTable .= '<td><input class="form-control form-control-sm" name="'.$project_id.'" value="'.$project_name.'" disabled></td>';
                 $createTable .= '<td><input class="form-control form-control-sm" name="'.$descrption.'" value="'.$descrption.'" disabled></td>'; 
                $teams2 = $conn->query("SELECT * FROM team_list WHERE teams_id='$teams_id'"); 
                        while($row2= $teams2->fetch_assoc()):   
                $createTable .= '<td><input class="form-control form-control-sm"  value="'.$row2['teams_name'].'" disabled></td>'; 
                        endwhile;   
                 $createTable .= '<td><input class="form-control form-control-sm"  value="'.$date_created.'" disabled></td>'; 
                $createTable .= '</tr></table>';  
 

        endwhile; 
	echo $createTable; 
	$rs->close(); 
	$conn->close();    }
?>