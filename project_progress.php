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

 @media screen and (max-width: 600px) {
  /*.column,.col1,.col2,.col3 {
    width: 100%;
    height: 80%;
  }
   */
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
    .grid_imaget {
    min-width:100%;
    height:90%;
    object-fit:cover;
    transition:0.5s ease-in;
    margin-top:40px; 
    margin-right:20px; 
    left:20px;
    top: -Xpx;
    z-index: 99;
    }  
 
    .container-madding { 
     padding: 1em 1%;
     margin-top:-65px;
    transition:0.5s ease-in;
    }
    .column.side, .column.middle {
        width: 100%;
        height: 90%;
    } 
    .column.middle {
        width: 100%;
        height: 100%;
    }    

}
 
 @media screen and (max-width: 768px) {
 /* .column,.col1,.col2,.col3   {
    width: 100%;
    height: 80%;
  }
*/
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
    .grid_imaget {
    min-width:100%;
    height:90%;
    object-fit:cover;
    transition:0.5s ease-in;
    margin-top:40px; 
    margin-right:20px; 
    left:20px;
    top: -Xpx;
    z-index: 99;
    }  
  .column.side, .column.middle {
    width: 100%;
    height: 100%; 
   transition:0.5s ease-in;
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
<style>
#overlay {
  position: fixed;
  display: none;
  width: 100%;
  height: 100%;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0,0,0,0.5);
  z-index: 2;
  cursor: pointer;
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
  border-left: 5px solid #0071BC; 
  background-color: var(--Border-color); 
  color: white; 
  cursor: pointer; 
} 
.option1:hover { 
  border-left: 5px solid #0071BC; 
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
   margin-left: 10px;  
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
  justify-content: space-between; 
  padding: 20px 20px 10px 20px; 
  border-bottom: 2px solid #0071BC; 
} 
  
.recent-Articles { 
  font-size: 30px; 
  font-weight: 600; 
  color: #0071BC; 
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

.dataTables_filter {margin-bottom: 10px;}
.table-fill {
  background: #0071BC;
  border-radius:3px;
  border-collapse: collapse;
  border: 1px solid #FFFFFF;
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
 
th {
  color:#D5DDE5;;
  background:#0071BC;
  border-bottom:4px solid #FFFFFF;
  border-right: 1px solid #FFFFFF;
  font-size:16px;
  font-weight: 600;
  padding:24px;
  text-align:left;
  text-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
  vertical-align:middle;
}
table.dataTable thead {background-color:#0071BC}
th:first-child {
  border-top-left-radius:3px;
}
 
th:last-child {
  border-top-right-radius:3px;
  border-right:none;
}
  
tr {
  border-top: 1px solid #C1C3D1;
  border-bottom: 1px solid #FFFFFF;
  color:#666B85;
  font-size:16px;
  font-weight:normal;
  text-shadow: 0 1px 1px rgba(256, 256, 256, 0.1);
}
 
tr:hover td {
  background:#4E5066;
  color:#FFFFFF;
  border-top: 1px solid #22262e;
}
 
tr:first-child {
  border-top:none;
}

tr:last-child {
  border-bottom:none;
}
 
tr:nth-child(odd) td {
  background:#EBEBEB;
}
 
tr:nth-child(odd):hover td {
  background:#4E5066;
}

tr:last-child td:first-child {
  border-bottom-left-radius:3px;
    width: 1%;
    white-space: nowrap;
}
 
tr:last-child td:last-child {
  border-bottom-right-radius:3px;
    width: 1%;
    white-space: nowrap;
}
 
td {
  background:#FFFFFF;
  padding:20px;
  text-align:left;
  vertical-align:middle;
  font-weight:300;
  font-size:14px;
  text-shadow: -1px -1px 1px rgba(0, 0, 0, 0.1);
  border-right: 1px solid #C1C3D1;
}

td:last-child {
  border-right: 0px;
}

th.text-left {
  text-align: left;
}

th.text-center {
  text-align: center;
}

th.text-right {
  text-align: right;
}

td.text-left {
  text-align: left;
}

td.text-center {
  text-align: center;
}

td.text-right {
  text-align: right;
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
<!--
 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<script src="config/js/jquery.dataTables.min.js"></script>
 <script src="config/js/dataTables.bootstrap.min.js"></script>		
 <link rel="stylesheet" href="config/css/dataTables.bootstrap.min.css" />
 <script src="config/js/ajax.js"></script>	
 <link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet">            
-->
<style> 
  table tfoot th { background: #c1eea8ff !important; color: #3173AD; font-size:16pt; }
</style>
 
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<script src="config/js/jquery.dataTables.min.js"></script>
 <script src="config/js/dataTables.bootstrap.min.js"></script>		
 <link rel="stylesheet" href="config/css/dataTables.bootstrap.min.css" />
 <script src="config/js/ajax.js"></script>	  
 <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css" rel="stylesheet"> 

 <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
 <link rel="stylesheet" href="https://cdn.datatables.net/rowgroup/1.4.1/css/rowGroup.dataTables.min.css"> 
 <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
 <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>
<section>  
    <div  class="scrollable"  style="height:550px;max-width:100%;overflow:auto;overflow-x: hidden;" >
      <div class="row" style="background-color:#D1D1D1;">
          <div class="column side" style="background-color:#D1D1D1;">
            <br>
            <b><span class="d-flex justify-content-center">Project Execution Plan</span></b> <br> 
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                    <img  class="element" src="assets/img/reshot-illustration-startup-meeting-2B4Z5PCXW3.svg" width="206px" height="244px">
                   </center></span>  
                  <?php if($_SESSION['login_inov_jabatan']<>'209' && $_SESSION['login_inov_jabatan']<>'306'){?>
                  <?php include 'sidenav.php';?> 
                  <?php }else{?> 
                  <?php include 'sidenavno.php';?>  
                    <?php } ?>
          </div>         
  <div class="column middle"  style="background-color:#E5E5E5;position:relative;">    
  <div class="col">  
              <!--  <div class="row">
                    <div class="col-sm-6">
                        <h6><p style="color:green"><b>&nbsp;&nbsp;PROJECT PROGRESS</b></p></h6>
                    </div>
                    </div>  
                </div>  -->
           
<form method="post">
            <div class="report-container"> 
                <div class="report-header"> 
                    <h5 class="recent-Articles">PROJECT PROGRESS</h5>  
                </div>  <br> 
                <div class="row mb-3">
                  Year's :  <div class="col-sm-2">
                          <select  class="form-control col-sm-3 col-form-label" id="myDropDown"   name="myDropDown" >
                            <option value='<?php echo $tgl;?>' selected>-</option>
                            <option value='2024'>2024</option>
                            <option value='2025'>2025</option>
                            <option value='2026'>2026</option>
                            <option value='2027'>2027</option>
                          </select>
                          </div>
                          <div class="col-sm-2">
                          <button class="btn btn-primary btn-xl js-scroll-trigger" type="submit" name="but_search"  style="background-color:#0071BC">Show</button>   
                    </div> 
                  </div>
        <div style="height:450px;max-width:100%;overflow:auto;overflow-x: hidden;">
                   <table id="table-fill" class="table table-condensed table-bordered neutralize"  width="100%" >
                    <thead  style="background-color:#0071BC">
                        <tr>  
                            <th style="text-align:center;">No</th> 
                            <th style="text-align:center;">Company</th> 
                            <th style="text-align:center;">Register Project</th>  
                            <th style="text-align:center;">Plan</th>  
                            <th style="text-align:center;">Do</th>
                            <th style="text-align:center;">Check & Action</th>
                            <th style="text-align:center;width:30px">Final</th>  
                        </tr>
                    </thead>  
                    <tbody  class="table-hover">
                       <?php
                      
                    if( isset($_POST['myDropDown'])){    
                      $date2 =  $_POST['myDropDown'];    
                       $i=1;
                           $company=$_SESSION['login_inov_company_id'];
                            $employee=$_SESSION['login_inov_emp'];
 
                            $comp = $conn->query("SELECT company_id FROM company");
                            while($rcw= $comp->fetch_assoc()):  
                              $company=$rcw['company_id'];
                              $data = array(); 
                                foreach($rcw as $key=>$un){   
                            $qry = $conn->query("SELECT f.company_sub_name,a.company_id,count(a.project_id) as tot1 ,count(b.project_id) as tot2, count(c.project_id) as tot3, count(d.project_id) as tot4 , count(e.project_id) as tot5 
                                                FROM project_list a 
                                                LEFT JOIN project_plan b ON a.project_id=b.project_id
                                                LEFT JOIN project_do c ON a.project_id=c.project_id
                                                LEFT JOIN project_check d ON a.project_id=d.project_id
                                                LEFT JOIN project_final e ON a.project_id=e.project_id
                                                LEFT JOIN company f ON a.company_id=f.company_id 
                                                WHERE a.company_id ='".$rcw[$key]."' and YEAR(a.date_created)='$date2'");
                                                while($row= $qry->fetch_assoc()):  
                                                //  $company_sub_name=$row['company_sub_name'];
                                                  $tot1a=$row['tot1']; 
                                                  $tot2=$row['tot2']; 
                                                  $tot3=$row['tot3']; 
                                                  $tot4=$row['tot4']; 
                                                  $tot5=$row['tot5']; 
                                                  $tot1= isset($tot1) ? $tot1 : 0; 
                                               //   $company_sub_name= isset($company_sub_name) ? $company_sub_name : 'po'; 
                                              /*  */ 
                                                    
                          ?>   
                             <?php 
                            $qry2 = $conn->query("SELECT  e.company_id,e.company_sub_name FROM   company e  
                                                WHERE   e.company_id=  '".$rcw[$key]."'");
                                                while($row= $qry2->fetch_assoc()):  
                                                  $company_sub_name=$row['company_sub_name']; /**/
                                                  $company_id=$row['company_id']; 
                          ?>  
                          <tr>
                        <td style="text-align:center;width:50px"><?php echo $i++; ?></td>  
                        <td style="text-align:left;width:50px"><?php echo $company_sub_name; ?></td>  
                         <?php endwhile; ?>  
                        <?php 
                        $qry1 = $conn->query("SELECT count(*) as tot FROM  project_list WHERE   company_id='".$company_id."'  and YEAR(date_created)='$date2'");
                        while($r1w= $qry1->fetch_assoc()):  
                          $tot1=!empty($r1w['tot'])?$r1w['tot']:0;  
                          ?> 
                        <td style="text-align:center;width:20px"><?php echo $tot1; ?></td> 
                         <?php endwhile; ?>  
                        <?php  
                          $qry2 = "SELECT count(*) as tot2 FROM  project_plan a LEFT JOIN  project_list b On a.project_id=b.project_id WHERE a.approve_plan2=1 and a.approve_plan3=1 and b.company_id='".$company_id."'  and YEAR(b.date_created)='$date2'";  
                          $rd1= $conn->query($qry2); 
                          while($r2w = $rd1->fetch_array(MYSQLI_ASSOC)):   
                          $tot2=!empty($r2w['tot2'])?$r2w['tot2']:0;  
                          ?>
                        <td style="text-align:center;width:20px"><?php echo $tot2; ?></td> 
                         <?php endwhile; ?>  
                        <?php  
                          $qry3 = "SELECT count(*) as tot3 FROM  project_do  a LEFT JOIN  project_list b On a.project_id=b.project_id WHERE a.approve_do2=1 and a.approve_do3=1 and b.company_id='".$company_id."' and YEAR(b.date_created)='$date2'";  
                          $rd2= $conn->query($qry3); 
                          while($r3w = $rd2->fetch_array(MYSQLI_ASSOC)):   
                          $tot3=!empty($r3w['tot3'])?$r3w['tot3']:0;  
                          ?>
                        <td style="text-align:center;width:20px"><?php echo $tot3; ?></td> 
                         <?php endwhile; ?>  
                        <?php  
                          $qry4 = "SELECT count(*) as tot4 FROM  project_check  a LEFT JOIN  project_list b On a.project_id=b.project_id WHERE a.approve_check2=1 and a.approve_check3=1 and b.company_id='".$company_id."' and YEAR(b.date_created)='$date2'";  
                          $rd3= $conn->query($qry4); 
                          while($r4w = $rd3->fetch_array(MYSQLI_ASSOC)):   
                          $tot4=!empty($r4w['tot4'])?$r4w['tot4']:0;  
                          ?>
                        <td style="text-align:center;width:20px"><?php echo $tot4; ?></td>  
                         <?php endwhile; ?>   
                        <?php  
                          $qry5 = "SELECT count(*) as tot5 FROM  project_final  a LEFT JOIN  project_list b On a.project_id=b.project_id WHERE a.approve_final2=1 and a.approve_final3=1 and b.company_id='".$company_id."' and YEAR(b.date_created)='$date2'";  
                          $rd4= $conn->query($qry5); 
                          while($r5w = $rd4->fetch_array(MYSQLI_ASSOC)):   
                          $tot5=!empty($r5w['tot5'])?$r5w['tot5']:0;  
                          ?>
                        <td style="text-align:center;width:20px"><?php echo $tot5; ?></td>  
                         <?php endwhile; ?>   
                         <?php endwhile; ?>   
                        </tr><?php } endwhile;?>  
                      <?php  }else{  
                       $i=1;
                             $tgl= date('Y');
                             $company=$_SESSION['login_inov_company_id'];
                             $employee=$_SESSION['login_inov_emp'];
 
                            $comp = $conn->query("SELECT company_id FROM company");
                            while($rcw= $comp->fetch_assoc()):  
                              $company=$rcw['company_id'];
                              $data = array(); 
                                foreach($rcw as $key=>$un){   
                            $qry = $conn->query("SELECT f.company_sub_name,a.company_id,count(a.project_id) as tot1 ,count(b.project_id) as tot2, count(c.project_id) as tot3, count(d.project_id) as tot4 , count(e.project_id) as tot5 
                                                FROM project_list a 
                                                LEFT JOIN project_plan b ON a.project_id=b.project_id
                                                LEFT JOIN project_do c ON a.project_id=c.project_id
                                                LEFT JOIN project_check d ON a.project_id=d.project_id
                                                LEFT JOIN project_final e ON a.project_id=e.project_id
                                                LEFT JOIN company f ON a.company_id=f.company_id 
                                                WHERE a.company_id ='".$rcw[$key]."' and YEAR(a.date_created)='$tgl'");
                                                while($row= $qry->fetch_assoc()):  
                                                //  $company_sub_name=$row['company_sub_name'];
                                                  $tot1a=$row['tot1']; 
                                                  $tot2=$row['tot2']; 
                                                  $tot3=$row['tot3']; 
                                                  $tot4=$row['tot4']; 
                                                  $tot5=$row['tot5']; 
                                                  $tot1= isset($tot1) ? $tot1 : 0; 
                                               //   $company_sub_name= isset($company_sub_name) ? $company_sub_name : 'po'; 
                                              /*  */ 
                                                    
                          ?>   
                             <?php 
                            $qry2 = $conn->query("SELECT  e.company_id,e.company_sub_name FROM   company e  
                                                WHERE   e.company_id=  '".$rcw[$key]."'");
                                                while($row= $qry2->fetch_assoc()):  
                                                  $company_sub_name=$row['company_sub_name']; /**/
                                                  $company_id=$row['company_id']; 
                          ?>  
                          <tr>
                        <td style="text-align:center;width:50px"><?php echo $i++; ?></td>  
                        <td style="text-align:left;width:50px"><?php echo $company_sub_name; ?></td>  
                         <?php endwhile; ?>  
                        <?php 
                        $qry1 = $conn->query("SELECT count(*) as tot FROM  project_list WHERE   company_id='".$company_id."'  and YEAR(date_created)='$tgl'");
                        while($r1w= $qry1->fetch_assoc()):  
                          $tot1=!empty($r1w['tot'])?$r1w['tot']:0;  
                          ?> 
                        <td style="text-align:center;width:20px"><?php echo $tot1; ?></td> 
                         <?php endwhile; ?>  
                        <?php  
                          $qry2 = "SELECT count(*) as tot2 FROM  project_plan a LEFT JOIN  project_list b On a.project_id=b.project_id WHERE a.approve_plan2=1 and a.approve_plan3=1 and b.company_id='".$company_id."'  and YEAR(b.date_created)='$tgl'";  
                          $rd1= $conn->query($qry2); 
                          while($r2w = $rd1->fetch_array(MYSQLI_ASSOC)):   
                          $tot2=!empty($r2w['tot2'])?$r2w['tot2']:0;  
                          ?>
                        <td style="text-align:center;width:20px"><?php echo $tot2; ?></td> 
                         <?php endwhile; ?>  
                        <?php  
                          $qry3 = "SELECT count(*) as tot3 FROM  project_do  a LEFT JOIN  project_list b On a.project_id=b.project_id WHERE a.approve_do2=1 and a.approve_do3=1 and b.company_id='".$company_id."' and YEAR(b.date_created)='$tgl'";  
                          $rd2= $conn->query($qry3); 
                          while($r3w = $rd2->fetch_array(MYSQLI_ASSOC)):   
                          $tot3=!empty($r3w['tot3'])?$r3w['tot3']:0;  
                          ?>
                        <td style="text-align:center;width:20px"><?php echo $tot3; ?></td> 
                         <?php endwhile; ?>  
                        <?php  
                          $qry4 = "SELECT count(*) as tot4 FROM  project_check  a LEFT JOIN  project_list b On a.project_id=b.project_id WHERE a.approve_check2=1 and a.approve_check3=1 and b.company_id='".$company_id."' and YEAR(b.date_created)='$tgl'";  
                          $rd3= $conn->query($qry4); 
                          while($r4w = $rd3->fetch_array(MYSQLI_ASSOC)):   
                          $tot4=!empty($r4w['tot4'])?$r4w['tot4']:0;  
                          ?>
                        <td style="text-align:center;width:20px"><?php echo $tot4; ?></td>  
                         <?php endwhile; ?>   
                        <?php  
                          $qry5 = "SELECT count(*) as tot5 FROM  project_final  a LEFT JOIN  project_list b On a.project_id=b.project_id WHERE a.approve_final2=1 and a.approve_final3=1 and b.company_id='".$company_id."' and YEAR(b.date_created)='$tgl'";  
                          $rd4= $conn->query($qry5); 
                          while($r5w = $rd4->fetch_array(MYSQLI_ASSOC)):   
                          $tot5=!empty($r5w['tot5'])?$r5w['tot5']:0;  
                          ?>
                        <td style="text-align:center;width:20px"><?php echo $tot5; ?></td>  
                         <?php endwhile; ?>   
                         <?php endwhile; ?>   
                        </tr>  <?php } endwhile; } ?>

              <?php  if( isset($_POST['myDropDown'])){    
                      $date2 =  $_POST['myDropDown'];    ?>
                    <tr> 
                   <tfoot style="background-color: #f3ea6fff;font-size:16px;font-weight:bold;color:red;"> 
                    <th colspan="2"><center>Total</center></th>
                     <th  scope="row"><center>
                       <?php  
                          $qry5 = "SELECT SUM(A.count) as totl FROM ( SELECT COUNT(project_id) AS count FROM   project_list  WHERE     YEAR(date_created)='$date2' GROUP BY  project_id ) as A";  
                          $rd4= $conn->query($qry5); 
                          while($r5w = $rd4->fetch_array(MYSQLI_ASSOC)):   
                          $tot5=!empty($r5w['totl'])?$r5w['totl']:0;  
                          ?>
                          <?php echo $tot5; ?>  
                         <?php endwhile; ?>
                     </center></th>
                     <th><center>
                      <?php  
                          $qry5 = "SELECT SUM(A.count) as totp FROM ( SELECT COUNT(a.project_id) AS count FROM project_plan a LEFT JOIN project_list b On a.project_id=b.project_id WHERE a.approve_plan2=1 and a.approve_plan3=1  and   YEAR(b.date_created)='$date2' GROUP BY a.project_id ) as A";  
                          $rd4= $conn->query($qry5); 
                          while($r5w = $rd4->fetch_array(MYSQLI_ASSOC)):   
                          $tot5=!empty($r5w['totp'])?$r5w['totp']:0;  
                          ?>
                          <?php echo $tot5; ?>  
                         <?php endwhile; ?>
                     </center></th> 
                     <th ><center><?php  
                          $qry5 = "SELECT SUM(A.count) as totd FROM ( SELECT COUNT(a.project_id) AS count FROM project_do a LEFT JOIN project_list b On a.project_id=b.project_id WHERE a.approve_do2=1 and a.approve_do3=1  and   YEAR(b.date_created)='$date2' GROUP BY a.project_id ) as A";  
                          $rd4= $conn->query($qry5); 
                          while($r5w = $rd4->fetch_array(MYSQLI_ASSOC)):   
                          $tot5=!empty($r5w['totd'])?$r5w['totd']:0;  
                          ?>
                          <?php echo $tot5; ?>  
                         <?php endwhile; ?>
                        </center></th> 
                        <th ><center><?php  
                          $qry5 = "SELECT SUM(A.count) as totc FROM ( SELECT COUNT(a.project_id) AS count FROM project_check a LEFT JOIN project_list b On a.project_id=b.project_id WHERE a.approve_check2=1 and a.approve_check3=1  and   YEAR(b.date_created)='$date2' GROUP BY a.project_id ) as A";  
                          $rd4= $conn->query($qry5); 
                          while($r5w = $rd4->fetch_array(MYSQLI_ASSOC)):   
                          $tot5=!empty($r5w['totc'])?$r5w['totc']:0;  
                          ?>
                          <?php echo $tot5; ?>  
                         <?php endwhile; ?>
                         </center></th>
                          <th ><center><?php  
                          $qry5 = "SELECT SUM(A.count) as totf FROM ( SELECT COUNT(a.project_id) AS count FROM project_final a LEFT JOIN project_list b On a.project_id=b.project_id WHERE a.approve_final2=1 and a.approve_final3=1 and   YEAR(b.date_created)='$date2' GROUP BY a.project_id ) as A";  
                          $rd4= $conn->query($qry5); 
                          while($r5w = $rd4->fetch_array(MYSQLI_ASSOC)):   
                          $tot5=!empty($r5w['totf'])?$r5w['totf']:0;  
                          ?>
                          <?php echo $tot5; ?>  
                         <?php endwhile; ?>
                        </center></th>
                         <tfoot>    </tr> 
                  <?php }else{?>
                  <tfoot style="background-color: #f3ea6fff;font-size:16px;font-weight:bold;color:red;">
                    <tr>
                    <th colspan="2"><center>Total</center></th>
                     <th  scope="row"><center>
                       <?php  
                          $tgl=date('Y'); 
                          $qry5 = "SELECT SUM(A.count) as totl FROM ( SELECT COUNT(project_id) AS count FROM   project_list  WHERE YEAR(date_created)='$tgl' GROUP BY  project_id ) as A";  
                          $rd4= $conn->query($qry5); 
                          while($r5w = $rd4->fetch_array(MYSQLI_ASSOC)):   
                          $tot5=!empty($r5w['totl'])?$r5w['totl']:0;  
                          ?>
                          <?php echo $tot5; ?>  
                         <?php endwhile; ?>
                     </center></th>
                     <th><center>
                      <?php  
                          $tgl=date('Y'); 
                          $qry5 = "SELECT SUM(A.count) as totp FROM ( SELECT COUNT(a.project_id) AS count FROM project_plan a LEFT JOIN project_list b On a.project_id=b.project_id WHERE a.approve_plan2=1 and a.approve_plan3=1  and   YEAR(b.date_created)='$tgl' GROUP BY a.project_id ) as A";  
                          $rd4= $conn->query($qry5); 
                          while($r5w = $rd4->fetch_array(MYSQLI_ASSOC)):   
                          $tot5=!empty($r5w['totp'])?$r5w['totp']:0;  
                          ?>
                          <?php echo $tot5; ?>  
                         <?php endwhile; ?>
                     </center></th> 
                     <th ><center><?php  
                          $tgl=date('Y'); 
                          $qry5 = "SELECT SUM(A.count) as totd FROM ( SELECT COUNT(a.project_id) AS count FROM project_do a LEFT JOIN project_list b On a.project_id=b.project_id WHERE a.approve_do2=1 and a.approve_do3=1  and   YEAR(b.date_created)='$tgl' GROUP BY a.project_id ) as A";  
                          $rd4= $conn->query($qry5); 
                          while($r5w = $rd4->fetch_array(MYSQLI_ASSOC)):   
                          $tot5=!empty($r5w['totd'])?$r5w['totd']:0;  
                          ?>
                          <?php echo $tot5; ?>  
                         <?php endwhile; ?>
                        </center></th> 
                        <th ><center><?php  
                          $tgl=date('Y'); 
                          $qry5 = "SELECT SUM(A.count) as totc FROM ( SELECT COUNT(a.project_id) AS count FROM project_check a LEFT JOIN project_list b On a.project_id=b.project_id WHERE a.approve_check2=1 and a.approve_check3=1  and   YEAR(b.date_created)='$tgl' GROUP BY a.project_id ) as A";  
                          $rd4= $conn->query($qry5); 
                          while($r5w = $rd4->fetch_array(MYSQLI_ASSOC)):   
                          $tot5=!empty($r5w['totc'])?$r5w['totc']:0;  
                          ?>
                          <?php echo $tot5; ?>  
                         <?php endwhile; ?>
                         </center></th>
                          <th ><center><?php 
                          $tgl=date('Y');  
                          $qry5 = "SELECT SUM(A.count) as totf FROM ( SELECT COUNT(a.project_id) AS count FROM project_final a LEFT JOIN project_list b On a.project_id=b.project_id WHERE a.approve_final2=1 and a.approve_final3=1 and   YEAR(b.date_created)='$tgl' GROUP BY a.project_id ) as A";  
                          $rd4= $conn->query($qry5); 
                          while($r5w = $rd4->fetch_array(MYSQLI_ASSOC)):   
                          $tot5=!empty($r5w['totf'])?$r5w['totf']:0;  
                          ?>
                          <?php echo $tot5; ?>  
                         <?php endwhile; ?>
                        </center></th>
                         <tfoot>  
                         <?php } ; ?>
                         </tr> 
                      </tbody> 
                    </table>
           </div> 
        </div> 
      </div> 
    </form>
    </div> 
</div> 
</div> 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>

<!--
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>  
<script src="https://cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>-->

<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
 <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
 <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
 <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
 <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>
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
</script>
<script type="text/javascript">
 
    </script>
<script>
/*	$(document).ready(function() {
	var table = $('#example').DataTable();   
	$("#teams_name").on('change', function() { 
		table.column(1).search($(this).val()).draw();
	});   
 $.fn.dataTable.ext.errMode = 'throw';
	});*/
</script>   

<script type="text/javascript">
/* new DataTable('#table-fill', {   
    responsive: true, 
    /* filter: true,
    info: false,
    ordering: false,
    paging: true,
    autoWidth: false ,
    searching: true,
    deferRender: true ,      
   aoColumns : [
      { sWidth: '30%' },
      { sWidth: '15%' },
      { sWidth: '5%' },
      { sWidth: '10%' },
      { sWidth: '10%' },
      { sWidth: '10%' },
      { sWidth: '10%' },
      { sWidth: '10%' }
    ],
    rowReorder: {
        selector: 'td:nth-child(1)'
    }* /
});*/
//new $.fn.dataTable.FixedHeader( table );
    </script>  