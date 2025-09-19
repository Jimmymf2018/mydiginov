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
 
   
 </style>  
   
  <style>  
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
 </style>
 <style> 
 </style>
<!--
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="#"><?php echo $company_name; ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?php echo $company_sub_name; ?></li>
  </ol>
</nav>  -->
<section>  <div class="scroll">
      <div class="row" style="background-color:#ebfff0;">
          <div class="col1" style="background-color:#D1D1D1;">
            <br>
            <!---->
            <b><span class="d-flex justify-content-center">Project Progress</span></b> <br> 
            <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
            <img  class="element shape-fill" src="assets/img/Animation - 1701532267494.gif" fill="none" width="206px" height="164px">
            </a> </center><br></span> 
            

          <!--  <a href="./index_team.php?page=project_register&pages=26" class="d-flex justify-content-center">
            <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                </svg></span>&nbsp;<span class="d-flex"> Project Register</span>
            </a>  --> 
          </div> 
          <div class="col2"  style="background-color:#E5E5E5;position:relative;">    
          <div class="col container-padding">  
              <div class="row">
                  <div class="col-sm-6">
                      <h6><p style="color:green"><b>PROJECT PROGRESS</b></p></h6>
                  </div>
              </div>  
          </div> 
            <div class="container">      
              <table id="example" class="table table-striped  table-bordered data-table-export table-hover" width="100%" cellspacing="0">
                      <thead class="table-dark">
                          <tr>   
                              <th style="background-color:teal">Project Title</th>
                              <th style="background-color:teal">Register</th>
                              <th style="background-color:teal">Plan</th>  
                              <th style="background-color:teal">Do</th>  
                              <th style="background-color:teal">Check Action</th>
                              <th style="background-color:teal">Final</th>
                              <th style="background-color:teal">Action</th>
                          </tr>
                      </thead>  
                          <tr>   
                              <?php 
                                  $qry = $conn->query("SELECT *  FROM project_list a 
                                                      LEFT JOIN schedule_time b ON a.project_id=b.project_id   
                                                      LEFT JOIN  progress_schedule c ON a.project_id=c.project_id 
                                                      GROUP BY a.project_id
                                                      ORDER BY a.id ASC;");
                                  while($row= $qry->fetch_assoc()):      
                                  $teams_id=  $row['teams_id'];
                                  $project_id=  $row['project_id'];  
                                  $project_name=  $row['project_name'];  
                                  $schedule_register=  $row['schedule_register'];
                                  $schedule_plan=  $row['schedule_plan'];
                                  $schedule_do=  $row['schedule_do'];
                                  $schedule_action=  $row['schedule_action'];
                                  $schedule_final=  $row['schedule_final'];  
                                  $sch1=  $row['schedule_p'];  
                                  $sch2=  $row['schedule_d'];  
                                  $sch3=  $row['schedule_c'];  
                                  $sch4=  $row['schedule_f'];  
                                  $sch5=  $row['schedule_r'];   
                                  ?>     
                            <td style="background-color:#FFFED4"><?php echo $project_name; ?></td> 
                            <td style="background-color:silver"> 
                                <?php 
                                  $teams = $conn->query("SELECT * FROM pdca WHERE pdca='$sch1' ");
                                  while($r1w= $teams->fetch_assoc()):
                                  ?>       
                                  <?php echo $r1w['pdca_name']; ?>
                                    <?php endwhile; ?>
                            </td>
                            <td style="background-color:silver">
                              <?php 
                                  $teams = $conn->query("SELECT * FROM pdca WHERE pdca='$sch2' ");
                                  while($r1w= $teams->fetch_assoc()):
                                  ?>       
                                   <?php echo $r1w['pdca_name']; ?> 
                                    <?php endwhile; ?>
                          </td>
                          <td style="background-color:silver">
                          <?php 
                                  $teams = $conn->query("SELECT * FROM pdca WHERE pdca='$sch3' ");
                                  while($r1w= $teams->fetch_assoc()):
                                  ?>       
                                  <?php echo $r1w['pdca_name']; ?> 
                                    <?php endwhile; ?>
                          </td>
                          <td style="background-color:silver">
                          <?php 
                                  $teams = $conn->query("SELECT * FROM pdca WHERE pdca='$sch4' ");
                                  while($r1w= $teams->fetch_assoc()):
                                  ?>       
                                   <?php echo $r1w['pdca_name']; ?> 
                                    <?php endwhile; ?>
                          </td>
                          <td style="background-color:silver">
                          <?php 
                                  $teams = $conn->query("SELECT * FROM pdca WHERE pdca='$sch5' ");
                                  while($r1w= $teams->fetch_assoc()):
                                  ?>       
                                <?php echo $r1w['pdca_name']; ?> 
                                    <?php endwhile; ?>
                            </td>
                            <td> 
                            <!-- <a href ="./index_team.php?page=update_schedule_progress&project_id=<?php echo $project_id;?>"  class="btn btn-outline-success border-success" >Save<?php echo isset($project_id) ? $project_id : '' ?></a>
                        
                            <input type="submit" class="btn btn-outline-success border-success" value="Submit<?php echo $project_id; ?>"/>
                            <button   type="submit" class="btn btn-outline-success border-success" >Save<?php echo $project_id; ?></button>-->
                              
                            <button   class="btn btn-outline-success border-success" data-toggle="modal" data-target="#modal<?php echo $project_id; ?>">Update</button> 
                        </td>  
                      <div class="modal" id="modal<?php echo $project_id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel"    aria-hidden="true">
                          <div class="modal-dialog modal-sm">
                              <div class="modal-content">
                                  <div class="modal-header w3-teal">
                                      <h5 class="modal-title" id="exampleModalLabel">Project Schedule</h5>
                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                          <span aria-hidden="true">&times;</span>
                                      </button>
                                  </div>  
                                  <div class="modal-body">
                                <form class="feedback" action="update_schedule_progress.php" name="feedback" method="POST"   enctype="multipart/form-data"  > 
                                <input type="text" hidden name="project_id" class="form-control" readonly value="<?php echo isset($project_id) ? $project_id : '' ?>">
                         
                                <div class="col container-padding forTop">    
                                        <div class="row"> 
                                          <div class="col-sm-6">
                                              <h6><p style="color:green"><b>Project</b></p></h6>
                                          </div> 
                                        </div> 
                                        <div class="form-group">
                                            <label for="exampleFormControlInput1">ID Project</label>
                                            <input type="text" class="form-control" value="<?php echo $project_id; ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleFormControlTextarea1">Project Name</label>
                                            <input class="form-control" value="<?php echo $project_name; ?>" ></input>
                                        </div>
                                        <div class="form-group">
                                            <div class="inputText">Register</div>
                                                    <select  style="width:100%" class="form-control w3-select w3-border select2"  data-placeholder="Select an Department"
                                                        name="sch1" id="sch1" >
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM pdca");
                                                            while($row= $teams->fetch_assoc()):
                                                            ?>
                                                        <option
                                                            class="teams<?php echo $row['pdca'] ?>"
                                                            role="<?php echo $row['pdca']; ?>"
                                                            value="<?php echo $row['pdca'] ?>"
                                                            <?php echo isset($sch1) && in_array($row['pdca'],explode(',',$sch1)) ? "selected" : '' ?>>
                                                            <?php echo ucwords($row['pdca_name']) ?>
                                                        </option>
                                                        <?php endwhile; ?>
                                                    </select>
                                            </div> 
                                        <div class="form-group">
                                            <div class="inputText">Plan</div>
                                                    <select  style="width:100%"   class="form-control w3-select w3-border select2"  data-placeholder="Select an Plan"
                                                        name="sch2" id="sch2" >
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM pdca");
                                                            while($row= $teams->fetch_assoc()):
                                                            ?>
                                                        <option
                                                            class="teams<?php echo $row['pdca'] ?>"
                                                            role="<?php echo $row['pdca']; ?>"
                                                            value="<?php echo $row['pdca'] ?>"
                                                            <?php echo isset($sch2) && in_array($row['pdca'],explode(',',$sch2)) ? "selected" : '' ?>>
                                                            <?php echo ucwords($row['pdca_name']) ?>
                                                        </option>
                                                        <?php endwhile; ?>
                                                    </select>
                                            </div> 
                                        <div class="form-group">
                                            <div class="inputText">Do</div>
                                                    <select  style="width:100%"  class="form-control w3-select w3-border select2"  data-placeholder="Select an Department"
                                                        name="sch3" id="sch3" >
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM pdca");
                                                            while($row= $teams->fetch_assoc()):
                                                            ?>
                                                        <option
                                                            class="teams<?php echo $row['pdca'] ?>"
                                                            role="<?php echo $row['pdca']; ?>"
                                                            value="<?php echo $row['pdca'] ?>"
                                                            <?php echo isset($sch3) && in_array($row['pdca'],explode(',',$sch3)) ? "selected" : '' ?>>
                                                            <?php echo ucwords($row['pdca_name']) ?>
                                                        </option>
                                                        <?php endwhile; ?>
                                                    </select>
                                            </div> 
                                        <div class="form-group">
                                            <div class="inputText">Check & Action</div>
                                                    <select   style="width:100%"  class="form-control w3-select w3-border select2"  data-placeholder="Select an Department"
                                                        name="sch4" id="sch4" >
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM pdca");
                                                            while($row= $teams->fetch_assoc()):
                                                            ?>
                                                        <option
                                                            class="teams<?php echo $row['pdca'] ?>"
                                                            role="<?php echo $row['pdca']; ?>"
                                                            value="<?php echo $row['pdca'] ?>"
                                                            <?php echo isset($sch4) && in_array($row['pdca'],explode(',',$sch4)) ? "selected" : '' ?>>
                                                            <?php echo ucwords($row['pdca_name']) ?>
                                                        </option>
                                                        <?php endwhile; ?>
                                                    </select>
                                            </div> 
                                        <div class="form-group">
                                            <div class="inputText">Final</div>
                                                    <select  style="width:100%" class="form-control w3-select w3-border select2"  data-placeholder="Select an Department"
                                                        name="sch5" id="sch5" >
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM pdca");
                                                            while($row= $teams->fetch_assoc()):
                                                            ?>
                                                        <option
                                                            class="teams<?php echo $row['pdca'] ?>"
                                                            role="<?php echo $row['pdca']; ?>"
                                                            value="<?php echo $row['pdca'] ?>"
                                                            <?php echo isset($sch5) && in_array($row['pdca'],explode(',',$sch5)) ? "selected" : '' ?>>
                                                            <?php echo ucwords($row['pdca_name']) ?>
                                                        </option>
                                                        <?php endwhile; ?>
                                                    </select>
                                            </div> 
                                            
                                        <div class="row">
                                        <div class="modal-footer">
                                          <div class="col-6">  
                            <button type="submit" class="btn btn-outline-success"   name="submit" >Progress</button> 
                                          </div>
                                        </div>
                                        </div>
                                    </div>
                                  </form>
                                </div>
                              </div>
                          </div>
                      </div>
                </tr>  
                  <?php endwhile; ?>    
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
   
<script>
$('#example').dataTable({
  responsive: true,
  bAutoWidth: false  
});
</script>
<script> 
</script>
<script> 
</script>
<script> 
</script>