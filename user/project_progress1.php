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
<?php 
/*$project_IDX = substr($id, 3);
$project_IDX = intval(00000);
$project_IDX = "KP-" . ($customer_ID + 1);
*/
$length = 10;    
$code= substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length);  
?>

 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<script src="config/js/jquery.dataTables.min.js"></script>
 <script src="config/js/dataTables.bootstrap.min.js"></script>		
 <link rel="stylesheet" href="config/css/dataTables.bootstrap.min.css" />
 <script src="config/js/ajax.js"></script>	
 <link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet">            
 

 <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>
<section style="padding-bottom: 160px; width: auto; margin: 0 auto;"> 
<div class="scrollable">
      <div class="row" style="background-color:#D1D1D1;">
          <div class="column side" style="background-color:#D1D1D1;">
            <br>
            <b><span class="d-flex justify-content-center">Project Execution Plan</span></b> <br> 
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                    <img  class="element" src="assets/img/reshot-illustration-startup-meeting-2B4Z5PCXW3.svg" width="206px" height="244px">
                   </a> </center><br></span>  
                    
<?php include 'sidenav.php';?>
          </div>   
  <div class="column middle"  style="background-color:#E5E5E5;position:relative;">    
  <div class="col">  
                <div class="row">
                    <div class="col-sm-6">
                        <h6><p style="color:green"><b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;APPROVAL LIST</b></p></h6>
                    </div>
                </div>  
            </div>  
<div style="height:550px;max-width:100%;overflow:auto;overflow-x: hidden;">
                   <table id="example" class="table table-striped table-bordered table-hover"  width="100%" cellspacing="0">
                    <thead class=table-dark>
                        <tr> 
                            <th style="background-color:teal;">Project Name</th> 
                            <th style="background-color:teal;">PDCA</th>  
                            <th style="background-color:teal;">Company</th>  
                            <th style="background-color:teal;">Departement</th>
                            <th style="background-color:teal;">Promotor</th>
                            <th style="background-color:teal;">Team Name</th>
                            <th style="background-color:teal;">Date</th> 
                            <th style="background-color:teal;">Action</th>
                        </tr>
                    </thead>  
                    <tbody>
                    <?php 
                    $qry = $conn->query("SELECT a.project_id,a.project_name,c.project_final,e.company_sub_name,d.dept_name,f.employee_name,b.teams_name,c.date_created FROM  project_list a 
                                                left join team_list b on a.teams_id=b.teams_id
                                                left join project_final c on c.project_id=a.project_id 
                                                left join m_dept d on b.dept_id=d.dept_id
                                                left join company e on e.company_id=b.company_id
                                                left join employee f on f.employee_id=a.manager_id  
                                                where  c.approve_final=0   
                                          UNION                                    
                                          SELECT  a.project_id,a.project_name,g.project_plan,e.company_sub_name,d.dept_name,f.employee_name,b.teams_name,g.date_created  FROM  project_list a                               
                                                left join team_list b on a.teams_id=b.teams_id 
                                                left join m_dept d on b.dept_id=d.dept_id
                                                left join company e on e.company_id=b.company_id
                                                left join employee f on f.employee_id=a.manager_id  
                                                left join project_plan g on g.project_id=a.project_id 
                                                where   g.approve_plan=0  
                                    UNION                                    
                                    SELECT  a.project_id,a.project_name,i.project_check,e.company_sub_name,d.dept_name,f.employee_name,b.teams_name,i.date_created  FROM  project_list a               
                                                left join team_list b on a.teams_id=b.teams_id 
                                                left join m_dept d on b.dept_id=d.dept_id
                                                left join company e on e.company_id=b.company_id
                                                left join employee f on f.employee_id=a.manager_id  
                                                left join project_check i on i.project_id=a.project_id  
                                                where   i.approve_check=0  
                                   UNION                                    
                                   SELECT  a.project_id,a.project_name,j.project_do,e.company_sub_name,d.dept_name,f.employee_name,b.teams_name,j.date_created  FROM  project_list a               
                                              left join team_list b on a.teams_id=b.teams_id 
                                              left join m_dept d on b.dept_id=d.dept_id
                                              left join company e on e.company_id=b.company_id
                                              left join employee f on f.employee_id=a.manager_id  
                                              left join project_do j on j.project_id=a.project_id  
                                              where    j.approve_do=0 OR j.approve_do2=0;
                                                        ");
                            while($row= $qry->fetch_assoc()):  
                            $project_id=  $row['project_id']; 
                            $project_name=  $row['project_name']; 
                            $project_final=  $row['project_final']; 
                            $date_created=date('Y-m-d', strtotime($row['date_created']));
                            $dept_name=  $row['dept_name']; 
                            $employee_name=  $row['employee_name']; 
                            $teams_name=  $row['teams_name']; 
                            $company_sub_name=  $row['company_sub_name']; 
                            $pro=substr($project_final, 0, 2);
                            ?>  
                        <tr>
                        <td style="background-color:white"><?php echo $project_name; ?></td> 
                        <?php if($pro=='PL') {?>
                        <td style="background-color:white">PLAN</td> 
                        <?php } else if($pro=='DO') {?>
                        <td style="background-color:white">DO</td>  
                        <?php }else {?>
                        <td style="background-color:white">FINAL</td>
                        <?php } ?>
                        <td style="background-color:white"><?php echo $company_sub_name; ?></td> 
                        <td style="background-color:white"><?php echo $dept_name; ?></td> 
                        <td style="background-color:white"><?php echo $employee_name; ?></td> 
                        <td style="background-color:white"><?php echo $teams_name; ?></td> 
                        <td style="background-color:white"><?php echo $date_created; ?></td> 
                        <td style="background-color:white">  
                          <a href="index_team.php?page=project_plan_sub_edit&projects=<?php echo $project_id;?>&code=<?php echo $project_plan;?>&pages=8" class="btn btn-outline-secondary border-secondary">Edit</a>
                          <?php if($pro=='PL') {?>
                          <a href="index_team.php?page=project_plan_sub_approve&projects=<?php echo $project_id;?>&code=<?php echo $project_final;?>&pages=8" class="btn btn-outline-success border-success">Approve</a>
                          <?php }else {?>
                          <a href="index_team.php?page=project_do_sub_approve&projects=<?php echo $project_id;?>&code=<?php echo $project_final;?>&pages=8" class="btn btn-outline-success border-success">Approve</a>
                          <?php  }?>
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
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>


<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>  
<script src="https://cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>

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