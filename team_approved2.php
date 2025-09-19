<?php
include 'db_connect.php';
$user_teams=$_GET['teams'];
$id_teams=$_GET['id'];
$stat = array("Pending","Started","On-Progress","On-Hold","Over Due","Done");
$qry = $conn->query("SELECT *,concat(d.firstname,' ',d.lastname) as sname FROM team_list a 
                left join m_dept b on a.dept_id=b.dept_id 
                LEFT JOIN m_jabat c ON a.jabat_id=c.jabat_id
                LEFT JOIN users d ON a.name=d.id
                LEFT JOIN company e ON e.company_id=a.company_id 
                WHERE  a.user_teams =  '".$user_teams."' 
                GROUP By a.user_teams
                ORDER BY a.id ASC");  
                while($row= $qry->fetch_assoc()):  
$teams=$row['user_teams'];
$manager = $conn->query("SELECT *,concat(firstname,' ',lastname) as name FROM users where id = $id_teams");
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
<div class="col-lg-12">
    <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">  
          <input type="hidden" name="action" value="updateDataRow">
    <div id="msg"></div>
	<div class="row">  
			<div class="col-md-12">
				<div class="card  ">
					<div class="card-header">
						<span><b>Team Name :</b></span>
						<div class="card-tools">
							<!-- <button class="btn btn-primary bg-gradient-primary btn-sm" type="button" id="manage_team">Manage</button> -->
						</div>
					</div>
					<div class="card-body">
						<ul class="users-list clearfix">
							<div class="col-sm-6" id="user_teams">
								<dl>
									<dt><b class="border-bottom border-primary">Team Name</b></dt>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                
									<dd><?php echo ucwords($row['user_teams']) ?></dd>
									<dt><b class="border-bottom border-primary">Company</b></dt>
									<dd><?php echo html_entity_decode($row['company_sub_name']) ?></dd>
								</dl>
							</div>
							<div class="col-md-6"> 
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
			<?php endwhile; ?>
		</div> 

	 <div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<span><b>Team Member/s:</b></span>
					<div class="card-tools">
						<!-- <button class="btn btn-primary bg-gradient-primary btn-sm" type="button" id="manage_team">Manage</button> -->
					</div>
				</div>
				<div class="card-body">
					<ul class="users-list clearfix">
						<?php 
						if(!empty($teams)):
							$members = $conn->query("SELECT *,concat(d.firstname,' ',d.lastname) as sname FROM team_list a 
                            left join m_dept b on a.dept_id=b.dept_id 
                            LEFT JOIN m_jabat c ON a.jabat_id=c.jabat_id
                            LEFT JOIN users d ON a.name=d.id 
                            WHERE a.user_teams ='".$teams."'
                            ORDER BY d.id ASC");
							while($row=$members->fetch_assoc()):
						?>
								<li>
			                        <img src="assets/uploads/<?php echo $row['avatar'] ?>" alt="User Image">
			                        <a class="users-list-name" href="javascript:void(0)"><b><?php echo ucwords($row['sname']) ?></b></a>
			                        <a class="users-list-name" href="javascript:void(0)"><?php echo ucwords($row['jabat_name']) ?></a>
			                        <!-- <span class="users-list-date">Today</span> -->
		                    	</li>
						<?php 
							endwhile;
						endif;
						?>
					</ul>
				</div>
			</div>
		</div>    
		<div class="container">
			<div class="row">
				<div class="col"> 
				<div class="card">
					<div class="card-header">
						<span> Approved: <?php  
							$members = $conn->query("SELECT *  FROM management WHERE management_level='General Manager'");
							while($row=$members->fetch_assoc()):
								$mm =$row['management_name'];
						?>
						<b><?php echo ucwords($row['management_name']) ?></b></span> 
						<?php 
							endwhile; 
						?>  </b></span> 
						</div>
				<div class="card-footer"> 
					<div class="col-md-6">
							<form id="form1" method="post" onSubmit="return false;">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                
								<dd hidden><?php echo ucwords($row['user_teams']) ?></dd>
								<!--<button type="submit" name="approved1" id="approved1" class="btn btn-info bg-gradient-info btn-sm"  ><i class="fa fa-fw fa-plus-circle"></i> Approved</button>-->
								 <!--<button class="btn btn-info btn-sm" href="javascript:void(0)" id="manage_approve"><i class="fa fa-fw fa-plus-circle"></i> Approved</button>--> 
              		    		  <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#approve1_team"><i class="fa fa-fw fa-plus-circle"></i> Approved</button>       
							</form>  
						</div>
						</div>
						<div class="card-footer">  
						<div class="col-md-6">
							<form id="form2" method="post" onSubmit="return false;">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
								<dd hidden><?php echo ucwords($row['user_teams']) ?></dd>
								<!--<button type="submit" name="reject1" id="reject1"  class="btn btn-danger bg-gradient-danger btn-sm" ><i class="fa fa-fw fa-window-close"></i> Reject</button>
								<button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#reject1_team"><i class="fa fa-fw fa-window-close"></i> Reject</button>      -->
								<button class="btn btn-danger btn-sm" href="javascript:void(0)" id="manage_approve"><i class="fa fa-fw fa-window-close"></i> Reject</button>  
							</form>  
						</div>
						</div> 
					<!--	<div class="card-body">
						<div class="card-tools" id="collapseDiv">      
						
							
						<div class="info-box-content"> 
						</div> -->
					</div> 
				</div> 
			<div class="col"> 
				<div class="card"> 
				 <div class="card-header">
			    	<?php 
						if(!empty($teams)):
							$members = $conn->query("SELECT *,concat(d.firstname,' ',d.lastname) as sname FROM team_list a 
									left join m_dept b on a.dept_id=b.dept_id 
									LEFT JOIN m_jabat c ON a.jabat_id=c.jabat_id
									LEFT JOIN users d ON a.name=d.id
									LEFT JOIN company e ON e.company_id=a.company_id 
									WHERE  a.user_teams =  '$teams'   and c.jabat_id='202' 
									ORDER BY a.id ASC");
							while($rcw=$members->fetch_assoc()):
								$dd=$rcw['sname'];
						?>
								<li> 
				            	<span>Approved: <b> <?php echo ucwords($rcw['sname']) ?></b></span>  
		                    	</li>
						<?php 
							endwhile;
						endif;
						?>
				</div>
						<div class="card-footer"> 
							<div class="col-md-6">
									<form id="form3" method="post" onSubmit="return false;">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                
										<dd hidden><?php echo ucwords($row['user_teams']) ?></dd>
										<button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#approve2_team"><i class="fa fa-fw fa-plus-circle"></i> Approved</button>        
						            <!--<button type="submit" name="approved1" id="approved1" class="btn btn-info bg-gradient-info btn-sm" ><i class="fa fa-fw fa-plus-circle"></i> Approved</button>-->
									</form> 
							</div>
					 	</div> 
						<div class="card-footer"> 
							<div class="col-md-6">
									<form id="form4" method="post" onSubmit="return false;">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
										<dd hidden><?php echo ucwords($row['user_teams']) ?></dd>
										<!--<button type="submit" name="reject1" id="reject1"  class="btn btn-danger bg-gradient-danger btn-sm" ><i class="fa fa-fw fa-window-close"></i> Reject</button>-->
										<button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#reject2_team"><i class="fa fa-fw fa-window-close"></i> Reject</button>        
									</form> 
							</div>
						</div>
				<!--	<div class="card-body">
					<div class="card-tools" id="collapseDiv">
					 
					<div class="info-box-content">  
				</div>-->
				</div>
			</div>	
					</div> 
			</div>  
		</div>  
</div>  
 
<!-- Approved1 -->
<div class="col-lg-12">
	<div class="card">
		<div class="card-body">
			<form action="approve1_team" >
				<div id="approve1_team" class="modal fade"  tabindex="-1" role="dialog" aria-labelledby="myapprove1_team" aria-hidden="true">
				<div class="modal-dialog">

					<!-- Modal content-->
					<div class="modal-content">
					<div class="modal-header modal-header-success">
					<!--  <button type="button" class="close" data-dismiss="modal">&times;</button> -->
						<h5 class="modal-title">Approved Team</h5>
					</div> 
					<div class="modal-body">
					<div class="form-group">
							<label for="">Team</label>
							<input type="text" class="form-control form-control-sm" readonly name="user_teams" id="user_teams" value="<?php echo isset($user_teams) ? $user_teams : '' ?>" required>
						</div>
						<div class="form-group">
							<label for="">Manager</label>
							<input type="text" class="form-control form-control-sm" readonly name="mm"   id="mm" value="<?php echo isset($mm) ? $mm : '' ?>" required>
						</div>
						<div class="form-group">
							<label for="">Description</label>
							<textarea name="description" id="description" cols="30" rows="10" class="form-control">
								<?php echo isset($description) ? $description : '' ?>
							</textarea>
						</div> 
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-outline-success" name="approved1" id="approved1" data-dismiss="modal">Approved</button>
						<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					</div>
					</div> 
				</div>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- Approved2 -->
<div id="approve2_team" class="modal fade"  tabindex="-1" role="dialog" aria-labelledby="myapprove1_team" aria-hidden="true">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
       <div class="modal-header modal-header-success">
      <!--  <button type="button" class="close" data-dismiss="modal">&times;</button> -->
  		<h5 class="modal-title">Approved Team</h5>
      </div> 
      <div class="modal-body">
	  <div class="form-group">
			<label for="">Team</label>
			<input type="text" class="form-control form-control-sm" readonly name="user_teams" value="<?php echo isset($user_teams) ? $user_teams : '' ?>" required>
		</div> 
	  <div class="form-group">
			<label for="">Team Leader</label>
			<input type="text" class="form-control form-control-sm" readonly name="user_teams" value="<?php echo isset($dd) ? $dd : '' ?>" required>
		</div>
		<div class="form-group">
			<label for="">Description</label>
			<textarea name="description" id="" cols="30" rows="10" class="form-control">
				<?php echo isset($description) ? $description : '' ?>
			</textarea>
		</div> 
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-success" name="approved2" id="approved2"  data-dismiss="modal">Approved</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
<!-- Reject1 -->
<div id="reject1_team" class="modal fade" role="dialog">
  <div class="modal-dialog"> 
    <div class="modal-content">
      <div class="modal-header modal-header-danger">
        <!--<button type="button" class="close" data-dismiss="modal">&times;</button>-->
        <h4 class="modal-title">Reject Team</h4>
      </div>
      <div class="modal-body">
	  <div class="form-group">
			<label for="">Team</label>
			<input type="text" class="form-control form-control-sm" readonly name="user_teams" value="<?php echo isset($user_teams) ? $user_teams : '' ?>" required>
		</div>
		<div class="form-group">
			<label for="">Manager</label>
			<input type="text" class="form-control form-control-sm" readonly name="user_teams" value="<?php echo isset($mm) ? $mm : '' ?>" required>
		</div>
		<div class="form-group">
			<label for="">Description</label>
			<textarea name="description" id="" cols="30" rows="10" class="form-control">
				<?php echo isset($description) ? $description : '' ?>
			</textarea>
		</div> 
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-danger" name="reject1" id="reject1" data-dismiss="modal">Reject</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
<!-- Reject2 -->
<div id="reject2_team" class="modal fade" role="dialog">
  <div class="modal-dialog"> 
    <div class="modal-content">
      <div class="modal-header modal-header-danger">
        <!--<button type="button" class="close" data-dismiss="modal">&times;</button>-->
        <h4 class="modal-title">Reject Team</h4>
      </div>
      <div class="modal-body">
	  <div class="form-group">
			<label for="">Team</label>
			<input type="text" class="form-control form-control-sm" readonly name="user_teams" value="<?php echo isset($user_teams) ? $user_teams : '' ?>" required>
		</div>
		<div class="form-group">
			<label for="">Manager</label>
			<input type="text" class="form-control form-control-sm" readonly name="user_teams" value="<?php echo isset($dd) ? $dd : '' ?>" required>
		</div>
		<div class="form-group">
			<label for="">Description</label>
			<textarea name="description" id="" cols="30" rows="10" class="form-control">
				<?php echo isset($description) ? $description : '' ?>
			</textarea>
		</div> 
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-danger" name="reject2" id="reject2" data-dismiss="modal">Reject</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>

 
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
		uni_modal("Task Details","view_task.php?id="+$(this).attr('data-id'),"mid-large")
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
$.ajax({
			url:'ajax.php?action=approve1_team',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast('Approve Team successfully.',"success");
					setTimeout(function(){
						location.replace('index.php?page=team_list')
					},750)
				}else if(resp == 2){
					$('#msg').html("<div class='alert alert-danger'>Approve has Done.</div>");
					$('[name="approve1"]').addClass("border-danger")
					end_load()
				}
			}
		})
</script>