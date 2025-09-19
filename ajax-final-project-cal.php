 <?php 
require_once('db_connect.php');
 
if(isset($_POST['projects']))
{  
    $projects = strip_tags($_POST['projects']);  

	$qry3 = "SELECT  *  FROM  project_do
 	WHERE project_id='$projects'"; 
	 $rs = $conn->query($qry3); 
	 while($row3 = $rs->fetch_array(MYSQLI_ASSOC)):     
			 //$createTable = $row3['project_y'];  

             $tgl=$row3['date_created'];
             $year=date('Y',strtotime($tgl));
             $month=date('F',strtotime($tgl));
             $day=date('d',strtotime($tgl));
             $dayname=date('l',strtotime($tgl));/**/
              
     $createTable =  '<time  datetime="'.$tgl.'" class="icon">
       <em id='.$dayname.'></em>
       <strong id='.$month.'></strong>
       <span id ='.$day.'></span>
     </time>'; 
    endwhile;  
    echo $createTable; 
	$rs->close();  
	$conn->close();   
 }
?>  