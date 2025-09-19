<!DOCTYPE html>
<html lang="en"> 
<?php   
    include 'db_connect.php';  
?>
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

  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css" integrity="sha384-GJzZqFGwb1QTTN6wy59ffF1BuGJpLSa9DkKMp0DgiMDm4iYMj70gZWKYbI706tWS" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.9/dist/css/bootstrap-select.min.css">
	
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.9/dist/js/bootstrap-select.min.js"></script>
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



<!------ DATATABLE GROUP -->
<link href="https://cdn.datatables.net/rowgroup/1.0.2/css/rowGroup.dataTables.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.datatables.net/rowgroup/1.0.2/js/dataTables.rowGroup.min.js"></script>
 

<style>
/* general styling */
body {
  font-family: "Open Sans", sans-serif;
  line-height: 1.25;
}
</style>
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
<div class="wrapper">
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links-->
    <ul class="navbar-nav">
      <?php if(isset($_GET['emp_id'])): ?>
          <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="" role="button"><i class="fas fa-bars"></i></a>
          </li>
      <?php endif; ?>
        <li>
          <a class="nav-link text-green"  href="./" role="button"> <large><b>Bunimjo innovation</b></large></a>
        </li>
    </ul> 

    <ul class="navbar-nav ml-auto">
     
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
     <li class="nav-item dropdown">
            <a class="nav-link"  data-toggle="dropdown" aria-expanded="true" href="javascript:void(0)">
              <span>
                <div class="d-felx badge-pill">
                  <span class="fa fa-user"></span>
                 <!-- <span><b><?php echo ucwords($_SESSION['login_username']) ?></b></span> --> 
                <?php $qur=$conn->query("SELECT * FROM employee where employee_id='".$_GET['emp_id']."'") ;
              	while($row= $qur->fetch_assoc()):?>
              <span><b><?php echo ucwords($row['employee_name']) ?></b></span> 
                  <span class="fa fa-angle-down"></span>
                </div>
              </span>
            </a>
            <div class="dropdown-menu" aria-labelledby="account_settings" style="left: -2.5em;">
            <?php $qur=$conn->query("SELECT * FROM company where company_id='".$row['employee_company']."'") ;
              	while($row= $qur->fetch_assoc()):?>
              <a class="dropdown-item" href="#" id="mlogin_company_id"><i class="fas fa-building"></i> <?php echo ucwords($row['company_sub_name']) ?></a>
              <?php endwhile; ?>
              <a class="dropdown-item" href="javascript:void(0)" id="manage_account"><i class="fa fa-cog"></i> Manage Account</a>
              <a class="dropdown-item" href="ajax.php?action=logout"><i class="fa fa-power-off"></i> Logout</a>
            </div>
              <?php endwhile; ?>
      </li>
    </ul>
  </nav> 
  <?php 
  $qur=$conn->query("SELECT * FROM employee a 
                LEFT JOIN m_dept b ON  a.employee_dept=b.dept_id
                LEFT JOIN company c ON a.employee_company = c.company_id
                LEFT JOIN users d ON a.employee_id=d.employee_id
                LEFT JOIN m_jabat e ON d.jabatan=e.jabat_id
                where a.employee_id='".$_GET['emp_id']."'") ;
              	while($rdw= $qur->fetch_assoc()):?>
  <aside class="main-sidebar sidebar-light-olive elevation-4">
    <div class="dropdown"> 
    <a  href="./" class="brand-link justify-content-center">
        <div class="sidebar-brand-icon "><img src="assets/img/logo_korindo.png" class="d-inline-block align-middle mr-2">
              
        </div>
    </a>
    </div>
      <br>
      <br>
    <div class="sidebar pb-4 mb-4">
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column nav-flat" data-widget="treeview" role="menu" data-accordion="false">
            <li class="nav-item dropdown">
              <a href="./" class="nav-link nav-home">
               <i class="nav-icon fas fa-tachometer-alt"></i> 
                <p>
                  Project Management
                </p>
              </a>
            </li>  
            <?php if($rdw['jabat_id'] == 206): ?>
              <li class="nav-item">
                <a href="#" class="nav-link nav-edit_project nav-view_project">
                 <i class="nav-icon fas fa-barcode"></i>
                  <p>
                  <a href="./index_mng.php?page=new_team" class="nav-link nav-new_project tree-item">Team Register </a> 
                  </p>
                </a>
             
              </li> 
            <?php endif; ?>
            <?php if($rdw['jabat_id'] == 206): ?>
                        <a href="./index_mng.php?page=team_list" class="nav-link nav-new_project tree-item">
                 <i class="nav-icon fas fa-barcode"></i>
                          <p>  
                            Team Register  
                          </p> 
                        </a>  
                      <a href="./index_mng.php?page=new_project" class="nav-link nav-new_project tree-item">
                 <i class="nav-icon fas fa-barcode"></i>
                        <p> 
                           Projects   Register
                        </p>
                      </a>  
                  <a href="./index_mng.php?page=project_list" class="nav-link nav-new_project tree-item">
                 <i class="nav-icon fas fa-barcode"></i>
                     <p> 
                    Projects   Progress
                    </p>
                  </a>  
                  <a href="#" class="nav-link nav-new_project tree-item">
                 <i class="nav-icon fas fa-barcode"></i>
                    <p>  
                    Projects   Drop
                    </p>
                  </a>  
                  <a href="#" class="nav-link nav-new_project tree-item">
                 <i class="nav-icon fas fa-barcode"></i>
                  <p> <!--<i class="nav-icon fas fa-plug"></i>-->
                    
                    Best Practice   
                    </p>
                  </a>  
            <?php endif; ?>
           
          <?php if($rdw['jabat_id'] == 206): ?>
              <li class="nav-item">
                <a href="#" class="nav-link nav-edit_user">
                  <i class="nav-icon fas fa-users"></i>
                  <p>
                    Users
                    <i class="right fas fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="./index_mng.php?page=new_user" class="nav-link nav-new_user tree-item">
                      <i class="fas fa-angle-right nav-icon"></i>
                      <p>Add New</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./index_mng.php?page=user_list" class="nav-link nav-user_list tree-item">
                      <i class="fas fa-angle-right nav-icon"></i>
                      <p>List</p>
                    </a>
                  </li>
                </ul>
              </li>
           <?php endif; ?><!-- -->
        </ul>
      </nav>
    </div>
  </aside>
              <?php endwhile; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
  	 <div class="toast" id="alert_toast" role="alert" aria-live="assertive" aria-atomic="true">
	    <div class="toast-body text-white">
	    </div>
	  </div>
    <div id="toastsContainerTopRight" class="toasts-top-right fixed"></div>
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
         <!-- <div class="col-sm-6">
            <h1 class="m-0"><?php echo $title ?></h1>
          </div> /.col -->

        </div><!-- /.row -->
          <!--  <hr class="border-primary">-->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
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
    </section>
    <!-- /.content -->
    <div class="modal fade" id="confirm_modal" role='dialog'>
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title">Confirmation</h5>
      </div>
      <div class="modal-body">
        <div id="delete_content"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id='confirm' onclick="">Continue</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="uni_modal" role='dialog'>
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title"></h5>
      </div>
      <div class="modal-body">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id='submit' onclick="$('#uni_modal form').submit()">Save</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
      </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="uni_modal_right" role='dialog'>
    <div class="modal-dialog modal-full-height  modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span class="fa fa-arrow-right"></span>
        </button>
      </div>
      <div class="modal-body">
      </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="viewer_modal" role='dialog'>
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
              <button type="button" class="btn-close" data-dismiss="modal"><span class="fa fa-times"></span></button>
              <img src="" alt="">
      </div>
    </div>
  </div>
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->

  <!-- Main Footer -->
  <footer class="main-footer">
    <strong>Copyright &copy; 2023 <a href="https://www.korindo.co.id/">korindo.co.id</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Bunimjo Innovation</b>
    </div>
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<!-- Bootstrap -->
<?php include 'footer.php' ?>
</body>
</html>
