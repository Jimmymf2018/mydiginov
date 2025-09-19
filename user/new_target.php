<?php 
include 'db_connect.php' ;
 $pages=13; ?>     
   <div class="container-fluid myScrollableDiv" style="margin-top: 5px;"> 
            <div class="row row-cols-auto" >
                <div class="col col-xl-2 col-sm-2  px-2 px-0  rgba(185,246,202,1.0) card"  style="background-color:#ebfff0;">
                  <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-4 text-white">
                  <center>     <a href="#" class="d-flex align-items-center pb-3 mb-md-0 me-md-auto text-black">
                          <b><span class="fs-5 d-none d-sm-inline">Team Register</span></b>
                      </a> 
                    <a ref="#" class="fs-5 d-none d-sm-inline"><i class="bi-microsoft-teams text-success"  style="font-size:5rem"></i></a>
                    <ul class="nav nav-pills red flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start tengah" id="menu">
                         <li>
                            <a href="./index_mng.php?page=project_list&pages=6" class="nav-link align-middle px-0">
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
    <div class="container-fluid"   style="background-color:#ebf2df;" >
        <div class="slideshow-container">
          <div class="mySlides">   
            <div class="container" >
              <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">   
                <div class="col-md-12">
                    <div class="row">   
                        <div class="container-fluid" style="background-color:#ebf2df;" >
                          <br> 
                            
                      </div>      
                    </div> 
                  <br>      <!--  <a class="btn btn-block btn-sm btn-success btn-flat border-success" href="./index_mng.php?page=approve_team&teams=<?php echo $row['teams_id'] ?>&id=<?php echo $row['id'] ?>&pages=4" data-id="<?php echo $row['id'] ?>"><i class="fa fa-check"></i>  Approved</a>-->
            
        <div class="card" style="background-color:#ebf2df;">      <br>            
        <div class="row row-cols-1 row-cols-lg-2 g-4 "> 
              <div class="container-fluid" style="background-color:#ebf2df;">  
    <form  action="save_target.php"  method="POST"  id="manage-project"  enctype="multipart/form-data"   style="background-color:#ebf2df;">
        <input type="hidden" id="user_id"  name="user_id" value="<?php echo isset($_SESSION['login_id']) ? $_SESSION['login_id'] : '' ?>"> 
        <input type="hidden" id="company_id" name="company_id" value="<?php echo  isset($company_id) ? $company_id : ''  ?>"> 
    
        <div class="row">
            <div class="item">
            <div><h6><b style="color:green">Project Target</b><h6></div> 
            <div class="city-item">
            <div class="row align-items-start"> 
                <div class="row mb-3">
                <div class="input-group-prepend"> 
                    <span for="" class="input-group-text mytext" style="text-align: right; background-color:#ebf2df;">Project</span>  
                        <select class="select2" name="project_id" id="project_id">
                            <option>- Choose Project-</option>
                            <?php   $teams = $conn->query("SELECT * FROM project_list ");
                                while($row= $teams->fetch_assoc()): ?>
                            <option class="teams<?php echo $row['project_id'] ?>" role="<?php echo $row['project_id']; ?>" value="<?php echo $row['project_id'] ?>"
                                <?php echo isset($project_id) && in_array($row['project_id'],explode(',',$project_id)) ? "selected" : '' ?>>
                                <?php echo ucwords($row['project_name']) ?>
                            </option>
                            <?php endwhile; ?>
                        </select>   
                    </div>    
                </div>    
                <div class="row mb-3">
                    <div class="input-group-prepend">
                        <span  for="" class="input-group-text mytext">Indicator</span>  
                        <input type="text" class="form-control" name="target_indicator" id="target_indicator"   required="required"  style="background-color:white;margin-bottom:5px" placeholder="Indicator" >
                    </div>   
                </div>
                <div class="row mb-3">
                    <div class="input-group-prepend">
                        <span  for="" class="input-group-text mytext">Unit</span>  
                        <input type="text" class="form-control" name="target_unit" id="target_unit"   required="required"  style="background-color:white;margin-bottom:5px" placeholder="Unit" >
                    </div>   
                </div>
                <div class="row mb-3">
                    <div class="input-group-prepend">
                        <span  for="" class="input-group-text mytext">Baseline</span>  
                        <input type="text" class="form-control" name="target_baseline" id="target_baseline"   required="required"  style="background-color:white;margin-bottom:5px" placeholder="Baseline" >
                    </div>   
                </div>
            </div>
            <div class="row align-items-center">
            <div class="row mb-3">
                <div class="input-group-prepend">
                    <span  for="" class="input-group-text mytext">Target</span>  
                    <input type="text" class="form-control" name="target_target" id="target_target"   required="required"  style="background-color:white;margin-bottom:5px" placeholder="Target" >
                </div>   
            </div>
            <div class="row mb-3">
                <div class="input-group-prepend">
                    <span  for="" class="input-group-text mytext">Ratio</span>  
                    <input type="text" class="form-control" name="target_ratio" id="target_ratio"   required="required"  style="background-color:white;margin-bottom:5px" placeholder="Ratio" >
                </div>   
            </div>  
            <div class="btn-block">
            <!--<button type="submit" name="submit"  href="/">SAVE PROJECT</button>-->
                    <button type="submit"  name="submit" class="btn btn-outline-success">Save</button>
			  </div>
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
            </div> 
         </div>   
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