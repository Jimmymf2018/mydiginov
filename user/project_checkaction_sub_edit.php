<?php 
include 'db_connect.php' ;
 $pages=35; ?> 
<style>.column, .col1, .col2 { position: relative;  /* height:50%; */ height: auto; } .width-6x { display: inline-block; position: center; width: 15%; float: left; } .width-7x { display: inline-block; position: relative; width: 85%; float: right; } .container-padding { padding: 1em 2%; margin-left: 10px; margin-top: 5px; } .container-madding { padding: 1em 1%; margin-top: 85px; } @media screen and (max-width: 320px) { .column {  width: 100%; }  .width-6 {  display: inline-block;  position: relative;  width: 80%;  float: left;  margin-left: 40px; }  .grid_image {  width: 30%;  height: 30%;  object-fit: cover;  transition: 0.5s ease-in; }  .container-madding {  padding: 1em 1%;  margin-top: -15px; } } @media screen and (max-width: 480px) { .column {  width: 100%; }  .width-6 {  display: inline-block;  position: relative;  width: 80%;  float: left;  margin-left: 60px; }  .grid_image {  width: 50%;  height: 50%;  object-fit: cover;  transition: 0.5s ease-in; }  .container-madding {  padding: 1em 1%;  margin-top: -65px; } } @media screen and (max-width: 600px) { .column, .col1, .col2 {  width: 100%;  height: 80%; }  .width-6 {  display: inline-block;  position: relative;  width: 80%;  float: left;  margin-left: 60px; }  .grid_image {  width: 50%;  height: 50%;  object-fit: cover;  transition: 0.5s ease-in; }  .container-madding {  padding: 1em 1%;  margin-left: 60px; }  .column.side, .column.middle {  width: 100%;  height: 90%; }  .column.middle {  width: 50%;  height: 100%; } } @media screen and (max-width: 768px) { .column, .col1, .col2 {  width: 100%;  height: 80%; }  .width-6 {  display: inline-block;  position: relative;  width: 80%;  float: left;  margin-left: 60px; }  .column.side, .column.middle {  width: 100%;  height: 100%;  transition: 0.5s ease-in; } } @media screen and (max-width: 1024px) { .column, .col1, .col2 {  width: 100%;  height: 80%; }  .width-6 {  display: inline-block;  position: relative;  width: 80%;  float: left;  margin-left: 60px; } } @media screen and (max-width: 1300px) { .column, .col1, .col2 {  width: 100%;  height: 80%; }  .width-6 {  display: inline-block;  position: relative;  width: 80%;  float: left;  margin-left: 60px; } } .forMid { padding: 6px 12px; background-color: #C3D7B7; } .forTop { padding: 6px 12px; background-color: #72B2A6; } .forDown { padding: 6px 12px; background-color: #72B2A6; } .forBorder { padding: 5px 10px; background-color: #F9F9F9; }</style> 
<style>table.dataTable tr.dtrg-group.dtrg-level-0 td { font-weight: bold; font-size: 12px; } table.dataTable tr.dtrg-group td { background-color: #B0C4DE; } table.dataTable tr.dtrg-group.dtrg-level-1 td:first-child { padding-left: 2em; font-weight: normal; font-size: 12px; } table.dataTable tr.dtrg-group.dtrg-level-1 td { background-color: #F0FFFF; padding-top: 0.25em; padding-bottom: 0.25em; } table.dataTable tr.dtrg-group.dtrg-level-2 td:first-child { padding-left: 3em; font-size: 12px; font-weight: normal; } table.dataTable tr.dtrg-group.dtrg-level-2 td { background-color: #FFFFE0; } table.dataTable.compact tbody tr td.order_id { padding-left: 4em; }</style> 
<style>th:first-child + th + th, 
td:first-child + td + td { display: none; } tr.group, 
tr.group:hover { background-color: #ddd !important; } .table .thead-dark th { color: #fff; background-color: #212529; border-color: #b2c2b3; }</style> 
<style>/* Fixed sidenav, full height *//* Style the sidenav links and the dropdown button */.sidenav a, .dropdown-btn { text-decoration: none; font-size: 14px; color: #000000; display: block; border: none; background: transparent; width: 100%; cursor: pointer; outline: none; float: left; } /* On mouse-over */.sidenav a:hover, .dropdown-btn:hover { color: #102FF5; /*float: left;*/ } /* Dropdown container (hidden by default). Optional: add a lighter background color and some left padding to change the design of the dropdown content */.dropdown-container { display: none; background-color: transparent; padding-left: 18px; float: left; } .scrollable { min-height: 100%; flex: 1;  /* 124px => 10px on container margin + 79px top div + 15px button + 20 px this top margin */ } /* Optional: Style the caret down icon */.fa-caret-down { float: right; padding-right: -15px; } /* table, th, td {
  border: 1px solid black;
} */</style> 
<?php 
/*$project_IDX = substr($id, 3);
$project_IDX = intval(00000);
$project_IDX = "KP-" . ($customer_ID + 1);

$length = 10;    
$code= substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length);  */
?> 
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css"> 
<script src="../config/js/jquery.dataTables.min.js"></script> 
<script src="../config/js/dataTables.bootstrap.min.js"></script> 
<link rel="stylesheet" href="../config/css/dataTables.bootstrap.min.css"/> 
<script src="config/js/ajax.js"></script> 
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
                                        <h6><p style="color:green"><b>EDIT CHECK & ACTION SUBMISSION</b></p></h6>
                                    </legend>                                     
                                </div>    
                                <?php
                                    $project=$_GET['projects'];
                                    $code=$_GET['code'];
                                      $qry = $conn->query("SELECT a.project_id,b.project_name,a.date_created,a.project_y,a.project_unit,a.project_baseline,a.project_target,a.project_result,a.project_achievement,a.file_dok,a.standard,a.cost_before,
                                          a.cost_after,a.cost_saving,a.cost_after,a.p_plan,a.p_do,a.p_check,a.p_final,c.a_plan,d.a_do,a.a_check,a.a_final,a.approve_check,a.date_approve_check,a.desc_check1
                                        FROM project_check a 
                                        LEFT JOIN project_list b ON a.project_id=b.project_id    
                                        LEFT JOIN project_plan c ON a.project_id=c.project_id    
                                        LEFT JOIN project_do d ON a.project_id=d.project_id    
                                        LEFT JOIN company e ON e.company_id=b.company_id  
                                        WHERE  a.project_id='$project' and a.project_check='$code'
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
                                        $cost_before=  $row['cost_before'];
                                        $cost_after=  $row['cost_after']; 
                                        $cost_saving=  $row['cost_saving'];
                                        $p_plan=  $row['p_plan'];
                                        $p_do=  $row['p_do'];
                                        $p_check=  $row['p_check'];
                                        $p_final=  $row['p_final'];
                                        $a_plan=  $row['a_plan'];
                                        $a_do=  $row['a_do'];
                                        $a_check=  $row['a_check'];
                                        $a_final=  $row['a_final'];
                                        $approve_check=  $row['approve_check'];
                                        $date_approve_check =  $row['date_approve_check'];
                                        $desc_check1=  $row['desc_check1'];
                
                        ?>                           
                                <form id="form1" name="form1" class="row g-10" action="update_check.php" method="POST" enctype="multipart/form-data"> 
                                   
                                <input type="text" hidden class="form-control  w3-select"  id="code" name="code" value="<?php echo $code;?>" > 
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
                                    <div >          
                                <div class="col-md-12">
                                    <label><br>Projects Target & Result</label>       
                                    <div class="row"> 
                                        <div id="div_1" class="col-md-2">
                                            <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Project Y's " disabled></input></div>
                                        </div>
                                        <div id="div_1" class="col-md-2">
                                           <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Unit" disabled></input></div>
                                        </div>  
                                        <div id="div_1" class="col-md-2">
                                           <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Baseline" disabled></input></div>
                                        </div>  
                                        <div id="div_1" class="col-md-2">
                                           <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Target" disabled></input></div>
                                        </div>  
                                        <div id="div_1" class="col-md-2">
                                           <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Result" disabled></input></div>
                                        </div>  
                                        <div id="div_1" class="col-md-2">
                                           <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Achievement Ratio " disabled></input></div>
                                        </div>  
                                  </div>   
                                  <div class="row">                                       
                                          <div id="div_1" class="col-md-2 foo">
                                              <div><input type="text"  class="form-control form-control-sm" style="background-color:#D1EAFC" id="project_y" name="project_y"  value="<?php echo $project_y;?>"></input></div>
                                          </div>                                        
                                          <div id="div_1" class="col-md-2 foo">
                                              <div><input type="text"  class="form-control form-control-sm"  value="<?php echo $project_unit;?>" name="project_unit" id="project_unit" value="<?php echo $project_unit;?>" ></input></div>
                                          </div>                                        
                                          <div id="div_1" class="col-md-2 foo">
                                              <div><input type="text"  class="form-control form-control-sm"  value="<?php echo $project_baseline;?>" name="project_baseline" id="project_baseline" value="<?php echo $project_baseline;?>" ></input></div>
                                          </div>                                        
                                          <div id="div_1" class="col-md-2 foo">
                                              <div><input type="text"  class="form-control form-control-sm"  value="<?php echo $project_target;?>" name="project_target" id="project_target" value="<?php echo $project_target;?>" ></input></div>
                                          </div>   
                                          <div id="div_1" class="col-md-2 foo">
                                              <div><input type="text"  class="form-control form-control-sm" value="<?php echo $project_result;?>"  name="project_result" id="project_result" value="<?php echo $project_result;?>" ></input></div>
                                          </div>   
                                          <div id="div_1" class="col-md-2 foo">
                                              <div><input type="text"  class="form-control form-control-sm" value="<?php echo $project_achievement;?>"  name="project_achievement" id="project_achievement" value="<?php echo $project_achievement;?>" ></input></div>
                                          </div>    
                                    </div>                                             
                                 </div>                                     
                                <label><br>Standardization</label>                                     
                                <table width="70%" class="table table-striped table-bordered table-hover" border="0"> 
                                    <tbody> 
                                        <tr> 
                                            <th>
                                                <label>Item Standard</label>
                                            </th>                                                 
                                            <th>
                                                <input type="text" class="form-control  w3-select"  value="<?php echo $standard;?>" >
                                            </th>                                                 
                                        </tr>                                             
                                    </tbody>                                         
                                </table>                                     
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
                                            <div><input type="text" class="form-control  w3-select" name="cost_before" id="cost_before" required value="<?php echo $cost_before;?>" > </div>  
                                        </div>  
                                        <div id="div_1" class="col-md-4">
                                             <div> <input type="text" class="form-control  w3-select" name="cost_after" id="cost_after" required value="<?php echo $cost_after;?>" ></div>  
                                        </div>  
                                        <div id="div_1" class="col-md-4">
                                             <div> <input type="text" class="form-control  w3-select" name="cost_saving" id="cost_saving" required value="<?php echo $cost_saving;?>" >
                                        </div>                                                
                                    </div>  
                                    
                                    <div class="col-md-12">
                                        <br>
                                        <a href="assets/uploads/file/<?php echo $file_dok;?>" title="Download File" id="no-link" download="<?php echo $file_dok;?>" >
                                            <input type="button" class="btn btn-outline-success" name="download" value="Download File">
                                        </a>
                                    </div>                                                                         
                                 
                                <div class="col-md-12">
                                <label><br>Update Project Schedule</label> 
                                <div class="row"> 
                                        <div id="div_1" class="col-md-4 foo">
                                            <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="" disabled></input></div>
                                        </div>
                                        <div id="div_2" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Plan" disabled></input></div>
                                        </div>
                                        <div id="div_3" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Do" disabled></input></div>
                                        </div>
                                        <div id="div_4" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Check Action" disabled></input></div>
                                        </div>  
                                        <div id="div_5" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Final" disabled></input></div>
                                        </div>     
                                </div>  
                                <div class="row">                                       
                                        <div id="div_4" class="col-md-4 foo">
                                            <div><input type="text"  class="form-control form-control-sm" style="background-color:#D1EAFC" value="Plan" disabled></input></div>
                                        </div>                                        
                                        <div id="div_4" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm"  value="<?php echo $p_plan; ?>" name="p_plan" id="p_plan"  value="" ></input></div>
                                        </div>                                        
                                        <div id="div_4" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm"  value="<?php echo $p_do; ?>" name="p_do" id="p_do" value="" ></input></div>
                                        </div>                                        
                                        <div id="div_4" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm"  value="<?php echo $p_check; ?>" name="p_check" id="p_check" value="" ></input></div>
                                        </div>   
                                        <div id="div_4" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm" value="<?php echo $p_final; ?>"  name="p_final" id="p_final" value="" ></input></div>
                                        </div>    
                                </div>     
                                <div class="row">                                       
                                        <div id="div_4" class="col-md-4 foo">
                                            <div><input type="text"  class="form-control form-control-sm" style="background-color:#D1EAFC" value="Actual" disabled></input></div>
                                        </div>                                        
                                        <div id="div_4" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm" value="<?php echo $a_plan; ?>"  name="a_plan" id="a_plan"  value="" ></input></div>
                                        </div>                                        
                                        <div id="div_4" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm" value="<?php echo $a_do; ?>"  name="a_do" id="a_do" value="" ></input></div>
                                        </div>                                        
                                        <div id="div_4" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm" value="<?php echo $a_check; ?>"  name="a_check" id="a_check" value="" ></input></div>
                                        </div>   
                                        <div id="div_4" class="col-md-2 foo">
                                            <div><input type="text"  class="form-control form-control-sm" value="<?php echo $a_final; ?>"  name="a_final" id="a_final" value="" ></input></div>
                                        </div>  
                                    </div>     
                                </div>    
                                    <div class="col width-6x container-padding"> 
                                    <div class="col"> 
                                        <input type="submit" name="submit" class="btn btn-outline-primary" id="submit" value="Update"> 
                                        <a class="btn btn-outline-secondary border-secondary"  href="./index_team.php?page=project_checkaction_sub_approve&projects=<?php echo $project_id;?>&code=<?php echo $code;?>&pages=3"">Back</a>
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
                                </div>-->
                            </div>                            
                        </form>                     
          <?php endwhile; ?>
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