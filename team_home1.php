<?php 
include 'db_connect.php' ;
 $pages=19; ?>    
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
 
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/rowgroup/1.4.1/css/rowGroup.dataTables.min.css"> 
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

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
    <script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>

<!--
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="#"><?php echo $company_name; ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?php echo $company_sub_name; ?></li>
  </ol>
</nav>  -->
<section> 
    <div class="row" style="background-color:#ebfff0;">
        <div class="col1" style="background-color:#ebfff0;">
                   <br>
                    <b><span class="d-flex justify-content-center">Team Register</span></b> <br>
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> <!--<svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-microsoft-teams  text-success" style="font-size:5rem" viewBox="0 0 16 16">
                        <path d="M9.186 4.797a2.42 2.42 0 1 0-2.86-2.448h1.178c.929 0 1.682.753 1.682 1.682v.766Zm-4.295 7.738h2.613c.929 0 1.682-.753 1.682-1.682V5.58h2.783a.7.7 0 0 1 .682.716v4.294a4.197 4.197 0 0 1-4.093 4.293c-1.618-.04-3-.99-3.667-2.35Zm10.737-9.372a1.674 1.674 0 1 1-3.349 0 1.674 1.674 0 0 1 3.349 0Zm-2.238 9.488c-.04 0-.08 0-.12-.002a5.19 5.19 0 0 0 .381-2.07V6.306a1.692 1.692 0 0 0-.15-.725h1.792c.39 0 .707.317.707.707v3.765a2.598 2.598 0 0 1-2.598 2.598h-.013Z"/>
                        <path d="M.682 3.349h6.822c.377 0 .682.305.682.682v6.822a.682.682 0 0 1-.682.682H.682A.682.682 0 0 1 0 10.853V4.03c0-.377.305-.682.682-.682Zm5.206 2.596v-.72h-3.59v.72h1.357V9.66h.87V5.945h1.363Z"/>
                    </svg>-->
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
    <div class="container">
      <table id="example" class="table table-striped table-bordered data-table-export table-hover" width="100%" cellspacing="0">
                <thead class="table-dark">
                    <tr> 
                        <th style="background-color:teal">Teams Name</th>
                        <th style="background-color:teal">Slogan</th>
                        <th style="background-color:teal">Employee Name</th>
                        <th style="background-color:teal">Company</th>  
                        <th style="background-color:teal">Departement</th>
                        <th style="background-color:teal">Action</th>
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
                   <!--     <?php 
                        $teams = $conn->query("SELECT * FROM employee WHERE employee_id=' $leader_id'");
                        while($raw= $teams->fetch_assoc()):
                        ?> 
                    <td style="background-color:white"><?php echo $raw['employee_name']; ?></td>
                       <?php endwhile; ?>-->
                    <td style="background-color:white"> 
                    <button   class="btn btn-outline-success border-success" data-toggle="modal" data-target="#modal<?php echo $teams_id; ?>">View</button> 
                    <a href = './index_team.php?page=team_new_edit&teams=<?php echo $teams_id;?>&pages=8'  class="btn btn-outline-warning border-warning" >Edit</a></td>
                  
        <div class="modal" id="modal<?php echo $teams_id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog  modal-xl">
                <div class="modal-content">
                    <div class="modal-header w3-teal">
                        <h5 class="modal-title" id="exampleModalLabel">Team Detail</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div> 
                    <div class="modal-body">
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
                    <div class="modal-footer">
                    <a href="#" class="btn btn-outline-warning" data-dismiss="modal">Close</a>
                    </div>
                </div>
            </div>
        </div> 

        <div class="modal" id="modal2<?php echo $teams_id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header edit">
                        <h5 class="modal-title" id="exampleModalLabel">Edit Team List</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div> 
                    <div class="modal-body">
                        <form  class="row g-10">
                            <div class="col width-12 container-padding">  
                                <div class="row">
                                    <div class="col"> 
                                        <div class="form-group">
                                            <label for="exampleFormControlInput1">ID Teams</label>
                                            <input type="text" class="form-control" value="<?php echo $teams_id; ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleFormControlTextarea1">Teams Name</label>
                                            <textarea class="form-control" rows="5"><?php echo $teams_name; ?></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleFormControlInput1">Slogan</label>
                                            <input type="text" class="form-control" value="<?php echo $slogan_teams; ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleFormControlInput1">Company</label>
                                            <input type="text" class="form-control" value="<?php echo $company_sub_name; ?>">
                                        </div> 
                                        <div class="form-group">
                                            <label for="exampleFormControlInput1">Facilitator</label> 
                                            <?php 
                                                $teams = $conn->query("SELECT * FROM employee WHERE employee_id ='$facilitator_id'");
                                                while($row= $teams->fetch_assoc()):
                                                ?>
                                                <input type="text" class="form-control" value="<?php echo $row['employee_name']; ?>">
                                            <?php endwhile; ?>
                                            <label for="exampleFormControlInput1">Secretary</label> 
                                                <select class="form-control w3-select w3-border select2" data-control="select2" data-placeholder="Select an Leader" name="leader_id" id="leader_id">
                                                <option></option>
                                                <?php 
                                                    $teams = $conn->query("SELECT * FROM employee ");
                                                    while($row= $teams->fetch_assoc()):
                                                    ?>
                                                <option
                                                    class="teams<?php echo $row['employee_id'] ?>"
                                                    role="<?php echo $row['employee_id']; ?>"
                                                    value="<?php echo $row['employee_id'] ?>"
                                                    <?php echo isset($secretary_id) && in_array($row['employee_id'],explode(',',$secretary_id)) ? "selected" : '' ?>>
                                                    <?php echo ucwords($row['employee_name']) ?>
                                                </option>
                                                <?php endwhile; ?>
                                            </select>  
                                        </div>
                                    </div>
                                    <div class="col"> 
                                        <div class="form-group">
                                            <label for="exampleFormControlInput1">Member</label>
                                            <?php 
                                                $teams = $conn->query("SELECT * FROM employee WHERE employee_id in('$emp1','$emp2','$emp3','$emp4','$emp5','$emp6','$emp7','$emp8','$emp9','$emp10')");
                                                while($row= $teams->fetch_assoc()):
                                                ?>
                                                <input type="text" class="form-control" value="<?php echo $row['employee_name']; ?>" disabled>
                                            <?php endwhile; ?>
                                        </div>
                                    </div>
                                    <div class="form-group">   
                                        <div> 
                                            <img class="grid_image mx-auto d-block img-fluid img-thumbnail img" src="assets/uploads/tim/<?php echo $file_dok; ?>" width="313px" height="178px" alt="<?php echo $file_dok; ?>" >
                                        </div>   
                                    </div>   
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-primary">Update</button>
                    </div>
                </div>
            </div>
        </div> 

        <div class="modal" id="modal3<?php echo $teams_id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog  modal-xl">
                <div class="modal-content">
                    <div class="modal-header reg">
                        <h5 class="modal-title" id="exampleModalLabel">Team Register</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div> 
                    <div class="modal-body">
                        <form class="row g-10"  action="approve1_team.php" method="POST">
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
                            <div class="form-group" readonly>
                                <label for="exampleFormControlInput1">Member</label>
                                <?php 
                                    $teams = $conn->query("SELECT * FROM employee WHERE employee_id in('$emp1','$emp2','$emp3','$emp4','$emp5','$emp6','$emp7','$emp8','$emp9','$emp10')");
                                    while($row= $teams->fetch_assoc()):
                                    ?>
                                    <input type="text" class="form-control" value="<?php echo $row['employee_name']; ?>" disabled>
                                 <?php endwhile; ?>
                            </div>
                            <div class="form-group">   
                                <div> 
                                        <img class="grid_image mx-auto d-block img-fluid img-thumbnail img" src="assets/uploads/tim/<?php echo $file_dok; ?>" width="313px" height="178px" alt="<?php echo $file_dok; ?>" >
                                </div>   
                            </div> 
                       </div>
                     <div>  
                       <br>    
                        <div class="p-2 border" style="background-color:LightSteelBlue">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  
                            <input type="hidden"  name="teams_id" value="<?php echo isset($teams_id) ? $teams_id : '' ?>"> 
                            <strong>Facilitator</strong> <?php  
                                        $facs = $conn->query("SELECT employee_name FROM employee WHERE employee_id =  '".$facilitator_id."'");
                                        while($rbw=$facs->fetch_assoc()): ?>
                            <input type="text" name="facilitator_id" class="form-control" readonly value="<?php  echo $rbw['employee_name']; ?>">
                            <?php endwhile; ?>
                            <br/><strong>Note</strong> 					
                            <textarea id="description" name="description"  class="form-control" value="<?php echo htmlspecialchars($description)? $description : '' ?>"> </textarea>
                        </div>  
                    </div> 
                </form>
            </div>
            <div class="modal-footer"> 
                <button type="submit" name="submit1" class="btn btn-outline-success" value="Submit"><i class="fa fa-fw fa-check"></i>Register</button>
                <a href="#" class="btn btn-outline-warning" data-dismiss="modal">Close</a>
            </div>
         </div>
        </div>
    </div> 

                   </tr> <?php endwhile; ?> 
                    </tbody>
                </table>   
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
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css">  

<script src="https://code.jquery.com/jquery-3.7.0.js"></script>     
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>     
<script src="https://cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>    
 
<script src="https://cdn.datatables.net/rowreorder/1.4.1/js/dataTables.rowReorder.min.js"></script>    
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>    

<script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>

<link href="https://nightly.datatables.net/css/jquery.dataTables.css" rel="stylesheet" type="text/css" />
<link href="https://cdn.datatables.net/rowgroup/1.1.3/css/rowGroup.dataTables.css" rel="stylesheet" type="text/css" />
<link href="https://cdn.datatables.net/responsive/2.2.8/css/responsive.dataTables.css" rel="stylesheet" type="text/css" />
<script src="https://nightly.datatables.net/js/jquery.dataTables.js"></script>
<script src="https://cdn.datatables.net/rowgroup/1.1.3/js/dataTables.rowGroup.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.8/js/dataTables.responsive.js"></script> -->
   <!--
<script src="dist/dist/js/datatable/jquery.dataTables.min.js"></script> 
<script src="dist/dist/js/datatable/dataTables.rowGroup.min.js"></script>  
<script src="dist/dist/js/datatable/dataTables.responsive.min.js"></script>     
 	
<link rel="stylesheet" href="dist/dist/datatable/1.10.19/jquery.dataTables.min.css">
<link rel="stylesheet" href="dist/dist/datatable/1.5.6/buttons.dataTables.min.css"> 
<script src="dist/dist/datatable/popper.min.js"></script>   

<script type="text/javascript" src="dist/dist/assets/assets/plugins/datepicker/js/bootstrap-datepicker.min.js"></script>  
<link rel="shortcut icon" href="dist/dist/assets/assets/img/favicon.png"> 
<link rel="stylesheet" type="text/css" href="dist/dist/assets/assets/css/bootstrap.min.css"> 
<link rel="stylesheet" type="text/css" href="dist/dist/assets/assets/plugins/DataTables/css/dataTables.bootstrap4.min.css">  
<link rel="stylesheet" type="text/css" href="dist/dist/assets/assets/plugins/sweetalert/css/sweetalert.css"> 
<link rel="stylesheet" type="text/css" href="dist/dist/assets/assets/css/style.css"> 
 
<script type="text/javascript" src="dist/dist/assets/assets/js/popper.min.js"></script>
<script type="text/javascript" src="dist/dist/assets/assets/js/bootstrap.min.js"></script>  
<script type="text/javascript" src="dist/dist/assets/assets/plugins/DataTables/js/jquery.dataTables.min.js"></script>  
 
                    
<script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>

<link href="https://nightly.datatables.net/css/jquery.dataTables.css" rel="stylesheet" type="text/css" />
<script src="https://nightly.datatables.net/js/jquery.dataTables.js"></script>

<link href="https://nightly.datatables.net/rowgroup/css/rowGroup.dataTables.css?_=bc3763029fa6dfaf4c947ef25f079107.css" rel="stylesheet" type="text/css" />
<script src="https://nightly.datatables.net/rowgroup/js/dataTables.rowGroup.js?_=bc3763029fa6dfaf4c947ef25f079107"></script>
-->
<script>
/*
$(document).ready(function() {
    var collapsedGroups = {};
    var top = '';

    new DataTable('#example', {
        pageLength: 10,
        order: [
            [2, 'asc'],
            [1, 'asc']
        ],
        rowGroup: {
            dataSrc: [2, 1],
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
                    .append('<td colspan="6">' + group + ' (' + rows.count() + ')</td>')
                    .attr('data-name', all)
                    .toggleClass('collapsed', collapsed);
            }
        }
    };

    $('#example tbody').on('click', 'tr.dtrg-start', function() {
        var name = $(this).data('teams_name');

        collapsedGroups[name] = !collapsedGroups[name];
        table.draw(false);
    });

});
*/
  
  
  /*
$(document).ready(function() {
    $('#example').DataTable( {
        "processing": true,
        "serverSide": true,
        "ajax": "team_table2.php",
        "order": [[ 0, 'asc' ]],

        // membuat kolom
        "columns": [

            //untuk membuat data index
            { data: 'no', name:'id', render: function (data, type, row, meta) {
                  return meta.row + meta.settings._iDisplayStart + 1;
              }},

              //samakan data kolom sesuai dt di data.php
            { "data": 'teams_id' },
            { "data": 'teams_name' },
            { "data": 'slogan_teams' },
            { "data": 'facilitator_id' },
            { "data": 'secretary_id' },
            { "data": 'teams_member' },
            { "data": 'teams_member' },
        ]
    } );
} );*/
</script>

<script type="text/javascript">
$(document).ready( function () { 
    var collapsedGroups = {};
    var top = '';
    var middle = '';
    var parent = '';
	var groupParent = [];
new DataTable('#example', {
    responsive: true,
        order: [[1, 'asc']],
		 columnDefs: [ {
            targets: [ 1,2 ,3],
            visible: true
        } ],    
    pageLength: 500,
     rowGroup: {
        dataSrc: [1, 2],
        startRender: function(rows, group, level) {
				groupParent[level] = group;

				var groupAll = '';
				for (var i = 0; i < level; i++) {groupAll += groupParent[i]; if (collapsedGroups[groupAll]) {return;}}
				groupAll += group;

				if ((typeof(collapsedGroups[groupAll]) == 'undefined') || (collapsedGroups[groupAll] === null)) {collapsedGroups[groupAll] = false;} //True = Start collapsed. False = Start expanded.

				var collapsed = collapsedGroups[groupAll];
				 var toggleClass = collapsed ? 'fa fa-plus-circle' : 'fa fa-minus-circle';
				rows.nodes().each(function(r) {r.style.display = (collapsed ? 'none' : '');});
				return $('<tr/>').append('<td  colspan="4">' +  '<span style="color:#FF4500;" class="fa fa-fw ' + toggleClass + ' toggler"/> ' + group + '</td>').attr('data-name', groupAll).toggleClass('collapsed', collapsed);
				 
            }
    } 
});

$('#example tbody').on('click', 'tr.dtrg-start', function() {
        var name = $(this).data('name');
        collapsedGroups[name] = !collapsedGroups[name];
        table.draw(false);
    }); 
  
  });  
    /**/
    </script>

    
<script>   
/*
$(document).ready( function () {
    new DataTable('#example').DataTable({
		 dom: 'Bfrtip', 
        responsive: true,
        order: [[2, 'asc']],
    pageLength: 10,
        rowGroup: {
            endRender: null,
            startRender: function ( rows, group ) {
               
              var color = group === group ? 'style="color:red"' : '';
                return $('<tr ' + color + '/>')
                    .append( '<td colspan="4">'+group+'</td>' ) ; 
            },
            dataSrc: 2
        }

  });
}); */

</script>
<script>
    $(document).ready(function() {
    $('.teams_member').select2();
});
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
<script type="text/javascript">  
 /*
 $(document).ready(function(){
            $.fn.dataTableExt.oApi.fnPagingInfo = function (oSettings)
            {
                return {
                    "iStart": oSettings._iDisplayStart,
                    "iEnd": oSettings.fnDisplayEnd(),
                    "iLength": oSettings._iDisplayLength,
                    "iTotal": oSettings.fnRecordsTotal(),
                    "iFilteredTotal": oSettings.fnRecordsDisplay(),
                    "iPage": Math.ceil(oSettings._iDisplayStart / oSettings._iDisplayLength),
                    "iTotalPages": Math.ceil(oSettings.fnRecordsDisplay() / oSettings._iDisplayLength)
                };
            }; 
            // Tampil Data ========================================================================================  
            new DataTable('#example', {
				       responsive: true,
                bAutoWidth: false,
               // "scrollY": '58vh', 
                scrollCollapse: true,
                processing: true,
                serverSide: true,
                ajax: "team_table.php",   
                rowGroup: {
                  dataSrc: 0
                },  
                columnDefs: [ 
                    { "targets": 0, "width": '10px', "className": 'btn-outline-primary center', "visible": false }, 
                    { "targets": 1, "width": '10px', "className": 'btn-outline-info center'},
                    { "targets": 2, "width": '40px', "className": 'btn-outline-success center'  },
                    { "targets": 3, "width": '10px', "className": 'btn-outline-success center' },
                    { "targets": 4, "width": '10px', "className": 'left' }, 
                    { "targets": 5, "width": '10px', "className": 'btn-outline-success center' },
                    { "targets": 6, "width": '10px', "className": 'btn-outline-success center' } 
                ],
                order: [[ 0, "asc" ],[ 2, "asc" ]],            
                iDisplayLength: 10  
            } );  
    });*/
</script> 
<script> 
/*$(document).ready( function () {
  var table = $('#example').DataTable({ 
        responsive: true,
        order: [[2, 'asc']],
    pageLength: 10,
        rowGroup: {
            endRender: null,
            startRender: function ( rows, group ) {
               
              var color = group === group ? 'style="color:DarkBlue"' : '';
                return $('<tr ' + color + '/>')
                    .append( '<td colspan="6"  style="background:LightSteelBlue;">'+group+'</td>' ) ; 
            },
            dataSrc: 0
        }

  });
});/**/
</script> 
 <script>
  (function() {
    'use strict';
    window.addEventListener('load', function() {
      // Fetch all the forms we want to apply custom Bootstrap validation styles to
      var forms = document.getElementsByClassName('needs-validation');
      // Loop over them and prevent submission
      var validation = Array.prototype.filter.call(forms, function(form) {
        form.addEventListener('submit', function(event) {
          if (form.checkValidity() === false) {
            event.preventDefault();
            event.stopPropagation();
          }
          form.classList.add('was-validated');
        }, false);
      });
    }, false);
  })();
</script>    