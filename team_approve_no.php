<?php 
include 'db_connect.php' ;
 $pages=7; ?>   
 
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

        <section> 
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
                    $teams=$_GET['teams'];   
                    $id=$_GET['id'];   
                    if($_SESSION['login_jabatan'] == 206){
                        $where = " where manager_id = '{$_SESSION['login_id']}' ";
                    }elseif($_SESSION['login_jabatan'] == 3){
                        $where = " where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
                    }
                    $qry = $conn->query("SELECT *  FROM team_list a 
                                    LEFT JOIN employee d ON a.facilitator_id=d.employee_id OR a.secretary_id=d.employee_id oR a.leader_id=d.employee_id
                                    left join m_dept b ON a.dept_id=b.dept_id  
                                    LEFT JOIN company e ON e.company_id=a.company_id  
                                    WHERE  a.teams_id =  '$teams' 
                                    GROUP BY a.teams_id
                                    ORDER BY a.id ASC");
                    while($row= $qry->fetch_assoc()):  
                    $leader_id=  $row['leader_id'];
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
                             <form>  
                                     <div class="row row-cols-1 row-cols-lg-2 g-4 ">
                                            <div class="col width-6 container-padding">  
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <h6><p style="color:green"><b>Approve Team</b></p></h6>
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
                                                            <input type="text" class="form-control is-valid" value="<?php echo $dept_name; ?>"  name="" class="input">
                                                        </div>
                                                    </div> 
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Manager</div>
                                                            <input type="text" class="form-control is-valid" value="<?php echo $dept_name; ?>"  name="" class="input">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Leader</div>
                                                            <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$leader_id'"); 
                                                                while($row1= $qry1->fetch_assoc()): ?> 
                                                            <input type="text" class="form-control is-valid" name="teams_name" id="teams_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
                                                                    <?php endwhile; ?>  
                                                        </div>
                                                    </div> 
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Secretary</div>
                                                            <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$secretary_id'"); 
                                                                while($row1= $qry1->fetch_assoc()): ?> 
                                                            <input type="text" class="form-control is-valid" name="teams_name" id="teams_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
                                                                    <?php endwhile; ?>  
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Facilitator</div>
                                                            <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$facilitator_id'"); 
                                                            while($row1= $qry1->fetch_assoc()): ?> 
                                                            <input type="text" class="form-control is-valid" name="teams_name" id="teams_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
                                                            <?php endwhile; ?>  
                                                        </div>
                                                    </div> 
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-6 w-100">
                                                        <div class="inputBox">
                                                            <div class="inputText">Teams Member</div>
                                                            <?php $hasil = str_replace(","," ",$teams_member); ?> 
                                                            <input type="text" class="form-control is-valid" name="teams_member" id="teams_member" value="<?php echo mb_strtoupper($teams_member,'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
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
                                                </div>  
                                                <br>
                                                 <div class="d-flex w-100 justify-content-center align-items-center">
                                                         <a class="btn btn-outline-success border-success" href="./index_team.php?page=team_edit&teams=<?php echo $row['teams_id'] ?>&id=<?php echo $row['id'] ?>&pages=9" data-id="<?php echo $row['id'] ?>"><i class="fa fa-edit"></i> Edit</a>
                                                
                                                  <?php if($_SESSION['login_jabatan'] == 206 && $approve1!=0):  ?>
                                                        <div class="container">
                                                            <div class="row g-0">
                                                                <div class="col-sm-6"> 
                                                                    <img src="assets/img/approved.png" alt="..." > 
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <div class="card-body">
                                                                        <h5 class="card-title">
                                                                        <small><b>Note : </b></small>
                                                                        </h5>
                                                                        <p class="card-text"><small><?php echo $description1; ?></small></p>
                                                                        <span class="badge rounded-pill bg-dark"><?php echo $date_approve1;?></span>
                                                                    </div> 
                                                                </div>
                                                            </div>
                                                        </div> 
                                                        <?php else : ?>
                                                        
                                                        <div id="feedback"> 
                                                            <button type="button" class="btn btn-outline-danger border-danger"
                                                            data-toggle="modal" data-target="#feedback-modal"><i class="fa fa-plus"></i>&nbsp;&nbsp;Approved
                                                            </button> 
                                                        </div>  
                                                        </br>
                                                    <?php endif; ?>
                                                    </div>      </div>   
                                                 
                                                
                                            </div> 
                                          
                                    </div>
                              </form>    
                            </div>   
                            <br>
      <div id="feedback">
                 	<div id="feedback-modal"  tabindex="-1" role="dialog" class="modal fade" role="dialog">
                     <div class="modal-dialog">
                         <div class="modal-content">				
                              <div class="modal-header modal-header-success">
                                <h5 class="modal-title">Approved Team</h5>&nbsp;&nbsp;<span aria-hidden="true"><i class="fas fa-file-signature"></i></span>
                              </div> 
                              <div class="modal-body">  
                                  <form id="myForm" action="approve1_team.php" method="POST">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          
                                      <input type="hidden"  name="teams_id" value="<?php echo isset($teams_id) ? $teams_id : '' ?>"> 
                                      <strong>Teams Name</strong> 
                                      <input type="text" name="teams_name" class="form-control" readonly value="<?php echo isset($teams_name) ? $teams_name : '' ?>">
                                      <br/><strong>Facilitator Name</strong> <?php  
                                                  $facs = $conn->query("SELECT employee_name FROM employee WHERE employee_id =  '".$facilitator_id."'");
                                                  while($rbw=$facs->fetch_assoc()): ?>
                                      <input type="text" name="facilitator_id" class="form-control" readonly value="<?php  echo $rbw['employee_name']; ?>">
                                      <?php endwhile; ?>
                                      <br/><strong>Note</strong> 					
                                      <textarea id="description" name="description"  class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
                                  </div>		 
                                  <div class="modal-footer">
                                    <button type="submit" name="submit1" class="btn btn-success" value="Submit" onClick="myFunction()"><i class="fa fa-fw fa-check"></i>Approve</button>
                                    <a href="#" class="btn" data-dismiss="modal">Close</a>
                                  </div> 
                            </form>	 
                          </div>   
                      </div>  
                  </div>  
              </div>    
                  <?php endwhile; ?>    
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
