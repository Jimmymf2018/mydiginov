<?php 
include 'db_connect.php' ;
 $pages=10; ?>     

 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
body {font-family: Arial, Helvetica, sans-serif;}
* {box-sizing: border-box;}

.input-container {
  display: -ms-flexbox; /* IE10 */
  display: flex;
  width: 100%;
  margin-bottom: 15px;
}

.icon {
  padding: 10px; 
  color: black;
  min-width: 50px;
  text-align: center;
}

.input-field {
  width: 100%;
  padding: 10px;
  outline: none;
}

.input-field:focus {
  border: 2px solid;
}

/* Set a style for the submit button */ 

.btn:hover {
  opacity: 1;
}
</style>
   <div class="container-fluid myScrollableDiv" style="margin-top: 10px;"> 
            <div class="row row-cols-auto" >
                <div class="col col-xl-2 col-sm-2  px-2 px-0"  style="background-color:#ebfff0;">
                  <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-4 text-white">
                  <center>     <a href="#" class="d-flex align-items-center pb-3 mb-md-0 me-md-auto text-black">
                          <b><span class="fs-5 d-none d-sm-inline">Project Register</span></b>
                      </a> 
                    <a ref="#" class="fs-5 d-none d-sm-inline"><i class="bi-microsoft-teams text-success"  style="font-size:5rem"></i></a>
                    <ul class="nav nav-pills red flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start tengah" id="menu">
                         <li>
                            <a href="./index_mng.php?page=project_list&pages=9" class="nav-link align-middle px-0">
                                <i class="fs-4 bi-check-circle"></i> <span class="ms-1 d-none d-sm-inline">Project Registered</span>
                            </a>
                         </li>  
                    </ul> 
                </div> </center>
            </div>
    <div class="col-10" style="text-align: justify;">  
      <div class="header-wrapper "> 
        <div id="header_left" class="card">
           <div class="content">
           <?php
              $i = 1;
               //$stat = array("Pending","Started","On-Progress","On-Hold","Over Due","Done");
              $where = "";
              if($_SESSION['login_jabatan'] == 206){
                  $where = " where manager_id = '{$_SESSION['login_id']}' ";
              }elseif($_SESSION['login_jabatan'] == 3){
                  $where = " where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
              }
              $projects = $_GET['projects'];
              $qry = $conn->query("SELECT *  FROM project_list a 
                                    LEFT JOIN m_dept b ON a.dept_id=b.dept_id  
                                    LEFT JOIN team_list c ON a.teams_id=c.teams_id
                                    LEFT JOIN project_target d ON a.project_id=d.project_id
                                    LEFT JOIN schedule_time f ON a.project_id=f.project_id
                                    LEFT JOIN company e ON e.company_id=a.company_id 
                                    WHERE a.project_id='$projects' 
                                    GROUP BY a.teams_id
                                    ORDER BY a.id ASC");
              while($row= $qry->fetch_assoc()):  
              $company_sub_name=  $row['company_sub_name'];
              $dept_name=  $row['dept_name'];
              $description=  $row['description'];
              $saving_cost=  $row['secretary_id'];
              $impact=  $row['impact'];
              $mentor=  $row['mentor'];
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
  
              ?> 
     
    <!--  <a class="btn btn-block btn-sm btn-success btn-flat border-success" href="./index_mng.php?page=approve_team&teams=<?php echo $row['project_id'] ?>&id=<?php echo $row['id'] ?>&pages=4" data-id="<?php echo $row['id'] ?>"><i class="fa fa-check"></i>  Approved</a>-->
                            
               
<div class="col-12" style="text-align: justify;"> 
<div class="content">
    <br>
    <p><b><h6>EDIT SCHEDULE</b></h6></p>
  <div class="testbox">   
  <form action="update_project.php" method="POST"  id="manage-team"  style="background-color:#ebf2df;">
         <div class="row">
                <div class="column"> 
                    <div class="input-group-prepend">
                          <span class="input-group-text mytext"  id="basic-addon3">Register</span>
                          <input type="text" class="form-control" pattern="\d{4}-\d{2}-\d{2}"  id="schedule_register"  name="schedule_register"    value="<?php echo $schedule_register;?>" style="background-color:#DFFFDC;margin-bottom:5px" >
                      </div>   
                    <div class="input-group-prepend">
                          <span class="input-group-text mytext">Plan</span>  
                            <input type="text" class="form-control" name="schedule_plan" pattern="\d{4}-\d{2}-\d{2}" id="schedule_plan" value="<?php echo $schedule_plan;?>">
                       </div>    
                    <div class="input-group-prepend">
                        <span for=""  class="input-group-text mytext">Do</span>   
                      <input type="text" class="form-control" pattern="\d{4}-\d{2}-\d{2}"  name="schedule_do" id="schedule_do" aria-describedby="basic-addon3"  value="<?php echo $schedule_do; ?>" required="required"  style="background-color:white;margin-bottom:5px" >
                          </div> 
                    <div class="input-group-prepend">
                        <span  for="" class="input-group-text mytext">Action</span>  
                        <input type="text" class="form-control" pattern="\d{4}-\d{2}-\d{2}" name="schedule_action" id="schedule_action" value="<?php echo $schedule_action; ?>" required="required"  style="background-color:white;margin-bottom:5px" >
                      </div>    
                       
                  </div>     
                <!--  <div class="column"> 
                        <div><h5><b style="color:green"><i>Target</i></b></h5></div> 
                        <div class="input-group-prepend">
                            <span  for="" class="input-group-text mytext">Indicator</span>  
                            <input type="text" class="form-control" name="target_indicator" id="target_indicator" value="<?php echo $target_indicator; ?>" required="required"  style="background-color:white;margin-bottom:5px" >
                        </div>   
                    
                        <div class="input-group-prepend">
                            <span  for="" class="input-group-text mytext">Unit</span>  
                            <input type="text" class="form-control" name="target_unit" id="target_unit" value="<?php echo $target_unit; ?>" required="required"  style="background-color:white;margin-bottom:5px" >
                        </div>   
                    
                        <div class="input-group-prepend">
                            <span  for="" class="input-group-text mytext">Target</span>  
                            <input type="text" class="form-control" name="target_target" id="target_target" value="<?php echo $target_target; ?>" required="required"  style="background-color:white;margin-bottom:5px" >
                        </div>   
                    
                        <div class="input-group-prepend">
                            <span  for="" class="input-group-text mytext">Ratio</span>  
                            <input type="text" class="form-control" name="target_ratio" id="target_ratio" value="<?php echo $target_ratio; ?>" required="required"  style="background-color:white;margin-bottom:5px" >
                        </div>   
                        <div><h5><b style="color:green"><i>Schedule</i></b></h5></div> 
                        <div class="input-group-prepend">
                            <span  for="" class="input-group-text mytext">Register</span>  
                            <input type="text" class="form-control" name="schedule_register" id="schedule_register" value="<?php echo $schedule_register; ?>" required="required"  style="background-color:white;margin-bottom:5px" >
                        </div>    
                        <div class="input-group-prepend">
                            <span  for="" class="input-group-text mytext">Plan</span>  
                            <input type="text" class="form-control" name="schedule_plan" id="schedule_plan" value="<?php echo $schedule_plan; ?>" required="required"  style="background-color:white;margin-bottom:5px" >
                        </div>    
                        <div class="input-group-prepend">
                            <span  for="" class="input-group-text mytext">Do</span>  
                            <input type="text" class="form-control" name="schedule_do" id="schedule_do" value="<?php echo $schedule_do; ?>" required="required"  style="background-color:white;margin-bottom:5px" >
                        </div>    
                        <div class="input-group-prepend">
                            <span  for="" class="input-group-text mytext">Action</span>  
                            <input type="text" class="form-control" name="schedule_action" id="schedule_action" value="<?php echo $schedule_action; ?>" required="required"  style="background-color:white;margin-bottom:5px" >
                        </div>  
                      
                    </div>-->
                </div>  <div class="btn-block"> 
                    <button type="submit"  name="submit" class="btn btn-outline-success">Update</button>
                        </div> 
            </form>
                           <!--   <?php if($approve1==1):?>
                            
                               <div class="col-sm-12">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text mytext"  id="basic-addon3">Date Approved : <?php echo $date_approve1;?></span>
 
                                  </div>  
                                 </div>   
                                <div class="col-sm-12">
                                  <div class="input-group-prepend">
                                      <span class="input-group-text mytext"  id="basic-addon3">Description : <?php echo $description1;?></span>
                                   </div>  
                                </div>   
                               <?php elseif($approve1==2): ?>
                                <div class="col-lg-12"> 
                                <div class="input-group-prepend">
                                    <span class="input-group-text mytext"  id="basic-addon3">Date Rejected :</span>
                                    <input type="text" class="form-control"  class=""id="basic-url" aria-describedby="basic-addon3" value="<?php echo $date_approve1;?>" style="background-color:white" disabled>
                                </div>   
                              </div>
                              <div class="col-lg-12"> 
                                <div class="input-group-prepend">
                                      <span class="input-group-text mytext"  id="basic-addon3">Description</span>
                                      <input type="text" class="form-control"  class=""id="basic-url" aria-describedby="basic-addon3" value="<?php echo $description1;?>" style="background-color:white" disabled>
                                  </div>   
                              </div> 
                              <?php else: ?>
                                <?php endif; ?>-->
                            </div>
                           </div>  
                          </div> 
                        </div>     
                      </div>  
                    </div>
                  </div> 
                  <?php endwhile; ?>    
                  </div>        
                </div>  
              </div>   
            </div> 
         </div>   
      </div>
  </div>
</div>
</div>
       
<!--side_menu-->
      </div>
    </div>
</div>
</div> 
<!-- Dots/bullets/indicators 
<div class="dot-container">
    <?php
        $sql = "SELECT * FROM team_list";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) { 
        while($row = $result->fetch_assoc()) { 
            $myid = $row["id"] ;  ?>
             <span class="dot" onclick="currentSlide(<?php echo $myid?>)"></span> 
    <?php }
            } ?>  -->

<script> 
$('.schedule_plan').datepicker({
    format: 'mm/dd/yyyy',
    startDate: '-3d'
});
</script>

<script>
  $( function() {
    $( "#schedule_plan" ).datepicker();
    $( "#schedule_do" ).datepicker();
    $( "#schedule_action" ).datepicker();
    $( "#schedule_register" ).datepicker();
  } );
  </script>
<script>
    var slideIndex = 1;
showSlides(slideIndex);

function plusSlides(n) {
  showSlides(slideIndex += n);
}

function currentSlide(n) {
  showSlides(slideIndex = n);
}

function showSlides(n) {
  var i;
  var slides = document.getElementsByClassName("mySlides");
  var dots = document.getElementsByClassName("dot");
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
</body>

</html>