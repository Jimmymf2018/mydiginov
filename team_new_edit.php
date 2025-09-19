<?php 
include 'db_connect.php' ;
 $pages=8; ?> 
 <?php 
 $length=10;
$code= substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length); 
?>  

<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.2/css/select2.min.css" />
<link rel="stylesheet" type="text/css" href="https://select2.github.io/select2-bootstrap-theme/css/select2-bootstrap.css">

<script src="https://code.jquery.com/jquery-2.2.0.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.2/js/select2.min.js"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
 <style>   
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
  border-left: 5px solid #0071BC; 
  background-color: var(--Border-color); 
  color: white; 
  cursor: pointer; 
} 
.option1:hover { 
  border-left: 5px solid #0071BC; 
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
	color: #0071BC;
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
 
</style> 
<!--
<link rel="stylesheet" href="https://raw.githubusercontent.com/t0m/select2-bootstrap-css/bootstrap3/select2-bootstrap.css">-->
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

<link rel="stylesheet" href="http://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.css" /> 
        <section >  
            <div class="scroll"   style="height:550px;max-width:100%;overflow:auto;overflow-x: hidden;" >
             <div class="row"  style="background-color:#D1D1D1;">
            <div class="column side" style="background-color:#D1D1D1;">  <br>
                   <br>
                    <b><span class="d-flex justify-content-center">Team Register</span></b> <br>
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""><!-- <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-microsoft-teams  text-success" style="font-size:5rem" viewBox="0 0 16 16">
                        <path d="M9.186 4.797a2.42 2.42 0 1 0-2.86-2.448h1.178c.929 0 1.682.753 1.682 1.682v.766Zm-4.295 7.738h2.613c.929 0 1.682-.753 1.682-1.682V5.58h2.783a.7.7 0 0 1 .682.716v4.294a4.197 4.197 0 0 1-4.093 4.293c-1.618-.04-3-.99-3.667-2.35Zm10.737-9.372a1.674 1.674 0 1 1-3.349 0 1.674 1.674 0 0 1 3.349 0Zm-2.238 9.488c-.04 0-.08 0-.12-.002a5.19 5.19 0 0 0 .381-2.07V6.306a1.692 1.692 0 0 0-.15-.725h1.792c.39 0 .707.317.707.707v3.765a2.598 2.598 0 0 1-2.598 2.598h-.013Z"/>
                        <path d="M.682 3.349h6.822c.377 0 .682.305.682.682v6.822a.682.682 0 0 1-.682.682H.682A.682.682 0 0 1 0 10.853V4.03c0-.377.305-.682.682-.682Zm5.206 2.596v-.72h-3.59v.72h1.357V9.66h.87V5.945h1.363Z"/>
                    </svg> -->
                    <img  class="element" src="../assets/img/Icon_Team.svg" width="206px" height="134px">
                   </a> </center><br></span>
                     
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
                    <?php 
                    $i = 1;
                    $where = "";
                    $teams = $_GET['teams'];
                    if($_SESSION['login_jabatan'] == 206){
                        $where = " where manager_id = '{$_SESSION['login_inov_id']}' ";
                    }elseif($_SESSION['login_jabatan'] == 3){
                        $where = " where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_inov_id']}]%' ";
                    }
                    $qry = $conn->query("SELECT a.teams_id,a.teams_name,b.dept_name,a.management_id as mgr,a.slogan_teams,e.company_id,b.dept_id,e.company_sub_name,a.facilitator_id,a.secretary_id,
                                        a.file_image,a.leader_id,a.slogan_teams,a.emp1,a.emp2,a.emp3,a.emp4,a.emp5,a.emp6,a.emp7,a.emp8,a.emp9,a.emp10,e.company_name
                                        ,a.approve1,a.date_approve1,a.description1,a.approve2,a.date_approve2,a.description2,a.date_created
                                        FROM team_list a 
                                        LEFT JOIN employee d ON a.facilitator_id=d.employee_id OR a.secretary_id=d.employee_id oR a.leader_id=d.employee_id
                                        LEFT JOIN m_dept b ON a.dept_id=b.dept_id   
                                        LEFT JOIN company e ON e.company_id=a.company_id  
                                        LEFT JOIN teams_sheet f ON f.teams_id=a.teams_id  
                                        WHERE a.teams_id =trim('$teams') and a.company_id='".$_SESSION['login_inov_company_id']."'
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
                    $management_id=$row['mgr'];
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

                    $approve2=$row['approve2'];
                    $date_approve1=$row['date_approve1'];
                    $description1=  $row['description1'];
                    $date_approve2=$row['date_approve2'];
                    $description2=  $row['description2'];
 
                    ?>        
                    <div class="column middle"  style="background-color:#E5E5E5;">   
    <div class="slideshow-container "> 
        <div class="mySlides"> 
            <form id="form"  class="row g-10" action="update_team.php" method="POST" id="manage-team" enctype="multipart/form-data"  >  
               <div class="col width-8 container-padding">   
             <div class="row">       
                      <div class="col"> 
                             <div class="report-container"> <br>
                              <div class="report-header"> 
                                  <h3 class="recent-Articles">Edit Registration Team</h3>  
                              </div>  
                            <input type="text" hidden id="teams_id"  name="teams_id" class="form-control" readonly value="<?php echo isset($teams_id) ? $teams_id : '' ?>">
                            <input type="text" hidden id="file_dok"  name="file_dok" class="form-control" readonly value="<?php echo isset($file_dok) ? $file_dok : '' ?>">
                            <br>
                            <div class="col-md-12">
                            <div class="row">  
                                 <div class="table-responsive-md"> 
                                    <div class="row">
                                        <div class="col-md-6"> 
                                            <div class="form-control"> 
                                                <input type="text" class="w3-select" id="teams_name" name="teams_name" value="<?php echo $teams_name; ?>" >
                                                <label>Team name</label>
                                            </div>   
                                        </div>
                                    <!----> 
                                     <div class="col-md-2"> 
                                            <div class="form-control"> 
                                                <input type="text" class="w3-select" value="<?php echo $date_created; ?>"  id="tgl_dev"  name="tgl_dev"  placeholder="Date Created Teams"  class="input" >
                                                <label>Development Date</label>
                                             </div>  
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-control"> 
                                                    <select  style="width: 100%" class="w3-select" aria-label="Default select example"   name="company_id" id="company_id" >
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM company WHERE  company_id='".$_SESSION['login_inov_company_id']."'");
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
                                                <label>Company</label></div>
                                            </div> 
                                        <div class="col-md-2">
                                            <div class="form-control">
                                                    <select  style="width: 100%" class="w3-select"  data-placeholder="Select an Department"
                                                        name="dept_id" id="dept_id" >
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM m_dept WHERE dept_company='".$_SESSION['login_inov_company_id']."'");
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
                                                <label>Department</label></div>
                                            </div>
                                        </div>    
                                </div>   
                            </div>  
                            <br>  
                            <div class="row">   
                                        <div class="col-md-12">
                                <div class="form-control">
                                    <input type="text" class="w3-select" value="<?php echo $slogan_teams; ?>"  name="slogan_teams" placeholder="Slogan Teams" >
                                    <label>Teams Slogan</label>
                                </div>  
                            </div>  
                            </div>  
                            <br>
                            <div class="row">  
                                <div class="table-responsive-md"> 
                                    <div class="row"> 
                                        <div class="col-md-3">
                                                   <div class="form-control">
                                                        <select style="width: 100%" class=" w3-select" data-control="select2" name="secretary_id" id="secretary_id" >
                                                            <option></option>
                                                            <?php 
                                                                $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='202'  and employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                                    <label>Secretary</label> 
                                                </div>
                                        </div> 
                                        <div class="col-md-3">
                                                   <div class="form-control">
                                                        <select style="width: 100%" class="w3-select" data-control="select2"  name="leader_id" id="leader_id" >
                                                            <option></option>
                                                            <?php 
                                                                $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='201'and employee_company='".$_SESSION['login_inov_company_id']."' ");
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
                                                        <label>Leader</label> 
                                                </div>
                                        </div>  
                                        <div class="col-md-3">
                                                   <div class="form-control">
                                                    <select style="width: 100%" class="w3-select" aria-label="Default select example"  name="facilitator_id" id="facilitator_id" >
                                                                <option></option>
                                                                <?php 
                                                                    $teams = $conn->query("SELECT * FROM employee WHERE  employee_jabat='203' and employee_status=1 and employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                        <div class="col-md-3">
                                                   <div class="form-control">
                                                        <select style="width: 100%" class="w3-select"  name="management_id" id="management_id" >
                                                            <option></option>
                                                            <?php 
                                                                $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='207' and employee_status=1 and employee_company='".$_SESSION['login_inov_company_id']."' ");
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
                                                    <label>Promotor</label> 
                                                    </div>
                                        </div>  
                                    </div> 
                                </div>  
                                <div class="row">
                                    <div class="col-md-7 width-7 container-paddingx" >   
                                            <div class="row">   
                                        <div class="inputText">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Members</div>
                                                <div class="p-2">
                                                    <div class="row"> 
                                                        <div class="col-md-6">  
                                                            <ol id="ticketNoteList">
                                                            <li>
                                                                 <div class="form-control">
                                                                    <select style="width: 100%" class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 1" name="emp1" id="emp1" >
                                                                            <option></option>
                                                                            <?php
                                                                                if($_SESSION['login_jabatan']=='206' ){
                                                                            ?>
                                                                             <?php 
                                                                                $teams = $conn->query("SELECT * FROM employee  WHERE employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                                                            <?php 
                                                                                }else{
                                                                             ?> <?php 
                                                                             $teams = $conn->query("SELECT * FROM employee WHERE  employee_jabat='204' and employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                                                            <?php } ?>
                                                                        </select> 
                                                                </li>
                                                            </ol> 
                                                        </div>
                                                        <div class="col-md-6">  
                                                            <ol id="ticketNoteList">
                                                                <li >
                                                                 <div class="form-control">
                                                                <select style="width: 100%" class=" w3-select" aria-label="Default select example" data-placeholder="Select an Member 2" name="emp2" id="emp2" >
                                                                    <option></option>
                                                                    <?php 
                                                                        $teams = $conn->query("SELECT * FROM employee");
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
                                                                 <div class="form-control">
                                                                <select style="width: 100%" class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 3" name="emp3" id="emp3" >
                                                                        <option></option>
                                                                        <?php 
                                                                            $teams = $conn->query("SELECT * FROM employee WHERE  employee_jabat='204' and employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                                                      <label> </label> 
                                                        </li>
                                                        </ol>
                                                    </div>
                                                    <div class="col-md-6"> 
                                                        <ol id="ticketNoteList">
                                                            <li> 
                                                                 <div class="form-control">
                                                            <select style="width: 100%" class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 4" name="emp4" id="emp4" >
                                                                <option></option>
                                                                <?php 
                                                                    $teams = $conn->query("SELECT * FROM employee WHERE  employee_jabat='204' and employee_company='".$_SESSION['login_inov_company_id']."' ");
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
                                                                      <label> </label> 
                                                            </li>
                                                        </ol> 
                                                    </div> 
                                                    </div>  
                                                    <div class="row"> 
                                                    <div class="col-md-6"> 
                                                        <ol id="ticketNoteList">
                                                            <li> 
                                                           <div class="form-control">
                                                            <select style="width: 100%" class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 5" name="emp5" id="emp5" >
                                                                <option></option>
                                                                <?php 
                                                                    $teams = $conn->query("SELECT * FROM employee WHERE  employee_jabat='204' and  employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                                                      <label> </label> 
                                                            </li>
                                                        </ol> 
                                                    </div>  
                                                    <div class="col-md-6"> 
                                                        <ol id="ticketNoteList">
                                                        <li > 
                                                                 <div class="form-control">
                                                                <select style="width: 100%" class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 6" name="emp6" id="emp6" >
                                                                        <option></option>
                                                                        <?php 
                                                                            $teams = $conn->query("SELECT * FROM employee WHERE  employee_jabat='204' and employee_company='".$_SESSION['login_inov_company_id']."' ");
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
                                                                      <label> </label> 
                                                        </li>
                                                        </ol>
                                                    </div>
                                                    </div>  
                                                    <div class="row"> 
                                                    <div class="col-md-6"> 
                                                        <ol id="ticketNoteList">
                                                            <li> 
                                                                 <div class="form-control">
                                                            <select style="width: 100%" class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 7" name="emp7" id="emp7" >
                                                                <option></option>
                                                                <?php 
                                                                    $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='204' and employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                                                      <label> </label> 
                                                            </li>
                                                        </ol> 
                                                    </div>   
                                                    <div class="col-md-6"> 
                                                        <ol id="ticketNoteList">
                                                        <li> 
                                                                 <div class="form-control">
                                                        <select style="width: 100%" class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 8" name="emp8" id="emp8" >
                                                                <option></option>
                                                                <?php 
                                                                    $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='204' and employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                                                      <label> </label> 
                                                        </li>
                                                        </ol>
                                                    </div>
                                                    </div>  
                                                    <div class="row"> 
                                                    <div class="col-md-6"> 
                                                        <ol id="ticketNoteList">
                                                            <li> 
                                                                 <div class="form-control">
                                                            <select style="width: 100%" class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 9" name="emp9" id="emp9" >
                                                                <option></option>
                                                                <?php 
                                                                    $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='204' and  employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                                                      <label> </label> 
                                                            </li>
                                                        </ol> 
                                                    </div> 
                                                    <div class="col-md-6"> 
                                                        <ol id="ticketNoteList">
                                                            <li> 
                                                                 <div class="form-control">
                                                                <select style="width: 100%" class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 10" name="emp10" id="emp10">
                                                                    <option></option>
                                                                    <?php 
                                                                        $teams = $conn->query("SELECT * FROM employee WHERE employee_jabat='204' and employee_company='".$_SESSION['login_inov_company_id']."'");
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
                                                                      <label> </label> 
                                                            </li>
                                                        </ol> 
                                                    </div> 
                                                </div>
                                            </div> 
                                        </div> 
                                    </div> 
                                    <div class="col-md-4">  
                                            <div class="form-control">   
                                                <img src="../assets/uploads/tim/<?php echo $file_dok; ?>" alt=""   id="cimg" class="grid_image img-responsive">
                                                <input type="file" class="form-control" id="customFile" name="img" onchange="displayImg(this,$(this))"/>  
                                           </div> 
                                    </div>     
                                </div>  
            <div class="d-flex w-100 justify-content-center align-items-center"> 
                    
                        <input type="submit" name="submit" class="btn btn-outline-success border-success"  value="Update"></input>
                       
                        <a class="btn btn-outline-secondary border-secondary"  href="./index_team.php?page=team_home&pages=35">Back</a>
                    <?php   endwhile; ?>   
                    </div> 
                </form>     
            </div> 
        </div>    
                            </div>    
                    </div>    
                </div> 
            <br> 
</section>
        <link rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@x.x.x/dist/select2-bootstrap4.min.css">
        <!-- cdn bootstrap4 --> 
        <!-- js untuk bootstrap4  --> 
        <!-- js untuk select2  -->
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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