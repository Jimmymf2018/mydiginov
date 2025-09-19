<?php 
include 'db_connect.php' ;
 $pages=9; ?>   
 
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

        <section > 
             <div class="row" style="background-color:#ebfff0;">
                 <div class="col1" style="background-color:#ebfff0;">
                   <br>
                    <b><span class="d-flex justify-content-center">Team Register</span></b> <br>
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-microsoft-teams  text-success" style="font-size:5rem" viewBox="0 0 16 16">
                        <path d="M9.186 4.797a2.42 2.42 0 1 0-2.86-2.448h1.178c.929 0 1.682.753 1.682 1.682v.766Zm-4.295 7.738h2.613c.929 0 1.682-.753 1.682-1.682V5.58h2.783a.7.7 0 0 1 .682.716v4.294a4.197 4.197 0 0 1-4.093 4.293c-1.618-.04-3-.99-3.667-2.35Zm10.737-9.372a1.674 1.674 0 1 1-3.349 0 1.674 1.674 0 0 1 3.349 0Zm-2.238 9.488c-.04 0-.08 0-.12-.002a5.19 5.19 0 0 0 .381-2.07V6.306a1.692 1.692 0 0 0-.15-.725h1.792c.39 0 .707.317.707.707v3.765a2.598 2.598 0 0 1-2.598 2.598h-.013Z"/>
                        <path d="M.682 3.349h6.822c.377 0 .682.305.682.682v6.822a.682.682 0 0 1-.682.682H.682A.682.682 0 0 1 0 10.853V4.03c0-.377.305-.682.682-.682Zm5.206 2.596v-.72h-3.59v.72h1.357V9.66h.87V5.945h1.363Z"/>
                    </svg> </a>   </center><br></span>
                     
                    <a href="./index_team.php?page=team_register&pages=8" class="d-flex justify-content-center">
                    <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </svg></span>&nbsp;<span class="d-flex"> Team Register</span>
                    </a>  
                 </div> 
                    <div class="col2"  style="background-color:#ebf2df;position:relative;">   
                    <?php
                    $i = 1;
                    $where = "";
                    $teams = $_GET['teams'];
                    if($_SESSION['login_jabatan'] == 206){
                        $where = " where manager_id = '{$_SESSION['login_id']}' ";
                    }elseif($_SESSION['login_jabatan'] == 3){
                        $where = " where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
                    }
                    $qry = $conn->query("SELECT *  FROM team_list a 
                                    LEFT JOIN employee d ON a.facilitator_id=d.employee_id OR a.secretary_id=d.employee_id oR a.leader_id=d.employee_id
                                    left join m_dept b ON a.dept_id=b.dept_id  
                                    LEFT JOIN company e ON e.company_id=a.company_id  
                                    WHERE a.teams_id ='".$teams."'
                                    GROUP BY a.teams_id
                                    ORDER BY a.id ASC");
                    while($row= $qry->fetch_assoc()):  
                    $leader_id=  $row['leader_id'];
                    $dept_id=  $row['dept_id'];
                    $dept_name=  $row['dept_name'];
                    $facilitator_id=  $row['facilitator_id'];
                    $secretary_id=  $row['secretary_id'];
                    $teams_id=  $row['teams_id'];
                    $teams_name=  $row['teams_name'];
                    $file_dok=  $row['file_dok'];
                    $slogan_teams=  $row['slogan_teams'];

                    $approve1=$row['approve1'];
                    $date_approve1=$row['date_approve1'];
                    $description1=  $row['description1'];
                    $date_approve2=$row['date_approve2'];
                    $description2=  $row['description2'];

                    $teams_member=$row['teams_member'];
                    $arrteams_member=array_map('strval', explode(',', $teams_member));
                    $array = implode(",",$arrteams_member);
                    ?>      
                    <div class="slideshow-container "> 
                        <div class="mySlides"> 
                             <form  action="update_team.php" method="POST"  id="manage-team"  enctype="multipart/form-data">  
                                <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">   
                                    <input type="hidden" name="teams_id" value="<?php echo isset($teams_id) ? $teams_id : '' ?>">  
                                    <input type="hidden" name="file_dok" value="<?php echo isset($file_dok) ? $file_dok : '' ?>">  
                                    <input type="hidden" name="company_id" value="<?php echo isset($_SESSION['login_company_id']) ? $_SESSION['login_company_id']: '' ?>">   
                                    
                                     <div class="row row-cols-1 row-cols-lg-2 g-4 ">
                                            <div class="col width-6 container-padding">  
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <h6><p style="color:green"><b>Edit Team</b></p></h6>
                                                    </div>
                                                </div> 
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox ">
                                                            <div class="inputText">Team name</div>
                                                            <input type="text" class="form-control is-valid" name="" value="<?php echo $teams_name; ?>" class="input">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row"> 
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Slogan Teams</div>
                                                            <input type="text" class="form-control is-valid" value="<?php echo $slogan_teams; ?>"  name="" class="input">
                                                        </div>
                                                    </div>
                                                </div> 
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Departemen</div>
                                                            <select class="select2-container form-control select2" aria-hidden="true"  data-width="100%" name="dept_id" id="dept_id">
                                                                    <?php 
                                                                    $teams = $conn->query("SELECT * FROM m_dept");
                                                                    while($row= $teams->fetch_assoc()):
                                                                    ?>
                                                                    <option   class="teams<?php echo $row['dept_id'] ?>"    role="<?php echo $row['dept_id']; ?>" value="<?php echo $row['dept_id'] ?>" <?php echo isset($dept_id) && in_array($row['dept_id'],explode(',',$dept_id)) ? "selected" : '' ?>><?php echo ucwords($row['dept_name']) ?></option>
                                                                    <?php endwhile; ?>
                                                         </select>
                                                        </div>
                                                    </div> 
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Manager</div>
                                                            <select class="select2-container form-control select2" aria-hidden="true" data-width="100%" name="management_id" id="management_id">
                                                                    <?php 
                                                                    $teams = $conn->query("SELECT * FROM management");
                                                                    while($row= $teams->fetch_assoc()):
                                                                    ?>
                                                                    <option   class="teams<?php echo $row['management_id'] ?>"    role="<?php echo $row['management_id']; ?>" value="<?php echo $row['management_id'] ?>" <?php echo isset($management_id) && in_array($row['management_id'],explode(',',$management_id)) ? "selected" : '' ?>><?php echo ucwords($row['management_name']) ?></option>
                                                                    <?php endwhile; ?>
                                                         </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Leader</div> 
                                                                <select class="form-control  select2" name="leader_id" id="leader_id">
                                                                    <option></option>
                                                                    <?php 
                                                                        $teams = $conn->query("SELECT * FROM employee ");
                                                                        while($row= $teams->fetch_assoc()):
                                                                        ?>
                                                                    <option
                                                                        class="teams<?php echo $row['employee_id'] ?>"
                                                                        role="<?php echo $row['employee_id']; ?>"
                                                                        value="<?php echo $row['employee_id'] ?>"
                                                                        <?php echo isset($leader_id) && in_array($row['employee_id'],explode(',',$leader_id)) ? "selected" : '' ?>>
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
                                                            <div class="inputText">Secretary</div>
                                                            <select class="form-control  select2" name="secretary_id" id="secretary_id">
                                                                    <option></option>
                                                                    <?php 
                                                                        $teams = $conn->query("SELECT * FROM employee ");
                                                                        while($row= $teams->fetch_assoc()):
                                                                        ?>
                                                                    <option
                                                                        class="teams<?php echo $row['employee_id'] ?>"
                                                                        role="<?php echo $row['employee_id']; ?>"
                                                                        value="<?php echo $row['employee_id'] ?>"
                                                                        <?php echo isset($secretary_id) && in_array($row['employee_id'],explode(',',$secretary_id)) ? "selected" : '' ?>>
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
                                                            <div class="inputText">Facilitator</div>
                                                            <select class="form-control  select2" name="facilitator_id" id="facilitator_id">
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
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Teams Member</div>
                                                            <?php $hasil = str_replace(","," ",$teams_member); ?>  
                                                                <select type="select" name="teams_member[]" class="form-control form-control-sm select2 select2-offscreen" data-live-search="true" style="width:481px;background-color:white;margin-bottom:5px" multiple required>
                                                            
                                                                <option value="">-Pilih-</option>  <?php
                                                                    $teams = $conn->query("SELECT DISTINCT * FROM  employee  GROUP BY employee_id");
                                                                    while($row= $teams->fetch_assoc()):   
                                                                ?> 
                                                                <option value="<?php echo $row['employee_name']; ?>"
                                                                <?php if(preg_match("/".$row['employee_name']."/i",$hasil)) { echo "selected";} ?>>
                                                                <?php echo $row['employee_name']; ?></option>  
                                                                <?php  endwhile; ?>
                                                                </select> 
                                                        </div>
                                                    </div> 
                                                </div>   
                                            <!--    <div class="row">
                                                    <div class="col-sm-6">
                                                    <button class="btn btn-primary" type="submit">Submit form</button> 
                                                    </div>
                                                </div>-->
                                            </div>   
                                            <div class="col  width-6 container-madding">   
                                                <div> 
                                                        <img class="grid_image mx-auto d-block img-fluid img-thumbnail img" src="assets/uploads/tim/<?php echo $file_dok; ?>" width="313px" height="178px" alt="<?php echo $file_dok; ?>" >
                                                </div>  <br><div class="d-flex w-100 justify-content-center align-items-center">  
                                                <input type="submit" name="submit" class="btn btn-outline-info border-info"  value="Update">
                                            </div>
                                            </div> 
                                            
                                    </div>
                              </form>    
                            </div>   
                  <!--<a class="prev" onclick="plusSlides(-1)">&#10094;</a>
                  <a class="prev" onclick="plusSlides(-1)"></a>
                 <a class="prev" href="#carousel-example" onclick="plusSlides(-1)" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span> 
                    </a> -->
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
