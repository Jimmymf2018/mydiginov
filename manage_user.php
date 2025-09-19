<?php 
include('db_connect.php');
$pages=22; 
if(isset( $_SESSION['login_id'])){
$user = $conn->query("SELECT * FROM users where id =".$_SESSION['login_id']);
 
foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
} 
}
?>
<style>  
 .column.side {
  width: 15%;
  height: 100%; 
  transition:0.5s ease-in;
} 
.column.middle {
  width: 70%;
  height: 100%; 
  transition:0.5s ease-in;
}
 .column,.col1,.col2  { 
   position: relative;
    /* height:50%;*/
     height:auto;
   }
 .width-6 {
   display: inline-block;
   position: center;
   width: 40%;
   float: left; 
 }
  
 .width-7 {
   display: inline-block;
   position: relative;
   width: 60%;
   float: right; 
 }
 .container-padding {
   padding: 1em 2%;
   margin-left: 10px;  
     margin-top: 5px;
 }
 
 .container-madding { 
   padding: 1em 1%;
     margin-top:85px;
 } 

@media screen and (max-width: 320px) {
  .column {
    width: 100%;
  }
  
    .width-6 {
    display: inline-block;
    position: relative;
    width: 80%;
    float: left;
    margin-left:40px;
    }
 
    .grid_image {
    width:30%;
    height:30%;
    object-fit:cover;
    transition:0.5s ease-in;
    }

    .container-madding { 
     padding: 1em 1%;
     margin-top:-15px;
    }
}
 @media screen and (max-width: 480px) {
  .column {
    width: 100%;
  }
  
    .width-6 {
    display: inline-block;
    position: relative;
    width: 80%;
    float: left;
    margin-left:60px;
    }
    .grid_image {
    width:50%;
    height:50%;
    object-fit:cover;
    transition:0.5s ease-in;
        }

    .container-madding { 
    padding: 1em 1%;
    margin-top:-65px;
    }

}


 @media screen and (max-width: 600px) {
  .column,.col1,.col2  {
    width: 100%;
    height: 80%;
  }
   
    .width-6 {
    display: inline-block;
    position: relative;
    width: 80%;
    float: left;
   margin-left:60px;
    }
    .grid_image {
    width:50%;
    height:50%;
    object-fit:cover;
    transition:0.5s ease-in;
    }
 
    .container-madding { 
     padding: 1em 1%;
   margin-left:60px;
    }

    .column.side, .column.middle {
        width: 100%;
        height: 90%;
    } 
    .column.middle {
        width: 50%;
        height: 100%;
    }    
}

 @media screen and (max-width: 768px) {
  .column,.col1,.col2  {
    width: 100%;
    height: 80%;
  }
    .width-6 {
    display: inline-block;
    position: relative;
    width: 80%;
    float: left;
   margin-left:60px;
    }
    .column.side, .column.middle {
    width: 100%;
    height: 100%; 
    transition:0.5s ease-in;
}

 }
@media screen and (max-width: 1024px) {
  .column,.col1,.col2  {
    width: 100%;
    height: 80%;
  }
    .width-6 {
    display: inline-block;
    position: relative;
    width: 80%;
    float: left;
   margin-left:60px;
    }
}


@media screen and (max-width: 1300px) {
  .column,.col1,.col2  {
    width: 100%;
    height: 80%;
  }
    .width-6 {
    display: inline-block;
    position: relative;
    width: 80%;
    float: left;
   margin-left:60px;
    }
}


.forMid { 
    padding: 6px 12px;
  background-color: #C3D7B7; 
}

.forTop { 
    padding: 6px 12px;
    background-color: #72B2A6; 
}

.forDown { 
    padding: 6px 12px;
    background-color: #72B2A6; 
}

.forBorder { 
    padding: 5px 10px;
    background-color: #F9F9F9; 
}
</style>
 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<script src="config/js/jquery.dataTables.min.js"></script>
 <script src="config/js/dataTables.bootstrap.min.js"></script>		
 <link rel="stylesheet" href="config/css/dataTables.bootstrap.min.css" />
 <script src="config/js/ajax.js"></script>	
 <link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet">            
 

 <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>
<section> 
<div class="scroll"   style="height:550px;max-width:100%;overflow:auto;overflow-x: hidden;">
             <div class="row" style="background-color:#ebfff0;">
                 <div class="col1" style="background-color:#D1D1D1;">
                   <br>
                   <!---->
                    <b><span class="d-flex justify-content-center">User Registration</span></b> <br> 
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                    <img  class="element shape-fill" src="assets/img/reshot-illustration-team-planning-P437ZH82JA (1).svg" fill="none" width="206px" height="164px">
                   </a> </center><br></span>  
                 <!--   <a href="./index_team.php?page=project_register&pages=26" class="d-flex justify-content-center">
                    <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </svg></span>&nbsp;<span class="d-flex"> Create New Project</span>
                    </a>    
                    <br>
                    <a href="#" class="d-flex justify-content-center">
                    <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </svg></span>&nbsp;<span class="d-flex"> Registered Project</span>
                    </a>   -->
                    <br>
                 </div> 
<div class="col2"  style="background-color:#E5E5E5;position:relative;">   
	<div class="slideshow-container "> 
        <div class="mySlides">  
        <form id="form"  class="row g-10" action="update_user.php" method="POST" id="manage-team" enctype="multipart/form-data"  >  
           <input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
			    <div class="col width-8 container-padding">  
                    <div class="row"> 
                        <div class="col">  
                       		 <legend><h6><p style="color:green"><b>Employee Edit</b></p></h6></legend>
                        </div> 
                        <input type="text" hidden id="teams_id"  name="teams_id" class="form-control" readonly value="<?php echo isset($teams_id) ? $teams_id : '' ?>">
                        <input type="text" hidden id="file_dok"  name="file_dok" class="form-control" readonly value="<?php echo isset($file_dok) ? $file_dok : '' ?>">
                        <input type="text" hidden id="company_id"  name="company_id" class="form-control" readonly value="<?php echo isset($_SESSION['login_company_id']) ? $_SESSION['login_company_id'] : '' ?>">
                       
                        <div class="row forTop">
                        <div class="col-md-5">  
                            <div class="row">
                                <div class="col-md-5"> 
                                    <div class="inputBox"> 
                                        <div class="inputText">Employee</div>
                                        <select class="form-control  form-select-solid" name="employee_id" id="employee_id" readonly >
                                                <?php 
                                                $teams = $conn->query("SELECT * FROM employee WHERE employee_company='".$_SESSION['login_company_id']."'");
                                                while($row= $teams->fetch_assoc()):
                                                ?>
                                                <option   class="teams<?php echo $row['employee_id'] ?>"  role="<?php echo $row['employee_id']; ?>" value="<?php echo $row['employee_id'] ?>" <?php echo $meta['employee_id'] && in_array($row['employee_id'],explode(',',$meta['employee_id'])) ? "selected" : '' ?>><?php echo ucwords($row['employee_name']) ?></option>
                                                <?php endwhile; ?>
                                            </select>
                                    </div>   
                                </div>
                                <div class="col-md-5"> 
                                    <div class="inputBox"> 
                                        <div class="inputText">NIK</div>
                                        <input type="text" name="emp_id" id="emp_id" class="input-group-text mytext"   placeholder="Employee NIK" value="<?php echo $meta['employee_id'];?>" class="input" readonly>
                                    </div>  
                                </div>
                                <div class="col-md-5"> 
                                    <div class="inputBox"> 
                                        <div class="inputText">Email</div>
                                        <input type="text" name="email" id="email" class="input-group-text mytext"    placeholder="Employee Email" value="<?php echo $meta['email'];?>" class="input" >
                                    </div>  
                                </div>
                                <div class="col-md-5"> 
                                    <div class="inputBox"> 
                                        <div class="inputText">Departement</div>
                                            <select class="select2-container form-control select2" name="dept_id" id="dept_id" disabled>
                                                <?php 
                                                $teams = $conn->query("SELECT * FROM m_dept ");
                                                while($row= $teams->fetch_assoc()):
                                                ?>
                                                <option   class="teams<?php echo $row['dept_id'] ?>"  role="<?php echo $row['dept_id']; ?>" value="<?php echo $row['dept_id'] ?>" <?php echo $meta['dept'] && in_array($row['dept_id'],explode(',',$meta['dept'])) ? "selected" : '' ?>><?php echo ucwords($row['dept_name']) ?></option>
                                                <?php endwhile; ?>
                                            </select>
                                    </div>  
                                </div>   
                                <div class="col-md-5"> 
                                    <div class="inputBox"> 
                                        <div class="inputText">Level</div>
                                            <select class="select2-container form-control select2" name="jabat_id" id="jabat_id" disabled>
                                                <?php 
                                                $teams = $conn->query("SELECT * FROM m_jabat ");
                                                while($row= $teams->fetch_assoc()):
                                                ?>
                                                <option   class="teams<?php echo $row['jabat_id'] ?>"  role="<?php echo $row['jabat_id']; ?>" value="<?php echo $row['jabat_id'] ?>" <?php echo $meta['jabatan'] && in_array($row['jabat_id'],explode(',',$meta['jabatan'])) ? "selected" : '' ?>><?php echo ucwords($row['jabat_name']) ?></option>
                                                <?php endwhile; ?>
                                            </select>
                                    </div>  
                                </div>   
                                <div class="col-md-5"> 
                                        <div class="input-group-prepend"> 
                                        <div class="inputText">Password</div>
                                        <input type="password" name="password" id="password" class="form-control" value="" autocomplete="off">
                                            <i>Leave this blank if you dont want to change the password.</i> 
                                        </div> 
                                </div>
                            </div>
                        </div> 
                        <div class="col-md-5"> 
                            <div class="input-group-prepend"> 
                                    <div class="inputText">Foto</div> 
                                    <div class="form-group d-flex justify-content-center">
                                        <img src="assets/uploads/user/<?php echo $meta['avatar']; ?>"  alt=""   id="cimg" class="rounded mx-auto d-block img-thumbnail ">
                                    </div> 
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="customFile" name="img" onchange="displayImg(this,$(this))">
                                        <label class="custom-file-label" for="customFile"></label>
                                    </div> 
                             </div>
                        </div> 
                        <div align="right">
                             <input type="submit" name="submit" class="btn btn-outline-success border-success"  value="Save"></input>
                        </div>
                    </div> 
                </div>
			</div>  
                   
	   </form>    
	 </div> 
	</div>
</div>
<style>
	img#cimg{
		height: 25vh;
		width: 25vh;
		object-fit: cover;
    display: flex;
		/*border-radius: 100% 100%;*/
	}
</style>
<script>
	function displayImg(input,_this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cimg').attr('src', e.target.result);
	        }

	        reader.readAsDataURL(input.files[0]);
	    }
	}
	$('#manage-user').submit(function(e){
		e.preventDefault();
		start_load()
		$.ajax({
			url:'ajax.php?action=update_user',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp ==1){
					alert_toast("Data successfully saved",'success')
					setTimeout(function(){
						location.reload()
					},1500)
				}else{
					$('#msg').html('<div class="alert alert-danger">Username already exist</div>')
					end_load()
				}
			}
		})
	})

</script>