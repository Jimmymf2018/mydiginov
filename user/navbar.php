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
    margin-left: -70vw;
    margin-right: -70px;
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
    margin-left: -70vw;
    margin-right: -70px;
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
    
    width: 101vw;
    margin-left: -70vw;
    margin-right:  -28px;
    left: 80%;
    }  
}
 
no-horizontal-scrollbar {
  /* Keeps the horizontal scrollbar hidden */
  overflow-x: hidden;
}

.no-vertical-scrollbar {
  /* Keeps the vertical scrollbar hidden */
  overflow-y: hidden;
}

.no-scrollbars {
  /* Keeps both the horizontal and vertical 
     scrollbars hidden */
  overflow: hidden;
}
/*
.topnav {
  background-color: transparent;
  overflow: hidden;
}

/* Style the links inside the navigation bar */
.topnav a {
    float: left;  
    padding: 14px 16px;
    text-decoration: none;
    font-size: 16px;
    border-bottom: 0px solid;
    margin-left: auto; 
    width: 100%;
    padding-left: 0;
 
       
    display: block;
    text-align: left;

}  
 
.icon-button {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 50px;
  height: 50px;
  color: #333333;
  background: #dddddd;
  border: none;
  outline: none;
  border-radius: 50%;
}

.icon-button:hover {
  cursor: pointer;
}

.icon-button:active {
  background: #cccccc;
}

.icon-button__badge {
  position: absolute;
  top: -10px;
  right: -10px;
  width: 25px;
  height: 25px;
  background: red;
  color: #ffffff;
  display: flex;
  justify-content: center;
  align-items: center;
  border-radius: 50%;
}


/* Style the links inside the navigation bar */
.topnav a {
  float: left; 
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
  font-size: 16px;
  border-bottom: 0px solid;
    margin-left: auto; 
    width: 100%;

    
  float: none;
  padding: 12px 16px;
  text-decoration: none;
  display: block;
  text-align: left;

}  


.icon-button {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 50px;
  height: 50px;
  color: #333333;
  background: #dddddd;
  border: none;
  outline: none;
  border-radius: 50%;
}

.icon-button:hover {
  cursor: pointer;
}

.icon-button:active {
  background: #cccccc;
}

.icon-button__badge {
  position: absolute;
  top: -10px;
  right: -10px;
  width: 25px;
  height: 25px;
  background: red;
  color: #ffffff;
  display: flex;
  justify-content: center;
  align-items: center;
  border-radius: 50%;
}


@media only screen and (max-width: 991px) {
    .navbar-hover .show > .dropdown-toggle::after{
        transform: rotate(-90deg);
    }
}
@media only screen and (min-width: 992px) {
    .navbar-hover .collapse ul li{position:relative;}
    .navbar-hover .collapse ul li:hover> ul{display:block}
    .navbar-hover .collapse ul ul{position:absolute;top:100%;left:0;min-width:250px;display:none}
    .navbar-hover .collapse ul ul ul{position:absolute;top:0;left:100%;min-width:250px;display:none}
    /*.navbar-hover .collapse ul ul ul ul{position:absolute;top:0;left:-100%;min-width:250px;display:none;z-index:1}*/
}

@media (min-width: 720px) {
    .navbar-hover .collapse ul li{position:relative;}
    .navbar-hover .collapse ul li:hover> ul{display:block}
    .navbar-hover .collapse ul ul{position:absolute;top:100%;left:0;min-width:250px;display:none}
    .navbar-hover .collapse ul ul ul{position:absolute;top:0;left:100%;min-width:250px;display:none}
    /*.navbar-hover .collapse ul ul ul ul{position:absolute;top:0;left:-100%;min-width:250px;display:none;z-index:1}*/

}
 
@media (min-width: 600px) {
    .navbar-hover .collapse ul li{position:relative;}
    .navbar-hover .collapse ul li:hover> ul{display:block}
    .navbar-hover .collapse ul ul{position:absolute;top:100%;left:0;min-width:250px;display:none}
    .navbar-hover .collapse ul ul ul{position:absolute;top:0;left:100%;min-width:250px;display:none}
    /*.navbar-hover .collapse ul ul ul ul{position:absolute;top:0;left:-100%;min-width:250px;display:none;z-index:1}*/

}


@media (min-width: 480px) {
    .navbar-hover .collapse ul li{position:relative;}
    .navbar-hover .collapse ul li:hover> ul{display:block}
    .navbar-hover .collapse ul ul{position:absolute;top:100%;left:0;min-width:250px;display:none}
    .navbar-hover .collapse ul ul ul{position:absolute;top:0;left:100%;min-width:250px;display:none}
    /*.navbar-hover .collapse ul ul ul ul{position:absolute;top:0;left:-100%;min-width:250px;display:none;z-index:1}*/

}

@media (min-width: 320px) {
    .navbar-hover .collapse ul li{position:relative;}
    .navbar-hover .collapse ul li:hover> ul{display:block}
    .navbar-hover .collapse ul ul{position:absolute;top:100%;left:0;min-width:250px;display:none}
    .navbar-hover .collapse ul ul ul{position:absolute;top:0;left:100%;min-width:250px;display:none}
    /*.navbar-hover .collapse ul ul ul ul{position:absolute;top:0;left:-100%;min-width:250px;display:none;z-index:1}*/

}

nav {
  &.primary-navigation {

    ul li {
      list-style: none;
      margin: 0 auto;
      border-left: 2px solid #3ca0e7;
      display: inline-block;
      padding: 0 30px;
      position: relative;
      text-decoration: none;
      text-align: center; 
    }

    li a {
      color: black;
    }

    li a:hover {
      color: #3ca0e7;
    }

    li:hover {
      cursor: pointer;
    }

    ul li ul {
      visibility: hidden;
      opacity: 0;
      position: absolute;
     padding-left: 0;
      left: 0;
      display: none;
      background: white;
    }

    ul li:hover > ul,
    ul li ul:hover {
      visibility: visible;
      opacity: 1;
      display: block;
      min-width: 250px;
      text-align: left;
      padding-top: 20px;
      box-shadow: 0px 3px 5px -1px #ccc;
    }

    ul li ul li {
      clear: both;
      width: 100%;
      text-align: left;
      margin-bottom: 20px;
      border-style: none;
    }

    ul li ul li a:hover {
      padding-left: 10px;
      border-left: 2px solid #3ca0e7;
      transition: all 0.3s ease;
    }
  }
}

a {

    text-decoration: none;

    &:hover {
        color: #3CA0E7;
    }
 
}

 ul li ul li a { transition: all 0.5s ease; }
/*
.dropdown-menu {
   max-height:300px;
   overflow:scroll; 
   position: relative;
   z-index: 1;
   width: 20rem;
}*/
/* NEW 2nd-Level Dropdown CSS START */
.dropdown-submenu{position: relative;}
.dropdown-submenu .caret{-webkit-transform: rotate(-90deg); transform: rotate(-90deg);}
.dropdown-submenu > .dropdown-menu {top:0; left:100%; margin-top:-6px; margin-left:-1px;}
.dropdown-submenu.open > a:after{border-left-color:#fff;}
.dropdown-submenu.open > .dropdown-menu, .dropdown-submenu.open > .dropdown-menu {display: block;}
.dropdown-submenu .dropdown-menu{margin-bottom: 8px;}
.navbar-default .navbar-nav .open .dropdown-menu .dropdown-submenu ul{background-color: #f6f6f6;}
.navbar-inverse .navbar-nav .open .dropdown-menu .dropdown-submenu ul{background-color:#333;}
.navbar .navbar-nav .open .dropdown-submenu .dropdown-menu > li > a{padding-left: 30px;}
@media screen and (min-width:992px){
    .dropdown-submenu .dropdown-menu{margin-bottom: 2px;}
    .navbar .navbar-nav .open .dropdown-submenu .dropdown-menu > li > a{padding-left: 25px;}
    .navbar-default .navbar-nav .open .dropdown-menu .dropdown-submenu ul{background-color:#fff;}
    .navbar-inverse .navbar-nav .open .dropdown-menu .dropdown-submenu ul{background-color:#fff;}
}
/* NEW 2nd-Level Dropdown CSS END */ 
</style>  
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.12.1/js/all.min.js" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.12.1/css/all.min.css">
 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>

<div class="p-3 bg-white" style="margin-top:5px;">
    <div class="container d-flex flex-row-reverse" style="position:absolute;left:170px;top:15px;width:214px;height:24px;z-index:4;"> 
          <img align="left" src="../assets/img/Logo_1.png"  width="350" height="30"/>
      </div> 
    <div class="col-md-12 image_section" style="padding: 0px;">
        <div> 
            <img  align="right" class="img2" src="../assets/img/motto.png" width="242" height="24">
        </div>
    </div>
</div>
<br>
<nav class="navbar sticky-top navbar-expand-md  navbar-inverse navbar-light  navbar-hover  bg-white primary-navigation"> 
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
                <li class="nav-item lightbox"> 
                    <div class="col-md-12 image_section" style="padding: -16px;top:12">
                        <img src="../assets/img/DigInov_01.png"  width="130" height="45"  class="d-inline-block align-middle mr-2">
                    </div> 
                </li> &nbsp;&nbsp;&nbsp;
               <!--  <li class="nav-item">
                <a class="nav-link" href="#">
                <?php 
                        $teams = $conn->query("SELECT * FROM company WHERE company_id='".$_SESSION['login_inov_company_id']."'");
                        while($rbw= $teams->fetch_assoc()):
                                $company_id=$rbw['company_id'];
                        ?>
                         <b style="color:green"><?php echo $rbw['company_sub_name'] ?> </b>
                   <?php endwhile; ?></a>
            </li> -->
            <li class="nav-item active">
                <a class="nav-link"  href="./index_team.php?page=dashboard"  style="color:black">Dashboard <span class="sr-only">(current)</span></a>  
            </li>&nbsp;&nbsp;&nbsp;
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#"  style="color:black" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Innovation Project
                </a>
                <ul class="dropdown-menu"> 
                    <li><a class="dropdown-item dropdown-toggle" href="#">Project Management </a>
                        <ul class="dropdown-menu">
                                <?php if($_SESSION['login_inov_jabatan']=='201'||$_SESSION['login_inov_jabatan']=='203'|| $_SESSION['login_inov_jabatan']=='205' || $_SESSION['login_inov_jabatan']=='206'   || $_SESSION['login_inov_jabatan']=='208'  || $_SESSION['login_inov_jabatan']=='209' || $_SESSION['login_inov_jabatan']=='301' || $_SESSION['login_inov_jabatan']=='306'  || $_SESSION['login_inov_jabatan']=='212' || $_SESSION['login_inov_jabatan']=='207'  || $_SESSION['login_inov_jabatan']=='208' ){?>
                             <li><a class="dropdown-item" href="./index_team.php?page=team_home&id=<?php echo$_SESSION['login_inov_id']; ?>&pages=22">Team Registration</a></li>
                            <li><a class="dropdown-item" href="./index_team.php?page=project_home&id=<?php echo$_SESSION['login_inov_id']; ?>&pages=25">Project Registration</a></li>
                            <li><a class="dropdown-item" href="./index_team.php?page=project_progress&id=<?php echo$_SESSION['login_inov_id']; ?>&pages=35">Project Progress</a></li>
                            <?php } else { ?>
                            <li><a class="dropdown-item" href="./index_team.php?page=project_progress&id=<?php echo$_SESSION['login_inov_id']; ?>&pages=35">Project Progress</a></li>
                            <?php } ?>
                           <!-- <li><a class="dropdown-item dropdown-toggle" href="#">Subsubmenu</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">Subsubmenu 1</a></li>
                                    <li><a class="dropdown-item" href="#">Subsubmenu 2</a></li>
                                </ul>
                            </li>
                            <li><a class="dropdown-item dropdown-toggle" href="#">Subsubmenu 2</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">Subsubmenu 2.1</a></li>
                                    <li><a class="dropdown-item" href="#">Subsubmenu 2.2</a></li>
                                </ul>
                            </li>-->
                        </ul>
                    </li>
                   <!-- <li><a class="dropdown-item dropdown-toggle" href="#">Submenu 2</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Submenu 2 link</a></li>
                            <li><a class="dropdown-item" href="#">Submenu 2 link 2</a></li>
                            <li><a class="dropdown-item dropdown-toggle" href="#">Subsubmenu 2</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">Link</a></li>
                                    <li><a class="dropdown-item" href="#">Link</a></li>
                                </ul>
                            </li>
                        </ul>
                    </li>-->
                </ul>
            </li>&nbsp;&nbsp;&nbsp;
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#"  style="color:black" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    i-Blizt
                </a>
                <ul class="dropdown-menu"> 
                    <li><a class="dropdown-item dropdown-toggle" href="#">Improvement Management </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="./index_team.php?page=blitz_improvement_list&pages=35">Improvement Execution</a></li> 
                         </ul>
                    </li> 
                 </ul>
            </li>  <?php if($_SESSION['login_inov_jabatan']<>'203' && $_SESSION['login_inov_jabatan']<>'204' && $_SESSION['login_inov_jabatan']<>'205'  && $_SESSION['login_inov_jabatan']<>'208' ){?>
                <?php  } ?>&nbsp;&nbsp;&nbsp;
            <?php if($_SESSION['login_inov_jabatan']<>'204' && $_SESSION['login_inov_jabatan']<>'208'  && $_SESSION['login_inov_jabatan']<>'205'  && $_SESSION['login_inov_company_id']=='100'){?>
           
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#"  style="color:black" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Cost Saving Analysis
                </a>
                <ul class="dropdown-menu"> 
                    <li><a class="dropdown-item" href="#">Project Cost Saving </a>
                        
                    </li> 
                 </ul>
            </li>  <?php  } ?>

                        <!-- Sekretaris -->
                        <?php if($_SESSION['login_inov_jabatan']=='202' ){ ?>
                        <li class="nav-item lightbox">  
                            <?php  
                            $qry = "SELECT count(a.project_check) AS tot1 FROM project_check  a LEFT JOIN project_list b ON a.project_id=b.project_id
                            where  b.company_id='".$_SESSION['login_inov_company_id']."' and a.approve_check=0"; 
                                
                            $rs = $conn->query($qry); 
                            while($r1w = $rs->fetch_array(MYSQLI_ASSOC)):   
                                   $tot1=!empty($r1w['tot1'])?$r1w['tot1']:0;  
                                   $total=$tot1; 
                            ?>  
                     
                             <a class="nav-link dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                               <i class="fa fa-bell" aria-hidden="true"></i>
                               <?php if($total>0) {?>
                            <span class="badge rounded-pill badge-notification bg-danger"><?php echo $total;?></span>
                            <?php }else{}?>
                            </a>  
                            <div class="dropdown-menu">  
                             <span class="dropdown-item dropdown-header"><?php echo $total;?> Notifications</span>
                                
                                <div class="dropdown-divider"></div>
                                <a href="#" class="dropdown-item">
                                <span class="dropdown-item dropdown-header"><i class="fa fa-users"></i> Project Check <?php echo $tot1;?> Requests </span>
                                <?php  
                                            $qry2 = "SELECT *
                                                    FROM  project_check  
                                                    WHERE  approve_check=0 ";   
                                                $rs = $conn->query($qry2); 
                                                while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                                $project_id=$rxw['project_id'];   
                                                $project_check=$rxw['project_check'];  
                                                $approve1=$rxw['approve_check']; 
                                                $approve2=$rxw['approve_check2'];  
                                                if( $approve1==0){
                                                ?>  
                                                <a href="./index_team.php?page=project_checkaction_sub_approve&projects=<?php echo $project_id; ?>&code=<?php echo $project_check; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_check;?></i></span></a> <!---->
                                            <?php } else { ?>

                                            <?php } ?>
                                        <?php  endwhile;   ?> 
                                </a>    
                                   <?php  endwhile; ?>  
                        <?php } ?>  
                          </li>  
 
                   <!-- Administrator-->
                   
                   <?php if($_SESSION['login_inov_jabatan']=='206' && $_SESSION['login_inov_jabatan']=='306' ){ ?>
                          <li class="nav-item lightbox">   
                           <?php  
                             
                           
                            $qry2 = "SELECT  count(project_id) as tot2 FROM project_list  
                                     where   reject1=1 OR reject2=1  and  company_id='".$_SESSION['login_inov_company_id']."'"; 

                            $rd= $conn->query($qry2); 
                            while($r2w = $rd->fetch_array(MYSQLI_ASSOC)):   
                                      $tot2=!empty($r2w['tot2'])?$r2w['tot2']:0;    
                       
                                $totalb=$tot2 ; 
                            ?>  
                     
                     <a class="nav-link dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                           <i class="fa fa-envelope" aria-hidden="true"></i> 
                           <?php if($totalb>0) {?>
                            <span class="badge rounded-pill badge-notification bg-danger"><?php echo $totalb;?></span>
                            <?php }else{}?>
                           </a>  
                            
                            <div class="dropdown-menu">  
                              <span class="dropdown-item dropdown-header"><?php echo $totalb;?> Notifications</span>
                                <div class="dropdown-divider"></div> 
                                
                                
                                <a href="#" class="dropdown-item"> 
                                <?php  $qry2 = "SELECT project_id,project_name,reject1,reject2,desc_reject1,desc_reject2 FROM  project_list  
                                                where  reject1=1 or reject2=1 "; 
                                    $rs = $conn->query($qry2); 
                                    while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                    $project_id=$rxw['project_id'];   
                                    $project_name=$rxw['project_name'];  
                                    $reject1=$rxw['reject1'];    
                                    $reject2=$rxw['reject2'];    
                                    $desc_reject1=$rxw['desc_reject1'];    
                                    $desc_reject2=$rxw['desc_reject2'];    
                                    if($reject1==1 || $reject2==1  ){?>
                                    <a href="./index_team.php?page=project_new_edit&project=<?php echo $project_id; ?>&pages=35" ><span class="text-sm" style="color:red">- <i><?php echo $project_id;?></i> Rejected</span></a> <!---->
                                    <?php } else {  } ?>
                                    <?php  endwhile; ?> 
                                </a> 
                            
                                <?php  endwhile; ?>   
                            </li> 

                    <?php } ?> 
 
            
                   <!-- Admin Lokasi-->
                   <?php if($_SESSION['login_inov_jabatan']=='208' ){ ?>
                          <li class="nav-item lightbox">   
                           <?php                           
                            $qry2 = "SELECT  count(project_id) as tot2 FROM project_list  
                                     where    company_id='".$_SESSION['login_inov_company_id']."' and reject1=1 "; 

                            $rd= $conn->query($qry2); 
                            while($r2w = $rd->fetch_array(MYSQLI_ASSOC)):   
                                      $tot2=!empty($r2w['tot2'])?$r2w['tot2']:0;                                          
                           
                            $qry3 = "SELECT  count(a.project_id) as tot2 FROM project_plan  a LEFT JOIN project_list b ON a.project_id=b.project_id
                            where   b.company_id='".$_SESSION['login_inov_company_id']."' and   a.reject=1  "; 

                            $rds= $conn->query($qry3); 
                            while($r3w = $rds->fetch_array(MYSQLI_ASSOC)):   
                                     $tot3=!empty($r3w['tot2'])?$r3w['tot2']:0;    
               
                             $qry4 = "SELECT  count(a.project_id) as tot2 FROM project_do  a  LEFT JOIN project_list b ON a.project_id=b.project_id
                             where   b.company_id='".$_SESSION['login_inov_company_id']."' and   a.reject1=1 OR a.reject2=1"; 
 
                             $rds= $conn->query($qry4); 
                             while($r3w = $rds->fetch_array(MYSQLI_ASSOC)):   
                                      $tot4=!empty($r3w['tot2'])?$r3w['tot2']:0;    

                              $qry5 = "SELECT  count(a.project_id) as tot2 FROM project_check a  LEFT JOIN project_list b ON a.project_id=b.project_id
                              where   b.company_id='".$_SESSION['login_inov_company_id']."' and   a.reject1=1"; 
  
                              $rds= $conn->query($qry5); 
                              while($r3w = $rds->fetch_array(MYSQLI_ASSOC)):   
                                     $tot5=!empty($r3w['tot2'])?$r3w['tot2']:0;    

                               $qry6 = "SELECT  count(a.project_id) as tot2 FROM project_final a  LEFT JOIN project_list b ON a.project_id=b.project_id
                               where   b.company_id='".$_SESSION['login_inov_company_id']."'  and reject_final=1  or  a.reject_final2=1 "; 
   
                               $rds= $conn->query($qry6); 
                               while($r3w = $rds->fetch_array(MYSQLI_ASSOC)):   
                                      $tot6=!empty($r3w['tot2'])?$r3w['tot2']:0;    

                                $totalb=$tot2+$tot3+$tot4+$tot5+$tot6 ; 
                            ?>  
                     
                     <a class="nav-link dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                           <i class="fa fa-envelope" aria-hidden="true"></i> 
                           <?php if($totalb>0) {?>
                            <span class="badge rounded-pill badge-notification bg-danger"><?php echo $totalb;?></span>
                            <?php }else{}?>
                           </a>  
                            
                            <div class="dropdown-menu">  
                              <span class="dropdown-item dropdown-header"><?php echo $totalb;?> Notifications</span>
                                <div class="dropdown-divider"></div>      
                                <a href="#" class="dropdown-item"> 
                                <span class="dropdown-item dropdown-header"><i class="fa fa-tasks"></i> Project Update <?php echo $tot2;?> Requests<br></span>
                                <?php  $qry2 = "SELECT project_id,project_name,reject1,reject2,desc_reject1,desc_reject2 FROM  project_list  
                                                where  company_id='".$_SESSION['login_inov_company_id']."' and reject1=1 "; 
                                    $rs = $conn->query($qry2); 
                                    while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                    $project_id=$rxw['project_id'];   
                                    $project_name=$rxw['project_name'];  
                                    $reject1=$rxw['reject1'];    
                                    $reject2=$rxw['reject2'];    
                                    $desc_reject1=$rxw['desc_reject1'];    
                                    $desc_reject2=$rxw['desc_reject2'];    
                                    if($reject1==1 || $reject2==1  ){?>
                                    <a href="./index_team.php?page=project_new_edit&project=<?php echo $project_id; ?>&pages=35" ><span class="text-sm" style="color:red">- <i><?php echo $project_id;?></i> Rejected</span></a> <!---->
                                    <?php } else {  } ?>
                                    <?php  endwhile; ?> 
                                </a> 
                                <a href="#" class="dropdown-item"> 
                                <span class="dropdown-item dropdown-header"><i class="fa fa-plane"></i> Plan  Update <?php echo $tot3;?> Requests<br></span>
                                <?php  $qry2 = "SELECT b.project_id,a.project_plan,a.reject,a.reject1,a.reject2,a.desc_reject1,a.desc_reject2 FROM  project_plan a 
                                                LEFT JOIN project_list b ON a.project_id=b.project_id
                                                where   b.company_id='".$_SESSION['login_inov_company_id']."' AND a.reject=1 "; 
                                    $rs = $conn->query($qry2); 
                                    while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                    $project_id=$rxw['project_id'];   
                                    $project_plan=$rxw['project_plan'];  
                                    $reject=$rxw['reject'];    
                                    $reject1=$rxw['reject1'];    
                                    $reject2=$rxw['reject2'];    
                                    $desc_reject1=$rxw['desc_reject1'];    
                                    $desc_reject2=$rxw['desc_reject2'];    
                                    if($reject==1 || $reject1==1 || $reject2==1  ){?>
                                    <a href="./index_team.php?page=project_plan_sub_edit&projects=<?php echo $project_id; ?>&code=<?php echo $project_plan; ?>&pages=35" ><span class="text-sm" style="color:red">- <i><?php echo $project_id;?></i> Rejected</span></a> <!---->
                                    <?php } else {  } ?>
                                    <?php  endwhile; ?> 
                                </a> 
                                <a href="#" class="dropdown-item"> 
                                <span class="dropdown-item dropdown-header"><i class="fa fa-cog"></i> Do Update <?php echo $tot4;?> Requests<br></span>
                                <?php  $qry2 = "SELECT a.project_id,a.project_do,a.reject1,a.reject2,a.desc_reject1,a.desc_reject2 FROM  project_do a LEFT JOIN project_list b ON a.project_id=b.project_id
                                                where   b.company_id='".$_SESSION['login_inov_company_id']."' and  a.reject1=1 OR a.reject2=1 "; 
                                    $rs = $conn->query($qry2); 
                                    while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                    $project_id=$rxw['project_id'];   
                                    $project_do=$rxw['project_do'];  
                                    $reject1=$rxw['reject1'];    
                                    $reject2=$rxw['reject2'];    
                                    $desc_reject1=$rxw['desc_reject1'];    
                                    $desc_reject2=$rxw['desc_reject2'];    
                                    if($reject1==1 || $reject2==1  ){?>
                                    <a href="./index_team.php?page=project_do_sub_edit&projects=<?php echo $project_id; ?>&code=<?php echo $project_do; ?>&pages=35" ><span class="text-sm" style="color:red">- <i><?php echo $project_id;?></i> Rejected</span></a> <!---->
                                    <?php } else {  } ?>
                                    <?php  endwhile; ?> 
                                </a> 
                                <a href="#" class="dropdown-item"> 
                                <span class="dropdown-item dropdown-header"><i class="fa fa-check"></i> Check Update <?php echo $tot5;?> Requests<br></span>
                                <?php  $qry2 = "SELECT a.project_id,a.project_check,a.reject,a.reject1,a.reject2,a.desc_reject1,a.desc_reject2 FROM  project_check a LEFT JOIN project_list b ON a.project_id=b.project_id
                                                where   b.company_id='".$_SESSION['login_inov_company_id']."' and   a.reject1=1   "; 
                                    $rs = $conn->query($qry2); 
                                    while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                    $project_id=$rxw['project_id'];   
                                    $project_check=$rxw['project_check'];  
                                    $reject=$rxw['reject'];     
                                    $reject1=$rxw['reject1'];    
                                    $reject2=$rxw['reject2'];    
                                    $desc_reject1=$rxw['desc_reject1'];    
                                    $desc_reject2=$rxw['desc_reject2'];    
                                    if($reject==1 ||$reject1==1 || $reject2==1  ){?>
                                    <a href="./index_team.php?page=project_checkaction_sub_edit&projects=<?php echo $project_id; ?>&code=<?php echo $project_check; ?>&pages=35" ><span class="text-sm" style="color:red">- <i><?php echo $project_id;?></i> Rejected</span></a> <!---->
                                    <?php } else {  } ?>
                                    <?php  endwhile; ?> 
                                </a> 
                                <a href="#" class="dropdown-item"> 
                                <span class="dropdown-item dropdown-header"><i class="fa fa-flag-checkered"></i> Final Update <?php echo $tot6;?> Requests<br></span>
                                <?php  $qry2 = "SELECT project_id,project_final,reject_final,reject_final1,reject_final2,desc_reject1,desc_reject2 FROM  project_final  
                                                where  reject_final=1 or reject_final1=1 or reject_final2=1 "; 
                                    $rs = $conn->query($qry2); 
                                    while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                    $project_id=$rxw['project_id'];   
                                    $project_final=$rxw['project_final'];  
                                    $reject_final=$rxw['reject_final'];   
                                    $reject_final1=$rxw['reject_final1'];    
                                    $reject_final2=$rxw['reject_final2'];    
                                    $desc_reject1=$rxw['desc_reject1'];    
                                    $desc_reject2=$rxw['desc_reject2'];    
                                    if($reject_final==1 || $reject_final1==1 || $reject_final2==1  ){?>
                                    <a href="./index_team.php?page=project_final_sub_edit&projects=<?php echo $project_id; ?>&code=<?php echo $project_final; ?>&pages=35" ><span class="text-sm" style="color:red">- <i><?php echo $project_id;?></i> Rejected</span></a> <!---->
                                    <?php } else {  } ?>
                                    <?php  endwhile; ?> 
                                </a> 
                                <?php  endwhile; ?>   
                                <?php  endwhile; ?>   
                                <?php  endwhile; ?>   
                                <?php  endwhile; ?>   
                                <?php  endwhile; ?>    
                            </li> 

                    <?php } ?> 

               <!-- Promotor -->
                          <?php if($_SESSION['login_inov_jabatan']=='207'){ ?>
                          <li class="nav-item lightbox">   
                           <?php   
                            $qry2 = "SELECT  count(project_id) as tot2 FROM project_list  
                            where manager_id ='".$_SESSION['login_inov_emp']."' and  company_id='".$_SESSION['login_inov_company_id']."' and  approve1 = 1   AND  reject1 = 0 AND approve2 = 0  AND  reject2 = 0 ";                             
                            $rd= $conn->query($qry2); 
                            while($r2w = $rd->fetch_array(MYSQLI_ASSOC)):   
                                 $tot2=!empty($r2w['tot2'])?$r2w['tot2']:0;   
                             
                             $qry3 = "SELECT count(a.project_plan) as tot3 from project_plan   a LEFT JOIN project_list b ON a.project_id=b.project_id
                             where b.manager_id ='".$_SESSION['login_inov_emp']."' and b.company_id='".$_SESSION['login_inov_company_id']."' and a.approve_plan=1   and  a.approve_plan=1 and a.reject=0  and a.approve_plan2=1 and a.reject1=0  and  a.approve_plan3=0 and a.reject2=0 "; 
                            $rg= $conn->query($qry3); 
                            while($r3w = $rg->fetch_array(MYSQLI_ASSOC)):   
                                $tot3=!empty($r3w['tot3'])?$r3w['tot3']:0; 
 
                            $qry4 = "SELECT count(project_do) as tot4 from  project_do  a LEFT JOIN project_list b ON a.project_id=b.project_id
                            where b.manager_id ='".$_SESSION['login_inov_emp']."' and b.company_id='".$_SESSION['login_inov_company_id']."' and a.approve_do=1  and a.reject=0  and  a.approve_do2=1  and a.reject1=0  and   a.approve_do3=0  and a.reject2=0"; 
                            $rh= $conn->query($qry4); 
                            while($r4w = $rh->fetch_array(MYSQLI_ASSOC)):   
                                $tot4=!empty($r4w['tot4'])?$r4w['tot4']:0; 
     
                             $qry5 = "SELECT count(a.project_final) as tot5 from   project_final  a LEFT JOIN project_list b ON a.project_id=b.project_id
                             where b.manager_id ='".$_SESSION['login_inov_emp']."' and b.company_id='".$_SESSION['login_inov_company_id']."' and  a.approve_final=1  and a.reject_final=0 and  a.approve_final1=1  and a.reject_final1=0 and  a.approve_final1=1  and a.reject_final1=0 and a.approve_final2=1  and a.reject_final1=0 and a.approve_final3=0 and a.reject_final2=0"; 
                            $rb= $conn->query($qry5); 
                            while($r5w = $rb->fetch_array(MYSQLI_ASSOC)):   
                                $tot5=!empty($r5w['tot5'])?$r5w['tot5']:0; 
                            
                            $qry6 = "SELECT count(a.project_check) as tot6 from   project_check  a LEFT JOIN project_list b ON a.project_id=b.project_id
                            where b.manager_id ='".$_SESSION['login_inov_emp']."' and b.company_id='".$_SESSION['login_inov_company_id']."' and  a.approve_check=1  and a.reject=0  and  a.approve_check2=1  and a.reject1=0  and a.approve_check3=0 and a.reject2=0 "; 
                            $rb= $conn->query($qry6); 
                            while($r5w = $rb->fetch_array(MYSQLI_ASSOC)):   
                                $tot6=!empty($r5w['tot6'])?$r5w['tot6']:0;  

                            /*$qry7 = "SELECT count(code_blitz) as tot7 from   blitz_improvement 
                            where promotor ='".$_SESSION['login_inov_emp']."' and  approve_blitz2=0 and reject_blitz2=0 "; /*approve_blitz1=1 and reject_blitz1=1  or * /
                                $rb= $conn->query($qry7); 
                                while($r5w = $rb->fetch_array(MYSQLI_ASSOC)):   
                                $tot7=!empty($r5w['tot7'])?$r5w['tot7']:0;  */


                                $totalb=$tot2+$tot3+$tot4+$tot5+$tot6;
                            ?>  
                     
                             <a class="nav-link dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                 <i class="fa fa-bell" aria-hidden="true"></i>
                                 <?php if($totalb>0) {?>
                                 <span class="badge rounded-pill badge-notification bg-danger"><?php echo $totalb;?></span>
                                 <?php }else{}?>
                            </a> <!---->   
                            
                            <div class="dropdown-menu">  
                              <span class="dropdown-item dropdown-header"><?php echo $totalb;?> Notifications</span>
                                <div class="dropdown-divider"></div> 
                                <a href="#" class="dropdown-item">
                                <span class="dropdown-item dropdown-header"><i class="fa fa-tasks"></i> Project Approve <?php echo $tot2;?> Requests<br></span>
                                <?php  $qry2 = "SELECT project_id,project_name,approve1,approve2 FROM  project_list  
                                                where  manager_id ='".$_SESSION['login_inov_emp']."' and  company_id='".$_SESSION['login_inov_company_id']."' AND  approve1=1  AND  reject1=0 AND    approve2=0  AND  reject2=0   "; 
                                    $rs = $conn->query($qry2); 
                                    while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                    $project_id=$rxw['project_id'];   
                                    $project_name=$rxw['project_name'];  
                                    $approve1=$rxw['approve1'];    
                                    $approve2=$rxw['approve2'];    
                                    if(  $approve2==0){?>
                                    <a href="./index_team.php?page=project_new_register&project=<?php echo $project_id; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_id;?></i></span></a> <!---->
                                    <?php } else {  } ?>
                                    <?php  endwhile; ?> 
                                </a>  
                                <a href="#" class="dropdown-item">
                                <span class="dropdown-item dropdown-header"><i class="fa fa-plane"></i> Plan Approve <?php echo $tot3;?> Requests<br> </span>
                                    <?php  $qry2 = "SELECT a.project_id,a.project_plan 
                                                    FROM  project_plan   a LEFT JOIN project_list b ON a.project_id=b.project_id
                                                    where b.manager_id ='".$_SESSION['login_inov_emp']."' and b.company_id='".$_SESSION['login_inov_company_id']."' and  a.approve_plan2=1  and a.reject1=0  and  a.approve_plan3=0 and a.reject2=0 ";
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_plan=$rxw['project_plan']; ?> 
                                        <a href="./index_team.php?page=project_plan_sub_approve&projects=<?php echo $project_id; ?>&code=<?php echo $project_plan; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_id;?></i></span></a> <!---->
                                        <?php  endwhile; ?> 
                                    </a> 
  
                                    <a href="#" class="dropdown-item"> 
                                    <span class="dropdown-item dropdown-header"> <i class="fa fa-cog"></i> Do Approve <?php echo $tot4;?> Requests<br> </span>
                                    <?php  $qry2 = "SELECT a.project_id,a.project_do 
                                                    FROM   project_do   a LEFT JOIN project_list b ON a.project_id=b.project_id
                                                    where  b.manager_id ='".$_SESSION['login_inov_emp']."' and b.company_id='".$_SESSION['login_inov_company_id']."' and  a.approve_do2=1  and a.reject1=0  and   a.approve_do3=0  and a.reject2=0 "; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_do=$rxw['project_do']; ?>  
                                          <a href="./index_team.php?page=project_do_sub_approve&projects=<?php echo $project_id; ?>&code=<?php echo $project_do; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_id;?></i></span></a> 
                                        <?php  endwhile; ?>  
                                    </a> 
                                    <a href="#" class="dropdown-item">
                                    <span class="dropdown-item dropdown-header"><i class="fa fa-check" aria-hidden="true"></i> Check Approve <?php echo $tot6;?> Requests<br> </span>
                                    <?php  $qry2 = "SELECT a.project_id,a.project_check
                                                    FROM   project_check   a LEFT JOIN project_list b ON a.project_id=b.project_id
                                                    where b.manager_id ='".$_SESSION['login_inov_emp']."' and b.company_id='".$_SESSION['login_inov_company_id']."' and  a.approve_check2=1  and a.reject1=0 and a.approve_check3=0 and a.reject2=0  "; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_check=$rxw['project_check']; ?> 
                                        <a href="./index_team.php?page=project_checkaction_sub_approve&projects=<?php echo $project_id; ?>&code=<?php echo $project_check; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_id;?></i></span></a> <!---->
                                        <?php  endwhile; ?>  
                                    </a> 
                                    <a href="#" class="dropdown-item">
                                    <span class="dropdown-item dropdown-header"> <i class="fa fa-flag-checkered"></i> Final Approve <?php echo $tot5;?> Requests<br> </span>
                                    <?php  $qry2 = "SELECT a.project_id,a.project_final
                                                    FROM   project_final   a LEFT JOIN project_list b ON a.project_id=b.project_id
                                                    where  b.manager_id ='".$_SESSION['login_inov_emp']."' and b.company_id='".$_SESSION['login_inov_company_id']."' and  a.approve_final2=1  and a.reject_final1=0 and a.approve_final3=0 and a.reject_final2=0"; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_final=$rxw['project_final']; ?> 
                                        <a href="./index_team.php?page=project_final_sub_approve&projects=<?php echo $project_id; ?>&code=<?php echo $project_final; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_id;?></i></span></a> <!---->
                                        <?php  endwhile; ?> 
                                    </a> 
                                   <!-- <a href="#" class="dropdown-item">
                                    <span class="dropdown-item dropdown-header"> <i class="fa fa-flag-checkered"></i> Blitz Approve <?php echo $tot7;?> Requests<br> </span>
                                    <?php  $qryf = "SELECT  code_blitz 
                                                    FROM   blitz_improvement  
                                                    where  promotor ='".$_SESSION['login_inov_emp']."' and approve_blitz1=1 and reject_blitz1=1 or approve_blitz2=0  and reject_blitz2=0 "; 
                                        $rs = $conn->query($qryf); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $code_blitz=$rxw['code_blitz']; ?>   
                                        <a href="./index_team.php?page=blitz_improvement_approve&code=<?php echo $code_blitz; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $code_blitz;?></i></span></a>  
                                        <?php  endwhile; ?> 
                                    </a>  -->

                                      <?php  endwhile; ?> 
                                    <?php  endwhile; ?>  
                                <?php  endwhile; ?> 
                            <?php  endwhile; ?>  
                        <?php   endwhile; ?>  
                        <?php  // endwhile; ?>  
                        <?php // endwhile; ?>  
                            </li> 

                    <?php } ?> 
                    
                    
                <!-- Mentor -->
                          <?php if($_SESSION['login_inov_jabatan']=='205'){ ?>
                          <li class="nav-item lightbox">   
                           <?php   
                             $qry3a = "SELECT count(a.project_plan) as tot3 from project_plan   a LEFT JOIN project_list b ON a.project_id=b.project_id
                             where b.mentor='".$_SESSION['login_inov_emp']."' and b.company_id='".$_SESSION['login_inov_company_id']."' and a.approve_plan2=0 AND  a.reject=0 "; 
                            $rg= $conn->query($qry3a); 
                            while($ar3w = $rg->fetch_array(MYSQLI_ASSOC)):   
                                $tot3a=!empty($ar3w['tot3'])?$ar3w['tot3']:0; 
 
                              $qry4a = "SELECT count(a.project_do) as tot4 from  project_do  a LEFT JOIN project_list b ON a.project_id=b.project_id
                              where  b.mentor='".$_SESSION['login_inov_emp']."' and b.company_id='".$_SESSION['login_inov_company_id']."' and a.approve_do2=0 and a.reject=0"; 
                            $rh= $conn->query($qry4a); 
                            while($ar4w = $rh->fetch_array(MYSQLI_ASSOC)):   
                                $tot4a=!empty($ar4w['tot4'])?$ar4w['tot4']:0; 
     
                             $qry5a = "SELECT count(a.project_final) as tot5 from   project_final  a LEFT JOIN project_list b ON a.project_id=b.project_id
                             where   b.mentor='".$_SESSION['login_inov_emp']."' and b.company_id='".$_SESSION['login_inov_company_id']."' and a.approve_final2=0 AND a.reject_final1=0 "; 
                            $rb= $conn->query($qry5a); 
                            while($ar5w = $rb->fetch_array(MYSQLI_ASSOC)):   
                                $tot5a=!empty($ar5w['tot5'])?$ar5w['tot5']:0; 

                             $qry6a = "SELECT count(a.project_check) as tot6 from   project_check  a LEFT JOIN project_list b ON a.project_id=b.project_id
                             where   b.mentor='".$_SESSION['login_inov_emp']."' and b.company_id='".$_SESSION['login_inov_company_id']."' and   a.approve_check2=0 AND a.reject1=0 "; 
                            $rb= $conn->query($qry6a); 
                            while($ar5w = $rb->fetch_array(MYSQLI_ASSOC)):   
                                $tot6a=!empty($ar5w['tot6'])?$ar5w['tot6']:0; 
                                    
                                $totalba=$tot3a+$tot4a+$tot5a+$tot6a; 
                                $totalx=!empty($totalba)?$totalba:0; 
                            ?>  
                     
                            <a class="nav-link dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                           <i class="fa fa-bell" aria-hidden="true"></i>
                           <?php if($totalx>0) {?>
                            <span class="badge rounded-pill badge-notification bg-danger"><?php echo $totalx;?></span>
                            <?php }else{}?>
                           </a> <!---->   
                            
                           <ul class="dropdown-menu">  
                          <a tabindex="-1" href="#" class="dropdown-submenu-toggle"><span class="dropdown-item dropdown-header"><?php echo $totalx;?> Notifications</span><br> </a>
                             <div class="dropdown-divider"></div>
                                <li class="dropdown-submenu">
                                <a tabindex="-1" href="#" class="dropdown-submenu-toggle"><i class="fa fa-plane"></i> Plan Approve <?php echo $tot3a;?> Requests </a>
                                <ul class="dropdown-menu">
                                <?php  $qry2 = "SELECT a.project_id,a.project_plan  from project_plan   a LEFT JOIN project_list b ON a.project_id=b.project_id
                             where b.mentor='".$_SESSION['login_inov_emp']."' and b.company_id='".$_SESSION['login_inov_company_id']."' and a.approve_plan2=0 AND a.reject=0 AND a.reject1=0   "; 
                                    $rs = $conn->query($qry2); 
                                    while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                    $project_id=$rxw['project_id'];   
                                    $project_plan=$rxw['project_plan']; ?> 
                                        <li> <a href="./index_team.php?page=project_plan_sub_approve&projects=<?php echo $project_id; ?>&code=<?php echo $project_plan; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_id;?></i></span></a></li> <!---->
                                    <?php  endwhile; ?> 
                                </ul>
                                 </li> <br>
                              
                                <li class="dropdown-submenu">
                                <a tabindex="-1" href="#" class="dropdown-submenu-toggle"><i class="fa fa-cog"></i> Do Approve <?php echo $tot4a;?> Requests</a>
                                    <ul class="dropdown-menu">
                                    <?php  $qry2 = "SELECT  a.project_id,a.project_do 
                                                    FROM   project_do   a LEFT JOIN project_list b ON a.project_id=b.project_id
                                                    where b.mentor='".$_SESSION['login_inov_emp']."' and b.company_id='".$_SESSION['login_inov_company_id']."'   and a.approve_do2=0  and a.reject=0 "; 
                                        $rs = $conn->query($qry2); 
                                        while($rkw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_idc=$rkw['project_id'];   
                                        $project_do=$rkw['project_do']; ?> 
                                      <li>  <a href="./index_team.php?page=project_do_sub_approve&projects=<?php echo $project_idc; ?>&code=<?php echo $project_do; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_idc;?></i></span></a> </li><!---->
                                        <?php  endwhile; ?>  
                                    </ul>
                                </li> <br>
                                   
                                <li class="dropdown-submenu">
                                <a tabindex="-1" href="#" class="dropdown-submenu-toggle"><i class="fa fa-check"></i> Check Approve <?php echo $tot6a;?> Requests<br></a>
                                    <ul class="dropdown-menu">
                                    <?php  $qry2 = "SELECT  a.project_id,a.project_check
                                                    FROM   project_check a LEFT JOIN project_list b ON a.project_id=b.project_id
                                                    where b.mentor='".$_SESSION['login_inov_emp']."' and  b.company_id='".$_SESSION['login_inov_company_id']."'  and   a.approve_check=0   and a.approve_check2=0   and a.reject1=0"; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_check=$rxw['project_check']; ?> 
                                      <li><a href="./index_team.php?page=project_checkaction_sub_approve&projects=<?php echo $project_id; ?>&code=<?php echo $project_check; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_id;?></i></span></a></li><!---->
                                        <?php  endwhile; ?>  
                                    </ul>
                                </li>   <br>

                                <li class="dropdown-submenu">
                                <a tabindex="-1" href="#" class="dropdown-submenu-toggle"><i class="fa fa-flag-checkered"></i> Final Approve <?php echo $tot5a;?> Requests<br> </a>
                                    <ul class="dropdown-menu">
                                    <?php  $qry2 = "SELECT  a.project_id,a.project_final
                                                    FROM   project_final   a LEFT JOIN project_list b ON a.project_id=b.project_id
                                                    where   b.mentor='".$_SESSION['login_inov_emp']."' and b.company_id='".$_SESSION['login_inov_company_id']."'  and   a.approve_final=0  and  a.approve_final2=0  and a.reject_final1=0 "; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_final=$rxw['project_final']; ?> 
                                      <li><a href="./index_team.php?page=project_final_sub_approve&projects=<?php echo $project_id; ?>&code=<?php echo $project_final; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_id;?></i></span></a></li><!---->
                                        <?php  endwhile; ?>  
                                    </ul>
                                </li>  <br>

   
                                      <?php  endwhile; ?> 
                                    <?php  endwhile; ?>  
                                <?php  endwhile; ?> 
                            <?php  endwhile; ?>  
                        <?php // endwhile; ?>  
                        <?php  //endwhile; ?>  
                            </li> 

                       <?php } ?> 
                    

                <!-- Mentor HO-->
                <?php if($_SESSION['login_inov_jabatan']=='305'){ ?>
                          <li class="nav-item lightbox">   
                           <?php   

                             $qry3 = "SELECT count(a.project_plan) as tot3 from project_plan   a LEFT JOIN project_list b ON a.project_id=b.project_id
                             where  a.approve_plan2=1 AND a.approve_plan=0 AND a.reject=0 "; 
                            $rg= $conn->query($qry3); 
                            while($r3w = $rg->fetch_array(MYSQLI_ASSOC)):   
                                $tot3=!empty($r3w['tot3'])?$r3w['tot3']:0; 
 
                              $qry4 = "SELECT count(a.project_do) as tot4 from  project_do  a LEFT JOIN project_list b ON a.project_id=b.project_id
                              where     a.approve_do=0 AND a.approve_do2=1 AND a.reject=0 "; 
                            $rh= $conn->query($qry4); 
                            while($r4w = $rh->fetch_array(MYSQLI_ASSOC)):   
                                $tot4=!empty($r4w['tot4'])?$r4w['tot4']:0; 
     
                             $qry5 = "SELECT count(a.project_final) as tot5 from   project_final  a LEFT JOIN project_list b ON a.project_id=b.project_id
                             where    a.approve_final2=1 AND a.approve_final1=0 AND a.reject_final1=0 "; 
                            $rb= $conn->query($qry5); 
                            while($r5w = $rb->fetch_array(MYSQLI_ASSOC)):   
                                $tot5=!empty($r5w['tot5'])?$r5w['tot5']:0; 

                             $qry6 = "SELECT count(a.project_check) as tot6 from   project_check  a LEFT JOIN project_list b ON a.project_id=b.project_id
                             where     a.approve_check=0   AND  a.approve_check2=1 AND a.reject=0 "; 
                            $rb= $conn->query($qry6); 
                            while($r5w = $rb->fetch_array(MYSQLI_ASSOC)):   
                                $tot6=!empty($r5w['tot6'])?$r5w['tot6']:0; 
                                    
                                $totalb=$tot3+$tot4+$tot5+$tot6; 

                            ?>  
                     
                            <a class="nav-link dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                           <i class="fa fa-bell" aria-hidden="true"></i>
                           <?php if($totalb>0) {?>
                            <span class="badge rounded-pill badge-notification bg-danger"><?php echo $totalb;?></span>
                            <?php }else{}?>
                           </a> <!---->   
                            
                    <ul class="dropdown-menu">  
                          <a tabindex="-1" href="#" class="dropdown-submenu-toggle"><span class="dropdown-item dropdown-header"><?php echo $totalb;?> Notifications</span><br> </a>
                             <div class="dropdown-divider"></div>
                                <li class="dropdown-submenu">
                                <a tabindex="-1" href="#" class="dropdown-submenu-toggle"><i class="fa fa-plane"></i> Plan Approve <?php echo $tot3;?> Requests </a>
                                <ul class="dropdown-menu">
                                <?php  $qry2 = "SELECT  a.project_id,a.project_plan 
                                                FROM  project_plan  a LEFT JOIN project_list b ON a.project_id=b.project_id
                                                where a.approve_plan=0 and a.approve_plan2=1  and a.reject=0 "; 
                                    $rs = $conn->query($qry2); 
                                    while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                    $project_id=$rxw['project_id'];   
                                    $project_plan=$rxw['project_plan']; ?> 
                                        <li> <a href="./index_team.php?page=project_plan_sub_approve&projects=<?php echo $project_id; ?>&code=<?php echo $project_plan; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_id;?></i></span></a></li> <!---->
                                    <?php  endwhile; ?> 
                                </ul>
                                 </li> <br>
                              
                                <li class="dropdown-submenu">
                                <a tabindex="-1" href="#" class="dropdown-submenu-toggle"><i class="fa fa-cog"></i> Do Approve <?php echo $tot4;?> Requests</a>
                                    <ul class="dropdown-menu">
                                    <?php  $qry2 = "SELECT  a.project_id,a.project_do 
                                                    FROM   project_do   a LEFT JOIN project_list b ON a.project_id=b.project_id
                                                    where  a.approve_do=0  and a.approve_do2=1  and a.reject=0 "; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_do=$rxw['project_do']; ?> 
                                      <li>  <a href="./index_team.php?page=project_do_sub_approve&projects=<?php echo $project_id; ?>&code=<?php echo $project_do; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_id;?></i></span></a> </li><!---->
                                        <?php  endwhile; ?>  
                                    </ul>
                                </li> <br>
                                   
                                <li class="dropdown-submenu">
                                <a tabindex="-1" href="#" class="dropdown-submenu-toggle"><i class="fa fa-check"></i> Check Approve <?php echo $tot6;?> Requests<br></a>
                                    <ul class="dropdown-menu">
                                    <?php  $qry2 = "SELECT  a.project_id,a.project_check
                                                    FROM   project_check a LEFT JOIN project_list b ON a.project_id=b.project_id
                                                    where    a.approve_check=0   and a.approve_check2=1   and a.reject=0"; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_check=$rxw['project_check']; ?> 
                                      <li><a href="./index_team.php?page=project_checkaction_sub_approve&projects=<?php echo $project_id; ?>&code=<?php echo $project_check; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_id;?></i></span></a></li><!---->
                                        <?php  endwhile; ?>  
                                    </ul>
                                </li>   <br>

                                <li class="dropdown-submenu">
                                <a tabindex="-1" href="#" class="dropdown-submenu-toggle"><i class="fa fa-flag-checkered"></i> Final Approve <?php echo $tot5;?> Requests<br> </a>
                                    <ul class="dropdown-menu">
                                    <?php  $qry2 = "SELECT  a.project_id,a.project_final
                                                    FROM project_final   a LEFT JOIN project_list b ON a.project_id=b.project_id
                                                    where a.approve_final1=0  and  a.approve_final2=1  AND a.reject_final1=0  "; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_final=$rxw['project_final']; ?> 
                                      <li><a href="./index_team.php?page=project_final_sub_approve&projects=<?php echo $project_id; ?>&code=<?php echo $project_final; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_id;?></i></span></a></li><!---->
                                        <?php  endwhile; ?>  
                                    </ul>
                                </li>  <br>

   
                                      <?php  endwhile; ?> 
                                    <?php  endwhile; ?>  
                                <?php  endwhile; ?> 
                            <?php  endwhile; ?>  
                        <?php // endwhile; ?>  
                        <?php  //endwhile; ?>  
                            </li> 

                       <?php } ?> 


            <!-- Leader -->
                      <?php if($_SESSION['login_inov_jabatan']=='201'){ ?>
                          <li class="nav-item lightbox">   
                           <?php  
                      
                             $qry3 = "SELECT count(a.project_plan) as tot3 from project_plan   a LEFT JOIN project_list b ON a.project_id=b.project_id
                             where  a.approve_plan=0  and b.leader='".$_SESSION['login_inov_emp']."' and  b.company_id='".$_SESSION['login_inov_company_id']."' "; //and   a.reject1=1 or a.reject2=1"; //a.reject=1 or
                            $rg= $conn->query($qry3); 
                            while($r3w = $rg->fetch_array(MYSQLI_ASSOC)):   
                                $tot3=!empty($r3w['tot3'])?$r3w['tot3']:0;  

                              $qry4 = "SELECT count(a.project_do) as tot4 from  project_do   a LEFT JOIN project_list b ON a.project_id=b.project_id
                              where  a.approve_do=0  and  b.leader='".$_SESSION['login_inov_emp']."' and b.company_id='".$_SESSION['login_inov_company_id']."' and  a.reject2=1"; 
                            $rh= $conn->query($qry4); 
                            while($r4w = $rh->fetch_array(MYSQLI_ASSOC)):   
                                $tot4=!empty($r4w['tot4'])?$r4w['tot4']:0; 
     
                             $qry5 = "SELECT count(a.project_final) as tot5 from   project_final  a LEFT JOIN project_list b ON a.project_id=b.project_id
                             where  b.leader='".$_SESSION['login_inov_emp']."' and  b.company_id='".$_SESSION['login_inov_company_id']."' and  a.reject_final1=1 or a.reject_final2=1 "; 
                            $rb= $conn->query($qry5); 
                            while($r5w = $rb->fetch_array(MYSQLI_ASSOC)):   
                                $tot5=!empty($r5w['tot5'])?$r5w['tot5']:0; 

                             $qry6 = "SELECT count(a.project_check) as tot6 from   project_check  a LEFT JOIN project_list b ON a.project_id=b.project_id
                             where  b.leader='".$_SESSION['login_inov_emp']."' and  b.company_id='".$_SESSION['login_inov_company_id']."' and  a.reject1=1 or a.reject2=1"; 
                            $rb= $conn->query($qry6); 
                            while($r5w = $rb->fetch_array(MYSQLI_ASSOC)):   
                                $tot6=!empty($r5w['tot6'])?$r5w['tot6']:0; 
                                    
                                $totalb=$tot3+$tot4+$tot5+$tot6; 

                            ?>  
                     
                     <a class="nav-link dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                           <i class="fa fa-envelope" aria-hidden="true"></i> 
                           <?php if($totalb>0) {?>
                            <span class="badge rounded-pill badge-notification bg-primary"><?php echo $totalb;?></span>
                            <?php }else{}?>
                           </a>   <!---->   
                            
                            <div class="dropdown-menu">  
                              <span class="dropdown-item dropdown-header"><?php echo $totalb;?> Notifications</span>
                                <div class="dropdown-divider"></div> 
                                <a href="#" class="dropdown-item">
                                <span class="dropdown-item dropdown-header"><i class="fa fa-plane"></i> Plan Update <?php echo $tot3;?> Requests<br> </span>
                                    <?php  $qry2 = "SELECT  a.project_id,a.project_plan 
                                                    FROM  project_plan  a LEFT JOIN project_list b ON a.project_id=b.project_id
                                                    where  a.approve_plan=0  and b.leader='".$_SESSION['login_inov_emp']."' and  b.company_id='".$_SESSION['login_inov_company_id']."'"; //a.reject=1 or
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_plan'];   
                                        $project_plan=$rxw['project_plan']; ?> 
                                        <a href="./index_team.php?page=project_plan_sub_edit&projects=<?php echo $project_id; ?>&code=<?php echo $project_plan; ?>&pages=35" ><span class="text-sm" style="color:red">- <i><?php echo $project_id;?></i></span></a> <!---->
                                        <?php  endwhile; ?> 
                                    </a> 
                                    <a href="#" class="dropdown-item">
                                    <span class="dropdown-item dropdown-header"> <i class="fa fa-cog"></i> Do Update <?php echo $tot4;?> Requests<br> </span>
                                    <?php  $qry2 = "SELECT  a.project_id,a.project_do 
                                                    FROM   project_do a LEFT JOIN project_list b ON a.project_id=b.project_id
                                                    where  b.leader='".$_SESSION['login_inov_emp']."' and  b.company_id='".$_SESSION['login_inov_company_id']."' and    a.reject2=1 "; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_do=$rxw['project_do']; ?> 
                                        <a href="./index_team.php?page=project_do_sub_edit&projects=<?php echo $project_id; ?>&code=<?php echo $project_do; ?>&pages=35" ><span class="text-sm" style="color:red">- <i><?php echo $project_id;?></i></span></a> <!---->
                                        <?php  endwhile; ?> 
                                    </a> 
                                    <a href="#" class="dropdown-item">
                                    <span class="dropdown-item dropdown-header"> <i class="fa fa-check"></i> Check Update <?php echo $tot6;?> Requests<br> </span>
                                    <?php  $qry2 = "SELECT  a.project_id,a.project_check
                                                    FROM   project_check  a LEFT JOIN project_list b ON a.project_id=b.project_id
                                                    where  b.leader='".$_SESSION['login_inov_emp']."' and  b.company_id='".$_SESSION['login_inov_company_id']."' and  a.reject1=1 or a.reject2=1  "; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_check=$rxw['project_check']; ?> 
                                        <a href="./index_team.php?page=project_checkaction_sub_edit&projects=<?php echo $project_id; ?>&code=<?php echo $project_check; ?>&pages=35" ><span class="text-sm" style="color:red">- <i><?php echo $project_id;?></i></span></a> <!---->
                                        <?php  endwhile; ?> 
                                    </a>  
                                    <a href="#" class="dropdown-item">
                                    <span class="dropdown-item dropdown-header"> <i class="fa fa-flag-checkered"></i> Final Update <?php echo $tot5;?> Requests<br> </span>
                                    <?php  $qry2 = "SELECT  a.project_id,a.project_final
                                                    FROM   project_final  a LEFT JOIN project_list b ON a.project_id=b.project_id
                                                    where  b.leader='".$_SESSION['login_inov_emp']."' and  b.company_id='".$_SESSION['login_inov_company_id']."' and a.reject_final1=1 or a.reject_final2=1  "; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_final=$rxw['project_final']; ?> 
                                        <a href="./index_team.php?page=project_final_sub_edit&projects=<?php echo $project_id; ?>&code=<?php echo $project_final; ?>&pages=35" ><span class="text-sm" style="color:red">- <i><?php echo $project_id;?></i></span></a> <!---->
                                        <?php  endwhile; ?> 
                                    </a> 
                                      <?php  endwhile; ?> 
                                    <?php  endwhile; ?>  
                                <?php  endwhile; ?> 
                            <?php  endwhile; ?>  
                        <?php // endwhile; ?>  
                        <?php  //endwhile; ?>  
                            </li> 

                    <?php } ?>  

                          <!-- Fasilitator -->
                          <?php if($_SESSION['login_inov_jabatan']=='203'){ ?>
                          <li class="nav-item lightbox">   
                           <?php  
                            $qry = "SELECT count(teams_id) AS tot1 FROM team_list WHERE   facilitator_id ='".$_SESSION['login_inov_emp']."' and  approve2=0 and company_id='".$_SESSION['login_inov_company_id']."'"; 
                                
                            $rs = $conn->query($qry); 
                            while($r1w = $rs->fetch_array(MYSQLI_ASSOC)):   
                                     $tot1=!empty($r1w['tot1'])?$r1w['tot1']:0;  

                            $qry2 = "SELECT  count(project_id) as tot2 FROM project_list WHERE facilitator_id ='".$_SESSION['login_inov_emp']."' and  approve1=0 and  company_id='".$_SESSION['login_inov_company_id']."' "; 

                            $rd= $conn->query($qry2); 
                            while($r2w = $rd->fetch_array(MYSQLI_ASSOC)):   
                                      $tot2=!empty($r2w['tot2'])?$r2w['tot2']:0;    
                       
                            $qry7 = "SELECT count(code_blitz) as tot7 from   blitz_improvement 
                            where  facilitator ='".$_SESSION['login_inov_emp']."' and  approve_blitz1=0 and reject_blitz1=0  or approve_blitz3=0 and reject_blitz3=1 "; 
                                $rb= $conn->query($qry7); 
                                while($r5w = $rb->fetch_array(MYSQLI_ASSOC)):   
                                $tot7=!empty($r5w['tot7'])?$r5w['tot7']:0;   
                                
                                $totalb=$tot1+$tot2+$tot7 ; 
                            ?>  
                     
                     <a class="nav-link dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                           <i class="fa fa-bell" aria-hidden="true"></i> 
                           <?php if($totalb>0) {?>
                            <span class="badge rounded-pill badge-notification bg-danger"><?php echo $totalb;?></span>
                            <?php }else{}?>
                           </a>  
                            
                            <div class="dropdown-menu">  
                              <span class="dropdown-item dropdown-header"><?php echo $totalb;?> Notifications</span>
                                <div class="dropdown-divider"></div>
                                <a href="#" class="dropdown-item">
                                <span class="dropdown-item dropdown-header"><i class="fa fa-users"></i> Team Approve <?php echo $tot1;?> Requests </span>
                                <?php  
                                            $qry2 = "SELECT  teams_id,teams_name,approve2 
                                                    FROM  team_list   
                                                    where  facilitator_id ='".$_SESSION['login_inov_emp']."' and approve1=0 and company_id='".$_SESSION['login_inov_company_id']."' GROUP BY teams_id";   
                                                $rs = $conn->query($qry2); 
                                                while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                                $teams_id=$rxw['teams_id'];   
                                                $teams_name=$rxw['teams_name'];   
                                                $approve2=$rxw['approve2'];  
                                                if( $approve2==0){
                                                ?>  
                                                <a href="./index_team.php?page=team_new_register&teams=<?php echo $teams_id; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $teams_id;?></i></span></a> <!---->
                                            <?php } else {   } ?>
                                        <?php  endwhile;   ?> 
                                </a>    
                                <a href="#" class="dropdown-item">
                                <span class="dropdown-item dropdown-header"><i class="fa fa-tasks"></i> Project Approve <?php echo $tot2;?> Requests<br></span>
                                <?php  $qry2 = "SELECT project_id,project_name,approve1 FROM  project_list  
                                                where  facilitator_id ='".$_SESSION['login_inov_emp']."' and  approve1=0 and company_id='".$_SESSION['login_inov_company_id']."' "; 
                                    $rs = $conn->query($qry2); 
                                    while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                    $project_id=$rxw['project_id'];   
                                    $project_name=$rxw['project_name'];  
                                    $approve2=$rxw['approve1'];    
                                    if($approve2==0){?>
                                    <a href="./index_team.php?page=project_new_register&project=<?php echo $project_id; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_id;?></i></span></a> <!---->
                                    <?php } else {  } ?>
                                    <?php  endwhile; ?> 
                                </a>  
                                <a href="#" class="dropdown-item">
                                <span class="dropdown-item dropdown-header"><i class="fa fa-tasks"></i> Blitz Approve <?php echo $tot7;?> Requests<br></span>
                                <?php  $qry2 = "SELECT code_blitz,problem,approve_blitz1 FROM  blitz_improvement  
                                                where  facilitator ='".$_SESSION['login_inov_emp']."' and  approve_blitz1=0   "; 
                                    $rs = $conn->query($qry2); 
                                    while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                    $code_blitz=$rxw['code_blitz'];   
                                    $problem=$rxw['problem'];  
                                    $approve2=$rxw['approve_blitz1'];    
                                    if($approve2==0){?>
                                    <a href="./index_team.php?page=blitz_improvement_approve&code=<?php echo $code_blitz; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $code_blitz;?></i></span></a> <!---->
                                    <?php } else {  } ?>
                                    <?php  endwhile; ?> 
                                </a>  

                                      <?php  endwhile; ?> 
                                    <?php  endwhile; ?>   
                                    <?php  endwhile; ?>   
                            </li> 

                    <?php } ?> 
                    <?php if($_SESSION['login_inov_jabatan']=='203'){ ?>
                          <li class="nav-item lightbox">   
                           <?php  
                             
                            $qry2 = "SELECT  count(project_id) as tot2 FROM project_list  
                                     where   facilitator_id ='".$_SESSION['login_inov_emp']."' and  approve1=1 and reject2=1"; 

                            $rd= $conn->query($qry2); 
                            while($r2w = $rd->fetch_array(MYSQLI_ASSOC)):   
                                      $tot2=!empty($r2w['tot2'])?$r2w['tot2']:0;    
                       
                                $totalb=$tot2 ; 
                            ?>  
                     
                                <a class="nav-link dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-envelope" aria-hidden="true"></i> 
                                    <?php if($totalb>0) {?>
                                        <span class="badge rounded-pill badge-notification bg-primary"><?php echo $totalb;?></span>
                                        <?php }else{}?>
                                    </a>  
                            
                            <div class="dropdown-menu">  
                              <span class="dropdown-item dropdown-header"><?php echo $totalb;?> Notifications</span>
                                <div class="dropdown-divider"></div>  
                                <a href="#" class="dropdown-item"> 
                                <?php  $qry2 = "SELECT project_id,project_name,reject2 FROM  project_list  
                                                where  facilitator_id ='".$_SESSION['login_inov_emp']."' and  reject2=1 "; 
                                    $rs = $conn->query($qry2); 
                                    while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                    $project_id=$rxw['project_id'];   
                                    $project_name=$rxw['project_name'];  
                                    $reject2=$rxw['reject2'];    
                                    if($reject2==1 ){?>
                                    <a href="#" ><span class="text-sm" style="color:teal"> - <i><?php echo $project_id;?> has Rejected</i> </span></a> <!---->
                                    <?php } else {  } ?>
                                    <?php  endwhile; ?> 
                                </a> 
                            
                                      <?php  endwhile; ?>  
                            </li>  
                         </div>
                         <?php } ?>  
                     </div>
                <div class="navbar-nav ms-auto"> 
            <!--  <li class="nav-item">   <i class="fs-4 bi-power-off"></i>
                                
                    <a class="nav-item nav-link dropdown-item" href="logout.php"><i class="fa fa-power-off">
                 </i>  Logout</a> </li> -->
                

                    <li class="nav-item lightbox"> <a href="#" class="nav-link dropdown-toggle"  role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" >Setting&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a> 
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                             <div class="form-group d-flex justify-content-center">
                                  <?php  $qry2 = "SELECT avatar FROM  users  
                                                where  employee_id ='".$_SESSION['login_inov_emp']."' GROUP BY employee_id"; 
                                    $rs = $conn->query($qry2); 
                                    while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   ?>  
                                       <img src="<?php echo $rxw['avatar'] ? 'assets/uploads/user/'.$rxw['avatar'] :'assets/uploads/no-image-available.png' ?>" alt="" id="cimg"  class="grid_image img-thumbnail">
                               <?php  endwhile; ?>  
                            </div>   
                                         <?php if( $_SESSION['login_inov_jabatan']=='208') {?>
                            <a class="dropdown-item" href="./index_team.php?page=user_list_view">List User </a>  
                                             <?php } ?>
                                         <?php if( $_SESSION['login_inov_jabatan']=='306' ) {?> <!--|| $_SESSION['login_inov_jabatan']=='208'-->
                            <a class="dropdown-item" href="./index_team.php?page=user_list_view">Add User </a>  
                            <a class="dropdown-item" href="./index_team.php?page=dept_list">Add Departemen </a>  
                          <!--  <a class="dropdown-item" href="./index_team.php?page=dept_list_view">Add Dept </a>  -->
                                                <?php }else{ ?>
                            <a class="dropdown-item" href="./index_team.php?page=user_profile">Profile</a>  
                                                  <?php } ?>
                            <!-- <a class="nav-item nav-link dropdown-item" href="logout.php">&nbsp;<i class="fa fa-power-off"></i> Logout</a>  -->
                            
                             <a class="nav-item nav-link dropdown-item" href="manual.php">&nbsp;<i class="fa fa-book"></i> Manual Book</a> 
                            <?php  $qry2 = "SELECT count(*) as cnt FROM  review_table  
                                                where  username ='".$_SESSION['login_inov_emp']."'"; 
                                    $rs = $conn->query($qry2); 
                                    while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   ?>
                             <?php if($rxw['cnt']==0){ ?>     
                             <a class="nav-item nav-link dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#review_modal" >&nbsp;<i class="fa fa-power-off"></i> Logout</a>
                             <?php }else{?> 
                                <a class="nav-item nav-link dropdown-item" href="logout.php">&nbsp;<i class="fa fa-power-off"></i> Logout</a>
                             <?php } ?>  
                             <?php  endwhile; ?>  
                          
                            </div>
                    </li>
                                                </div>
                     </div>
            </div>
         
</div> 
</nav>   
<!--

<div id="review_modal" class="modal fade"  tabindex="-1" role="dialog">
  	<div class="modal-dialog modal-lg" role="document">
    	<div class="modal-content">
        <div class="report-header" style="background-color:#0071BC">
            <h3 class="recent-Articles" style="color:white">User IPROMIS Satisfaction Index </h3>      
            </div>   
	      	<div class="modal-body">
	      		<h4 class="text-center mt-2 mb-4">
            <div>Rate</div>  
	        		<i class="fas fa-star star-light submit_star mr-1" id="submit_star_1" data-rating="1"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_2" data-rating="2"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_3" data-rating="3"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_4" data-rating="4"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_5" data-rating="5"></i>
	        	</h4>
	        	<div class="form-group">
	        	 	<input type="text" hidden name="user_name" id="user_name" class="form-control" value="<?php echo	$_SESSION['login_inov_emp'];?>" placeholder="Enter Your Name" />
	        		<input type="text" hidden name="company_id" id="company_id" class="form-control" value="<?php echo	$_SESSION['login_inov_company_id'];?>" placeholder="Enter Your Name" />
	        	</div>
	        	<div class="form-group">
	        		<textarea name="user_review" id="user_review" class="form-control" placeholder="Type Review Here"></textarea>
	        	</div>
	        	<div class="form-group text-center mt-4">
	        		<button type="button" class="btn btn-primary" id="save_review">Submit</button>
	        	</div>
	      	</div>
    	</div>
  	</div>
</div>-->

<div id="review_modal" class="modal fade"  tabindex="-1" role="dialog">
  	<div class="modal-dialog modal-lg" role="document">
    	<div class="modal-content">
        <div class="report-header" style="background-color:#0071BC">
            <h3 class="recent-Articles" style="color:white">IPROMIS - User Satisfaction Index </h3>      
            </div>   
	      	<div class="modal-body">
	      		<h4 class="text-center mt-2 mb-4">
                     <div>Rate</div>  
	        		<i class="fas fa-star star-light submit_star mr-1" id="submit_star_1" data-rating="1"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_2" data-rating="2"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_3" data-rating="3"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_4" data-rating="4"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_5" data-rating="5"></i>
	        	</h4>
	        	<div class="form-group">
	        	 	<input type="text" hidden name="user_name" id="user_name" class="form-control" value="<?php echo	$_SESSION['login_inov_emp'];?>" placeholder="Enter Your Name" />
	        		<input type="text" hidden name="company_id" id="company_id" class="form-control" value="<?php echo	$_SESSION['login_inov_company_id'];?>" placeholder="Enter Your Name" />
	        	</div>
	        	<div class="form-group">
                     <div>Kemudahan Penggunaan :</div>  
	        		<textarea name="user_review" id="user_review" class="form-control" placeholder="Type Review Here"></textarea>
	        	</div>
                <h4 class="text-center mt-2 mb-4">
                     <div>Rate</div>  
	        		<i class="fas fa-star star2-light speed_star mr-1" id="speed_star_1" data-rating2="1"></i>
                    <i class="fas fa-star star2-light speed_star mr-1" id="speed_star_2" data-rating2="2"></i>
                    <i class="fas fa-star star2-light speed_star mr-1" id="speed_star_3" data-rating2="3"></i>
                    <i class="fas fa-star star2-light speed_star mr-1" id="speed_star_4" data-rating2="4"></i>
                    <i class="fas fa-star star2-light speed_star mr-1" id="speed_star_5" data-rating2="5"></i>
	        	</h4>
                <div class="form-group">
                     <div>Kecepatan Akses :</div>  
	        		<textarea name="user_review2" id="user_review2" class="form-control" placeholder="Type Review Here"></textarea>
	        	</div>
                    <div class="modal-footer">  
	        		<button type="button" class="btn btn-primary" id="save_review">Submit</button>
                    <?php  $qry2 = "SELECT count(*) as cnt FROM  review_table  
                                                where  username ='".$_SESSION['login_inov_emp']."'"; 
                                    $rs = $conn->query($qry2); 
                                    while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   ?>
                             <?php if($rxw['cnt']<>0){ ?>    
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Later</button>
        <?php }else{?>    <?php } ?>  
                             <?php  endwhile; ?>  
                    </div> 
	      	</div>
    	</div>
  	</div>
</div>

<!--
<div id="review_modal2" class="modal fade"  tabindex="-1" role="dialog">
  	<div class="modal-dialog modal-lg" role="document">
    	<div class="modal-content">
        <div class="report-header" style="background-color:#0071BC">
            <h3 class="recent-Articles" style="color:white">IPROMIS - User Satisfaction Index </h3>      
            </div>   
	      	<div class="modal-body">
	      		<h4 class="text-center mt-2 mb-4">
                     <div>Rate</div>  
	        		<i class="fas fa-star star-light submit_star mr-1" id="submit_star_1" data-rating="1"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_2" data-rating="2"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_3" data-rating="3"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_4" data-rating="4"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_5" data-rating="5"></i>
	        	</h4>
	        	<div class="form-group">
	        	 	<input type="text" hidden name="user_name" id="user_name" class="form-control" value="<?php echo	$_SESSION['login_inov_emp'];?>" placeholder="Enter Your Name" />
	        		<input type="text" hidden name="company_id" id="company_id" class="form-control" value="<?php echo	$_SESSION['login_inov_company_id'];?>" placeholder="Enter Your Name" />
	        	</div>
	        	<div class="form-group">
                     <div>Kemudahan Penggunaan :</div>  
	        		<textarea name="user_review" id="user_review" class="form-control" placeholder="Type Review Here"></textarea>
	        	</div>
                <h4 class="text-center mt-2 mb-4">
                     <div>Rate</div>  
	        		<i class="fas fa-star star2-light speed_star mr-1" id="speed_star_1" data-rating2="1"></i>
                    <i class="fas fa-star star2-light speed_star mr-1" id="speed_star_2" data-rating2="2"></i>
                    <i class="fas fa-star star2-light speed_star mr-1" id="speed_star_3" data-rating2="3"></i>
                    <i class="fas fa-star star2-light speed_star mr-1" id="speed_star_4" data-rating2="4"></i>
                    <i class="fas fa-star star2-light speed_star mr-1" id="speed_star_5" data-rating2="5"></i>
	        	</h4>
                <div class="form-group">
                     <div>Kecepatan Akses :</div>  
	        		<textarea name="user_review2" id="user_review2" class="form-control" placeholder="Type Review Here"></textarea>
	        	</div>
                    <div class="modal-footer">  
	        		<button type="button" class="btn btn-primary" id="save_review2">Submit</button> 
                   
                    </div> 
	      	</div>
    	</div>
  	</div>
</div>-->

<script src="https://code.jquery.com/jquery-3.5.1.js"></script> 
<script src="dist/dist/select2-master/jquery-2.1.4.min.js"></script> 
<script src="dist/dist/select2-master/dist/js/select2.min.js"></script> 

<script>
// Make Dropdown Submenus possible
$('.dropdown-submenu a.dropdown-submenu-toggle').on("click", function(e){
    $('.dropdown-submenu ul').removeAttr('style');
    $(this).next('ul').toggle();
    e.stopPropagation();
    e.preventDefault();
});
// Clear Submenu Dropdowns on hidden event
$('#bs-navbar-collapse-1').on('hidden.bs.dropdown', function () {
  	$('.navbar-nav .dropdown-submenu ul.dropdown-menu').removeAttr('style');
});
</script>

<script>
// Get the modal
var modal = document.getElementById('review_modal');

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "hide";
  }
}
</script>

<script>
// Get the modal
var modal = document.getElementById('review_modal2');

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "hide";
  }
}
</script>

<script>

$(document).ready(function(){

	var rating_data = 0;
	var rating_data2 = 0;
    $('#add_review').click(function(){
        $('#review_modal').modal('show');
    });

    $(document).on('mouseenter', '.submit_star', function(){
        var rating = $(this).data('rating');
        reset_background();
        for(var count = 1; count <= rating; count++)
        {
            $('#submit_star_'+count).addClass('text-warning');
        }
    });
    $(document).on('mouseenter', '.speed_star', function(){
        var rating2 = $(this).data('rating2');
        reset_background2();
        for(var count2 = 1; count2 <= rating2; count2++)
        {
            $('#speed_star_'+count2).addClass('text-warning');
        }
    });

    function reset_background()
    {
        for(var count = 1; count <= 5; count++)
        {
            $('#submit_star_'+count).addClass('star-light');
            $('#submit_star_'+count).removeClass('text-warning');
        } 
    }
    function reset_background2()
    {
         
        for(var count2 = 1; count2 <= 5; count2++)
        {
            $('#speed_star_'+count2).addClass('star2-light');
            $('#speed_star_'+count2).removeClass('text-warning');
        }
    }
    $(document).on('mouseleave', '.submit_star', function(){
        reset_background();
        for(var count = 1; count <= rating_data; count++)
        {
            $('#submit_star_'+count).removeClass('star-light');
            $('#submit_star_'+count).addClass('text-warning');
        }
    });
    $(document).on('mouseleave', '.speed_star', function(){
        reset_background2();
        for(var count2 = 1; count2 <= rating_data2; count2++)
        {
            $('#speed_star_'+count2).removeClass('star2-light');
            $('#speed_star_'+count2).addClass('text-warning');
        }
    });

    $(document).on('click', '.submit_star', function(){
        rating_data = $(this).data('rating');
    });

    $(document).on('click', '.speed_star', function(){
        rating_data2 = $(this).data('rating2');
    });

    $(".save_review").click(function(){
            $("#review_modal").modal('hide');
        });
    $('#save_review').click(function(){
        var user_name = $('#user_name').val();
        var submit_star = $('#submit_star').val();
        var speed_star = $('#speed_star').val();
        var user_review = $('#user_review').val();
        var user_review2 = $('#user_review2').val();
        var company_id = $('#company_id').val();

        if(user_name == '' || rating_data =='' || rating_data2 =='' ||user_review == '' || user_review2 == '' || company_id == '')
        {
            alert("Please Fill Both Field Or Star");
            return false;
        }
        else
        {
            $.ajax({
                url:"submit_rating.php",
                method:"POST",
                data:{rating_data:rating_data, rating_data2:rating_data2, user_name:user_name,company_id:company_id, user_review:user_review,user_review2:user_review2},
                success:function(data)
                {
                    $('#review_modal').modal('hide');
                   // load_rating_data();
                  //  alert(data); 
                //bagian css untuk menutup backdrop
                    $('body').removeClass('modal-open');
                    $('.modal-backdrop').remove();
                    //window.location='logout.php'
                    Swal.fire({
                        title: '또 뵙겠습니다', 
                        imageUrl: 'assets/img/logo_step.png',
                        text: 'Your Review & Rating Successfully Submitted ,Thanks',
                        imageWidth: 250,
                        imageHeight: 70,
                        imageAlt: 'ILC',
                        animation: false
                        }).then(function() { 
                            window.location.href = './index_team.php?pages=dashboard';
                            }); 
                }
            })
        }
    });
 
});

</script>


<script>

$(document).ready(function(){

	var rating_data = 0;
	var rating_data2 = 0;
    $('#add_review').click(function(){
        $('#review_modal2').modal('show');
    });

    $(document).on('mouseenter', '.submit_star', function(){
        var rating = $(this).data('rating');
        reset_background();
        for(var count = 1; count <= rating; count++)
        {
            $('#submit_star_'+count).addClass('text-warning');
        }
    });
    $(document).on('mouseenter', '.speed_star', function(){
        var rating2 = $(this).data('rating2');
        reset_background2();
        for(var count2 = 1; count2 <= rating2; count2++)
        {
            $('#speed_star_'+count2).addClass('text-warning');
        }
    });

    function reset_background()
    {
        for(var count = 1; count <= 5; count++)
        {
            $('#submit_star_'+count).addClass('star-light');
            $('#submit_star_'+count).removeClass('text-warning');
        } 
    }
    function reset_background2()
    {
         
        for(var count2 = 1; count2 <= 5; count2++)
        {
            $('#speed_star_'+count2).addClass('star2-light');
            $('#speed_star_'+count2).removeClass('text-warning');
        }
    }
    $(document).on('mouseleave', '.submit_star', function(){
        reset_background();
        for(var count = 1; count <= rating_data; count++)
        {
            $('#submit_star_'+count).removeClass('star-light');
            $('#submit_star_'+count).addClass('text-warning');
        }
    });
    $(document).on('mouseleave', '.speed_star', function(){
        reset_background2();
        for(var count2 = 1; count2 <= rating_data2; count2++)
        {
            $('#speed_star_'+count2).removeClass('star2-light');
            $('#speed_star_'+count2).addClass('text-warning');
        }
    });

    $(document).on('click', '.submit_star', function(){
        rating_data = $(this).data('rating');
    });

    $(document).on('click', '.speed_star', function(){
        rating_data2 = $(this).data('rating2');
    });

    $(".save_review2").click(function(){
            $("#review_modal2").modal('hide');
        });
    $('#save_review2').click(function(){
        var user_name = $('#user_name').val();
        var submit_star = $('#submit_star').val();
        var speed_star = $('#speed_star').val();
        var user_review = $('#user_review').val();
        var user_review2 = $('#user_review2').val();
        var company_id = $('#company_id').val();

        if(user_name == '' || rating_data =='' || rating_data2 =='' ||user_review == '' || user_review2 == '' || company_id == '')
        {
            alert("Please Fill Both Field Or Star");
            return false;
        }
        else
        {
            $.ajax({
                url:"submit_rating.php",
                method:"POST",
                data:{rating_data:rating_data, rating_data2:rating_data2, user_name:user_name,company_id:company_id, user_review:user_review,user_review2:user_review2},
                success:function(data)
                {
                    $('#review_modal2').modal('hide');
                   // load_rating_data();
                  //  alert(data); 
                //bagian css untuk menutup backdrop
                    $('body').removeClass('modal-open');
                    $('.modal-backdrop').remove();
                    //window.location='logout.php'
                    Swal.fire({
                        title: '또 뵙겠습니다', 
                        imageUrl: 'assets/img/logo_step.png',
                        text: 'Your Review & Rating Successfully Submitted ,Thanks',
                        imageWidth: 250,
                        imageHeight: 70,
                        imageAlt: 'ILC',
                        animation: false
                        }).then(function() { 
                            window.location.href = './index_team.php?pages=dashboard';
                            }); 
                }
            })
        }
    });

    /*load_rating_data();

    function load_rating_data()
    {
        $.ajax({
            url:"submit_rating.php",
            method:"POST",
            data:{action:'load_data'},
            dataType:"JSON",
            success:function(data)
            {
                $('#average_rating').text(data.average_rating);
                $('#total_review').text(data.total_review);

                var count_star = 0;

                $('.main_star').each(function(){
                    count_star++;
                    if(Math.ceil(data.average_rating) >= count_star)
                    {
                        $(this).addClass('text-warning');
                        $(this).addClass('star-light');
                    }
                });

                $('#total_five_star_review').text(data.five_star_review);
                $('#total_four_star_review').text(data.four_star_review);
                $('#total_three_star_review').text(data.three_star_review);
                $('#total_two_star_review').text(data.two_star_review);
                $('#total_one_star_review').text(data.one_star_review);
                $('#five_star_progress').css('width', (data.five_star_review/data.total_review) * 100 + '%');
                $('#four_star_progress').css('width', (data.four_star_review/data.total_review) * 100 + '%');
                $('#three_star_progress').css('width', (data.three_star_review/data.total_review) * 100 + '%');
                $('#two_star_progress').css('width', (data.two_star_review/data.total_review) * 100 + '%');
                $('#one_star_progress').css('width', (data.one_star_review/data.total_review) * 100 + '%');

                if(data.review_data.length > 0)
                {
                    var html = '';
                    for(var count = 0; count < data.review_data.length; count++)
                    {
                        html += '<div class="row mb-3">';
                        html += '<div class="col-sm-1"><div class="rounded-circle bg-danger text-white pt-2 pb-2"><h3 class="text-center">'+data.review_data[count].user_name.charAt(0)+'</h3></div></div>';
                        html += '<div class="col-sm-11">';
                        html += '<div class="card">';
                        html += '<div class="card-header"><b>'+data.review_data[count].user_name+'</b></div>';
                        html += '<div class="card-body">';

                        for(var star = 1; star <= 5; star++)
                        {
                            var class_name = '';
                            if(data.review_data[count].rating >= star)
                            {
                                class_name = 'text-warning';
                            }
                            else
                            {
                                class_name = 'star-light';
                            }

                            html += '<i class="fas fa-star '+class_name+' mr-1"></i>';
                        }

                        html += '<br />';
                        html += data.review_data[count].user_review;
                        html += '</div>';
                        html += '<div class="card-footer text-right">On '+data.review_data[count].datetime+'</div>';
                        html += '</div>';
                        html += '</div>';
                        html += '</div>';
                    }

                    $('#review_content').html(html);
                }
            }
        })
    }*/

});

</script>