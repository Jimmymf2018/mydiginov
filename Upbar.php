<div class="header" id="myHeader">
  <header class="d-flex align-items-center" style="width:1800px;height:50px;"> 
    <div class="container d-flex align-items-center" style="position:absolute;left:10px;top:15px;width:300px;height:30px;z-index:4;"> 
        <img src="../assets/img/Logo_1.png"  width="300" height="25" class="d-inline-block align-middle mr-2">
    </div> 
    <div class="container d-flex flex-row-reverse" style="position:absolute;left:1800px;top:15px;width:214px;height:24px;z-index:4;"> 
        <img src="../assets/img/motto.png" width="242" height="24" class="d-inline-block align-middle mr-2">
    </div>
    
    </div>
    
  </header>  
</div>
   <!-- 
    <header> 
    <div class="container d-flex align-items-center"> 
        <img src="assets/img/Logo_1.png"  style="position:absolute;left:10px;top:10px;width:450px;height:40px;overflow:hidden;z-index:1;" class="d-inline-block align-middle mr-2">
    </div>  
    <div class="container d-flex flex-row-reverse"> 
        <img src="assets/img/motto.png"  style="position:absolute;left:1500px;top:10px;width:450px;height:40px;overflow:hidden;z-index:1;" class="d-inline-block align-middle mr-2">
    </div>  
</header> 
    <?php 
        $teams = $conn->query("SELECT * FROM company WHERE company_id='".$_SESSION['login_company_id']."'");
        while($rbw= $teams->fetch_assoc()): 
        ?> 
      <h5>&nbsp;&nbsp;<i class="fa fa-industry"></i> &nbsp;<span><b><?php echo $rbw['company_sub_name'] ?></b></span></h5>
       <?php endwhile; ?>  </td><td>
    <div class="container d-flex  flex-row-reverse">
      <nav id="navbar" class="navbar navbar-expand-sm" >
        <ul> 
          <li><a class="nav-link scrollto" href="./index_mng.php?page=home&pages=1">Home</a></li>
          <li><a class="nav-link scrollto" href="#about">Dashboard</a></li> 
          <li><a class="nav-link dropdown-toggle"  data-toggle="dropdown"  href="#services">Project management</a>
            <div  class="dropdown-menu"  aria-labelledby="navbarDropdownMenuLink"  >  
                <a class="nav-link" href="./index_mng.php?page=team_list&pages=7">Team Register</a>
                <a class="nav-link" href="#">Project Register</a>
                <a class="nav-link" href="#">Project Progress</a>
                <a class="nav-link" href="#">Project Drop</a>
            </div> 
          </li> 
        </li> 
          <li class="nav-item dropdown">
            <a class="nav-link"  data-toggle="dropdown" aria-expanded="true" href="javascript:void(0)">
              <span>
                <div class="d-felx badge-pill">
                  <span class="fa fa-user"></span>
                  <span><b><?php echo ucwords($_SESSION['login_username']) ?></b></span>
                  <span class="fa fa-angle-down"></span>
                </div>
              </span>
            </a>
            <div class="dropdown-menu" aria-labelledby="account_settings" style="left: -2.5em;"> 
             <a class="dropdown-item" href="#">Profile</a>  
             <i class="fs-4 bi-power-off"></i> <a class="dropdown-item" href="ajax.php?action=logout">Logout</a> 
            </div>
         </li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav> 
    </div>
    
  </header> 
    <br>
    <br>
    <br>
    <br> -->
<script>
  jQuery(window).on('load scroll resize', function (){   
// Assign active class to nav links while scrolling
var windowTop = jQuery(window).scrollTop();
jQuery('h2').each(function (index, elem) {
    var offsetTop = jQuery(elem).offset().top;
    var outerHeight = jQuery(this).outerHeight(true);

    if( windowTop > (offsetTop - 110) && windowTop < ( offsetTop + outerHeight)) {
        var elemId = jQuery(elem).attr('id');
        jQuery('.fixed-side-nav li.active').removeClass('active');
        jQuery('.fixed-side-nav a.'+elemId).parents('li').addClass('active');
    }
}); 
});
  </script>
<script>
  // When the user scrolls the page, execute myFunction
window.onscroll = function() {myFunction()};

// Get the header
var header = document.getElementById("myHeader");

// Get the offset position of the navbar
var sticky = header.offsetTop;

// Add the sticky class to the header when you reach its scroll position. Remove "sticky" when you leave the scroll position
function myFunction() {
  if (window.pageYOffset > sticky) {
    header.classList.add("sticky");
  } else {
    header.classList.remove("sticky");
  }
}
  </script>