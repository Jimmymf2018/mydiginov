<?php
session_start();
include('db_connect.php');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
ob_start();
// if(!isset($_SESSION['system'])){

$system = $conn->query("SELECT * FROM system_settings")->fetch_array();
foreach ($system as $k => $v) {
  $_SESSION['system'][$k] = $v;
}
// }
ob_end_flush();
?>
<?php
if (isset($_SESSION['login_id']))
  header("location:index_team.php?page=homeless");
?>
<?php include 'header.php' ?>
<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8"> <![endif]-->
<!--[if !IE]><!-->
<html lang="en">
<!--<![endif]-->

<!-- Mirrored from seantheme.com/color-admin-v1.9/admin/html/login_v3.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 06 Nov 2015 11:56:35 GMT -->
<head>
	<meta charset="utf-8" />
	<title>BUNIMJO INNOVATION</title>
	<meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
	<meta content="" name="description" />
	<meta content="" name="author" />
	
	<!-- ================== BEGIN BASE CSS STYLE ================== -->
	<link rel="shortcut icon" href="assets/img/logo.ico">
    <link href="http://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <link href="asset_login/assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="asset_login/assets/plugins/jquery-ui/themes/base/minified/jquery-ui.min.css" rel="stylesheet" />
    <link href="asset_login/assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" /> 
    <link href="asset_login/assets/css/theme/default_nyunyu.css" rel="stylesheet" id="theme" />
    <link href="aasset_login/ssets/plugins/ionicons/css/ionicons.min.css" rel="stylesheet" />
    <script src="asset_login/assets/plugins/pace/pace.min.js"></script>
    <script src="asset_login/assets/plugins/jquery/jquery-1.9.1.min.js"></script>
    <script src="asset_login/assets/plugins/jquery/jquery-migrate-1.1.0.min.js"></script>
    <script src="asset_login/assets/plugins/jquery-ui/ui/minified/jquery-ui.min.js"></script>
    <script src="asset_login/assets/plugins/bootstrap/js/bootstrap.min.js"></script>
    <script src="asset_login/assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
    <script type="text/javascript" src="assets/js/notifIt.js"></script>
    <script type="text/javascript" src="assets/js/jquery.blockUI.js"></script>
    <script src="asset_login/assets/js/apps.min.js"></script>
    <script>
        $(document).ready(function() {
            App.init();
        });
    </script><!-- Bootstrap CSS -->
 

	<!-- ================== END BASE JS ================== -->
  <style>
 @import url('https://fonts.googleapis.com/css?family=Exo:400,700');

*{
    margin: 0px;
    padding: 0px;
}

body{
    font-family: 'Roboto', sans-serif;
}


.context {
    width: 100%;
    position: absolute;
    top:50vh;
    
}

.context h1{
    text-align: center;
    color: #fff;
    font-size: 50px;
}


.area{
    background: #FFFFFF;  
    background: -webkit-linear-gradient(to left, #8f94fb, #4e54c8);  
    width: 100%;
    height:100vh;
    
   
}

.circles{
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
}

.circles li{
    position: absolute;
    display: block;
    list-style: none;
    width: 20px;
    height: 20px;
    background: rgba(5, 255, 255, 0.2);
    animation: animate 15s linear infinite;
    bottom: -150px;
    
}

.circles li:nth-child(1){
    left: 25%;
    width: 80px;
    height: 80px;
    animation-delay: 0s;
}


.circles li:nth-child(2){
    left: 10%;
    width: 20px;
    height: 20px;
    animation-delay: 1s;
    animation-duration: 12s;
}

.circles li:nth-child(3){
    left: 70%;
    width: 20px;
    height: 20px;
    animation-delay: 2s;
}

.circles li:nth-child(4){
    left: 40%;
    width: 60px;
    height: 60px;
    animation-delay: 3s;
    animation-duration: 8s;
}

.circles li:nth-child(5){
    left: 65%;
    width: 20px;
    height: 20px;
    animation-delay: 4s;
}

.circles li:nth-child(6){
    left: 75%;
    width: 110px;
    height: 110px;
    animation-delay: 5s;
}

.circles li:nth-child(7){
    left: 35%;
    width: 150px;
    height: 150px;
    animation-delay: 6s;
}

.circles li:nth-child(8){
    left: 50%;
    width: 25px;
    height: 25px;
    animation-delay: 7s;
    animation-duration: 11s;
}

.circles li:nth-child(9){
    left: 20%;
    width: 15px;
    height: 15px;
    animation-delay: 8s;
    animation-duration: 15s;
}

.circles li:nth-child(10){
    left: 85%;
    width: 150px;
    height: 150px;
    animation-delay: 9s;
    animation-duration: 11s;
}



@keyframes animate {

    0%{
        transform: translateY(0) rotate(0deg);
        opacity: 1;
        border-radius: 0;
    }

    100%{
        transform: translateY(-1000px) rotate(720deg);
        opacity: 0;
        border-radius: 50%;
    }

}
 
.bg-img { 
  background-image: url("assets/img/Logo_Logo IPROMIS.svg");
 
  width: 80%;
  height: 45%;  
  
  background-position: center;
  background-repeat: no-repeat;
  /*background-size: cover;*/
  margin-top: 40px; 
  margin-left: 10px;
}

.responsive {
    width: 100%;
    max-width: 1900px;
    height: 800px;
  }
 /** {
   padding: 0;
   margin: 0;
   box-sizing: border-box;
 }
 .box {
   width: 90vw;
   position: absolute;
   transform: translate(-50%, -50%);
   top: 50%;
   left: 50%;
   display: flex;
   align-items: center;
   justify-content: space-around;
 }
 .container {
   position: relative;
   height: 500px;
   width: 500px;
 }
 .container img {
   position: absolute;
 }
 .img-2 {
   width: 100%;
   cursor: pointer;
 }
 .img-1 {
   width: 100%;
   position: absolute;
   transition: 1s;
   transform-origin: center;
   transform: scale(0) rotate(100deg);
 }
 .container:hover .img-1 {
   transform: scale(1);
 }*/
    </style> 

<script src="https://code.jquery.com/jquery-1.9.1.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
  html, body {
  min-height: 90%; 
  } 
  form {
    margin-top: 40px;
    width: 100%;
    height:500px;
    padding: 20px;
    border-radius: 16px;
    border: 0px;
    background: #fff;
  /* box-shadow: 0 0 20px 0 #333; */
  }  
  button {
    width:50px;
    padding: 10px;
    border: none;
    border-radius: 15px; 
    background: #444;
    font-size: 16px;
    color: #fff;
    cursor: pointer;
  }  
  
  @media (min-width: 320px) {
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
  
  form {
    
    margin-left: 35px; 
  }
  .responsive {
    width: 70%;
    max-width: 1280px;
    height: 840px;
    margin-left: 15px; 
  }  
}
  .hover1 { 
    z-index:9999;
  }
  p { 
  text-align: justify; 
  font-size: 10px; 
} 
  
</style> 
<style>    

.icon {
  padding: 10px;
  background: #505050;
  color: white;
  min-width: 45px;
  min-height: 45px;
  text-align: center;
}


.input-container {
  display: -ms-flexbox; /* IE10 */
  display: flex;
  width: 100%;
  margin-bottom: 15px;
}
 

.input-field {
  width: 100%;
  padding: 10px;
  outline: none;
}
/*
.input-field:focus {
  border: 2px solid green;
}

.input-field:focus {
  border: 2px solid #505050;
}*/

/* Set a style for the submit button */
.btn {
  background-color: green;
  color: white;
  padding: 20px 20px;
  border: none;
  cursor: pointer;
  width: 100%;
  opacity: 0.9;
  text-align:center;
}

input[type="submit"]{ padding: 30px 30px; line-height: 8px; }
input[type="text"]{ border:0px; }
select{ border:0px; }
input[type="password"]{ border:0px; }

.btn:hover {
  opacity: 1;
}
  

/* Add styles to the form container */
.container {
  position: absolute;
  top:50px;
  right: 40;
  height:730px;
  margin: 20px;
  max-width: 480px; 
  background-color: white;
}
 
/* Add styles to the form container */
.img-side{    
  width: 90.33%;  
  margin-top: 10px;
  margin-left: 15px;
  display: block; 
} 
.img-side2{    
  width: 90.33%;   
  margin-top: 40px;
  margin-left: 15px;
  display: block; 
} 
.checkbox{
    margin-left:20px;
    font-size:12px;
}
.forgot{
    font-size:12px; 
    font-style: italic;
}
.copyright { 
    float: center;
}   
 /* Style the footer */
footer {
  background-color: #fff;
  padding: 10px;
  text-align: center;
  color: black;
  height: 40px;
}  
</style>
</head>
<body class="pace-top bg-white"> 
<div class="area" >
            <ul class="circles">
                    <li></li>
                    <li></li>
                    <li></li>
                    <li></li>
                    <li></li>
                    <li></li>
                    <li></li>
                    <li></li>
                    <li></li>
                    <li></li>
	<div id="page-loader" class="fade in"><span class="spinner"></span></div>   
 <!-- <img  class="hover1" src="assets/img/Background_Edit_1.svg" width="1706px" height="884px">-->
<div class="bg-img responsive">  
        <div class="right-content container">   
          <!-- <img  class="img-side" style="float:right;" src="asset_login/assets/img/Logo_login.png" width="380" height="30"/> -->   
                 
            <div class="login-content" style="background-color:white">   
                  
                <div class="form-group m-b-15">
                    <img  class="img-side" style="float:right;" src="assets/img/One_Step_Ahead.png" width="380" height="70"/>   </div> 
                       <br><br> <br><br>  
   <?php 
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);/**/
include('db_connect.php'); 
                  
    $email = $_POST['email']; 
	  $company_id = $_POST['company_id']; 
	  $password =  $_POST['password'] ;  
    
    ?>     
      <form action="login_action_admin.php" method="post" style="background-color:#DADADA;"enctype="multipart/form-data"  class="user">
          <!--          <form name="Form1" id="login-form"  method="post" style="background-color:#DADADA;"  enctype="multipart/form-data"  data-top="transform:;transform:;"> -->    
                    <img class="img-side2" style="float:center;" width="560px" height="35px" src="assets/img/logo-login.png" />   
                    <br><br>  
                        <div class="input-container">  
                              <i class="fa fa-industry icon"></i> 
                                    <select name="company_id" class="input-field"  id="company_id" placeholder="Company"  readonly />
                                    <option>Company</option>
                                    <?php
                                    $teams = $conn->query("SELECT * FROM company where company_id='$company_id'");
                                    while ($row = $teams->fetch_assoc()):
                                        ?>
                                        <option class="teams<?php echo $row['company_id'] ?>" role="<?php echo $row['company_id']; ?>"
                                        value="<?php echo $row['company_id'] ?>" <?php echo isset($company_id) && in_array($row['company_id'], explode(',', $company_id)) ? "selected" : '' ?>>
                                        <?php echo ucwords($row['company_subname_title']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                    </select> 
                        </div> 
                        <div class="input-container">  
                              <i class="fa fa-industry icon"></i> 
                                    <select name="level_id" class="input-field"  id="level_id" placeholder="Level"  required />
                                    <option>Level</option>
                                    <?php
                                    $teams = $conn->query("SELECT * FROM m_jabat a left join users b on a.jabat_id=b.jabatan where b.email='$email'");
                                    while ($row = $teams->fetch_assoc()):
                                        ?>
                                        <option class="teams<?php echo $row['jabat_id'] ?>" role="<?php echo $row['jabat_id']; ?>"
                                        value="<?php echo $row['jabat_id'] ?>" <?php echo isset($jabat_id) && in_array($row['jabat_id'], explode(',', $jabat_id)) ? "selected" : '' ?>>
                                        <?php echo ucwords($row['jabat_name']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                    </select> 
                        </div> 
                    <div class="input-container"> 
                         <i class="fa fa-envelope icon"></i>
                        <input class="input-field" type="text" placeholder="Email" name="email" value='<?php echo  $email; ?>' readonly>
                    </div>

                    <div class="input-container"> 
                              <i class="fa fa-key icon"></i>
                        <input type="password" class="input-field" name="password" placeholder="Password"  value='<?php echo $password;?>' readonly />
                        </div>
                        
                    <div class="login-buttons"> 
                   <!-- <input type="submit" id="Button1" class="form-control btn"    value="LOGIN" >-->
                    
			<button type="submit" name="simpan" class="btn btn-primary btn-user btn-block">Sign In</button>
                    </div>
                    <br />
                    <label class="checkbox">
                        <input type="checkbox" value="remember-me" id="remember_me"> Remember me
                    </label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                     <label class="forgot">
                           <a href="forgot_password.php">Forgot Password</a>
                    </label>
                <!--  <p class="text-center text-inverse">
                    &copy; ILC All Right Reserved 2020
                </p>-->
                     </form> <br>
              <!--  <div id="WrapText1">
                    <p style="font-size:12px"><b>BUNIMJO/SGA (Small Group Activity) adalah kegiatan kelompok kecil yang fokus kepada Perubahan dan Inovasi pada proses pekerjaannya. BUNIMJO sebagai bentuk tindakan dari One Step Ahead.Tim BUNIMJO/SGA terdiri dari 5 sampai dengan 8 orang anggota dan difasilitasi oleh seorang fasilitator.</b></p>
                </div>-->
                </div>
            </div> 
        </div> 
            </div> 
        </div> 
    </div> 
</div> 
            </ul>
    </div >
<footer> 
    <div class="copyright">
            <div class="row">
                <div  class="">
                    Learning & Innovation Center &copy; 2023. All Rights Reserved  
                    </div>
            </div>
    </div>
</footer>
	<!-- ================== BEGIN BASE JS ================== -->
	<script src="assets/plugins/jquery/jquery-1.9.1.min.js"></script>
	<script src="assets/plugins/jquery/jquery-migrate-1.1.0.min.js"></script>
	<script src="assets/plugins/jquery-ui/ui/minified/jquery-ui.min.js"></script>
	<script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
	<!--[if lt IE 9]>
		<script src="assets/crossbrowserjs/html5shiv.js"></script>
		<script src="assets/crossbrowserjs/respond.min.js"></script>
		<script src="assets/crossbrowserjs/excanvas.min.js"></script>
	<![endif]-->
	<script src="assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
	<script src="assets/plugins/jquery-cookie/jquery.cookie.js"></script>
	<!-- ================== END BASE JS ================== -->
	
	<!-- ================== BEGIN PAGE LEVEL JS ================== -->
	<script src="assets/js/apps.min.js"></script>
	<!-- ================== END PAGE LEVEL JS ================== -->
    

  <script>

  var spriteWidth = 400;
var steps = 4;

// When the animation starts, we need to know
// the current step (or image) and position the
// sprite accordingly.

var currentStep = 0;
var currentPos = 0;
var speed = 100;

function animate() {
  currentStep = (currentStep + 1) % steps;
  currentPos = (-currentStep * spriteWidth) + 'px';
  document.querySelector('.animation').style.backgroundPosition = currentPos + ' top';
}

setInterval(animate, speed);
	</script>

<script>
		$(document).ready(function() {
			App.init();
		});
	</script>
	<script>
      (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
      (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
      m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
      })(window,document,'script','../../../../www.google-analytics.com/analytics.js','ga');
    
      ga('create', 'UA-53034621-1', 'auto');
      ga('send', 'pageview');
    </script>
       


<script>
    $(document).ready(function () {
      $('#login-form').submit(function (e) {
        e.preventDefault()
        start_load()
        if ($(this).find('.alert-danger').length > 0)
          $(this).find('.alert-danger').remove();
        $.ajax({
          url: 'ajax.php?action=login',
          method: 'POST',
          data: $(this).serialize(),
          error: err => {
            console.log(err)
            end_load();

          },
          success: function (resp) {
            if (resp == 1) {
              location.href = 'index_team.php?page=team_home&pages=7';
            } else {
              $('#login-form').prepend('<div class="alert alert-danger">Username, password or company is incorrect.</div>')
              end_load();
            }
          }
        })
      })
    })
  </script>
  
  <?php include 'footer_login.php'; ?> 

