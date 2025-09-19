<?php 
include 'db_connect.php' ;
 $pages=8; ?>  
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
  
.container-padding { 
  padding: 1rem 2%;
  margin-left:60px;
  transition:0.5s ease-in;
  position: center;
} 

.container-padding_team {
  padding: 1em 2%;
  margin-left:-10px;
  transition:0.5s ease-in;
  position: center;
}
.container-madding_team { 
  display: inline-block;
  position: center;
  padding: 0.2em 1%;
  transition:0.5s ease-in;
  margin-top:25px; 
  margin-right:50px;
}

.grid_image_team {
  width:98%;
  height:90%;
  object-fit:cover;
  transition:0.5s ease-in;
  margin-top:10px; 
  margin-right: 0px; 
  left:-20px;
  top: -Xpx;
  z-index: 99;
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
    .grid_image {
    width:70%;
    height:70%;
    object-fit:fill;
    transition:0.5s ease-in;
    margin-top:5px;  
    }
 
    .container-madding { 
     padding: 1em 1%;
     margin-top:-65px;
    transition:0.5s ease-in;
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
    .grid_image {
    width:60%;
    height:60%;
    object-fit:cover;
    transition:0.5s ease-in;
    margin-top:5px; 
    margin-left:90px; 
    }
  .column.side, .column.middle {
    width: 100%;
    height: 100%; 
   transition:0.5s ease-in;
  } 
   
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
      transition:0.5s ease-in;
    }
    .img-fluid {
        max-width: 100%; 
        height: auto;
        transition:0.5s ease-in;
    }
 

::-webkit-input-placeholder {
   color:   green;
   opacity:  1;
   font-style: italic;
}
:-moz-placeholder {
   color:   green;
   opacity:  1;
   font-style: italic;  
}
::-moz-placeholder {
   color:    green;
   opacity:  1;
   font-style: italic;  
}
:-ms-input-placeholder {  
   color:    green;
   opacity:  1;
   font-style: italic; 
}
 
input[type=text] {
  width: 100%;
  padding: 9px 20px;
  border: none; 
}

ol {
  list-style: none;
}
li:before {
  content: attr(data-number);
  float: left;
  width: 16px;
  display: inline-block;
}
.box {
  width: 320px;
  height: 50px;
  padding: 10px;
  border: 10px red;
  margin: 0;
}
 
</style>
<style>  
.form-control {
    border-radius: 5;
    box-shadow: none;
    border-color: #d2d6de
}
.form-unit .select2-container, .form-unit .select2-selection {
    width: 100% !important;
}
.select2-hidden-accessible {
    border: 0 !important;
    clip: rect(0 0 0 0) !important;
    height: 1px !important;
    margin: -1px !important;
    overflow: hidden !important;
    padding: 0 !important;
    position: absolute !important;
    width: 1px !important
} 

.select2-container--default .select2-selection--single,
.select2-selection .select2-selection--single {
    border: 0px solid #d2d6de;
    border-radius: 0;
    padding: 6px 12px;
    height: 34px
}

.select2-container--default .select2-selection--single {
    background-color: #fff;
    border: 0px solid #aaa;
    border-radius: 4px
}

.select2-container .select2-selection--single {
    box-sizing: border-box;
    cursor: pointer;
    display: block;
    height: 28px;
    user-select: none;
    -webkit-user-select: none
}

.select2-container .select2-selection--single .select2-selection__rendered {
    padding-right: 10px
}

.select2-container .select2-selection--single .select2-selection__rendered {
    padding-left: 0;
    padding-right: 0;
    height: auto;
    margin-top: -3px
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #444;
    line-height: 28px
}

.select2-container--default .select2-selection--single,
.select2-selection .select2-selection--single {
    border: 0px solid #d2d6de;
    border-radius: 0 !important;
    padding: 6px 12px;
    height: 40px !important
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 26px;
    position: absolute;
    top: 6px !important;
    right: 1px;
    width: 22px
} 
.imgx{
    height:270px;
    width: 400px;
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
  max-width: 1235px; 
 /* margin: 70px auto 0px auto; 
  border-radius: 30px; */
  background-color: #ffffff; 
  box-shadow: 3px 3px 10px rgb(188, 188, 188); 
  padding: 0px 20px 20px 20px;  
   margin-left:  15px;  
   margin-right: -15px;  
  /*transition: transform 0.3 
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
<style>     
</style>  
 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
 <section > 
    <div class="scroll" style="height:500px;max-width:100%;overflow:auto;overflow-x: hidden;">
        <div class="row" style="background-color:#D1D1D1;">
                 <div class="column side" style="background-color:#D1D1D1;">
                   <br>
                    <?php if($_SESSION['login_jabatan'] == 203 && $_SESSION['login_jabatan'] == 207):  ?> 
                    <b><span class="d-flex justify-content-center">Team Register</span></b> <br>
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                    <img  class="element" src="assets/img/Icon_Team.svg" width="206px" height="134px">
                   </a> </center><br></span>
                  <?php endif; ?>
                     
                    <a href="./index_team.php?page=team_home&pages=7" class="d-flex justify-content-center">
                    <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </svg></span>&nbsp;<span class="d-flex">Team Registered</span>
                    </a>  
                 </div> 
                    <div class="column middle"  style="background-color:#E5E5E5;">   
                    <?php 
                    $i = 1;
                    $where = "";
                    $teams = $_GET['teams'];
                    if($_SESSION['login_jabatan'] == 206){
                        $where = " where manager_id = '{$_SESSION['login_id']}' ";
                    }elseif($_SESSION['login_jabatan'] == 3){
                        $where = " where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
                    } 
                    $tgl=date('Y-m-d');
                    $qry = $conn->query("SELECT a.teams_id,a.teams_name,b.dept_name,a.management_id,a.slogan_teams,e.company_id,b.dept_id,e.company_sub_name,a.facilitator_id,a.secretary_id,
                                    a.file_image,a.leader_id,a.slogan_teams,a.emp1,a.emp2,a.emp3,a.emp4,a.emp5,a.emp6,a.emp7,a.emp8,a.emp9,a.emp10,e.company_name
                                    ,a.approve1,a.date_approve1,a.description1,a.date_approve2,a.description2,a.date_created
                                    FROM team_list a 
                                    LEFT JOIN employee d ON a.facilitator_id=d.employee_id OR a.secretary_id=d.employee_id oR a.leader_id=d.employee_id
                                    left join m_dept b ON a.dept_id=b.dept_id   
                                    LEFT JOIN company e ON e.company_id=a.company_id  
                                    LEFT JOIN teams_sheet f ON f.teams_id=a.teams_id  
                                    WHERE  a.teams_id=trim('$teams')
                                    GROUP BY f.teams_id,a.teams_id");
                    while($row= $qry->fetch_assoc()):  
                    $leader_id=  $row['leader_id']; 
                    $dept_id=  $row['dept_id'];
                    $dept_name=  $row['dept_name'];
                    $facilitator_id=  $row['facilitator_id'];
                    $secretary_id=  $row['secretary_id'];
                    $teams_id=  $row['teams_id'];
                    $teams_name=  $row['teams_name'];
                    $company_name=  $row['company_name'];
                    $file_dok=  $row['file_image'];
                    $slogan_teams=  $row['slogan_teams'];
                    $date_created=$row['date_created'];
                    $company_id=$row['company_id'];
                    $management_id=$row['management_id'];
                    $emp1=$row['emp1'];
                    $emp2=$row['emp2'];
                    $emp3=$row['emp3'];
                    $emp4=$row['emp4'];
                    $emp5=$row['emp5'];
                    $emp6=$row['emp6'];
                    $emp7=$row['emp7'];
                    $emp8=$row['emp8'];
                    $emp9=$row['emp9'];
                    $emp10=$row['emp10'];
                    $approve1=$row['approve1'];

                    $date1=date_create($row['date_created']); 
                    $approve1=$row['approve1'];
                    $date_approve1=$row['date_approve1'];
                    $description1=  $row['description1'];
                    $date_approve2=$row['date_approve2'];
                    $description2=  $row['description2'];
 
                    ?>       
    <div class="slideshow-container "> 
        <div class="mySlides">  
            <form id="form"  class="row" action="save_teams.php" method="POST" id="manage-team" enctype="multipart/form-data"  >  
               <div class="col width-7 container-paddingx">   
                 <div class="col-md-12">   
                    <div class="row">   
                                 <div class="report-container"> <br>
                  <div class="table-responsive-md">  
                      <div class="col-md-12"> 
                      <div class="report-header"> 
                          <h3 class="recent-Articles">Register Team Form</h3>  
                      </div>     <br>
                            <div class="row">  
                                <div class="col-md-4"> 
                                    <div class="inputBox"> 
                                        <div class="inputText" style="color:#0071BC">Team name</div>
                                        <input type="text" class="w3-select" name="teams_name" value="<?php echo $teams_name; ?>" placeholder="Teams Name"  class="input" disabled>
                                    </div>   
                                </div>
                                <div class="col-md-2"> 
                                    <div class="inputBox"> 
                                        <div class="inputText" style="color:#0071BC">Date</div>
                                        <input type="date" class=" w3-select" value="<?php echo date_format($date1,"Y-m-d"); ?>"  name="slogan_teams" placeholder="Slogan Teams"  class="input" disabled>
                                    </div>  
                                </div>
                                <div class="col-md-3">
                                    <div class="inputBox"> 
                                        <div class="inputText" style="color:#0071BC">Company</div>
                                            <select class="w3-select" data-control="select2" aria-label="Default select example"   name="company_id" id="company_id" disabled>
                                                <option></option>
                                                <?php 
                                                    $teams = $conn->query("SELECT * FROM company ");
                                                    while($row= $teams->fetch_assoc()):
                                                    ?>
                                                <option
                                                    class="teams<?php echo $row['company_id'] ?>"
                                                    role="<?php echo $row['company_id']; ?>"
                                                    value="<?php echo $row['company_id'] ?>"
                                                    <?php echo isset($company_id) && in_array($row['company_id'],explode(',',$company_id)) ? "selected" : '' ?>>
                                                    <?php echo ucwords($row['company_sub_name']) ?>
                                                </option>
                                                <?php endwhile; ?>
                                            </select>
                                    </div>
                                </div> 
                                <div class="col-md-3">
                                    <div class="inputBox">
                                        <div class="inputText" style="color:#0071BC">Department</div> 
                                            <select class="w3-select" data-control="select2" data-placeholder="Select an Leader" name="dept_id" id="dept_id" disabled>
                                                <option></option>
                                                <?php 
                                                    $teams1 = $conn->query("SELECT * FROM m_dept ");
                                                    while($row1= $teams1->fetch_assoc()):
                                                    ?>
                                                <option
                                                    class="teams<?php echo $row1['dept_id'] ?>"
                                                    role="<?php echo $row1['dept_id']; ?>"
                                                    value="<?php echo $row1['dept_id'] ?>"
                                                    <?php echo isset($dept_id) && in_array($row1['dept_id'],explode(',',$dept_id)) ? "selected" : '' ?>>
                                                    <?php echo ucwords($row1['dept_name']) ?>
                                                </option>
                                            <?php endwhile; ?>
                                            </select> 
                                        </div>
                                </div>  
                            </div>  
                        <br>
                            <div class="row">  
                                <div class="col-md-12"> 
                                    <div class="inputBox"> 
                                        <div class="inputText" style="color:#0071BC">Teams Slogan </div>
                                        <input type="text" class="w3-select" value="<?php echo $slogan_teams; ?>"  name="slogan_teams" placeholder="Slogan Teams"  class="input" disabled>
                                    </div>  
                                </div>  
                            </div>   
                      </div> 
                    <br>
                    <div class="col-md-12"> 
                        <div class="row"> 
                            <div class="row"> 
                                <div class="col-md-3">
                                    <div class="inputBox">
                                        <div class="inputText" style="color:#0071BC">Secretary</div>
                                            <select class="w3-select" data-control="select2" data-placeholder="Select an Secretary"  name="secretary_id" id="secretary_id" disabled>
                                                <option></option>
                                                <?php 
                                                    $teams = $conn->query("SELECT * FROM employee ");
                                                    while($row= $teams->fetch_assoc()):
                                                    ?>
                                                <option
                                                    class="teams<?php echo $row['employee_id'] ?>"
                                                    role="<?php echo $row['employee_id']; ?>"
                                                    value="<?php echo $row['employee_id'] ?>"
                                                    <?php echo isset($secretary_id) && in_array($row['employee_id'],explode(',',$secretary_id)) ? "selected" : '' ?>>
                                                    <?php echo ucwords($row['employee_name']) ?>
                                                </option>
                                                <?php endwhile; ?>
                                            </select>
                                    </div>
                                </div> 
                                <div class="col-md-3">
                                    <div class="inputBox">
                                        <div class="inputText" style="color:#0071BC">Leader</div>
                                            <select class="w3-select" data-control="select2" data-placeholder="Select an Leader" name="leader_id" id="leader_id" disabled>
                                                <option></option>
                                                <?php 
                                                    $teams = $conn->query("SELECT * FROM employee ");
                                                    while($row= $teams->fetch_assoc()):
                                                    ?>
                                                <option
                                                    class="teams<?php echo $row['employee_id'] ?>"
                                                    role="<?php echo $row['employee_id']; ?>"
                                                    value="<?php echo $row['employee_id'] ?>"
                                                    <?php echo isset($leader_id) && in_array($row['employee_id'],explode(',',$leader_id)) ? "selected" : '' ?>>
                                                    <?php echo ucwords($row['employee_name']) ?>
                                                </option>
                                                <?php endwhile; ?>
                                            </select> 
                                    </div>
                                </div>  
                                <div class="col-md-3">
                                    <div class="inputBox">
                                        <div class="inputText" style="color:#0071BC">Facilitator</div>
                                        <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Facilitator" name="facilitator_id" id="facilitator_id" disabled>
                                            <option></option>
                                            <?php 
                                                $teams = $conn->query("SELECT * FROM employee ");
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
                                    </div>
                                </div>  
                                <div class="col-md-3">
                                    <div class="inputBox">
                                        <div class="inputText" style="color:#0071BC">Promotor</div>
                                            <select class="w3-select"  data-placeholder="Select an Manager"name="management_id" id="management_id" disabled>
                                                <option></option>
                                                <?php 
                                                    $teams = $conn->query("SELECT * FROM management");
                                                    while($row= $teams->fetch_assoc()):
                                                    ?>
                                                <option
                                                    class="teams<?php echo $row['management_id'] ?>"
                                                    role="<?php echo $row['management_id']; ?>"
                                                    value="<?php echo $row['management_id'] ?>"
                                                    <?php echo isset($management_id) && in_array($row['management_id'],explode(',',$management_id)) ? "selected" : '' ?>>
                                                    <?php echo ucwords($row['management_name']) ?>
                                                </option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                </div>  
                            </div> 
                        </div> 
                            <div class="row"> 
                            <div class="row"> 
                                <div class="col width-6 container-padding_team" >   
                                    <div class="inputText" style="color:#0071BC">Members</div>
                                        <div class="col-md-8">
                                        <img src="assets/uploads/tim/<?php echo $file_dok; ?>" alt=""   id="cimg" width="500px" height="300px" >
                                        <!--<input type="file" class="form-control" id="customFile" name="img" width="350px" height="200px"  onchange="displayImg(this,$(this))"/>-->
                                        </div>  
                                    </div>     
                                    <div class="col-md-6 container-madding_team">   
                                        <div class="p-2">
                                            <div class="row"> 
                                                
                                            <div class="col-md-6">  
                                                    <ol id="ticketNoteList">
                                                    <li><!--
                                                        <?php   $teams = $conn->query("SELECT a.employee_name FROM employee a 
                                                                                       LEFT JOIN teams_sheet b  ON a.employee_id=b.emp 
                                                                                       WHERE a.employee_jabat='204' and b.level_emp='5' and b.company_id='".$_SESSION['login_company_id']."' ");
                                                                        while($row= $teams->fetch_assoc()):
                                                                         // $empx=$row['emp']; 

                                                                        foreach($row as $key=>$un){  
                                                                            ?>
                                                              <input  class="w3-select w3-border"  type="text"   name="emp" value="<?php echo $row[$key];?>" />
                                                                <?php } endwhile; ?>-->

                                                            <div style="height:265px;width:520px;border:1px solid #ccc;font:16px/26px;overflow:auto;">
                                                            <?php                
                                                                    $i=1;
                                                                    $sql = "SELECT * FROM employee a 
                                                                    LEFT outer JOIN teams_sheet b  ON a.employee_id=b.emp 
                                                                    WHERE  b.company_id='".$_SESSION['login_company_id']."' "; 
                                                                        $result = mysqli_query($conn, $sql);
                                                                        $jumlah = mysqli_num_rows($result); 
                                                                        while($row= $result->fetch_assoc()):
                                                                    $employee_id= $row['employee_name'];
                                                                    $level_emp= $row['level_emp']; 
                                                                    $employee_jabat= $row['employee_jabat']; 
                                                                ?> 
                                                                <?php if($employee_jabat=='204' && $level_emp=='5'){  ?>
                                                                        <input  class="btn-xl" type="checkbox" id="chk<?php echo $row['employee_id'];?>" name="emplist[]" value="<?php echo $row['employee_id'];?>" checked disabled/>
                                                                        <label class="btn btn-outline-default rounded-0 btn-md" for="chk<?php echo $row['employee_id'];?>"><?php echo $row['employee_name']; ?></label>
                                                                        <?php  }else  if( $level_emp<>'5') { ?>
                                                                   
                                                                        <input  class="btn-xl" type="checkbox" id="chk<?php echo $row['employee_id'];?>" name="emplist[]" value="<?php echo $row['employee_id'];?>" disabled/>
                                                                         <label class="btn btn-outline-default rounded-0 btn-md" for="chk<?php echo $row['employee_id'];?>"><?php echo $row['employee_name']; ?></label>
                                                                        <?php } else{} ?>    
                                                                <?php    endwhile;   ?> 
                                                                </div>
                                                                
                                                        </li>

                                                    </ol> 
                                                </div>
                                         <!--   <div class="col-md-6">  
                                                <ol id="ticketNoteList">
                                                    <li>
                                                    <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 1" name="emp1" id="emp1" disabled>
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                            while($row= $teams->fetch_assoc()):
                                                            ?>
                                                        <option
                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                            role="<?php echo $row['employee_id']; ?>"
                                                            value="<?php echo $row['employee_id'] ?>"
                                                            <?php echo isset($emp1) && in_array($row['employee_id'],explode(',',$emp1)) ? "selected" : '' ?>>
                                                            <?php echo ucwords($row['employee_name']) ?>
                                                        </option>
                                                        <?php endwhile; ?>
                                                    </select>
                                                </li>
                                            </ol> 
                                        </div>
                                        <div class="col-md-6">  
                                            <ol id="ticketNoteList">
                                                <li>
                                                    <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 2" name="emp2" id="emp2" disabled>
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                            while($row= $teams->fetch_assoc()):
                                                            ?>
                                                        <option
                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                            role="<?php echo $row['employee_id']; ?>"
                                                            value="<?php echo $row['employee_id'] ?>"
                                                            <?php echo isset($emp2) && in_array($row['employee_id'],explode(',',$emp2)) ? "selected" : '' ?>>
                                                            <?php echo ucwords($row['employee_name']) ?>
                                                        </option>
                                                        <?php endwhile; ?>
                                                    </select>
                                                </li>
                                            </ol>  
                                        </div>  
                                        </div>  
                                        <div class="row"> 
                                        <div class="col-md-6"> 
                                            <ol id="ticketNoteList">
                                            <li> 
                                                    <select class="w3-select" aria-label="Default select example"  data-placeholder="Select an Member 3" name="emp3" id="emp3" disabled>
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                            while($row= $teams->fetch_assoc()):
                                                            ?>
                                                        <option
                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                            role="<?php echo $row['employee_id']; ?>"
                                                            value="<?php echo $row['employee_id'] ?>"
                                                            <?php echo isset($emp3) && in_array($row['employee_id'],explode(',',$emp3)) ? "selected" : '' ?>>
                                                            <?php echo ucwords($row['employee_name']) ?>
                                                        </option>
                                                        <?php endwhile; ?>
                                                    </select>
                                            </li>
                                            </ol>
                                        </div>
                                        <div class="col-md-6"> 
                                            <ol id="ticketNoteList">
                                                <li> 
                                                    <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 4"  name="emp4" id="emp4" disabled>
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                            while($row= $teams->fetch_assoc()):
                                                            ?>
                                                        <option
                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                            role="<?php echo $row['employee_id']; ?>"
                                                            value="<?php echo $row['employee_id'] ?>"
                                                            <?php echo isset($emp4) && in_array($row['employee_id'],explode(',',$emp4)) ? "selected" : '' ?>>
                                                            <?php echo ucwords($row['employee_name']) ?>
                                                        </option>
                                                        <?php endwhile; ?>
                                                    </select> 
                                                </li>
                                            </ol> 
                                        </div> 
                                        </div>  
                                        <div class="row"> 
                                        <div class="col-md-6"> 
                                            <ol id="ticketNoteList">
                                                <li> 
                                                    <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 5"  name="emp5" id="emp5" disabled>
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                            while($row= $teams->fetch_assoc()):
                                                            ?>
                                                        <option
                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                            role="<?php echo $row['employee_id']; ?>"
                                                            value="<?php echo $row['employee_id'] ?>"
                                                            <?php echo isset($emp5) && in_array($row['employee_id'],explode(',',$emp5)) ? "selected" : '' ?>>
                                                            <?php echo ucwords($row['employee_name']) ?>
                                                        </option>
                                                        <?php endwhile; ?>
                                                    </select> 
                                                </li>
                                            </ol> 
                                        </div>  
                                        <div class="col-md-6"> 
                                            <ol id="ticketNoteList">
                                            <li> 
                                            <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 6" name="emp6" id="emp6" disabled>
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                            while($row= $teams->fetch_assoc()):
                                                            ?>
                                                        <option
                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                            role="<?php echo $row['employee_id']; ?>"
                                                            value="<?php echo $row['employee_id'] ?>"
                                                            <?php echo isset($emp6) && in_array($row['employee_id'],explode(',',$emp6)) ? "selected" : '' ?>>
                                                            <?php echo ucwords($row['employee_name']) ?>
                                                        </option>
                                                        <?php endwhile; ?>
                                                    </select> 
                                            </li>
                                            </ol>
                                        </div>
                                        </div>  
                                        <div class="row"> 
                                        <div class="col-md-6"> 
                                            <ol id="ticketNoteList">
                                                <li> 
                                                    <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 7"  name="emp7" id="emp7" disabled>
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                            while($row= $teams->fetch_assoc()):
                                                            ?>
                                                        <option
                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                            role="<?php echo $row['employee_id']; ?>"
                                                            value="<?php echo $row['employee_id'] ?>"
                                                            <?php echo isset($emp7) && in_array($row['employee_id'],explode(',',$emp7)) ? "selected" : '' ?>>
                                                            <?php echo ucwords($row['employee_name']) ?>
                                                        </option>
                                                        <?php endwhile; ?>
                                                    </select> 
                                                </li>
                                            </ol> 
                                        </div>   
                                        <div class="col-md-6"> 
                                            <ol id="ticketNoteList">
                                            <li> 
                                                    <select class="w3-select" aria-label="Default select example"  data-placeholder="Select an Member 8" name="emp8" id="emp8" disabled>
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                            while($row= $teams->fetch_assoc()):
                                                            ?>
                                                        <option
                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                            role="<?php echo $row['employee_id']; ?>"
                                                            value="<?php echo $row['employee_id'] ?>"
                                                            <?php echo isset($emp8) && in_array($row['employee_id'],explode(',',$emp8)) ? "selected" : '' ?>>
                                                            <?php echo ucwords($row['employee_name']) ?>
                                                        </option>
                                                        <?php endwhile; ?>
                                                    </select>
                                            </li>
                                            </ol>
                                        </div>
                                        </div>  
                                        <div class="row"> 
                                        <div class="col-md-6"> 
                                            <ol id="ticketNoteList">
                                                <li> 
                                                    <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 9" name="emp9" id="emp9" disabled>
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                            while($row= $teams->fetch_assoc()):
                                                            ?>
                                                        <option
                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                            role="<?php echo $row['employee_id']; ?>"
                                                            value="<?php echo $row['employee_id'] ?>"
                                                            <?php echo isset($emp9) && in_array($row['employee_id'],explode(',',$emp9)) ? "selected" : '' ?>>
                                                            <?php echo ucwords($row['employee_name']) ?>
                                                        </option>
                                                        <?php endwhile; ?>
                                                    </select> 
                                                </li>
                                            </ol> 
                                        </div> 
                                        <div class="col-md-6"> 
                                            <ol id="ticketNoteList">
                                                <li> 
                                                    <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 10" name="emp10" id="emp10" disabled>
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                            while($row= $teams->fetch_assoc()):
                                                            ?>
                                                        <option
                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                            role="<?php echo $row['employee_id']; ?>"
                                                            value="<?php echo $row['employee_id'] ?>"
                                                            <?php echo isset($emp10) && in_array($row['employee_id'],explode(',',$emp10)) ? "selected" : '' ?>>
                                                            <?php echo ucwords($row['employee_name']) ?>
                                                        </option>
                                                        <?php endwhile; ?>
                                                    </select>  
                                                </li>
                                            </ol> 
                                        </div> -->
                                        </div>
                                    </div> 
                                </div> 
            </form>
        </div> 
    </div>     
<br>
    <div class="d-flex w-100 justify-content-center align-items-center"> 
                   <!-- <input type="button" class="btn btn-outline-secondary border-secondary"  data-bs-toggle="modal" data-bs-target="#editModal" value="Edit"></input>
                    &nbsp;
                    &nbsp;
                    <input type="submit" name="submit"   class="btn btn-outline-primary border-primary"  value="Register"></input> 
                    &nbsp;   -->
                    <?php if($_SESSION['login_jabatan']=='203' || $_SESSION['login_jabatan']=='206'){ ?>
                        <?php if($approve1==0){ ?>
                    <input type="button"  class="btn btn-outline-success border-success" data-bs-toggle="modal" data-bs-target="#feedback-modal"   value="Approve"></input> 
                    <?php }else{} ?> <?php } ?> &nbsp;  
                 <br> 
                <div class="modal" class="modal fade" tabindex="-1" id="feedback-modal" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content" >
                    <div class="modal-header  w3-teal">
                        <h1 class="modal-title fs-5" id="myModalLabel">Approve Team </h1>
                    </div>
                        <div class="modal-body" style="background-color:#ebf2df;position:relative;">

                                        <?php if($_SESSION['login_jabatan']=='206'){ ?>
                                        <form class="feedback" action="update_approve.php" name="feedback" method="POST"   enctype="multipart/form-data"  >                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
                                        <?php }else if($_SESSION['login_jabatan']=='203'){ ?>
                                        <form class="feedback" action="update_approve2.php" name="feedback" method="POST"   enctype="multipart/form-data"  >                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
                                         <?php }else{ ?>
                                        <?php } ?>
                            
                            <input type="text" hidden name="teams_id" class="form-control" readonly value="<?php echo isset($teams_id) ? $teams_id : '' ?>">
                                        
                                        <span for="" class="input-group">Team Name </span>
                                        <input type="text" name="teams_name" class="form-control" readonly value="<?php echo isset($teams_name) ? $teams_name : '' ?>">
                                            
                                        <span for="" class="input-group">Leader Name </span>
                                        <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$leader_id'"); 
                                            while($row1= $qry1->fetch_assoc()): ?> 
                                        <input type="text" class="form-control" name="management_id" id="management_id" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required" readonly>
                                        <?php endwhile; ?>   
                                        <span for="" class="input-group">Note</span>			
                                        <textarea name="description" class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
                                
                                        <div class="modal-footer"> 
                                            <div align="right">
                                            <button type="submit" class="btn btn-outline-success"   name="submit" >Approve</button> 
                                            <button type="button" class="btn btn-outline-secondary border-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                                        &nbsp; 
                                            </div> 									
                                        </div> 
                            </form> 
                        </div>
                    </div> 
                </div> 
                </div> 
                <!-- EDIT -->
                &nbsp;
                    

                <div class="modal" class="modal fade" tabindex="-1" id="editModal" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                    <div class="modal-header  w3-teal">
                        <h1 class="modal-title fs-5" id="myModalLabel">Edit Team Register</h1>
                    </div>
                    <div class="modal-body"  style="background-color:#ebf2df" >
                            <form id="form" class="row g-10" action="update_teams.php" method="POST" id="manage-team" enctype="multipart/form-data"  >  
                                <div class="col width-10 container-padding">  
                                    <div class="row">  
                                        <div class="col-md-12">  
                                        <legend><h6><p style="color:green"><b>Register Team Form</b></p></h6></legend>
                                        </div> 
                                        <div class="row"> 
                                            <div class="row">  
                                                <div class="col-md-4"> 
                                                    <div class="inputBox"> 
                                                        <div class="inputText">Team name</div>
                                                        <input type="text" class="w3-input w3-border-0 is-valid" name="teams_name" value="<?php echo $teams_name; ?>" placeholder="Teams Name"  class="input">
                                                    </div>   
                                                </div>
                                                <div class="col-md-2"> 
                                                    <div class="inputBox"> 
                                                        <div class="inputText">Development Date</div>
                                                        <input type="date" class="w3-input w3-border-0 is-valid" value="<?php echo date_format($date1,"Y-m-d"); ?>"  name="slogan_teams" placeholder="Slogan Teams"  class="input">
                                                    </div>  
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="inputBox"> 
                                                        <div class="inputText">Company</div>
                                                            <select class="form-control w3-select w3-border select2" aria-label="Default select example"   name="company_id" id="company_id" >
                                                                <option></option>
                                                                <?php 
                                                                    $teams = $conn->query("SELECT * FROM company ");
                                                                    while($row= $teams->fetch_assoc()):
                                                                    ?>
                                                                <option
                                                                    class="teams<?php echo $row['company_id'] ?>"
                                                                    role="<?php echo $row['company_id']; ?>"
                                                                    value="<?php echo $row['company_id'] ?>"
                                                                    <?php echo isset($company_id) && in_array($row['company_id'],explode(',',$company_id)) ? "selected" : '' ?>>
                                                                    <?php echo ucwords($row['company_sub_name']) ?>
                                                                </option>
                                                                <?php endwhile; ?>
                                                            </select>
                                                    </div>
                                                </div> 
                                                <div class="col-md-3">
                                                    <div class="inputBox">
                                                        <div class="inputText">Department</div>
                                                            <select class="form-control w3-select w3-border select2"  data-placeholder="Select an Department"
                                                                name="dept_id" id="dept_id">
                                                                <option></option>
                                                                <?php 
                                                                    $teams = $conn->query("SELECT * FROM m_dept");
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
                                                    </div>
                                                </div>  
                                            </div> 
                                            <br>
                                            <div class="row">  
                                                    <div class="col-md-12"> 
                                                        <div class="inputBox"> 
                                                            <div class="inputText">Teams Slogan </div>
                                                            <input type="text" class="form-control w3-input w3-border-0 is-valid" value="<?php echo $slogan_teams; ?>"  name="slogan_teams" placeholder="Slogan Teams"  class="input">
                                                        </div>  
                                                    </div>  
                                            </div>  
                                    <br>
                                    <div class="col-md-12"> 
                                        <div class="row"> 
                                            <div class="row"> 
                                            <div class="col-md-3">
                                                    <div class="inputBox">
                                                        <div class="inputText">Secretary</div>
                                                            <select class="form-control w3-select w3-border select2" data-control="select2" data-placeholder="Select an Secretary"  name="secretary_id" id="secretary_id">
                                                                <option></option>
                                                                <?php 
                                                                    $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='202' and employee_company='".$_SESSION['login_company_id']."' ");
                                                                    while($row= $teams->fetch_assoc()):
                                                                    ?>
                                                                <option
                                                                    class="teams<?php echo $row['employee_id'] ?>"
                                                                    role="<?php echo $row['employee_id']; ?>"
                                                                    value="<?php echo $row['employee_id'] ?>"
                                                                    <?php echo isset($secretary_id) && in_array($row['employee_id'],explode(',',$secretary_id)) ? "selected" : '' ?>>
                                                                    <?php echo ucwords($row['employee_name']) ?>
                                                                </option>
                                                                <?php endwhile; ?>
                                                            </select>
                                                    </div>
                                                </div> 
                                                <div class="col-md-3">
                                                    <div class="inputBox">
                                                        <div class="inputText">Leader</div>
                                                            <select class="form-control w3-select w3-border select2" data-control="select2" data-placeholder="Select an Leader" name="leader_id" id="leader_id">
                                                                <option></option>
                                                                <?php 
                                                                    $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='201'  and employee_company='".$_SESSION['login_company_id']."' ");
                                                                    while($row= $teams->fetch_assoc()):
                                                                    ?>
                                                                <option
                                                                    class="teams<?php echo $row['employee_id'] ?>"
                                                                    role="<?php echo $row['employee_id']; ?>"
                                                                    value="<?php echo $row['employee_id'] ?>"
                                                                    <?php echo isset($leader_id) && in_array($row['employee_id'],explode(',',$leader_id)) ? "selected" : '' ?>>
                                                                    <?php echo ucwords($row['employee_name']) ?>
                                                                </option>
                                                                <?php endwhile; ?>
                                                            </select> 
                                                    </div>
                                                </div>  
                                                <div class="col-md-3">
                                                    <div class="inputBox">
                                                        <div class="inputText">Facilitator</div>
                                                        <select class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Facilitator" name="facilitator_id" id="facilitator_id">
                                                            <option></option>
                                                            <?php 
                                                                $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='203' and employee_company='".$_SESSION['login_company_id']."'");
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
                                                    </div>
                                                </div>  
                                            <div class="col-md-3">
                                                    <div class="inputBox">
                                                        <div class="inputText">Promotor</div>
                                                            <select class="form-control w3-select w3-border select2"  data-placeholder="Select an Manager"name="management_id" id="management_id">
                                                                <option></option>
                                                                <?php 
                                                                    $teams = $conn->query("SELECT * FROM management");
                                                                    while($row= $teams->fetch_assoc()):
                                                                    ?>
                                                                <option
                                                                    class="teams<?php echo $row['management_id'] ?>"
                                                                    role="<?php echo $row['management_id']; ?>"
                                                                    value="<?php echo $row['management_id'] ?>"
                                                                    <?php echo isset($management_id) && in_array($row['management_id'],explode(',',$management_id)) ? "selected" : '' ?>>
                                                                    <?php echo ucwords($row['management_name']) ?>
                                                                </option>
                                                                <?php endwhile; ?>
                                                            </select>
                                                        </div>
                                                </div>  
                                            </div> 
                                        </div> 
                                        <div class="col width-6 container-padding">   
                                            <div class="row">   
                                                <div class="col-md-10">
                                                    <img src="assets/uploads/tim/<?php echo $file_dok; ?>" alt=""   id="cimg" class="grd_image rounded mx-auto d-block img-fluid img-thumbnail img">
                                                    <!--<input type="file" class="form-control" id="customFile" name="img" width="350px" height="200px"  onchange="displayImg(this,$(this))"/>-->
                                                </div> 
                                            </div>     
                                        </div>     
                                        <div class="col width-8 container-madding">   
                                            <div class="inputText">Members</div>
                                                <div class="row">   
                                                    <div class="p-2">
                                                        <div class="row"> 

                                                        
                                                <div class="col-md-6">  
                                                    <ol id="ticketNoteList">
                                                    <li><!--
                                                        <?php   $teams = $conn->query("SELECT a.employee_name FROM employee a 
                                                                                       LEFT JOIN teams_sheet b  ON a.employee_id=b.emp 
                                                                                       WHERE a.employee_jabat='204' and b.level_emp='5' and b.company_id='".$_SESSION['login_company_id']."' ");
                                                                        while($row= $teams->fetch_assoc()):
                                                                         // $empx=$row['emp']; 

                                                                        foreach($row as $key=>$un){  
                                                                            ?>
                                                              <input  class="w3-select w3-border"  type="text"   name="emp" value="<?php echo $row[$key];?>" />
                                                                <?php } endwhile; ?>-->

                                                            <div style="height:265px;width:520px;border:1px solid #ccc;font:16px/26px;overflow:auto;">
                                                            <?php                
                                                                    $i=1;
                                                                    $sql = "SELECT * FROM employee a 
                                                                    LEFT outer JOIN teams_sheet b  ON a.employee_id=b.emp 
                                                                    WHERE  b.company_id='".$_SESSION['login_company_id']."' "; 
                                                                        $result = mysqli_query($conn, $sql);
                                                                        $jumlah = mysqli_num_rows($result); 
                                                                        while($row= $result->fetch_assoc()):
                                                                    $employee_id= $row['employee_name'];
                                                                    $level_emp= $row['level_emp']; 
                                                                    $employee_jabat= $row['employee_jabat']; 
                                                                ?> 
                                                                <?php if($employee_jabat=='204' && $level_emp=='5'){  ?>
                                                                        <input  class="btn-xl" type="checkbox" id="chk<?php echo $row['employee_id'];?>" name="emplist[]" value="<?php echo $row['employee_id'];?>" checked/>
                                                                        <label class="btn btn-outline-default rounded-0 btn-md" for="chk<?php echo $row['employee_id'];?>"><?php echo $row['employee_name']; ?></label>
                                                                        <?php  }else  if( $level_emp<>'5') { ?>
                                                                   
                                                                        <input  class="btn-xl" type="checkbox" id="chk<?php echo $row['employee_id'];?>" name="emplist[]" value="<?php echo $row['employee_id'];?>"/>
                                                                         <label class="btn btn-outline-default rounded-0 btn-md" for="chk<?php echo $row['employee_id'];?>"><?php echo $row['employee_name']; ?></label>
                                                                        <?php } else{} ?>    
                                                                <?php    endwhile;   ?> 
                                                                </div>
                                                                
                                                        </li>

                                                    </ol> 
                                                </div>
                                                       <!-- <div class="col-md-6">  
                                                            <ol id="ticketNoteList">
                                                            <li data-number="1">
                                                                        <select class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 1" name="emp1" id="emp1">
                                                                            <option></option>
                                                                            <?php 
                                                                                $teams = $conn->query("SELECT * FROM employee ");
                                                                                while($row= $teams->fetch_assoc()):
                                                                                ?>
                                                                            <option
                                                                                class="teams<?php echo $row['employee_id'] ?>"
                                                                                role="<?php echo $row['employee_id']; ?>"
                                                                                value="<?php echo $row['employee_id'] ?>"
                                                                                <?php echo isset($emp1) && in_array($row['employee_id'],explode(',',$emp1)) ? "selected" : '' ?>>
                                                                                <?php echo ucwords($row['employee_name']) ?>
                                                                            </option>
                                                                            <?php endwhile; ?>
                                                                        </select>
                                                                </li>
                                                            </ol> 
                                                        </div>
                                                        <div class="col-md-6">  
                                                            <ol id="ticketNoteList">
                                                                <li data-number="2">
                                                                    <select class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 2" name="emp2" id="emp2">
                                                                        <option></option>
                                                                        <?php 
                                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                                            while($row= $teams->fetch_assoc()):
                                                                            ?>
                                                                        <option
                                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                                            role="<?php echo $row['employee_id']; ?>"
                                                                            value="<?php echo $row['employee_id'] ?>"
                                                                            <?php echo isset($emp2) && in_array($row['employee_id'],explode(',',$emp2)) ? "selected" : '' ?>>
                                                                            <?php echo ucwords($row['employee_name']) ?>
                                                                        </option>
                                                                        <?php endwhile; ?>
                                                                    </select>
                                                                </li>
                                                            </ol>  
                                                        </div>  
                                                        </div>  
                                                        <div class="row"> 
                                                        <div class="col-md-6"> 
                                                            <ol id="ticketNoteList">
                                                            <li data-number="3"> 
                                                                    <select class="w3-select w3-border select2" aria-label="Default select example"  data-placeholder="Select an Member 3" name="emp3" id="emp3">
                                                                        <option></option>
                                                                        <?php 
                                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                                            while($row= $teams->fetch_assoc()):
                                                                            ?>
                                                                        <option
                                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                                            role="<?php echo $row['employee_id']; ?>"
                                                                            value="<?php echo $row['employee_id'] ?>"
                                                                            <?php echo isset($emp3) && in_array($row['employee_id'],explode(',',$emp3)) ? "selected" : '' ?>>
                                                                            <?php echo ucwords($row['employee_name']) ?>
                                                                        </option>
                                                                        <?php endwhile; ?>
                                                                    </select>
                                                            </li>
                                                            </ol>
                                                        </div>
                                                        <div class="col-md-6"> 
                                                            <ol id="ticketNoteList">
                                                                <li data-number="4"> 
                                                                    <select class="w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 4"  name="emp4" id="emp4">
                                                                        <option></option>
                                                                        <?php 
                                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                                            while($row= $teams->fetch_assoc()):
                                                                            ?>
                                                                        <option
                                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                                            role="<?php echo $row['employee_id']; ?>"
                                                                            value="<?php echo $row['employee_id'] ?>"
                                                                            <?php echo isset($emp4) && in_array($row['employee_id'],explode(',',$emp4)) ? "selected" : '' ?>>
                                                                            <?php echo ucwords($row['employee_name']) ?>
                                                                        </option>
                                                                        <?php endwhile; ?>
                                                                    </select> 
                                                                </li>
                                                            </ol> 
                                                        </div> 
                                                        </div>  
                                                        <div class="row"> 
                                                        <div class="col-md-6"> 
                                                            <ol id="ticketNoteList">
                                                                <li data-number="5"> 
                                                                    <select class="w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 5"  name="emp5" id="emp5">
                                                                        <option></option>
                                                                        <?php 
                                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                                            while($row= $teams->fetch_assoc()):
                                                                            ?>
                                                                        <option
                                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                                            role="<?php echo $row['employee_id']; ?>"
                                                                            value="<?php echo $row['employee_id'] ?>"
                                                                            <?php echo isset($emp5) && in_array($row['employee_id'],explode(',',$emp5)) ? "selected" : '' ?>>
                                                                            <?php echo ucwords($row['employee_name']) ?>
                                                                        </option>
                                                                        <?php endwhile; ?>
                                                                    </select> 
                                                                </li>
                                                            </ol> 
                                                        </div>  
                                                        <div class="col-md-6"> 
                                                            <ol id="ticketNoteList">
                                                            <li data-number="6"> 
                                                            <select class="w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 6" name="emp6" id="emp6">
                                                                        <option></option>
                                                                        <?php 
                                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                                            while($row= $teams->fetch_assoc()):
                                                                            ?>
                                                                        <option
                                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                                            role="<?php echo $row['employee_id']; ?>"
                                                                            value="<?php echo $row['employee_id'] ?>"
                                                                            <?php echo isset($emp6) && in_array($row['employee_id'],explode(',',$emp6)) ? "selected" : '' ?>>
                                                                            <?php echo ucwords($row['employee_name']) ?>
                                                                        </option>
                                                                        <?php endwhile; ?>
                                                                    </select> 
                                                            </li>
                                                            </ol>
                                                        </div>
                                                        </div>  
                                                        <div class="row"> 
                                                        <div class="col-md-6"> 
                                                            <ol id="ticketNoteList">
                                                                <li data-number="7"> 
                                                                    <select class="w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 7"  name="emp7" id="emp7">
                                                                        <option></option>
                                                                        <?php 
                                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                                            while($row= $teams->fetch_assoc()):
                                                                            ?>
                                                                        <option
                                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                                            role="<?php echo $row['employee_id']; ?>"
                                                                            value="<?php echo $row['employee_id'] ?>"
                                                                            <?php echo isset($emp7) && in_array($row['employee_id'],explode(',',$emp7)) ? "selected" : '' ?>>
                                                                            <?php echo ucwords($row['employee_name']) ?>
                                                                        </option>
                                                                        <?php endwhile; ?>
                                                                    </select> 
                                                                </li>
                                                            </ol> 
                                                        </div>   
                                                        <div class="col-md-6"> 
                                                            <ol id="ticketNoteList">
                                                            <li data-number="8"> 
                                                                    <select class="w3-select w3-border select2" aria-label="Default select example"  data-placeholder="Select an Member 8" name="emp8" id="emp8">
                                                                        <option></option>
                                                                        <?php 
                                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                                            while($row= $teams->fetch_assoc()):
                                                                            ?>
                                                                        <option
                                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                                            role="<?php echo $row['employee_id']; ?>"
                                                                            value="<?php echo $row['employee_id'] ?>"
                                                                            <?php echo isset($emp8) && in_array($row['employee_id'],explode(',',$emp8)) ? "selected" : '' ?>>
                                                                            <?php echo ucwords($row['employee_name']) ?>
                                                                        </option>
                                                                        <?php endwhile; ?>
                                                                    </select>
                                                            </li>
                                                            </ol>
                                                        </div>
                                                        </div>  
                                                        <div class="row"> 
                                                        <div class="col-md-6"> 
                                                            <ol id="ticketNoteList">
                                                                <li data-number="9"> 
                                                                    <select class="w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 9" name="emp9" id="emp9">
                                                                        <option></option>
                                                                        <?php 
                                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                                            while($row= $teams->fetch_assoc()):
                                                                            ?>
                                                                        <option
                                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                                            role="<?php echo $row['employee_id']; ?>"
                                                                            value="<?php echo $row['employee_id'] ?>"
                                                                            <?php echo isset($emp9) && in_array($row['employee_id'],explode(',',$emp9)) ? "selected" : '' ?>>
                                                                            <?php echo ucwords($row['employee_name']) ?>
                                                                        </option>
                                                                        <?php endwhile; ?>
                                                                    </select> 
                                                                </li>
                                                            </ol> 
                                                        </div> 
                                                        <div class="col-md-6"> 
                                                            <ol id="ticketNoteList">
                                                                <li data-number="10"> 
                                                                    <select class="w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 10" name="emp10" id="emp10">
                                                                        <option></option>
                                                                        <?php 
                                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                                            while($row= $teams->fetch_assoc()):
                                                                            ?>
                                                                        <option
                                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                                            role="<?php echo $row['employee_id']; ?>"
                                                                            value="<?php echo $row['employee_id'] ?>"
                                                                            <?php echo isset($emp10) && in_array($row['employee_id'],explode(',',$emp10)) ? "selected" : '' ?>>
                                                                            <?php echo ucwords($row['employee_name']) ?>
                                                                        </option>
                                                                        <?php endwhile; ?>
                                                                    </select>  
                                                                </li>
                                                            </ol> 
                                                        </div> -->
                                                    </div>
                                                </div> 
                                            </div> 
                                        </div> 
                                    </div>    
                            </div> 
                                    <div class="modal-footer">
                                    <input type="submit" name="submit" class="btn btn-outline-success border-success"  value="Update"></input>
                                    &nbsp;  
                                        <button type="button" class="btn btn-outline-secondary border-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                                        &nbsp; 
                                    </div>
                                </div>  
                            </form>     
                        </div>
                    </div> 
                </div> 
                </div> 
  
                <?php  endwhile; ?>  
                    </div> 
                </form>    
            </div> 
        </div>  
</section>
        <link rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@x.x.x/dist/select2-bootstrap4.min.css">
        
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    
        <script>
    $('#yourcontainer').dialog({
        buttons : {
            // Save and close button
            'Save' : function () {
                // your javascript code for saving
                $(this).dialog('close');
            },
            // Cancel button
            'Close' : function () {
                $(this).dialog('close');
            }
        },
        // and your other settings
    }); 
       </script>
       <script>
            $(document).ready(function () {
                $("#dept_id").select2({
                    theme: 'bootstrap4',
                    placeholder: "Please Select"
                });
    
                $("#company_id").select2({
                    theme: 'bootstrap4',
                    placeholder: "Please Select"
                });
                $("#secretary_id").select2({
                    theme: 'bootstrap4',
                    placeholder: "Please Select"
                });
                $("#leader_id").select2({
                    theme: 'bootstrap4',
                    placeholder: "Please Select"
                });
                $("#management_id").select2({
                    theme: 'bootstrap4',
                    placeholder: "Please Select"
                });
                $("#emp1").select2({
                    theme: 'bootstrap4',
                    placeholder: "Please Select"
                });
            });
        </script> 
<script>
    $(document).ready(function() { 
    $("#company_id").select2();
    $("#dept_id").select2(); 
});
</script>

 
<script type="text/javascript">
function displayImg(input, _this) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            $('#cimg').attr('src', e.target.result);
        }

        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<script> 
$(document).ready(function(){ 	
	$("button#submit1").click(function(){
		$.ajax({
			type: "POST",
			url: "update_approve.php",
			data: $('form.feedback').serialize(),
			success: function(message){
				$("#feedback").html(message)
				$("#feedback-modal").modal('hide'); 
				setTimeout(function(){
						location.href = 'index_team.php?page=team_home&pages=7'
					},2000)
			},
			error: function(){
				alert("Error");
			}
		});
	});	
});
</script>
<script> 
$(document).ready(function(){ 	
	$("button#submit2").click(function(){
		$.ajax({
			type: "POST",
			url: "update_reject.php",
			data: $('form.feedback2').serialize(),
			success: function(message){
				$("#feedback2").html(message)
				$("#feedback2-modal").modal('hide'); 
				setTimeout(function(){
						location.href = 'index_team.php?page=team_home&pages=7'
					},2000)
			},
			error: function(){
				alert("Error");
			}
		});
	});	
});
</script>

<script> 
$(document).ready(function(){ 	
	$("button#submit3").click(function(){
		$.ajax({
			type: "POST",
			url: "update_approve2.php",
			data: $('form.feedback3').serialize(),
			success: function(message){
				$("#feedback3").html(message)
				$("#feedback3-modal").modal('hide'); 
				setTimeout(function(){
						location.href = 'index_team.php?page=team_home&pages=7'
					},2000)
			},
			error: function(){
				alert("Error");
			}
		});
	});	
});
</script>


<script> 
$(document).ready(function(){ 	
	$("button#submit4").click(function(){
		$.ajax({
			type: "POST",
			url: "update_reject2.php",
			data: $('form.feedback4').serialize(),
			success: function(message){
				$("#feedback4").html(message)
				$("#feedback4-modal").modal('hide'); 
				setTimeout(function(){
						location.href = 'index_team.php?page=team_home&pages=7'
					},2000)
			},
			error: function(){
				alert("Error");
			}
		});
	});	
});
</script>