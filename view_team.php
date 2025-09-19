<?php 
if(!isset($conn)){ include 'db_connect.php'; } ?>
<?php
 $teams=$_GET['teams'];   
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
            $approve1=$raw['approve1']; 
            $date_approve1=$raw['date_approve1']; 
            $description1=$raw['description1']; 
            
    ?>
<style>
label span { color: grey; }
.card  {
  border: 2px solid #59a0e3; font-size: 0.9em; 
  
} 
.card-pet  {
  border: 2px solid #59a0e3; font-size: 0.9em; 
  
} 
.select2 {
width:50%!important;
}
.danger {
  color: #1738cf;
  padding: 8px; font-size: 0.9em; 
}

.danger-butt {background-color: #59a0e3; font-size: 0.9em; }
.danger {background-color: #59a0e3;  font-size: 0.9em; } /* Red */ 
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
<script>
	/*	$(document).ready(function(e) {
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
			
		});*/
		</script> 
<style> 
.myDivClass {
  background-color: #59a0e3;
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
  
 
<?php 
$teams = $conn->query("SELECT * FROM company WHERE company_id='".$_SESSION['login_company_id']."'");
while($rbw= $teams->fetch_assoc()):
$company_id=$rbw['company_id'];
?>
<h5><label type="text" id="company_id" name="company_id"><span><?php echo $rbw['company_sub_name'] ?></span></label></h5>
<?php endwhile; ?>	
 
<div class="col-lg-12">
	<div class="row">
		<div class="col-md-12">
           <div class="card card-grey">
              <div class="card-header bg-warning">
                    <div class="input-group mb-2 row">
                    <i class="fas fa-cubes"></i>&nbsp;&nbsp;&nbsp;&nbsp;<b>View Team Register</b>  
                    </div> 
                   
                    <div class="card-tools">
                    <a class="btn btn-block btn-sm btn-info btn-flat border-primary" href="./index_mng.php?page=team_approved&teams=<?php echo $raw['teams_id'] ?>&id=<?php echo $raw['id'] ?>" data-id="<?php echo $raw['id'] ?>""><i class="fa fa-plus"></i> Approved Team</a>
                    </div>	
              </div><!-- -->
         <div class="card-body">  
            <div id="msg"></div> 
            <form id="form" action="save_teams.php" method="POST"  id="manage-team"  enctype="multipart/form-data"> 
            <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>"> 
            <input type="hidden" id="user_id"  name="user_id" value="<?php echo isset($_SESSION['login_id'])?>"> 
           <input type="hidden" id="company_id"  name="company_id" value="<?php echo isset($company_id) ? $company_id : '' ?>"> 
          
           <div class="container">
              <div class="row">
                <div class="col-sm-6"> 
                    <div class="form-group">  
                      <div class="input-group mb-3">
                        <div class="input-group-prepend">
                          <span class="mySpanClass input-group-addon danger" id="basic-addon3">Team Name</span>
                        </div>
                      <input type="text" class="form-control" id="basic-url" aria-describedby="basic-addon3" value="<?php echo $teams_name;?>" readonly>
                      </div> 
                    </div>   
                    <div class="form-group">
                      <div class="input-group mb-3">
                        <div class="input-group-prepend">
                      <span class="mySpanClass input-group-addon danger">Slogan Team</span>  
                      </div>
                      <textarea type="text" class="form-control" name="slogan_teams" id="slogan_teams" value="<?php echo $slogan_teams;?>" readonly required="required"><?php echo $slogan_teams; ?></textarea>
                    </div>  
                  <div class="form-group">
                    <div class="input-group mb-3">
                      <div class="input-group-prepend">
                          <span for=""  class="mySpanClass input-group-addon danger">Departemen</span> 
                      </div>
                          <select class="btn btn-outline-secondary dropdown-toggle" name="dept_id" id="dept_id" > 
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
                          <span  for="" class="mySpanClass input-group-addon danger">Team Facilitator</span> 
                        </div> 
                          <select class="btn btn-outline-secondary dropdown-toggle" name="facilitator_id" id="facilitator_id" readonly > 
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
                              <span for="" class="mySpanClass input-group danger">Team Leader</span>
                            </div> 
                            <select class="btn btn-outline-secondary dropdown-toggle" name="leader_id" id="leader_id" readonly> 
                              <?php 
                              $lead = $conn->query("SELECT * FROM employee");
                              while($rzw= $lead->fetch_assoc()):
                              ?>
                              <option   class="lead<?php echo $rzw['employee_id'] ?>"  role="<?php echo $rzw['employee_id']; ?>" value="<?php echo $rzw['employee_id'] ?>" <?php echo isset($leader_id) && in_array($rzw['employee_id'],explode(',',$leader_id)) ? "selected" : '' ?>><?php echo ucwords($rzw['employee_name']) ?></option>
                              <?php endwhile; ?>
                            </select>
                        </div> 
                    </div>
                 <!--   <div class="form-group">
                    <div class="input-group mb-4 row">
                      <label for="" class="form-control col-6 danger">Team Leader</label>
                        <select class="form-control col-6" name="leader_id" id="leader_id" readonly> 
                          <?php 
                          $lead = $conn->query("SELECT * FROM employee");
                          while($rzw= $lead->fetch_assoc()):
                          ?>
                          <option   class="lead<?php echo $rzw['employee_id'] ?>"  role="<?php echo $rzw['employee_id']; ?>" value="<?php echo $rzw['employee_id'] ?>" <?php echo isset($leader_id) && in_array($rzw['employee_id'],explode(',',$leader_id)) ? "selected" : '' ?>><?php echo ucwords($rzw['employee_name']) ?></option>
                          <?php endwhile; ?>
                        </select>
                    </div> 
                  </div> -->
                    <div class="form-group">
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                              <span for="" class="mySpanClass input-group danger">Team Secretary</span>
                            </div>
                                <select class="btn btn-outline-secondary dropdown-toggle" name="secretary_id" id="secretary_id" readonly > 
                                  <?php 
                                  $sec = $conn->query("SELECT * FROM employee");
                                  while($rnw= $sec->fetch_assoc()):
                                  ?>
                                    <option   class="sec<?php echo $rnw['employee_id'] ?>"  role="<?php echo $rnw['employee_id']; ?>" value="<?php echo $rnw['employee_id'] ?>" <?php echo isset($secretary_id) && in_array($rnw['employee_id'],explode(',',$secretary_id)) ? "selected" : '' ?>><?php echo ucwords($rnw['employee_name']) ?></option>
                                      <?php endwhile; ?>
                                </select>
                        </div>
                   </div>  
                </div>  
                  </div>  
                <div class="col">    
                    <div class="col-md-12"> 
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend"> 
                                    <span for="" class="mySpanClass input-group-addon danger">Team Member</span>  
                                   </div>   
                                <select class="btn btn-outline-secondary dropdown-toggle" type="select" id="teams_member" name="teams_member">
                                        <?php 
                                      $mem = $conn->query("SELECT * FROM team_list");
                                      while($rkw= $mem->fetch_assoc()):
                                      ?>
                                            <option   class="mem<?php echo $rkw['teams_member'] ?>"  role="<?php echo $rkw['teams_member']; ?>" value="<?php echo $rkw['teams_member'] ?>" <?php echo isset($teams_id) && in_array($rkw['teams_member'],explode(',',$teams_id)) ? "selected" : '' ?>><?php echo ucwords($rkw['teams_member']) ?></option>
                                    <?php endwhile; ?>    
                                    </select>  
                                </div>  
                        </div>  
                          <div class="form-group">
                              <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                      <span class="mySpanClass input-group-addon danger">Team Foto</span>
                                    </div>  
                                    <div class="custom-file">
                                        <input type="text" class="form-control col-6" id="customFile" name="img" onchange="displayImg(this,$(this))">
                                        <label class="custom-file-label" for="customFile">Choose file</label>
                                    </div>
                              </div>   
                            <div class="form-group">   
                                  <div class="input-group mb-6 row">  
                                    <img class="card-img" src="assets/uploads/tim/<?php echo $file_dok; ?>" alt="<?php echo $file_dok; ?>" >
                                  <!--   <img src="assets/uploads/no-image-available.png" alt="" id="cimg" class="img-fluid img-thumbnail">-->
                                  </div> 
                            </div>
                          </div> 
                     </div> 
                   </div>     
        </div> 
      </div>
    </div>
         <div class="card-pet">  
           <div class="container">
              <div class="row">
                <div class="col-sm-8"> 
                               Approved by :  
                              <?php  
                                $facs = $conn->query("SELECT * FROM  team_list c 
                                LEFT JOIN employee d ON d.employee_id=c.facilitator_id
                                LEFT JOIN company e ON e.company_id=c.company_id 
                                WHERE  c.facilitator_id ='".$facilitator_id."' and c.teams_id='".$teams_id."'");
                                while($rbw=$facs->fetch_assoc()):
                                  $employee_name=$rbw['employee_name']; 
                                  $employee_id=$rbw['employee_id']; 
                              ?> 
                              <b> <?php echo $rbw['employee_name']; ?></b> 
                              <?php 
                                endwhile;  
                              ?>  
                              </div> 
                        </div>   
                    </div>   
                                <?php if($approve1!=0):  ?>
                                <div class="container">
                                  <div class="row g-0">
                                    <div class="col-sm-3"> 
                                        <img src="assets/img/approved.png" class="h-30 card-img" alt="..." > 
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
                   <?php endwhile; ?>	
 
            </form> 
                            </div>
                        </div>  
                  </div>   
          </div>
        </div>
  </div>
</div>
<script> 
</script>
<script>
$(document).ready(function(){
$("#dept_id").select2();
}); 
$(document).ready(function() {
$("#facilitator_id").select2();
}); 
$(document).ready(function() {
$("#leader_id").select2();
}); 
$(document).ready(function() {
$("#secretary_id").select2();
}); 
$(document).ready(function() {
$("#teams_member").select2();
});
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
		height: 15vh;
		width: 12vh;
		/*object-fit: cover; 
		border-radius: 100% 100%;*/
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
	$('#manage-team').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_team',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast('Team successfully saved',"success");
					setTimeout(function(){
						location.href = 'index.php?page=team_list'
					},2000)
				}
			}
		})
	})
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