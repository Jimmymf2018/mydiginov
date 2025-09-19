<?php 
include 'db_connect.php' ;
 $pages=35; ?>    

<style> 
 
 .column,.col1,.col2  { 
   position: relative;
    /* height:50%;
     height:auto;*/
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
 
 .container-paddingc {
   padding: 1em 2%;
   margin-left: -10px;  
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
    .column.side, .column.middle {
        width: 100%;
        height: 90%;
    } 
    .column.middle {
        width: 50%;
        height: 100%;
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

    .column.side, .column.middle {
        width: 100%;
        height: 90%;
    } 
    .column.middle {
        width: 50%;
        height: 100%;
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
/*
  .scroll {
    background-color: transparent;
    min-width: auto;
    height: 1050px; 
    overflow-x: hidden;
    overflow-y: auto; 
    overflow:auto;
    margin-left: auto;
    margin-right: auto;
  }*/
}
/*
.scroldiv {
  margin-left: auto;
  margin-right: auto;
  overflow-y: scroll;
  overflow-x: hidden;
  width: 100%;
  height: 1200px;
  background-color: wheat;
}*/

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

input[type="checkbox"][disabled] {
  pointer-events: none;
}


select[disabled]:-moz-read-only {
  /* For Firefox */
  pointer-events: none;
}

select[disabled]:read-only {
  pointer-events: none;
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
   margin-left: -5px;  
   margin-right: 10px;  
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

<?php 
/*$project_IDX = substr($id, 3);
$project_IDX = intval(00000);
$project_IDX = "KP-" . ($customer_ID + 1);
*/
$length = 10;    
$code= substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length);  
?>
<style> 
 #datetimepicker1{
  width:190px;
}

 
 </style>

 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<script src="config/js/jquery.dataTables.min.js"></script>
 <script src="config/js/dataTables.bootstrap.min.js"></script>		
 <link rel="stylesheet" href="config/css/dataTables.bootstrap.min.css" />
 <script src="config/js/ajax.js"></script>	
 
 <link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet">            
 
<section style="padding-bottom: 160px; width: auto; margin: 0 auto;"> 
   <div class="scrollable" > 
      <div class="row" style="background-color:#D1D1D1;">
          <div class="column side" style="background-color:#D1D1D1;">
            <br>
            <b><span class="d-flex justify-content-center">Project Register</span></b> <br> 
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                    <img  class="element" src="assets/img/reshot-illustration-team-planning-P437ZH82JA (1).svg" width="206px" fill="none" height="164px">
                   </a> </center><br></span>
            <!--  
           
            <span  class="ms-1 d-none d-sm-inline"> <a href="./index_team.php?page=project_home&pages=7">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                </svg></span><span>Project Registered</span>
            </a>   
   
            <a href="./index_team.php?page=project_register&pages=26" class="d-flex justify-content-center">
                  <span class="ms-1 d-none d-sm-inline">  <svg xmlns="#" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                  <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                  </svg></span>&nbsp;<span class="d-flex"> Create New Project</span>
            </a>   -->
            
            <?php if($_SESSION['login_inov_jabatan'] == 203 && $_SESSION['login_inov_jabatan'] == 207):  ?> 
            <a href="./index_team.php?page=project_register&id=<?php echo$_SESSION['login_id']; ?>&pages=35"  class="d-flex justify-content-center"  style="text-decoration:none">
                 <svg xmlns="#" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                  <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                  </svg></span>&nbsp;<span class="d-flex"> &nbsp;<span class="d-flex"> Create New Project </span>
                </a>
                  <?php endif; ?>
            <br>
            <a href="./index_team.php?page=project_home&id=<?php echo$_SESSION['login_id']; ?>&pages=35"  class="d-flex justify-content-center"  style="text-decoration:none">
                 <svg xmlns="#" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                  <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                  </svg></span>&nbsp;<span class="d-flex"> &nbsp;<span class="d-flex">  Registered Project</span>
                </a>
          
            <br>
          </div> 
          <div class="column middle"  style="background-color:#E5E5E5;position:relative;">  
            <?php
                  
                    $project=$_GET['project'];
                    $tgl=date('Y-m-d H:i:s');
                    $qry = $conn->query("SELECT *,a.project_id as pro,a.teams_id as tim,a.approve1 as app1,a.approve2 as app2, a.reject1 as rjt1,a.reject2 as rjt2  FROM project_list a 
                     LEFT JOIN team_list c ON a.teams_id=c.teams_id 
                     LEFT JOIN schedule_time f ON a.project_id=f.project_id
                     LEFT JOIN company e ON e.company_id=c.company_id  
                     LEFT JOIN m_dept b ON c.dept_id=b.dept_id
                     LEFT JOIN management g ON g.management_id=c.management_id 
                     LEFT JOIN effect h ON a.project_id=h.project_id 
                      WHERE  a.project_id='$project' GROUP BY a.project_id
                     ORDER BY a.id ASC;");
                    while($row= $qry->fetch_assoc()):   
                    $company_sub_name=  $row['company_sub_name'];
                    $dept_name=  $row['dept_name']; 
                    $leader_id=  $row['leader_id']; 
                    $mentor=  $row['mentor']; 
                    $fasilitator_id=  $row['facilitator_id']; 
                    $description=  $row['descrip']; 
                    $management_name=  $row['management_name']; 
                    $management_id=  $row['manager_id']; 
                    $teams_name=  $row['teams_name'];
                    $teams_id=  $row['tim'];
                    $fea=  $row['fea'];
                    $mentor=  $row['mentor'];
                    $project_name=  $row['project_name'];
                    $facilitator_id=  $row['facilitator_id']; 
                    $project_id=  $row['pro']; 
                    $approve1=$row['app1'];
                    $approve2=$row['app2'];
                    $reject1=$row['rjt1'];
                    $reject2=$row['rjt2'];
                    $date_approve1=$row['date_approve1'];
                    $description1=  $row['description1'];
                    $date_approve2=$row['date_approve2'];
                    $description2=  $row['description2'];
                    $secretary_id=  $row['secretary_id']; 
                    $financial_cost=  $row['financial_cost']; 
                    $schedule_plan=  $row['schedule_plan'];
                    $schedule_do=  $row['schedule_do'];
                    $schedule_action=  $row['schedule_action'];
                    $schedule_final=  $row['schedule_final']; 
                    $effect1=$row['effect1']; 
                    $effect2=$row['effect2']; 
                    $effect3=$row['effect3']; 
                    $effect4=$row['effect4']; 
                    $effect5=$row['effect5']; 
                    $effect6=$row['effect6'];

                    ?>  
    
        <div class="slideshow-container "> 
          <div class="mySlides"> 
            <div class="col container-padding">  
              <div class="row">  
                      <div class="report-container"> <br>
                  <div class="table-responsive-md">  
                      <div class="col-md-12"> 
                      <div class="report-header"> 
                          <h3 class="recent-Articles">Project Registration Form</h3>  
                      </div>     
      <form id="form"  class="row g-10" action="update_project_appprove.php" method="POST"   enctype="multipart/form-data"  >  
            <div class="col container-padding">    
                <div class="row "> 
                  <div class="col-md-6">
                      <h6><p style="color:teal"><b>Project</b></p></h6>
                  </div> 
                </div>  
                <div class="col-md-12">
                  <div class="row">
                      <div class="col-md-8">
                          <label  style="color:#0071BC">Project Title</label>
                          <textarea type="text" class="w3-select"  disabled value="<?php echo $project_name; ?>" id="inputPassword"  style="height: 100px"><?php echo $project_name; ?></textarea>
                      </div> 
                      <div class="col-md-4">
                          <label  style="color:#0071BC">Project ID</label>
                          <input type="text" class="w3-select" disabled value="<?php echo $project_id; ?>" id="inputEmail"></input>
                      </div>
                  </div> 
                </div>   
                <div class="col-md-12">
                  <h6><p style="color:teal"><b>Effect Type</b></p></h6> 
                  <div class="row">   
                    <div class="col-md-2">
                      <div class="form-check">
                      <?php if($effect1=='1'){?>
                        <input class="form-check-input" type="checkbox" id="effect_type" name="effect1" disabled value="<?php echo $effect1;?>" checked>
                        <?php } else { ?> 
                        <input class="form-check-input" type="checkbox" id="effect_type" name="effect1" disabled value="">
                        <?php }?>
                        <label class="form-check-label">Productivity</label>
                      </div> 
                    </div>
                    <div class="col-md-2">
                      <div class="form-check">
                      <?php if($effect2=='2'){?>
                        <input class="form-check-input" type="checkbox" id="effect_type" name="effect2" disabled value="<?php echo $effect2;?>" checked>
                        <?php } else { ?> 
                        <input class="form-check-input" type="checkbox" id="effect_type" name="effect2" disabled value="">
                        <?php }?>
                        <label class="form-check-label">Quality</label>
                      </div> 
                    </div>
                    <div class="col-md-2">
                      <div class="form-check">
                      <?php if($effect3=='3'){?>
                        <input class="form-check-input" type="checkbox" id="effect_type" name="effect3" disabled value="<?php echo $effect3;?>" checked>
                        <?php } else { ?> 
                        <input class="form-check-input" type="checkbox" id="effect_type" name="effect3" disabled value="">
                        <?php }?>
                        <label class="form-check-label">Efficiency</label>
                      </div> 
                    </div>
                    <div class="col-md-2">
                      <div class="form-check">
                      <?php if($effect4=='4'){?>
                        <input class="form-check-input" type="checkbox" id="effect_type" name="effect4" disabled value="<?php echo $effect4;?>" checked>
                        <?php } else { ?> 
                        <input class="form-check-input" type="checkbox" id="effect_type" name="effect4" disabled value="">
                        <?php }?>
                        <label class="form-check-label">Safety</label>
                      </div>
                    </div>
                    <div class="col-md-2">
                      <div class="form-check">
                      <?php if($effect5=='5'){?>
                        <input class="form-check-input" type="checkbox" id="effect_type" name="effect5" disabled value="<?php echo $effect5;?>" checked>
                        <?php } else { ?> 
                        <input class="form-check-input" type="checkbox" id="effect_type" name="effect5" disabled value="">
                        <?php }?>
                        <label class="form-check-label">Environment</label>
                      </div> 
                    </div> 
                    <div class="col-md-2">
                      <div class="form-check">
                      <?php if($effect6=='6'){?>
                        <input class="form-check-input" type="checkbox" id="effect_type" name="effect6" disabled value="<?php echo $effect6;?>" checked>
                        <?php } else { ?> 
                        <input class="form-check-input" type="checkbox" id="effect_type" name="effect6" disabled value="">
                        <?php }?>
                        <label class="form-check-label">Other</label>
                      </div> 
                    </div> 
                  </div>   
                </div> 
                
                <div class="col-md-12">
                  <h6><p style="color:teal"><b>Financial Cost</b></p></h6> 
                  <div class="row">   
                <div class="col-md-2">
                      <div class="form-check">
                      <?php if($financial_cost=='1'){?>
                        <input class="form-check-input" type="checkbox" id="effect_type" name="effect5" disabled value="<?php echo $financial_cost;?>" checked>
                        <?php } else { ?> 
                        <input class="form-check-input" type="checkbox" id="effect_type" name="effect5" disabled value="">
                        <?php }?>
                        <label class="form-check-label">Financial</label>
                      </div> 
                    </div> 
                    <div class="col-md-2">
                      <div class="form-check">
                      <?php if($financial_cost=='2'){?>
                        <input class="form-check-input" type="checkbox" id="effect_type" name="effect6" disabled value="<?php echo $financial_cost;?>" checked>
                        <?php } else { ?> 
                        <input class="form-check-input" type="checkbox" id="effect_type" name="effect6" disabled value="">
                        <?php }?>
                        <label class="form-check-label">Non-Financial</label>
                      </div> 
                    </div> 
                  </div> 
                </div> 

                <div class="col-md-12">
             <br>
                    <div class="row">  
                  <h6><p style="color:teal"><b>Teams Name</b></p></h6> 
                      <?php
                      $fakultas = mysqli_query($conn,"SELECT * FROM team_list a LEFT JOIN  teams_sheet b 
                                                      ON a.teams_id=b.teams_id 
                                                      WHERE a.teams_id='$teams_id' GROUP BY a.teams_id");
                      while($raw= $fakultas->fetch_assoc()):  
                            ?> 
                            <input class="form-control w3-select" style="background-color:white" name="teams_name" id="teams_name" value="<?php echo $raw['teams_name']; ?>" disabled>
                      <?php endwhile; ?>  
                  </div>
                </div> 

                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-6">
                          <label for="inputState"  style="color:#0071BC">Promotor</label>  	 
                          <?php 
                            $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$management_id'");
                            while($raw= $teams->fetch_assoc()):
                            ?>
                            <input class="form-control w3-select  form-select-solid" style="background-color:white" name="management_id" id="management_id" value="<?php echo $raw['employee_name']; ?>" disabled>
                            <?php endwhile; ?>  
                        </div>  
                        <div class="col-md-6">
                          <label for="inputState"  style="color:#0071BC">Fasilitator</label>  	 
                          <?php 
                            $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$fasilitator_id'");
                            while($raw= $teams->fetch_assoc()):
                            ?>
                            <input class="form-control w3-select  form-select-solid" style="background-color:white" name="management_id" id="management_id" value="<?php echo $raw['employee_name']; ?>" disabled>
                            <?php endwhile; ?>  
                        </div>     
                         <div class="col-md-6">
                          <label for="inputState"  style="color:#0071BC">Secretary</label>  	 
                          <?php 
                            $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$secretary_id'");
                            while($raw= $teams->fetch_assoc()):
                            ?>
                            <input class="form-control w3-select  form-select-solid" style="background-color:white" name="management_id" id="management_id" value="<?php echo $raw['employee_name']; ?>" disabled>
                            <?php endwhile; ?>  
                        </div>  
                        <div class="col-md-6">
                          <label for="inputState"  style="color:#0071BC">FEA</label>  	 
                          <?php 
                            $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$fea'");
                            while($raw= $teams->fetch_assoc()):
                            ?>
                            <input class="form-control w3-select  form-select-solid" style="background-color:white" name="fea" id="fea" value="<?php echo $raw['employee_name']; ?>" disabled>
                            <?php endwhile; ?>  
                        </div>  
                        <div class="col-md-6">
                          <label for="inputState" style="color:#0071BC">Mentor</label>  	 
                          <?php 
                            $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$mentor'");
                            while($raw= $teams->fetch_assoc()):
                            ?>
                            <input class="form-control w3-select  form-select-solid" style="background-color:white" name="mentor" id="mentor" value="<?php echo $raw['employee_name']; ?>" disabled>
                            <?php endwhile; ?>  
                        </div> 
                        <div class="col-md-6">
                          <label for="inputState" style="color:#0071BC">Teams Leader</label>  	 
                          <?php 
                            $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$leader_id'");
                            while($raw= $teams->fetch_assoc()):
                            ?>
                            <input class="form-control w3-select  form-select-solid" style="background-color:white" name="leader_id" id="leader_id" value="<?php echo $raw['employee_name']; ?>" disabled>
                            <?php endwhile; ?>  
                        </div> 
                    </div>     
                </div>       
                <?php
                  $fakultas = mysqli_query($conn,"SELECT * FROM team_list a LEFT JOIN  teams_sheet b 
                                ON a.teams_id=b.teams_id 
                                WHERE a.teams_id='$teams_id' GROUP BY a.teams_id");
                  while($raw= $fakultas->fetch_assoc()): 
                  $emp1=$raw['emp1'];
                  $emp2=$raw['emp2'];
                  $emp3=$raw['emp3'];
                  $emp4=$raw['emp4'];
                  $emp5=$raw['emp5'];
                  $emp6=$raw['emp6'];
                  $emp7=$raw['emp7'];
                  $emp8=$raw['emp8'];
                  $emp9=$raw['emp9'];
                  $emp10=$raw['emp10']; 
                  $facilitator_id=$raw['facilitator_id'];
                ?>      
                  <div class="col-md-12">   
                <div class="row">     
                <div class="inputText">
                        <br>  <div style="color:teal"><b>Members</b></div>      
                        <div class="col width-8 container-padding_team">     
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-6">
                          <?php 
                            $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$emp1'");
                            while($raw= $teams->fetch_assoc()):
                            ?>
                            <input class="form-control w3-select  form-select-solid" style="background-color:white" name="fea" id="fea" value="<?php echo $raw['employee_name']; ?>" disabled>
                            <?php endwhile; ?>  
                        </div>  
                        <div class="col-md-6">
                          <?php 
                            $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$emp2'");
                            while($raw= $teams->fetch_assoc()):
                            ?>
                            <input class="form-control w3-select  form-select-solid" style="background-color:white" name="fea" id="fea" value="<?php echo $raw['employee_name']; ?>" disabled>
                            <?php endwhile; ?>  
                        </div>    
                        <div class="col-md-6">
                          <?php 
                            $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$emp3'");
                            while($raw= $teams->fetch_assoc()):
                            ?>
                            <input class="form-control w3-select  form-select-solid" style="background-color:white" name="fea" id="fea" value="<?php echo $raw['employee_name']; ?>" disabled>
                            <?php endwhile; ?>  
                        </div>  
                        <div class="col-md-6">
                          <?php 
                            $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$emp4'");
                            while($raw= $teams->fetch_assoc()):
                            ?>
                            <input class="form-control w3-select  form-select-solid" style="background-color:white" name="fea" id="fea" value="<?php echo $raw['employee_name']; ?>" disabled>
                            <?php endwhile; ?>  
                        </div>  
                        <div class="col-md-6">
                          <?php 
                            $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$emp5'");
                            while($raw= $teams->fetch_assoc()):
                            ?>
                            <input class="form-control w3-select  form-select-solid" style="background-color:white" name="fea" id="fea" value="<?php echo $raw['employee_name']; ?>" disabled>
                            <?php endwhile; ?>  
                        </div>  
                       
                        <div class="col-md-6">
                          <?php 
                            $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$emp6'");
                            while($raw= $teams->fetch_assoc()):
                            ?>
                            <input class="form-control w3-select  form-select-solid" style="background-color:white" name="fea" id="fea" value="<?php echo $raw['employee_name']; ?>" disabled>
                            <?php endwhile; ?>  
                        </div>  
                        
                        <div class="col-md-6">
                          <?php 
                            $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$emp7'");
                            while($raw= $teams->fetch_assoc()):
                            ?>
                            <input class="form-control w3-select  form-select-solid" style="background-color:white" name="fea" id="fea" value="<?php echo $raw['employee_name']; ?>" disabled>
                            <?php endwhile; ?>  
                        </div>    
                     
                        <div class="col-md-6">
                          <?php 
                            $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$emp8'");
                            while($raw= $teams->fetch_assoc()):
                            ?>
                            <input class="form-control w3-select  form-select-solid" style="background-color:white" name="fea" id="fea" value="<?php echo $raw['employee_name']; ?>" disabled>
                            <?php endwhile; ?>  
                        </div>  
                     
                        <div class="col-md-6">
                          <?php 
                            $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$emp9'");
                            while($raw= $teams->fetch_assoc()):
                            ?>
                            <input class="form-control w3-select  form-select-solid" style="background-color:white" name="fea" id="fea" value="<?php echo $raw['employee_name']; ?>" disabled>
                            <?php endwhile; ?>  
                        </div>  
                         
                        <div class="col-md-6">
                          <?php 
                            $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$emp6'");
                            while($raw= $teams->fetch_assoc()):
                            ?>
                            <input class="form-control w3-select  form-select-solid" style="background-color:white" name="fea" id="fea" value="<?php echo $raw['employee_name']; ?>" disabled>
                            <?php endwhile; ?>  
                        </div>   
                        </div>   
                </div>  
                </div>  
                 
                      <h6><p style="color:teal"><b>Schedule</b></p></h6>  
                          <div class="row">
                              <div class="col-md-3"> 
                                <div class="inputText"  style="color:#0071BC">Plan</div>
                                <input type="date" id="datetimepicker1" class="form-control w3-select" name="schedule_plan" id="schedule_plan" value="<?php echo $schedule_plan; ?>" required="required" value="<?php echo $schedule_plan; ?>"  style="text-align:center;background-color:white;margin-bottom:5px" disabled>
                                </div>  
                              <div class="col-md-3"> 
                                <div class="inputText"  style="color:#0071BC">Do</div>
                                <input type="date" id="datetimepicker1" class="form-control w3-select" name="schedule_do" id="schedule_do" value="<?php echo $schedule_do; ?>" required="required" value="<?php echo $schedule_do; ?>"  style="text-align:center;background-color:white;margin-bottom:5px" disabled>
                                </div>  
                            <div class="col-md-3"> 
                                <div class="inputText"  style="color:#0071BC">Check</div>
                                <input type="date" id="datetimepicker1" class="form-control w3-select" name="schedule_action" id="schedule_action" value="<?php echo $schedule_action; ?>" required="required" value="<?php echo $schedule_action; ?>"  style="text-align:center;background-color:white;margin-bottom:5px" disabled>
                                </div>  
                            <div class="col-md-3"> 
                                <div class="inputText"  style="color:#0071BC">Action</div>
                                <input type="date" id="datetimepicker1" class="form-control w3-select" name="schedule_action" id="schedule_action" value="<?php echo $schedule_final; ?>" required="required"  style="text-align:center;background-color:white;margin-bottom:5px" disabled>
                                </div> 
                          </div>   
                <div class="col-md-12" >
                    <div class="row">
                          <div class="col-sm-12"> 
                          <label for="inputAddress" class="form-label"><b>Problem Statement</b></label> 
                          <textarea type="text" class="w3-select form-select-solid" id="inputAddress" col="6" disabled><?php echo $description; ?></textarea>
                          </div>   
                    </div>  
                </div> 
            </div> 
              <div class="row"> 
                    <br>     
                    <div class="col-12">
                    <br>  
                    <div class="modal-footer">
                      <?php  if($_SESSION['login_inov_jabatan']==203 && $_SESSION['login_inov_emp']==$facilitator_id){ ?> 
                            <?php if($approve1==0 ){?>    
                            <input type="button"  class="btn btn-outline-success border-success" data-bs-toggle="modal" data-bs-target="#feedback-modal"   value="Approve"></input> 
                            <input type="button"  class="btn btn-outline-danger border-danger" data-bs-toggle="modal" data-bs-target="#feedback-reject"   value="Reject"></input> 
                            <?php } else {}?> <?php } ?>

                            
                           <?php if($_SESSION['login_inov_jabatan']==205 && $_SESSION['login_inov_emp']==$mentor){ ?> 
                            <?php if($approve2==0 ){?>    
                            <input type="button"  class="btn btn-outline-success border-success" data-bs-toggle="modal" data-bs-target="#feedback-modal"   value="Approve"></input> 
                            <input type="button"  class="btn btn-outline-danger border-danger" data-bs-toggle="modal" data-bs-target="#feedback-reject"   value="Reject"></input> 
                            <?php } else {}?> <?php } ?>

                            <?php if($_SESSION['login_inov_jabatan']==207 && $_SESSION['login_inov_emp']==$management_id){ ?> 
                            <?php if($approve2==0 && $approve1==1  ){?>    
                            <input type="button"  class="btn btn-outline-success border-success" data-bs-toggle="modal" data-bs-target="#feedback-modal"   value="Approve"></input> 
                            <input type="button"  class="btn btn-outline-danger border-danger" data-bs-toggle="modal" data-bs-target="#feedback-reject"   value="Reject"></input> 
                            <?php } else {}?> 
                            <?php } ?> 
                             <a class="btn btn-outline-secondary border-secondary"  href="./index_team.php?page=project_home&pages=35">Close</a>
                               
                             </div> 
                                                          </div>  
                        <!-- 
                             <input type="button" class="btn btn-outline-secondary border-secondary"  data-bs-toggle="modal" data-bs-target="#editModal" value="Edit"></input>
                          <input type="submit" name="submit" class="btn btn-outline-success border-success"  value="Save"></input>
                            &nbsp;
                            <input type="submit" name="submit"   class="btn btn-outline-primary border-primary"  value="Register"></input> -->
                            &nbsp;  
                         <!--   <?php if($_SESSION['login_inov_jabatan']==206  || $_SESSION['login_inov_jabatan']==203 ){ ?>      
                            <input type="button"  class="btn btn-outline-success border-success" data-bs-toggle="modal" data-bs-target="#feedback-modal"   value="Approve"></input> 
                            <input type="button"  class="btn btn-outline-danger border-danger" data-bs-toggle="modal" data-bs-target="#feedback-reject"   value="Reject"></input> 
                          
                            &nbsp; <?php } ?> 
                            <br> -->
                </div> 
              </div>
          </div> 
      <?php endwhile; ?> 
        </form>    
           </div>  
      <br>
       
 <div class="modal" class="modal fade" tabindex="-1" id="feedback-modal" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" >
      <div class="modal-header  w3-teal">
        <h1 class="modal-title fs-5" id="myModalLabel">Approve Project </h1>
      </div>
        <div class="modal-body" style="background-color:#ebf2df;position:relative;">
              <?php if( $_SESSION['login_inov_jabatan']==203){ ?>     
               <form class="feedback" action="update_project_approve2.php" name="feedback" method="POST"   enctype="multipart/form-data"  >   
              <?php } elseif( $_SESSION['login_inov_jabatan']==207) { ?>
               <form class="feedback" action="update_project_approve3.php" name="feedback" method="POST"   enctype="multipart/form-data"  >    
               <?php }else{} ?>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           
                         <input type="text" hidden name="project_id" class="form-control"  value="<?php echo isset($project_id) ? $project_id : '' ?>">
                         <input type="text" hidden name="leader_id" class="form-control"  value="<?php echo isset($leader_id) ? $leader_id : '' ?>">
                         <input type="text" hidden name="facilitator_id" class="form-control"  value="<?php echo isset($facilitator_id) ? $facilitator_id : '' ?>">
                        
                        <span for="" class="input-group">Project Name </span>
                        <input type="text" name="teams_name" class="form-control" disabled value="<?php echo isset($project_name) ? $project_name : '' ?>">
                            
                        <span for="" class="input-group">Leader Name </span> 
                        <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$leader_id'"); 
                                            while($row1= $qry1->fetch_assoc()): ?> 
                       <input type="text" class="form-control" name="management_name" id="management_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required" disabled>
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
</div> 
</div> 
</div> 
</div> 
<div class="modal" class="modal fade" tabindex="-1" id="feedback-reject" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" >
      <div class="modal-header modal-header-danger">
        <h1 class="modal-title fs-5" id="myModalLabel">Reject Project </h1>
      </div>
        <div class="modal-body" style="background-color:#ebf2df;position:relative;">
        <?php if($_SESSION['login_inov_jabatan']=='203' && $_SESSION['login_inov_emp']==$fasilitator_id){?>
            <form class="feedback" action="update_project_reject.php" name="feedback" method="POST"   enctype="multipart/form-data"  >                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
           <?php } else if($_SESSION['login_inov_jabatan']=='207') { ?>
            <form class="feedback" action="update_project_reject2.php" name="feedback" method="POST"   enctype="multipart/form-data"  >                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
           <?php } else {?> 
            <form>
            <?php } ?>
                          <input type="text" hidden name="project_id" class="form-control"  value="<?php echo isset($project_id) ? $project_id : '' ?>">
                         <input type="text" hidden name="management_id" class="form-control"  value="<?php echo isset($management_id) ? $management_id : '' ?>">
                         <input type="text" hidden name="facilitator_id" class="form-control"  value="<?php echo isset($facilitator_id) ? $facilitator_id : '' ?>">
                         <input type="text" hidden name="leader_id" class="form-control"  value="<?php echo isset($leader_id) ? $leader_id : '' ?>">
                       
                        <span for="" class="input-group">Project Name </span>
                        <input type="text" name="teams_name" class="form-control" disabled value="<?php echo isset($project_name) ? $project_name : '' ?>">
                            
                        <span for="" class="input-group">Leader Name </span> 
                          <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$leader_id'"); 
                                            while($row1= $qry1->fetch_assoc()): ?> 
                       <input type="text" class="form-control" name="management_name" id="management_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required" disabled>
                         <?php endwhile; ?>   
                        <span for="" class="input-group">Note</span>			
                        <textarea id="desc_reject" name="desc_reject"  class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
                   
                        <div class="modal-footer"> 
                            <div align="right">
                            <button type="submit" class="btn btn-outline-danger border-danger"   name="submit" >Reject</button> 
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
</div> 
                                <?php endwhile; ?>   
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
    $(document).ready(function(){
        $('#example').DataTable();
    });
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
