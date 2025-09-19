<?php 
include 'db_connect.php' ;
 $pages=7; ?>     
 
<style>
* {
  box-sizing: border-box;
}
.body {
  width:100%;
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
      min-height: 441px;  
      background-color: #FFFFFF;
      padding: 50;
      -webkit-border-radius: 4px;
      -moz-border-radius: 4px;
      border-radius: 4px;
      box-shadow: 0 4px 5px 0 rgba(0, 0, 0, 0.14), 0 1px 10px 0 rgba(0, 0, 0, 0.12), 0 2px 4px -1px rgba(0, 0, 0, 0.3);
    }


.card1 {
  min-height: 341px;
  left: 10%;
  width: 100%;
  background-color: #FFFFFF;
  padding: 50;
  -webkit-border-radius: 4px;
  -moz-border-radius: 4px;
  border-radius: 4px;
  box-shadow: 0 4px 5px 0 rgba(0, 0, 0, 0.14), 0 1px 10px 0 rgba(0, 0, 0, 0.12), 0 2px 4px -1px rgba(0, 0, 0, 0.3);
}

.cont1 {
    margin-top: 10px;
    box-shadow: 0 0 30px black;
    padding:0 15px 0 15px;
}

</style>
</head>
<body> 
<div class="row  myScrollableDiv">
  <div class="column-1" style="background-color:#ebfff0;">
  <div class="container-fluid"><br>  <br>  
                            <b><span class="d-flex justify-content-center">Team Register</span></b> <br>
                    <a ref="#" class="d-flex justify-content-center"><i class="bi-microsoft-teams text-success"  style="font-size:5rem"></i></a>
                    <br>  <a href="./index_mng.php?page=new_team&pages=6" class="d-flex justify-content-center">
                                <i class="fs-4 bi-check-circle"></i> <span class="ms-1 d-none d-sm-inline">Team Registered</span>
                            </a>  <br>  
  </div>
  </div>
  <div class="column-2" style="background-color:#ebf2df;"> 
      <div class="header-wrapper "> 
           <div class="content">
           <?php
              $i = 1;
               $where = "";
              if($_SESSION['login_jabatan'] == 206){
                  $where = " where manager_id = '{$_SESSION['login_id']}' ";
              }elseif($_SESSION['login_jabatan'] == 3){
                  $where = " where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
              }
              $qry = $conn->query("SELECT *  FROM team_list a 
                              LEFT JOIN employee d ON a.facilitator_id=d.employee_id OR a.secretary_id=d.employee_id oR a.leader_id=d.employee_id
                              left join m_dept b ON a.dept_id=b.dept_id  
                              LEFT JOIN company e ON e.company_id=a.company_id  
                              GROUP BY a.teams_id
                              ORDER BY a.id ASC");
              while($row= $qry->fetch_assoc()):  
              $leader_id=  $row['leader_id'];
              $dept_id=  $row['dept_id'];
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
     
    <div class="container-fluid"   style="background-color:#ebf2df;margin-top: 10px;" >
        <div class="slideshow-container">
          <div class="mySlides">   
            <div class="container" >
              <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">   
                <div class="col-md-12">
                    <div class="row">   
                        <div class="container-fluid" style="background-color:#ebf2df;" >
                          <br> 
                            <div class="col-md-2 float-left">
                              <a class="btn btn-block btn-sm btn-outline-success btn-flat border-success" href="./index_mng.php?page=edit_team&teams=<?php echo $row['teams_id'] ?>&id=<?php echo $row['id'] ?>&pages=6" data-id="<?php echo $row['id'] ?>"><i class="fa fa-edit"></i> Edit</a>
                            </div>  
                            <div class="col-md-2 float-right">  
                              <?php if($approve1==1):?>
                             <?php else : ?>
                                <a class="btn btn-block btn-sm btn-outline-info btn-flat border-info" href="./index_mng.php?page=approve_team&teams=<?php echo $row['teams_id'] ?>&id=<?php echo $row['id'] ?>&pages=9" data-id="<?php echo $row['id'] ?>"><i class="fa fa-question"></i> Approve</a>
                              <?php endif; ?>
                            </div> 
                      </div>      
                    </div> 
                  <br>       
                  <div class="row row-cols-1 row-cols-lg-2 g-4 "> 
                      <div class="col">
                        <div class="container-fluid" style="background-color:#ebf2df;">  
                          <div class="col-lg-12"> 
                            <div class="input-group-prepend">
                                  <span class="input-group-text mytext"  id="basic-addon3">Team Name</span>
                                  <input type="text" class="form-control"  class=""id="basic-url" aria-describedby="basic-addon3" value="<?php echo $teams_name;?>" style="background-color:white;margin-bottom:5px" disabled>
                              </div>   
                          </div>
                          <div class="col-sm-12 col-xs-3"> 
                            <div class="input-group-prepend">
                                  <span class="input-group-text mytext">Slogan Team</span>  
                                <textarea type="text" class="form-control " rows=3 name="slogan_teams" id="slogan_teams"  aria-describedby="basic-addon3" value="<?php echo $slogan_teams;?>"  style="background-color:white;margin-bottom:5px" disabled required="required"><?php echo $slogan_teams; ?></textarea>
                            </div>   
                          </div> 
                          <div class="col-sm-12  col-xs-4 col-xs-offset-2">
                            <div class="input-group-prepend">
                                <span for=""  class="input-group-text mytext">Departemen</span>  
                            <?php $qry1 = $conn->query("SELECT *  FROM m_dept WHERE dept_id='$dept_id'"); 
                                while($row1= $qry1->fetch_assoc()): ?>
                              <input type="text" class="form-control" name="teams_name" id="teams_name" aria-describedby="basic-addon3"  value="<?php echo mb_strtoupper($row1['dept_name'],'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
                                <?php endwhile; ?> 
                              </div>
                          </div>
                          <div class="col-sm-12">
                            <div class="input-group-prepend">
                                <span  for="" class="input-group-text mytext">Facilitator</span>  
                            <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$facilitator_id'"); 
                                while($row1= $qry1->fetch_assoc()): ?> 
                              <input type="text" class="form-control" name="teams_name" id="teams_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
                              <?php endwhile; ?> 
                            </div>   
                          </div> 
                          <div class="col-sm-12">
                            <div class="input-group-prepend"> 
                              <span for="" class="input-group-text mytext">Leader</span> 
                              <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$leader_id'"); 
                                while($row1= $qry1->fetch_assoc()): ?> 
                                <input type="text" class="form-control" name="teams_name" id="teams_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px" disabled> 
                              <?php endwhile; ?> 
                            </div>   
                          </div> 
                       
                          <div class="col-sm-12">
                              <div class="input-group-prepend"> 
                                  <span for="" class="input-group-text mytext" style="text-align: right; background-color:#ebf2df;">Member</span>  
                                    <?php $hasil = str_replace(","," ",$teams_member); ?>
                                    <select type="select" name="teams_member[]" class="form-control form-control-sm select2 select2-offscreen" data-live-search="true" disabled multiple required>
                                   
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
                    </div>   
                                        
                    <div class="col"> 
                      <div class="input-group-prepend" style="background-color:#ebf2df;">
                            <div class="carousel-inner">
                                <div class="carousel-item active"> 
                                  <div class="form-group d-flex justify-content-center align-items-center">
                                    <div class="parent">
                                      <img class="rounded mx-auto d-block img-fluid img-thumbnail img" src="assets/uploads/tim/<?php echo $file_dok; ?>" alt="<?php echo $file_dok; ?>" >
                                    </div> 
                                  </div>
                                </div>
                            </div>
                      </div>
                      
                             <?php if($approve1==1):?>
                            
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
                                <?php endif; ?> 
                            </div>
                           </div>  
                          </div> 
                        </div>     
                      </div>  
                    </div>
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