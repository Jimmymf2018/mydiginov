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
/*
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
}*/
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
                            ?>
  
                    <div class="slideshow-container "> 
                        <div class="mySlides"> 
                             <form>      <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">  
                      
                                     <div class="row row-cols-1 row-cols-lg-2 g-4 ">
                                            <div class="col width-6 container-padding">  
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <h6><p style="color:green"><b>Project</b></p></h6>
                                                    </div>
                                                </div> 
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox ">
                                                            <div class="inputText">Project name</div>
                                                            <input type="text" class="form-control is-valid" name="" value="" class="input">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row"> 
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Project Description</div>
                                                            <input type="text" class="form-control is-valid" value=""  name="" class="input">
                                                        </div>
                                                    </div>
                                                </div> 
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox ">
                                                          <div class="mb-10">
                                                             <div class="inputText">Manager</div> 
                                                                <select class="form-select form-select-solid is-valid" data-control="select2" data-placeholder="Select an option" name="management_id" id="management_id">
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
                                                            <select class="form-select is-valid" name="dept_id" id="dept_id">
                                                                        <option selected></option>
                                                                        <?php 
                                                                            $teams = $conn->query("SELECT * FROM m_dept");
                                                                            while($row= $teams->fetch_assoc()):
                                                                            ?>
                                                                        <option
                                                                            class="teams<?php echo $row['dept_id'] ?>"
                                                                            role="<?php echo $row['dept_id']; ?>"
                                                                            value="<?php echo $row['dept_id']; ?>"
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
                                                            <select class="form-select  is-valid" 
                                                                        name="company_id" id="company_id">
                                                                        <option></option>
                                                                        <?php 
                                                                            $comp = $conn->query("SELECT * FROM company");
                                                                            while($row= $comp->fetch_assoc()):
                                                                            ?>
                                                                        <option
                                                                            class="teams<?php echo $row['company_id'] ?>"
                                                                            role="<?php echo $row['company_id']; ?>"
                                                                            value="<?php echo $row['company_id'] ?>"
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
                                                            <select class="form-control  form-select-solid is-valid" name="teams_id" id="teams_id" required>
                                                                <option value=""></option>
                                                                <?php
                                                                $fakultas = mysqli_query($conn,"select * from team_list");
                                                                while($f = mysqli_fetch_array($fakultas)){
                                                                    ?>
                                                                    <option value="<?php echo $f['teams_id'] ?>"><?php echo $f['teams_name']; ?></option>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div> 
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Mentor</div>  
                                                            <select class="form-control select2"    form-select-solid is-valid name="mentor[]" id="mentor"   multiple>
                                                                    <?php 
                                                                    $teams = $conn->query("SELECT * FROM employee  ");
                                                                    while($row= $teams->fetch_assoc()):
                                                                    ?>
                                                                <option
                                                                    class="teams<?php echo $row['employee_name'] ?>"
                                                                    role="<?php echo $row['employee_name']; ?>"
                                                                    value="<?php echo $row['employee_name'] ?>"
                                                                    <?php echo isset($employee_name) && in_array($row['employee_name'],explode(',',$employee_name)) ? "selected" : '' ?>>
                                                                    <?php echo ucwords($row['employee_name']) ?>
                                                                </option>
                                                                <?php endwhile; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox ">
                                                            <div class="inputText">Project To</div> 
                                                            <input type="text" class="form-control is-valid" name="" value="1" class="input" disabled>
                                                                  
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
                                                                    <input type="text" class="form-control is-valid" name="target_indicator" id="target_indicator" value="" required="required"  style="background-color:white;margin-bottom:5px">
                                                                </div>
                                                              </div>  
                                                              <div class="col-5  col-sm-3">
                                                                <div class="p-2 border bg-light">
                                                                    <div class="inputText">Unit</div>
                                                                    <input type="text" class="form-control is-valid" name="target_unit" id="target_unit" value="" required="required"  style="background-color:white;margin-bottom:5px">
                                                                </div>
                                                             </div>  
                                                              <div class="col-5  col-sm-3">
                                                                <div class="p-2 border bg-light">
                                                                    <div class="inputText">Baseline</div>
                                                                     <input type="text" class="form-control is-valid" name="target_baseline" id="target_baseline" value="" required="required"  style="background-color:white;margin-bottom:5px">
                                                                </div>
                                                              </div>  
                                                              <div class="col-5  col-sm-3">
                                                                <div class="p-2 border bg-light">
                                                                    <div class="inputText">Ratio</div>
                                                                    <input type="text" class="form-control is-valid" name="target_ratio" id="target_ratio" value="" required="required"  style="background-color:white;margin-bottom:5px">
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
                                                               <input type="date" class="form-control is-valid" name="schedule_register" id="schedule_register" value="" required="required"  style="background-color:white;margin-bottom:5px">
                                                               </div>
                                                              </div>  
                                                              <div class="col-5  col-sm-3">
                                                                <div class="p-2 border bg-light">
                                                              <div class="inputText">Plan</div>
                                                               <input type="date" class="form-control is-valid" name="schedule_plan" id="schedule_plan" value="" required="required"  style="background-color:white;margin-bottom:5px">
                                                               </div>
                                                              </div>  
                                                              <div class="col-5  col-sm-3">
                                                                <div class="p-2 border bg-light">
                                                              <div class="inputText">Do</div>
                                                               <input type="date" class="form-control is-valid" name="schedule_do" id="schedule_do" value="" required="required"  style="background-color:white;margin-bottom:5px">
                                                               </div>
                                                              </div>  
                                                              <div class="col-5  col-sm-3">
                                                                <div class="p-2 border bg-light">
                                                              <div class="inputText">Action</div>
                                                               <input type="date" class="form-control is-valid" name="schedule_action" id="schedule_action" value="" required="required"  style="background-color:white;margin-bottom:5px">
                                                            </div>
                                                        </div> 
                                                    </div> 

                                                    <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Saving Cost</div>
                                                             <input type="text" class="form-control  is-valid" name="saving_cost" id="saving_cost" value="" required="required"  style="background-color:white;margin-bottom:5px">
                                                        </div>  
                                                    </div>   
                                                 </div> 
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Facilitator</div>
                                                             <select class="form-control" name="facilitator_id" id="facilitator_id" required>		 
                                                            </select>
                                                        </div>
                                                    </div> 
                                                </div>  
                                                    <div class="d-flex w-100 justify-content-center align-items-center">
                                                         <a class="btn btn-outline-success border-success" href="./index_team.php?page=schedule_edit&projects=<?php echo $project_id; ?>&id=<?php echo $id; ?>&pages=35" data-id="<?php echo $id; ?>"><i class="fa fa-edit"></i> Update</a>
                                                    </div>  
                                            </div>  
                                      </div>
                              </form>    
                            </div>    
                        </div>    
                   </div> 
             </div> 
<script type="text/javascript"> 
  /*  
    $(document).ready(function(){
    $('#teams_id').change(function(){
        var teams_id = $(this).val();
        $.ajax({
            method: 'POST',
            url: "select_teams.php",
            data: {
                'teams_id' : teams_id
            },
            dataType:'json',
            success: callback = function(data, textStatus, xhr)
            {
                $('#facilitator_id').val(data.facilitator_id);
            }
        });

    });
});*/
</script>

<script>
/*$(document).ready(function(){
   $('#teams_id').change(function(){
   var teams_id = $(this).val();
   var data_String;
    data_String = 'teams_id='+teams_id;
    $.post('select_teams.php',data_String,function(data){
          var data= jQuery.parseJSON(data);
           $('#facilitator_id').val(data.facilitator_id)
       });
   });
 });*/
</script>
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
