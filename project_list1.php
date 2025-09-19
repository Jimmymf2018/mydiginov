<?php 
include 'db_connect.php' ;
 $pages=9; ?>     
 
<style>
* {
  box-sizing: border-box;
}
.body {
  width:100%;
  margin-top:-10px;
  display: inline-flex;
  flex-wrap: wrap;
}
/* Create two equal columns that floats next to each other */
.column {
  float: center; 
  padding: 10px;
  height: 1000px; /* Should be removed. Only for demonstration */
}
  
@media (min-width: 88em) {
  .column-1 {
    width: 20%;  
  }
  .column-2 {
    width: 80%; 
  }
  .col3 {
    width: 40%;  
  }
  .col4 {
    width: 30%; 
  }
  .col5 {
    width: 30%; 
  }
  .columns {
  left: 10%;
    content:"";
    display: table;
    clear: both;
  }
}
/* Clear floats after the columns */
.row:after {
  content: "";
  display: table;
  clear: both;
}

/* Responsive layout - makes the two columns stack on top of each other instead of next to each other */
@media screen and (max-width: 1200px) {
  .column {
    width: 100%;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
  }
} 
.card {
      min-height: 41px;  
      background-color: #F3FFF4;
      padding: 50; 
      -webkit-border-radius: 4px;
      -moz-border-radius: 4px;
      border-radius: 4px;
      box-shadow: 0 4px 5px 0 rgba(0, 0, 0, 0.14), 0 1px 10px 0 rgba(0, 0, 0, 0.12), 0 2px 4px -1px rgba(0, 0, 0, 0.3);
    }
    .card-p {
      min-height: 41px;   
      background-color: #ebf2df;
      padding: 50; 
      -webkit-border-radius: 4px;
      -moz-border-radius: 4px;
      border-radius: 4px;
      box-shadow: 0 4px 5px 0 rgba(0, 0, 0, 0.14), 0 1px 10px 0 rgba(0, 0, 0, 0.12), 0 2px 4px -1px rgba(0, 0, 0, 0.3);
    }
 

</style>
<style type="text/css">
 .respcon {
   width: 5%;
   margin: auto;
}
</style>
</head>
<body> 
<div class="row  myScrollableDiv">
  <div class="column-1" style="background-color:#ebfff0;">
  <div class="container-fluid"><br>  <br>  
                            <b><span class="d-flex justify-content-center">Project Register</span></b> <br> 
                    <a ref="#" class="d-flex justify-content-center"><i class="bi-microsoft-teams text-success respcon"  width="100" height="100" style="font-size:5rem"></i></a>
                    <br>  <a  href="./index_mng.php?page=new_project&pages=11" class="d-flex justify-content-center">
                                <i class="fs-4 bi-check-circle"></i> <span class="ms-1 d-none d-sm-inline">Project Registered</span>
                            </a>  <br>  
                            <a  href="./index_mng.php?page=new_target&pages=13" class="d-flex justify-content-center">
                                <i class="fs-4 bi-check-circle"></i> <span class="ms-1 d-none d-sm-inline">Target Registered</span>
                            </a>  <br>
                            <a  href="./index_mng.php?page=new_target&pages=14" class="d-flex justify-content-center">
                                <i class="fs-4 bi-check-circle"></i> <span class="ms-1 d-none d-sm-inline">Schedule Registered</span>
                            </a>  <br>
  </div>
  </div>
  <div class="column-2" style="background-color:#ebf2df;"> 
      <div class="header-wrapper ">  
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
  
              $qry = $conn->query("SELECT *  FROM project_list a 
                                    LEFT JOIN m_dept b ON a.dept_id=b.dept_id  
                                    LEFT JOIN team_list c ON a.teams_id=c.teams_id
                                    LEFT JOIN project_target d ON a.project_id=d.project_id
                                    LEFT JOIN schedule_time f ON a.project_id=f.project_id
                                    LEFT JOIN company e ON e.company_id=a.company_id  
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
     
    <div class="container-fluid"   style="background-color:#ebf2df;margin-top: -10px;" >
        <div class="slideshow-container">
          <div class="mySlides">   
            <div class="container" >
                <div class="col-md-12">
                    <div class="row">   
                        <div class="container-fluid" style="background-color:#ebf2df;" >
                          <br> 
                           <!-- <div class="col-md-2 float-left">
                              <a class="btn btn-block btn-sm btn-outline-success btn-flat border-success" href="./index_mng.php?page=edit_project&projects=<?php echo $row['project_id'] ?>&id=<?php echo $row['id'] ?>&pages=6" data-id="<?php echo $row['id'] ?>"><i class="fa fa-edit"></i> Edit</a>
                            </div>  -->
                            <div class="col-md-2 float-right">  
                              <?php if($approve1==1):?>
                             <?php else : ?>
                                <a class="btn btn-block btn-sm btn-outline-info btn-flat border-info" href="./index_mng.php?page=approve_project&projects=<?php echo $row['project_id'] ?>&id=<?php echo $row['id'] ?>&pages=9" data-id="<?php echo $row['id'] ?>"><i class="fa fa-question"></i> Approve</a>
                              <?php endif; ?>
                            </div> 
                      </div>      
                    </div> 
                  <br>      <!--  <a class="btn btn-block btn-sm btn-success btn-flat border-success" href="./index_mng.php?page=approve_team&teams=<?php echo $row['project_id'] ?>&id=<?php echo $row['id'] ?>&pages=4" data-id="<?php echo $row['id'] ?>"><i class="fa fa-check"></i>  Approved</a>-->
                  <div class="card mx-auto">
                            <div class="card-header">
                              <b>Status</b>
                            </div>
                             <?php if($approve1==1):?> 
                               <div class="col-sm-12"   >
                                 <div class="input-group-prepend">
                                    <span class="input-group-text mytext" style="background-color:#F3FFF4;" id="basic-addon3">Date Approved : <b><?php echo $date_approve1;?><b></span>
                                  
                                   <span class="input-group-text mytext" style="background-color:#F3FFF4;" id="basic-addon3">Description : <b><?php echo $description1;?><b></span>
                                </div>  
                             </div>    
                             <?php endif; ?> 
                          </div>
                      </div> 
                  <div class="row row-cols-1 row-cols-lg-2 g-4 ">  
                    <div class="col3">
                        <input type="hidden" name="id" value="<?php echo isset($project_id) ? $project_id : '' ?>">  
                         <div class="container-fluid" style="background-color:#ebf2df;">  
                         <div class="card card-p mx-auto">
                            <div class="card-header">
                                <b style="color:green">Project</b> 
                            </div>
                          <div class="col-lg-12"> 
                            <div class="input-group-prepend">
                                  <span class="input-group-text mytext"  id="basic-addon3">Project Name</span>
                                  <input type="text" class="form-control"  class=""id="project_name" aria-describedby="basic-addon3" value="<?php echo $project_name;?>" style="background-color:#DFFFDC;margin-bottom:5px" disabled>
                            </div>   
                          </div> 
                          <div class="col-sm-12"> 
                            <div class="input-group-prepend">
                                  <span class="input-group-text mytext">Description</span>  
                                <textarea type="text" class="form-control " rows=3 name="description" id="description"  aria-describedby="basic-addon3" value="<?php echo $description;?>"  style="background-color:white;margin-bottom:5px" disabled required="required"><?php echo $description; ?></textarea>
                            </div>   
                          </div> 
                          <div class="col-sm-12"> 
                            <div class="input-group-prepend">
                                <span for=""  class="input-group-text mytext">Departemen</span>   
                              <input type="text" class="form-control" name="dept_name" id="dept_name" aria-describedby="basic-addon3"  value="<?php echo mb_strtoupper($row['dept_name'],'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
                                 </div>
                          </div>
                          <div class="col-sm-12"> 
                            <div class="input-group-prepend">
                                <span  for="" class="input-group-text mytext">Company</span>  
                               <input type="text" class="form-control" name="company_name" id="company_name" value="<?php echo mb_strtoupper($row['company_sub_name'],'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
                              </div>   
                          </div> 
                          <div class="col-sm-12"> 
                            <div class="input-group-prepend"> 
                              <span for="" class="input-group-text mytext">Teams Name</span>  
                                <input type="text" class="form-control" name="teams_name" id="teams_name" value="<?php echo mb_strtoupper($row['teams_name'],'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px" disabled> 
                             </div>   
                          </div>   
                          <div class="col-sm-12"> 
                            <div class="input-group-prepend"> 
                                <span for="" class="input-group-text mytext" style="text-align: right; background-color:#ebf2df;">Mentor</span>  
                                    <?php $hasil = str_replace(","," ",$mentor); ?>
                                <select type="select" name="mentor[]" class="form-control form-control-sm select2 select2-offscreen" data-live-search="true" disabled multiple required>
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
                          <div class="col-sm-12"> 
                                <div class="input-group-prepend">
                                    <span  for="" class="input-group-text mytext">Impact</span>  
                                    <input type="text" class="form-control" name="impact" id="impact" value="<?php echo $impact; ?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
                                </div>   
                            </div> 
                            <div class="col-sm-12"> 
                                <div class="input-group-prepend">
                                    <span  for="" class="input-group-text mytext">Facilitator</span>  
                                    <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$facilitator_id'"); 
                                        while($row1= $qry1->fetch_assoc()): ?> 
                                    <input type="text" class="form-control" name="facilitator_id" id="facilitator_id" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
                                    <?php endwhile; ?> 
                                </div>   
                            </div>     
                          </div>      
                       <a class="btn btn-outline-success btn-flat border-success" href="./index_mng.php?page=edit_project&projects=<?php echo $project_id; ?>&pages=6" data-id="<?php echo $id; ?>"><i class="fa fa-edit"></i> Edit Project</a>
                     </div>  
                     </div>       
                  <div class="col4">  
                     <div class="card card-p mx-auto">
                          <div class="card-header">
                             <b style="color:green">Target</b> 
                          </div>       
                          <div class="col-sm-12"> 
                                <div class="input-group-prepend">
                                    <span  for="" class="input-group-text mytext">Indicator</span>  
                                    <input type="text" class="form-control" name="target_indicator" id="target_indicator" value="<?php echo $target_indicator; ?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
                                </div>   
                            </div> 
                          <div class="col-sm-12"> 
                                <div class="input-group-prepend">
                                    <span  for="" class="input-group-text mytext">Unit</span>  
                                    <input type="text" class="form-control" name="target_unit" id="target_unit" value="<?php echo $target_unit; ?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
                                </div>   
                            </div> 
                            <div class="col-sm-12"> 
                                <div class="input-group-prepend">
                                    <span  for="" class="input-group-text mytext">Baseline</span>  
                                    <input type="text" class="form-control" name="target_target" id="target_target" value="<?php echo $target_target; ?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
                                </div>   
                            </div>
                          <div class="col-sm-12"> 
                                <div class="input-group-prepend">
                                    <span  for="" class="input-group-text mytext">Target</span>  
                                    <input type="text" class="form-control" name="target_baseline" id="target_baseline" value="<?php echo $target_baseline; ?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
                                </div>   
                            </div>
                            <div class="col-sm-12">
                                <div class="input-group-prepend">
                                    <span  for="" class="input-group-text mytext">Ratio</span>  
                                    <input type="text" class="form-control" name="target_ratio" id="target_ratio" value="<?php echo $target_ratio; ?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
                                </div>   
                            </div>  
                        </div>  
                        <a class="btn btn-outline-success btn-flat border-success" href="./index_mng.php?page=edit_target&projects=<?php echo $project_id; ?>&pages=6" data-id="<?php echo $row['id'] ?>"><i class="fa fa-edit"></i> Edit Target</a>
                    </div>       
                   <div class="col5">  
                      <div class="card card-p">
                          <div class="card-header">
                           <b style="color:green">Schedule</b> 
                          </div>        
                            <div class="col-sm-12">
                                <div class="input-group-prepend">
                                    <span  for="" class="input-group-text mytext">Register</span>  
                                    <input type="date" class="form-control" name="schedule_register" id="schedule_register" value="<?php echo $schedule_register; ?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
                                </div>   
                            </div> 
                            <div class="col-sm-12">
                                <div class="input-group-prepend">
                                    <span  for="" class="input-group-text mytext">Plan</span>  
                                    <input type="date" class="form-control" name="schedule_plan" id="schedule_plan" value="<?php echo $schedule_plan; ?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
                                </div>   
                            </div> 
                            <div class="col-sm-12">
                                <div class="input-group-prepend">
                                    <span  for="" class="input-group-text mytext">Do</span>  
                                    <input type="date" class="form-control" name="schedule_do" id="schedule_do" value="<?php echo $schedule_do; ?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
                                </div>   
                            </div> 
                            <div class="col-sm-12">
                                <div class="input-group-prepend">
                                    <span  for="" class="input-group-text mytext">Action</span>  
                                    <input type="date" class="form-control" name="schedule_action" id="schedule_action" value="<?php echo $schedule_action; ?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
                                </div>   
                            </div>   
                       </div>
                      <a class="btn btn-outline-success btn-flat border-success" width="50" href="./index_mng.php?page=edit_schedule&projects=<?php echo $project_id; ?>&pages=6" data-id="<?php echo $row['id'] ?>"><i class="fa fa-edit"></i> Edit Schedule</a>
                      </div>    
            
               <?php endwhile; ?>   
               <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
               <a class="next" onclick="plusSlides(1)">&#10095;</a>  
               </div>        
             </div>  
           </div>   
         </div> 
      </div>   
                     </div>     
                   </div>  
                 </div>
            </div> 
            <br>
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