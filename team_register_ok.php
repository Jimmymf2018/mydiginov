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
}
.container-padding {
  padding: 1em 2%;
    margin-left:20px;
}

.container-madding { 
  padding: 1em 1%;
    margin-top:55px;
}

.grid_image {
  width:75%;
  height:75%;
  object-fit:cover;
  transition:0.5s ease-in;
  margin-top:40px; 
  margin-right:10px; 
  left:40px;
  top: -Xpx;
  z-index: 99;
}

/*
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
*/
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
/*.selectRow {
    display : block;
    padding : 20px;
}
.select2-container {
    width: 200px;
}

.select2-drop-active{
    margin-top: -25px;
}*/
</style>  
<!--
<link rel="stylesheet" href="https://raw.githubusercontent.com/t0m/select2-bootstrap-css/bootstrap3/select2-bootstrap.css">-->
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">



        <section > 
             <div class="scroll">
             <div class="row" style="background-color:#ebfff0;">
                 <div class="col1" style="background-color:#D1D1D1;">
                   <br>
                    <b><span class="d-flex justify-content-center">New Team Registration</span></b> <br>
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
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
                    <div class="col2"  style="background-color:#E5E5E5;position:relative;">   
                    <?php
                    $i = 1;
                    $where = "";
                    if($_SESSION['login_jabatan'] == 206){
                        $where = " where manager_id = '{$_SESSION['login_id']}' ";
                    }elseif($_SESSION['login_jabatan'] == 3){
                        $where = " where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
                    }
                     
                    ?>       
    <div class="slideshow-container "> 
        <div class="mySlides"> 
            <form id="form"  class="row g-10" action="save_teams.php" method="POST"   enctype="multipart/form-data"  >  
              <input type="hidden" name="id" value="<?php echo isset($_SESSION['login_id']) ? $_SESSION['login_id'] : '' ?>">   
                <div class="col width-8 container-padding">  
                    <div class="row"> 
                        <div class="col">  
                            <legend><h6><p style="color:green"><b>New Team Registration Form</b></p></h6></legend>
                        </div>   
                        <div class="row forTop">    
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-5"> 
                                        <div class="inputBox"> 
                                            <div class="inputText">Team name</div>
                                            <input type="text"  class="form-control w3-select w3-border" name="teams_name" value="" placeholder="Teams Name"  class="input">
                                        </div>   
                                    </div>
                                    <div class="col-md-2"> 
                                        <div class="inputBox"> 
                                            <div class="inputText">Development Date</div>
                                            <input type="date"  class="form-control w3-select w3-border" value=""  name="date_created" id="date_created" placeholder="Date Teams"  class="input">
                                        </div>  
                                    </div>
                                    <div class="col-md-2">
                                        <div class="inputBox"> 
                                            <div class="inputText">Company</div>
                                                <select   style="width: 100%" class="form-control w3-select w3-border" aria-label="Default select example"  name="company_id" id="company_id">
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
                                                <select style="width: 100%" class="form-control w3-select w3-border"  data-placeholder="Select an Department"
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
                            </div>  
                            <br> 
                                <div class="row">   
                                    <div class="inputBox"> 
                                        <div class="inputText">Teams Slogan </div>
                                        <input type="text" class="w3-input w3-border-0" value=""  name="slogan_teams" placeholder="Slogan Teams"  class="input">
                                    </div>   
                                </div>  
                            <br> 
                            <div class="col-md-12">  
                                <div class="row"> 
                                    <div class="row forDown"> 
                                        <div class="col-md-3">
                                            <div class="inputBox">
                                                <div class="inputText">Secretary</div>
                                                    <select  style="width: 100%" class="form-control w3-select w3-border select2" data-control="select2" data-placeholder="Select an Secretary"  name="secretary_id" id="secretary_id">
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
                                                    <select  style="width: 100%"  class="form-control w3-select w3-border select2" data-control="select2" data-placeholder="Select an Leader" name="leader_id" id="leader_id">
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
                                                <select  style="width: 100%"  class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Facilitator" name="facilitator_id" id="facilitator_id">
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
                                                    <select  style="width: 100%"  class="form-control w3-select w3-border select2"  data-placeholder="Select an Manager"name="management_id" id="management_id">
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
                            </div> 
                            <div class="col-md-12  forBorder"> 
                                <div class="row">
                                    <div class="col-md-7 width-7 container-padding " >   
                                            <div class="row">   
                                        <div class="inputText">Members</div>
                                                <div class="p-2">
                                                    <div class="row"> 
                                                    <div class="col-md-6">  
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
                                                                        value="<?php echo $row['employee_id'] ?>">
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
                                                                <select  style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 2" name="emp2" id="emp2">
                                                                    <option></option>
                                                                    <?php 
                                                                        $teams = $conn->query("SELECT * FROM employee ");
                                                                        while($row= $teams->fetch_assoc()):
                                                                        ?>
                                                                    <option
                                                                        class="teams<?php echo $row['employee_id'] ?>"
                                                                        role="<?php echo $row['employee_id']; ?>"
                                                                        value="<?php echo $row['employee_id'] ?>">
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
                                                                <select  style="width: 100%"  class="w3-select w3-border select2" aria-label="Default select example"  data-placeholder="Select an Member 3" name="emp3" id="emp3">
                                                                    <option></option>
                                                                    <?php 
                                                                        $teams = $conn->query("SELECT * FROM employee ");
                                                                        while($row= $teams->fetch_assoc()):
                                                                        ?>
                                                                    <option
                                                                        class="teams<?php echo $row['employee_id'] ?>"
                                                                        role="<?php echo $row['employee_id']; ?>"
                                                                        value="<?php echo $row['employee_id'] ?>">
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
                                                                <select  style="width: 100%" class="w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 4"  name="emp4" id="emp4">
                                                                    <option></option>
                                                                    <?php 
                                                                        $teams = $conn->query("SELECT * FROM employee ");
                                                                        while($row= $teams->fetch_assoc()):
                                                                        ?>
                                                                    <option
                                                                        class="teams<?php echo $row['employee_id'] ?>"
                                                                        role="<?php echo $row['employee_id']; ?>"
                                                                        value="<?php echo $row['employee_id'] ?>">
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
                                                                <select  style="width: 100%" class="w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 5"  name="emp5" id="emp5">
                                                                    <option></option>
                                                                    <?php 
                                                                        $teams = $conn->query("SELECT * FROM employee ");
                                                                        while($row= $teams->fetch_assoc()):
                                                                        ?>
                                                                    <option
                                                                        class="teams<?php echo $row['employee_id'] ?>"
                                                                        role="<?php echo $row['employee_id']; ?>"
                                                                        value="<?php echo $row['employee_id'] ?>">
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
                                                        <select  style="width: 100%" class="w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 6" name="emp6" id="emp6">
                                                                    <option></option>
                                                                    <?php 
                                                                        $teams = $conn->query("SELECT * FROM employee ");
                                                                        while($row= $teams->fetch_assoc()):
                                                                        ?>
                                                                    <option
                                                                        class="teams<?php echo $row['employee_id'] ?>"
                                                                        role="<?php echo $row['employee_id']; ?>"
                                                                        value="<?php echo $row['employee_id'] ?>">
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
                                                                <select  style="width: 100%" class="w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 7"  name="emp7" id="emp7">
                                                                    <option></option>
                                                                    <?php 
                                                                        $teams = $conn->query("SELECT * FROM employee ");
                                                                        while($row= $teams->fetch_assoc()):
                                                                        ?>
                                                                    <option
                                                                        class="teams<?php echo $row['employee_id'] ?>"
                                                                        role="<?php echo $row['employee_id']; ?>"
                                                                        value="<?php echo $row['employee_id'] ?>">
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
                                                                <select  style="width: 100%" class="w3-select w3-border select2" aria-label="Default select example"  data-placeholder="Select an Member 8" name="emp8" id="emp8">
                                                                    <option></option>
                                                                    <?php 
                                                                        $teams = $conn->query("SELECT * FROM employee ");
                                                                        while($row= $teams->fetch_assoc()):
                                                                        ?>
                                                                    <option
                                                                        class="teams<?php echo $row['employee_id'] ?>"
                                                                        role="<?php echo $row['employee_id']; ?>"
                                                                        value="<?php echo $row['employee_id'] ?>">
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
                                                                <select  style="width: 100%"  class="w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 9" name="emp9" id="emp9">
                                                                    <option></option>
                                                                    <?php 
                                                                        $teams = $conn->query("SELECT * FROM employee ");
                                                                        while($row= $teams->fetch_assoc()):
                                                                        ?>
                                                                    <option
                                                                        class="teams<?php echo $row['employee_id'] ?>"
                                                                        role="<?php echo $row['employee_id']; ?>"
                                                                        value="<?php echo $row['employee_id'] ?>">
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
                                                                <select  style="width: 100%" class="w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 10" name="emp10" id="emp10">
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
                                                            </li>
                                                        </ol> 
                                                    </div> 
                                                </div>
                                            </div> 
                                        </div> 
                                    </div> 
                                    <div class="col-md-4  container-padding">    
                                            <div class="col-md-6">
                                                <img src="assets/uploads/no-image-available.png" alt=""   id="cimg"  class="grid_image rounded mx-auto d-block img-fluid img-thumbnail img-responsive">
                                                <input type="file" class="form-control" id="customFile" name="img" onchange="displayImg(this,$(this))"/>
                                            </div>  
                                    </div>     
                                </div>  
                            </div>    
                        </div> 
                    </div> 
                </div>  
                <br>
                <div class="d-flex w-100 justify-content-center align-items-center">
                    <input type="submit" name="submit" class="btn btn-outline-success border-success"  value="Save"></input>
                </div> 
            </form>    
        </div> 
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
