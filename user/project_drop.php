<?php 
include 'db_connect.php' ;
 $pages=19; ?>    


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
  max-width: 1250px; 
 /* margin: 70px auto 0px auto; */
  background-color: #ffffff; 
  border-radius: 30px; 
  box-shadow: 3px 3px 10px rgb(188, 188, 188); 
  padding: 0px 20px 20px 20px;  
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
  border-bottom: 2px solid rgba(0, 20, 151, 0.59); 
} 
  
.recent-Articles { 
  font-size: 30px; 
  font-weight: 600; 
  color: #6B3AAF; 
} 
  
.view { 
  height: 35px; 
  width: 90px; 
  border-radius: 8px; 
  background-color: #8065A7; 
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
  background: #624769;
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
 
th {
  color:#D5DDE5;;
  background:#5F3C88;
  border-bottom:4px solid #9ea7af;
  border-right: 1px solid #343a45;
  font-size:16px;
  font-weight: 600;
  padding:24px;
  text-align:left;
  text-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
  vertical-align:middle;
}
table.dataTable thead {background-color:#5F3C88}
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
</style>
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<script src="../config/js/jquery.dataTables.min.js"></script>
 <script src="../config/js/dataTables.bootstrap.min.js"></script>		
 <link rel="stylesheet" href="../config/css/dataTables.bootstrap.min.css" />
 <script src="../config/js/ajax.js"></script>	
 <link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet">            
 

 <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>
 <section style="padding-bottom: 160px; width: auto; margin: 0 auto;"> 
      <div class="scrollable">
                <div class="row" style="background-color:#D1D1D1;">
                      <div class="column side" style="background-color:#D1D1D1;">
                          <br> 
                            <b><span class="d-flex justify-content-center">Project Drop</span></b> <br> 
                            <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                            <img  class="shape-fill" src="../assets/img/reshot-illustration-team-planning-P437ZH82JA.svg" fill="none" width="206px" height="164px">
                            </a> </center><br></span>  
                            <?php include 'sidenav.php';?> 
                      </div> 
                      <div class="column middle"  style="background-color:#E5E5E5;position:relative;">    
                           

                            <div class="report-container"> 
                <div class="report-header"> 
                    <h3 class="recent-Articles">PROJECT DROP</h3>  
                </div>  <br>
                              <div class="slideshow-container "> 
                                  <div class="mySlides">  
                                    <div class="row">          
<div style="height:550px;max-width:100%;overflow:auto;overflow-x: hidden;">
                                  <table id="example" class="table table-striped  table-bordered data-table-export table-hover" width="100%" cellspacing="0">
                        <thead  style="background-color:#0071BC"> 
                            <tr> 
                                <th style="text-align:center;font-weight: bold;color:#FFFFFF;">Project ID</th>
                                <th style="text-align:center;font-weight: bold;color:#FFFFFF;">Project Title</th>
                                <th style="text-align:center;font-weight: bold;color:#FFFFFF;">Company</th>
                                <th style="text-align:center;font-weight: bold;color:#FFFFFF;">Leader</th>  
                                <th style="text-align:center;font-weight: bold;color:#FFFFFF;">Team Name</th>  
                                <th style="text-align:center;font-weight: bold;color:#FFFFFF;">Date Created</th>  
                                <!--<th style="background-color:teal">Action</th>-->
                            </tr>
                        </thead> 
                        <tbody><?php
                                    $i = 1;
                                    //$stat = array("Pending","Started","On-Progress","On-Hold","Over Due","Done");
                                    $where = "";
                                    if($_SESSION['login_jabatan'] == 206){
                                        $where = " where manager_id = '{$_SESSION['login_id']}' ";
                                    }elseif($_SESSION['login_jabatan'] == 3){
                                        $where = " where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
                                    }
                                    $qry = $conn->query("SELECT *,b.date_created as tgl  FROM project_list b 
                                    LEFT JOIN company c ON b.company_id=c.company_id    
                                    LEFT JOIN team_list d ON d.teams_id=b.teams_id 
                                    WHERE FLOOR(DATEDIFF(CURRENT_DATE, b.date_created))=30 ");
                                    while($row= $qry->fetch_assoc()):   
                                    $company_sub_name=  $row['company_sub_name']; 
                                    $description=  $row['descrip'];  
                                    $teams_name=  $row['teams_name'];
                                    $teams_id=  $row['teams_id'];
                                    $project_name=  $row['project_name'];
                                    $project_id=  $row['project_id']; 
                                    $approve1=$row['approve1'];
                                    $date_approve1=$row['date_approve1'];
                                    $description1=  $row['description1'];
                                    $date_approve2=$row['date_approve2'];
                                    $description2=  $row['description2']; 
                                    $leader_id=  $row['leader_id'];  
                                    $tgl=  $row['tgl'];  

                                    ?> 
                                     <?php 
                                    $now = time(); // or your date as well
                                    $your_date = strtotime($tgl);
                                    $datediff = $now - $your_date; 
                                    $tgl2= round($datediff / (60 * 60 * 24)); 
                                    ?>
                                    <tr> 
                            <td style="background-color:#FFFED4"><?php echo $project_id; ?></td>
                            <td style="background-color:white"><?php echo $project_name; ?></td>
                            <td style="background-color:white"><?php echo $company_sub_name; ?></td> 
                            <?php 
                                  $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$leader_id'");
                                  while($raw= $teams->fetch_assoc()):
                            ?>
                                <td style="background-color:white"><?php echo $raw['employee_name']; ?></td>
                                <?php endwhile; ?>
                            <td style="background-color:white"><?php echo $row['teams_name']; ?></td>
                            <td class="center" style="background-color:white"> <?php echo date('Y-m-d',strtotime($tgl)); ?></td>
                        <!--    <td style="background-color:white">
                            <button   class="btn btn-outline-danger border-danger" data-toggle="modal" data-target="#modal<?php echo $project_id; ?>">View</button>
                            </td>-->
                                  </tr>
                    <?php endwhile; ?>
                                  </table><div class="row">
                             <!-- <div class="col-sm-6">
                                <button   class="btn btn-outline-danger border-danger" data-toggle="modal" data-target="#modalAdd">Add Drop Project</button>
                              </div>  -->
                          </div>   
                                    </div>   
                                  </div>   
                              </div>   
                          
              
                              <div class="modal" id="modalAdd" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog  modal-xl">
                                  <div class="modal-content">
                                      <div class="modal-header bg-success">
                                          <h5 class="modal-title" id="exampleModalLabel">Add Project Drop </h5>
                                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                              <span aria-hidden="true">&times;</span>
                                          </button>
                                      </div> 
                                      <div class="modal-body">  
                                        <form class="feedback" action="add_drop_project.php" name="feedback" method="POST"   enctype="multipart/form-data"  >                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              
                                        
                                          <div class="col container-padding">    
                                              <div class="row"> 
                                                  <div class="col-sm-6">
                                                      <h6><p style="color:green"><b>Project DROP</b></p></h6>
                                                  </div> 
                                                </div>   
                                                <div class="col-md-8"> 
                                                    <div class="inputText">Project List</div> 
                                                    <select class="form-control  form-select-solid" name="project_idx" id="project_idx" required>
                                                        <option value=""></option>
                                                        <?php
                                                        $fakultas = mysqli_query($conn,"select project_name,project_id from project_list WHERE project_id NOT IN ( SELECT project_id FROM project_drop WHERE drop_status=1);");
                                                        while($f = mysqli_fetch_array($fakultas)){
                                                        ?>
                                                        <option value="<?php echo $f['project_id'] ?>"><?php echo $f['project_name']; ?></option>
                                                        <?php } ?>
                                                    </select>  
                                                    <br>
                                              </div>  
                                                <div class="d-flex justify-content-left align-items-center">
                                                    <div class="col-md-12"> 
                                                        <div id="project-data"></div>
                                                    </div>
                                                </div> 
                                                <div class="col-md-12">   
                                                    <div class="col-md-12"> 
                                                        <div class="inputText">Drop Description</div>
                                                          <textarea type="text" class="form-control w3-select" col="3" id="description" name="description"  placeholder="Drop Statement"></textarea>
                                                    </div>     
                                                </div> 
                                                <div class="row">
                                                  <div class="col-12">
                                                      <br>   
                                                      <div class="modal-footer">
                                                      <button type="submit" class="btn btn-outline-danger border-danger"   name="submit" >DROP</button> 
                                                        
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
</section>
  <!--
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <script src="dist/dist/select2-master/jquery-2.1.4.min.js"></script>
<script src="dist/dist/select2-master/dist/js/select2.min.js"></script> 
 
<script src="dist/dist/js/datatable/jquery.dataTables.min.js"></script> 
<script src="dist/dist/js/datatable/dataTables.rowGroup.min.js"></script>  
<script src="dist/dist/js/datatable/dataTables.responsive.min.js"></script>    
 	
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css">  -->
 
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>  
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>  
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap.min.js"></script>  
<script src="https://cdn.datatables.net/fixedheader/3.3.2/js/dataTables.fixedHeader.min.js"></script>  
<script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>  
<script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap.min.js"></script>  
<script>
    $(document).ready(function() {
    $('.teams_member').select2();
});
</script>
<script> 
</script>
<script>
$('#example').dataTable({
  order: [[0, 'asc']],
    responsive: true, 
    filter: true,
    info: false,
    ordering: false,
    paging: true,
    autoWidth: false ,
    searching: true,
    deferRender: true ,  
    rowGroup: {
        dataSrc: [1]
    }, 
    columnDefs: [
        {
            targets: [0, 1],
            visible: true
        }
    ] 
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