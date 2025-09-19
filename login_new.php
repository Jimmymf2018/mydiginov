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
<?php // include 'header.php' ?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">

	<!-- ================== BEGIN BASE CSS STYLE ================== -->
	<link rel="shortcut icon" href="assets/img/logo.ico">
    <link href="http://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <link href="asset_login/assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="asset_login/assets/plugins/jquery-ui/themes/base/minified/jquery-ui.min.css" rel="stylesheet" />
    <link href="asset_login/assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <link href="asset_login/assets/css/animate.min.css" rel="stylesheet" />
    <link href="asset_login/assets/plugins/font-awesome/css/font-awesome.min.css" rel="stylesheet" />
    <link href="asset_login/assets/css/style_nyunyu.min.css" rel="stylesheet" />
    <link href="asset_login/assets/css/style-responsive_nyunyu.min.css" rel="stylesheet" />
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
    </script>

<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
<style>
body, html {
  font-family: Arial, Helvetica, sans-serif;
}

* {
  box-sizing: border-box;
}

.bg-img {
  /* The image used */
  background-image: url("assets/img/backwall2.png");

  min-height:680px;
  min-width: 200px;

  /* Center and scale the image nicely */
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
  position: relative;
  top:150px;
}

/* Add styles to the form container */
.container {
  position: absolute;
  top:150px;
  right: 0;
  margin: 20px;
  max-width: 480px;
  height: 450px;
  padding: 16px;
  background-color: white;
}

.container1 {
  position: absolute;
  top:600px;
  right: 100px;
  margin: 20px;
  max-width: 400px;
  height: 400px;
  padding: 16px; 
}


.container2 {
  position: absolute;
  top:40px;
  right: 10px;
  margin: 20px;
  max-width: 500px;
  height: 100px;
  padding: 16px; 
}

/* Full-width input fields */
input[type=text], input[type=password] {
  width: 100%;
  padding: 15px;
  margin: 5px 0 22px 0;
  border: none;
  background: #f1f1f1;
}

input[type=text]:focus, input[type=password]:focus {
  background-color: #ddd;
  outline: none;
}

/* Set a style for the submit button */
.btn {
  background-color: #04AA6D;
  color: white;
  padding: 16px 20px;
  border: none;
  cursor: pointer;
  width: 100%;
  opacity: 0.9;
}

.btn:hover {
  opacity: 1;
}
</style>

<style> 
.input-container { 
  display: flex;
  width: 100%;
  margin-bottom: 15px;
}

.icon {
  padding: 10px;
  background: #505050;
  color: white;
  min-width: 50px;
  text-align: center;
}

.input-field {
  width: 100%;
  padding: 10px;
  outline: none;
}

.input-field:focus {
  border: 2px solid #505050;
}

/* Set a style for the submit button */
.btn {
  background-color: #505050;
  color: white;
  padding: 15px 20px;
  border: none;
  cursor: pointer;
  width: 100%;
  opacity: 0.9;
}

.btn:hover {
  opacity: 1;
}
 
.input-field {
            width: 100%;
            padding: 15px; 
        }
        
 @media screen and (max-width: 768px) {
  

.bg-img {
  /* The image used */
  background-image: url("asset_login/assets/img/Background_Wall.png");

  min-height: 200px;
  min-width: 200px;

  /* Center and scale the image nicely */
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
  position: relative;
}

/* Add styles to the form container */
.container {
  position: absolute;
  top:150px;
  right: 0;
  margin: 20px;
  max-width: 480px;
  height: 450px;
  padding: 16px;
  background-color: white;
}

.container1 {
  position: absolute;
  top:600px;
  right: 100px;
  margin: 20px;
  max-width: 400px;
  height: 400px;
  padding: 16px; 
}


.container2 {
  position: absolute;
  top:40px;
  right: 10px;
  margin: 20px;
  max-width: 500px;
  height: 100px;
  padding: 16px; 
}

/* Full-width input fields */
input[type=text], input[type=password] {
  width: 100%;
  padding: 15px;
  margin: 5px 0 22px 0;
  border: none;
  background: #f1f1f1;
}

input[type=text]:focus, input[type=password]:focus {
  background-color: #ddd;
  outline: none;
}

/* Set a style for the submit button */
.btn {
  background-color: #04AA6D;
  color: white;
  padding: 16px 20px;
  border: none;
  cursor: pointer;
  width: 100%;
  opacity: 0.9;
}

.btn:hover {
  opacity: 1;
}
 }
 
@media screen and (max-width: 1024px) { 

.bg-img {
  /* The image used */
  background-image: url("asset_login/assets/img/Background_Wall.png");

  min-height: 450px;
  min-width: 450px;

  /* Center and scale the image nicely */
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
  position: relative;
}

/* Add styles to the form container */
.container {
  position: absolute;
  top:150px;
  right:10px;
  margin: 20px;
  max-width: 580px;
  height: 430px;
  padding: 16px;
  background-color: white;
}

.container1 {
  position: absolute;
  top:580px;
  right: 70px;
  margin: 20px;
  width: 800px;
  height: 400px;
  padding: 16px; 
}


.container2 {
  position: absolute;
  top:40px;
  right: 0;
  margin: 20px;
  max-width: 500px;
  height: 100px;
  padding: 16px; 
  background-repeat: no-repeat;
  background-size: cover; 
}

/* Full-width input fields */
input[type=text], input[type=password] {
  width: 100%;
  padding: 15px;
  margin: 5px 0 22px 0;
  border: none;
  background: #f1f1f1;
}

input[type=text]:focus, input[type=password]:focus {
  background-color: #ddd;
  outline: none;
}

/* Set a style for the submit button */
.btn {
  background-color: #04AA6D;
  color: white;
  padding: 16px 20px;
  border: none;
  cursor: pointer;
  width: 100%;
  opacity: 0.9;
}

.btn:hover {
  opacity: 1;
}
}
</style>
</head>
<body  class="pace-top bg-white">
 
<div class="bg-img">
<div class="right-content">
<div class="login-content">  
<div class="form-group m-b-15">
<img class="container2" src="asset_login/assets/img/One_Step_Ahead.png" width="380" height="60"/>   </div> 
              
  <form name="Form1" id="login-form"  method="post" style="background-color:#DADADA;border:1px solid #000"  enctype="multipart/form-data" id="Form1" data-top="transform:;transform:;" class="container">
  <br>
  <img src="asset_login/assets/img/logo-login.png" width="280" height="30"/>   
    </br>
  <div class="input-container"> 
    <select name="company_id" class="form-control"  id="company_id" placeholder="Company"  required />
    <option>Company</option>
    <?php
    $teams = $conn->query("SELECT * FROM company");
    while ($row = $teams->fetch_assoc()):
        ?>
        <option class="teams<?php echo $row['company_id'] ?>" role="<?php echo $row['company_id']; ?>"
        value="<?php echo $row['company_id'] ?>" <?php echo isset($company_id) && in_array($row['company_id'], explode(',', $company_id)) ? "selected" : '' ?>>
        <?php echo ucwords($row['company_sub_name']) ?>
        </option>
    <?php endwhile; ?>
    </select>
</div>                 

    <label for="email"><b>Email</b></label>
    <input type="text" placeholder="Enter Email" name="email" required>

    <label for="psw"><b>Password</b></label>
    <input type="password" placeholder="Enter Password" name="password" required>

    <button type="submit" class="btn">Login</button>
    
                    
  </form>
</div>

<br><div id="WrapText1" class="container1">
    <p style="background-color:transparent;font-size:12px"><b>BUNIMJO/SGA (Small Group Activity) adalah kegiatan kelompok kecil yang fokus kepada Perubahan dan Inovasi pada proses pekerjaannya. BUNIMJO sebagaibentuk tindakan dari One Step Ahead.Tim BUNIMJO/SGA terdiri dari 5 sampai dengan 8 orang anggota dan difasilitasi oleh seorang fasilitator.</b></p>
</div>
</div>
</div>
</div>

 
	<!-- ================== BEGIN BASE JS ================== -->
	<script src="asset_login/assets/plugins/jquery/jquery-1.9.1.min.js"></script>
	<script src="asset_login/assets/plugins/jquery/jquery-migrate-1.1.0.min.js"></script>
	<script src="asset_login/assets/plugins/jquery-ui/ui/minified/jquery-ui.min.js"></script>
	<script src="asset_login/assets/plugins/bootstrap/js/bootstrap.min.js"></script>
	<!--[if lt IE 9]>
		<script src="assets/crossbrowserjs/html5shiv.js"></script>
		<script src="assets/crossbrowserjs/respond.min.js"></script>
		<script src="assets/crossbrowserjs/excanvas.min.js"></script>
	<![endif]-->
	<script src="asset_login/assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
	<script src="asset_login/assets/plugins/jquery-cookie/jquery.cookie.js"></script>
	<!-- ================== END BASE JS ================== -->
	
	<!-- ================== BEGIN PAGE LEVEL JS ================== -->
	<script src="asset_login/assets/js/apps.min.js"></script>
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
              location.href = 'index_team.php?page=team_list&pages=7';
            } else {
              $('#login-form').prepend('<div class="alert alert-danger">Username, password or company is incorrect.</div>')
              end_load();
            }
          }
        })
      })
    })
  </script>
  
  <?php include 'footer_login.php' ?>
</body>

<!-- Mirrored from seantheme.com/color-admin-v1.9/admin/html/login_v3.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 06 Nov 2015 11:56:36 GMT -->
</html>
