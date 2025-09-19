<?php
include 'db_connect.php'; 
$id=$_GET['id'];
//$stat = array("Pending","Started","On-Progress","On-Hold","Over Due","Done");
$qry = $conn->query("SELECT *,concat(d.firstname,' ',d.lastname) as sname,a.name AS usid, f.name AS projectname,d.id AS id_leader  FROM team_list a 
				left join m_dept b on a.dept_id=b.dept_id 
				LEFT JOIN m_jabat c ON a.jabat_id=c.jabat_id
				LEFT JOIN users d ON a.name=d.id
				LEFT JOIN company e ON e.company_id=a.company_id 
				LEFT JOIN project_list f ON f.user_teams=a.user_teams
				WHERE  f.id =  '$id' 
				GROUP BY a.user_teams
				ORDER BY a.id ASC");  
                while($row= $qry->fetch_assoc()):    
$userteams=$row['user_teams'];
$usid=$row['usid'];
$mgt_id=$row['management_id'];
$projectname=$row['projectname'];
$id_leader=$row['id_leader'];
$description=$row['description'];
$description1=$row['description1'];
$description2=$row['description2'];
$date_approve1=$row['date_approve1'];
$date_approve2=$row['date_approve2'];
$approve1=$row['approve1'];
$approve2=$row['approve2'];

$manager = $conn->query("SELECT *,concat(firstname,' ',lastname) as name FROM users where id = $id_leader");
$manager = $manager->num_rows > 0 ? $manager->fetch_array() : array();
?>
<style>
	.modal-header-success {
    color:#fff;
    padding:9px 15px;
    border-bottom:1px solid #eee;
    background-color: #5cb85c;
    -webkit-border-top-left-radius: 5px;
    -webkit-border-top-right-radius: 5px;
    -moz-border-radius-topleft: 5px;
    -moz-border-radius-topright: 5px;
     border-top-left-radius: 5px;
     border-top-right-radius: 5px;
}
.modal-header-warning {
	color:#fff;
    padding:9px 15px;
    border-bottom:1px solid #eee;
    background-color: #f0ad4e;
    -webkit-border-top-left-radius: 5px;
    -webkit-border-top-right-radius: 5px;
    -moz-border-radius-topleft: 5px;
    -moz-border-radius-topright: 5px;
     border-top-left-radius: 5px;
     border-top-right-radius: 5px;
}
.modal-header-danger {
	color:#fff;
    padding:9px 15px;
    border-bottom:1px solid #eee;
    background-color: #d9534f;
    -webkit-border-top-left-radius: 5px;
    -webkit-border-top-right-radius: 5px;
    -moz-border-radius-topleft: 5px;
    -moz-border-radius-topright: 5px;
     border-top-left-radius: 5px;
     border-top-right-radius: 5px;
}
.modal-header-info {
    color:#fff;
    padding:9px 15px;
    border-bottom:1px solid #eee;
    background-color: #5bc0de;
    -webkit-border-top-left-radius: 5px;
    -webkit-border-top-right-radius: 5px;
    -moz-border-radius-topleft: 5px;
    -moz-border-radius-topright: 5px;
     border-top-left-radius: 5px;
     border-top-right-radius: 5px;
}
.modal-header-primary {
	color:#fff;
    padding:9px 15px;
    border-bottom:1px solid #eee;
    background-color: #428bca;
    -webkit-border-top-left-radius: 5px;
    -webkit-border-top-right-radius: 5px;
    -moz-border-radius-topleft: 5px;
    -moz-border-radius-topright: 5px;
     border-top-left-radius: 5px;
     border-top-right-radius: 5px;
}

 
</style> 
<script> 
	$(document).on('submit','#form1',function(e){
			e.preventDefault();
			// var user_teams= $("input[name='user_teams']").val();    
			var user_teams= $('#user_teams').find('dd').first().text();  
			$.ajax({
			method:"POST",
			url: "action-approved.ajax.php",
			data:{
				userTeams:user_teams 
			},
			success: function(data){ 
			$('#msg').html(data); 
			setTimeout(function(){location.reload();},1500);
	
		}}); 
	}); 
</script> 

<script> 
	$(document).on('submit','#form3',function(e){
			e.preventDefault();
			// var user_teams= $("input[name='user_teams']").val();    
			var user_teams= $('#user_teams').find('dd').first().text();  
			$.ajax({
			method:"POST",
			url: "action-approved2.ajax.php",
			data:{
				userTeams:user_teams 
			},
			success: function(data){ 
			$('#msg').html(data); 
			setTimeout(function(){location.reload();},1500);
	
		}}); 
	}); 
</script> 
<script> 
	$(document).on('submit','#form2',function(e){
			e.preventDefault();
			// var user_teams= $("input[name='user_teams']").val();    
			var user_teams= $('#user_teams').find('dd').first().text();  
			$.ajax({
			method:"POST",
			url: "action-reject.ajax.php",
			data:{
				userTeams:user_teams 
			},
			success: function(data){ 
			$('#msg').html(data); 
			setTimeout(function(){location.reload();},1500);
	
		}}); 
	}); 
</script> 

<script> 
	$(document).on('submit','#form4',function(e){
			e.preventDefault();
			// var user_teams= $("input[name='user_teams']").val();    
			var user_teams= $('#user_teams').find('dd').first().text();  
			$.ajax({
			method:"POST",
			url: "action-reject2.ajax.php",
			data:{
				userTeams:user_teams 
			},
			success: function(data){ 
			$('#msg').html(data); 
			setTimeout(function(){location.reload();},1500);
	
		}}); 
	}); 
</script> 

<script>
/*$(document).ready(function(){	
	$("#manage_approve").submit(function(event){
		submitForm();
		return false;
	});
});
	 
function submitForm(){
	 $.ajax({
		type: "POST",
		url: "update_approve.php",
		cache:false,
		data: $('form#manage_approve').serialize(),
		success: function(response){
			$("#approve").html(response)
			$("#approve-modal").modal('hide');
		},
		error: function(){
			alert("Error");
		}
	});
}*/
</script>
<div class="col-lg-12">
	<div class="row">  
   			<input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">  
       	    <input type="hidden" name="action" value="updateDataRow">
    <div id="msg"></div>
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<span><b>Team Name :</b></span>
					<div class="card-tools">&nbsp;&nbsp;<span aria-hidden="true"><i class="fas fa-user-friends"></i></span>
						<!-- <button class="btn btn-primary bg-gradient-primary btn-sm" type="button" id="manage_team">Manage</button> -->
					</div>
				</div>
				<div class="card-body">
					<div class="row"> 
						<div class="col-sm-6" id="user_teams"> 
							<dl>
								<dt><b class="border-bottom border-primary">Project Name</b></dt>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                
								<dd><?php echo ucwords($projectname) ?></dd>
								<dt><b class="border-bottom border-primary">Company</b></dt>
								<dd><?php echo html_entity_decode($row['company_sub_name']) ?></dd>
							</dl>
						</div>
						<div class="col-md-6"> 
								<dl>
									<dt><b class="border-bottom border-primary">Start Date</b></dt>
									<dd><?php echo date("d F Y",strtotime($row['start_date'])) ?></dd>
								</dl>
								<dl>
									<dt><b class="border-bottom border-primary">End Date</b></dt>
									<dd><?php echo date("d F Y",strtotime($row['end_date'])) ?></dd>
								</dl>
								<dl>
								<dt><b class="border-bottom border-primary">Team Leader</b></dt>
								<dd>
									<?php if(isset($manager['id'])) : ?>
									<div class="d-flex align-items-center mt-1">
										<img class="img-circle img-thumbnail p-0 shadow-sm border-info img-sm mr-3" src="assets/uploads/<?php echo $manager['avatar'] ?>" alt="Avatar">
										<b><?php echo ucwords($manager['name']) ?></b>
									</div>
									<?php else: ?>
										<small><i>Team Leader Deleted from Database</i></small>
									<?php endif; ?>
								</dd>
								</dl>
						</div>
				</div>
			</div>   
		</div>   
	</div> 
	<?php endwhile; ?>
	<div class="row">  
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<span><b>Team Member/s:</b></span>
					<div class="card-tools">&nbsp;&nbsp;<span aria-hidden="true"><i class="fas fa-users"></i></span>
						<!-- <button class="btn btn-primary bg-gradient-primary btn-sm" type="button" id="manage_team">Manage</button> -->
					</div>
				</div>
				<div class="card-body">
             	  <ul class="users-list"><!----> 
				<div class="container">
					<div class="row">
						<?php 
						if(!empty($userteams)):
							$members = $conn->query("SELECT *,concat(d.firstname,' ',d.lastname) as sname FROM team_list a 
                            left join m_dept b on a.dept_id=b.dept_id 
                            LEFT JOIN m_jabat c ON a.jabat_id=c.jabat_id
                            LEFT JOIN users d ON a.name=d.id 
                            WHERE a.user_teams ='".$userteams."'
                            ORDER BY d.id ASC");
							while($rmw=$members->fetch_assoc()):
						?>  
						<div class="col-md-4">
							<div class="thumbnail">
							<a href="assets/uploads/<?php echo $rmw['avatar'] ?>" target="_blank">
							<img src="assets/uploads/<?php echo $rmw['avatar'] ?>" alt="User Image" style="width:30%">
								<div class="caption">
									<a class="users-list-name" href="javascript:void(0)"><b><?php echo ucwords($rmw['sname']) ?></b></a>
									<a class="users-list-name" href="javascript:void(0)"><?php echo ucwords($rmw['jabat_name']) ?></a> 
								</div>
							</a>
							</div>
						</div> 
						<?php 
							endwhile;
						endif;
						?>	
						</div>
						</div>
					</ul><!---->
				</div>  
			</div>
		</div>  
			<div class="col-md-12">
				<div class="card">
					<div class="card-header">
						<dl>
							<dt><b class="border-bottom border-primary">Description Project</b></dt> &nbsp;&nbsp;<span aria-hidden="true"><i class="fas fa-users"></i></span>   
						</dl>
					</div>      
					<div class="card-body">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        
							<dd><?php echo htmlspecialchars($description) ?></dd> 
					</div>
				</div>
			</div>  
			<div class="col-md-6">
				<div class="card"> 
					<div class="card-header"> 
					<span> Approved:  </span>  
					<?php if(!empty($userteams)):
						$members = $conn->query("SELECT *,concat(d.firstname,' ',d.lastname) as sname,d.id as usid FROM project_list a  
						LEFT JOIN management c ON a.manager_id=c.management_id
						LEFT JOIN users d ON a.name=d.id
						LEFT JOIN company e ON e.company_id=a.company_id 
						WHERE  a.user_teams =  '$userteams'    AND a.id='$id'
						ORDER BY a.id ASC");
						while($rbw=$members->fetch_assoc()):
							$management_name=$rbw['management_name']; 
							$management_id=$rbw['management_id']; 
					?> 
							<span><b> <?php echo ucwords($rbw['management_name']) ?></b></span>   
					<?php 
						endwhile;
					endif;
					?> 
					</div>
					<?php if($approve1==1 || $approve1==2): ?>    
						<div class="container">
							<div class="row g-0">
								<div class="col-sm-4">
									<?php if($approve1==1): ?>
										<img src="assets/img/approved.png" class="h-80 card-img" alt="..." >
									<?php else : ?>
										<img src="assets/img/rejected.png" class="h-80 card-img" alt="..." >
									<?php endif; ?>
								</div>
								<div class="col-sm-4">
									<div class="card-body">
										<h5 class="card-title">
											<small><b>Note : </b></small>
										</h5>
										<p class="card-text"><small><?php echo $description1; ?></small></p>
										<span class="badge rounded-pill bg-dark"><?php echo $date_approve1;?></span>
									</div> 
								</div>
							</div>
						</div>

			<?php else : ?>   
					<table>
						<th>             
						<div class="card-footer"> 
							<div class="col-md-6">                                          
								<div id="feedback"> 
									<button type="button" class="btn btn-info bg-gradient-info"
									data-toggle="modal" data-target="#feedback-modal"><i class="fa fa-fw fa-check"></i>&nbsp;&nbsp;Approved
									</button> 
								</div>
								<div id="feedback-modal" class="modal fade" role="dialog">
								<div class="modal-dialog">
									<div class="modal-content">				
											<div class="modal-header modal-header-success">
												<h5 class="modal-title">Approved Project</h5>&nbsp;&nbsp;<span aria-hidden="true"><i class="fas fa-file-signature"></i></span>
											</div> 
											<div class="modal-body">
												<form class="feedback" name="feedback">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
												<input type="hidden"  name="id" value="<?php echo isset($id) ? $id : '' ?>">
												<input type="hidden" name="management_id" class="form-control"  readonly value="<?php echo ucwords($management_id) ?>" >
													<strong>Project Name</strong>
													<br />
													<input type="text" name="projectname" class="form-control" readonly value="<?php echo isset($projectname) ? $projectname : '' ?>">
													<br /><br /><strong>Manager Name</strong><br />
													<input type="text" name="manager_id" class="form-control" readonly value="<?php echo isset($management_name) ? $management_name : '' ?>">
													<br /><br /><strong>Note</strong><br />					
													<textarea name="description" class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
												</form>
											</div>			
										<div class="modal-footer">
											<button class="btn btn-success" id="submit1" onClick="myFunction()">Approve</button>
											<a href="#" class="btn" data-dismiss="modal">Close</a>
									</div>
								</div> 
							</div> 
						</div>     
					</th><th>			        
						<div id="feedback2"> 
							<button type="button" class="btn btn-info bg-gradient-danger"
							data-toggle="modal" data-target="#feedback2-modal"><i class="fa fa-fw fa-times"></i>&nbsp;&nbsp;Reject</button>
						</div>
							 <div id="feedback2-modal" class="modal fade" role="dialog">
									<div class="modal-dialog">
										<div class="modal-content">				
												<div class="modal-header modal-header-danger">
												<!--  <button type="button" class="close" data-dismiss="modal">&times;</button> -->
													<h5 class="modal-title">Reject Project</h5>&nbsp;&nbsp;<span aria-hidden="true"><i class="fas fa-exclamation-triangle"></i></span>
												</div> 
											<div class="modal-body">
												<form class="feedback2" name="feedback2">      
													
												<input type="hidden"    name="id" value="<?php echo isset($id) ? $id : '' ?>">
												<input type="hidden" name="mgt_id" value="<?php echo isset($mgt_id) ? $mgt_id : '' ?>">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         
													<input   type="text" name="management_id" class="form-control"  readonly value="<?php echo ucwords($management_id) ?>" hidden>
													<strong>Project Name</strong>
													<br />
													<input type="text" name="projectname" class="form-control" readonly value="<?php echo isset($projectname) ? $projectname : '' ?>">
													<br /><br /><strong>Manager</strong><br />
													<input type="text" name="manager_id" class="form-control" readonly value="<?php echo isset($mm) ? $mm : '' ?>">
													<br /><br /><strong>Note </strong><br />					
													<textarea name="description" class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
												</form>
											</div>			
											<div class="modal-footer">
												<button class="btn btn-danger" id="submit2" onClick="myFunction()"><i class="fa fa-fw fa-window-close"></i>Reject</button>
												<a href="#" class="btn" data-dismiss="modal">Close</a>
											</div> 
										</div>
									</div>
								</div>   
							</th>
						</table>
					<?php endif; ?>
				</div> 
			</div>    
		<div class="col-md-6">
				<div class="card"> 
					<div class="card-header">
					<span> Approved: <?php 
					if(!empty($userteams)):
						$members = $conn->query("SELECT *,concat(d.firstname,' ',d.lastname) as sname,d.id as usid FROM team_list a 
								left join m_dept b on a.dept_id=b.dept_id 
								LEFT JOIN m_jabat c ON a.jabat_id=c.jabat_id
								LEFT JOIN users d ON a.name=d.id
								LEFT JOIN company e ON e.company_id=a.company_id 
								WHERE  a.user_teams =  '$userteams'   and c.jabat_id='203' 
								ORDER BY a.id ASC");
						while($rbw=$members->fetch_assoc()):
							$dd=$rbw['sname'];
							$usid=$rbw['usid'];
					?> 
							<span><b> <?php echo ucwords($rbw['sname']) ?></b></span>   
					<?php 
						endwhile;
					endif;
					?> 
				</div> 
					<?php if($approve2==1 || $approve2==2): ?>    
						<div class="container"> 
								<div class="row g-0">
								<div class="col-sm-4">
								<?php if($approve2==1): ?>
									<img src="assets/img/approved.png" class="h-80 card-img" alt="..." >
								<?php else : ?>
									<img src="assets/img/rejected.png" class="h-80 card-img" alt="..." >
								<?php endif; ?>
								</div>
								<div class="col-sm-4">
									<div class="card-body">
									<h5 class="card-title">
										<small><b>Note : </b></small>
									</h5>
									<p class="card-text"><small><?php echo $description2; ?></small></p>
									<span class="badge rounded-pill bg-warning"><?php echo $date_approve2;?></span>
									</div>
									
								</div>
								</div> 
						</div> 
						<?php else : ?>   
							<table>
								<th>                
					<div class="card-footer"> 
						<div class="col-md-6">                                  
							<div id="feedback3"> 
								<button type="button" class="btn btn-info bg-gradient-info"
								data-toggle="modal" data-target="#feedback3-modal"><i class="fa fa-fw fa-check"></i> Approved</button>
							</div>
									<div id="feedback3-modal" class="modal fade" role="dialog">
										<div class="modal-dialog">
											<div class="modal-content">				
													<div class="modal-header modal-header-success">
													<!--  <button type="button" class="close" data-dismiss="modal">&times;</button> -->
														<h5 class="modal-title">Approved Project</h5>&nbsp;&nbsp;<span aria-hidden="true"><i class="fas fa-file-signature"></i></span>
													</div> 
												<div class="modal-body"> 
												<input type="hidden" name="leader_id" value="<?php echo isset($usid) ? $usid : '' ?>">
												<input type="hidden"    name="id" value="<?php echo isset($id) ? $id : '' ?>">
													<form class="feedback3" name="feedback3">
													<input   type="text" name="leader_id" class="form-control"  readonly value="<?php echo ucwords($usid) ?>" hidden >
														<strong>Project Name</strong>
														<br />
														<input type="text" name="projectname" class="form-control" readonly value="<?php echo isset($projectname) ? $projectname : '' ?>">
														<br /><br /><strong>Team Leader</strong><br />
														<input type="text" name="leader_idx" class="form-control" readonly value="<?php echo isset($dd) ? $dd : '' ?>"> 
														<br /><br /><strong>Note</strong><br />					
														<textarea name="description" class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
													</form>
												</div>			
												<div class="modal-footer">
													<button class="btn btn-success" id="submit3" onClick="myFunction()">Approve</button>
													<a href="#" class="btn" data-dismiss="modal">Close</a>
												</div>
											</div>
										</div>
									</div> 
						</th><th>			
							<div id="feedback4">
							<button type="button" class="btn btn-info bg-gradient-danger"
							data-toggle="modal" data-target="#feedback4-modal"><i class="fa fa-fw fa-times"></i>&nbsp;&nbsp;Reject</button></div>
								<div id="feedback4-modal" class="modal fade" role="dialog">
									<div class="modal-dialog">
										<div class="modal-content">				
												<div class="modal-header modal-header-danger">
											 		<h5 class="modal-title">Reject Project</h5>&nbsp;&nbsp;<span aria-hidden="true"><i class="fas fa-exclamation-triangle"></i></span>
												</div> 
											<div class="modal-body">
												<form class="feedback4" name="feedback4">
												<input   type="text" name="leader_id" class="form-control"  readonly value="<?php echo ucwords($usid) ?>" hidden>
												<input type="hidden"    name="id" value="<?php echo isset($id) ? $id : '' ?>">
												<strong>Project Name</strong>
													<br />
													<input type="text" name="projectname" class="form-control" readonly value="<?php echo isset($projectname) ? $projectname : '' ?>">
													<br /><br /><strong>Team Fasilitator</strong><br />
													<input type="text" name="leader_id" class="form-control" readonly value="<?php echo isset($dd) ? $dd : '' ?>">
													<br /><br /><strong>Note</strong><br />					
													<textarea name="description" class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
												</form>
											</div>			
											<div class="modal-footer">
												<button class="btn btn-danger" id="submit4" onClick="myFunction()"><i class="fa fa-fw fa-window-close"></i>Reject</button>
												<a href="#" class="btn" data-dismiss="modal">Close</a>
											</div>
										</div>
									</div>
								</div> 
								</th>
							</table>
							<?php endif; ?>
							</div> 
					</div>  
				</div>   
				<!-- leader Team -->
			</div>
		</div>  	 
		</div>   

<script>
/*$(document).ready(function() {
  $('#manage_approve').submit(function(e) {
    e.preventDefault(); // Prevent form submission

    $.ajax({
      type: 'POST',
      url: 'update_approve.php',
      data: $(this).serialize(),
      success: function(response) {
        // Display the response from the server
        alert(response);
        $('#approve1_team').modal('hide'); // Close the modal
      }
    });
  });
});*/
</script>
<script>
  function myFunction() {
  //  window.location.href="http://localhost/buninjo_innovation/index_mng.php?page=team_list";
	window.location.href="http://localhost/buninjo_innovation/index_mng.php?page=project_approved&teams=<?php echo $user_teams ?>&id="<?php echo $id_teams ?>;
  }
 </script>
<style>
	.users-list>li img {
	    border-radius: 50%;
	    height: 67px;
	    width: 67px;
	    object-fit: cover;
	}
	.users-list>li {
		width: 33.33% !important
	}
	.truncate {
		-webkit-line-clamp:1 !important;
	}
</style>
<script>
	/*$('#new_task').click(function(){
		uni_modal("New Task For <?php echo ucwords($row['sname']) ?>","manage_task.php?pid=<?php echo $id_teams ?>","mid-large")
	})
	$('.edit_task').click(function(){
		uni_modal("Edit Task: "+$(this).attr('data-task'),"manage_task.php?pid=<?php echo $id_teams ?>&id="+$(this).attr('data-id'),"mid-large")
	})
	$('.view_task').click(function(){
		uni_modal("Task Details","view_task.php?id= "+$(this).attr('data-id'),"mid-large")
	})
	$('#new_productivity').click(function(){
		uni_modal("<i class='fa fa-plus'></i> New Progress","manage_progress.php?pid=<?php echo $id_teams ?>",'large')
	})
	$('.manage_progress').click(function(){
		uni_modal("<i class='fa fa-edit'></i> Edit Progress","manage_progress.php?pid=<?php echo $id_teams ?>&id="+$(this).attr('data-id'),'large')
	})
	$('.delete_progress').click(function(){
	_conf("Are you sure to delete this progress?","delete_progress",[$(this).attr('data-id')])
	})
 
	$('.manage_approve').click(function(){
		uni_modal("Approval Details","manage_approve.php?id="+$(this).attr('data-id'),"mid-large")
	})
	function delete_progress($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_progress',
			method:'POST',
			data:{id:$id_teams},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){
						location.reload()
					},1500)

				}
			}
		})
	}*/
</script> 
<script> 
$(document).ready(function(){ 	
	$("button#submit1").click(function(){
		$.ajax({
			type: "POST",
			url: "update_project_approve.php",
			data: $('form.feedback').serialize(),
			success: function(message){
				$("#feedback").html(message)
				$("#feedback-modal").modal('hide'); 
				setTimeout(function(){
						location.href = 'index_mng.php?page=project_approved&id=<?php echo $id; ?>'
					},2000)
			},
			error: function(){
				alert("Error");
			}
		});
	});	
});
</script>
<script> 
$(document).ready(function(){ 	
	$("button#submit2").click(function(){
		$.ajax({
			type: "POST",
			url: "update_project_reject.php",
			data: $('form.feedback2').serialize(),
			success: function(message){
				$("#feedback2").html(message)
				$("#feedback2-modal").modal('hide'); 
				setTimeout(function(){
						location.href = 'index_mng.php?page=project_approved&id=<?php echo $id; ?>'
					},2000)
			},
			error: function(){
				alert("Error");
			}
		});
	});	
});
</script>

<script> 
$(document).ready(function(){ 	
	$("button#submit3").click(function(){
		$.ajax({
			type: "POST",
			url: "update_project_approve2.php",
			data: $('form.feedback3').serialize(),
			success: function(message){
				$("#feedback3").html(message)
				$("#feedback3-modal").modal('hide'); 
				setTimeout(function(){
						location.href = 'index_mng.php?page=project_approved&id=<?php echo $id; ?>'
					},2000)
			},
			error: function(){
				alert("Error");
			}
		});
	});	
});
</script>


<script> 
$(document).ready(function(){ 	
	$("button#submit4").click(function(){
		$.ajax({
			type: "POST",
			url: "update_project_reject2.php",
			data: $('form.feedback4').serialize(),
			success: function(message){
				$("#feedback4").html(message)
				$("#feedback4-modal").modal('hide'); 
				setTimeout(function(){
						location.href = 'index_mng.php?page=project_approved&id=<?php echo $id; ?>'
					},2000)
			},
			error: function(){
				alert("Error");
			}
		});
	});	
});
</script>