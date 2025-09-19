<?php 
include 'db_connect.php' ; 
 $pages=35;
 
?> 
<style>.column, .col1, .col2 { position: relative;  /* height:50%; */ height: auto; } 
.width-6x { display: inline-block; position: center; width: 15%; float: left; } 
.width-7x { display: inline-block; position: relative; width: 85%; float: right; } 
.container-padding { padding: 1em 2%; margin-left: 10px; margin-top: 5px; } 
.container-madding { padding: 1em 1%; margin-top: 85px; } @media screen and (max-width: 320px) { 
.column {  width: 100%; }  
.width-6 {  display: inline-block;  position: relative;  width: 80%;  float: left;  margin-left: 40px; }  
.grid_image {  width: 30%;  height: 30%;  object-fit: cover;  transition: 0.5s ease-in; } 
 .container-madding {  padding: 1em 1%;  margin-top: -15px; } } @media screen and (max-width: 480px) { 
    .column {  width: 100%; }  
    .width-6 {  display: inline-block;  position: relative;  width: 80%;  float: left;  margin-left: 60px; }  .grid_image {  width: 50%;  height: 50%;  object-fit: cover;  transition: 0.5s ease-in; }  .container-madding {  padding: 1em 1%;  margin-top: -65px; } } @media screen and (max-width: 600px) { .column, .col1, .col2 {  width: 100%;  height: 80%; }  .width-6 {  display: inline-block;  position: relative;  width: 80%;  float: left;  margin-left: 60px; }  .grid_image {  width: 50%;  height: 50%;  object-fit: cover;  transition: 0.5s ease-in; }  .container-madding {  padding: 1em 1%;  margin-left: 60px; }  .column.side, .column.middle {  width: 100%;  height: 90%; }  .column.middle {  width: 50%;  height: 100%; } } @media screen and (max-width: 768px) { .column, .col1, .col2 {  width: 100%;  height: 80%; }  .width-6 {  display: inline-block;  position: relative;  width: 80%;  float: left;  margin-left: 60px; }  .column.side, .column.middle {  width: 100%;  height: 100%;  transition: 0.5s ease-in; } } @media screen and (max-width: 1024px) { .column, .col1, .col2 {  width: 100%;  height: 80%; }  .width-6 {  display: inline-block;  position: relative;  width: 80%;  float: left;  margin-left: 60px; } } @media screen and (max-width: 1300px) { .column, .col1, .col2 {  width: 100%;  height: 80%; }  .width-6 {  display: inline-block;  position: relative;  width: 80%;  float: left;  margin-left: 60px; } } .forMid { padding: 6px 12px; background-color: #C3D7B7; } .forTop { padding: 6px 12px; background-color: #72B2A6; } .forDown { padding: 6px 12px; background-color: #72B2A6; } .forBorder { padding: 5px 10px; background-color: #F9F9F9; }</style> 
<style>table.dataTable tr.dtrg-group.dtrg-level-0 td { font-weight: bold; font-size: 12px; } 
table.dataTable tr.dtrg-group td { background-color: #B0C4DE; } 
table.dataTable tr.dtrg-group.dtrg-level-1 td:first-child { padding-left: 2em; font-weight: normal; font-size: 12px; } 
table.dataTable tr.dtrg-group.dtrg-level-1 td { background-color: #F0FFFF; padding-top: 0.25em; padding-bottom: 0.25em; } 
table.dataTable tr.dtrg-group.dtrg-level-2 td:first-child { padding-left: 3em; font-size: 12px; font-weight: normal; } 
table.dataTable tr.dtrg-group.dtrg-level-2 td { background-color: #FFFFE0; } 

table.dataTable.compact tbody tr td.order_id { padding-left: 4em; }</style> 
<style>  
tr.group:hover { background-color: #ddd !important; } .table .thead-dark th { color: #fff; background-color: #212529; border-color: #b2c2b3; }</style> 
<style>/* Fixed sidenav, full height *//* Style the sidenav links and the dropdown button */.sidenav a, .dropdown-btn { text-decoration: none; font-size: 14px; color: #000000; display: block; border: none; background: transparent; width: 100%; cursor: pointer; outline: none; float: left; } /* On mouse-over */.sidenav a:hover, .dropdown-btn:hover { color: #102FF5; float: left; } /* Dropdown container (hidden by default). Optional: add a lighter background color and some left padding to change the design of the dropdown content */.dropdown-container { display: none; background-color: transparent; padding-left: 18px; /*float: left;*/ } .scrollable { min-height: 100%; flex: 1;  /* 124px => 10px on container margin + 79px top div + 15px button + 20 px this top margin */ } /* Optional: Style the caret down icon */.fa-caret-down { float: right; padding-right: -15px; } /* table, th, td {
  border: 1px solid black;
} */</style>

<style>
* { 
  margin: 0; 
  padding: 0; 
  box-sizing: border-box; 
  /*font-family: "Poppins", sans-serif; */
} 
header { 
  height: 70px; 
  width: 100vw; 
  padding: 0 30px; 
  background-color: var(--background-color1); 
  position: fixed; 
  z-index: 100; 
  box-shadow: 1px 1px 15px rgba(161, 182, 253, 0.825); 
  display: flex; 
  justify-content: space-between; 
  align-items: center; 
} 
  
  
.box-container { 
  display: flex; 
  justify-content: space-evenly; 
  align-items: center; 
  flex-wrap: wrap; 
  gap: 50px; 
} 
.option1 { 
  border-left: 5px solid #010058af; 
  background-color: var(--Border-color); 
  color: white; 
  cursor: pointer; 
} 
.option1:hover { 
  border-left: 5px solid #010058af; 
  background-color: var(--Border-color); 
} 
.box { 
  height: 130px; 
  width: 230px; 
  border-radius: 20px; 
  box-shadow: 3px 3px 10px rgba(0, 30, 87, 0.751); 
  padding: 20px; 
  display: flex; 
  align-items: center; 
  justify-content: space-around; 
  cursor: pointer; 
  transition: transform 0.3s ease-in-out; 
} 
.box:hover { 
  transform: scale(1.08); 
} 
  
.box:nth-child(1) { 
  background-color: var(--one-use-color); 
} 
.box:nth-child(2) { 
  background-color: var(--two-use-color); 
} 
.box:nth-child(3) { 
  background-color: var(--one-use-color); 
} 
.box:nth-child(4) { 
  background-color: var(--two-use-color); 
} 
  
.box img { 
  height: 50px; 
} 
.box .text { 
  color: white; 
} 
.topic { 
  font-size: 13px; 
  font-weight: 400; 
  letter-spacing: 1px; 
} 
  
.topic-heading { 
  font-size: 30px; 
  letter-spacing: 3px; 
} 
  

.report-container { 
  min-height: 300px; 
  max-width: 1250px; 
 /* margin: 70px auto 0px auto; 
  border-radius: 30px; */
  background-color: #ffffff; 
  box-shadow: 3px 3px 10px rgb(188, 188, 188); 
  padding: 0px 20px 20px 20px;  
   margin-left: -5px;  
   margin-right: 10px;  
  /*transition: transform 0.3s ease-in-out; 
  justify-content: space-around; 
  transform: scale(0.98); 
  
  display: flex; 
  justify-content: space-evenly; 
  align-items: center; 
  flex-wrap: wrap; 
  gap: 50px; */
} 
.report-header { 
  height: 80px; 
  width: 100%; 
  display: flex; 
  align-items: center; 
  background-color: #0071BC; 
  justify-content: space-between; 
  padding: 20px 20px 10px 20px; 
  border-bottom: 2px solid rgba(0, 20, 151, 0.59); 
} 
  
.recent-Articles { 
  font-size: 20px; 
  font-weight: 600; 
  color: white; 
} 
  
.view { 
  height: 35px; 
  width: 90px; 
  border-radius: 8px; 
  background-color: #0071BC; 
  color: white; 
  font-size: 15px; 
  border: none; 
  cursor: pointer; 
} 
  
.report-body { 
  max-width: 1160px; 
  overflow-x: auto; 
  padding: 20px; 
} 
.report-topic-heading, 
.item1 { 
  width: 1120px; 
  display: flex; 
  justify-content: space-between; 
  align-items: center; 
} 
.t-op { 
  font-size: 18px; 
  letter-spacing: 0px; 
} 
  
.items { 
  width: 1120px; 
  margin-top: 15px; 
} 
  
.item1 { 
  margin-top: 20px; 
} 
.t-op-nextlvl { 
  font-size: 14px; 
  letter-spacing: 0px; 
  font-weight: 600; 
} 
  
.label-tag { 
  width: 100px; 
  text-align: center; 
  background-color: #539270; 
  color: white; 
  border-radius: 4px; 
}

/*** Table Styles **/

.table-fill {
  background: #0071BC;
  border-radius:3px;
  border-collapse: collapse;
  height: 320px;
  margin: auto;
  max-width: 800px;
  padding:5px;
  width: 100%;
  box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
  animation: float 5s infinite;
  transition:0.5s ease-in;

  /*
  display: flex; 
  justify-content: space-evenly; 
  align-items: center; 
  flex-wrap: wrap; 
  gap: 50px; */
}
  

@import url('https://fonts.googleapis.com/css?family=Muli&display=swap');
 
.form-control {
	position: relative;
	margin: 14px 0;
  border:none;
}
.form-control2 {
	position: relative;
	margin:  34px 0;
  border:none;
}
.form-control input {
	border: 0;
	border-bottom: 2px solid #333;
	padding: 15px 0;
	display: block;
	font-size: 16px;
	font-family: 'Muli', sans-serif;
	width: 100%;
	transition: 0.1s ease-in;
}
 
.form-control select {
	border: 0;
	border-bottom: 2px solid #333;
	padding: 15px 0;
	display: block;
	font-size: 16px;
	font-family: 'Muli', sans-serif;
	width: 100%;
	transition: 0.1s ease-in;
}

.form-control textarea {
	border: 0;
	border-bottom: 2px solid #333;
	padding: 15px 0;
	display: block;
	font-size: 16px;
	font-family: 'Muli', sans-serif;
	width: 100%;
	transition: 0.1s ease-in;
}
.form-control input:focus, 
.form-control input:valid {
	border-bottom-color: #0071BC;
	outline: none;
}

.form-control2 input:focus, 
.form-control2 input:valid {
	border-bottom-color: #0071BC;
	outline: none;
}
.form-control select:focus, 
.form-control select:valid {
	border-bottom-color: #0071BC;
	outline: none;
}

.form-control textarea:focus, 
.form-control textarea:valid {
	border-bottom-color: #0071BC;
	outline: none;
}

.form-control select:focus, 
.form-control select:valid {
	border-bottom-color: #0071BC;
	outline: none;
}

.form-control input:focus + label span ,
.form-control input:valid + label span{
	color: #0071BC;
	transform: translateY(-30px);
}
 

.form-control select:focus + label span ,
.form-control select:valid + label span{
	color: #0071BC;
	transform: translateY(-30px);
}

.form-control textarea:focus + label span ,
.form-control textarea:valid + label span{
	color: #0071BC;
	transform: translateY(-30px);
}
.form-control label {
	position: absolute;
	top: 15px;
	left: 0;
}  
.form-control2 label {
	position: absolute;
	top: -15px;
	left: 0;
}  
.form-control label span {
	display: inline-block;
	font-size: 16px;
	min-width: 5px;
	transition: 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
} 
  /* Hide the checkboxes */
input[type='checkbox'] { display:none; }

/* Default styling for labels to make them look like buttons */
input[type='checkbox'] + label {
  display:inline-block;
  box-shadow:1px 1px grey;
  border-radius:3px;
  background-color:#fcfcfc;
  padding:5px; 
  width:130px;
  font-family:Arial, Helvetica, sans-serif;
  cursor:pointer;
}

/* Styling for labels when corresponding checkbox is checked */
input[type='checkbox']:checked + label {
  box-shadow:-1px -1px transparent;
  background-color:#0071BC;
  font-family:Arial, Helvetica, sans-serif;
  color:white;
}
 
</style>  
<?php 
/*$project_IDX = substr($id, 3);
$project_IDX = intval(00000);
$project_IDX = "KP-" . ($customer_ID + 1);

$length = 10;    
$code= substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length);  */
?> 
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css"> 
<script src="../config/js/jquery.dataTables.min.js"></script> 
<script src="../config/js/dataTables.bootstrap.min.js"></script> 
<link rel="stylesheet" href="../config/css/dataTables.bootstrap.min.css"/> 
<script src="../config/js/ajax.js"></script> 
<link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
<link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
<link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet"> 
<script src="https://code.jquery.com/jquery-2.2.4.min.js"></script> 
<section style="padding-bottom: 160px; width: auto; margin: 0 auto;"> 
    <div class="scrollable"> 
        <div class="row" style="background-color:#D1D1D1;"> 
            <div class="column side" style="background-color:#D1D1D1;"> <br> <b><span class="d-flex justify-content-center">Project Execution Plan</span></b> <br> <span class="ms-1 d-none d-sm-inline"><center>
                        <a href=""> <img class="element" src="../assets/img/reshot-illustration-startup-meeting-2B4Z5PCXW3.svg" width="206px" height="244px"> </a> 
                    </center><br></span> 
               
<?php include 'sidenav.php';?>         <br> 
            </div>             <br> 
            <div class="column middle" style="background-color:#E5E5E5;position:relative;"> 
                <div class="slideshow-container "> 
                    <div class="mySlides"> 
                        <div class="col width-12 container-padding"> 
                            <div class="row">  
                                <div class="report-container"> <br>
                              <div class="report-header"> 
                                  <h3 class="recent-Articles">APPROVE CHECK & ACTION SUBMISSION</h3>  
                              </div>   <br>
                                <?php
                                    $project=$_GET['projects'];
                                    $code=$_GET['code'];
                                 
                                      $qry = $conn->query("SELECT *,a.file_dok as file_ca,a.project_y as proy, c.a_do as ado,d.a_plan as dplan,a.a_check as ack,a.reject1 as rej1,a.reject2 as rej2 FROM project_check a 
                                      LEFT JOIN project_list b ON a.project_id=b.project_id    
                                      LEFT JOIN project_do c ON c.project_id=b.project_id    
                                      LEFT JOIN project_plan d ON d.project_id=b.project_id    
                                      LEFT JOIN company e ON e.company_id=b.company_id    
                                        WHERE  a.project_id='$project' and a.project_check='$code'
                                        ORDER BY a.id ASC");
                                    while($row= $qry->fetch_assoc()):  
                                    $project_id=  $row['project_id'];
                                    $leader=  $row['leader'];
                                    $mentor=  $row['mentor'];
                                    $manager_id=  $row['manager_id'];
                                    $project_check=  $row['project_check'];
                                    $project_name=  $row['project_name'];
                                    $date_created=date('Y-m-d', strtotime($row['date_created']));
                                    $project_y=  $row['proy'];
                                    $project_unit=  $row['project_unit'];
                                    $project_baseline=  $row['project_baseline'];
                                    $project_target=  $row['project_target'];
                                    $project_result=  $row['project_result'];
                                    $project_achievement =  $row['project_achievement'];
                                    $file_dok=  $row['file_ca'];
                                    $standar=  $row['standard']; 
                                    $descrip=  $row['descrip']; 
                                    $cost_before=  $row['cost_before'];
                                    $cost_after=  $row['cost_after']; 
                                    $cost_saving=  $row['cost_saving'];
                                    $p_plan=  $row['p_plan'];
                                    $p_do=  $row['p_do'];
                                    $p_check=  $row['p_check'];
                                    $p_final=  $row['p_final'];
                                    $a_plan=  $row['dplan'];
                                    $a_do=  $row['ado'];
                                    $a_check=  $row['ack'];
                                    $a_final=  $row['a_final'];
                                    $approve_check=  $row['approve_check'];
                                    $approve_check2=  $row['approve_check2'];
                                    $approve_check3=  $row['approve_check3'];
                                    $date_approve_check =  $row['date_approve_check'];
                                    $date_approve_check2 =  $row['date_approve_check2'];
                                    $date_approve_check3 =  $row['date_approve_check3'];
                                    $reject1=  $row['rej1']; 
                                    $reject2=  $row['rej2'];  
                                    $description1= $row['desc_check1'];  
                                    $description1= $row['desc_check2'];              
                                    $description2= $row['desc_check3'];          
                                    $desc_check1= $row['desc_reject1'];          
                                    $desc_check1= $row['desc_reject2'];         
                                    $date_reject= $row['date_reject'];         
                                    $date_reject1= $row['date_reject1'];        
                                    $date_reject2= $row['date_reject2'];      
            
                                    ?>                           
                               <!--  <?php //if($_SESSION['login_inov_jabatan']==205){ ?>     
                                <form id="form1" name="form1" class="row g-10" action="update_project_checkaction_approve.php" method="POST" enctype="multipart/form-data"> 
                                <?php //} else if($_SESSION['login_inov_jabatan']==207 ) {?> 
                                <form id="form1" name="form1" class="row g-10" action="update_project_checkaction_approve_promotor.php" method="POST" enctype="multipart/form-data"> 
                                <?php // } else if($_SESSION['login_inov_jabatan']==209) {?> 
                                <form id="form1" name="form1" class="row g-10" action="update_project_checkaction_approve_fea.php" method="POST" enctype="multipart/form-data"> 
                               <?php // } ?>-->
                               <div class="col-md-12">   
                        <?php if($_SESSION['login_inov_jabatan']=='201' || $_SESSION['login_inov_jabatan']=='205' || $_SESSION['login_inov_jabatan']=='206' ||$_SESSION['login_inov_jabatan']=='208' || $_SESSION['login_inov_jabatan']=='207' || $_SESSION['login_inov_jabatan']=='203' || $_SESSION['login_inov_jabatan']=='305'  || $_SESSION['login_inov_jabatan']=='306' || $_SESSION['login_inov_jabatan']=='307'){ ?> 
                        <div class="row">
                          <?php if($reject1==1){?>
                        <div class="col-md-6">  
                          <div class="w3-panel w3-card"> 
                            <h4><p style="color:red"><b>MENTOR REJECTED </b><small>(<?php echo $date_reject; ?>)</small></p></h4>
                            <?php 
                            $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$mentor'");
                            while($rbf= $teams2->fetch_assoc()):
                            ?> 
                            <p style="color:black"><b>By : <?php echo $rbf['employee_name']; ?></b></p> 
                          <?php endwhile; ?>   
                            <p style="color:black"><b>Noted : <?php echo $desc_reject1;?></b></p> 
                          </div>   </div>  
                          <?php }else{} ?>
                        
                          <?php if($reject2==1){?> 
                          <div class="col-md-6">   
                          <div class="w3-panel w3-card"> 
                          <h4><p style="color:red"><b>PROMOTOR REJECTED  </b><small>(<?php echo $date_reject2; ?>)</small></p></h4>
                            <?php 
                            $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$manager_id'");
                            while($rbw= $teams2->fetch_assoc()):
                            ?> 
                            <p style="color:black"><b>By : <?php echo $rbw['employee_name']; ?></b></p> 
                          <?php endwhile; ?>   
                            <p style="color:black"><b>Noted : <?php echo $desc_reject2;?></b></p> 
                          </div>   </div>  
                          <?php }else{} ?> 


                          <?php if($approve_check2==1){  ?>  
                          <div class="col-md-6">  
                          <div class="w3-panel w3-card"> 
                          <h4><p style="color:green"><b>MENTOR APPROVED </b><small>(<?php echo $date_approve_check2; ?>)</small></p></h4>
                            <?php 
                            $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$mentor'");
                            while($rbw= $teams2->fetch_assoc()):
                            ?>
                            <p style="color:black"><b>By : <?php echo $rbw['employee_name']; ?></b></p> 
                          <?php endwhile; ?>  
                            <p style="color:black"><b>Noted : <?php echo $description1;?></b></p> 
                          </div>  </div> 
                          <?php }else{} ?>
                            
                          
                          <?php if($approve_check==1){  ?>  
                          <div class="col-md-6">  
                          <div class="w3-panel w3-card"> 
                          <h4><p style="color:green"><b>MENTOR HO APPROVED </b><small>(<?php echo $date_approve_check; ?>)</small></p></h4>
                            <?php 
                            $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='100005'");
                            while($rbw= $teams2->fetch_assoc()):
                            ?>
                            <p style="color:black"><b>By : <?php echo $rbw['employee_name']; ?></b></p> 
                          <?php endwhile; ?>  
                            <p style="color:black"><b>Noted : <?php echo $description1;?></b></p> 
                          </div>  </div> 
                          <?php }else{} ?>
                          


                          <?php if($approve_check3==1){?> 
                          <div class="col-md-6">  
                          <div class="w3-panel w3-card">
                          <h4><p style="color:green"><b>PROMOTOR APPROVED </b><small>(<?php echo $date_approve_check3; ?>)</small></p></h4>
                          <?php 
                            $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$manager_id'");
                            while($raw= $teams->fetch_assoc()):
                            ?>
                            <p style="color:black"><b>By : <?php echo $raw['employee_name']; ?></b></p> 
                          <?php endwhile; ?>  
                            <p style="color:black"><b>Noted : <?php echo $description2;?></b></p>
                          </div>    </div>
                          <?php }else{} ?>
                          </div> 
                          <?php }else{} ?>  
                          </div> 

                               <form class="row g-10">
                               
                                <input type="hidden"   value="<?php echo $project_check;?>" id="project_check" name="project_check" disabled>
                                       <div class="row">              
                                        <div class="col-md-12">  
                                    <div class="row">           
                                        <div class="col-md-4"> 
                                        <label  style="color:#0071BC">Project ID</label>                                             
                                            <input type="text" type="text" class="w3-select" value="<?php echo $project_id;?>" readonly> 
                                        </div>                                         
                                        <div class="col-md-8"> 
                                            <label  style="color:#0071BC">Project Name</label>                                             
                                            <input type="text" type="text" class="w3-select" value="<?php echo $project_name;?>" readonly> 
                                        </div>                                         
                                    </div>                 
                                            <div class="table-responsive-md">                     
                                    <label  style="color:#0071BC"><br>Projects Target & Result</label>                                     
                                    <div> 
                                    <div class="row">                        
                                        <div class="col-md-12"> 
                                             <table id="table-fill" class="table table-striped table-bordered" width="100%">
                                                <thead   style="background-color :#0071BC">     
                                                    <tr> 
                                                    <th>      
                                                        <div  style="text-align:center;font-weight: bold;color:#FFFFFF;" disabled>Project Y's</div>
                                                    </th>
                                                    <th>
                                                        <div  style="text-align:center;font-weight: bold;color:#FFFFFF;"  disabled>Unit</div>
                                                    </th>
                                                    <th>
                                                    <div  style="text-align:center;font-weight: bold;color:#FFFFFF;"  disabled>Baseline</div>
                                                    </th>
                                                    <th>  
                                                    <div  style="text-align:center;font-weight: bold;color:#FFFFFF;" disabled>Target</div>
                                                    </th>
                                                    <th> 
                                                        <div style="text-align:center;font-weight: bold;color:#FFFFFF;" disabled>Result</div>
                                                    </th>
                                                    <th>  
                                                    <div  style="text-align:center;font-weight: bold;color:#FFFFFF;"  disabled>Achievement</div>
                                                    </th> 
                                                    </tr>
                                                </thead>                                                   
                                                 <tbody>   
                                                    <tr>    
                                                    <td width="35%">                                
                                                        <div><input type="text" class="w3-select"  value="<?php echo $project_y;?>" readonly></input></div>
                                                    </td>  
                                                    <td width="10%">                                    
                                                        <div><input type="text"  class="w3-select" style="text-align:center;"  value="<?php echo $project_unit;?>" name="project_unit" id="project_unit" value="<?php echo $project_unit;?>" readonly></input></div>
                                                    </td>  
                                                    <td width="15%">                                  
                                                        <div><input type="text"  class="w3-select" style="text-align:center;" value="<?php echo $project_baseline;?>" name="project_baseline" id="project_baseline" value="<?php echo $project_baseline;?>" readonly></input></div>
                                                    </td>  
                                                    <td width="15%">                                  
                                                        <div><input type="text"  class="w3-select" style="text-align:center;"  value="<?php echo $project_target;?>" name="project_target" id="project_target" value="<?php echo $project_target;?>" readonly></input></div>
                                                    </td>  
                                                    <td width="15%">       
                                                        <div><input type="text" class="w3-select" style="text-align:center;" value="<?php echo $project_result;?>"  name="project_result" id="project_result" value="<?php echo $project_result;?>" readonly></input></div>
                                                    </td>  
                                                    <td width="25%">      
                                                        <div><input type="text" class="w3-select" style="text-align:center;" value="<?php echo $project_achievement;?>"  name="project_achievement" id="project_achievement" value="<?php echo $project_achievement;?>" readonly></input></div>
                                                    </td>      
                                                    </tr>                                             
                                                </tbody>                                         
                                            </table>    
                                            </div>        
                                        </div>                           
                                            <div class="table-responsive-md">         
                                <label  style="color:#0071BC"><br>Item Standard</label>                                     
                                <table id="table-fill" class="table table-striped table-bordered" width="100%">
                                <?php 
                            $teams = $conn->query("SELECT * FROM  x_itemstandar_check WHERE project_id='$project_id'");
                            while($raw= $teams->fetch_assoc()):
                            ?>
                                    <tbody> 
                                        <tr> 
                                             <th  width="5%"> 
                                                <input type="text" class="w3-select"  style="text-align:center" value="<?php echo $raw['nos'];?>" readonly>
                                                 </th>              
                                            <th  width="10%">
                                                <input type="text" class="w3-select"  value="<?php echo $raw['standar'];?>" readonly>
                                            </th>    
                                            <th  width="28%">
                                                <input type="text" class="w3-select"  value="<?php echo $raw['descrip'];?>" readonly>
                                            </th>                                                 
                                        </tr>                                             
                                    </tbody>        
                          <?php endwhile; ?>                                   
                                </table>      
                      <!--
                      <div class="row">                         
                        <div class="table-responsive-md">    
                            <label  style="color:#0071BC"><br>Saving Cost Calculation</label>                              
                                <table id="table-fill" class="table table-striped table-bordered" width="100%">
                                    <thead  style="background-color:#0071BC">     
                                        <tr> 
                                            <th>    
                                                    <div style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>Cost Before</div>
                                            </th>                                                 
                                            <th>  
                                                    <div style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>Cost After</div>
                                            </th>                                                 
                                            <th>  
                                                    <div  style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>SavingCost/Year</div>
                                            </th>  
                                         </tr>
                                    </thead>                                                   
                                   <tbody>   
                                         <tr>    
                                            <td>  
                                                    <div><input type="text" style="text-align:center;" class="form-control  w3-select" name="cost_before" id="cost_before"  value="<?php echo $cost_before;?>" readonly> </div>  
                                              </td> 
                                            <td>  
                                                     <div> <input type="text" style="text-align:center;" class="form-control  w3-select" name="cost_after" id="cost_after"  value="<?php echo $cost_after;?>" readonly></div>  
                                              </td> 
                                            <td>   
                                                     <div> <input type="text" style="text-align:center;background-color:#D1EAFC"   class="form-control  w3-select" name="cost_saving" id="cost_saving"  value="<?php echo $cost_saving;?>" readonly></div>
                                              </td>  
                                         </tr>                                             
                                    </tbody>                                         
                                </table>    
                        </div>        -->
                                <label style="color:#0071BC"><br>Update Project Schedule</label>                                                                          
                                
                            <div class="row">  
                                <!--<div class="col-md-12">
                                <div class="row"> 
                                        <div id="div_1" class="col-md-4 foo">
                                            <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="" disabled></input></div>
                                        </div>
                                        <div id="div_2" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Plan" disabled></input></div>
                                        </div>
                                        <div id="div_3" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Do" disabled></input></div>
                                        </div>
                                        <div id="div_4" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Check Action" disabled></input></div>
                                        </div>  
                                        <div id="div_5" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Final" disabled></input></div>
                                        </div>     
                                </div>  
                                <div class="row">                                       
                                        <div id="div_4" class="col-md-4 foo">
                                            <div><input type="text"  class="form-control form-control-sm" style="background-color:#D1EAFC" value="Plan" disabled></input></div>
                                        </div>                                        
                                        <div id="div_4" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm"  value="<?php echo $p_plan; ?>" name="p_plan" id="p_plan"  value="" readonly></input></div>
                                        </div>                                        
                                        <div id="div_4" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm"  value="<?php echo $p_do; ?>" name="p_do" id="p_do" value="" readonly></input></div>
                                        </div>                                        
                                        <div id="div_4" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm"  value="<?php echo $p_check; ?>" name="p_check" id="p_check" value="" readonly></input></div>
                                        </div>   
                                        <div id="div_4" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm" value="<?php echo $p_final; ?>"  name="p_final" id="p_final" value="" readonly></input></div>
                                        </div>    
                                </div>     
                                <div class="row">                                       
                                        <div id="div_4" class="col-md-4 foo">
                                            <div><input type="text"  class="form-control form-control-sm" style="background-color:#D1EAFC" value="Actual" disabled></input></div>
                                        </div>                                        
                                        <div id="div_4" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm" value="<?php echo $a_plan; ?>"  name="a_plan" id="a_plan"  value="" readonly></input></div>
                                        </div>                                        
                                        <div id="div_4" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm" value="<?php echo $a_do; ?>"  name="a_do" id="a_do" value="" readonly></input></div>
                                        </div>                                        
                                        <div id="div_4" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm" value="<?php echo $a_check; ?>"  name="a_check" id="a_check" value="" readonly></input></div>
                                        </div>   
                                        <div id="div_4" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm" value="<?php echo $a_final; ?>"  name="a_final" id="a_final" value="" readonly></input></div>
                                        </div>  
                                </div>     
                                </div>  --> 
                                <div class="table-responsive-md"> 
                      <table id="table-fill" class="table table-striped table-bordered" width="100%">
                        <thead  style="background-color:#0071BC">
                            <tr>
                              <th>  
                              <div>
                                  <div><label  style="text-align:center;font-weight: bold;color:#FFFFFF;" value="*" disabled></label></div>
                              </div>
                              </th> 
                              <th> 
                              <div>
                              <div  style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>Plan</div>
                              </div>
                              </th> 
                              <th> 
                              <div>
                                  <div  style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>Do</div>
                              </div> 
                              </th> 
                              <th> 
                              <div>
                                  <div  style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>Check Action</div>
                              </div>  
                              </th> 
                              <th> 
                              <div>
                                  <div  style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>Final</div>
                              </div>     
                              </th> 
                            </tr>
                        </thead> 
                        <tbody>   
                          <tr>     
                          <td>                                   
                              <div>
                                  <div><input type="text"  class="center  w3-select"  value="Plan" disabled></input></div>
                              </div>  
                          </td> 
                            <td>                                       
                          <div>
                              <div><input type="text"  class="center  w3-select" name="schedule_plan" id="schedule_plan" value="<?php echo $p_plan; ?>" disabled></input></div>
                          </div>  
                          </td> 
                            <td>                                       
                          <div>
                              <div><input type="text"  class="center w3-select" name="schedule_do" id="schedule_do" value="<?php echo $p_do; ?>" disabled></input></div>
                          </div> 
                          </td> 
                            <td>                                        
                          <div>
                              <div><input type="text"  class="center  w3-select" name="schedule_action" id="schedule_action" value="<?php echo $a_check; ?>" disabled></input></div>
                          </div>
                          </td> 
                            <td>    
                          <div>
                              <div><input type="text"  class="center w3-select" name="schedule_final" id="schedule_final" value="<?php echo $p_final; ?>" disabled></input></div>
                          </div>    
                          </td> 
                          </tr>
                          <tr> 
                          <td>                                   
                            <div>
                                <div><input type="text"  class="center  w3-select"   value="Actual" disabled></input></div>
                            </div> 
                          </td> 
                          <td>                                          
                              <div>
                                  <div><input type="text" disabled class="center w3-select"  name="a_plan" id="a_plan"  value="<?php echo $a_plan; ?>"></input></div>
                              </div>
                          </td> 
                          <td>                                          
                            <div>
                                <div><input type="text"  disabled class="center w3-select" name="a_do" id="a_do" value="<?php echo $a_do; ?>"></input></div>
                            </div> 
                          </td> 
                            <td>                                         
                              <div>
                                  <div><input type="text" disabled class="center w3-select" name="a_check" id="a_check" value="<?php echo $a_check; ?>"></input></div>
                              </div>
                            </td> 
                            <td>     
                                <div>
                                    <div><input type="date"  disabled class="center w3-select" name="a_final" id="a_final" value="<?php echo $a_final; ?>"></input></div>
                                </div>  
                             </td>
                         </tr>
                        </tbody>
                  </table> 
                  <div class="row" style="border:1">   
                        <div class="col width-6x container-padding">  
                        <small> File Download :
                            <span style="font-size: 3em; color: #0071BC;">
                            <a href="assets/uploads/file/<?php echo $file_dok;?>" title="Download File" id="no-link" download="<?php echo $file_dok;?>" ><i class="fa fa-file"></i> 
                            </a> 
                            </span></small><br>
                            <small>File Name : <?php echo $file_dok;?></small>
                        </div>   
                        <div class="col width-6x container-madding"> 
                          <!--  <div class="col">
                            <?php if($_SESSION['login_inov_jabatan']==205 || $_SESSION['login_inov_jabatan']==207 || $_SESSION['login_inov_jabatan']==209){ ?>     
                                <input type="button"  class="btn btn-outline-success border-success" data-bs-toggle="modal" data-bs-target="#approve-modal"   value="Approve"></input> 
                                <input type="button"  class="btn btn-outline-danger border-danger" data-bs-toggle="modal" data-bs-target="#feedback-reject"   value="Reject"></input> 
                            <?php }else{  } ?>
                                    <! --   <input type="submit" name="submit" class="btn btn-outline-primary" id="submit" value="Update"> 
                                <a href = './index_team.php?page=project_checkaction_sub_edit&projects=<?php echo $project_id;?>&code=<?php echo $code;?>&pages=8'  class="btn btn-outline-warning border-warning" >Edit</a></td>-- >
                                <a class="btn btn-outline-secondary border-secondary"  href="./index_team.php?page=project_progress_list&pages=3"">Back</a>
                        
                            </div>  -->    
                            
                                   <div class="col-12">
                                        <br>   
                                        <div class="modal-footer">   
                                        <?php if($_SESSION['login_inov_jabatan']==305){ ?> 
                                              <?php if($approve_check2==1) {?>
                                                  <input type="button"  class="btn btn-outline-success border-success" data-bs-toggle="modal" data-bs-target="#approve-modal"   value="Approve"></input> 
                                                  <input type="button"  class="btn btn-outline-danger border-danger" data-bs-toggle="modal" data-bs-target="#feedback-reject"   value="Reject"></input> 
                                                <?php }else{?> 
                                              <?php } ?> 
                                           <?php }?>
                                            <?php if($_SESSION['login_inov_jabatan']==205 && $_SESSION['login_inov_emp']==$mentor ){ ?> 
                                              <?php if($approve_check2==0) {?>
                                                  <input type="button"  class="btn btn-outline-success border-success" data-bs-toggle="modal" data-bs-target="#approve-modal"   value="Approve"></input> 
                                                  <input type="button"  class="btn btn-outline-danger border-danger" data-bs-toggle="modal" data-bs-target="#feedback-reject"   value="Reject"></input> 
                                                 <a class="btn btn-outline-secondary border-secondary"  href="./index_team.php?page=project_progress_list&pages=3">Back</a> 
                                            <?php }else{?> 
                                              <a class="btn btn-outline-secondary border-secondary"  href="./index_team.php?page=project_progress_list&pages=3">Back</a> 
                                             <?php } ?> 
                                           <?php }else if($_SESSION['login_inov_jabatan']==207 && $_SESSION['login_inov_emp']==$manager_id ){?> 
                                              <?php if($approve_check2==1 && $approve_check3==0) {?>
                                                    <input type="button"  class="btn btn-outline-success border-success" data-bs-toggle="modal" data-bs-target="#approve-modal"   value="Approve"></input> 
                                                    <input type="button"  class="btn btn-outline-danger border-danger" data-bs-toggle="modal" data-bs-target="#feedback-reject"   value="Reject"></input> 
                                                 <a class="btn btn-outline-secondary border-secondary"  href="./index_team.php?page=project_progress_list&pages=3">Back</a> 
                                                    <?php }else{ ?>
                                                      <a class="btn btn-outline-secondary border-secondary"  href="./index_team.php?page=project_progress_list&pages=3">Back</a> 
                                                   <?php }?> 
                                                    </div> 
                                                </div>  
                                              <?php }else{?>
                                                
                                                <a class="btn btn-outline-secondary border-secondary"  href="./index_team.php?page=project_progress_list&pages=3">Back</a> 
                                                <?php }?>   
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
                        
             <!--           
<div class="modal" class="modal fade" tabindex="-1" id="approve-modal" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" > 
      <div class="report-container">    <br>
        <div class="col-md-12"> 
            <div class="report-header" style="background-color:#78C48FEE">
               <h3 class="recent-Articles">Approve Check Project</h3>     <b style="font-size:16px;color:#EEEEEE">No Check: <?php echo $project_check;?></b>
            </div>       
        <div class="modal-body" style="background-color:#ebf2df;position:relative;">
        <?php if($_SESSION['login_inov_jabatan']==209){ ?>     
                     <form class="feedback" action="update_approve_check.php" name="feedback" method="POST"   enctype="multipart/form-data"  >   
                <?php } elseif($_SESSION['login_inov_jabatan']==205) { ?>
                    <form class="feedback" action="update_approve_check2.php" name="feedback" method="POST"   enctype="multipart/form-data"  >    
                <?php }elseif($_SESSION['login_inov_jabatan']==207)  { ?>    
                     <form class="feedback" action="update_approve_check3.php" name="feedback" method="POST"   enctype="multipart/form-data"  >    
                <?php }else{} ?>  
                         <input type="text" hidden name="manager_id" class="form-control" readonly value="<?php echo isset($manager_id) ? $manager_id : '' ?>">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           
                         <input type="text" hidden name="mentor" class="form-control" readonly value="<?php echo isset($mentor) ? $mentor : '' ?>">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           
                         <input type="text" hidden name="project_id" class="form-control" readonly value="<?php echo isset($project_id) ? $project_id : '' ?>">
                         <input type="text" hidden name="project_check" class="form-control" readonly value="<?php echo isset($project_check) ? $project_check : '' ?>">
                         <span for="" class="input-group">Project Name </span>
                        <input type="text" name="teams_name" class="form-control w3-select" readonly value="<?php echo isset($project_name) ? $project_name : '' ?>">
                            
                        <span for="" class="input-group">Project Leader </span> 
                         <?php $qry1 = $conn->query("SELECT *  FROM employee  WHERE  employee_id='$leader'"); 
                        while($row1= $qry1->fetch_assoc()): ?> 
                        <input type="text" class="form-control w3-select" name="management_name" id="management_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px" >
                        <input type="text" hidden name="management_id" class="form-control" readonly value="<?php echo isset($row1['management_id']) ? $row1['management_id'] : '' ?>">
                      <?php endwhile; ?>  
                        
                        <span for="" class="input-group">Note</span>			
                        <textarea name="desc_check" class="form-control w3-select" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
                 

                        <div class="col-12">
                            <br>   
                            <div class="modal-footer">   
                          <?php if($_SESSION['login_inov_jabatan']==205 && $_SESSION['login_inov_emp']==$mentor || $_SESSION['login_inov_jabatan']==207 && $_SESSION['login_inov_emp']==$manager_id ){ ?> 
                            <?php if($approve_check2==0) {?>
                              <input type="button"  class="btn btn-outline-success border-success" data-bs-toggle="modal" data-bs-target="#approve-modal"   value="Approve"></input> 
                                        <input type="button"  class="btn btn-outline-danger border-danger" data-bs-toggle="modal" data-bs-target="#feedback-reject"   value="Reject"></input> 
                                 <?php }else{}?>  
                                  <?php }else{}?>  
                                        <a class="btn btn-outline-secondary border-secondary"  href="./index_team.php?page=project_progress_list&pages=3"">Back</a>
                          </div> 

            </form> 
        </div>
    </div> 
</div> 
</div> -->



<div class="modal" class="modal fade" tabindex="-1" id="approve-modal" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content" > 
      <div class="report-container">    <br>
        <div class="col-md-12"> 
            <div class="report-header" style="background-color:#78C48FEE">
               <h3 class="recent-Articles">Approve Check Project</h3>     <b style="font-size:16px;color:#EEEEEE">No Check: <?php echo $project_check;?></b>
            </div>       
            <div class="modal-body" style="background-color:#EEEEEE;position:relative;">
            <?php if($_SESSION['login_inov_jabatan']==209){ ?>     
                     <form class="feedback" action="update_approve_check.php" name="feedback" method="POST"   enctype="multipart/form-data"  >   
                <?php } elseif($_SESSION['login_inov_jabatan']==305) { ?>
                    <form class="feedback" action="update_approve_check1.php" name="feedback" method="POST"   enctype="multipart/form-data"  >    
                    <?php } elseif($_SESSION['login_inov_jabatan']==205) { ?>
               <form class="feedback" action="update_approve_check2.php" name="feedback" method="POST"   enctype="multipart/form-data"  >  
                <?php }elseif($_SESSION['login_inov_jabatan']==207)  { ?>    
                     <form class="feedback" action="update_approve_check3.php" name="feedback" method="POST"   enctype="multipart/form-data"  >    
                <?php }else{} ?>  
                          <input type="text" hidden name="project_id" class="form-control w3-select " readonly value="<?php echo isset($project_id) ? $project_id : '' ?>">
                          <input type="text" hidden name="project_check" class="form-control w3-select " readonly value="<?php echo isset($project_check) ? $project_check : '' ?>">
                          <input type="text" hidden name="mentor" class="form-control w3-select " readonly value="<?php echo isset($mentor) ? $mentor : '' ?>">
                         <input type="text" hidden name="manager_id" class="form-control w3-select " readonly value="<?php echo isset($manager_id) ? $manager_id : '' ?>">
                         
                          <span for="" class="input-group">Project Name </span>
                          <input type="text" name="teams_name" class="form-control w3-select " readonly value="<?php echo isset($project_name) ? $project_name : '' ?>">
                              
                          <span for="" class="input-group">Project Leader </span> 
                         <?php $qry1 = $conn->query("SELECT *  FROM employee  WHERE  employee_id='$leader'"); 
                        while($row1= $qry1->fetch_assoc()): ?> 
                        <input type="text" class="form-control w3-select" name="management_name" id="management_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px" >
                        <input type="text" hidden name="management_id" class="form-control" readonly value="<?php echo isset($row1['management_id']) ? $row1['management_id'] : '' ?>">
                      <?php endwhile; ?>  
                        
                          
                          <span for="" class="input-group">Note</span>			
                          <textarea name="description" class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
                    
                          <div class="modal-footer"> 
                              <div align="right">
                                 <?php if($_SESSION['login_inov_jabatan']==305 || $_SESSION['login_inov_jabatan']==205 && $mentor== $_SESSION['login_inov_emp'] || $_SESSION['login_inov_jabatan']=='207' && $manager_id== $_SESSION['login_inov_emp'] ){ ?>  
                              <button type="submit" class="btn btn-outline-success"   name="submit" >Approve</button> 
                              <?php }else{}?> 
                              <button type="button" class="btn btn-outline-secondary border-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                          &nbsp; 
                              </div> 									
                          </div> 
              </form> 
            </div>
        </div> 
     </div> 
     </div> 
</div> 
</div> 


<div class="modal" class="modal fade" tabindex="-1" id="feedback-reject" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" > 
      <div class="report-container">    <br>
        <div class="col-md-12"> 
            <div class="report-header" style="background-color:#F10303EE">
               <h3 class="recent-Articles">Reject Check Project</h3>     <b style="font-size:16px;color:#EEEEEE">No Check: <?php echo $project_check;?></b>
            </div>       
        <div class="modal-body" style="background-color:#EEEEEEEE;position:relative;">
        <?php if($_SESSION['login_inov_jabatan']=='305' ){?>
            <form class="feedback" action="update_check_reject.php" name="feedback" method="POST"   enctype="multipart/form-data"  >                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
           <?php } else if($_SESSION['login_inov_jabatan']=='205' ){?>
            <form class="feedback" action="update_check_reject2.php" name="feedback" method="POST"   enctype="multipart/form-data"  >                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
           <?php } else if($_SESSION['login_inov_jabatan']=='207') { ?>
            <form class="feedback" action="update_check_reject3.php" name="feedback" method="POST"   enctype="multipart/form-data"  >                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
           <?php } else {?> 
            <form>
            <?php } ?>
            <input type="text" hidden name="project_id" class="form-control" readonly value="<?php echo isset($project_id) ? $project_id : '' ?>">
                         <input type="text" hidden name="manager_id" class="form-control" readonly value="<?php echo isset($manager_id) ? $manager_id : '' ?>">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           
                        <input type="text" hidden name="mentor" class="form-control" readonly value="<?php echo isset($mentor) ? $mentor : '' ?>">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           
                        <input type="text" hidden name="leader_id" class="form-control" readonly value="<?php echo isset($leader) ? $leader : '' ?>">
                         <input type="text" hidden name="project_check" class="form-control" readonly value="<?php echo isset($project_check) ? $project_check : '' ?>">
                         <span for="" class="input-group">Project Name </span>
                        <input type="text" name="teams_name" class="form-control" readonly value="<?php echo isset($project_name) ? $project_name : '' ?>">
                            
                        <span for="" class="input-group">Leader Name </span> 
                          <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$leader'"); 
                                            while($row1= $qry1->fetch_assoc()): ?> 
                       <input type="text" class="form-control" name="management_name" id="management_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required" readonly>
                         <?php endwhile; ?>   
                        <span for="" class="input-group">Note</span>			
                        <textarea name="desc_reject" class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
                    

                        <div class="col-12">
                            <br>   
                            <div class="modal-footer">   
                          <?php if($_SESSION['login_inov_jabatan']==305 || $_SESSION['login_inov_jabatan']==205 && $_SESSION['login_inov_emp']==$mentor ){ ?> 
                            <?php if($reject1==0) {?>
                                    <button type="submit" class="btn btn-outline-danger border-danger"   name="submit" >Reject</button> 
                                    <button type="button" class="btn btn-outline-secondary border-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                             <?php }else{}?> 
                                <?php }else if($_SESSION['login_inov_jabatan']==207 && $_SESSION['login_inov_emp']==$manager_id ){?> 
                                        <?php if($reject1==1 && $reject2==0) {?>
                                          <button type="submit" class="btn btn-outline-danger border-danger"   name="submit" >Reject</button> 
                            <button type="button" class="btn btn-outline-secondary border-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                                        <?php }else{}?> 
                                         </div> 
                                    </div>  
                                  <?php }else{}?>  
                          </div> 
            </form> 
        </div>
              <?php 
                  endwhile;  
              ?>
    </div> 
</div> 
</div>  
</section> 
<script src="https://code.jquery.com/jquery-3.5.1.js"></script> 
<script src="dist/dist/select2-master/jquery-2.1.4.min.js"></script> 
<script src="dist/dist/select2-master/dist/js/select2.min.js"></script> 
<script src="dist/dist/js/datatable/jquery.dataTables.min.js"></script> 
<script src="dist/dist/js/datatable/dataTables.rowGroup.min.js"></script> 
<script src="dist/dist/js/datatable/dataTables.responsive.min.js"></script> 
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css"> 
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css"> 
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


<script type="text/javascript">
/**/ new DataTable('#table-fill', {   
    responsive: true, 
    filter: true,
    info: false,
    ordering: false,
    paging: false,
    autoWidth: false ,
    searching: false,
    deferRender: true ,      
    /*aoColumns : [
      { sWidth: '30%' },
      { sWidth: '15%' },
      { sWidth: '5%' },
      { sWidth: '10%' },
      { sWidth: '10%' },
      { sWidth: '10%' },
      { sWidth: '10%' },
      { sWidth: '10%' }
    ],*/
    rowReorder: {
        selector: 'td:nth-child(1)'
    }
});
new $.fn.dataTable.FixedHeader( table );
    </script>  

<script>
	$(document).ready(function() {
	var table = $('#example').DataTable();   
	$("#project_id").on('change', function() { 
		table.column(1).search($(this).val()).draw();
	});   
 $.fn.dataTable.ext.errMode = 'throw';
	});
</script> 
<script> 
</script> 
<script>
	$(document).ready(function(){
	  var table = $('#example').DataTable( {  
		"drawCallback": function( settings ) { 
		$('[data-toggle="popover"]').popover();  
		},
		});
	});
</script>