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
 /*table, th, td {
  border: 1px solid black;
}*/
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
  min-height: 400px; 
  max-width: 1255px; 
    /* margin: 70px auto 0px auto; 
  border-radius: 30px; */
  background-color: #ffffff; 
  box-shadow: 3px 3px 10px rgb(188, 188, 188); 
  padding: 0px 20px 20px 20px;  
   margin-left: 15px;  
   margin-right: 10px;  
  /*transition: transform 0.3 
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
  height: 70px; 
  width: 100%; 
  display: flex; 
  align-items: center; 
  background-color: #0071BC; 
  justify-content: space-between; 
  padding: 20px 20px 10px 20px; 
  border-bottom: 2px solid rgba(0, 20, 151, 0.59); 
} 
  
.recent-Articles { 
  font-size: 14px; 
  font-weight: 600; 
  color: white; 
} 
  
.view { 
  height: 35px; 
  width: 90px; 
  border-radius: 8px; 
  background-color: #0071BC; 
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
 
</style>
<?php  
$length = 10;    
$code= substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length);  
?>


<script>
		$(document).ready(function(e) { 
			
			$("#addmore").on("click",function(){
				$.ajax({
					type:'POST',
					url:'action-form-standar-check.php',
					data:{'action':'addDataRow'},
					success: function(data){
						$('#improve').append(data); 
					}
				});
			});
			
     
			$("#form").on("submit",function(){
				$.ajax({
					type:'POST',
					url:'action-form-improvement-do.php',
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
		});/**/
		</script>
 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<script src="../config/js/jquery.dataTables.min.js"></script>
 <script src="../config/js/dataTables.bootstrap.min.js"></script>		
 <link rel="stylesheet" href="../config/css/dataTables.bootstrap.min.css" />
 <script src="../config/js/ajax.js"></script>	
 <link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet">            
 

 <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>

 <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
 <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
 <script src="https://cdn.datatables.net/1.13.7/js/dataTables.material.min.js"></script>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/material-components-web/4.0.0/material-components-web.min.css" />
 <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.material.min.css" />

<section> 
<div class="scrollable">
<div class="row" style="background-color:#D1D1D1;">
  <div class="column side" style="background-color:#D1D1D1;">
    <br>
    
    <b><span class="d-flex justify-content-center">Project Execution Plan</span></b> <br> 
            <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
            <img  class="element" src="assets/img/reshot-illustration-startup-meeting-2B4Z5PCXW3.svg" width="206px" height="144px">
            </a> </center><br></span>  
              <?php include 'sidenav.php';?>     
            <br> 
      </div>   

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
                      <h3 class="recent-Articles">FINAL SUBMISSION</h3>  
                  </div>                       
        <form id="form1" name="form1" action="save_project_final.php" method="POST"   enctype="multipart/form-data"> 
        <b><p style="color:#0071BC"><input type="hidden" class="form-control"  name="code" id="code"  value="<?php echo $code;?>"></p></b>
       
        <div class="col-md-12">  
              <div class="row"> 
            <div class="col-md-4">          
              <div class="form-control2">  
                <input type="text" class="w3-select" style="text-align:center;font-weight: bold;" placeholder="Project ID" id="project_id" name="project_id" disabled>
                <label   style="color:#0071BC">Project ID</label>
              </div>  
            </div>
              <div class="col-md-8"> 
                <div class="form-control">  
                    <select class="w3-select" name="project_namex_final" id="project_namex_final"   required>
                      <option value=""></option>
                        <?php
                            $proj = mysqli_query($conn,"SELECT * from   project_list   a LEFT JOIN  project_check b ON a.project_id=b.project_id WHERE b.approve_check3=1 and  a.status_project=4 and  a.company_id='".$_SESSION['login_inov_company_id']."'");
                            while($pow = mysqli_fetch_array($proj)){
                              $pro=$pow['project_id'];
                            ?>
                            <option value="<?php echo $pow['project_id'] ?>" data-project_id="<?php echo $pow['project_id'] ?>"><?php echo $pow['project_name']; ?></option>
                            <?php } ?>
                      </select>  
                    <label>Project Name</label>
                </div> 
              </div> 
            </div> 
        <div class="col-md-12">
            <label style="color:#0071BC">Projects Target & Result</label>   
            <table  id="example2" class="table table-bordered" width="100%" cellspacing="0" >
                        <thead style="background-color:#0071BC" >
                      <tr><th  width="20%"> 
                        <div>
                            <div  style="text-align:center;font-weight: bold;color:white;" value=" " disabled>Project Y's</div>
                        </div>
                        </th>
                        <th width="5%"> 
                        <div>
                           <div   style="text-align:center;font-weight: bold;color:white;" value="" disabled>Unit</div>
                        </div> 
                        </th>
                        <th width="5%">  
                        <div>
                            <div  style="text-align:center;font-weight: bold;color:white;" value="" disabled>Baseline</div>
                        </div> 
                        </th>
                        <th width="5%">  
                        <div>
                           <div   style="text-align:center;font-weight: bold;color:white;" value="" disabled>Target</div>
                        </div>  
                        </th>
                        <th width="5%"> 
                        <div>
                           <div   style="text-align:center;font-weight: bold;color:white;" value="" disabled>Result</div>
                        </div>
                        </th>
                        <th width="5%">   
                        <div>
                            <div    style="text-align:center;font-weight: bold;color:white;" value=" " disabled>Achievement Ratio</div>
                        </div>
                            </th>   
                   </tr>  
                  </thead>
                  <tbody> 
                    <tr>
                       <td width="20%">                              
                        <div>
                            <div><input type="text"  class="w3-select""  value="" name="project_y" id="project_y"  readonly></label></div>
                        </div>  
                       </td>
                       <td width="5%">                                     
                        <div>
                            <div><input type="text"  class="w3-select""  value="" name="project_unit" id="project_unit" readonly></input></div>
                        </div>  
                        </td>
                        <td width="5%">                                        
                        <div>
                            <div><input type="text"  class="w3-select""  value="" name="project_baseline" id="project_baseline" readonly></input></div>
                        </div> 
                       </td>
                       <td width="5%">    
                        <div>
                            <div><input type="text"  class="w3-select""  value="" name="project_target" id="project_target"  readonly></input></div>
                        </div>  
                       </td>
                       <td width="5%">       
                        <div>
                            <div><input type="text"  class="w3-select"" value=""  name="project_result" id="project_result"></input></div>
                        </div> 
                       </td>
                       <td width="5%">    
                        <div>
                            <div><input type="text"  class="w3-select"" value=""  name="project_achievement" id="project_achievement"></input></div>
                        </div>  
                       </td>
                    </tr> 
                  </tbody>  
               </table>                                        
          </div>                                      
           <!-- <div class="form-control"> 
                <input type="text" class=" w3-select" name="standard[]" value=""  required> 
                <label>Item Standard</label>
                </div>  -->
                
                <div class="col-md-12"> 
                          <label  style="color:#0071BC">Item Standar</label> 
                            <input type="hidden" name="action" value="saveAddMore">
                                <table  id="table-fill" class="table table-bordered" width="100%" cellspacing="0" > 
                                <thead  style="background-color:#0071BC" >
                                 <tr> 
                                      <th  width="2%"  style="text-align:center;font-weight: bold;color:white;">   
                                          <label>No</label>
                                      </th> 
                                      <th  width="10%"  style="text-align:center;font-weight: bold;color:white;">   
                                          <label>Standard</label>
                                      </th> 
                                      <th width="30%"  style="text-align:center;font-weight: bold;color:white;">   
                                          <label>Description</label>
                                      </th>  
                                 </tr>
                               </thead>  
                                <tbody   id="improve">   
                                     <tr> 
                                      <td width="2%">    
                                      <div  type="text"  class=" w3-select" name="nos[]"  id="nos"  value="" readonly></div>  
                                         </td>  
                                      <td width="10%">     
                                      <div type="text"  class="w3-select" name="standar[]"  id="standar"  value="" readonly></div> 
                                         </td>  
                                      <td width="30%">     
                                      <div  type="text"  class="w3-select" name="descrip[]"  id="descrip"  value="" readonly></div> 
                                      </td>  
                                     </tr> 
                                  </tbody> 
                                     <!--   <tfoot>
                                            <tr>
                                            <td colspan="6">
                                            <a href="javascript:;" class="btn btn-outline-primary" id="addmore" disabled><i class="fa fa-fw fa-plus-circle"></i> Add X's</a>
                                            </td>
                                            </tr>
                                        </tfoot>  -->
                            </table>   
                      </div> 
                     
         <div class="col-md-12">    
          <label style="color:#0071BC"> Saving Cost Calculation </label>                            
            <table  id="example2" class="table table-bordered" width="100%" cellspacing="0" >
                <thead style="background-color:#0071BC" >
                      <tr><th> 
                      <div>
                          <div   style="text-align:center;font-weight: bold;color:white;" >Cost Before </div>  
                        </div>  
                        </th>
                        <th> 
                      <div>
                          <div   style="text-align:center;font-weight: bold;color:white;" >Cost After </div>  
                      </div> 
                      </th>
                        <th>  
                      <div>
                          <div   style="text-align:center;font-weight: bold;color:white;" >SavingCost/Year </div> 
                      </div>                                                
                            </th>   
                   </tr>  
                  </thead>
                  <tbody> 
                    <tr>
                       <td>      
                          <div>
                              <div><input type="text" class=" w3-select" name="cost_before" id="cost_before" style="text-align:center;" onkeyup="OnChange(this.value)" onKeyPress="return isNumberKey(event)" required > </div>  
                          </div>  
                         </td>
                        <td>   
                          <div>
                              <div><input type="text" class=" w3-select" name="cost_after" id="cost_after" style="text-align:center;" onkeyup="OnChange(this.value)" onKeyPress="return isNumberKey(event)"  required ></div>  
                          </div>  </td>
                        <td>    
                          <div>
                              <div><input type="text" class="w3-select" name="cost_saving" id="cost_saving" style="text-align:center;font-weight: bold;" readonly ></div>  
                          </div>                                               
                       </td>
                    </tr> 
                  </tbody>  
               </table>                                                    
         </div>     

         <div class="col-md-12">  
          <label style="color:#0071BC"> <br>Register Y's Monitoring</label>   
          <table  id="example2" class="table table-bordered" width="100%" cellspacing="0" >
                <thead style="background-color:#0071BC" >
                      <tr>  
                         <th width="20%">  
                          <div>
                              <div style="text-align:center;font-weight: bold;color:white;" value="" disabled>Project Y's</div>
                          </div>
                          </th>
                          <th width="5%"> 
                          <div>
                              <div style="text-align:center;font-weight: bold;color:white;" value="" disabled>Unit</div>
                          </div>
                          </th>
                          <th width="5%"> 
                          <div>
                              <div style="text-align:center;font-weight: bold;color:white;" value="" disabled>Baseline</div>
                          </div>
                        </th>
                          <th width="5%"> 
                          <div>
                              <div style="text-align:center;font-weight: bold;color:white;" value="" disabled>Target</div>
                          </div>   
                        </th>   
                       </tr>  
                  </thead>
                  <tbody> 
                    <tr>
                       <td>      
                          <div>
                              <div><input type="text"  class="w3-select"  name="xf_project" id="xf_project" value=""  readonly></input></div>
                          </div>  
                           </td> 
                           <td>                                        
                          <div>
                              <div><input type="text"  class="w3-select"  name="xf_unit" id="xf_unit"   value="" readonly ></input></div>
                          </div>   
                           </td> 
                           <td>                                         
                          <div>
                              <div><input type="text"  class="w3-select" name="xf_baseline" id="xf_baseline"  value="" readonly ></input></div>
                          </div>  
                           </td> 
                           <td>                                          
                          <div>
                              <div><input type="text"  class="w3-select"  name="xf_target" id="xf_target"  value="" required ></input></div>
                          </div> 
                           </td> 
                           </tr> 
                  </tbody>  
               </table>         
            </div>   
                        <div class="row"> 
                          <div class="col-md-6"> 
                              <label style="color:#0071BC"><i>Upload Project</i> </label> 
                              <input type="file" id="file-upload" name="uploadedFile" accept='.ppt, .pptx'  class="form-control" required >  
                          </div>   
                            <div class="col-md-6"> 
                               <label style="color:#0071BC">Next Title Project </label> 
                               <input type="text"  class="w3-select"  style="text-align:center;font-weight: bold;"  name="next_title" id="next_title" value="" required ></input></div>
                            </div>   
                        </div>         
                           <div class="col-md-12">    
                                  <div class="row"> 
                                      <div id="div_5" class="col-md-12">
                                          <div><input type="text"  class="w3-select " style="text-align:center;font-weight: bold;color:#FFFFFF;background-color:#0071BC" value="Monthly Y's Monitoring  <?php echo date('Y');?>" disabled></input></div>
                                      </div>           
                                  </div>           
                                </div>    
                            </div> 
                          </div>   
                            <div class="row">  
                                <div  class="col-md-2">
                                    <div><input type="text"  class="w3-select"  style="text-align:center;font-weight: bold;background-color:#DFDFE7;"  name="" id="" value="1" required ></input></div>
                                </div>   
                                <div  class="col-md-2">
                                    <div><input type="text"  class="w3-select"  style="text-align:center;font-weight: bold;background-color:#DFDFE7;"  name="" id="" value="2" required ></input></div>
                                </div> 
                                <div  class="col-md-2">
                                    <div><input type="text"  class=" form-control-sm w3-select"  style="text-align:center;font-weight: bold;background-color:#DFDFE7;"  name="" id="" value="3" required ></input></div>
                                </div> 
                                <div  class="col-md-2">
                                    <div><input type="text"  class="form-control-sm w3-select"  style="text-align:center;font-weight: bold;background-color:#DFDFE7;" name="" id="" value="4" required ></input></div>
                                </div> 
                                <div  class="col-md-2">
                                    <div><input type="text"  class="form-control-sm w3-select"   style="text-align:center;font-weight: bold;background-color:#DFDFE7;" name="" id="" value="5" required ></input></div>
                                </div> 
                                <div  class="col-md-2">
                                    <div><input type="text"  class="form-control-sm w3-select"  style="text-align:center;font-weight: bold;background-color:#DFDFE7;" name="" id="" value="6" required ></input></div>
                                </div>  
                                </div>      
                          <div class="row">   
                              <div class="col-md-2">
                                  <div><input type="date"  class="center  form-control-md w3-select" value=""  name="f_month1" id="f_month1"  required ></input></div>
                              </div>   
                              <div class="col-md-2">
                                  <div><input type="date"  class="center form-control-md w3-select" value=""  name="f_month2" id="f_month2"  required ></input></div>
                              </div> 
                              <div class="col-md-2">
                                  <div><input type="date"  class="center form-control-md w3-select" value=""  name="f_month3" id="f_month3"  required ></input></div>
                              </div> 
                              <div class="col-md-2">
                                  <div><input type="date"  class="center  form-control-md w3-select" value=""  name="f_month4" id="f_month4"  required ></input></div>
                              </div> 
                              <div class="col-md-2">
                                  <div><input type="date"  class="center form-control-md w3-select" value=""  name="f_month5" id="f_month5"  required ></input></div>
                              </div> 
                              <div class="col-md-2">
                                  <div><input type="date"  class="center form-control-md w3-select" value=""  name="f_month6" id="f_month6"  required ></input></div>
                              </div>   
                          </div>
                          <div class="row">   
                              <div class="col-md-2 foo">
                                  <div><input type="text"  class="form-control-sm w3-select"    style="text-align:center;font-weight: bold;background-color:#DFDFE7;" name="" id="" value="7" required ></input></div>
                              </div> 
                              <div class="col-md-2 foo">
                                  <div><input type="text"  class="form-control-sm w3-select"  style="text-align:center;font-weight: bold;background-color:#DFDFE7;" name="" id="" value="8" required ></input></div>
                              </div> 
                              <div class="col-md-2 foo">
                                  <div><input type="text"  class="form-control-sm w3-select" style="text-align:center;font-weight: bold;background-color:#DFDFE7;" name="" id="" value="9" required ></input></div>
                              </div> 
                              <div class="col-md-2 foo">
                                  <div><input type="text"  class="form-control-sm w3-select"   style="text-align:center;font-weight: bold;background-color:#DFDFE7;" name="" id="" value="10" required ></input></div>
                              </div> 
                              <div class="col-md-2 foo">
                                  <div><input type="text"  class="form-control-sm w3-select"   style="text-align:center;font-weight: bold;background-color:#DFDFE7;"  name="" id="" value="11" required ></input></div>
                              </div> 
                              <div class="col-md-2 foo">
                                  <div><input type="text"  class=" form-control-sm w3-select"   style="text-align:center;font-weight: bold;background-color:#DFDFE7;" name="" id="" value="12" required ></input></div>
                              </div>  
                          </div>      
                          <div class="row">   
                              <div class="col-md-2">
                                  <div><input type="date"  class="center form-control-md w3-select" value=""  name="f_month7" id="f_month7"  required ></input></div>
                              </div> 
                              <div class="col-md-2">
                                  <div><input type="date"  class="center  form-control-md w3-select" value=""  name="f_month8" id="f_month8"  required ></input></div>
                              </div> 
                              <div  class="col-md-2">
                                  <div><input type="date"  class="center form-control-md w3-select" value=""  name="f_month9" id="f_month9"  required ></input></div>
                              </div> 
                              <div class="col-md-2">
                                  <div><input type="date"  class="center form-control-md w3-select" value=""  name="f_month10" id="f_month10" required ></input></div>
                              </div> 
                              <div class="col-md-2">
                                  <div><input type="date"  class="center  form-control-md w3-select" value=""  name="f_month11" id="f_month11" required ></input></div>
                              </div> 
                              <div class="col-md-2">
                                  <div><input type="date"  class="center form-control-md w3-select" value=""  name="f_month12" id="f_month12" required ></input></div>
                              </div> 
                          </div>   <br> <!--  -->     
                            <input type="submit" name="submit" class="btn btn-outline-success" id="submit" value="Save">
         
                    </div>   
            <div class="row">  
              <div class="col"> 
                </div> 
           </div> 
              </div>      
            </div> 		
        </form>               
            <div id="myModal2" class="modal fade"  role="dialog">
              <div class="modal-dialog">  
                <div class="modal-content">
                  <div class="modal-header bg-primary">
                    <h4 class="modal-title">January</h4> 
                      </div>
                        <form id="myForm" action="final_january.php" method="POST">  
                        <input type="text" hidden id="project_id"  name="project_id" class="form-control" readonly value="<?php echo isset($project_id) ? $project_id : '' ?>">
                            <div class="modal-body"> 
                              <input type="month" class="form-control" value="<?=date('01')?>" name="schedule_plan" id="schedule_plan"  value="<?php echo $raw['schedule_plan']; ?>" required="required"  style="background-color:white;margin-bottom:5px"></p>
                              <strong>Note</strong> 					
                              <textarea id="description" name="description"  class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary border-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                            </div>
                        </form>	 
                      </div> 
                    </div>
                </div>   </div> 
                    </div>
                </div>  
	</section> 
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>


<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>  
<script src="https://cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>

<!--
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>  
<script src="https://cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>-->

<script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>

<link href="https://nightly.datatables.net/css/jquery.dataTables.css" rel="stylesheet" type="text/css" />
<script src="https://nightly.datatables.net/js/jquery.dataTables.js"></script>

<link href="https://nightly.datatables.net/rowgroup/css/rowGroup.dataTables.css?_=bc3763029fa6dfaf4c947ef25f079107.css" rel="stylesheet" type="text/css" />
<script src="https://nightly.datatables.net/rowgroup/js/dataTables.rowGroup.js?_=bc3763029fa6dfaf4c947ef25f079107"></script>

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


<script>
$('#example').dataTable({
  responsive: true
});
</script>
<script>
$('#project_namex_final').on('change', function(){
  // ambil data dari elemen option yang dipilih
  const project_id = $('#project_namex_final option:selected').data('project_id'); 
   
  
  // tampilkan data ke element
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