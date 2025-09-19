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
<div class="col-lg-12">
	<div class="row">
		<div class="col-md-12">
		<div class="card  card-basic">
					<div class="card-header">
						<span><b>Team  :</b></span>
						<div class="card-tools">
							<!-- <button class="btn btn-primary bg-gradient-primary btn-sm" type="button" id="manage_team">Manage</button> -->
						</div>
					</div>
					<div class="card-body">
					<div class="row">
						<div class="col-sm-6">
							<dl>
								<dt><b class="border-bottom border-primary">Team Name</b></dt>
								<dd><?php echo ucwords($row['user_teams']) ?></dd>
								<dt><b class="border-bottom border-primary">Company</b></dt>
								<dd><?php echo html_entity_decode($row['company_sub_name']) ?></dd>
							</dl>
						</div>
						<div class="col-md-6">
						<!--	<dl>
								<dt><b class="border-bottom border-primary">Company</b></dt>
								<dd><?php echo html_entity_decode($description) ?></dd>
							</dl>
							<dl>
								<dt><b class="border-bottom border-primary">End Date</b></dt>
								<dd><?php echo html_entity_decode($description) ?></dd>
							</dl>
							<dl> 
								 
							</dl>-->
							<dl>
								<dt><b class="border-bottom border-primary">Team Leader</b></dt>
								<dd>
									<?php if(isset($manager['id'])) : ?>
									<div class="d-flex align-items-center mt-1">
										<img class="img-circle img-thumbnail p-0 shadow-sm border-info img-sm mr-3" src="assets/uploads/<?php echo $manager['avatar'] ?>" alt="Avatar">
										<b><?php echo ucwords($manager['name']) ?></b>
									</div>
									<?php else: ?>
										<small><i>Manager Deleted from Database</i></small>
									<?php endif; ?>
								</dd>
							</dl>
						</div>
					</div>
				</div>
			</div>
		</div>
				<?php endwhile; ?>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="card card-basic">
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
									<a href="assets/uploads/<?php echo $rmw['avatar'] ?>" target="_blank">
			                        <img src="assets/uploads/<?php echo $row['avatar'] ?>" alt="User Image"  style="width:30%">
			                        <a class="users-list-name" href="javascript:void(0)"><b><?php echo ucwords($row['sname']) ?></b></a>
			                        <a class="users-list-name" href="javascript:void(0)"><?php echo ucwords($row['jabat_name']) ?></a>
			                        <!-- <span class="users-list-date">Today</span> -->
		                    	</li>
						<?php 
							endwhile;
						endif;
						?>
						</div>
					</div>
					</ul>
				</div>
			</div>
		</div>  
		<div class="col-md-6">
			<div class="card card-basic">
				<div class="card-header">
					<span><b>Approved:</b> 
					<?php  
							$members = $conn->query("SELECT *  FROM management a left JOIN
							team_list b ON a.management_id=b.management_id
							WHERE b.user_teams='".$user_teams."' GROUP BY b.user_teams");
							while($row=$members->fetch_assoc()):
						?>
                        <b><?php echo ucwords($row['management_name']) ?></b></span> 
                         </span>  
						 <?php 
							endwhile;   
						?>  </span>
					<div class="card-tools">
						<!-- <button class="btn btn-primary bg-gradient-primary btn-sm" type="button" id="manage_team">Manage</button> -->
                        
					</div>
				</div>
				<div class="card-body"> <?php  
							$members = $conn->query("SELECT *  FROM team_list WHERE user_teams='$user_teams' GROUP BY user_teams");
							while($row=$members->fetch_assoc()):
								$approve1=$row['approve1'];
								$approve2=$row['approve2'];
								$description1=$row['description1'];
								$description2=$row['description2'];
								$date_approve1=$row['date_approve1'];
								$date_approve2=$row['date_approve2'];
								//if($row['approve1'] ==1){?>
                  	 <!--	 <span class="info-box-icon bg-olive"> 
						<i class="far fa-thumbs-up"></i>
						<?php  //} elseif($row['approve1'] ==2) { ?>
                  	 	 <span class="info-box-icon bg-danger"> 
							 <i class="far fa-thumbs-down"></i><?php  //}  else { ?>
								<div class="overlay dark">
								<i class="fas fa-2x fa-sync-alt fa-spin"></i>
								</div>
							  <?php// } ?>  
						 </span>-->
						 <div class="info-box-content">  
								<div class="card">
									<div class="row g-0">
										<div class="col-sm-4">
											<?php if($approve1==1): ?>
											<img src="assets/img/approved.png" class="h-100 card-img" alt="..." >
											<?php elseif($approve1==2) :  ?>
											<img src="assets/img/rejected.png" class="h-100 card-img" alt="..." >
											<?php elseif($approve1==0) : ?> 
										<div class="info-box">
											<div class="overlay dark">
												<i class="fas fa-2x fa-sync-alt fa-spin"></i>
											</div>
										</div>
									<?php endif; ?>
									</div>
										<div class="card-body">
									    	<div class="col-sm-4"> 
											<h5 class="card-title">
												Note : 
											</h5>
												<?php if($approve1==0 ): ?>
												 <span class="badge rounded-pill bg-warning">Wait Approved</span> 
												<?php else  : ?>  
												<p class="card-text"><?php echo $description1; ?></p>
													<span class="badge rounded-pill bg-warning"><?php echo $date_approve1;?></span> 
												<?php endif; ?>
										</div>
										
										<?php endwhile;  ?>
									</div>
									</div>
								</div> 
				  
                    </div>
				</div> 
			</div>
		</div>  

        <div class="col-md-6">
		<div class="card  card-basic">
				<div class="card-header">
					<span><b>Approved:</b></span>
						<!-- <button class="btn btn-primary bg-gradient-primary btn-sm" type="button" id="manage_team">Manage</button> -->
						<?php  
							$members = $conn->query("SELECT *,concat(d.firstname,' ',d.lastname) as sname FROM team_list a 
                            left join m_dept b on a.dept_id=b.dept_id 
                            LEFT JOIN m_jabat c ON a.jabat_id=c.jabat_id
                            LEFT JOIN users d ON a.name=d.id 
                            WHERE c.jabat_id='203' and a.user_teams ='".$teams."'
                            ORDER BY d.id ASC");
							while($row=$members->fetch_assoc()):
						?>
                        <b><?php echo ucwords($row['sname']) ?></b></span>  
						<?php 
							endwhile; 
						?>  
						<div class="card-tools">
					</div>
				</div>
				<div class="card-body"> <?php  
							$members = $conn->query("SELECT *  FROM team_list WHERE user_teams='$user_teams' GROUP BY user_teams");
							while($row=$members->fetch_assoc()):
								$approve1=$row['approve1'];
								$approve2=$row['approve2'];
								$description1=$row['description1'];
								$description2=$row['description2'];
								$date_approve1=$row['date_approve1'];
								$date_approve2=$row['date_approve2'];
		 					?>   
                  		  <div class="info-box-content">  
								<div class="card">
									<div class="row g-0">
									<div class="col-sm-4">
									<?php if($approve2==1): ?>
									<img src="assets/img/approved.png" class="h-100 card-img" alt="..." >
									<?php elseif($approve2==2) : ?>
									<img src="assets/img/rejected.png" class="h-100 card-img" alt="..." > 
									<?php elseif($approve2==0) : ?>
                    				<div class="info-box">
									<div class="overlay dark">
									<i class="fas fa-2x fa-sync-alt fa-spin"></i>
									</div>
									</div>
									<?php endif; ?>
									</div>
										<div class="card-body">
									    	<div class="col-sm-4">  
											<h5 class="card-title">
												Note : 
											</h5>
												<?php if($approve2==0): ?>
												 <span class="badge rounded-pill bg-warning">Wait Approved</span> 
												<?php else  : ?>  
												<p class="card-text"><?php echo $description1; ?></p>
													<span class="badge rounded-pill bg-warning"><?php echo $date_approve1;?></span> 
												<?php endif; ?>
										</div>
										<?php endwhile;  ?>
									</div>
									</div>
								</div>
								</div>  
				 
                    </div>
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