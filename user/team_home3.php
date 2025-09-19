<?php 
include 'db_connect.php' ;
 $pages=19; ?>    

<style> 
 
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
   width: 50%;
   float: right;
 }
 .container-padding {
   padding: 1em 2%;
     margin-left:auto;
 }
 
 .container-madding { 
   padding: 1em 1%;
     margin-left:auto;
     margin-top:auto;
 }
 
 .grid_image {
   width:50%;
   height:50%;
   object-fit:cover;
   transition:0.5s ease-in;
   margin-top:60px;
     position: relative;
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
  
     .grid_image {
     width:30%;
     height:30%;
     object-fit:cover;
     transition:0.5s ease-in;
     }
 
     .container-madding { 
      padding: 1em 1%;
      margin-top:auto;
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
     margin-top:auto;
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
     margin-top:auto;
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
     margin-left:30px;
     }
     .container-madding { 
      padding: 1em 1%;
     margin-top:auto;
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
     margin-left:20px;
     }
     .container-madding { 
      padding: 1em 1%;
      margin-top:auto;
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
     margin-left:10px;
     }
     .container-madding { 
      padding: 1em 1%;
     margin-top:auto;
     }
     
 }
 </style>
 
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/rowgroup/1.4.1/css/rowGroup.dataTables.min.css"> 
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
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
}
</style>  
  
 <style>  
th:first-child + th + th,
td:first-child + td + td {
  display:none;
}

tr.group,
tr.group:hover {
    background-color: #ddd !important;
} 

.table .thead-dark th {
  color: #fff;
  background-color: #212529;
  border-color: #b2c2b3;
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
    <script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>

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
<!--
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="#"><?php echo $company_name; ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?php echo $company_sub_name; ?></li>
  </ol>
</nav>  -->
<section> <div class="scroll">
    <div class="row" style="background-color:#ebfff0;">
        <div class="col1" style="background-color:#D1D1D1;">
                   <br>
                    <b><span class="d-flex justify-content-center">New Team Registration</span></b> <br>
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                    <img  class="element" src="assets/img/Icon_Team.svg" width="206px" height="134px"> 
                    </a></center><br></span>
                     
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
                    </a>  <!-- --> 
                    <br>
                 </div> 
                    <div class="col2"  style="background-color:#E5E5E5;position:relative;">   
                   
   
        <div class="col width-6 container-padding">  
            <div class="row">
                <div class="col-sm-6">
                    <h6><p style="color:green"><b>TEAM LIST</b></p></h6>
                </div>
            </div>  
        </div>   
    <div class="container">
      <table id="example" class="table table-striped table-bordered table-hover"  width="100%" cellspacing="0">
                <thead class=table-dark>
                    <tr> 
                        <th style="background-color:teal;">Teams Name</th> 
                        <th style="background-color:teal">Company</th>  
                        <th style="background-color:teal">Departement</th>
                        <th style="background-color:teal">Secretary</th>
                        <th style="background-color:teal">Leader</th>
                        <th style="background-color:teal">Faclitator</th>
                        <th style="background-color:teal">Promotor</th>
                        <th style="background-color:teal">Action</th>
                    </tr>
                </thead>  
                <tbody>
                 <?php
                   $qry = $conn->query("SELECT a.teams_id,a.teams_name,b.dept_name,a.slogan_teams,e.company_sub_name,a.facilitator_id,a.secretary_id,
                                    a.file_dok,leader_id,b.dept_id,a.slogan_teams,a.date_created,f.emp,a.management_id,a.emp1,a.emp2,a.emp3,a.emp4,a.emp5,a.emp6,a.emp7,a.emp8,a.emp9,a.emp10
                                    ,a.approve1,a.date_approve1,a.description1,a.date_approve2,a.description2
                                    FROM team_list a 
                                    LEFT JOIN employee d ON a.facilitator_id=d.employee_id OR a.secretary_id=d.employee_id oR a.leader_id=d.employee_id
                                    left join m_dept b ON a.dept_id=b.dept_id   
                                    LEFT JOIN company e ON e.company_id=a.company_id  
                                    LEFT JOIN teams_sheet f ON f.teams_id=a.teams_id  
                                    WHERE a.status_team=1 and a.approve1=1
                                    GROUP BY a.teams_id
                                    ORDER BY a.id ASC");
                    while($row= $qry->fetch_assoc()):  
                    $leader_id=  $row['leader_id'];
                    $dept_id=  $row['dept_id'];
                    $date_created=  $row['date_created'];
                    $dept_name=  $row['dept_name'];
                    $facilitator_id=  $row['facilitator_id'];
                    $secretary_id=  $row['secretary_id'];
                    $management_id=  $row['management_id'];
                    $teams_id=  $row['teams_id'];
                    $teams_name=  $row['teams_name'];
                    $file_dok=  $row['file_dok'];
                    $slogan_teams=  $row['slogan_teams']; 
                    $company_sub_name=  $row['company_sub_name'];
                    
                    $emp=$row['emp'];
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
                    $date_approve1=$row['date_approve1'];
                    $description1=  $row['description1'];
                    $date_approve2=$row['date_approve2'];
                    $description2=  $row['description2'];

                  /*  $teams_member=$row['teams_member'];
                    $arrteams_member=array_map('strval', explode(',', $teams_member));
                    $array = implode(",",$arrteams_member);*/
                    ?>  
                    <tr>
                    <td style="background-color:#CAFFF0"><?php echo $teams_name; ?></td> 
                    <td style="background-color:white"><?php echo $company_sub_name; ?></td>
                    <td style="background-color:white"><?php echo $dept_name; ?></td>
                    <?php 
                        $teams1 = $conn->query("SELECT * FROM employee WHERE employee_id='$leader_id'");
                        while($rww= $teams1->fetch_assoc()):
                        ?>
                        <td style="background-color:white"><?php echo $rww['employee_name']; ?></td>
                        <?php endwhile; ?>

                        <?php 
                        $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$secretary_id'");
                        while($rwk= $teams2->fetch_assoc()):
                        ?>
                        <td style="background-color:white"><?php echo $rwk['employee_name']; ?></td>
                        <?php endwhile; ?>

                        <?php 
                        $teams3 = $conn->query("SELECT * FROM employee WHERE employee_id='$facilitator_id'");
                        while($rwh= $teams3->fetch_assoc()):
                        ?>
                        <td style="background-color:white"><?php echo $rwh['employee_name']; ?></td>
                        <?php endwhile; ?>

                       <?php 
                        $teams4 = $conn->query("SELECT * FROM employee WHERE employee_id=' $management_id'");
                        while($raw= $teams4->fetch_assoc()):
                        ?> 
                        <td style="background-color:white"><?php echo $raw['employee_name']; ?></td>
                       <?php endwhile; ?> 

                    <td style="background-color:white"> 
                    <button   class="btn btn-outline-success border-success" data-toggle="modal" data-target="#modal<?php echo $teams_id; ?>">View</button> 
                    <a href = './index_team.php?page=team_new_edit&teams=<?php echo $teams_id;?>&pages=8'  class="btn btn-outline-warning border-warning" >Edit</a></td>
                  
                <div class="modal" id="modal<?php echo $teams_id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog  modal-xl">
                        <div class="modal-content">
                            <div class="modal-header w3-teal">
                                <h5 class="modal-title" id="exampleModalLabel">View Team Registration </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div> 
                    <div class="modal-body">
                    <form  id="form"  class="row g-10" action="save_teams.php" method="POST"   enctype="multipart/form-data" >
                    <input type="hidden" name="id" value="<?php echo isset($_SESSION['login_id']) ? $_SESSION['login_id'] : '' ?>">   
                        <div class="col width-8 container-padding">  
                            <div class="row"> 
                                <div class="col">  
                                    <legend><h6><p style="color:green"><b>Team Registration Form</b></p></h6></legend>
                                </div>    
                                <div class="row forTop">
                                    <div class="col-md-12">  
                                        <div class="row">
                                            <div class="col-md-4"> 
                                                <div class="inputBox"> 
                                                    <div class="inputText">Team name</div>
                                                    <input type="text" class="w3-input w3-border-0 is-valid" name="teams_name" value="<?php echo $teams_name; ?>" placeholder="Teams Name"  class="input" readonly >
                                                </div>   
                                            </div>
                                            <div class="col-md-3"> 
                                                <div class="inputBox"> 
                                                    <div class="inputText">Development Date</div>
                                                    <input type="date" class="w3-input w3-border-0 is-valid" value="<?php echo $date_created; ?>"  name="slogan_teams" placeholder="Slogan Teams"  class="input" readonly>
                                                </div>  
                                            </div>
                                            <div class="col-md-2">
                                                <div class="inputBox"> 
                                                    <div class="inputText">Company</div>
                                                        <select  style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example"   name="company_id" id="company_id" disabled>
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
                                                            name="dept_id" id="dept_id" disabled >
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
                                            <input type="text" class="w3-input w3-border-0" value="<?php echo $slogan_teams; ?>"  name="slogan_teams" placeholder="Slogan Teams"  class="input" disabled>
                                        </div>   
                                    </div>  
                                    <br>
                                    <div class="col-md-12"> 
                                        <div class="row"> 
                                            <div class="row forTop"> 
                                                <div class="col-md-3">
                                                        <div class="inputBox">
                                                            <div class="inputText">Secretary</div>
                                                                <select style="width: 100%" class="form-control w3-select w3-border select2" data-control="select2" data-placeholder="Select an Secretary"  name="secretary_id" id="secretary_id"  disabled>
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
                                                                <select style="width: 100%" class="form-control w3-select w3-border select2" data-control="select2" data-placeholder="Select an Leader" name="leader_id" id="leader_id"  disabled>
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
                                                            <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Facilitator" name="facilitator_id" id="facilitator_id"  disabled>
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
                                                                <select style="width: 100%" class="form-control w3-select w3-border select2"  data-placeholder="Select an Manager"name="management_id" id="management_id"  disabled>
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
                                            <div class="col-md-7 width-6 container-padding " >  
                                                <div class="row"> 
                                                <div class="inputText">Members</div>
                                                    <div class="p-2">
                                                        <div class="row"> 
                                                            <div class="col-md-6">  
                                                                <ol id="ticketNoteList">
                                                                      <li>
                                                                        <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 1" name="emp1" id="emp1"  disabled >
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
                                                                    <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 2" name="emp1" id="emp1"  disabled>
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
                                                                        <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 3" name="emp1" id="emp1"  disabled >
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
                                                                    <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 4" name="emp1" id="emp1"  disabled>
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
                                                                    <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 5" name="emp1" id="emp1"  disabled>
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
                                                                        <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 6" name="emp1" id="emp1"  disabled >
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
                                                                    <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 7" name="emp1" id="emp1"  disabled >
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
                                                                <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 8" name="emp1" id="emp1" disabled >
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
                                                                    <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 9" name="emp1" id="emp1"  disabled>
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
                                                                        <select style="width: 100%" class="w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 10" name="emp10" id="emp10"  disabled>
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
                                    <div class="col-md-4  container-padding">   
                                        <br> 
                                                 <div class="col-md-6">
                                                    <img src="assets/uploads/tim/<?php echo $file_dok; ?>" alt=""   id="cimg" class="img-thumbnail img-responsive">                                                   
                                                </div>  
                                            </div>  
                                        </div>    
                                    </div> 
                                </div>
                            </div>
                        </div> 
                        <div class="modal-footer">
                            <a href="#" class="btn btn-outline-warning" data-dismiss="modal">Close</a>
                        </div>
                    </form>
                    <!-- <div class="modal-body">
                        <form class="row g-10">
                          <div class="col width-12 container-padding">  
                            <div class="row">
                                <div class="col">
                                <div class="form-group col-sm-6">
                                    <label for="exampleFormControlInput1">ID Teams</label>
                                    <input type="text" class="form-control" value="<?php echo $teams_id; ?>" disabled>
                                </div>
                                <div class="form-group">
                                    <label for="exampleFormControlTextarea1">Teams Name</label>
                                    <textarea class="form-control" rows="5" disabled><?php echo $teams_name; ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="exampleFormControlInput1">Slogan</label>
                                    <input type="text" class="form-control" value="<?php echo $slogan_teams; ?>" disabled>
                                </div>
                                <div class="form-group">
                                    <label for="exampleFormControlInput1">Company</label>
                                    <input type="text" class="form-control" value="<?php echo $company_sub_name; ?>" disabled>
                                </div>
                                <div class="form-group">
                                    <label for="exampleFormControlInput1">Facilitator</label> 
                                    <?php 
                                        $teams = $conn->query("SELECT * FROM employee WHERE employee_id ='$facilitator_id'");
                                        while($row= $teams->fetch_assoc()):
                                        ?>
                                        <input type="text" class="form-control" value="<?php echo $row['employee_name']; ?>" disabled>
                                    <?php endwhile; ?>
                                    <label for="exampleFormControlInput1">Secretary</label> 
                                    <?php 
                                        $teams = $conn->query("SELECT * FROM employee WHERE employee_id ='$secretary_id'");
                                        while($row= $teams->fetch_assoc()):
                                        ?>
                                        <input type="text" class="form-control" value="<?php echo $row['employee_name']; ?>" disabled>
                                    <?php endwhile; ?>
                                </div>
                            </div>
                        <div class="col">
                            <div class="form-group">
                                <div for="exampleFormControlInput1">Member</div>
                                
                                    <div>
                                    <?php 
                                    $teams ="SELECT  e.employee_name FROM  team_list b   
                                    LEFT JOIN company d ON b.company_id=d.company_id
                                    LEFT JOIN teams_sheet c ON b.teams_id=c.teams_id  
                                    LEFT JOIN employee e ON  c.emp=e.employee_id
                                    LEFT JOIN m_jabat f ON f.jabat_id=e.employee_jabat
                                    WHERE b.teams_id='$teams_id' ";

                                     $rs = $conn->query($teams);
                                     while($fetchAllData = $rs->fetch_array(MYSQLI_ASSOC)):
                                       // $name=$rows['employee_name']; 
                                       // $fetchAllDatas[] = $fetchAllData;
                                        foreach ($fetchAllData as $rows) { 
                                       // $name=$rows['employee_name']; 
                                       if(!empty($rows)){ ?>
                                     <input type="text" class="form-control" value="<?php echo $rows;?>"  disabled>      
                                      <?php } else {
                                      echo "No Member List Register"; 
                                       }  } ?>
                                    <?php  endwhile; ?>
                                    </div>
                            </div>
                            <div class="form-group">   
                                <div> 
                                    <img class="grid_image mx-auto d-block img-fluid img-thumbnail img" src="assets/uploads/tim/<?php echo $file_dok; ?>" width="313px" height="178px" alt="<?php echo $file_dok; ?>" >
                                </div>   
                            </div> 
                       </div>
                            </div> 
                          </div> 
                        </form>-->
 

        <div class="modal" id="modal2<?php echo $teams_id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header edit">
                        <h5 class="modal-title" id="exampleModalLabel">Edit Team List</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div> 
                    <div class="modal-body">
                        <form  class="row g-10">
                            <div class="col width-12 container-padding">  
                                <div class="row">
                                    <div class="col"> 
                                        <div class="form-group">
                                            <label for="exampleFormControlInput1">ID Teams</label>
                                            <input type="text" class="form-control" value="<?php echo $teams_id; ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleFormControlTextarea1">Teams Name</label>
                                            <textarea class="form-control" rows="5"><?php echo $teams_name; ?></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleFormControlInput1">Slogan</label>
                                            <input type="text" class="form-control" value="<?php echo $slogan_teams; ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleFormControlInput1">Company</label>
                                            <input type="text" class="form-control" value="<?php echo $company_sub_name; ?>">
                                        </div> 
                                        <div class="form-group">
                                            <label for="exampleFormControlInput1">Facilitator</label> 
                                            <?php 
                                                $teams = $conn->query("SELECT * FROM employee WHERE employee_id ='$facilitator_id'");
                                                while($row= $teams->fetch_assoc()):
                                                ?>
                                                <input type="text" class="form-control" value="<?php echo $row['employee_name']; ?>">
                                            <?php endwhile; ?>
                                            <label for="exampleFormControlInput1">Secretary</label> 
                                                <select class="form-control w3-select w3-border select2" data-control="select2" data-placeholder="Select an Leader" name="leader_id" id="leader_id">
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
                                    <div class="col"> 
                                        <div class="form-group">
                                            <label for="exampleFormControlInput1">Member</label>
                                            <?php 
                                                $teams = $conn->query("SELECT * FROM employee WHERE employee_id in('$emp1','$emp2','$emp3','$emp4','$emp5','$emp6','$emp7','$emp8','$emp9','$emp10')");
                                                while($row= $teams->fetch_assoc()):
                                                ?>
                                                <input type="text" class="form-control" value="<?php echo $row['employee_name']; ?>" disabled>
                                            <?php endwhile; ?>
                                        </div>
                                    </div>
                                    <div class="form-group">   
                                        <div> 
                                            <img class="grid_image mx-auto d-block img-fluid img-thumbnail img" src="assets/uploads/tim/<?php echo $file_dok; ?>" width="313px" height="178px" alt="<?php echo $file_dok; ?>" >
                                        </div>   
                                    </div>   
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-primary">Update</button>
                    </div>
                </div>
            </div>
        </div> 

        <div class="modal" id="modal3<?php echo $teams_id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog  modal-xl">
                <div class="modal-content">
                    <div class="modal-header reg">
                        <h5 class="modal-title" id="exampleModalLabel">Team Register</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div> 
                    <div class="modal-body">
                        <form class="row g-10"  action="approve1_team.php" method="POST">
                          <div class="col width-12 container-padding">  
                            <div class="row">
                                <div class="col">
                                <div class="form-group col-sm-6">
                                    <label for="exampleFormControlInput1">ID Teams</label>
                                    <input type="text" class="form-control" value="<?php echo $teams_id; ?>" disabled>
                                </div>
                                <div class="form-group">
                                    <label for="exampleFormControlTextarea1">Teams Name</label>
                                    <textarea class="form-control" rows="5" disabled><?php echo $teams_name; ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="exampleFormControlInput1">Slogan</label>
                                    <input type="text" class="form-control" value="<?php echo $slogan_teams; ?>" disabled>
                                </div>
                                <div class="form-group">
                                    <label for="exampleFormControlInput1">Company</label>
                                    <input type="text" class="form-control" value="<?php echo $company_sub_name; ?>" disabled>
                                </div>
                                <div class="form-group">
                                    <label for="exampleFormControlInput1">Facilitator</label> 
                                    <?php 
                                        $teams = $conn->query("SELECT * FROM employee WHERE employee_id ='$facilitator_id'");
                                        while($row= $teams->fetch_assoc()):
                                        ?>
                                        <input type="text" class="form-control" value="<?php echo $row['employee_name']; ?>" disabled>
                                    <?php endwhile; ?>
                                    <label for="exampleFormControlInput1">Secretary</label> 
                                    <?php 
                                        $teams = $conn->query("SELECT * FROM employee WHERE employee_id ='$secretary_id'");
                                        while($row= $teams->fetch_assoc()):
                                        ?>
                                        <input type="text" class="form-control" value="<?php echo $row['employee_name']; ?>" disabled>
                                    <?php endwhile; ?>
                                </div>
                            </div>
                        <div class="col">
                            <div class="form-group" readonly>
                                <label for="exampleFormControlInput1">Member</label>
                                <?php 
                                    $teams = $conn->query("SELECT * FROM employee WHERE employee_id in('$emp1','$emp2','$emp3','$emp4','$emp5','$emp6','$emp7','$emp8','$emp9','$emp10')");
                                    while($row= $teams->fetch_assoc()):
                                    ?>
                                    <input type="text" class="form-control" value="<?php echo $row['employee_name']; ?>" disabled>
                                 <?php endwhile; ?>
                            </div>
                            <div class="form-group">   
                                <div> 
                                        <img class="grid_image mx-auto d-block img-fluid img-thumbnail img" src="assets/uploads/tim/<?php echo $file_dok; ?>" width="313px" height="178px" alt="<?php echo $file_dok; ?>" >
                                </div>   
                            </div> 
                       </div>
                     <div>  
                       <br>    
                        <div class="p-2 border" style="background-color:LightSteelBlue">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  
                            <input type="hidden"  name="teams_id" value="<?php echo isset($teams_id) ? $teams_id : '' ?>"> 
                            <strong>Facilitator</strong> <?php  
                                        $facs = $conn->query("SELECT employee_name FROM employee WHERE employee_id =  '".$facilitator_id."'");
                                        while($rbw=$facs->fetch_assoc()): ?>
                            <input type="text" name="facilitator_id" class="form-control" readonly value="<?php  echo $rbw['employee_name']; ?>">
                            <?php endwhile; ?>
                            <br/><strong>Note</strong> 					
                            <textarea id="description" name="description"  class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
                        </div>  
                    </div> 
                </form>
            </div>
            <div class="modal-footer"> 
                <button type="submit" name="submit1" class="btn btn-outline-success" value="Submit"><i class="fa fa-fw fa-check"></i>Register</button>
                <a href="#" class="btn btn-outline-warning" data-dismiss="modal">Close</a>
            </div>
         </div>
        </div>
    </div> 

                   </tr> <?php endwhile; ?> 
                    </tbody>
                </table>   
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
<!--
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>     
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>     
<script src="https://cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>    
 
<script src="https://cdn.datatables.net/rowreorder/1.4.1/js/dataTables.rowReorder.min.js"></script>    
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>    

<script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>

<link href="https://nightly.datatables.net/css/jquery.dataTables.css" rel="stylesheet" type="text/css" />
<link href="https://cdn.datatables.net/rowgroup/1.1.3/css/rowGroup.dataTables.css" rel="stylesheet" type="text/css" />
<link href="https://cdn.datatables.net/responsive/2.2.8/css/responsive.dataTables.css" rel="stylesheet" type="text/css" />
<script src="https://nightly.datatables.net/js/jquery.dataTables.js"></script>
<script src="https://cdn.datatables.net/rowgroup/1.1.3/js/dataTables.rowGroup.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.8/js/dataTables.responsive.js"></script> -->
   <!--
<script src="dist/dist/js/datatable/jquery.dataTables.min.js"></script> 
<script src="dist/dist/js/datatable/dataTables.rowGroup.min.js"></script>  
<script src="dist/dist/js/datatable/dataTables.responsive.min.js"></script>     
 	
<link rel="stylesheet" href="dist/dist/datatable/1.10.19/jquery.dataTables.min.css">
<link rel="stylesheet" href="dist/dist/datatable/1.5.6/buttons.dataTables.min.css"> 
<script src="dist/dist/datatable/popper.min.js"></script>   

<script type="text/javascript" src="dist/dist/assets/assets/plugins/datepicker/js/bootstrap-datepicker.min.js"></script>  
<link rel="shortcut icon" href="dist/dist/assets/assets/img/favicon.png"> 
<link rel="stylesheet" type="text/css" href="dist/dist/assets/assets/css/bootstrap.min.css"> 
<link rel="stylesheet" type="text/css" href="dist/dist/assets/assets/plugins/DataTables/css/dataTables.bootstrap4.min.css">  
<link rel="stylesheet" type="text/css" href="dist/dist/assets/assets/plugins/sweetalert/css/sweetalert.css"> 
<link rel="stylesheet" type="text/css" href="dist/dist/assets/assets/css/style.css"> 
 
<script type="text/javascript" src="dist/dist/assets/assets/js/popper.min.js"></script>
<script type="text/javascript" src="dist/dist/assets/assets/js/bootstrap.min.js"></script>  
<script type="text/javascript" src="dist/dist/assets/assets/plugins/DataTables/js/jquery.dataTables.min.js"></script>  
 
                    
<script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>

<link href="https://nightly.datatables.net/css/jquery.dataTables.css" rel="stylesheet" type="text/css" />
<script src="https://nightly.datatables.net/js/jquery.dataTables.js"></script>

<link href="https://nightly.datatables.net/rowgroup/css/rowGroup.dataTables.css?_=bc3763029fa6dfaf4c947ef25f079107.css" rel="stylesheet" type="text/css" />
<script src="https://nightly.datatables.net/rowgroup/js/dataTables.rowGroup.js?_=bc3763029fa6dfaf4c947ef25f079107"></script>
-->
<script>
/*
$(document).ready(function() {
    var collapsedGroups = {};
    var top = '';

    new DataTable('#example', {
        pageLength: 10,
        order: [
            [2, 'asc'],
            [1, 'asc']
        ],
        rowGroup: {
            dataSrc: [2, 1],
            startRender: function(rows, group, level) {
                var all;

                if (level === 0) {
                    top = group;
                    all = group;
                } else {
                    // if parent collapsed, nothing to do
                    if (!!collapsedGroups[top]) {
                        return;
                    }
                    all = top + group;
                }

                var collapsed = !!collapsedGroups[all];

                rows.nodes().each(function(r) {
                    r.style.display = collapsed ? 'none' : '';
                });

                // Add category name to the <tr>. NOTE: Hardcoded colspan
                return $('<tr/>')
                    .append('<td colspan="6">' + group + ' (' + rows.count() + ')</td>')
                    .attr('data-name', all)
                    .toggleClass('collapsed', collapsed);
            }
        }
    };

    $('#example tbody').on('click', 'tr.dtrg-start', function() {
        var name = $(this).data('teams_name');

        collapsedGroups[name] = !collapsedGroups[name];
        table.draw(false);
    });

});
*/
  
  
  /*
$(document).ready(function() {
    $('#example').DataTable( {
        "processing": true,
        "serverSide": true,
        "ajax": "team_table2.php",
        "order": [[ 0, 'asc' ]],

        // membuat kolom
        "columns": [

            //untuk membuat data index
            { data: 'no', name:'id', render: function (data, type, row, meta) {
                  return meta.row + meta.settings._iDisplayStart + 1;
              }},

              //samakan data kolom sesuai dt di data.php
            { "data": 'teams_id' },
            { "data": 'teams_name' },
            { "data": 'slogan_teams' },
            { "data": 'facilitator_id' },
            { "data": 'secretary_id' },
            { "data": 'teams_member' },
            { "data": 'teams_member' },
        ]
    } );
} );*/
</script>

<script type="text/javascript">
new DataTable('#example', {
    responsive: true
});
    </script>

    
<script>   
/*
$(document).ready( function () {
    new DataTable('#example').DataTable({
		 dom: 'Bfrtip', 
        responsive: true,
        order: [[2, 'asc']],
    pageLength: 10,
        rowGroup: {
            endRender: null,
            startRender: function ( rows, group ) {
               
              var color = group === group ? 'style="color:red"' : '';
                return $('<tr ' + color + '/>')
                    .append( '<td colspan="4">'+group+'</td>' ) ; 
            },
            dataSrc: 2
        }

  });
}); */

</script>
<script>
    $(document).ready(function() {
    $('.teams_member').select2();
});
</script>

<script>
	$(document).ready(function() {
	var table = $('#example').DataTable();   
	$("#teams_name").on('change', function() { 
		table.column(1).search($(this).val()).draw();
	});   
 $.fn.dataTable.ext.errMode = 'throw';
	});
</script>  
<script> 
</script>
<script>
	$(document).ready(function(){
	  var table = $('#example').DataTable( {  
		"drawCallback": function( settings ) { 
		$('[data-toggle="popover"]').popover();  
		},
		});
	});
</script>
<script type="text/javascript">  
 /*
 $(document).ready(function(){
            $.fn.dataTableExt.oApi.fnPagingInfo = function (oSettings)
            {
                return {
                    "iStart": oSettings._iDisplayStart,
                    "iEnd": oSettings.fnDisplayEnd(),
                    "iLength": oSettings._iDisplayLength,
                    "iTotal": oSettings.fnRecordsTotal(),
                    "iFilteredTotal": oSettings.fnRecordsDisplay(),
                    "iPage": Math.ceil(oSettings._iDisplayStart / oSettings._iDisplayLength),
                    "iTotalPages": Math.ceil(oSettings.fnRecordsDisplay() / oSettings._iDisplayLength)
                };
            }; 
            // Tampil Data ========================================================================================  
            new DataTable('#example', {
				       responsive: true,
                bAutoWidth: false,
               // "scrollY": '58vh', 
                scrollCollapse: true,
                processing: true,
                serverSide: true,
                ajax: "team_table.php",   
                rowGroup: {
                  dataSrc: 0
                },  
                columnDefs: [ 
                    { "targets": 0, "width": '10px', "className": 'btn-outline-primary center', "visible": false }, 
                    { "targets": 1, "width": '10px', "className": 'btn-outline-info center'},
                    { "targets": 2, "width": '40px', "className": 'btn-outline-success center'  },
                    { "targets": 3, "width": '10px', "className": 'btn-outline-success center' },
                    { "targets": 4, "width": '10px', "className": 'left' }, 
                    { "targets": 5, "width": '10px', "className": 'btn-outline-success center' },
                    { "targets": 6, "width": '10px', "className": 'btn-outline-success center' } 
                ],
                order: [[ 0, "asc" ],[ 2, "asc" ]],            
                iDisplayLength: 10  
            } );  
    });*/
</script> 
<script> 
/*$(document).ready( function () {
  var table = $('#example').DataTable({ 
        responsive: true,
        order: [[2, 'asc']],
    pageLength: 10,
        rowGroup: {
            endRender: null,
            startRender: function ( rows, group ) {
               
              var color = group === group ? 'style="color:DarkBlue"' : '';
                return $('<tr ' + color + '/>')
                    .append( '<td colspan="6"  style="background:LightSteelBlue;">'+group+'</td>' ) ; 
            },
            dataSrc: 0
        }

  });
});/**/
</script> 
 <script>
  (function() {
    'use strict';
    window.addEventListener('load', function() {
      // Fetch all the forms we want to apply custom Bootstrap validation styles to
      var forms = document.getElementsByClassName('needs-validation');
      // Loop over them and prevent submission
      var validation = Array.prototype.filter.call(forms, function(form) {
        form.addEventListener('submit', function(event) {
          if (form.checkValidity() === false) {
            event.preventDefault();
            event.stopPropagation();
          }
          form.classList.add('was-validated');
        }, false);
      });
    }, false);
  })();
</script>    