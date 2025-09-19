<?php 
include 'db_connect.php' ;
 $pages=19; ?>    
 <!DOCTYPE html>
<html>
  <head>
    <script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>

    <link href="https://nightly.datatables.net/css/jquery.dataTables.css" rel="stylesheet" type="text/css" />
    <script src="https://nightly.datatables.net/js/jquery.dataTables.js"></script>

    <link href="https://nightly.datatables.net/rowgroup/css/rowGroup.dataTables.css?_=bc3763029fa6dfaf4c947ef25f079107.css" rel="stylesheet" type="text/css" />
    <script src="https://nightly.datatables.net/rowgroup/js/dataTables.rowGroup.js?_=bc3763029fa6dfaf4c947ef25f079107"></script>
    
    <meta charset=utf-8 />
    <title>DataTables - JS Bin</title>
    
 <style> 
 
 .column,.col1,.col2  { 
   position: relative;
     height:50%;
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
   width: 50%;
   float: right;
 }
 .container-padding {
   padding: 1em 2%;
     margin-left:100px;
 }
 
 .container-madding { 
   padding: 1em 1%;
     margin-top:85px;
 }
 
 .grid_image {
   width:50%;
   height:50%;
   object-fit:cover;
   transition:0.5s ease-in;
   margin-top:60px;
     position: relative;
     top: -Xpx;
     z-index: 99;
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
     margin-top:-65px;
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
     margin-top:-65px;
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
 </style>
   
 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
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
 </style>  
   
  <style>  
 th:first-child + th + th,
 td:first-child + td + td {
   display:none;
 }
 
 tr.group,
 tr.group:hover {
     background-color: #ddd !important;
 } 
 
 </style>
  </head>
  <body>
  <section> 
    <div class="row" style="background-color:#ebfff0;">
        <div class="col1" style="background-color:#ebfff0;">
                   <br>
                    <b><span class="d-flex justify-content-center">Team Register</span></b> <br>
                    <span class="ms-1 d-none d-sm-inline"><center><a href="">  
                    <img  class="hover1" src="assets/img/Icon_Team.svg" width="206px" height="134px">
                
                </a>   </center><br></span>
                     
                    <a href="./index_team.php?page=team_register&pages=26" class="d-flex justify-content-center">
                    <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </svg></span>&nbsp;<span class="d-flex"> Create New Team</span>
                    </a>  
                    </a>    <a href="./index_team.php?page=team_list&pages=8" class="d-flex justify-content-center">
                    <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </svg></span>&nbsp;<span class="d-flex"> Team List</span>
                    </a>  
                 </div> 
                    <div class="col2"  style="background-color:#ebf2df;position:relative;">   
                   
   
        <div class="col width-6 container-padding">  
            <div class="row">
                <div class="col-sm-6">
                    <h6><p style="color:green"><b>Team List</b></p></h6>
                </div>
            </div>  
        </div>   
<table id="example" class="display" style="width:100%">
        <thead>
            <tr>
                <th>Name</th>
                <th>Position</th>
                <th>Office</th>
                <th>Age</th>  
                <th>TES</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
                   $qry = $conn->query("SELECT a.teams_id,a.teams_name,b.dept_name,a.slogan_teams,e.company_sub_name,a.facilitator_id,a.secretary_id,
                                    a.file_dok,leader_id,a.slogan_teams,f.emp1,f.emp2,f.emp3,f.emp4,f.emp5,f.emp6,f.emp7,f.emp8,f.emp9,f.emp10
                                    ,a.approve1,a.date_approve1,a.description1,a.date_approve2,a.description2
                                    FROM team_list a 
                                    LEFT JOIN employee d ON a.facilitator_id=d.employee_id OR a.secretary_id=d.employee_id oR a.leader_id=d.employee_id
                                    left join m_dept b ON a.dept_id=b.dept_id   
                                    LEFT JOIN company e ON e.company_id=a.company_id  
                                    LEFT JOIN teams f ON f.teams_id=a.teams_id  
                                    WHERE a.status_team=1
                                    GROUP BY a.teams_id
                                    ORDER BY a.id ASC");
                    while($row= $qry->fetch_assoc()):  
                    $leader_id=  $row['leader_id'];
                    $dept_name=  $row['dept_name'];
                    $facilitator_id=  $row['facilitator_id'];
                    $secretary_id=  $row['secretary_id'];
                    $teams_id=  $row['teams_id'];
                    $teams_name=  $row['teams_name'];
                    $file_dok=  $row['file_dok'];
                    $slogan_teams=  $row['slogan_teams']; 
                    $company_sub_name=  $row['company_sub_name'];
                    
                    $emp1=$row['emp1'];
                    $emp2=$row['emp2'];
                    $emp3=$row['emp3'];
                    $emp4=$row['emp4'];
                    $emp5=$row['emp5'];
                    $emp6=$row['emp6'];
                    $emp7=$row['emp7'];
                    $emp8=$row['emp8'];
                    $emp9=$row['emp9'];
                    $emp10=$row['emp10']; 
                    $approve1=$row['approve1'];
                    $date_approve1=$row['date_approve1'];
                    $description1=  $row['description1'];
                    $date_approve2=$row['date_approve2'];
                    $description2=  $row['description2'];

                  /*  $teams_member=$row['teams_member'];
                    $arrteams_member=array_map('strval', explode(',', $teams_member));
                    $array = implode(",",$arrteams_member);*/
                    ?>  
            <tr>
            <td style="background-color:#FFFED4"><?php echo $teams_id; ?></td>
                    <td style="background-color:white"><?php echo $teams_name; ?></td>
                    <td style="background-color:white"><?php echo $slogan_teams; ?></td>
                    <td style="background-color:white"><?php echo $company_sub_name; ?></td>
                    <td style="background-color:white"><?php echo $dept_name; ?></td>
                  <td><div class="card-body" align="left"> 
								<a href="#" class="btn btn-outline-primary btn-sm"  data-toggle="modal" data-target="#modalUbah" name="submit">Add</a> <a href="#" class="btn btn-outline-warning btn-sm" data-toggle="modal" data-target="#myModal5">Upload</a> 
							 </div></td>
            </tr>    <?php endwhile; ?>
        </tbody> 
    </table>  


    <div class="modal fade" id="modalUbah" > <!--data-backdrop="static" data-keyboard="false"  -- disable outside modal-->
            <div class="modal-dialog modal-lg" role="document">
					<div class="modal-content">
					  <div class="modal-header"> 
						 <div data-toggle="collapse" data-target="#collapseExample4" role="button" aria-expanded="true" aria-controls="collapseExample4" class="btn btn-outline-info btn-block py-2 shadow-sm with-chevron">
							  <p class="d-flex align-items-center justify-content-between mb-0 px-3 py-2"><strong class="text-uppercase">Edit Master Benefit </strong><i class="fa fa-angle-down"></i></p>
						 </div>
					  </div>
					<div id="collapseExample4" class="collapse shadow-sm show">
				    	<div class="card-body"> 
						  <div class="modal-body"> <!---->
							   <div class="box-body"> 
                                
                               <form class="row g-10">
                          <div class="col width-12 container-padding">  
                            <div class="row">
                                <div class="col">
                                <div class="form-group col-sm-6">
                                    <label for="exampleFormControlInput1">ID Teams</label>
                                    <input type="text" class="form-control" value="<?php echo $teams_id; ?>" disabled>
                                </div>
                                <div class="form-group">
                                    <label for="exampleFormControlTextarea1">Teams Name</label>
                                    <textarea class="form-control" rows="5" disabled><?php echo $teams_name; ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="exampleFormControlInput1">Slogan</label>
                                    <input type="text" class="form-control" value="<?php echo $slogan_teams; ?>" disabled>
                                </div>
                                <div class="form-group">
                                    <label for="exampleFormControlInput1">Company</label>
                                    <input type="text" class="form-control" value="<?php echo $company_sub_name; ?>" disabled>
                                </div>
                                <div class="form-group">
                                    <label for="exampleFormControlInput1">Facilitator</label> 
                                    <?php 
                                        $teams = $conn->query("SELECT * FROM employee WHERE employee_id ='$facilitator_id'");
                                        while($row= $teams->fetch_assoc()):
                                        ?>
                                        <input type="text" class="form-control" value="<?php echo $row['employee_name']; ?>" disabled>
                                    <?php endwhile; ?>
                                    <label for="exampleFormControlInput1">Secretary</label> 
                                    <?php 
                                        $teams = $conn->query("SELECT * FROM employee WHERE employee_id ='$secretary_id'");
                                        while($row= $teams->fetch_assoc()):
                                        ?>
                                        <input type="text" class="form-control" value="<?php echo $row['employee_name']; ?>" disabled>
                                    <?php endwhile; ?>
                                </div>
                            </div>
                        <div class="col">
                            <div class="form-group">
                                <div for="exampleFormControlInput1">Member</div>
                                    <div>
                                    <?php 
                                    $teams = $conn->query("SELECT * FROM employee WHERE employee_id in('$emp1','$emp2','$emp3','$emp4','$emp5','$emp6','$emp7','$emp8','$emp9','$emp10')");
                                    $jumlah = mysqli_num_rows($teams);  
                                    while($row= $teams->fetch_assoc()):
                                        $name=$row['employee_name'];
                                        $text="No Member List Register"; 
                                         //echo floatval($jumlah);
                                        if( $name===""){ ?>
                                        <p><?php echo $text; ?></p>
                                            <!--<div class="alert">
                                                <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span> 
                                                <strong>Warning!</strong> 
                                             </div><p><?php echo $name;?></p>-->    
                                        <?php } else {
                                        ?>
                                     <input type="text" class="form-control" value="<?php echo $name;?>"  disabled>      
                                    <!--   - <span></span>-->   
                                       <?php }  ?>
                                    <?php  endwhile; ?>
                                    </div>
                            </div>
                            <div class="form-group">   
                                <div> 
                                    <img class="grid_image mx-auto d-block img-fluid img-thumbnail img" src="assets/uploads/tim/<?php echo $file_dok; ?>" width="313px" height="178px" alt="<?php echo $file_dok; ?>" >
                                </div>   
                            </div> 
                       </div>
                            </div> 
                          </div> 
                        </form>

                        </div>
                    </div>
                </div>  
				<div class="modal-footer">
					<button type="submit" class="btn btn-outline-success btn-submit" id="btnUbah" name="submit">Ubah</button>
					<button type="button" class="btn btn-outline-danger btn-reset" data-dismiss="modal">Batal</button>
				</div> 
	 </div>
   </div>
  </div>
		  
 
            </div>   
            </div>   
        </div>   
</section>
    </div>


    
  
    <script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>
<link rel="stylesheet" type="text/css" href="dist/dist/assets/assets/plugins/sweetalert/css/sweetalert.css"> 
<script type="text/javascript" src="dist/dist/assets/assets/plugins/sweetalert/js/sweetalert.min.js"></script>  

<script src="dist/dist/js/datatable/jquery.dataTables.min.js"></script> 
<script src="dist/dist/js/datatable/dataTables.rowGroup.min.js"></script>  
<script src="dist/dist/js/datatable/dataTables.responsive.min.js"></script>     
 	 
<link rel="stylesheet" href="dist/dist/datatable/1.5.6/buttons.dataTables.min.css">   
<link rel="shortcut icon" href="dist/dist/assets/assets/img/favicon.png">   
<link rel="stylesheet" type="text/css" href="dist/dist/assets/assets/css/style.css"> 
 
    <script>
        $(document).ready(function() {
    var collapsedGroups = {};
    var top = '';

    var table = $('#example').DataTable({
        pageLength: 10,
        order: [
            [1, 'asc'],
            [2, 'asc']
        ],
        rowGroup: {
            dataSrc: [1, 2],
            startRender: function(rows, group, level) {
                var all;

                if (level === 0) {
                    top = group;
                    all = group;
                } else {
                    // if parent collapsed, nothing to do
                    if (!!collapsedGroups[top]) {
                        return;
                    }
                    all = top + group;
                }

                var collapsed = !!collapsedGroups[all];

                rows.nodes().each(function(r) {
                    r.style.display = collapsed ? 'none' : '';
                });

                // Add category name to the <tr>. NOTE: Hardcoded colspan
                return $('<tr/>')
                    .append('<td colspan="4">' + group + ' (' + rows.count() + ')</td>')
                    .attr('data-name', all)
                    .toggleClass('collapsed', collapsed);
            }
        }
    });

    $('#example tbody').on('click', 'tr.dtrg-start', function() {
        var name = $(this).data('name');

        collapsedGroups[name] = !collapsedGroups[name];
        table.draw(false);
    });

});
        </script>
  </body>
</html>