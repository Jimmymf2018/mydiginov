<?php 
include 'db_connect.php' ;
 $pages=26; ?>   
 
 <style> 
 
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
    margin-top:-45px;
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
        margin-top:-45px;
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
                     
                    <a href="./index_team.php?page=project_list&pages=8" class="d-flex justify-content-center">
                    <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </svg></span>&nbsp;<span class="d-flex"> Project Registered</span>
                    </a>  
                 </div> 
                    <div class="col2"  style="background-color:#ebf2df;position:relative;">   
                  
  
                    <div class="slideshow-container "> 
                        <div class="mySlides"> 
                             <form  id="form" action="save_project.php" method="POST" id="manage-team"
                            enctype="multipart/form-data" >  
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
                                                            <input type="text" class="form-control is-valid" name="project_name" id="project_name" value="" class="input">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row"> 
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Project Description</div>
                                                            <input type="text" class="form-control is-valid" value=""  name="description"  id="description"  class="input">
                                                        </div>
                                                    </div>
                                                </div> 
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Departemen</div>
                                                            <select class="form-control  is-valid select2"
                                                                        name="dept_id" id="dept_id">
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
                                                            <select class="form-control  select2" name="company_id" id="company_id">
                                                                        <option></option>
                                                                        <?php 
                                                                            $teams = $conn->query("SELECT * FROM company");
                                                                            while($row= $teams->fetch_assoc()):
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
                                                            <div class="inputText">Manager</div>
                                                            <select class="form-control  select2" name="mgr_id" id="mgr_id">
                                                                        <option></option>
                                                                        <?php 
                                                                            $teams = $conn->query("SELECT * FROM management");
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
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Teams Name</div>
                                                            <select class="form-control  select2" name="teams_id" id="teams_id">
                                                                        <option></option>
                                                                        <?php 
                                                                            $teams = $conn->query("SELECT * FROM team_list");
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
                                                            <select class="form-control select2"  name="mentor[]" id="mentor"
                                                                multiple>
                                                                <option></option>
                                                                <?php 
                                                                    $teams = $conn->query("SELECT * FROM employee ");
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
                                                        <div class="inputBox">
                                                            <div class="inputText">impact</div>
                                                        <input type="text" class="form-control  is-valid" name="impact" id="impact" value="" required="required"  style="background-color:white;margin-bottom:5px" >
                                                    </div>  
                                                  </div>   
                                                </div> 
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Saving Cost</div>
                                                        <input type="text" class="form-control  is-valid" name="saving_cost" id="saving_cost" value="" required="required"  style="background-color:white;margin-bottom:5px" >
                                                    </div>  
                                                  </div>   
                                                </div> 
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Facilitator</div> 
                                                            <select class="form-control select2"  name="facilitator_id" id="facilitator_id">
                                                                        <option></option>
                                                                        <?php 
                                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                                            while($row= $teams->fetch_assoc()):
                                                                            ?>
                                                                        <option
                                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                                            role="<?php echo $row['employee_id']; ?>"
                                                                            value="<?php echo $row['employee_id'] ?>"
                                                                            <?php echo isset($facilitator_id) && in_array($row['employee_id'],explode(',',$facilitator_id)) ? "selected" : '' ?>>
                                                                            <?php echo ucwords($row['employee_name']) ?>
                                                                        </option>
                                                                        <?php endwhile; ?>
                                                                    </select>
                                                    </div> 
                                                </div>
                                                
                                            <!--    <div class="row">
                                                    <div class="col-sm-6">
                                                    <button class="btn btn-primary" type="submit">Submit form</button> 
                                                    </div>
                                                </div>-->
                                            </div>    
                                            <div class="d-flex w-100 justify-content-center align-items-center">  
                                                      <input type="submit" name="submit" class="btn btn-outline-success border-success"  value="Register">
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
                 <!--  <a class="next" onclick="plusSlides(1)">&#10095;</a> 
                 <a class="next" onclick="plusSlides(1)"></a>
                    <a class="next" href="#carousel-example"  onclick="plusSlides(1)" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span> 
                    </a> -->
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
