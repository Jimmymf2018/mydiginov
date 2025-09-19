<?php 
include('db_connect.php');
$pages=22;  
if(isset( $_SESSION['login_inov_emp'])){
$user = $conn->query("SELECT * FROM users where employee_id =".$_SESSION['login_inov_emp']);
 
foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
} 
}
?>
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
   margin-left: -10px;  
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

.form-control input:focus, 
.form-control input:valid {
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
	color:#0071BC;
	transform: translateY(-30px);
}

.form-control select:focus + label span ,
.form-control select:valid + label span{
	color: #0071BC;
	transform: translateY(-30px);
}

.form-control label {
	position: absolute;
	top: 15px;
	left: 0;
}

.form-control label span {
	display: inline-block;
	font-size: 16px;
	min-width: 5px;
	transition: 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
} 
.select2-results .select2-disabled {
    display:none;
}


/*drop */
 

/*the container must be positioned relative:*/
.custom-select {
  position: relative;
  font-family: Arial;
  display: inline-block;
}

.custom-select select {
  display: none; /*hide original SELECT element:*/
}

.select-selected {
  background-color: white;
}

/*style the arrow inside the select element:*/
.select-selected:after {
  position: absolute;
  content: "";
  top: 40px;
  right: 10px;
  width: 0;
  height: 0;
  border: 6px solid transparent;
  border-color: #000 transparent transparent transparent;
}

/*point the arrow upwards when the select box is open (active):*/
.select-selected.select-arrow-active:after {
  border-color: transparent transparent #000 transparent;
  top: 47px;
}

/*style the items (options), including the selected item:*/
.select-items div,.select-selected {
  color: #000000;
  padding: 8px 16px;
  border: 1px solid transparent;
  border-color: transparent transparent rgba(0, 0, 0, 0.1) transparent;
  cursor: pointer;
  user-select: none;
}

/*style items (options):*/
.select-items {
  height: 210px;
  overflow-y: auto;
  position: absolute;
  background-color: #CBDEFA;
  top: 100%;
  left: 0;
  right: 0;
  z-index: 99;
}

/*hide the items when the select box is closed:*/
.select-hide {
  display: none;
}

.select-items div:hover, .same-as-selected {
  background-color: rgba(0, 0, 0, 0.1);
}
/*style the items (options), including the selected item:*/
.select-items div,.select-selected {
  color: #000000;
  padding: 8px 16px;
  border: 1px solid transparent;
  border-color: transparent transparent rgba(0, 0, 0, 0.1) transparent;
  cursor: pointer;
  user-select: none;
}


/* scrollbar width */
.select-items::-webkit-scrollbar {
  width: 15px;
}

/* scrollbar track */
.select-items::-webkit-scrollbar-track {
  background:  #c7e3ff;
  border-radius: 0px 0px 10px 0px;
  -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
}
 
/* scrollbar handle */
.select-items::-webkit-scrollbar-thumb {
  background: #D6E6F7;
  border-radius: 10px; /* optional rounded handle */
  -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
  background-image: -webkit-linear-gradient(45deg,
	                                          rgba(255, 255, 255, .2) 25%,
											  transparent 25%,
											  transparent 50%,
											  rgba(255, 255, 255, .2) 50%,
											  rgba(255, 255, 255, .2) 75%,
											  transparent 75%,
											  transparent);
}

/* scrollbar handle on hover */
.select-items::-webkit-scrollbar-thumb:hover {
  background: #97C6F5;
  background-image: -webkit-linear-gradient(45deg,
	                                          rgba(255, 255, 255, .2) 25%,
											  transparent 25%,
											  transparent 50%,
											  rgba(255, 255, 255, .2) 50%,
											  rgba(255, 255, 255, .2) 75%,
											  transparent 75%,
											  transparent);
}
</style>  
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.2/css/select2.min.css" />
<link rel="stylesheet" type="text/css" href="https://select2.github.io/select2-bootstrap-theme/css/select2-bootstrap.css">

<script src="https://code.jquery.com/jquery-2.2.0.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.2/js/select2.min.js"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    
<section> 
<div class="scroll"   style="height:550px;max-width:100%;overflow:auto;overflow-x: hidden;"> 
      <div class="row" style="background-color:#D1D1D1;">
          <div class="column side" style="background-color:#D1D1D1;">
                   <br>
                   <!---->
                    <b><span class="d-flex justify-content-center">User Registration</span></b> <br> 
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                    <img  class="element shape-fill" src="../assets/img/reshot-illustration-team-planning-P437ZH82JA (1).svg" fill="none" width="206px" height="164px">
                   </a> </center><br></span>  
    
                    <br>
                 </div> 
<div class="column middle"  style="background-color:#E5E5E5;position:relative;"> 
    <div class="slideshow-container ">   
        <div class="mySlides">  
        <form id="form"  class="row g-10" action="user_edit.php" method="POST" id="manage-team" enctype="multipart/form-data"  >  
           <input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
           <?php   
	         $emp_id = $_GET['emp_id'];     
           $qry = $conn->query("SELECT  * FROM  users a 
                                            LEFT JOIN m_dept b ON a.dept=b.dept_id
                                            LEFT JOIN m_jabat c ON a.jabatan=c.jabat_id
                                            LEFT JOIN company d ON a.company_id=d.company_id 
                                            WHERE  a.employee_id ='$emp_id' and  a.company_id='".$_SESSION['login_inov_company_id']."'
                                             ORDER BY a.employee_id ASC");
                    while($row= $qry->fetch_assoc()):                        
                                             $employee=$row['employee_id'];
                                             $jabat_id=$row['jabat_id'];
                                             $dept_id=$row['dept_id'];
                                             $avatar=$row['avatar'];
                                             ?>
			    <div class="col width-8 container-padding">   
                    <div class="row">  
                      <div class="report-container"> <br>
                        <div class="report-header"> 
                            <h3 class="recent-Articles" style="color:white">Profile</h3>  
                        </div>    
              <input type="text" hidden id="company_id"  name="company_id" class="form-control" readonly value="<?php echo isset($_SESSION['login_inov_company_id']) ? $_SESSION['login_inov_company_id'] : '' ?>">
                        <br>
                        <div class="col-md-12"> 
                            <div class="row"> 
                                <div class="table-responsive-md">  
                                <div class="row">
                                    <div class="col-md-6"> 
                                            <label>Employee</label>
                                        <div class="form-control">  
                                        <?php if($_SESSION['login_jabatan']=='208') {?>
                                            <select class="w3-select" name="employee_id" id="employee_id" >
                                                    <?php 
                                                    $teams = $conn->query("SELECT * FROM employee WHERE   employee_id='".$employee."'");
                                                    while($row= $teams->fetch_assoc()):
                                                    ?>
                                                    <option   class="teams<?php echo $row['employee_id'] ?>"  role="<?php echo $row['employee_id']; ?>" value="<?php echo $row['employee_id'] ?>" <?php echo $meta['employee_id'] && in_array($row['employee_id'],explode(',',$meta['employee_id'])) ? "selected" : '' ?>><?php echo ucwords($row['employee_name']) ?></option>
                                                    <?php endwhile; ?>
                                                </select>
                                                <?php }else{ ?>
                                                  <?php 
                                                    $teams = $conn->query("SELECT * FROM employee WHERE   employee_id='".$employee."'");
                                                    while($row= $teams->fetch_assoc()):
                                                    ?>   <input type="text" id="emp_name"  name="emp_name" class="form-control"   value="<?php echo $row['employee_name'] ?>">
                                                 <?php endwhile; ?>
                                                  <?php } ?>
                                        </div>   
                                    </div> 
                                    <div class="col-md-6"> 
                                            <label>NIK</label>
                                         <div class="form-control"> 
                              <?php if($_SESSION['login_jabatan']=='208') {?>
                                           <?php 
                                                    $teams = $conn->query("SELECT * FROM employee WHERE   employee_id='".$employee."'");
                                                    while($row= $teams->fetch_assoc()):
                                                    ?>   <input type="text" id="emp_nik"  name="emp_nik" class="form-control"   value="<?php echo $row['employee_id'] ?>">
                                                 <?php endwhile; ?>
                                            <?php }else{ ?>
                                                  <?php 
                                                    $teams = $conn->query("SELECT * FROM employee WHERE   employee_id='".$employee."'");
                                                    while($row= $teams->fetch_assoc()):
                                                    ?>   <input type="text" id="emp_nik"  name="emp_nik" class="form-control"   value="<?php echo $row['employee_id'] ?>">
                                                 <?php endwhile; ?>
                                                  <?php } ?>
                                        </div>  
                                    </div>
                                    <div class="col-md-6"> 
                                            <label>Email</label>
                                       <div class="form-control"> 
                                         <?php if($_SESSION['login_jabatan']=='208') {?>
                                          <?php 
                                                    $teams = $conn->query("SELECT * FROM employee WHERE   employee_id='".$employee."'");
                                                    while($row= $teams->fetch_assoc()):
                                                    ?>   <input type="text" id="emp_email"  name="emp_email" class="form-control"  value="<?php echo $row['employee_email'] ?>">
                                                 <?php endwhile; ?> 
                                            <?php }else{ ?>
                                              <?php 
                                                    $teams = $conn->query("SELECT * FROM employee WHERE   employee_id='".$employee."'");
                                                    while($row= $teams->fetch_assoc()):
                                                    ?>   <input type="text" id="emp_email"  name="emp_email" class="form-control"  value="<?php echo $row['employee_email'] ?>">
                                                 <?php endwhile; ?>
                                                  <?php } ?>
                                        </div>  
                                    </div>
                                    <div class="col-md-6"> 
                                         <div class="form-control"> 
                                         <?php if($_SESSION['login_jabatan']=='208') {?> 

                                                <select style="width: 100%" class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 1" name="dept_id" id="dept_id">
                                                    <option></option>
                                                    <?php 
                                                        $teams = $conn->query("SELECT * FROM m_dept WHERE dept_company='".$_SESSION['login_inov_company_id']."' ");
                                                        while($row= $teams->fetch_assoc()):
                                                        ?>
                                                    <option
                                                        class="teams<?php echo $row['dept_id'] ?>"
                                                        role="<?php echo $row['dept_id']; ?>"
                                                        value="<?php echo $row['dept_id'] ?>"
                                                        <?php echo isset($dept_id) && in_array($row['dept_id'],explode(',',$dept_id)) ? "selected" : '' ?>>
                                                        <?php echo ucwords($row['dept_name']) ?>
                                                    </option>
                                                    <?php endwhile; ?>
                                                </select> 
                                                
                                                <?php }else{ ?>
                                                  <select class="w3-select" name="dept_id" id="dept_id" >
                                                    <?php 
                                                    $teams = $conn->query("SELECT * FROM employee a left join m_dept b on a.employee_dept=b.dept_id GROUP BY b.dept_id ");
                                                    while($row= $teams->fetch_assoc()):
                                                    ?>
                                                    <option   class="teams<?php echo $row['dept_id'] ?>"  role="<?php echo $row['dept_id']; ?>" value="<?php echo $row['dept_id'] ?>" <?php echo $meta['dept'] && in_array($row['dept_id'],explode(',',$meta['dept'])) ? "selected" : '' ?>><?php echo ucwords($row['dept_name']) ?></option>
                                                    <?php endwhile; ?>
                                                </select>
                                                  <?php } ?>
                                            <label>Departement</label>
                                        </div>  
                                    </div>   
                                    <div class="col-md-6"> 
                                        <div class="form-control"> 
                                         <?php if($_SESSION['login_jabatan']=='208') {?> 
                                                
                                                <select style="width: 100%" class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 1"  name="jabat_id" id="jabat_id">
                                                    <option></option>
                                                    <?php 
                                                        $teams = $conn->query("SELECT * FROM m_jabat ");
                                                        while($row= $teams->fetch_assoc()):
                                                        ?>
                                                    <option
                                                        class="teams<?php echo $row['jabat_id'] ?>"
                                                        role="<?php echo $row['jabat_id']; ?>"
                                                        value="<?php echo $row['jabat_id'] ?>"
                                                        <?php echo isset($jabat_id) && in_array($row['jabat_id'],explode(',',$jabat_id)) ? "selected" : '' ?>>
                                                        <?php echo ucwords($row['jabat_name']) ?>
                                                    </option>
                                                    <?php endwhile; ?>
                                                </select> 
                                                
                                                <?php }else{ ?>
                                                  <select class="w3-select" name="jabat_id" id="jabat_id" >
                                                    <?php 
                                                    $teams = $conn->query("SELECT b.jabat_name FROM users a left join m_jabat b on a.jabatan=b.jabat_id WHERE   a.employee_id='".$employee."'");
                                                    while($row= $teams->fetch_assoc()):
                                                    ?>
                                                    <option   class="teams<?php echo $jabat_id ?>"  role="<?php echo $jabat_id; ?>" value="<?php echo $jabat_id ?>" <?php echo $meta['jabatan'] && in_array($jabat_id,explode(',',$meta['jabatan'])) ? "selected" : '' ?>><?php echo ucwords($row['jabat_name']) ?></option>
                                                    <?php endwhile; ?>
                                                </select>  
                                                  <?php } ?>
                                            <label>Level</label>
                                        </div>  
                                    </div>   
                                    <div class="col-md-6"> 
                                        <div class="form-control"> 
                                            <input type="password" name="password" id="password" class="form-control" value="" autocomplete="off">
                                            <i>Leave this blank if you dont want to change the password.</i> 
                                            <label>Password</label>    
                                          </div> 
                                    </div>
                                </div>
                            </div> 
                            <div class="col-md-6"> 
                                <div class="input-group-prepend"> 
                                        <div class="inputText">Foto</div>
                                        <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="customFile" name="img" onchange="displayImg(this,$(this))">
                                        <label class="custom-file-label" for="customFile"></label>
                                    </div>
                                </div> 
                                </div> 
                            <div class="form-group d-flex justify-content-center">
                              <?php if(empty($meta['avatar'])) {?>
                                <img src="assets/uploads/no-image-available.png" alt=""   id="cimg"  class="grid_image img-responsive imgx" style="display: inline-block;"> 
                                <?php }else{?>
                                  <img src="<?php echo $avatar ? 'assets/uploads/user/'.$avatar :'' ?>" alt="" id="cimg" class="img-fluid img-thumbnail">
                                 <?php } ?>
                            </div>   
                        </div> 
                                                        <small><i>Image capacity is less than 300Kb</i></small>
                        <div align="right">
                            <div class="col-md-6"> 
                              <?php if($_SESSION['login_jabatan']=='306') {?>
                                 <a href="./index_team.php?page=upload_excel_aksi"  class="btn btn-outline-primary border-primary" >IMPORT DATA</a> 
                                 <?php } ?>
                              <?php if($_SESSION['login_jabatan']=='306') {?>
                                 <input type="submit" name="submit" class="btn btn-outline-success border-success"  value="Save"></input>
                                 <?php } ?>
                                 
                                 <a href="./index_team.php?page=user_list_view" ><input type="submit" name="submit" class="btn btn-outline-success border-secondary"  value="Back"></input></a>
                             </div> 
                        </div> 
                    </div> 
                </div>
           <?php endwhile; ?> 
			</div>   
	   </form>    
	 </div> 
	</div>
</div></div></div></div>
</section> 
<style>
	img#cimg{
		height: 25vh;
		width: 25vh;
		object-fit: cover;
		/*border-radius: 100% 100%;*/
	}
</style>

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
	function displayImg(input,_this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cimg').attr('src', e.target.result);
	        }

	        reader.readAsDataURL(input.files[0]);
	    }
	}
	$('#manage-user').submit(function(e){
		e.preventDefault();
		start_load()
		$.ajax({
			url:'ajax.php?action=update_user',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp ==1){
					alert_toast("Data successfully saved",'success')
					setTimeout(function(){
						location.reload()
					},1500)
				}else{
					$('#msg').html('<div class="alert alert-danger">Username already exist</div>')
					end_load()
				}
			}
		})
	})

</script>