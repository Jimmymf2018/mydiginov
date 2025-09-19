<?php 
include 'db_connect.php' ;
 $pages=35; ?> 
<style>.column, .col1, .col2 { position: relative;  /* height:50%; */ height: auto; } .width-6x { display: inline-block; position: center; width: 15%; float: left; } .width-7x { display: inline-block; position: relative; width: 85%; float: right; } .container-padding { padding: 1em 2%; margin-left: 10px; margin-top: 5px; } .container-madding { padding: 1em 1%; margin-top: 85px; } @media screen and (max-width: 320px) { .column {  width: 100%; }  .width-6 {  display: inline-block;  position: relative;  width: 80%;  float: left;  margin-left: 40px; }  .grid_image {  width: 30%;  height: 30%;  object-fit: cover;  transition: 0.5s ease-in; }  .container-madding {  padding: 1em 1%;  margin-top: -15px; } } @media screen and (max-width: 480px) { .column {  width: 100%; }  .width-6 {  display: inline-block;  position: relative;  width: 80%;  float: left;  margin-left: 60px; }  .grid_image {  width: 50%;  height: 50%;  object-fit: cover;  transition: 0.5s ease-in; }  .container-madding {  padding: 1em 1%;  margin-top: -65px; } } @media screen and (max-width: 600px) { .column, .col1, .col2 {  width: 100%;  height: 80%; }  .width-6 {  display: inline-block;  position: relative;  width: 80%;  float: left;  margin-left: 60px; }  .grid_image {  width: 50%;  height: 50%;  object-fit: cover;  transition: 0.5s ease-in; }  .container-madding {  padding: 1em 1%;  margin-left: 60px; }  .column.side, .column.middle {  width: 100%;  height: 90%; }  .column.middle {  width: 50%;  height: 100%; } } @media screen and (max-width: 768px) { .column, .col1, .col2 {  width: 100%;  height: 80%; }  .width-6 {  display: inline-block;  position: relative;  width: 80%;  float: left;  margin-left: 60px; }  .column.side, .column.middle {  width: 100%;  height: 100%;  transition: 0.5s ease-in; } } @media screen and (max-width: 1024px) { .column, .col1, .col2 {  width: 100%;  height: 80%; }  .width-6 {  display: inline-block;  position: relative;  width: 80%;  float: left;  margin-left: 60px; } } @media screen and (max-width: 1300px) { .column, .col1, .col2 {  width: 100%;  height: 80%; }  .width-6 {  display: inline-block;  position: relative;  width: 80%;  float: left;  margin-left: 60px; } } .forMid { padding: 6px 12px; background-color: #C3D7B7; } .forTop { padding: 6px 12px; background-color: #72B2A6; } .forDown { padding: 6px 12px; background-color: #72B2A6; } .forBorder { padding: 5px 10px; background-color: #F9F9F9; }</style> 
<style>table.dataTable tr.dtrg-group.dtrg-level-0 td { font-weight: bold; font-size: 12px; } table.dataTable tr.dtrg-group td { background-color: #B0C4DE; } table.dataTable tr.dtrg-group.dtrg-level-1 td:first-child { padding-left: 2em; font-weight: normal; font-size: 12px; } table.dataTable tr.dtrg-group.dtrg-level-1 td { background-color: #F0FFFF; padding-top: 0.25em; padding-bottom: 0.25em; } table.dataTable tr.dtrg-group.dtrg-level-2 td:first-child { padding-left: 3em; font-size: 12px; font-weight: normal; } table.dataTable tr.dtrg-group.dtrg-level-2 td { background-color: #FFFFE0; } table.dataTable.compact tbody tr td.order_id { padding-left: 4em; }</style> 
<style>th:first-child + th + th, 
td:first-child + td + td { display: none; } tr.group, 
tr.group:hover { background-color: #ddd !important; } .table .thead-dark th { color: #fff; background-color: #212529; border-color: #b2c2b3; }</style> 
<style>/* Fixed sidenav, full height *//* Style the sidenav links and the dropdown button */.sidenav a, .dropdown-btn { text-decoration: none; font-size: 14px; color: #000000; display: block; border: none; background: transparent; width: 100%; cursor: pointer; outline: none; float: left; } /* On mouse-over */.sidenav a:hover, .dropdown-btn:hover { color: #102FF5;/* float: left; */} /* Dropdown container (hidden by default). Optional: add a lighter background color and some left padding to change the design of the dropdown content */.dropdown-container { display: none; background-color: transparent; padding-left: 18px; float: left; } .scrollable { min-height: 100%; flex: 1;  /* 124px => 10px on container margin + 79px top div + 15px button + 20 px this top margin */ } /* Optional: Style the caret down icon */.fa-caret-down { float: right; padding-right: -15px; } /* table, th, td {
  border: 1px solid black;
} */</style> 
<?php 
/*$project_IDX = substr($id, 3);
$project_IDX = intval(00000);
$project_IDX = "KP-" . ($customer_ID + 1);
*/
$length = 10;    
$code= substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length);  
?> 
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css"> 
<script src="../config/js/jquery.dataTables.min.js"></script> 
<script src="../config/js/dataTables.bootstrap.min.js"></script> 
<link rel="stylesheet" href="../config/css/dataTables.bootstrap.min.css"/> 
<script src="../config/js/ajax.js"></script> 
<link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
<link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
<link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet"> 
<script src="https://code.jquery.com/jquery-2.2.4.min.js"></script> 
<section style="padding-bottom: 160px; width: auto; margin: 0 auto;"> 
    <div class="scrollable"> 
        <div class="row" style="background-color:#D1D1D1;"> 
            <div class="column side" style="background-color:#D1D1D1;"> <br> <b><span class="d-flex justify-content-center">Project Execution Plan</span></b> <br> <span class="ms-1 d-none d-sm-inline"><center>
                        <a href=""> <img class="element" src="../assets/img/reshot-illustration-startup-meeting-2B4Z5PCXW3.svg" width="206px" height="244px"> </a> 
                    </center><br></span> 
           
<?php include 'sidenav.php';?>                <br> 
            </div>             <br> 
            <div class="column middle" style="background-color:#E5E5E5;position:relative;"> 
                <div class="slideshow-container "> 
                    <div class="mySlides"> 
                        <div class="col width-12 container-padding"> 
                            <div class="row"> 
                                <div class="col"> 
                                    <legend>
                                        <h6><p style="color:green"><b>EDIT APPROVE FINAL SUBMISSION</b></p></h6>
                                    </legend>                                     
                                </div>    
                                <?php
                                    $project=$_GET['projects'];
                                    $code=$_GET['code'];
                                      $qry = $conn->query("SELECT *,a.cost_before  as costb,a.cost_after as costa,a.cost_saving as costs FROM project_final a 
                                        LEFT JOIN project_list b ON a.project_id=b.project_id    
                                        LEFT JOIN project_check c ON a.project_id=c.project_id   
                                        LEFT JOIN company e ON e.company_id=b.company_id  
                                        WHERE  a.project_id='$project'  and a.project_final='$code'
                                        ORDER BY a.id ASC");
                                            while($row= $qry->fetch_assoc()):  
                                            $project_id=  $row['project_id'];
                                            $project_name=  $row['project_name'];
                                            $date_created=date('Y-m-d', strtotime($row['date_created']));
                                            $project_y=  $row['project_y'];
                                            $project_unit=  $row['project_unit'];
                                            $project_baseline=  $row['project_baseline'];
                                            $project_target=  $row['project_target'];
                                            $project_result=  $row['project_result'];
                                            $project_achievement =  $row['project_achievement'];
                                            $file_dok=  $row['file_dok'];
                                            $standard=  $row['standard']; 
                                            $cost_before=  $row['costb'];
                                            $cost_after=  $row['costa']; 
                                            $cost_saving=  $row['costs'];
                                            $f_project=  $row['project_y'];
                                            $f_unit=  $row['project_unit'];
                                            $f_baseline=  $row['project_baseline'];
                                            $f_final=  $row['project_final'];
                                            $a_plan=  $row['a_plan'];
                                            $a_do=  $row['a_do'];
                                            $a_check=  $row['a_check'];
                                            $a_final=  $row['a_final'];
                                            $approve_check=  $row['approve_check'];
                                            $date_approve_check =  $row['date_approve_check'];
                                            $desc_check1=  $row['desc_check1'];
                                            $f_month1=$row['month1_project'];
                                            $f_month2=$row['month2_project'];
                                            $f_month3=$row['month3_project'];
                                            $f_month4=$row['month4_project'];
                                            $f_month5=$row['month5_project'];
                                            $f_month6=$row['month6_project'];
                                            $f_month7=$row['month7_project'];
                                            $f_month8=$row['month8_project'];
                                            $f_month9=$row['month9_project'];
                                            $f_month10=$row['month10_project'];
                                            $f_month11=$row['month11_project'];
                                            $f_month12=$row['month12_project'];
                        ?>                           
                                <form id="form1" name="form1" class="row g-10" action="update_final.php" method="POST" enctype="multipart/form-data"> 
                                   
                                <input type="text" hidden class="form-control  w3-select"  id="code" name="code" value="<?php echo $code;?>" > 
                            <div class="row">  
                                <div class="col-md-12">
                                    <div class="row"> 
                                        <div class="col-md-4"> 
                                            <div class="inputText">Project ID</div>                                             
                                            <input type="text" type="text" class="form-control  w3-select" id="project_id" name="project_id" value="<?php echo $project_id;?>" > 
                                        </div>                                         
                                        <div class="col-md-8"> 
                                            <div class="inputText">Project Name</div>                                             
                                            <input type="text" type="text" class="form-control  w3-select" value="<?php echo $project_name;?>" > 
                                        </div>                                         
                                    </div>                                     
                                    <div class="table-responsive-md">  
                                    <label style="color:#0071BC" >Projects Target & Result</label>                                     
                                    <div>         
                                    <div class="row">  
                                        <div class="col-md-12"> 
                                             <table id="table-fill" class="table table-striped table-bordered" width="100%">
                                                <thead   style="background-color:#0071BC">     
                                                    <tr> 
                                                    <th>       
                                                    <div   style="text-align:center;font-weight: bold;color:#FFFFFF;"  disabled>Project Y's </div>
                                                  </th>
                                                 <th> 
                                                <div   style="text-align:center;font-weight: bold;color:#FFFFFF;"  disabled>Unit</div>
                                                  </th>
                                                 <th>
                                                 <div   style="text-align:center;font-weight: bold;color:#FFFFFF;" disabled>Baseline/div>
                                                 </th>
                                                 <th>
                                                  <div   style="text-align:center;font-weight: bold;color:#FFFFFF;"   disabled>Target</div>
                                                 </th>
                                                 <th> 
                                                <div   style="text-align:center;font-weight: bold;color:#FFFFFF;"   disabled>Result</div>
                                                </th>
                                                 <th> 
                                                <div   style="text-align:center;font-weight: bold;color:#FFFFFF;" disabled>Achievement Ratio </div>
                                                 </th>
                                                 </tr>
                                                </thead>                                                   
                                                 <tbody>   
                                                    <tr>    
                                                    <td>     
                                                    <div><input type="text"  class="w3-select"  value="<?php echo $project_y;?>"></input></div>
                                                    </td>  
                                                    <td>  
                                                    <div><input type="text"  class="w3-select"    name="project_unit" id="project_unit" value="<?php echo $project_unit;?>" ></input></div>
                                                    </td>  
                                                    <td>  
                                                    <div><input type="text"  class="w3-select"  name="project_baseline" id="project_baseline" value="<?php echo $project_baseline;?>" ></input></div>
                                                    </td>  
                                                    <td>  
                                                    <div><input type="text"  class="w3-select"    name="project_target" id="project_target" value="<?php echo $project_target;?>" ></input></div>
                                                    </td>  
                                                    <td>  
                                                    <div><input type="text"  class="w3-select"    name="project_result" id="project_result" value="<?php echo $project_result;?>" ></input></div>
                                                    </td>  
                                                    <td>  
                                                    <div><input type="text"  class="w3-select"   name="project_achievement" id="project_achievement" value="<?php echo $project_achievement;?>" ></input></div>
                                                    </td> 
                                                 </tr>                                             
                                                </tbody>                                         
                                            </table>    
                                        </div>    
                                            </div>                                             
                                        </div>  
                                    </div>      
                                                              
                                 <label style="color:#0071BC" >Standardization</label>   
                                          <table  class="table table-striped table-bordered" width="100%">
                                    <thead  style="background-color:#0071BC" >                                  
                                                <tr> 
                                                    <th  width="2%"  style="text-align:center;font-weight: bold;color:white;">
                                                        <label>Standard</label>
                                                    </th>                     
                                                    <th  width="22%"  style="text-align:center;font-weight: bold;color:white;">
                                                        <label>Description</label>
                                                    </th>                                                   
                                                </tr>   
                                      </thead>    <?php 
                                      $teams = $conn->query("SELECT nos,standar,descrip FROM x_itemstandar_final WHERE project_id='$project_id'");
                                      while($raw= $teams->fetch_assoc()):
                                      ?> 
                                      <tbody>
                                                <tr>                                                
                                                    <td  width="2%">
                                                        <input type="text" class="w3-select"  value="<?php echo $raw['standar'];?>" >
                                                    </td>  
                                                    <td  width="32%">
                                                        <input type="text" class="w3-select"  value="<?php echo $raw['descrip'];?>" >
                                                    </td>                                                  
                                                </tr>                                            
                                            </tbody>        
                                        <?php endwhile; ?>                                   
                                        </table>    
                                        <br>     
                            <div class="row">  
                                <div class="col-md-12">
                                    <div class="row">                                
                                <label>Saving Cost Calculation</label>                                     
                                    <div class="col-md-12">
                                  <div class="row"> 
                                        <div id="div_1" class="col-md-4">
                                            <div><label>Cost Before</label> </div>  
                                         </div>  
                                        <div id="div_1" class="col-md-4">
                                            <div>  <label>Cost After </label> </div>  
                                        </div>  
                                        <div id="div_1" class="col-md-4">
                                            <div> <label>SavingCost/Year </div> 
                                        </div>                                                
                                        </div>                                           
                                        <div class="col-md-12">
                                  <div class="row"> 
                                        <div id="div_1" class="col-md-4">
                                            <div><input type="text" class="form-control  w3-select" name="cost_before" id="cost_before" required value="<?php echo $cost_before;?>" ></div>  
                                        </div>  
                                        <div id="div_1" class="col-md-4">
                                             <div> <input type="text" class="form-control  w3-select" name="cost_after" id="cost_after" required value="<?php echo $cost_after;?>" ></div>  
                                        </div>  
                                        <div id="div_1" class="col-md-4">
                                             <div> <input type="text" class="form-control  w3-select" name="cost_saving" id="cost_saving" required value="<?php echo $cost_saving;?>" ></div>
                                        </div>                                                
                                    </div>  
                                    
                                    <div class="col-md-12">
                                        <br>
                          <a href="assets/uploads/file/<?php echo $file_dok;?>" title="Download File" id="no-link" download="<?php echo $file_dok;?>" >
                              <input type="button" class="btn btn-outline-success" name="download" value="Download File">
                          </a>
                      </div>                                                                          
                                
                            <div class="row">    
                                <label> <br>Update Project Schedule</label>    
                                <div class="col-md-12">
                                            <div class="row"> 
                                                <div id="div_5" class="col-md-12 foo">  
                                                    <div><input type="text"  class="form-control w3-select"  style="text-align:center;font-weight: bold;color:#FFFFFF;background-color:#0071BC;" value="Monthly Y's Monitoring  <?php echo date('Y');?>" disabled></input></div>
                                                </div>           
                                            </div>    
                                        
                                           <div class="row">  
                                                <div id="div_4" class="col-md-2 foo">
                                                    <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#DFDFE7;"  name="" id="" value="1" required ></input></div>
                                                </div>   
                                                <div id="div_4" class="col-md-2 foo">
                                                    <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#DFDFE7;"  name="" id="" value="2" required ></input></div>
                                                </div> 
                                                <div id="div_4" class="col-md-2 foo">
                                                    <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#DFDFE7;"  name="" id="" value="3" required ></input></div>
                                                </div> 
                                                <div id="div_4" class="col-md-2 foo">
                                                    <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#DFDFE7;" name="" id="" value="4" required ></input></div>
                                                </div> 
                                                <div id="div_4" class="col-md-2 foo">
                                                    <div><input type="text"  class="form-control form-control-sm"   style="text-align:center;font-weight: bold;background-color:#DFDFE7;" name="" id="" value="5" required ></input></div>
                                                </div> 
                                                <div id="div_4" class="col-md-2 foo">
                                                    <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#DFDFE7;" name="" id="" value="6" required ></input></div>
                                                </div>  
                                               </div>      
                                          <div class="row">   
                                              <div id="div_4" class="col-md-2 foo">
                                                  <div><input type="date"  class="form-control form-control-sm" value="<?php echo $f_month1;?>"  name="f_month1" id="f_month1"  required ></input></div>
                                              </div>   
                                              <div id="div_4" class="col-md-2 foo">
                                                  <div><input type="date"  class="form-control form-control-sm" value="<?php echo $f_month2;?>"  name="f_month2" id="f_month2"  required ></input></div>
                                              </div> 
                                              <div id="div_4" class="col-md-2 foo">
                                                  <div><input type="date"  class="form-control form-control-sm" value="<?php echo $f_month3;?>"  name="f_month3" id="f_month3"  required ></input></div>
                                              </div> 
                                              <div id="div_4" class="col-md-2 foo">
                                                  <div><input type="date"  class="form-control form-control-sm" value="<?php echo $f_month4;?>"  name="f_month4" id="f_month4"  required ></input></div>
                                              </div> 
                                              <div id="div_4" class="col-md-2 foo">
                                                  <div><input type="date"  class="form-control form-control-sm" value="<?php echo $f_month5;?>"  name="f_month5" id="f_month5"  required ></input></div>
                                              </div> 
                                              <div id="div_4" class="col-md-2 foo">
                                                  <div><input type="date"  class="form-control form-control-sm" value="<?php echo $f_month6;?>"  name="f_month6" id="f_month6"  required ></input></div>
                                              </div>   
                                          </div>
                                          <div class="row">   
                                              <div id="div_4" class="col-md-2 foo">
                                                  <div><input type="text"  class="form-control form-control-sm"    style="text-align:center;font-weight: bold;background-color:#DFDFE7;" name="" id="" value="7" required ></input></div>
                                              </div> 
                                              <div id="div_4" class="col-md-2 foo">
                                                  <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#DFDFE7;" name="" id="" value="8" required ></input></div>
                                              </div> 
                                              <div id="div_4" class="col-md-2 foo">
                                                  <div><input type="text"  class="form-control form-control-sm" style="text-align:center;font-weight: bold;background-color:#DFDFE7;" name="" id="" value="9" required ></input></div>
                                              </div> 
                                              <div id="div_4" class="col-md-2 foo">
                                                  <div><input type="text"  class="form-control form-control-sm"   style="text-align:center;font-weight: bold;background-color:#DFDFE7;" name="" id="" value="10" required ></input></div>
                                              </div> 
                                              <div id="div_4" class="col-md-2 foo">
                                                  <div><input type="text"  class="form-control form-control-sm"   style="text-align:center;font-weight: bold;background-color:#DFDFE7;"  name="" id="" value="11" required ></input></div>
                                              </div> 
                                              <div id="div_4" class="col-md-2 foo">
                                                  <div><input type="text"  class="form-control form-control-sm"   style="text-align:center;font-weight: bold;background-color:#DFDFE7;" name="" id="" value="12" required ></input></div>
                                              </div>  
                                          </div>      
                                          <div class="row">   
                                              <div id="div_4" class="col-md-2 foo">
                                                  <div><input type="date"  class="form-control form-control-sm" value="<?php echo $f_month7;?>"  name="f_month7" id="f_month7"  required ></input></div>
                                              </div> 
                                              <div id="div_4" class="col-md-2 foo">
                                                  <div><input type="date"  class="form-control form-control-sm" value="<?php echo $f_month8;?>"  name="f_month8" id="f_month8"  required ></input></div>
                                              </div> 
                                              <div id="div_4" class="col-md-2 foo">
                                                  <div><input type="date"  class="form-control form-control-sm" value="<?php echo $f_month9;?>"  name="f_month9" id="f_month9"  required ></input></div>
                                              </div> 
                                              <div id="div_4" class="col-md-2 foo">
                                                  <div><input type="date"  class="form-control form-control-sm" value="<?php echo $f_month10;?>"  name="f_month10" id="f_month10" required ></input></div>
                                              </div> 
                                              <div id="div_4" class="col-md-2 foo">
                                                  <div><input type="date"  class="form-control form-control-sm" value="<?php echo $f_month11;?>"  name="f_month11" id="f_month11" required ></input></div>
                                              </div> 
                                              <div id="div_4" class="col-md-2 foo">
                                                  <div><input type="date"  class="form-control form-control-sm" value="<?php echo $f_month12;?>"  name="f_month12" id="f_month12" required ></input></div>
                                              </div> 
                                          </div> 
                                         </div> 
                                    </div>      
                                   <!-- <div class="card-body">
                                        <div class="form-group d-flex justify-content-center align-items-center">
                                                <?php if(!empty($file_dok)):?>
                                                <embed src="assets/uploads/file/<?php echo $file_dok; ?>" width="800" height="375"  id="cdoc"  type="application/pdf">
                                                <?php else: 
                                                echo "<span class='badge badge-info'>No Document Attachment</span>";?> 
                                                <?php endif; ?>
                                        </div>
                                    </div>       -->   
                                    <div class="col width-6x container-padding"> 
                                        <div class="col">  
                                        <input type="submit" name="submit" class="btn btn-outline-primary" id="submit" value="Update"> 
                                            <a class="btn btn-outline-secondary border-secondary"  href="<?php echo $_SERVER['HTTP_REFERER'] ?>">Back</a>
                                        </div>                                  
                                     </div>                            
                        </form>   
    <div class="modal" class="modal fade" tabindex="-1" id="approve-modal" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" >
      <div class="modal-header  w3-teal">
        <h1 class="modal-title fs-5" id="myModalLabel">Approve Project </h1>
      </div>
        <div class="modal-body" style="background-color:#ebf2df;position:relative;">
              <?php if($_SESSION['login_jabatan']==206){ ?>     
               <form class="feedback" action="update_approve_do.php" name="feedback" method="POST"   enctype="multipart/form-data"  >   
              <?php } else { ?>
               <form class="feedback" action="update_approve_plan2.php" name="feedback" method="POST"   enctype="multipart/form-data"  >    
              <?php } ?>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           
                         <input type="text" hidden name="project_id" class="form-control" readonly value="<?php echo isset($project_id) ? $project_id : '' ?>">
                        
                        <span for="" class="input-group">Project Name </span>
                        <input type="text" name="teams_name" class="form-control" readonly value="<?php echo isset($project_name) ? $project_name : '' ?>">
                            
                        <span for="" class="input-group">Manager Name </span> 
                         <?php $qry1 = $conn->query("SELECT *  FROM employee a LEFT JOIN project_list b ON a.employee_id=b.manager_id WHERE b.project_id='$project_id'"); 
                        while($row1= $qry1->fetch_assoc()): ?> 
                        <input type="text" class="form-control is-valid" name="management_name" id="management_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required"  style="background-color:white;margin-bottom:5px" >
                        <input type="text" hidden name="management_id" class="form-control" readonly value="<?php echo isset($row1['management_id']) ? $row1['management_id'] : '' ?>">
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
            <?php 
                endwhile; 
            ?>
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
/* Loop through all dropdown buttons to toggle between hiding and showing its dropdown content - This allows the user to have multiple dropdowns without any conflict */
var dropdown = document.getElementsByClassName("dropdown-btn");
var i;

for (i = 0; i < dropdown.length; i++) {
  dropdown[i].addEventListener("click", function() {
    this.classList.toggle("active");
    var dropdownContent = this.nextElementSibling;
    if (dropdownContent.style.display === "block") {
      dropdownContent.style.display = "none";
    } else {
      dropdownContent.style.display = "block";
    }
  });
}
</script> 
<script>
	$(document).ready(function() {
	var table = $('#example').DataTable();   
	$("#project_id").on('change', function() { 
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