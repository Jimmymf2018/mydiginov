    <a  href="./" class="navbar-brand">
        <div class="sidebar-brand-icon "><img src="assets/img/logo_korindo.png" class="d-inline-block align-middle mr-2">
                </div> 
    </a>  
  
<nav class="navbar navbar-expand-lg navbar-light bg-light">
 
<?php if($_SESSION['login_type'] == 1): ?>
        <h3 class="text-center p-0 m-0"><small><b><?php echo ucwords($_SESSION['login_firstname']) ?></b></small></h3>
        <?php else: ?>
        <h3 class="text-center p-0 m-0"><small><b><?php echo ucwords($_SESSION['login_firstname']) ?></b></small></h3>
        <?php endif; ?>
 
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
 
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
 
      <ul class="navbar-nav mr-auto">
        <li class="nav-item active">
          <a class="nav-link" href="./index.php">Home <span class="sr-only">(current)</span></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="./index_mng.php">Project Mng</a>
        </li>
        <!--  <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            Project
          </a>
          <div class="dropdown-menu" aria-labelledby="navbarDropdown">
            <a class="dropdown-item" href="./index.php?page=new_project">Add New</a>
            <a class="dropdown-item" href="./index.php?page=project_list">List</a> 
          <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="#">Tutorial Bootstrap</a>
          </div>
        </li>-->
      <!--  <li class="nav-item">
          <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Link Mati</a>
        </li>-->
      </ul>
 
      <a href="ajax.php?action=logout" class="btn btn-outline-success mr-3">Login</a>
      <a  href="javascript:void(0)" id="manage_account" class="btn btn-outline-danger">Register</a>
 
   </div>
 
</nav>