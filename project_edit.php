<?php 
include 'db_connect.php' ;
 $pages=35; ?>   
 
 <style> 
 
.column,.col1,.col2  { 
  position: relative;
    height:50%;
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
  width: 50%;
  float: right;
}
.container-padding {
  padding: 1em 2%;
    margin-left:100px;
}

.container-madding { 
  padding: 1em 1%;
    margin-top:85px;
}

.grid_image {
  width:80%;
  height:80%;
  object-fit:cover;
  transition:0.5s ease-in;
  margin-top:60px;
    position: relative;
    top: -Xpx;
    z-index: 99;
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
    width:70%;
    height:70%;
    object-fit:cover;
    transition:0.5s ease-in;
    }
 
    .container-madding { 
     padding: 1em 1%;
    margin-top:-65px;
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
</style>
 
<style>
/*.next:after
{
  content: '>';
  font-size: 15px;
  color: red;
}

.prev:after {
  content: '<';
  font-size: 15px;
  color: red;
}*/
a {
   text-decoration: none;
   color:black;
}

.child-card {
      position: absolute;
      top: 50;
      right: 0;
      margin: 10px;
    }
    .img-fluid {
        max-width: 100%; 
        height: auto;
    }
</style>    
<style>
.form-select.is-valid:not([multiple]):not([size]), .form-select.is-valid:not([multiple])[size="1"], .was-validated .form-select:valid:not([multiple]):not([size]), .was-validated .form-select:valid:not([multiple])[size="1"] {
background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
}
.form-control {
    border-radius: 0;
    box-shadow: none;
    border-color: #d2d6de
}

.select2-hidden-accessible {
    border: 0 !important;
    clip: rect(0 0 0 0) !important;
    height: 1px !important;
    margin: -1px !important;
    overflow: hidden !important;
    padding: 0 !important;
    position: absolute !important;
    width: 1px !important
}

.form-control {
    display: block;
    width: 100%;
    height: 34px;
    padding: 6px 12px;
    font-size: 14px;
    line-height: 1.42857143;
    color: #555;
    background-color: #fff;
    background-image: none;
    border: 1px solid #ccc;
    border-radius: 4px;
    -webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075);
    box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075);
    -webkit-transition: border-color ease-in-out .15s, -webkit-box-shadow ease-in-out .15s;
    -o-transition: border-color ease-in-out .15s, box-shadow ease-in-out .15s;
    transition: border-color ease-in-out .15s, box-shadow ease-in-out .15s
}

.select2-container--default .select2-selection--single,
.select2-selection .select2-selection--single {
    border: 1px solid #d2d6de;
    border-radius: 0;
    padding: 6px 12px;
    height: 34px
}

.select2-container--default .select2-selection--single {
    background-color: #fff;
    border: 1px solid #aaa;
    border-radius: 4px
}

.select2-container .select2-selection--single {
    box-sizing: border-box;
    cursor: pointer;
    display: block;
    height: 28px;
    user-select: none;
    -webkit-user-select: none
}

.select2-container .select2-selection--single .select2-selection__rendered {
    padding-right: 10px
}

.select2-container .select2-selection--single .select2-selection__rendered {
    padding-left: 0;
    padding-right: 0;
    height: auto;
    margin-top: -3px
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #444;
    line-height: 28px
}

.select2-container--default .select2-selection--single,
.select2-selection .select2-selection--single {
    border: 1px solid #d2d6de;
    border-radius: 0 !important;
    padding: 6px 12px;
    height: 40px !important
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 26px;
    position: absolute;
    top: 6px !important;
    right: 1px;
    width: 20px
}
</style> 
<!--
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="#"><?php echo $company_name; ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?php echo $company_sub_name; ?></li>
  </ol>
</nav>  -->
        <section> 
             <div class="row" style="background-color:#ebfff0;">
                 <div class="col1" style="background-color:#ebfff0;">
                   <br>
                    <b><span class="d-flex justify-content-center">Project Register</span></b> <br>
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-microsoft-teams  text-success" style="font-size:5rem" viewBox="0 0 16 16">
                        <path d="M9.186 4.797a2.42 2.42 0 1 0-2.86-2.448h1.178c.929 0 1.682.753 1.682 1.682v.766Zm-4.295 7.738h2.613c.929 0 1.682-.753 1.682-1.682V5.58h2.783a.7.7 0 0 1 .682.716v4.294a4.197 4.197 0 0 1-4.093 4.293c-1.618-.04-3-.99-3.667-2.35Zm10.737-9.372a1.674 1.674 0 1 1-3.349 0 1.674 1.674 0 0 1 3.349 0Zm-2.238 9.488c-.04 0-.08 0-.12-.002a5.19 5.19 0 0 0 .381-2.07V6.306a1.692 1.692 0 0 0-.15-.725h1.792c.39 0 .707.317.707.707v3.765a2.598 2.598 0 0 1-2.598 2.598h-.013Z"/>
                        <path d="M.682 3.349h6.822c.377 0 .682.305.682.682v6.822a.682.682 0 0 1-.682.682H.682A.682.682 0 0 1 0 10.853V4.03c0-.377.305-.682.682-.682Zm5.206 2.596v-.72h-3.59v.72h1.357V9.66h.87V5.945h1.363Z"/>
                    </svg> </a>   </center><br></span>
                     
                    <a href="./index_team.php?page=project_register&pages=26" class="d-flex justify-content-center">
                    <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </svg></span>&nbsp;<span class="d-flex"> Project Register</span>
                    </a>  
                    <a href="./index_team.php?page=target_register&pages=27" class="d-flex justify-content-center">
                    <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </svg></span>&nbsp;<span class="d-flex"> Target Register</span>
                    </a>  
                    <a href="./index_team.php?page=schedule_register&pages=30" class="d-flex justify-content-center">
                    <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </svg></span>&nbsp;<span class="d-flex"> Schedule Register</span>
                    </a>  
                 </div> 
                    <div class="col2"  style="background-color:#ebf2df;position:relative;">   
                    <?php
                            $i = 1;
                            //$stat = array("Pending","Started","On-Progress","On-Hold","Over Due","Done");
                            $where = "";
                            if($_SESSION['login_jabatan'] == 206){
                                $where = " where manager_id = '{$_SESSION['login_id']}' ";
                            }elseif($_SESSION['login_jabatan'] == 3){
                                $where = " where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
                            }
                            $projects=$_GET['projects'];
                            $qry = $conn->query("SELECT *  FROM project_list a   
                                                    LEFT JOIN team_list c ON a.teams_id=c.teams_id  
                                                    LEFT JOIN company e ON e.company_id=a.company_id  
                                                    LEFT JOIN management g ON g.management_id=a.manager_id  
                                                    WHERE a.project_id='$projects'
                                                    GROUP BY a.teams_id
                                                    ORDER BY a.id ASC");
                            while($row= $qry->fetch_assoc()):   
                            $company_sub_name=  $row['company_sub_name'];
                            $dept_id=  $row['dept_id'];
                            $dept_name=  $row['dept_name'];
                            $description=  $row['description'];
                            $saving_cost=  $row['secretary_id'];
                            $impact=  $row['impact'];
                            $mentor=  $row['mentor'];
                            $management_id=  $row['management_id'];
                            $management_name=  $row['management_name'];
                            $saving_cost=  $row['saving_cost'];
                            $teams_id=  $row['teams_id'];
                            $teams_name=  $row['teams_name'];
                            $project_name=  $row['project_name'];
                            $project_id=  $row['project_id'];
                            $facilitator_id=  $row['facilitator_id'];
                            $approve1=$row['approve1'];
                            $date_approve1=$row['date_approve1'];
                            $description1=  $row['description1'];
                            $date_approve2=$row['date_approve2'];
                            $description2=  $row['description2'];

                            $target_indicator=  $row['target_indicator'];
                            $target_unit=  $row['target_unit'];
                            $target_baseline=  $row['target_baseline'];
                            $target_target=  $row['target_target'];
                            $target_ratio=  $row['target_ratio'];
                            $schedule_register=  $row['schedule_register'];
                            $schedule_plan=  $row['schedule_plan'];
                            $schedule_do=  $row['schedule_do'];
                            $schedule_action=  $row['schedule_action'];
                
                            $id=$_GET['id'];
                            ?> 
  
                    <div class="slideshow-container "> 
                        <div class="mySlides"> 
                             <form>      <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">  
                      
                                     <div class="row row-cols-1 row-cols-lg-2 g-4 ">
                                            <div class="col width-6 container-padding">  
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <h6><p style="color:green"><b>Edit Project</b></p></h6>
                                                    </div>
                                                </div> 
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox ">
                                                            <div class="inputText">Project name</div>
                                                            <input type="text" class="form-control is-valid" name="" value="<?php echo $project_name; ?>" class="input">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row"> 
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Project Description</div>
                                                            <input type="text" class="form-control is-valid" value="<?php echo $description; ?>"  name="" class="input">
                                                        </div>
                                                    </div>
                                                </div> 
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox ">
                                                          <div class="mb-10">
                                                             <div class="inputText">Manager</div> 
                                                                <select class="form-select  select2   form-select-solid is-valid" data-control="select2" data-placeholder="Select an option" name="management_id" id="management_id">
                                                                    <option selected ></option>
                                                                    <?php 
                                                                        $teams = $conn->query("SELECT * FROM management ");
                                                                        while($row= $teams->fetch_assoc()):
                                                                        ?>
                                                                    <option
                                                                        class="teams<?php echo $row['management_id'] ?>"
                                                                        role="<?php echo $row['management_id']; ?>"
                                                                        value="<?php echo $row['management_id'] ?>"
                                                                        <?php echo isset($management_id) && in_array($row['management_id'],explode(',',$management_id)) ? "selected" : '' ?>>
                                                                        <?php echo ucwords($row['management_name']) ?>
                                                                    </option>
                                                                    <?php endwhile; ?>
                                                                </select>    
                                                             </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Departemen</div> 
                                                            <select class="form-select  select2 is-valid" name="dept_id" id="dept_id">
                                                                        <option></option>
                                                                        <?php 
                                                                            $teams = $conn->query("SELECT * FROM m_dept");
                                                                            while($row= $teams->fetch_assoc()):
                                                                            ?>
                                                                        <option
                                                                            class="teams<?php echo $row['dept_id'] ?>"
                                                                            role="<?php echo $row['dept_id']; ?>"
                                                                            value="<?php echo $row['dept_id'] ?>"
                                                                            <?php echo isset($dept_id) && in_array($row['dept_id'],explode(',',$dept_id)) ? "selected" : '' ?>>
                                                                            <?php echo ucwords($row['dept_name']) ?>
                                                                        </option>
                                                                        <?php endwhile; ?>
                                                                    </select>
                                                        </div>
                                                    </div> 
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Company</div> 
                                                            <select class="form-control  select2 is-valid" name="company_id" id="company_id">
                                                                        <option></option>
                                                                        <?php 
                                                                            $teams = $conn->query("SELECT * FROM company");
                                                                            while($row= $teams->fetch_assoc()):
                                                                            ?>
                                                                        <option
                                                                            class="teams<?php echo $row['company_id'] ?>"
                                                                            role="<?php echo $row['company_id']; ?>"
                                                                            value="<?php echo $row['management_id'] ?>"
                                                                            <?php echo isset($company_id) && in_array($row['company_id'],explode(',',$company_id)) ? "selected" : '' ?>>
                                                                            <?php echo ucwords($row['company_sub_name']) ?>
                                                                        </option>
                                                                        <?php endwhile; ?>
                                                                    </select>
                                                        </div>
                                                    </div>
                                                </div> 
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Teams Name</div>
                                                               <select class="form-select  select2   form-select-solid is-valid" data-control="select2" data-placeholder="Select an option" name="teams_id" id="teams_id">
                                                                    <option selected ></option>
                                                                    <?php 
                                                                        $teams = $conn->query("SELECT * FROM team_list ");
                                                                        while($row= $teams->fetch_assoc()):
                                                                        ?>
                                                                    <option
                                                                        class="teams<?php echo $row['teams_id'] ?>"
                                                                        role="<?php echo $row['teams_id']; ?>"
                                                                        value="<?php echo $row['teams_id'] ?>"
                                                                        <?php echo isset($teams_id) && in_array($row['teams_id'],explode(',',$teams_id)) ? "selected" : '' ?>>
                                                                        <?php echo ucwords($row['teams_name']) ?>
                                                                    </option>
                                                                    <?php endwhile; ?>
                                                                </select>    
                                                            </div>
                                                    </div> 
                                                </div> 
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Mentor</div>
                                                            <?php $hasil = str_replace(","," ",$mentor); ?>
                                                            <select type="select" name="mentor[]" class="form-control form-control-sm select2 select2-offscreen" data-live-search="true" multiple required>
                                                                <option value="">-Pilih-</option>  <?php
                                                                $teams = $conn->query("SELECT DISTINCT * FROM  employee  GROUP BY employee_id");
                                                                while($row= $teams->fetch_assoc()):   
                                                                ?> 
                                                            <option class="form-control  is-valid" value="<?php echo $row['employee_name']; ?>"
                                                            <?php if(preg_match("/".$row['employee_name']."/i",$hasil)) { echo "selected";} ?>>
                                                            <?php echo $row['employee_name']; ?></option>  
                                                                <?php  endwhile; ?>
                                                            </select>  
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox ">
                                                            <div class="inputText">Project To</div>
                                                            <?php   $count ="SELECT * FROM project_list WHERE project_id='$project_id'";
                                                                    $result = mysqli_query($conn, $count);
                                                                    $jumlah = mysqli_num_rows($result);    ?>
                                                            <input type="text" class="form-control is-valid" name="" value="<?php echo $jumlah; ?>" class="input">
                                                                  
                                                        </div>
                                                    </div>
                                                </div>
                                               
                                            </div>   
                                           
                                            <div class="col  width-8 container-madding">   
                                                    <div class="row">
                                                        <div class="col-sm-8">
                                                            <h6><p style="color:green"><b>Target</b></p></h6>
                                                        </div>
                                                    </div> 
                                                    <div class="row g-2">
                                                              <div class="col-5  col-sm-3">
                                                                <div class="p-2 border bg-light">
                                                                    <div class="inputText">Indicator</div>
                                                                    <input type="text" class="form-control is-valid" name="target_indicator" id="target_indicator" value="<?php echo mb_strtoupper($target_indicator,'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px">
                                                                </div>
                                                              </div>  
                                                              <div class="col-5  col-sm-3">
                                                                <div class="p-2 border bg-light">
                                                                    <div class="inputText">Unit</div>
                                                                    <input type="text" class="form-control is-valid" name="target_unit" id="target_unit" value="<?php echo mb_strtoupper($target_unit,'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px">
                                                                </div>
                                                             </div>  
                                                              <div class="col-5  col-sm-3">
                                                                <div class="p-2 border bg-light">
                                                                    <div class="inputText">Baseline</div>
                                                                     <input type="text" class="form-control is-valid" name="target_baseline" id="target_baseline" value="<?php echo mb_strtoupper($target_baseline,'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px">
                                                                </div>
                                                              </div>  
                                                              <div class="col-5  col-sm-3">
                                                                <div class="p-2 border bg-light">
                                                                    <div class="inputText">Ratio</div>
                                                                    <input type="text" class="form-control is-valid" name="target_ratio" id="target_ratio" value="<?php echo mb_strtoupper($target_ratio,'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px">
                                                                </div>
                                                             </div> 
                                                     </div>  
                                                    <div class="row">
                                                        <div class="col-sm-4">
                                                            <h6><p style="color:green"><b>Schedule</b></p></h6>
                                                        </div>
                                                    </div> 
                                                    <div class="row g-2">
                                                              <div class="col-5  col-sm-3">
                                                                <div class="p-2 border bg-light">
                                                              <div class="inputText">Register</div>
                                                               <input type="date" class="form-control is-valid" name="schedule_register" id="schedule_register" value="<?php echo mb_strtoupper($schedule_register,'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px">
                                                               </div>
                                                              </div>  
                                                              <div class="col-5  col-sm-3">
                                                                <div class="p-2 border bg-light">
                                                              <div class="inputText">Plan</div>
                                                               <input type="date" class="form-control is-valid" name="schedule_plan" id="schedule_plan" value="<?php echo mb_strtoupper($schedule_plan,'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px">
                                                               </div>
                                                              </div>  
                                                              <div class="col-5  col-sm-3">
                                                                <div class="p-2 border bg-light">
                                                              <div class="inputText">Do</div>
                                                               <input type="date" class="form-control is-valid" name="schedule_do" id="schedule_do" value="<?php echo mb_strtoupper($schedule_do,'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px">
                                                               </div>
                                                              </div>  
                                                              <div class="col-5  col-sm-3">
                                                                <div class="p-2 border bg-light">
                                                              <div class="inputText">Action</div>
                                                               <input type="date" class="form-control is-valid" name="schedule_action" id="schedule_action" value="<?php echo mb_strtoupper($schedule_action,'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px">
                                                            </div>
                                                        </div> 
                                                    </div> 

                                                    <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Saving Cost</div>
                                                             <input type="text" class="form-control  is-valid" name="saving_cost" id="saving_cost" value="<?php echo $saving_cost; ?>" required="required"  style="background-color:white;margin-bottom:5px">
                                                        </div>  
                                                    </div>   
                                                 </div> 
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Facilitator</div>
                                                            <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$facilitator_id'"); 
                                                            while($row1= $qry1->fetch_assoc()): ?> 
                                                            <input type="text" class="form-control is-valid" name="teams_name" id="teams_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px" >
                                                            <?php endwhile; ?>  
                                                        </div>
                                                    </div> 
                                                </div>  
                                                    <div class="d-flex w-100 justify-content-center align-items-center">
                                                         <a class="btn btn-outline-success border-success" href="./index_team.php?page=schedule_edit&projects=<?php echo $project_id; ?>&id=<?php echo $id; ?>&pages=35" data-id="<?php echo $id; ?>"><i class="fa fa-edit"></i> Update</a>
                                                         &nbsp;&nbsp; <a href="javascript:history.go(-1)" class="btn btn-outline-warning border-warning">Back</a>       
                                                        </div>  
                                            </div> 
                                                  
                                      </div>
                              </form>    
                            </div>   
                  <!--<a class="prev" onclick="plusSlides(-1)">&#10094;</a>
                  <a class="prev" onclick="plusSlides(-1)"></a>
                 <a class="prev" href="#carousel-example" onclick="plusSlides(-1)" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span> 
                    </a>-->
                        </div>  
                  <?php endwhile; ?>   
                 <!--  <a class="next" onclick="plusSlides(1)">&#10095;</a> 
                 <a class="next" onclick="plusSlides(1)"></a> 
                    <a class="next" href="#carousel-example"  onclick="plusSlides(1)" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span> 
                    </a>-->
              </div> 
             </div>  
        </section>
<script>
    $(document).ready(function() {
    $('.teams_member').select2();
});
</script>
<script>
let slideIndex = 1;
showSlides(slideIndex);

function plusSlides(n) {
  showSlides(slideIndex += n);
}

function currentSlide(n) {
  showSlides(slideIndex = n);
}

function showSlides(n) {
  let i;
  let slides = document.getElementsByClassName("mySlides");
  let dots = document.getElementsByClassName("dot");
  if (n > slides.length) {slideIndex = 1}    
  if (n < 1) {slideIndex = slides.length}
  for (i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";  
  }
  for (i = 0; i < dots.length; i++) {
    dots[i].className = dots[i].className.replace(" active", "");
  }
  slides[slideIndex-1].style.display = "block";  
  dots[slideIndex-1].className += " active";
}
</script>
