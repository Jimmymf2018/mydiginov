<!DOCTYPE html>
<html lang="en"> 
<?php
$twhere ="";
if($_SESSION['login_type'] == 2)
  $twhere = "  ";
?> 
  
  <div class="col-12">
      <div class="card"> 
        <div class="card-body">
        <button class="btn btn-info" id="submit4" onClick="myFunction()"><i class="fa fa-fw fa-d-card-o"></i>Team Register</button> 
      </div>
      </div>
  </div>
  <hr>
  <?php  
    $where = ""; 
    if($_SESSION['login_type'] == 1 && $_SESSION['login_type'] == 2){
      $where = " where company_id = '{$_SESSION['login_company_id']}' GROUP BY project_id ";
    }elseif($_SESSION['login_type'] == 3){
      $where = " where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' GROUP BY project_id";
    }
     $where2 = "";
    if($_SESSION['login_type'] == 1 && $_SESSION['login_type'] == 2){
      $where2 = " where p.company_id = '{$_SESSION['login_company_id']}'  GROUP BY t.project_id";
    }elseif($_SESSION['login_type'] == 3){
      $where2 = " where concat('[',REPLACE(p.user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' GROUP BY project_id ";
    } 
    ?>
          
          <style>
	label span { color: red; }
	</style>
<script>
		$(document).ready(function(e) {
			$('.selectpicker').selectpicker();
			
			$('body').on('mousemove',function(){
				$('[data-toggle="tooltip"]').tooltip();
			});
			
			$("#addmore").on("click",function(){
				$.ajax({
					type:'POST',
					url:'action-form.ajax.php',
					data:{'action':'addDataRow'},
					success: function(data){
						$('#tb').append(data);
						$('.selectpicker').selectpicker('refresh');
						$('#save').removeAttr('hidden',true);
					}
				});
			});
			
			$("#form").on("submit",function(){
				$.ajax({
					type:'POST',
					url:'action-form.ajax.php',
					data:$(this).serialize(),
					success: function(data){
						var a	=	data.split('|***|');
						if(a[1]=="add"){
							$('#msg').html(a[0]);
							setTimeout(function(){location.reload();},1500);
						}
					}
				});
			});
			
		});
		</script>
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
    <?php 
			$teams = $conn->query("SELECT * FROM company WHERE company_id='".$_SESSION['login_company_id']."'");
			while($rbw= $teams->fetch_assoc()):  ?>
			<h5><label type="text" name="company_id"><span><?php echo $rbw['company_sub_name'] ?></span></label></h5>
			<?php endwhile; ?>	
    <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>"> 
         
		<div id="msg"></div>
       <form id="form" method="post" onSubmit="return false;">
          <div class="col-md-6">
            <div class="form-group">
              <label for="" class="control-label">Team Name</label>
              <input type="text" class="form-control form-control-sm" name="user_teams" name="user_teams" value="<?php echo isset($user_teams) ? $user_teams : '' ?>" required="required">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label for="" class="control-label">Manager</label>
              <select class="form-control form-control-sm select2" name="management_id" id="management_id" >
              	<option></option>
              	<?php 
              	$teams = $conn->query("SELECT * FROM management");
              	while($row= $teams->fetch_assoc()):
              	?>
              	<option   class="teams<?php echo $row['management_id'] ?>"  role="<?php echo $row['management_id']; ?>" value="<?php echo $row['management_id'] ?>" <?php echo isset($management_id) && in_array($row['management_id'],explode(',',$management_id)) ? "selected" : '' ?>><?php echo ucwords($row['management_name']) ?></option>
              	<?php endwhile; ?>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label for="" class="control-label">Slogan Team</label>
              <input type="text" class="form-control form-control-sm" name="slogan_teams" name="slogan_teams" value="<?php echo isset($slogan_teams) ? $slogan_teams : '' ?>" required="required">
            </div>
          </div>
 
          <input type="hidden" name="action" value="saveAddMore">
          <table class="table table-striped" id="sortable" style="width:100%" >
              <thead>
                  <tr>
                      <th>#</th> 
                      <th>Name</th>
                      <th>Level</th> 
                      <th>Company</th>
                      <th>Date</th> 
                  </tr>
              </thead>
            <tbody id="tb">
                      <?php 
                          $s  =   ''; 
                          $s++;  ?>
                      <tr><td></td>
                          <td align="center"> </td> 
                          <td> </td> 
                          <td> </td>
                          <td> </td> 
                          <td> </td> 
                      </tr> 
              </tbody> <!-- -->
              <tfoot>
                  <tr>
                      <td colspan="6">
                          <a href="javascript:;" class="btn btn-outline-danger" id="addmore"><i class="fa fa-fw fa-plus-circle"></i> Add Teams</a>
                          <button type="submit" name="save" id="save" value="save" class="btn btn-outline-primary" hidden><i class="fa fa-fw fa-save"></i> Save</button>
                      </td>
                  </tr>
              </tfoot>
          </table> 
          </form>
          </div>
        </div>
      </div>
    
	</div>
</div>
<script> 
</script>
<script type="text/javascript"> 
$(document).ready(function() {
    var table = $('#sortable').DataTable( {
        responsive: true
    } );
 
    new $.fn.dataTable.FixedHeader( table );
} ); 
</script>
<script type="text/javascript"> 
</script>
