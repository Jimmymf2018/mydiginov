<?php 
include 'db_connect.php' ; // here 0 is in seconds
 $pages=8; ?> 
 <?php 
 $length=10;
$code= substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length); 
?>  
 <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.2/css/select2.min.css" />
<link rel="stylesheet" type="text/css" href="https://select2.github.io/select2-bootstrap-theme/css/select2-bootstrap.css">

<script src="https://code.jquery.com/jquery-2.2.0.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.2/js/select2.min.js"></script>
 <style>        
@import url( 
"https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"); 
  
/* Left and right column */
.column.side {
  width: 15%;
  height: 100%; 
  transition:0.5s ease-in;
}

/* Middle column */
.column.middle {
  width: 70%;
  height: 100%; 
  transition:0.5s ease-in;
}
 
/*
.col1 {
  float: left;
  width: 20%;
  height:90%;
  padding: 15px;
} 
.col2 {
  float: center;
  width: 60%;
  height:90%;
  padding: 15px;
}
.col3 {
  float: right;
  width: 20%;
  height:90%;
  padding: 15px;
}
*/
/*
.width-6 {
  display: inline-block;
  position: center;
  width: 40%;
  float: left;
}
 
.width-7 {
  display: inline-block;
  position: center;
  width: 50%;
  float: center;
}*/
.container-padding {
  padding: 1em 2%;
  margin-left:20px;
  transition:0.5s ease-in;
  position: center;
}

.container-paddingx {
  padding: 1em 2%;
  margin-left:-40px;
  transition:0.5s ease-in;
  position: center;
}
.container-madding { 
  display: inline-block;
  position: center;
  padding: 0.2em 1%;
  transition:0.5s ease-in;
  margin-top:25px; 
  margin-right:50px;
}

.grid_image {
  width:130%;
  height:70%;
  object-fit:cover;
  transition:0.3s ease-in;
  margin-top:40px; 
  margin-right:20px; 
  left:10px;
  top: -Xpx;
  z-index: 99;
  margin-top:25px; 
}  
/*
 .imgx{ 
  max-width: inherit;
  max-height: inherit;
  height: inherit;
  width: inherit;
  object-fit: cover;

 }/**/

 @media screen and (max-width: 600px) {
  /*.column,.col1,.col2,.col3 {
    width: 100%;
    height: 80%;
  }
   */
    .width-6 {
    display: inline-block;
    position: relative;
    transition:0.5s ease-in;
    width: 100%;
    float: left;
    margin-left:60px;
    }
    .width-7 {
    display: inline-block;
    position: relative;
    transition:0.5s ease-in;
    width: 100%;
    float: center;
    margin-left:10px;
    }
    .grid_image {
    width:80%;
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
 /* .column,.col1,.col2,.col3   {
    width: 100%;
    height: 80%;
  }
*/
    .width-6 {
    display: inline-block;
    position: relative;
    transition:0.5s ease-in;
    width: 100%;
    float: left;
    margin-left:10px;
    }
    .width-7 {
    display: inline-block;
    position: relative;
    transition:0.5s ease-in;
    width: 100%;
    float: left;
    margin-left:-30px;
    }
    .grid_image {
    width:100%;
    height:60%;
    transition:0.5s ease-in;
    margin-top:5px; 
    margin-left:60px; 
    }
    .imgx{ 
    max-width: inherit;
    max-height: inherit;
    height: inherit;
    width: 92%;
    object-fit: cover;
    margin-left:0px; 
    }
  .column.side, .column.middle {
    width: 100%;
    height: 100%; 
    transition:0.5s ease-in;
  } 
   
}

/*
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
    .width-7 {
    display: inline-block;
    position: relative;
    width: 80%;
    float: center;
    margin-left:10px;
    }
    .grid_image {
    width:80%;
    height:80%;
    object-fit:cover;
    transition:0.5s ease-in;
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
    
    .width-7 {
    display: inline-block;
    position: relative;
    width: 80%;
    float: center;
    margin-left:10px;
    }
}*/
</style>
 
<style>
/*.next:after
{
  content: '>';
  font-size: 15px;
  color: red;
}

.prev:after {
  content: '<';
  font-size: 15px;
  color: red;
}*/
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
/*
.form-control {
    display: block;
    width: 100%;
    height: 34px;
    padding: 6px 12px;
    font-size: 14px;
    line-height: 1.42857143;
    color: #555;
    background-color: #fff;
    background-image: none;
    border: 1px solid #ccc;
    border-radius: 4px;
    -webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075);
    box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075);
    -webkit-transition: border-color ease-in-out .15s, -webkit-box-shadow ease-in-out .15s;
    -o-transition: border-color ease-in-out .15s, box-shadow ease-in-out .15s;
    transition: border-color ease-in-out .15s, box-shadow ease-in-out .15s
}*/
 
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
<!--
<link rel="stylesheet" href="https://raw.githubusercontent.com/t0m/select2-bootstrap-css/bootstrap3/select2-bootstrap.css">-->
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css"> 
        
<script src="../config/js/jquery.dataTables.min.js"></script>
 <script src="../config/js/dataTables.bootstrap.min.js"></script>		
 <link rel="stylesheet" href="../config/css/dataTables.bootstrap.min.css" />
 <script src="../config/js/ajax.js"></script>	
<?php
  
  if(isset($_POST['submit'])){  
   echo "<meta http-equiv='refresh' content='0'>"; // form refresh code

 }?>
<section > 
    <div class="scroll"  style="height:550px;max-width:100%;overflow:auto;overflow-x: hidden;" > 
        <div class="row" style="background-color:#D1D1D1;">
            <div class="column side" style="background-color:#D1D1D1;">  <br>
                        <b><span class="d-flex justify-content-center">New Team Registration</span></b> <br>
                        <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                        <img  class="element" src="../assets/img/Icon_Team.svg" width="206px" height="134px">
                         </a> </center> </span>
                        
                         <a href="./index_team.php?page=team_register&pages=26" class="d-flex justify-content-center">
                        <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                            </svg></span>&nbsp;<span class="d-flex"> Create New Team</span>
                        </a>   
                        <br>
                        <a href="./index_team.php?page=team_home&pages=8" class="d-flex justify-content-center">
                        <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                            </svg></span>&nbsp;<span class="d-flex"> Registered Team </span>
                        </a>
            </div> 
            <div class="column middle"  style="background-color:#E5E5E5;">   
                      
                <div class="slideshow-container">  
                    <div class="mySlides"> 
                        <form id="form"  class="row g-10" action="save_teams.php" method="POST"   enctype="multipart/form-data" onSubmit="window.location.reload()" >  
                            <input type="hidden" name="id" value="<?php echo isset($_SESSION['login_inov_id']) ? $_SESSION['login_inov_id'] : '' ?>">   
                           <!-- <input type="hidden"  id="teams_id"  name="teams_id" value="<?php echo  $teams_id; ?>">   -->
                           <div class="col width-8 container-padding">  
             <div class="row">       
                      <div class="col"> 
                          <div class="report-container"> <br>
                              <div class="report-header"> 
                                  <h3 class="recent-Articles">New Team Registration Form</h3>  
                              </div>    <br>
                               <div class="col-md-12"> 
                                        <div class="row">  
                                            <div class="table-responsive-md"> 
                                                    <div class="row"> 
                                                        <div class="col-md-6">   
                                                          <div class="form-control"> 
                                                              <input type="text" class=" w3-select" name="teams_name" value=""  required> 
                                                              <label>Team Name</label>
                                                           </div> 
                                                          </div> 
                                                        <div class="col-md-3">  
                                                        <div class="custom-select" style="width:250px;">
                                                          <div class="form-control">   
                                                      <select class=" w3-select"  data-placeholder="Select an Company" name="company_id" id="company_id">
                                                                <option selected="selected"></option>
                                                                <?php 
                                                                    $teams = $conn->query("SELECT * FROM company  WHERE company_id='".$_SESSION['login_inov_company_id']."'");
                                                                    while($row= $teams->fetch_assoc()):
                                                                    ?>
                                                                <option selected="selected"
                                                                    class="teams<?php echo $row['company_id'] ?>"
                                                                    role="<?php echo $row['company_id']; ?>"
                                                                    value="<?php echo $row['company_id'] ?>"
                                                                    <?php echo isset($company_id) && in_array($row['company_id'],explode(',',$company_id)) ? "selected" : '' ?>>
                                                                    <?php echo ucwords($row['company_sub_name']) ?>
                                                                </option>
                                                            <?php endwhile; ?>
                                                            </select>  
	                                                          <label style="color:#0071BC">Company </label> 
                                                           </div>    
                                                           </div>    
                                                           </div>    
                                                        <div class="col-md-3">   
                                                        <div class="custom-select" style="width:250px;">
                                                          <div class="form-control">   
                                                           <select style="width: 100%" class=" w3-select"  aria-label="Default select example" data-placeholder="Department" name="dept_id" id="dept_id" required>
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
                                                                <label>Department</label>
                                                               </div>
                                                               </div>  
                                                        </div>  
                                                    </div> 
                                            </div>    
                                        </div>     
                                        <div class="row">  
                                            <div class="form-control"> 
                                                <div class="table-responsive-md"> 
                                                  <input type="text" class=" w3-select" value=""  name="slogan_teams"  required>
                                                  <label> &nbsp;Team Slogan</label>
                                                </div>  
                                             </div>    
                                        </div>    
                                        <div class="row">  
                                            <div class="table-responsive-md"> 
                                                    <div class="row">  
                                                        <div class="col-md-3">   
                                                      <div class="custom-select" style="width:250px;">
                                                      <div class="form-control"> 
                                                            <select style="width: 100%" class="w3-select " data-control="select2" name="secretary_id" id="secretary_id" required>
                                                                <option></option>
                                                            <?php 
                                                                $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='202' and employee_status=1 and employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                                            </select> <label> &nbsp;Secretary</label>
                                                            </div>  
                                                        </div>
                                                        </div> 
                                                        <div class="col-md-3">  
                                                      <div class="custom-select" style="width:250px;">
                                                         <div class="form-control"> 
                                                            <select style="width: 100%" class=" w3-select " data-control="select2" data-placeholder="Leader" name="leader_id" id="leader_id" required>
                                                                <option></option>
                                                                <?php 
                                                                    $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='201' and employee_status=1 and employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                                            </select>  <label> &nbsp;Leader</label> 
                                                          </div> 
                                                        </div>
                                                        </div> 
                                                        <div class="col-md-3">  
                                                      <div class="custom-select" style="width:250px;">
                                                         <div class="form-control"> 
                                                            <select style="width: 100%" class="w3-select "  data-control="select2" aria-label="Default select example"  name="facilitator_id" id="facilitator_id" required>
                                                            <option></option>
                                                            <?php 
                                                                $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='203'  and employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                                        </div> 
                                                    <div class="col-md-3">  
                                                      <div class="custom-select" style="width:250px;">
                                                         <div class="form-control"> 
                                                            <select style="width: 100%" class="w3-select"  data-control="select2"   name="management_id" id="management_id" required>
                                                            <option></option>
                                                            <?php 
                                                                $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='207'  and employee_company='".$_SESSION['login_inov_company_id']."'");
                                                                while($row= $teams->fetch_assoc()):
                                                                ?>
                                                            <option
                                                                class="teams<?php echo $row['employee_id'] ?>"
                                                                role="<?php echo $row['employee_id']; ?>"
                                                                value="<?php echo $row['employee_id'] ?>"
                                                                <?php echo isset($employee_id) && in_array($row['employee_id'],explode(',',$employee_id)) ? "selected" : '' ?>>
                                                                <?php echo ucwords($row['employee_name']) ?>
                                                            </option>
                                                            <?php endwhile; ?>
                                                            </select>
                                                                <label>Promotore</label> 
                                                            </div> 
                                                        </div>
                                                        </div>
                                                    </div> 
                                            </div> 
                                            <div class="row">   
                                                  <div class="col-md-6">  
                                                     <br> 
                                                        <div class="table-responsive-md"> 
                                                            <div class="row"> 
                                                                <div class="col-md-6"> 
                                                                  <div class="custom-select" style="width:250px;">
                                                                    <div class="form-control">   
                                                                  <select style="width: 100%" class="w3-select"  data-control="select2"   name="emp1" id="emp1">
                                                                  <option></option>
                                                                  <?php 
                                                                      $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='204' and employee_status=1 and employee_company='".$_SESSION['login_inov_company_id']."'");
                                                                      while($row= $teams->fetch_assoc()):
                                                                      ?>
                                                                  <option
                                                                      class="teams<?php echo $row['employee_id'] ?>"
                                                                      role="<?php echo $row['employee_id']; ?>"
                                                                      value="<?php echo $row['employee_id'] ?>"
                                                                      <?php echo isset($employee_id) && in_array($row['employee_id'],explode(',',$employee_id)) ? "selected" : '' ?>>
                                                                      <?php echo ucwords($row['employee_name']) ?>
                                                                  </option>
                                                                  <?php endwhile; ?>
                                                                  </select>
                                                                        <label>Member 1</label> 
                                                                    </div> 
                                                                </div>   
                                                                </div>
                                                                <div class="col-md-6">  
                                                                 <div class="custom-select" style="width:250px;">
                                                                    <div class="form-control"> 
                                                                    <select style="width: 100%" class="w3-select"  data-control="select2"  name="emp2" id="emp2" >
                                                                    <option></option>
                                                                        <?php 
                                                                          $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='204' and employee_status=1 and employee_company='".$_SESSION['login_inov_company_id']."'");
                                                                          while($row= $teams->fetch_assoc()):
                                                                          ?>
                                                                      <option
                                                                          class="teams<?php echo $row['employee_id'] ?>"
                                                                          role="<?php echo $row['employee_id']; ?>"
                                                                          value="<?php echo $row['employee_id'] ?>"
                                                                          <?php echo isset($employee_id) && in_array($row['employee_id'],explode(',',$employee_id)) ? "selected" : '' ?>>
                                                                          <?php echo ucwords($row['employee_name']) ?>
                                                                      </option>
                                                                      <?php endwhile; ?>
                                                                    </select>
                                                                        <label>Member 2</label> 
                                                                    </div> 
                                                                </div>  
                                                                </div>  
                                                            </div>  
                                                            <div class="row"> 
                                                                <div class="col-md-6">  
                                                                 <div class="custom-select" style="width:250px;">
                                                                <div class="form-control"> 
                                                                <select style="width: 100%" class="w3-select"  data-control="select2"    name="emp3" id="emp3"  >
                                                                <option></option>
                                                                <?php 
                                                                    $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='204' and employee_status=1 and employee_company='".$_SESSION['login_inov_company_id']."'");
                                                                    while($row= $teams->fetch_assoc()):
                                                                    ?>
                                                                <option
                                                                    class="teams<?php echo $row['employee_id'] ?>"
                                                                    role="<?php echo $row['employee_id']; ?>"
                                                                    value="<?php echo $row['employee_id'] ?>"
                                                                    <?php echo isset($employee_id) && in_array($row['employee_id'],explode(',',$employee_id)) ? "selected" : '' ?>>
                                                                    <?php echo ucwords($row['employee_name']) ?>
                                                                </option>
                                                                <?php endwhile; ?>
                                                                </select>
                                                                    <label>Member 3</label> 
                                                                </div> 
                                                                </div>
                                                                </div>  
                                                                <div class="col-md-6">  
                                                                 <div class="custom-select" style="width:250px;">
                                                                <div class="form-control"> 
                                                                <select style="width: 100%" class="w3-select"  data-control="select2"   name="emp4" id="emp4" >
                                                                <option></option>
                                                                <?php 
                                                                    $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='204'and employee_status=1 and employee_company='".$_SESSION['login_inov_company_id']."'");
                                                                    while($row= $teams->fetch_assoc()):
                                                                    ?>
                                                                <option
                                                                    class="teams<?php echo $row['employee_id'] ?>"
                                                                    role="<?php echo $row['employee_id']; ?>"
                                                                    value="<?php echo $row['employee_id'] ?>"
                                                                    <?php echo isset($employee_id) && in_array($row['employee_id'],explode(',',$employee_id)) ? "selected" : '' ?>>
                                                                    <?php echo ucwords($row['employee_name']) ?>
                                                                </option>
                                                                <?php endwhile; ?>
                                                                </select>
                                                                    <label>Member 4</label> 
                                                                </div> 
                                                                </div>  
                                                                </div>  
                                                            </div>   
                                                            <div class="row"> 
                                                                <div class="col-md-6">  
                                                                 <div class="custom-select" style="width:250px;">
                                                                <div class="form-control"> 
                                                                <select style="width: 100%" class="w3-select"  data-control="select2"   name="emp5" id="emp5" >
                                                                <option></option>
                                                                <?php 
                                                                    $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='204' and employee_status=1 and employee_company='".$_SESSION['login_inov_company_id']."'");
                                                                    while($row= $teams->fetch_assoc()):
                                                                    ?>
                                                                <option
                                                                    class="teams<?php echo $row['employee_id'] ?>"
                                                                    role="<?php echo $row['employee_id']; ?>"
                                                                    value="<?php echo $row['employee_id'] ?>"
                                                                    <?php echo isset($employee_id) && in_array($row['employee_id'],explode(',',$employee_id)) ? "selected" : '' ?>>
                                                                    <?php echo ucwords($row['employee_name']) ?>
                                                                </option>
                                                                <?php endwhile; ?>
                                                                </select>
                                                                    <label>Member 5</label> 
                                                                </div> 
                                                                </div>  
                                                                </div>
                                                                <div class="col-md-6">  
                                                                 <div class="custom-select" style="width:250px;">
                                                                <div class="form-control"> 
                                                                <select style="width: 100%" class="w3-select"  data-control="select2"   name="emp6" id="emp6" >
                                                                <option></option>
                                                                <?php 
                                                                    $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='204' and employee_status=1 and employee_company='".$_SESSION['login_inov_company_id']."'");
                                                                    while($row= $teams->fetch_assoc()):
                                                                    ?>
                                                                <option
                                                                    class="teams<?php echo $row['employee_id'] ?>"
                                                                    role="<?php echo $row['employee_id']; ?>"
                                                                    value="<?php echo $row['employee_id'] ?>"
                                                                    <?php echo isset($employee_id) && in_array($row['employee_id'],explode(',',$employee_id)) ? "selected" : '' ?>>
                                                                    <?php echo ucwords($row['employee_name']) ?>
                                                                </option>
                                                                <?php endwhile; ?>
                                                                </select>
                                                                    <label>Member 6</label> 
                                                                </div> 
                                                                </div>  
                                                                </div>  
                                                            </div>  
                                                            <div class="row"> 
                                                                <div class="col-md-6">  
                                                                 <div class="custom-select" style="width:250px;">
                                                                <div class="form-control"> 
                                                                <select style="width: 100%" class="w3-select"  data-control="select2"   name="emp7" id="emp7" >
                                                                <option></option>
                                                                <?php 
                                                                    $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='204' and employee_status=1 and employee_company='".$_SESSION['login_inov_company_id']."'");
                                                                    while($row= $teams->fetch_assoc()):
                                                                    ?>
                                                                <option
                                                                    class="teams<?php echo $row['employee_id'] ?>"
                                                                    role="<?php echo $row['employee_id']; ?>"
                                                                    value="<?php echo $row['employee_id'] ?>"
                                                                    <?php echo isset($employee_id) && in_array($row['employee_id'],explode(',',$employee_id)) ? "selected" : '' ?>>
                                                                    <?php echo ucwords($row['employee_name']) ?>
                                                                </option>
                                                                <?php endwhile; ?>
                                                                </select>
                                                                    <label>Member 7</label> 
                                                                </div> 
                                                                </div>  
                                                                </div>
                                                                <div class="col-md-6">  
                                                                 <div class="custom-select" style="width:250px;">
                                                                <div class="form-control"> 
                                                                <select style="width: 100%" class="w3-select"  data-control="select2"   name="emp8" id="emp8" >
                                                                <option></option>
                                                                <?php 
                                                                    $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='204' and employee_status=1 and employee_company='".$_SESSION['login_inov_company_id']."'");
                                                                    while($row= $teams->fetch_assoc()):
                                                                    ?>
                                                                <option
                                                                    class="teams<?php echo $row['employee_id'] ?>"
                                                                    role="<?php echo $row['employee_id']; ?>"
                                                                    value="<?php echo $row['employee_id'] ?>"
                                                                    <?php echo isset($employee_id) && in_array($row['employee_id'],explode(',',$employee_id)) ? "selected" : '' ?>>
                                                                    <?php echo ucwords($row['employee_name']) ?>
                                                                </option>
                                                                <?php endwhile; ?>
                                                                </select>
                                                                    <label>Member 8</label> 
                                                                </div> 
                                                                </div>  
                                                                </div>  
                                                            </div>  
                                                            <div class="row"> 
                                                                <div class="col-md-6">  
                                                                 <div class="custom-select" style="width:250px;">
                                                                <div class="form-control"> 
                                                                <select style="width: 100%" class="w3-select"  data-control="select2"   name="emp9" id="emp9" >
                                                                <option></option>
                                                                <?php 
                                                                    $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='204' and employee_status=1 and employee_company='".$_SESSION['login_inov_company_id']."'");
                                                                    while($row= $teams->fetch_assoc()):
                                                                    ?>
                                                                <option
                                                                    class="teams<?php echo $row['employee_id'] ?>"
                                                                    role="<?php echo $row['employee_id']; ?>"
                                                                    value="<?php echo $row['employee_id'] ?>"
                                                                    <?php echo isset($employee_id) && in_array($row['employee_id'],explode(',',$employee_id)) ? "selected" : '' ?>>
                                                                    <?php echo ucwords($row['employee_name']) ?>
                                                                </option>
                                                                <?php endwhile; ?>
                                                                </select>
                                                                    <label>Member 9</label> 
                                                                </div>
                                                                </div>  
                                                                </div>
                                                                <div class="col-md-6">  
                                                                 <div class="custom-select" style="width:250px;">
                                                                <div class="form-control"> 
                                                                <select style="width: 100%" class="w3-select"  data-control="select2"   name="emp10" id="emp10" >
                                                                <option></option>
                                                                <?php 
                                                                    $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='204' and employee_status=1 and employee_company='".$_SESSION['login_inov_company_id']."'");
                                                                    while($row= $teams->fetch_assoc()):
                                                                    ?>
                                                                <option
                                                                    class="teams<?php echo $row['employee_id'] ?>"
                                                                    role="<?php echo $row['employee_id']; ?>"
                                                                    value="<?php echo $row['employee_id'] ?>"
                                                                    <?php echo isset($employee_id) && in_array($row['employee_id'],explode(',',$employee_id)) ? "selected" : '' ?>>
                                                                    <?php echo ucwords($row['employee_name']) ?>
                                                                </option>
                                                                <?php endwhile; ?>
                                                                </select>
                                                                    <label>Member 10</label> 
                                                                </div>  
                                                                </div> 
                                                                </div>  
                                                            </div>  
                                                        </div>  
                                                   </div>  
                                                  <div class="col-md-6">    
                                                   <div class="width-6 container-padding"> 
                                                    <img src="../assets/uploads/no-image-available.png" alt=""   id="cimg"  class="grid_image img-responsive imgx" style="display: inline-block;">
                                                    <center>
                                                        <div class="col-sm-10">  <br> 
                                                         <div class="form-control"> 
                                                          <input type="file" class=" w3-select" required style="float: center;position: relative;margin-left:2%;width:346px;" id="customFile" name="img" onchange="displayImg(this,$(this))"/> 
                                                        </div>  </div> 
                                                        <small><i>Image capacity is less than 300Kb</i></small>
                                                    </center> 
                                                </div>  
                                            </div>    
                                            </div>    
                            <div class="d-flex w-100 justify-content-center align-items-center">
                                <input type="submit" name="submit" class="btn btn-outline-success border-success"  value="Save"></input>
                            </div> 
                                        </div>  
                                    </div>  
                                </div>  
                        </form>    
                    </div> 
                </div>                                                                                                                 
            </div>  
                           
            <div class="column side"  style="background-color:#E5E5E5;">
            </div>   
        </div>                                                                 
    </div>  
</section>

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
/*$(document).ready(function () {
    var $selects = $('select');
    $selects.select2();
    $('select').change(function () {
        $('option:hidden', $selects).each(function () {
            var self = this,
                toShow = true;
            $selects.not($(this).parent()).each(function () {
                if (self.value == this.value) toShow = false;
            })
            if (toShow) {
                $(this).removeAttr('disabled');
                $(this).parent().select2();
            }
        });
        if (this.value != "") {
            $selects.not(this).children('option[value=' + this.value + ']').attr('disabled', 'disabled');
            $selects.select2();
        }
    });
})*/
</script>
<script>
$('company_id').prop('disabled', true);
$('company_id option:selected').prop('disabled', true);
$('#company_id').select2('disable');
</script>
        <link rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@x.x.x/dist/select2-bootstrap4.min.css">
        <!-- cdn bootstrap4 --> 
        <!-- js untuk bootstrap4  --> 
        <!-- js untuk select2  -->
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
 
<script type="text/javascript">var x, i, j, l, ll, selElmnt, a, b, c;
/*look for any elements with the class "custom-select":*/
x = document.getElementsByClassName("custom-select");
l = x.length;
for (i = 0; i < l; i++) {
  selElmnt = x[i].getElementsByTagName("select")[0];
  ll = selElmnt.length;
  /*for each element, create a new DIV that will act as the selected item:*/
  a = document.createElement("DIV");
  a.setAttribute("class", "select-selected select-selected-bottom-rounded");
  a.innerHTML = selElmnt.options[selElmnt.selectedIndex].innerHTML;
  x[i].appendChild(a);
  /*for each element, create a new DIV that will contain the option list:*/
  b = document.createElement("DIV");
  b.setAttribute("class", "select-items select-hide");
  for (j = 1; j < ll; j++) {
    /*for each option in the original select element,
    create a new DIV that will act as an option item:*/
    c = document.createElement("DIV");
    c.innerHTML = selElmnt.options[j].innerHTML;
    c.addEventListener("click", function(e) {
        /*when an item is clicked, update the original select box,
        and the selected item:*/
        var y, i, k, s, h, sl, yl;
        s = this.parentNode.parentNode.getElementsByTagName("select")[0];
        sl = s.length;
        h = this.parentNode.previousSibling;
        for (i = 0; i < sl; i++) {
          if (s.options[i].innerHTML == this.innerHTML) {
            s.selectedIndex = i;
            h.innerHTML = this.innerHTML;
            y = this.parentNode.getElementsByClassName("same-as-selected");
            yl = y.length;
            for (k = 0; k < yl; k++) {
              y[k].removeAttribute("class");
            }
            this.setAttribute("class", "same-as-selected");
            break;
          }
        }
        h.click();
    });
    b.appendChild(c);
  }
  x[i].appendChild(b);
  a.addEventListener("click", function(e) {
      /*when the select box is clicked, close any other select boxes,
      and open/close the current select box:*/
      e.stopPropagation();
      closeAllSelect(this);
      this.nextSibling.classList.toggle("select-hide");
      this.classList.toggle("select-arrow-active");
      this.classList.toggle("select-selected-bottom-square");
    });
}
function closeAllSelect(elmnt) {
  /*a function that will close all select boxes in the document,
  except the current select box:*/
  var x, y, i, xl, yl, arrNo = [];
  x = document.getElementsByClassName("select-items");
  y = document.getElementsByClassName("select-selected");
  xl = x.length;
  yl = y.length;
  for (i = 0; i < yl; i++) {
    if (elmnt == y[i]) {
      arrNo.push(i)
    } else {
      y[i].classList.remove("select-arrow-active");
      y[i].classList.remove("select-selected-bottom-square");
    }
  }
  for (i = 0; i < xl; i++) {
    if (arrNo.indexOf(i)) {
      x[i].classList.add("select-hide");
    }
  }
}
/*if the user clicks anywhere outside the select box,
then close all select boxes:*/
document.addEventListener("click", closeAllSelect);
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
// Setting default configuration here or you can set through configuration object as seen below
$.fn.select2.defaults = $.extend($.fn.select2.defaults, {
    allowClear: true, // Adds X image to clear select
    closeOnSelect: true, // Only applies to multiple selects. Closes the select upon selection.
    placeholder: 'Select...',
    minimumResultsForSearch: 15 // Removes search when there are 15 or fewer options
});

$(document).ready(

function () {

    // Single select example if using params obj or configuration seen above
    var configParamsObj = {
        placeholder: 'Select an option...', // Place holder text to place in the select
        minimumResultsForSearch: 3 // Overrides default of 15 set above
    };
    $("#emp1").select2(configParamsObj);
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
$("#example").DataTable({
    "scrollY": "500px",
    "scrollCollapse": true,
    "paging": false,
    "dom": "<'table-responsive'tr>"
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
