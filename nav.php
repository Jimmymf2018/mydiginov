<?php 
include 'db_connect.php' ;
?>

<style>
/* hover dropdown menus */
 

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

.navbar {
  background-color: transparent;
  padding: 10px;
  text-align: center; 
  width: 100%;
  position: sticky;
  transition:0.5s ease-in;
  top: 0px; 
  display:flex;

}

.navbar a {
  text-decoration: none;
  font-size: 1em;
}

.navbar a:hover {
  text-decoration: green;
}
.nav-link {
    color: green;
}

.nav-item>a:hover {
    color: green;
}
 


/* Style the links inside the navigation bar */
.topnav a {
  float: left; 
  text-align: center;
  padding: 14px 16px;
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
 
</style>  
<style> 

@media (min-width: 600px) {
    .navbar  { 
    min-height: 15px;
    left :50px;  
    border-bottom:0px solid gray; 
    box-shadow: 0 8px 10px 0 rgba(0,0,0,.2);
    box-shadow: 0 10px 14px -2px rgba(0,0,0,0.25);
    transition:0.5s ease-in;
  }  
}  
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
<nav class="navbar sticky-top navbar-expand-md  navbar-inverse navbar-light  navbar-hover  bg-white">
        <div class="container-fluid topnav">
            <div class="navbar-header"> 
                <button class="navbar-toggler "  type="button" data-toggle="collapse" data-target="#navbarHover" aria-controls="navbarDD" aria-expanded="false" aria-label="Navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
    <div class="collapse navbar-collapse" id="navbarHover">
        <ul class="navbar-nav"> 
            <a class="navbar-brand" href="#"><img src="../assets/img/Icon_03.png"  width="150" height="25"></a>
            <li class="nav-item">
                <a class="nav-link" href="#">
                <?php 
                        $teams = $conn->query("SELECT * FROM company WHERE company_id='".$_SESSION['login_company_id']."'");
                        while($rbw= $teams->fetch_assoc()):
                                $company_id=$rbw['company_id'];
                        ?>
                         <b style="color:green"><?php echo $rbw['company_sub_name'] ?> </b>
                   <?php endwhile; ?></a>
            </li>
            <li class="nav-item active">
                <a class="nav-link" href="#" style="color:black">Home <span class="sr-only">(current)</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link"  href="./index_team.php?page=dashboard"  style="color:black">Dashboard</a>  
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#"  style="color:black" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Bunimjo Project
                </a>
                <ul class="dropdown-menu"> 
                    <li><a class="dropdown-item dropdown-toggle" href="#">Project Management </a>
                        <ul class="dropdown-menu">
                                <?php if($_SESSION['login_jabatan']=='201'|| $_SESSION['login_jabatan']=='206' ){?>
                            <li><a class="dropdown-item" href="./index_team.php?page=team_home&id=<?php echo$_SESSION['login_id']; ?>&pages=22">Team Registration</a></li>
                            <li><a class="dropdown-item" href="./index_team.php?page=project_home&id=<?php echo$_SESSION['login_id']; ?>&pages=25">Project Registration</a></li>
                            <li><a class="dropdown-item" href="./index_team.php?page=project_progress&id=<?php echo$_SESSION['login_id']; ?>&pages=35">Project Progress</a></li>
                            <?php } else { ?>
                            <li><a class="dropdown-item" href="./index_team.php?page=project_progress&id=<?php echo$_SESSION['login_id']; ?>&pages=35">Project Progress</a></li>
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
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#"  style="color:black" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    i-Blizt
                </a>
                <ul class="dropdown-menu"> 
                    <li><a class="dropdown-item dropdown-toggle" href="#">Improvement Management </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Improvement Execution</a></li> 
                         </ul>
                    </li> 
                 </ul>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#"  style="color:black" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Cost Saving Analysis
                </a>
                <ul class="dropdown-menu"> 
                    <li><a class="dropdown-item" href="#">Project Cost Saving </a>
                        
                    </li> 
                 </ul>
            </li> 
            
                        <!-- Sekretaris -->
                        <?php if($_SESSION['login_jabatan']=='209' ){ ?>
                        <li class="nav-item lightbox">  
                            <?php  
                            $qry = "SELECT count(teams_id) AS tot1 FROM team_list 
                                     where approve1=0 "; 
                                
                            $rs = $conn->query($qry); 
                            while($r1w = $rs->fetch_array(MYSQLI_ASSOC)):   
                                     $tot1=!empty($r1w['tot1'])?$r1w['tot1']:0;  

                            $qry2 = "SELECT  count(project_id) as tot2 FROM project_list  
                                     where   approve1=0 or approve2=0"; 

                            $rd= $conn->query($qry2); 
                            while($r2w = $rd->fetch_array(MYSQLI_ASSOC)):   
                            $tot2=!empty($r2w['tot2'])?$r2w['tot2']:0;  
                                
                                $total=$tot1+$tot2;

                            ?>  
                     
                             <a class="nav-link dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                               <i class="fa fa-bell" aria-hidden="true"></i>
                            <span class="badge rounded-pill badge-notification bg-danger"><?php echo $total;?></span>
                            </a>  
                            <div class="dropdown-menu">  
                             <span class="dropdown-item dropdown-header"><?php echo $total;?> Notifications</span>
                                
                                <div class="dropdown-divider"></div>
                                <a href="#" class="dropdown-item">
                                <span class="dropdown-item dropdown-header"><i class="fa fa-users"></i> Team Approve <?php echo $tot1;?> Requests </span>
                                <?php  
                                            $qry2 = "SELECT teams_id,teams_name,approve1,approve2 
                                                    FROM  team_list  
                                                    WHERE  approve1=0 or approve2=0  ";   
                                                $rs = $conn->query($qry2); 
                                                while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                                $teams_id=$rxw['teams_id'];   
                                                $teams_name=$rxw['teams_name'];  
                                                $approve1=$rxw['approve1']; 
                                                $approve2=$rxw['approve2'];  
                                                if( $approve1==0){
                                                ?>  
                                                <a href="./index_team.php?page=team_new_register&teams=<?php echo $teams_id; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $teams_id;?></i></span></a> <!---->
                                            <?php } else { ?>

                                            <?php } ?>
                                        <?php  endwhile;   ?> 
                                </a>   
 
                                <a href="#" class="dropdown-item">
                                <span class="dropdown-item dropdown-header"><i class="fa fa-envelope"></i> Project Approve <?php echo $tot2;?> Requests<br></span>
                                <?php  $qry2 = "SELECT project_id,project_name,approve1,approve2 FROM  project_list  
                                                where  approve1=0  or  approve2=0  
                                                group by  project_id"; 
                                    $rs = $conn->query($qry2); 
                                    while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                    $project_id=$rxw['project_id'];   
                                    $project_name=$rxw['project_name']; 
                                    $approve1=$rxw['approve1']; 
                                    $approve2=$rxw['approve2'];    
                                    if( $approve1==0 || $approve2==0){?>
                                    <a href="./index_team.php?page=project_new_register&project=<?php echo $project_id; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_id;?></i></span></a> <!---->
                                    <?php } else {  } ?>
                                    <?php  endwhile; ?> 
                                </a> 
                                   <?php  endwhile; ?> 
                           <?php  endwhile; ?>  
                          </li>  
                        <?php } ?>  
 
                   <!-- Administrator-->
                   
                   <?php if($_SESSION['login_jabatan']=='206'){ ?>
                      <li class="nav-item lightbox">   
                           <?php   
                            $qry2 = "SELECT  count(project_id) as tot2 FROM project_list  
                                     where   reject1=1 OR reject2=1";  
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

               <!-- Promotor -->
                          <?php if($_SESSION['login_jabatan']=='207'){ ?>
                          <li class="nav-item lightbox">   
                           <?php   
                            $qry2 = "SELECT  count(project_id) as tot2 FROM project_list  
                                     where   approve1=1  and reject1=1 or  approve2=0  and reject2=0";                             
                            $rd= $conn->query($qry2); 
                            while($r2w = $rd->fetch_array(MYSQLI_ASSOC)):   
                                      $tot2=!empty($r2w['tot2'])?$r2w['tot2']:0;   
                             
                             $qry3 = "SELECT count(project_plan) as tot3 from project_plan  
                                      where approve_plan2=1  and reject1=1 or  approve_plan3=0  and reject2=0"; 
                            $rg= $conn->query($qry3); 
                            while($r3w = $rg->fetch_array(MYSQLI_ASSOC)):   
                                $tot3=!empty($r3w['tot3'])?$r3w['tot3']:0; 
 
                            $qry4 = "SELECT count(project_do) as tot4 from  project_do 
                                      where   approve_do2=1 and  reject1=1 or  approve_do3=0  and reject2=0"; 
                            $rh= $conn->query($qry4); 
                            while($r4w = $rh->fetch_array(MYSQLI_ASSOC)):   
                                $tot4=!empty($r4w['tot4'])?$r4w['tot4']:0; 
     
                             $qry5 = "SELECT count(project_final) as tot5 from   project_final 
                                      where    approve_final2=1 and reject_final1=1 or  approve_final3=0 and reject_final2=0"; 
                            $rb= $conn->query($qry5); 
                            while($r5w = $rb->fetch_array(MYSQLI_ASSOC)):   
                                $tot5=!empty($r5w['tot5'])?$r5w['tot5']:0; 
                            
                            $qry6 = "SELECT count(project_check) as tot6 from   project_check 
                                     where   approve_check2=1 and reject1=1  or approve_check3=0 and reject2=0 "; 
                            $rb= $conn->query($qry6); 
                            while($r5w = $rb->fetch_array(MYSQLI_ASSOC)):   
                                $tot6=!empty($r5w['tot6'])?$r5w['tot6']:0;  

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
                                                where   approve1=1  and reject1=1 or  approve2=0  and reject2=0 "; 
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
                                    <?php  $qry2 = "SELECT  project_id,project_plan 
                                                    FROM  project_plan   
                                                    where  approve_plan2=1 and reject1=1 or  approve_plan3=0  and reject2=0"; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_plan=$rxw['project_plan']; ?> 
                                        <a href="./index_team.php?page=project_plan_sub_approve&projects=<?php echo $project_id; ?>&code=<?php echo $project_plan; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_plan;?></i></span></a> <!---->
                                        <?php  endwhile; ?> 
                                    </a> 
                                    <a href="#" class="dropdown-item">
                                    <span class="dropdown-item dropdown-header"> <i class="fa fa-cog"></i> Do Approve <?php echo $tot4;?> Requests<br> </span>
                                    <?php  $qry2 = "SELECT  project_id,project_do 
                                                    FROM   project_do  
                                                    where  approve_do2=1 and reject1=1 or approve_do3=0  and reject2=0
                                                    group by project_do"; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_do=$rxw['project_do']; ?> 
                                        <a href="./index_team.php?page=project_do_sub_approve&projects=<?php echo $project_id; ?>&code=<?php echo $project_do; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_do;?></i></span></a> <!---->
                                        <?php  endwhile; ?> 
                                    </a> 
                                    <a href="#" class="dropdown-item">
                                    <span class="dropdown-item dropdown-header"><i class="fa fa-check" aria-hidden="true"></i> Check Approve <?php echo $tot6;?> Requests<br> </span>
                                    <?php  $qry2 = "SELECT  project_id,project_check
                                                    FROM   project_check  
                                                    where  approve_check2=1 and reject1=1 or approve_check3=0 and reject2=0 "; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_check=$rxw['project_check']; ?> 
                                        <a href="./index_team.php?page=project_checkaction_sub_approve&projects=<?php echo $project_id; ?>&code=<?php echo $project_check; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_check;?></i></span></a> <!---->
                                        <?php  endwhile; ?> 
                                    </a> 
                                    <a href="#" class="dropdown-item">
                                    <span class="dropdown-item dropdown-header"> <i class="fa fa-flag-checkered"></i> Final Approve <?php echo $tot5;?> Requests<br> </span>
                                    <?php  $qry2 = "SELECT  project_id,project_final
                                                    FROM   project_final  
                                                    where  approve_final2=1 and reject_final1=1 or approve_final3=0  and reject_final2=0 
                                                    group by project_final"; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_final=$rxw['project_final']; ?> 
                                        <a href="./index_team.php?page=project_final_sub_approve&projects=<?php echo $project_id; ?>&code=<?php echo $project_final; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_final;?></i></span></a> <!---->
                                        <?php  endwhile; ?> 
                                    </a> 
                                      <?php  endwhile; ?> 
                                    <?php  endwhile; ?>  
                                <?php  endwhile; ?> 
                            <?php  endwhile; ?>  
                            <?php   endwhile; ?>   
                            </li>  
                           <?php } ?> 
                    
                    
             <!-- Mentor -->
                      <?php if($_SESSION['login_jabatan']=='205'){ ?>
                          <li class="nav-item lightbox">   
                           <?php   

                             $qry3 = "SELECT count(project_plan) as tot3 from project_plan  
                             where  approve_plan2=0 and reject1=0 "; 
                            $rg= $conn->query($qry3); 
                            while($r3w = $rg->fetch_array(MYSQLI_ASSOC)):   
                                $tot3=!empty($r3w['tot3'])?$r3w['tot3']:0; 
 
                              $qry4 = "SELECT count(project_do) as tot4 from  project_do 
                              where  approve_do2=0 and reject1=0 "; 
                            $rh= $conn->query($qry4); 
                            while($r4w = $rh->fetch_array(MYSQLI_ASSOC)):   
                                $tot4=!empty($r4w['tot4'])?$r4w['tot4']:0; 
     
                             $qry5 = "SELECT count(project_final) as tot5 from   project_final 
                             where   approve_final2=0 and reject_final1=0 "; 
                            $rb= $conn->query($qry5); 
                            while($r5w = $rb->fetch_array(MYSQLI_ASSOC)):   
                                $tot5=!empty($r5w['tot5'])?$r5w['tot5']:0; 

                             $qry6 = "SELECT count(project_check) as tot6 from   project_check 
                            where   approve_check2=0 and reject1=0 "; 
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
                            
                            <div class="dropdown-menu">  
                              <span class="dropdown-item dropdown-header"><?php echo $totalb;?> Notifications</span>
                                <div class="dropdown-divider"></div>
                           
                                <a href="#" class="dropdown-item">
                                <span class="dropdown-item dropdown-header"><i class="fa fa-plane"></i> Plan Approve <?php echo $tot3;?> Requests<br> </span>
                                    <?php  $qry2 = "SELECT  project_id,project_plan 
                                                    FROM  project_plan   
                                                    where  approve_plan2=0  and reject1=0 "; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_plan=$rxw['project_plan']; ?> 
                                        <a href="./index_team.php?page=project_plan_sub_approve&projects=<?php echo $project_id; ?>&code=<?php echo $project_plan; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_plan;?></i></span></a> <!---->
                                        <?php  endwhile; ?> 
                                    </a> 
                                    <a href="#" class="dropdown-item">
                                    <span class="dropdown-item dropdown-header"> <i class="fa fa-cog"></i> Do Approve <?php echo $tot4;?> Requests<br> </span>
                                    <?php  $qry2 = "SELECT  project_id,project_do 
                                                    FROM   project_do  
                                                    where  approve_do2=0  and reject1=0
                                                    group by project_do"; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_do=$rxw['project_do']; ?> 
                                        <a href="./index_team.php?page=project_do_sub_approve&projects=<?php echo $project_id; ?>&code=<?php echo $project_do; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_do;?></i></span></a> <!---->
                                        <?php  endwhile; ?> 
                                    </a> 
                                    <a href="#" class="dropdown-item">
                                    <span class="dropdown-item dropdown-header"> <i class="fa fa-check"></i> Check Approve <?php echo $tot6;?> Requests<br> </span>
                                    <?php  $qry2 = "SELECT  project_id,project_check
                                                    FROM   project_check  
                                                    where  approve_check2=0   and reject2=0"; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_check=$rxw['project_check']; ?> 
                                        <a href="./index_team.php?page=project_checkaction_sub_approve&projects=<?php echo $project_id; ?>&code=<?php echo $project_check; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_check;?></i></span></a> <!---->
                                        <?php  endwhile; ?> 
                                    </a>  
                                    <a href="#" class="dropdown-item">
                                    <span class="dropdown-item dropdown-header"> <i class="fa fa-flag-checkered"></i> Final Approve <?php echo $tot5;?> Requests<br> </span>
                                    <?php  $qry2 = "SELECT  project_id,project_final
                                                    FROM   project_final  
                                                    where  approve_final2=0  and reject_final1=0
                                                    group by project_final"; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_final=$rxw['project_final']; ?> 
                                        <a href="./index_team.php?page=project_final_sub_approve&projects=<?php echo $project_id; ?>&code=<?php echo $project_final; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_final;?></i></span></a> <!---->
                                        <?php  endwhile; ?> 
                                    </a> 
                                      <?php  endwhile; ?> 
                                    <?php  endwhile; ?>  
                                <?php  endwhile; ?> 
                            <?php  endwhile; ?>   
                            </li>  
                       <?php } ?> 
                    

            <!-- Leader -->
                      <?php if($_SESSION['login_jabatan']=='201'){ ?>
                          <li class="nav-item lightbox">   
                           <?php  
                      
                             $qry3 = "SELECT count(project_plan) as tot3 from project_plan  
                             where  reject1=1 or reject2=1"; 
                            $rg= $conn->query($qry3); 
                            while($r3w = $rg->fetch_array(MYSQLI_ASSOC)):   
                                $tot3=!empty($r3w['tot3'])?$r3w['tot3']:0;  

                              $qry4 = "SELECT count(project_do) as tot4 from  project_do 
                              where reject1=1 or reject2=1"; 
                            $rh= $conn->query($qry4); 
                            while($r4w = $rh->fetch_array(MYSQLI_ASSOC)):   
                                $tot4=!empty($r4w['tot4'])?$r4w['tot4']:0; 
     
                             $qry5 = "SELECT count(project_final) as tot5 from   project_final 
                             where   reject_final1=1 or reject_final2=1 "; 
                            $rb= $conn->query($qry5); 
                            while($r5w = $rb->fetch_array(MYSQLI_ASSOC)):   
                                $tot5=!empty($r5w['tot5'])?$r5w['tot5']:0; 

                             $qry6 = "SELECT count(project_check) as tot6 from   project_check 
                            where  reject1=1 or reject2=1"; 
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
                           </a>   
                            
                            <div class="dropdown-menu">  
                              <span class="dropdown-item dropdown-header"><?php echo $totalb;?> Notifications</span>
                                <div class="dropdown-divider"></div> 
                                <a href="#" class="dropdown-item">
                                <span class="dropdown-item dropdown-header"><i class="fa fa-plane"></i> Plan Approve <?php echo $tot3;?> Requests<br> </span>
                                    <?php  $qry2 = "SELECT  project_id,project_plan 
                                                    FROM  project_plan   
                                                    where  reject1=1 or reject2=1 "; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_plan'];   
                                        $project_plan=$rxw['project_plan']; ?> 
                                        <a href="./index_team.php?page=project_plan_sub_edit&projects=<?php echo $project_id; ?>&code=<?php echo $project_plan; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_plan;?></i></span></a> <!---->
                                        <?php  endwhile; ?> 
                                    </a> 
                                    <a href="#" class="dropdown-item">
                                    <span class="dropdown-item dropdown-header"> <i class="fa fa-cog"></i> Do Approve <?php echo $tot4;?> Requests<br> </span>
                                    <?php  $qry2 = "SELECT  project_id,project_do 
                                                    FROM   project_do  
                                                    where   reject1=1 or reject2=1
                                                    group by project_do"; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_do=$rxw['project_do']; ?> 
                                        <a href="./index_team.php?page=project_do_sub_edit&projects=<?php echo $project_id; ?>&code=<?php echo $project_do; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_do;?></i></span></a> <!---->
                                        <?php  endwhile; ?> 
                                    </a> 
                                    <a href="#" class="dropdown-item">
                                    <span class="dropdown-item dropdown-header"> <i class="fa fa-check"></i> Check Approve <?php echo $tot6;?> Requests<br> </span>
                                    <?php  $qry2 = "SELECT  project_id,project_check
                                                    FROM   project_check  
                                                    where   reject1=1 or reject2=1  "; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_check=$rxw['project_check']; ?> 
                                        <a href="./index_team.php?page=project_checkaction_sub_edit&projects=<?php echo $project_id; ?>&code=<?php echo $project_check; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_check;?></i></span></a> <!---->
                                        <?php  endwhile; ?> 
                                    </a>  
                                    <a href="#" class="dropdown-item">
                                    <span class="dropdown-item dropdown-header"> <i class="fa fa-flag-checkered"></i> Final Approve <?php echo $tot5;?> Requests<br> </span>
                                    <?php  $qry2 = "SELECT  project_id,project_final
                                                    FROM   project_final  
                                                    where   reject_final1=1 or reject_final2=1
                                                    group by project_final"; 
                                        $rs = $conn->query($qry2); 
                                        while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                        $project_id=$rxw['project_id'];   
                                        $project_final=$rxw['project_final']; ?> 
                                        <a href="./index_team.php?page=project_final_sub_edit&projects=<?php echo $project_id; ?>&code=<?php echo $project_final; ?>&pages=35" ><span class="text-sm" style="color:teal">- <i><?php echo $project_final;?></i></span></a> <!---->
                                        <?php  endwhile; ?> 
                                    </a> 
                                      <?php  endwhile; ?> 
                                    <?php  endwhile; ?>  
                                <?php  endwhile; ?> 
                            <?php  endwhile; ?>  
                            </li>  
                         <?php } ?>  
                         
            <!-- Fasilitator -->
                    <?php if($_SESSION['login_jabatan']=='203'){ ?>
                    <li class="nav-item lightbox">   
                           <?php  
                            $qry = "SELECT count(teams_id) AS tot1 FROM team_list 
                                     where approve2=0 "; 
                                
                            $rs = $conn->query($qry); 
                            while($r1w = $rs->fetch_array(MYSQLI_ASSOC)):   
                                     $tot1=!empty($r1w['tot1'])?$r1w['tot1']:0;  

                            $qry2 = "SELECT  count(project_id) as tot2 FROM project_list  
                                     where   approve1=0 and reject1=0"; 

                            $rd= $conn->query($qry2); 
                            while($r2w = $rd->fetch_array(MYSQLI_ASSOC)):   
                                      $tot2=!empty($r2w['tot2'])?$r2w['tot2']:0;    
                       
                                $totalb=$tot1+$tot2 ; 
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
                                            $qry2 = "SELECT teams_id,teams_name,approve2 
                                                    FROM  team_list  
                                                    WHERE   approve2=0  ";   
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
                                                where   approve1=0   "; 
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
                                      <?php  endwhile; ?> 
                                    <?php  endwhile; ?>   
                            </li>  
                    <?php } ?> 

                    <?php if($_SESSION['login_jabatan']=='203'){ ?>
                          <li class="nav-item lightbox">   
                           <?php   
                            $qry2 = "SELECT  count(project_id) as tot2 FROM project_list  
                                     where   approve1=1 and reject2=1";  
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
                                                where  reject2=1 "; 
                                    $rs = $conn->query($qry2); 
                                    while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   
                                    $project_id=$rxw['project_id'];   
                                    $project_name=$rxw['project_name'];  
                                    $reject2=$rxw['reject2'];    
                                    if($reject2==1 ){?>
                                    <a href="#" ><span class="text-sm" style="color:teal">- <i><?php echo $project_id;?> has Rejected</i> </span></a> <!---->
                                    <?php } else {  } ?>
                                    <?php  endwhile; ?> 
                                      <?php  endwhile; ?>  
                                </a>  
                            </li>  
                         <?php } ?>  
                     </div>  
            <div class=" navbar-nav ml-auto">  
            <li class="nav-item">
                <a href="#" class="nav-link dropdown-toggle"  role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" >Setting&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a> 
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <a class="dropdown-item" href="./index_team.php?page=manage_user">Profile</a>  
                    <a class="dropdown-item" href="./index_team.php?page=user_add">Employee Add</a>  
                    <a class="nav-item nav-link dropdown-item" href="logout.php">&nbsp;<i class="fa fa-power-off"></i> Logout</a> 
                </div>
            </li>
            </div>            
        </ul>
    </div>
 </div> 
</nav>

