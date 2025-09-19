<?php 
if(!isset($conn)){ include 'db_connect.php'; } ?>
<?php
$pages=3;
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
              <div class="card-header" style="background-color:MediumSeaGreen; color: yellow !important">
                    <div class="input-group mb-2 row">
               <i class="fas fa-cubes"></i>&nbsp;&nbsp;&nbsp;&nbsp;<b>Team Register :</b> 
              </div>
            </div><!-- -->
         <div class="card-body">  
            <div id="msg"></div> 
            <form id="form" action="save_teams.php" method="POST"  id="manage-team"  enctype="multipart/form-data"> 
            <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>"> 
            <input type="hidden" id="user_id"  name="user_id" value="<?php echo isset($_SESSION['login_employee_id']) ? $_SESSION['login_employee_id'] : '' ?>"> 
           <input type="hidden" id="company_id"  name="company_id" value="<?php echo isset($company_id) ? $company_id : '' ?>"> 
            <div class="container">
              <div class="row">
                <div class="col-sm-6"> 
                    <div class="form-group">
                    <div class="input-group mb-4 row">
                             <input type="hidden" name="action" value="saveAddMore">
                      <label for="" class="form-control col-6 danger">Team Name</label>
                      <input type="text" class="form-control col-6" name="teams_name" id="teams_name" value="<?php echo isset($user_teams) ? $user_teams : '' ?>" required="required">
                    </div>  
                    </div>  
                    <div class="form-group">
                    <div class="input-group mb-4 row">
                      <label for="" class="form-control col-6 danger">Slogan Team</label>
                      <textarea type="text" class="form-control col-6" name="slogan_teams" id="slogan_teams" value="<?php echo isset($slogan_teams) ? $slogan_teams : '' ?>" required="required"></textarea>
                    </div>  
                  </div> 
                    <div class="form-group">
                    <div class="input-group mb-4 row">
                      <label for="" class="form-control col-6 danger">Departemen</label> 
                      <select class="form-control col-4" name="dept_id" id="dept_id" >
                        <option></option>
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
                    <div class="input-group mb-4 row">
                      <label for="" class="form-control col-6 danger">Team Facilitator</label> 
                      <select class="form-control col-4" name="facilitator_id" id="facilitator_id" >
                        <option></option>
                        <?php 
                        $teams = $conn->query("SELECT * FROM employee");
                        while($row= $teams->fetch_assoc()):
                        ?>
                        <option   class="teams<?php echo $row['employee_id'] ?>"  role="<?php echo $row['employee_id']; ?>" value="<?php echo $row['employee_id'] ?>" <?php echo isset($employee_id) && in_array($row['employee_id'],explode(',',$employee_id)) ? "selected" : '' ?>><?php echo ucwords($row['employee_name']) ?></option>
                        <?php endwhile; ?>
                      </select>
                    </div> 
                  </div> 
                    <div class="form-group">
                    <div class="input-group mb-4 row">
                      <label for="" class="form-control col-6 danger">Team Leader</label>
                        <select class="form-control col-6" name="leader_id" id="leader_id" >
                          <option></option>
                          <?php 
                          $teams = $conn->query("SELECT * FROM employee");
                          while($row= $teams->fetch_assoc()):
                          ?>
                          <option   class="teams<?php echo $row['employee_id'] ?>"  role="<?php echo $row['employee_id']; ?>" value="<?php echo $row['employee_id'] ?>" <?php echo isset($employee_id) && in_array($row['employee_id'],explode(',',$employee_id)) ? "selected" : '' ?>><?php echo ucwords($row['employee_name']) ?></option>
                          <?php endwhile; ?>
                        </select>
                    </div> 
                  </div> 
                    <div class="form-group">
                        <div class="input-group mb-4 row">
                          <label for="" class="form-control col-6 danger">Team Secretary</label>
                          <select class="form-control col-6" name="secretary_id" id="secretary_id" >
                            <option></option>
                            <?php 
                            $teams = $conn->query("SELECT * FROM employee");
                            while($row= $teams->fetch_assoc()):
                            ?>
                            <option   class="teams<?php echo $row['employee_id'] ?>"  role="<?php echo $row['employee_id']; ?>" value="<?php echo $row['employee_id'] ?>" <?php echo isset($employee_id) && in_array($row['employee_id'],explode(',',$employee_id)) ? "selected" : '' ?>><?php echo ucwords($row['employee_name']) ?></option>
                            <?php endwhile; ?>
                          </select>
                        </div>
                   </div>  
                </div>  
                <div class="row">    
                <div class="col-md-12"> 
                    <div class="form-group">
                          <div class="input-group mb-4 row">
                            <label for="" class="form-control col-6 danger">Team Member</label>  
                                <select class="form-control col-8" type="select" id="teams_member" name="teams_member[]" multiple="multiple">
                                <option></option>
                                  <?php 
                                  $teams = $conn->query("SELECT * FROM employee");
                                  while($row= $teams->fetch_assoc()):
                                  ?>
                                  <option   class="teams<?php echo $row['employee_name'] ?>"  role="<?php echo $row['employee_name']; ?>" value="<?php echo $row['employee_name'] ?>" <?php echo isset($employee_name) && in_array($row['employee_name'],explode(',',$employee_name)) ? "selected" : '' ?>><?php echo ucwords($row['employee_name']) ?></option>
                                  <?php endwhile; ?>
                                  </select>
                            </div>  
                        </div>  
                          <div class="form-group">
                              <div class="input-group mb-4 row">
                                <label for="" class="form-control col-4 danger">Team Foto</label>
                                  <div class="custom-file">
                                      <input type="file" class="form-control col-8" id="customFile" name="img" onchange="displayImg(this,$(this))">
                                      <label class="custom-file-label" for="customFile">Choose file</label>
                                  </div>
                          </div> 
                           
                          <div class="form-group">
                                  <div class="form-group d-flex justify-content-center align-items-center">
                                  <!--  <img  class="img-responsive" src="data:image/jpg;charset=utf8;base64,<?php echo isset($file_dok) ? 'assets/uploads/'.$avatar :'' ?>" alt="Avatar" id="cimg"  name="cimg" class="img-fluid img-thumbnail ">-->
                                    <img src="assets/uploads/no-image-available.png" alt="" id="cimg" class="img-fluid img-thumbnail">
	
                                  </div>
                            </div>
                          </div> 
                     </div> 
                   </div>  
                <div class="d-flex w-100 justify-content-center align-items-center">  
                <input type="submit" name="submit" class="btn btn-info  bg-gradient-primary mx-2"  value="Register">
    		<!--	<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-team">Register</button>-->
                </div>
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