<?php
include 'db_connect.php'; 
$id=$_GET['id'];
$stat = array("Pending","Started","On-Progress","On-Hold","Over Due","Done");
$qry = $conn->query("SELECT *,concat(d.firstname,' ',d.lastname) as sname,f.name AS projectname,d.id AS id_leader FROM team_list a 
				left join m_dept b on a.dept_id=b.dept_id 
				LEFT JOIN m_jabat c ON a.jabat_id=c.jabat_id
				LEFT JOIN users d ON a.name=d.id
				LEFT JOIN company e ON e.company_id=a.company_id 
				LEFT JOIN project_list f ON f.user_teams=a.user_teams
				WHERE  a.id =  '$id' 
				GROUP BY a.user_teams
				ORDER BY a.id ASC");  
                while($row= $qry->fetch_assoc()):    
$userteams=$row['user_teams'];
$projectname=$row['projectname'];
$id_leader=$row['id_leader'];
$description1=$row['description1'];
$description2=$row['description2'];
$date_approve1=$row['date_approve1'];
$date_approve2=$row['date_approve2'];
$approve1=$row['approve1'];
$approve2=$row['approve2'];

$manager = $conn->query("SELECT *,concat(firstname,' ',lastname) as name FROM users where id = '$id_leader'");
$manager = $manager->num_rows > 0 ? $manager->fetch_array() : array();
?> 
<style> .form-actions {
    margin: 0;
    background-color: transparent;
    text-align: center;
}
	</style>
<script> 
	$(document).on('submit','#form1',function(e){
			e.preventDefault();
			// var user_teams= $("input[name='user_teams']").val();    
			var userteams= $('#user_teams').find('dd').first().text();  
			$.ajax({
			method:"POST",
			url: "action-project-approved.ajax.php",
			data:{
				userProjects:userteams 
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
			var userteams= $('#user_teams').find('dd').first().text();  
			$.ajax({
			method:"POST",
			url: "action-project-approved2.ajax.php",
			data:{
				userProjects:userteams 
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
			var userteams= $('#user_teams').find('dd').first().text();  
			$.ajax({
			method:"POST",
			url: "action-project-reject.ajax.php",
			data:{
				userProjects:userteams 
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
			var userteams= $('#user_teams').find('dd').first().text();  
			$.ajax({
			method:"POST",
			url: "action-project-reject2.ajax.php",
			data:{
				userProjects:userteams 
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
				<div class="card  card-grey">
					<div class="card-header">
						<span><b>Project : </b></span>
						<div class="card-tools">
							<!-- <button class="btn btn-primary bg-gradient-primary btn-sm" type="button" id="manage_team">Manage</button> -->
						</div>
					</div>
					<div class="row">
						<div class="col-sm-6">
						    <ul class="users-list clearfix">
							    <div class="col-sm-6" id="user_teams">
                                    <dl>
                                        <dt>Project Name</dt>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                
                                        <dd><?php echo ucwords($row['name']) ?></dd>
                                        <dt><b class="border-bottom border-primary">Description</b></dt>
                                        <dd><?php echo html_entity_decode($row['description']) ?></dd>
                                    </dl> 
					    	    </div>
                            </ul> 
					    </div> 
					     <div class="card-body">
						    <ul class="users-list clearfix">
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
                                    <dt><b class="border-bottom border-primary">Project Leader</b></dt>
                                    <dd>
                                        <?php 
                                        $members = $conn->query("SELECT *,concat(d.firstname,' ',d.lastname) as sname FROM team_list a 
                                        left join m_dept b on a.dept_id=b.dept_id 
                                        LEFT JOIN m_jabat c ON a.jabat_id=c.jabat_id
                                        LEFT JOIN users d ON a.name=d.id
                                        LEFT JOIN company e ON e.company_id=a.company_id 
                                        WHERE  a.user_teams =  '$userteams' and c.jabat_id='201' 
                                        ORDER BY a.id ASC");
                                        while($rcw=$members->fetch_assoc()):
                                        if(isset($rcw['id'])) : ?>
                                        <div class="d-flex align-items-center mt-1">
                                           <img class="img-circle img-thumbnail p-0 shadow-sm border-info img-sm mr-3" src="assets/uploads/<?php echo $rcw['avatar'] ?>" alt="Avatar"> 
                                            <b><?php echo ucwords($rcw['sname']) ?></b>
                                        </div>
                                        <?php else: ?>
                                            <small><i>Manager Deleted from Database</i></small>
                                        <?php endif; ?>
                                    </dd>
                                </dl> 
                                <dl>
                                    <dt><b class="border-bottom border-primary">Team Project </b></dt>
                                    <dd>
                                        <?php if(isset($row['user_teams'])) : ?>
                                        <div class="d-flex align-items-center mt-1">
                                            <!--<img class="img-circle img-thumbnail p-0 shadow-sm border-info img-sm mr-3" src="assets/uploads/<?php echo $manager['avatar'] ?>" alt="Avatar">-->
                                            <b><?php echo ucwords($row['user_teams']) ?></b>
                                        </div>
                                        <?php else: ?>
                                            <small><i>Teams Deleted from Database</i></small>
                                        <?php endif; 
                                endwhile;?>
                                    </dd>
                                </dl>
                              </ul>
						   </div>
					    </div>
				    </div>   
			</div>   
		</div> 

	 <div class="row">
		<div class="col-md-12">
			<div class="card  card-grey">
				<div class="card-header">
					<span><b>Team Member/s:</b></span>
					<div class="card-tools">
						<!-- <button class="btn btn-primary bg-gradient-primary btn-sm" type="button" id="manage_team">Manage</button> -->
					</div>
				</div>
				<div class="card-body">
                <ul class="users-list clearfix">
						<?php 
						if(!empty($userteams)):
							$members = $conn->query("SELECT *,concat(d.firstname,' ',d.lastname) as sname FROM team_list a 
									left join m_dept b on a.dept_id=b.dept_id 
									LEFT JOIN m_jabat c ON a.jabat_id=c.jabat_id
									LEFT JOIN users d ON a.name=d.id
									LEFT JOIN company e ON e.company_id=a.company_id 
									WHERE  a.user_teams =  '$userteams'  
									ORDER BY a.id ASC");
							while($rxw=$members->fetch_assoc()):
						?>
								<li>
			                        <img src="assets/uploads/<?php echo $rxw['avatar'] ?>" alt="User Image">
			                        <a class="users-list-name" href="javascript:void(0)"><b><?php echo ucwords($rxw['sname']) ?></b></a>
			                        <a class="users-list-name" href="javascript:void(0)"><?php echo ucwords($rxw['jabat_name']) ?></a>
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
					<div class="card  card-grey">
						<div class="card-header   text-center">
							<span> Approved by: <?php  
								$members = $conn->query("SELECT *  FROM management WHERE management_level='General Manager'");
								while($rnw=$members->fetch_assoc()):
							?>
							<b><?php echo ucwords($rnw['management_name']) ?></b></span> 
							<?php 
								endwhile; 
							?>  </b></span> 
						</div>
						<?php if(!empty($approve1)): ?>
						<div class="card-footer text-center"> 
							<div class="col-md-12">
								<form id="form1" method="post" onSubmit="return false;">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                
									<dd hidden><?php echo ucwords($row['user_teams']) ?></dd>
									<button type="submit" name="approved1" id="approved1" class="btn btn-info bg-gradient-info btn-sm" ><i class="fa fa-fw fa-plus-circle"></i> Approved</button>
								</form>  
							</div>
						</div>
						
						<div class="card-footer  text-center">  
							<div class="col-md-12">
									<form id="form2" method="post" onSubmit="return false;">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
										<dd hidden><?php echo ucwords($row['user_teams']) ?></dd>
										<button type="submit" name="reject1" id="reject1"  class="btn btn-danger bg-gradient-danger btn-sm" ><i class="fa fa-fw fa-window-close"></i> Reject</button>
									</form>  
							</div>
					 	</div>  
						<?php else : ?>  
                  	 		 <div class="info-box" >
								<span class="info-box-icon bg-olive float-right">  
								<i class="fa fa-check"></i>  
					 	</div>  
						 <?php endif; ?>
					</div> 
				</div>  
			<div class="col"> 
				<div class="card card-grey"> 
						<div class="card-header text-center"> 
							<?php 
								if(!empty($userteams)):
									$members = $conn->query("SELECT *,concat(d.firstname,' ',d.lastname) as sname FROM team_list a 
											left join m_dept b on a.dept_id=b.dept_id 
											LEFT JOIN m_jabat c ON a.jabat_id=c.jabat_id
											LEFT JOIN users d ON a.name=d.id
											LEFT JOIN company e ON e.company_id=a.company_id 
											WHERE  a.user_teams =  '$userteams'   and c.jabat_id='201' 
											ORDER BY a.id ASC");
									while($rcw=$members->fetch_assoc()):
								?>
										<span> Approved by: <b> <?php echo ucwords($rcw['sname']) ?></b></span>  
								<?php 
									endwhile;
								endif;
								?> 
						</div>
						<?php if(!empty($approve1)): ?>
						<div class="card-footer text-center"> 
							<div class="col-md-12">
									<form id="form3" method="post" onSubmit="return false;" role="form">    
									<dd hidden><?php echo ucwords($row['user_teams']) ?></dd>
									<button type="submit" name="approved1" id="approved1" class="btn btn-info bg-gradient-info btn-sm" ><i class="fa fa-fw fa-plus-circle"></i> Approved</button>
									</form> 
							</div>
					 	</div> 
						<div class="card-footer text-center"> 
							<div class="col-md-12">
									<form id="form4" method="post" onSubmit="return false;">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
										<dd hidden><?php echo ucwords($row['user_teams']) ?></dd>
										<button type="submit" name="reject1" id="reject1"  class="btn btn-danger bg-gradient-danger btn-sm" ><i class="fa fa-fw fa-window-close"></i> Reject</button>
									</form> 
							</div>
						</div>   
						<?php else : ?>  
									<div class="info-box center">  
										<span class="info-box-icon bg-olive">  
										<i class="fa fa-check"></i>
									</div>   
						<?php endif; ?>
					</div>
				</div>	
			</div> 
			</div>  
		</div>  
	<?php endwhile; ?>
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
	$('#new_task').click(function(){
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
	}
</script>
