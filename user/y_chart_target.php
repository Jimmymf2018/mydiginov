<?php 
include 'db_connect.php' ;
 $pages=19; ?>    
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

 /* 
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
}*/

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
  float:left;
}  
/* Dropdown container (hidden by default). Optional: add a lighter background color and some left padding to change the design of the dropdown content */
.dropdown-container {
  display: none;
  background-color: transparent;
  padding-left: 18px; 
  float:left;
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

.report-container { 
  min-height: 300px; 
  max-width: 1350px; 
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
  font-size: 18px; 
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
  font-size: 18px; 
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
	font-size: 18px;
	font-family: 'Muli', sans-serif;
	width: 100%;
	transition: 0.1s ease-in;
}
 
.form-control select {
	border: 0;
	border-bottom: 2px solid #333;
	padding: 15px 0;
	display: block;
	font-size: 18px;
	font-family: 'Muli', sans-serif;
	width: 100%;
	transition: 0.1s ease-in;
}

.form-control textarea {
	border: 0;
	border-bottom: 2px solid #333;
	padding: 15px 0;
	display: block;
	font-size: 18px;
	font-family: 'Muli', sans-serif;
	width: 100%;
	transition: 0.1s ease-in;
}
.form-control input:focus, 
.form-control input:valid {
	border-bottom-color: purple;
	outline: none;
}

.form-control2 input:focus, 
.form-control2 input:valid {
	border-bottom-color: purple;
	outline: none;
}
.form-control select:focus, 
.form-control select:valid {
	border-bottom-color: purple;
	outline: none;
}

.form-control textarea:focus, 
.form-control textarea:valid {
	border-bottom-color: purple;
	outline: none;
}

.form-control select:focus, 
.form-control select:valid {
	border-bottom-color: purple;
	outline: none;
}

.form-control input:focus + label span ,
.form-control input:valid + label span{
	color: purple;
	transform: translateY(-30px);
}
 

.form-control select:focus + label span ,
.form-control select:valid + label span{
	color: purple;
	transform: translateY(-30px);
}

.form-control textarea:focus + label span ,
.form-control textarea:valid + label span{
	color: purple;
	transform: translateY(-30px);
}
.form-control label {
	position: absolute;
	top: 15px;
	left: 0;
}  
.form-control2 label {
	position: absolute;
	top: -15px;
	left: 0;
}  
.form-control label span {
	display: inline-block;
	font-size: 18px;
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
			 
            
		});
		</script> 
 
 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<script src="config/js/jquery.dataTables.min.js"></script>
 <script src="config/js/dataTables.bootstrap.min.js"></script>		
 <link rel="stylesheet" href="config/css/dataTables.bootstrap.min.css" />
 <script src="config/js/ajax.js"></script>	<!--
 <link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet">     

 <link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/fixedheader/3.4.0/css/fixedHeader.dataTables.min.css" rel="stylesheet"> 
 <link rel='stylesheet' href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css'>
 <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>-->   
 
 <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/fixedheader/3.3.2/css/fixedHeader.bootstrap.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap.min.css" rel="stylesheet"> 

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
                        <div class="report-container"> <br>
                            <div class="report-header"> 
                                <legend><h6><p style="color:white" ><b>Chart Y's Monitoring</b></p></h6></legend>
                            </div> 
                           <form method="POST" action="">
                                <div class="row mb-3">
                                    <div class="col-md-12" style="color:#0071BC"><h4>Project Title</h4></div>
                                      <div class="col-md-12">
                                         <div class="row">
                                          <div class="col-md-10" >
                                              <div class="form-group"> 
                                                  <select class="w3-select" name="project_namex_y" id="project_namex_y"   required>
                                                      <option value=""></option>
                                                      <?php
                                                      $proj = mysqli_query($conn,"select * from project_final a left join project_list b on a.project_id=b.project_id where b.company_id='".$_SESSION['login_inov_company_id']."' GROUP BY a.project_id");
                                                      while($pow = mysqli_fetch_array($proj)){ 
                                                      ?>
                                                      <option value="<?php echo $pow['project_id'] ?>" data-project_id="<?php echo $pow['project_id'] ?>"><?php echo $pow['project_name']; ?></option>
                                                      <?php } ?>
                                                  </select>  
                                              </div>
                                          </div> 
                                          <div class="col-md-2" >
                                              <div class="form-group"> 
                                              <button id="search" name="search" class="btn btn-warning">Show</button>
                                          </div> </div>
                                          </div> 
                                      </div>
                                </div> 
                            </form>  
                            <br>        <?php  

                            $prodi=isset($_POST['project_namex_y'])?$_POST['project_namex_y']:''; 
                            if($prodi==''){
                            $dataPoints = array(
                                array("y" => '', "label" => "1"),
                                array("y" => '', "label" => "2"),
                                array("y" => '', "label" => "3"),
                                array("y" => '', "label" => "4"),
                                array("y" => '', "label" => "5"),
                                array("y" => '', "label" => "6"),
                                array("y" => '', "label" => "7"),
                                array("y" => '', "label" => "8"),
                                array("y" => '', "label" => "9"),
                                array("y" => '', "label" => "10"),
                                array("y" => '', "label" => "11"),
                                array("y" => '', "label" => "12")
                                    ); 

                            ?>
                            <div class="container" >  
                            <div id="chartContainer" class="chart"  style="height: 570px; width: 100%;object-fit:contain;"></div>  
                             <br>
                            </div> 

                            <?php   } else {?> 
                            <div class="container" >  
                            <div id="chartContainer" class="chart"  style="height: 570px; width: 100%;object-fit:contain;"></div>  
                             <br>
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
                                <div   style="text-align:center;font-weight: bold;color:#FFFFFF;width:400px;"  disabled>Project Y's </div>
                                </th>
                                <th> 
                            <div   style="text-align:center;font-weight: bold;color:#FFFFFF;width:150px;"  disabled>Unit</div>
                                </th>
                                <th>
                                <div   style="text-align:center;font-weight: bold;color:#FFFFFF;width:100px;" disabled>Baseline</div>
                                </th>
                                <th>
                                <div   style="text-align:center;font-weight: bold;color:#FFFFFF;width:100px;"   disabled>Target</div>
                                </th>
                                <th> 
                            <div   style="text-align:center;font-weight: bold;color:#FFFFFF;width:100px;"   disabled>Result</div>
                            </th>
                                <th> 
                            <div   style="text-align:center;font-weight: bold;color:#FFFFFF;width:100px;" disabled>Achievement Ratio </div>
                                </th>
                                </tr>
                            </thead>                                                   
                                <tbody  >   
            <tr>   
                            <?php
                                $result =   $conn->query("SELECT *,b.project_id as proid FROM project_final a 
                                                        LEFT JOIN project_list b ON a.project_id=b.project_id    
                                                        LEFT JOIN project_check c ON a.project_id=c.project_id   
                                                        LEFT JOIN project_final d ON a.project_id=d.project_id   
                                                        LEFT JOIN company e ON e.company_id=b.company_id  
                                                        WHERE  a.project_id='$prodi' and b.company_id='".$_SESSION['login_inov_company_id']."'
                                                        ORDER BY a.id ASC");
                                while($row  =   $result->fetch_assoc()){ 
                                    $project_id=  $row['proid'];
                                    $project_y=  $row['project_y'];
                                    $project_unit=  $row['project_unit'];
                                    $project_baseline=  $row['project_baseline'];
                                    $project_target=  $row['project_target'];
                                    $project_result=  $row['project_result'];
                                    $project_achievement =  $row['project_achievement'];
                                ?> 
                                   <input type="text"  hidden name="project_id" id="project_id" class="form-control" readonly value="<?php echo isset($project_id) ? $project_id : '' ?>">
                                  <input type="text" hidden name="project_y"  id="project_y" class="form-control" readonly value="<?php echo isset($pro) ? $pro : '' ?>">
                                   
                            <td>     
                            <input type="text"  class="w3-select"  style="width:400px;background-color:#FFFFFF;" value="<?php echo $project_y;?>"></input> 
                            </td>  
                            <td>  
                            <input type="text"  class="w3-select"  style="width:150px;background-color:#FFFFFF;"  name="project_unit" id="project_unit" value="<?php echo $project_unit;?>" readonly></input>
                            </td>  
                            <td>  
                            <input type="text"  class="w3-select"  style="width:100px;background-color:#FFFFFF;"name="project_baseline" id="project_baseline" value="<?php echo $project_baseline;?>" readonly></input>
                            </td>  
                            <td>  
                            <input type="text"  class="w3-select"  style="width:100px;background-color:#FFFFFF;"  name="project_target" id="project_target" value="<?php echo $project_target;?>" readonly></input>
                            </td>  
                            <td>  
                            <input type="text"  class="w3-select"   style="width:100px;background-color:#FFFFFF;" name="project_result" id="project_result" value="<?php echo $project_result;?>" readonly></input>
                            </td>  
                            <td>  
                            <input type="text"  class="w3-select"  style="width:100px;background-color:#FFFFFF;"  name="project_achievement" id="project_achievement" value="<?php echo $project_achievement;?>" readonly></input>
                            </td> 
                            </tr>         
                        <?php } ?>                                     
                        </tbody>                                         
                    </table>    
                </div>    
                    </div>                                             
                </div>  
            </div>   

                            <form id="form" method="post" onSubmit="return false;">
                           
                            <div class="panel-body">
                                <div style="width: 100%; padding-left: -10px; ">
                            <div style="height:550px;max-width:100%;overflow:auto;overflow-x: hidden;">
                                <div class="table-responsive"> 
                                <input type="hidden" name="action" value="saveAddMore"> 
                                <table id="example" class="table table-striped table-hover dt-responsive display nowrap"  width="100%" cellspacing="0">
                                    <thead  class="w3-teal"> 
                                        <tr> 
                                            <th style="background-color:#0071BC">  
                                            <div  style="text-align:center;font-weight:bold;" value="" disabled>List Item  </div>
                                            </th>
                                            <th style="background-color:#0071BC">   
                                            <div class="symbol"  style="text-align:center;font-weight: bold;" value="" disabled>1</div>
                                            </th> 
                                            <th style="background-color:#0071BC">   
                                                <div  class="symbol" style="text-align:center;font-weight: bold;" value="" disabled>2</div>
                                            </th> 
                                            <th style="background-color:#0071BC">   
                                            <div  class="symbol"  style="text-align:center;font-weight: bold;" value="" disabled>3</div>
                                            </th> 
                                            <th style="background-color:#0071BC">   
                                                <div  class="symbol" style="text-align:center;font-weight: bold;" value="" disabled>4</div>
                                            </th> 
                                            <th style="background-color:#0071BC">   
                                            <div  class="symbol"  style="text-align:center;font-weight: bold;" value="" disabled>5</div>
                                            </th> 
                                            <th style="background-color:#0071BC">   
                                                <div  class="symbol" style="text-align:center;font-weight: bold;" value="" disabled>6</div>
                                            </th> 
                                            <th style="background-color:#0071BC">   
                                            <div  class="symbol"  style="text-align:center;font-weight: bold;" value="" disabled>7</div>
                                            </th> 
                                            <th style="background-color:#0071BC">   
                                                <div  class="symbol" style="text-align:center;font-weight: bold;" value="" disabled>8</div>
                                            </th> 
                                            <th style="background-color:#0071BC">   
                                            <div class="symbol"  style="text-align:center;font-weight: bold;" value="" disabled>9</div>
                                            </th> 
                                            <th style="background-color:#0071BC">   
                                                <div class="symbol" style="text-align:center;font-weight: bold;" value="" disabled>10</div>
                                            </th> 
                                            <th style="background-color:#0071BC">   
                                            <div  class="symbol"  style="text-align:center;font-weight: bold;" value="" disabled>11</div>
                                            </th> 
                                            <th style="background-color:#0071BC">   
                                                <div class="symbol"  style="text-align:center;font-weight: bold;" value="" disabled>12</div>
                                            </th>  
                                        </tr>
                                    </thead> 
                                    <tbody id="improve">    
                                    <?php   
                                            $proj = mysqli_query($conn,"SELECT *,a.project_id as pro FROM project_final a  
                                                                        LEFT JOIN y_monitoring d ON a.project_id=d.project_id 
                                                                        WHERE a.project_id like '$prodi'  GROUP BY a.project_id ");
                                            while($pow = mysqli_fetch_assoc($proj)){ 
                                            $project_id=$pow['pro'];
                                            $pro=$pow['project_y']; 
                                            $project_baseline=$pow['project_baseline']; 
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
                                            ?> <input type="text" hidden name="project_id" class="form-control" readonly value="<?php echo isset($project_id) ? $project_id : '' ?>">
                            
                                            <tr>   
                                                    <td bgcolor="white"> 
                                                     <?php echo $pro;?> 
                                                    </td> 
                                                    <td bgcolor="white"> 
                                                    <?php echo $pow['m1'];?> 
                                                    </td> 
                                                    <td bgcolor="white"> 
                                                    <?php echo $pow['m2'];?> 
                                                    </td> 
                                                    <td bgcolor="white"> 
                                                    <?php echo $pow['m3'];?> 
                                                    </td> 
                                                    <td bgcolor="white"> 
                                                     <?php echo $pow['m4'];?> 
                                                    </td> 
                                                    <td bgcolor="white"> 
                                                     <?php echo $pow['m5'];?> 
                                                    </td> 
                                                    <td bgcolor="white"> 
                                                    <?php echo $pow['m6'];?> 
                                                    </td> 
                                                    <td bgcolor="white"> 
                                                    <?php echo $pow['m7'];?> 
                                                    </td> 
                                                    <td bgcolor="white"> 
                                                     <?php echo $pow['m8'];?>   
                                                    </td> 
                                                    <td bgcolor="white"> 
                                                     <?php echo $pow['m9'];?>   
                                                    </td>  
                                                    <td bgcolor="white"> 
                                                     <?php echo $pow['m10'];?>  
                                                    </td> 
                                                    <td bgcolor="white"> 
                                                     <?php echo $pow['m11'];?> 
                                                    </td> 
                                                    <td bgcolor="white"> 
                                                     <?php echo $pow['m12'];?>   
                                                    </td> 
                                        
                                            <?php
                                              
                                                $dataPoints = array(
                                                    array("y" => $pow['m1'], "label" => "1"),
                                                    array("y" => $pow['m2'], "label" => "2"),
                                                    array("y" => $pow['m3'], "label" => "3"),
                                                    array("y" => $pow['m4'], "label" => "4"),
                                                    array("y" => $pow['m5'], "label" => "5"),
                                                    array("y" => $pow['m6'], "label" => "6"),
                                                    array("y" => $pow['m7'], "label" => "7"),
                                                    array("y" => $pow['m8'], "label" => "8"),
                                                    array("y" => $pow['m9'], "label" => "9"),
                                                    array("y" => $pow['m10'], "label" => "10"),
                                                    array("y" => $pow['m11'], "label" => "11"),
                                                    array("y" => $pow['m12'], "label" => "12")
                                                        );
                                                     
                                            ?>
                                        </tr>   <?php }  ?>
                                        </tbody>  
                                    
                                </table>   
                               <!-- <div class="col-md-12"> 
                                        <div class="row">  
                                            <div class="table-responsive-md">  </div>   
                                            
                                        <a href="javascript:;" class="btn btn-outline-primary" id="addmore"><i class="fa fa-fw fa-plus-circle"></i> Add</a>
                                      
                                        <button type="submit" name="save" id="save" value="save" class="btn btn-outline-success" ><i class="fa fa-fw fa-save"></i> Save</button>
                                      -->
                              </div>  
                              </div>   
                            </div>  
                            </form>
                        </div>  
                    </div> 
                </div>  
            </div>
        </div> 
        </div>  
    </div>
</div> 
</section>
<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
<!--
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <script src="dist/dist/select2-master/jquery-2.1.4.min.js"></script>
<script src="dist/dist/select2-master/dist/js/select2.min.js"></script> 
 
<script src="dist/dist/js/datatable/jquery.dataTables.min.js"></script> 
<script src="dist/dist/js/datatable/dataTables.rowGroup.min.js"></script>  
<script src="dist/dist/js/datatable/dataTables.responsive.min.js"></script>  
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css">   

<script src="https://code.jquery.com/jquery-3.7.0.js"></script>  
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>  
<script src="https://cdn.datatables.net/rowreorder/1.4.1/js/dataTables.rowReorder.min.js"></script>  
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>  
<script src="https://cdn.datatables.net/fixedheader/3.4.0/js/dataTables.fixedHeader.min.js"></script>  

<script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>  -->


<script src="https://code.jquery.com/jquery-3.5.1.js"></script>  
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>  
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap.min.js"></script>  
<script src="https://cdn.datatables.net/fixedheader/3.3.2/js/dataTables.fixedHeader.min.js"></script>  
<script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>  
<script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap.min.js"></script>  


<script src="http://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.js"></script>
<script src="https://cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>
<link href="https://nightly.datatables.net/css/jquery.dataTables.css" rel="stylesheet" type="text/css" />
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
 <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
 <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
 <script src="https://cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script> 

 <script>
window.onload = function () {
 
var baseline = 1;
var chart = new CanvasJS.Chart("chartContainer", {
	animationEnabled: true,
    maintainAspectRatio: false,
	theme: "light2", // "light1", "light2", "dark1", "dark2"
	title: {
		text: "Y's Monitoring"
	}, 
	axisY: {
		title: "Project Qualified",
        stripLines: [{ 
            color:"red",
            value:<?php echo  $project_baseline;?>,
            label: "Baseline",
            labelFontColor:"red"
        },{ 
            color:"green",
            value:<?php echo  $project_target;?>,
            label: "Target",
            labelFontColor:"green"
        },],        
         minimum: 0
	},  
	data: [{
		type: "line",
		dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?> 
	},],
    
});
chart.render();
document.getElementById("button").addEventListener("click", function(){
  		chart.axisX[0].stripLines[0].set("color","red", true);
  		chart.axisX[0].stripLines[0].set("thickness", 5);
                this.disabled = true;
    })
} 
</script> 
<?php }  ?>

<script type="text/javascript">
new DataTable('#example', {   
  fixedHeader: true, 
    responsive: true,   
    filter: false,
    info: false,
    ordering: false,
    select: true,
    paging: false,
    autoWidth: true ,
    searching: false,
    deferRender: false ,
    scrollCollapse: true,
    bAutoWidth: true 
});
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