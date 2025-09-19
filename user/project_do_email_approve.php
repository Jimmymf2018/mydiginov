<?php 
include 'db_connect.php' ;

$emp_id=$_GET['emp_id'];
$qry = "SELECT * FROM users WHERE  employee_id='$emp_id'";
                    
$result = mysqli_query($conn, $qry);
$jumlah = mysqli_num_rows($result);  
$data =  mysqli_fetch_assoc($result); 
if($jumlah>0){ 
$_SESSION['login_jabatan'] = $data['jabatan']; 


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
    
    .column.side, .column.middle {
        width: 100%;
        height: 90%;
    } 
    .column.middle {
        width: 50%;
        height: 100%;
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
  /*float:left;*/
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
*/
$length = 10;    
$code= substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length);  
?>

 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<script src="../config/js/jquery.dataTables.min.js"></script>
 <script src="../config/js/dataTables.bootstrap.min.js"></script>		
 <link rel="stylesheet" href="../config/css/dataTables.bootstrap.min.css" />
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
                    <img  class="element" src="../assets/img/reshot-illustration-startup-meeting-2B4Z5PCXW3.svg" width="206px" height="244px">
                   </a> </center><br></span>  
                      
                  <?php include 'sidenav.php';?>
                    <br>
          
                  
          </div>  
          <br>
          <div class="column middle"  style="background-color:#E5E5E5;position:relative;">   
            <?php
                    $i = 1;
                    //$stat = array("Pending","Started","On-Progress","On-Hold","Over Due","Done");
                    $where = "";
                    if($_SESSION['login_jabatan'] == 206){
                        $where = " where manager_id = '{$_SESSION['login_id']}' ";
                    }elseif($_SESSION['login_jabatan'] == 3){
                        $where = " where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
                    } 
                    ?>
    
        <div class="slideshow-container "> 
          <div class="mySlides"> 
            <div class="col width-8 container-padding">  
              <div class="row">  
                   <div class="report-container"> <br>
                              <div class="report-header"> 
                                  <h3 class="recent-Articles"> DO SUBMISSION</h3>  
                              </div>   <br>
                   <form id="form"  class="row g-10" action="save_project_plan.php" method="POST"   enctype="multipart/form-data"  >  
                   <input type="text" class="form-control" hidden id="company_id" name="company_id" value="<?php echo $_SESSION['login_company_id'];?>" readonly>
                   <?php     $project= $_GET['projects'];
                             $code= $_GET['code'];
                               	 $qry = "SELECT  *  FROM  project_do a 
                                         LEFT JOIN project_list b ON a.project_id=b.project_id   
                                         LEFT JOIN x_problem_do c ON a.project_id=c.project_id  
                                         WHERE   a.project_id='$project'and a.project_do='$code'"; 
                                 $rs = $conn->query($qry); 
                                 while($row = $rs->fetch_array(MYSQLI_ASSOC)):   
                                   $project_do= $code;              
                                   $project_id= $row['project_id'];             
                                   $leader_id= $row['leader'];              
                                   $teams_id= $row['teams_id'];           
                                   $file_dok= $row['file_dok'];                  
                                   $project_name= $row['project_name'];               
                                   $mentor= $row['mentor'];           
                                   $management_id= $row['manager_id'];    
                                   $x_no   = $row['x_no'];  
                                   $x_problem= $row['x_problem'];  
                                   $x_improvement   = $row['x_improvement'];  
                                   $x_when          = $row['x_when'];         
                                   $approve_do2= $row['approve_do2'];          
                                   $approve_do3= $row['approve_do3'];            
                                   $reject1= $row['reject1'];                   
                                   $reject2= $row['reject2'];           
                      ?>
                      <div class="col-md-12"> 
                        <div class="row">   
                              <div class="col-md-3"> 
                                  <label  style="color:#0071BC">Project ID</label>
                                  <input type="text" class="w3-select" placeholder="Project ID" id="project_id" name="project_id"  value="<?php echo $row['project_id'];?>" style="text-align:center;font-weight: bold;background-color:#D1EAFC;" disabled>
                                  </div> 
                              <div class="col-md-9"> 
                                  <label  style="color:#0071BC">Project name</label>  
                                    <select class="w3-select"  data-placeholder="Select an Project"
                                                name="project_name" id="project_name" disabled>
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
                                            </select>
                                </div> 
                          </div> 
                      </div> 
                      
                    
                      <div class="col-md-12">   
                        <div class="row">
                          <div class="col-md-12"> <br>
                            <label  style="color:#0071BC">Problem Statement</label>
                            <textarea type="text" class="w3-input  w3-select" col="4" style="background-color:#FFFFFF;" id="desc_plan" name="desc_plan" value="<?php echo $row['desc_do'];?>" placeholder="Problem Statement" disabled><?php echo $row['desc_do'];?></textarea>
                          </div>  
                          </div> 
                          
                      <div class="col-md-12">   
                        <div class="row">
                          <div class="col-md-12">  <br>
                              <div class="row g-2">
                                <div class="col-3  col-sm-3">
                                  <div class="p-2 border">
                                    <div class="inputText">KPI</div>
                                    <input type="text" class="w3-select" name="p_kpi" id="p_kpi" value="<?php echo $row['d_kpi'];?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
                                  </div>
                                </div>  
                                <div class="col-3  col-sm-3">
                                  <div class="p-2 border">
                                    <div class="inputText">Unit</div>
                                    <input type="text" class="w3-select" name="p_unit" id="p_unit" value="<?php echo $row['d_unit'];?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
                                  </div>
                                </div>  
                                <div class="col-3  col-sm-3">
                                  <div class="p-2 border">
                                    <div class="inputText">Baseline</div>
                                    <input type="text" class="w3-select" name="p_baseline" id="p_baseline" value="<?php echo $row['d_baseline'];?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
                                  </div>
                                </div>  
                                <div class="col-3  col-sm-3">
                                    <div class="p-2 border">
                                      <div class="inputText">Target</div>
                                      <input type="text" class="w3-select" name="p_target" id="p_target" value="<?php echo $row['d_target'];?>" required="required"  style="background-color:white;margin-bottom:5px" disabled>
                                    </div>
                                </div>  
                              </div>  
                          </div>  
                        </div>  
                         <!--   <div class="inputText">Project Y's</div> 
                            <input type="text" class="form-control  w3-select" name="project_y" id="project_y" value="<?php echo $row['project_y'];?>" required="required"  style="background-color:white;margin-bottom:5px">
                                                    -->    <br>   
                           
               <div class="col-md-12">       
                     <label  style="color:#0071BC"> Potential X's & Improvement Do</label>
                      <table id="table-fill" class="table table-striped table-bordered" width="100%">
                        <thead  style="background-color:#0071BC">
                            <tr>
                              <th>  
                                <div   style="text-align:center;font-weight: bold;color:#FFFFFF;"  value="Xs" disabled>Xs</div>
                              </th> 
                              <th>  
                                <div    style="text-align:center;font-weight:bold;color:#FFFFFF;" value="Problem" disabled>Problem</div>
                              </th>
                              <th>   
                                <div   style="text-align:center;font-weight: bold;color:#FFFFFF;" value="Improvement Do" disabled>Improvement Do</div>
                              </th> 
                              <th>   
                                 <div  style="text-align:center;font-weight: bold;color:#FFFFFF;" value="When" disabled>When</div>
                              </th> 
                            </tr>
                        </thead> 
                        <tbody id="improve">
                          <?php 
                             $qryc = "SELECT  *  FROM  x_problem_do     
                              WHERE  project_id='$project' and project_do='$code'"; 
                              $rsc = $conn->query($qryc); 
                              while($r1w = $rsc->fetch_array(MYSQLI_ASSOC)):    
                            $x_no=$r1w['x_no'];  /**/
                          ?>   
                            <tr> 
                            <td align="center" class="text-danger"  style="text-align:center;width:5em;background-color:#D1EAFC;">  
                              <input type="text"  class=" w3-select" name="x_no"  id="x_no"  value="<?php echo $r1w['x_no'];?>" disabled></input>
                            </td> 
                            <td  style="text-align:center;width:5em;background-color:#FFFFFF;">  
                              <input type="text"  class="w3-select" name="x_problem" id="x_problem" value="<?php echo $r1w['x_problem'];?>" disabled></input>
                            </td> 
                            <td  style="text-align:center;width:5em;background-color:#FFFFFF;"> 
                                <input type="text"  class="w3-select" name="x_improvement" id="x_improvement" value="<?php echo $r1w['x_improvement'];?>" disabled></input>
                            </td> 
                            <td style="text-align:center;width:2em;background-color:#FFFFFF;"> 
                                <input type="date"  class="center  w3-select inDate"  name="x_when" id="x_when" value="<?php echo $r1w['x_when'];?>" disabled></input>
                            </td> 
                           </tr>  
                              <?php   endwhile; ?>
                          </tbody>   
                       </table>  
                        </div>  
                      </div>  
                      <!-- <div class="col-md-12">
                          <br>
                          <a href="assets/uploads/file/<?php echo $file_dok;?>" title="Download File" id="no-link" download="<?php echo $file_dok;?>" >
                              <input type="button" class="btn btn-outline-success" name="download" value="Download File">
                          </a>
                      </div>  -->   
                            <!--  <div class="row"> 
                                    <div id="div_1" class="col-md-2">
                                        <div><input type="text"  class="form-control form-control-sm w3-select"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="" disabled></input></div>
                                    </div>
                                    <div id="div_2" class="col-md-2">
                                        <div><input type="text"  class="form-control form-control-sm w3-select"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Plan" disabled></input></div>
                                    </div>
                                    <div id="div_3" class="col-md-2">
                                        <div><input type="text"  class="form-control form-control-sm w3-select"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Do" disabled></input></div>
                                    </div>
                                    <div id="div_4" class="col-md-2">
                                        <div><input type="text"  class="form-control form-control-sm w3-select"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Check Action" disabled></input></div>
                                    </div>  
                                    <div id="div_5" class="col-md-2">
                                        <div><input type="text"  class="form-control form-control-sm w3-select"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Final" disabled></input></div>
                                    </div>     
                              </div>
                              <div class="row">                                       
                                    <div id="div_4" class="col-md-2">
                                        <div><input type="text"  class="form-control form-control-sm w3-select" style="background-color:#D1EAFC" value="Plan" disabled></input></div>
                                    </div>                                        
                                    <div id="div_4" class="col-md-2">
                                        <div><input type="text"  class="form-control form-control-sm w3-select"  name="p_plan" id="p_plan"  value="<?php echo $row['a_plan'];?>"  value=""></input></div>
                                    </div>                                        
                                    <div id="div_4" class="col-md-2">
                                        <div><input type="text"  class="form-control form-control-sm w3-select"  name="p_do" id="p_do"  value="<?php echo $row['a_do'];?>"  value=""></input></div>
                                    </div>                                        
                                    <div id="div_4" class="col-md-2">
                                        <div><input type="text"  class="form-control form-control-sm w3-select" name="p_check" id="p_check"  value="<?php echo $row['a_check'];?>"  value=""></input></div>
                                    </div>   
                                    <div id="div_4" class="col-md-2">
                                        <div><input type="text"  class="form-control form-control-sm w3-select"  name="p_final" id="p_final" value="<?php echo $row['a_final'];?>"  value=""></input></div>
                                    </div>    
                              </div>  
                                                  
                              <div class="row">                    
                                    <div id="div_4" class="col-md-2">
                                        <div><input type="text"  class="form-control form-control-sm w3-select" style="background-color:#D1EAFC" value="Actual" disabled></input></div>
                                    </div>                                        
                                    <div id="div_4" class="col-md-2">
                                        <div><input type="text"  class="form-control form-control-sm w3-select"  value="<?php echo $schedule_plan;?>"  name="a_plan" id="a_plan"  value=""></input></div>
                                    </div>                                        
                                    <div id="div_4" class="col-md-2">
                                        <div><input type="text"  class="form-control form-control-sm w3-select" value="<?php echo $schedule_do;?>"  name="a_do" id="a_do" value=""></input></div>
                                    </div>                                        
                                    <div id="div_4" class="col-md-2">
                                        <div><input type="text"  class="form-control form-control-sm w3-select" value="<?php echo $schedule_action;?>"  name="a_check" id="a_check" value=""></input></div>
                                    </div>   
                                    <div id="div_4" class="col-md-2">
                                        <div><input type="text"  class="form-control form-control-sm w3-select" value="<?php echo $schedule_final;?>"  name="a_final" id="a_final" value=""></input></div>
                                    </div>  
                              </div> 
                                    -->
                              

                                    <?php 
                                    $qry = "SELECT  *  FROM  schedule_time_do     
                                    WHERE  project_id='$project' and project_do='$code'"; 
                                    $rs = $conn->query($qry); 
                                    while($r1w = $rs->fetch_array(MYSQLI_ASSOC)):    
                                      $schedule_plan=$r1w['schedule_plan'];//isset($r1w['schedule_plan'])?$r1w['schedule_plan']:'';
                                      $schedule_do= $r1w['schedule_do'];//isset($r1w['schedule_do'])?$r1w['schedule_do']:'';
                                      $schedule_action=$r1w['schedule_action'];//isset($r1w['schedule_action'])?$r1w['schedule_action']:'';
                                      $schedule_final=$r1w['schedule_final'];//isset($r1w['schedule_final'])?$r1w['schedule_final']:'';
                            //   echo  $x_no;
                                ?>   
                      <div class="col-md-12"  style="color:#0071BC"> <br>Update Project Schedule
                          <table id="table-fill" class="table table-striped table-bordered" width="100%">
                                <thead style="background-color:#0071BC">
                                    <tr>
                                      <th>  
                                        <div>
                                            <div  style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>*</div>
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
                                            <div style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>Check Action</div>
                                        </div>  
                                      </th> 
                                        <th> 
                                        <div>
                                            <div style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>Final</div>
                                        </div>  
                                      </th> 
                                      </tr>
                                  </thead> 
                                  <tbody>   
                                    <tr> 
                                      <td>                                       
                                        <div>
                                            <div><input type="text"  class=" w3-select center form-control-sm" value="Plan" disabled></input></div>
                                        </div> 
                                      </td> 
                                        <td>                                         
                                        <div>
                                            <div><input type="text"  class="w3-select center form-control-sm" name="d_plan" id="d_plan"  value="<?php echo $schedule_plan;?>" disabled></input></div>
                                        </div>   
                                        </td> 
                                      <td>                                                  
                                        <div>
                                            <div><input type="text"  class="w3-select center form-control-sm" name="d_do" id="d_do" value="<?php echo $schedule_do;?>" disabled></input></div>
                                        </div>    
                                      </td> 
                                      <td>                                                 
                                        <div>
                                            <div><input type="text"  class="w3-select center form-control-sm" name="d_check" id="d_check"  value="<?php echo $schedule_action;?>" disabled></input></div>
                                        </div> 
                                        </td> 
                                        <td>               
                                          <div>
                                              <div><input type="text"  class="w3-select center form-control-sm" name="d_final" id="d_final" value="<?php echo $schedule_final;?>"  disabled></input></div>
                                          </div>  
                                        </td>       
                                      </tr>  
                                      <tr>  
                                      <td>                                          
                                        <div>
                                            <div><input type="text"  class="w3-select center form-control-sm"  value="Actual" disabled></input></div>
                                        </div> 
                                        </td> 
                                        <td>                                         
                                        <div>
                                            <div><input type="date"  class="w3-select center form-control-sm"  name="a_plan" id="a_plan"  value="<?php echo $row['a_plan'];?>"></input></div>
                                        </div> 
                                        </td> 
                                        <td>                                         
                                        <div>
                                            <div><input type="date"  class="w3-select  center form-control-sm" name="a_do" id="a_do" value="<?php echo $row['a_do'];?>"></input></div>
                                        </div>    
                                        </td> 
                                        <td>                                       
                                        <div>
                                            <div><input type="date"  class="w3-select  center form-control-sm" name="a_check" id="a_check" value="<?php echo $row['a_check'];?>"></input></div>
                                        </div>  
                                        </td> 
                                        <td>    
                                        <div>
                                            <div><input type="date"  class="w3-select  center form-control-sm" name="a_final" id="a_final" value="<?php echo $row['a_final'];?>"></input></div>
                                        </div>  
                                        </td> 
                                  </tr>
                                </tbody>
                              </table>  
                              <?php  endwhile; ?>
                              </div>     
                            <div class="col width-6x container-padding">  
                                <small> File Download :
                                <span style="font-size: 3em; color: #0071BC;">
                                <a href="assets/uploads/file/<?php echo $file_dok;?>" title="Download File" id="no-link" download="<?php echo $file_dok;?>" ><i class="fa fa-file"></i> 
                                </a> 
                                </span></small><br>
                                <small>File Name : <?php echo $file_dok;?></small>
                            </div>    
                                <div class="col width-6x container-padding"> 
                             <!--   <input type="submit" name="submit" class="btn btn-outline-success border-success"  value="Save"></input>
                                
                                <input type="submit" name="submit" class="btn btn-outline-warning border-warning"  value="Edit"></input>
                                
                                <input type="submit" name="submit" class="btn btn-outline-danger border-danger"  value="Register"></input>-->
                               
                                <?php if($_SESSION['login_jabatan']=='205' && $_SESSION['login_emp']==$mentor ){ ?>
                               <?php if($approve_do2==0 ) { ?>
                                          <input type="button"  class="btn btn-outline-success border-success" data-bs-toggle="modal" data-bs-target="#approve-modal"   value="Approve"></input> 
                                          <input type="button"  class="btn btn-outline-danger border-danger" data-bs-toggle="modal" data-bs-target="#feedback-reject"   value="Reject"></input> 
                                   <?php }else{}?> 
                                   <?php }else{}?> 
                              <?php if($_SESSION['login_jabatan']=='207' && $_SESSION['login_emp']==$management_id){ ?>
                                  <?php if($approve_do2==1   &&  $approve_do3==0   ) {?>
                                      <input type="button"  class="btn btn-outline-success border-success" data-bs-toggle="modal" data-bs-target="#approve-modal"   value="Approve"></input> 
                                      <input type="button"  class="btn btn-outline-danger border-danger" data-bs-toggle="modal" data-bs-target="#feedback-reject"   value="Reject"></input> 
                                   <?php }else{}?> 
                                   <?php }else{}?> 
                                   <a class="btn btn-outline-secondary border-secondary"  href="./index_team.php?page=dashboard&pages=3"">Back</a>
                                    
                              </div> 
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
      <!--<div class="modal-header  w3-teal">
        <h1 class="modal-title fs-5" id="myModalLabel">Approve Project </h1>
      </div>-->
      <div class="report-container">    <br>
        <div class="col-md-12"> 
            <div class="report-header" style="background-color:#78C48FEE">
               <h3 class="recent-Articles">Approve Do Project</h3>     <b style="font-size:16px;color:#EEEEEE">No Do: <?php echo $project_do;?></b>
            </div>       
        <div class="modal-body" style="background-color:#EEEEEE;position:relative;"> 
              <?php if($_SESSION['login_jabatan']==201){ ?>     
                     <form class="feedback" action="update_approve_do.php" name="feedback" method="POST"   enctype="multipart/form-data"  >   
                <?php } elseif($_SESSION['login_jabatan']==205) { ?>
                    <form class="feedback" action="update_approve_do2.php" name="feedback" method="POST"   enctype="multipart/form-data"  >    
                <?php } elseif($_SESSION['login_jabatan']==207)  { ?>    
                     <form class="feedback" action="update_approve_do3.php" name="feedback" method="POST"   enctype="multipart/form-data"  >    
                <?php }else{} ?>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
                         <input type="text" hidden name="project_do" class="form-control" readonly value="<?php echo isset($project_do) ? $project_do : '' ?>">
                         <b><?php echo $project_do;?></b>
                        <span for="" class="input-group">Project Name </span>
                        <input type="text" name="teams_name" class="form-control" readonly value="<?php echo isset($project_name) ? $project_name : '' ?>">
                            
                        <span for="" class="input-group">Project Leader </span> 
                         <?php $qry1 = $conn->query("SELECT *  FROM employee  WHERE  employee_id='$leader_id'"); 
                        while($row1= $qry1->fetch_assoc()): ?> 
                        <input type="text" class="form-control is-valid" name="management_name" id="management_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px" >
                        <input type="text" hidden name="management_id" class="form-control" readonly value="<?php echo isset($row1['management_id']) ? $row1['management_id'] : '' ?>">
                      <?php endwhile; ?>  
                        
                        <span for="" class="input-group">Note</span>			
                        <textarea name="description" class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
                   
                       <!-- <div class="modal-footer"> 
                            <div align="right">
                            <button type="submit" class="btn btn-outline-success"   name="submit" >Approve</button> 
                            <button type="button" class="btn btn-outline-secondary border-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                        &nbsp; 
                            </div> 									
                        </div> -->

                        <div class="modal-footer"> 
                            <div align="right">
                              <div align="right"> <?php if($_SESSION['login_jabatan']==205 || $_SESSION['login_jabatan']=='207'){ ?>  
                            <button type="submit" class="btn btn-outline-primary border-primary"   name="submit" >Approve</button> 
                            <?php }else{}?> 
                            <button type="button" class="btn btn-outline-secondary border-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                        &nbsp; 
                            </div> 									
                        </div> 
                  </form> 
              </div>
          </div> 
      <?php 
          endwhile; 
      ?>
      </div> 
      </div> 
</div> 
</div> 
</div> 

      <div class="modal" class="modal fade" tabindex="-1" id="feedback-reject" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" >
     <!-- <div class="modal-header modal-header-warning">
        <h1 class="modal-title fs-5" id="myModalLabel">Reject Do Project </h1>
      </div>-->
      <div class="report-container">    <br>
        <div class="col-md-12"> 
            <div class="report-header" style="background-color:#FFB7B7EE">
               <h3 class="recent-Articles">Reject Do Project</h3>     <b style="font-size:16px;color:#EEEEEE">No Do: <?php echo $project_do;?></b>
            </div>      
        <div class="modal-body" style="background-color:#EEEEEEEE;position:relative;">
        <?php if($_SESSION['login_jabatan']=='205' ){?>
            <form class="feedback" action="update_do_reject.php" name="feedback" method="POST"   enctype="multipart/form-data"  >                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
           <?php } else if($_SESSION['login_jabatan']=='207') { ?>
            <form class="feedback" action="update_do_reject2.php" name="feedback" method="POST"   enctype="multipart/form-data"  >                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
           <?php } else {?> 
            <form>
            <?php } ?>
                        <input type="text" hidden name="project_do" class="form-control" readonly value="<?php echo isset($project_do) ? $project_do : '' ?>">
                         <input type="text" hidden name="management_id" class="form-control" readonly value="<?php echo isset($management_id) ? $management_id : '' ?>">
                         <input type="text" hidden name="facilitator_id" class="form-control" readonly value="<?php echo isset($facilitator_id) ? $management_id : '' ?>">
                         <span for="" class="input-group">Project Name </span>
                        <input type="text" name="teams_name" class="form-control" readonly value="<?php echo isset($project_name) ? $project_name : '' ?>">
                            
                        <span for="" class="input-group">Project Leader </span> 
                          <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$leader_id'"); 
                                            while($row1= $qry1->fetch_assoc()): ?> 
                       <input type="text" class="form-control" name="management_name" id="management_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required" readonly>
                         <?php endwhile; ?>   
                        <span for="" class="input-group">Note</span>			
                        <textarea name="desc_reject" class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
                   
                       <!-- <div class="modal-footer"> 
                            <div align="right">
                            <button type="submit" class="btn btn-outline-warning border-warning"   name="submit" >Reject</button> 
                            <button type="button" class="btn btn-outline-secondary border-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                        &nbsp; 
                            </div> 									
                        </div> -->
                        <div class="modal-footer"> 
                            <div align="right">
                              <div align="right"> <?php if($_SESSION['login_jabatan']==205 || $_SESSION['login_jabatan']=='207'){ ?>  
                            <button type="submit" class="btn btn-outline-warning border-warning"   name="submit" >Reject</button> 
                            <?php }else{}?> 
                            <button type="button" class="btn btn-outline-secondary border-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                        &nbsp; 
                            </div> 									
                        </div> 
            </form> 
        </div> 
    </div> 
</div>  <?php 
          } 
      ?>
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