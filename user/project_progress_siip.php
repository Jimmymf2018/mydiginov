<?php 
include 'db_connect.php' ;
 $pages=35; ?>    

<style> 
 
 .column,.col1,.col2  { 
   position: relative;
    /* height:50%;*/
     height:auto;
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
   width: 60%;
   float: right; 
 }
 .container-padding {
   padding: 1em 2%;
   margin-left: 10px;  
     margin-top: 5px;
 }
 
 .container-madding { 
   padding: 1em 1%;
     margin-top:85px;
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
    width:30%;
    height:30%;
    object-fit:cover;
    transition:0.5s ease-in;
    }

    .container-madding { 
     padding: 1em 1%;
     margin-top:-15px;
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
    width:50%;
    height:50%;
    object-fit:cover;
    transition:0.5s ease-in;
    }
 
    .container-madding { 
     padding: 1em 1%;
     margin-left:60px;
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


.forMid { 
    padding: 6px 12px;
  background-color: #C3D7B7; 
}

.forTop { 
    padding: 6px 12px;
    background-color: #72B2A6; 
}

.forDown { 
    padding: 6px 12px;
    background-color: #72B2A6; 
}

.forBorder { 
    padding: 5px 10px;
    background-color: #F9F9F9; 
}
</style>


<style>
/* Fixed sidenav, full height */ 

/* Style the sidenav links and the dropdown button */
.sidenav a, .dropdown-btn {
  text-decoration: none;
  font-size: 14px;
  color: #000000;
  display: block;
  border: none;
  background: transparent;
  width: 100%; 
  cursor: pointer;
  outline: none;  
  float:left;
}

/* On mouse-over */
.sidenav a:hover, .dropdown-btn:hover {
  color: #102FF5; 
  float:left;
}  
/* Dropdown container (hidden by default). Optional: add a lighter background color and some left padding to change the design of the dropdown content */
.dropdown-container {
  display: none;
  background-color: transparent;
  padding-left: 18px; 
  float:left;
}

.scrollable { 
    min-height: 100%;
    flex: 1;
  /*124px => 10px on container margin + 79px top div + 15px button + 20 px this top margin*/
}

/* Optional: Style the caret down icon */
.fa-caret-down {
  float: right;
  padding-right: -15px;
} 
</style> 
<style>
#overlay {
  position: fixed;
  display: none;
  width: 100%;
  height: 100%;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0,0,0,0.5);
  z-index: 2;
  cursor: pointer;
}
</style>
<?php 
/*$project_IDX = substr($id, 3);
$project_IDX = intval(00000);
$project_IDX = "KP-" . ($customer_ID + 1);
*/
$length = 10;    
$code= substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length);  
?>

 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<script src="config/js/jquery.dataTables.min.js"></script>
 <script src="config/js/dataTables.bootstrap.min.js"></script>		
 <link rel="stylesheet" href="config/css/dataTables.bootstrap.min.css" />
 <script src="config/js/ajax.js"></script>	
 <link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet">            
 

 <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>
<section style="padding-bottom: 160px; width: auto; margin: 0 auto;"> 
<div class="scrollable">
      <div class="row" style="background-color:#D1D1D1;">
          <div class="column side" style="background-color:#D1D1D1;">
            <br>
            <b><span class="d-flex justify-content-center">Project Execution Plan</span></b> <br> 
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                    <img  class="element" src="assets/img/reshot-illustration-startup-meeting-2B4Z5PCXW3.svg" width="206px" height="244px">
                   </a> </center><br></span>  
                    
<?php include 'sidenav.php';?>
          </div>   
  <div class="column middle"  style="background-color:#E5E5E5;position:relative;">    
  <legend><h6><p style="color:green"><b>PENDING APPROVAL</b></p></h6></legend> 
    <div class="slideshow-container "> 
        <div class="mySlides">  
          <div class="row"> 
            <table class="table tabe-hover table-condensed" id="list"><tr>
              <th>PLAN</th><th>DO</th><th>CHECK</th><th>FINAL</th></tr><tr> 
               <th>
                  <?php     
                  $qry = "SELECT  *,c.approve_plan as planc  FROM  project_list a 
                          left join team_list b on a.teams_id=b.teams_id
                          left join project_plan c on c.project_id=a.project_id
                          left join x_problem_plan d on d.project_id=a.project_id
                          where c.project_id <> '' and c.approve_plan=0  
                          group by a.project_id"; 
                      $rs = $conn->query($qry); 
                      while($row = $rs->fetch_array(MYSQLI_ASSOC)):    
                          $projects= $row['project_id'];      
                          $code= $row['project_plan'];      
                          $approve_plan= $row['planc'];   
                          $project_plan= $row['project_plan'];  
                  ?> <?php                
                  if($approve_plan==1) {
                  ?>
                  <div class="col-md-4">
                    <div class="column"> 
                      <div class="card"  style="background-color:#FEFFD6;width: 18rem;">
                        <div class="card-header bg-success  text-white">
                            PLAN - <?php echo $row['project_name'];?>
                        </div> 
                        <div class="card-body">
                            <img class="card-img-top" src="assets/uploads/tim/<?php echo $row['file_image']; ?>" alt="<?php echo $row['file_dok']; ?>" alt="Card image cap">
                            <h5 class="card-title"><?php echo $row['date_created'];?></h5>
                            <p class="card-text"><b><?php echo $row['teams_name'];?></b></p>
                            <p class="card-text"><?php echo $row['descrip'];?></p>
                            <a href="index_team.php?page=project_plan_sub_edit&projects=<?php echo $projects;?>&code=<?php echo $code;?>&pages=8" class="btn btn-outline-secondary border-secondary">Edit</a> 
                        </div> 
                      </div>
                    </div>
                  </div> 
                  <?php }else{ ?>   
                  <div class="col-md-4">
                      <div class="column">  
                          <div class="card"  style="background-color:#FEFFD6;width: 18rem;"> 
                            <div class="card-header bg-secondary text-white">
                            PLAN -  <?php echo $row['project_name'];?>
                            </div>
                            <div class="card-body"> 
                              <img class="card-img-top" src="assets/uploads/tim/<?php echo $row['file_image']; ?>" alt="<?php echo $row['file_dok']; ?>" alt="Card image cap">
                              <h5 class="card-title"><?php echo $row['date_created'];?></h5>
                              <p class="card-text"><b><?php echo $row['teams_name'];?></b></p>
                              <p class="card-text"><?php echo $row['descrip'];?></p>
                              <a href="index_team.php?page=project_plan_sub_edit&projects=<?php echo $projects;?>&code=<?php echo $code;?>&pages=8" class="btn btn-outline-secondary border-secondary">Edit</a>
                              <a href="index_team.php?page=project_plan_sub_approve&projects=<?php echo $projects;?>&code=<?php echo $code;?>&pages=8" class="btn btn-outline-success border-success">Approve</a>
                            </div>
                          </div>  
                    </div>
                  </div>
                    <?php } ?>  
                  <?php endwhile; ?>  
          </th><th> 
                      <?php     
                      $qry = "SELECT  *,c.approve_do as dlanc  FROM  project_list a 
                              left join team_list b on a.teams_id=b.teams_id
                              left join project_do c on c.project_id=a.project_id
                              left join x_problem_do d on d.project_id=a.project_id
                              where c.project_id<>'' and c.approve_do=0  
                              group by a.project_id"; 
                          $rs = $conn->query($qry); 
                          while($row = $rs->fetch_array(MYSQLI_ASSOC)):    
                              $projects= $row['project_id'];   
                              $code2= $row['project_do'];      
                              $approve_do= $row['dlanc'];
                              $project_do=$row['project_do'];
                      ?> <?php                
                      if($approve_do==1) {
                      ?>
                  <div class="col-md-4">
                    <div class="column"> 
                        <div class="card"  style="background-color:#BFF0E2;width: 18rem;">
                            <div class="card-header bg-primary  text-white">
                             Do - <?php echo $row['project_name'];?>
                            </div> 
                            <div class="card-body">
                                <img class="card-img-top" src="assets/uploads/tim/<?php echo $row['file_image']; ?>" alt="<?php echo $row['file_dok']; ?>" alt="Card image cap">
                                <h5 class="card-title"><?php echo $row['date_created'];?></h5>
                                <p class="card-text"><b><?php echo $row['teams_name'];?></b></p>
                                <p class="card-text"><?php echo $row['desc_do'];?></p>
                                <a href="index_team.php?page=project_do_sub_edit&projects=<?php echo $projects;?>&code=<?php echo $code2;?>&pages=8" class="btn btn-outline-secondary border-secondary">Edit</a> 
                            </div> 
                        </div>
                    </div>
                  </div> 
                  <?php }else{ ?>   
                  <div class="col-md-4">
                    <div class="column">  
                        <div class="card"  style="background-color:#BFF0E2;width: 18rem;"> 
                          <div class="card-header bg-primary text-white">
                          DO - <?php echo $row['project_name'];?>
                          </div>
                          <div class="card-body"> 
                              <img class="card-img-top" src="assets/uploads/tim/<?php echo $row['file_image']; ?>" alt="<?php echo $row['file_dok']; ?>" alt="Card image cap">
                              <h5 class="card-title"><?php echo $row['date_created'];?></h5>
                              <p class="card-text"><b><?php echo $row['teams_name'];?></b></p>
                              <p class="card-text"><?php echo $row['desc_do'];?></p>
                              <a href="index_team.php?page=project_do_sub_edit&projects=<?php echo $projects;?>&code=<?php echo $code2;?>&pages=8" class="btn btn-outline-secondary border-secondary">Edit</a>
                              <a href="index_team.php?page=project_do_sub_approve&projects=<?php echo $projects;?>&code=<?php echo $code2;?>&pages=8" class="btn btn-outline-success border-success">Approve</a>
                          </div>
                        </div>  
                    </div>
                  </div>
                  <?php } ?>  
                <?php endwhile; ?>
          </th><th>
                  <?php     
                  $qry = "SELECT  *,c.approve_check as planc  FROM  project_list a 
                          left join team_list b on a.teams_id=b.teams_id
                          left join project_check c on c.project_id=a.project_id 
                          where c.project_id <> '' and c.approve_check=0  
                          group by a.project_id"; 
                      $rs = $conn->query($qry); 
                      while($row = $rs->fetch_array(MYSQLI_ASSOC)):    
                          $projects= $row['project_id'];       
                          $approve_check= $row['planc'];    
                  ?> <?php                
                  if($approve_check==1) {
                  ?>
                  <div class="col-md-4">
                    <div class="column"> 
                      <div class="card"  style="background-color:#FEFFD6;width: 18rem;">
                        <div class="card-header bg-success  text-white">
                            CHECK - <?php echo $row['project_name'];?>
                        </div> 
                        <div class="card-body">
                            <img class="card-img-top" src="assets/uploads/tim/<?php echo $row['file_image']; ?>" alt="<?php echo $row['file_dok']; ?>" alt="Card image cap">
                            <h5 class="card-title"><?php echo $row['date_created'];?></h5>
                            <p class="card-text"><b><?php echo $row['teams_name'];?></b></p>
                            <p class="card-text"><?php echo $row['descrip'];?></p>
                            <a href="index_team.php?page=project_plan_sub_edit&projects=<?php echo $projects;?>&code=<?php echo $code;?>&pages=8" class="btn btn-outline-secondary border-secondary">Edit</a> 
                        </div> 
                      </div>
                    </div>
                  </div> 
                  <?php }else{ ?>   
                  <div class="col-md-4">
                      <div class="column">  
                          <div class="card"  style="background-color:#FEFFD6;width: 18rem;"> 
                            <div class="card-header bg-secondary text-white">
                            CHECK -  <?php echo $row['project_name'];?>
                            </div>
                            <div class="card-body"> 
                              <img class="card-img-top" src="assets/uploads/tim/<?php echo $row['file_image']; ?>" alt="<?php echo $row['file_dok']; ?>" alt="Card image cap">
                              <h5 class="card-title"><?php echo $row['date_created'];?></h5>
                              <p class="card-text"><b><?php echo $row['teams_name'];?></b></p>
                              <p class="card-text"><?php echo $row['descrip'];?></p>
                              <a href="index_team.php?page=project_plan_sub_edit&projects=<?php echo $projects;?>&code=<?php echo $code;?>&pages=8" class="btn btn-outline-secondary border-secondary">Edit</a>
                              <a href="index_team.php?page=project_plan_sub_approve&projects=<?php echo $projects;?>&code=<?php echo $code;?>&pages=8" class="btn btn-outline-success border-success">Approve</a>
                            </div>
                          </div>  
                    </div>
                  </div>
                    <?php } ?>  
                  <?php endwhile; ?>  
          </th><th>
                  <?php     
                  $qry = "SELECT  *,c.approve_final as planc  FROM  project_list a 
                          left join team_list b on a.teams_id=b.teams_id
                          left join project_final c on c.project_id=a.project_id 
                          where c.project_id <> '' and c.approve_final=0  
                          group by a.project_id"; 
                      $rs = $conn->query($qry); 
                      while($row = $rs->fetch_array(MYSQLI_ASSOC)):    
                          $projects= $row['project_id'];     
                          $approve_final= $row['planc'];      
                  ?> <?php                
                  if($approve_final==1) {
                  ?>
                  <div class="col-md-4">
                    <div class="column"> 
                      <div class="card"  style="background-color:#FEFFD6;width: 18rem;">
                        <div class="card-header bg-success  text-white">
                            FINAL - <?php echo $row['project_name'];?>
                        </div> 
                        <div class="card-body">
                            <img class="card-img-top" src="assets/uploads/tim/<?php echo $row['file_image']; ?>" alt="<?php echo $row['file_dok']; ?>" alt="Card image cap">
                            <h5 class="card-title"><?php echo $row['date_created'];?></h5>
                            <p class="card-text"><b><?php echo $row['teams_name'];?></b></p>
                            <p class="card-text"><?php echo $row['descrip'];?></p>
                            <a href="index_team.php?page=project_plan_sub_edit&projects=<?php echo $projects;?>&code=<?php echo $code;?>&pages=8" class="btn btn-outline-secondary border-secondary">Edit</a> 
                        </div> 
                      </div>
                    </div>
                  </div> 
                  <?php }else{ ?>   
                  <div class="col-md-4">
                      <div class="column">  
                          <div class="card"  style="background-color:#FEFFD6;width: 18rem;"> 
                            <div class="card-header bg-secondary text-white">
                            FINAL -  <?php echo $row['project_name'];?>
                            </div>
                            <div class="card-body"> 
                              <img class="card-img-top" src="assets/uploads/tim/<?php echo $row['file_image']; ?>" alt="<?php echo $row['file_dok']; ?>" alt="Card image cap">
                              <h5 class="card-title"><?php echo $row['date_created'];?></h5>
                              <p class="card-text"><b><?php echo $row['teams_name'];?></b></p>
                              <p class="card-text"><?php echo $row['descrip'];?></p>
                              <a href="index_team.php?page=project_plan_sub_edit&projects=<?php echo $projects;?>&code=<?php echo $code;?>&pages=8" class="btn btn-outline-secondary border-secondary">Edit</a>
                              <a href="index_team.php?page=project_plan_sub_approve&projects=<?php echo $projects;?>&code=<?php echo $code;?>&pages=8" class="btn btn-outline-success border-success">Approve</a>
                            </div>
                          </div>  
                    </div>
                  </div>
                    <?php } ?>  
                  <?php endwhile; ?>  
          </th>
              </tr></table>
           </div> 
        </div> 
      </div> 
    </div> 
</div> 
</div> 
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>


<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>  
<script src="https://cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>

<script>
/* Loop through all dropdown buttons to toggle between hiding and showing its dropdown content - This allows the user to have multiple dropdowns without any conflict */
var dropdown = document.getElementsByClassName("dropdown-btn");
var i;

for (i = 0; i < dropdown.length; i++) {
  dropdown[i].addEventListener("click", function() {
    this.classList.toggle("active");
    var dropdownContent = this.nextElementSibling;
    if (dropdownContent.style.display === "block") {
      dropdownContent.style.display = "none";
    } else {
      dropdownContent.style.display = "block";
    }
  });
}
</script>