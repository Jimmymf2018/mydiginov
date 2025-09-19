<?php 
if(!isset($conn)){ include 'db_connect.php'; } ?>
<style>  
	label span { color: grey; }
  .card  {
    border: 2px solid #3E7DC0; font-size: 0.9em; 
	}
/*.card-body {
  border: 3px solid #051466;
  background-color: #faf7f7;
  border-radius: 0.25rem;
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}*/

.select2 {
width:50%!important;
}
.danger {
  color: #1738cf;
  padding: 8px; font-size: 0.9em;
}

.danger-butt {background-color: #fab948;  font-size: 0.9em;}
.danger {background-color: #6fa1e3; font-size: 0.9em;} /* Red */ 
</style>
<style>
/*#targetable > thead > tr > th {
    background-color: blue !important;
    color: white !important;
}*/
input { 
  border-left: none;
  border-right: none;
  border-top: none;
  border-bottom:0.5px solid black;

} 
</style>
<style>  
  input {border:0;outline:0;color:blue; font-size: 0.9em;}
  input:focus {outline:none!important; font-size: 0.9em;}
</style>
	<?php 
	$teams = $conn->query("SELECT * FROM company WHERE company_id='".$_SESSION['login_company_id']."'");
	while($rbw= $teams->fetch_assoc()): 
		$company_id=$rbw['company_id']; ?>
	<h5><label type="text" id="company_id"  name="company_id"><span><?php echo $rbw['company_sub_name'] ?></span></label></h5>
	<?php endwhile; ?>	

	<div class="col-lg-12">
		<div class="row">
			<div class="col-md-12">
					<div class="card  card-grey">
					<div class="card-header">
                    <div class="input-group mb-3 row"> 
						<span class="form-control col-5 danger-butt"><i class="fas fa-cubes"></i>&nbsp;&nbsp;&nbsp;&nbsp;<b>Project Register</b></span>
             	</div>
					</div>
				<div class="card-body">   
						<input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>"> 
						<input type="hidden" name="user_ids" value="<?php echo $_SESSION['login_id']  ?>"> 
				<div id="msg"></div>
				<form  action="save_project.php" method="POST"  id="manage-project"  enctype="multipart/form-data"> 
				<input type="hidden" id="user_id"  name="user_id" value="<?php echo isset($_SESSION['login_id']) ? $_SESSION['login_id'] : '' ?>"> 
         		<input type="hidden" id="company_id" name="company_id" value="<?php echo  isset($company_id) ? $company_id : ''  ?>"> 
					<div class="container">
						<div class="row">
							<div class="col-sm-6"> 
								<div class="form-group" >
									<div class="input-group mb-3 row"> 
											<label for="" class="form-control col-4 danger">Team</label>
											<select class="form-control select2  col-6" name="teams_id" id="teams_id" >
												<option></option>
												<?php 
												$teams = $conn->query("SELECT * FROM team_list GROUP BY teams_name");
												while($rvw= $teams->fetch_assoc()):
												?>
												<option   class="teams<?php echo $rvw['teams_id'] ?>"  role="<?php echo $rvw['teams_id']; ?>" value="<?php echo $rvw['teams_id'] ?>" <?php echo isset($teams_id) && in_array($rvw['teams_id'],explode(',',$teams_id)) ? "selected" : '' ?>><?php echo ucwords($rvw['teams_name']) ?></option>
                     							<?php endwhile; ?>
											</select> 
									</div>  
								</div>  
								<div class="form-group">
									<div class="input-group mb-3 row"> 
											<label for="" class="form-control col-4 danger">Manager Name</label>
											<select class="form-control select2 col-6" name="mgr_id" id="mgr_id">
												<option></option>
												<?php 
												$mgr = $conn->query("SELECT *  FROM management");
												while($row= $mgr->fetch_assoc()): 
												?>
												<option     value="<?php echo $row['management_id'] ?>" <?php echo isset($management_id) && in_array($row['management_id'],explode(',',$management_id)) ? "selected" : '' ?>><?php echo ucwords($row['management_name']) ?></option>
												<?php endwhile; ?>
										</select>
									</div>  
								</div>  
							<div class="form-group">
								<div class="input-group mb-3 row"> 
										<label for="" class="form-control col-4 danger">Project Title</label>
										<input type="text" class="form-control col-6" name="project_name" id="project_name"  value="<?php echo isset($name) ? $name : '' ?>">
									</div>
								</div> 
							</div> 
							<div class="col-md-8">
								<div class="form-group">
									<div class="input-group mb-3 row"> 
											<label for="" class="form-control col-3 danger">Project Backgroud</label>
											<textarea name="description" id="" cols="10" rows="5" class="form-control col-12">
												<?php echo isset($description) ? $description : '' ?>
											</textarea>
										</div>
								</div> 
							</div> 
						</div>
						<div class="row">
							<div class="col-md-10">  
								<div class="form-group">
										<div class="input-group mb-3 row"> 
											<label for="" class="form-control col-4 danger">Project Target</label>
											<table class="table table-bordered table-hover table-striped" cellspacing="0" style="width: 100%" id="targetable">
											<thead>
												<tr>
													<th bgcolor="#000080"><font color="ffffff">Indicator</th>
													<th bgcolor="#000080"><font color="ffffff">Unit</th>
													<th bgcolor="#000080"><font color="ffffff">Baseline</th>
													<th bgcolor="#000080"><font color="ffffff">Target</th>
													<th bgcolor="#000080"><font color="ffffff">Ratio</th>
												</tr> 
											</thead> 
											<tbody>
												<tr>
													<td bgcolor="#9FC5E8"><input  type="text" id="indicator" class="form-control" name="indicator"></td>
													<td bgcolor="#9FC5E8"><input id="unit" class="form-control" name="unit"></td>
													<td bgcolor="#9FC5E8"><input id="baseline" class="form-control" name="baseline"></td>
													<td bgcolor="#9FC5E8"><input id="target" class="form-control" name="target"></td>
													<td bgcolor="#9FC5E8"><input id="ratio" class="form-control" name="ratio"></td>
												</tr>
											</tbody>
											</table>
										</div>
								</div> 
							</div> 
						</div>
						<div class="row">
							<div class="col-md-8">  
								<div class="form-group">
									<div class="input-group mb-3 row"> 
										<label for="" class="form-control col-3 danger">Time Schedule</label>
										<table class="table table-bordered table-hover table-striped" cellspacing="0" style="width: 100%" id="timetable"  >
										<thead>	<tr>
												<th bgcolor="#000080"><font color="ffffff">Register</th>
												<th bgcolor="#000080"><font color="ffffff">Plan</th>
												<th bgcolor="#000080"><font color="ffffff">Do</th>
												<th bgcolor="#000080"><font color="ffffff">Check & Action</th> 
											</tr>
											</thead> 
											<tbody>
											<tr>
												<td bgcolor="#9FC5E8"><input id="register" class="form-control" name="register"></td>
												<td bgcolor="#9FC5E8"><input id="plan" class="form-control" name="plan"></td>
												<td bgcolor="#9FC5E8"><input id="do" class="form-control" name="do"></td>
												<td bgcolor="#9FC5E8"><input id="check" class="form-control" name="check"></td> 
											</tr>
											</tbody>
										</table>
									</div> 
								</div> 
							</div> 
							<div class="col-md-4">  
								<div class="form-group"> 
									<div class="input-group mb-4 row">
										<label for="" class="form-control col-6 danger">Estimasi Saving Cost</label>
										<input type="text" class="form-control col-7" id="saving_cost" name="saving_cost" value="<?php echo isset($slogan_teams) ? $slogan_teams : '' ?>" required="required">
									</div>  
									<div class="input-group mb-4 row">
										<label for="" class="form-control col-6 danger">Other Impact</label>
										<input type="text" class="form-control col-7" id="impact" name="impact" value="<?php echo isset($slogan_teams) ? $slogan_teams : '' ?>" required="required">
									</div>  
									<div class="input-group mb-4 row">
										<label for="" class="form-control col-6 danger">Select Mentor</label>
										 <select class="form-control col-7 select2"  type="select"  id="mentor" name="mentor[]" multiple="multiple">
											<option></option>
											<?php 
											$mentor = $conn->query("SELECT * FROM employee");
											while($rbw=$mentor->fetch_assoc()):
											?>
											<option   value="<?php echo $rbw['employee_name'] ?>"   <?php echo isset($employee_name) && in_array($rbw['employee_name'],explode(',',$employee_name)) ? "selected" : '' ?>><?php echo ucwords($rbw['employee_name']) ?></option>
											<?php endwhile; ?>
										</select> 
									</div>  
								</div> 

						</div>
				 </div> 
				 </div> 
				<div>
				<div class="d-flex w-100 justify-content-center align-items-center">
				<!--	<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-project">Register</button>-->
				<input type="submit" name="submit" class="btn btn-info  bg-gradient-primary mx-2"  value="Register">
				</div>
			</div>
		</form> 
    		</div>
    	</div>
	</div>
</div>
<script>
$(document).ready(function(){
	$("#team_id").select2();
});  
$(document).ready(function(){
	$("#mgr_id").select2();
}); 
$(document).ready(function(){
	$("#mentor").select2();
});
</script>
<script>
	/*$('#manage-project').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_project',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast('Data successfully saved',"success");
					setTimeout(function(){
						location.href = 'index.php?page=project_list'
					},2000)
				}
			}
		})
	})*/
</script>
<script>/*
$(function(){
    // turn the element to select2 select style
    $('.select2').select2({
      placeholder: "Select a state"
    });

    $('.select2').on('change', function() {
     // var data =$(".select2 option:selected").text();
	  var data =$(".select2").val();
      $("#managemet_id").val(data);
    })
  });*/
</script> 

<script>
	$('#user_teams').on('change',function(){
		var m =this.value;
		var n =$('.teams'+m).attr('role');
		$('#manager_teams').val(n);
		return false;
	})
	</script>

<script>
function displayImg(input,_this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cimg').attr('src', e.target.result);
	        }

	        reader.readAsDataURL(input.files[0]);
	    }
	}
</script> 


<script>
function displayDoc(input,_this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cdoc').attr('src', e.target.result);
	        }

	        reader.readAsDataURL(input.files[0]);
	    }
	}
</script> 
 