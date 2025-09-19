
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
  
.report-container { 
  min-height: 300px; 
  max-width: 1200px; 
  margin: 30px auto 0px auto; 
  background-color: #ffffff; 
 /* border-radius: 30px; */
  box-shadow: 3px 3px 10px rgb(188, 188, 188); 
  padding: 0px 20px 20px 20px;  
  /*transition: transform 0.3s ease-in-out; 
  justify-content: space-around; 
  transform: scale(0.98); */
  
  display: flex; 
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


/*** Table Styles **/

.table-fill {
  background: #0071BC;
  border-radius:3px;
  border-collapse: collapse;
  border: 1px solid #FFFFFF;
  height: 320px;
  margin: auto;
  max-width: 600px;
  padding:5px;
  width: 100%;
  box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
  animation: float 5s infinite;
  transition:0.5s ease-in;

  
  display: flex; 
  justify-content: space-evenly; 
  align-items: center; 
  flex-wrap: wrap; 
  gap: 50px; 
}
 
th {
  /*color:#9ea7af;;*/
  background:#0071BC;
  border-bottom:4px solid #9ea7af;
  border-right: 1px solid #FFFFFF;
  font-size:20px;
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
  border-bottom: 1px solid #C1C3D1;
 /* color:#666B85;*/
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
  font-size:18px;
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
#table-fill tr td {
    height: 50px;
}
</style>


<style>
table thead th { color: white; font-size:16pt; }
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

span { border-radius:18px;padding:8px 13px;text-align:center; }
.red { background:#FC3604;color:white;top: 5px; position: relative; }
.yellow {background:yellow;color:white;top: 5px; position: relative; }
.green { background:teal;color:white;top: 5px; position: relative; }
.blue { background:blue; color:white;top: 5px; position: relative;}
.gray { background:#ADADAD; color:white;top: 5px; position: relative;}

</style>

<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<script src="config/js/jquery.dataTables.min.js"></script>
 <script src="config/js/dataTables.bootstrap.min.js"></script>		
 <link rel="stylesheet" href="config/css/dataTables.bootstrap.min.css" />
 <script src="config/js/ajax.js"></script>	
 <link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet">            
 
  <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css" rel="stylesheet"> 

  <link rel="stylesheet" href="http://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.css" />
<script src="http://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.js"></script> 

 <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
 <link rel="stylesheet" href="https://cdn.datatables.net/rowgroup/1.4.1/css/rowGroup.dataTables.min.css"> 
 <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<section> 
<div class="scroll" style="height:550px;max-width:100%;overflow:auto;overflow-x: hidden;"> 
      <div class="row" style="background-color:#D1D1D1;">
          <div class="column side" style="background-color:#D1D1D1;">
            <br>
            <b><span class="d-flex justify-content-center">Dashboard</span></b> <br> 
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                    <img  class="element" src="assets/img/reshot-illustration-team-solving-puzzle-YB3WFGVPD5 (1).svg" width="206px" height="244px">
                   </center></span> <br>  
                 <?php include 'sidenav_dashboard.php';?>
          </div>   
  <div class="column middle"  style="background-color:#D1D1D1;position:relative;">    
  <div class="col">  
            
            <div class="box-container"> 
  
                <div class="box box1"> 
                    <div class="text"> 
                        <?php  
                          $qry2 = "SELECT count(*) as tot2 FROM  project_plan a  left Join project_list b on a.project_id=b.project_id
                                   WHERE b.company_id='".$_SESSION['login_company_id']."'";  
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
                          $qry3 = "SELECT count(*) as tot3 FROM  project_do a  left Join project_list b on a.project_id=b.project_id
                          WHERE b.company_id='".$_SESSION['login_company_id']."'";  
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
                          $qry4 = "SELECT count(*) as tot4 FROM  project_check a  left Join project_list b on a.project_id=b.project_id
                          WHERE b.company_id='".$_SESSION['login_company_id']."'";  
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
                          $qry5 = "SELECT count(*) as tot5 FROM  project_final a  left Join project_list b on a.project_id=b.project_id
                          WHERE b.company_id='".$_SESSION['login_company_id']."'";  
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
            </div> 
<!--<div id="chartContainer" class="chart-js" style="position: relative; height:60vh; width:70vw"></div>
<script src="https://cdn.canvasjs.com/canvasjs.min.js"> </script>
                          -->
<script type="text/javascript">
/*window.onload = function () {

var chart = new CanvasJS.Chart("chartContainer", {
	theme: "light1", // "light2", "dark1", "dark2"
	animationEnabled: true, // change to true		
	title:{
		text: "Company Project"
	},
	data: [
	{
		// Change type to "bar", "area", "spline", "pie",etc.
		type: "column",
		dataPoints: [
            <?php   $qry4 = "SELECT count(a.project_id) as tot4,b.company_sub_name FROM  project_list a left join company b on a.company_id=b.company_id group by b.company_id";  
                          $rd= $conn->query($qry4); 
                          while($r4w = $rd->fetch_array(MYSQLI_ASSOC)):   
                          $tot4=!empty($r4w['tot4'])?$r4w['tot4']:0;   
                          $company_sub_name=!empty($r4w['company_sub_name'])?$r4w['company_sub_name']:'';    ?>
			{ label: "<?php echo $company_sub_name; ?>",  y:  <?php echo $tot4; ?>  },
            <?php endwhile; ?>
		]
	}
	]
});
chart.render();

}*/
</script>
<style> 
.greenStriped {
  background-color: green !important;
  background: repeating-linear-gradient( -55deg, #488214, #488214 5px, #3F602B 5px, #3F602B 10px);
  color: #FFF;
  font-weight: bold;
}
</style>

            <div class="report-container"> 
                <div class="report-header"> 
                    <h5 class="recent-Articles">Project Progress List</h5>  
                </div>  
              <!--  <div class="report-body"> 
                    <div class="report-topic-heading"> 
                        <h3 class="t-op" style="text-align:center;font-weight: bold;color:#442C50;"><center>Company</center></h3> 
                        <h3 class="t-op" style="text-align:center;font-weight: bold;color:#442C50;"><center>Team</center></h3> 
                        <h3 class="t-op" style="text-align:center;font-weight: bold;color:#442C50;"><center>Project</center></h3> 
                        <h3 class="t-op" style="text-align:center;font-weight: bold;color:#442C50;"><center>Date</center></h3> 
                    </div> 
  
                    <div class="items"> 
                        <div class="item1"> 
                            <h3 class="t-op-nextlvl"><?php echo $company_sub_name; ?></h3> 
                            <h3 class="t-op-nextlvl label-tag"><?php echo $teams_name; ?></h3> 
                            <h3 class="t-op-nextlvl"><?php echo $project_name; ?></h3> 
                            <h3 class="t-op-nextlvl"><?php echo $date_created; ?></h3> 
                        </div> 
  
                        
                    </div>
                </div>-->

                <div style="height:550px;max-width:100%;overflow:auto;overflow-x: hidden;">
                <table id="table-fill" class="table table-striped table-bordered" style="width:100%">
                <thead  style="background-color:#0071BC">
                  <tr>
                    <th class="text-center;"style="font-color:white;">No</th>
                    <th class="text-center">Company</th>
                    <th class="text-center">Teams</th>
                    <th class="text-center">Project</th>
                    <th class="text-center">PDCA Progress</th>
                    <th class="text-center">Date</th> 
                  </tr>
                </thead>
                <tbody class="table-hover">
                <?php  
                  $i=1;
                      $qry4 = "SELECT * FROM  project_list a 
                                  left join company b on a.company_id=b.company_id 
                                  left join team_list c on a.teams_id=c.teams_id 
                                  WHERE a.company_id='".$_SESSION['login_company_id']."' and a.status_project IN (1,2,3,4)
                        ";  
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
                    <td class="text-left"><?php echo $company_sub_name; ?></td>
                    <td class="text-left"><?php echo $teams_name; ?></td>
                    <td class="text-left"><?php echo $project_name; ?></td>
                    <td class="text-center"  style="width: 25%;">
                        <?php 
                           $qry = $conn->query("SELECT count(id) as tot,b.schedule_final,b.schedule_plan
                                            FROM   project_list a left join schedule_time b on a.project_id=b.project_id    
                                            where a.project_id='".$project_id."' and a.company_id='".$_SESSION['login_company_id']."'"); //$where order by name asc
                                            while($r1w= $qry->fetch_assoc()):
                                                  $prog= $r1w['tot']; 
                                                  $date1= $r1w['schedule_plan']; 
                                                  $date2= $r1w['schedule_final'];  /**/
                           $qry1 = $conn->query("SELECT count(project_plan) as tot1, a.project_plan,a.approve_plan2,a.approve_plan3,a.reject1,a.reject2 
                                                  FROM   project_plan a   left Join project_list b on a.project_id=b.project_id
                                                  where  a.project_id='".$project_id."' and b.company_id='".$_SESSION['login_company_id']."'"); //$where order by name asc
                                                      while($r1w= $qry1->fetch_assoc()):              
                                                        $project_plan= $r1w['project_plan']; 
                                                        $approve_plan2= $r1w['approve_plan2'];
                                                        $approve_plan3= $r1w['approve_plan3'];
                                                        $reject1= $r1w['reject1'];
                                                        $reject2= $r1w['reject2']; 
                                                        $tot1=!empty($r1w['tot1'])?$r1w['tot1']:0;           
                           $qry2 = $conn->query("SELECT count(project_do) as tot2,a.project_do,a.approve_do2,a.approve_do3,a.reject1,a.reject2 
                                                  FROM   project_do  a left Join project_list b on a.project_id=b.project_id
                                                  where  a.project_id='".$project_id."'  and b.company_id='".$_SESSION['login_company_id']."'" ); //$where order by name asc
                                                      while($r2w= $qry2->fetch_assoc()):          
                                                        $project_do= $r2w['project_do'];    
                                                        $approve_do2= $r2w['approve_do2'];
                                                        $approve_do3= $r2w['approve_do3'];
                                                        $reject1= $r2w['reject1'];
                                                        $reject2= $r2w['reject2'];       
                                                        $tot2=!empty($r2w['tot2'])?$r2w['tot2']:0;   
                            $qry3 = $conn->query("SELECT count(project_check) as tot3,a.project_check,a.approve_check2,a.approve_check3,a.reject1,a.reject2 
                                                  FROM   project_check  a  left Join project_list b on a.project_id=b.project_id
                                                  where  a.project_id='".$project_id."'  and b.company_id='".$_SESSION['login_company_id']."'"); //$where order by name asc
                                                      while($r3w= $qry3->fetch_assoc()):              
                                                        $project_check= $r3w['project_check'];  
                                                        $approve_check2= $r3w['approve_check2'];
                                                        $approve_check3= $r3w['approve_check3'];
                                                        $reject1= $r3w['reject1'];
                                                        $reject2= $r3w['reject2'];              
                                                        $tot3=!empty($r3w['tot3'])?$r3w['tot3']:0;   
                            $qry4 = $conn->query("SELECT count(project_final) as tot4,a.project_final,a.approve_final2,a.approve_final3,a.reject_final1,a.reject_final2  
                                                    FROM   project_final  a  left Join project_list b on a.project_id=b.project_id
                                                    where  a.project_id='".$project_id."'  and b.company_id='".$_SESSION['login_company_id']."'"); //$where order by name asc
                                                        while($r4w= $qry4->fetch_assoc()):           
                                                          $project_final= $r4w['project_final']; 
                                                          $approve_final2= $r4w['approve_final2'];
                                                          $approve_final3= $r4w['approve_final3'];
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
                                                         // echo $_SESSION['login_jabatan'];
                                                         // echo $hari1." hari";   
                               ?> 
                                    <?php if($tot1>0 && $project_plan!=''){?>
                                          <?php if( $approve_plan2==1 || $approve_plan3==1 && $reject1==1 || $reject2==1){   ?>
                                              <?php if($_SESSION['login_jabatan']==204){?>
                                              <a href="#"><span class="green"><b>P</b></span></a>
                                              <?php } else {?>
                                              <a href="./index_team.php?page=project_plan_email_approve&projects=<?php echo $project_id;?>&code=<?php echo $project_plan;?>&emp_id=<?php echo $_SESSION['login_emp'];?>"><span class="green"><b>P</b></span></a>
                                              <?php } ?> 
                                          <?php }elseif( $approve_plan2==0 || $approve_plan3==0 ||  $reject1==0   || $reject2==0){ ?>  
                                              <?php if( $_SESSION['login_jabatan']==204){?>
                                              <a href="#"><span class="red"><b>P</b></span></a>
                                              <?php } else {?>
                                              <a href="./index_team.php?page=project_plan_email_approve&projects=<?php echo $project_id;?>&code=<?php echo $project_plan;?>&emp_id=<?php echo $_SESSION['login_emp'];?>"><span class="red animation"><b>P</b></span></a>
                                              <?php } ?>
                                              <?php }else{ ?>
                                              <span class="gray">P</span>
                                              <?php } ?>
                                          <?php }else { ?><?php if( $hari1>0 ){ ?> 
                                            <span class="blue">P</span> <?php } else { ?><span class="gray">P</span><?php } ?>
                                    <?php } ?>    

                                   <?php if($tot2>0 && $project_do!=''){?>
                                        <?php if($approve_do2==1 || $approve_do3==1 && $reject1==1 || $reject2==1){   ?>
                                            <?php if($_SESSION['login_jabatan']==204){?>
                                                <a href="#"><span class="green"><b>D</b></span></a>
                                                <?php } else {?>
                                                <a href="./index_team.php?page=project_do_email_approve&projects=<?php echo $project_id;?>&code=<?php echo $project_do;?>&emp_id=<?php echo $_SESSION['login_emp'];?>"><span class="green">D</span></a> 
                                                <?php } ?> 
                                            <?php }elseif( $approve_do2==0 || $approve_do3==0 && $reject1==0 || $reject2==0){ ?>  
                                            <?php if( $_SESSION['login_jabatan']==204){?>
                                                <a href="#"><span class="red"><b>D</b></span></a>
                                                <?php } else {?>
                                                <a href="./index_team.php?page=project_do_email_approve&projects=<?php echo $project_id;?>&code=<?php echo $project_do;?>&emp_id=<?php echo $_SESSION['login_emp'];?>"><span class="red animation">D</span></a>
                                                <?php } ?> 
                                            <?php }else{ ?>
                                              <span class="gray">D</span>
                                            <?php } ?>
                                        <?php }else { ?><?php if( $hari2>0 ){ ?> 
                                                <span class="blue">D</span> <?php } else { ?><span class="gray">D</span><?php } ?>
                                     <?php } ?>   
                                   
                                      <?php if( $tot3>0 && $project_check<>'' ){?>
                                              <?php if($approve_check2==1 || $approve_check3==1 && $reject1==1 || $reject2==1){   ?>
                                                <?php if($_SESSION['login_jabatan']==204){?>
                                                    <a href="#"><span class="green"><b>C</b></span></a>
                                                    <?php } else {?>
                                                    <a href="./index_team.php?page=project_checkaction_email_approve&projects=<?php echo $project_id;?>&code=<?php echo $project_check;?>&emp_id=<?php echo $_SESSION['login_emp'];?>"><span class="green">C</span></a>
                                                   <?php } ?> 
                                                    <?php }elseif( $approve_check2==0 || $approve_check3==0 && $reject1==0 || $reject2==0){ ?>  
                                                      <?php if( $_SESSION['login_jabatan']==204){?>
                                                <a href="#"><span class="red"><b>C</b></span></a>
                                                <?php } else {?>
                                                   <a href="./index_team.php?page=project_checkaction_email_approve&projects=<?php echo $project_id;?>&code=<?php echo $project_check;?>&emp_id=<?php echo $_SESSION['login_emp'];?>"><span class="red animation">C</span></a>
                                                   <?php } ?> 
                                                   <?php }else{ ?>  
                                              <span class="gray">C</span>
                                              <?php } ?>
                                        <?php }else { ?><?php if( $hari3>0 ){ ?> 
                                                <span class="blue">C</span> <?php } else { ?><span class="gray">C</span><?php } ?>
                                        <?php } ?>   


                                        <?php if($tot4>0 && $project_final<>'' ){?>
                                            <?php if($approve_final2==1 || $approve_final3==1 && $reject_final1==1 || $reject_final2==1){   ?>
                                              <?php if($_SESSION['login_jabatan']==204){?>
                                                    <a href="#"><span class="green"><b>A</b></span></a>
                                                    <?php } else {?>
                                                    <a href="./index_team.php?page=project_final_email_approve&projects=<?php echo $project_id;?>&code=<?php echo $project_final;?>&emp_id=<?php echo $_SESSION['login_emp'];?>"><span class="green">A</span></a>
                                                    <?php } ?> 
                                               <?php } elseif($approve_final2==0 || $approve_final3==0 && $reject_final1==0 || $reject_final2==0){   ?>
                                                <?php if($_SESSION['login_jabatan']==204){?>
                                                    <a href="#"><span class="red"><b>A</b></span></a>
                                                    <?php } else {?>
                                                    <a href="./index_team.php?page=project_final_email_approve&projects=<?php echo $project_id;?>&code=<?php echo $project_final;?>&emp_id=<?php echo $_SESSION['login_emp'];?>"><span class="red animation">A</span></a>
                                                    <?php } ?> 
                                                    <?php }else{ ?>  
                                                    <span class="gray">A</span>
                                                    <?php } ?>
                                           <?php }else { ?><?php if( $hari4>0 ){ ?> 
                                                <span class="blue">A</span> <?php } else { ?><span class="gray">A</span><?php } ?>
                                        <?php } ?>   

                            <?php endwhile; ?>
                            <?php endwhile; ?>
                            <?php endwhile; ?>
                            <?php endwhile; ?>  
                             <?php endwhile; ?>
                             <?php endwhile; ?>
                        </td>
                    <td class="text-center"><?php echo  date('d-m-Y', strtotime($date_created)); ?></td> 
                  </tr>
                <?php endwhile; ?>
              </tbody>
              </table>            
            </div>
            </div> 
      </div>  
</section>  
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
 <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>--> 
 
 <script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>

<link href="https://nightly.datatables.net/css/jquery.dataTables.css" rel="stylesheet" type="text/css" />
<script src="https://nightly.datatables.net/js/jquery.dataTables.js"></script>

<link href="https://nightly.datatables.net/rowgroup/css/rowGroup.dataTables.css?_=bc3763029fa6dfaf4c947ef25f079107.css" rel="stylesheet" type="text/css" />
<script src="https://nightly.datatables.net/rowgroup/js/dataTables.rowGroup.js?_=bc3763029fa6dfaf4c947ef25f079107"></script>

 <script>
        let menuicn = document.querySelector(".menuicn"); 
        let nav = document.querySelector(".navcontainer"); 
        
        menuicn.addEventListener("click", () => { 
            nav.classList.toggle("navclose"); 
        })
    </script>
    <script>
  /*  $(document).ready(function() { 
  $('#table-fill').DataTable({
    "paging": true,
    "autoWidth": true,
    "columnDefs": [{
      "targets": 3,
      "createdCell": function(td, cellData, rowData, row, col) {
        if (cellData == 'Planned') {
          var rowIndex = row+1;
          $($('#example tbody tr:nth-child('+rowIndex+')')).addClass('greenStriped');
        }
      }
    }]
  });
});*/
    </script>


<script type="text/javascript">
/**/ new DataTable('#table-fill', {   
    responsive: true,  
    filter: true,
    info: false,
    ordering: false,
    paging: true,
    autoWidth: true ,
    searching: true,
    deferRender: false ,  
   /* rowGroup: {
        dataSrc: [3,1]
    }, 
    */
    rowGroup: {
            dataSrc: [2, 3]  
          },
    columnDefs: [ 
                    { targets: [0, 2,3], visible: false }, 
                    { targets: '_all', visible: true } 
                ]  ,
    rowReorder: {
        selector: 'td:nth-child(1)'
    }
});
new $.fn.dataTable.FixedHeader( table );
    </script> 

<script type="text/javascript"> 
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