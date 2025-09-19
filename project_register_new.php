<?php 
include 'db_connect.php' ;
 $pages=35; ?>    

<style>  
/*
 .column,.col1,.col2  { 
   position: relative;
    /* height:50%;* /
     height:auto;
   }
*/
 .width-6x {
   display: inline-block;
   position: relative;
   width: 35%;
   float: left; 
 }
  
 .width-7x {
   display: inline-block;
   position: relative;
   width: 60%;
   float: center; 
 } 
 
.container-padding {
  padding: 1em 2%;
  margin-left:60px;
  transition:0.5s ease-in;
  position: center;
}
 
.container-paddingc {
  padding: 1em 2%;
  margin-left:10px;
  margin-right:20px;
  transition:0.5s ease-in;
  position: left;
  width: 30%;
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
    margin-left:10px;
    }

    
  .column.side, .column.middle {
    width: 100%;
    height: 100%; 
   transition:0.5s ease-in;
  } 
    
  .container-paddingc {
    padding: 1em 2%;
    margin-left:-10px;
    margin-right:20px;
    transition:0.5s ease-in;
    position: center;
    width: 30%;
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
  .column.side, .column.middle {
    width: 100%;
    height: 100%; 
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


.select2-container--default .select2-selection--single,
.select2-selection .select2-selection--single {
    border: 0px solid #d2d6de;
    border-radius: 0;
    padding: 6px 12px;
    transition:0.5s ease-in;
    height: 34px
}

.select2-container--default .select2-selection--single {
    background-color: #fff;
    border: 0px solid #aaa;
    transition:0.5s ease-in;
    border-radius: 4px
}

.select2-container .select2-selection--single {
    box-sizing: border-box;
    cursor: pointer;
    display: block;
    height: 28px;
    user-select: none;
    transition:0.5s ease-in;
    -webkit-user-select: none
}

.select2-container .select2-selection--single .select2-selection__rendered {
    transition:0.5s ease-in;
    padding-right: 10px
}

.select2-container .select2-selection--single .select2-selection__rendered {
    padding-left: 0;
    padding-right: 0;
    height: auto;
    transition:0.5s ease-in;
    margin-top: -3px
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #444;
    transition:0.5s ease-in;
    line-height: 28px
}

.select2-container--default .select2-selection--single,
.select2-selection .select2-selection--single {
    border: 0px solid #d2d6de;
    border-radius: 0 !important;
    padding: 6px 12px;
    transition:0.5s ease-in;
    height: 40px !important
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 26px;
    position: absolute;
    top: 6px !important;
    right: 1px;
    transition:0.5s ease-in;
    width: 22px
} 

</style>

<style>
* { 
  margin: 0; 
  padding: 0; 
  box-sizing: border-box; 
  /*font-family: "Poppins", sans-serif; */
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
   margin-left: 5px;  
   margin-right: -20px;  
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
 

.form-control input:focus + label span ,
.form-control input:valid + label span{
	color: #0071BC;
	transform: translateY(-30px);
}
 
.form-control2 input:focus + label span ,
.form-control2 input:valid + label span{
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
$code= substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length); */ 
?> 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>

 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<script src="../config/js/jquery.dataTables.min.js"></script>
 <script src="../config/js/dataTables.bootstrap.min.js"></script>		
 <link rel="stylesheet" href="config/css/dataTables.bootstrap.min.css" />
 <script src="../config/js/ajax.js"></script>	
 <link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet">            
 

 <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>
<section> 
<div class="scroll" style="height:550px;max-width:100%;overflow:auto;overflow-x: hidden;">
      <div class="row" style="background-color:#D1D1D1;">
          <div class="column side" style="background-color:#D1D1D1;">
            <br>
            <b><span class="d-flex justify-content-center">Project Register</span></b> <br> 
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                    <img  class="element" src="assets/img/reshot-illustration-startup-meeting-2B4Z5PCXW3.svg" width="206px" height="244px">
                   </a> </center><br></span>  
   
            <a href="./index_team.php?page=project_register&pages=26" class="d-flex justify-content-center"  style="text-decoration:none">
                  <span class="ms-1 d-none d-sm-inline">  <svg xmlns="#" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                  <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                  </svg></span>&nbsp;<span class="d-flex"> Create New Project</span>
            </a>   
                    <br>
            <a href="./index_team.php?page=project_home&pages=8" class="d-flex justify-content-center"  style="text-decoration:none">
                  <span class="ms-1 d-none d-sm-inline">  <svg xmlns="#" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                  <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                  </svg></span>&nbsp;<span class="d-flex"> Registered Project </span>
            </a>  <!-- --> 
                  
          </div>  
          <br>
          <div class="column middle"  style="background-color:#E5E5E5;position:relative;">   
        
        <div class="slideshow-container "> 
          <div class="mySlides"> 
          <form id="form"  class="row g-10" action="save_project.php" method="POST"   enctype="multipart/form-data"  >  
          <input type="text" class="form-control" hidden id="company_id" name="company_id" value="<?php echo $_SESSION['login_company_id'];?>" readonly>
                  <div class="col width-6 container-paddingc ">  
                    <div class="row">  
                      <div class="report-container"> <br>
                              <div class="report-header"> 
                                  <h3 class="recent-Articles">New Project Registration Form</h3>  
                              </div>    <br>
                        <div class="col-md-12">   
                            <div class="row">  
                                    
                                      <div class="col-md-9"> 
                                        <div class="form-control">  
                                                <select class="w3-select" name="project_name" id="project_name" required>
                                                  <option value=""></option> 
                                                      <?php
                                                            $proj2 = mysqli_query($conn,"SELECT * FROM project_list a 
                                                                                    INNER JOIN project_final b ON a.project_id=b.project_id 
                                                                                    WHERE a.teams_id='".$_GET['teams_id']."' AND   a.company_id='".$_SESSION['login_company_id']."' 
                                                                                    ORDER BY a.project_id DESC");  //DATEDIFF(CURDATE(), b.date_created) = 30   and 
                                                                $jumlah = mysqli_num_rows($proj2);  
                                                              while($pew = mysqli_fetch_array($proj2)){
                                                              $next_title = $pew['next_title'];  
                                                      ?> 
                                                      <option value="<?php echo $pew['next_title'] ?>"><?php echo $pew['next_title']; ?></option>
                                                    <?php    }  ?>
                                                </select>    
                                                <label style="color:#0071BC">Project name</label> 
                                             
                                            </div>
                                          </div>
                                          <div class="col-md-3">   
                                              <div class="form-control2">  
                                          <?php 
                                          $length = 15;    
                                          $count= $conn->query("SELECT  max(SUBSTRING( project_id, length( project_id) -1 )) as tot  FROM project_list WHERE company_id='".$_SESSION['login_company_id']."'"); 
                                          while($pow= $count->fetch_assoc()):
                                          $ngen = $pow['tot'];
                                          $run = sprintf("%'.05d\n", $ngen+1);
                                          $comp= $_SESSION['login_company_subname_title'] ;  
                                          $project_id= substr(('P'.$comp.date("y").$run),0,$length);
                                          ?>
                                         <input type="text" class="w3-select" id="project_id" name="project_id" value="<?php echo  $project_id;?>" readonly> 
                                          <?php endwhile; ?>
                                                <label style="color:#0071BC">Project ID</label>
                                            </div>
                                          </div>
                                        </div>    
                          <div class="row">
                              <div class="col-md-12"> 
                              <div class="inputText" style="color:#0071BC">Effect Type</div>
                                <div class="table-responsive-md"> 

                                          <div class="row p-2 border" style="background-color:#91d3ff">
                                          <div class="col-md-2"> 
                                          <input  class="radioeffect btn-xl " type="checkbox" id="chk1" name="effect1" value="1" onclick="checkit(this);">
                                          <label class="btn btn-outline-default  rounded-0 btn-md"  for="chk1">Productivity</label>
                                          </div> 
                                          <div class="col-md-2"> 
                                          <input class="radioeffect btn-xl" type="checkbox" id="chk2" name="effect2" value="2" onclick="checkit(this);">
                                          <label class="btn btn-outline-default rounded-0 btn-md"  for="chk2">Quality</label>
                                          </div> 
                                          <div class="col-md-2">   
                                          <input class="radioeffect btn-xl" type="checkbox" id="chk3" name="effect3" value="3" onclick="checkit(this);">
                                          <label class="btn btn-outline-default rounded-0 btn-md"  for="chk3">Efficiency</label>
                                          </div> 
                                          <div class="col-md-2">   
                                          <input class="radioeffect btn-xl" type="checkbox" id="chk4" name="effect4" value="4" onclick="checkit(this);">
                                          <label class="btn btn-outline-default rounded-0 btn-md" for="chk4">Safety</label>
                                          </div> 
                                          <div class="col-md-2">   
                                          <input class="radioeffect btn-xl" type="checkbox" id="chk5" name="effect5" value="5" onclick="checkit(this);">
                                          <label class="btn btn-outline-default rounded-0 btn-md"  for="chk5">Environment</label>
                                          </div>  
                                          <div class="col-md-2">   
                                          <input class="radioeffect btn-xl" type="checkbox" id="chk6" name="effect6" value="6" onclick="checkit(this);">
                                          <label class="btn btn-outline-default rounded-0 btn-md"  for="chk6">Others</label>
                                          </div> 
                                           <!-- <div class="col-md-2"> 
                                              <div class="form-control"> 
                                                <input class="form-check-input btn-outline-primary single-checkbox" type="checkbox" name="effect1" value="1"> 
                                                <label>Productivity</label>
                                              </div>
                                            </div> 
                                            <div class="col-md-2"> 
                                              <div class="form-control"> 
                                                <input class="form-check-input btn-outline-primary single-checkbox" type="checkbox"  name="effect2" value="2"> 
                                                <label>Quality</label>
                                              </div>
                                            </div> 
                                            <div class="col-md-2"> 
                                              <div class="form-control"> 
                                                <input class="form-check-input btn-outline-primary single-checkbox" type="checkbox"  name="effect3" value="3"> 
                                                <label>Cost</label>
                                              </div>
                                            </div> 
                                            <div class="col-md-2"> 
                                              <div class="form-control"> 
                                                <input class="form-check-input btn-outline-primary  single-checkbox" type="checkbox"  name="effect4" value="4"> 
                                                <label>Safety</label>
                                              </div>
                                            </div> 
                                            <div class="col-md-2"> 
                                              <div class="form-control"> 
                                                <input class="form-check-input btn-outline-primary  single-checkbox" type="checkbox"  name="effect5" value="5"> 
                                                <label>Environment</label>
                                              </div>
                                            </div>
                                            <div class="col-md-2"> 
                                              <div class="form-control"> 
                                                <input class="form-check-input btn-outline-primary  single-checkbox" type="checkbox"  name="effect6" value="6"> 
                                                <label>Others</label>
                                              </div>
                                            </div>-->
                                          </div> 
                                         </div> 
                                         </div>  
                                </div>  
                          </div>  
                          <div class="row"> 
                            <div class="col-md-12"> 
                            <br>   
                              <div class="form-control"> 
                                   <textarea type="text" class="w3-select" col="3" id="description" name="description" required></textarea> 
                                   <label style="color:#0071BC">Problem Statement</label>
                               </div>  
                          </div>     

                                <div class="row">
                                   <div class="col-md-8">  
                                       <label style="color:#0071BC">Financial Benefit</label>
                                       <br>
                                        <div class="table-responsive-md">  
                                          <div class="row">
                                          <div class="col-md-4"> 
                                          <input class="radioCheck btn-xl " type="checkbox" id="cost1" name="cost" value="1" onclick="check(this);">
                                          <label class="btn btn-outline-default  rounded-0 btn-md"  for="cost1">Financial </label>
                                          </div> 
                                          <div class="col-md-4"> 
                                          <input class="radioCheck btn-xl" type="checkbox" id="cost2" name="cost" value="2" onclick="check(this);">
                                          <label class="btn btn-outline-default rounded-0 btn-md"  for="cost2">Non-Financial</label>
                                          </div> 
                                         </div> 
                                      </div>  
                                    </div>  
                                </div>  


                          <div class="row">   
                              <div class="col-md-12"> 
                              <div class="form-control"> <br> 
                                    <select class="w3-select selectmenu" data-control="select2" name="teams_id" id="teams_id"  onChange="getState(this.value);" required>
                                        <option value=""></option>
                                        <?php
                                            $fakultas = mysqli_query($conn,"select * from team_list a LEFT JOIN teams_sheet b ON a.teams_id=b.teams_id WHERE a.approve2=1 and  b.company_id='".$_SESSION['login_inov_company_id']."' GROUP BY a.teams_id");
                                            while($f = mysqli_fetch_array($fakultas)){
                                            ?>
                                            <option value="<?php echo $f['teams_id'] ?>"><?php echo $f['teams_name']; ?></option>
                                            <?php } ?>
                                    </select>  
                                  <label style="color:#0071BC">Teams Executor</label>
                                </div> 
                                  <div class="row">  
                                        <div id="div_1" class="col-md-2 foo">
                                            <div class="form-control"> 
                                              <input type="text"  class="w3-select" value="Promotor"   readonly></input>
                                              </div>
                                        </div>
                                        <div id="div_2" class="col-md-2 foo">
                                            <div class="form-control"> 
                                            <input type="text"  class="w3-select" value="Secretary"  readonly></input> 
                                              </div>
                                        </div>
                                        <div id="div_3" class="col-md-2 foo">
                                            <div class="form-control"> 
                                            <input type="text"  class="w3-select" value="Facilitator"   readonly></input> 
                                              </div>
                                        </div>
                                        <div id="div_4" class="col-md-2 foo">
                                            <div class="form-control"> 
                                              <input type="text"  class="w3-select" value="Leader"   readonly></input> 
                                              </div>
                                        </div>                                        
                                        <div id="div_5" class="col-md-2 foo">
                                            <div class="form-control"> 
                                            <input type="text"  class="w3-select" value="Member"  readonly></input> 
                                              </div>
                                        </div>  
                                        <div id="div_5" class="col-md-2 foo">
                                            <div class="form-control"> 
                                              <input type="text"  class="w3-select" value="Member" readonly></input> 
                                              </div>
                                        </div>   
                                  </div>  
                                  <div class="row">                                       
                                        <div id="div_4" class="col-md-2 foo">
                                            <div class="form-control"> 
                                              <input type="text"  class=" w3-select" value="Member" readonly></input> 
                                              </div>
                                        </div>                                        
                                        <div id="div_4" class="col-md-2 foo">
                                            <div class="form-control"> 
                                              <input type="text"  class=" w3-select" value="Member" readonly></input> 
                                              </div>
                                        </div>                                        
                                        <div id="div_4" class="col-md-2 foo">
                                            <div class="form-control"> 
                                            <input type="text"  class="w3-select" value="Member" readonly></input> 
                                              </div>
                                        </div>                                        
                                        <div id="div_4" class="col-md-2 foo">
                                            <div class="form-control"> 
                                              <input type="text"  class="w3-select" value="Member" readonly></input>
                                              </div> 
                                        </div>                                    
                                        <div id="div_4" class="col-md-2 foo">
                                            <div class="form-control"> 
                                            <input type="text"  class="w3-select" value="Member" readonly></input> 
                                              </div>
                                        </div>
                                        <div id="div_4" class="col-md-2 foo">
                                            <div class="form-control"> 
                                              <input type="text"  class="w3-select" value="Member" readonly></input> 
                                              </div>
                                        </div> 
                                  </div>   
                              </div>  
                          </div>  
                                  <div id="employee-data"></div>  
                          <div class="row">  
                              <div class="col-md-6">
                                 <div class="form-control"> 
                                    <select class="w3-select" aria-label="Default select example" data-placeholder="Select an FEA" name="fea" id="fea" required>
                                        <option></option>
                                        <?php 
                                            $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='209' and employee_company='".$_SESSION['login_company_id']."'");
                                            while($row= $teams->fetch_assoc()):
                                            ?>
                                        <option
                                            class="teams<?php echo $row['employee_id'] ?>"
                                            role="<?php echo $row['employee_id']; ?>"
                                            value="<?php echo $row['employee_id'] ?>"
                                            <?php echo isset($mentor) && in_array($row['employee_id'],explode(',',$mentor)) ? "selected" : '' ?>>
                                            <?php echo ucwords($row['employee_name']) ?>
                                        </option>
                                        <?php endwhile; ?>
                                    </select>   
                                <label style="color:#0071BC">Select FEA</label></div>  
                              </div>  
                                <div class="col-md-6">  
                                            <div class="form-control"> 
                                            <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Mentor" name="mentor" id="mentor" required>
                                                <option></option>
                                                <?php 
                                                    $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='205' and employee_company='".$_SESSION['login_company_id']."'");
                                                    while($row= $teams->fetch_assoc()):
                                                    ?>
                                                <option
                                                    class="teams<?php echo $row['employee_id'] ?>"
                                                    role="<?php echo $row['employee_id']; ?>"
                                                    value="<?php echo $row['employee_id'] ?>"
                                                    <?php echo isset($mentor) && in_array($row['employee_id'],explode(',',$mentor)) ? "selected" : '' ?>>
                                                    <?php echo ucwords($row['employee_name']) ?>
                                                </option>
                                                <?php endwhile; ?>
                                            </select>   
                                <label style="color:#0071BC">Select  Mentor</label></div>   
                              </div> 
                          </div>  
                                    <br>
                          <div class="row"> 
                                <div class="col-md-12">  <br>
                                <label style="color:#0071BC;font-size:17px">Schedule</label>

                                <div class="row"> 
                              <div class="col-md-3 p-2 border" value="plan">   <label> Plan</label>
                                      <div class="form-control"> 
                                          <input type="date" class="form-control  w3-select inDate" name="schedule_plan" id="schedule_plan" value="" required="required"  style="background-color:white;margin-bottom:5px">
                                        
                                     </div>
                                 </div>     
                                  <div class="col-md-3 p-2 border">  <label > Do</label> 
                                          <div class="form-control"> 
                                          <input type="date" class="form-control  w3-select inDate" name="schedule_do" id="schedule_do" value="" required="required"  style="background-color:white;margin-bottom:5px">
                                        
                                        </div>
                                    </div>     
                                    <div class="col-md-3 p-2 border">  <label>Check & Action</label>
                                          <div class="form-control"> 
                                          <input type="date" class="form-control  w3-select inDate" name="schedule_action" id="schedule_action" value="" required="required"  style="background-color:white;margin-bottom:5px">
                                        
                                        </div>
                                    </div>     
                                
                                      <div class="col-md-3 p-2 border"><label>Final</label>
                                            <div class="form-control"> 
                                            <input type="date" class="form-control  w3-select inDate" name="schedule_final" id="schedule_final" value="" required="required"  style="background-color:white;margin-bottom:5px">
                                          
                                          </div>
                                      </div>  
                               </div>    
                          </div>    
                      </div>  
                     <div class="d-flex w-100 justify-content-center align-items-center"> 
                     <br>&nbsp;<input type="submit" name="submit" class="btn btn-outline-success border-success"  value="Save"></input>
                    </div> 
            </div> 
        </form> 
         </div>        
        </div>       
      </div>
  </section>   
  
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>


<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>  
<script src="https://cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>
  

<script>
/*function getState(val) {
    var teams_id = $("#teams_id").val(); 
    if(teams_id) {
        $.ajax({
            type: "GET",
            url: "ajaxFinal.php",
            data:{"teams_id": teams_id},
            success: function(data){ 
             // alert(data)
             if(data=1){
             Swal.fire({
                      title: '성공적으로',
                      text: 'Continue Title Project Final',
                      imageUrl: '../assets/img/logo_login.png', 
                      text: 'Continue Title Project Final $project_id',
                      imageWidth: 400,
                      imageHeight: 100,
                      imageAlt: 'ILC',
                      animation: false
                    }).then(function() {  
                      window.location.href = 'index_team.php?page=project_home&pages=8';
                      }) ; 
                    }else{ 
                       href = 'index_team.php?page=project_home&pages=8';
                    }
                  }

              //  $("#projectx").html(data);
              
        });  
      }
}*/
</script>
<script>
  function check(input)
    {    	
    	var checkboxes = document.getElementsByClassName("radioCheck");    	
    	for(var i = 0; i < checkboxes.length; i++)
    	{
    		//uncheck all
    		if(checkboxes[i].checked == true)
    		{
    			checkboxes[i].checked = false;
    		}
    	} 
    	if(input.checked == true)
    	{
    		input.checked = false;
    	}
    	else
    	{
    		input.checked = true;
    	}	
    }
</script>

<script>
  function checkit(input)
    {    	
    	var checkboxes = document.getElementsByClassName("radioeffect");   
//$('input[type=checkbox]').change(function(e){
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
//})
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
var now = new Date();

var day = ("0" + now.getDate()).slice(-2);
var month = ("0" + (now.getMonth() + 1)).slice(-2);

var today = now.getFullYear()+"-"+(month)+"-"+(day) ;

$('#schedule_plan').val(today);
$('#schedule_do').val(today);
$('#schedule_action').val(today);
$('#schedule_final').val(today); 
 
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
</script> 