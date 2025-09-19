    <?php
    
include 'db_connect.php';  
   ?> 
<?php
$sql =$conn->query("SELECT *  FROM team_list  
WHERE  teams_id='ZOW5MQBETP' ");
$teams_member=array();
    while($row= $sql->fetch_assoc()):
      $teams_member=$row['teams_member'];
    $vehicles[] =  implode(",",  (array)$teams_member);   
            //  echo  $vehicles;
 ?>
<div class="form-group"> 
   <label >Procurement Mode</label>
<select class="form-control" type="select" id="teams_member" name="teams_member[]" multiple="multiple">
     <option value="">Select Procurement Mode</option>
     
     <?php foreach ($vehicles as $item) { ?>
         <option value="<?php echo $item; ?>"><?php echo $item; ?></option>
     <?php } ?>
   </select>
</div>
      <?php endwhile; ?>  

      <script>
$(document).ready(function(){

// Initialize Select2
$('#teams_member').select2();

// Set option selected onchange
$('#user_selected').change(function(){
  var value = $(this).val();

  // Set selected 
  $('#teams_member').val(value);
  $('#teams_member').select2().trigger('change');

});
});
        </script>