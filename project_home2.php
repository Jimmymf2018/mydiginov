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
 #datetimepicker1{
  width:90px;
}
.shape .shape-fill {
  fill: #000000;
}

 </style>
 <style> 
 </style>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>


<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/rowgroup/1.4.1/css/rowGroup.dataTables.min.css" />
<!--
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="#"><?php echo $company_name; ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?php echo $company_sub_name; ?></li>
  </ol>
</nav>  -->
        <section> 
           <div class="scroll">
             <div class="row" style="background-color:#ebfff0;">
                 <div class="col1" style="background-color:#D1D1D1;">
                   <br>
                   <!---->
                    <b><span class="d-flex justify-content-center">New Project Registration</span></b> <br> 
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                    <img  class="element shape-fill" src="assets/img/reshot-illustration-team-solving-puzzle-YB3WFGVPD5.svg" fill="none" width="206px" height="164px">
                   </a> </center><br></span>  
                    <a href="./index_team.php?page=project_register&pages=26" class="d-flex justify-content-center">
                    <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </svg></span>&nbsp;<span class="d-flex"> Create New Project</span>
                    </a>    
                    <br>
                    <a href="./index_team.php?page=project_new_register&pages=26" class="d-flex justify-content-center">
                    <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </svg></span>&nbsp;<span class="d-flex"> Registered Project</span>
                    </a>   
                   <!-- <a href="./index_team.php?page=target_register&pages=27" class="d-flex justify-content-center">
                    <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </svg></span>&nbsp;<span class="d-flex"> Target Register</span>
                    </a>  
                    <a href="./index_team.php?page=schedule_register&pages=30" class="d-flex justify-content-center">
                    <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </svg></span>&nbsp;<span class="d-flex"> Schedule Register</span>
                    </a>  -->
                    <br>
                 </div> 
                    <div class="col2"  style="background-color:#E5E5E5;position:relative;">   
                   
   
        <div class="col container-padding">  
            <div class="row">
                <div class="col-sm-6">
                    <h6><p style="color:green"><b>REGISTERED PROJECT LIST</b></p></h6>
                </div>
            </div>  
        </div> 
        <table id="example" class="table table-striped  table-bordered data-table-export table-hover" width="100%" cellspacing="0">
                <thead class="table-dark">
                    <tr> 
                        <th style="background-color:teal">Project ID</th>
                        <th style="background-color:teal">Project Title</th>
                        <th style="background-color:teal">Company</th>
                        <th style="background-color:teal">Leader</th>  
                        <th style="background-color:teal">Project Schedule</th>  
                        <th style="background-color:teal">Action</th>
                    </tr>
                </thead> 
                <tbody><?php
                            $i = 1;
                            //$stat = array("Pending","Started","On-Progress","On-Hold","Over Due","Done");
                            $where = "";
                            if($_SESSION['login_jabatan'] == 206){
                                $where = " where manager_id = '{$_SESSION['login_id']}' ";
                            }elseif($_SESSION['login_jabatan'] == 3){
                                $where = " where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
                            }
                            $qry = $conn->query("SELECT *  FROM project_list a 
                                                   LEFT JOIN team_list c ON a.teams_id=c.teams_id 
                                                    LEFT JOIN schedule_time f ON a.project_id=f.project_id
                                                    LEFT JOIN company e ON e.company_id=c.company_id  
                                                    LEFT JOIN m_dept b ON c.dept_id=b.dept_id
                                                    LEFT JOIN management g ON g.management_id=c.management_id 
                                                    LEFT JOIN effect h ON a.project_id=h.project_id 
                                                    WHERE c.status_team=1 and a.approve1=1 and a.status_project=1
                                                    ORDER BY a.id ASC;");
                            while($row= $qry->fetch_assoc()):   
                            $company_sub_name=  $row['company_sub_name'];
                            $dept_name=  $row['dept_name']; 
                            $description=  $row['description']; 
                            $management_name=  $row['management_name']; 
                            $teams_name=  $row['teams_name'];
                            $teams_id=  $row['teams_id'];
                            $project_name=  $row['project_name'];
                            $project_id=  $row['project_id']; 
                            $approve1=$row['approve1'];
                            $date_approve1=$row['date_approve1'];
                            $description1=  $row['description1'];
                            $date_approve2=$row['date_approve2'];
                            $description2=  $row['description2'];
                            $leader_id=  $row['leader_id'];
                            $schedule_register=  $row['schedule_register'];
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
                            <tr> 
                    <td style="background-color:#FFFED4"><?php echo $project_id; ?></td>
                    <td style="background-color:white"><?php echo $project_name; ?></td>
                    <td style="background-color:white"><?php echo $company_sub_name; ?></td> 
                    <?php 
                    $teams = $conn->query("SELECT * FROM employee WHERE employee_id=' $leader_id'");
                    while($raw= $teams->fetch_assoc()):
                    ?>
                    <td style="background-color:white"><?php echo $raw['employee_name']; ?></td>
                    <?php endwhile; ?>
                    <?php 
                          $teams = $conn->query("SELECT * FROM schedule_time WHERE project_id='$project_id'");
                          while($raw= $teams->fetch_assoc()):
                    ?>
                     <td><div class="row" ><div class="col"><b>P</b><input  id="datetimepicker1" class="form-control" onclick="return  openmodal1(this);" value="<?php echo $raw['schedule_register']; ?>" readonly></input> </div>  
                    <div class="col"><b>D</b><input id="datetimepicker1" onclick="return  openmodal2(this);"  class="form-control" value="<?php echo $raw['schedule_plan']; ?>" readonly></input></div>
                     <div class="col"><b>C</b><input id="datetimepicker1" onclick="return  openmodal3(this);" class="form-control" value="<?php echo $raw['schedule_do']; ?>" readonly> </input> </div>
                      <div class="col"><b>A</b><input id="datetimepicker1" onclick="return  openmodal4(this);"  class="form-control" value="<?php echo $raw['schedule_action']; ?>" readonly> </input> </div>
                      <div  class="col"><b>Final</b><input  id="datetimepicker1"  onclick="return  openmodal5(this);" class="form-control" value="<?php echo $raw['schedule_final']; ?>" readonly></input></div></div> </td>
                     <td style="background-color:white">
                     <button   class="btn btn-outline-success border-success" data-toggle="modal"
                         data-target="#modal<?php echo $project_id; ?>">View</button> </td>
                          

                      

           <!-- Modal1 -->
    <div id="myModal1" class="modal fade"  id="feedback-modal" role="dialog">
      <div class="modal-dialog">
         
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header bg-primary">
            <h4 class="modal-title">Plan</h4> 
          </div>
      
      <form id="myForm" action="approve1_schedule_plan.php" method="POST">  
        <input type="text" hidden id="project_id"  name="project_id" class="form-control" readonly value="<?php echo isset($project_id) ? $project_id : '' ?>">
          <div class="modal-body"> 
            <input type="date" class="form-control" name="schedule_register" id="schedule_register" value="<?php echo $raw['schedule_register']; ?>" required="required"  style="background-color:white;margin-bottom:5px"></p>
             <strong>Note</strong> 					
            <textarea id="description" name="description"  class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
            </div> 
          <div class="modal-footer">
          <input type="button"  class="btn btn-outline-success border-success" data-bs-toggle="modal" data-bs-target="#feedback-modal"   value="Approve"></input>
          <input type="button"  class="btn btn-outline-danger border-danger" data-bs-toggle="modal" data-bs-target="#feedback-reject"   value="Reject"></input> 
           <button type="button" class="btn btn-outline-secondary border-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
          </div>
        </div> 
      </form>	 
      </div>
    </div>
    
        <!-- Modal2 -->
        <div id="myModal2" class="modal fade"  role="dialog">
      <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header bg-primary">
            <h4 class="modal-title">Do</h4> 
          </div>
      <form id="myForm" action="approve1_schedule_do.php" method="POST">  
         <input type="text" hidden id="project_id"  name="project_id" class="form-control" readonly value="<?php echo isset($project_id) ? $project_id : '' ?>">
        <div class="modal-body"> 
            <input type="date" class="form-control" name="schedule_plan" id="schedule_plan"  value="<?php echo $raw['schedule_plan']; ?>" required="required"  style="background-color:white;margin-bottom:5px"></p>
            <strong>Note</strong> 					
            <textarea id="description" name="description"  class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
            </div>
          <div class="modal-footer">
           <button type="button" class="btn btn-outline-secondary border-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
          </div>
      </form>	 
        </div> 
      </div>
    </div>
    

        <!-- Modal3 -->
        <div id="myModal3" class="modal fade" role="dialog">
      <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header bg-primary">
            <h4 class="modal-title">Check</h4> 
          </div> 
      <form id="myForm" action="approve1_schedule_check.php" method="POST">  
        <input type="text" hidden id="project_id"  name="project_id" class="form-control" readonly value="<?php echo isset($project_id) ? $project_id : '' ?>">
        
          <div class="modal-body"> 
            <input type="date" class="form-control" name="schedule_do" id="schedule_do" value="<?php echo $raw['schedule_do']; ?>" required="required"  style="background-color:white;margin-bottom:5px"></p>
            <strong>Note</strong> 					
            <textarea id="description" name="description"  class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
           </div>
          <div class="modal-footer">
          <input type="button"  class="btn btn-outline-success border-success" data-bs-toggle="modal" data-bs-target="#feedback-modal"   value="Approve"></input>
          <input type="button"  class="btn btn-outline-danger border-danger" data-bs-toggle="modal" data-bs-target="#feedback-reject"   value="Reject"></input> 
           <button type="button" class="btn btn-outline-secondary border-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
          </div>
      </form>	 
        </div> 
      </div>
    </div>
    

        <!-- Modal4 -->
        <div id="myModal4" class="modal fade" role="dialog">
      <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header bg-primary">
            <h4 class="modal-title">Action</h4> 
          </div> 
      <form id="myForm" action="approve1_schedule_action.php" method="POST">  
        <input type="text" hidden id="project_id"  name="project_id" class="form-control" readonly value="<?php echo isset($project_id) ? $project_id : '' ?>">
        
          <div class="modal-body"> 
            <input type="date" class="form-control" name="schedule_action" id="schedule_action" value="<?php echo $raw['schedule_action']; ?>" required="required"  style="background-color:white;margin-bottom:5px"></p>
            <strong>Note</strong> 					
            <textarea id="description" name="description"  class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
            </div>
          <div class="modal-footer">
          <input type="button"  class="btn btn-outline-success border-success" data-bs-toggle="modal" data-bs-target="#feedback-modal"   value="Approve"></input>
          <input type="button"  class="btn btn-outline-danger border-danger" data-bs-toggle="modal" data-bs-target="#feedback-reject"   value="Reject"></input> 
           <button type="button" class="btn btn-outline-secondary border-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
          </div>
      </form>	 
        </div> 
      </div>
    </div>

    
        <!-- Modal5 -->
        <div id="myModal5" class="modal fade" role="dialog">
      <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header bg-primary">
            <h4 class="modal-title">Final</h4> 
          </div> 
      <form id="myForm" action="approve1_schedule_final.php" method="POST">  
        <input type="text" hidden id="project_id"  name="project_id" class="form-control" readonly value="<?php echo isset($project_id) ? $project_id : '' ?>">
        
          <div class="modal-body"> 
            <input type="date" class="form-control" name="schedule_final" id="schedule_final" value="<?php echo $raw['schedule_final']; ?>" required="required"  style="background-color:white;margin-bottom:5px"></p>
            <strong>Note</strong> 					
            <textarea id="description" name="description"  class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
            </div>
          <div class="modal-footer">
          <input type="button"  class="btn btn-outline-success border-success" data-bs-toggle="modal" data-bs-target="#feedback-modal"   value="Approve"></input>
          <input type="button"  class="btn btn-outline-danger border-danger" data-bs-toggle="modal" data-bs-target="#feedback-reject"   value="Reject"></input> 
           <button type="button" class="btn btn-outline-secondary border-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
          </div>
      </form>	 
        </div> 
      </div>
    </div>
    <?php endwhile; ?>
                 
<div class="modal" id="modal<?php echo $project_id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog  modal-xl">
    <div class="modal-content">
        <div class="modal-header w3-teal">
            <h5 class="modal-title" id="exampleModalLabel">View Project Registration </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div> 
        <div class="modal-body">
            <form  class="row g-10 "> 
            <div class="col container-padding forTop">    
                 <div class="row"> 
                    <div class="col-sm-6">
                        <h6><p style="color:green"><b>Project</b></p></h6>
                    </div> 
                  </div> 
                  <div class="row forTop"> 
                      <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-8">
                                <label class="form-label">Project Title</label>
                                <input type="text" class="form-control"  value="<?php echo $project_name; ?>" id="inputPassword" disabled>
                            </div> 
                            <div class="col-md-4">
                                <label class="form-label">Project ID</label>
                                <input type="text" class="form-control"  value="<?php echo $project_id; ?>" id="inputEmail" disabled>
                            </div>
                        </div> 
                      </div> 
                  </div> 
            <br>
            <div class="row forTop"> 
                  <div class="col-md-12">
                    <h6><p style="color:green"><b>Effect Type</b></p></h6>
                    <div class="row p-3 border" style="background-color:#ced4da">
                      <div class="col-md-2">
                        <div class="form-check">
                        <?php if($effect1=='1'){?>
                          <input class="form-check-input" type="checkbox" id="effect_type" name="effect1" value="<?php echo $effect1;?>" checked>
                          <?php } else { ?> 
                          <input class="form-check-input" type="checkbox" id="effect_type" name="effect1" value="">
                          <?php }?>
                          <label class="form-check-label">Productivity</label>
                        </div> 
                      </div>
                      <div class="col-md-2">
                        <div class="form-check">
                        <?php if($effect2=='2'){?>
                          <input class="form-check-input" type="checkbox" id="effect_type" name="effect2" value="<?php echo $effect2;?>" checked>
                          <?php } else { ?> 
                          <input class="form-check-input" type="checkbox" id="effect_type" name="effect2" value="">
                          <?php }?>
                          <label class="form-check-label">Quality</label>
                        </div> 
                      </div>
                      <div class="col-md-2">
                        <div class="form-check">
                        <?php if($effect3=='3'){?>
                          <input class="form-check-input" type="checkbox" id="effect_type" name="effect3" value="<?php echo $effect3;?>" checked>
                          <?php } else { ?> 
                          <input class="form-check-input" type="checkbox" id="effect_type" name="effect3" value="">
                          <?php }?>
                          <label class="form-check-label">Cost</label>
                        </div> 
                      </div>
                      <div class="col-md-2">
                        <div class="form-check">
                        <?php if($effect4=='4'){?>
                          <input class="form-check-input" type="checkbox" id="effect_type" name="effect4" value="<?php echo $effect4;?>" checked>
                          <?php } else { ?> 
                          <input class="form-check-input" type="checkbox" id="effect_type" name="effect4" value="">
                          <?php }?>
                          <label class="form-check-label">Safety</label>
                        </div>
                      </div>
                      <div class="col-md-2">
                        <div class="form-check">
                        <?php if($effect5=='5'){?>
                          <input class="form-check-input" type="checkbox" id="effect_type" name="effect5" value="<?php echo $effect5;?>" checked>
                          <?php } else { ?> 
                          <input class="form-check-input" type="checkbox" id="effect_type" name="effect5" value="">
                          <?php }?>
                          <label class="form-check-label">Environment</label>
                        </div> 
                      </div> 
                      <div class="col-md-2">
                      <div class="form-check">
                      <?php if($effect6=='6'){?>
                        <input class="form-check-input" type="checkbox" id="effect_type" name="effect6" value="<?php echo $effect6;?>" checked>
                        <?php } else { ?> 
                        <input class="form-check-input" type="checkbox" id="effect_type" name="effect6" value="">
                        <?php }?>
                        <label class="form-check-label">Other</label>
                      </div> 
                      </div> 
                    </div>   
                  </div>   
            </div> 
          <br> 
            <div class="row forTop"> 
              <div class="col-md-12">
                <h6><p style="color:green"><b>Schedule</b></p></h6>
                    <div class="row">
                        <div class="col-md-2"> 
                              <div class="inputText">Register</div>
                              <input type="date" class="form-control" name="schedule_register" id="schedule_register" value="<?php echo $schedule_register; ?>" required="required"  value="<?php echo $schedule_register; ?>"  style="background-color:white;margin-bottom:5px"  disabled>
                       
                        </div>  
                        <div class="col-md-2"> 
                              <div class="inputText">Plan</div>
                              <input type="date" class="form-control" name="schedule_plan" id="schedule_plan" value="<?php echo $schedule_plan; ?>" required="required" value="<?php echo $schedule_plan; ?>"  style="background-color:white;margin-bottom:5px"  disabled>
                        
                        </div>  
                        <div class="col-md-2"> 
                              <div class="inputText">Do</div>
                              <input type="date" class="form-control" name="schedule_do" id="schedule_do" value="<?php echo $schedule_do; ?>" required="required" value="<?php echo $schedule_do; ?>"  style="background-color:white;margin-bottom:5px"  disabled>
                          
                        </div>  
                        <div class="col-md-2"> 
                              <div class="inputText">Check / Action</div>
                              <input type="date" class="form-control" name="schedule_action" id="schedule_action" value="<?php echo $schedule_action; ?>" required="required" value="<?php echo $schedule_action; ?>"  style="background-color:white;margin-bottom:5px"  disabled>
                        
                        </div>
                        <div class="col-md-2"> 
                              <div class="inputText">Final</div>
                              <input type="date" class="form-control" name="schedule_action" id="schedule_action" value="<?php echo $schedule_final; ?>" required="required"  style="background-color:white;margin-bottom:5px"  disabled>
                         
                        </div> 
                    </div>   
              </div>   
            </div>   
            <br>
            
            <div class="row forTop"> 
                <div class="col-md-12">
                  <div class="row">
                    <div class="col-md-8">
                      <label for="inputState" class="form-label">Teams Name</label> 
                          <?php
                          $fakultas = mysqli_query($conn,"SELECT * FROM team_list a LEFT JOIN  teams_sheet b 
                                                          ON a.teams_id=b.teams_id 
                                                          WHERE a.teams_id='$teams_id' GROUP BY a.teams_id");
                        while($raw= $fakultas->fetch_assoc()):  
                              ?> 
                              <input class="form-control  form-select-solid" style="background-color:white" name="teams_name" id="teams_name" value="<?php echo $raw['teams_name']; ?>"  disabled>
                        
                              <?php endwhile; ?>  
                    </div>
                    <div class="col-md-4">
                      <label for="inputState" class="form-label">Teams Leader</label>  	 
                      <?php 
                        $teams = $conn->query("SELECT * FROM employee WHERE employee_id=' $leader_id'");
                        while($raw= $teams->fetch_assoc()):
                        ?>
                        <input class="form-control  form-select-solid" style="background-color:white" name="leader_id" id="leader_id" value="<?php echo $raw['employee_name']; ?>"  disabled>
                        <?php endwhile; ?>  
                    </div>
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
              ?> 
              <div class="row forTop">  
                        <div class="inputText">Members</div>  
                        <div class="col-md-12">    
                            <div class="row">   
                              <div class="col" >                               
                                  <div class="col-md-12">   
                                              <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 1" name="emp1" id="emp1"  disabled>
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
                                  </div>
                                  <div class="col-md-12">   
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
                                  </div>   
                                  <div class="col-md-12">  
                                              <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 3" name="emp1" id="emp1"  disabled>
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
                                  </div>
                                  <div class="col-md-12">  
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
                                  </div>  
                                  <div class="col-md-12">  
                                          <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 5" name="emp1" id="emp1"  disabled >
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
                                  </div>      
                              </div>  
                              <div class="col" >      
                                <div class="col-md-12">  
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
                                </div> 
                                <div class="col-md-12">  
                                        <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 7" name="emp1" id="emp1"  disabled>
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
                                </div>   
                                <div class="col-md-12">  
                                    <select style="width: 100%" class="form-control w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 8" name="emp1" id="emp1"  disabled>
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
                                </div> 
                                <div class="col-md-12">  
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
                                </div> 
                                <div class="col-md-12">  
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
                                </div>     
                              </div>     
                            </div>     
                          </div>  
              </div>    
              <?php endwhile; ?> 

              <div class="row forTop">  
                <div class="col-md-12">
                    <label for="inputAddress" class="form-label">Problem Statement</label> 
                    <textarea type="text" class="form-control form-select-solid" id="inputAddress"  disabled><?php echo $description; ?></textarea>
                </div> 
              </div> 

              <div class="row">
                <div class="col-12">
                    <br>   
                    <div class="modal-footer">
                          <a href="#" class="btn btn-outline-warning" data-dismiss="modal">Close</a>
                    </div>
                </div> 
              </div>
        </form>   
        </div>
    </div>
  </div> 
</div> </tr> <?php endwhile; ?> 
                </tbody>
            </table>   
<!--
<div class="modal" id="modal2<?php echo $teams_id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header w3-yellow">
                <h5 class="modal-title" id="exampleModalLabel">Edit Team List</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div> 
            <div class="modal-body">
                <form>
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
                        <div> 
                                <img class="grid_image mx-auto d-block img-fluid img-thumbnail img" src="assets/uploads/tim/<?php echo $file_dok; ?>" width="313px" height="178px" alt="<?php echo $file_dok; ?>" >
                        </div>   
                    </div> 
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary">Save changes</button>
            </div>
        </div>
    </div>
</div>    -->            
      </div>
        </div>
            </div> 

             
          </div>   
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
 
<script>
    $(document).ready(function() {
    $('.teams_member').select2();
});
</script>
<script>
  /* new DataTable('#example', {
    var table = $('#example').DataTable({
        data: data,
        columns: [
            {data: 0, title:'webmaster'},
            {data: 1, title: 'offer_name'},
            {data: 2, title: 'arcdate'},
            {data: 3, title: 'User / Offer / Date / Order', class: 'order_id'},
            {data: 4, title: 'User / Offer / Date / Order', class: 'order_id'},
        ],      
        order: [[0, 'asc'], [1, 'asc'], [2, 'asc']],
        columnDefs: [ {
            targets: [ 0, 1, 2],
            visible: false
        } ],    
        stripeClasses: [],
        paging: false,
        searching: false,
        rowGroup: {
            dataSrc: ['webmaster', 'offer_name', 'arcdate'],
            startRender: function(rows, group, level) {
                var all;

                if (level === 0) {
                    top = group;
                    all = group;
                } else if (level === 1) {
                    parent = top + group; 
                    all = parent; 
                    // if parent collapsed, nothing to do
                    if (!!collapsedGroups[top]) {
                        return;
                    }                   
                } else {
                    // if parent collapsed, nothing to do
                    if (!!collapsedGroups[parent]) {
                        return;
                    } 
                    all = top + parent + group;
                }

                var collapsed = !!collapsedGroups[all];

                rows.nodes().each(function(r) {
                    r.style.display = collapsed ? 'none' : '';
                });

                return $('<tr/>')
                    .append('<td>' + group + ' (' + rows.count() + ')</td>')
                    .attr('data-name', all)
                    .toggleClass('collapsed', collapsed);
            }
        }
    });

    $('#table_orders tbody').on('click', 'tr.dtrg-start', function() {
        var name = $(this).data('name');
        collapsedGroups[name] = !collapsedGroups[name];
        table.draw(false);
    });
});*/
</script>
<script>
$('#example').dataTable({
  responsive: true,
  bAutoWidth: false, 
  aoColumns : [
    { sWidth: '8%' },
    { sWidth: '15%' },
    { sWidth: '8%' },
    { sWidth: '10%' },
    { sWidth: '50%' },  
    { sWidth: '10%' }
  ]
});
</script>
<script> 

/*	$(document).ready(function(){
	  var table = $('#example').DataTable( {  
		"drawCallback": function( settings ) { 
		$('[data-toggle="popover"]').popover();  
		},
		});
	});*/
</script>
<script type="text/javascript">
/*new DataTable('#example', {
    responsive: true
});*/
    </script>
<script>
  function openmodal1(input) { 
     $('#myModal1').modal('show'); 
   }
    </script>
<script>
  function openmodal2(input) { 
     $('#myModal2').modal('show'); 
   }
</script> 
<script>
  function openmodal3(input) { 
     $('#myModal3').modal('show'); 
   }
</script> 
<script>
  function openmodal4(input) {   
     $('#myModal4').modal('show'); 
   }
</script> 
<script>
  function openmodal5(input) { 
     $('#myModal5').modal('show'); 
   }
</script> 
<script>
// Get the modal
var modal = document.getElementsByClassName('modal');

// Get the button that opens the modal
var btn = document.getElementsByClassName("myBtn");


// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close");

// When the user clicks the button, open the modal 
btn[0].onclick = function() {
    modal[0].style.display = "block";
}

btn[1].onclick = function() {
    modal[1].style.display = "block";
}
// When the user clicks on <span> (x), close the modal
span[0].onclick = function() {
    modal[0].style.display = "none";
}

span[1].onclick = function() {
    modal[1].style.display = "none";
}
// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
    if (event.target == modal[0]) {
         modal[0].style.display = "none";
     }
    if (event.target == modal[1]) {
         modal[1].style.display = "none";
     }  
}
</script> 