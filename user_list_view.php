i<?php 
include 'db_connect.php' ;
 $pages=19; ?>    
 <style>   
.column.side {
  width: 15%;
  height: 100%; 
  transition:0.5s ease-in;
}
 
/* Middle column */
.column.middle {
  width: 70%;
  height: 100%; 
  transition:0.5s ease-in;
}
 
/*
.col1 {
  float: left;
  width: 20%;
  height:90%;
  padding: 15px;
} 
.col2 {
  float: center;
  width: 60%;
  height:90%;
  padding: 15px;
}
.col3 {
  float: right;
  width: 20%;
  height:90%;
  padding: 15px;
}
*/
/*
.width-6 {
  display: inline-block;
  position: center;
  width: 40%;
  float: left;
}
 
.width-7 {
  display: inline-block;
  position: center;
  width: 50%;
  float: center;
}*/
.container-padding {
  padding: 1em 2%;
  margin-left:60px;
  transition:0.5s ease-in;
  position: center;
}


.container-paddingx {
  padding: 1em 2%;
  margin-left:-35px;
  transition:0.5s ease-in;
  position: left;
} 
.container-paddingt {
  padding: 1em 2%;
  margin-left:-10px;
  transition:0.5s ease-in;
  position: center;
}
.container-madding { 
  display: inline-block;
  position: center;
  padding: 0.2em 1%;
  transition:0.5s ease-in;
  margin-top:25px; 
  margin-right:50px;
}

.grid_imaget {
  min-width:156%;
  height:90%;
  object-fit:cover;
  transition:0.5s ease-in;
  margin-top:40px; 
  margin-right:20px; 
  left:20px;
  top: -Xpx;
  z-index: 99;
}  
/*
 .imgx{ 
  max-width: inherit;
  max-height: inherit;
  height: inherit;
  width: inherit;
  object-fit: cover;

 }/**/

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

/*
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
    .width-7 {
    display: inline-block;
    position: relative;
    width: 80%;
    float: center;
    margin-left:10px;
    }
    .grid_image {
    width:80%;
    height:80%;
    object-fit:cover;
    transition:0.5s ease-in;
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
    
    .width-7 {
    display: inline-block;
    position: relative;
    width: 80%;
    float: center;
    margin-left:10px;
    }
}*/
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
}

/* ref https://datatables.net/forums/discussion/70046/how-can-i-remove-all-sort-arrows-from-all-columns * /
 
table.dataTable>thead .sorting::before,
table.dataTable>thead .sorting_asc::before,
table.dataTable>thead .sorting_desc::before,
table.dataTable>thead .sorting_asc_disabled::before,
table.dataTable>thead .sorting_desc_disabled::before {
    right: 0 !important;
    content: "" !important;
}
  
 table.dataTable>thead .sorting::after,
 table.dataTable>thead .sorting_asc::after,
 table.dataTable>thead .sorting_desc::after,
 table.dataTable>thead .sorting_asc_disabled::after,
 table.dataTable>thead .sorting_desc_disabled::after {
    right: 0 !important;
    content: "" !important;
}
  
 table.dataTable>thead>tr>th:not(.sorting_disabled),
 table.dataTable>thead>tr>td:not(.sorting_disabled) {
    padding-right: 0px !important;
    padding-left: 0px !important;
}
  
 table.dataTable>thead>tr>th,
 table.dataTable>thead>tr>td {
    padding-right: 0px !important;
    padding-left: 0px !important;
}
table.dataTable thead .sorting, 
table.dataTable thead .sorting_asc, 
table.dataTable thead .sorting_desc {
    background : none;
}*/
</style>  
  
 <style>  
ol {
  list-style: none;
}
li:before {
  content: attr(data-number);
  float: left;
  width: 16px;
  display: inline-block;
}
.box {
  width: 320px;
  height: 50px;
  padding: 10px;
  border: 10px red;
  margin: 0;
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
    /*select2*/ 
.form-control {
    border-radius: 2;
    box-shadow: none;
    border-color: #d2d6de
}
.form-unit .select2-container, .form-unit .select2-selection {
    width: 100% !important;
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
 
   
 
 
 </style>  
    

  <style>  
/* th:first-child + th + th,
 td:first-child + td + td {
   display:none;
 }
 
 tr.group,
 tr.group:hover {
     background-color: #ddd !important;
 } 
  
 
 .table .thead-dark th {
   color: #fff;
   background-color: #212529;
   border-color: #b2c2b3;
 }
 
 
 */
 ol {
   list-style: none;
 }
 li:before {
   content: attr(data-number);
   float: left;
   width: 16px;
   display: inline-block;
 }
 .box {
   width: 320px;
   height: 50px;
   padding: 10px;
   border: 10px red;
   margin: 0;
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
     <script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>
 
     <style> 
 #datetimepicker1{
  width:115px;
}
 #datetimepicker2{
  width:115px;
}
 #datetimepicker3{
  width:115px;
}
 #datetimepicker4{
  width:115px;
}
 #datetimepicker5{
  width:115px;
}
.shape .shape-fill {
  fill: #000000;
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
  border-bottom: 2px solid rgba(0, 20, 151, 0.59); 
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
 
/*drop */
 

/*the container must be positioned relative:*/
.custom-select {
  position: relative;
  font-family: Arial;
  display: inline-block;
}

.custom-select select {
  display: none; /*hide original SELECT element:*/
}

.select-selected {
  background-color: white;
}
 
</style>

<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<script src="config/js/jquery.dataTables.min.js"></script>
 <script src="config/js/dataTables.bootstrap.min.js"></script>		
 <link rel="stylesheet" href="config/css/dataTables.bootstrap.min.css" />
 <script src="config/js/ajax.js"></script>	   
 <link href="https://cdn.datatables.net/2.0.0/css/dataTables.dataTables.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/fixedheader/4.0.0/css/fixedHeader.dataTables.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/rowgroup/1.5.0/css/rowGroup.dataTables.css" rel="stylesheet"> 
<section> 
<div class="scrollable" style="height:550px;max-width:100%;overflow:auto;overflow-x: hidden;">
    <div class="row" style="background-color:#D1D1D1;">
        <div class="column side" style="background-color:#D1D1D1;">
                   <br>
                    <b><span class="d-flex justify-content-center">New Team Registration</span></b> <br>
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                    <img  class="element" src="assets/img/Icon_Team.svg" width="206px" height="134px"> 
                    </a></center><br></span>
                     
                    <?php if($_SESSION['login_inov_jabatan']=='206'|| $_SESSION['login_inov_jabatan']=='304'||$_SESSION['login_inov_jabatan']=='306'|| $_SESSION['login_inov_jabatan']=='208'){ ?>
                    <a href="./index_team.php?page=user_add&pages=26" class="d-flex justify-content-center">
                    <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </svg></span>&nbsp;<span class="d-flex"> Create New User</span>
                    </a>   
                    <?php } ?>
                    <br>
                    <a href="./index_team.php?page=user_list_view&pages=8" class="d-flex justify-content-center">
                    <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </svg></span>&nbsp;<span class="d-flex"> Registered User </span>
                    </a>  <!-- --> 
                    <br>
        </div> 
        <div class="column middle"  style="background-color:#E5E5E5;">    
            <div class="col">  
              <!--  <div class="row">
                    <div class="col-sm-6">
                        <h6><p style="color:green"><b>&nbsp;&nbsp;TEAM LIST</b></p></h6>
                    </div>
                </div>  
            </div>  -->   
              <div class="report-container"> 
                
                <div class="report-header"> 
                  
        <form  action="<?php $_SERVER['PHP_SELF'];?>"  method="post"> 
            <div class="col"> 
                     <div class="row mb-3">
                     Company :  <div class="col-sm-6">
                                  <select name="company_id" class="form-control col-sm-3 col-form-label"  id="company_id" placeholder="Company"  required />
                                    <option>Company</option>
                                    <?php
                                    $teams = $conn->query("SELECT * FROM company");
                                    while ($row = $teams->fetch_assoc()):
                                        ?>
                                        <option class="teams<?php echo $row['company_id'] ?>" role="<?php echo $row['company_id']; ?>"
                                        value="<?php echo $row['company_id'] ?>" <?php echo isset($company_id) && in_array($row['company_id'], explode(',', $company_id)) ? "selected" : '' ?>>
                                        <?php echo ucwords($row['company_title']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                    </select>  
                               </div>
                             <div class="col-sm-2">
                              <button class="btn btn-primary btn-xl js-scroll-trigger" type="submit" name="but_search"  style="background-color:#0071BC">Show</button>   
                             </div> 
                      </div>
                    </div>
              </form>    
                    <h3 class="recent-Articles">User LIST</h3>  
                </div>  <br> 
          <!--  <div style="height:550px;max-width:100%;overflow:auto;overflow-x: hidden;"> table table-striped table-bordered table-hover -->
                  <!-- <table id="table-fill" class="table table-striped table-bordered"  width="100%">-->
                   <table id="example" class="table table-condensed table-bordered neutralize" width="100%" cellspacing="0">
                    <thead style="background-color:#0071BC">
                        <tr> 
                            <th style="text-align:center;color:white;">No</th> 
                            <th style="text-align:center;color:white;">NIK</th> 
                            <th style="text-align:center;color:white;">User Name</th> 
                            <th style="text-align:center;color:white;">Email</th>
                            <th style="text-align:center;color:white;">Company</th>  
                            <th style="text-align:center;color:white;">Departement</th>
                            <th style="text-align:center;color:white;">Level</th>  
                            <th style="text-align:center;color:white;">Action</th>  
                        </tr>
                    </thead>  
                    <tbody> 
                     <?php  if(isset($_POST['but_search'])){ 
                            if( isset($_POST['company_id'])){    
                            $company_id =  $_POST['company_id'];   
                            $i=1;
                            if($_SESSION['login_inov_jabatan']==306){
                            $qry = $conn->query("SELECT  * FROM  users a 
                                            LEFT JOIN m_dept b ON a.dept=b.dept_id
                                            LEFT JOIN m_jabat c ON a.jabatan=c.jabat_id
                                            LEFT JOIN company d ON a.company_id=d.company_id    
                                            WHERE    a.company_id='".$company_id."'
                                             ORDER BY a.employee_id ASC");
                          }else{
                           // $qry = $conn->query("SELECT  * FROM  users WHERE  status_team=1 ORDER BY employee_id ASC");
                             $qry = $conn->query("SELECT  * FROM  users a 
                                            LEFT JOIN m_dept b ON a.dept=b.dept_id
                                            LEFT JOIN m_jabat c ON a.jabatan=c.jabat_id
                                            LEFT JOIN company d ON a.company_id=d.company_id 
                                            WHERE    a.company_id='".$_SESSION['login_inov_company_id']."'
                                             ORDER BY a.employee_id ASC");
                          }
                        while($row= $qry->fetch_assoc()):  
                        $employee_id=  $row['employee_id'];
                        $dept_id=  $row['dept_id'];
                        $date_created=date('Y-m-d', strtotime($row['date_created']));
                        $dept_name=  $row['dept_name'];
                        $jabat_name=  $row['jabat_name'];
                        $jabat_id=  $row['jabat_id'];
                        $company_id=  $row['company_id']; 
                        $employee_name=  $row['username']; 
                        $email=  $row['email']; 
                        $company_sub_name=  $row['company_sub_name'];
                       
                        ?>   
                        <tr>
                        <td><?php echo $i++; ?></td> 
                        <td ><?php echo $employee_id; ?></td> 
                        <td style="background-color:#F7F4CF;"><?php echo $employee_name; ?></td> 
                        <td><?php echo $email; ?></td> 
                        <td style="background-color:#FFFCCC;"><?php echo $company_sub_name; ?></td>
                        <td><?php echo $dept_name; ?></td>
                        <td><?php echo $jabat_name; ?></td>
                        <td>   <a href="./index_team.php?page=user_edit_list&emp_id=<?php echo $employee_id; ?>&company=<?php echo $company_id;?>"  class="btn btn-outline-success border-success">
                        <i class="fa fa-edit" style="font-size:18px"></i></a>
                        <a href="./index_team.php?page=del_user&emp_id=<?php echo $employee_id; ?>&pages=35"  class="btn btn-outline-danger border-danger">
                        <i class="fa fa-times" style="font-size:18px"></i>  </a> </td>
                           
                    </tr> 
                    <?php endwhile; }}else{?>
                      <?php 
                    if($_SESSION['login_inov_jabatan']==306){
                             $qry = $conn->query("SELECT  * FROM  users a 
                                            LEFT JOIN m_dept b ON a.dept=b.dept_id
                                            LEFT JOIN m_jabat c ON a.jabatan=c.jabat_id
                                            LEFT JOIN company d ON a.company_id=d.company_id  
                                             ORDER BY a.employee_id ASC");
                          }else{
                           // $qry = $conn->query("SELECT  * FROM  users WHERE  status_team=1 ORDER BY employee_id ASC");
                             $qry = $conn->query("SELECT  * FROM  users a 
                                            LEFT JOIN m_dept b ON a.dept=b.dept_id
                                            LEFT JOIN m_jabat c ON a.jabatan=c.jabat_id
                                            LEFT JOIN company d ON a.company_id=d.company_id 
                                            WHERE    a.company_id='".$_SESSION['login_inov_company_id']."'
                                             ORDER BY a.employee_id ASC");
                          }
                        while($row= $qry->fetch_assoc()):  
                        $employee_id=  $row['employee_id'];
                        $dept_id=  $row['dept_id'];
                        $date_created=date('Y-m-d', strtotime($row['date_created']));
                        $dept_name=  $row['dept_name'];
                        $jabat_name=  $row['jabat_name'];
                        $jabat_id=  $row['jabat_id'];
                        $company_id=  $row['company_id']; 
                        $employee_name=  $row['username']; 
                        $email=  $row['email']; 
                        $company_sub_name=  $row['company_sub_name'];
                       
                        ?>  
                    <tr> 
                        <td><?php echo $i++; ?></td> 
                        <td ><?php echo $employee_id; ?></td> 
                        <td style="background-color:#F7F4CF;"><?php echo $employee_name; ?></td> 
                        <td><?php echo $email; ?></td> 
                        <td style="background-color:#FFFCCC;"><?php echo $company_sub_name; ?></td>
                        <td><?php echo $dept_name; ?></td>
                        <td><?php echo $jabat_name; ?></td>
                        <td>   <a href="./index_team.php?page=user_edit_list&emp_id=<?php echo $employee_id; ?>&company=<?php echo $company_id;?>"  class="btn btn-outline-success border-success">
                        <i class="fa fa-edit" style="font-size:18px"></i></a>
                        <a href="./index_team.php?page=del_user&emp_id=<?php echo $employee_id; ?>&pages=35"  class="btn btn-outline-danger border-danger">
                        <i class="fa fa-times" style="font-size:18px"></i>  </a> </td>
                           
                    </tr> 
                        <?php endwhile;  } ?> 
                    </tbody>
                </table>    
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

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>  
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>  
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap.min.js"></script>  
<script src="https://cdn.datatables.net/fixedheader/3.3.2/js/dataTables.fixedHeader.min.js"></script>  
<script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>  
<script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap.min.js"></script>  

 
<script src="https://cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>
<link href="https://nightly.datatables.net/css/jquery.dataTables.css" rel="stylesheet" type="text/css" />
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>

 <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
 <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
 <script src="https://cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>
 -->

 <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
 <script src="https://cdn.datatables.net/2.0.0/js/dataTables.js"></script>
 <script src="https://cdn.datatables.net/fixedheader/4.0.0/js/dataTables.fixedHeader.js"></script>
 <script src="https://cdn.datatables.net/fixedheader/4.0.0/js/fixedHeader.dataTables.js"></script>
 <script src="https://cdn.datatables.net/rowgroup/1.5.0/js/dataTables.rowGroup.js"></script>
 <script src="https://cdn.datatables.net/rowgroup/1.5.0/js/rowGroup.dataTables.js"></script>

<!--<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
 <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
 <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
 <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
 <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script> -->
<!--
    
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
var x, i, j, l, ll, selElmnt, a, b, c;
/*look for any elements with the class "custom-select":*/
x = document.getElementsByClassName("custom-select");
l = x.length;
for (i = 0; i < l; i++) {
  selElmnt = x[i].getElementsByTagName("select")[0];
  ll = selElmnt.length;
  /*for each element, create a new DIV that will act as the selected item:*/
  a = document.createElement("DIV");
  a.setAttribute("class", "select-selected select-selected-bottom-rounded");
  a.innerHTML = selElmnt.options[selElmnt.selectedIndex].innerHTML;
  x[i].appendChild(a);
  /*for each element, create a new DIV that will contain the option list:*/
  b = document.createElement("DIV");
  b.setAttribute("class", "select-items select-hide");
  for (j = 1; j < ll; j++) {
    /*for each option in the original select element,
    create a new DIV that will act as an option item:*/
    c = document.createElement("DIV");
    c.innerHTML = selElmnt.options[j].innerHTML;
    c.addEventListener("click", function(e) {
        /*when an item is clicked, update the original select box,
        and the selected item:*/
        var y, i, k, s, h, sl, yl;
        s = this.parentNode.parentNode.getElementsByTagName("select")[0];
        sl = s.length;
        h = this.parentNode.previousSibling;
        for (i = 0; i < sl; i++) {
          if (s.options[i].innerHTML == this.innerHTML) {
            s.selectedIndex = i;
            h.innerHTML = this.innerHTML;
            y = this.parentNode.getElementsByClassName("same-as-selected");
            yl = y.length;
            for (k = 0; k < yl; k++) {
              y[k].removeAttribute("class");
            }
            this.setAttribute("class", "same-as-selected");
            break;
          }
        }
        h.click();
    });
    b.appendChild(c);
  }
  x[i].appendChild(b);
  a.addEventListener("click", function(e) {
      /*when the select box is clicked, close any other select boxes,
      and open/close the current select box:*/
      e.stopPropagation();
      closeAllSelect(this);
      this.nextSibling.classList.toggle("select-hide");
      this.classList.toggle("select-arrow-active");
      this.classList.toggle("select-selected-bottom-square");
    });
}
function closeAllSelect(elmnt) {
  /*a function that will close all select boxes in the document,
  except the current select box:*/
  var x, y, i, xl, yl, arrNo = [];
  x = document.getElementsByClassName("select-items");
  y = document.getElementsByClassName("select-selected");
  xl = x.length;
  yl = y.length;
  for (i = 0; i < yl; i++) {
    if (elmnt == y[i]) {
      arrNo.push(i)
    } else {
      y[i].classList.remove("select-arrow-active");
      y[i].classList.remove("select-selected-bottom-square");
    }
  }
  for (i = 0; i < xl; i++) {
    if (arrNo.indexOf(i)) {
      x[i].classList.add("select-hide");
    }
  }
}
/*if the user clicks anywhere outside the select box,
then close all select boxes:*/
document.addEventListener("click", closeAllSelect);
    </script>

<script>/*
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
});*/

/**/ new DataTable('#example', {   
  fixedHeader: true, 
    responsive: true,   
    filter: true,
    order: [[1, 'asc']],
    pageLength:5,
    responsive: true,   
    lengthChange: false, 
    info: false,
    ordering: false,
    rowGroup: {
            dataSrc: [4, 2]  , 
            startRender: function(rows, group) {
            if (group == 'January' || group == 'February' || group == 'March' || group == 'April' ||
                group == 'May' || group == 'June' || group == 'July' || group == 'August' || group ==
                'September' || group == 'October' || group == 'November' || group == 'December') {
                return $(
                    '<tr class="group group-start"><td style="background-color:#ACCDB9 ;font-size:16px;font-weight:bold"  colspan="8">' +
                    group + '</td></tr>');
            } else {
                return $(
                    '<tr class="group group-start"><td style="background-color:#d3f5f4 ;font-size:16px;font-weight:bold"  colspan="8"> ' +
                    group + '</td></tr>');
            }
            }
          },
    columnDefs: [ 
                     { targets: [2, 4], visible: false }, 
                    { targets: '_all', visible: true } , 
                    { 
                    targets: 3 
                     }
                ]  ,
    aoColumns : [
      { sWidth: '2%' },
      { sWidth: '7%' },
      { sWidth: '7%' },
      { sWidth: '7%' }, 
      { sWidth: '5%' },  
      { sWidth: '7%' }, 
      { sWidth: '5%' },  
      { sWidth: '3%' }
  ]
});
</script>

<script type="text/javascript">
/* new DataTable('#table-fill', {   
    responsive: true, 
    filter: true,
    info: false,
    ordering: false,
    paging: true,
    autoWidth: false ,
    searching: true,
    deferRender: true ,      
   /* aoColumns : [
      { sWidth: '30%' },
      { sWidth: '15%' },
      { sWidth: '5%' },
      { sWidth: '10%' },
      { sWidth: '10%' },
      { sWidth: '10%' },
      { sWidth: '10%' },
      { sWidth: '10%' }
    ],* /
    rowReorder: {
        selector: 'td:nth-child(1)'
    }
});
new $.fn.dataTable.FixedHeader( table );*/
    </script> 
<script> 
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
/*	$(document).ready(function() {
	var table = $('#example').DataTable();   
	$("#teams_name").on('change', function() { 
		table.column(1).search($(this).val()).draw();
	});   
 $.fn.dataTable.ext.errMode = 'throw';
	});*/
</script>  
<script> 
</script>
<script>
/*	$(document).ready(function(){
	  var table = $('#example').DataTable( {  
		"drawCallback": function( settings ) { 
		$('[data-toggle="popover"]').popover();  
		},
		});
	});*/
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