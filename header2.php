<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php 
  date_default_timezone_set("Asia/Jakarta");
  
  ob_start();
  $title = isset($_GET['page']) ? ucwords(str_replace("_", ' ', $_GET['page'])) : "Home";
  ?>
  <title><?php echo $title ?> | <?php echo $_SESSION['system']['name'] ?></title>
  <?php ob_end_flush() ?>

  <link rel="icon" type="image/x-icon" href="assets/img/logo.ico">
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- DataTables -->
  <link rel="stylesheet" href="assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
   <!-- Select2 -->
  <link rel="stylesheet" href="assets/plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
   <!-- SweetAlert2 -->
  <link rel="stylesheet" href="assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
  <!-- Toastr -->
  <link rel="stylesheet" href="assets/plugins/toastr/toastr.min.css">
  <!-- dropzonejs -->
  <link rel="stylesheet" href="assets/plugins/dropzone/min/dropzone.min.css">
  <!-- DateTimePicker -->
  <link rel="stylesheet" href="assets/dist/css/jquery.datetimepicker.min.css">
  <!-- iCheck for checkboxes and radio inputs -->
  <link rel="stylesheet" href="assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Switch Toggle -->
  <link rel="stylesheet" href="assets/plugins/bootstrap4-toggle/css/bootstrap4-toggle.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="assets/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="assets/dist/css/styles.css">
	<script src="assets/plugins/jquery/jquery.min.js"></script>
  <!-- jQuery UI 1.11.4 -->
  <script src="assets/plugins/jquery-ui/jquery-ui.min.js"></script>
 <!-- summernote -->
  <link rel="stylesheet" href="assets/plugins/summernote/summernote-bs4.min.css">

  <!--datatable-->
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <!--<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">-->
  
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/rowreorder/1.4.1/js/dataTables.rowReorder.min.js"></script>
  <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css" integrity="sha384-GJzZqFGwb1QTTN6wy59ffF1BuGJpLSa9DkKMp0DgiMDm4iYMj70gZWKYbI706tWS" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
	 
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>   
<!-- modal
<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>-->
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
 
<!------ Include the above in your HEAD tag --
  <link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>-------->
<script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>

<link href="https://nightly.datatables.net/css/jquery.dataTables.css" rel="stylesheet" type="text/css" />
<script src="https://nightly.datatables.net/js/jquery.dataTables.js"></script> 

<!------ SLIDER & NAVBAR  -->
<link href="assets/vendor/animate.css/animate.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet"> 
  <link href="assets/vendor/css/style.css" rel="stylesheet">
  <!--
  <script src="assets/dist/datepicker/js/bootstrap-datepicker.js"></script> 
  <link href="assets/dist/datepicker/css/datepicker.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-1.7.1.min.js"></script> -->
   
  <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
  <link rel="stylesheet" href="/resources/demos/style.css">
  <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
  <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    <!-- import jquery cdn
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
        crossorigin="anonymous">
    </script> 
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"
        integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN"
        crossorigin="anonymous">
    </script>  --> 
<!------ DATATABLE GROUP -->
<link href="https://cdn.datatables.net/rowgroup/1.0.2/css/rowGroup.dataTables.min.css" rel="stylesheet" type="text/css" />
<script src="https://cdn.datatables.net/rowgroup/1.0.2/js/dataTables.rowGroup.min.js"></script>
   
  
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.5/js/select2.min.js"></script>    
<style> 
 
   .prev, .next {
     cursor: pointer;
     position: absolute;
     top: 50%;
     width: auto;
     margin-top: -30px;
     padding: 16px;
     color: #ebf2df;
     font-weight: bold;
     font-size: 20px;
     border-radius: 0 3px 3px 0;
     user-select: none;
   } 
   .next {
     position: absolute;
     right: 0;
     border-radius: 3px 0 0 3px;
   } 
   .prev:hover, .next:hover {
     background-color:  #ebf2df;/*transparent !important;*/
     color: white;
   } 
   .dot-container {
     text-align: center;
     padding: 20px;
     background: #ebf2df;
   } 
   .dot {
     cursor: pointer;
     height: 15px;
     width: 15px;
     margin: 0 2px;
     background-color:  #ebf2df;/*transparent !important;*/
     border-radius: 50%;
     display: inline-block;
     transition: background-color 0.6s ease;
   }
    
   .active, .dot:hover {
     background-color: transparent !important;/*#ebf2df;*/
   }
   
   .myinput{
     width: 100px;
       background: #ebf2df; 
   } 
   .mytext {
     width: 210px;
     border: 0;
     padding: 10px;
     background: #ebf2df; 
   }
   span {
     display: inline-block;
   }
   .form-control {
       border: 1;
       background: #ebf2df; 
   } 
   q {font-style: italic;}
    
   .author {color: #ebf2df; }   
    
   </style> 

   <style>
    .img-fullwidth {width:60%;}

.header-wrapper {
    background-color:transparent !important;
  }

  #header_right .content {
    color:transparent !important;
    padding:5%;
  }

  #header_right h1 {margin-top:0;}
  
@media (min-width:800px) { 

  .header-wrapper {
    background-color:transparent !important;
     opacity: 0.9;  
    display:table;
    height:250px;
  }

  #header_left {
    width: 30%;
    display:table-cell;
    background: #ebf2df 50% 50% no-repeat;
    background-size:cover;
  }
} 
 

#maincontent1 {
 background: url(assets/img/Logo_1.png) no-repeat 0 100%;
background-repeat: no-repeat;
display: block;
}

<style>
html, body {
    height: 100%;
    font-size: 0.8em;
    padding:0px; 
    margin:0px; 
    height: inherit;
}
.container{
    font-size: 0.1em;  
    padding:0px;  
}
 
/*
.container {
  display:flex; 
  height:var(--h); 
}
*/
</style>

<style>
    /*footer*/
  .footer {
  position: fixed;
  left: 0;
  bottom: 0;
  width: 100%;
  background-color:  transparent !important;
  color: white;
  text-align: center;
} 
</style>
<style>
    /*footer*/
    .myHeader {
  position: fixed;
  left: 0;
  bottom: 0; 
  width: 100%;
  color: white;
  text-align: center;
} 
 
</style>
<style>   

.wrapper {
  height: 100%;
  display: flex;
  flex-direction: column;
}
    </style>
<style>
/*  header New*/
.header {
  padding: 10px 16px;  
}

/* Page content 
.content {
  padding: 16px;
}*/ 
#row { 
   display:inline-block; 
   margin:0px;
   outline:none;
   vertical-align: top;
}
/* The sticky class is added to the header with JS when it reaches its scroll position */
.sticky {
  position: fixed;
  top: 0;
  width: 100%
}

/* Add some top padding to the page content to prevent sudden quick movement (as the header gets a new position at the top of the page (position:fixed and top:0) */
.sticky + .content {
  padding-top: 102px;
}
  </style>

<style>
.red .nav-item a,
.red .nav-item a:hover {
    background-color: transparent !important;
}
</style> 
<style>
 .flex-container {
  display: flex;
  flex-wrap: wrap;
}

.flex-item-left {
  flex: 50%;
}

.flex-item-right {
  flex: 50%;
}
@media all and (max-height: 600px) {
  #container-fluid {
    min-height: 80%;
  }
}
/* Responsive layout - makes a one column layout instead of a two-column layout */
@media (max-width: 100px) {
  .flex-item-right, .flex-item-left {
    flex: 100%;
  }
} 
 
.label2 { display: block; width: 1360px; }
.label3 { display: block; width: 480px; }
.label4 { display: block; width: 280px; }
 
.img { 
  width: 500px;
  height: 250px; 
    /*width:auto;maintain aspect ratio*/
}
</style>
<style>
.card {
    border: none !important;
} 

.select2-container {
    width: 100% !important;
}
</style>
<style>        
.navbar {
    position: fixed;
    z-index: 1000;
    top: 150px;  
    padding: 150px 156px;  
    background-color: #222;
    opacity: 0.9;
    filter: alpha(opacity=50);
    box-shadow: 0 4px 6px -2px rgba(0,0,0,0.4);
}
.container { 
    z-index: -8;
    color: #fff;
}
.container-fluid.scrollable {
  height: 80%;
  overflow: auto;
  background: #ccc;
  height: inherit;
}
.infoContainer {
    position: absolute;
  /*  position: fixed;*/
    background-color:transparent !important;
    opacity: 90%; 
      height: inherit;
}
.center { 
  text-align: center; 
  width: 100%; 
} 
.opa { 
opacity: 0.2;
}

.transparent {
  background-color: rgba(255,255,255,0.5);
}


/*sdfdsf */  
.myScrollableDiv {
   position: fixed;
   top: 100px; /* same height as navbar */
   left: 0;
   right: 0;
   bottom: 0;
   overflow-y: scroll;  
}

.navbar {
    z-index: 9999;
}
</style>

<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
    <style>
      html, body {
      min-height: 100%;
      }
      body, div, form, input, select, textarea, p { 
      padding: 0;
      margin: 0;
      outline: none;
      font-family: Roboto, Arial, sans-serif;
      font-size: 14px;
      color: #666;
      line-height: 22px;
      }
      h1 {
      position: absolute;
      margin: 0;
      font-size: 36px;
      color: #fff;
      z-index: 2;
      }
      .testbox {
      display: flex;
      justify-content: center;
      align-items: center;
      height: inherit;
      padding: 20px;
      width: 80%;
      }
      form {
      width: 100%;
      padding: 20px;
      border-radius: 6px;
      background: #fff;
     /* box-shadow: 0 0 20px 0 #333; */
      }
      .banner {
      position: relative;
      height: 210px;
      background-image: url("/uploads/media/default/0001/02/328c356e9bba5add698e405d0059aa4207d8f1f6.jpeg");      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      }
      .banner::after {
      content: "";
      background-color: rgba(0, 0, 0, 0.4); 
      position: absolute;
      width: 100%;
      height: 100%;
      }
      input, textarea, select {
      margin-bottom: 10px;
      border: 1px solid #ccc;
      border-radius: 3px;
      }
      input {
      width: calc(100% - 10px);
      padding: 5px;
      }
      select {
      width: 100%;
      padding: 7px 0;
      background: transparent;
      }
      textarea {
      width: calc(100% - 12px);
      padding: 5px;
      }
      .item:hover p, .item:hover i, .question:hover p, .question label:hover, input:hover::placeholder {
      color: #333;
      }
      .item input:hover, .item select:hover, .item textarea:hover {
      border: 1px solid transparent;
      box-shadow: 0 0 6px 0 #333;
      color: #333;
      }
      .item {
      position: relative;
      margin: 10px 0;
      }
      input[type="date"]::-webkit-inner-spin-button {
      display: none;
      }
      .item i, input[type="date"]::-webkit-calendar-picker-indicator {
      position: absolute;
      font-size: 20px;
      color: #a9a9a9;
      }
      .item i {
      right: 1%;
      top: 30px;
      z-index: 1;
      }
      [type="date"]::-webkit-calendar-picker-indicator {
      right: 0;
      z-index: 2;
      opacity: 0;
      cursor: pointer;
      }
      input[type="time"]::-webkit-inner-spin-button {
      margin: 2px 22px 0 0;
      }
      input[type=radio], input.other {
      display: none;
      }
      label.radio {
      position: relative;
      display: inline-block;
      margin: 5px 20px 10px 0;
      cursor: pointer;
      }
      .question span {
      margin-left: 30px;
      }
      label.radio:before {
      content: "";
      position: absolute;
      top: 2px;
      left: 0;
      width: 15px;
      height: 15px;
      border-radius: 50%;
      border: 2px solid #ccc;
      }
      #radio_5:checked ~ input.other {
      display: block;
      }
      input[type=radio]:checked + label.radio:before {
      border: 2px solid #444;
      background: #444;
      }
      label.radio:after {
      content: "";
      position: absolute;
      top: 7px;
      left: 5px;
      width: 7px;
      height: 4px;
      border: 3px solid #fff;
      border-top: none;
      border-right: none;
      transform: rotate(-45deg);
      opacity: 0;
      }
      input[type=radio]:checked + label:after {
      opacity: 1;
      }
      .btn-block {
      margin-top: 10px;
      text-align: center;
      }
      button {
      width: 150px;
      padding: 10px;
      border: none;
      border-radius: 5px; 
      background: #444;
      font-size: 16px;
      color: #fff;
      cursor: pointer;
      }
      button:hover {
      background: #666;
      }
      @media (min-width: 568px) {
      .name-item, .city-item {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      }
      .name-item input, .city-item input {
      width: calc(100% - 10px);
      }
      .city-item select {
      width: calc(100% - 8px);
      }
      }
      .hover1 { 
        z-index:9999;
      }
      p { 
      text-align: justify; 
      font-size: 10px; 
    } 
      select.form-control{display:inline-block}
      
    </style> 
<!-- Menu 
<style> 
 .box {
  display:grid; 
  display: block;
  max-width: 1000px;
  margin: auto;
} 
</style>-->

<style>    /* Layout: */
 


/*.box {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  width: 200px;
}
.box>*:first-child {
  align-self: stretch;
}
.box .tengah {
  align-self: center;
}*/
</style>
<script> 
</script>
</head>