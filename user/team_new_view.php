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
}

.container-madding { 
  padding: 1em 1%;
    margin-top:55px;
}

.container-paddingx {
  padding: 1em 2%;
  margin-left:-35px;
  transition:0.5s ease-in;
  position: left;
} 
.grid_image {
  width:128%;
  height:70%;
  object-fit:cover;
  transition:0.5s ease-in;
  margin-top:40px; 
  margin-right:20px; 
  left:20px;
  top: -Xpx;
  z-index: 99;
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
    .width-7 {
    display: inline-block;
    position: relative;
    width: 80%;
    float: center;
    margin-left:160px;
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
    .width-7 {
    display: inline-block;
    position: relative;
    width: 80%;
    float: center;
    margin-left:10px;
    }
    .grid_image {
    width:50%;
    height:50%;
    object-fit:cover;
    transition:0.5s ease-in;
        }

    .container-madding { 
    padding: 0.1em 1%;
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
    .width-7 {
    display: inline-block;
    position: relative;
    width: 80%;
    float: center;
    margin-left:10px;
    }
    .grid_image {
    width:70%;
    height:70%;
    object-fit:cover;
    transition:0.5s ease-in;
    }
 
    .container-madding { 
     padding: 1em 1%;
    margin-top:-65px;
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
}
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
    }
    .img-fluid {
        max-width: 100%; 
        height: auto;
    }

    /*placeholder*/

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
    /*select2*/ 
.form-control {
    border-radius: 2;
    box-shadow: none;
    border-color: #d2d6de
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
    border: 1px solid #d2d6de;
    border-radius: 0;
    padding: 6px 12px;
    height: 34px
}

.select2-container--default .select2-selection--single {
    background-color: #fff;
    border: 1px solid #aaa;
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
    border: 1px solid #d2d6de;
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
.selectRow {
    display : block;
    padding : 20px;
}
.select2-container {
    width: 200px;
}

.select2-drop-active{
    margin-top: -25px;
}
</style>  
<!--
<link rel="stylesheet" href="https://raw.githubusercontent.com/t0m/select2-bootstrap-css/bootstrap3/select2-bootstrap.css">-->
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
        <section >  
            <div class="scroll"   style="height:550px;max-width:100%;overflow:auto;overflow-x: hidden;" >
             <div class="row"  style="background-color:#D1D1D1;">
                 <div class="column side" style="background-color:#D1D1D1;">
                   <br>
                    <b><span class="d-flex justify-content-center">Team Register</span></b> <br>
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""><!-- <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-microsoft-teams  text-success" style="font-size:5rem" viewBox="0 0 16 16">
                        <path d="M9.186 4.797a2.42 2.42 0 1 0-2.86-2.448h1.178c.929 0 1.682.753 1.682 1.682v.766Zm-4.295 7.738h2.613c.929 0 1.682-.753 1.682-1.682V5.58h2.783a.7.7 0 0 1 .682.716v4.294a4.197 4.197 0 0 1-4.093 4.293c-1.618-.04-3-.99-3.667-2.35Zm10.737-9.372a1.674 1.674 0 1 1-3.349 0 1.674 1.674 0 0 1 3.349 0Zm-2.238 9.488c-.04 0-.08 0-.12-.002a5.19 5.19 0 0 0 .381-2.07V6.306a1.692 1.692 0 0 0-.15-.725h1.792c.39 0 .707.317.707.707v3.765a2.598 2.598 0 0 1-2.598 2.598h-.013Z"/>
                        <path d="M.682 3.349h6.822c.377 0 .682.305.682.682v6.822a.682.682 0 0 1-.682.682H.682A.682.682 0 0 1 0 10.853V4.03c0-.377.305-.682.682-.682Zm5.206 2.596v-.72h-3.59v.72h1.357V9.66h.87V5.945h1.363Z"/>
                    </svg> -->
                    <img  class="element" src="assets/img/Icon_Team.svg" width="206px" height="134px">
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
                    <div class="column middle"  style="background-color:#E5E5E5;position:relative;">   
                    <?php 
                    $i = 1;
                    $where = "";
                    $teams = $_GET['teams'];
                    if($_SESSION['login_jabatan'] == 206){
                        $where = " where manager_id = '{$_SESSION['login_id']}' ";
                    }elseif($_SESSION['login_jabatan'] == 3){
                        $where = " where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
                    }
                    $qry = $conn->query("SELECT a.teams_id,a.teams_name,b.dept_name,a.management_id,a.slogan_teams,e.company_id,b.dept_id,e.company_sub_name,a.facilitator_id,a.secretary_id,
                                        a.file_dok,leader_id,a.slogan_teams,a.emp1,a.emp2,a.emp3,a.emp4,a.emp5,a.emp6,a.emp7,a.emp8,a.emp9,a.emp10,e.company_name
                                        ,a.approve1,a.date_approve1,a.description1,a.date_approve2,a.description2,a.date_created
                                        FROM team_list a 
                                        LEFT JOIN employee d ON a.facilitator_id=d.employee_id OR a.secretary_id=d.employee_id oR a.leader_id=d.employee_id
                                        left join m_dept b ON a.dept_id=b.dept_id   
                                        LEFT JOIN company e ON e.company_id=a.company_id  
                                        LEFT JOIN teams_sheet f ON f.teams_id=a.teams_id  
                                                        WHERE a.teams_id ='".$teams."'
                                            GROUP BY a.teams_id
                                            ORDER BY a.id ASC");
                    while($row= $qry->fetch_assoc()):  
                    $leader_id=  $row['leader_id']; 
                    $dept_id=  $row['dept_id'];
                    $dept_name=  $row['dept_name'];
                    $facilitator_id=  $row['facilitator_id'];
                    $secretary_id=  $row['secretary_id'];
                    $teams_id=  $row['teams_id'];
                    $teams_name=  $row['teams_name'];
                    $company_name=  $row['company_name'];
                    $file_dok=  $row['file_dok'];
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

                    $approve1=$row['approve1'];
                    $date_approve1=$row['date_approve1'];
                    $description1=  $row['description1'];
                    $date_approve2=$row['date_approve2'];
                    $description2=  $row['description2'];
 
                    ?>       
    <div class="slideshow-container "> 
        <div class="mySlides"> 
            <form id="form"  class="row g-10" action="update_team.php" method="POST" id="manage-team" enctype="multipart/form-data"  >  
               <div class="col width-8 container-padding">  
                    <div class="row"> 
                        <div class="col">  
                          <legend><h6><p style="color:green"><b>Edit Registration Team</b></p></h6></legend>
                        </div> 
                            <input type="text" hidden id="teams_id"  name="teams_id" class="form-control" readonly value="<?php echo isset($teams_id) ? $teams_id : '' ?>">
                            <input type="text" hidden id="file_dok"  name="file_dok" class="form-control" readonly value="<?php echo isset($file_dok) ? $file_dok : '' ?>">
                         
                            <div class="row">
                                <div class="col-md-12">  
                                    <div class="row">
                                        <div class="col-md-6"> 
                                            <div class="inputBox"> 
                                                <div class="inputText">Team name</div>
                                                <input type="text" class="w3-input w3-border-0 is-valid" id="teams_name" name="teams_name" value="<?php echo $teams_name; ?>" placeholder="Teams Name"  class="input" >
                                            </div>   
                                        </div>
                                    <!-- <div class="col-md-2"> 
                                            <div class="inputBox"> 
                                                <div class="inputText">Development Date</div>
                                                <input type="date" class="w3-input w3-border-0 is-valid" value="<?php echo $date_created; ?>"  id="tgl_dev"  name="tgl_dev"  placeholder="Date Created Teams"  class="input" >
                                            </div>  
                                        </div>-->
                                        <div class="col-md-3">
                                            <div class="inputBox"> 
                                                <div class="inputText">Company</div>
                                                    <select  style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example"   name="company_id" id="company_id" >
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
                                                    <select  style="width: 100%" class="form-control w3-select w3-border select2"  data-placeholder="Select an Department"
                                                        name="dept_id" id="dept_id" >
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
                                </div>   
                            </div>  
                            <br>  
                            <div class="row">   
                                <div class="inputBox"> 
                                    <div class="inputText">Teams Slogan </div>
                                    <input type="text" class="w3-input w3-border-0" value="<?php echo $slogan_teams; ?>"  name="slogan_teams" placeholder="Slogan Teams"  class="input">
                                </div>   
                            </div>  
                            <br>
                            <div class="col-md-12"> 
                                <div class="row"> 
                                    <div class="row"> 
                                        <div class="col-md-3">
                                                <div class="inputBox">
                                                    <div class="inputText">Secretary</div>
                                                        <select style="width: 100%" class="form-control w3-select w3-border select2" data-control="select2" data-placeholder="Select an Secretary"  name="secretary_id" id="secretary_id" >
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
                                                    <div class="inputText">Leader</div>
                                                        <select style="width: 100%" class="form-control w3-select w3-border select2" data-control="select2" data-placeholder="Select an Leader" name="leader_id" id="leader_id" >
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
                                                    <div class="inputText">Facilitator</div>
                                                    <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Facilitator" name="facilitator_id" id="facilitator_id" >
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
                                                    <div class="inputText">Promotor</div>
                                                        <select style="width: 100%" class="form-control w3-select w3-border select2"  data-placeholder="Select an Manager"name="management_id" id="management_id" >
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
                                    <div class="col-md-7 width-7 container-paddingx" >   
                                            <div class="row">   
                                        <div class="inputText">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Members</div>
                                                <div class="p-2">
                                                    <div class="row"> 
                                                        <div class="col-md-6">  
                                                            <ol id="ticketNoteList">
                                                            <li data-number="1">
                                                                    <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 1" name="emp1" id="emp1" >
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
                                                                <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 2" name="emp2" id="emp2" >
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
                                                                <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 3" name="emp3" id="emp3" >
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
                                                            <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 4" name="emp4" id="emp4" >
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
                                                            <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 5" name="emp5" id="emp5" >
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
                                                                <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 6" name="emp6" id="emp6" >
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
                                                            <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 7" name="emp7" id="emp7" >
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
                                                        <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 8" name="emp8" id="emp8" >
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
                                                            <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 9" name="emp9" id="emp9" >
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
                                                                <select style="width: 100%" class="w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 10" name="emp10" id="emp10">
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
                                                    </div> 
                                                </div>
                                            </div> 
                                        </div> 
                                    </div> 
                                    <div class="col-md-4">     
                                                <img src="assets/uploads/tim/<?php echo $file_dok; ?>" alt=""   id="cimg" class="grid_image img-responsive">
                                                <input type="file" class="form-control" id="customFile" name="img" onchange="displayImg(this,$(this))"/>  
                                            
                                    </div>     
                                </div>  
                            </div>    
                    </div>    
                </div> 
            <br>
            <div class="d-flex w-100 justify-content-center align-items-center"> 
                    <?php if($_SESSION['login_jabatan']==206){ ?>
                        <input type="submit" name="submit" class="btn btn-outline-success border-success"  value="Update"></input>
                        &nbsp; 
                        <a class="btn btn-outline-secondary border-secondary"  href="<?php echo $_SERVER['HTTP_REFERER'] ?>">Back</a>
                        &nbsp; 
                    <?php }  ?> 
                    <?php endwhile; ?>   
                    </div> 
                </form>     
            </div> 
        </div>    
        <div class="column side"  style="background-color:#E5E5E5;">
    </div>   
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