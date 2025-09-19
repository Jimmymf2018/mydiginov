<!DOCTYPE html>
<html lang="en">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php session_start() ?>
<?php 
	if(!isset($_SESSION['login_id']))
	    header('location:login.php');
    include 'db_connect.php';
    ob_start();
  if(!isset($_SESSION['system'])){

    $system = $conn->query("SELECT * FROM system_settings")->fetch_array();
    foreach($system as $k => $v){
      $_SESSION['system'][$k] = $v;
    }
  }
  ob_end_flush();

  $pages=0;
	include 'header.php' 
?>
<style>
html, body {margin: 0; height: 100%; } 
section { 
  display: block;
  background-color: white;
}  
section {
    display: block; 
    padding: 10px; 
} 

/*=====*/

</style>
<?php // $pages = $_GET['pages'];?>
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed fixed">
 <div id="page-container"><div id="fixedContainer">
    <div class="wrapper">
  <?php //include 'Upbar.php' ?>  
     
  <?php // include 'sidebar.php' ?>
  <?php //include 'navbar.php' ?>
 

    <!-- Main content --> 
      <div class="container-fluid scrollable"  style="margin-top:50px" >
         <?php 
           $page = isset($_GET['page']) ? $_GET['page'] : 'home';
           if(!file_exists($page.".php")){
               include '404.html';
           }else{
            include $page.'.php';
          // include "index.php?page=project_list"
            }
          ?>
      </div><!--/. container-fluid -->  
<?php // include 'footerBar.php' ?>
<?php include 'footer.php' ?>
</div> 
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -- >
  <aside class="control-sidebar control-sidebar-dark">
    <! -- Control sidebar content goes here -- >
  </aside>
  <! -- /.control-sidebar -->

  <!-- Main Footer -->
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<!-- Bootstrap -->
</body>
</html>
