<?php 
include 'db_connect.php' ;
 $pages=35; 
 //echo basename($_SERVER['PHP_SELF']);
 
 ?>    

<style> 
 
 .column,.col1,.col2  { 
   position: relative;
    /* height:50%;*/
     height:auto;
   }
 .width-6x {
   display: inline-block;
   position: center;
   width: 15%;
   float: left; 
 }
  
 .width-7x {
   display: inline-block;
   position: relative;
   width: 85%;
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
/* Fixed sidenav, full height */ 
time.icon
{
  font-size: 1em; /* change icon size */
  display: block;
  position: relative;
  width: 7em;
  height: 7em;
  background-color: #fff;
  border-radius: 0.6em;
  box-shadow: 0 1px 0 #bdbdbd, 0 2px 0 #fff, 0 3px 0 #bdbdbd, 0 4px 0 #fff, 0 5px 0 #bdbdbd, 0 0 0 1px #bdbdbd;
  overflow: hidden;
}
time.icon *
{
  display: block;
  width: 100%;
  font-size: 1em;
  font-weight: bold;
  font-style: normal;
  text-align: center;
}
time.icon strong
{
  position: absolute;
  top: 0;
  padding: 0.4em 0;
  color: #fff;
  background-color: #758f7f;
  border-bottom: 1px dashed #758f7f;
  box-shadow: 0 2px 0 #758f7f;
}
time.icon em
{
  position: absolute;
  bottom: 0.3em;
  color: #758f7f;
}
time.icon span
{
  font-size: 2.8em;
  letter-spacing: -0.05em;
  padding-top: 0.8em;
  color: #2f2f2f;
}


/* Style the sidenav links and the dropdown button */
.sidenav a, .dropdown-btn {
  text-decoration: none;
  font-size: 14px;
  color: #000000;
  display: block;
  border: none;
  background: transparent;
  width: 100%; 
  cursor: pointer;
  outline: none;  
 /* float:left;*/
}

/* On mouse-over */
.sidenav a:hover, .dropdown-btn:hover {
  color: #102FF5; 
 /* float:left;*/
}  
/* Dropdown container (hidden by default). Optional: add a lighter background color and some left padding to change the design of the dropdown content */
.dropdown-container {
  display: none;
  background-color: transparent;
  padding-left: 18px; 
 /* float:left;*/
}

.scrollable { 
    min-height: 100%;
    flex: 1;
  /*124px => 10px on container margin + 79px top div + 15px button + 20 px this top margin*/
}

/* Optional: Style the caret down icon */
.fa-caret-down {
  float: right;
  padding-right: -15px;
}
 /*table, th, td {
  border: 1px solid black;
}*/ 
 
 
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
<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
<script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>


<link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap.min.css"/>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap.min.js"></script>

<!--
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/fixedheader/3.2.4/css/fixedHeader.bootstrap4.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap4.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/searchpanes/2.0.2/css/searchPanes.bootstrap4.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/select/1.4.0/css/select.bootstrap4.min.css"/>
 
<script type="text/javascript" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/fixedheader/3.2.4/js/dataTables.fixedHeader.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.3.0/js/responsive.bootstrap4.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/searchpanes/2.0.2/js/dataTables.searchPanes.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/searchpanes/2.0.2/js/searchPanes.bootstrap4.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/select/1.4.0/js/dataTables.select.min.js"></script>
-->
<!--
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css"/>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/rowreorder/1.4.1/js/dataTables.rowReorder.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
-->

 <script>
		$(document).ready(function(e) {
			/*$('.selectpicker').selectpicker();
			
			$('body').on('mousemove',function(){
				$('[data-toggle="tooltip"]').tooltip();
			});*/
			
			$("#addmore").on("click",function(){
				$.ajax({
					type:'POST',
					url:'action-form-y-monitoring.php',
					data:{'action':'addDataRow'},
					success: function(data){
						$('#improve').append(data);
					//	$('.selectpicker').selectpicker('refresh');
					//	$('#save').removeAttr('hidden',true);
					}
				});
			});
			
     
			$("#form").on("submit",function(){
				$.ajax({
					type:'POST',
					url:'action-form-y-monitoring.php',
					data:$(this).serialize(),
					success: function(data){
						var a	=	data.split('|***|');
						if(a[1]=="add"){
							$('#msg').html(a[0]);
							setTimeout(function(){location.reload();},1500);
						}
					}
				});
			});
			/*$("#form").on("submit",function(){
				$.ajax({
					type:'POST',
					url:'action-form.ajax.php',
					data:$(this).serialize(),
					success: function(data){
						var a	=	data.split('|***|');
						if(a[1]=="add"){
							$('#msg').html(a[0]);
							setTimeout(function(){location.reload();},1500);
						}
					}
				});
			});*/
		});
		</script>
<script type="text/javascript">
   /* $(document).ready(function(){
        $('#myModal2').modal('show');
    });*/
</script>

<section style="padding-bottom: 160px; width: auto; margin: 0 auto;"> 
<div class="scrollable">
<div class="row" style="background-color:#D1D1D1;">
  <div class="column side" style="background-color:#D1D1D1;">
    <br>
    <b><span class="d-flex justify-content-center">Project Execution Plan</span></b> <br> 
            <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
            <img  class="element" src="assets/img/reshot-illustration-startup-meeting-2B4Z5PCXW3.svg" width="206px" height="244px">
            </a> </center><br></span>  
           
<?php include 'sidenav.php';?>
            <br> 
      </div>  
  <br>
<div class="column middle"  style="background-color:#E5E5E5;position:relative;">    
  <div class="slideshow-container "> 
    <div class="mySlides"> 
      <div class="col width-12 container-padding">  
        <div class="row"> 
                <div class="col">  
                    <legend><h6><p style="color:green"><b>Y MONITORING</b></p></h6></legend>
                  
        <!--<form id="form1" name="form1" class="row g-10" action="save_project_final.php" method="POST"   enctype="multipart/form-data"> -->
        <b><p style="color:green"><input type="hidden" class="form-control"  name="code" id="code"  value="<?php echo $code;?>"></p></b>
                                           
        <?php  
              // $pro=$_POST['project'];
            /*  $pro =   $_GET['project_namex_final'] ;
              $proj = mysqli_query($conn,"SELECT * FROM project_do WHERE project_id='$pro'");
              while($bow = mysqli_fetch_array($proj)){*/
              $tgl=date('Y-m-d'); 
              $year=date('Y',strtotime($tgl));
              $month=date('F',strtotime($tgl));
              $day=date('d',strtotime($tgl));
              $dayname=date('l',strtotime($tgl));
              ?>
         <div class="row">       
            <form method="POST" action="">
                  <div class="row mb-3">
                    <div class="col-sm-12"><h4>Check</h4></div>
                    <div class="col-sm-3">
                        <div class="form-group"> 
                            <select class="form-control  w3-select" name="project_namex_y" id="project_namex_y"   required>
                                  <option value=""></option>
                                  <?php
                                  $proj = mysqli_query($conn,"select * from project_do a left join project_list b on a.project_id=b.project_id");
                                  while($pow = mysqli_fetch_array($proj)){ 
                                  ?>
                                  <option value="<?php echo $pow['project_id'] ?>" data-project_id="<?php echo $pow['project_id'] ?>"><?php echo $pow['project_name']; ?></option>
                                  <?php } ?>
                            </select>  
                        </div>
                    </div>
                    
                    <div class="col-sm-4" >
                        <button id="search" name="search" class="btn btn-warning">Show</button>
                    </div>
                  </div>
            </form>                      
            <form method="POST" action="save_y_monitoring.php">   
          <!--  <div class="col-md-12" >  
              <div class="row"> 
                <div class="col-md-12" >  
                  <div id="chartContainer" style="height: 370px; width: 100%;"></div>
                </div>
             </div>
            </div>    -->  </br></br>         
            <div class="col-md-12" >
                 <label><i></i>Y's Monitoring</i></label>    
            <input type="hidden" name="action" value="saveAddMore">
            <div class="container">
              <div class="row">
                    <table  id="example" class="table table-striped table-bordered nowrap" width="100%" cellspacing="0" >
                        <thead  class="w3-teal"> 
                            <tr>
                            <!--  <th>  
                                <div><label style="text-align:center;font-weight: bold;"  value="Item" disabled>No</label></div>
                              </th>
                              <th colspan="13">
                              <div   style="text-align:center;font-weight:bold;" value="" disabled>Year's <?php echo $day;?></label></div>
                              </th>
                                    </tr>
                                    <tr> -->
                              <th style="background-color:#918c8c">  
                                <div  style="text-align:center;font-weight:bold;" value="" disabled>List Item  </div>
                              </th>
                              <th style="background-color:#918c8c">   
                                <div class="symbol"  style="text-align:center;font-weight: bold;" value="" disabled>1</div>
                              </th> 
                              <th style="background-color:#918c8c">   
                                 <div  class="symbol" style="text-align:center;font-weight: bold;" value="" disabled>2</div>
                              </th> 
                               <th style="background-color:#918c8c">   
                                <div  class="symbol"  style="text-align:center;font-weight: bold;" value="" disabled>3</div>
                              </th> 
                              <th style="background-color:#918c8c">   
                                 <div  class="symbol" style="text-align:center;font-weight: bold;" value="" disabled>4</div>
                              </th> 
                              <th style="background-color:#918c8c">   
                                <div  class="symbol"  style="text-align:center;font-weight: bold;" value="" disabled>5</div>
                              </th> 
                              <th style="background-color:#918c8c">   
                                 <div  class="symbol" style="text-align:center;font-weight: bold;" value="" disabled>6</div>
                              </th> 
                               <th style="background-color:#918c8c">   
                                <div  class="symbol"  style="text-align:center;font-weight: bold;" value="" disabled>7</div>
                              </th> 
                              <th style="background-color:#918c8c">   
                                 <div  class="symbol" style="text-align:center;font-weight: bold;" value="" disabled>8</div>
                              </th> 
                              <th style="background-color:#918c8c">   
                                <div class="symbol"  style="text-align:center;font-weight: bold;" value="" disabled>9</div>
                              </th> 
                              <th style="background-color:#918c8c">   
                                 <div class="symbol" style="text-align:center;font-weight: bold;" value="" disabled>10</div>
                              </th> 
                               <th style="background-color:#918c8c">   
                                <div  class="symbol"  style="text-align:center;font-weight: bold;" value="" disabled>11</div>
                              </th> 
                              <th style="background-color:#918c8c">   
                                 <div class="symbol"  style="text-align:center;font-weight: bold;" value="" disabled>12</div>
                              </th> 
                            </tr>
                        </thead> 
                        <tbody id="improve">    
                        <?php $i=1;
                              $prodi=isset($_POST['project_namex_y'])?$_POST['project_namex_y']:'';  
                                $proj = mysqli_query($conn,"SELECT * FROM project_final a
                                                            LEFT JOIN project_plan b ON a.project_id=b.project_id 
                                                            LEFT JOIN project_do c ON a.project_id=c.project_id 
                                                            WHERE a.project_id='$prodi'");
                              while($pow = mysqli_fetch_assoc($proj)){ 
                              $pro=$pow['project_y'];
                              $month1_project=date('d',strtotime($pow['month1_project']));
                              $month2_project=date('d',strtotime($pow['month2_project']));
                              $month3_project=date('d',strtotime($pow['month3_project']));
                              $month4_project=date('d',strtotime($pow['month4_project']));
                              $month5_project=date('d',strtotime($pow['month5_project']));
                              $month6_project=date('d',strtotime($pow['month6_project']));
                              $month7_project=date('d',strtotime($pow['month7_project']));
                              $month8_project=date('d',strtotime($pow['month8_project']));
                              $month9_project=date('d',strtotime($pow['month9_project']));
                              $month10_project=date('d',strtotime($pow['month10_project']));
                              $month11_project=date('d',strtotime($pow['month11_project']));
                              $month12_project=date('d',strtotime($pow['month12_project'])); 
                              $day=date('Y',strtotime($pow['month1_project']));
                                   // echo $day;
                             ?>
                             <tr> 
                           <!-- <td align="center" class="text-danger"  style="text-align:center;width:5em;">  <p style="color:green">&#9650</p><p style="color:red">&#9660</p><
                              <input type="text"  class="form-control  w3-select" name="x_no[]"  id="x_no"  style="background-color:#D1EAFC;" value="<?php echo $i;?>"></input>
                            </td> -->
                            <td>  
                               <input type="text"  class="form-control  w3-select" name="date1" id="date1" value="<?php echo $pro;?>"></input>
                            </td>  
                            <td> 
                                <input type="text"  class="form-control  w3-select"  name="date1" id="date1" value="<?php echo $pow['p_baseline'];?>"></input>
                            </td> 
                            <td> 
                                <input type="text"  class="form-control  w3-select"  name="date2" id="date2" value="<?php echo $pow['d_baseline'];?>"></input>
                            </td> 
                            <td> 
                                <input type="text"  class="form-control  w3-select"  name="date3" id="date3" value="<?php echo $pow['p_kpi'];?>"></input>
                            </td> 
                            <td> 
                                <input type="text"  class="form-control  w3-select"  name="date4" id="date4" value="<?php echo $pow['d_kpi'];?>"></input>
                            </td> 
                            <td> 
                                <input type="text"  class="form-control  w3-select"  name="date5" id="date5" value="<?php echo $pow['p_kpi'];?>"></input>
                            </td> 
                            <td> 
                                <input type="text"  class="form-control  w3-select"  name="date6" id="date6" value="<?php echo $pow['p_kpi'];?>"></input>
                            </td> 
                            <td> 
                                <input type="text"  class="form-control  w3-select"  name="date7" id="date7" value="<?php echo $pow['p_kpi'];?>"></input>
                            </td> 
                            <td> 
                                <input type="text"  class="form-control  w3-select"  name="date8" id="date8" value="<?php echo $pow['p_kpi'];?>"></input>
                            </td> 
                            <td> 
                                <input type="text"  class="form-control  w3-select"  name="date9" id="date9" value="<?php echo $pow['p_kpi'];?>"></input>
                            </td> 
                            <td> 
                                <input type="text"  class="form-control  w3-select"  name="date10" id="date10" value="<?php echo $pow['p_kpi'];?>"></input>
                            </td> 
                            <td> 
                                <input type="text"  class="form-control  w3-select"  name="date11" id="date11" value="<?php echo $pow['p_kpi'];?>"></input>
                            </td> 
                            <td> 
                                <input type="text"  class="form-control  w3-select"  name="date12" id="date12" value="<?php echo $pow['p_kpi'];?>"></input>
                            </td> 
                            </tr>   <?php }  ?>
                          </tbody>  
                    <tfoot>
                        <tr>
                        <td colspan="6">
                        <a href="javascript:;" class="btn btn-outline-primary" id="addmore"><i class="fa fa-fw fa-plus-circle"></i> Add</a>
                        </td><!---->
                        </tr>
                    </tfoot>
                </table>    
               </div>  </div>  </div> 
          <br>
            <div class="row">  
              <!--<div class="col"> 
                  <input type="submit" name="submit" class="btn btn-outline-success" id="submit" value="Submit">
              </div> -->
           </div> 
            </div> 		
        <!-- </form>      -->         
            <div id="myModal2" class="modal fade"  role="dialog">
              <div class="modal-dialog">  
                <div class="modal-content">
                  <div class="modal-header modal-header-success">
                    <h4 class="modal-title">Project Monitoring</h4> 
                      </div>
                        <form id="myForm" action="#" method="POST">  
                        <input type="text" hidden id="project_id"  name="project_id" class="form-control" readonly value="<?php echo isset($project_id) ? $project_id : '' ?>">
                            <div class="modal-body"> 
                                <!--<div class="col-md-4">
                                   <div class="inputText">Project ID</div>  
                                   <input type="text" class="form-control  w3-select" style="background-color:#D1EAFC" placeholder="Project ID" id="project_id" name="project_id" disabled>
                                </div>-->
                              <div class="col-md-8">
                                <div class="inputText">Project Name</div> 
                                  <select class="form-control  w3-select" name="project_namex_y" id="project_namex_y"   required>
                                       <option value=""></option>
                                       <?php
                                        $proj = mysqli_query($conn,"select * from project_do a left join project_list b on a.project_id=b.project_id");
                                        while($pow = mysqli_fetch_array($proj)){ 
                                        ?>
                                        <option value="<?php echo $pow['project_id'] ?>" data-project_id="<?php echo $pow['project_id'] ?>"><?php echo $pow['project_name']; ?></option>
                                        <?php } ?>
                                  </select>  
                                </div> 
                              </div>
                            <div class="modal-footer">
                            <button type="submit" name="submit1" class="btn btn-success" value="Submit" ><i class="fa fa-fw fa-check"></i>Show</button>
                            </div>
                        </form>	 
                      </div> 
                    </div>
                </div> 
                 <?php
                      $dataPoints = array(
                          array("y" => 25, "label" => "Sunday"),
                          array("y" => 15, "label" => "Monday"),
                          array("y" => 25, "label" => "Tuesday"),
                          array("y" => 5, "label" => "Wednesday"),
                          array("y" => 10, "label" => "Thursday"),
                          array("y" => 0, "label" => "Friday"),
                          array("y" => 20, "label" => "Saturday")
                      ); 
                  ?>
	</section> 
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>

<!--
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>  
<script src="https://cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>
 
<script data-require="datatables@*" data-semver="1.10.12" src="//cdn.datatables.net/1.10.12/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.13/js/dataTables.bootstrap.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.1.0/js/dataTables.responsive.js"></script>

<link href="//cdn.datatables.net/responsive/2.1.1/css/dataTables.responsive.css"/>
<link data-require="datatables@*" data-semver="1.10.12" rel="stylesheet" href="//cdn.datatables.net/1.10.12/css/jquery.dataTables.min.css" />
               
<link data-require="datatables@1.10.12" data-semver="1.10.12" rel="stylesheet" href="//cdn.datatables.net/1.10.12/css/jquery.dataTables.min.css" />
<link rel="stylesheet" type ="text/css" href="https://cdn.datatables.net/responsive/2.1.0/css/responsive.dataTables.min.css" />
<script src="Scripts/jquery-3.3.1.js"></script>
<script data-require="jquery@3.0.0" data-semver="3.0.0" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.0.0/jquery.js"></script>
<script data-require="datatables@1.10.12" data-semver="1.10.12" src="//cdn.datatables.net/1.10.12/js/jquery.dataTables.min.js"></script>
<script data-require="datatables-responsive@*" data-semver="2.1.0" src="//cdn.datatables.net/responsive/2.1.0/js/dataTables.responsive.min.js">
</script>  -->   
 
 <script>
window.onload = function () {
 
var chart = new CanvasJS.Chart("chartContainer", {
	title: {
		text: "Schedule Project"
	},
	axisY: {
		title: "Project Qualified"
	},
	data: [{
		type: "line",
		dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
	}]
});
chart.render();
 
}
</script>
<script>
new DataTable('#example', {
    responsive: true, 
});
</script>
<script>
$('#project_namex_final').on('change', function(){ 
  const project_id = $('#project_namex_final option:selected').data('project_id');  
  $('[id=call]').val(project_id); 
   
});
</script>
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
/*function fetch_val(val) {
    $.ajax({
        url:"ajax-final-project.php",
        type:"POST",
        data:{"projects":val},
        dataType:"JSON",
        success:function(data){
            $('#f_project').val((data[0].d_kpi));
            $('#f_unit').val((data[0].d_unit));
            $('#f_baseline').val((data[0].d_baseline));

        }
    });
}*/ 
</script>  
<script> 
var now = new Date();

var day = ("0" + now.getDate()).slice(-2);
var month = ("0" + (now.getMonth() + 1)).slice(-2);

var today = now.getFullYear()+"-"+(month)+"-"+(day) ;
/*
$('#f_month1').val(today);
$('#f_month2').val(today);
$('#f_month3').val(today);
$('#f_month4').val(today);
$('#f_month5').val(today); 
$('#f_month6').val(today); 
$('#f_month7').val(today); 
$('#f_month8').val(today); 
$('#f_month9').val(today); 
$('#f_month10').val(today); 
$('#f_month11').val(today); 
$('#f_month12').val(today); 
 */
</script> 
 




<script type="text/javascript">
   hargasatuan = document.form1.cost_before.value;
   document.form1.cost_saving.value = hargasatuan;
   jumlah = document.form1.cost_after.value;
   document.form1.cost_saving.value = jumlah;
   function OnChange(value){
     hargasatuan = document.form1.cost_before.value;
     jumlah = document.form1.cost_after.value;
     total = hargasatuan - jumlah;
     document.form1.cost_saving.value = total;
   }
 </script>