
<?php include 'db_connect.php' ?>
 <?php  $s=1; 
if(isset($_REQUEST['action']) and $_REQUEST['action']=="addDataRow"){
 
    ?>
   <!-- <tr>
        <td align="center" class="text-danger"><button type="button" data-toggle="tooltip" data-placement="right" title="Click To Remove" onclick="if(confirm('Are you sure to remove?')){$(this).closest('tr').remove();}" class="btn btn-outline-danger"><i class="fa fa-fw fa-trash-alt"></i></button></td>
        <td align="center"><input type="text" id="problem" name="problem" value=""></td> <td align="center"></td> 
        <td align="center"><input type="text" id="improvement" name="improvement" value=""></td> 
        <td align="center"><input type="date" id="when" name="when" value=""></td> 
    </tr>-->
   <!--  <div class="row">                                       
        <div id="div_4" class="col-md-1 foo">
            <div><input type="text"  class="form-control  w3-select form-control-sm"  style="text-align:center;font-weight: bold;background-color:#D1EAFC;" value="X5" disabled></input></div>
        </div>                                        
        <div id="div_4" class="col-md-4 foo">
            <div><input type="text"  class="form-control  w3-select form-control-sm" name="x5_problem" id="x5_problem" value=""></input></div>
        </div>                                        
        <div id="div_4" class="col-md-5 foo">
            <div><input type="text"  class="form-control  w3-select form-control-sm" name="x5_improvement" id="x5_improvement" value=""></input></div>
        </div>                                        
        <div id="div_4" class="col-md-2 foo">
            <div><input type="date"  class="form-control  w3-select form-control-sm inDate" name="x5_when" id="x5_when" value=""></input></div>
        </div>  
    </div>    -->  
        <td align="center" class="text-danger"  style="text-align:center;width:5em;">  
           <input type="text"  class="w3-select" name="x-no-data[]"  id="x_no" style="text-align:center;width:5em;background-color:#D1EAFC;" value=""></input>
        </td> 
         <td >  
           <input type="text"  class="w3-select" name="x-problem-data[]" id="x_problem" value=""></input>
        </td> 
         <td> 
            <input type="text"  class="w3-select" name="x-improvement-data[]" id="x_improvement" value=""></input>
         </td> 
         <td> 
            <input type="date"  class="w3-select inDate"  name="x-when-data[]"  style="text-align:center;" id="x_when" value=""></input>
         </td> 
         <td> 
            <input type="date"  class="w3-select inDate"  name="x-action-data[]"  style="text-align:center;" id="x_action" value=""></input>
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
  / *  echo '<div class="alert alert-success"><i class="fa fa-fw fa-thumbs-up"></i> User added successfully!</div>|***|add';* /
}*/

?>