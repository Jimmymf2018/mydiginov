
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
<!--
 <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
 <link rel="stylesheet" href="https://cdn.datatables.net/rowgroup/1.4.1/css/rowGroup.dataTables.min.css"> 
 <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

  <link href="https://see1st.com/doc/js/DataTables-1.10.16/media/css/jquery.dataTables.css" rel="stylesheet">

<link href="https://see1st.com/doc/js/DataTables-1.10.16/extensions/Responsive/css/responsive.dataTables.css" rel="stylesheet">-->
<section>  
    <div class="scrollable"  style="height:550px;max-width:100%;overflow:auto;overflow-x: hidden;">
      <div class="row" style="background-color:#D1D1D1;">
          <div class="column side" style="background-color:#D1D1D1;">
            <br>
            <b><span class="d-flex justify-content-center">Dashboard</span></b> <br> 
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                    <img  class="element" src="../assets/img/reshot-illustration-team-solving-puzzle-YB3WFGVPD5 (1).svg" width="206px" height="144px">
                   </center></span> <br>  
                 <?php include 'sidenav_dashboard.php';?>
          </div>   
  <div class="column middle"  style="background-color:#D1D1D1;position:relative;">   
    <div class="slideshow-container "> 
          <div class="mySlides"> 
      <div class="col">  
            <form   action="<?php $_SERVER['PHP_SELF'];?>"  method="post">
              <?php $tgl = date('Y'); ?>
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
            </form>
                  
       <?php  if(isset($_POST['but_search'])){ 
              if( isset($_POST['myDropDown'])){    
              $date2 =  $_POST['myDropDown'];   ?>
            <div class="box-container"> 
  
                <div class="box box1"> 
                    <div class="text"> 
                        <?php  
                        if($_SESSION['login_inov_jabatan']>=301){
                          $qry2 = "SELECT count(*) as tot2 FROM  project_plan a   left Join project_list b on a.project_id=b.project_id 
                          WHERE a.approve_plan3=1  and YEAR(b.date_created)='$date2'";  
                        }else{
                          $qry2 = "SELECT count(*) as tot2 FROM  project_plan a   left Join project_list b on a.project_id=b.project_id 
                          WHERE a.approve_plan3=1 and b.company_id='".$_SESSION['login_inov_company_id']."'  and YEAR(b.date_created)='$date2'";  
                        }
                          $rd= $conn->query($qry2); 
                          while($r2w = $rd->fetch_array(MYSQLI_ASSOC)):   
                          $tot2=!empty($r2w['tot2'])?$r2w['tot2']:0;  
                          ?>
                          <h2 class="topic-heading"><?php echo $tot2; ?></h2> 
                         <?php endwhile; ?>  
                        <h2 class="topic">Plan</h2> 
                    </div> 
                    <i class="fas fa-edit fa-3x" style="color: #FFFFFF;"></i> 
                </div> 
  
                <div class="box box2"> 
                    <div class="text"> 
                        <?php  
                        if($_SESSION['login_inov_jabatan']>=301){
                          $qry3 = "SELECT count(*) as tot3 FROM  project_do a  left Join project_list b on a.project_id=b.project_id 
                          WHERE a.approve_do3=1  and YEAR(b.date_created)='$date2'";  
                           }else{                  
                            $qry3 = "SELECT count(*) as tot3 FROM  project_do a  left Join project_list b on a.project_id=b.project_id 
                            WHERE a.approve_do3=1  and b.company_id='".$_SESSION['login_inov_company_id']."'  and YEAR(b.date_created)='$date2'"; 
                           }
                          $rd= $conn->query($qry3); 
                          while($r3w = $rd->fetch_array(MYSQLI_ASSOC)):   
                          $tot3=!empty($r3w['tot3'])?$r3w['tot3']:0;  
                          ?>
                          <h2 class="topic-heading"><?php echo $tot3; ?></h2> 
                         <?php endwhile; ?>  
                        <h2 class="topic">Do</h2> 
                    </div> 
                    
                    <i class="fas fa-cogs fa-3x" style="color: #FFFFFF;"></i> 
                </div> 
  
                <div class="box box3"> 
                    <div class="text"> 
                    <?php  
                       if($_SESSION['login_inov_jabatan']>=301){
                            $qry4 = "SELECT count(*) as tot4 FROM  project_check a  left Join project_list b on a.project_id=b.project_id 
                            WHERE a.approve_check3=1  and YEAR(b.date_created)='$date2'";  
                          }else{ 
                            $qry4 = "SELECT count(*) as tot4 FROM  project_check a  left Join project_list b on a.project_id=b.project_id 
                            WHERE a.approve_check3=1  and b.company_id='".$_SESSION['login_inov_company_id']."'  and YEAR(b.date_created)='$date2'";  
                          }       
                         $rd= $conn->query($qry4); 
                          while($r4w = $rd->fetch_array(MYSQLI_ASSOC)):   
                          $tot4=!empty($r4w['tot4'])?$r4w['tot4']:0;  
                          ?>
                          <h2 class="topic-heading"><?php echo $tot4; ?></h2> 
                         <?php endwhile; ?>  
                        <h2 class="topic">Check & Action</h2> 
                    </div>  
                    <i class="fas fa-clipboard-check fa-3x" style="color: #FFFFFF;"></i> 
                </div> 
  
                <div class="box box4"> 
                    <div class="text"> 
                         <?php  
                       if($_SESSION['login_inov_jabatan']>=301){
                          $qry5 = "SELECT count(*) as tot5 FROM  project_final a  left Join project_list b on a.project_id=b.project_id 
                          WHERE a.approve_final3=1   and YEAR(b.date_created)='$date2'";  
                          }else{ 
                             $qry5 = "SELECT count(*) as tot5 FROM  project_final a  left Join project_list b on a.project_id=b.project_id 
                            WHERE a.approve_final3=1  and b.company_id='".$_SESSION['login_inov_company_id']."'  and YEAR(b.date_created)='$date2'";  
                          } 
                             $rd= $conn->query($qry5); 
                          while($r5w = $rd->fetch_array(MYSQLI_ASSOC)):   
                          $tot5=!empty($r5w['tot5'])?$r5w['tot5']:0;  
                          ?>
                        <h2 class="topic-heading"><?php echo $tot5; ?></h2> 
                         <?php endwhile; ?>  
                        <h2 class="topic">Final</h2> 
                    </div> 
                    <i class="fa fa-thumbs-up fa-3x" style="color: #FFFFFF;"></i>  
                </div>                 
        <?php } }else{  ?>
              <div class="box-container">  
                <div class="box box1"> 
                    <div class="text"> 
                        <?php  
                        if($_SESSION['login_inov_jabatan']>=301){
                          $tgl=date('Y');
                          $qry2 = "SELECT count(*) as tot2 FROM  project_plan a   left Join project_list b on a.project_id=b.project_id 
                          WHERE a.approve_plan3=1  and YEAR(b.date_created)='$tgl'";  
                        }else{
                          $tgl2=date('Y');
                          $qry2 = "SELECT count(*) as tot2 FROM  project_plan a   left Join project_list b on a.project_id=b.project_id 
                          WHERE a.approve_plan3=1 and b.company_id='".$_SESSION['login_inov_company_id']."'  and YEAR(b.date_created)='$tgl2'";  
                        }
                          $rd= $conn->query($qry2); 
                          while($r2w = $rd->fetch_array(MYSQLI_ASSOC)):   
                          $tot2=!empty($r2w['tot2'])?$r2w['tot2']:0;  
                          ?>
                          <h2 class="topic-heading"><?php echo $tot2; ?></h2> 
                         <?php endwhile; ?>  
                        <h2 class="topic">Plan</h2> 
                    </div> 
                    <i class="fas fa-edit fa-3x" style="color: #FFFFFF;"></i> 
                </div> 
  
                <div class="box box2"> 
                    <div class="text"> 
                        <?php  
                        if($_SESSION['login_inov_jabatan']>=301){
                          $tgl=date('Y');
                          $qry3 = "SELECT count(*) as tot3 FROM  project_do a  left Join project_list b on a.project_id=b.project_id 
                          WHERE a.approve_do3=1  and YEAR(b.date_created)='$tgl'";  
                           }else{         
                          $tgl2=date('Y');         
                            $qry3 = "SELECT count(*) as tot3 FROM  project_do a  left Join project_list b on a.project_id=b.project_id 
                            WHERE a.approve_do3=1  and b.company_id='".$_SESSION['login_inov_company_id']."'  and YEAR(b.date_created)='$tgl2'"; 
                           }
                          $rd= $conn->query($qry3); 
                          while($r3w = $rd->fetch_array(MYSQLI_ASSOC)):   
                          $tot3=!empty($r3w['tot3'])?$r3w['tot3']:0;  
                          ?>
                          <h2 class="topic-heading"><?php echo $tot3; ?></h2> 
                         <?php endwhile; ?>  
                        <h2 class="topic">Do</h2> 
                    </div> 
                    
                    <i class="fas fa-cogs fa-3x" style="color: #FFFFFF;"></i> 
                </div> 
  
                <div class="box box3"> 
                    <div class="text"> 
                    <?php  
                       if($_SESSION['login_inov_jabatan']>=301){
                          $tgl=date('Y');
                            $qry4 = "SELECT count(*) as tot4 FROM  project_check a  left Join project_list b on a.project_id=b.project_id 
                            WHERE a.approve_check3=1  and YEAR(b.date_created)='$tgl'";  
                          }else{
                          $tgl2=date('Y');
                            $qry4 = "SELECT count(*) as tot4 FROM  project_check a  left Join project_list b on a.project_id=b.project_id 
                            WHERE a.approve_check3=1  and b.company_id='".$_SESSION['login_inov_company_id']."'  and YEAR(b.date_created)='$tgl2'";  
                          }       
                         $rd= $conn->query($qry4); 
                          while($r4w = $rd->fetch_array(MYSQLI_ASSOC)):   
                          $tot4=!empty($r4w['tot4'])?$r4w['tot4']:0;  
                          ?>
                          <h2 class="topic-heading"><?php echo $tot4; ?></h2> 
                         <?php endwhile; ?>  
                        <h2 class="topic">Check & Action</h2> 
                    </div>  
                    <i class="fas fa-clipboard-check fa-3x" style="color: #FFFFFF;"></i> 
                </div> 
  
                <div class="box box4"> 
                    <div class="text"> 
                         <?php  
                       if($_SESSION['login_inov_jabatan']>=301){
                          $tgl=date('Y');
                          $qry5 = "SELECT count(*) as tot5 FROM  project_final a  left Join project_list b on a.project_id=b.project_id 
                          WHERE a.approve_final3=1   and YEAR(b.date_created)='$tgl'";  
                          }else{
                          $tgl2=date('Y');
                             $qry5 = "SELECT count(*) as tot5 FROM  project_final a  left Join project_list b on a.project_id=b.project_id 
                            WHERE a.approve_final3=1  and b.company_id='".$_SESSION['login_inov_company_id']."'  and YEAR(b.date_created)='$tgl2'";  
                          } 
                             $rd= $conn->query($qry5); 
                          while($r5w = $rd->fetch_array(MYSQLI_ASSOC)):   
                          $tot5=!empty($r5w['tot5'])?$r5w['tot5']:0;  
                          ?>
                        <h2 class="topic-heading"><?php echo $tot5; ?></h2> 
                         <?php endwhile; ?>  
                        <h2 class="topic">Final</h2> 
                    </div> 
                    <i class="fa fa-thumbs-up fa-3x" style="color: #FFFFFF;"></i>  
                </div>
             <?php   } ?>
            </div>   

            
            <div class="report-container"> 
                <div class="report-header"> 
                    <h5 class="recent-Articles">Project Progress List </h5>  
                         <?php if($_SESSION['login_inov_jabatan']=='208'){ ?>  
                           <a href="excel_dashboard.php" type="submit" name="submit" class="btn btn-outline-success border-success"  value="Excel"><i style="font-size:24px" class="fa">&#xf1c3;</i> Excel</a>
                          <?php } ?>
                </div>   <br/>
                <table id="table-fill" class="table table-striped table-bordered" style="width:100%">
                <thead  style="background-color:#0071BC">
                  <tr>
                    <th class="text-center;" style="font-color:white;font-size:16px;">No</th>
                    <th class="text-center" style="font-size:16px;">Company</th>
                    <th class="text-center" style="font-size:16px;">Teams</th>
                    <th class="text-center" style="font-size:16px;">Project</th>
                    <th class="text-center" style="font-size:16px;" width="15%">Plan</th>
                    <th class="text-center" style="font-size:16px;">Do</th>
                    <th class="text-center" style="font-size:16px;">Check &<br> Action</th>
                    <th class="text-center" style="font-size:16px;"  width="15%">Final</th> 
                  </tr>
                </thead>
                <tbody class="table-hover" style="font-size:12px;">
                <?php  
                    if(isset($_POST['but_search'])){ 
                      if( isset($_POST['myDropDown'])){       
                  $i=1;
                  $tgl=date('Y');
                  if($_SESSION['login_inov_jabatan']==305 || $_SESSION['login_inov_jabatan']==306 ){ 
                        $qry4 = "SELECT * FROM  project_list a 
                                left join company b on a.company_id=b.company_id 
                                left join team_list c on a.teams_id=c.teams_id 
                                WHERE  a.reject1=0 and a.reject2=0 and a.status_project IN (1,2,3,4,5) and YEAR(a.date_created)='$date2'
                                GROUP BY a.project_id
                      ";  }else{
                        $qry4 = "SELECT  *,a.date_created as tgl  FROM  project_list a 
                                left join team_list b on a.teams_id=b.teams_id  
                                left join m_dept c on b.dept_id=c.dept_id  
                                left join company d on b.company_id=d.company_id  
                                WHERE  a.reject1=0 and a.reject2=0 and a.status_project IN (1,2,3,4,5) and a.company_id='".$_SESSION['login_inov_company_id']."'  and YEAR(a.date_created)='$date2'
                                GROUP BY a.project_id "; 

                      } /*else{
                        $tgl2=date('Y');
                             $qry4 = "SELECT  *,a.date_created as tgl  FROM  project_list a 
                                left join team_list b on a.teams_id=b.teams_id  
                                left join m_dept c on b.dept_id=c.dept_id  
                                left join company d on b.company_id=d.company_id  
                                WHERE  a.reject1=0 and a.reject2=0 and a.status_project IN (1,2,3,4,5) and a.company_id='".$_SESSION['login_inov_company_id']."'  and YEAR(a.date_created)='$tgl2'
                                GROUP BY a.project_id "; 

                      }*/
                          $rd= $conn->query($qry4); 
                          while($r4w = $rd->fetch_array(MYSQLI_ASSOC)):  
                          $company_sub_name=!empty($r4w['company_sub_name'])?$r4w['company_sub_name']:'';  
                          $teams_name=!empty($r4w['teams_name'])?$r4w['teams_name']:'';    
                          $project_name=!empty($r4w['project_name'])?$r4w['project_name']:'';   
                          $project_id=!empty($r4w['project_id'])?$r4w['project_id']:'';   
                          $mentor=!empty($r4w['mentor'])?$r4w['mentor']:'';   
                          $date_created=!empty($r4w['date_created'])?$r4w['date_created']:'';   
                         
                          ?>
                  <tr>
                    <td class="text-center"><?php echo $i++; ?></td>
                    <td class="text-left" style="font-size:16px;"><?php echo $company_sub_name; ?></td>
                    <td class="text-left" style="font-size:16px;"><?php echo $teams_name; ?></td>
                    <td class="text-left" style="width:55%;font-size:16px;"><?php echo $project_name; ?></td>
                        <?php 
                         
                             
                         $qry = $conn->query("SELECT count(id) as tot,b.schedule_final,b.schedule_plan
                         FROM   project_list a left join schedule_time b on a.project_id=b.project_id    
                         where a.project_id='".$project_id."'  and YEAR(a.date_created)='$date2'"); //$where order by name asc
                         while($r1w= $qry->fetch_assoc()):
                               $prog= $r1w['tot']; 
                               $date1= $r1w['schedule_plan']; 
                               $date3= $r1w['schedule_final'];  /**/
        $qry1 = $conn->query("SELECT count(project_plan) as tot1, a.project_plan,a.approve_plan,a.approve_plan2,a.approve_plan3,a.date_approve_plan,a.date_approve_plan2,a.date_approve_plan3,a.reject,a.reject1,a.reject2 
                               FROM   project_plan a   left Join project_list b on a.project_id=b.project_id
                               where  a.project_id='".$project_id."' and a.reject=0 and a.reject1=0 and a.reject2=0  and YEAR(b.date_created)='$date2' "); //$where order by name asc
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
                               where  a.project_id='".$project_id."'  and a.reject=0 and a.reject1=0 and a.reject2=0  and YEAR(b.date_created)='$date2'" ); //$where order by name asc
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
                               where  a.project_id='".$project_id."'  and a.reject=0 and a.reject1=0 and a.reject2=0  and YEAR(b.date_created)='$date2'"); //$where order by name asc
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
         $qry4 = $conn->query("SELECT count(project_final) as tot4,a.project_final,a.approve_final,a.approve_final1,a.approve_final2,a.approve_final3,a.date_approve_final,a.date_approve_final2,a.date_approve_final3,a.reject_final,a.reject_final1,a.reject_final2  
                                 FROM   project_final  a  left Join project_list b on a.project_id=b.project_id
                                 where  a.project_id='".$project_id."' and a.reject_final=0 and a.reject_final1=0 and a.reject_final2=0  and YEAR(b.date_created)='$date2'"); //$where order by name asc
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
                            <td class="text-center"  style="border-right-style: hidden;">
                            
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
                                    <?php } ?>   
                                  </td>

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
                             <?php endwhile; ?>
                        </td>
                   
                <?php endwhile; }}else{ ?>
                    <?php   $i=1;
                  $tgl=date('Y');
                  if($_SESSION['login_inov_jabatan']==305 || $_SESSION['login_inov_jabatan']==306 ){ 
                        $qry4 = "SELECT * FROM  project_list a 
                                left join company b on a.company_id=b.company_id 
                                left join team_list c on a.teams_id=c.teams_id 
                                WHERE  a.reject1=0 and a.reject2=0 and a.status_project IN (1,2,3,4,5) and YEAR(a.date_created)='$tgl'
                                GROUP BY a.project_id
                      ";  }else{
                        $qry4 = "SELECT  *,a.date_created as tgl  FROM  project_list a 
                                left join team_list b on a.teams_id=b.teams_id  
                                left join m_dept c on b.dept_id=c.dept_id  
                                left join company d on b.company_id=d.company_id  
                                WHERE  a.reject1=0 and a.reject2=0 and a.status_project IN (1,2,3,4,5) and a.company_id='".$_SESSION['login_inov_company_id']."'  and YEAR(a.date_created)='$tgl'
                                GROUP BY a.project_id "; 

                      }  
                          $rd= $conn->query($qry4); 
                          while($r4w = $rd->fetch_array(MYSQLI_ASSOC)):  
                          $company_sub_name=!empty($r4w['company_sub_name'])?$r4w['company_sub_name']:'';  
                          $teams_name=!empty($r4w['teams_name'])?$r4w['teams_name']:'';    
                          $project_name=!empty($r4w['project_name'])?$r4w['project_name']:'';   
                          $project_id=!empty($r4w['project_id'])?$r4w['project_id']:'';   
                          $mentor=!empty($r4w['mentor'])?$r4w['mentor']:'';   
                          $date_created=!empty($r4w['date_created'])?$r4w['date_created']:'';   
                         
                          ?>
                  <tr>
                    <td class="text-center"><?php echo $i++; ?></td>
                    <td class="text-left" style="font-size:16px;"><?php echo $company_sub_name; ?></td>
                    <td class="text-left" style="font-size:16px;"><?php echo $teams_name; ?></td>
                    <td class="text-left" style="width:55%;font-size:16px;"><?php echo $project_name; ?></td>
                        <?php 
                         
                             
                         $qry = $conn->query("SELECT count(id) as tot,b.schedule_final,b.schedule_plan
                         FROM   project_list a left join schedule_time b on a.project_id=b.project_id    
                         where a.project_id='".$project_id."'  and YEAR(a.date_created)='$tgl'"); //$where order by name asc
                         while($r1w= $qry->fetch_assoc()):
                               $prog= $r1w['tot']; 
                               $date1= $r1w['schedule_plan']; 
                               $date3= $r1w['schedule_final'];  /**/
        $qry1 = $conn->query("SELECT count(project_plan) as tot1, a.project_plan,a.approve_plan,a.approve_plan2,a.approve_plan3,a.date_approve_plan,a.date_approve_plan2,a.date_approve_plan3,a.reject,a.reject1,a.reject2 
                               FROM   project_plan a   left Join project_list b on a.project_id=b.project_id
                               where  a.project_id='".$project_id."' and a.reject=0 and a.reject1=0 and a.reject2=0  and YEAR(b.date_created)='$tgl' "); //$where order by name asc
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
                               where  a.project_id='".$project_id."'  and a.reject=0 and a.reject1=0 and a.reject2=0  and YEAR(b.date_created)='$tgl'" ); //$where order by name asc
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
                               where  a.project_id='".$project_id."'  and a.reject=0 and a.reject1=0 and a.reject2=0  and YEAR(b.date_created)='$tgl'"); //$where order by name asc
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
         $qry4 = $conn->query("SELECT count(project_final) as tot4,a.project_final,a.approve_final,a.approve_final1,a.approve_final2,a.approve_final3,a.date_approve_final,a.date_approve_final2,a.date_approve_final3,a.reject_final,a.reject_final1,a.reject_final2  
                                 FROM   project_final  a  left Join project_list b on a.project_id=b.project_id
                                 where  a.project_id='".$project_id."' and a.reject_final=0 and a.reject_final1=0 and a.reject_final2=0  and YEAR(b.date_created)='$tgl'"); //$where order by name asc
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
                            <td class="text-center"  style="border-right-style: hidden;">
                            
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
                                    <?php } ?>   
                                  </td>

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
                             <?php endwhile; ?>
                        </td>
                   
                             <?php endwhile; ?>

               <?php  }    ?>
                  </tr>
              </tbody>
              </table>            
            </div>
            </div> 
      </div>  
</section>  

<?php  $qry2 = "SELECT count(*) as cnt FROM  review_table  
                      where  username ='".$_SESSION['login_inov_emp']."'"; 
                      $rs = $conn->query($qry2); 
                      while($rxw = $rs->fetch_array(MYSQLI_ASSOC)):   ?>
                <?php if($rxw['cnt']==0){ ?>   
      <script type="text/javascript">
         $(window).on('load', function() {
              $('#review_modal').modal('show');
           });
      </script> 
      <?php }else{
         } ?>  
    <?php  endwhile; ?>  

<script>
function mOver(obj) {
  obj.innerHTML = "Thank You"
}
/*
function mOut(obj) {
  obj.innerHTML = "Mouse Over Me"
}*/
</script>

<!--
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
 <link rel="stylesheet" href="https://cdn.datatables.net/rowgroup/1.4.1/css/rowGroup.dataTables.min.css"> 
 <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
                                         
 <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap.min.css">
 <link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.3.2/css/fixedHeader.bootstrap.min.css">
 <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap.min.css">
 <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
   
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
 <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
 <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
 <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>
 <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
 <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
 <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
 <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
 <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>
 
 <script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>

<script src="https://nightly.datatables.net/js/jquery.dataTables.js"></script>

<link href="https://nightly.datatables.net/rowgroup/css/rowGroup.dataTables.css?_=bc3763029fa6dfaf4c947ef25f079107.css" rel="stylesheet" type="text/css" />
<script src="https://nightly.datatables.net/rowgroup/js/dataTables.rowGroup.js?_=bc3763029fa6dfaf4c947ef25f079107"></script>

<script src="//code.jquery.com/jquery-1.12.4.js"></script>

<script src="https://see1st.com/doc/js/DataTables-1.10.16/media/js/jquery.dataTables.js"></script> 
<script src="https://see1st.com/doc/js/DataTables-1.10.16/extensions/Responsive/js/dataTables.responsive.js"></script> 
<script src="https://see1st.com/doc/js/DataTables-1.10.16/extensions/RowGroup/js/dataTables.rowGroup.js"></script>--> 

<script>
$(document).ready(function(){
  $('[data-toggle="tooltip"]').tooltip();
});
$('[data-toggle="tooltip"]').each(function() {
    $(this).data('bs.tooltip').options.placement = 'right';
});

</script>


<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <script src="dist/dist/select2-master/jquery-2.1.4.min.js"></script>
<script src="dist/dist/select2-master/dist/js/select2.min.js"></script> 

<script src="dist/dist/js/datatable/jquery.dataTables.min.js"></script> 
<script src="dist/dist/js/datatable/dataTables.rowGroup.min.js"></script>  
<script src="dist/dist/js/datatable/dataTables.responsive.min.js"></script>    
 	
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css"> 
 <script>
        let menuicn = document.querySelector(".menuicn"); 
        let nav = document.querySelector(".navcontainer"); 
        
        menuicn.addEventListener("click", () => { 
            nav.classList.toggle("navclose"); 
        })
    </script>
    <script>
function createTextCursor(event){
  let el = document.getElementById("hoveringText");
    el.style.top = event.clientY + "px";
    el.style.left = event.clientX + "px";
}

document.getElementById("main").addEventListener('mousemove', createTextCursor);
    </script> 

<script type="text/javascript">  
 new DataTable('#table-fill', {
    order: [[1, 'asc']],
    pageLength:5,
    responsive: true,   
    info: false,
    ordering: false,
    rowGroup: {
        dataSrc:  [1,2]  ,
    },
    columnDefs: [ 
                     { targets: [1, 2], visible: false }, 
                    { targets: '_all', visible: true } , 
                    { 
                    targets: 3 
                     }
                ]  ,
});

/*  new DataTable('#table-fill', {   
    fixedHeader: true, 
    responsive: true,   
    filter: true,
    info: false,
    ordering: false,
    select: true,
    paging: true,
    autoWidth: true ,
    searching: true,
    deferRender: false , 
    rowGroup: {
            dataSrc: [1, 2]   ,
            startRender: function(rows, group) {
                return $('<tr class="group group-start"><td style="background-color: #C7DFFF;font-size:16px;font-weight:bold" colspan="6">' + group + '</td></tr>');
            }
          },
    columnDefs: [ 
                    { targets: [0, 1, 2], visible: false }, 
                    { targets: '_all', visible: true } , 
                    {
                    render: function (data, type, full, meta) {
                        return "<div class='text-wrap width-200'>" + data + "</div>";
                    },
                    targets: 3
                     }
                ]  ,
    order: [ 1, 'asc' ],
    rowReorder: {
        selector: 'td:nth-child(1)'
    }
});
new $.fn.dataTable.FixedHeader( table ); */
    </script> 

<script type="text/javascript">  
$(document).ready(function() {
    $('#table-fill').DataTable( {
        responsive: true,
        order: [[3, 'asc']],
        rowGroup: {
            dataSrc: 3
        }
    } );
} );
    </script> 
<script> 
/*$(document).ready(function() {
    var table = $('#table-fill').DataTable( {
        responsive: true, 
        autoWidth: true ,
        filter: true,
        info: false,
        ordering: false,
        paging: false,
        searching: true,
        deferRender: true 
    } );
 
    new $.fn.dataTable.FixedHeader( table );
} );*/
    </script> 
<script> 
/*$('#table-fill').dataTable({
  bAutoWidth: false, 
  aoColumns : [
    { sWidth: '15%' },
    { sWidth: '15%' },
    { sWidth: '15%' },
    { sWidth: '15%' },
    { sWidth: '15%' }
  ]
});*/
    </script>