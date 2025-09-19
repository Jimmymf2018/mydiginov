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
<!--<section  style="padding-bottom: 80px; width: auto; margin: 0 auto;"> -->
<section  > 
<div class="scrollable">
    <div class="row" style="background-color:#D1D1D1;">
        <div class="column side" style="background-color:#D1D1D1;">
                   <br>
                    <b><span class="d-flex justify-content-center">New Team Registration</span></b> <br>
                    <span class="ms-1 d-none d-sm-inline"><center><a href=""> 
                    <img  class="element" src="assets/img/Icon_Team.svg" width="206px" height="134px"> 
                    </a></center><br></span>
                     
                    <?php if($_SESSION['login_inov_jabatan']=='206'|| $_SESSION['login_inov_jabatan']=='304'||$_SESSION['login_inov_jabatan']=='306'|| $_SESSION['login_inov_jabatan']=='208'){ ?>
                    <a href="./index_team.php?page=team_register&pages=26" class="d-flex justify-content-center">
                    <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </svg></span>&nbsp;<span class="d-flex"> Create New Team</span>
                    </a>   
                    <?php } ?>
                    <br>
                    <a href="./index_team.php?page=team_home&pages=8" class="d-flex justify-content-center">
                    <span class="ms-1 d-none d-sm-inline">  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </svg></span>&nbsp;<span class="d-flex"> Registered Team </span>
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
                    <h3 class="recent-Articles">TEAM LIST</h3>  
                </div>  <br> 
                
    <form class="scrollable" action="<?php $_SERVER['PHP_SELF'];?>"  method="post">
             <?php $tgl = date('Y'); ?>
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
                        Department :  <div class="col-sm-4">
                                <select name="dept_id" class="form-control col-sm-3 col-form-label"  id="dept_id" placeholder="Departement"  required />
                                  <option></option>
                                  <?php
                                  $teams = $conn->query("SELECT * FROM m_dept WHERE dept_company='".$_SESSION['login_inov_company_id']."'");
                                  while ($row = $teams->fetch_assoc()):
                                      ?>
                                      <option class="teams<?php echo $row['dept_id'] ?>" role="<?php echo $row['dept_id']; ?>"
                                      value="<?php echo $row['dept_id'] ?>" <?php echo isset($dept_id) && in_array($row['dept_id'], explode(',', $company_id)) ? "selected" : '' ?>>
                                      <?php echo ucwords($row['dept_name']) ?>
                                      </option>
                                  <?php endwhile; ?>
                                  </select>  
                              </div> 
                             <div class="col-sm-2">
                              <button class="btn btn-primary btn-xl js-scroll-trigger" type="submit" name="but_search"  style="background-color:#0071BC">Show</button>   
                            </div> 
                        <?php echo  'Years : '.$_POST['myDropDown'];  ?>
                            
                      </div>
            </form>
             <div style="height:350px;max-width:100%;overflow:auto;overflow-x: hidden;"><!-- table table-striped table-bordered table-hover -->
                  <!-- <table id="table-fill" class="table table-striped table-bordered"  width="100%">-->
                   <table id="example" class="table table-striped  table-bordered data-table-export table-hover" width="100%" cellspacing="0">
                    <thead style="background-color:#0071BC">
                        <tr> 
                            <th style="text-align:center;color:white;">No</th> 
                            <th style="text-align:center;color:white;">Team Name</th> 
                            <th style="text-align:center;color:white;">Company</th>  
                            <th style="text-align:center;color:white;">Department</th>
                            <th style="text-align:center;color:white;">Leader</th>
                            <th style="text-align:center;color:white;">Secretary</th>
                            <th style="text-align:center;color:white;color:white;">Facilitator</th>
                            <th style="text-align:center;color:white;">Promotor</th>
                            <th style="text-align:center;width:50px;color:white;">View</th>
                        </tr>
                    </thead>  
                    <tbody>
                    <?php
                    if(isset($_POST['but_search'])){ 
              if( isset($_POST['myDropDown']) && isset($_POST['dept_id'])){    
              $date2 =  $_POST['myDropDown']; 
              $dept_id =  $_POST['dept_id']; 

                    $i=1;
                    if($_SESSION['login_inov_jabatan']==201){
                    $qry = $conn->query("SELECT a.teams_id,a.teams_name,b.dept_name,a.slogan_teams,e.company_sub_name,a.facilitator_id,a.secretary_id,
                                        a.file_image,a.leader_id,b.dept_id,a.slogan_teams,a.date_created,f.emp,a.management_id,a.emp1,a.emp2,a.emp3,a.emp4,a.emp5,a.emp6,a.emp7,a.emp8,a.emp9,a.emp10
                                        ,a.approve1,a.approve2,a.date_approve1,a.description1,a.date_approve2,a.description2
                                        FROM team_list a 
                                        LEFT JOIN employee d ON a.facilitator_id=d.employee_id OR a.secretary_id=d.employee_id oR a.leader_id=d.employee_id
                                        left join m_dept b ON a.dept_id=b.dept_id   
                                        LEFT JOIN company e ON e.company_id=a.company_id  
                                        LEFT JOIN teams_sheet f ON f.teams_id=a.teams_id  
                                        WHERE a.status_team=1  and a.leader_id='".$_SESSION['login_inov_emp']."' and a.dept_id='$dept_id' and  a.company_id='".$_SESSION['login_inov_company_id']."' and YEAR(a.date_created)='$date2'
                                        GROUP BY a.teams_id
                                        ORDER BY a.id ASC");
                                        }else{
                                          $qry = $conn->query("SELECT a.teams_id,a.teams_name,b.dept_name,a.slogan_teams,e.company_sub_name,a.facilitator_id,a.secretary_id,
                                          a.file_image,leader_id,b.dept_id,a.slogan_teams,a.date_created,f.emp,a.management_id,a.emp1,a.emp2,a.emp3,a.emp4,a.emp5,a.emp6,a.emp7,a.emp8,a.emp9,a.emp10
                                          ,a.approve1,a.approve2,a.date_approve1,a.description1,a.date_approve2,a.description2
                                          FROM team_list a 
                                          LEFT JOIN employee d ON a.facilitator_id=d.employee_id OR a.secretary_id=d.employee_id oR a.leader_id=d.employee_id
                                          left join m_dept b ON a.dept_id=b.dept_id   
                                          LEFT JOIN company e ON e.company_id=a.company_id  
                                          LEFT JOIN teams_sheet f ON f.teams_id=a.teams_id  
                                          WHERE a.status_team=1   and  a.company_id='".$_SESSION['login_inov_company_id']."'  and a.dept_id='$dept_id' and YEAR(a.date_created)='$date2'
                                          GROUP BY a.teams_id
                                          ORDER BY a.id ASC");
                                        }
                                      }}else{
                                        if($_SESSION['login_inov_jabatan']==201){
                    $qry = $conn->query("SELECT a.teams_id,a.teams_name,b.dept_name,a.slogan_teams,e.company_sub_name,a.facilitator_id,a.secretary_id,
                                        a.file_image,a.leader_id,b.dept_id,a.slogan_teams,a.date_created,f.emp,a.management_id,a.emp1,a.emp2,a.emp3,a.emp4,a.emp5,a.emp6,a.emp7,a.emp8,a.emp9,a.emp10
                                        ,a.approve1,a.approve2,a.date_approve1,a.description1,a.date_approve2,a.description2
                                        FROM team_list a 
                                        LEFT JOIN employee d ON a.facilitator_id=d.employee_id OR a.secretary_id=d.employee_id oR a.leader_id=d.employee_id
                                        left join m_dept b ON a.dept_id=b.dept_id   
                                        LEFT JOIN company e ON e.company_id=a.company_id  
                                        LEFT JOIN teams_sheet f ON f.teams_id=a.teams_id  
                                        WHERE a.status_team=1  and a.leader_id='".$_SESSION['login_inov_emp']."' and  a.company_id='".$_SESSION['login_inov_company_id']."'
                                        GROUP BY a.teams_id
                                        ORDER BY a.id ASC");
                                        }else{
                                          $qry = $conn->query("SELECT a.teams_id,a.teams_name,b.dept_name,a.slogan_teams,e.company_sub_name,a.facilitator_id,a.secretary_id,
                                          a.file_image,leader_id,b.dept_id,a.slogan_teams,a.date_created,f.emp,a.management_id,a.emp1,a.emp2,a.emp3,a.emp4,a.emp5,a.emp6,a.emp7,a.emp8,a.emp9,a.emp10
                                          ,a.approve1,a.approve2,a.date_approve1,a.description1,a.date_approve2,a.description2
                                          FROM team_list a 
                                          LEFT JOIN employee d ON a.facilitator_id=d.employee_id OR a.secretary_id=d.employee_id oR a.leader_id=d.employee_id
                                          left join m_dept b ON a.dept_id=b.dept_id   
                                          LEFT JOIN company e ON e.company_id=a.company_id  
                                          LEFT JOIN teams_sheet f ON f.teams_id=a.teams_id  
                                          WHERE a.status_team=1   and  a.company_id='".$_SESSION['login_inov_company_id']."'
                                          GROUP BY a.teams_id
                                          ORDER BY a.id ASC");
                                        }  
                                      }
                                      while($row= $qry->fetch_assoc()):  
                                      $leader_id=  $row['leader_id'];
                                      $dept_id=  $row['dept_id'];
                                      $date_created=date('Y-m-d', strtotime($row['date_created']));
                                      $dept_name=  $row['dept_name'];
                                      $facilitator_id=  $row['facilitator_id'];
                                      $secretary_id=  $row['secretary_id'];
                                      $management_id=  $row['management_id'];
                                      $teams_id=  $row['teams_id'];
                                      $teams_name=  $row['teams_name'];
                                      $file_dok=  $row['file_image'];
                                      $slogan_teams=  $row['slogan_teams']; 
                                      $company_sub_name=  $row['company_sub_name'];
                                      // isset($employee_id) && in_array($row['employee_id'],explode(',',$employee_id)) ? "selected" : '' 
                                      $emp=isset($row['emp']) ? $row['emp']:'';
                                      $emp1=isset($row['emp1']) ? $row['emp1']:'';
                                      $emp2=isset($row['emp2']) ? $row['emp2']:'';
                                      $emp3=isset($row['emp3']) ? $row['emp3']:'';
                                      $emp4=isset($row['emp4']) ? $row['emp4']:'';
                                      $emp5=isset($row['emp5']) ? $row['emp5']:'';
                                      $emp6=isset($row['emp6']) ? $row['emp6']:'';
                                      $emp7=isset($row['emp7']) ? $row['emp7']:'';
                                      $emp8=isset($row['emp8']) ? $row['emp8']:'';
                                      $emp9=isset($row['emp9']) ? $row['emp9']:'';//$row['emp9'];
                                      $emp10=isset($row['emp10']) ? $row['emp']:'';
                                      $approve1=$row['approve1'];
                                      $approve2=$row['approve2'];
                                      $date_approve1=$row['date_approve1'];
                                      $description1=  $row['description1'];
                                      $date_approve2=$row['date_approve2'];
                                      $description2=  $row['description2'];
              
                        ?>  
                        <tr>
                        <td><?php echo $i++; ?></td> 
                        <td><?php echo $teams_name; ?></td> 
                        <td><?php echo $company_sub_name; ?></td>
                        <td><?php echo $dept_name; ?></td>
                       <?php 
                        $teams1 = $conn->query("SELECT * FROM employee WHERE employee_id='$leader_id'");
                        while($rww= $teams1->fetch_assoc()):
                        ?>
                        <td><?php if( $rww['employee_name']=== null || trim($rww['employee_name']) === ''){ echo "-"; } else{ echo $rww['employee_name'];}?></td>
                        <?php endwhile; ?>

                        <?php 
                        $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$secretary_id'");
                        while($rwk= $teams2->fetch_assoc()):
                        ?>
                        <td><?php if( $rwk['employee_name']=== null || trim($rwk['employee_name']) === ''){ echo "-";} else{ echo  $rwk['employee_name'];}?></td>
                        <?php endwhile; ?>

                        <?php 
                        $teams3 = $conn->query("SELECT * FROM employee WHERE employee_id='$facilitator_id'");
                        while($rwh= $teams3->fetch_assoc()):
                        ?>
                        <td><?php if( $rwh['employee_name']=== null || trim($rwh['employee_name']) === ''){ echo "-";} else{ echo $rwh['employee_name']; }?></td>
                        <?php endwhile; ?>

                        <?php 
                        $teams4 = $conn->query("SELECT * FROM employee WHERE employee_id='$management_id'");
                        while($raw= $teams4->fetch_assoc()):
                        ?> 
                        <td><?php if( $raw['employee_name']=== null || trim($raw['employee_name']) === ''){ echo "-"; } else{ echo $raw['employee_name'];}?></td>
                        <?php endwhile; ?> 
                        <td> 
                       
                        <?php if($approve2==0 ){?> 
                       <a href = './index_team.php?page=team_new_register&teams=<?php echo $teams_id;?>&pages=8'  class="btn btn-outline-danger border-danger" >Pending Facilitator</a> 
                        <?php }elseif($approve2==1 && $_SESSION['login_inov_jabatan']=='306' || $_SESSION['login_inov_jabatan']=='203'|| $_SESSION['login_inov_jabatan']=='206' || $_SESSION['login_inov_jabatan']=='208'){?>  
                            <button   class="btn btn-outline-primary border-primary" ><i class="fa fa-check"></i></button> 
                            <button   class="btn btn-outline-success border-success" data-toggle="modal" data-target="#modal<?php echo $teams_id; ?>"><i class="fa fa-eye"></i></button>  
                        <?php }else {?>
                        <?php if($approve2==1 && $_SESSION['login_inov_jabatan']=='204'|| $_SESSION['login_inov_jabatan']=='203' || $_SESSION['login_inov_jabatan']=='306'  || $_SESSION['login_inov_jabatan']=='205'  || $_SESSION['login_inov_jabatan']=='202'  || $_SESSION['login_inov_jabatan']=='208' || $_SESSION['login_inov_jabatan']=='207'){?>
                            <button   class="btn btn-outline-success border-success" data-toggle="modal" data-target="#modal<?php echo $teams_id; ?>"><i class="fa fa-eye"></i></button> 
                        <?php }else{ ?>  
                           <button   class="btn btn-outline-success border-success" data-toggle="modal" data-target="#modal<?php echo $teams_id; ?>"><i class="fa fa-eye"></i></button> 
                      <?php }
                    } ?>  
                        <?php if($_SESSION['login_inov_jabatan']=='306' || $_SESSION['login_inov_jabatan']=='208'){?> 
                            <a href = './index_team.php?page=team_new_edit&teams=<?php echo $teams_id;?>&pages=8'  class="btn btn-outline-warning border-warning" ><i class="fa fa-edit"></i></a>
                            <?php }?>
                        </td>
<div class="modal" id="modal<?php echo $teams_id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog  modal-xl">
        <div class="modal-content">
            <div class="modal-header">
              <!--  <h5 class="modal-title" id="exampleModalLabel">View Team Registration </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>-->
        <div class="col-md-12"> 
  <div class="report-container"> 
      <div class="table-responsive-md">  
        <div class="col-md-12"> 
            <div class="report-header"> 
                <h3 class="recent-Articles">View Team Registration </h3>  
            </div>       
        <div class="modal-body">
            <form  id="form"  class="row g-10" action="save_teams.php" method="POST"   enctype="multipart/form-data" >
                <input type="hidden" name="id" value="<?php echo isset($_SESSION['login_inov_id']) ? $_SESSION['login_inov_id'] : '' ?>">   
                        
                        <div class="w3-panel w3-card"> 
                          <?php if( $approve2==1){?>
                          <h2><p style="color:green"><b>APPROVED</b></p></h2>
                          <?php 
                          $teams = $conn->query("SELECT * FROM employee WHERE employee_id='$facilitator_id'");
                          while($raw= $teams->fetch_assoc()):
                          ?>
                          <p style="color:black"><b>By : <?php echo $raw['employee_name']; ?></b></p> 
                          <?php endwhile; ?>  
                          <p style="color:black"><b>Noted : <?php echo $description2;?></b></p> 
                  
                          <?php }else{} ?>
                          </div> 


                          </div>
 
                        <!--<div class="col">  
                            <legend><h6><p   style="color:#0071BC"><b>Team Registration Form</b></p></h6></legend>
                        </div> -->   
                                <div class="row">
                                    <div class="col-md-6"> 
                                        <div class="inputBox"> 
                                            <div class="inputText"   style="color:#0071BC">Team name</div>
                                            <input type="text" class=" w3-select" name="teams_name" value="<?php echo $teams_name; ?>" placeholder="Teams Name"  class="input" disabled >
                                        </div>   
                                    </div>
                                    <div class="col-md-2"> 
                                        <div class="inputBox"> 
                                            <div class="inputText"   style="color:#0071BC">Dev. Date</div>
                                            <input type="date" class="w3-select" value="<?php echo $date_created; ?>"  name="slogan_teams" placeholder="Slogan Teams"  class="input" disabled>
                                        </div>  
                                    </div>
                                    <div class="col-md-2">
                                        <div class="inputBox"> 
                                            <div class="inputText"  style="color:#0071BC">Company</div>
                                             <div class="wrapper">
                                                  <div class="custom-select">
                                                        <!--<select  style="width: 100%" class="w3-select" aria-label="Default select example"   name="company_id" id="company_id" disabled onfocus='this.size=5;' onblur='this.size=1;' onchange='this.size=1; this.blur();'>
                                                            <option></option>
                                                            <?php 
                                                                $teams = $conn->query("SELECT * FROM company ");
                                                                while($row= $teams->fetch_assoc()):
                                                                ?>
                                                            <option
                                                                class="teams<?php echo $row['company_id'] ?>"
                                                                role="<?php echo $row['company_id']; ?>"
                                                                value="<?php echo $row['company_id'] ?>"
                                                                <?php echo isset($company_id) && in_array($row['company_id'],explode(',',$company_id)) ? "selected" : '' ?>>
                                                                <?php echo ucwords($row['company_sub_name']) ?>
                                                            </option>
                                                            <?php endwhile; ?>
                                                        </select>-->
                                                        <?php 
                                                      $teams2 = $conn->query("SELECT * FROM company WHERE company_id='$company_id'");
                                                      while($rbf= $teams2->fetch_assoc()):
                                                      ?> 
                                                       <input class="form-control w3-select  form-select-solid" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['company_sub_name']; ?>" disabled>
                                                     <?php endwhile; ?>
                                                 </div>
                                            </div>
                                        </div>
                                    </div> 
                                    <div class="col-md-2">
                                        <div class="inputBox">
                                            <div class="inputText"  style="color:#0071BC">Departement</div>
                                                  <div class="custom-select">
                                                  <!---  <select   style="width: 100%" class="w3-select"    
                                                    name="dept_id" id="dept_id"  >
                                                    <option></option>
                                                    <?php 
                                                        $teams = $conn->query("SELECT * FROM m_dept");
                                                        while($row= $teams->fetch_assoc()):
                                                        ?>
                                                    <option
                                                        class="teams<?php echo $row['dept_id'] ?>"
                                                        role="<?php echo $row['dept_id']; ?>"
                                                        value="<?php echo $row['dept_id'] ?>"
                                                        <?php echo isset($dept_id) && in_array($row['dept_id'],explode(',',$dept_id)) ? "selected" : '' ?>>
                                                        <?php echo ucwords($row['dept_name']) ?>
                                                    </option>
                                                    <?php endwhile; ?>
                                                </select>-->
                                                <?php 
                                                      $teams2 = $conn->query("SELECT * FROM m_dept WHERE dept_id='$dept_id'");
                                                      while($rbf= $teams2->fetch_assoc()):
                                                      ?> 
                                                       <input class="form-control w3-select  form-select-solid" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['dept_name']; ?>" disabled>
                                                     <?php endwhile; ?>
                                        </div>
                                        </div>
                                    </div>   
                                </div> 
                            </div>  
                            <br>  
                            <div class="col-md-12">
                                <div class="row">   
                                    <div class="inputBox"> 
                                        <div class="inputText"  style="color:#0071BC">Teams Slogan </div>
                                        <input type="text" class="w3-select" value="<?php echo $slogan_teams; ?>"  name="slogan_teams" placeholder="Slogan Teams"  class="input" disabled>
                                    </div>   
                                </div>  
                            </div>  
                            <div class="col-md-12"> 
                                <div class="row"> 
                                    <div class="col-md-3">
                                       <br>
                                            <div class="form-control">
                                                <div class="inputText"  style="color:#0071BC">Secretary</div>
                                                  <div class="custom-select">
                                                   <!-- <select style="width: 100%" class="w3-select" disabled data-control="select2" data-placeholder="Select an Secretary"  name="secretary_id" id="secretary_id"  disabled>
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
                                                    </select>-->
                                                    <?php 
                                                      $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$secretary_id'");
                                                      while($rbf= $teams2->fetch_assoc()):
                                                      ?> 
                                                       <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                     <?php endwhile; ?>
                                            </div>
                                            </div>
                                    </div> 
                                    <div class="col-md-3">
                            <br>
                                            <div class="form-control">
                                                <div class="inputText"  style="color:#0071BC">Leader</div>
                                                    <div class="custom-select">
                                                      <!--   <select style="width: 100%" class="w3-select " data-control="select2" data-placeholder="Select an Leader" name="leader_id" id="leader_id"  disabled>
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM employee ");
                                                            while($row= $teams->fetch_assoc()):
                                                            ?>
                                                        <option
                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                            role="<?php echo $row['employee_id']; ?>"
                                                            value="<?php echo $row['employee_id'] ?>"
                                                            <?php echo isset($leader_id) && in_array($row['employee_id'],explode(',',$leader_id)) ? "selected" : '' ?>>
                                                            <?php echo ucwords($row['employee_name']) ?>
                                                        </option>
                                                        <?php endwhile; ?>
                                                    </select> -->
                                                    <?php 
                                                      $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$leader_id'");
                                                      while($rbf= $teams2->fetch_assoc()):
                                                      ?> 
                                                       <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                     <?php endwhile; ?>
                                                </div>
                                            </div>
                                    </div>  
                                    <div class="col-md-3">
                            <br>
                                            <div class="form-control">
                                                <div class="inputText"  style="color:#0071BC">Facilitator</div>
                                                  <div class="custom-select">
                                                   <!-- <select style="width: 100%" class=" w3-select" aria-label="Default select example" data-placeholder="Select an Facilitator" name="facilitator_id" id="facilitator_id"  >
                                                            <option></option>
                                                            <?php 
                                                                $teams = $conn->query("SELECT * FROM employee ");
                                                                while($row= $teams->fetch_assoc()):
                                                                ?>
                                                            <option disabled
                                                                class="teams<?php echo $row['employee_id'] ?>"
                                                                role="<?php echo $row['employee_id']; ?>"
                                                                value="<?php echo $row['employee_id'] ?>"
                                                                <?php echo isset($facilitator_id) && in_array($row['employee_id'],explode(',',$facilitator_id)) ? "selected" : '' ?>>
                                                                <?php echo ucwords($row['employee_name']) ?>
                                                            </option>
                                                            <?php endwhile; ?>
                                                        </select>-->
                                                        <?php 
                                                      $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$facilitator_id'");
                                                      while($rbf= $teams2->fetch_assoc()):
                                                      ?> 
                                                       <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                     <?php endwhile; ?> 
                                                </div>
                                            </div>
                                    </div>  
                                    <div class="col-md-3">
                                      <br>
                                            <div class="form-control">
                                                <div class="inputText"  style="color:#0071BC">Promotor</div>
                                                <div class="custom-select">
                                               <!-- <select style="width: 100%" disabled class="w3-select" aria-label="Default select example" data-placeholder="Select an Member 2" name="management_id" id="management_id" >
              
                                                        <option></option>
                                                        <?php 
                                                            $teams = $conn->query("SELECT * FROM employee  WHERE employee_jabat='207'  and employee_company='".$_SESSION['login_inov_company_id']."'");
                                                            while($row= $teams->fetch_assoc()):
                                                            ?>
                                                        <option
                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                            role="<?php echo $row['employee_id']; ?>"
                                                            value="<?php echo $row['employee_id'] ?>"
                                                            <?php echo isset($management_id) && in_array($row['employee_id'],explode(',',$management_id)) ? "selected" : '' ?>>
                                                            <?php echo ucwords($row['employee_name']) ?>
                                                        </option>
                                                        <?php endwhile; ?>
                                                    </select>-->
                                                    <?php 
                                                      $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$management_id'");
                                                      while($rbf= $teams2->fetch_assoc()):
                                                      ?> 
                                                       <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                     <?php endwhile; ?> 
                                                </div>
                                                </div>
                                    </div>  
                                </div>   
                            </div> 
                        </div> 
                      <div class="col-md-12"> 
                        <div class="row">
                            <div class="col-md-7 width-7 container-paddingx" >   
                                <div class="row">   
                                    <div class="inputText"  style="color:#0071BC">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Members</div>
                                        <div class="p-2">
                                            <div class="row"> 
                                                <div class="col-md-6">  
                                                    <ol id="ticketNoteList">
                                                    <li><!--
                                                            <select style="width: 100%" disabled class=" w3-select w3-border select2" aria-label="Default select example" data-placeholder="Select an Member 1" name="emp1" id="emp1" >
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
                                                                </select>-->   
                                                  <div class="custom-select"> 
                                                        <?php 
                                                      $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$emp1'");
                                                      while($rbf= $teams2->fetch_assoc()):
                                                      ?> 
                                                       <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                     <?php endwhile; ?> 
                                                </div>  
                                                        </li>
                                                    </ol> 
                                                </div>
                                                <div class="col-md-6">  
                                                    <ol id="ticketNoteList">
                                                        <li> 
                                                          <div class="custom-select"> 
                                                                <?php 
                                                              $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$emp2'");
                                                              while($rbf= $teams2->fetch_assoc()):
                                                              ?> 
                                                              <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                            <?php endwhile; ?> 
                                                        </div>  
                                                        </li>
                                                    </ol>  
                                                </div>  
                                                </div>  
                                                <div class="row"> 
                                                <div class="col-md-6"> 
                                                    <ol id="ticketNoteList">
                                                    <li>  
                                                            <div class="custom-select"> 
                                                                  <?php 
                                                                $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$emp3'");
                                                                while($rbf= $teams2->fetch_assoc()):
                                                                ?> 
                                                                <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                              <?php endwhile; ?> 
                                                          </div>  
                                                    </li>
                                                    </ol>
                                                </div>
                                                <div class="col-md-6"> 
                                                    <ol id="ticketNoteList">
                                                        <li>  
                                                              <div class="custom-select"> 
                                                                    <?php 
                                                                  $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$emp4'");
                                                                  while($rbf= $teams2->fetch_assoc()):
                                                                  ?> 
                                                                  <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                                <?php endwhile; ?> 
                                                            </div>  
                                                        </li>
                                                    </ol> 
                                                </div> 
                                                </div>  
                                                <div class="row"> 
                                                <div class="col-md-6"> 
                                                    <ol id="ticketNoteList">
                                                        <li> 
                                                              <div class="custom-select"> 
                                                                    <?php 
                                                                  $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$emp5'");
                                                                  while($rbf= $teams2->fetch_assoc()):
                                                                  ?> 
                                                                  <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                                <?php endwhile; ?> 
                                                            </div> 
                                                        </li>
                                                    </ol> 
                                                </div>  
                                                <div class="col-md-6"> 
                                                    <ol id="ticketNoteList">
                                                    <li>  
                                                          <div class="custom-select"> 
                                                                <?php 
                                                              $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$emp6'");
                                                              while($rbf= $teams2->fetch_assoc()):
                                                              ?> 
                                                              <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                            <?php endwhile; ?> 
                                                        </div>  
                                                    </li>
                                                    </ol>
                                                </div>
                                                </div>  
                                                <div class="row"> 
                                                <div class="col-md-6"> 
                                                    <ol id="ticketNoteList">
                                                        <li>  
                                                  <div class="custom-select"> 
                                                        <?php 
                                                      $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$emp7'");
                                                      while($rbf= $teams2->fetch_assoc()):
                                                      ?> 
                                                       <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                     <?php endwhile; ?> 
                                                </div>  
                                                        </li>
                                                    </ol> 
                                                </div>   
                                                <div class="col-md-6"> 
                                                    <ol id="ticketNoteList">
                                                    <li>  
                                                  <div class="custom-select"> 
                                                        <?php 
                                                      $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$emp8'");
                                                      while($rbf= $teams2->fetch_assoc()):
                                                      ?> 
                                                       <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                     <?php endwhile; ?> 
                                                </div>  
                                                    </li>
                                                    </ol>
                                                </div>
                                                </div>  
                                                <div class="row"> 
                                                <div class="col-md-6"> 
                                                    <ol id="ticketNoteList">
                                                        <li>  
                                                  <div class="custom-select"> 
                                                        <?php 
                                                      $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$emp9'");
                                                      while($rbf= $teams2->fetch_assoc()):
                                                      ?> 
                                                       <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                     <?php endwhile; ?> 
                                                </div>  
                                                        </li>
                                                    </ol> 
                                                </div> 
                                                <div class="col-md-6"> 
                                                    <ol id="ticketNoteList">
                                                        <li>  
                                                  <div class="custom-select"> 
                                                        <?php 
                                                      $teams2 = $conn->query("SELECT * FROM employee WHERE employee_id='$emp10'");
                                                      while($rbf= $teams2->fetch_assoc()):
                                                      ?> 
                                                       <input class="w3-select" style="background-color:white" name="management_id" id="management_id" value="<?php echo $rbf['employee_name']; ?>" disabled>
                                                     <?php endwhile; ?> 
                                                </div>  
                                                        </li>
                                                    </ol> 
                                                </div> 
                                            </div>
                                        </div> 
                                    </div> 
                                </div> 
                                <div class="col-md-4">     
                                    <br>  
                                        <img  class="element" src="assets/uploads/tim/<?php echo $file_dok; ?>" width="406px" height="284px"> 
                                </div>     
                             </div>    
                        </div> 
                        <div class="d-flex w-100 justify-content-center align-items-center"> 
                        <a href="#" class="btn btn-outline-secondary" data-dismiss="modal">Close</a>
                        </div>
                    </form>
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
                                                                <select class="form-control w3-select w3-border" data-control="select2" data-placeholder="Select an Leader" name="leader_id" id="leader_id">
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
                                            <div class="form-group" disabled>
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
                                            <input type="text" name="facilitator_id" class="form-control" disabled value="<?php  echo $rbw['employee_name']; ?>">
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
                    </tr> 
                    <?php endwhile; ?> 
                    </tbody>
                </table>    
        </div> 
</section>

 <!--
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
 <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
 <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
 <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
 <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>
-->
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <script src="dist/dist/select2-master/jquery-2.1.4.min.js"></script>
<script src="dist/dist/select2-master/dist/js/select2.min.js"></script> 

<script src="dist/dist/js/datatable/jquery.dataTables.min.js"></script> 
<script src="dist/dist/js/datatable/dataTables.rowGroup.min.js"></script>  
<script src="dist/dist/js/datatable/dataTables.responsive.min.js"></script>    
 	
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css"> 
 <!--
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
 <script src="https://cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script> -->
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

<script>
 new DataTable('#example', {
    order: [[2, 'asc']],
    pageLength:5,
    responsive: true,   
    info: false,
    ordering: false,
    rowGroup: {
        dataSrc:  [2,3]  ,
    },
    columnDefs: [ 
                     { targets: [2, 3], visible: false }, 
                    { targets: '_all', visible: true } , 
                    { 
                    targets: 3 
                     }
                ]  ,
});

/* new DataTable('#example', {   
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
                return $('<tr class="group group-start"><td style="background-color: #C2DCFA;font-size:16px;font-weight:bold" colspan="9">' + group + '</td></tr>');
            }
          },
    columnDefs: [ 
                     { targets: [0, 3, 4], visible: false }, 
                    { targets: '_all', visible: true } , 
                    { 
                    targets: 3 
                     }
                ]  ,
    order: [ 1, 'asc' ], 
    rowReorder: {
        selector: 'td:nth-child(1)'
    }
});*/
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
 