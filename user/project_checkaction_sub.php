<?php 
include 'db_connect.php' ;
 $pages=35; ?> 

<style>  
  
.column.side {
  width: 15%;
  height: 100%; 
  transition:0.5s ease-in;
}
 
.column.middle {
  width: 70%;
  height: 100%; 
  transition:0.5s ease-in;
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
   width: 60%;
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
 @media screen and (max-width: 600px) {
    .width-6 {
    display: inline-block;
    position: relative;
    transition:0.5s ease-in;
    width: 80%;
    float: left;
    margin-left:60px;
    }
    .width-7 {
    display: inline-block;
    position: relative;
    transition:0.5s ease-in;
    width: 80%;
    float: center;
    margin-left:10px;
    }
    

.report-container {  
   margin-left: 15px;  
   margin-right: 20px;  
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
    transition:0.5s ease-in;
    width: 80%;
    float: center;
    margin-left:10px;
    }
  .column.side, .column.middle {
    width: 100%;
    height: 100%; 
   transition:0.5s ease-in;
  } 
}

.report-container { 
   margin-left: 15px;  
   margin-right: 20px;  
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
 </style>  
<style>
/* Fixed sidenav, full height */ 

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

/* Optional: Style the caret down icon */
.fa-caret-down {
  float: right;
  padding-right: -15px;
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
  border-left: 5px solid #010058af; 
  background-color: var(--Border-color); 
  color: white; 
  cursor: pointer; 
} 
.option1:hover { 
  border-left: 5px solid #010058af; 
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
  max-width: 1245px; 
 /* margin: 70px auto 0px auto; 
  border-radius: 30px; */
  background-color: #ffffff; 
  box-shadow: 3px 3px 10px rgb(188, 188, 188); 
  padding: 0px 20px 20px 20px;  
   margin-left: 15px;  
   margin-right: 20px;  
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
  font-size: 18px; 
  font-weight: 600; 
  color: white; 
} 
  
.view { 
  height: 35px; 
  width: 90px; 
  border-radius: 8px; 
  background-color:#0071BC; 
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
  background:#0071BC;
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

.form-control textarea {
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

.form-control2 input:focus, 
.form-control2 input:valid {
	border-bottom-color: #0071BC;
	outline: none;
}
.form-control select:focus, 
.form-control select:valid {
	border-bottom-color: #0071BC;
	outline: none;
}

.form-control textarea:focus, 
.form-control textarea:valid {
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

.form-control textarea:focus + label span ,
.form-control textarea:valid + label span{
	color: #0071BC;
	transform: translateY(-30px);
}
.form-control label {
	position: absolute;
	top: 15px;
	left: 0;
}  
.form-control2 label {
	position: absolute;
	top: -25px;
	left: 0;
}  
.form-control label span {
	display: inline-block;
	font-size: 16px;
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
.btn2 { 
  border:1px solid #FFF;
  color: white; /* Add a text color */
  padding: 14px 28px; /* Add some padding */
  cursor: pointer; /* Add a pointer cursor on mouse-over */
  border-right: 1px solid #FFFFFF;
}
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
<script src="../config/js/jquery.dataTables.min.js"></script> 
<script src="../config/js/dataTables.bootstrap.min.js"></script> 
<link rel="stylesheet" href="../config/css/dataTables.bootstrap.min.css"/> 
<script src="../config/js/ajax.js"></script> 
<link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
<link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
<link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet"> 
<script src="https://code.jquery.com/jquery-2.2.4.min.js"></script> 

<script>
		$(document).ready(function(e) {
			/*$('.selectpicker').selectpicker();
			
			$('body').on('mousemove',function(){
				$('[data-toggle="tooltip"]').tooltip();
			});*/
			
			$("#addmore").on("click",function(){
				$.ajax({
					type:'POST',
					url:'ajax-check-standar.php',
					data:{'action':'addDataRow'},
					success: function(data){
						$('#improve').append(data);
					//	$('.selectpicker').selectpicker('refresh');
					//	$('#save').removeAttr('hidden',true);
					}
				});
			});
			
     /*
			$("#form").on("submit",function(){
				$.ajax({
					type:'POST',
					url:'ajax-check-standar.php',
					data:$(this).serialize(),
					success: function(data){
						var a	=	data.split('|***|');
						if(a[1]=="add"){
							$('#msg').html(a[0]);
							setTimeout(function(){location.reload();},1500);
						}
					}
				});
			}); */
		});
		</script>
<section> 
    <div class="scrollable"> 
        <div class="row" style="background-color:#D1D1D1;"> 
            <div class="column side" style="background-color:#D1D1D1;"> <br> <b><span class="d-flex justify-content-center">Project Execution Plan</span></b> <br> <span class="ms-1 d-none d-sm-inline"><center>
                        <a href=""> <img class="element" src="../assets/img/reshot-illustration-startup-meeting-2B4Z5PCXW3.svg" width="206px" height="144px"> </a> 
                    </center><br></span> 
              
            <?php include 'sidenav.php';?><br> 
            </div><br> 
            <div class="column middle"  style="background-color:#E5E5E5">   
              
<?php
    $field='uploadedFile';     // Whatever you wish to name your file input elements
    $errors=array();
    $status=array();
    $maxfs=pow(1024,2) * 5; //5Mb or whatever.... 10e6?
    
    if( $_SERVER['REQUEST_METHOD']=='POST' && isset( $_FILES[ $field ] ) ){
        $obj=$_FILES[ $field ];
        
        foreach( $obj['name'] as $index => $void ){
            $name=$obj['name'][ $index ];
            $tmp=$obj['tmp_name'][ $index ];
            $error=$obj['error'][ $index ];
            $type=$obj['type'][ $index ];
            $size=$obj['size'][ $index ];
            $ext=strtolower(pathinfo($name,PATHINFO_EXTENSION));
            
            $allowed=(object)array(
               // 'displaypic'    =>  array('jpg','jpeg','png'),
                'presentation'  =>  array('ppt','pptx')
            );
            
            if( $error!==UPLOAD_ERR_OK )$errors[]=sprintf('An error [code:%d] occurred with file %s',$error,$name);
            if( !in_array( $ext, $allowed->$index ) )$errors[]=sprintf('Incorrect file extension %s for %s',$ext,$name);
            if( $size > $maxfs )$errors[]=sprintf('The file %s is too large @%d',$name,$size);
            
            
            
            if( empty( $errors ) ){
                $status[]=sprintf('<div>%s uploaded successfully</div>', $name );
                
                #move_uploaded_file($tmp,'/path/to/new/folder/'.$name);
                #$sql='insert into ....';
                
            }
        }
    }
?>
<div class="slideshow-container "> 
  <div class="mySlides"> 
  <div style="height:500px;max-width:100%;overflow:auto;overflow-x: hidden;">
             <div class="col">     
             <div class="row ">  
               <div class="report-container"> <br>
              <div class="table-responsive-md">  
                  <div class="col-md-12"> 
                  <div class="report-header"> 
                      <h3 class="recent-Articles">CHECK & ACTION SUBMISSION</h3>  
                  </div>                       
                 <form id="form1" name="form1" class="row g-10" action="save_project_checkaction.php" method="POST" enctype="multipart/form-data"> 
                    <input type="hidden" class="form-control"  name="code" id="code"  value="<?php echo $code;?>"></p>
                            
                    <div class="col-md-12">  
                         <div class="row"> 
                        <div class="col-md-4">          
                                <div class="form-control2">                              
                                    <input type="text" type="text" class="w3-select" style="text-align:center;font-weight: bold;" placeholder="Project ID" id="project_id" name="project_id" disabled> 
                                    <label   style="color:#0071BC">Project ID</label>
                               </div>      
                         </div>                                         
                        <div class="col-md-8"> 
                                <div class="form-control">                                              
                                <select class="w3-select" name="project_name_check" id="project_name_check" required>
                                    <option value=""></option>
                                <?php
                                    $proj = mysqli_query($conn,"SELECT * from   project_list a LEFT JOIN  project_do b ON a.project_id=b.project_id WHERE a.leader='".$_SESSION['login_inov_emp']."'   and b.approve_do3=1 and  a.status_project=3 and  a.company_id='".$_SESSION['login_inov_company_id']."'");
                                    while($pow = mysqli_fetch_array($proj)){
                                    ?>
                                    <option value="<?php echo $pow['project_id'] ?>"><?php echo $pow['project_name']; ?></option>
                                <?php } ?>
                                </select>  
                            <label>Project Name</label></div> 
                        </div>       
                    </div>            
                    </div>                          
                    <div class="col-md-12">                                  
                        <label   style="color:#0071BC">  <br>  Projects Target & Result</label>                                     
                        <table  id="bas" class="table table-bordered" width="100%" cellspacing="0" >
                            <thead   style="background-color:#0071BC" >
                                <tr>  
                                    <th  width="20%">  
                                        <div>
                                            <div   style="text-align:center;font-weight: bold;color:#FFFFFF;" value=" " disabled> Y's</div>
                                        </div>
                                    </th>
                                    <th   width="8%"> 
                                        <div>
                                            <div  style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>Unit</div>
                                        </div>  
                                    </th>
                                    <th  width="8%"> 
                                        <div>
                                            <div   style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>Baseline</div>
                                        </div> 
                                    </th>
                                    <th  width="8%">  
                                        <div>
                                            <div   style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>Target</div>
                                        </div> 
                                    </th>
                                    <th  width="8%">  
                                        <div>
                                            <div    style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>Result</div>
                                        </div>  
                                    </th>
                                    <th  width="8%"> 
                                        <div>
                                            <div   style="text-align:center;font-weight: bold;color:#FFFFFF;" value=" " disabled>Achievement Ratio</div>
                                        </div>  
                                    </th> 
                                </tr>  
                            </thead>
                            <tbody> 
                                <tr>
                                    <td>                                            
                                        <div>
                                            <div><input type="text"  class=" w3-select  form-control-sm"  value="" name="project_y" id="project_y"  value="" readonly></input></div>
                                        </div>   
                                    </td>  
                                    <td>                                       
                                        <div>
                                            <div><input type="text"  class=" w3-select form-control-sm"  value="" name="project_unit" id="project_unit" value="" readonly></input></div>
                                        </div>    
                                    </td>  
                                    <td>                                         
                                        <div>
                                            <div><input type="text"  class="w3-select form-control-sm"  value="" name="project_baseline" id="project_baseline" value="" readonly></input></div>
                                        </div>   
                                    </td>  
                                    <td>     
                                        <div>
                                            <div><input type="text"  class="w3-select form-control-sm"  value="" name="project_target" id="project_target" value="" readonly></input></div>
                                        </div>   
                                    </td>  
                                    <td>       
                                        <div>
                                            <div><input type="text"  class="w3-select form-control-sm" value=""  name="project_result" id="project_result" value="" ></input></div>
                                        </div>    
                                    </td>  
                                    <td>     
                                        <div>
                                            <div><input type="text"  class="w3-select form-control-sm" value=""  name="project_achievement" id="project_achievement" value=""></input></div>
                                        </div>    
                                    </td>    
                                </tr> 
                            </tbody>  
                        </table>          
                    </div>                                             
                                                                            
                   <!-- <div class="col-md-12">  <br>    
                        <div class="row">                    
                                <div id="div_1" class="col-md-4">
                                    <label   style="color:#0071BC">Item Standard</label> 
                                </div> 
                                <div id="div_1" class="col-md-12">
                                    <input type="text" class="w3-select" name="standard" id="standard" required >
                                </div>                                
                        </div>                                                         
                    </div>     -->                                       
                              
                    
                        <div class="col-md-12"><br>  
                          <label  style="color:#0071BC">Item Standar</label> 
                            <input type="hidden" name="action" value="saveAddMore">
                                <table  id="table-fill" class="table table-bordered" width="100%" cellspacing="0" > 
                                <thead  style="background-color:#0071BC" >
                                 <tr> 
                                      <th  width="5%">   
                                          <div  style="text-align:center;font-weight: bold;color:white;"  value="" disabled>No</div>
                                      </th> 
                                      <th  width="10%">   
                                          <div  style="text-align:center;font-weight: bold;color:white;"  value="" disabled>Standard</div>
                                      </th> 
                                      <th width="30%">   
                                          <div  style="text-align:center;font-weight: bold;color:white;"  value="" disabled>Description</div>
                                      </th>  
                                 </tr>
                               </thead>  
                                <tbody  id="improve">   
                                <tr> 
                                      <td width="5%">   
                                              <input type="text"    class="form-control w3-select" name="nos[]"  id="nos"    value="" >   
                                         </td>  
                                      <td width="10%">   
                                              <input type="text"    class="form-control w3-select" name="standar[]"  id="standar"    value="" >   
                                         </td>  
                                      <td width="30%">    
                                         <input type="text"     class="form-control w3-select" name="descrip[]"  id="descrip"    value="" >   
                                      </td>  
                                     </tr> 
                                  </tbody>  
                                <tfoot>
                                      <tr>
                                      <td >
                                      <a href="javascript:;" class="btn btn-outline-primary" id="addmore"><i class="fa fa-fw fa-plus-circle"></i> Add Standard</a>
                                      </td>
                                      </tr>
                                  </tfoot>  <!---->
                            </table>   
                      </div> <!--
                    <div class="col-md-12">  <br>       
                            <label   style="color:#0071BC"> Saving Cost Calculation </label>                            
                                <table  id="tos" class="table table-bordered" width="100%" cellspacing="0" >
                                    <thead   style="background-color:#0071BC" >
                                        <tr>
                                        <th>  
                                            <div>
                                                <div    style="text-align:center;font-weight: bold;color:#FFFFFF;"   disabled>Cost Before</div>
                                            </div> 
                                        </th>
                                        <th>  
                                            <div>
                                                <div     style="text-align:center;font-weight: bold;color:#FFFFFF;"  disabled>Cost After</div>
                                            </div> 
                                        </th>
                                        <th>    
                                            <div>
                                                <div   style="text-align:center;font-weight: bold;color:white;" >Saving Cost/Year</div> 
                                            </div>                                                
                                        </th>   
                                    </tr>  
                                    </thead>
                                    <tbody> 
                                        <tr>
                                            <td>     
                                                <div><input type="text" class=" w3-select" name="cost_before" id="cost_before" style="text-align:center;" onkeyup="OnChange(this.value)" onKeyPress="return isNumberKey(event)" required > </div>  
                                            </td>
                                            <td>    
                                                <div><input type="text" class="w3-select" name="cost_after" id="cost_after" style="text-align:center;" onkeyup="OnChange(this.value)" onKeyPress="return isNumberKey(event)"  required ></div>  
                                            </td>
                                            <td>    
                                                <div><input type="text" class="w3-select" name="cost_saving" id="cost_saving" style="text-align:center;font-weight: bold;" readonly ></div>  
                                            </td>
                                        </tr> 
                                    </tbody>  
                            </table>                      
                    </div>   -->

                    <div class="form-group">
                        <label   style="color:#0071BC">  <br>  Upload Project </label> 
                        <input type="file" id="file-upload" name="uploadedFile" accept='.ppt, .pptx'  class="form-control" required >  
                    </div>  
                    <br>      
                    <div class="col-md-12">                                                             
                      <!--  <label   style="color:#0071BC">  <br>  Update Project Schedule</label>     
                          <table id="table-fill" class="table table-bordered" width="100%">
                            <thead   style="background-color:#0071BC" >
                                <tr>  
                                    <th>   
                                        <div>
                                            <div   style="text-align:center;font-weight: bold;color:#FFFFFF;" value="*" disabled>*</div>
                                        </div>
                                    </th>
                                    <th>
                                        <div>
                                            <div  style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>Plan </div>
                                        </div>
                                    </th>
                                    <th>
                                        <div>
                                            <div  style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>Do </div>
                                        </div>
                                    </th>
                                    <th>
                                        <div>
                                            <div style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>Check Action</div>
                                        </div> 
                                    </th>
                                    <th> 
                                        <div>
                                            <div  style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>Final</div>
                                        </div> 
                                    </th>
                                </tr>
                            </thead>   
                            <tbody>
                                <tr>      
                                    <td>                                  
                                        <div>
                                            <div><input type="text"  class="center w3-select form-control-sm"   value="Plan" disabled></input></div>
                                        </div> 
                                    </td>
                                    <td>                                       
                                        <div>
                                            <div><input type="text"  class=" center w3-select form-control-sm"  value="" name="p_plan" id="p_plan"  readonly ></input></div>
                                        </div>  
                                    </td>
                                    <td>                                          
                                        <div>
                                            <div><input type="text"  class="center w3-select form-control-sm"  value="" name="p_do" id="p_do" readonly ></input></div>
                                        </div>
                                    </td>
                                    <td>                                            
                                        <div>
                                            <div><input type="text"  class="center w3-select form-control-sm"  value="" name="p_check" id="p_check"  readonly ></input></div>
                                        </div> 
                                    </td>
                                    <td>      
                                    <div>
                                        <div><input type="text"  class="center w3-select form-control-sm" value=""  name="p_final" id="p_final"  readonly ></input></div>
                                    </div>     
                                    </td>
                                </tr> 
                                <tr>  
                                    <td>                                  
                                    <div>
                                        <div><input type="text"  class="center w3-select  form-control-sm"  value="Actual" disabled></input></div>
                                    </div> 
                                    </td>
                                    <td>                                           
                                    <div>
                                        <div><input type="date"  class="center w3-select  form-control-sm"  value=""  name="a_plan" id="a_plan"  required ></input></div>
                                    </div> 
                                    </td>
                                    <td>                                           
                                    <div>
                                        <div><input type="date"  class="center w3-select form-control-sm" value=""  name="a_do" id="a_do" required ></input></div>
                                    </div>  
                                    </td>
                                    <td>                                          
                                    <div>
                                        <div><input type="date"  class="center w3-select  form-control-sm" value=""  name="a_check" id="a_check" required ></input></div>
                                    </div>  
                                    </td>
                                    <td>     
                                    <div>
                                        <div><input type="date"  class="center w3-select  form-control-sm" value=""  name="a_final" id="a_final" required ></input></div>
                                    </div>   
                                    </td>
                                </tr>  
                            </tbody>
                        </table> -->
                        <label  style="color:#0071BC">Update Project Schedule</label>
                        <div class="row">  
                                <button class="btn2 success col-md-4"    style="text-align:center;font-weight: bold;color:#FFFFFF;background-color:#0071BC;" disabled>*</button>  
                                <button class="btn2 success  col-md-2"    style="text-align:center;font-weight: bold;color:#FFFFFF;background-color:#0071BC;" disabled>Plan</button>  
                                <button class="btn2 success  col-md-2"    style="text-align:center;font-weight: bold;color:#FFFFFF;background-color:#0071BC;" disabled>Do</button>  
                                <button class="btn2 success  col-md-2"    style="text-align:center;font-weight: bold;color:#FFFFFF;background-color:#0071BC;" disabled>Check Action</button>  
                                <button class="btn2 success  col-md-2"    style="text-align:center;font-weight: bold;color:#FFFFFF;background-color:#0071BC;" disabled>Final</button>  
                        </div>    
                        <div class="row">                    
                                <button class="btn2 success  col-md-4"    style="text-align:center;font-weight: bold;color:#000000;background-color:#D2E7F1;" disabled>Plan</button>   
                                <div  class="col-md-2 foo">
                                    <input type="text"  class="form-control w3-select  form-control-md"  value="" name="p_plan" id="p_plan"   style="text-align:center;background-color:#FFFFFF"  readonly></input> 
                                </div>                                        
                                <div   class="col-md-2 foo">
                                    <input type="text"  class="form-control w3-select  form-control-md"  value="" name="p_do" id="p_do"    style="text-align:center;background-color:#FFFFFF" readonly></input> 
                                </div>                                        
                                <div  class="col-md-2 foo">
                                  <input type="text"  class="form-control w3-select  form-control-sm"  value="" name="p_check" id="p_check"  style="text-align:center;background-color:#FFFFFF" readonly></input> 
                                </div>   
                                <div class="col-md-2 foo">
                                    <input type="text"  class="form-control w3-select  form-control-sm" value=""  name="p_final" id="p_final"   style="text-align:center;background-color:#FFFFFF" readonly></input> 
                                </div>    
                        </div>     
                        <div class="row">                                       
                              <button class="btn2 success  col-md-4"    style="text-align:center;font-weight: bold;color:#000000;background-color:#D2E7F1;" disabled>Actual</button>   
                                <div id="div_4" class="col-md-2">
                                    <input type="text"  class="form-control w3-select " value=""   name="a_plan" id="a_plan"  style="text-align:center;background-color:#FFFFFF" disabled ></input> 
                              </div>                                        
                              <div id="div_4" class="col-md-2">
                                    <input type="text"  class="form-control w3-select " value=""  name="a_do" id="a_do"  style="text-align:center;background-color:#FFFFFF" disabled></input> 
                              </div>                                        
                              <div id="div_4" class="col-md-2 foo">
                                    <input type="date"  class="form-control w3-select " value=""  name="a_check" id="a_check"  style="text-align:center;background-color:#FFFFFF" required></input> 
                              </div>    
                                <div id="div_4" class="col-md-2 foo">
                                    <input type="date"  class="form-control w3-select " value=""  name="a_final" id="a_final"  style="text-align:center;background-color:#FFFFFF" disabled></input> 
                              </div>      
                        </div>   
                      </div>  
                  </div> 
                    </div>  
                  <div class="col-md-12"> <center>
                            <br>  
                            
                            <button type="submit" name="submit" id="save" value="save" class="btn btn-outline-success border-success"><i class="fa fa-fw fa-save"></i> Save</button>
                                 <a class="btn btn-outline-secondary border-secondary"  href="./index_team.php?page=project_progress&pages=35">Close</a>
                                    </center> </div>                    
                </form>       
                                </div>                                         
                            </div>                                     
                        </div>     
                    </div>                                         
                    </div>                                     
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
var now = new Date();

var day = ("0" + now.getDate()).slice(-2);
var month = ("0" + (now.getMonth() + 1)).slice(-2);

var today = now.getFullYear()+"-"+(month)+"-"+(day) ;
/*
$('#x1_when').val(today);
$('#x2_when').val(today);
$('#x3_when').val(today);
$('#x4_when').val(today);
$('#x5_when').val(today); 
$('#a_plan').val(today); 
$('#a_do').val(today); 
$('#a_check').val(today); 
$('#a_final').val(today); */
 
</script> 
<script>
/*	$(document).ready(function() {
	var table = $('#example').DataTable();   
	$("#project_id").on('change', function() { 
		table.column(1).search($(this).val()).draw();
	});   
 $.fn.dataTable.ext.errMode = 'throw';
	});*/
</script> 
<script> 
</script> 
<script>
	/*$(document).ready(function(){
	  var table = $('#example').DataTable( {  
		"drawCallback": function( settings ) { 
		$('[data-toggle="popover"]').popover();  
		},
		});
	});*/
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
 