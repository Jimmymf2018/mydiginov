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
  max-width: 1250px; 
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
  font-size: 18px; 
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
	border-bottom-color: purple;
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
  color:purple;
}  
.form-control2 label {
	position: absolute;
	top: -25px;
	left: 0;
  color:purple;
}  
.form-control label span {
	display: inline-block;
	font-size: 16px;
	min-width: 5px;
	transition: 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
} 
.label {
  color:purple;
}
  /* H
}ide the checkboxes */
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

$length = 10;    
$code= substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length);  */
?>

<script>
		$(document).ready(function(e) {
			/*$('.selectpicker').selectpicker();
			
			$('body').on('mousemove',function(){
				$('[data-toggle="tooltip"]').tooltip();
			});*/
			
			$("#addmore").on("click",function(){
				$.ajax({
					type:'POST',
					url:'action-form-improvement-plan.php',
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
					url:'action-form-improvement-plan.php',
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
 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<script src="../config/js/jquery.dataTables.min.js"></script>
 <script src="../config/js/dataTables.bootstrap.min.js"></script>		
 <link rel="stylesheet" href="../config/css/dataTables.bootstrap.min.css" />
 <script src="config/js/ajax.js"></script>	
 <link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet">            
 
 <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
 
 <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>
<section>  
<div class="scrollable">
      <div class="row" style="background-color:#D1D1D1;">
          <div class="column side" style="background-color:#D1D1D1;">
            <br/>
            <b><span class="d-flex justify-content-center">Project Execution Plan</span></b> <br/> 
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                    <img  class="element" src="../assets/img/reshot-illustration-startup-meeting-2B4Z5PCXW3.svg" width="206px" height="144px">
                   </a> </center><br/></span>   
                      <?php include 'sidenav.php';?>
                    <br/> 
          </div>  
          <br/>
          <div class="column middle"  style="background-color:#E5E5E5;position:relative;">   
            <?php
                    $i = 1;
                    //$stat = array("Pending","Started","On-Progress","On-Hold","Over Due","Done");
                    $where = "";
                    if($_SESSION['login_inov_jabatan'] == 206){
                        $where = " where manager_id = '{$_SESSION['login_inov_id']}' ";
                    }elseif($_SESSION['login_inov_jabatan'] == 3){
                        $where = " where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_inov_id']}]%' ";
                    } 
                    ?>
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
     <div style="height:500px;max-width:100%;overflow:auto;overflow-x: hidden;"><!-- table table-striped table-bordered table-hover -->
      <div class="col">    
          <div class="row"> 
              <div class="report-container"> <br><div class="table-responsive-md">  
              <div class="col-md-12"> 
                <div class="report-header"> 
                    <h3 class="recent-Articles">PLAN SUBMISSION</h3>  
                </div>  
                  <form id="form"  class="row g-10" action="save_project_plan.php" method="POST"   enctype="multipart/form-data"  >  
                  <input type="text" class="form-control w3-select" hidden id="code" name="code" value="<?php echo $code;?>" readonly>
                  <input type="text" class="form-control w3-select" hidden id="company_id" name="company_id" value="<?php echo $_SESSION['login_inov_company_id'];?>" readonly>
                      
                          <div class="col-md-12"> 
                            <div class="row">   
                                <div class="col-md-3"> 
                                    <div class="form-control2"> 
                                      <input type="text" class="w3-select" placeholder="Project ID" id="project_id" name="project_id" style="font-weight:bold;" disabled>
                                      <label style="color:#0071BC">Project ID</label> 
                                    </div> 
                                </div> 
                                <div class="col-md-9">  
                                    <div class="form-control"> 
                                      <select class="w3-select"" name="project_namex_plan" id="project_namex_plan" required>
                                      <option value=""></option>
                                        <?php
                                            $proj = mysqli_query($conn,"SELECT * FROM project_list WHERE status_project=1 and approve2=1 and  leader='".$_SESSION['login_inov_emp']."'  and company_id='".$_SESSION['login_inov_company_id']."' ORDER BY project_id DESC");
                                            while($pow = mysqli_fetch_array($proj)){
                                            ?>
                                            <option value="<?php echo $pow['project_id'] ?>"><?php echo $pow['project_name']; ?></option>
                                          <?php } ?>
                                      </select>  
                                      <label style="color:#0071BC">Project name</label> 
                                    </div> 
                                </div> 
                            </div>  
                          </div>    
                          <div class="col-md-12"> 
                            <div class="form-control2"> 
                                  <textarea type="text" class="w3-select" col="1" id="desc_plan" name="desc_plan" readonly></textarea>
                                  <label style="color:#0071BC">Problem Statement</label>
                            </div>   
                          </div>  
                          <div class="col-md-12">       
                              <label style="color:#0071BC">Project Y's</label>  
                              <table  id="example2" class="table table-bordered"  width="100%" cellspacing="0" >
                                    <thead style="background-color:#0071BC" >
                                        <tr>
                                          <th width="20%">  
                                            <div >
                                                  <div  style="text-align:center;font-weight: bold;color:white"  value="Xs" disabled>Y's </div>
                                              </div>
                                              </th> 
                                          <th width="5%">  
                                              <div>
                                                  <div   style="text-align:center;font-weight: bold;color:white"  value="Xs" disabled>Unit </div>
                                              </div>
                                              
                                              </th> 
                                          <th  width="5%">  
                                              <div >
                                                  <div style="text-align:center;font-weight: bold;color:white"  value="Xs" disabled>Baseline </div>
                                              </div>
                                              </th> 
                                          <th  width="5%">  
                                              <div >
                                                  <div  style="text-align:center;font-weight: bold;color:white"  value="Xs" disabled>Target </div>
                                              </div>   
                                        </th> 
                                        </tr>
                                    </thead>   
                                    <tbody>   
                                        <tr>
                                        <td align="center" width="20%" style="background-color:#D1EAFC">  
                                                  <input type="text"  class="w3-select form-control-sm"  style="text-align:center;font-weight: bold;background-color:#D1EAFC;" name="p_kpi" id="p_kpi" value=""></input> 
                                        </td> 
                                        <td width="5%">            
                                                  <div><input type="text"  class="w3-select form-control-sm" name="p_unit" id="p_unit" style="text-align:center;" value=""></input></div>
                                        </td> 
                                        <td width="5%">          
                                                    <div><input type="text"  class="w3-select form-control-sm" name="p_baseline" style="text-align:center;" id="p_baseline" value=""></input></div>
                                        </td> 
                                        <td width="5%">                                      
                                                  <div><input type="text"  class="w3-select form-control-sm inDate" name="p_target" style="text-align:center;"  id="p_baseline" value=""></input></div>
                                          </td>
                                        </tr> 
                                    </tbody>   
                              </table>   
                              <br><label style="color:#0071BC">Potential X's & Improvement Plan</label> 
                              <input type="hidden" name="action" value="saveAddMore">
                              <table  id="example" class="table table-bordered" width="100%" cellspacing="0" >
                                <thead  style="background-color:#0071BC">
                                    <tr>
                                      <th width="3%" >  
                                        <div   style="text-align:center;font-weight: bold;color:white;"  value="Xs" disabled>X's</div>
                                      </th> 
                                      <th width="30%">  
                                        <div   style="text-align:center;font-weight:bold;color:white;" value="Problem" disabled>Problem</div>
                                      </th>
                                      <th width="30%">   
                                        <div  style="text-align:center;font-weight: bold;color:white;" value="Improvement Do" disabled>Improvement Plan</div>
                                      </th> 
                                      <th width="3%">   
                                        <div   style="text-align:center;font-weight: bold;color:white;" value="When" disabled>When</div>
                                      </th> 
                                    <!--  <th width="3%">   
                                        <div   style="text-align:center;font-weight: bold;color:white;" value="Act" disabled>Act</div>
                                      </th> -->
                                    </tr>
                                    </thead> 
                                    <tbody id="improve">   
                                        <tr>
                                        <td align="center" class="text-danger"  style="text-align:center;width:5em;background-color:#D1EAFC">  
                                          <input type="text"  class=" w3-select" name="x_no[]"  id="x_no"  style="text-align:center;background-color:#D1EAFC;" value=""></input>
                                        </td> 
                                        <td >  
                                          <input type="text"  class="w3-select" name="x_problem[]" id="x_problem" value=""></input>
                                        </td> 
                                        <td> 
                                            <input type="text"  class="w3-select" name="x_improvement[]" id="x_improvement" value=""></input>
                                        </td> 
                                        <td> 
                                            <input type="date"  class="center w3-select inDate"  name="x_when[]" id="x_when" value=""></input>
                                        </td>  
                                    <!--   <td> 
                                            <input type="date"  class="center w3-select inDate"  name="x_action[]" id="x_action" value=""></input>
                                        </td>  -->
                                        </tr>  
                                    </tbody>  
                                  <tfoot>
                                      <tr>
                                      <td colspan="6">
                                      <a href="javascript:;" class="btn btn-outline-primary" id="addmore"><i class="fa fa-fw fa-plus-circle"></i> Add X's</a>
                                      </td>
                                      </tr>
                                  </tfoot>
                              </table>   
                          </div>    
                          <div class="form-group">
                              <label  style="color:#0071BC">  <br>  Upload Project </label>  
                              <input type="file" id="file-upload" name="uploadedFile" accept='.ppt, .pptx' class="form-control" required >  
                          </div>  
                            <br>      
                          <div class="col-md-12">     
                              <!-- <label  style="color:#0071BC">Update Project Schedule</label> 
                                    <table id="table-fill" class="table table-bordered" width="100%">
                                    <thead  style="background-color:#0071BC">
                                        <tr>
                                          <th>  
                                          <div>
                                              <div><label  style="text-align:center;font-weight: bold;color:#FFFFFF;" value="*" disabled></label></div>
                                          </div>
                                          </th> 
                                          <th> 
                                          <div>
                                          <div   style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>Plan</div>
                                          </div>
                                          </th> 
                                          <th> 
                                          <div>
                                              <div  style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>Do</div>
                                          </div> 
                                          </th> 
                                          <th> 
                                          <div>
                                              <div   style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>Check Action</div>
                                          </div>  
                                          </th> 
                                          <th> 
                                          <div>
                                              <div   style="text-align:center;font-weight: bold;color:#FFFFFF;" value="" disabled>Final</div>
                                          </div>     
                                          </th> 
                                        </tr>
                                    </thead> 
                                    <tbody>   
                                      <tr>     
                                      <td>                                   
                                          <div>
                                              <div><input type="text"  class=" center  w3-select"  value="Plan" disabled></input></div>
                                          </div>  
                                      </td> 
                                      <td>                                       
                                      <div>
                                          <div><input type="text"  class="center  w3-select" name="schedule_plan" id="schedule_plan" value="" disabled></input></div>
                                      </div>  
                                      </td> 
                                        <td>                                       
                                      <div>
                                          <div><input type="text"  class="center w3-select" name="schedule_do" id="schedule_do" value="" disabled></input></div>
                                      </div> 
                                      </td> 
                                        <td>                                        
                                      <div>
                                          <div><input type="text"  class="center  w3-select" name="schedule_action" id="schedule_action" value="" disabled></input></div>
                                      </div>
                                      </td> 
                                        <td>    
                                      <div>
                                          <div><input type="text"  class="center w3-select" name="schedule_final" id="schedule_final" value="" disabled></input></div>
                                      </div>    
                                      </td> 
                                      </tr>
                                      <tr> 
                                      <td>     
                                          <input type="text"  class="center  w3-select"  value="Actual" disabled></input> 
                                      </td> 
                                      <td>         
                                        <input type="date"  class="center w3-select inDate"   min="2021-01-01" max="2030-12-31" name="a_plan" id="a_plan" value="" ></input>  
                                      </td> 
                                      <td>       
                                        <input type="date"  class="center w3-select inDate"  min="2021-01-01" max="2030-12-31" name="a_do" id="a_do" value=""></input> 
                                      </td> 
                                        <td>        
                                          <input type="date"  class="center w3-select inDate"  min="2021-01-01" max="2030-12-31" name="a_check" id="a_check" value="" ></input> 
                                        </td> 
                                        <td>     
                                          <input type="date"  class="center w3-select inDate"  min="2021-01-01" max="2030-12-31" name="a_final" id="a_final" value="" ></input> 
                                        </td>
                                      </tr>
                                    </tbody>
                              </table>      -->
                              
                              <div class="row">  
                                  <div class="col-md-12" >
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
                                                <input type="text"  class="form-control w3-select  form-control-md"  value="" name="schedule_plan" id="schedule_plan"   style="text-align:center;background-color:#FFFFFF"  disabled></input> 
                                            </div>                                        
                                            <div   class="col-md-2 foo">
                                                <input type="text"  class="form-control w3-select  form-control-md"  value="" name="schedule_do" id="schedule_do"    style="text-align:center;background-color:#FFFFFF" disabled></input> 
                                            </div>                                        
                                            <div  class="col-md-2 foo">
                                              <input type="text"  class="form-control w3-select  form-control-sm"  value="" name="schedule_action" id="schedule_action"  style="text-align:center;background-color:#FFFFFF" disabled></input> 
                                            </div>   
                                            <div class="col-md-2 foo">
                                                <input type="text"  class="form-control w3-select  form-control-sm" value=""  name="schedule_final" id="schedule_final"   style="text-align:center;background-color:#FFFFFF" disabled></input> 
                                            </div>    
                                    </div>      
                                    <div class="row">                                       
                                          <button class="btn2 success  col-md-4"    style="text-align:center;font-weight: bold;color:#000000;background-color:#D2E7F1;" disabled>Actual</button>   
                                            <div id="div_4" class="col-md-2">
                                                <input type="date"  class="form-control w3-select " value=""   name="a_plan" id="a_plan" pattern="\d{1,2}/\d{1,2}/\d{4}" style="text-align:center;background-color:#FFFFFF" required></input> 
                                          </div>                                        
                                          <div id="div_4" class="col-md-2">
                                                <input type="text"  class="form-control w3-select " value=""  name="a_do" id="a_do"  style="text-align:center;background-color:#FFFFFF" disabled></input> 
                                          </div>                                        
                                          <div id="div_4" class="col-md-2 foo">
                                                <input type="text"  class="form-control w3-select " value=""  name="a_check" id="a_check"  style="text-align:center;background-color:#FFFFFF" disabled></input> 
                                          </div>    
                                            <div id="div_4" class="col-md-2 foo">
                                                <input type="text"  class="form-control w3-select " value=""  name="a_final" id="a_final"  style="text-align:center;background-color:#FFFFFF" disabled></input> 
                                          </div>      
                                    </div>   
                                  </div>  
                              </div>  <br>
                              <div class="col-md-2"> 
                              <center> 
                                 <button type="submit" name="submit" id="save" value="save" class="btn btn-outline-success border-success"><i class="fa fa-fw fa-save"></i> Save</button>
                                <input type="submit" name="submit" class="btn btn-outline-success border-success"  value="Save" hidden></input> 
                                    <a class="btn btn-outline-secondary border-secondary"  href="./index_team.php?page=project_progress&pages=35">Close</a>
                             </center>
                             </div> 
                          </div>   
                        </div>    
                  </form>  
          <br>
          <div class="modal" class="modal fade" tabindex="-1" id="approve-modal" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
              <div class="modal-content" >
                    <div class="modal-header  w3-teal">
                      <h1 class="modal-title fs-5" id="myModalLabel">Approve Project </h1>
                    </div>
                    <div class="modal-body" style="background-color:#ebf2df;position:relative;">
                        <?php if($_SESSION['login_inov_jabatan']==207){ ?>     
                        <form class="feedback" action="update_approve_plan.php" name="feedback" method="POST"   enctype="multipart/form-data"  >   
                        <?php } else { ?>
                        <form class="feedback" action="update_approve_plan2.php" name="feedback" method="POST"   enctype="multipart/form-data"  >    
                        <?php } ?>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           
                                  <input type="text" hidden name="project_id" class="form-control" readonly value="<?php echo isset($project_id) ? $project_id : '' ?>">
                                  <input type="text" hidden name="management_id" class="form-control" readonly value="<?php echo isset($management_id) ? $management_id : '' ?>">
                                  
                                  <span for="" class="input-group">Project Name </span>
                                  <input type="text" name="teams_name" class="form-control" readonly value="<?php echo isset($project_name) ? $project_name : '' ?>">
                                      
                                  <span for="" class="input-group">Manager Name </span> 
                                  <input type="text" class="form-control" name="management_name" id="management_name" value="<?php echo mb_strtoupper($management_name,'UTF-8'); ?>" required="required" readonly>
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

     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>


<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>  
<script src="https://cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>

<script>
$('input[type=checkbox]').change(function(e){
   if ($('input[type=checkbox]:checked').length > 2) {
        $(this).prop('checked', false)
      //  alert("allowed only 2"); 
            Swal.fire({
              type: 'error',
              title: 'Oops...',
              text: 'Allowed only 2 !', 
            }).then(function() { 
                        window.location.href = './index_team.php?page=project_register&pages=7';
                        });
   }
})
</script>

<script> // Use datepicker on the date inputs
$("input[type=date]").datepicker({
  dateFormat: 'yy-mm-dd',
  onSelect: function(dateText, inst) {
    $(inst).val(dateText); // Write the value in the input
  }
});

// Code below to avoid the classic date-picker
$("input[type=date]").on('click', function() {
  return false;
});
</script>
<script> 
</script>
<script>
    $(document).ready(function(){
        $('#example').DataTable( {
    responsive: true  });
    });
</script>
<script>
    $(document).ready(function(){
        $('#example2').DataTable();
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

<script type="text/javascript">
/**/ new DataTable('#table-fill', {   
    responsive: true, 
    filter: true,
    info: false,
    ordering: false,
    paging: false,
    autoWidth: true ,
    searching: false,
    deferRender: true ,      
    /*aoColumns : [
      { sWidth: '30%' },
      { sWidth: '15%' },
      { sWidth: '5%' },
      { sWidth: '10%' },
      { sWidth: '10%' },
      { sWidth: '10%' },
      { sWidth: '10%' },
      { sWidth: '10%' }
    ],*/
    rowReorder: {
        selector: 'td:nth-child(1)'
    }
});
new $.fn.dataTable.FixedHeader( table );
    </script>  
<script type="text/javascript"> 
  /*  
    $(document).ready(function(){
    $('#teams_id').change(function(){
        var teams_id = $(this).val();
        $.ajax({
            method: 'POST',
            url: "select_teams.php",
            data: {
                'teams_id' : teams_id
            },
            dataType:'json',
            success: callback = function(data, textStatus, xhr)
            {
                $('#facilitator_id').val(data.facilitator_id);
            }
        });

    });
});*/
</script>

<script>
/*$(document).ready(function(){
   $('#teams_id').change(function(){
   var teams_id = $(this).val();
   var data_String;
    data_String = 'teams_id='+teams_id;
    $.post('select_teams.php',data_String,function(data){
          var data= jQuery.parseJSON(data);
           $('#facilitator_id').val(data.facilitator_id)
       });
   });
 });*/
</script>
<script>
$('.selectmenu').change(function () {
    $('.foo').hide();
    $('#div_' + this.value).css('display', 'table-row');
})
</script>
<script>
    $(document).ready(function() {
    $('.teams_member').select2();
});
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

<script>  
</script> 
<script> 
$(window).scroll(function (event) {
    var windowTop = $(this).scrollTop();        
    if (windowTop >= $("#footer").offset().top) {
        $("div#sometimesfixed").addClass("fixed");
    } else {
        $("div#sometimesfixed").removeClass("fixed");
    }
});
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