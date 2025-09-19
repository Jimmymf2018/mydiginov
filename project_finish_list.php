<?php 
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
  margin-left:10px;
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

/* ref https://datatables.net/forums/discussion/70046/how-can-i-remove-all-sort-arrows-from-all-columns */
 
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
}
</style>  
  
 <style>   

tr.group,
tr.group:hover {
    background-color: #ddd !important;
} 

.table .thead-dark th {
  color: #fff;
  background-color: #212529;
  border-color: #b2c2b3;
}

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
    /*select2*/ 
.form-control {
    border-radius: 2;
    box-shadow: none;
    border-color: #d2d6de
}
.form-unit .select2-container, .form-unit .select2-selection {
    width: 100% !important;
}
.select2-hidden-accessible {
    border: 0 !important;
    clip: rect(0 0 0 0) !important;
    height: 1px !important;
    margin: -1px !important;
    overflow: hidden !important;
    padding: 0 !important;
    position: absolute !important;
    width: 1px !important
} 

.select2-container--default .select2-selection--single,
.select2-selection .select2-selection--single {
    border: 1px solid #d2d6de;
    border-radius: 0;
    padding: 6px 12px;
    height: 34px
}

.select2-container--default .select2-selection--single {
    background-color: #fff;
    border: 1px solid #aaa;
    border-radius: 4px
}

.select2-container .select2-selection--single {
    box-sizing: border-box;
    cursor: pointer;
    display: block;
    height: 28px;
    user-select: none;
    -webkit-user-select: none
}

.select2-container .select2-selection--single .select2-selection__rendered {
    padding-right: 10px
}

.select2-container .select2-selection--single .select2-selection__rendered {
    padding-left: 0;
    padding-right: 0;
    height: auto;
    margin-top: -3px
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #444;
    line-height: 28px
}

.select2-container--default .select2-selection--single,
.select2-selection .select2-selection--single {
    border: 0px solid #d2d6de;
    border-radius: 0 !important;
    padding: 6px 12px;
    height: 40px !important
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 26px;
    position: absolute;
    top: 6px !important;
    right: 1px;
    width: 22px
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
  /*float:left;*/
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
 /* margin: 70px auto 0px auto; 
  border-radius: 30px; */
  background-color: #ffffff; 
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
  border-bottom:4px solid #9ea7af;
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
  border-bottom: 1px solid #C1C3D1;
  color:#666B85;
  font-size:14px;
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

#myHeader > tbody tr:first-of-type td {
  border-color: #f9f9f9;
  border-bottom: 0;
}

#myHeader tr:nth-of-type(2) td {
  border-top: none;
}

@media print {
  table {
    border: 0 !important;
  }
  #myHeader tr:first-of-type td {
    border: 0 !important;
  }
}
</style>
 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<script src="config/js/jquery.dataTables.min.js"></script>
 <script src="config/js/dataTables.bootstrap.min.js"></script>		
 <link rel="stylesheet" href="config/css/dataTables.bootstrap.min.css" />
 <script src="config/js/ajax.js"></script>	
 <link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet">            
 

 <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>

<section style="padding-bottom: 100px; width: auto;margin: 0 auto;"> 
<div class="scrollable">
      <div class="row" style="background-color:#D1D1D1;">
          <div class="column side" style="background-color:#D1D1D1;">
            <br>
            <b><span class="d-flex justify-content-center">Project Execution Plan</span></b> <br> 
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                    <img  class="element" src="assets/img/reshot-illustration-startup-meeting-2B4Z5PCXW3.svg" width="206px" height="244px">
                   </a> </center><br></span>  
                   <?php if($_SESSION['login_inov_jabatan']<>'209'){?>  
                  <?php include 'sidenav.php';?>
                  <?php }else{} ?>
                    <br> 
          </div>     
          <div class="column middle"  style="background-color:#E5E5E5;;position:relative;">    
              <div class="col container-padding">  
                  <div class="row"> 
                  <div class="report-container"> 
                <div class="report-header"> 
                    <h3 class="recent-Articles">FINISH PROJECT LIST</h3>  
                </div>  <br>
                <div class="row">  
                <div class="row mb-3"> 
                   <table  id="myHeader" style="border:none" width="100%"  cellspacing="0" cellpadding="0">
                    <td>
                     Year's : </td> <td>
                             <div class="mb-3">
                <form class="scrollable" action="<?php $_SERVER['PHP_SELF'];?>"  method="post"> 
                              <select  class="form-control col-sm-1 col-form-label" id="myDropDown"   name="myDropDown" >
                                <option value='-' selected>-</option>
                                <option value='2024'>2024</option>
                                <option value='2025'>2025</option>
                                <option value='2026'>2026</option>
                                <option value='2027'>2027</option>
                              </select>
                             </div></td><td>
                             <div class="col-mb-2">
                              <button class="btn btn-primary btn-xl js-scroll-trigger" type="submit" name="but_search"  style="background-color:#0071BC">Show</button>   
                        </div>  </td>
                         <td>
                      <div class="col-sm-2"> 
                        <a href="excel_finish.php" type="submit" name="submit" class="btn btn-outline-success border-success"  value="Excel"><i style="font-size:24px" class="fa">&#xf1c3;</i> Excel</a>
                      </div>  </td>
                  </table>
                         <div style="height:450px;max-width:100%;overflow:auto;overflow-x: hidden;">
                          <table id="example" class="table table-striped table-bordered table-hover" width="100%" cellspacing="0">
                                  <thead  style="background-color:#0071BC">
                                      <tr> 
                                          <th    style="text-align:center;font-weight: bold;">Project ID</th>
                                          <th   style="text-align:center;font-weight: bold;">Project Title</th>
                                          <th   style="text-align:center;font-weight: bold;">Company</th>
                                          <th    style="text-align:center;font-weight: bold;">Leader</th>  
                                           <th  style="text-align:center;font-weight: bold;">Plan</th>
                                          <th  style="text-align:center;font-weight: bold;">Do</th>
                                          <th  style="text-align:center;font-weight: bold;">Check &<br>Action</th>
                                          <th  style="text-align:center;font-weight: bold;">Final</th> 
                                         <th    style="text-align:center;font-weight: bold;">View</th>
                                      </tr> 
                                  </thead> 
                          <tbody>
                      <?php  if(isset($_POST['but_search'])){ 
                            if(isset($_POST['myDropDown'])){    
                            $date2 =  $_POST['myDropDown'];   ?> 
                                    <?php
                                     
                                      $qry = $conn->query("SELECT *,trim(a.project_id) as project_id,a.teams_id as tim,a.approve1 as app1,a.approve2 as app2,a.reject1 as rej1,a.reject2 as rej2 FROM project_list a 
                                                          LEFT JOIN team_list c ON a.teams_id=c.teams_id 
                                                          LEFT JOIN schedule_time f ON a.project_id=f.project_id
                                                          LEFT JOIN company e ON e.company_id=c.company_id  
                                                          LEFT JOIN m_dept b ON c.dept_id=b.dept_id
                                                          LEFT JOIN management g ON g.management_id=c.management_id 
                                                          LEFT JOIN effect h ON a.project_id=h.project_id   
                                                           WHERE YEAR(a.date_created)='$date2' AND a.status_project=5  
                                                          GROUP BY a.project_id
                                                          ORDER BY a.id ASC;"); 
                                      while($row= $qry->fetch_assoc()):   
                                      $company_sub_name=  $row['company_sub_name'];
                                      $dept_name=  $row['dept_name']; 
                                      $description=  $row['descrip']; 
                                      $management_name=  $row['management_name']; 
                                      $teams_name=  $row['teams_name'];
                                      $teams_id=  $row['tim'];
                                      $project_name=  $row['project_name'];
                                      $project_id=  $row['project_id'];  
                                      $date_approve1=$row['date_approve1'];
                                      $description1=  $row['description1'];
                                      $date_approve2=$row['date_approve2'];
                                      $description2=  $row['description2'];
                                      $approve1=$row['app1'];
                                      $approve2=$row['app2'];
                                      $reject1=$row['rej1'];
                                      $reject2=$row['rej2'];
                                      $approve3=$row['approve3'];
                                      $leader_id=  $row['leader_id']; 
                                      $schedule_plan=  $row['schedule_plan'];
                                      $schedule_do=  $row['schedule_do'];
                                      $schedule_action=  $row['schedule_action'];
                                      $schedule_final=  $row['schedule_final'];  
                                      $effect1=$row['effect1']; 
                                      $effect2=$row['effect2']; 
                                      $effect3=$row['effect3']; 
                                      $effect4=$row['effect4']; 
                                      $effect5=$row['effect5']; 
                                      $effect6=$row['effect6'];

                                      ?> 
                                      <tr>  <?php if($reject1==1 || $reject2==1){ ?> 
                                          <td><b><?php echo $project_id; ?></b></td>
                                          <td><?php echo $project_name; ?></td>
                                          <td><?php echo $company_sub_name; ?></td> 
                                                <?php 
                                                $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$leader_id'");
                                                while($raw= $teams->fetch_assoc()):
                                                ?>
                                          <td><?php echo $raw['employee_name']; ?></td>
                                              <?php endwhile; ?>
                                              <?php 
                                                  $teams = $conn->query("SELECT * FROM schedule_time WHERE project_id='$project_id'");
                                                  while($raw= $teams->fetch_assoc()):
                                              ?> 
                                          <td><input class="w3-select" value="<?php echo $row['schedule_plan']; ?>"  disabled>&nbsp;</input></td>
                                          <td><input class="w3-select" value="<?php echo $raw['schedule_do']; ?>" disabled>&nbsp;</input></td>
                                          <td><input class="w3-select" value="<?php echo $raw['schedule_action']; ?>" disabled>&nbsp;</input> </td>
                                          <td><input class="w3-select" value="<?php echo $raw['schedule_final']; ?>" disabled>&nbsp;</input> </td>
                                              <?php endwhile; ?>
                                          <td>
                                          <?php if($approve1==0 || $approve2==0){?> 
                                            <button   class="btn btn-outline-primary border-primary">Wait Approval</button></td>
                                          <?php } else if($approve1==1 || $approve2==1){?> 
                                            <button   class="btn btn-outline-success border-success" data-toggle="modal"  data-target="#modal<?php echo $project_id; ?>">View</button></td>  
                                            <?php } else {} ?>  

                                          <?php } else { ?>

                                            <td><b><?php echo $project_id; ?></b></td>
                                            <td><?php echo $project_name; ?></td>
                                            <td><?php echo $company_sub_name; ?></td> 
                                                  <?php 
                                                  $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$leader_id'");
                                                  while($raw= $teams->fetch_assoc()):
                                                  ?>
                                            <td><?php echo $raw['employee_name']; ?></td>
                                                <?php endwhile; ?>
                                                <?php 
                                                    $teams = $conn->query("SELECT * FROM schedule_time WHERE project_id='$project_id'");
                                                    while($raw= $teams->fetch_assoc()):
                                                ?> 
                                            <td><div class="w3-select" value=""  disabled>&nbsp;<?php echo $row['schedule_plan']; ?></div></td>
                                            <td><div class="w3-select" value="" disabled>&nbsp;<?php echo $raw['schedule_do']; ?></div></td>
                                            <td><div class="w3-select" value="" disabled>&nbsp;<?php echo $raw['schedule_action']; ?></div> </td>
                                            <td><div class="w3-select" value="" disabled>&nbsp;<?php echo $raw['schedule_final']; ?></div> </td>
                                                <?php endwhile; ?>
                                            <td>
                                            <?php if($approve1==0 && $_SESSION['login_inov_jabatan']<>'203'){?>   
                                              <button   class="btn btn-outline-danger border-primary">Pending Facilitator</button>
                                            <?php } else {?> 
                                              <button   class="btn btn-outline-success border-success" data-toggle="modal"  data-target="#modal<?php echo $project_id; ?>">View</button>  
                                              <?php } ?> 
                                                  
 </td>
                  <div class="modal" id="modal<?php echo $project_id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog  modal-xl">
                      <div class="modal-content">
                            <div class="modal-header">
                               <!-- <h5 class="modal-title" id="exampleModalLabel">View Project Registration </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>-->

                                <div class="report-container"> <br>
                                  <div class="table-responsive-md">  
                                      <div class="col-md-12"> 
                                      <div class="report-header"> 
                                          <h3 class="recent-Articles">Finish Project </h3>  <b></b>No : <?php echo $project_id; ?></b>
                                      </div>                    
                                </div> 
                            </div> 
                            <div class="modal-body">
                                <form  class="row g-10 "> 
                                  <div class="col width-7 container-padding">     
                                      <div class="row"> 
                                        <div class="col-md-12">
                                          <div class="col">
                                              <h6><p  style="color:#1F4761"><b>PROJECT</b></p></h6>
                                          </div> 
                                        </div> 
                                        <div class="row"> 
                                            <div class="col-md-12">
                                              <div class="row">
                                                  <div class="col-md-8">
                                                      <label class="form-label"  style="color:#0071BC">Project Title</label>
                                                      <input type="text" class="w3-select"  value="<?php echo $project_name; ?>" id="inputPassword" disabled>
                                                  </div> 
                                                  <div class="col-md-4">
                                                      <label class="form-label"  style="color:#0071BC">Project ID</label>
                                                      <input type="text" class="w3-select"  value="<?php echo $project_id; ?>" id="inputEmail" disabled>
                                                  </div>
                                              </div> 
                                            </div> 
                                        </div> 
                                        <br>
                                        <div class="row"> 
                                              <div class="col-md-12">
                                                <h6><p  style="color:#1F4761"><b>EFFECT TYPE</b></p></h6>
                                                <div class="row p-3 border" style="background-color:#FFFFFF">
                                                  <div class="col-md-2">
                                                    <div class="form-check">
                                                    <?php if($effect1=='1'){?>
                                                      <input class="form-check-input" type="checkbox" id="effect_type" name="effect1" value="<?php echo $effect1;?>" checked disabled>
                                                      <?php } else { ?> 
                                                      <input class="form-check-input" type="checkbox" id="effect_type" name="effect1" value="" disabled>
                                                      <?php }?>
                                                      <label class="form-check-label" >Productivity</label>
                                                    </div> 
                                                  </div>
                                                  <div class="col-md-2">
                                                    <div class="form-check">
                                                    <?php if($effect2=='2'){?>
                                                      <input class="form-check-input" type="checkbox" id="effect_type" name="effect2" value="<?php echo $effect2;?>" checked disabled>
                                                      <?php } else { ?> 
                                                      <input class="form-check-input" type="checkbox" id="effect_type" name="effect2" value="" disabled>
                                                      <?php }?>
                                                      <label class="form-check-label" >Quality</label>
                                                    </div> 
                                                  </div>
                                                  <div class="col-md-2">
                                                    <div class="form-check">
                                                    <?php if($effect3=='3'){?>
                                                      <input class="form-check-input" type="checkbox" id="effect_type" name="effect3" value="<?php echo $effect3;?>" checked disabled>
                                                      <?php } else { ?> 
                                                      <input class="form-check-input" type="checkbox" id="effect_type" name="effect3" value="" disabled>
                                                      <?php }?>
                                                      <label class="form-check-label" >Cost</label>
                                                    </div> 
                                                  </div>
                                                  <div class="col-md-2">
                                                    <div class="form-check">
                                                    <?php if($effect4=='4'){?>
                                                      <input class="form-check-input" type="checkbox" id="effect_type" name="effect4" value="<?php echo $effect4;?>" checked disabled> 
                                                      <?php } else { ?> 
                                                      <input class="form-check-input" type="checkbox" id="effect_type" name="effect4" value="" disabled>
                                                      <?php }?>
                                                      <label class="form-check-label">Safety</label>
                                                    </div>
                                                  </div>
                                                  <div class="col-md-2">
                                                    <div class="form-check">
                                                    <?php if($effect5=='5'){?>
                                                      <input class="form-check-input" type="checkbox" id="effect_type" name="effect5" value="<?php echo $effect5;?>" checked disabled>
                                                      <?php } else { ?> 
                                                      <input class="form-check-input" type="checkbox" id="effect_type" name="effect5" value="" disabled>
                                                      <?php }?>
                                                      <label class="form-check-label">Environment</label>
                                                    </div> 
                                                  </div> 
                                                  <div class="col-md-2">
                                                  <div class="form-check">
                                                  <?php if($effect6=='6'){?>
                                                    <input class="form-check-input" type="checkbox" id="effect_type" name="effect6" value="<?php echo $effect6;?>" checked disabled>
                                                    <?php } else { ?> 
                                                    <input class="form-check-input" type="checkbox" id="effect_type" name="effect6" value="" disabled>
                                                    <?php }?>
                                                    <label class="form-check-label">Other</label>
                                                  </div> 
                                                  </div> 
                                                </div>   
                                              </div>   
                                        </div> 
                                        <br> 
                                        <div class="row"> 
                                          <div class="col-md-12">
                                            <h6><p  style="color:#1F4761"><b>SCHEDULE</b></p></h6>
                                                <div class="row">
                                                  <!--  <div class="col-md-2"> 
                                                          <div class="inputText">Register</div>
                                                          <input type="date" class="form-control" name="schedule_register" id="schedule_register" value="<?php echo $schedule_register; ?>" required="required"  value="<?php echo $schedule_register; ?>"  style="background-color:white;margin-bottom:5px"  disabled>
                                                  
                                                    </div>  -->
                                                    <div class="col-md-3"> 
                                                          <div class="inputText">Plan</div>
                                                          <input type="date" class="form-control  w3-select" style="text-align:center"  name="schedule_plan" id="schedule_plan" value="<?php echo $schedule_plan; ?>" required="required"  style="background-color:white;margin-bottom:5px"  disabled>
                                                    </div>  
                                                    <div class="col-md-3"> 
                                                          <div class="inputText">Do</div>
                                                          <input type="date" class="form-control  w3-select" style="text-align:center" name="schedule_do" id="schedule_do" value="<?php echo $schedule_do; ?>" required="required"   style="background-color:white;margin-bottom:5px"  disabled>
                                                    </div>  
                                                    <div class="col-md-3"> 
                                                          <div class="inputText">Check / Action</div>
                                                          <input type="date" class="form-control  w3-select" style="text-align:center"  name="schedule_action" id="schedule_action" value="<?php echo $schedule_action; ?>" required="required" style="background-color:white;margin-bottom:5px"  disabled>
                                                    </div>
                                                    <div class="col-md-3"> 
                                                          <div class="inputText">Final</div>
                                                          <input type="date" class="form-control  w3-select" style="text-align:center" name="schedule_action" id="schedule_action" value="<?php echo $schedule_final; ?>" required="required"  style="background-color:white;margin-bottom:5px"  disabled>
                                                    </div> 
                                                </div>   
                                          </div>   
                                        </div>   
                                        <br> 
                                        <div class="row"> 
                                            <div class="col-md-12">
                                              <div class="row">
                                                <div class="col-md-8">
                                        <br> 
                                                  <label for="inputState" class="form-label"  style="color:#0071BC">Team Name</label> 
                                                      <?php
                                                          $fakultas = mysqli_query($conn,"SELECT * FROM team_list a LEFT JOIN  teams_sheet b 
                                                                                      ON a.teams_id=b.teams_id 
                                                                                      WHERE a.teams_id='$teams_id' GROUP BY a.teams_id");
                                                          while($raw= $fakultas->fetch_assoc()):  
                                                          ?> 
                                                          <input class="form-control w3-select form-select-solid" style="background-color:white" name="teams_name" id="teams_name" value="<?php echo $raw['teams_name']; ?>"  disabled>
                                                        <?php endwhile; ?>  
                                                </div>
                                                <div class="col-md-4">
                                        <br> 
                                                  <label for="inputState" class="form-label" style="color:#0071BC">Teams Leader</label>  	 
                                                  <?php 
                                                    $teams = $conn->query("SELECT * FROM employee WHERE employee_id=' $leader_id'");
                                                    while($raw= $teams->fetch_assoc()):
                                                    ?>
                                                    <input class="form-control w3-select form-select-solid" style="background-color:white" name="leader_id" id="leader_id" value="<?php echo $raw['employee_name']; ?>"  disabled>
                                                    <?php endwhile; ?>  
                                                </div>
                                              </div>   
                                            </div>
                                        </div>  
                                    <?php
                                      $fakultas = mysqli_query($conn,"SELECT * FROM team_list a LEFT JOIN  teams_sheet b 
                                                    ON a.teams_id=b.teams_id 
                                                    WHERE a.teams_id=trim('$teams_id') GROUP BY a.teams_id");
                                      while($raw= $fakultas->fetch_assoc()): 
                                      $emp1=$raw['emp1'];
                                      $emp2=$raw['emp2'];
                                      $emp3=$raw['emp3'];
                                      $emp4=$raw['emp4'];
                                      $emp5=$raw['emp5'];
                                      $emp6=$raw['emp6'];
                                      $emp7=$raw['emp7'];
                                      $emp8=$raw['emp8'];
                                      $emp9=$raw['emp9'];
                                      $emp10=$raw['emp10']; 
                                    ?> 
                                          <div class="row">  
                                                    <div class="col-md-12">    
                                                      <div class="row">   
                                                        <div class="col" >    
                                    <br>                            
                                                <div class="inputText" style="color:#0071BC">Members</div>  
                                                            <div class="col-md-12">   
                                                                        <select style="width: 100%" class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 1" name="emp1" id="emp1"  disabled>
                                                                                <option></option>
                                                                                <?php 
                                                                                    $teams = $conn->query("SELECT * FROM employee ");
                                                                                    while($row= $teams->fetch_assoc()):
                                                                                    ?>
                                                                                <option
                                                                                    class="teams<?php echo $row['employee_id'] ?>"
                                                                                    role="<?php echo $row['employee_id']; ?>"
                                                                                    value="<?php echo $row['employee_id'] ?>"
                                                                                    <?php echo isset($emp1) && in_array($row['employee_id'],explode(',',$emp1)) ? "selected" : '' ?>>
                                                                                    <?php echo ucwords($row['employee_name']) ?>
                                                                                </option>
                                                                                <?php endwhile; ?>
                                                                            </select> 
                                                            </div>
                                                            <div class="col-md-12">   
                                                                    <select style="width: 100%" class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 2" name="emp1" id="emp1"  disabled>
                                                                        <option></option>
                                                                        <?php 
                                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                                            while($row= $teams->fetch_assoc()):
                                                                            ?>
                                                                        <option
                                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                                            role="<?php echo $row['employee_id']; ?>"
                                                                            value="<?php echo $row['employee_id'] ?>"
                                                                            <?php echo isset($emp2) && in_array($row['employee_id'],explode(',',$emp2)) ? "selected" : '' ?>>
                                                                            <?php echo ucwords($row['employee_name']) ?>
                                                                        </option>
                                                                        <?php endwhile; ?>
                                                                    </select> 
                                                            </div>   
                                                            <div class="col-md-12">  
                                                                        <select style="width: 100%" class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 3" name="emp1" id="emp1"  disabled>
                                                                                <option></option>
                                                                                <?php 
                                                                                    $teams = $conn->query("SELECT * FROM employee ");
                                                                                    while($row= $teams->fetch_assoc()):
                                                                                    ?>
                                                                                <option
                                                                                    class="teams<?php echo $row['employee_id'] ?>"
                                                                                    role="<?php echo $row['employee_id']; ?>"
                                                                                    value="<?php echo $row['employee_id'] ?>"
                                                                                    <?php echo isset($emp3) && in_array($row['employee_id'],explode(',',$emp3)) ? "selected" : '' ?>>
                                                                                    <?php echo ucwords($row['employee_name']) ?>
                                                                                </option>
                                                                                <?php endwhile; ?>
                                                                            </select> 
                                                            </div>
                                                            <div class="col-md-12">  
                                                                    <select style="width: 100%" class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 4" name="emp1" id="emp1"  disabled>
                                                                        <option></option>
                                                                        <?php 
                                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                                            while($row= $teams->fetch_assoc()):
                                                                            ?>
                                                                        <option
                                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                                            role="<?php echo $row['employee_id']; ?>"
                                                                            value="<?php echo $row['employee_id'] ?>"
                                                                            <?php echo isset($emp4) && in_array($row['employee_id'],explode(',',$emp4)) ? "selected" : '' ?>>
                                                                            <?php echo ucwords($row['employee_name']) ?>
                                                                        </option>
                                                                        <?php endwhile; ?>
                                                                    </select> 
                                                            </div>  
                                                            <div class="col-md-12">  
                                                                    <select style="width: 100%" class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 5" name="emp1" id="emp1"  disabled >
                                                                        <option></option>
                                                                        <?php 
                                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                                            while($row= $teams->fetch_assoc()):
                                                                            ?>
                                                                        <option
                                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                                            role="<?php echo $row['employee_id']; ?>"
                                                                            value="<?php echo $row['employee_id'] ?>"
                                                                            <?php echo isset($emp5) && in_array($row['employee_id'],explode(',',$emp5)) ? "selected" : '' ?>>
                                                                            <?php echo ucwords($row['employee_name']) ?>
                                                                        </option>
                                                                        <?php endwhile; ?>
                                                                    </select> 
                                                            </div>      
                                                        </div>  
                                                        <div class="col" >      
                                    <br> 
                                                          <div class="col-md-12">  
                                    <br> 
                                                                      <select style="width: 100%" class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 6" name="emp1" id="emp1"  disabled >
                                                                              <option></option>
                                                                              <?php 
                                                                                  $teams = $conn->query("SELECT * FROM employee ");
                                                                                  while($row= $teams->fetch_assoc()):
                                                                                  ?>
                                                                              <option
                                                                                  class="teams<?php echo $row['employee_id'] ?>"
                                                                                  role="<?php echo $row['employee_id']; ?>"
                                                                                  value="<?php echo $row['employee_id'] ?>"
                                                                                  <?php echo isset($emp6) && in_array($row['employee_id'],explode(',',$emp6)) ? "selected" : '' ?>>
                                                                                  <?php echo ucwords($row['employee_name']) ?>
                                                                              </option>
                                                                              <?php endwhile; ?>
                                                                          </select> 
                                                          </div> 
                                                          <div class="col-md-12">  
                                                                  <select style="width: 100%" class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 7" name="emp1" id="emp1"  disabled>
                                                                      <option></option>
                                                                      <?php 
                                                                          $teams = $conn->query("SELECT * FROM employee ");
                                                                          while($row= $teams->fetch_assoc()):
                                                                          ?>
                                                                      <option
                                                                          class="teams<?php echo $row['employee_id'] ?>"
                                                                          role="<?php echo $row['employee_id']; ?>"
                                                                          value="<?php echo $row['employee_id'] ?>"
                                                                          <?php echo isset($emp7) && in_array($row['employee_id'],explode(',',$emp7)) ? "selected" : '' ?>>
                                                                          <?php echo ucwords($row['employee_name']) ?>
                                                                      </option>
                                                                      <?php endwhile; ?>
                                                                  </select> 
                                                          </div>   
                                                          <div class="col-md-12">  
                                                              <select style="width: 100%" class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 8" name="emp1" id="emp1"  disabled>
                                                                      <option></option>
                                                                      <?php 
                                                                          $teams = $conn->query("SELECT * FROM employee ");
                                                                          while($row= $teams->fetch_assoc()):
                                                                          ?>
                                                                      <option
                                                                          class="teams<?php echo $row['employee_id'] ?>"
                                                                          role="<?php echo $row['employee_id']; ?>"
                                                                          value="<?php echo $row['employee_id'] ?>"
                                                                          <?php echo isset($emp8) && in_array($row['employee_id'],explode(',',$emp8)) ? "selected" : '' ?>>
                                                                          <?php echo ucwords($row['employee_name']) ?>
                                                                      </option>
                                                                      <?php endwhile; ?>
                                                                  </select> 
                                                          </div> 
                                                          <div class="col-md-12">  
                                                                  <select style="width: 100%" class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 9" name="emp1" id="emp1"  disabled>
                                                                      <option></option>
                                                                      <?php 
                                                                          $teams = $conn->query("SELECT * FROM employee ");
                                                                          while($row= $teams->fetch_assoc()):
                                                                          ?>
                                                                      <option
                                                                          class="teams<?php echo $row['employee_id'] ?>"
                                                                          role="<?php echo $row['employee_id']; ?>"
                                                                          value="<?php echo $row['employee_id'] ?>"
                                                                          <?php echo isset($emp9) && in_array($row['employee_id'],explode(',',$emp9)) ? "selected" : '' ?>>
                                                                          <?php echo ucwords($row['employee_name']) ?>
                                                                      </option>
                                                                      <?php endwhile; ?>
                                                                  </select> 
                                                          </div> 
                                                          <div class="col-md-12">  
                                                                  <select style="width: 100%" class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 10" name="emp10" id="emp10"  disabled>
                                                                      <option></option>
                                                                      <?php 
                                                                          $teams = $conn->query("SELECT * FROM employee ");
                                                                          while($row= $teams->fetch_assoc()):
                                                                          ?>
                                                                      <option
                                                                          class="teams<?php echo $row['employee_id'] ?>"
                                                                          role="<?php echo $row['employee_id']; ?>"
                                                                          value="<?php echo $row['employee_id'] ?>"
                                                                          <?php echo isset($emp10) && in_array($row['employee_id'],explode(',',$emp10)) ? "selected" : '' ?>>
                                                                          <?php echo ucwords($row['employee_name']) ?>
                                                                      </option>
                                                                      <?php endwhile; ?>
                                                                  </select>   
                                                          </div>     
                                                        </div>     
                                                      </div>     
                                                    </div>  
                                          </div>    
                                          <?php endwhile; ?>  
                                          <div class="row">  
                                            <div class="col-md-12"><br>
                                                <label for="inputAddress" class="form-label" style="color:#0071BC">Problem Statement</label> 
                                                <textarea type="text" class="form-control form-select-solid" id="inputAddress"  disabled><?php echo $description; ?></textarea>
                                            </div> 
                                          </div>  
                                          <div class="row">
                                            <div class="col-12">
                                                <br>   
                                                <div class="modal-footer">
                                                      <a href="#" class="btn btn-outline-success" data-dismiss="modal">Close</a>
                                                </div>
                                            </div> 
                                          </div>  
                                      </div> 
                                  </div>
                                </form>   
                                </div>
                            </div>
                          </div> 
                        </div> 
                        <?php } endwhile; ?> <?php }}; ?>   
                      </tr> 
                          </tbody>
                          </table>   
                        </div> 
                    </div>
</section> 

                </div>
            </div>  
          </div>   
        </div>   
  </div>    
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>  
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>  
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap.min.js"></script>  
<script src="https://cdn.datatables.net/fixedheader/3.3.2/js/dataTables.fixedHeader.min.js"></script>  
<script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>  
<script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap.min.js"></script>  


<script src="http://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.js"></script>
<script src="https://cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>
<link href="https://nightly.datatables.net/css/jquery.dataTables.css" rel="stylesheet" type="text/css" />
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
 <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
 <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
 <script src="https://cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>
<script>
    $(document).ready(function() {
    $('.teams_member').select2();
});
</script> 
<script type="text/javascript">
 new DataTable('#example', {   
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
    scrollCollapse: true,
    bAutoWidth: true, 
    rowGroup: {
            dataSrc: [2, 1]  ,
            startRender: function(rows, group) {
                return $('<tr class="group group-start"><td style="background-color: #D9EBFF;font-size:14px;" colspan="9">' + group + '</td></tr>');
            }
          }, 
          
  columnDefs: [ 
                    { targets: [1, 2], visible: false }, 
                  { targets: '_all', visible: true } , 
                  { 
                  targets: 3 
                    }
              ]  ,
    order: [ 1, 'asc' ], 
    rowReorder: {
        selector: 'td:nth-child(1)'
    }
});
    </script> 
<script>  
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