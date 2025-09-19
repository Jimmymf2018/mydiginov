<?php
include 'db_connect.php';

if(!isset($_POST['searchTerm'])){ 
    $fetchData = mysqli_query($con,"select * from employee order by employee_name limit 5");
}else{ 
    $search = $_POST['searchTerm'];   
    $fetchData = mysqli_query($con,"select * from employee where employee_name like '%".$search."%' limit 5");
} 

$data = array();
while ($row = mysqli_fetch_array($fetchData)) {    
    $data[] = array("id"=>$row['employee_id'], "text"=>$row['employee_name']);
}
echo json_encode($data);