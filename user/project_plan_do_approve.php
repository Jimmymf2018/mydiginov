<?php 
include 'db_connect.php' ;
 $pages=35; ?>    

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
  float:left;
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
 <link rel="stylesheet" href="../config/css/dataTables.bootstrap.min.css" />
 <script src="config/js/ajax.js"></script>	
 <link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet">            
 

 <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>
<section style="padding-bottom: 160px; width: auto; margin: 0 auto;"> 
<div class="scrollable">
      <div class="row" style="background-color:#ebfff0;">
          <div class="col1" style="background-color:#D1D1D1;">
            <br>
            <b><span class="d-flex justify-content-center">Project Execution Plan</span></b> <br> 
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                    <img  class="element" src="../assets/img/reshot-illustration-startup-meeting-2B4Z5PCXW3.svg" width="206px" height="244px">
                   </a> </center><br></span>  
                      <div class="sidenav">
                        <button class="dropdown-btn">
                        <span class="d-flex"><a href="#"  id="navbarDropdown" class="nav-link dropdown-toggle d-flex"  style="text-decoration:none">
                              <span class="ms-1 d-none d-sm-inline">  <svg xmlns="#" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                              <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                              </svg>&nbsp; Project Execution<i class="fa fa-caret-down"></i></a></span></button>

                            <div class="dropdown-container"> 
                              <button class="dropdown-btn">
                              <span class="d-flex"> <a href="#"  id="navbarDropdown" class="nav-link dropdown-toggle d-flex"  style="text-decoration:none">
                               <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-justify" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M2 12.5a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5m0-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5m0-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5m0-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5"/>
                              </svg>&nbsp;Project Submission<i class="fa fa-caret-down"></i></a></span></button>
                              
                              <div class="dropdown-container">
                                  <a href="./index_team.php?page=project_plan_sub&id=<?php echo$_SESSION['login_id']; ?>&pages=35" class="d-flex"  style="text-decoration:none">
                                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-square" viewBox="0 0 16 16">
                                    <path d="M3 14.5A1.5 1.5 0 0 1 1.5 13V3A1.5 1.5 0 0 1 3 1.5h8a.5.5 0 0 1 0 1H3a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5V8a.5.5 0 0 1 1 0v5a1.5 1.5 0 0 1-1.5 1.5z"/>
                                    <path d="m8.354 10.354 7-7a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0"/>
                                  </svg>&nbsp;<span class="d-flex"> Plan Submission </span>
                                  </a>
                                  <a href="./index_team.php?page=project_do_sub&id=<?php echo$_SESSION['login_id']; ?>&pages=35" class="d-flex"  style="text-decoration:none">
                                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-square" viewBox="0 0 16 16">
                                    <path d="M3 14.5A1.5 1.5 0 0 1 1.5 13V3A1.5 1.5 0 0 1 3 1.5h8a.5.5 0 0 1 0 1H3a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5V8a.5.5 0 0 1 1 0v5a1.5 1.5 0 0 1-1.5 1.5z"/>
                                    <path d="m8.354 10.354 7-7a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0"/>
                                  </svg>&nbsp;<span class="d-flex"> Do Submission </span>
                                  </a>
                                  <a href="./index_team.php?page=project_checkaction_sub&pages=35" class="d-flex"  style="text-decoration:none">
                                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-square" viewBox="0 0 16 16">
                                    <path d="M3 14.5A1.5 1.5 0 0 1 1.5 13V3A1.5 1.5 0 0 1 3 1.5h8a.5.5 0 0 1 0 1H3a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5V8a.5.5 0 0 1 1 0v5a1.5 1.5 0 0 1-1.5 1.5z"/>
                                    <path d="m8.354 10.354 7-7a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0"/>
                                  </svg>&nbsp;<span class="d-flex"> Check Action Submission </span>
                                  </a>
                                  <a href="#" class="d-flex"  style="text-decoration:none">
                                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-square" viewBox="0 0 16 16">
                                    <path d="M3 14.5A1.5 1.5 0 0 1 1.5 13V3A1.5 1.5 0 0 1 3 1.5h8a.5.5 0 0 1 0 1H3a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5V8a.5.5 0 0 1 1 0v5a1.5 1.5 0 0 1-1.5 1.5z"/>
                                    <path d="m8.354 10.354 7-7a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0"/>
                                  </svg>&nbsp;<span class="d-flex"> Final Report Submission </span>
                                  </a>
                                  <a href="#" class="d-flex"  style="text-decoration:none">
                                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-square" viewBox="0 0 16 16">
                                    <path d="M3 14.5A1.5 1.5 0 0 1 1.5 13V3A1.5 1.5 0 0 1 3 1.5h8a.5.5 0 0 1 0 1H3a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5V8a.5.5 0 0 1 1 0v5a1.5 1.5 0 0 1-1.5 1.5z"/>
                                    <path d="m8.354 10.354 7-7a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0"/>
                                  </svg>&nbsp;<span class="d-flex"> Y-Monitoring </span>
                                  </a>
                               </div>   
                            </div>  

                            <button class="dropdown-btn">
                                <a href="#"  id="navbarDropdown" class="nav-link dropdown-toggle d-flex"  style="text-decoration:none">
                                <span class="ms-1 d-none d-sm-inline">  <svg xmlns="#" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                </svg></span>&nbsp;<span class="d-flex"> Project Status </span>
                                </a><i class="fa fa-caret-down"></i></button>
                                <div class="dropdown-container">
                                <a href="#" class="d-flex justify-content-center"  style="text-decoration:none">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-square" viewBox="0 0 16 16">
                                  <path d="M3 14.5A1.5 1.5 0 0 1 1.5 13V3A1.5 1.5 0 0 1 3 1.5h8a.5.5 0 0 1 0 1H3a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5V8a.5.5 0 0 1 1 0v5a1.5 1.5 0 0 1-1.5 1.5z"/>
                                  <path d="m8.354 10.354 7-7a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0"/>
                                </svg>&nbsp;<span class="d-flex"> Project Progress List </span>
                                </a>
                            </div>  
                            
                            <button class="dropdown-btn">
                                <a href="#"  id="navbarDropdown" class="nav-link dropdown-toggle d-flex"  style="text-decoration:none">
                                <span class="ms-1 d-none d-sm-inline">  <svg xmlns="#" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                </svg></span>&nbsp;<span class="d-flex"> Finish Project</span>
                                </a><i class="fa fa-caret-down"></i></button>
                                <div class="dropdown-container">
                                  <a href="#" class="d-flex justify-content-center"  style="text-decoration:none">
                                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-square" viewBox="0 0 16 16">
                                    <path d="M3 14.5A1.5 1.5 0 0 1 1.5 13V3A1.5 1.5 0 0 1 3 1.5h8a.5.5 0 0 1 0 1H3a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5V8a.5.5 0 0 1 1 0v5a1.5 1.5 0 0 1-1.5 1.5z"/>
                                    <path d="m8.354 10.354 7-7a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0"/>
                                  </svg>&nbsp;<span class="d-flex"> Finish Project List </span>
                                  </a>
                                </div>  

                            <button class="dropdown-btn">
                                <a href="#"  id="navbarDropdown" class="nav-link dropdown-toggle d-flex"  style="text-decoration:none">
                                <span class="ms-1 d-none d-sm-inline">  <svg xmlns="#" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                </svg></span>&nbsp;<span class="d-flex"> Follow Up Management</span>
                                </a><i class="fa fa-caret-down"></i></button>
                                <div class="dropdown-container">
                                    <a href="#" class="d-flex"  style="text-decoration:none">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-square" viewBox="0 0 16 16">
                                      <path d="M3 14.5A1.5 1.5 0 0 1 1.5 13V3A1.5 1.5 0 0 1 3 1.5h8a.5.5 0 0 1 0 1H3a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5V8a.5.5 0 0 1 1 0v5a1.5 1.5 0 0 1-1.5 1.5z"/>
                                      <path d="m8.354 10.354 7-7a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0"/>
                                    </svg>&nbsp;<span class="d-flex"> Y-Monitoring </span>
                                    </a>
                                </div>  

                            <button class="dropdown-btn">
                                  <a href="#"  id="navbarDropdown" class="nav-link dropdown-toggle d-flex"  style="text-decoration:none">
                                  <span class="ms-1 d-none d-sm-inline">  <svg xmlns="#" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                                  <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                  </svg></span>&nbsp;<span class="d-flex"> Drop Status</span>
                                  </a><i class="fa fa-caret-down"></i></button>
                                  <div class="dropdown-container">
                                      <a href="#" class="d-flex"  style="text-decoration:none">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-square" viewBox="0 0 16 16">
                                        <path d="M3 14.5A1.5 1.5 0 0 1 1.5 13V3A1.5 1.5 0 0 1 3 1.5h8a.5.5 0 0 1 0 1H3a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5V8a.5.5 0 0 1 1 0v5a1.5 1.5 0 0 1-1.5 1.5z"/>
                                        <path d="m8.354 10.354 7-7a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0"/>
                                      </svg>&nbsp;<span class="d-flex"> Project Drop List</span>
                                      </a>
                                 </div>  
                          </div>
                    <br>
          
                  
          </div>  
          <br>
          <div class="col2"  style="background-color:#E5E5E5;position:relative;">   
            <?php
                    $i = 1;
                    //$stat = array("Pending","Started","On-Progress","On-Hold","Over Due","Done");
                    $where = "";
                    if($_SESSION['login_jabatan'] == 206){
                        $where = " where manager_id = '{$_SESSION['login_id']}' ";
                    }elseif($_SESSION['login_jabatan'] == 3){
                        $where = " where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
                    } 
                    ?>
    
        <div class="slideshow-container "> 
          <div class="mySlides"> 
            <div class="col width-8 container-padding">  
              <div class="row"> 
                      <div class="col">  
                          <legend><h6><p style="color:green"><b>DO SUBMISSION</b></p></h6></legend>
                      </div> 
                   <form id="form"  class="row g-10" action="save_project_plan.php" method="POST"   enctype="multipart/form-data"  >  
                   <input type="text" class="form-control" hidden id="company_id" name="company_id" value="<?php echo $_SESSION['login_company_id'];?>" readonly>
                   <?php   
                               	 $qry = "SELECT  *  FROM  project_do a 
                                         LEFT JOIN project_list b ON a.project_id=b.project_id    
                                         WHERE a.approve_do=0 and a.status_do =1"; 
                                 $rs = $conn->query($qry); 
                                 while($row = $rs->fetch_array(MYSQLI_ASSOC)):   
                                   $project_id= $row['project_id'];              
                                   $teams_id= $row['teams_id'];                 
                                   $project_name= $row['project_name'];             
                                   $management_id= $row['manager_id'];                     
                      ?>
                    <div class="row forTop">  
                      <div class="col-md-12"> 
                        <div class="row">   
                              <div class="col-md-3"> 
                                  <div class="inputText">Project ID</div>
                                  <input type="text" class="form-control" placeholder="Project ID" id="project_id" name="project_id"  value="<?php echo $row['project_id'];?>" style="text-align:center;font-weight: bold;background-color:#D1EAFC;" disabled>
                                  </div> 
                              <div class="col-md-9"> 
                                  <div class="inputText">Project name</div> 
                                   <!-- <select class="form-control  form-select-solid" name="project_name" id="project_name" required onChange="document.getElementById('selectedValue').innerHTML = this.value;">>
                                    <option value=""></option>
                                      <?php
                                          $proj = mysqli_query($conn,"select * from project_list");
                                          while($pow = mysqli_fetch_array($proj)){
                                          ?>
                                          <option value="<?php echo $pow['project_id'] ?>"><?php echo $pow['project_name']; ?></option>
                                       <?php } ?>
                                    </select>  -->
                                    <select class="form-control w3-select w3-border select2"  data-placeholder="Select an Department"
                                                name="project_name" id="project_name" disabled>
                                                <option></option>
                                                <?php 
                                                    $teams = $conn->query("SELECT * FROM project_list");
                                                    while($r1w= $teams->fetch_assoc()):
                                                    ?>
                                                <option
                                                    class="teams<?php echo $r1w['project_id'] ?>"
                                                    role="<?php echo $r1w['project_id']; ?>"
                                                    value="<?php echo $r1w['project_id'] ?>"
                                                    <?php echo isset($project_id) && in_array($r1w['project_id'],explode(',',$project_id)) ? "selected" : '' ?>>
                                                    <?php echo ucwords($r1w['project_name']) ?>
                                                </option>
                                                <?php endwhile; ?>
                                            </select>
                                </div> 
                          </div> 
                      </div> 
                      
                    
                      <div class="col-md-12">   
                        <div class="row">
                          <div class="col-md-6">
                            <div class="inputText">Problem Statement</div>
                            <textarea type="text" class="w3-input w3-border-0" col="4" id="desc_plan" name="desc_plan" value="<?php echo $row['desc_do'];?>" placeholder="Problem Statement" readonly><?php echo $row['desc_plan'];?></textarea>
                          </div>  
                          <div class="col-md-6">Project Target
                              <div class="row g-2">
                                <div class="col-3  col-sm-3">
                                  <div class="p-2 border forTop">
                                    <div class="inputText">KPI</div>
                                    <input type="text" class="form-control" name="p_kpi" id="p_kpi" value="<?php echo $row['d_kpi'];?>" required="required"  style="background-color:white;margin-bottom:5px">
                                  </div>
                                </div>  
                                <div class="col-2  col-sm-3">
                                  <div class="p-2 border forTop">
                                    <div class="inputText">Unit</div>
                                    <input type="text" class="form-control" name="p_unit" id="p_unit" value="<?php echo $row['d_unit'];?>" required="required"  style="background-color:white;margin-bottom:5px">
                                  </div>
                                </div>  
                                <div class="col-2  col-sm-3">
                                  <div class="p-2 border forTop">
                                    <div class="inputText">Baseline</div>
                                    <input type="text" class="form-control" name="p_baseline" id="p_baseline" value="<?php echo $row['d_baseline'];?>" required="required"  style="background-color:white;margin-bottom:5px">
                                  </div>
                                </div>  
                                <div class="col-2  col-sm-3">
                                    <div class="p-2 border forTop">
                                      <div class="inputText">Target</div>
                                      <input type="text" class="form-control" name="p_target" id="p_target" value="<?php echo $row['d_target'];?>" required="required"  style="background-color:white;margin-bottom:5px">
                                    </div>
                                </div>  
                              </div>  
                          </div>  
                        </div>  
                        <div class="col-md-12 forTop">       
                            <div class="inputText">Project Y's</div> 
                            <input type="text" class="form-control is-valid" name="project_y" id="project_y" value="<?php echo $row['project_y'];?>" required="required"  style="background-color:white;margin-bottom:5px">
                                  Potential X's & Improvement Plan
                            <div class="row">
                                <div id="div_1" class="col-md-1 foo">
                                      <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Xs" disabled></input></div>
                                  </div>
                                  <div id="div_2" class="col-md-4 foo">
                                      <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Problem" disabled></input></div>
                                  </div>
                                  <div id="div_3" class="col-md-5 foo">
                                      <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="Improvement Plan" disabled></input></div>
                                  </div>
                                  <div id="div_4" class="col-md-2 foo">
                                      <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#CCCCCD;" value="When" disabled></input></div>
                                  </div>     
                            </div>  
                            <div class="row">                                       
                                  <div id="div_4" class="col-md-1 foo">
                                      <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#D1EAFC;" value="X1" disabled></input></div>
                                  </div>                                        
                                  <div id="div_4" class="col-md-4 foo">
                                      <div><input type="text"  class="form-control form-control-sm" value="<?php echo $row['x1_problem'];?>"  name="x1_problem" id="x1_problem" value=""></input></div>
                                  </div>                                        
                                  <div id="div_4" class="col-md-5 foo">
                                      <div><input type="text"  class="form-control form-control-sm" value="<?php echo $row['x1_improvement'];?>"  name="x1_improvement" id="x1_improvement" value=""></input></div>
                                  </div>                                        
                                  <div id="div_4" class="col-md-2 foo">
                                      <div><input type="text"  class="form-control form-control-sm" value="<?php echo $row['x1_when'];?>"  name="x1_when" id="x1_when" value=""></input></div>
                                  </div>      
                            </div>     
                            <div class="row">                                       
                                  <div id="div_4" class="col-md-1 foo">
                                      <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#D1EAFC;" value="X2" disabled></input></div>
                                  </div>                                        
                                  <div id="div_4" class="col-md-4 foo">
                                      <div><input type="text"  class="form-control form-control-sm" value="<?php echo $row['x2_problem'];?>" name="x2_problem" id="x2_problem" value=""></input></div>
                                  </div>                                        
                                  <div id="div_4" class="col-md-5 foo">
                                      <div><input type="text"  class="form-control form-control-sm" value="<?php echo $row['x2_improvement'];?>" name="x2_improvement" id="x2_improvement" value=""></input></div>
                                  </div>                                        
                                  <div id="div_4" class="col-md-2 foo">
                                      <div><input type="text"  class="form-control form-control-sm" value="<?php echo $row['x2_when'];?>" name="x2_when" id="x2_when" value=""></input></div>
                                  </div>
                            </div>     
                            <div class="row">                                       
                                  <div id="div_4" class="col-md-1 foo">
                                      <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#D1EAFC;" value="X3" disabled></input></div>
                                  </div>                                        
                                  <div id="div_4" class="col-md-4 foo">
                                      <div><input type="text"  class="form-control form-control-sm" value="<?php echo $row['x3_problem'];?>" name="x3_problem" id="x3_problem" value=""></input></div>
                                  </div>                                        
                                  <div id="div_4" class="col-md-5 foo">
                                      <div><input type="text"  class="form-control form-control-sm" value="<?php echo $row['x3_improvement'];?>" name="x3_improvement" id="x3_improvement" value=""></input></div>
                                  </div>                                        
                                  <div id="div_4" class="col-md-2 foo">
                                      <div><input type="text"  class="form-control form-control-sm" value="<?php echo $row['x3_when'];?>" name="x3_when" id="x3_when" value=""></input></div>
                                  </div>
                            </div>     
                            <div class="row">                                       
                                  <div id="div_4" class="col-md-1 foo">
                                      <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#D1EAFC;" value="X4" disabled></input></div>
                                  </div>                                        
                                  <div id="div_4" class="col-md-4 foo">
                                      <div><input type="text"  class="form-control form-control-sm"  value="<?php echo $row['x4_problem'];?>" name="x4_problem" id="x4_problem" value=""></input></div>
                                  </div>                                        
                                  <div id="div_4" class="col-md-5 foo">
                                      <div><input type="text"  class="form-control form-control-sm"  value="<?php echo $row['x4_improvement'];?>" name="x4_improvement" id="x4_improvement" value=""></input></div>
                                  </div>                                        
                                  <div id="div_4" class="col-md-2 foo">
                                      <div><input type="text"  class="form-control form-control-sm"  value="<?php echo $row['x4_when'];?>" name="x4_when" id="x4_when" value=""></input></div>
                                  </div>
                            </div>     
                            <div class="row">                                       
                                  <div id="div_4" class="col-md-1 foo">
                                      <div><input type="text"  class="form-control form-control-sm"  style="text-align:center;font-weight: bold;background-color:#D1EAFC;" value="X5" disabled></input></div>
                                  </div>                                        
                                  <div id="div_4" class="col-md-4 foo">
                                      <div><input type="text"  class="form-control form-control-sm" value="<?php echo $row['x5_problem'];?>" name="x5_problem" id="x5_problem" value=""></input></div>
                                  </div>                                        
                                  <div id="div_4" class="col-md-5 foo">
                                      <div><input type="text"  class="form-control form-control-sm" value="<?php echo $row['x5_improvement'];?>" name="x5_improvement" id="x5_improvement" value=""></input></div>
                                  </div>                                        
                                  <div id="div_4" class="col-md-2 foo">
                                      <div><input type="text"  class="form-control form-control-sm" value="<?php echo $row['x5_when'];?>" name="x5_when" id="x5_when" value=""></input></div>
                                  </div>  
                            </div>     
                        </div>  
                      </div>  
                        <div class="row">  
                            <div class="col-md-8">Update Project Schedule
                              <div class="row"> 
                                    <div id="div_1" class="col-md-2 foo">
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
                                    <div id="div_4" class="col-md-2 foo">
                                        <div><input type="text"  class="form-control form-control-sm" style="background-color:#D1EAFC" value="Plan" disabled></input></div>
                                    </div>                                        
                                    <div id="div_4" class="col-md-2 foo">
                                        <div><input type="text"  class="form-control form-control-sm"  value="<?php echo $row['d_plan'];?>" name="p_plan" id="p_plan"  value=""></input></div>
                                    </div>                                        
                                    <div id="div_4" class="col-md-2 foo">
                                        <div><input type="text"  class="form-control form-control-sm"  value="<?php echo $row['d_do'];?>" name="p_do" id="p_do" value=""></input></div>
                                    </div>                                        
                                    <div id="div_4" class="col-md-2 foo">
                                        <div><input type="text"  class="form-control form-control-sm"  value="<?php echo $row['d_check'];?>" name="p_check" id="p_check" value=""></input></div>
                                    </div>   
                                    <div id="div_4" class="col-md-2 foo">
                                        <div><input type="text"  class="form-control form-control-sm" value="<?php echo $row['d_final'];?>"  name="p_final" id="p_final" value=""></input></div>
                                    </div>    
                              </div>     
                              <div class="row">                                       
                                    <div id="div_4" class="col-md-2 foo">
                                        <div><input type="text"  class="form-control form-control-sm" style="background-color:#D1EAFC" value="Actual" disabled></input></div>
                                    </div>                                        
                                    <div id="div_4" class="col-md-2 foo">
                                        <div><input type="text"  class="form-control form-control-sm"  value="<?php echo $row['a_plan'];?>"  name="a_plan" id="a_plan"  value=""></input></div>
                                    </div>                                        
                                    <div id="div_4" class="col-md-2 foo">
                                        <div><input type="text"  class="form-control form-control-sm" value="<?php echo $row['a_do'];?>"  name="a_do" id="a_do" value=""></input></div>
                                    </div>                                        
                                    <div id="div_4" class="col-md-2 foo">
                                        <div><input type="text"  class="form-control form-control-sm" value="<?php echo $row['a_check'];?>"  name="a_check" id="a_check" value=""></input></div>
                                    </div>   
                                    <div id="div_4" class="col-md-2 foo">
                                        <div><input type="text"  class="form-control form-control-sm" value="<?php echo $row['a_final'];?>"  name="a_final" id="a_final" value=""></input></div>
                                    </div>  
                              </div>     
                            </div>  
                             <div class="col-md-4">
                              <br>
                             <!--   <input type="submit" name="submit" class="btn btn-outline-success border-success"  value="Save"></input>
                                
                                <input type="submit" name="submit" class="btn btn-outline-warning border-warning"  value="Edit"></input>
                                
                                <input type="submit" name="submit" class="btn btn-outline-danger border-danger"  value="Register"></input>-->
                                <input type="button"  class="btn btn-outline-success border-success" data-bs-toggle="modal" data-bs-target="#approve-modal"   value="Approve"></input> 
                              </div> 
                        </div>  
                    </div>  
                 </div>    
               </div>      
              </div>   
            </form>  
      </div>  
      <br>
      <div class="modal" class="modal fade" tabindex="-1" id="approve-modal" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" >
      <div class="modal-header  w3-teal">
        <h1 class="modal-title fs-5" id="myModalLabel">Approve Project </h1>
      </div>
        <div class="modal-body" style="background-color:#ebf2df;position:relative;">
              <?php if($_SESSION['login_jabatan']==206){ ?>     
               <form class="feedback" action="update_approve_plan.php" name="feedback" method="POST"   enctype="multipart/form-data"  >   
              <?php } else { ?>
               <form class="feedback" action="update_approve_plan2.php" name="feedback" method="POST"   enctype="multipart/form-data"  >    
              <?php } ?>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           
                         <input type="text" hidden name="project_id" class="form-control" readonly value="<?php echo isset($project_id) ? $project_id : '' ?>">
                        
                        <span for="" class="input-group">Project Name </span>
                        <input type="text" name="teams_name" class="form-control" readonly value="<?php echo isset($project_name) ? $project_name : '' ?>">
                            
                        <span for="" class="input-group">Manager Name </span> 
                         <?php $qry1 = $conn->query("SELECT *  FROM employee a LEFT JOIN team_list b ON a.employee_id=b.management_id WHERE b.teams_id='$teams_id'"); 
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

<script> 
$('#project_name').change(function() {
    window.location = "./index_team.php?page=project_plan_sub_edit2&projects=" + $(this).val();
});
</script>
<script> 
</script>
<script>
    $(document).ready(function(){
        $('#example').DataTable();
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
var now = new Date();
var y = now.getFullYear();
var m = now.getMonth() + 1;
var d = now.getDate();
 
m = m < 10 ? "0" + m : m;
d = d < 10 ? "0" + d : d;
 
document.querySelector("input[type=date]").value = y + "-" + m + "-" + d;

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