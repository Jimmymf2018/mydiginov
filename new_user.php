<?php 
if(!isset($conn)){ include 'db_connect.php'; }
$pages=23;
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

  
<div class="container-fluid infoContainer"> 
        <div class="row flex-nowrap">
          <div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0  rgba(185,246,202,1.0)"  style="background-color:#ebfff0;">
            <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-2 text-white  ">
                <a href="#" class="d-flex align-items-center pb-3 mb-md-0 me-md-auto text-black text-decoration-none ">
                <b><span class="fs-5 d-none d-sm-inline center">Team Register</span></b>
                              </a>
                 <div class="icons center"> 
                <a ref="#" class="d-flex align-items-center pb-3 mb-md-0 me-md-auto text-black text-decoration-non center">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<i class="bi-microsoft-teams"  style="font-size:5rem"></i></a>
                </div>    
                 <ul class="nav nav-pills red flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start" id="menu">
                   <li>
                        <a href="./index_mng.php?page=new_team&pages=3" class="nav-link align-middle px-0">
                            <i class="fs-4 bi-check-circle"></i> <span class="ms-1 d-none d-sm-inline">Register Team</span>
                        </a>
                    </li> 
                    <li>
                        <a href="./index_mng.php?page=edit_team&pages=6" class="nav-link px-0 align-middle">
                            <i class="fs-4 bi-pencil-square"></i> <span class="ms-1 d-none d-sm-inline">View Team</span></a>
                    </li> 
                </ul> 
            </div>
        </div>
        <div class="col-10" style="text-align: justify;"> 
      <div class="header-wrapper "> 
      <div id="header_left" class="card">
        <div class="content">
        <div class="container">
       <div class="slideshow-container">
         <div class="mySlides">   
           <div class="container-fluid" style="background-color:#ebf2df;">
             <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">   
               <div class="col-md-12"> 
    
               <form id="form" action="update_team.php" method="POST"  id="manage-team"  enctype="multipart/form-data"> 
               <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">   
                 <input type="hidden" name="teams_id" value="<?php echo isset($teams_id) ? $teams_id : '' ?>">  
                 <input type="hidden" name="file_dok" value="<?php echo isset($file_dok) ? $file_dok : '' ?>">  
                   <input type="hidden" name="company_id" value="<?php echo isset($_SESSION['login_inov_company_id']) ? $_SESSION['login_inov_company_id']: '' ?>">   
                   <div class="col-md-12">
                          <br>
                    <div class="row">   
                        <div class="container-fluid">
                          <div class="col-md-2 float-left">
                              <a class="btn btn-block btn-sm btn-success btn-flat border-success" href="./index_mng.php?page=team_list&pages=7" data-id="<?php echo $row['id'] ?>"><i class="fa fa-reply"></i> Back</a>
                            </div>  
                      </div>      
                    </div> 
                          <br>
                  <div class="row row-cols-1 row-cols-lg-2 g-4"> 
                          <div class="col">
                              <div   style="background-color:#ebf2df;">
                                <div class="col-sm-12"> 
                                  <div class="input-group-prepend">
                                  <span class="input-group-text mytext" id="basic-addon3">User Name</span>
					                         <select class="select2-container form-control select2" name="employee_id" id="employee_id" >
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
                          <div class="col-sm-12"> 
                                  <div class="input-group-prepend">
                                  <span class="input-group-text mytext" id="basic-addon3">Departemen</span> 
                                    <select class="select2-container form-control select2" name="dept_id" id="dept_id" >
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
                            <div class="col-sm-12"> 
                                  <div class="input-group-prepend">
                                  <span class="input-group-text mytext" id="basic-addon3">Company</span> 
                              <select class="select2-container form-control select2" name="company_id" id="company_id" >
                                <option></option>
                                <?php 
                                $teams = $conn->query("SELECT * FROM company");
                                while($row= $teams->fetch_assoc()):
                                ?>
                                <option   class="teams<?php echo $row['company_id'] ?>"  role="<?php echo $row['company_id']; ?>" value="<?php echo $row['company_id'] ?>" <?php echo isset($company_id) && in_array($row['company_id'],explode(',',$company_id)) ? "selected" : '' ?>><?php echo ucwords($row['company_sub_name']) ?></option>
                                <?php endwhile; ?>
                              </select>
                              </div> 
                            </div> 
                            <div class="col-sm-12"> 
                                  <div class="input-group-prepend">
                                  <span class="input-group-text mytext" id="basic-addon3">Level</span> 
                                  <select class="form-control col-4" name="jabat_id" id="jabat_id" >
                                    <option></option>
                                    <?php 
                                    $teams = $conn->query("SELECT * FROM m_jabat");
                                    while($row= $teams->fetch_assoc()):
                                    ?>
                                    <option   class="teams<?php echo $row['jabat_id'] ?>"  role="<?php echo $row['jabat_id']; ?>" value="<?php echo $row['jabat_id'] ?>" <?php echo isset($jabat_id) && in_array($row['jabat_id'],explode(',',$jabat_id)) ? "selected" : '' ?>><?php echo ucwords($row['jabat_name']) ?></option>
                                    <?php endwhile; ?>
                                  </select> 
                                </div>  
                            </div>   
                            <div class="col-sm-12"> 
                                  <div class="input-group-prepend">
                                  <span class="input-group-text mytext" id="basic-addon3">Password</span> 
                                <input type="password" class="form-control col-4" name="password" <?php echo !isset($id) ? "required":'' ?>>
                                <small><i><?php echo isset($id) ? "Leave this blank if you dont want to change you password":'' ?></i></small>
                              </div>
                             </div>
                             <div class="col-sm-12"> 
                                  <div class="input-group-prepend">
                                  <span class="input-group-text mytext" id="basic-addon3">Confirm Password</span>  
                                    <input type="password" class="form-control col-4" name="cpass" <?php echo !isset($id) ? 'required' : '' ?>>
                                    <small id="pass_match" data-status=''></small>
                              </div>
                            </div>
                        </div>  
                        </div>  

                <div class="row">    
                <div class="col-sm-12"> 
                                  <div class="input-group-prepend">
                                  <span class="input-group-text mytext" id="basic-addon3">Team Foto</span>  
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
                <div class="d-flex w-100 justify-content-center align-items-center">  
                <input type="submit" name="submit" class="btn btn-info  bg-gradient-primary mx-2"  value="Register User">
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
$("#employee_id").select2();
}); 
$(document).ready(function() {
$("#dept_id").select2();
}); 
$(document).ready(function() {
$("#company_id").select2();
});  
$(document).ready(function() {
$("#jabat_id").select2();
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

<script> 
$('[name="password"],[name="cpass"]').keyup(function(){
		var pass = $('[name="password"]').val()
		var cpass = $('[name="cpass"]').val()
		if(cpass == '' ||pass == ''){
			$('#pass_match').attr('data-status','')
		}else{
			if(cpass == pass){
				$('#pass_match').attr('data-status','1').html('<i class="text-success">Password Matched.</i>')
			}else{
				$('#pass_match').attr('data-status','2').html('<i class="text-danger">Password does not match.</i>')
			}
		}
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