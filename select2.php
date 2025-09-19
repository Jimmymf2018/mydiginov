<?php $hasil = str_replace(","," ",$teams_member); ?>
<select type="select" name="teams_member[]" class="form-control form-control-sm select2 select2-offscreen" data-live-search="true" multiple required>

<option value="">-Pilih-</option>  <?php
$teams = $conn->query("SELECT DISTINCT * FROM  employee  GROUP BY employee_id");
while($row= $teams->fetch_assoc()):   
?> 
<option value="<?php echo $row['employee_name']; ?>"
<?php if(preg_match("/".$row['employee_name']."/i",$hasil)) { echo "selected";} ?>>
<?php echo $row['employee_name']; ?></option>  
<?php  endwhile; ?>
</select> 
</div>  