<?php 
include 'db_connect.php' ;
?>

<style> 
@media screen and (max-width: 320px) {
    .image_section  img:first-child{
        display:none;
    }
    .navbar  { 
    min-height: 15px; 
    
    width: 100vw;
    margin-left: -50vw;
    margin-right: -50px;
    left: 50%;
    }  
}

@media screen and (max-width: 480px) {
    .image_section  img:first-child{
        display:none;
    }
    .navbar  { 
    min-height: 15px; 
    
    width: 100vw;
    margin-left: -50vw;
    margin-right: -50px;
    left: 50%;
    }  
}

@media screen and (max-width: 600px) { 
    .image_section  img:first-child{
        display:none;
    }
    .navbar  { 
    min-height: 15px; 
    
    width: 100vw;
    margin-left: -50vw;
    margin-right: -50px;
    left: 50%;
    }  
}


@media screen and (max-width: 720px) { 
    .image_section  img:first-child{
        display:none;
    }
    .navbar  { 
    min-height: 15px; 
    
    width: 100vw;
    margin-left: -50vw;
    margin-right: -50px;
    left: 50%;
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
  
 width: 100vw;
 margin-left: -50vw;
 margin-right: -50px;
 left: 50%;
}  
}
/*
.topnav {
  background-color: transparent;
  overflow: hidden;
}

/* Style the links inside the navigation bar */
.topnav a{
  float: left; 
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
  font-size: 16px;
  border-bottom: 0px solid;
    margin-left: auto; 
    width: 100%;
} /*
.dropdown-submenu {
  position: relative;
}

.dropdown-submenu .dropdown-menu {
  top: 10%;
  left: 100%;
  margin-top: -1px;
}

.navbar-nav li:hover > ul.dropdown-menu {
    display: block;
}
@media (min-width: 992px){
	.dropdown-menu .dropdown-toggle:after{
		border-top: .3em solid transparent;
	    border-right: 0;
	    border-bottom: .3em solid transparent;
	    border-left: .3em solid;
	}
	.dropdown-menu .dropdown-menu{
		margin-left:0; margin-right: 0;
	}
	.dropdown-menu li{
		position: relative;
	}
	.nav-item .submenu{ 
		display: none;
		position: absolute;
		left:100%; top:-7px;
	}
	.nav-item .submenu-left{ 
		right:100%; left:auto;
	}
	.dropdown-menu > li:hover{ background-color: #f1f1f1 }
	.dropdown-menu > li:hover > .submenu{
		display: block;
	}
}   */
</style>

<div class="p-3 bg-white" style="margin-top:5px;">
      <div id="maincontent1">
          <img align="left" src="assets/img/Logo_1.png"  width="300" height="25"/>
      </div> 
    <div class="col-md-12 image_section" style="padding: 0px;">
        <div> 
            <img  align="right" class="img2" src="assets/img/motto.png" width="242" height="24">
        </div>
    </div>
</div>
<!---->
<nav class="navbar sticky-top navbar-expand-lg  navbar-inverse navbar-light  bg-white"> 
        <div class="container-fluid topnav"> 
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
                                <a class="dropdown-item" href="./index_team.php?page=team_home&id=<?php echo$_SESSION['login_id']; ?>&pages=22">Team Registration</a>
                                 <a href="#" data-bs-toggle="dropdown" class="dropdown-item dropdown-toggle">Project Registration</a>
                                         <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                           
                                         <li> <a href="./index_team.php?page=project_home&id=<?php echo$_SESSION['login_id']; ?>&pages=25" class="dropdown-item">Project Home</a></li>
                                            
                                         <li><a href="#" class="dropdown-item">Item 2</a></li>
                                           
                                         <li> <a href="#" class="dropdown-item">Item 3</a></li>
                                           
                                        </ul> 
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="./index_team.php?page=project_progress&id=<?php echo$_SESSION['login_id']; ?>&pages=35">Project Progress</a>
                            <a class="dropdown-item" href="./index_team.php?page=project_drop&id=<?php echo$_SESSION['login_id']; ?>&pages=37">Project Drop</a>
                      </div>
                    </li>
                </div>
                <div class="navbar-nav ms-auto"> 
                <li class="nav-item">   <i class="fs-4 bi-power-off"></i>
                <a class="nav-item nav-link dropdown-item" href="logout.php"><i class="fa fa-power-off">
                 </i>  Logout</a> </li>
          
                </div>
            </div>
        </div>
</div> 
</nav>


<!--
<nav class="navbar sticky-top navbar-expand-lg  navbar-inverse navbar-light  bg-white">
    <div class="container">
        <a class="navbar-brand" href="#"><?php 
                        $teams = $conn->query("SELECT * FROM company WHERE company_id='".$_SESSION['login_company_id']."'");
                        while($rbw= $teams->fetch_assoc()):
                                $company_id=$rbw['company_id'];
                        ?>
                   <a href="#" class="nav-link"> <b><p style="color:green"><?php echo $rbw['company_sub_name'] ?></p></b> </a>
                    <?php endwhile; ?></a>
        <button class="navbar-toggler navbar-toggler-right" type="button" data-bs-toggle="collapse" data-bs-target="#navbar1">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbar1">
            <ul class="navbar-nav">
                <li class="nav-item active">
                    <a class="nav-link" href="#">Home</a>
                </li>
                <li class="nav-item lightbox"> <a href="#" class="nav-link">Dashboard</a></li>
                
                <li class="nav-item dropdown">
                    <a href="#" id="menu" data-bs-toggle="dropdown" class="nav-link dropdown-toggle" data-bs-display="static">Project Management</a>
                    <ul class="dropdown-menu">
                        <li class="dropdown-submenu">
                            <a href="#" data-bs-toggle="dropdown" class="dropdown-item dropdown-toggle">Team Registration</a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a href="#" class="dropdown-item">Item 1</a>
                                </li>
                                <li>
                                    <a href="#" class="dropdown-item">Item 2</a>
                                </li>
                                <li>
                                    <a href="#" class="dropdown-item">Item 3</a>
                                </li>
                            </ul>
                        </li>
                        <li class="dropdown-submenu">
                            <a href="#" data-bs-toggle="dropdown" class="dropdown-item dropdown-toggle">Project Registration</a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a href="#" class="dropdown-item">Item a</a>
                                </li>
                                <li>
                                    <a href="#" class="dropdown-item">Item b</a>
                                </li>
                                <li>
                                    <a href="#" class="dropdown-item">Item c</a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item lightbox">
                            <a class="nav-link" href="#">Project Progress</a>
                        </li>  
                        <li class="nav-item lightbox">
                            <a class="nav-link" href="#">Project Drop</a>
                        </li>  
                    </ul>
                </li>
                 <li class="nav-item">
                    <a class="nav-link" href="#">Project Progress</a>
                </li>   
            </ul>
             <ul class="navbar-nav ml-auto">
                <li class="nav-item active">
                    <a class="nav-link" href="#">Link</a>
                </li>
            </ul> 
            <div class="navbar-nav ms-auto"> 
                <li class="nav-item">   <i class="fs-4 bi-power-off"></i>
                <a class="nav-item nav-link dropdown-item" href="logout.php"><i class="fa fa-power-off">
                 </i>  Logout</a> </li>
          
                </div>
        </div>
    </div>
</nav>-->
<!--
<nav class="navbar sticky-top navbar-expand-lg  navbar-inverse navbar-light  bg-white">
<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#main_nav">
    <span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse" id="main_nav">

<ul class="navbar-nav"><?php 
                        $teams = $conn->query("SELECT * FROM company WHERE company_id='".$_SESSION['login_company_id']."'");
                        while($rbw= $teams->fetch_assoc()):
                                $company_id=$rbw['company_id'];
                        ?>
                   <a href="#" class="nav-link"> <b><p style="color:green"><?php echo $rbw['company_sub_name'] ?></p></b> </a>
                    <?php endwhile; ?>
<li class="nav-item"> <a class="nav-link" href="#"> Home </a> </li>
<li class="nav-item"> <a class="nav-link" href="#"> Dashboard </a></li>
<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">  Project Management  </a>
    <ul class="dropdown-menu"> 
	  <li><a class="dropdown-item" href="#"> Team Registration </a>
		 <ul class="submenu dropdown-menu">
		    <li><a class="dropdown-item" href=""> New Team Registration</a></li>
		    <li><a class="dropdown-item" href=""> Team Registered</a></li> 
			 <!--<ul class="submenu dropdown-menu">
			    <li><a class="dropdown-item" href=""> Fourth level 1</a></li>
			    <li><a class="dropdown-item" href=""> Fourth level 2</a></li>
			</ul>
		    </li>
		   <li><a class="dropdown-item" href=""> Second level  4</a></li>
		    <li><a class="dropdown-item" href=""> Second level  5</a></li> 
		 </ul>
	  </li>
      <li><a class="dropdown-item" href="#"> Project Registration </a>
		 <ul class="submenu dropdown-menu">
		    <li><a class="dropdown-item" href=""> New Project Registration</a></li>
		    <li><a class="dropdown-item" href=""> Project Registered</a></li>
		    <li><a class="dropdown-item" href=""> Third level 3 &raquo </a>
			<ul class="submenu dropdown-menu">
			    <li><a class="dropdown-item" href=""> Fourth level 1</a></li>
			    <li><a class="dropdown-item" href=""> Fourth level 2</a></li>
			</ul>
		    </li>
		    <li><a class="dropdown-item" href=""> Second level  4</a></li>
		    <li><a class="dropdown-item" href=""> Second level  5</a></li> 
		 </ul>
	  </li>
	 <li><a class="dropdown-item" href="#"> Dropdown item 3 </a></li>
	  <li><a class="dropdown-item" href="#"> Dropdown item 4 </a>
    </ul>
</li>
  <li class="nav-item"> <a class="nav-link" href="#"> First level 1 </a> </li>
<li class="nav-item"> <a class="nav-link" href="#"> First level 2 </a></li> 
</ul>

</div>  
</nav>-->
<script>
    $(document).on('click', '.dropdown-menu', function (e) {
  e.stopPropagation();
});

// make it as accordion for smaller screens
if ($(window).width() < 992) {
  $('.dropdown-menu a').click(function(e){
    e.preventDefault();
      if($(this).next('.submenu').length){
        $(this).next('.submenu').toggle();
      }
      $('.dropdown').on('hide.bs.dropdown', function () {
     $(this).find('.submenu').hide();
  })
  });
}
    </script>