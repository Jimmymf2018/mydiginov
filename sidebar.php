  
  <aside class="main-sidebar sidebar-light-olive  elevation-4">
    <!-- <aside class="main-sidebar sidebar-light-olive elevation-4">
    <div  class="dropdown"> 
    <a  href="./index_mng.php?page=home&pages=1" class="brand-link justify-content-center">
        <div class="sidebar-brand-icon "><img src="assets/img/logo_korindo.png" class="d-inline-block align-middle mr-2">
              
        <?php if($_SESSION['login_jabatan'] == 206): ?>
        <h3 class="text-center p-0 m-0"><small><b><?php echo ucwords($_SESSION['login_username']) ?></b></small></h3>
        <?php else: ?>
        <h3 class="text-center p-0 m-0"><small><b><?php echo ucwords($_SESSION['login_username']) ?></b></small></h3>
        <?php endif; ?>   
      </div>
    </a>
    </div>
      <br>
      <br>-->
    <div class="sidebar pb-4 mb-4">
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column nav-flat" data-widget="treeview" role="menu" data-accordion="false">
         <!--  <li class="nav-item dropdown">
              <a href="index.php?page=home&pages=1" class="nav-link nav-home">
               <i class="nav-icon fas fa-tachometer-alt"></i> 
                <p>
                  Project Management
                </p>
              </a>
            </li>    -->
             
            <?php if($_SESSION['login_jabatan'] == 206 || $_SESSION['login_jabatan'] == 208): ?>
            <?php if($pages == 3 || $pages == 4 || $pages == 7): ?> 
            <li class="nav-item">
                <a href="#" class="nav-link nav-edit_user">
                  <i class="nav-icon fas fa-users"></i>
                  <p>
                  Team Register
                    <i class="right fas fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="./index_mng.php?page=new_team&pages=3" class="nav-link nav-new_user tree-item">
                      <i class="fas fa-angle-right nav-icon"></i>
                      <p>Team New</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./index_mng.php?page=team_list&pages=7" class="nav-link nav-user_list tree-item">
                      <i class="fas fa-angle-right nav-icon"></i>
                      <p>Team List</p>
                    </a>
                  </li>
                </ul>
              </li>

              <?php endif; ?>
              <?php if($_SESSION['login_jabatan'] == 203 && $_SESSION['login_jabatan'] == 207 || $_SESSION['login_jabatan'] == 208):  ?> 
                <li class="nav-item">
                <!--<a href="#" class="nav-link nav-edit_user">
                  <i class="nav-icon fa fa-calendar"></i>
                  <p>
                  Team Register
                    <i class="right fas fa-angle-left"></i>
                  </p>
                </a>-->
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="./index_mng.php?page=new_team&pages=3" class="nav-link nav-new_user tree-item">
                      <i class="fas fa-angle-right nav-icon"></i>
                      <p>Team New</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./index_mng.php?page=team_list&pages=7" class="nav-link nav-user_list tree-item">
                      <i class="fas fa-angle-right nav-icon"></i>
                      <p>Team List</p>
                    </a>
                  </li>
                </ul>
              </li>
               
 
                 <!--     <a href="./index_mng.php?page=new_project" class="nav-link nav-new_project tree-item">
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
                  <p> 
                    
                    Best Practice   
                    </p>
                  </a>  -->
          

                  <li class="nav-item">
                <a href="#" class="nav-link nav-edit_user">
                  <i class="nav-icon fas fa-registered"></i>
                  <p>  Projects Register
                    <i class="right fas fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                  <?php if($_SESSION['login_jabatan'] == 203 && $_SESSION['login_jabatan'] == 207 || $_SESSION['login_jabatan'] == 208):  ?> 
                    <a href="./index_mng.php?page=new_team&pages=3" class="nav-link nav-new_user tree-item">
                      <i class="fas fa-angle-right nav-icon"></i>
                      <p>Projects New</p>
                    </a>
                  <?php endif; ?>
                  </li>
                  <li class="nav-item">
                    <a href="./index_mng.php?page=team_list&pages=7" class="nav-link nav-user_list tree-item">
                      <i class="fas fa-angle-right nav-icon"></i>
                      <p>Projects List</p>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link nav-edit_user">
                  <i class="nav-icon fas fa-history"></i>
                  <p>
                  Best Practice    
                  </p>
                </a> 
              </li>  
             <?php if($_SESSION['login_jabatan'] == 206 || $_SESSION['login_jabatan'] == 208): ?>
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
            <?php endif; ?>
          <?php endif; ?>
        <?php endif; ?>
        </ul>
      </nav>
    </div>
  </aside>
    </div>
  <script>
  	/*$(document).ready(function(){
      var page = '<?php echo isset($_GET['page']) ? $_GET['page'] : 'home' ?>';
  		var s = '<?php echo isset($_GET['s']) ? $_GET['s'] : '' ?>';
      if(s!='')
        page = page+'_'+s;
  		if($('.nav-link.nav-'+page).length > 0){
             $('.nav-link.nav-'+page).addClass('active')
  			if($('.nav-link.nav-'+page).hasClass('tree-item') == true){
            $('.nav-link.nav-'+page).closest('.nav-treeview').siblings('a').addClass('active')
  				$('.nav-link.nav-'+page).closest('.nav-treeview').parent().addClass('menu-open')
  			}
        if($('.nav-link.nav-'+page).hasClass('nav-is-tree') == true){
          $('.nav-link.nav-'+page).parent().addClass('menu-open')
        } 
  		} 
  	})*/
  </script>