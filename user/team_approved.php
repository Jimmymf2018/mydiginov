<?php
$pages=9;
include 'db_connect.php';
$teams=$_GET['teams']; 
$stat = array("Pending","Started","On-Progress","On-Hold","Over Due","Done");
$qry = $conn->query("SELECT * FROM team_list a 
                        left join m_dept b on a.dept_id=b.dept_id   
                        LEFT JOIN company e ON e.company_id=a.company_id 
                        WHERE  a.teams_id =   '".$teams."'  
                        ORDER BY a.id ASC");  
                while($row= $qry->fetch_assoc()):  
$teams_name=$row['teams_name'];
$approve1=$row['approve1'];
$approve2=$row['approve2'];
$date_approve1=$row['date_approve1'];
$date_approve2=$row['date_approve2'];
$description1=$row['description1'];
$description2=$row['description2'];
$manager =$row['management_id'];
$file_dok =$row['file_dok'];
$slogan_teams =$row['slogan_teams'];
$leader_id=  $row['leader_id'];
$dept_id=  $row['dept_id'];
$facilitator_id=  $row['facilitator_id'];
$secretary_id=  $row['secretary_id']; 
/*
$manager = $conn->query("SELECT * FROM users where id = $id_teams");
$manager = $manager->num_rows > 0 ? $manager->fetch_array() : array();*/
?>

<style> 
textarea {
width: 300px;
height: 7em;
line-height: 1.5em;
}
</style> 
<style>  
.author {color: cornflowerblue;} 
#mybox {
  width: 150px;
} 
q {font-style: italic;}
.container {
  position: relative;
  background: #ebf2df;
}
.myinput{
  width: 100px;
    background: #ffffff; 
}
.mytext {
  width: 100px;
  border: 0;
  background: #ebf2df;
}
span {
  display: inline-block;
}
.form-control {
    border: 1;
    background: #ffffff; 
}
</style>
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
 <div class="row">
<div class="container-fluid">
    <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">  
          <input type="hidden" name="action" value="updateDataRow">  
		<div class="col-md-12">
      	  <div class="row"> 
     	       <div class="col-12 col-sm-8 col-md-12"> 
            	 <div class="info-box"  style="text-align: right; background-color:#ebf2df;" > 
              	  <div class="info-box-content">  
                        <div class="input-group input-group-sm mb-3"> 
                            <div class="input-group-prepend">
                                 <span class="input-group-text mytext" id="basic-addon3">Team Name</span>
                             </div>
                                 <input type="text" class="form-control myinput" id="basic-url" aria-describedby="basic-addon3" value="<?php echo $teams_name;?>" readonly>
                         </div>   
                        <div class="input-group input-group-sm mb-3"> 
                            <div class="input-group-prepend">
                                 <span class="input-group-text mytext">Slogan Team</span>  
                            </div>
                                <textarea type="text" class="form-control" name="slogan_teams" id="slogan_teams" value="<?php echo $slogan_teams;?>" readonly required="required"><?php echo $slogan_teams; ?></textarea>
                        </div>   
                        <div class="input-group input-group-sm mb-3">
                            <div class="input-group-prepend">
                                <span for=""  class="input-group-text mytext">Departemen</span> 
                            </div>
                            <?php $qry1 = $conn->query("SELECT *  FROM m_dept WHERE dept_id='$dept_id'"); 
                                while($row1= $qry1->fetch_assoc()): ?>
                              <input type="text" class="form-control" name="teams_name" id="teams_name" value="<?php echo mb_strtoupper($row1['dept_name'],'UTF-8'); ?>" required="required" readonly>
                               <?php endwhile; ?> 
                            </div>  
                            <div class="input-group input-group-sm mb-3">
                            <div class="input-group-prepend">
                                <span  for="" class="input-group-text mytext">Facilitator</span> 
                            </div> 
                            <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$facilitator_id'"); 
                                while($row1= $qry1->fetch_assoc()): ?> 
                              <input type="text" class="form-control" name="teams_name" id="teams_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required" readonly>
                              <?php endwhile; ?> 
                          </div>   
                          <div class="input-group input-group-sm mb-3">
                            <div class="input-group-prepend"> 
                              <span for="" class="input-group-text mytext">Leader</span>
                            </div> 
                            <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$leader_id'"); 
                                while($row1= $qry1->fetch_assoc()): ?> 
                               <input type="text" class="form-control" name="teams_name" id="teams_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required" readonly> 
                              <?php endwhile; ?> 
                         </div>  
                         <div class="input-group input-group-sm mb-3">
                            <div class="input-group-prepend"> 
                              <span for="" class="input-group-text mytext" style="text-align: right; background-color:#ebf2df;">Secretary</span>
                            </div>
                            <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$secretary_id'"); 
                                while($row1= $qry1->fetch_assoc()): ?> 
                              <input type="text" class="form-control" name="teams_name" id="teams_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required" readonly>
                              <?php endwhile; ?> 
                        </div> 
                            <div class="input-group input-group-sm mb-3">
                                <div class="input-group-prepend"> 
                                <span for="" class="input-group-text mytext" style="text-align: right; background-color:#ebf2df;">Member</span>  
                                </div>   
                                <textarea class="form-control"  cols="5" rows="5" aria-label="With textarea" readonly>
                           <?php   
                                $result = mysqli_query($conn,"SELECT *  FROM team_list WHERE teams_id='".$teams."'");
                                    $i=1;
                                    while($rows = mysqli_fetch_array($result)) {
                                    $mark=explode(',', $rows['teams_member']); 
                                        foreach($mark as $out) {
                                            echo $i++.".".$out.'&#13;&#10;';
                                        }
                                    }
                            ?></textarea>
                            </div>  
                  </div>  
                <div class="col">    
                    <div class="col-md-12">  
                            <div class="form-group">   
                                  <div class="input-group mb-6 row">  
                                    <img class="card-img"  width="200" height="300"  src="assets/uploads/tim/<?php echo $file_dok; ?>" alt="<?php echo $file_dok; ?>" >
                                  <!--   <img src="assets/uploads/no-image-available.png" alt="" id="cimg" class="img-fluid img-thumbnail">-->
                                  </div> 
                            </div>
                          </div> 
                     </div> 
                   </div>     
                </div>  
            </div>
            </div>   
		<div class="col-md-12">
        <?php if($_SESSION['login_jabatan'] == 206): ?> 
            
<?php if($approve1==1 || $approve1==2) : ?> 
							<!--	<div class="info-box" >
									<span class="info-box-icon bg-olive float-right">  
									<i class="fa fa-check"></i>  
								</div>  
									<div class="info-box" > note :  <?php echo $description1; ?> 
									</div>  -->
									<div class="container">
										<div class="card">
											<div class="row g-0">
												<div class="col-sm-4">
													<?php if($approve1==1): ?>
													<img src="assets/img/approved.png" class="h-100 card-img" alt="..." >
													<?php else : ?>
													<img src="assets/img/rejected.png" class="h-100 card-img" alt="..." >
													<?php endif; ?>
												</div>
												<div class="col-sm-4">
													<div class="card-body">
														<h5 class="card-title">
															Note :
														</h5>
														<p class="card-text">
														<?php echo $description1; ?></p>
														<span class="badge rounded-pill bg-dark"><?php echo $date_approve1;?></span>
													</div> 
												</div>
											</div>
										</div>
									</div>  

							<?php else : ?>  
						
<div class="col-md-12">
        <div class="row"> 
            <div class="col-12 col-sm-8 col-md-12"> 
             <div class="info-box"  style="text-align: right; background-color:#ebf2df;" > 
                <div class="info-box-content">   
											<table>
												<th>                                                 
									<div id="feedback">  
											<button type="button" class="btn btn-info bg-gradient-info"
											data-toggle="modal" data-target="#feedback-modal"><i class="fa fa-fw fa-check"></i>&nbsp;&nbsp;Approved</button></div>
												<div id="feedback-modal" class="modal fade" role="dialog">
													<div class="modal-dialog">	 
														<div class="modal-content">				
																<div class="modal-header" 	style="text-align: right; background-color:#ebf2df;"> 
        												  <h5 class="modal-title"><span for="" class="input-group">Approved Team</span></h5>&nbsp;&nbsp;<span aria-hidden="true"><i class="fas fa-address-card"></i></span>
														</div>  
													<div class="modal-body">
														<form class="feedback" name="feedback">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
															<input   type="text" name="management_id" class="form-control"  readonly value="<?php echo ucwords($management_id) ?>" hidden>
															
															<span for="" class="input-group">Team Name </span>
															<input type="text" name="user_teams" class="form-control" readonly value="<?php echo isset($teams_name) ? $teams_name : '' ?>">
															 
															<span for="" class="input-group">Manager Name </span>
															<?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$facilitator_id'"); 
																while($row1= $qry1->fetch_assoc()): ?> 
															<input type="text" class="form-control" name="manager_id" id="manager_id" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required" readonly>
															<?php endwhile; ?>   
															<span for="" class="input-group">Note</span>			
															<textarea name="description" class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
														</form>
													</div>			
													<div class="modal-footer">
														<button class="btn btn-info" id="submit1" onClick="myFunction()"><i class="fa fa-fw fa-check"></i>Approve</button>
														<a href="#" class="btn" data-dismiss="modal">Close</a>
													</div>
												</div>
											</div>
										</div>  
									</div> 
							</th><!-- <th>             
									<div id="feedback2"> 
									<button type="button" class="btn btn-info bg-gradient-danger"
									data-toggle="modal" data-target="#feedback2-modal"><i class="fa fa-fw fa-times"></i>&nbsp;&nbsp;Reject</button></div>
										<div id="feedback2-modal" class="modal fade" role="dialog">
											<div class="modal-dialog">
												<div class="modal-content">				
														<div class="modal-header modal-header-danger">
														 	<h5 class="modal-title">Reject Team</h5>&nbsp;&nbsp;<span aria-hidden="true"><i class="fas fa-user-slash"></i></span>
														</div> 
													<div class="modal-body">
														<form class="feedback2" name="feedback2">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               
															<input   type="text" name="management_id" class="form-control"  readonly value="<?php echo ucwords($management_id) ?>" hidden>
															<strong>Team Name</strong>
															<br />
															<input type="text" name="user_teams" class="form-control" readonly value="<?php echo isset($teams_name) ? $teams_name : '' ?>">
															<br /><br /><strong>Manager</strong><br />
															<input type="text" name="manager_id" class="form-control" readonly value="<?php echo isset($employee_name) ? $employee_name : '' ?>">
															<br /><br /><strong>Note </strong><br />					
															<textarea name="description" class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
														</form>
													</div>			
													<div class="modal-footer">
														<button class="btn btn-danger" id="submit2" onClick="myFunction()"><i class="fa fa-fw fa-times"></i>Reject</button>
														<a href="#" class="btn" data-dismiss="modal">Close</a>
													</div>
												</div>
											</div>
										</div> </th>-->
									</table>
								</div> 
							</div>  
							<?php endif; ?>
						</div>  
            <?php endif; ?>
        </div> 
        <?php endwhile; ?>  
</div>    


<script>
  function myFunction() {
  //  window.location.href="http://localhost/buninjo_innovation/index_mng.php?page=team_list";
	window.location.href="http://localhost/buninjo_innovation/index_mng.php?page=team_approved&teams=<?php echo $teams ?>&id="<?php echo $id ?>;
  }
 </script> 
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
			url: "update_approve.php",
			data: $('form.feedback').serialize(),
			success: function(message){
				$("#feedback").html(message)
				$("#feedback-modal").modal('hide'); 
				setTimeout(function(){
						location.href = 'index_mng.php?page=team_approved&id=<?php echo $id; ?>'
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
			url: "update_reject.php",
			data: $('form.feedback2').serialize(),
			success: function(message){
				$("#feedback2").html(message)
				$("#feedback2-modal").modal('hide'); 
				setTimeout(function(){
						location.href = 'index_mng.php?page=team_approved&id=<?php echo $id; ?>'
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
			url: "update_approve2.php",
			data: $('form.feedback3').serialize(),
			success: function(message){
				$("#feedback3").html(message)
				$("#feedback3-modal").modal('hide'); 
				setTimeout(function(){
						location.href = 'index_mng.php?page=team_approved&id=<?php echo $id; ?>'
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
			url: "update_reject2.php",
			data: $('form.feedback4').serialize(),
			success: function(message){
				$("#feedback4").html(message)
				$("#feedback4-modal").modal('hide'); 
				setTimeout(function(){
						location.href = 'index_mng.php?page=team_approved&id=<?php echo $id; ?>'
					},2000)
			},
			error: function(){
				alert("Error");
			}
		});
	});	
});
</script>