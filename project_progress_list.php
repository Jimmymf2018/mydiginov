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
 
/* ref https://datatables.net/forums/discussion/70046/how-can-i-remove-all-sort-arrows-from-all-columns 
 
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

span { border-radius:18px;padding:7px 12px;text-align:center; }
.red { background:#FC3604;color:white;top: 5px; position: relative; }
.yellow {background:yellow;color:white;top: 5px; position: relative; }
.green { background:teal;color:white;top: 5px; position: relative; }
.blue { background:blue; color:white;top: 5px; position: relative;}
.gray { background:#ADADAD; color:white;top: 5px; position: relative;}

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
  min-height: 400px; 
  max-width: 1250px; 
 /* margin: 70px auto 0px auto; 
  border-radius: 30px; */
  background-color: #ffffff; 
  box-shadow: 3px 3px 10px rgb(188, 188, 188); 
  padding: 0px 20px 20px 20px;  
   margin-left: 5px;  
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

.table-fill {
  background: #0071BC;
  border-radius:3px;
  border-collapse: collapse;
  border: 1px solid #FFFFFF;
  height: 520px;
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
  color:#0071BC;;
  background:#0071BC;
  border-bottom:4px solid #9ea7af;
  border-right: 1px solid #FFFFFF;
  font-size:18px;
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
  font-size:16px;
  font-weight:normal;
  text-shadow: 0 1px 1px rgba(256, 256, 256, 0.1);
}
 
.hide .alert {
  padding: 20px;
  background-color: #EED5D5; /* Red */
  color: white;
  margin-bottom: 15px;
}

.hide {
  display: none; 
}

.myDIV:hover + .hide {
  display: block;
  color: black;  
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
 

.label {
  color: white;
  padding: 8px;
  font-size: 10px;
}
.success {background-color: #04AA6D;} /* Green */
.info {background-color: #2196F3;} /* Blue */
.warning {background-color: #ff9800;} /* Orange */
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
.hide {
  display: none; 
}

.myDIV:hover + .hide {
  display: block;
  color: black;  
}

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
</style>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<script src="config/js/jquery.dataTables.min.js"></script>
 <script src="config/js/dataTables.bootstrap.min.js"></script>		
 <link rel="stylesheet" href="config/css/dataTables.bootstrap.min.css" />
 <script src="config/js/ajax.js"></script>	
 <link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet">            
 

 <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>
<section> 
<div class="scrollable"  style="height:550px;max-width:100%;overflow:auto;overflow-x: hidden;"> 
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
          <div class="column middle"  style="background-color:#E5E5E5;position:relative;">    
              <div class="col">  
                <!--  <div class="row">
                      <div class="col-sm-6">
                          <h6><p style="color:green"><b>LIST PROGRESS PROJECT </b></p></h6>
                      </div>
                  </div>  -->
          <div class="report-container" > 
                <div class="report-header"> 
                    <h3 class="recent-Articles">PROJECT PROGRESS</h3>  
                </div>  <br>
         
        <form  action="<?php $_SERVER['PHP_SELF'];?>"  method="post"> 
            <div class="col"> 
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
                                 Company :  <div class="col-sm-4">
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
            <table  id="table-fill" class="table table-striped table-bordered"  width="100%">
                <thead>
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
                     <?php  if(isset($_POST['but_search'])){ 
                    if(isset($_POST['myDropDown']) && isset($_POST['company_id'])){    
                    $date2 =  $_POST['myDropDown']; 
                    $company_id =  $_POST['company_id'];  ?> 
                <?php     
                            if($_SESSION['login_inov_jabatan']==205 && $_SESSION['login_inov_jabatan']==207 ){ 
                  $qry = "  SELECT  *,a.date_created as tgl  FROM  project_list a 
                            left join team_list b on a.teams_id=b.teams_id  
                            left join m_dept c on b.dept_id=c.dept_id  
                            left join company d on b.company_id=d.company_id  
                            WHERE  a.mentor= '".$_SESSION['login_inov_emp']."'  
                            group by a.project_id"; 
                          }elseif($_SESSION['login_inov_jabatan']==201){
                            $qry = "  SELECT  *,a.date_created as tgl  FROM  project_list a 
                            left join team_list b on a.teams_id=b.teams_id  
                            left join m_dept c on b.dept_id=c.dept_id  
                            left join company d on b.company_id=d.company_id  
                            WHERE  a.leader= '".$_SESSION['login_inov_emp']."'   
                            group by a.project_id"; 
                          }else{ 
                            $qry = "  SELECT  *,a.date_created as tgl  FROM  project_list a 
                            left join team_list b on a.teams_id=b.teams_id  
                            left join m_dept c on b.dept_id=c.dept_id  
                            left join company d on b.company_id=d.company_id   
                            WHERE  a.company_id= '$company_id'   and YEAR(a.date_created)='$date2'
                            group by a.project_id"; 
                          }
                        }}else{
                               if($_SESSION['login_inov_jabatan']==205 && $_SESSION['login_inov_jabatan']==207 ){ 
                  $qry = "  SELECT  *,a.date_created as tgl  FROM  project_list a 
                            left join team_list b on a.teams_id=b.teams_id  
                            left join m_dept c on b.dept_id=c.dept_id  
                            left join company d on b.company_id=d.company_id  
                            WHERE  a.mentor= '".$_SESSION['login_inov_emp']."'  
                            group by a.project_id"; 
                          }elseif($_SESSION['login_inov_jabatan']==201){
                            $qry = "  SELECT  *,a.date_created as tgl  FROM  project_list a 
                            left join team_list b on a.teams_id=b.teams_id  
                            left join m_dept c on b.dept_id=c.dept_id  
                            left join company d on b.company_id=d.company_id  
                            WHERE  a.leader= '".$_SESSION['login_inov_emp']."'   
                            group by a.project_id"; 
                          }else{ 
                            $qry = "  SELECT  *,a.date_created as tgl  FROM  project_list a 
                            left join team_list b on a.teams_id=b.teams_id  
                            left join m_dept c on b.dept_id=c.dept_id  
                            left join company d on b.company_id=d.company_id   
                            group by a.project_id"; 
                          }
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
         $qry4 = $conn->query("SELECT count(project_final) as tot4,a.project_final,a.approve_final,a.approve_final2,a.approve_final3,a.date_approve_final,a.date_approve_final2,a.date_approve_final3,a.reject_final,a.reject_final1,a.reject_final2  
                              FROM   project_final  a  left Join project_list b on a.project_id=b.project_id
                              where  a.project_id='".$project_id."'"); //$where order by name asc
                                  while($r4w= $qry4->fetch_assoc()):           
                                    $project_final= $r4w['project_final']; 
                                    $approve_final= $r4w['approve_final'];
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
                <?php if($tot1>0 && $project_plan!=''){?>
                          <?php if( $approve_plan==1 || $approve_plan2==1 || $approve_plan3==1){   ?> 
                           
                              <?php if($_SESSION['login_inov_jabatan']==204){?>
                              <a href="#"><span class="blue"><b>P</b></span></a>
                              <?php } else { ?>      
                               <a href="./index_team.php?page=project_plan_sub_approve_dash&projects=<?php echo $project_id;?>&code=<?php echo $project_plan;?>&emp_id=<?php echo $_SESSION['login_inov_emp'];?>" class="myDIV"><div class="hover-text  myDIV"><span class="blue" style="background-color:#0071BC"><b>  <i class="fas fa-thumbs-up fa-1x" style="color: #FFFFFF;"></i> </b></span>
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
                                  <a href="./index_team.php?page=project_do_sub_approve_dash&projects=<?php echo $project_id;?>&code=<?php echo $project_don;?>&emp_id=<?php echo $_SESSION['login_inov_emp'];?>" class="myDIV"><div class="hover-text  myDIV"><span class="blue" style="background-color:#0071BC"><b> <i class="fas fa-thumbs-up fa-1x" style="color: #FFFFFF;"></i></b></span>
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
                            <?php if($approve_final==1 && $approve_final2==1 && $approve_final3==1){   ?>
                                  <?php if($_SESSION['login_inov_jabatan']==204){?>
                                        <a href="#"><span class="blue"><b><i class="fas fa-thumbs-up fa-1x" style="color: #FFFFFF;"></i> </b></span></a>
                                        <?php } else {?>
                                          <a href="./index_team.php?page=project_final_sub_approve_dash&projects=<?php echo $project_id;?>&code=<?php echo $project_final;?>&emp_id=<?php echo $_SESSION['login_inov_emp'];?>" class="myDIV"><div class="hover-text  myDIV"><span class="blue" style="background-color:#0071BC"><b> <i class="fas fa-thumbs-up fa-1x" style="color: #FFFFFF;"></i></b></span>
                                          <span class="tooltip-text" id="bottom" style="font-size:12px;">Finish :<br><?php echo $date_approve_check3;?></span>
                                            <?php if($approve_final2==0){ ?>
                                            <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Mentor</span>
                                            <?php }elseif($approve_final==0){ ?> 
                                            <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Mentor HO</span>
                                           <?php }elseif($approve_final3==0){ ?> 
                                            <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Promotor</span>
                                            <?php } else { ?> 
                                            <?php } ?>  </a> 
                                    <?php } ?> 
                               <?php } elseif($approve_final==0 && $approve_final2==0 && $approve_final3==0 && $reject_final1==0 || $reject_final2==0){   ?>
                                <?php if($_SESSION['login_inov_jabatan']==204){?>
                                    <a href="#"><span class="blue"><b><i class="fas fa-thumbs-up fa-1x" style="color: #FFFFFF;"></i> </b></span></a>
                                    <?php } else {?>
                                      <a href="./index_team.php?page=project_final_sub_approve_dash&projects=<?php echo $project_id;?>&code=<?php echo $project_final;?>&emp_id=<?php echo $_SESSION['login_inov_emp'];?>" class="myDIV"><div class="hover-text  myDIV"><span class="green"><b><i class="fas fa-edit fa-1x" style="color: #FFFFFF;"></i> </b></span>
                                    <?php if($approve_final2==0){ ?> 
                                        <span class="tooltip-text" id="bottom" style="font-size:12px;">Pending Mentor</span>
                                    <?php }elseif($approve_final==0){ ?>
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>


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
/*  new DataTable('#table-fill', {   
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
    scrollY: '50vh',
    rowGroup: {
        dataSrc: [2] ,
            startRender: function(rows, group) {
                return $('<tr class="group group-start"><td style="background-color: #B7C8FF;font-size:16px;font-weight:bold" colspan="8">' + group + '</td></tr>');
            }
    }, 
    columnDefs: [
                     { targets: [3,2], visible: false }, 
        {
            targets: [0,2],
            visible: false
        }
    ] ,
    rowReorder: {
        selector: 'td:nth-child(1)'
    }
});
new $.fn.dataTable.FixedHeader( table );*/
    </script> 

<script type="text/javascript">  
 new DataTable('#table-fill', {
    order: [[1, 'asc']],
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