<?php 
include 'db_connect.php' ; 
 $pages=35; ?>    

<style> 

 .column.side {
  width: 15%;
  height: 100%; 
  transition:0.5s ease-in;
} 
.column.middle {
  width: 70%;
  height: 100%; 
  transition:0.5s ease-in;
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

      .column.side {
      width: 15%;
      height: 100%; 
      transition:0.5s ease-in;
      } 
      .column.middle {
      width: 70%;
      height: 100%; 
      transition:0.5s ease-in;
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
    .column.side, .column.middle {
    width: 100%;
    height: 100%; 
    transition:0.5s ease-in;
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
 /* float:left;*/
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
	border-bottom-color: purple;
	outline: none;
}

.form-control2 input:focus, 
.form-control2 input:valid {
	border-bottom-color: purple;
	outline: none;
}
.form-control select:focus, 
.form-control select:valid {
	border-bottom-color: purple;
	outline: none;
}

.form-control textarea:focus, 
.form-control textarea:valid {
	border-bottom-color: purple;
	outline: none;
}

.form-control select:focus, 
.form-control select:valid {
	border-bottom-color: purple;
	outline: none;
}

.form-control input:focus + label span ,
.form-control input:valid + label span{
	color: purple;
	transform: translateY(-30px);
}
 

.form-control select:focus + label span ,
.form-control select:valid + label span{
	color: purple;
	transform: translateY(-30px);
}

.form-control textarea:focus + label span ,
.form-control textarea:valid + label span{
	color: purple;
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
select {
  width: 100px;
  overflow: hidden;
  white-space: pre;
  text-overflow: ellipsis;
  -webkit-appearance: none;
}

option {
  border: solid 1px #DDDDDD;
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
<script src="../config/js/jquery.dataTables.min.js"></script>
 <script src="../config/js/dataTables.bootstrap.min.js"></script>		
 <link rel="stylesheet" href="../config/css/dataTables.bootstrap.min.css" />
 <script src="../config/js/ajax.js"></script>	
 <link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet">            
 

 <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>
<section> 
<div class="scrollable">
      <div class="row" style="background-color:#D1D1D1;">
          <div class="column side" style="background-color:#D1D1D1;">
            <br>
            <b><span class="d-flex justify-content-center">Project Execution Plan</span></b> <br> 
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                    <img  class="element" src="assets/img/reshot-illustration-startup-meeting-2B4Z5PCXW3.svg" width="206px" height="144px">
                   </a> </center><br></span>  
                    
<?php include 'sidenav.php';?>
                    <br>
          
                  
          </div>  
          <br>
    <div class="column middle"  style="background-color:#E5E5E5;position:relative;">     
         <div class="slideshow-container "> 
          <div class="mySlides"> <div style="height:500px;max-width:100%;overflow:auto;overflow-x: hidden;"> 
              <div class="row">  
                      <div class="report-container"> <br>
                              <div class="report-header"> 
                                  <h3 class="recent-Articles"> APPROVE PLAN SUBMISSION</h3>  
                              </div>   


                   <form id="form"  class="row g-10" action="save_project_plan.php" method="POST"   enctype="multipart/form-data"  >  
                   <input type="text" class="form-control w3-select" hidden id="company_id" name="company_id" value="<?php echo $_SESSION['login_inov_company_id'];?>" readonly>
                   <?php  
                        $project= $_GET['projects'];
                        $code= $_GET['code'];
                        $qry = "SELECT  *  FROM  project_plan a 
                                LEFT JOIN project_list b ON a.project_id=b.project_id    
                                LEFT JOIN schedule_time_plan c ON a.project_id=c.project_id    
                                WHERE   a.project_plan='$code' "; 
                                  $rs = $conn->query($qry); 
                                  while($row = $rs->fetch_array(MYSQLI_ASSOC)):   
                                  $project_id= $row['project_id'];              
                                  $teams_id= $row['teams_id'];                   
                                  $leader_id= $row['leader'];                 
                                  $file_dok= $row['file_dok'];                 
                                  $project_name= $row['project_name'];              
                                  $manager_id= $row['manager_id'];               
                                  $mentor= $row['mentor'];             
                                  $approve_plan= $row['approve_plan']; 
                                  $approve_plan2= $row['approve_plan2'];          
                                  $approve_plan3= $row['approve_plan3'];      
                                  $date_approve_plan= $row['date_approve_plan']; 
                                  $date_approve_plan2= $row['date_approve_plan2'];          
                                  $date_approve_plan3= $row['date_approve_plan3'];          
                                  $reject1= $row['reject1'];                   
                                  $reject2= $row['reject2'];                    
                                  $description1= $row['desc_plan2'];              
                                  $description2= $row['desc_plan3'];            
                                  $description3= $row['desc_plan1'];         
                                  $desc_reject1= $row['desc_reject1'];          
                                  $desc_reject2= $row['desc_reject2'];       
                                  $project_plan= $code;      
                      ?> 

                       
                  <div class="col-md-12">   
                        <?php if($_SESSION['login_inov_jabatan']=='201' || $_SESSION['login_inov_jabatan']=='205' || $_SESSION['login_inov_jabatan']=='206' ||$_SESSION['login_inov_jabatan']=='208' || $_SESSION['login_inov_jabatan']=='207' || $_SESSION['login_inov_jabatan']=='203' || $_SESSION['login_inov_jabatan']=='305' || $_SESSION['login_inov_jabatan']=='306' || $_SESSION['login_inov_jabatan']=='307'){ ?> 
                        <div class="row">
                          <?php if($reject1==1){?>
                        <div class="col-md-6">  
                          <div class="w3-panel w3-card"> 
                            <h4><p style="color:red"><b>MENTOR REJECTED </b>(<small><?php echo $date_approve_plan; ?></small>)</p></h4>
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
                          <h4><p style="color:red"><b>PROMOTOR REJECTED  </b>(<small><?php echo $date_approve_plan; ?></small>)</p></h4>
                            <?php 
                            $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$manager_id'");
                            while($rbw= $teams2->fetch_assoc()):
                            ?> 
                            <p style="color:black"><b>By : <?php echo $rbw['employee_name']; ?></b></p> 
                          <?php endwhile; ?>   
                            <p style="color:black"><b>Noted : <?php echo $desc_reject2;?></b></p> 
                          </div>   </div>  
                          <?php }else{} ?> 


                          <?php if($approve_plan2==1){  ?>  
                          <div class="col-md-4">  
                          <div class="w3-panel w3-card"> 
                          <h4><p style="color:green"><b>MENTOR APPROVED </b>(<small><?php echo $date_approve_plan2; ?></small>)</p></h4>
                            <?php 
                            $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$mentor'");
                            while($rbw= $teams2->fetch_assoc()):
                            ?>
                            <p style="color:black"><b>By : <?php echo $rbw['employee_name']; ?></b></p> 
                          <?php endwhile; ?>  
                            <p style="color:black"><b>Noted : <?php echo $description1;?></b></p> 
                          </div>  </div> 
                          <?php }else{} ?>
                            
                          <?php if($approve_plan2==1 && $approve_plan==1){  ?>  
                          <div class="col-md-4">  
                          <div class="w3-panel w3-card"> 
                          <h4><p style="color:green"><b>MENTOR HO APPROVED </b>(<small><?php echo $date_approve_plan; ?></small>)</p></h4>
                            <?php 
                            $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='100005'");
                            while($rbw= $teams2->fetch_assoc()):
                            ?>
                            <p style="color:black"><b>By : <?php echo $rbw['employee_name']; ?></b></p> 
                          <?php endwhile; ?>  
                            <p style="color:black"><b>Noted : <?php echo $description3;?></b></p> 
                          </div>  </div> 
                          <?php }else{} ?>
                            

                          <?php if($approve_plan3==1){?> 
                          <div class="col-md-4">  
                          <div class="w3-panel w3-card">
                          <h4><p style="color:green"><b>PROMOTOR APPROVED </b>(<small><?php echo $date_approve_plan3; ?></small>)</p></h4>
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
                      <div class="col-md-12"> 
                        <div class="row">   
                              <div class="col-md-3"> 
                                  <div class="form-control2"> 
                                      <input type="text" class="w3-select  w3-border-0" placeholder="Project ID" id="project_id" name="project_id"  value="<?php echo $row['project_id'];?>" style="text-align:center;font-weight: bold;" disabled>
                                      <label  style="color:#0071BC">Project ID</label>
                                    </div>
                                   </div> 
                                  <div class="col-md-9">  
                                  <div class="form-control2"> 
                                      <label  style="color:#0071BC">Project name </label>  
                                      <!--  <select class="w3-select"  data-placeholder="Select an Department"
                                                    name="project_name" id="project_name" disabled >
                                                    <option></option>
                                                    <?php 
                                                        $teams = $conn->query("SELECT * FROM project_list");
                                                        while($r1w= $teams->fetch_assoc()):
                                                        ?>
                                                    <option
                                                        class="teams<?php echo $r1w['project_id'] ?>"
                                                        role="<?php echo $r1w['project_id']; ?>"
                                                        value="<?php echo $r1w['project_id'] ?>"
                                                        <?php echo isset($project_id) && in_array($r1w['project_id'],explode(',',$project_id)) ? "selected" : '' ?>>
                                                        <?php echo ucwords($r1w['project_name']) ?>
                                                    </option>
                                                    <?php endwhile; ?>
                                                </select>-->
                                                <input  type="text" name="project_name" id="project_name" style="height:20px;" disabled  class="w3-select w3-border-0"  >
                                                <?php echo  $project_name; ?>
                                                </input>
                                    </div> 
                                </div> 
                          </div> 
                      </div>  
                      <div class="col-md-12">   
                        <div class="row"> 
                            <div class="inputText"  style="color:#0071BC">Problem Statement</div>
                            <textarea type="text" class="w3-select w3-border-0" col="4" id="desc_plan" name="desc_plan" value="<?php echo $row['desc_plan'];?>" placeholder="Problem Statement" disabled><?php echo $row['desc_plan'];?></textarea>
                          </div>   
                        </div>  
                      <div class="col-md-12">   
                        <div class="row"> <br> 
                              <div class="row g-2">
                                <div class="col-3  col-sm-6">
                                  <div class="p-2 border">
                                    <div class="inputText" style="color:#0071BC">Project Y's</div>
                                    <input type="text" class="w3-select  w3-border-0" name="p_kpi" id="p_kpi"  value="<?php echo $row['p_kpi'];?>" disabled  style="background-color:white;margin-bottom:5px">
                                  </div>
                                </div>  
                                <div class="col-3  col-sm-2">
                                  <div class="p-2 border">
                                    <div class="inputText" style="text-align:center;color:#0071BC">Unit</div>
                                    <input type="text" class="w3-select  w3-border-0" name="p_unit" id="p_unit" style="text-align:center;"  value="<?php echo $row['p_unit'];?>" disabled  style="background-color:white;margin-bottom:5px">
                                  </div>
                                </div>  
                                <div class="col-3  col-sm-2">
                                  <div class="p-2 border">
                                    <div class="inputText" style="text-align:center;color:#0071BC">Baseline</div>
                                    <input type="text" class="w3-select  w3-border-0" name="p_baseline" id="p_baseline" style="text-align:center;"  value="<?php echo $row['p_baseline'];?>" disabled  style="background-color:white;margin-bottom:5px">
                                  </div>
                                </div>  
                                <div class="col-3  col-sm-2">
                                    <div class="p-2 border">
                                      <div class="inputText" style="text-align:center;color:#0071BC">Target</div>
                                      <input type="text" class="w3-select w3-border-0" name="p_target" id="p_target" style="text-align:center;"  value="<?php echo $row['p_target'];?>" disabled  style="background-color:white;margin-bottom:5px">
                                    </div>
                                </div>  
                              </div>  
                          </div>  
                        </div>  
                      <!--  <div class="col-md-12">       
                          <div class="inputText">Project Y's</div> 
                          <input type="text" class="form-control w3-select" name="project_y" id="project_y" value="<?php echo $row['project_y'];?>"  readonly style="background-color:white;margin-bottom:5px">
                        </div>        -->
                  <div class="col-md-12"  style="color:#0071BC"> <br>
                    Potential X's & Improvement Plan
                      <table id="table-fill" class="table table-striped table-bordered" width="100%">
                        <thead   style="background-color:#0071BC">
                            <tr>
                              <th>  
                                <div    style="text-align:center;font-weight: bold;color:white"  value="Xs" disabled>Xs</div>
                              </th> 
                              <th>  
                                <div    style="text-align:center;font-weight:bold;color:white" value="Problem" disabled>Problem</div>
                              </th>
                              <th>   
                                <div     style="text-align:center;font-weight: bold;color:white" value="Improvement Do" disabled>Improvement Do</div>
                              </th> 
                              <th>   
                                 <div   style="text-align:center;font-weight: bold;color:white" value="When" disabled>When</div>
                              </th> 
                            </tr>
                        </thead> 
                        <tbody id="improve">
                          <?php 
                             $qry = "SELECT  *  FROM  x_problem_plan     
                             WHERE   project_plan='$code' and project_id='$project' order by x_no,project_id,project_plan ASC"; 
                              $rs = $conn->query($qry); 
                              while($r1w = $rs->fetch_array(MYSQLI_ASSOC)):    
                            $x_no=$r1w['x_no']; 
                          ?>   
                            <tr> 
                            <td align="center" class="text-danger"  style="text-align:center;width:5em;">  
                              <textarea type="text"  class="center  w3-select w3-border-0" name="x_no"  id="x_no"  value="<?php echo $r1w['x_no'];?>" disabled><?php echo $r1w['x_no'];?></textarea>
                            </td> 
                            <td >  
                              <textarea type="text"  class=" w3-select w3-border-0" name="x_problem" id="x_problem"   value="<?php echo $r1w['x_problem'];?>" disabled><?php echo $r1w['x_problem'];?></textarea>
                            </td> 
                            <td> 
                                <textarea type="text"  class="w3-select w3-border-0" name="x_improvement" id="x_improvement"  value="<?php echo $r1w['x_improvement'];?>" disabled><?php echo $r1w['x_improvement'];?></textarea>
                            </td> 
                            <td> 
                                <textarea type="text"  class="center  w3-select  w3-border-0 inDate"  name="x_when" id="x_when"     value="<?php echo $r1w['x_when'];?>" disabled><?php echo $r1w['x_when'];?></textarea>
                            </td> 
                           </tr>  
                              <?php  endwhile; ?>
                          </tbody>   
                       </table>  
                      </div>  
                          <div class="col-md-12"  style="color:#0071BC"><br>Update Project Schedule
                           <!-- <div class="row"> 
                                  <div id="div_1" class="col-md-2 foo">
                                      <div><input type="text"  class="form-control w3-select form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="" disabled></input></div>
                                  </div>
                                  <div id="div_2" class="col-md-2 foo">
                                      <div><input type="text"  class="form-control w3-select form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Plan" disabled></input></div>
                                  </div>
                                  <div id="div_3" class="col-md-2 foo">
                                      <div><input type="text"  class="form-control w3-select form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Do" disabled></input></div>
                                  </div>
                                  <div id="div_4" class="col-md-2 foo">
                                      <div><input type="text"  class="form-control w3-select form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Check Action" disabled></input></div>
                                  </div>  
                                  <div id="div_5" class="col-md-2 foo">
                                      <div><input type="text"  class="form-control w3-select form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Final" disabled></input></div>
                                  </div>     
                            </div>  
                            <?php   
                               	 $qryx = "SELECT  *  FROM  schedule_time_plan   
                                 WHERE project_id='$project_id' and project_plan='$code'"; 
                                 $rs = $conn->query($qryx); 
                                 while($r5w = $rs->fetch_array(MYSQLI_ASSOC)):    
                                ?>
                              <div class="row">                                       
                                    <div id="div_4" class="col-md-2 foo">
                                        <div><input type="text"  class="form-control w3-select  form-control-sm" style="background-color:#D1EAFC" value="Plan" disabled></input></div>
                                    </div>                                        
                                    <div id="div_4" class="col-md-2 foo">
                                        <div><input type="text"  class="form-control w3-select  form-control-sm"  value="<?php echo  $r5w['schedule_plan'];?>" name="p_plan" id="p_plan"   disabled></input></div>
                                    </div>                                        
                                    <div id="div_4" class="col-md-2 foo">
                                        <div><input type="text"  class="form-control w3-select  form-control-sm"  value="<?php echo  $r5w['schedule_do'];?>" name="p_do" id="p_do"   disabled></input></div>
                                    </div>                                        
                                    <div id="div_4" class="col-md-2 foo">
                                        <div><input type="text"  class="form-control w3-select  form-control-sm"  value="<?php echo  $r5w['schedule_action'];?>" name="p_check" id="p_check" disabled></input></div>
                                    </div>   
                                    <div id="div_4" class="col-md-2 foo">
                                        <div><input type="text"  class="form-control w3-select  form-control-sm" value="<?php echo  $r5w['schedule_final']?>"  name="p_final" id="p_final"  disabled></input></div>
                                    </div>    
                              </div>     
                                <?php 
                                    endwhile; 
                                ?>
                            <div class="row">                                       
                                  <div id="div_4" class="col-md-2 foo">
                                      <div><input type="text"  class="form-control w3-select form-control-sm" style="background-color:#D1EAFC" value="Actual" disabled></input></div>
                                  </div>                                        
                                  <div id="div_4" class="col-md-2 foo">
                                      <div><input type="text"  class="form-control w3-select form-control-sm"  value="<?php echo $row['a_plan'];?>"  name="a_plan" id="a_plan"  value="" readonly></input></div>
                                  </div>                                        
                                  <div id="div_4" class="col-md-2 foo">
                                      <div><input type="text"  class="form-control w3-select form-control-sm" value="<?php echo $row['a_do'];?>"  name="a_do" id="a_do" value="" readonly></input></div>
                                  </div>                                        
                                  <div id="div_4" class="col-md-2 foo">
                                      <div><input type="text"  class="form-control w3-select form-control-sm" value="<?php echo $row['a_check'];?>"  name="a_check" id="a_check" value="" readonly></input></div>
                                  </div>   
                                  <div id="div_4" class="col-md-2 foo">
                                      <div><input type="text"  class="form-control w3-select form-control-sm" value="<?php echo $row['a_final'];?>"  name="a_final" id="a_final" value="" readonly></input></div>
                                  </div>  
                            </div>     -->
                      <table id="table-fill" class="table table-striped table-bordered" width="100%">
                                <thead    style="background-color:#0071BC">
                                    <tr>
                                      <th>  
                                        <div>
                                            <div style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>*</div>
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
                                            <div   style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>Final</div>
                                        </div>  
                                      </th> 
                                      </tr>
                                  </thead> 
                                  <tbody>   
                                    <tr> 
                                      <td>                                       
                                        <div>
                                            <div><input type="text"  class="center w3-select  w3-border-0 form-control-sm"  value="Plan" disabled></input></div>
                                        </div> 
                                      </td> 
                                        <td>                                         
                                        <div>
                                            <div><input type="text"  class="center w3-select w3-border-0  form-control-sm" name="d_plan" id="d_plan"  value="<?php echo $row['p_plan'];?>" disabled></input></div>
                                        </div>   
                                        </td> 
                                      <td>                                                  
                                        <div>
                                            <div><input type="text"  class="center  w3-select w3-border-0  form-control-sm" name="d_do" id="d_do" value="<?php echo $row['p_do'];?>" disabled></input></div>
                                        </div>    
                                      </td> 
                                      <td>                                                 
                                        <div>
                                            <div><input type="text"  class="center  w3-select w3-border-0  form-control-sm" name="d_check" id="d_check"  value="<?php echo $row['p_check'];?>" disabled></input></div>
                                        </div> 
                                        </td> 
                                        <td>               
                                          <div>
                                              <div><input type="text"  class="center w3-select w3-border-0  form-control-sm" name="d_final" id="d_final" value="<?php echo $row['p_final'];?>"  disabled></input></div>
                                          </div>  
                                        </td>       
                                      </tr>  
                                      <tr>  
                                      <td>                                          
                                        <div>
                                            <div><input type="text"  class="center  w3-select  w3-border-0 form-control-sm"  value="Actual" disabled></input></div>
                                        </div> 
                                        </td> 
                                        <td>                                         
                                        <div>
                                            <div><input type="text"  class="center w3-select  w3-border-0 form-control-sm"  name="a_plan" id="a_plan"  value="<?php echo $row['a_plan'];?>" readonly></input></div>
                                        </div> 
                                        </td> 
                                        <td>                                         
                                        <div>
                                            <div><input type="text"  class="center w3-select   w3-border-0 form-control-sm" name="a_do" id="a_do" value="<?php echo $row['schedule_do'];?>" readonly></input></div>
                                        </div>    
                                        </td> 
                                        <td>                                       
                                        <div>
                                            <div><input type="text"  class="center  w3-select  w3-border-0  form-control-sm" name="a_check" id="a_check" value="<?php echo $row['schedule_action'];?>" readonly></input></div>
                                        </div>  
                                        </td> 
                                        <td>    
                                        <div>
                                            <div><input type="text"  class="center  w3-select  w3-border-0  form-control-sm" name="a_final" id="a_final" value="<?php echo $row['schedule_final'];?>" readonly></input></div>
                                        </div>  
                                        </td> 
                                  </tr>
                                </tbody>
                              </table>  
                          </div>  
                          <div class="col width-6x container-padding">  
                        <small> File Download :
                            <span style="font-size: 3em; color: #0071BC;">
                            <a href="assets/uploads/file/<?php echo $file_dok;?>" title="Download File" id="no-link" download="<?php echo $file_dok;?>" ><i class="fa fa-file"></i> 
                            </a> 
                            </span></small><br>
                            <small>File Name : <?php echo $file_dok;?></small>
                        </div>   
                        <div class="col width-6x container-madding">  
                            <!--   <input type="submit" name="submit" class="btn btn-outline-success border-success"  value="Save"></input>
                              
                              <input type="submit" name="submit" class="btn btn-outline-warning border-warning"  value="Edit"></input>
                              
                              <input type="submit" name="submit" class="btn btn-outline-danger border-danger"  value="Register"></input>-->
                                  <div class="col-12">  
                            <div class="modal-footer">
                            <?php if($_SESSION['login_inov_jabatan']==205 && $_SESSION['login_emp']==$mentor ){ ?> 
                            <?php if($approve_plan2==0) {?>  
                                   
                                  <input type="button"  class="btn btn-outline-success border-success" data-bs-toggle="modal" data-bs-target="#approve-modal"   value="Approve"></input> 
                                 <input type="button"  class="btn btn-outline-danger border-danger" data-bs-toggle="modal" data-bs-target="#feedback-reject"   value="Reject"></input> 
                                   <a class="btn btn-outline-secondary border-secondary"  href="./index_team.php?page=project_progress_list&pages=3">Back</a>
                                   <?php }else{?>   <a class="btn btn-outline-secondary border-secondary"  href="./index_team.php?page=dashboard&pages=3">Back</a>                                   
                                    <?php } ?>  
                                 <?php }else if($_SESSION['login_inov_jabatan']==305 ){ ?> 
                             <?php if($approve_plan==0) {?>   
                                 <input type="button"  class="btn btn-outline-success border-success" data-bs-toggle="modal" data-bs-target="#approve-modal"   value="Approve"></input> 
                                 <input type="button"  class="btn btn-outline-danger border-danger" data-bs-toggle="modal" data-bs-target="#feedback-reject"   value="Reject"></input> 
                                   <a class="btn btn-outline-secondary border-secondary"  href="./index_team.php?page=project_progress_list&pages=3">Back</a>
                                <?php }else{?><a class="btn btn-outline-secondary border-secondary"  href="./index_team.php?page=dashboard&pages=3">Back</a> 
                                 <?php } ?> 
                                 <?php }else if($_SESSION['login_inov_jabatan']==207 && $_SESSION['login_emp']==$manager_id ){?> 
                                  <?php if($approve_plan2==1 ) {?>
                                        <input type="button"  class="btn btn-outline-success border-success" data-bs-toggle="modal" data-bs-target="#approve-modal"   value="Approve"></input> 
                                        <input type="button"  class="btn btn-outline-danger border-danger" data-bs-toggle="modal" data-bs-target="#feedback-reject"   value="Reject"></input> 
                                          <a class="btn btn-outline-secondary border-secondary"  href="./index_team.php?page=project_progress_list&pages=3">Back</a>
                                        <?php }else{ ?><a class="btn btn-outline-secondary border-secondary"  href="./index_team.php?page=dashboard&pages=3">Back</a>  
                              <?php } ?>  
                                  <?php }else{ ?> 
                               <a class="btn btn-outline-secondary border-secondary"  href="./index_team.php?page=dashboard&pages=3">Back</a><!-- -->
                               <?php } ?>
                         </div> 
                      </div>  
                    </div>  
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
      <br>
<div class="modal" class="modal fade" tabindex="-1" id="approve-modal" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content" >
      <!--  <div class="modal-header  w3-teal">
          <h1 class="modal-title fs-5" id="myModalLabel">Approve Plan Project </h1>
        </div>-->
      <div class="report-container">    <br>
        <div class="col-md-12"> 
            <div class="report-header" style="background-color:#78C48FEE">
               <h3 class="recent-Articles">Approve Plan Project</h3>     <b style="font-size:16px;color:#EEEEEE">No Plan: <?php echo $project_plan;?></b>
            </div>       
            <div class="modal-body" style="background-color:#EEEEEE;position:relative;">
                <?php if($_SESSION['login_inov_jabatan']==205  && $_SESSION['login_emp']==$mentor){ ?>     
                     <form class="feedback" action="update_approve_plan2.php" name="feedback" method="POST"   enctype="multipart/form-data"  >   
                       <?php } elseif($_SESSION['login_inov_jabatan']==305){ ?>     
                     <form class="feedback" action="update_approve_plan.php" name="feedback" method="POST"   enctype="multipart/form-data"  >   
                      <?php } elseif($_SESSION['login_inov_jabatan']==207) { ?>    
                     <form class="feedback" action="update_approve_plan3.php" name="feedback" method="POST"   enctype="multipart/form-data"  >    
                   <?php } else {  } ?> 
                          <input type="text" hidden name="project_id" class="form-control w3-select " readonly value="<?php echo isset($project_id) ? $project_id : '' ?>">
                          <input type="text" hidden name="project_plan" class="form-control w3-select " readonly value="<?php echo isset($project_plan) ? $project_plan : '' ?>">
                          <input type="text" hidden name="mentor" class="form-control w3-select " readonly value="<?php echo isset($mentor) ? $mentor : '' ?>">
                         <input type="text" hidden name="manager_id" class="form-control w3-select " readonly value="<?php echo isset($manager_id) ? $manager_id : '' ?>">
                         
                          <span for="" class="input-group">Project Name </span>
                          <input type="text" name="teams_name" class="form-control w3-select " readonly value="<?php echo isset($project_name) ? $project_name : '' ?>">
                              
                          <span for="" class="input-group">Project Leader </span> 
                          <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$leader_id'"); 
                          while($row1= $qry1->fetch_assoc()): ?> 
                          <input type="text" readonly class="form-control w3-select" name="management_name" id="management_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px" >
                          <input type="text" hidden name="leader_id" class="form-control" readonly value="<?php echo isset($row1['management_id']) ? $row1['management_id'] : '' ?>">
                        <?php endwhile; ?>  
                          
                          <span for="" class="input-group">Note</span>			
                          <textarea name="description" class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
                    
                          <div class="modal-footer"> 
                              <div align="right">
                                 <?php if($_SESSION['login_inov_jabatan']==205 && $mentor== $_SESSION['login_emp'] || $_SESSION['login_inov_jabatan']=='207' && $manager_id== $_SESSION['login_emp'] ){ ?>  
                              <button type="submit" class="btn btn-outline-success"   name="submit" >Approve</button> 
                              <?php }else  if($_SESSION['login_inov_jabatan']==305   ){ ?>  
                              <button type="submit" class="btn btn-outline-success"   name="submit" >Approve</button>   
                              <button type="button" class="btn btn-outline-secondary border-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                            <?php } else { ?>
                              <button type="button" class="btn btn-outline-secondary border-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                          <?php  }?>  &nbsp; 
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
      <!--<div class="modal-header modal-header-warning">
        <h1 class="modal-title fs-5" id="myModalLabel">Reject Plan Project </h1>
      </div>-->
      <div class="report-container">    <br>
        <div class="col-md-12"> 
            <div class="report-header" style="background-color:red">
               <h3 class="recent-Articles">Reject Plan Project</h3>     <b style="font-size:16px;color:#EEEEEE">No Plan: <?php echo $project_plan;?></b>
            </div>       
        <div class="modal-body" style="background-color:#EEEEEEEE;position:relative;">
        <?php if($_SESSION['login_inov_jabatan']=='205' ){?>
            <form class="feedback" action="update_plan_reject.php" name="feedback" method="POST"   enctype="multipart/form-data"  >                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
           <?php } else if($_SESSION['login_inov_jabatan']=='207') { ?>
            <form class="feedback" action="update_plan_reject2.php" name="feedback" method="POST"   enctype="multipart/form-data"  >                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
           <?php } else {?> 
            <form>
            <?php } ?>
            <input type="text" hidden name="project_id" class="form-control" readonly value="<?php echo isset($project_id) ? $project_id : '' ?>">
                         <input type="text" hidden name="leader_id" class="form-control" readonly value="<?php echo isset($leader_id) ? $management_id : '' ?>">
                         <input type="text" hidden name="project_plan" class="form-control" readonly value="<?php echo isset($project_plan) ? $project_plan : '' ?>">
                         <input type="text" hidden name="mentor" class="form-control w3-select " readonly value="<?php echo isset($mentor) ? $mentor : '' ?>">
                         <input type="text" hidden name="manager_id" class="form-control w3-select " readonly value="<?php echo isset($manager_id) ? $manager_id : '' ?>">
                        
                         <b><?php echo $project_plan;?></b>
                        <span for="" class="input-group">Project Name </span>
                        <input type="text" name="teams_name" class="form-control" readonly value="<?php echo isset($project_name) ? $project_name : '' ?>">
                            
                        <span for="" class="input-group">Leader Name </span> 
                          <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$leader_id'"); 
                                            while($row1= $qry1->fetch_assoc()): ?> 
                       <input type="text" class="form-control" name="management_name" id="management_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required" readonly>
                         <?php endwhile; ?>   
                        <span for="" class="input-group">Note</span>			
                        <textarea name="desc_reject" class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
                   
                        <div class="modal-footer"> 
                            <div align="right">
                              <div align="right"> <?php if($_SESSION['login_inov_jabatan']==205 || $_SESSION['login_inov_jabatan']==207){ ?>  
                            <button type="submit" class="btn btn-outline-danger border-danger"   name="submit" >Reject</button> 
                            <?php }else  if($_SESSION['login_inov_jabatan']==305   ){ ?>  
                              <button type="submit" class="btn btn-outline-danger"   name="submit" >Reject</button>   
                              <?php } else {}?> 
                            <button type="button" class="btn btn-outline-secondary border-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                        &nbsp; 
                            </div> 									
                        </div> 
            </form>  
        </div>
              <?php 
                  endwhile; 
              ?>
    </div> 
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
$('input[type=checkbox]').change(function(e){
   if ($('input[type=checkbox]:checked').length > 2) {
        $(this).prop('checked', false)
      //  alert("allowed only 2"); 
            Swal.fire({
              type: 'error',
              title: 'Oops...',
              text: 'Allowed only 2 !', 
            }).then(function() { 
                        window.location.href = './index_team.php?page=project_register&pages=7';
                        });
   }
})
</script>

<script> 
$('#project_name').change(function() {
    window.location = "./index_team.php?page=project_plan_sub_edit2&projects=" + $(this).val();
});
</script>
<script> 
</script>
<script>
    $(document).ready(function(){
        $('#example').DataTable();
    });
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
$('#form').trigger("reset");
</script>
<script> 
const inputs = document.querySelectorAll('.form-control input');
const labels = document.querySelectorAll('.form-control label');

labels.forEach(label => {
	label.innerHTML = label.innerText
		.split('')
		.map((letter, idx) => `<span style="
				transition-delay: ${idx * 50}ms
			">${letter}</span>`)
		.join('');
});
</script>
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

<script> 
var now = new Date();

var day = ("0" + now.getDate()).slice(-2);
var month = ("0" + (now.getMonth() + 1)).slice(-2);

var today = now.getFullYear()+"-"+(month)+"-"+(day) ;
/*
$('#x1_when').val(today);
$('#x2_when').val(today);
$('#x3_when').val(today);
$('#x4_when').val(today);
$('#x5_when').val(today); 
$('#a_plan').val(today); 
$('#a_do').val(today); 
$('#a_check').val(today); 
$('#a_final').val(today); */
 
</script> 
<script type="text/javascript"> 
  /*  
    $(document).ready(function(){
    $('#teams_id').change(function(){
        var teams_id = $(this).val();
        $.ajax({
            method: 'POST',
            url: "select_teams.php",
            data: {
                'teams_id' : teams_id
            },
            dataType:'json',
            success: callback = function(data, textStatus, xhr)
            {
                $('#facilitator_id').val(data.facilitator_id);
            }
        });

    });
});*/
</script>

<script>
/*$(document).ready(function(){
   $('#teams_id').change(function(){
   var teams_id = $(this).val();
   var data_String;
    data_String = 'teams_id='+teams_id;
    $.post('select_teams.php',data_String,function(data){
          var data= jQuery.parseJSON(data);
           $('#facilitator_id').val(data.facilitator_id)
       });
   });
 });*/
</script>
<script>
$('.selectmenu').change(function () {
    $('.foo').hide();
    $('#div_' + this.value).css('display', 'table-row');
})
</script>
<script>
    $(document).ready(function() {
    $('.teams_member').select2();
});
</script>
<script>
let slideIndex = 1;
showSlides(slideIndex);

function plusSlides(n) {
  showSlides(slideIndex += n);
}

function currentSlide(n) {
  showSlides(slideIndex = n);
}

function showSlides(n) {
  let i;
  let slides = document.getElementsByClassName("mySlides");
  let dots = document.getElementsByClassName("dot");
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
var now = new Date();
var y = now.getFullYear();
var m = now.getMonth() + 1;
var d = now.getDate();
 
m = m < 10 ? "0" + m : m;
d = d < 10 ? "0" + d : d;
 
document.querySelector("input[type=date]").value = y + "-" + m + "-" + d;

</script> 
<script> 
$(window).scroll(function (event) {
    var windowTop = $(this).scrollTop();        
    if (windowTop >= $("#footer").offset().top) {
        $("div#sometimesfixed").addClass("fixed");
    } else {
        $("div#sometimesfixed").removeClass("fixed");
    }
});
</script> 