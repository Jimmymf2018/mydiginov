<?php 
include 'db_connect.php' ;
 $pages=11; ?>      
 
        <div class="container-fluid myScrollableDiv" style="margin-top: 10px;"> 
            <div class="row row-cols-auto" >
                <div class="col col-xl-2 col-sm-2  px-2 px-0"  style="background-color:#ebfff0;">
                  <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-4 text-white">
                  <center>     <a href="#" class="d-flex align-items-center pb-3 mb-md-0 me-md-auto text-black">
                          <b><span class="fs-5 d-none d-sm-inline">Team Register</span></b>
                      </a> 
                    <a ref="#" class="fs-5 d-none d-sm-inline"><i class="bi-microsoft-teams text-success"  style="font-size:5rem"></i></a>
                    <ul class="nav nav-pills red flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start tengah" id="menu">
                         <li>
                            <a href="./index_mng.php?page=new_team&pages=6" class="nav-link align-middle px-0">
                                <i class="fs-4 bi-check-circle"></i> <span class="ms-1 d-none d-sm-inline">Team Registered</span>
                            </a>
                         </li>  
                    </ul> 
                </div> </center>
            </div>
       
<div class="col-10" style="text-align: justify;"> 
    <div class="content">
       <div class="testbox"> 
        <form  action="save_teams.php"  method="POST"  id="manage-team"  enctype="multipart/form-data"   style="background-color:#ebf2df;">
           <!-- <div class="banner">
            <h1>Car Booking Form</h1>
            </div>--> 
                <div class="item">
                     <p>Team Name</p>
                    <div class="name-item">
                        <input type="text" name="teams_name" placeholder="Team Name" /> 
                    </div>
                </div>
                <div class="item">
                <p>Slogan Team</p>
                    <div class="name-item">
                      <textarea rows="3" name="slogan_team"></textarea>
                    <div class="name-item">
                </div>   
                <div class="item">
                <p>Departement</p> 
                <select class="select2" name="dept_id" id="dept_id">
                        <option>- Choose Departement-</option>
                        <?php   $teams = $conn->query("SELECT * FROM m_dept ");
                            while($row= $teams->fetch_assoc()): ?>
                        <option class="teams<?php echo $row['dept_id'] ?>" role="<?php echo $row['dept_id']; ?>" value="<?php echo $row['dept_id'] ?>"
                            <?php echo isset($dept_id) && in_array($row['dept_id'],explode(',',$dept_id)) ? "selected" : '' ?>>
                            <?php echo ucwords($row['dept_name']) ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div> 
                <div class="item">
                <p>Company</p> 
                    <select class="select2" name="company_id" id="company_id">
                        <option>- Choose Company-</option>
                        <?php   $teams = $conn->query("SELECT * FROM company ");
                            while($row= $teams->fetch_assoc()): ?>
                        <option class="teams<?php echo $row['company_id'] ?>" role="<?php echo $row['company_id']; ?>" value="<?php echo $row['company_id'] ?>"
                            <?php echo isset($company_id) && in_array($row['company_id'],explode(',',$company_id)) ? "selected" : '' ?>>
                            <?php echo ucwords($row['company_sub_name']) ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="item">
                <p>Secretary</p> 
                <select class="select2" name="secretary_id" id="secretary_id">
                    <option>- Choose Teams-</option>
                    <?php   $teams = $conn->query("SELECT * FROM employee");
                        while($row= $teams->fetch_assoc()): ?>
                    <option class="teams<?php echo $row['employee_id'] ?>" role="<?php echo $row['employee_id']; ?>" value="<?php echo $row['employee_id'] ?>"
                        <?php echo isset($secretary_id) && in_array($row['employee_id'],explode(',',$secretary_id)) ? "selected" : '' ?>>
                        <?php echo ucwords($row['employee_name']) ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div> 
            <div class="item">
            <p>Leader</p> 
                 <select class="select2" name="leader_id" id="leader_id">
                    <option>- Choose Leader-</option>
                    <?php   $teams = $conn->query("SELECT * FROM employee");
                        while($row= $teams->fetch_assoc()): ?>
                    <option class="teams<?php echo $row['employee_id'] ?>" role="<?php echo $row['employee_id']; ?>" value="<?php echo $row['employee_id'] ?>"
                        <?php echo isset($leader_id) && in_array($row['employee_id'],explode(',',$leader_id)) ? "selected" : '' ?>>
                        <?php echo ucwords($row['employee_name']) ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div> 
            <div class="item">
                <p>Facilitator</p> 
                <select class="select2" name="facilitator_id" id="facilitator_id">
                    <option>- Choose Facilitator-</option>
                    <?php   $teams = $conn->query("SELECT * FROM employee");
                        while($row= $teams->fetch_assoc()): ?>
                    <option class="teams<?php echo $row['employee_id'] ?>" role="<?php echo $row['employee_id']; ?>" value="<?php echo $row['employee_id'] ?>"
                        <?php echo isset($facilitator_id) && in_array($row['employee_id'],explode(',',$facilitator_id)) ? "selected" : '' ?>>
                        <?php echo ucwords($row['employee_name']) ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div> 
            <div class="item">
                <p>Team Member</p> 
                <select class="select2"  name="teams_member[]" id="teams_member"  multiple>
                <option>- Choose Teams Member-</option>
                        <?php     $teams = $conn->query("SELECT * FROM employee ");
                                    while($row= $teams->fetch_assoc()):    ?>
                        <option class="teams<?php echo $row['employee_name'] ?>"  role="<?php echo $row['employee_name']; ?>"  value="<?php echo $row['employee_name'] ?>" <?php echo isset($employee_name) && in_array($row['employee_name'],explode(',',$employee_name)) ? "selected" : '' ?>>
                                <?php echo ucwords($row['employee_name']) ?>
                            </option>
                            <?php endwhile; ?>
                </select>
            </div>  
            <div class="item">
                <p>Foto</p>
                    <div class="name-item">
                        <div class="custom-file">
                            <input type="file" class="form-control" id="customFile" name="img"   onchange="displayImg(this,$(this))">
                            <label class="custom-file-label"  for="customFile">Choose file</label>
                         </div>
                         <div class="form-group d-flex justify-content-center align-items-center">
                             <img src="assets/uploads/no-image-available.png" alt="" id="cimg" class="rounded mx-auto d-block img-fluid img-thumbnail img">
                         </div>
                    </div>
                </div>
            </div> 
            <div class="btn-block">
            <!--<button type="submit" href="/">SAVE TEAM</button>-->
            <input type="submit" name="submit" class="btn btn-info  bg-gradient-success mx-2"  value="Register">
		
            </div>
        </form>
        </div>
     </div>
    </div> 
  
<script type="text/javascript">
function displayImg(input, _this) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            $('#cimg').attr('src', e.target.result);
        }

        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<script>
$(document).ready(function() {
    $("#teams_member").select2();
});
</script>

<script>
$('#manage-team').submit(function(e) {
    e.preventDefault()
    start_load()
    $.ajax({
        url: 'ajax.php?action=save_team',
        data: new FormData($(this)[0]),
        cache: false,
        contentType: false,
        processData: false,
        method: 'POST',
        type: 'POST',
        success: function(resp) {
            if (resp == 1) {
                alert_toast('Team successfully saved', "success");
                setTimeout(function() {
                    location.href = 'index.php?page=team_list'
                }, 2000)
            }
        }
    })
})
</script>
  </body>
</html>