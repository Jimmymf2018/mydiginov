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
              $teams = $_GET['teams'];
              $qry = $conn->query("SELECT *  FROM team_list a 
                              LEFT JOIN employee d ON a.facilitator_id=d.employee_id OR a.secretary_id=d.employee_id oR a.leader_id=d.employee_id
                              left join m_dept b ON a.dept_id=b.dept_id  
                              LEFT JOIN company e ON e.company_id=a.company_id  WHERE a.teams_id ='".$teams."'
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
            endwhile;  
              ?> 
     
     <form id="form" action="update_team.php" method="POST"  id="manage-team"  enctype="multipart/form-data" style="background-color:#ebf2df;"> 
               <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">   
                 <input type="hidden" name="teams_id" value="<?php echo isset($teams_id) ? $teams_id : '' ?>">  
                 <input type="hidden" name="file_dok" value="<?php echo isset($file_dok) ? $file_dok : '' ?>">  
                   <input type="hidden" name="company_id" value="<?php echo isset($_SESSION['login_company_id']) ? $_SESSION['login_company_id']: '' ?>">   
                   <div class="col-md-12">
                          <br>
                    <div class="row">   
                        <div class="container-fluid" style="background-color:#ebf2df;">
                          <div class="col-md-2 float-left">
                             <!-- <a class="btn btn-block btn-sm btn-success btn-flat border-success" href="./index_mng.php?page=team_list&pages=7" data-id="<?php echo $row['id'] ?>"><i class="fa fa-reply"></i> Back</a>-->
                            </div>  
                      </div>      
                    </div> 
                          <br>
                  <div class="row row-cols-1 row-cols-lg-2 g-4"> 
                          <div class="col">
                              <div   style="background-color:#ebf2df;">
                                <div class="col-sm-12"> 
                                  <div class="input-group-prepend">
                                        <span class="input-group-text mytext" id="basic-addon3">Team Name</span>
                                        <input type="text" class="form-control" id="teams_name" name="teams_name" value="<?php echo $teams_name;?>"  style="background-color:white;margin-bottom:5px" >
                                    </div>   
                                </div> 
                                <div class="col-sm-12"> 
                                  <div class="input-group-prepend">
                                        <span class="input-group-text mytext">Slogan Team</span>  
                                      <textarea type="text" class="form-control" rows=3 name="slogan_teams" id="slogan_teams" value="<?php echo  $slogan_teams;?>"  required="required"  style="background-color:white;margin-bottom:5px"><?php echo $slogan_teams; ?></textarea>
                                  </div>   
                                </div> 
                          <div class="col-sm-12">
                            <div class="input-group-prepend">
                                <span for=""  class="input-group-text mytext">Departemen</span>   
                                <select class="select2-container form-control select2" aria-hidden="true"  style="width:481px;background-color:white;margin-bottom:5px" data-width="100%" name="dept_id" id="dept_id">
                                  <option></option>
                                  <?php 
                                  $teams = $conn->query("SELECT * FROM m_dept");
                                  while($row= $teams->fetch_assoc()):
                                  ?>
                                  <option   class="teams<?php echo $row['dept_id'] ?>"    role="<?php echo $row['dept_id']; ?>" value="<?php echo $row['dept_id'] ?>" <?php echo isset($dept_id) && in_array($row['dept_id'],explode(',',$dept_id)) ? "selected" : '' ?>><?php echo ucwords($row['dept_name']) ?></option>
                                  <?php endwhile; ?>
                                </select>
                              </div>
                          </div>
                          <div class="col-sm-12">
                            <div class="input-group-prepend">
                                <span  for="" class="input-group-text mytext">Facilitator</span>  
                                <select class="select2-container form-control select2" style="width:481px;background-color:white;margin-bottom:5px" name="facilitator_id" id="facilitator_id" >
                                   <?php 
                                  $teams = $conn->query("SELECT * FROM employee ");
                                  while($row= $teams->fetch_assoc()):
                                  ?>
                                  <option   class="teams<?php echo $row['employee_id'] ?>"  role="<?php echo $row['employee_id']; ?>" value="<?php echo $row['employee_id'] ?>" <?php echo isset($facilitator_id) && in_array($row['employee_id'],explode(',',$facilitator_id)) ? "selected" : '' ?>><?php echo ucwords($row['employee_name']) ?></option>
                                  <?php endwhile; ?>
                                </select>
                            </div>   
                          </div> 
                          <div class="col-sm-12">
                            <div class="input-group-prepend"> 
                              <span for="" class="input-group-text mytext">Leader</span> 
                              <select class="select2-container form-control select2"  style="width:481px;background-color:white;margin-bottom:5px" name="leader_id" id="leader_id" >
                                   <?php 
                                  $teams = $conn->query("SELECT * FROM employee ");
                                  while($row= $teams->fetch_assoc()):
                                  ?>
                                  <option   class="teams<?php echo $row['employee_id'] ?>"  role="<?php echo $row['employee_id']; ?>" value="<?php echo $row['employee_id'] ?>" <?php echo isset($leader_id) && in_array($row['employee_id'],explode(',',$leader_id)) ? "selected" : '' ?>><?php echo ucwords($row['employee_name']) ?></option>
                                  <?php endwhile; ?>
                                </select>
                            </div>   
                          </div> 
                      
                          <div class="col-sm-12">
                              <div class="input-group-prepend"> 
                                <span for="" class="input-group-text mytext" style="text-align: right; background-color:#ebf2df;">Secretary</span>
                                <select class="select2-container form-control select2"  style="width:481px;background-color:white;margin-bottom:5px" name="secretary_id" id="secretary_id" >
                                   <?php 
                                  $teams = $conn->query("SELECT * FROM employee ");
                                  while($row= $teams->fetch_assoc()):
                                  ?>
                                  <option   class="teams<?php echo $row['employee_id'] ?>"  role="<?php echo $row['employee_id']; ?>" value="<?php echo $row['employee_id'] ?>" <?php echo isset($secretary_id) && in_array($row['employee_id'],explode(',',$secretary_id)) ? "selected" : '' ?>><?php echo ucwords($row['employee_name']) ?></option>
                                  <?php endwhile; ?>
                                </select>
                              </div> 
                            </div>
                          <div class="col-sm-12">
                              <div class="input-group-prepend"> 
                                  <span for="" class="input-group-text mytext" style="text-align: right; background-color:#ebf2df;">Member</span>  
                                 <!-- <select class="form-control form-control-sm select2 select2-offscreen" tabindex="-1" type="select"  name="teams_member[]" multiple>
                                   <span><?php echo $array; ?></span>  
                                   <?php
                                        $teams = $conn->query("SELECT * FROM employee
                                                                  WHERE employee_name IN ('$array') 
                                                                  UNION
                                                               SELECT * FROM  employee ");
                                        while($row= $teams->fetch_assoc()): 
                                          foreach ($array as $subject)  
                                           
                                    ?>
                                     <option class="teams<?php echo $row['employee_name'] ?> red-option"  role="<?php echo $row['employee_name']; ?>" value="<?php echo $row['employee_name'] ?>" <?php echo isset($subject) && in_array($row['employee_name'],explode(',',$subject)) ? "selected" : '' ?>><b><?php echo ucwords($row['employee_name']) ?></b></option>
                                     <?php   
                                  endwhile; ?>
                                    </select> --> 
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
                          </br>
                      </div>   
                    <div class="col">
                      <div class="input-group-prepend" style="background-color:#ebf2df;">
                                        <span for="" class="input-group-text mytext">Team Foto </span>  
                                          <div class="custom-file">
                                            <input type="file" class="form-control" id="customFile" name="img" onchange="displayImg(this,$(this))" value="<?php echo $file_dok; ?>">
                                            <label class="custom-file-label" for="customFile"><?php echo $file_dok; ?></label>
                                          </div>
                                    </div>   
                                        <div class="form-group d-flex justify-content-center align-items-center">
                                       <!--     <img width="880" height="520" class="rounded mx-auto d-block img-fluid img-thumbnail" src="assets/uploads/tim/<?php echo $file_dok; ?>" alt="" id="cimg" >-->
                                            <img   class="rounded mx-auto d-block img-fluid img-thumbnail img" src="assets/uploads/tim/<?php echo $file_dok; ?>" alt="<?php echo $file_dok; ?>" >
                                
                                          </div>
                              <div class="d-flex w-100 justify-content-center align-items-center">  
                                  <input type="submit" name="submit" class="btn btn-info  bg-gradient-success0 mx-2"  value="Update">
                              </div>
                            </div> 
                              </br> 
                                    </div>  
                           </div>  
                           </form>  
                      </div>  
                    </div>
                  </div>  
                  </div>        
                </div>  
              </div>   
            </div> 
         </div>   
      </div>
  </div>
  </div>
</div>

<script type="text/javascript"> 

	function displayImg(input,_this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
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
$(document).ready(function() {
      $(".select2").select2();
      $(window).resize(function() {
    $('.select2').css('width', "100%");
});

    });  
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
 

<script>
	$('#manage-team').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=update_team',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast('Update Team successfully saved',"success");
					setTimeout(function(){
						location.href = 'index.php?page=team_list'
					},2000)
				}
			}
		})
	})
</script>