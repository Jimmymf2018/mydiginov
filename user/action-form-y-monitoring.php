
<?php include 'db_connect.php' ?>
 <?php    $i=2;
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
    </div>     
        <td align="center" class="text-danger"  style="text-align:center;width:5em;">  
           <input type="text"  class="form-control  w3-select" name="x_no[]" name="x_no"  style="text-align:center;width:5em;background-color:#D1EAFC;" value="<?php echo $i++;?>"></input>
        </td> -->  
         <td> 
         <!--   <input type="text"  class="form-control  w3-select" name="item" id="item" value=""></input>-->
            <select name="item" id="item" class="form-control selectpicker" data-live-search="true" data-size="30" required="required">
            <option value="">Select</option>
            <?php
                $result =   $conn->query("SELECT standard FROM project_final ");
                while($val  =   $result->fetch_assoc()){ 
                ?>
                <option value="<?php echo $val['standard']?>" data-subtext="(<?php echo $val['standard']?>)"><?php echo $val['standard']?></option>
            <?php } ?>
           </select>
         </td> 
         <td> 
            <input type="text"  class="form-control  w3-select"  name="m1" id="m1" value=""></input>
         </td> 
         <td> 
            <input type="text"  class="form-control  w3-select" name="m2" id="m2" value=""></input>
         </td>          
         <td> 
            <input type="text"  class="form-control  w3-select"  name="m3" id="m3"  value=""></input>
         </td> 
         <td> 
            <input type="text"  class="form-control  w3-select" name="m4" id="m4" value=""></input>
         </td> 
         <td> 
            <input type="text"  class="form-control  w3-select"  name="m5" id="m5" value=""></input>
         </td> 
         <td> 
            <input type="text"  class="form-control  w3-select" name="m6" id="m6" value=""></input>
         </td> 
         <td> 
            <input type="text"  class="form-control  w3-select"  name="m7" id="m7"  value=""></input>
         </td> 
         <td> 
            <input type="text"  class="form-control  w3-select"  name="m8" id="m8"  value=""></input>
         </td> 
         <td> 
            <input type="text"  class="form-control  w3-select" name="m9" id="m9"  value=""></input>
         </td> 
         <td> 
            <input type="text"  class="form-control  w3-select" name="m10" id="m10"  value=""></input>
         </td> 
         <td> 
            <input type="text"  class="form-control  w3-select" name="m11" id="m11" value=""></input>
         </td> 
         <td> 
            <input type="text"  class="form-control  w3-select" name="m12" id="m12" value=""></input>
         </td> 
    </tr> 
    <?php
    echo '|***|addmore';
}
 
//Submit data or extra rows
if(isset($_REQUEST['action']) and $_REQUEST['action']=="saveAddMore"){
    extract($_REQUEST);
    $project_id=  $_POST['project_id'];
    $item=  $_POST['item'];
    $m1=  $_POST['m1'];
    $m2=  $_POST['m2'];
    $m3=  $_POST['m3'];
    $m4=  $_POST['m4'];
    $m5=  $_POST['m5'];
    $m6=  $_POST['m6'];
    $m7=  $_POST['m7'];
    $m8=  $_POST['m8'];
    $m9=  $_POST['m9'];
    $m10=  $_POST['m10'];
    $m11=  $_POST['m11'];
    $m12=  $_POST['m12'];
  //  foreach($users as $key=>$un){
        // $result =   $conn->query("SELECT * FROM y_monitoring WHERE id ='$un'");
        // while($vol  =   $result->fetch_assoc()){ 
               $conn->query('INSERT INTO y_monitoring (project_id, item, date_input,m1, m2,m3,m4,m5,m6,m7,m8,m9,m10,m11,m12) VALUES ("'.$project_id.'","'.$item.'","'.date('Y-m-d H:i:s').'","'.$m1.'","'.$m2.'","'.$m3.'","'.$m4.'","'.$m5.'","'.$m6.'","'.$m7.'","'.$m8.'","'.$m9.'","'.$m10.'","'.$m11.'","'.$m12.'") ');
       //  }
  //  }
    echo '<div class="alert alert-success"><i class="fa fa-fw fa-thumbs-up"></i> User added successfully!</div>|***|add';
}/**/
 
?>