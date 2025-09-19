<?php 
if(!isset($conn)){ include 'db_connect.php'; } ?>
<?php
  
 $teams=$_GET['teams_id'];  
    $qryx = $conn->query("SELECT *  FROM team_list a 
                        left join m_dept b on a.dept_id=b.dept_id   
                        LEFT JOIN company e ON e.company_id=a.company_id  
                        WHERE  a.teams_id =  '$teams' 
                        GROUP By a.teams_id
                        ORDER BY a.id ASC");  
            while($raw= $qryx->fetch_assoc()):  
            $teams_id=$raw['teams_id'];
            $teams_name=$raw['teams_name'];
            $company_id=$raw['company_id'];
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
    ?>
<style>
	label span { color: grey; }
  .card  {
    border: 2px solid #3E7DC0; font-size: 0.9em; 
    
} 
.select2 {
width:50%!important;
}
.danger {
  color: #1738cf;
  padding: 8px; font-size: 0.9em; 
}

.danger-butt {background-color: #fab948; font-size: 0.9em; }
.danger {background-color: #6fa1e3;  font-size: 0.9em; } /* Red */ 
	</style>

<style>
table .w-10 { width:10%; }
table .w-30 { width:30%; }
	</style> 
   
  
  
<style> 
.myDivClass {
  background-color: #FF0000;
}

span.mySpanClass {
  background-color: #59a0e3;
  .card  {
    border: 2px solid #3E7DC0; font-size: 0.9em;  
    } 
} 
.input-group-prepend {
  width : 45%; /*adjust as needed*/
}

.input-group-prepend label {
  width: 100%;
  overflow: hidden;
}
.input-group-addon {
    min-width:300px;// if you want width please write here //
    text-align:left;
}
</style>
 
<style>  
card-img {  
text-align: center; 
max-width: 100%;  
height: auto;  
border: 2px solid #3E7DC0;
font-size: 0.9em; 
}  

</style>
        <?php 
        $teams = $conn->query("SELECT * FROM company WHERE company_id='".$company_id."'");
        while($rbw= $teams->fetch_assoc()):
        $company_sub_name=$rbw['company_sub_name'];
        ?>
			<h5><label type="text" id="company_id" name="company_id"><span><?php echo $company_sub_name ?></span></label></h5>
			<?php endwhile; ?>	
 
<div class="col-lg-12">
	<div class="row">
		<div class="col-md-12">
           <div class="card card-grey">
            
              <div class="card-header bg-warning">
                    <div class="input-group mb-2 row">
                    <i class="fas fa-cubes"></i>&nbsp;&nbsp;&nbsp;&nbsp;<b>View Team Register</b>  
                    </div>
              </div><!-- --> 
         <div class="card-body">  
            <div id="msg"></div> 
            <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">  
            <input type="hidden" id="company_id"  name="company_id" value="<?php echo isset($company_id) ? $company_id : '' ?>"> 
          
           
            <div class="container">
              <div class="row">
                    <div class="col-sm-6"> 
                       <div class="form-group">
                         <div class="input-group mb-3">
                            <div class="input-group-prepend">
                               <span for="" class="mySpanClass input-group-addon danger">Team Name</span>
                            </div>  
                             <input type="text" class="form-control col-6" name="teams_name" id="teams_name" value="<?php echo $teams_name;?>" readonly>
                         </div>
                      </div>   
                    <div class="form-group">
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                              <span for="" class="mySpanClass input-group-addon danger">Slogan Team</span>
                            </div>  
                            <textarea type="text" rows="8" cols="8" class="form-control" name="slogan_teams" id="slogan_teams" value="<?php echo $slogan_teams;?>" readonly><?php echo $slogan_teams; ?></textarea>
                        </div>  
                     </div> 
                    <div class="form-group">
                      <div class="input-group mb-3">
                          <div class="input-group-prepend">
                            <span for="" class="mySpanClass input-group-addon danger">Departemen</span> 
                           </div> 
                              <select class="form-control col-6" name="dept_id" id="dept_id" readonly > 
                                <?php 
                                $teams = $conn->query("SELECT * FROM m_dept");
                                while($row= $teams->fetch_assoc()):
                                ?>
                                <option   class="teams<?php echo $row['dept_id'] ?>"  role="<?php echo $row['dept_id']; ?>" value="<?php echo $row['dept_id'] ?>" <?php echo isset($dept_id) && in_array($row['dept_id'],explode(',',$dept_id)) ? "selected" : '' ?>><?php echo ucwords($row['dept_name']) ?></option>
                                <?php endwhile; ?>
                              </select> 
                       </div>  
                    </div> 
                    <div class="form-group">
                       <div class="input-group mb-3">
                            <div class="input-group-prepend">
                            <span for="" class="mySpanClass input-group-addon danger">Team Facilitator</span> 
                            </div> 
                            <select class="form-control col-6" name="facilitator_id" id="facilitator_id" readonly> 
                              <?php 
                              $fac = $conn->query("SELECT * FROM employee ");
                              while($rsw= $fac->fetch_assoc()): 
                              ?>
                              <option   class="fac<?php echo $rsw['employee_id'] ?>"  role="<?php echo $rsw['employee_id']; ?>" value="<?php echo $rsw['employee_id'] ?>" <?php echo isset($facilitator_id) && in_array($rsw['employee_id'],explode(',',$facilitator_id)) ? "selected" : '' ?>><?php echo ucwords($rsw['employee_name']) ?></option>
                              <?php endwhile; ?>
                            </select>
                        </div> 
                    </div>  
                    <div class="form-group">
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span for="" class="mySpanClass input-group-addon danger">Team Leader</span>
                            </div> 
                            <select class="form-control col-6" name="leader_id" id="leader_id" readonly> 
                              <?php 
                              $lead = $conn->query("SELECT * FROM employee");
                              while($rzw= $lead->fetch_assoc()):
                              ?>
                              <option   class="lead<?php echo $rzw['employee_id'] ?>"  role="<?php echo $rzw['employee_id']; ?>" value="<?php echo $rzw['employee_id'] ?>" <?php echo isset($leader_id) && in_array($rzw['employee_id'],explode(',',$leader_id)) ? "selected" : '' ?>><?php echo ucwords($rzw['employee_name']) ?></option>
                              <?php endwhile; ?>
                            </select>
                        </div> 
                    </div>  
                    <div class="form-group">
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                              <span for="" class="mySpanClass input-group-addon danger">Team Secretary</span>
                            </div>  
                                <select class="form-control col-6" name="secretary_id" id="secretary_id" readonly > 
                                  <?php 
                                  $sec = $conn->query("SELECT * FROM employee");
                                  while($rnw= $sec->fetch_assoc()):
                                  ?>
                              <option   class="sec<?php echo $rnw['employee_id'] ?>"  role="<?php echo $rnw['employee_id']; ?>" value="<?php echo $rnw['employee_id'] ?>" <?php echo isset($secretary_id) && in_array($rnw['employee_id'],explode(',',$secretary_id)) ? "selected" : '' ?>><?php echo ucwords($rnw['employee_name']) ?></option>
                                <?php endwhile; ?>
                                </select>
                              </div>
                        </div>  
                           <div class="form-group">
                              <div class="input-group mb-3">
                                 <div class="input-group-prepend">
                                        <span for="" class="mySpanClass input-group-addon danger">Team Member</span>  
                                  </div>  
                                    <select class="form-control col-8" type="select" id="teams_member" name="teams_member" readonly>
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
                        <div class="col-md-6"> 
                          <div class="form-group">
                              <div class="input-group mb-3">
                                  <div class="input-group-prepend">
                                    <span for="" class="mySpanClass input-group-addon danger">Team Foto</span>
                                  </div>   
                                  <div class="custom-file">
                                      <input type="text" class="form-control col-8" id="customFile" name="img" onchange="displayImg(this,$(this))" readonly>
                                      <label class="custom-file-label" for="customFile">Choose file</label>
                                  </div>
                             </div> 
                         </div>  
                          <div class="col-md-6"> 
                            <div class="form-group">
                                    <div class="form-group d-flex justify-content-center align-items-center">
                                    <img  class="card-img" src="assets/uploads/tim/<?php echo $file_dok; ?>" alt="Avatar" id="cimg"  name="cimg" class="img-fluid img-thumbnail" >
                                    <!--   <img src="assets/uploads/no-image-available.png" alt="" id="cimg" class="img-fluid img-thumbnail">-->
    
                                  </div>
                              </div>
                          </div> 
                        </div> 
                      </div>  
                    </div>  
                <!--<div class="d-flex w-100 justify-content-center align-items-center">  
                <input type="submit" name="submit" class="btn btn-info  bg-gradient-primary mx-2"  value="Register">
    	          </div>--> 
          </div>
        </div>
        </div> 
      </div>

        <div class="row">    
            <div class="col-md-12">    
            <div class="container-fluid"> 
              <div class="col-md-12"> 
                      <div class="form-group">
                        <div class="card"> 
                            <div class="col-md-12">
                                <div class="card-header"> 
                                  <span> Approved:<b>  <?php  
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
                                <?php if($approve1!=0):  ?>
                                <div class="container">
                                  <div class="row g-0">
                                    <div class="col-sm-6"> 
                                        <img src="assets/img/approved.png" class="h-50 card-img" alt="..." > 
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
                                  <div class="info-box">
                                      <div class="overlay dark">
                                      <i class="fas fa-2x fa-sync-alt fa-spin"></i>
                                      </div>
                                  </div>
                                  <center>
                                  <span class="badge rounded-pill bg-warning">Wait Approved</span>  
                                   <p class="card-text"><?php echo $description1; ?></p> 
                             
                                  </br>  
                                  <div id="feedback"> 
                                    <button type="button" class="btn btn-info bg-gradient-info"
                                    data-toggle="modal" data-target="#feedback-modal"><i class="fa fa-plus"></i>&nbsp;&nbsp;Approved
                                    </button> 
                                   </div>   </center>
                                </br>
                              <?php endif; ?>
                            </div>
                        </div> 
                    </div>
                  </div>  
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
		height: 25vh;
		width: 25vh;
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