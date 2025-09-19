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

span { border-radius:18px;padding:8px 13px;  }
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
  min-height: 300px; 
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
  
h1 {
  position: relative;
  text-align: center;
  color: #353535;
  font-size: 50px;
  font-family: "Cormorant Garamond", serif;
}
p {
  font-family: 'Lato', sans-serif;
  font-weight: 300;
  text-align: center;
  font-size: 18px;
  color: #676767;
}
.frame {
  width: 90%;
  margin: 10px auto;
  text-align: center;
}
button {
  margin: 20px;
}
.custom-btn {
  width: 130px;
  height: 40px;
  color: #fff;
  border-radius: 5px;
  padding: 10px 25px;
  font-family: 'Lato', sans-serif;
  font-weight: 500;
  background: transparent;
  cursor: pointer;
  transition: all 0.3s ease;
  position: relative;
  display: inline-block;
   box-shadow:inset 2px 2px 2px 0px rgba(255,255,255,.5),
   7px 7px 20px 0px rgba(0,0,0,.1),
   4px 4px 5px 0px rgba(0,0,0,.1);
  outline: none;
}

/* 12 */
.btn-12{
  position: relative;
  right: 20px;
  bottom: 20px;
  border:none;
  box-shadow: none;
  width: 130px;
  height: 40px;
  line-height: 42px;
  -webkit-perspective: 230px;
  perspective: 230px;
  font-size: 12px;
  font-weight: bold;
}
.btn-12 span {
  /*background: rgb(0,172,238);*/
  background: linear-gradient(0deg, rgba(0,172,238,1) 0%, rgba(2,126,251,1) 100%);
  display: block;
  position: absolute;
  width: 60px;
  height: 50px;
  box-shadow:inset 2px 2px 2px 0px rgba(255,255,255,.5),
   7px 7px 20px 0px rgba(0,0,0,.1),
   4px 4px 5px 0px rgba(0,0,0,.1);
  border-radius: 5px;
  margin:0;
  text-align: center;
  -webkit-box-sizing: border-box;
  -moz-box-sizing: border-box;
  box-sizing: border-box;
  -webkit-transition: all .3s;
  transition: all .3s;
}
.btn-12 span:nth-child(1) {
  box-shadow:
   -7px -7px 20px 0px #fff9,
   -4px -4px 5px 0px #fff9,
   7px 7px 20px 0px #0002,
   4px 4px 5px 0px #0001;
  -webkit-transform: rotateX(90deg);
  -moz-transform: rotateX(90deg);
  transform: rotateX(90deg);
  -webkit-transform-origin: 50% 50% -20px;
  -moz-transform-origin: 50% 50% -20px;
  transform-origin: 50% 50% -20px;
}
.btn-12 span:nth-child(2) {
  -webkit-transform: rotateX(0deg);
  -moz-transform: rotateX(0deg);
  transform: rotateX(0deg);
  -webkit-transform-origin: 50% 50% -20px;
  -moz-transform-origin: 50% 50% -20px;
  transform-origin: 50% 50% -20px;
}
.btn-12:hover span:nth-child(1) {
  box-shadow:inset 2px 2px 2px 0px rgba(255,255,255,.5),
   7px 7px 20px 0px rgba(0,0,0,.1),
   4px 4px 5px 0px rgba(0,0,0,.1);
  -webkit-transform: rotateX(0deg);
  -moz-transform: rotateX(0deg);
  transform: rotateX(0deg);
}
.btn-12:hover span:nth-child(2) {
  box-shadow:inset 2px 2px 2px 0px rgba(255,255,255,.5),
   7px 7px 20px 0px rgba(0,0,0,.1),
   4px 4px 5px 0px rgba(0,0,0,.1);
 color: transparent;
  -webkit-transform: rotateX(-90deg);
  -moz-transform: rotateX(-90deg);
  transform: rotateX(-90deg);
}


/* 13 */
.btn-13{
  position: relative;
  right: 20px;
  bottom: 20px;
  border:none;
  box-shadow: none;
  width: 130px;
  height: 40px;
  line-height: 42px;
  -webkit-perspective: 230px;
  perspective: 230px;
  font-size: 12px;
  font-weight: bold;
}
.btn-13 span {
  /*background: rgb(0,172,238);*/
  background: linear-gradient(0deg, rgba(255, 0, 0, 0.6) 0%, rgba(255, 0, 0, 0.8) 100%);
  display: block;
  position: absolute;
  width: 60px;
  height: 50px;
  box-shadow:inset 2px 2px 2px 0px rgba(255,255,255,.5),
   7px 7px 20px 0px rgba(0,0,0,.1),
   4px 4px 5px 0px rgba(0,0,0,.1);
  border-radius: 5px;
  margin:0;
  text-align: center;
  -webkit-box-sizing: border-box;
  -moz-box-sizing: border-box;
  box-sizing: border-box;
  -webkit-transition: all .3s;
  transition: all .3s;
}
.btn-13 span:nth-child(1) {
  box-shadow:
   -7px -7px 20px 0px #fff9,
   -4px -4px 5px 0px #fff9,
   7px 7px 20px 0px #0002,
   4px 4px 5px 0px #0001;
  -webkit-transform: rotateX(90deg);
  -moz-transform: rotateX(90deg);
  transform: rotateX(90deg);
  -webkit-transform-origin: 50% 50% -20px;
  -moz-transform-origin: 50% 50% -20px;
  transform-origin: 50% 50% -20px;
}
.btn-13 span:nth-child(2) {
  -webkit-transform: rotateX(0deg);
  -moz-transform: rotateX(0deg);
  transform: rotateX(0deg);
  -webkit-transform-origin: 50% 50% -20px;
  -moz-transform-origin: 50% 50% -20px;
  transform-origin: 50% 50% -20px;
}
.btn-13:hover span:nth-child(1) {
  box-shadow:inset 2px 2px 2px 0px rgba(255,255,255,.5),
   7px 7px 20px 0px rgba(0,0,0,.1),
   4px 4px 5px 0px rgba(0,0,0,.1);
  -webkit-transform: rotateX(0deg);
  -moz-transform: rotateX(0deg);
  transform: rotateX(0deg);
}
.btn-13:hover span:nth-child(2) {
  box-shadow:inset 2px 2px 2px 0px rgba(255,255,255,.5),
   7px 7px 20px 0px rgba(0,0,0,.1),
   4px 4px 5px 0px rgba(0,0,0,.1);
 color: transparent;
  -webkit-transform: rotateX(-90deg);
  -moz-transform: rotateX(-90deg);
  transform: rotateX(-90deg);
}


/* 13 */
.btn-14{
  position: relative;
  right: 20px;
  bottom: 20px;
  border:none;
  box-shadow: none;
  width: 130px;
  height: 40px;
  line-height: 42px;
  -webkit-perspective: 230px;
  perspective: 230px;
  font-size: 12px;
  font-weight: bold;
}
.btn-14 span {
  /**/background: rgb(0,172,238);
  background: linear-gradient(0deg, rgba(0, 255, 0, 0.6) 0%, rgba(0, 255, 85, 0.8) 100%);
  display: block;
  position: absolute;
  width: 60px;
  height: 50px;
  box-shadow:inset 2px 2px 2px 0px rgba(255,255,255,.5),
   7px 7px 20px 0px rgba(0,0,0,.1),
   4px 4px 5px 0px rgba(0,0,0,.1);
  border-radius: 5px;
  margin:0;
  text-align: center;
  -webkit-box-sizing: border-box;
  -moz-box-sizing: border-box;
  box-sizing: border-box;
  -webkit-transition: all .3s;
  transition: all .3s;
}
.btn-14 span:nth-child(1) {
  box-shadow:
   -7px -7px 20px 0px #fff9,
   -4px -4px 5px 0px #fff9,
   7px 7px 20px 0px #0002,
   4px 4px 5px 0px #0001;
  -webkit-transform: rotateX(90deg);
  -moz-transform: rotateX(90deg);
  transform: rotateX(90deg);
  -webkit-transform-origin: 50% 50% -20px;
  -moz-transform-origin: 50% 50% -20px;
  transform-origin: 50% 50% -20px;
}
.btn-14 span:nth-child(2) {
  -webkit-transform: rotateX(0deg);
  -moz-transform: rotateX(0deg);
  transform: rotateX(0deg);
  -webkit-transform-origin: 50% 50% -20px;
  -moz-transform-origin: 50% 50% -20px;
  transform-origin: 50% 50% -20px;
}
.btn-14:hover span:nth-child(1) {
  box-shadow:inset 2px 2px 2px 0px rgba(255,255,255,.5),
   7px 7px 20px 0px rgba(0,0,0,.1),
   4px 4px 5px 0px rgba(0,0,0,.1);
  -webkit-transform: rotateX(0deg);
  -moz-transform: rotateX(0deg);
  transform: rotateX(0deg);
}
.btn-14:hover span:nth-child(2) {
  box-shadow:inset 2px 2px 2px 0px rgba(255,255,255,.5),
   7px 7px 20px 0px rgba(0,0,0,.1),
   4px 4px 5px 0px rgba(0,0,0,.1);
 color: transparent;
  -webkit-transform: rotateX(-90deg);
  -moz-transform: rotateX(-90deg);
  transform: rotateX(-90deg);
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
<div class="scrollable" style="height:550px;max-width:100%;overflow:auto;overflow-x: hidden;"> 
      <div class="row" style="background-color:#D1D1D1;">
          <div class="column side" style="background-color:#D1D1D1;">
            <br>
            <b><span class="d-flex justify-content-center">Project Execution Plan</span></b> <br> 
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                    <img  class="element" src="assets/img/reshot-illustration-startup-meeting-2B4Z5PCXW3.svg" width="206px" height="244px">
                   </center></span>  
                  <?php include 'sidenav.php';?>
          </div>     
          <div class="column middle"  style="background-color:#E5E5E5;position:relative;">    
              <div class="col">  
                <!--  <div class="row">
                      <div class="col-sm-6">
                          <h6><p style="color:green"><b>LIST PROGRESS PROJECT </b></p></h6>
                      </div>
                  </div>  -->
          <div class="report-container"> 
                <div class="report-header"> 
                    <h3 class="recent-Articles">PROJECT PROGRESS</h3>  
                </div>  <br>
          <div style="height:550px;max-width:100%;overflow:auto;overflow-x: hidden;">
            <table  id="table-fill" class="table table-striped table-bordered"  width="100%">
                <thead>
                    <tr>
                        <th style="text-align:center;font-weight: bold;color:#FFFFFF;">
                        Project Name
                        </th>
                        <th style="text-align:center;font-weight: bold;color:#FFFFFF;">
                       Company
                        </th >  
                        <th style="text-align:center;font-weight: bold;color:#FFFFFF;">
                        Department
                        </th>
                        <th style="text-align:center;font-weight: bold;color:#FFFFFF;">
                        Progress
                        </th> 
                        <th style="text-align:center;font-weight: bold;color:#FFFFFF;">
                        Plan Date
                        </th>
                        <th style="text-align:center;font-weight: bold;color:#FFFFFF;">
                        Final Date
                        </th>
                    </tr> 
                </thead>
                <tbody  class="table-hover">
                     <tr>
                <?php     
                  $qry = "  SELECT  *,a.date_created as tgl  FROM  project_list a 
                            left join team_list b on a.teams_id=b.teams_id  
                            left join m_dept c on b.dept_id=c.dept_id  
                            left join company d on b.company_id=d.company_id  
                            group by a.project_id"; 
                      $rs = $conn->query($qry); 
                      while($row = $rs->fetch_array(MYSQLI_ASSOC)): 
                        $project_id=$row['project_id']; 
                  ?> 
                        <td>
                             <?php echo $row['project_name'];   ?>                        
                        </td>                        
                        <td>   
                             <?php echo $row['company_sub_name'];   ?>                             
                        </td>  
                        <td>                            
                             <?php echo $row['dept_name'];   ?>    
                        </td>
                        <td>
                        <?php 
                           $qry = $conn->query("SELECT count(id) as tot,b.schedule_final,b.schedule_plan
                                            FROM   project_list a left join schedule_time b on a.project_id=b.project_id    
                                            where a.project_id='".$row['project_id']."'"); //$where order by name asc
                                            while($r1w= $qry->fetch_assoc()):
                                                  $prog= $r1w['tot']; 
                                                  $date1= $r1w['schedule_plan']; 
                                                  $date2= $r1w['schedule_final'];  /**/
                            $qry1 = $conn->query("SELECT count(project_plan) as tot1, project_plan,approve_plan2,approve_plan3,reject1,reject2 
                                                  FROM   project_plan   
                                                  where  project_id='".$row['project_id']."'"); //$where order by name asc
                                                      while($r1w= $qry1->fetch_assoc()):              
                                                        $project_plan= $r1w['project_plan']; 
                                                        $approve_plan2= $r1w['approve_plan2'];
                                                        $approve_plan3= $r1w['approve_plan3'];
                                                        $reject1= $r1w['reject1'];
                                                        $reject2= $r1w['reject2']; 
                                                        $tot1=!empty($r1w['tot1'])?$r1w['tot1']:0;           
                            $qry2 = $conn->query("SELECT count(project_do) as tot2,project_do,approve_do2,approve_do3,reject1,reject2 
                                                  FROM   project_do  
                                                  where  project_id='".$row['project_id']."'"); //$where order by name asc
                                                      while($r2w= $qry2->fetch_assoc()):          
                                                        $project_do= $r2w['project_do'];    
                                                        $approve_do2= $r2w['approve_do2'];
                                                        $approve_do3= $r2w['approve_do3'];
                                                        $reject1= $r2w['reject1'];
                                                        $reject2= $r2w['reject2'];       
                                                        $tot2=!empty($r2w['tot2'])?$r2w['tot2']:0;   
                            $qry3 = $conn->query("SELECT count(project_check) as tot3,project_check,approve_check2,approve_check3,reject1,reject2 
                                                  FROM   project_check  
                                                  where  project_id='".$row['project_id']."'"); //$where order by name asc
                                                      while($r3w= $qry3->fetch_assoc()):              
                                                        $project_check= $r3w['project_check'];  
                                                        $approve_check2= $r3w['approve_check2'];
                                                        $approve_check3= $r3w['approve_check3'];
                                                        $reject1= $r3w['reject1'];
                                                        $reject2= $r3w['reject2'];              
                                                        $tot3=!empty($r3w['tot3'])?$r3w['tot3']:0;   
                            $qry4 = $conn->query("SELECT count(project_final) as tot4,project_final,approve_final2,approve_final3,reject_final1,reject_final2  
                                                    FROM   project_final  
                                                    where  project_id='".$row['project_id']."'"); //$where order by name asc
                                                        while($r4w= $qry4->fetch_assoc()):           
                                                          $project_final= $r4w['project_final']; 
                                                          $approve_final2= $r4w['approve_final2'];
                                                          $approve_final3= $r4w['approve_final3'];
                                                          $reject_final1= $r4w['reject_final1'];
                                                          $reject_final2= $r4w['reject_final2'];                       
                                                          $tot4=!empty($r4w['tot4'])?$r4w['tot4']:0;    
                              
                           // $total=$tot1+$tot2+$tot3+$tot4;
                          ?>
                               <!-- <div class="progress">  
                                <div class="progress-bar bg-info" role="progressbar" aria-valuenow="57" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $total ?>%"></div>
                                </div>  
                                    <span class="progress-description"> 
                                    <?php if($total<0){   ?>
                                        0% Increase in <?php echo $total ?> Days
                                    <?php }else{ ?>  
                                    <?php echo $total ?>% Increase in <?php echo $total ?> Days
                                    <?php } ?>
                                    </span>
                                </div>--> 
                              <div class="frame">
                                <?php if($tot1>0 && $project_plan!=''){?>
                                <?php if( $approve_plan2==1 || $approve_plan3==1 && $reject1==1 || $reject2==1){   ?>
                                  <a href="./index_team.php?page=project_plan_email_approve&projects=<?php echo $project_id;?>&code=<?php echo $project_plan;?>&emp_id=<?php echo $_SESSION['login_emp'];?>">
                                    <button class="custom-btn btn-12"><span>Plan</span><span>P</span></button><!--<span class="green">P</span>--></a>
                                <?php }elseif( $approve_plan2==0 || $approve_plan3==0 ||  $reject1==0   || $reject2==0){ ?>  
                                  <a href="./index_team.php?page=project_plan_email_approve&projects=<?php echo $project_id;?>&code=<?php echo $project_plan;?>&emp_id=<?php echo $_SESSION['login_emp'];?>">
                                    <button class="custom-btn btn-12"><span>Plan</span><span>P</span></button><!--<span class="red animation">P</span>--></a>
                                   <?php }else{ ?>
                                   <!-- <span class="gray">P</span>-->
                                    <button class="custom-btn btn-13"><span>Plan</span><span>P</span></button>
                                   <?php } ?>
                                   <?php }else{ ?>
                                   <!-- <span class="gray">P</span> -->
                                     <button class="custom-btn btn-14"><span>Plan</span><span>P</span></button> 
                                   <?php } ?>
                                   <?php if($tot2>0 && $project_do!=''){?>
                                <?php if($approve_do2==1 || $approve_do3==1 && $reject1==1 || $reject2==1){   ?>
                                   <a href="./index_team.php?page=project_do_email_approve&projects=<?php echo $project_id;?>&code=<?php echo $project_do;?>&emp_id=<?php echo $_SESSION['login_emp'];?>">
                                    <button class="custom-btn btn-12"><span>Do</span><span>D</span></button><!--<span class="green">D</span>--></a> 
                                   <?php }elseif( $approve_do2==0 || $approve_do3==0 && $reject1==0 || $reject2==0){ ?>  
                                  <a href="./index_team.php?page=project_do_email_approve&projects=<?php echo $project_id;?>&code=<?php echo $project_do;?>&emp_id=<?php echo $_SESSION['login_emp'];?>">
                                    <button class="custom-btn btn-12"><span>Do</span><span>D</span></button><!--<span class="red animation">D</span>--></a>
                                   <?php }else{ ?>
                                   <!--  <span class="gray">D</span>-->
                                    <button class="custom-btn btn-13"><span>Do</span><span>D</span></button>
                                   <?php } ?>
                                   <?php }else{ ?>
                                   <!--  <span class="gray">D</span>-->
                                    <button class="custom-btn btn-14"><span>Do</span><span>D</span></button>
                                   <?php } ?>
                                   <?php if( $tot3>0 && $project_check<>'' ){?>
                                   <?php if($approve_check2==1 || $approve_check3==1 && $reject1==1 || $reject2==1){   ?>
                                  <a href="./index_team.php?page=project_check_email_approve&projects=<?php echo $project_id;?>&code=<?php echo $project_check;?>&emp_id=<?php echo $_SESSION['login_emp'];?>">
                                    <button class="custom-btn btn-12"><span>Check</span><span>C</span></button><!--<span class="green">C</span>--></a>
                                  <?php }elseif( $approve_check2==0 || $approve_check3==0 && $reject1==0 || $reject2==0){ ?>  
                                    <a href="./index_team.php?page=project_checkaction_email_approve&projects=<?php echo $project_id;?>&code=<?php echo $project_check;?>&emp_id=<?php echo $_SESSION['login_emp'];?>">
                                    <button class="custom-btn btn-12"><span>Check</span><span>C</span></button><!--<span class="red animation">C</span>--></a>
                                  <?php }else{ ?>  
                                  <!--<span class="gray">C</span>-->
                                    <button class="custom-btn btn-13"><span>Check</span><span>C</span></button>
                                   <?php } ?>
                                   <?php }else{ ?>  
                                  <!--<span class="gray">C</span>-->
                                    <button class="custom-btn btn-14"><span>Check</span><span>C</span></button>
                                   <?php } ?>
                                   <?php if($tot4>0 && $project_final<>'' ){?>
                                   <?php if($approve_final2==1 || $approve_final3==1 && $reject_final1==1 || $reject_final2==1){   ?>
                                    <a href="./index_team.php?page=project_final_email_approve&projects=<?php echo $project_id;?>&code=<?php echo $project_final;?>&emp_id=<?php echo $_SESSION['login_emp'];?>">
                                    <button class="custom-btn btn-12"><span>Action</span><span>A</span></button><!--<span class="green">A</span>--></a>
                                    <?php } elseif($approve_final2==0 || $approve_final3==0 && $reject_final1==0 || $reject_final2==0){   ?>
                                     <a href="./index_team.php?page=project_final_email_approve&projects=<?php echo $project_id;?>&code=<?php echo $project_final;?>&emp_id=<?php echo $_SESSION['login_emp'];?>">
                                    <button class="custom-btn btn-12"><span>Action</span><span>A</span></button><!--<span class="red animation">A</span>--></a>
                                    <?php }else{ ?>  
                                    <!--  <span class="gray">A</span>-->
                                    <button class="custom-btn btn-13"><span>Action</span><span>A</span></button>
                                      <?php } ?>
                                      <?php }else{ ?>  
                                    <!--    <span class="gray">A</span>-->
                                    <button class="custom-btn btn-14"><span>Action</span><span>A</span></button>
                                        <?php } ?>
                        </div>
                            <?php endwhile; ?>
                            <?php endwhile; ?>
                            <?php endwhile; ?>
                            <?php endwhile; ?>  
                             <?php endwhile; ?>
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
/**/ new DataTable('#table-fill', {   
    responsive: true, 
    bAutoWidth: false, 
    filter: true,
    info: false,
    ordering: false,
    paging: false,
    searching: true,
    deferRender: true ,      
    aoColumns : [
      { sWidth: '20%' },
      { sWidth: '15%' },
      { sWidth: '10%' },
      { sWidth: '15%' },
      { sWidth: '10%' },
      { sWidth: '5%' }
    ],
    rowReorder: {
        selector: 'td:nth-child(1)'
    }
});
new $.fn.dataTable.FixedHeader( table );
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