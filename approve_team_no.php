<?php  
include 'db_connect.php';  
 ?>
 <div class="container-fluid infoContainer"> 
        <div class="row flex-nowrap">
          <div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0  rgba(185,246,202,1.0)"  style="background-color:#ebfff0;">
            <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-2 text-white  ">
                <a href="#" class="d-flex align-items-center pb-3 mb-md-0 me-md-auto text-black text-decoration-none ">
                <b><span class="fs-5 d-none d-sm-inline">Team Register</span></b>
                              </a>
              <div class="icons text-center"> 
                <a ref="#" class="d-flex align-items-center pb-3 mb-md-0 me-md-auto text-black text-decoration-none"><i class="bi-microsoft-teams"  style="font-size:5rem"></i></a>
                </div>    
                 <ul class="nav nav-pills red flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start" id="menu">
                    <li>
                        <a href="./index_mng.php?page=team_list&pages=7" class="nav-link align-middle px-0">
                            <i class="fs-4 bi-check-circle"></i> <span class="ms-1 d-none d-sm-inline">Team Registered</span>
                        </a>
                    </li>  
                </ul> 
            </div>
        </div>
        <div class="col-10" style="text-align: justify;"> 
      <div class="header-wrapper "> 
      <div id="header_left" class="card">
        <div class="content"> 
          <?php  
      $teams=$_GET['teams_id'];   
      $id=$_GET['emp_id'];   
     $qryx = $conn->query("SELECT *  FROM team_list a 
                         left join m_dept b on a.dept_id=b.dept_id   
                         LEFT JOIN company e ON e.company_id=a.company_id 
                         WHERE  a.teams_id =  '$teams' 
                         GROUP By a.teams_id
                         ORDER BY a.id ASC");  
             while($raw= $qryx->fetch_assoc()):  
             $teams_id=$raw['teams_id'];
             $teams_name=$raw['teams_name'];
             $slogan_teams=$raw['slogan_teams'];
             $dept_name=$raw['dept_name']; 
             $dept_id=$raw['dept_id']; 
             $facilitator_id=$raw['facilitator_id']; 
             $leader_id=$raw['leader_id']; 
             $secretary_id=$raw['secretary_id']; 
             $file_dok=$raw['file_dok'];  
             $description1=$raw['description1']; 
             $date_approve1=$raw['date_approve1']; 
             $approve1=$raw['approve1']; 

             
            $teams_member=$raw['teams_member'];
            $arrteams_member=array_map('strval', explode(',', $teams_member));
            $array = implode(",",$arrteams_member);
     ?> 
 
    <div class="container">
        <div class="slideshow-container">
          <div class="mySlides">   
            <div class="container-fluid">
              <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">   
                <div class="col-md-12">
                    <div class="row">   
                        <div class="container-fluid">
                          <br>
                          <div class="col-md-2 float-left">
                              <a  href="./index_mng.php?page=edit_team&teams=<?php echo $teams_id; ?>&id=<?php echo $id; ?>&pages=6" data-id="<?php echo $id; ?>"> <button type="button" class="btn btn-success bg-gradient-success"><i class="fa fa-edit"></i> Edit  </button> </a>
                            </div>  

                            <div class="col-md-2 float-right">  
                            <?php if($_SESSION['login_jabatan'] == 206 && $approve1!=0):  ?>
                                <div class="container">
                                  <div class="row g-0">
                                    <div class="col-sm-6"> 
                                        <img src="assets/img/approved.png" alt="..." > 
                                    </div>
                                    <div class="col-sm-6">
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
                                   
                                  <div id="feedback"> 
                                    <button type="button" class="btn btn-info bg-gradient-info"
                                    data-toggle="modal" data-target="#feedback-modal"><i class="fa fa-plus"></i>&nbsp;&nbsp;Approved
                                    </button> 
                                   </div>  
                                </br>
                              <?php endif; ?>
                              </div>   

                      </div>      
                    </div>  
               
                  <div class="row row-cols-1 row-cols-lg-2 g-4"> 
                      <div class="col">
                        <div class="container-fluid" style="background-color:#ebf2df;"> 
                          <div class="col-sm-12"> 
                            <div class="input-group-prepend">
                               <span for="" class="input-group-text mytext">Team Name</span> 
                             <input type="text" class="form-control" name="teams_name" id="teams_name" value="<?php echo $teams_name;?>" readonly>
                         </div>
                      </div>   
                      <div class="col-sm-12"> 
                            <div class="input-group-prepend">
                              <span for="" class="input-group-text mytext">Slogan Team</span> 
                            <textarea type="text" rows="3"  class="form-control" name="slogan_teams" id="slogan_teams" value="<?php echo $slogan_teams;?>" readonly><?php echo $slogan_teams; ?></textarea>
                        </div>  
                     </div> 
                      <br>  
                     <div class="col-sm-12"> 
                          <div class="input-group-prepend">
                            <span for="" class="input-group-text mytext">Departemen</span>  
                              <select class="form-control" name="dept_id" id="dept_id" readonly > 
                                <?php 
                                $teams = $conn->query("SELECT * FROM m_dept");
                                while($row= $teams->fetch_assoc()):
                                ?>
                                <option   class="teams<?php echo $row['dept_id'] ?>"  role="<?php echo $row['dept_id']; ?>" value="<?php echo $row['dept_id'] ?>" <?php echo isset($dept_id) && in_array($row['dept_id'],explode(',',$dept_id)) ? "selected" : '' ?>><?php echo ucwords($row['dept_name']) ?></option>
                                <?php endwhile; ?>
                              </select> 
                       </div>  
                    </div> 
                    <div class="col-sm-12"> 
                            <div class="input-group-prepend">
                            <span for="" class="input-group-text mytext">Team Facilitator</span>  
                            <select class="form-control" name="facilitator_id" id="facilitator_id" readonly> 
                              <?php 
                              $fac = $conn->query("SELECT * FROM employee ");
                              while($rsw= $fac->fetch_assoc()): 
                              ?>
                              <option   class="fac<?php echo $rsw['employee_id'] ?>"  role="<?php echo $rsw['employee_id']; ?>" value="<?php echo $rsw['employee_id'] ?>" <?php echo isset($facilitator_id) && in_array($rsw['employee_id'],explode(',',$facilitator_id)) ? "selected" : '' ?>><?php echo ucwords($rsw['employee_name']) ?></option>
                              <?php endwhile; ?>
                            </select>
                        </div> 
                    </div>  
                    <div class="col-sm-12"> 
                            <div class="input-group-prepend">
                                <span for="" class="input-group-text mytext">Team Leader</span> 
                            <select class="form-control" name="leader_id" id="leader_id" readonly> 
                              <?php 
                              $lead = $conn->query("SELECT * FROM employee");
                              while($rzw= $lead->fetch_assoc()):
                              ?>
                              <option   class="lead<?php echo $rzw['employee_id'] ?>"  role="<?php echo $rzw['employee_id']; ?>" value="<?php echo $rzw['employee_id'] ?>" <?php echo isset($leader_id) && in_array($rzw['employee_id'],explode(',',$leader_id)) ? "selected" : '' ?>><?php echo ucwords($rzw['employee_name']) ?></option>
                              <?php endwhile; ?>
                            </select>
                        </div> 
                    </div>  
                    <div class="col-sm-12"> 
                            <div class="input-group-prepend">
                              <span for="" class="input-group-text mytext">Team Secretary</span> 
                                <select class="form-control" name="secretary_id" id="secretary_id" readonly > 
                                  <?php 
                                  $sec = $conn->query("SELECT * FROM employee");
                                  while($rnw= $sec->fetch_assoc()):
                                  ?>
                              <option   class="sec<?php echo $rnw['employee_id'] ?>"  role="<?php echo $rnw['employee_id']; ?>" value="<?php echo $rnw['employee_id'] ?>" <?php echo isset($secretary_id) && in_array($rnw['employee_id'],explode(',',$secretary_id)) ? "selected" : '' ?>><?php echo ucwords($rnw['employee_name']) ?></option>
                                <?php endwhile; ?>
                                </select>
                              </div>
                        </div>  
                       <!-- <div class="col-sm-12"> 
                            <div class="input-group-prepend">
                                <span for="" class="input-group-text mytext">Team Member</span>  
                                  <select class="form-control" type="select" id="teams_member" name="teams_member" readonly>
                                      <?php 
                                    $mem = $conn->query("SELECT * FROM team_list");
                                    while($rkw= $mem->fetch_assoc()):
                                    ?>
                                          <option   class="mem<?php echo $rkw['teams_member'] ?>"  role="<?php echo $rkw['teams_member']; ?>" value="<?php echo $rkw['teams_member'] ?>" <?php echo isset($teams_id) && in_array($rkw['teams_member'],explode(',',$teams_id)) ? "selected" : '' ?>><?php echo ucwords($rkw['teams_member']) ?></option>
                                  <?php endwhile; ?>    
                                  </select>  
                               </div>  
                          </div>   
                       </div>  
                      </div> -->
                      <div class="col-sm-12">
                              <div class="input-group-prepend"> 
                                  <span for="" class="input-group-text mytext" style="text-align: right; background-color:#ebf2df;">Member</span>  
                                
                                    <?php $hasil = str_replace(","," ",$teams_member); ?>
                                    <select type="select" name="teams_member[]" class="form-control form-control-sm select2 select2-offscreen" data-live-search="true" disabled multiple required>
                                   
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
                                </div>    
                            </div>    

                     <br>  
                       </div>  
                        <div class="col-md-6"> 
                          <div class="form-group">
                              <div class="input-group mb-3">
                                  <div class="input-group-prepend">
                                    <span for="" class="input-group-text mytext">Team Foto</span>
                                  </div>   
                                  <!-- <div class="custom-file">
                                      <input type="text" class="form-control col-8" id="customFile" name="img" onchange="displayImg(this,$(this))" readonly>
                                      <label class="custom-file-label" for="customFile">Choose file</label>
                                  </div>-->
                             </div> 
                    <div class="col"> 
                      <div class="input-group-prepend" style="background-color:#ebf2df;">
                            <div class="carousel-inner">
                                <div class="carousel-item active"> 
                                        <div class="form-group d-flex justify-content-center align-items-center">
                                      <img  width="880" height="520"  class="rounded mx-auto d-block img-fluid img-thumbnail" src="assets/uploads/tim/<?php echo $file_dok; ?>" alt="<?php echo $file_dok; ?>" >
                                      </div>
                                  </div>
                               </div>
                             </div>  
                         </div>  
           <!--  <div class="row">     
                 <div class="container-fluid"> 
                   <div class="col-md-6"> 
                      <div class="form-group">
                        <div class="card"  style="width: 38rem;">  
                                <div class="card-header"> 
                                  <span> Approved : <b> 
                                    <?php  
                                      $facs = $conn->query("SELECT * FROM  team_list c 
                                      LEFT JOIN employee d ON d.employee_id=c.facilitator_id
                                      LEFT JOIN company e ON e.company_id=c.company_id
                                      WHERE  c.facilitator_id =  '".$facilitator_id."'");
                                      while($rbw=$facs->fetch_assoc()):
                                        $employee_name=$rbw['employee_name']; 
                                        $employee_id=$rbw['employee_id']; 
                                    ?> 
                                        <span><b> <?php echo $rbw['employee_name']; ?></b></span>   
                                    <?php 
                                      endwhile;  
                                    ?> </b></span>   
                                </div>   
                               <! --f -- >
                            </div>
                        </div> 
                    </div>
                  </div>  
               
          </div> -->
                            </div>
                           </div>  
                          </div> 
                        </div>     
                      </div>  
                    </div>
                  </div>  
                  </div>        
                </div>  
              </div>   
            </div> 
          </div>   
      </div>
  </div>
</div>
      <br>
      <div id="feedback">
                 	<div id="feedback-modal"  tabindex="-1" role="dialog" class="modal fade" role="dialog">
                     <div class="modal-dialog">
                         <div class="modal-content">				
                              <div class="modal-header modal-header-success">
                                <h5 class="modal-title">Approved Team</h5>&nbsp;&nbsp;<span aria-hidden="true"><i class="fas fa-file-signature"></i></span>
                              </div> 
                              <div class="modal-body">  
                                  <form id="myForm" action="approve1_team.php" method="POST">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          
                                      <input type="hidden"  name="teams_id" value="<?php echo isset($teams_id) ? $teams_id : '' ?>"> 
                                      <strong>Teams Name</strong> 
                                      <input type="text" name="teams_name" class="form-control" readonly value="<?php echo isset($teams_name) ? $teams_name : '' ?>">
                                      <br/><strong>Facilitator Name</strong> <?php  
                                                  $facs = $conn->query("SELECT employee_name FROM employee WHERE employee_id =  '".$facilitator_id."'");
                                                  while($rbw=$facs->fetch_assoc()): ?>
                                      <input type="text" name="facilitator_id" class="form-control" readonly value="<?php  echo $rbw['employee_name']; ?>">
                                      <?php endwhile; ?>
                                      <br/><strong>Note</strong> 					
                                      <textarea id="description" name="description"  class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
                                  </div>		 
                                  <div class="modal-footer">
                                    <button type="submit" name="submit1" class="btn btn-success" value="Submit" onClick="myFunction()"><i class="fa fa-fw fa-check"></i>Approve</button>
                                    <a href="#" class="btn" data-dismiss="modal">Close</a>
                                  </div> 
                            </form>	 
                          </div>   
                      </div>  
                  </div>  
              </div>   
						
<?php endwhile; ?>	
<script> 
</script>
<script> 
$('#dept_id').prop('disabled', true);
$('#facilitator_id').prop('disabled', true);
$('#leader_id').prop('disabled', true);
$('#teams_member').prop('disabled', true);
$('#secretary_id').prop('disabled', true);
	</script>
<style>
	img#cimg{
		height: 55vh;
		width: 95vh;
		object-fit: cover; 
		/*border-radius: 100% 100%;*/
	}
</style> 
<script type="text/javascript">  
$(document).ready(function() {
    var table = $('#sortable').DataTable( {
        responsive: true,
        sDom: 'lrtip',
        bPaginate: false,
    } );
 
    new $.fn.dataTable.FixedHeader( table );
} );
</script>
<script>
$(document).ready(function() {
  $('#myForm').submit(function(e) {
    e.preventDefault(); // Prevent form submission

    $.ajax({
      type: 'POST',
      url: 'approve1_team.php',
      data: $(this).serialize(),
      success: function(response) { 
        alert(response);
        $('#feedback-modal').modal('hide'); // Close the modal
        setTimeout(function(){
						location.href = 'index_mng.php?page=approve_team&teams_id=<?php echo $teams_id; ?>'
					},2000)
      }
    });
  });
});
</script>
<script>
  function myFunction() { 
	 window.location.href="http://localhost/buninjo_innovation/index_mng.php?page=approve_team&teams_id="<?php echo $teams_id ?>;
  }
 </script>

<script> /*
$(document).ready(function(){ 	
	$("button#submit1").click(function(){
		$.ajax({
			type: "POST",
			url: "approve1_team.php",
			data: $('form.feedback').serialize(),
			success: function(message){
				$("#feedback").html(message)
				$("#feedback-modal").modal('hide'); 
				 setTimeout(function(){
						location.href = 'index_mng.php?page=approve_team&teams_id=<?php echo $teams_id; ?>'
					},2000) /
			},
			error: function(){
				alert("Error");
			}
		});
	});	
});*/
</script>

<script type="text/javascript"> 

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