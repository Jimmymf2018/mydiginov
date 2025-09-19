
<?php include 'db_connect.php' ?>
 <?php  
if(isset($_REQUEST['action']) and $_REQUEST['action']=="addDataRow"){
    ?>
    <tr>
        <td align="center" class="text-danger"><button type="button" data-toggle="tooltip" data-placement="right" title="Click To Remove" onclick="if(confirm('Are you sure to remove?')){$(this).closest('tr').remove();}" class="btn btn-outline-danger"><i class="fa fa-fw fa-trash-alt"></i></button></td>
        <td align="center"><!--<?php echo date('Y-m-d H:i:s');?>-->
        <select name="users[]" id="users" class="form-control selectpicker" data-live-search="true" data-size="30" required="required">
            <option value="">Select</option>
            <?php
                $result =   $conn->query("SELECT *,concat(firstname,' ',lastname) as name FROM users WHERE 1 ORDER BY type ASC ");
                while($val  =   $result->fetch_assoc()){ 
                ?>
                <option value="<?php echo $val['id']?>" data-subtext="(<?php echo $val['name']?>)"><?php echo mb_strtoupper($val['name'],'UTF-8')?></option>
            <?php } ?>
        </select>
         </td>
        <td><!--<input type="text" name="username[]" class="form-control" required="required">-->
        <select name="userjabat[]" id="userjabat" class="form-control selectpicker" data-live-search="true" data-size="30" required="required">
            <option value="">Select</option>
            <?php
                $result =   $conn->query("SELECT * FROM m_jabat WHERE 1 ORDER BY jabat_id ASC ");
                while($val  =   $result->fetch_assoc()){
                ?>
                <option value="<?php echo $val['jabat_id']?>" data-subtext="(<?php echo $val['jabat_name']?>)"><?php echo mb_strtoupper($val['jabat_name'],'UTF-8')?></option>
            <?php }?>
        </select>
        </td>
       <!-- <td>
        <select name="userdept[]" id="userdept" class="form-control selectpicker" data-live-search="true" data-size="30" required="required">
            <option value="">Select</option>
            <?php
                $result =   $conn->query("SELECT * FROM m_dept WHERE 1 ORDER BY dept_id ASC ");
                while($val  =   $result->fetch_assoc()){
                ?>
                <option value="<?php echo $val['dept_id']?>" data-subtext="(<?php echo $val['dept_name']?>)"><?php echo mb_strtoupper($val['dept_name'],'UTF-8')?></option>
            <?php }?>
        </select>
        </td>-->
        <td>
        <select name="usercompany[]" id="usercompany" class="form-control selectpicker" data-live-search="true" data-size="30" required="required">
            <option value="">Select</option>
            <?php
                $result =   $conn->query("SELECT * FROM company WHERE 1 ORDER BY company_id ASC ");
                while($val  =   $result->fetch_assoc()){
                ?>
                <option value="<?php echo $val['company_id']?>" data-subtext="(<?php echo $val['company_name']?>)"><?php echo mb_strtoupper($val['company_sub_name'],'UTF-8')?></option>
            <?php }?>
        </select>
        </td>
        <td><?php echo date('Y-m-d H:i:s');?></td> 
    </tr>
    <?php
    echo '|***|addmore';
}
 
//Submit data or extra rows
if(isset($_REQUEST['action']) and $_REQUEST['action']=="saveAddMore"){
    extract($_REQUEST);
     
    foreach($users as $key=>$un){
                $result =   $conn->query("SELECT * FROM users WHERE id ='$un'");
                while($vol  =   $result->fetch_assoc()){
                    $dept_id=$vol['dept'];
        $conn->query('INSERT INTO team_list (name, dept_id, jabat_id, company_id,management_id, user_teams,date_created) VALUES ("'.$un.'", "'.$dept_id.'","'.$userjabat[$key].'",  "'.$usercompany[$key].'","'.$management_id.'", "'.$user_teams.'","'.date('Y-m-d H:i:s').'") ');
                }
    }
    echo '<div class="alert alert-success"><i class="fa fa-fw fa-thumbs-up"></i> User added successfully!</div>|***|add';
}?>