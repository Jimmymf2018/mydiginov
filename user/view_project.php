<?php
include 'db_connect.php';
$user_teams=$_GET['teams'];
$id_teams=$_GET['id'];
$imgsrc = "assets/img/Pdf.png";
$stat = array("Pending","Started","On-Progress","On-Hold","Over Due","Done");
$qry = $conn->query("SELECT * FROM project_list where id = ".$_GET['id'])->fetch_array();
foreach($qry as $k => $v){
	$$k = $v;
}
$qry = $conn->query("SELECT *,concat(d.firstname,' ',d.lastname) as sname FROM project_list a  
                    LEFT JOIN company e ON e.company_id=a.company_id  
                    LEFT JOIN users d ON a.name=d.id
                    WHERE  a.user_teams =  '".$user_teams."' and a.id='".$id."'
                    GROUP By a.user_teams
                    ORDER BY a.id ASC");  
        while($row= $qry->fetch_assoc()):  
        $teams=$row['user_teams'];
        $file_dok=$row['file_dok'];  
        $approve1=$row['approve1'];
        $approve2=$row['approve2'];


$tprog = $conn->query("SELECT * FROM task_list where project_id = {$_GET['id']}")->num_rows;
$cprog = $conn->query("SELECT * FROM task_list where project_id = {$_GET['id']} and status = 3")->num_rows;
$prog = $tprog > 0 ? ($cprog/$tprog) * 100 : 0;
$prog = $prog > 0 ?  number_format($prog,2) : $prog;
$prod = $conn->query("SELECT * FROM user_productivity where project_id = {$_GET['id']}")->num_rows;
$qry = $conn->query("SELECT * FROM user_productivity where project_id = {$_GET['id']}");  
while($rkw= $qry->fetch_assoc()):
$status=$rkw['status'];
if($status == 0 && strtotime(date('Y-m-d')) >= strtotime($start_date)):
if($prod  > 0  || $cprog > 0)
	$status = 2;
else
	$status = 1;
elseif($status == 0 && strtotime(date('Y-m-d')) > strtotime($end_date)):
$status = 4;
endif;   endwhile;    

?>
<div class="col-lg-12">
	<div class="row">
		<div class="col-md-12">
		<div class="card  card-grey">
					<div class="card-header">
						<span><b>Project  :</b></span>
						<div class="card-tools">&nbsp;&nbsp;<span aria-hidden="true"><i class="fas fa-cubes"></i></span>
					</div></div>
					<div class="card-body">
					<div class="row">
						<div class="col-sm-6">
							<dl>
								<dt><b class="border-bottom border-primary">Project Title</b></dt>
								<dd><?php echo ucwords($row['name']) ?></dd>
								<dt><b class="border-bottom border-primary">Description</b></dt>
								<dd><?php echo html_entity_decode($row['description']) ?></dd>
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
							<!--<dl>
								<dt><b class="border-bottom border-primary">Status</b></dt>
								<dd>
									<?php
									  if($stat[$status] =='Pending'){
									  	echo "<span class='badge badge-secondary'>{$stat[$row['status']]}</span>";
									  }elseif($stat[$status] =='Started'){
									  	echo "<span class='badge badge-primary'>{$stat[$status]}</span>";
									  }elseif($stat[$status] =='On-Progress'){
									  	echo "<span class='badge badge-info'>{$stat[$status]}</span>";
									  }elseif($stat[$status] =='On-Hold'){
									  	echo "<span class='badge badge-warning'>{$stat[$status]}</span>";
									  }elseif($stat[$status] =='Over Due'){
									  	echo "<span class='badge badge-danger'>{$stat[$status]}</span>";
									  }elseif($stat[$status] =='Done'){
									  	echo "<span class='badge badge-success'>{$stat[$status]}</span>";
									  }
									?>
								</dd>
							</dl>-->
							<dl>
								<dt><b class="border-bottom border-primary">Project Leader</b></dt>
								<dd> 
									<div class="d-flex align-items-center mt-1">
										<!--<img class="img-circle img-thumbnail p-0 shadow-sm border-info img-sm mr-3" src="assets/uploads/<?php echo $manager['avatar'] ?>" alt="Avatar">-->
										<b><?php 
                                        $members = $conn->query("SELECT *,concat(d.firstname,' ',d.lastname) as sname FROM team_list a 
                                        left join m_dept b on a.dept_id=b.dept_id 
                                        LEFT JOIN m_jabat c ON a.jabat_id=c.jabat_id
                                        LEFT JOIN users d ON a.name=d.id
                                        LEFT JOIN company e ON e.company_id=a.company_id 
                                        WHERE  a.user_teams =  '$teams' and c.jabat_id='201' 
                                        ORDER BY a.id ASC");
                                        while($rcw=$members->fetch_assoc()):
                                        if(isset($rcw['id'])) : ?>
                                        <div class="d-flex align-items-center mt-1">
                                            <img class="img-circle img-thumbnail p-0 shadow-sm border-info img-sm mr-3" src="assets/uploads/<?php echo $rcw['avatar'] ?>" alt="Avatar"> 
                                            <b><?php echo ucwords($rcw['sname']) ?></b>
                                        </div>
										<?php else: ?>
												<small><i>Manager Deleted from Database</i></small>
										<?php
											endif; 
										endwhile; ?></b>
									</div> 
								</dd>
							</dl>
							<dl>
								<dt><b class="border-bottom border-primary">Team Project </b></dt>
								<dd>
									<?php if(isset($user_teams)) : ?>
									<div class="d-flex align-items-center mt-1">
										<!--<img class="img-circle img-thumbnail p-0 shadow-sm border-info img-sm mr-3" src="assets/uploads/<?php echo $manager['avatar'] ?>" alt="Avatar">-->
										<b><?php echo ucwords($user_teams) ?></b>
									</div>
									<?php else: ?>
										<small><i>Teams Deleted from Database</i></small>
									<?php endif; ?>
								</dd>
							</dl>
						</div>
					</div>
				</div>
			</div>
		</div>
 	<?php  endwhile;    ?>
	</div>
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
						if(!empty($user_teams)):
							$members = $conn->query("SELECT *,concat(d.firstname,' ',d.lastname) as sname FROM team_list a 
									left join m_dept b on a.dept_id=b.dept_id 
									LEFT JOIN m_jabat c ON a.jabat_id=c.jabat_id
									LEFT JOIN users d ON a.name=d.id
									LEFT JOIN company e ON e.company_id=a.company_id 
									LEFT JOIN project_list f ON f.user_teams=a.user_teams
									WHERE  a.user_teams =  '$user_teams'  and f.id='".$id."'
									ORDER BY a.id ASC");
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
						?>	</div>
						</div>
					</ul>
				</div>
			</div>
		</div> 
	</div>
	
		<!-- -->
		<?php if(!empty($approve1) && !empty($approve2)) :?>
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<span><b>Task Scheduler:</b></span>
					<?php if($_SESSION['login_type'] != 2): ?>
					<div class="card-tools">
						<button class="btn btn-primary bg-gradient-primary btn-sm" type="button" id="new_task"><i class="fa fa-plus"></i> New Task</button>
					</div>
				<?php endif; ?>
				</div>
				<div class="card-body p-0">
					<div class="table-responsive">
					<table class="table table-condensed m-0 table-hover">
						<colgroup>
							<col width="5%">
							<col width="25%">
							<col width="30%">
							<col width="15%">
							<col width="15%">
						</colgroup>
						<thead>
							<th>#</th>
							<th>Plan</th>
							<th>Do</th>
							<th>Action</th>
							<th>Document</th>
							<th>Status</th>
						</thead>
						<tbody>
							<?php 
							$i = 1;
							$tasks = $conn->query("SELECT * FROM task_list where project_id = {$id_teams} order by task asc");
							while($row=$tasks->fetch_assoc()):
								$trans = get_html_translation_table(HTML_ENTITIES,ENT_QUOTES);
								unset($trans["\""], $trans["<"], $trans[">"], $trans["<h2"]);
								$desc = strtr(html_entity_decode($row['description']),$trans);
								$desc=str_replace(array("<li>","</li>"), array("",", "), $desc);
							?>
								<tr>
			                        <td class="text-center"><?php echo $i++ ?></td>
			                        <td class=""><b><?php echo ucwords($row['task']) ?></b></td>
			                        <td class=""><p class="truncate"><?php echo strip_tags($desc) ?></p></td>
			                        <td>
			                        	<?php 
			                        	if($row['status'] == 1){
									  		echo "<span class='badge badge-secondary'>Pending</span>";
			                        	}elseif($row['status'] == 2){
									  		echo "<span class='badge badge-primary'>On-Progress</span>";
			                        	}elseif($row['status'] == 3){
									  		echo "<span class='badge badge-success'>Done</span>";
			                        	}
			                        	?>
			                        </td>
			                        <td class="text-center">
								    <a href="assets/uploads/task/<?php echo strip_tags($row['file_dok']).""; ?>" target="_blank" title="pdf<?php echo ucwords($row['file_dok']); ?>"><img border="0" title="pdf<?php echo $row['file_dok']; ?>" src="<?php echo $imgsrc; ?>" alt="pdf<?php echo strip_tags($row['file_dok']); ?>" /><?php echo strip_tags($row['file_dok']).""; ?></a>
								 	</td>
			                        <td class="text-center">
										<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
					                      Action
					                    </button>
					                    <div class="dropdown-menu" style="">
					                      <?php if($_SESSION['login_type'] == 2): ?>
					                      <a class="dropdown-item view_task" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>"  data-task="<?php echo $row['task'] ?>">View</a>
					                      <?php else : ?>
										  <div class="dropdown-divider"></div>
					                      <a class="dropdown-item edit_task" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>"  data-task="<?php echo $row['task'] ?>">Edit</a>
					                      <div class="dropdown-divider"></div>
					                      <a class="dropdown-item delete_task" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
					                  <?php endif; ?>
					                    </div>
									</td>
		                    	</tr>
							<?php 
							endwhile;
							?>
						</tbody>
					</table>
					</div>
				</div>
			</div>
		</div>
		<?php else : ?>
		<?php endif; ?>

	<div class="row">
		<div class="col-md-12">
			<div class="card">
					<div class="card-header">
						<b>File Dokumen</b> 
					</div>
					<div class="card-body">
							<div class="form-group d-flex justify-content-center align-items-center">
									<?php if(!empty($file_dok)):?>
										<embed src="assets/uploads/dokumen/<?php echo $file_dok; ?>" width="800" height="375"  id="cdoc"  type="application/pdf">
									<?php else: 
									echo "<span class='badge badge-info'>No Document Attachment</span>";?> 
									<?php endif; ?>
							</div>
					</div> 
			</div>
		</div>
		<div class="col-md-6">
			<div class="card card-grey">
				<div class="card-header">
					<span><b>Approved by:</b>
					<?php  
						$members = $conn->query("SELECT *  FROM management a left JOIN
						team_list b ON a.management_id=b.management_id
						WHERE b.user_teams='".$user_teams."' GROUP BY b.user_teams");
						while($row=$members->fetch_assoc()):
					?>
					<b><?php echo ucwords($row['management_name']) ?></b>
					</span>  
					<?php  endwhile;    ?> </span>
					<div class="card-tools">
						<!-- <button class="btn btn-primary bg-gradient-primary btn-sm" type="button" id="manage_team">Manage</button> -->
					
					</div>
				</div>
				<div class="card-body">
                    <div class="info-box">
						<?php  
							$members = $conn->query("SELECT *  FROM project_list WHERE user_teams='$user_teams' and id='$id_teams'  GROUP BY user_teams");
							while($rzw=$members->fetch_assoc()):
								$approve1=$rzw['approve1'];
								$approve2=$rzw['approve2'];
								$description1=$rzw['description1'];
								$description2=$rzw['description2'];
								$date_approve1=$rzw['date_approve1'];
								$date_approve2=$rzw['date_approve2']; 
  							?>
						 <div class="info-box-content">  
								<div class="card">	
									<div class="row g-0">
										<div class="col-sm-4">
											<?php if($approve1==1): ?>
												<img src="assets/img/approved.png" class="h-80 card-img" alt="..." >
											<?php elseif($approve1==2) : ?>
												<img src="assets/img/rejected.png" class="h-80 card-img" alt="..." > 
											<?php elseif($approve1==0) : ?>
												<div class="info-box">
													<div class="overlay dark">
													<i class="fas fa-2x fa-sync-alt fa-spin"></i>
													</div>
												</div>
											<?php endif; ?>
										</div>
										<div class="card-body">
									    	<div class="col-sm-8">  
												<h5 class="card-title">
													<small><b>Note : </b></small>
												</h5>
												<?php if($approve1==0): ?>
												 <span class="badge rounded-pill bg-warning">Wait Approved</span> 
												<?php else  : ?>    
													<p class="card-text"><small><?php echo $description1; ?></small></p>
													<span class="badge rounded-pill bg-info"><?php echo $date_approve1;?></span> 
												 	<?php endif; ?>
											</div>
									</div>
								</div>
							</div>
						</div>  
						<?php endwhile;  ?>  
                    </div>
				</div> 
			</div>
		</div>  
		<div class="col-md-6">
			<div class="card  card-grey">
				<div class="card-header">
					<span><b>Approved by:</b>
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
						<?php endwhile; ?>  </span> 
				</div>
					<div class="card-body">
                  	  <div class="info-box"> 
									<?php  
									$members = $conn->query("SELECT *  FROM project_list WHERE user_teams='$user_teams' and id='$id_teams'  GROUP BY user_teams");
									while($rcw=$members->fetch_assoc()):
										$approve1=$rcw['approve1'];
										$approve2=$rcw['approve2'];
										$description1=$rcw['description1'];
										$description2=$rcw['description2'];
										$date_approve1=$rcw['date_approve1'];
										$date_approve2=$rcw['date_approve2']; 
										?>
									<div class="info-box-content">  
										<div class="card">	
											<div class="row g-0">
												<div class="col-sm-4">
													<?php if($approve2==1): ?>
														<img src="assets/img/approved.png" class="h-80 card-img" alt="..." >
													<?php elseif($approve2==2) : ?>
														<img src="assets/img/rejected.png" class="h-80 card-img" alt="..." > 
													<?php elseif($approve2==0) : ?>
														<div class="info-box">
															<div class="overlay dark">
															<i class="fas fa-2x fa-sync-alt fa-spin"></i>
															</div> 
														</div>
													<?php endif; ?>
												</div>
												<div class="card-body">
													<div class="col-sm-8">  
													<h5 class="card-title">
													<small><b>Note : </b></small>
													</h5>
														<?php if($approve2==0): ?>
														<span class="badge rounded-pill bg-warning">Wait Approved</span> 
														<?php else  : ?>  
														<p class="card-text"><small><?php echo $description2; ?></small></p>
															<span class="badge rounded-pill bg-info"><?php echo $date_approve2;?></span> 
														<?php endif; ?>
													</div> 
												</div>
											</div> 
										</div>  
									</div>  
									<?php endwhile;  ?>   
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
		uni_modal("New Task For <?php echo ucwords($name) ?>","manage_task.php?pid=<?php echo $id ?>&usid=<?php echo $_SESSION['login_id']?>","mid-large")
	})
	/*$('.edit_task').click(function(){
		uni_modal("Edit Task: "+$(this).attr('data-task'),"manage_task.php?pid=<?php echo $id ?>&id="+$(this).attr('data-id'),"mid-large")
	})*/
	$('.edit_task').click(function(){
		uni_modal("Edit Task: "+$(this).attr('data-task'),"edit_task.php?pid=<?php echo $id ?>&id="+$(this).attr('data-id'),"mid-large")
	})
	$('.view_task').click(function(){
		uni_modal("Task Details","view_task.php?id="+$(this).attr('data-id'),"mid-large")
	})
	$('#new_productivity').click(function(){
		uni_modal("<i class='fa fa-plus'></i> New Progress","manage_progress.php?pid=<?php echo $id ?>",'large')
	})
	$('.manage_progress').click(function(){
		uni_modal("<i class='fa fa-edit'></i> Edit Progress","manage_progress.php?pid=<?php echo $id ?>&id="+$(this).attr('data-id'),'large')
	})
	$('.delete_progress').click(function(){
	_conf("Are you sure to delete this progress?","delete_progress",[$(this).attr('data-id')])
	})
	function delete_progress($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_progress',
			method:'POST',
			data:{id:$id},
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