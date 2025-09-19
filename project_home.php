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
  
 <style>  /*
th:first-child + th + th,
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
 
  
table.dataTable tr.dtrg-group.dtrg-level-0 td {
font-weight: bold;
   font-size: 14px;
 }
 table.dataTable tr.dtrg-group td {
     background-color: #B0C4DE;
 }
 table.dataTable tr.dtrg-group.dtrg-level-1 td:first-child{
     padding-left: 2em;
     font-weight: normal;
     font-size: 14px;
 }
 table.dataTable tr.dtrg-group.dtrg-level-1 td{
     background-color: #F0FFFF;
     padding-top: 0.25em;
     padding-bottom: 0.25em;
 }
 table.dataTable tr.dtrg-group.dtrg-level-2 td:first-child {
     padding-left: 3em;
     font-size: 14px;
     font-weight: normal;
 }
 table.dataTable tr.dtrg-group.dtrg-level-2 td {
     background-color: #FFFFE0;
 }
 table.dataTable.compact tbody tr td.order_id {
     padding-left: 4em;
 }

 
 
 </style>  
   
 <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
 <link rel="stylesheet" href="https://cdn.datatables.net/rowgroup/1.4.1/css/rowGroup.dataTables.min.css"> 
 <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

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
  color:#0067AC;;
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
table.dataTable thead {
  background-color:#FFFFFF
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
  background:#FBFFC9;
  color:#1545E2;
  /*border-top: 1px solid #D4F070;*/
}
 
tr:first-child {
  border-top-left-radius:3px;
  border-top:none;
}

tr:last-child {
  border-top-left-radius:3px;
  border-bottom:none;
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
td {
    height: 50px;
}
 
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

/*style the arrow inside the select element:*/
.select-selected:after {
  position: absolute;
  content: "";
  top: 14px;
  right: 10px;
  width: 0;
  height: 0;
  border: 6px solid transparent;
  border-color: #000 transparent transparent transparent;
}

/*point the arrow upwards when the select box is open (active):*/
.select-selected.select-arrow-active:after {
  border-color: transparent transparent #000 transparent;
  top: 7px;
}

/*style the items (options), including the selected item:*/
.select-items div,.select-selected {
  color: #000000;
  padding: 8px 16px;
  border: 1px solid transparent;
  border-color: transparent transparent rgba(0, 0, 0, 0.1) transparent;
  cursor: pointer;
  user-select: none;
}

/*style items (options):*/
.select-items {
  height: 110px;
  overflow-y: auto;
  position: absolute;
  background-color: #CBDEFA;
  top: 100%;
  left: 0;
  right: 0;
  z-index: 99;
}

/*hide the items when the select box is closed:*/
.select-hide {
  display: none;
}

.select-items div:hover, .same-as-selected {
  background-color: rgba(0, 0, 0, 0.1);
}
/*style the items (options), including the selected item:*/
.select-items div,.select-selected {
  color: #000000;
  padding: 8px 16px;
  border: 1px solid transparent;
  border-color: transparent transparent rgba(0, 0, 0, 0.1) transparent;
  cursor: pointer;
  user-select: none;
}


/* scrollbar width */
.select-items::-webkit-scrollbar {
  width: 15px;
}

.dataTables_filter {margin-bottom: 10px;}
/* scrollbar track */
.select-items::-webkit-scrollbar-track {
  background:  #c7e3ff;
  border-radius: 0px 0px 10px 0px;
  -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
}
 
/* scrollbar handle */
.select-items::-webkit-scrollbar-thumb {
  background: #D6E6F7;
  border-radius: 10px; /* optional rounded handle */
  -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
  background-image: -webkit-linear-gradient(45deg,
	                                          rgba(255, 255, 255, .2) 25%,
											  transparent 25%,
											  transparent 50%,
											  rgba(255, 255, 255, .2) 50%,
											  rgba(255, 255, 255, .2) 75%,
											  transparent 75%,
											  transparent);
}

/* scrollbar handle on hover */
.select-items::-webkit-scrollbar-thumb:hover {
  background: #97C6F5;
  background-image: -webkit-linear-gradient(45deg,
	                                          rgba(255, 255, 255, .2) 25%,
											  transparent 25%,
											  transparent 50%,
											  rgba(255, 255, 255, .2) 50%,
											  rgba(255, 255, 255, .2) 75%,
											  transparent 75%,
											  transparent);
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
 
  <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css" rel="stylesheet">

  <link rel="stylesheet" href="http://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.css" />

    <script>
        // Get the current date
        const today = new Date();

        // Format the date to 'yyyy-MM-dd'
        const year = today.getFullYear();
        const month = String(today.getMonth() + 1).padStart(2, '0'); // Month is 0-indexed
        const day = String(today.getDate()).padStart(2, '0');

        //const formattedDate = `${year}-${month}-${day}`;
        const formattedDate = `${year}`;

        // Get the input element by its ID
        const dateInput = document.getElementById('myDropDown');

        // Set the value of the input to the current date
        dateInput.value = formattedDate;
    </script>
<section> 
<div class="scrollable">
  <!--  <div class="scrollable"  style="height:550px;max-width:100%;overflow:auto;overflow-x: hidden;">  -->
      <div class="row" style="background-color:#D1D1D1;">
        <div class="column side" style="background-color:#D1D1D1;">
                <br>
              
                  <b><span class="d-flex justify-content-center">New Project Registration</span></b> <br> 
                  <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                  <img  class="element shape-fill" src="assets/img/reshot-illustration-team-solving-puzzle-YB3WFGVPD5.svg" fill="none" width="206px" height="164px">
                </a> </center><br></span>  
                
                <?php if( $_SESSION['login_inov_jabatan']=='206' || $_SESSION['login_inov_jabatan']=='208' || $_SESSION['login_inov_jabatan']=='304' || $_SESSION['login_inov_jabatan']=='306'){ ?>
                  <a href="./index_team.php?page=project_register&pages=26" class="d-flex justify-content-center">
                  <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                      <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                      </svg></span>&nbsp;<span class="d-flex"> Create New Project</span>
                  </a>    
                  <?php } ?>
                  <br>
                  <a href="#" class="d-flex justify-content-center">
                  <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                      <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                      </svg></span>&nbsp;<span class="d-flex"> Registered Project</span>
                  </a>    
                  <br>
        </div> 
        <div class="column middle"  style="background-color:#E5E5E5;">     
            <div class="col"> 
               <div class="report-container"> 
                    <div class="report-header"> 
                        <h3 class="recent-Articles">PROJECT TITLE LIST</h3>  
                    </div> 
                    <br/>
                    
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
                <?php  if(isset($_POST['but_search'])){ 
                    if(isset($_POST['myDropDown']) && isset($_POST['company_id'])){    
                    $date2 =  $_POST['myDropDown']; 
                    $company_id =  $_POST['company_id'];  ?> 
                    Year's : <?php echo $date2;?>
                    <?php }}?>    
              <br> 
                  
                    <div style="height:350px;max-width:100%;overflow:auto;overflow-x: hidden;">
                      <table id="example" class="table table-striped table-bordered" width="100%">
                          <thead  style="background-color:#0071BC">
                              <tr> 
                                  <th style="text-align:center;color:white;">ID</th> 
                                  <th  style="text-align:center;color:white;">Teams</th> 
                                  <th style="text-align:center;color:white;" width="10%">Project Title</th>
                                  <th   style="text-align:center;color:white;">Company</th>
                                  <th   style="text-align:center;color:white;">Leader</th>   
                                  <th   width="10px" style="text-align:center;color:white;">Plan</th>
                                  <th   width="10px" style="text-align:center;color:white;">Do</th>
                                  <th   width="10px" style="text-align:center;color:white;">Check & Action</th>
                                  <th  width="10px" style="text-align:center;color:white;">Final</th> 
                                  <th  style="text-align:center;color:white;">Status</th>
                              </tr>
                          </thead> 
                <?php  
                    if(isset($_POST['but_search'])){ 
                      if( isset($_POST['myDropDown']) && isset($_POST['company_id'])){      ?> 
                          <tbody class="table-hover">
                            <?php
                             $date2 =  $_POST['myDropDown']; 
                            $company_id =  $_POST['company_id']; 
                            $i=1; 

                            if($_SESSION['login_inov_jabatan']==205 && $_SESSION['login_inov_jabatan']==203 && $_SESSION['login_inov_jabatan']==207  && $_SESSION['login_inov_jabatan']==306 ){ 
                              $qry = $conn->query("SELECT *,trim(a.project_id) as projectid,a.teams_id as tim,a.description1 as desc1,a.description2 as desc2,a.approve1 as app1,a.approve2 as app2,a.reject1 as rej1,a.reject2 as rej2 FROM project_list a  
                                                  LEFT JOIN team_list b ON a.teams_id=b.teams_id
                                                  LEFT JOIN schedule_time f ON a.project_id=f.project_id
                                                  LEFT JOIN company e ON e.company_id=a.company_id   
                                                  LEFT JOIN m_dept c ON c.dept_id=b.dept_id   
                                                  LEFT JOIN management g ON g.management_id=a.manager_id 
                                                  LEFT JOIN effect h ON a.project_id=h.project_id    
                                                  WHERE a.approve1=1 AND a.status_project=1  and a.mentor= '".$_SESSION['login_inov_emp']."' AND a.company_id='$company_id' and YEAR(b.date_created)='$date2' GROUP BY a.project_id
                                                  ORDER BY a.id ASC;"); 
                                                  }elseif($_SESSION['login_inov_jabatan']==201){
                              $qry = $conn->query("SELECT *,trim(a.project_id) as projectid,a.teams_id as tim,a.description1 as desc1,a.description2 as desc2,a.approve1 as app1,a.approve2 as app2,a.reject1 as rej1,a.reject2 as rej2 FROM project_list a  
                                                    LEFT JOIN team_list b ON a.teams_id=b.teams_id
                                                    LEFT JOIN schedule_time f ON a.project_id=f.project_id
                                                    LEFT JOIN company e ON e.company_id=a.company_id   
                                                    LEFT JOIN m_dept c ON c.dept_id=b.dept_id   
                                                    LEFT JOIN management g ON g.management_id=a.manager_id 
                                                    LEFT JOIN effect h ON a.project_id=h.project_id  
                                                    WHERE a.status_project=1  and a.leader= '".$_SESSION['login_inov_emp']."'   AND a.company_id='$company_id'  and YEAR(b.date_created)='$date2' GROUP BY a.project_id
                                                    ORDER BY a.id ASC;"); 
                                                 }elseif($_SESSION['login_inov_jabatan']==306){
                                $qry = $conn->query("SELECT *,trim(a.project_id) as projectid,a.teams_id as tim,a.description1 as desc1,a.description2 as desc2,a.approve1 as app1,a.approve2 as app2,a.reject1 as rej1,a.reject2 as rej2 FROM project_list a  
                                                      LEFT JOIN team_list b ON a.teams_id=b.teams_id  and a.company_id=b.company_id
                                                      LEFT JOIN schedule_time f ON a.project_id=f.project_id
                                                      LEFT JOIN company e ON e.company_id=a.company_id     
                                                      LEFT JOIN m_dept c ON c.dept_id=b.dept_id    
                                                      LEFT JOIN effect h ON a.project_id=h.project_id    
                                                      WHERE  a.status_project=1   AND a.company_id='$company_id'   and YEAR(b.date_created)='$date2'
                                                      GROUP BY a.project_id
                                                      ORDER BY a.id ASC;");   
                                                  }else{
                              $qry = $conn->query("SELECT *,trim(a.project_id) as projectid,b.teams_id as tim,a.description1 as desc1,a.description2 as desc2,a.approve1 as app1,a.approve2 as app2,a.reject1 as rej1,a.reject2 as rej2 FROM project_list a  
                                                    LEFT JOIN team_list b ON a.teams_id=b.teams_id
                                                    LEFT JOIN schedule_time f ON a.project_id=f.project_id
                                                    LEFT JOIN company e ON e.company_id=a.company_id   
                                                    LEFT JOIN m_dept c ON c.dept_id=b.dept_id   
                                                    LEFT JOIN management g ON g.management_id=a.manager_id 
                                                    LEFT JOIN effect h ON a.project_id=h.project_id    
                                                    WHERE  a.approve1=1  OR a.approve2=1 AND a.status_project=1   AND a.company_id='$company_id'   and YEAR(b.date_created)='$date2'
                                                    GROUP BY a.project_id
                                                    ORDER BY a.id ASC;");  
                                                  }
                                                  
                                    }}else{
                             $tgl =date('Y');
                            if($_SESSION['login_inov_jabatan']==205 && $_SESSION['login_inov_jabatan']==203 && $_SESSION['login_inov_jabatan']==207  && $_SESSION['login_inov_jabatan']==306 ){ 
                              $qry = $conn->query("SELECT *,trim(a.project_id) as projectid,a.teams_id as tim,a.description1 as desc1,a.description2 as desc2,a.approve1 as app1,a.approve2 as app2,a.reject1 as rej1,a.reject2 as rej2 FROM project_list a  
                                                  LEFT JOIN team_list b ON a.teams_id=b.teams_id
                                                  LEFT JOIN schedule_time f ON a.project_id=f.project_id
                                                  LEFT JOIN company e ON e.company_id=a.company_id   
                                                  LEFT JOIN m_dept c ON c.dept_id=b.dept_id   
                                                  LEFT JOIN management g ON g.management_id=a.manager_id 
                                                  LEFT JOIN effect h ON a.project_id=h.project_id    
                                                  WHERE a.approve1=1 AND a.status_project=1  and a.mentor= '".$_SESSION['login_inov_emp']."'  and YEAR(b.date_created)='$tgl' GROUP BY a.project_id
                                                  ORDER BY a.id ASC;"); 
                                                  }elseif($_SESSION['login_inov_jabatan']==201){
                              $qry = $conn->query("SELECT *,trim(a.project_id) as projectid,a.teams_id as tim,a.description1 as desc1,a.description2 as desc2,a.approve1 as app1,a.approve2 as app2,a.reject1 as rej1,a.reject2 as rej2 FROM project_list a  
                                                    LEFT JOIN team_list b ON a.teams_id=b.teams_id
                                                    LEFT JOIN schedule_time f ON a.project_id=f.project_id
                                                    LEFT JOIN company e ON e.company_id=a.company_id   
                                                    LEFT JOIN m_dept c ON c.dept_id=b.dept_id   
                                                    LEFT JOIN management g ON g.management_id=a.manager_id 
                                                    LEFT JOIN effect h ON a.project_id=h.project_id  
                                                    WHERE a.status_project=1  and a.leader= '".$_SESSION['login_inov_emp']."'  and YEAR(b.date_created)='$tgl' GROUP BY a.project_id
                                                    ORDER BY a.id ASC;"); 
                                                 }elseif($_SESSION['login_inov_jabatan']==306){
                                $qry = $conn->query("SELECT *,trim(a.project_id) as projectid,a.teams_id as tim,a.description1 as desc1,a.description2 as desc2,a.approve1 as app1,a.approve2 as app2,a.reject1 as rej1,a.reject2 as rej2 FROM project_list a  
                                                      LEFT JOIN team_list b ON a.teams_id=b.teams_id  and a.company_id=b.company_id
                                                      LEFT JOIN schedule_time f ON a.project_id=f.project_id
                                                      LEFT JOIN company e ON e.company_id=a.company_id     
                                                      LEFT JOIN m_dept c ON c.dept_id=b.dept_id    
                                                      LEFT JOIN effect h ON a.project_id=h.project_id    
                                                      WHERE  a.status_project=1   and YEAR(b.date_created)='$tgl'
                                                      GROUP BY a.project_id
                                                      ORDER BY a.id ASC;");   
                                                  }else{
                              $qry = $conn->query("SELECT *,trim(a.project_id) as projectid,b.teams_id as tim,a.description1 as desc1,a.description2 as desc2,a.approve1 as app1,a.approve2 as app2,a.reject1 as rej1,a.reject2 as rej2 FROM project_list a  
                                                    LEFT JOIN team_list b ON a.teams_id=b.teams_id
                                                    LEFT JOIN schedule_time f ON a.project_id=f.project_id
                                                    LEFT JOIN company e ON e.company_id=a.company_id   
                                                    LEFT JOIN m_dept c ON c.dept_id=b.dept_id   
                                                    LEFT JOIN management g ON g.management_id=a.manager_id 
                                                    LEFT JOIN effect h ON a.project_id=h.project_id    
                                                    WHERE  a.approve1=1  OR a.approve2=1 AND a.status_project=1    and YEAR(b.date_created)='$tgl'
                                                    GROUP BY a.project_id
                                                    ORDER BY a.id ASC;");  
                                                  }
                                                  


                                    }  
                                          /* a.approve1=1  OR a.approve2=1 AND*/            
                              while($row= $qry->fetch_assoc()):   
                              $company_sub_name=  $row['company_sub_name']; 
                              $description=  $row['descrip'];  
                              $manager_id=  $row['manager_id'];
                              $mentor=  $row['mentor'];
                              $teams_id=  $row['tim'];
                              $teams_name=  $row['teams_name'];
                              $facilitator=  $row['facilitator_id'];
                              $project_name=  $row['project_name'];
                              $project_id=  $row['projectid'];  
                              $date_approve1=$row['date_approve1'];
                              $description1=  $row['desc1'];
                              $date_approve2=$row['date_approve2'];
                              $description2=  $row['desc2'];
                              $approve1=$row['app1'];
                              $approve2=$row['app2'];
                              $reject1=$row['rej1'];
                              $reject2=$row['rej2'];
                              $desc_reject1=$row['desc_reject1'];
                              $desc_reject2=$row['desc_reject2'];
                              $reject2=$row['rej2'];
                              $approve3=$row['approve3'];
                              $leader_id=  $row['leader']; 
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
                              <tr>  
                                  <td><?php echo $project_id; ?></td> 
                                  <td><?php echo $teams_name; ?></td> 
                                  <td><?php echo $project_name; ?></td>
                                  <td  width="50px"><?php echo $company_sub_name; ?></td> 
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
                                  <td  width="20px"><center><?php echo $row['schedule_plan']; ?></center>&nbsp;</td>
                                  <td width="20px"><center><?php echo $raw['schedule_do']; ?></center>&nbsp;</td>
                                  <td width="20px"><center><?php echo $raw['schedule_action']; ?></center>&nbsp;</td>
                                  <td width="20px"><center><?php echo $raw['schedule_final']; ?></center>&nbsp;</td>
                                      <?php endwhile; ?>
                                  <td> <center>
                                      
                                                   
                                  <?php if($_SESSION['login_inov_jabatan']==203   || $_SESSION['login_inov_jabatan']==306  || $_SESSION['login_inov_jabatan']==307   || $_SESSION['login_inov_jabatan']==201 || $_SESSION['login_inov_jabatan']==207  ){ ?> 
                                  <?php if($reject1==1){ ?>  
                                               <button   class="btn btn-outline-danger border-danger" data-toggle="modal"  data-target="#modal<?php echo $project_id; ?>">Reject <i class="fa fa-close" style="font-size:18px"></i></button>      
                                          <?php } else if($reject2==1){ ?>  
                                               <button   class="btn btn-outline-danger border-danger" data-toggle="modal"  data-target="#modal<?php echo $project_id; ?>">Reject <i class="fa fa-close" style="font-size:18px"></i></button>       
                                          <?php } else if($approve1==0 && $approve2==0){  ?> 
                                          <!--<button   class="btn btn-outline-success border-success"><img  src="assets/img/icons8-pending-2--unscreen.gif"  width="30" height="30" ></img>  Pending Facilitator</button> -->
                                               <a href="./index_team.php?page=project_new_register&project=<?php echo $project_id; ?>&pages=35" ><button   class="btn btn-outline-warning border-danger"><img  src="assets/img/icons8-pending-2--unscreen.gif"  width="30" height="30" ></img> <span class="text-sm" style="color:black"><i>Pending Facilitator</button></i></span></a> 
                                               <?php if($_SESSION['login_inov_jabatan']==203){  ?>
                                                 <a href="./index_team.php?page=project_new_edit_list&project=<?php echo $project_id; ?>&pages=35" >   <button   class="btn btn-outline-primary border-primary" ><i class="fa fa-edit" style="font-size:18px"></i>Edit</button></a>    
                                                <?php }?>
                                                <?php } else if($approve1==1 && $approve2==0){  ?> 
                                               <a href="./index_team.php?page=project_new_register&project=<?php echo $project_id; ?>&pages=35" ><button   class="btn btn-outline-warning border-danger"><img  src="assets/img/icons8-pending-2--unscreen.gif"  width="30" height="30" ></img> <span class="text-sm" style="color:black"><i>Pending Promotor</button></i></span></a> 
                                           <?php } else { ?>    
                                               <button   class="btn btn-outline-success border-success" data-toggle="modal"  data-target="#modal<?php echo $project_id; ?>">Approved <i class="fa fa-check" style="font-size:18px"></i></button>      
                                          <?php }?>    
                                            <?php } else {?> 
                                  <?php if($reject1==1){ ?>                                                
                                              <button   class="btn btn-outline-danger border-danger" data-toggle="modal"  data-target="#modal<?php echo $project_id; ?>">Reject <i class="fa fa-close" style="font-size:18px"></i></button>      
                                          <?php } else if($reject2==1){ ?>  
                                              <button   class="btn btn-outline-danger border-danger" data-toggle="modal"  data-target="#modal<?php echo $project_id; ?>">Reject <i class="fa fa-close" style="font-size:18px"></i></button>       
                                          <?php } else if($approve1==0 && $approve2==0){  ?> 
                                               <a href="#" ><button   class="btn btn-outline-warning border-danger"><img  src="assets/img/icons8-pending-2--unscreen.gif"  width="30" height="30" ></img> <span class="text-sm" style="color:black"><i>Pending Facilitator</button></i></span></a> 
                                          <?php } else if($approve1==1 && $approve2==0){  ?> 
                                               <a href="#" ><button   class="btn btn-outline-warning border-danger"><img  src="assets/img/icons8-pending-2--unscreen.gif"  width="30" height="30" ></img> <span class="text-sm" style="color:black"><i>Pending Promotor</button></i></span></a> 
                                           <?php } else { ?>    
                                               <button   class="btn btn-outline-success border-success" data-toggle="modal"  data-target="#modal<?php echo $project_id; ?>">Approved <i class="fa fa-check" style="font-size:18px"></i></button>      
                                          <?php }?>
                                              
                                              <?php } ?>
                                 
                                 
                                              </center></td>  
 

                        <div class="modal" id="modal<?php echo $project_id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog  modal-xl">
                              <div class="modal-content">
                                <div class="modal-header">
                                <!-- <h5 class="modal-title" id="exampleModalLabel">View Project Registration </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>-->
                                
                                    <div class="report-container"> 
                                            <div class="col-md-12"> 
                                                <div class="report-header"> 
                                                    <h3 class="recent-Articles">View Project Title Registration</h3>  
                                                </div>  
                                            </div>       
                                           <div class="modal-body">  

                                           
                                           <div class="col-md-12">   
                                                 <?php if($_SESSION['login_inov_jabatan']=='201' || $_SESSION['login_inov_jabatan']=='306' || $_SESSION['login_inov_jabatan']=='307' || $_SESSION['login_inov_jabatan']=='205' || $_SESSION['login_inov_jabatan']=='206' ||$_SESSION['login_inov_jabatan']=='208' || $_SESSION['login_inov_jabatan']=='207' || $_SESSION['login_inov_jabatan']=='203'){ ?> 
                                                  <div class="row">
                                                    <?php if($reject1==1){?>
                                                  <div class="col-md-5">  
                                                    <div class="w3-panel w3-card"> 
                                                      <h2><p style="color:red"><b>REJECTED </b></p></h2>
                                                      <?php 
                                                      $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$facilitator'");
                                                      while($rbf= $teams2->fetch_assoc()):
                                                      ?> 
                                                      <p style="color:black"><b>By :<?php echo $rbf['employee_name']; ?></b></p> 
                                                    <?php endwhile; ?>   
                                                      <p style="color:black"><b>Noted :<?php echo $desc_reject1;?></b></p> 
                                                    </div>   </div>  
                                                    <?php }else{} ?>
                                                  
                                                    <?php if($reject2==1){?> 
                                                    <div class="col-md-5">   
                                                    <div class="w3-panel w3-card"> 
                                                    <h2><p style="color:red"><b>REJECTED  </b></p></h2>
                                                      <?php 
                                                      $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$manager_id'");
                                                      while($rbw= $teams2->fetch_assoc()):
                                                      ?> 
                                                      <p style="color:black"><b>By :<?php echo $rbw['employee_name']; ?></b></p> 
                                                    <?php endwhile; ?>   
                                                      <p style="color:black"><b>Noted :<?php echo $desc_reject2;?></b></p> 
                                                    </div>   </div>  
                                                    <?php }else{} ?> 

 
                                                    <?php if($approve1==1){  ?>  
                                                    <div class="col-md-5">  
                                                    <div class="w3-panel w3-card"> 
                                                    <h2><p style="color:green"><b>APPROVED </b></p></h2>
                                                      <?php 
                                                      $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$facilitator'");
                                                      while($rbw= $teams2->fetch_assoc()):
                                                      ?>
                                                      <p style="color:black"><b>By :<?php echo $rbw['employee_name']; ?></b></p> 
                                                    <?php endwhile; ?>  
                                                      <p style="color:black"><b>Noted :<?php echo $description1;?></b></p> 
                                                    </div>  </div> 
                                                    <?php }else{} ?>
                                                     
                                                    <?php if($approve2==1){?> 
                                                    <div class="col-md-5">  
                                                    <div class="w3-panel w3-card">
                                                    <h2><p style="color:green"><b>APPROVED</b></p></h2>
                                                    <?php 
                                                      $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$manager_id'");
                                                      while($raw= $teams->fetch_assoc()):
                                                      ?>
                                                      <p style="color:black"><b>By :<?php echo $raw['employee_name']; ?></b></p> 
                                                    <?php endwhile; ?>  
                                                      <p style="color:black"><b>Noted :<?php echo $description2;?></b></p>
                                                    </div>    </div>
                                                    <?php }else{} ?>
                                                    </div> 
                                                    <?php }else{} ?>  
                                                    </div>  
                                                  
                                                <form  class="row"> 
                                                  <div class="col width-7 container-padding">     
                                                      <div class="row"> 
                                                        <div class="col-md-12">
                                                          <div class="col">
                                                              <h6><p  style="color:#0071BC"><b>Project</b></p></h6>
                                                          </div> 
                                                        </div>  
                                                        <div class="col-md-12">
                                                          <div class="row">
                                                              <div class="col-md-8">
                                                                  <label class="form-label" style="color:#0071BC">Project Title</label>
                                                                  <input type="text" class="form-control  w3-select"  value="<?php echo $project_name; ?>" id="inputPassword" disabled>
                                                              </div> 
                                                              <div class="col-md-4">
                                                                  <label class="form-label" style="color:#0071BC">Project ID</label>
                                                                  <input type="text" class="form-control  w3-select"  value="<?php echo $project_id; ?>" id="inputEmail" disabled>
                                                              </div>
                                                          </div> 
                                                        </div>  
                                                        <br> 
                                                        <div class="col-md-12">
                                                          <h6><p  style="color:#0071BC"><b>Effect Type</b></p></h6>
                                                          <div class="row p-3 border" style="background-color:#ced4da">
                                                            <div class="col-md-2">
                                                              <div class="form-check">
                                                              <?php if($effect1=='1'){?>
                                                                <input class="form-check-input" type="checkbox" id="effect_type" name="effect1" value="<?php echo $effect1;?>" disabled checked>
                                                                <?php } else { ?> 
                                                                <input class="form-check-input" type="checkbox" id="effect_type" name="effect1"  value="" disabled>
                                                                <?php }?>
                                                                <label class="form-check-label" style="color:#090D0F">Productivity</label>
                                                              </div> 
                                                            </div>
                                                            <div class="col-md-2">
                                                              <div class="form-check">
                                                              <?php if($effect2=='2'){?>
                                                                <input class="form-check-input" type="checkbox" id="effect_type" name="effect2" value="<?php echo $effect2;?>" disabled checked>
                                                                <?php } else { ?> 
                                                                <input class="form-check-input" type="checkbox" id="effect_type" name="effect2"  value="" disabled>
                                                                <?php }?>
                                                                <label class="form-check-label" style="color:#090D0F">Quality</label>
                                                              </div> 
                                                            </div>
                                                            <div class="col-md-2">
                                                              <div class="form-check">
                                                              <?php if($effect3=='3'){?>
                                                                <input class="form-check-input" type="checkbox" id="effect_type" name="effect3" value="<?php echo $effect3;?>" disabled checked>
                                                                <?php } else { ?> 
                                                                <input class="form-check-input" type="checkbox" id="effect_type" name="effect3" value="" disabled>
                                                                <?php }?>
                                                                <label class="form-check-label" style="color:#090D0F">Cost</label>
                                                              </div> 
                                                            </div>
                                                            <div class="col-md-2">
                                                              <div class="form-check">
                                                              <?php if($effect4=='4'){?>
                                                                <input class="form-check-input" type="checkbox" id="effect_type" name="effect4" value="<?php echo $effect4;?>" disabled checked>
                                                                <?php } else { ?> 
                                                                <input class="form-check-input" type="checkbox" id="effect_type" name="effect4"  value="" disabled>
                                                                <?php }?>
                                                                <label class="form-check-label" style="color:#090D0F">Safety</label>
                                                              </div>
                                                            </div>
                                                            <div class="col-md-2">
                                                              <div class="form-check">
                                                              <?php if($effect5=='5'){?>
                                                                <input class="form-check-input" type="checkbox" id="effect_type" name="effect5"   value="<?php echo $effect5;?>" disabled checked>
                                                                <?php } else { ?> 
                                                                <input class="form-check-input" type="checkbox" id="effect_type" name="effect5"   value="" disabled>
                                                                <?php }?>
                                                                <label class="form-check-label" style="color:#090D0F">Environment</label>
                                                              </div> 
                                                            </div> 
                                                            <div class="col-md-2">
                                                            <div class="form-check">
                                                            <?php if($effect6=='6'){?>
                                                              <input class="form-check-input" type="checkbox" id="effect_type" name="effect6"   value="<?php echo $effect6;?>" disabled checked>
                                                              <?php } else { ?> 
                                                              <input class="form-check-input" type="checkbox" id="effect_type" name="effect6"   value="" disabled>
                                                              <?php }?>
                                                              <label class="form-check-label" style="color:#090D0F">Other</label>
                                                            </div> 
                                                            </div> 
                                                          </div>   
                                                        </div>    
                                                        <br>  
                                                        <div class="col-md-12">
                                                          <h6><p  style="color:#0071BC"><b>Schedule</b></p></h6>
                                                              <div class="row">
                                                                <!--  <div class="col-md-2"> 
                                                                        <div class="inputText">Register</div>
                                                                        <input type="date" class="form-control" name="schedule_register" id="schedule_register" value="<?php echo $schedule_register; ?>" required="required"  value="<?php echo $schedule_register; ?>"  style="background-color:white;margin-bottom:5px"  disabled>
                                                                
                                                                  </div>  -->
                                                                  <div class="col-md-3"> 
                                                                        <div class="inputText" style="color:#090D0F">Plan</div>
                                                                        <input type="date" class="form-control  w3-select" style="text-align:center"  name="schedule_plan" id="schedule_plan" value="<?php echo $schedule_plan; ?>" required="required"  style="background-color:white;margin-bottom:5px"  disabled>
                                                                  </div>  
                                                                  <div class="col-md-3"> 
                                                                        <div class="inputText" style="color:#090D0F">Do</div>
                                                                        <input type="date" class="form-control  w3-select" style="text-align:center" name="schedule_do" id="schedule_do" value="<?php echo $schedule_do; ?>" required="required"   style="background-color:white;margin-bottom:5px"  disabled>
                                                                  </div>  
                                                                  <div class="col-md-3"> 
                                                                        <div class="inputText" style="color:#090D0F">Check / Action</div>
                                                                        <input type="date" class="form-control  w3-select" style="text-align:center"  name="schedule_action" id="schedule_action" value="<?php echo $schedule_action; ?>" required="required" style="background-color:white;margin-bottom:5px"  disabled>
                                                                  </div>
                                                                  <div class="col-md-3"> 
                                                                        <div class="inputText" style="color:#090D0F">Final</div>
                                                                        <input type="date" class="form-control  w3-select" style="text-align:center" name="schedule_action" id="schedule_action" value="<?php echo $schedule_final; ?>" required="required"  style="background-color:white;margin-bottom:5px"  disabled>
                                                                  </div> 
                                                              </div>   
                                                        </div>   
                                                        <div class="col-md-12">
                                                          <div class="row">
                                                            <div class="col-md-8">
                                                        <br>  
                                                              <label for="inputState" class="form-label"  style="color:#0071BC">Teams Name</label> 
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
                                                              <label for="inputState" class="form-label"  style="color:#0071BC">Teams Leader</label>  	 
                                                              <?php 
                                                                $teams = $conn->query("SELECT * FROM employee WHERE employee_id=' $leader_id'");
                                                                while($raw= $teams->fetch_assoc()):
                                                                ?>
                                                                <input class="form-control w3-select form-select-solid" style="background-color:white" name="leader_id" id="leader_id" value="<?php echo $raw['employee_name']; ?>"  disabled>
                                                                <?php endwhile; ?>  
                                                            </div>
                                                          </div>   
                                                          <div class="row">
                                                            <div class="col-md-8">
                                                        <br>  
                                                            <label for="inputState" class="form-label"  style="color:#0071BC">Mentor</label>  	 
                                                              <?php 
                                                                $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$mentor'");
                                                                while($raw= $teams->fetch_assoc()):
                                                                ?>
                                                                <input class="form-control w3-select form-select-solid" style="background-color:white" name="leader_id" id="leader_id" value="<?php echo $raw['employee_name']; ?>"  disabled>
                                                                <?php endwhile; ?>  
                                                            </div>
                                                            <div class="col-md-4">
                                                        <br>  
                                                              <label for="inputState" class="form-label"  style="color:#0071BC">Promotor</label>  	 
                                                              <?php 
                                                                $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$manager_id'");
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
                                                            
                                                   <div class="col-md-12">    
                                                        <br>  
                                                          <div class="inputText"  style="color:#0071BC">Members</div>  
                                                                <div class="row">   
                                                                  <div class="col" >                               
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
                                                                                   <!--   <div class="custom-select"> 
                                                                                            <?php 
                                                                                          $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$emp1'");
                                                                                          while($rbf= $teams2->fetch_assoc()):
                                                                                          ?> 
                                                                                          <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                                                        <?php endwhile; ?> 
                                                                                    </div>  -->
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
                                                                                  <!--  <div class="custom-select"> 
                                                                                            <?php 
                                                                                          $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$emp2'");
                                                                                          while($rbf= $teams2->fetch_assoc()):
                                                                                          ?> 
                                                                                          <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                                                        <?php endwhile; ?> 
                                                                                    </div>  -->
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
                                                                                    <!--  <div class="custom-select"> 
                                                                                            <?php 
                                                                                          $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$emp3'");
                                                                                          while($rbf= $teams2->fetch_assoc()):
                                                                                          ?> 
                                                                                          <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                                                        <?php endwhile; ?> 
                                                                                    </div>  -->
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
                                                                              <!-- <div class="custom-select"> 
                                                                                            <?php 
                                                                                          $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$emp4'");
                                                                                          while($rbf= $teams2->fetch_assoc()):
                                                                                          ?> 
                                                                                          <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                                                        <?php endwhile; ?> 
                                                                                    </div>  -->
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
                                                                            <!--  <div class="custom-select"> 
                                                                                            <?php 
                                                                                          $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$emp5'");
                                                                                          while($rbf= $teams2->fetch_assoc()):
                                                                                          ?> 
                                                                                          <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                                                        <?php endwhile; ?> 
                                                                                    </div>  -->
                                                                      </div>      
                                                                  </div>  
                                                                  <div class="col" >      
                                                                    <div class="col-md-12">  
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
                                                                                  <!--   <div class="custom-select"> 
                                                                                            <?php 
                                                                                          $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$emp6'");
                                                                                          while($rbf= $teams2->fetch_assoc()):
                                                                                          ?> 
                                                                                          <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                                                        <?php endwhile; ?> 
                                                                                    </div>  -->
                                                                    </div> 
                                                                    <div class="col-md-12">  
                                                                            <select style="width: 100%" class="w3-select " aria-label="Default select example" data-placeholder="Select an Member 7" name="emp1" id="emp1"  disabled>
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
                                                                          <!--  <div class="custom-select"> 
                                                                                            <?php 
                                                                                          $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$emp7'");
                                                                                          while($rbf= $teams2->fetch_assoc()):
                                                                                          ?> 
                                                                                          <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                                                        <?php endwhile; ?> 
                                                                                    </div>   -->
                                                                    </div>   
                                                                    <div class="col-md-12">  
                                                                        <select style="width: 100%" class=" w3-select " aria-label="Default select example" data-placeholder="Select an Member 8" name="emp1" id="emp1"  disabled>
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
                                                                            <!--<div class="custom-select"> 
                                                                                            <?php 
                                                                                          $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$emp8'");
                                                                                          while($rbf= $teams2->fetch_assoc()):
                                                                                          ?> 
                                                                                          <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                                                        <?php endwhile; ?> 
                                                                                    </div>  -->
                                                                    </div> 
                                                                    <div class="col-md-12">  
                                                                           <select style="width: 100%" class=" w3-select " aria-label="Default select example" data-placeholder="Select an Member 9" name="emp1" id="emp1"  disabled>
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
                                                                            <!-- <div class="custom-select"> 
                                                                                            <?php 
                                                                                          $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$emp9'");
                                                                                          while($rbf= $teams2->fetch_assoc()):
                                                                                          ?> 
                                                                                          <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                                                        <?php endwhile; ?> 
                                                                                    </div>  -->
                                                                    </div> 
                                                                    <div class="col-md-12">  
                                                                           <select style="width: 100%" class="w3-select " aria-label="Default select example" data-placeholder="Select an Member 10" name="emp10" id="emp10"  disabled>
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
                                                                           <!--  <div class="custom-select"> 
                                                                                            <?php 
                                                                                          $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$emp10'");
                                                                                          while($rbf= $teams2->fetch_assoc()):
                                                                                          ?> 
                                                                                          <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                                                        <?php endwhile; ?> 
                                                                                    </div>  --> 
                                                                    </div>     
                                                                  </div>     
                                                                </div>     
                                                              </div>  
                                                        
                                                          <?php endwhile; ?>   
                                                            <div class="col-md-12">
                                                        <br>  
                                                                <label for="inputAddress" class="form-label"  style="color:#0071BC">Problem Statement</label> 
                                                                <textarea type="text" class="form-control form-select-solid" id="inputAddress"  disabled><?php echo $description; ?></textarea>
                                                            </div> 
                                                            
                                                            <div class="col-12">
                                                                <br>   
                                                                <div class="modal-footer">
                                                                      <a href="#" class="btn btn-outline-success" data-dismiss="modal">Close</a>
                                                                </div> 
                                                          </div>  
                                                      </div>  
                                                  </div> 
                                        </div>
                                    </div>
                                </div> 
                              </div>   
                            </div>
                        </div> 
                                    
                        </tr> 
                    <?php  // endwhile; ?> 
                                  <?php endwhile; ?>
                </tbody>
                </table>   
              </div> 
            </div> 
          </div>  
        </div> 
      </div> 
    </div>  

</section> 
<!--
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
 <link rel="stylesheet" href="https://cdn.datatables.net/rowgroup/1.4.1/css/rowGroup.dataTables.min.css"> 
 <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
                                                                          -->
 <!--
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
 <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
 <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
 <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
 <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script> 
                                                                                   
 <script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>

<link href="https://nightly.datatables.net/css/jquery.dataTables.css" rel="stylesheet" type="text/css" />
<script src="https://nightly.datatables.net/js/jquery.dataTables.js"></script>

<link href="https://nightly.datatables.net/rowgroup/css/rowGroup.dataTables.css?_=bc3763029fa6dfaf4c947ef25f079107.css" rel="stylesheet" type="text/css" />
<script src="https://nightly.datatables.net/rowgroup/js/dataTables.rowGroup.js?_=bc3763029fa6dfaf4c947ef25f079107"></script> -->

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
/*new DataTable('#table-fill', {
    responsive: true  ,
    order: [],
    ordering: false,
    autoWidth: true 
});*/
    </script> 


<script type="text/javascript">
/** / new DataTable('#example', {   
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
   /* rowGroup: {
        dataSrc: [3,1]
    }, 
    * /
    rowGroup: {
            dataSrc: [3,1]  
          },
    columnDefs: [ 
                    { targets: [0, 1, 3], visible: false }, 
                    { targets: '_all', visible: true } ,
                    { targets: [2], visible: true } ,
                    {
                    render: function (data, type, full, meta) {
                       return "<div class='text-wrap width-200'><td style='background-color: #C2DCFA;font-size:16px;font-weight:bold' colspan='8'>" + data + "</td></div>";
                        
               // return $('<tr class="group group-start"><td style="background-color: #C2DCFA;font-size:16px;font-weight:bold" colspan="8">' + data + '</td></tr>');
                    },
                    targets: 2
                     }
                ]  ,
    rowReorder: {
        selector: 'td:nth-child(1)'
    } 
    
});
new $.fn.dataTable.FixedHeader( table );*/
    </script> 

<script> 

/**/ new DataTable('#example', {   
  fixedHeader: true, 
    responsive: true,   
    filter: true,
    info: false,
    ordering: false,
    select: true,
    paging: true,autoWidth: false,
    searching: true,
    deferRender: false ,
    scrollCollapse: true,
    bAutoWidth: true, 
    rowGroup: {
            dataSrc: [3, 1]  ,
            startRender: function(rows, group) {
                return $('<tr class="group group-start"><td style="background-color: #C2DCFA;font-size:16px;font-weight:bold" colspan="10">' + group + '</td></tr>');
            }
          },
    columnDefs: [  
                    /*{ targets: [0, 1, 3], visible: false }, 
                    { targets: '_all', visible: true } , 
                    { 
                    targets: 3  ,
                     }, */
                    { width: '5px', targets: 0 },
                    { width: '30px', targets: 1,visible: false  },
                    { width: '80px', targets: 2 },
                    { width: '20px', targets: 3 ,visible: false },
                    { width: '20px', targets: 4 },
                    { width: '40px', targets: 5 },
                    { width: '40px', targets: 6 },
                    { width: '40px', targets: 7 },
                    { width: '40px', targets: 8 },
                    { width: '10px', targets: 9 } 
                ]  ,
    order: [ 1, 'asc' ], 
    rowReorder: {
        selector: 'td:nth-child(1)'
    }
});
/*
var groupColumn = 3;
var table = $('#table-fill').DataTable({
    responsive: true,  
    columnDefs: [{ visible: false, targets: groupColumn }],
    order: [[groupColumn, 'asc']],
    displayLength: 25,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="9">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    }
});
 
// Order by the grouping
$('#table-fill tbody').on('click', 'tr.group', function () {
    var currentOrder = table.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }
});
*/
</script> 
<script>  
/*$(document).ready(function() {
    var collapsedGroups = {};
    var top = '';

    var table = $('#table-fill').DataTable({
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
                  if (collapsedGroups[all] === undefined) {
                    collapsedGroups[all] = true;
                  }
                }

                 var collapsed = !!collapsedGroups[all];

                rows.nodes().each(function(r) {
                    r.style.display = collapsed ? 'none' : '';
                });
              
              // Get the API instance
              var api = $( '#table-fill' ).DataTable();
              
              // Get the rowGroup dataSrc
              var dataSrc = api.rowGroup().dataSrc();
              
              // Get the column idx for the current level
              var idx = dataSrc[ level ];
              
              // Get the column header
              var title = api.column( idx ).header();
              
              // Get the column name
              var columnName = $(title).html();
              

                // Add category name to the <tr>. NOTE: Hardcoded colspan
                return $('<tr/>')
                .append('<td colspan="10">' + columnName + ':' + group + ' (' + rows.count() + ')</td>')
                    .attr('data-name', all)
                    .toggleClass('collapsed', collapsed);
            }
        }
    });
 $('#table-fill tbody tr.group-start').each(function() {
    var name = $(this).data('name');
    collapsedGroups[name] = !collapsedGroups[name];
  });
    $('#table-fill tbody').on('click', 'tr.dtrg-start', function() {
        var name = $(this).data('name');

        collapsedGroups[name] = !collapsedGroups[name];
        table.draw(false);
    });

});*/
</script> 
<script> 

var now = new Date();

var day = ("0" + now.getDate()).slice(-2);
var month = ("0" + (now.getMonth() + 1)).slice(-2);

var today = now.getFullYear()+"-"+(month)+"-"+(day) ;

$('#datetimepicker1').val(today);
$('#datetimepicker2').val(today);
$('#datetimepicker3').val(today);
$('#datetimepicker4').val(today);
$('#datetimepicker5').val(today); 
</script>
<script type="text/javascript">
/*new DataTable('#example', {
    responsive: true
});*/
    </script>
<script>
  function openmodal1(input) { 
     $('#myModal1').modal('show'); 
   }
    </script>
<script>
  function openmodal2(input) { 
     $('#myModal2').modal('show'); 
   }
</script> 
<script>
  function openmodal3(input) { 
     $('#myModal3').modal('show'); 
   }
</script> 
<script>
  function openmodal4(input) {   
     $('#myModal4').modal('show'); 
   }
</script> 
<script>
  function openmodal5(input) { 
     $('#myModal5').modal('show'); 
   }
</script> 
<script>
// Get the modal
var modal = document.getElementsByClassName('modal');

// Get the button that opens the modal
var btn = document.getElementsByClassName("myBtn");


// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close");

// When the user clicks the button, open the modal 
btn[0].onclick = function() {
    modal[0].style.display = "block";
}

btn[1].onclick = function() {
    modal[1].style.display = "block";
}
// When the user clicks on <span> (x), close the modal
span[0].onclick = function() {
    modal[0].style.display = "none";
}

span[1].onclick = function() {
    modal[1].style.display = "none";
}
// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
    if (event.target == modal[0]) {
         modal[0].style.display = "none";
     }
    if (event.target == modal[1]) {
         modal[1].style.display = "none";
     }  
}
</script> 