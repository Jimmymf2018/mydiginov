<?php include 'db_connect.php' ?>
<?php   $pages=6; ?>   

    <div class="container-fluid"> 
        <div class="row flex-nowrap">
          <div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0  rgba(185,246,202,1.0)"  style="background-color:#ebfff0;">
            <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-2 text-white ">
                <a href="#" class="d-flex align-items-center pb-3 mb-md-0 me-md-auto text-black text-decoration-none ">
                 <b><span class="fs-5 d-none d-sm-inline">Team Register</span></b>
                </a>
                <a ref="#" class="d-flex align-items-center pb-3 mb-md-0 me-md-auto text-black text-decoration-none"><i class="bi-microsoft-teams"  style="font-size:5rem"></i></a>
                  <ul class="nav nav-pills red flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start" id="menu">
                   <li>
                        <a href="./index_mng.php?page=new_team&pages=3" class="nav-link  px-0 align-middle">
                            <i class="fs-4 bi-check-circle"></i> <span class="ms-1 d-none d-sm-inline">Register Team</span>
                        </a>
                    </li> 
                    <li>
                        <a href="./index_mng.php?page=edit_team&pages=6" class="nav-link px-0 align-middle">
                            <i class="fs-4 bi-pencil-square"></i> <span class="ms-1 d-none d-sm-inline">Edit Team</span></a>
                    </li> 
                </ul> 
            </div>
        </div>
        <div class="col-10" style="text-align: justify;"> 
      <div class="header-wrapper "> 
      <div id="header_left" class="card">
        <div class="content">
        <?php
         
        ?> 
    <?php 
      /*  $qry = $conn->query("SELECT *  FROM team_list a 
        LEFT JOIN employee d ON a.facilitator_id=d.employee_id OR a.secretary_id=d.employee_id oR a.leader_id=d.employee_id
        left join m_dept b ON a.dept_id=b.dept_id  
        LEFT JOIN company e ON e.company_id=a.company_id   ORDER BY a.id ASC");
        
        while($row= $qry->fetch_assoc()):  
        //print_r($employee_details);
        
        $leader_id=  $row['leader_id'];
        $dept_id=  $row['dept_id'];
        $facilitator_id=  $row['facilitator_id'];
        $secretary_id=  $row['secretary_id'];
        $teams_id=  $row['teams_id'];
        $teams_name=  $row['teams_name'];
        $teams_member=  $row['teams_member'];
        $file_dok=  $row['file_dok'];
        $slogan_teams=  $row['slogan_teams'];
        $approve1=$row['approve1'];*/

        if(!empty($_POST['search']))
      {
        $search = $_POST['search'];
        $qry = $conn->query("SELECT *  FROM team_list a 
        LEFT JOIN employee d ON a.facilitator_id=d.employee_id OR a.secretary_id=d.employee_id oR a.leader_id=d.employee_id
        left join m_dept b ON a.dept_id=b.dept_id  
        LEFT JOIN company e ON e.company_id=a.company_id WHERE a.teams_name like '%$search%' ORDER BY a.id ASC");
        
        while($row= $qry->fetch_assoc()):  
        //print_r($employee_details);
        
        $leader_id=  $row['leader_id'];
        $dept_id=  $row['dept_id'];
        $facilitator_id=  $row['facilitator_id'];
        $secretary_id=  $row['secretary_id'];
        $teams_id=  $row['teams_id'];
        $teams_name=  $row['teams_name'];
        $teams_member=  $row['teams_member'];
        $file_dok=  $row['file_dok'];
        $slogan_teams=  $row['slogan_teams'];
        $approve1=$row['approve1'];/**/
        endwhile; 
      }
      else
      {
        $searchErr = "Please enter the information";
      }
       ?> 
   
   <form id="form" action="#" method="POST"  enctype="multipart/form-data"> 
    <div class="container">
        <div class="slideshow-container">
          <div class="mySlides">   
            <div class="container-fluid">
              <div class="col-md-12">
                    <div class="row">   
                        <div class="container-fluid"> <br> 
                          <div class="card" style="background-color:#ebf2df;"> 
                              <div class="card-body">
                                  <div class="col-sm-12"> 
                                    <div class="input-group-prepend">
                                      <span class="input-group-text mytext" id="basic-addon3">Search</span>
                                       <input type="text" class="form-control" name="search" placeholder="Team Name Search here"> 
                                       <button type="submit" name="save" class="btn form-control border-success">Submit</button> 
                                    </div>  
                                  </div>  
                             </div> 
                            </div>   
                   <?php
                    if(!isset($teams_name))
                    {  ?> 
                      <?php echo "<b style='color:red'> Not Data Found !</b></br>"; ?>
                      </div>      
                    </div> 
                  <br>  
               <div class="row"> 
                    <div class="col-sm-6 px-3">
                        <div class="card-block px-8"  style="background-color:#ebf2df;">
                          <div class="col-sm-12"> 
                            <div class="input-group-prepend">
                                  <span class="input-group-text mytext" id="basic-addon3">Team Name</span>
                                  <input type="text" class="form-control " id="teams_name" name="teams_name" aria-describedby="basic-addon3"  >
                              </div>   
                          </div>
                          <div class="col-sm-12"> 
                            <div class="input-group-prepend">
                                  <span class="input-group-text mytext">Slogan Team</span>  
                                <textarea type="text" class="form-control" rows=3 name="slogan_teams" id="slogan_teams"></textarea>
                            </div>   
                          </div>
                      <br>  
                          <div class="col-sm-12">
                            <div class="input-group-prepend">
                                <span for=""  class="input-group-text mytext">Departemen</span>  
                                <option class="form-control "></option>  
                              </div>
                          </div>
                          <div class="col-sm-12">
                            <div class="input-group-prepend">
                                <span  for="" class="input-group-text mytext">Facilitator</span>  
                                <option class="form-control "></option>  
                            </div>   
                          </div> 
                          <div class="col-sm-12">
                            <div class="input-group-prepend"> 
                              <span for="" class="input-group-text mytext">Leader</span> 
                              <option class="form-control "></option>  
                            </div>   
                          </div> 
                      
                          <div class="col-sm-12">
                              <div class="input-group-prepend"> 
                                <span for="" class="input-group-text mytext" style="text-align: right; background-color:#ebf2df;">Secretary</span>
                                 <option class="form-control "></option> 
                              </div> 
                            </div>
                          <div class="col-sm-12">
                              <div class="input-group-prepend"> 
                                  <span for="" class="input-group-text mytext" style="text-align: right; background-color:#ebf2df;">Member</span>  
                                  <option class="form-control "></option> 
                              
                              </div>    
                          </div>   
                      </div>   </div>
                        <div class="col-md-6">    
                                  <span for="" class="input-group-text mytext" style="text-align: right; background-color:#ebf2df;">Foto</span>  
                              
                                  <div class="row"> 
                                      <img  width="480" height="150" class="rounded mx-auto d-block" >
                                </div>
                              </div>
                              </div>
                             </div> 
                            </div>
                            </form>           </br>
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
      </div>
    </div>  
            <?php
		    	 }
		    	 else{ 
		    	 		?>
               <form id="form" action="update_team.php" method="POST"  id="manage-team"  enctype="multipart/form-data"> 
               <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">   
                 <input type="hidden" name="teams_id" value="<?php echo isset($teams_id) ? $teams_id : '' ?>">  
                   <input type="hidden" name="company_id" value="<?php echo isset($_SESSION['login_company_id']) ? $_SESSION['login_company_id']: '' ?>">   
             
                    <div class="row"> 
                          <div class="col-sm-6 px-3">
                              <div class="card-block px-8"  style="background-color:#ebf2df;">
                                <div class="col-sm-12"> 
                                  <div class="input-group-prepend">
                                        <span class="input-group-text mytext" id="basic-addon3">Team Name</span>
                                        <input type="text" class="form-control " id="teams_name" name="teams_name" aria-describedby="basic-addon3" value="<?php echo $teams_name;?>" >
                                    </div>   
                                </div>
                                <div class="col-sm-12"> 
                                  <div class="input-group-prepend">
                                        <span class="input-group-text mytext">Slogan Team</span>  
                                      <textarea type="text" class="form-control" rows=3 name="slogan_teams" id="slogan_teams" value="<?php echo  $slogan_teams;?>"  required="required"><?php echo $slogan_teams; ?></textarea>
                                  </div>   
                                </div>
                      <br>  
                          <div class="col-sm-12">
                            <div class="input-group-prepend">
                                <span for=""  class="input-group-text mytext">Departemen</span>  
                                <select class="form-control form-control-sm select2" name="dept_id" id="dept_id" >
                                  <option></option>
                                  <?php 
                                  $teams = $conn->query("SELECT * FROM m_dept");
                                  while($row= $teams->fetch_assoc()):
                                  ?>
                                  <option   class="teams<?php echo $row['dept_id'] ?>"  role="<?php echo $row['dept_id']; ?>" value="<?php echo $row['dept_id'] ?>" <?php echo isset($dept_id) && in_array($row['dept_id'],explode(',',$dept_id)) ? "selected" : '' ?>><?php echo ucwords($row['dept_name']) ?></option>
                                  <?php endwhile; ?>
                                </select>
                              </div>
                          </div>
                          <div class="col-sm-12">
                            <div class="input-group-prepend">
                                <span  for="" class="input-group-text mytext">Facilitator</span>  
                                <select class="form-control form-control-sm select2" name="facilitator_id" id="facilitator_id" >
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
                              <select class="form-control form-control-sm select2" name="leader_id" id="leader_id" >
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
                                <select class="form-control form-control-sm select2" name="secretary_id" id="secretary_id" >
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
                                <?php
                                    $countrySelect = $conn->prepare("SELECT * FROM employee"); 
                                    $countrySelect->execute();
                                    $countries = $countrySelect->get_result(); 
                                    $itemRecords = array();
                                    while ($item = $countries->fetch_assoc()) {
                                        extract($item);
                                        $itemDetails = array(
                                            "employee_id" => $employee_id,
                                            "employee_name" => $employee_name
                                        );
                                        array_push($itemRecords, $itemDetails);
                                    }
                                ?>  
                                <select class="form-control form-control-sm select2" type="select" id="teams_member" name="teams_member[]" multiple>
                                     <?php
                                        if (count($itemRecords) > 0) {
                                            foreach ($itemRecords as $ct) {
                                    ?>
                                    <option   class="teams<?php echo $ct['employee_name'] ?>"  role="<?php echo $ct['employee_name']; ?>" value="<?php echo $ct['employee_name'] ?>" <?php echo isset($teams_member) && in_array($ct['employee_id'],explode(',',$teams_member)) ? "selected" : '' ?>><?php echo ucwords($ct['employee_name']) ?></option>
                                    <?php
                                            }
                                        }
                                    ?>
                                </select> 
                                    </div> 
                              </div>    
                          </div>   
                                  </br>
                      </div>   
                        <div class="col-md-6">
                          <div class="card-block px-9">
                          <div class="row"> 
                                        <span for="" class="input-group-text mytext" style="background-color:#ebf2df;">Team Foto</span>  
                                        <div class="custom-file">
                                          <input type="file" class="form-control myinput" id="customFile" name="img" onchange="displayImg(this,$(this))">
                                          <label class="custom-file-label" for="customFile">Choose file</label>
                                        </div>
                                    </div>  
                            <div class="carousel-inner">
                                <div class="carousel-item active"> 
                                  <div class="row"> 
                                      <img  width="880" height="380" class="rounded mx-auto d-block" src="assets/uploads/tim/<?php echo $file_dok; ?>" alt="<?php echo $file_dok; ?>" >
                                </div>
                              </div>
                              </div>
                             </div> <div class="d-flex w-100 justify-content-center align-items-center">  
                                <input type="submit" name="submit" class="btn btn-info  bg-gradient-success0 mx-2"  value="Update">
                            </div>
                            </div> 
                                  </br> 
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
</div>  <?php   }  ?> 
<?php 
        
    //  endwhile;    ?>       
       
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
$(document).ready(function() {
$("#teams_member").select2();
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
$(document).ready(function(){
    
    $('#teams_member').select2({
        allowClear: true,
        minimumResultsForSearch: -1,
        width: 500
    });
             
    $("select").on("select2:select", function(evt) {
        var element = evt.params.data.element;
        var $element = $(element);
        $element.detach();
        $(this).append($element);
        $(this).trigger("change");
    });

});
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