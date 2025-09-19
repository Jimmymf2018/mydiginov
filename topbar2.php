<style>
    /* Basic styling */
* {
  box-sizing: border-box;
  padding: 0;
  margin: 0;
}
body {
  font-family: sans-serif;
  font-size: 16px;
}
nav {
  background: transparent;
  padding: 0 15px;
}
a {
  color: black;
  text-decoration: none;
}
.menu,
.submenu {
  list-style-type: none;
}
.logo {
  font-size: 16px;
  padding: 7.5px 10px 7.5px 0;
}
.item {
  padding: 10px;
}
.item.button {
  padding: 9px 5px;
}
.item:not(.button) a:hover,
.item a:hover::after {
  color: #ccc;
}
/* Mobile menu */
.menu {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  align-items: center;
}
.menu li a {
  display: block;
  padding: 15px 5px;
}
.menu li.subitem a {
  padding: 15px;
  background: transparent;
}
.toggle {
  order: 1;
  font-size: 20px;
}
.item.button {
  order: 2;
}
.item {
  order: 3;
  width: 100%;
  text-align: center;
  display: none;
}
.active .item {
  display: block;
}
.button.secondary {
  /* divider between buttons and menu links */
  border-bottom: 1px #444 solid;
}
/* Submenu up from mobile screens */
.submenu {
  display: none;
}
.submenu-active .submenu {
  display: block;
}
.has-submenu i {
  font-size: 12px;
}
.has-submenu > a::after {
  font-family: "Font Awesome 5 Free";
  font-size: 12px;
  line-height: 16px;
  font-weight: 900;
  content: "\f078";
  color: black;
  padding-left: 5px;
}
.subitem a {
  padding: 10px 15px;
  background: transparent;
}
.submenu-active {
  background-color: transparent;
  border-radius: 3px;
}

/* Tablet menu */
@media all and (min-width: 800px) {
  .menu {
    justify-content: center;
  }
  .logo {
    flex: 1;
  }
  .item.button {
    width: auto;
    order: 1;
    display: block;
  }
  .toggle {
    flex: 1;
    text-align: right;
    order: 2;
  }
  /* Button up from tablet screen */
  .menu li.button a {
    padding: 10px 15px;
    margin: 5px 0;
  }
  .button a {
    background: transparent;
    border: 1px royalblue solid;
  }
  .button.secondary {
    border: 0;
  }
  .button.secondary a {
    background: transparent;
    border: 1px #0080ff solid;
  }
  .button a:hover {
    text-decoration: none;
  }
  .button:not(.secondary) a:hover {
    background: royalblue;
    border-color: darkblue;
  }
}
/* Desktop menu */
@media all and (min-width: 1960px) {
  .menu {
    align-items: flex-start;
    flex-wrap: nowrap; 
    background: transparent;
  }
  .logo {
    order: 0;
  }
  .item {
    order: 1;
    position: relative;
    display: block;
    width: auto;
  }
  .button {
    order: 2;
  }
  .submenu-active .submenu {
    display: block;
    position: absolute;
    left: 0;
    top: 28px;
    background: #fff; 
  }
  .toggle {
    display: none;
  }
  .submenu-active {
    border-radius: 0;
    background-color: transparent;
  }
}
    </style>
<nav>
  <ul class="menu  ml-auto">
    <li class="logo"> 
      <a class="nav-link"  data-toggle="dropdown"  href="javascript:void(0)">
       <img src="assets/img/compmenu.png"  width="150" height="60" class="d-inline-block align-middle mr-2">
              <span>
                <div class="d-felx badge-pill"> 
                  <span>Welcome <b><?php echo ucwords($_SESSION['login_username']) ?></b></span> 
                </div>
              </span>
            </a>
    </li>
    <li class="item"><a href="#">Home</a></li>
    <li class="item"><a href="#">Dashboard</a></li>
    <li class="item has-submenu">
      <a tabindex="0" data-toggle="dropdown">Project management</a>
      <ul class="submenu dropdown-menu" >
        <li class="nav-link subitem"><a href="./index_mng.php?page=new_team&pages=6"><i class="fa fa-users"></i> Team Register</a></li>
        <li class="nav-link subitem"><a href="#"><i class="fa fa-tasks"></i> Project Register</a></li>
        <li class="nav-link subitem"><a href="#"><i class="fa fa-sticky-note"></i> Project Progress</a></li>
        <li class="nav-link subitem"><a href="#"><i class="fa fa-arrow-down"></i> Project Drop</a></li>
      </ul>
    </li>
     <!--    <a href="#"><?php 
        $teams = $conn->query("SELECT * FROM company WHERE company_id='".$_SESSION['login_company_id']."'");
        while($rbw= $teams->fetch_assoc()): 
        ?> 
      <h5>&nbsp;&nbsp;<i class="fa fa-industry"></i> &nbsp;<span><b><?php echo $rbw['company_sub_name'] ?></b></span></h5>
       <?php endwhile; ?>  
      </a>
    <li class="item has-submenu">
      <a tabindex="0">Plans</a>
      <ul class="submenu">
        <li class="subitem"><a href="#">Freelancer</a></li>
        <li class="subitem"><a href="#">Startup</a></li>
        <li class="subitem"><a href="#">Enterprise</a></li>
      </ul>
    </li>
    <li class="item"><a href="#">Blog</a></li>
    <li class="item"><a href="#">Contact</a>
    </li>
    <li class="item button"><a href="#">Log In</a></li>
    <li class="item button secondary"><a href="#">Sign Up</a></li>-->
    <li class="item has-submenu">
            <a class="nav-link"  data-toggle="dropdown"  href="javascript:void(0)">
              <span>
                <div class="d-felx badge-pill">
                  <span class="fa fa-cog"></span>
                <!--  <span><b><?php echo ucwords($_SESSION['login_username']) ?></b></span> -->
                <span><b>Setting</b></span>
                </div>
              </span>
            </a> 
            <div class="dropdown-menu" aria-labelledby="account_settings" style="left: -2.5em;"> 
               <a class="dropdown-item" href="./index_mng.php?page=manage_user&id=<?php echo$_SESSION['login_id']; ?>&pages=22"><i class="fa fa-user"></i> Profile </a>    
            <?php if(isset($_SESSION['login_id'])): ?>
               <a class="dropdown-item" href="./index_mng.php?page=new_user&pages=23" id="manage_account"><i class="fa fa-cog"></i>  Add Account</a>
            <?php endif; ?>
             <i class="fs-4 bi-power-off"></i> <a class="dropdown-item" href="ajax.php?action=logout"><i class="fa fa-power-off"></i>  Logout</a> 
            </div>
    </li>
    <li class="toggle"><a href="#"><i class="fas fa-bars"></i></a></li>
  </ul>
</nav>

<script>
const toggle = document.querySelector(".toggle");
const menu = document.querySelector(".menu");
const items = document.querySelectorAll(".item");

/* Toggle mobile menu */
function toggleMenu() {
  if (menu.classList.contains("active")) {
    menu.classList.remove("active");
    toggle.querySelector("a").innerHTML = "<i class='fas fa-bars'></i>";
  } else {
    menu.classList.add("active");
    toggle.querySelector("a").innerHTML = "<i class='fas fa-times'></i>";
  }
}

/* Activate Submenu */
function toggleItem() {
  if (this.classList.contains("submenu-active")) {
    this.classList.remove("submenu-active");
  } else if (menu.querySelector(".submenu-active")) {
    menu.querySelector(".submenu-active").classList.remove("submenu-active");
    this.classList.add("submenu-active");
  } else {
    this.classList.add("submenu-active");
  }
}

/* Close Submenu From Anywhere */
function closeSubmenu(e) {
  if (menu.querySelector(".submenu-active")) {
    let isClickInside = menu
      .querySelector(".submenu-active")
      .contains(e.target);

    if (!isClickInside && menu.querySelector(".submenu-active")) {
      menu.querySelector(".submenu-active").classList.remove("submenu-active");
    }
  }
}
/* Event Listeners */
toggle.addEventListener("click", toggleMenu, false);
for (let item of items) {
  if (item.querySelector(".submenu")) {
    item.addEventListener("click", toggleItem, false);
  }
  item.addEventListener("keypress", toggleItem, false);
}
document.addEventListener("click", closeSubmenu, false);
    </script>

<script>
     $('#manage_account').click(function(){
        uni_modal('Manage Account','manage_user.php?id=<?php echo $_SESSION['login_id'] ?>')
      })
  </script>
