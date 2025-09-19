<?php 
include 'db_connect.php' ;
 $pages=11; ?>      
 
        <div class="container-fluid  col-10" style="margin-top: 10px;"> 
            <div class="row row-cols-auto" >
                <div class="col-xl-2 col-lg-2  px-0 "  style="background-color:#ebfff0;border:1px solid #cecece;">
                  <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-4 text-white">
                  <center>     <a href="#" class="d-flex align-items-center pb-3 mb-md-0 me-md-auto text-black">
                          <b><span class="fs-5 d-none d-sm-inline">Project Register</span></b>
                      </a> 
                    <a ref="#" class="fs-5 d-none d-sm-inline"><i class="bi-microsoft-teams text-success"  style="font-size:5rem"></i></a>
                    <ul class="nav nav-pills red flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start tengah" id="menu">
                         <li>
                            <a href="./index_mng.php?page=new_project&pages=11" class="nav-link align-middle px-0">
                                <i class="fs-4 bi-check-circle"></i> <span class="ms-1 d-none d-sm-inline">Project Registered</span>
                            </a>
                         </li>  
                    </ul> 
                </div>  
            </div>   
<div class="col-10" style="text-align: justify;"> 
<div id="header_left" class="card">
    <div class="content">
    <div class="testbox">   
        <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>"> 
        <input type="hidden" name="user_ids" value="<?php echo $_SESSION['login_id']  ?>"> 
      
        <form  action="save_project.php"  method="POST"  id="manage-project"  enctype="multipart/form-data"   style="background-color:#ebf2df;">
        <input type="hidden" id="user_id"  name="user_id" value="<?php echo isset($_SESSION['login_id']) ? $_SESSION['login_id'] : '' ?>"> 
        <input type="hidden" id="company_id" name="company_id" value="<?php echo  isset($company_id) ? $company_id : ''  ?>"> 
    <!-- <div class="banner">
            <h1>Car Booking Form</h1>
            </div>--> 
                <div class="item">
                <p>Project Name</p>
                    <div class="name-item">
                        <input type="text"  id="project_name" name="project_name" placeholder="Project Name" /> 
                    </div>
                </div>
                <div class="item">
                <p>Project Background</p>
                <textarea rows="3" id="description" name="description"></textarea>
                </div>  
                <div class="item">
                <p>Manager</p>
                    <div class="name-item">
                <select class="select2" name="mgr_id" id="mgr_id">
                        <option>- Choose Manager-</option>
                        <?php   $teams = $conn->query("SELECT * FROM management ");
                            while($row= $teams->fetch_assoc()): ?>
                        <option class="teams<?php echo $row['management_id'] ?>" role="<?php echo $row['management_id']; ?>" value="<?php echo $row['management_id'] ?>"
                            <?php echo isset($management_id) && in_array($row['management_id'],explode(',',$management_id)) ? "selected" : '' ?>>
                            <?php echo ucwords($row['management_name']) ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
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
                <select class="form-control form-control-sm select2" name="company_id" id="company_id">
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
            <p>Teams</p> 
                <select class="form-control form-control-sm select2" name="teams_id" id="teams_id">
                    <option>- Choose Teams-</option>
                    <?php   $teams = $conn->query("SELECT * FROM team_list ");
                        while($row= $teams->fetch_assoc()): ?>
                    <option class="teams<?php echo $row['teams_id'] ?>" role="<?php echo $row['teams_id']; ?>" value="<?php echo $row['teams_id'] ?>"
                        <?php echo isset($teams_id) && in_array($row['teams_id'],explode(',',$teams_id)) ? "selected" : '' ?>>
                        <?php echo ucwords($row['teams_name']) ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div> 
            <div class="item">
                <p>Leader</p> 
                <select class="select2"  name="leader[]" id="leader"  multiple>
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
            <p>Project Target</p>
            <div class="city-item">
            <input type="text" name="target_indicator" id="target_indicator" placeholder="Indicator" />
            <input type="text" name="target_unit"  id ="target_unit" placeholder="Unit" />
            <input type="text" name="target_baseline" id="target_baseline" placeholder="Baseline" />
            <input type="text" name="target_target" id="target_target" placeholder="Target" />
            <input type="text" name="target_ratio"   id="target_ratio"placeholder="Ratio" />
            </div>
           <!-- <div class="city-item">
                <input type="text" name="name" placeholder="City" />
                <input type="text" name="name" placeholder="Region" />
                <input type="text" name="name" placeholder="Postal / Zip code" />
                <select>
                <option value="">Country</option>
                <option value="1">Russia</option>
                <option value="2">Germany</option>
                <option value="3">France</option>
                <option value="4">Armenia</option>
                <option value="5">USA</option>
                </select>
            </div>-->
            <div class="item">
            <p>Schecule Project </p>
            <div class="city-item">
            <input type="text" name="schedule_register" id="schedule_register" placeholder="Schedule Register" />
            <input type="text" name="schedule_plan"  id="schedule_plan" placeholder="Plan" />
            <input type="text" name="schedule_do" id="schedule_do" placeholder="Do" />
            <input type="text" name="schedule_action" id="schedule_action"  placeholder="Action" /> 
            </div>
            <div class="item">
                <p>Impact</p>
                    <div class="name-item">
                        <input type="text" name="impact" id="impact" placeholder="Impact" /> 
                    </div>
                </div>
                <div class="item">
                <p>Saving Cost</p>
                    <div class="name-item">
                        <input type="text" name="saving_cost"  id="saving_cost"placeholder="Saving Cost" /> 
                    </div>
                </div>
            </div> 
            <div class="btn-block">
            <!--<button type="submit" name="submit"  href="/">SAVE PROJECT</button>-->
            <input type="submit" name="submit" class="btn btn-info  bg-gradient-success mx-2"  value="Register">
			  </div>
        </form>
        </div>
     </div>
    </div> 
  
  </body>
</html>