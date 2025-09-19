<?php 
include 'db_connect.php' ;
?>

<style> 
@media screen and (max-width: 320px) {
    .image_section  img:first-child{
        display:none;
    }
}

@media screen and (max-width: 480px) {
    .image_section  img:first-child{
        display:none;
    }
}

@media screen and (max-width: 600px) { 
    .image_section  img:first-child{
        display:none;
    }
}


@media screen and (max-width: 720px) { 
    .image_section  img:first-child{
        display:none;
    }
}

@media screen and (max-width: 900px) { 
    .image_section  img:first-child{
        display:none;
    }
}
</style>
<style>   
@media (min-width: 600px) {
  .navbar  { 
  min-height: 15px;
  left :10px; 
}  
}
/*
.topnav {
  background-color: transparent;
  overflow: hidden;
}

/* Style the links inside the navigation bar */
.topnav a {
  float: left; 
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
  font-size: 16px;
  border-bottom: 0px solid;
}
 
</style>

<div class="p-3 bg-white" style="margin-top:20px;">
      <div id="maincontent1">
          <img align="left" src="assets/img/Logo_1.png"  width="300" height="25"/>
      </div> 
    <div class="col-md-12 image_section" style="padding: 0px;">
        <div> 
            <img  align="right" class="img2" src="assets/img/motto.png" width="242" height="24">
        </div>
    </div>
</div>
<nav class="navbar sticky-top navbar-expand-lg  navbar-inverse navbar-light  bg-white"> 
        <div class="container-fluid topnav">
            <!--<a href="#" class="navbar-brand">Brand</a>
            <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>-->  
            <div class="navbar-header">
                <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>                   
                </button>
            </div>
            <div class="collapse navbar-collapse"  id="navbarCollapse">
                <div class="navbar-nav">     
                    <li class="nav-item lightbox"><?php 
                        $teams = $conn->query("SELECT * FROM company WHERE company_id='".$_SESSION['login_company_id']."'");
                        while($rbw= $teams->fetch_assoc()):
                                $company_id=$rbw['company_id'];
                        ?>
                   <a href="#" class="nav-link"> <b><p style="color:green"><?php echo $rbw['company_sub_name'] ?></p></b> </a>
                    <?php endwhile; ?></li>
                   <li><a href="#" class="nav-link lightbox active">Home</a> </li>
                   <li class="nav-item lightbox"> <a href="#" class="nav-link">Dashboard</a></li>
                    <li class="nav-item lightbox">
                      <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Project Management
                      </a>
                      <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="./index_team.php?page=team_home&id=<?php echo$_SESSION['login_id']; ?>&pages=22">Team Registered</a>
                        <a class="dropdown-item" href="./index_team.php?page=project_home&id=<?php echo$_SESSION['login_id']; ?>&pages=25">Project Registered</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Project Progress</a>
                        <a class="dropdown-item" href="#">Project Drop</a>
                      </div>
                    </li>
                </div>
                <div class="navbar-nav ms-auto"> 
                <li class="nav-item">   <i class="fs-4 bi-power-off"></i> <a class="nav-item nav-link dropdown-item" href="ajax.php?action=logout"><i class="fa fa-power-off"></i>  Logout</a> </li>
          
                </div>
            </div>
        </div>
</div> 
</nav>