<?php 
// Include the database config file 
/*include_once 'db_connect.php'; 
 
if(!empty($_REQUEST["no_jenis"])){ 
    // Fetch state data based on the specific country 
    $query = "SELECT * FROM m_jenis_sub_limbah_b3 WHERE no_jenis  = '".$_REQUEST['no_jenis']."' AND status = 0 ORDER BY no_jenis ASC"; 
    $result = $conn->query($query); 
     
    // Generate HTML of state options list  
    if($result->num_rows > 0){ 
       // echo '<option value="">Select Sub Limbah</option>'; 
        while($row = $result->fetch_array()){  
          //  echo $row['jenis_sub_limbah_b3'];  
            
            echo $row['jenis_sub_limbah_b3'];
        } 
    }else{ 
        echo '';
}elseif(!empty($_POST["limbah_sub_b3"])){ 
    // Fetch city data based on the specific state 
    $query = "SELECT * FROM m_jenis_sub_limbah_b3 WHERE no_sub_jenis = ".$_POST['no_sub_jenis']." AND status = 1 ORDER BY no_sub_jenis ASC"; 
    $result = $conn->query($query); 
     
    // Generate HTML of city options list 
    if($result->num_rows > 0){ 
        echo '<option value="">Select city</option>'; 
        while($row = $result->fetch_assoc()){  
            echo '<option value="'.$row['no_sub_jenis'].'">'.$row['jenis_sub_limbah_b3'].'</option>'; 
        } 
    }else{ 
        echo '<option value="">City not available</option>'; 
    } 
} */
?>
<?php
include_once("db_connect.php");
if(!empty($_GET['teams_id'])) { 
	$sql = "SELECT count(*) as count FROM project_list a  
            INNER JOIN project_final b ON a.project_id=b.project_id 
            WHERE b.approve_final3=0 and  a.teams_id='".$_GET['teams_id']."'";// and bulan='".$_GET['bulan']."'  
	$resultset = mysqli_query($conn, $sql) or die("database error:". mysqli_error($conn));	
	  $data = array();
	while( $rows = mysqli_fetch_assoc($resultset) ) { 
            echo  $rows['count'];  
	}
	        echo $rows ;
} else {
	echo 'null';	
}
?>