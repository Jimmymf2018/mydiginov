
<?php 
include 'db_connect.php' ;
 $pages=35; ?>    

<style>
     
@import url( 
"https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"); 
  
* { 
  margin: 0; 
  padding: 0; 
  box-sizing: border-box; 
  /*font-family: "Poppins", sans-serif; */
} 
:root { 
  --background-color1: #fafaff; 
  --background-color2: #ffffff; 
  --background-color3: #ededed; 
  --background-color4: #cad7fda4; 
  --primary-color: #0071BC; 
  --secondary-color: #0071BC; 
  --Border-color: #0071BC; 
  --one-use-color: #0071BC; 
  --two-use-color: #0071BC; 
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
  

/*responsive */ 

</style> 
<style> 
 
 .column,.col1,.col2  { 
   position: relative;
    /* height:50%;*/
     height:auto;
   }
 .width-6 {
   display: inline-block;
   position: center;
    transition:0.5s ease-in;
   width: 40%;
   float: left; 
 }
  
 .width-7 {
   display: inline-block;
   position: relative;
    transition:0.5s ease-in;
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
.chart-js{  
    margin-left:160px;
    height: 60%;
    width: 70%;
}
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
        width: 50%;
        height: 100%;
    }    

}
 
 @media screen and (max-width: 768px) {
 /* .column,.col1,.col2,.col3   {
    width: 100%;
    height: 80%;
  }
*/
.chart-js{ 
    margin-left:60px;
    height: 60%;
    width: 70%;
}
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

.report-container{ 
  transition:0.5s ease-in;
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
  color: #0071BC; 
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
    min-height: 90%;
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
 /*#overlay {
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

  @import url(https://fonts.googleapis.com/css?family=Roboto:400,500,700,300,100);

div.table-title {
   display: block;
  margin: auto;
  max-width: 600px;
  padding:5px;
  width: 100%;
}

.table-title h3 {
   color: #624769;
   font-size: 30px;
   font-weight: 400;
   font-style:normal;
   font-family: "Roboto", helvetica, arial, sans-serif;
   text-shadow: -1px -1px 1px rgba(0, 0, 0, 0.1);
   text-transform:uppercase;
}


*/
table.dataTable tr.dtrg-group.dtrg-level-0 td {
  font-weight: bold;
   font-size: 16px;
 }
 table.dataTable tr.dtrg-group td {
     background-color: #87AFE2;
     font-weight: bold;
     font-size: 16px;
 }
 table.dataTable tr.dtrg-group.dtrg-level-1 td:first-child{
     padding-left: 2em;
     font-weight: bold;
     font-size: 14px;
 }
 table.dataTable tr.dtrg-group.dtrg-level-1 td{
     background-color: #D6DFFC;
     padding-top: 0.25em;
     padding-bottom: 0.25em;
 }
 table.dataTable tr.dtrg-group.dtrg-level-2 td:first-child {
     padding-left: 3em;
     font-size: 14px;
     font-weight: normal;
 }
 table.dataTable tr.dtrg-group.dtrg-level-2 td {
     background-color: #B7C8FF;
 }
 table.dataTable.compact tbody tr td.order_id {
     padding-left: 4em;
 }

 
 tr:hover td {
  background:#FBFFC9;
  color:#1545E2;
  /*border-top: 1px solid #D4F070;*/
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
 td {
    height: 30px;
}

.logo { 
  font-size: 27px; 
  font-weight: 600; 
  color: rgb(47, 141, 70); 
} 
  
.icn { 
  height: 30px; 
} 
.menuicn { 
  cursor: pointer; 
} 
   
.message { 
  gap: 40px; 
  position: relative; 
  cursor: pointer; 
} 
.circle { 
  height: 7px; 
  width: 7px; 
  position: absolute; 
  background-color: #fa7bb4; 
  border-radius: 50%; 
  left: 19px; 
  top: 8px; 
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
  
.dataTables_filter {margin-bottom: 10px;}
.report-container { 
  min-height: 500px; 
  max-width: 1200px; 
  margin: 30px auto 0px auto; 
  background-color: #ffffff; 
 /* border-radius: 30px; */
  box-shadow: 3px 3px 10px rgb(188, 188, 188); 
  padding: 0px 20px 20px 20px;  
  /*transition: transform 0.3s ease-in-out; 
  justify-content: space-around; 
  transform: scale(0.98); */
   
  justify-content: space-evenly; 
  align-items: center; 
  flex-wrap: wrap; 
  gap: 50px; 
} 
.report-header { 
  height: 80px; 
  width: 100%; 
  display: flex; 
  align-items: center; 
  justify-content: space-between; 
  padding: 20px 20px 10px 20px; 
  border-bottom: 2px solid rgba(0, 20, 151, 0.59); 
} 
  
.recent-Articles { 
  font-size: 24px; 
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
  width: 1220px; 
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

 
.hide {
  display: none; 
}

.myDIV:hover + .hide {
  display: block;
  color: black;  
}

 /*
 .text-wrap{
     white-space:normal;
 }
 .width-200{
     width:500px;
 }*/  /* Style the tooltip */ 
  /* The alert message box */
.hide .alert {
  padding: 20px;
  background-color: #f44336; /* Red */
  color: white;
  margin-bottom: 15px;
}

/* The close button */
.closebtn {
  margin-left: 15px;
  color: white;
  font-weight: bold;
  float: right;
  font-size: 22px;
  line-height: 20px;
  cursor: pointer;
  transition: 0.3s;
}

/* When moving the mouse over the close button */
.closebtn:hover {
  color: black;
}
</style>
<style>
table thead th { color: white; font-size:16pt; }
#overlay {
  position: fixed;
  display: none;
  width: 100%;
  height: 50%;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0,0,0,0.5);
  z-index: 2;
  cursor: pointer;
}

span { border-radius:18px;padding:8px 13px;text-align:center; }
.red { background:#FC3604;color:white;top: 5px; position: relative; }
.yellow {background:yellow;color:black;top: 5px; position: relative; }
.orange {background:orange;color:white;top: 5px; position: relative; }
.green { background:teal;color:white;top: 5px; position: relative; }
.blue { background:blue; color:white;top: 5px; position: relative;}
.gray { background:#8a8a8a; color:white;top: 5px; position: relative;}

.label {
  color: white;
  padding: 8px;
  font-size: 8px;
}

.success {background-color: #04AA6D;} /* Green */
.info {background-color: #2196F3;} /* Blue */ 
.danger {background-color: #f44336;} /* Red */
.other {background-color: #e7e7e7; color: black;} /* Gray */


.tooltip-text {
  visibility: hidden;
  position: absolute;
  z-index: 1;
  width: 100px;
  color: white;
  font-size: 12px;
  background-color: #624a91;
  border-radius: 10px;
  padding: 10px 15px 10px 15px;
}

.hover-text:hover .tooltip-text {
  visibility: visible;
}

#top {
  top: -40px;
  left: -50%;
}

#bottom {
  top: 35px;
  left: -50%;
}

#left {
  top: -8px;
  right: 120%;
}

#right {
  top: -8px;
  left: 120%;
}

.hover-text {
  position: relative;
  display: inline-block;
  margin: 20px;
  font-family: Arial;
  text-align: center;
}
</style> 
 

<script src="config/js/jquery.dataTables.min.js"></script>
 <script src="config/js/dataTables.bootstrap.min.js"></script>		
 <link rel="stylesheet" href="config/css/dataTables.bootstrap.min.css" />
 <script src="config/js/ajax.js"></script>	
 <link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet">            
 
  <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css" rel="stylesheet">

  <link rel="stylesheet" href="http://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.css" />
<section> 
<div class="scrollable"> 
      <div class="row" style="background-color:#D1D1D1;">
            <div class="column side" style="background-color:#D1D1D1;">
              <br/>
              <b><span class="d-flex justify-content-center">Project Execution Plan</span></b> <br/> 
                      <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                      <img  class="element" src="../assets/img/reshot-illustration-startup-meeting-2B4Z5PCXW3.svg" width="206px" height="144px">
                    </a> </center><br/></span>  
                    <?php if($_SESSION['login_inov_jabatan']<>'209'){?>  
                            <?php include 'sidenav.php';?>
                    <?php }else{?> <?php } ?> 
            </div>     
          <div class="column middle"  style="background-color:#E5E5E5;position:relative;">    
              <div class="slideshow-container "> 
                <div class="mySlides"> 
                  <div style="height:500px;max-width:100%;overflow:auto;overflow-x: hidden;"> 
                    <div class="report-container" > 
                          <div class="report-header"> 
                              <h3 class="recent-Articles">PROJECT PROGRESS</h3>  
                          </div>  <br>
         
                <table id="table-fill" class="table table-striped table-bordered" style="width:100%">
                <thead  style="background-color:#0071BC">
                    <tr> 
                       <th style="text-align:center;font-weight: bold;color:#FFFFFF;font-size:16px;">
                        Project ID
                        </th>
                        <th width="30%" style="text-align:center;font-weight: bold;color:#FFFFFF;font-size:16px;">
                        Project Name
                        </th>
                        <th width="10%" style="text-align:center;font-weight: bold;color:#FFFFFF;font-size:16px;">
                        Team Name
                        </th>
                        <th  width="10%" style="text-align:center;font-weight: bold;color:#FFFFFF;font-size:16px;">
                       Company
                        </th >  
                        <th  width="10%" style="text-align:center;font-weight: bold;color:#FFFFFF;font-size:16px;">
                        Department
                        </th>
                        <th width="10%" style="text-align:center;font-weight: bold;color:#FFFFFF;font-size:16px;">
                        Plan
                        </th> 
                        <th width="10%" style="text-align:center;font-weight: bold;color:#FFFFFF;font-size:16px;">
                        Do
                        </th> 
                        <th width="10%" style="text-align:center;font-weight: bold;color:#FFFFFF;font-size:16px;">
                        Check <br> Action
                        </th> 
                        <th width="10%" style="text-align:center;font-weight: bold;color:#FFFFFF;font-size:16px;">
                        Final
                        </th> 
                        <th  width="5%" style="text-align:center;font-weight: bold;color:#FFFFFF;font-size:16px;">
                        Plan Date
                        </th>
                        <th  width="5%"  style="text-align:center;font-weight: bold;color:#FFFFFF;font-size:16px;">
                        Final Date
                        </th>
                    </tr> 
                </thead>
                <tbody  class="table-hover">
                <?php     
                            if($_SESSION['login_inov_jabatan']==205 && $_SESSION['login_inov_jabatan']==207   &&  $_SESSION['login_inov_jabatan']==208 ){ 
                  $qry = "  SELECT  *,a.date_created as tgl  FROM  project_list a 
                            left join team_list b on a.teams_id=b.teams_id  
                            left join m_dept c on b.dept_id=c.dept_id  
                            left join company d on b.company_id=d.company_id  
                            WHERE  a.mentor= '".$_SESSION['login_inov_emp']."'  and a.company_id='".$_SESSION['login_inov_company_id']."' ORDER BY a.project_id
                             "; 
                          }elseif($_SESSION['login_inov_jabatan']==201){
                            $qry = "  SELECT  *,a.date_created as tgl  FROM  project_list a 
                            left join team_list b on a.teams_id=b.teams_id  
                            left join m_dept c on b.dept_id=c.dept_id  
                            left join company d on b.company_id=d.company_id  
                            WHERE  a.leader= '".$_SESSION['login_inov_emp']."'   and a.company_id='".$_SESSION['login_inov_company_id']."'  ORDER BY a.project_id
                             "; 
                          } elseif($_SESSION['login_inov_jabatan']==305){
                            $qry = "  SELECT  *,a.date_created as tgl  FROM  project_list a 
                            left join team_list b on a.teams_id=b.teams_id  
                            left join m_dept c on b.dept_id=c.dept_id  
                            left join company d on b.company_id=d.company_id  
                              ORDER BY a.project_id
                             "; 
                          }else{ 
                            $qry = "  SELECT  *,a.date_created as tgl  FROM  project_list a 
                            left join team_list b on a.teams_id=b.teams_id  
                            left join m_dept c on b.dept_id=c.dept_id  
                            left join company d on b.company_id=d.company_id
                            WHERE  a.company_id='".$_SESSION['login_inov_company_id']."' ORDER BY a.project_id"; 
                          }
                      $rs = $conn->query($qry); 
                      while($row = $rs->fetch_array(MYSQLI_ASSOC)): 
                        $project_id=$row['project_id']; 
                  ?>  
                  <tr><td style="font-size:16px;">
                              <?php echo $row['project_id'];   ?>                        
                        </td>    
                        <td style="font-size:16px;">
                             <?php echo $row['project_name'];   ?>                        
                        </td>   
                        <td style="font-size:16px;">
                             <?php echo $row['teams_name'];   ?>                        
                        </td>                        
                        <td style="font-size:16px;">   
                             <?php echo $row['company_sub_name'];   ?>                             
                        </td>  
                        <td style="font-size:16px;">                            
                             <?php echo $row['dept_name'];   ?>    
                        </td>
                        <td style="border-right-style: hidden;"><center>
                       
                         <?php    
                        $qry = $conn->query("SELECT count(id) as tot,b.schedule_final,b.schedule_plan
                         FROM   project_list a left join schedule_time b on a.project_id=b.project_id    
                         where a.project_id='".$project_id."'"); //$where order by name asc
                         while($r1w= $qry->fetch_assoc()):
                               $prog= $r1w['tot']; 
                               $date1= $r1w['schedule_plan']; 
                               $date2= $r1w['schedule_final'];  /**/
                                $qry1 = $conn->query("SELECT count(project_plan) as tot1, a.project_plan,a.approve_plan,a.approve_plan2,a.approve_plan3,a.date_approve_plan,a.date_approve_plan2,a.date_approve_plan3,a.reject,a.reject1,a.reject2 
                                                      FROM   project_plan a   left Join project_list b on a.project_id=b.project_id
                                                      where  a.project_id='".$project_id."'"); //$where order by name asc
                                                          while($r1w= $qry1->fetch_assoc()):              
                                                            $project_plan= $r1w['project_plan']; 
                                                            $approve_plan= $r1w['approve_plan'];
                                                            $approve_plan2= $r1w['approve_plan2'];
                                                            $approve_plan3= $r1w['approve_plan3'];
                                                            $date_approve_plan= $r1w['date_approve_plan'];
                                                            $date_approve_plan2= $r1w['date_approve_plan2'];
                                                            $date_approve_plan3= $r1w['date_approve_plan3']; 
                                                            $rejectx= $r1w['reject'];
                                                            $reject1x= $r1w['reject1'];
                                                            $reject2x= $r1w['reject2']; 
                                                            $tot1=!empty($r1w['tot1'])?$r1w['tot1']:0;          
                                $qry2 = $conn->query("SELECT count(project_do) as tot2,a.project_do,a.approve_do,a.approve_do2,a.approve_do3,a.date_approve_do,a.date_approve_do2,a.date_approve_do3,a.reject,a.reject1,a.reject2 
                                                      FROM   project_do  a left Join project_list b on a.project_id=b.project_id
                                                      where  a.project_id='".$project_id."'" ); //$where order by name asc
                                                          while($r2w= $qry2->fetch_assoc()):          
                                                            $project_do= $r2w['project_do'];    
                                                            $approve_do= $r2w['approve_do'];
                                                            $approve_do2= $r2w['approve_do2'];
                                                            $approve_do3= $r2w['approve_do3'];
                                                            $date_approve_do= $r2w['date_approve_do'];
                                                            $date_approve_do2= $r2w['date_approve_do2'];
                                                            $date_approve_do3= $r2w['date_approve_do3'];
                                                            $rejecty= $r2w['reject'];
                                                            $reject1y= $r2w['reject1'];
                                                            $reject2y= $r2w['reject2'];       
                                                            $tot2=!empty($r2w['tot2'])?$r2w['tot2']:0;   
                              $qry3 = $conn->query("SELECT count(project_check) as tot3,a.project_check,a.approve_check,a.approve_check2,a.approve_check3,a.date_approve_check,a.date_approve_check2,a.date_approve_check3,a.reject,a.reject1,a.reject2 
                                                    FROM   project_check  a  left Join project_list b on a.project_id=b.project_id
                                                    where  a.project_id='".$project_id."'"); //$where order by name asc
                                                        while($r3w= $qry3->fetch_assoc()):              
                                                          $project_check= $r3w['project_check'];  
                                                          $approve_check= $r3w['approve_check'];
                                                          $approve_check2= $r3w['approve_check2'];
                                                          $approve_check3= $r3w['approve_check3'];
                                                          $date_approve_check= $r3w['date_approve_check'];
                                                          $date_approve_check2= $r3w['date_approve_check2'];
                                                          $date_approve_check3= $r3w['date_approve_check3'];
                                                          $rejectz= $r3w['reject'];
                                                          $reject1z= $r3w['reject1'];
                                                          $reject2z= $r3w['reject2'];              
                                                          $tot3=!empty($r3w['tot3'])?$r3w['tot3']:0;   
                          $qry4 = $conn->query("SELECT count(project_final) as tot4,a.project_final,a.approve_final1,a.approve_final2,a.approve_final3,a.date_approve_final,a.date_approve_final2,a.date_approve_final3,a.reject_final,a.reject_final1,a.reject_final2  
                                                FROM   project_final  a  left Join project_list b on a.project_id=b.project_id
                                                where  a.project_id='".$project_id."'"); //$where order by name asc
                                                    while($r4w= $qry4->fetch_assoc()):           
                                                      $project_final= $r4w['project_final']; 
                                                      $approve_final1= $r4w['approve_final1'];
                                                      $approve_final2= $r4w['approve_final2'];
                                                      $approve_final3= $r4w['approve_final3'];
                                                      $date_approve_final= $r4w['date_approve_final'];
                                                      $date_approve_final2= $r4w['date_approve_final2'];
                                                      $date_approve_final3= $r4w['date_approve_final3'];
                                                      $reject_final= $r4w['reject_final'];
                                                      $reject_final1= $r4w['reject_final1'];
                                                      $reject_final2= $r4w['reject_final2'];                       
                                                      $tot4=!empty($r4w['tot4'])?$r4w['tot4']:0; 
                                                                                
                                                        
                          $qry5 = "SELECT * FROM  schedule_time WHERE project_id='".$project_id."'  GROUP BY project_id ";  
                                        $rd5= $conn->query($qry5); 
                                        while($r5w = $rd5->fetch_array(MYSQLI_ASSOC)):   
                                          $schedule_plan=!empty($r5w['schedule_plan'])?$r5w['schedule_plan']:'';  
                                          $schedule_do=!empty($r5w['schedule_do'])?$r5w['schedule_do']:'';  
                                          $schedule_check=!empty($r5w['schedule_action'])?$r5w['schedule_action']:'';  
                                          $schedule_final=!empty($r5w['schedule_final'])?$r5w['schedule_final']:''; 
                                
                                                          $today=  strtotime(date('y-m-d'));
                                                          $tgl1 =  strtotime($schedule_plan); 
                                                          $tgl2 =  strtotime($schedule_do); 
                                                          $tgl3 =  strtotime($schedule_check); 
                                                          $tgl4 =  strtotime($schedule_final);   
                                
                                                          $jarak1 = $today - $tgl1;
                                                          $jarak2 = $today - $tgl2;
                                                          $jarak3 = $today - $tgl3;
                                                          $jarak4 = $today - $tgl4;
                                
                                                          $hari1 = $jarak1 / 60 / 60 / 24;
                                                          $hari2 = $jarak2 / 60 / 60 / 24;
                                                          $hari3 = $jarak3 / 60 / 60 / 24;
                                                          $hari4 = $jarak4 / 60 / 60 / 24;
                                                         // echo $_SESSION['login_inov_jabatan'];
                                                         // echo $hari1." hari";   
                               ?>  
                            
                                            <!-- PLAN -->
                                         
                            <!-- PLAN -->
                <?php if($tot1>0 && $project_plan!=''){?>
                          <?php if( $approve_plan==1 || $approve_plan2==1 || $approve_plan3==1){   ?> 
                           
                            <?php if($_SESSION['login_inov_jabatan']==204){?>
                                              <a href="#"><span class="blue"><b>P</b></span></a>
                                              <?php } else { ?>      
                                               <a href="./index_team.php?page=project_plan_sub_approve_dash&projects=<?php echo $project_id;?>&code=<?php echo $project_plan;?>&emp_id=<?php echo $_SESSION['login_inov_emp'];?>" class="myDIV"><div class="hover-text  myDIV"><span class="blue" style="<?php if($approve_plan2==0 && $rejectx==0){ echo 'background-color:#00BC38'; }elseif($approve_plan==0 && $reject1x==0){echo 'background-color:#187772'; }elseif($approve_plan3==0 && $reject2x==0){echo 'background-color:#187772'; }else{ echo 'background-color:#0071BC';} ?>"><b>  
                                                <i class="<?php if($approve_plan2==0 && $rejectx==0){ echo 'fas fa-edit fa-1x'; }elseif($approve_plan==0 && $reject1x==0){echo 'fas fa-edit fa-1x'; }elseif($approve_plan3==0 && $reject2x==0){echo 'fas fa-edit fa-1x'; }else{ echo 'fas fa-thumbs-up fa-1x';} ?>" style="color: #FFFFFF;"></i> </b></span>
                                                 <span class="tooltip-text" id="bottom" style="font-size:12px;">Finish :<br><?php echo $date_approve_plan3;?></span>
                                                  <?php if($approve_plan2==0 && $rejectx==0){ ?>
                                                  <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Mentor </span>
                                                  <?php }elseif($approve_plan==0 && $reject1x==0){ ?> 
                                                  <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Mentor HO</span>
                                                  <?php }elseif($approve_plan3==0 && $reject2x==0){ ?>  
                                                  <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Promotor</span>
                                                  <?php } else { ?> 
                                                  <?php } ?>  </a> 
                                                  <?php } ?> 

                              <?php }elseif( $approve_plan==0 && $approve_plan2==0 && $approve_plan3==0 && $rejectx==0 && $reject1x==0){ ?>  
                                    <?php if( $_SESSION['login_inov_jabatan']==204){?>
                                        <a href="#"><span class="blue"><b><i class="fas fa-thumbs-up fa-1x" style="color: #FFFFFF;"></i> </b></span></a>
                                    <?php } else {?>
                                        <a href="./index_team.php?page=project_plan_sub_approve_dash&projects=<?php echo $project_id;?>&code=<?php echo $project_plan;?>&emp_id=<?php echo $_SESSION['login_inov_emp'];?>" class="myDIV"><div class="hover-text  myDIV"><span class="green"><b> <i class="fas fa-edit fa-1x" style="color: #FFFFFF;"></i> </b></span>
                                            <?php if($approve_plan2==0){ ?> 
                                            <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Mentor </span>
                                            <?php }elseif($approve_plan==0 && $reject1x==0){ ?>
                                            <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Mentor HO</span>
                                            <?php }elseif($approve_plan3==0 &&  $reject2x==0){ ?>
                                            <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Promotor</span> 
                                            <?php }else { ?>
                                            <span class="gray" ><i class="fas fa-list-alt fa-1x" style="color: #FFFFFF;"></i> </span> 
                                            <?php } ?>  
                                        </a> 
                                    <?php } ?>
                              <?php }elseif( $rejectx==1 || $reject1x==1 || $reject2x==1){ ?>  
                              <span class="gray" ><i class="fas fa-list-alt fa-1x" style="color: #FFFFFF;"></i> </span>                                                
                                <?php } else{ ?>
                              <span class="gray" ><i class="fas fa-list-alt fa-1x" style="color: #FFFFFF;"></i> </span>
                              <?php } ?>
                          <?php }else { ?><?php if( $hari1>1 ){ ?> 
                            <a href="#" class="myDIV"><div class="hover-text  myDIV"><span class="red"><i class="fas fa-edit fa-1x" style="color: #FFFFFF;"></i></span>
                            <span class="tooltip-text" id="bottom" style="font-size:12px;">Delay Plan</span> </a>  
                            <?php } else { ?><span class="gray" ><i class="fas fa-list-alt fa-1x" style="color: #FFFFFF;"></i></span> <?php } ?>
                    <?php } ?>   </td>
                            <!-- DO -->
    <td class="text-center"  style="border-right-style: hidden;"  width="10%">
                   <?php if($tot2>0 && $project_do!=''){?>
                        <?php if($approve_do==1 && $approve_do2==1 && $approve_do3==1){   ?>
                            <?php if($_SESSION['login_inov_jabatan']==204){?>
                                <a href="#"><span class="blue"><b><i class="fas fa-thumbs-up fa-1x" style="color: #FFFFFF;"></i> </b></span></a>
                                <?php } else {?> 
                                  <a href="./index_team.php?page=project_do_sub_approve_dash&projects=<?php echo $project_id;?>&code=<?php echo $project_do;?>&emp_id=<?php echo $_SESSION['login_inov_emp'];?>" class="myDIV"><div class="hover-text  myDIV"><span class="blue" style="background-color:#0071BC"><b> <i class="fas fa-thumbs-up fa-1x" style="color: #FFFFFF;"></i></b></span>
                                 <span class="tooltip-text" id="bottom" style="font-size:12px;">Finish :<br><?php echo $date_approve_do3;?></span>
                                  <?php if($approve_do2==0){ ?>
                                  <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Mentor</span>
                                  <?php }elseif($approve_do==0 && $reject1y==0){ ?> 
                                  <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Mentor HO</span>
                                 <?php }elseif($approve_do3==0 && $reject2y==0){ ?> 
                                  <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Promotor</span>
                                  <?php } else { ?> 
                                  <?php } ?>  </a> 
                            
                                <?php } ?> 
                            <?php }elseif( $approve_do==0 && $approve_do2==0 && $approve_do3==0 && $reject1y==0 || $reject2y==0){ ?>  
                            <?php if( $_SESSION['login_inov_jabatan']==204){?>
                                <a href="#"><span class="blue"><b><i class="fas fa-thumbs-up fa-1x" style="color: #FFFFFF;"></i> </b></span></a>
                                <?php } else {?>
                                  <a href="./index_team.php?page=project_do_sub_approve_dash&projects=<?php echo $project_id;?>&code=<?php echo $project_do;?>&emp_id=<?php echo $_SESSION['login_inov_emp'];?>" class="myDIV"><div class="hover-text  myDIV"><span class="green"><b><i class="fas fa-edit fa-1x" style="color: #FFFFFF;"></i> </b></span>
                              <?php if($approve_do2==0){ ?> 
                                  <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Mentor</span>
                              <?php }elseif($approve_do==0  ){ ?>
                                  <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Mentor HO</span>
                              <?php }elseif($approve_do3==0){ ?>
                                  <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Promotor</span>
                               <?php } else { ?> 
                              <?php } ?> </a>
                                <?php } ?> 
                                  <?php }elseif( $reject1y==1 || $reject2y==1){ ?>  
                              <span class="gray" ><i class="fas fa-list-alt fa-1x" style="color: #FFFFFF;"></i> </span>                                                
                              
                            <?php }else{ ?>
                              <span class="gray"><i class="fas fa-list-alt fa-1x" style="color: #FFFFFF;"></i> </span>
                            <?php } ?>
                        <?php }else { ?><?php if(  $approve_plan3==1 && $hari2>1 ){ ?> 
                        <a href="#" class="myDIV"><div class="hover-text  myDIV">
                                <span class="red"><i class="fas fa-edit fa-1x" style="color: #FFFFFF;"></i></span> 
                                <span class="tooltip-text" id="bottom" style="font-size:12px;">Delay Do</span> </a>  
                                <?php } else { ?><span class="gray"><i class="fas fa-list-alt fa-1x" style="color: #FFFFFF;"></i> </span><?php } ?>
                     <?php } ?>     </td>

    <td class="text-center" style="border-right-style: hidden;"  width="10%">
                      <?php if( $tot3>0 && $project_check!='' ){?>
                              <?php if($approve_check==1 && $approve_check2==1 && $approve_check3==1){   ?>
                                <?php if($_SESSION['login_inov_jabatan']==204){?>
                                 <a href="#"><span class="blue"><b><i class="fas fa-thumbs-up fa-1x" style="color: #FFFFFF;"></i> </b></span></a>
                                <?php } else {?> 
                                  <a href="./index_team.php?page=project_checkaction_sub_approve_dash&projects=<?php echo $project_id;?>&code=<?php echo $project_check;?>&emp_id=<?php echo $_SESSION['login_inov_emp'];?>" class="myDIV"><div class="hover-text  myDIV"><span class="blue" style="background-color:#0071BC"><b> <i class="fas fa-thumbs-up fa-1x" style="color: #FFFFFF;"></i></b></span>
                                 <span class="tooltip-text" id="bottom" style="font-size:12px;">Finish :<br><?php echo $date_approve_check3;?></span>
                                  <?php if($approve_check2==0){ ?>
                                  <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Mentor</span>
                                  <?php }elseif($approve_check==0){ ?> 
                                  <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Mentor HO</span>
                                 <?php }elseif($approve_check3==0){ ?> 
                                  <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Promotor</span>
                                  <?php } else { ?> 
                                  <?php } ?>  </a> 
                                    <?php } ?> 
                                <?php }elseif( $approve_check==0 && $approve_check2==0 && $approve_check3==0 && $rejectz==0 || $reject1z==0 || $reject2z==0){ ?>  
                                <?php if( $_SESSION['login_inov_jabatan']==204){?>
                                  <a href="#"><span class="blue"><b>D</b></span></a>
                                <?php } else {?>
                                  <a href="./index_team.php?page=project_checkaction_sub_approve_dash&projects=<?php echo $project_id;?>&code=<?php echo $project_check;?>&emp_id=<?php echo $_SESSION['login_inov_emp'];?>" class="myDIV"><div class="hover-text  myDIV"><span class="green"><b><i class="fas fa-edit fa-1x" style="color: #FFFFFF;"></i> </b></span>
                                    <?php if($approve_check2==0){ ?> 
                                        <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Mentor</span>
                                    <?php }elseif($approve_check==0){ ?>
                                        <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Mentor HO</span>
                                    <?php }elseif($approve_check3==0){ ?>
                                        <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Promotor</span>
                                    <?php } else { ?> 
                                    <?php } ?> </a>
                                   <?php } ?> 
                                   <?php }elseif( $rejectz==1 || $reject1z==1 || $reject2z==1){ ?>  
                                     <span class="gray" ><i class="fas fa-list-alt fa-1x" style="color: #FFFFFF;"></i> </span>                                                
                                   <?php }else{ ?>  
                              <span class="gray"><i class="fas fa-list-alt fa-1x" style="color: #FFFFFF;"></i> </span>
                              <?php } ?>
                        <?php }else { ?><?php if(  $approve_do3==1 && $hari3>1 ){ ?> 
                              
                        <a href="#" class="myDIV"><div class="hover-text  myDIV">  <span class="red"><i class="fas fa-edit fa-1x" style="color: #FFFFFF;"></i></span>   
                        <span class="tooltip-text" id="bottom" style="font-size:12px;">Delay Check</span> </a>
                        <?php } else { ?><span class="gray"><i class="fas fa-list-alt fa-1x" style="color: #FFFFFF;"></i> </span><?php } ?>
                        <?php } ?>   
                        </td>

                <td class="text-center" width="10%"> 
                        <?php if($tot4>0 && $project_final!='' ){?>
                            <?php if($approve_final1==1 && $approve_final2==1 && $approve_final3==1){   ?>
                                  <?php if($_SESSION['login_inov_jabatan']==204){?>
                                        <a href="#"><span class="blue"><b><i class="fas fa-thumbs-up fa-1x" style="color: #FFFFFF;"></i> </b></span></a>
                                        <?php } else {?>
                                          <a href="./index_team.php?page=project_final_sub_approve_dash&projects=<?php echo $project_id;?>&code=<?php echo $project_final;?>&emp_id=<?php echo $_SESSION['login_inov_emp'];?>" class="myDIV"><div class="hover-text  myDIV"><span class="blue" style="background-color:#0071BC"><b> <i class="fas fa-thumbs-up fa-1x" style="color: #FFFFFF;"></i></b></span>
                                          <span class="tooltip-text" id="bottom" style="font-size:12px;">Finish :<br><?php echo $date_approve_check3;?></span>
                                            <?php if($approve_final2==0){ ?>
                                            <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Mentor</span>
                                            <?php }elseif($approve_final1==0){ ?> 
                                            <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Mentor HO</span>
                                           <?php }elseif($approve_final3==0){ ?> 
                                            <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Promotor</span>
                                            <?php } else { ?> 
                                            <?php } ?>  </a> 
                                    <?php } ?> 
                               <?php } elseif($approve_final1==0 && $approve_final2==0 && $approve_final3==0 && $reject_final1==0 || $reject_final2==0){   ?>
                                <?php if($_SESSION['login_inov_jabatan']==204){?>
                                    <a href="#"><span class="blue"><b><i class="fas fa-thumbs-up fa-1x" style="color: #FFFFFF;"></i> </b></span></a>
                                    <?php } else {?>
                                      <a href="./index_team.php?page=project_final_sub_approve_dash&projects=<?php echo $project_id;?>&code=<?php echo $project_final;?>&emp_id=<?php echo $_SESSION['login_inov_emp'];?>" class="myDIV"><div class="hover-text  myDIV"><span class="green"><b><i class="fas fa-edit fa-1x" style="color: #FFFFFF;"></i> </b></span>
                                    <?php if($approve_final2==0){ ?> 
                                        <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Mentor</span>
                                    <?php }elseif($approve_final1==0){ ?>
                                        <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Mentor HO</span>
                                    <?php }elseif($approve_final3==0){ ?>
                                        <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Promotor</span>
                                    <?php } else { ?> 
                                    <?php } ?> </a>
                                    <?php } ?> 
                                    <?php }elseif( $reject_final==1 || $reject_final2==1 || $reject_final3==1){ ?>  
                                         <span class="gray" ><i class="fas fa-list-alt fa-1x" style="color: #FFFFFF;"></i> </span>                                                
                              
                                    <?php }else{ ?>  
                                    <span class="gray"><i class="fas fa-list-alt fa-1x" style="color: #FFFFFF;"></i> </span>
                                    <?php } ?>
                           <?php }else { ?><?php if( $approve_check3==1 && $hari4>1 ){ ?> 
                            <a href="#" class="myDIV"><div class="hover-text  myDIV"> <span class="red"><i class="fas fa-edit fa-1x" style="color: #FFFFFF;"></i></span> 
                            <span class="tooltip-text" id="bottom" style="font-size:12px;">Delay Action</span> </a>
                            <?php } else { ?><span class="gray"><i class="fas fa-list-alt fa-1x" style="color: #FFFFFF;"></i> </span><?php } ?>
                        <?php } ?>  

            <?php endwhile; ?>
            <?php endwhile; ?>
            <?php endwhile; ?>
            <?php endwhile; ?>  
             <?php endwhile; ?>
             <?php endwhile; ?> </center>
                        </td>
                        <td>                            
                             <?php echo date('Y-m-d',strtotime($date1));   ?>
                        </td>
                        <td>                            
                             <?php echo date('Y-m-d',strtotime($date2));   ?> 
                        </td>
                    </tr>
                   <?php endwhile; ?>
                </tbody>
            </table>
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
    $(document).ready(function() {
    $('.teams_member').select2();
});
</script> 

<script type="text/javascript">

new DataTable('#table-fill', {
    order: [[7, 'desc']],
    pageLength:5,
    responsive: true,   
    info: false,
    ordering: false,
    rowGroup: {
        dataSrc:  [3,2]  ,
    },
    columnDefs: [ 
                     { targets: [3, 2], visible: false }, 
                    { targets: '_all', visible: true } , 
                    { 
                    targets: 3 
                     }
                ]  ,
});
 
    </script> 


<script type="text/javascript">   
 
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
	$(document).ready(function() {
	var table = $('#example').DataTable();   
	$("#teams_name").on('change', function() { 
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