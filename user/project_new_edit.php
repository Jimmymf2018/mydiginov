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
  background-color: #0071BC; 
  color: white; 
  border-radius: 4px; 
}

/*** Table Styles **/

.table-fill {
  background:  #0071BC;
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
 <link rel="stylesheet" href="config/css/dataTables.bootstrap.min.css" />
 <script src="config/js/ajax.js"></script>	
 <link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet">            
 

 <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>


 <?php 
 ?>

<section> 
<div class="scroll"   style="height:550px;max-width:100%;overflow:auto;overflow-x: hidden;">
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
            <?php   
                    $project=$_GET['project'];
                    $tgl=date('Y-m-d H:i:s');
                    $qry = $conn->query("SELECT * ,a.project_id as pro,a.teams_id as tim,a.reject1 as rej1,a.reject2 as rej2 FROM project_list a 
                    LEFT JOIN team_list c ON a.teams_id=c.teams_id 
                     LEFT JOIN schedule_time f ON a.project_id=f.project_id
                     LEFT JOIN company e ON e.company_id=c.company_id  
                     LEFT JOIN m_dept b ON c.dept_id=b.dept_id
                     LEFT JOIN management g ON g.management_id=a.manager_id 
                     LEFT JOIN effect h ON a.project_id=h.project_id  
                      WHERE  a.project_id IN ('$project') AND a.reject1 =1 OR a.reject2 =1 AND a.company_id='".$_SESSION['login_inov_company_id']."'
                        GROUP BY  a.project_id
                     ORDER BY a.id ASC;");
                    while($row= $qry->fetch_assoc()):   
                    $company_sub_name=  $row['company_sub_name'];
                    $dept_name=  $row['dept_name']; 
                    $description=  $row['descrip']; 
                    $management_name=  $row['management_name']; 
                    $management_id=  $row['manager_id']; 
                    $teams_name=  $row['teams_name'];
                    $teams_id=  $row['tim'];
                    $fea=  $row['fea'];
                    $mentor=  $row['mentor'];
                    $secretary_id=  $row['secretary_id'];
                    $project_name=  $row['project_name'];
                    $facilitator_id=  $row['facilitator_id']; 
                    $project_id=  $row['pro']; 
                    $approve1=$row['approve1'];
                    $reject1=$row['rej1'];
                    $reject2=$row['rej2'];
                    $desc_reject1=$row['desc_reject1'];
                    $desc_reject2=$row['desc_reject2'];
                    $date_approve1=$row['date_approve1'];
                    $description1=  $row['description1'];
                    $date_approve2=$row['date_approve2'];
                    $description2=  $row['description2'];
                    $leader_id=  $row['leader_id']; 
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

                    if($reject1==1){

                      echo "<script type='text/javascript'>
                      $(document).ready(function() {
                      swal({ 
                          title: '수표 거부됨 - Project Rejected',
                          allowOutsideClick: false,
                          imageUrl: 'assets/img/logo_login.png',
                          text: 'Description : $desc_reject1',
                          type: 'error' 
                      }).then(function() { 
                          window.location.href =reload();
                          })}); 
                      </script>";                        
                        } elseif( $reject2==1){echo "<script type='text/javascript'>
                          $(document).ready(function() {
                          swal({ 
                              title: '수표 거부됨 - Project Rejected',
                              allowOutsideClick: false,
                              imageUrl: 'assets/img/logo_login.png',
                              text: 'Description : $desc_reject2',
                              type: 'error' 
                          }).then(function() { 
                              window.location.href =reload();
                              })}); 
                          </script>"; 
                        }else{}
                    ?> 
        <div class="row">  
              <div class="report-container"> <br>
                  <div class="report-header"> 
                      <h3 class="recent-Articles">EDIT PROJECT REGISTRATION FORM</h3>  
                     </div>   <br>
                          <?php if($reject1==1 || $reject2==1){?> 
                    <p style="color:red"><b>REJECTED</b></p></h6></legend>
                    <?php }else{}?>
                   <form id="form"  class="row g-10" action="update_project.php" method="POST"   enctype="multipart/form-data"  >  
                   <input type="text" class="form-control" hidden id="company_id" name="company_id" value="<?php echo $_SESSION['login_inov_company_id'];?>" readonly>
                   <div class="row"> 
                   <div class="col-md-12"> 
                   <div class="row">  
                        <div class="col-md-12"> 
                           <div class="row">  
                                <div class="col-md-9"> 
                                   <div class="form-control">
                                    <input type="text" class="form-control w3-select" placeholder="Project Name" id="project_name" name="project_name" value="<?php echo $project_name; ?>">
                                
                                    <label style="color:#0071BC">Project name </label>                                    
                                     </div>
                                  </div> 
                                <div class="col-md-3"> 
                                    <div class="inputText" style="color:#0071BC">Project ID</div>
                                    <input type="text" class="form-control w3-select" id="project_id" name="project_id" value="<?php echo $project_id;?>" readonly>
                                </div>  
                        <div class="col-md-12">   
                                    <label style="color:#0071BC">Effect Type </label>  
                                <div class="table-responsive-md">  
                          <div class="row p3">   
                            <!--<div class="col-md-2">
                              <div class="form-check">
                              <?php if(!empty($effect1)){?>
                                <input class="btn-xl" type="checkbox" id="effect_type" name="effect1" readonly value="<?php echo $effect1;?>" checked>
                                <?php } else { ?> 
                                <input class="btn-xl" type="checkbox" id="effect_type" name="effect1" readonly value="">
                                 <?php }?>
                                <label class="btn btn-outline-default  rounded-0 btn-md">Productivity</label>
                              </div> 
                            </div>
                            <div class="col-md-2"> 
                              <?php if($effect2=='2'){?>
                                <input class="btn-xl" type="checkbox" id="effect_type" name="effect2" readonly value="<?php echo $effect2;?>" checked>
                                <?php } else { ?> 
                                <input class="btn-xl" type="checkbox" id="effect_type" name="effect2" readonly value="">
                                <?php }?>
                                <label class="btn btn-outline-default  rounded-0 btn-md">Quality</label> 
                            </div>
                            <div class="col-md-2"> 
                              <?php if($effect3=='3'){?>
                                <input class="btn-xl" type="checkbox" id="effect_type" name="effect3" readonly value="<?php echo $effect3;?>" checked>
                                <?php } else { ?> 
                                <input class="btn-xl" type="checkbox" id="effect_type" name="effect3" readonly value="">
                                <?php }?>
                                <label class="btn btn-outline-default  rounded-0 btn-md">Cost</label> 
                            </div>
                            <div class="col-md-2"> 
                              <?php if($effect4=='4'){?>
                                <input class="btn-xl" type="checkbox" id="effect_type" name="effect4" readonly value="<?php echo $effect4;?>" checked>
                                <?php } else { ?> 
                                <input class="btn-xl" type="checkbox" id="effect_type" name="effect4" readonly value="">
                                <?php }?>
                                <label class="btn btn-outline-default  rounded-0 btn-md">Safety</label>
                              </div> 
                            <div class="col-md-2"> 
                              <?php if($effect5=='5'){?>
                                <input class="btn-xl" type="checkbox" id="effect_type" name="effect5" readonly value="<?php echo $effect5;?>" checked>
                                <?php } else { ?> 
                                <input class="btn-xl" type="checkbox" id="effect_type" name="effect5" readonly value="">
                                <?php }?>
                                <label class="btn btn-outline-default  rounded-0 btn-md">Environment</label>
                              </div>  
                            <div class="col-md-2"> 
                            <?php if($effect6=='6'){?>
                              <input class="btn-xl" type="checkbox" id="effect_type" name="effect6" readonly value="<?php echo $effect6;?>" checked>
                              <?php } else { ?> 
                              <input class="btn-xl" type="checkbox" id="effect_type" name="effect6" readonly value="">
                              <?php }?>
                              <label class="btn btn-outline-default  rounded-0 btn-md">Other</label>
                            </div> --> 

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

                          </div>   
                        </div>  
                        <div class="col-md-12"> 
                          <br>   
                                <div class="inputText"  style="color:#0071BC">Problem Statement</div>
                                  <textarea type="text" class="w3-input w3-border-0 is-valid" col="3" id="description" name="description" value="<?php echo $description;?>" ><?php echo $description;?></textarea>
                              
                                </div>     
                                        <div class="row">
                                  <div class="col-md-12"> 
                                      <div class="inputText"  style="color:#0071BC">Teams Executor</div>  
                                        <select  style="width: 100%" class="form-control selectmenu" name="teams_id" id="teams_id"  aria-label="Default select example"  >
                                                    <option></option>
                                                    <?php 
                                                        $teams = $conn->query("SELECT * FROM team_list WHERE company_id='".$_SESSION['login_inov_company_id']."'");
                                                        while($row= $teams->fetch_assoc()):
                                                        ?>
                                                    <option
                                                        class="teams<?php echo $row['teams_id'] ?>"
                                                        role="<?php echo $row['teams_id']; ?>"
                                                        value="<?php echo $row['teams_id'] ?>"
                                                        <?php echo isset($teams_id) && in_array($row['teams_id'],explode(',',$teams_id)) ? "selected" : '' ?>>
                                                        <?php echo ucwords($row['teams_name']) ?>
                                                    </option>
                                                    <?php endwhile; ?>
                                                </select>
                                <div class="table-responsive-md"> 
                                        <div class="row">
                                          <div class="col-md-12"> 
                                            <div class="row">
                                                <div class="col-md-6">  
                                                    <div style="color:#0071BC">Promotor :
                                                        <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Promotor" name="management_id" id="management_id" style="background-color:#FFFFF1" >
                                                            <option></option>
                                                            <?php 
                                                                $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='207' and  employee_company='".$_SESSION['login_inov_company_id']."'");
                                                                while($row= $teams->fetch_assoc()):
                                                                ?>
                                                            <option
                                                                class="teams<?php echo $row['employee_id'] ?>"
                                                                role="<?php echo $row['employee_id']; ?>"
                                                                value="<?php echo $row['employee_id'] ?>"
                                                                <?php echo isset($management_id) && in_array($row['employee_id'],explode(',',$management_id)) ? "selected" : '' ?>>
                                                                <?php echo ucwords($row['employee_name']) ?>
                                                            </option>
                                                            <?php endwhile; ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-md-6">  
                                                    <div style="color:#0071BC">Secretary :
                                                    <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Secretary" name="secretary_id" id="secretary_id" style="background-color:#FFFFF1" >
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='202' and employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                            </div>   
                                            <div class="row"> 
                                                <div class="col-md-6">  
                                                    <div style="color:#0071BC"> Facilitator :  
                                                    <select class="w3-select" aria-label="Default select example" data-placeholder="Select an FEA" name="facilitator_id" id="facilitator_id" style="background-color:#FFFFF1" >
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='203' and employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                                <div class="col-md-6"> 
                                                <div  style="color:#0071BC"> Leader :  
                                                    <select class="w3-select" aria-label="Default select example" data-placeholder="Select an FEA" name="leader_id" id="leader_id" style="background-color:#FFFFF1" >
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM employee  WHERE employee_jabat='201' and employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                            </div> 
                                        <br> <div  style="color:#0071BC"> Member :</div>
                                            <div class="row">                          
                                                <div  class="col-md-6">
                                                <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 1" name="emp1" id="emp1">
                                                    <option></option>
                                                        <?php 
                                                        $teams = $conn->query("SELECT * FROM employee where employee_jabat='204' and employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                              </div>                                    
                                                <div  class="col-md-6"> 
                                                <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 2" name="emp2" id="emp2">
                                                    <option></option>
                                                        <?php 
                                                        $teams = $conn->query("SELECT * FROM employee where employee_jabat='204' and employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                                </div>  
                                            </div>     
                                            <div class="row">                                    
                                                <div  class="col-md-6">  
                                                <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 3" name="emp3" id="emp3">
                                                    <option></option>
                                                        <?php 
                                                        $teams = $conn->query("SELECT * FROM employee where employee_jabat='204' and employee_company='".$_SESSION['login_inov_company_id']."' ");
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
                                                </div>                                   
                                                <div class="col-md-6">  
                                                <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 4" name="emp4" id="emp4">
                                                    <option></option>
                                                        <?php 
                                                        $teams = $conn->query("SELECT * FROM employee where employee_jabat='204' and employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                                </div>  
                                            </div>    
                                            <div class="row">    
                                                <div id="div_10" class="col-md-6">  
                                               <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 5" name="emp5" id="emp5">
                                                    <option></option>
                                                        <?php 
                                                        $teams = $conn->query("SELECT * FROM employee where employee_jabat='204' and employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                                </div>             
                                                <div id="div_10" class="col-md-6">  
                                                <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 6" name="emp6" id="emp6">
                                                    <option></option>
                                                        <?php 
                                                        $teams = $conn->query("SELECT * FROM employee where employee_jabat='204' and employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                                </div>  
                                            </div>   
                                            <div class="row">                                     
                                                <div  class="col-md-6">  
                                                <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 7" name="emp7" id="emp7">
                                                    <option></option>
                                                        <?php 
                                                        $teams = $conn->query("SELECT * FROM employee where employee_jabat='204' and employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                                </div>                           
                                                <div   class="col-md-6">  
                                                <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 8" name="emp8" id="emp8">
                                                    <option></option>
                                                        <?php 
                                                        $teams = $conn->query("SELECT * FROM employee where employee_jabat='204' and employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                                  </div>
                                            </div>    
                                            <div class="row">                            
                                                <div  class="col-md-6"> 
                                                <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 9" name="emp9" id="emp9">
                                                    <option></option>
                                                        <?php 
                                                        $teams = $conn->query("SELECT * FROM employee where employee_jabat='204' and employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                                </div>                                        
                                                <div  class="col-md-6"> 
                                                <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 10" name="emp10" id="emp10">
                                                    <option></option>
                                                        <?php 
                                                        $teams = $conn->query("SELECT * FROM employee where employee_jabat='204' and employee_company='".$_SESSION['login_inov_company_id']."' ");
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
                                                  </div>
                                                </div>   
                                            </div>    
                                        </div>   
                                        <br>
                                  <div id="employee-data"></div>
                                   <div class="col-md-12">
                                        <div class="row">      
                                          <div class="col-md-6"> 
                                              <div class="inputText" style="color:#0071BC">FEA
                                          <!--  <input  class="form-control"  style="background-color:white;margin-bottom:-36px;"><label id="leader_id"></label></input> -->
                                                  <select class="w3-select" aria-label="Default select example" data-placeholder="Select an FEA" name="fea" id="fea">
                                                    <option></option>
                                                    <?php 
                                                        $teams = $conn->query("SELECT * FROM employee ");
                                                        while($row= $teams->fetch_assoc()):
                                                        ?>
                                                    <option
                                                        class="teams<?php echo $row['employee_id'] ?>"
                                                        role="<?php echo $row['employee_id']; ?>"
                                                        value="<?php echo $row['employee_id'] ?>"
                                                        <?php echo isset($fea) && in_array($row['employee_id'],explode(',',$fea)) ? "selected" : '' ?>>
                                                        <?php echo ucwords($row['employee_name']) ?>
                                                    </option>
                                                    <?php endwhile; ?>
                                                </select>   
                                              </div>
                                        </div> 
                                      <div class="col-md-6"> 
                                      <div class="inputText" style="color:#0071BC">Mentor
                                      <!--  <input  class="form-control"  style="background-color:white;margin-bottom:-36px;"><label id="leader_id"></label></input> -->
                                        <select class="w3-select" aria-label="Default select example" data-placeholder="Select an Mentor" name="mentor" id="mentor">
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM employee ");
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
                                      </div> 
                                      </div> 
                                  </div>  
                                <div class="col-md-12">  
                                  <h6><p  style="color:#0071BC"><b>Schedule</b></p></h6>   
                                    <div class="row"> 
                                          <div class="col-md-6">
                                            <div>
                                                <div class="inputText"  style="color:#0071BC">Plan</div>
                                                <input type="date" class="w3-select" name="schedule_plan" id="schedule_plan" value="<?php echo $schedule_plan;?>" required="required"   style="background-color:white;margin-bottom:5px">
                                            </div>
                                          
                                            <div> <!--  class="p-2 border bg-light"-->
                                                <div class="inputText" style="color:#0071BC">Do</div>
                                                <input type="date" class="w3-select" name="schedule_do" id="schedule_do" value="<?php echo $schedule_do;?>" required="required"   style="background-color:white;margin-bottom:5px">
                                            </div>
                                          </div>     
                                          <div class="col-md-6">
                                            <div>
                                                <div class="inputText" style="color:#0071BC">Check & Action</div>
                                                <input type="date" class="w3-select" name="schedule_action" id="schedule_action" value="<?php echo $schedule_action;?>" required="required"  style="background-color:white;margin-bottom:5px">
                                            </div>
                                          
                                            <div>
                                                <div class="inputText" style="color:#0071BC">Final Report</div>
                                                <input type="date" class="w3-select" name="schedule_final" id="schedule_final" value="<?php echo $schedule_final;?>" required="required"  style="background-color:white;margin-bottom:5px">
                                            </div>
                                          </div>  
                                    </div>  
                                </div>  
                                </div>  
                            </div>  
                            <br>
      <div class="d-flex w-100 justify-content-center align-items-center">
          <input type="submit" name="submit" class="btn btn-outline-success border-success"  value="Update"></input>  
           <a class="btn btn-outline-secondary border-secondary"  href="./index_team.php?page=project_home&pages=3"">Back</a>
         </div> 
                      </div>  
                 </div>  
              </div>    
              </form> 
                                    <?php endwhile; ?>   
          </div>      
        </div>    
      <br>  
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
              text: 'Allowed only 2!', 
            }).then(function() { 
                        window.location.href = './index_team.php?page=project_new_edit&project='+$project;
                        });
   }
})/**/
</script>
<script>
    $(document).ready(function(){
        $('#example').DataTable();
    });
</script>
 
<script>
  /*function checkit(input)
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
                        window.location.href = './index_team.php?page=project_new_edit&project='.$project;
                        });
   }
//})
    }*/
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
/*var now = new Date();

var day = ("0" + now.getDate()).slice(-2);
var month = ("0" + (now.getMonth() + 1)).slice(-2);

var today = now.getFullYear()+"-"+(month)+"-"+(day) ;

$('#schedule_plan').val(today);
$('#schedule_do').val(today);
$('#schedule_action').val(today);
$('#schedule_final').val(today); 
 */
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