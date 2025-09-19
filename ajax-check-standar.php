
<?php include 'db_connect.php' ?>
 <?php  $s=1; 
if(isset($_REQUEST['action']) and $_REQUEST['action']=="addDataRow"){
 
    ?> 
    <tr>  
        <td align="center" class="text-danger" >  
           <input type="text"  class="w3-select" name="nos[]"  id="nos" style="text-align:center;background-color:#D1EAFC;" value=""></input>
        </td>   
        <td align="center" class="text-danger" >  
           <input type="text"  class="w3-select" name="standar[]"  id="standar" style="text-align:left;background-color:#D1EAFC;" value=""></input>
        </td>   
        <td align="center" class="text-danger" >  
           <input type="text"  class="w3-select" name="descrip[]"  id="descrip" style="text-align:left;background-color:#D1EAFC;" value=""></input>
        </td> 
    </tr>
    <?php
    echo '|***|addmore';
}
 
//Submit data or extra rows
/*if(isset($_REQUEST['action']) and $_REQUEST['action']=="saveAddMore"){
    extract($_REQUEST);
     
    foreach($improve as $key=>$un){
                $result =   $conn->query("SELECT * FROM users WHERE id ='$un'");
                while($vol  =   $result->fetch_assoc()){
                    $dept_id=$vol['dept'];
        $conn->query('INSERT INTO project_do (name, dept_id, jabat_id, company_id,management_id, user_teams,date_created) VALUES ("'.$un.'", "'.$dept_id.'","'.$userjabat[$key].'",  "'.$usercompany[$key].'","'.$management_id.'", "'.$user_teams.'","'.date('Y-m-d H:i:s').'") ');
                }
    }
  /*  echo '<div class="alert alert-success"><i class="fa fa-fw fa-thumbs-up"></i> User added successfully!</div>|***|add';
}*/

?>