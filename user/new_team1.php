<?php 
if(!isset($conn)){ include 'db_connect.php'; } ?>
<?php
$pages=3;
?>
<style>   
.container {
  position: relative;
  background: #ebf2df;
} 
select{
  width:100%
} 
.mytext {
  width: 100px;
  border: 0;
  background: #ebf2df;
}
span {
  display: inline-block;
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
             <?php if($_SESSION['login_jabatan'] == 206): ?>
             <!-- <div class="card-header" style="background-color:MediumSeaGreen; color: black !important">
                    <div class="input-group mb-2 row">
               <i class="fas fa-cubes"></i>&nbsp;&nbsp;&nbsp;&nbsp;<b>Team Register :</b> 
              </div>-->
            </div>
            <?php endif; ?> 

<div class="container">
    <div class="slideshow-container"> 
        <div class="container-fluid">
        <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">   
        <div class="col-md-12">
            <div class="row"> 
            <div class="card card-grey"> 
                    <div class="card-tools">
                     </div> 
              </div> 
              <div class="col-12 col-sm-8 col-md-12">    		
                <div class="info-box"  style="background-color:#ebf2df;" > 
                   <div class="info-box-content">  
                    <form id="form" action="save_teams.php" method="POST"  id="manage-team"  enctype="multipart/form-data"> 
                        <div class="input-group input-group-sm mb-3"> 
                            <div class="input-group-prepend">
                                 <span class="input-group-text mytext" id="basic-addon3">Team Name</span>
                             </div>
                                 <input type="text" class="form-control myinput" name="teams_name" id="teams_name"  aria-describedby="basic-addon3" value="<?php echo isset($teams_name) ? $teams_name : '' ?>">
                         </div>   
                        <div class="input-group input-group-sm mb-3"> 
                            <div class="input-group-prepend">
                                 <span class="input-group-text mytext">Slogan Team</span>  
                            </div>
                                <textarea type="text" class="form-control" name="slogan_teams" id="slogan_teams" value="<?php echo isset($slogan_teams) ? $slogan_teams : '' ?>  required="required"></textarea>
                         </div>   
                        <div class="input-group input-group-sm mb-3">
                            <div class="input-group-prepend">
                                <span for=""  class="input-group-text mytext">Departemen</span> 
                            </div>
                            <select class="form-control " name="dept_id" id="dept_id" >
                                <option>- Choose Departemen- </option>
                                <?php 
                                $teams = $conn->query("SELECT * FROM m_dept");
                                while($row= $teams->fetch_assoc()):
                                ?>
                                <option   class="teams<?php echo $row['dept_id'] ?>"  aria-describedby="basic-addon3" role="<?php echo $row['dept_id']; ?>" value="<?php echo $row['dept_id'] ?>" <?php echo isset($dept_id) && in_array($row['dept_id'],explode(',',$dept_id)) ? "selected" : '' ?>><?php echo $row['dept_name'] ?></option>
                                <?php endwhile; ?>
                            </select>  
                        </div>   
                         <div class="input-group input-group-sm mb-3">
                            <div class="input-group-prepend">
                                <span  for="" class="input-group-text mytext">Facilitator</span> 
                            </div> 
                            <select class="form-control" name="facilitator_id" id="facilitator_id" >
                                    <option>- Choose Facilitator-</option>
                                    <?php 
                                    $teams = $conn->query("SELECT * FROM employee");
                                    while($row= $teams->fetch_assoc()):
                                    ?>
                                    <option   class="teams<?php echo $row['employee_id'] ?>"  aria-describedby="basic-addon3" role="<?php echo $row['employee_id']; ?>" value="<?php echo $row['employee_id'] ?>" <?php echo isset($employee_id) && in_array($row['employee_id'],explode(',',$employee_id)) ? "selected" : '' ?>><?php echo ucwords($row['employee_name']) ?></option>
                                    <?php endwhile; ?>
                                </select>
                          </div>   
                          <div class="input-group input-group-sm mb-3">
                            <div class="input-group-prepend"> 
                              <span for="" class="input-group-text mytext">Leader</span>
                            </div> 
                            <select class="form-control" name="leader_id" id="leader_id" >
                                <option>- Choose Leader-</option>
                                <?php 
                                $teams = $conn->query("SELECT * FROM employee");
                                while($row= $teams->fetch_assoc()):
                                ?>
                                <option   class="teams<?php echo $row['employee_id'] ?>"  role="<?php echo $row['employee_id']; ?>" value="<?php echo $row['employee_id'] ?>" <?php echo isset($employee_id) && in_array($row['employee_id'],explode(',',$employee_id)) ? "selected" : '' ?>><?php echo ucwords($row['employee_name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                         </div>  
                         <div class="input-group input-group-sm mb-3">
                            <div class="input-group-prepend"> 
                              <span for="" class="input-group-text mytext" style="background-color:#ebf2df;">Secretary</span>
                            </div>
                            <select class="form-control"  name="secretary_id" id="secretary_id" >
                                <option>- Choose Secretary-</option>
                                <?php 
                                $teams = $conn->query("SELECT * FROM employee");
                                while($row= $teams->fetch_assoc()):
                                ?>
                                <option   class="teams<?php echo $row['employee_id'] ?>"  role="<?php echo $row['employee_id']; ?>" value="<?php echo $row['employee_id'] ?>" <?php echo isset($employee_id) && in_array($row['employee_id'],explode(',',$employee_id)) ? "selected" : '' ?>><?php echo ucwords($row['employee_name']) ?></option>
                                <?php endwhile; ?>
                          </select>
                        </div> 
                        <div class="input-group input-group-sm mb-3">
                            <div class="input-group-prepend"> 
                            <span for="" class="input-group-text mytext" style="background-color:#ebf2df;">Member</span>  
                            </div>   
                            <select class="form-control" type="select" id="teams_member" name="teams_member[]" multiple="multiple">
                                <option></option>
                                <?php 
                                $teams = $conn->query("SELECT * FROM employee");
                                while($row= $teams->fetch_assoc()):
                                ?>
                                <option   class="mytext teams<?php echo $row['employee_name'] ?>"  role="<?php echo $row['employee_name']; ?>" value="<?php echo $row['employee_name'] ?>" <?php echo isset($employee_name) && in_array($row['employee_name'],explode(',',$employee_name)) ? "selected" : '' ?>><?php echo ucwords($row['employee_name']) ?></option>
                                <?php endwhile; ?>
                                </select>
                             </div> 
                           </div>  
                           <div class="col">    
                              <div class="col-md-8">  
                                <div class="input-group input-group-sm mb-3">
                                    <div class="input-group-prepend"> 
                                            <span for="" class="input-group-text mytext" style="background-color:#ebf2df;">Team Foto</span>  
                                            <div class="custom-file">
                                            <input type="file" class="form-control myinput" id="customFile" name="img" onchange="displayImg(this,$(this))">
                                            <label class="custom-file-label" for="customFile">Choose file</label>
                                            </div>
                                    </div>  
                                </div>  
                                <div class="input-group input-group-sm mb-3">
                                    <div class="input-group-prepend"> 
                                        <div class="form-group d-flex justify-content-center align-items-center">
                                            <img src="assets/uploads/no-image-available.png" alt="" id="cimg" class="img-fluid img-thumbnail">
                                        </div>
                                    </div>
                                </div>
                            </div>  
                            <div class="d-flex w-100 justify-content-center align-items-center">  
                                <input type="submit" name="submit" class="btn btn-info  bg-gradient-primary mx-2"  value="Register">
                            </div>
                        </div>
                    </div> 
            </form>  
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

<script>/*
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
	})*/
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