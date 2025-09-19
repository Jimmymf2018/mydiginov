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
 @media screen and (max-width: 600px) {
    .width-6 {
    display: inline-block;
    position: relative;
    transition:0.5s ease-in;
    width: 80%;
    float: left;
    margin-left:60px;
    }
    .width-7 {
    display: inline-block;
    position: relative;
    transition:0.5s ease-in;
    width: 80%;
    float: center;
    margin-left:10px;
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
   
    .width-6 {
    display: inline-block;
    position: relative;
    width: 80%;
    float: left;
    margin-left:60px;
    }
    .width-7 {
    display: inline-block;
    position: relative;
    transition:0.5s ease-in;
    width: 80%;
    float: center;
    margin-left:10px;
    }
  .column.side, .column.middle {
    width: 100%;
    height: 100%; 
   transition:0.5s ease-in;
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
 a {
    text-decoration: none;
    color:black;
 }
 
 .child-card {
       position: absolute;
       top: 50;
       right: 0;
       margin: 10px;
     }
     .img-fluid {
         max-width: 100%; 
         height: auto;
     }
 
  /*
table.dataTable tr.dtrg-group.dtrg-level-0 td {
font-weight: bold;
   font-size: 12px;
 }
 table.dataTable tr.dtrg-group td {
     background-color: #B0C4DE;
 }
 table.dataTable tr.dtrg-group.dtrg-level-1 td:first-child{
     padding-left: 2em;
     font-weight: normal;
   font-size: 12px;
 }
 table.dataTable tr.dtrg-group.dtrg-level-1 td{
     background-color: #F0FFFF;
     padding-top: 0.25em;
     padding-bottom: 0.25em;
 }
 table.dataTable tr.dtrg-group.dtrg-level-2 td:first-child {
     padding-left: 3em;
   font-size: 12px;
     font-weight: normal;
 }
 table.dataTable tr.dtrg-group.dtrg-level-2 td {
     background-color: #FFFFE0;
 }
 table.dataTable.compact tbody tr td.order_id {
     padding-left: 4em;
 }*/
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
  max-width: 1180px; 
 /* margin: 70px auto 0px auto; 
  border-radius: 30px; */
  background-color: #ffffff; 
  box-shadow: 3px 3px 10px rgb(188, 188, 188); 
  padding: 0px 20px 20px 20px;  
   margin-left: 15px;  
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
  font-size: 18px; 
  font-weight: 600; 
  color: white; 
} 
  
.view { 
  height: 35px; 
  width: 90px; 
  border-radius: 8px; 
  background-color:#0071BC; 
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
  background:#0071BC;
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
	top: -25px;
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
<script src="config/js/jquery.dataTables.min.js"></script> 
<script src="config/js/dataTables.bootstrap.min.js"></script> 
<link rel="stylesheet" href="config/css/dataTables.bootstrap.min.css"/> 
<script src="config/js/ajax.js"></script> 
<link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
<link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
<link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet"> 
<script src="https://code.jquery.com/jquery-2.2.4.min.js"></script> 
<section style="padding-bottom: 160px; width: auto; margin: 0 auto;"> 
    <div class="scrollable"> 
        <div class="row" style="background-color:#D1D1D1;"> 
            <div class="column side" style="background-color:#D1D1D1;"> <br> <b><span class="d-flex justify-content-center">Project Execution Plan</span></b> <br> <span class="ms-1 d-none d-sm-inline"><center>
                        <a href=""> <img class="element" src="assets/img/reshot-illustration-startup-meeting-2B4Z5PCXW3.svg" width="206px" height="244px"> </a> 
                    </center><br></span> 
              
            <?php include 'sidenav.php';?><br> 
            </div><br> 
            <div class="column middle"  style="background-color:#E5E5E5">   
             <div class="col">     
             <div class="row ">  
               <div class="report-container"> <br>
              <div class="table-responsive-md">  
                  <div class="col-md-12"> 
                  <div class="report-header"> 
                      <h3 class="recent-Articles">i-Blitz Improvement</h3>  
                  </div>              
                  <?php 
                        $code=$_GET['code'];
                            $qry = $conn->query("SELECT * FROM blitz_improvement  
                            WHERE  code_blitz='$code'  
                            ORDER BY  id ASC");
                            while($row= $qry->fetch_assoc()):  
                                
                            $facilitator_id=  $row['facilitator'];
                            $fea_id=  $row['fea'];
                            $manager_id =  $row['promotor'];
                            $file_dok=  $row['file_dok'];
                            $problem=  $row['problem'];
                            ?>         

                <?php if($_SESSION['login_inov_jabatan']==203){ ?>     
                     <form id="form1" name="form1" class="row g-10" action="update_approve_blitz.php" name="feedback" method="POST"   enctype="multipart/form-data"  >   
                <?php } elseif($_SESSION['login_inov_jabatan']==209) { ?>
                    <form  id="form1" name="form1" class="row g-10" action="update_approve_blitz2.php" name="feedback" method="POST"   enctype="multipart/form-data"  >    
                <?php } elseif($_SESSION['login_inov_jabatan']==207)  { ?>    
                     <form id="form1" name="form1" class="row g-10" action="update_approve_blitz3.php" name="feedback" method="POST"   enctype="multipart/form-data"  >    
                <?php }else{}?>           
                 
                 <input type="hidden" class="form-control"  name="code_blitz" id="code_blitz"  value="<?php echo $row['code_blitz'];?>"></p>
                              
                         <div class="row"> 
                            <div class="col-md-12">          
                                <div class="form-control2"> 
                                    <textarea type="text" class="w3-select" col="1" id="problem" name="problem"   readonly><?php echo  $row['problem'];?></textarea>
                                    <label style="color:#0071BC">Problem</label>
                                </div>   
                            </div>       
                        </div>          
                         <div class="row">                              
                            <div class="col-md-12"> 
                                <div class="form-control2">                                              
                                   <textarea type="text" class="w3-select" col="1" id="improvement" name="improvement"   readonly><?php echo  $row['improvement'];?></textarea>
                                    <label style="color:#0071BC">Improvement</label> 
                                </div>       
                            </div>            
                         </div>   
                          <div class="row">                              
                            <div class="col-md-12"> 
                                <div class="form-control2">                                              
                                   <textarea type="text" class="w3-select" col="1" id="impact" name="impact"   readonly><?php echo  $row['impact'];?></textarea>
                                    <label style="color:#0071BC">Impact</label> 
                                </div>       
                            </div>            
                         </div>       
                          <div class="row">                              
                            <div class="col-md-12"> 
                                <div class="form-control2">                                              
                                   <textarea type="text" class="w3-select" col="1" id="saving_cost" name="saving_cost"   readonly><?php echo  $row['saving_cost'];?></textarea>
                                    <label style="color:#0071BC">Saving Cost / Years </label> 
                                </div>       
                            </div>            
                         </div>    
                    <div class="row"> 
                    <div class="col-md-4">  
                        <div class="form-control"> 
                        <select style="width: 100%" class="w3-select "  data-control="select2" aria-label="Default select example"  name="facilitator_id" id="facilitator_id" required>
                        <option></option>
                        <?php 
                            $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='203'");
                            while($row= $teams->fetch_assoc()):
                            ?>
                        <option
                            class="teams<?php echo $row['employee_id'] ?>"
                            role="<?php echo $row['employee_id']; ?>"
                            value="<?php echo $row['employee_id'] ?>"
                            <?php echo isset($facilitator_id) && in_array($row['employee_id'],explode(',',$facilitator_id)) ? "selected" : '' ?>>
                            <?php echo ucwords($row['employee_name']) ?>
                        </option>
                        <?php endwhile; ?>
                        </select>
                            <label>Facilitator</label> 
                        </div> 
                    </div> 
                    <div class="col-md-4">  
                        <div class="form-control"> 
                        <select style="width: 100%" class=" w3-select " data-control="select2" data-placeholder="Leader" name="fea_id" id="fea_id" required>
                            <option></option>
                            <?php 
                                $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='209'");
                                while($row= $teams->fetch_assoc()):
                                ?>
                            <option
                                class="teams<?php echo $row['employee_id'] ?>"
                                role="<?php echo $row['employee_id']; ?>"
                                value="<?php echo $row['employee_id'] ?>"
                                <?php echo isset($fea_id) && in_array($row['employee_id'],explode(',',$fea_id)) ? "selected" : '' ?>>
                                <?php echo ucwords($row['employee_name']) ?>
                            </option>
                        <?php endwhile; ?>
                        </select>  <label> &nbsp;FEA</label> 
                        </div> 
                    </div> 
                    <div class="col-md-4">   
                    <div class="form-control"> 
                        <select style="width: 100%" class="w3-select " data-control="select2" name="manager_id" id="manager_id" required>
                            <option></option>
                        <?php 
                            $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='207'");
                            while($row= $teams->fetch_assoc()):
                            ?>
                        <option
                            class="teams<?php echo $row['employee_id'] ?>"
                            role="<?php echo $row['employee_id']; ?>"
                            value="<?php echo $row['employee_id'] ?>"
                            <?php echo isset($manager_id) && in_array($row['employee_id'],explode(',',$manager_id)) ? "selected" : '' ?>>
                            <?php echo ucwords($row['employee_name']) ?>
                        </option>
                        <?php endwhile; ?>
                        </select> <label> &nbsp;Promotor</label>
                        </div>  
                    </div> 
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
                        <?php if($_SESSION['login_inov_jabatan']==203 ||$_SESSION['login_inov_jabatan']==209 || $_SESSION['login_inov_jabatan']==207){ ?>     
                                <input type="button"  class="btn btn-outline-success border-success" data-bs-toggle="modal" data-bs-target="#approve-modal"   value="Approve"></input> 
                                <input type="button"  class="btn btn-outline-danger border-danger" data-bs-toggle="modal" data-bs-target="#feedback-reject"   value="Reject"></input> 
                            <?php }else{  } ?>
                                    <!--   <input type="submit" name="submit" class="btn btn-outline-primary" id="submit" value="Update"> 
                                <a href = './index_team.php?page=project_checkaction_sub_edit&projects=<?php echo $project_id;?>&code=<?php echo $code;?>&pages=8'  class="btn btn-outline-warning border-warning" >Edit</a></td>-->
                                <a class="btn btn-outline-secondary border-secondary"  href="./index_team.php?page=project_progress_list&pages=3"">Back</a>
                        
                            </div>        
                        </div>                                         
                    </div>    
    <div class="modal" class="modal fade" tabindex="-1" id="approve-modal" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
    <div class="modal-content" >
     <!-- <div class="modal-header  w3-teal">
        <h1 class="modal-title fs-5" id="myModalLabel">Approve Final Project </h1>
      </div>-->
      <div class="report-container">    <br>
        <div class="col-md-12"> 
            <div class="report-header" style="background-color:#78C48FEE">
               <h3 class="recent-Articles">Approve Blitz Improvement</h3>     <b style="font-size:16px;color:#EEEEEE">No Blitz:   <b><?php echo $code;?></b></b>
            </div> 
        <div class="modal-body" style="background-color:#EEEEEE;position:relative;">
                <?php if($_SESSION['login_inov_jabatan']==203){ ?>     
                     <form class="feedback" action="update_approve_blitz.php" name="feedback" method="POST"   enctype="multipart/form-data"  >   
                <?php } elseif($_SESSION['login_inov_jabatan']==209) { ?>
                    <form class="feedback" action="update_approve_blitz2.php" name="feedback" method="POST"   enctype="multipart/form-data"  >    
                <?php } elseif($_SESSION['login_inov_jabatan']==207)  { ?>    
                     <form class="feedback" action="update_approve_blitz3.php" name="feedback" method="POST"   enctype="multipart/form-data"  >    
                <?php }else{}?>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            
                         <input type="text" hidden name="project_final" class="form-control" readonly value="<?php echo isset($code) ? $code : '' ?>">
                       
                        <span for="" class="input-group">Problem </span>
                        <input type="text" name="teams_name" class="form-control w3-select" readonly value="<?php echo isset($problem) ? $problem : '' ?>">
                            
                       
                        
                        <span for="" class="input-group">Note</span>			
                        <textarea name="description" class="form-control w3-select" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
                   
                        <div class="modal-footer"> 
                            <div align="right">
                            <button type="submit" class="btn btn-outline-success"   name="submit" >Approve</button> 
                            <button type="button" class="btn btn-outline-secondary border-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                        &nbsp; 
                            </div> 									
                        </div> 
                    <?php  endwhile; ?>  
            </form> 
        </div>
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
        <h1 class="modal-title fs-5" id="myModalLabel">Reject Final Project </h1>
      </div>-->
      <div class="report-container">    <br>
        <div class="col-md-12"> 
            <div class="report-header" style="background-color:#FFB7B7EE">
               <h3 class="recent-Articles">Reject Blitz Improvement</h3>     <b style="font-size:16px;color:#EEEEEE">No Blitz: <?php echo $code;?></b>
            </div>      
        <div class="modal-body" style="background-color:#EEEEEEEE;position:relative;">
        <?php if($_SESSION['login_inov_jabatan']=='203' ){?>
            <form class="feedback" action="update_blitz_reject.php" name="feedback" method="POST"   enctype="multipart/form-data"  >                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
           <?php } else if($_SESSION['login_inov_jabatan']=='209') { ?>
            <form class="feedback" action="update_blitz_reject2.php" name="feedback" method="POST"   enctype="multipart/form-data"  >                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
            <?php } else if($_SESSION['login_inov_jabatan']=='207') { ?>
            <form class="feedback" action="update_blitz_reject3.php" name="feedback" method="POST"   enctype="multipart/form-data"  >                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
            <?php } else {?> 
            <form>
            <?php } ?> 
                         <input type="text" hidden name="code" class="form-control" readonly value="<?php echo isset($code) ? $code : '' ?>"> 
                         <span for="" class="input-group">Problem </span>
                        <input type="text" name="teams_name" class="form-control" readonly value="<?php echo isset($problem) ? $problem : '' ?>">
                            
                       
                        <span for="" class="input-group">Note</span>			
                        <textarea name="desc_reject" class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
                   
                        <div class="modal-footer"> 
                            <div align="right">
                            <button type="submit" class="btn btn-outline-warning border-warning"   name="submit" >Reject</button> 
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
<script>
/*	$(document).ready(function() {
	var table = $('#example').DataTable();   
	$("#project_id").on('change', function() { 
		table.column(1).search($(this).val()).draw();
	});   
 $.fn.dataTable.ext.errMode = 'throw';
	});*/
</script> 
<script> 
</script> 
<script>
	/*$(document).ready(function(){
	  var table = $('#example').DataTable( {  
		"drawCallback": function( settings ) { 
		$('[data-toggle="popover"]').popover();  
		},
		});
	});*/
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
 

<script type="text/javascript">
   hargasatuan = document.form1.cost_before.value;
   document.form1.cost_saving.value = hargasatuan;
   jumlah = document.form1.cost_after.value;
   document.form1.cost_saving.value = jumlah;
   function OnChange(value){
     hargasatuan = document.form1.cost_before.value;
     jumlah = document.form1.cost_after.value;
     total = hargasatuan - jumlah;
     document.form1.cost_saving.value = total;
   }
 </script>
 