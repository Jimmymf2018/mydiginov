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
	<!-- ================== END BASE JS ================== -->
  <style>
#torqafflogo {
  border-radius: 0%;
  -webkit-transition: -webkit-transform .8s ease-in-out;
          transition:         transform .8s ease-in-out;
}

#torqafflogo:hover {
  -webkit-transform: rotate(360deg);
          transform: rotate(360deg);
}

input[type=button], input[type=submit], input[type=reset] {
  background-color: #04AA6D; 
  border: none;
  color: white; 
  cursor: pointer;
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
  width:50px;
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
        
</style>
</head>
<body class="pace-top bg-white">
	<!-- begin #page-loader -->
	<div id="page-loader" class="fade in"><span class="spinner"></span></div>
	<!-- end #page-loader -->
	
	<!-- begin #page-container -->
	<div id="page-container" class="fade">
	    <!-- begin login -->
        <div class="login login-with-news-feed">
            <!-- begin news-feed -->
            <div class="news-feed">
                <div class="news-image"> 
                      <img  class="hover1" src="asset_login/assets/img/Background_Wall.png" width="906px" height="544px"    data-id="login-cover-image" alt="" />
                     <span style="position:absolute;left:1036px;top:1000px;width:503px;height:8px;margin:20;">Learning & Innovation Center 2023. All Rights Reserved</span> 
                    <!-- id="torqafflogo" 
                     <div class="box">
                    <div class="container">
                      <div class="wrapper"><img class="img-1" src="asset_login/assets/img/Teks_Bunimjo.png" /></div>
                      <img class="img-2" src="asset_login/assets/img/Background_2.png"/ >
                    </div>
                    <div class="container">
                      <div class="wrapper"><img class="img-1" src="asset_login/assets/img/logo.png" /></div>
                      <img class="img-2" src="asset_login/assets/img/Background_2.png"/ >
                    </div>
                  </div>-->
             
                     <!-- <div id="RollOver1">
                <a href="">
                <img class="hover" alt="" src="login_page/images/Background_2.png" >
                <span><img alt="" src="login_page/images/Background_2.png" ></span>
                </a>
                </div>-->
                </div>
               <!-- 
			   <div class="news-caption">
                  <h4 class="caption-title"><img src="asset_login/assets/img/logo.png" width="50" height="30"  /> Korindo</h4>
                    <p>
                        JL. MT Haryono III Jakarta Selatan
                    </p>
                </div>-->
            </div>
            <!-- end news-feed -->
            <!-- begin right-content -->
            <div class="right-content">
                <!-- begin login-header -->
                
                <!-- end login-header -->
                <!-- begin login-content -->
                <div class="login-content">  
                <div class="form-group m-b-15">
                        <img src="asset_login/assets/img/One_Step_Ahead.png" width="380" height="60"/>   </div> 
                <form name="Form1" id="login-form"  method="post" style="background-color:#DADADA;border:1px solid #000"  enctype="multipart/form-data" id="Form1" data-top="transform:;transform:;">     
                        <img src="asset_login/assets/img/logo-login.png" width="320" height="30"/>   
                   <br>  <br>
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
                        <div class="input-container"> 
                          <input class="form-control input-field" type="text" placeholder="Email" name="email" required>
                        </div>
 
                        <div class="input-container"> 
                            <input type="password" class="form-control input-field" name="password" placeholder="Password" required />
                          </div>
                          
                        <div class="login-buttons"> 
                       <input type="submit" id="Button1" class="form-control"  name="" style="background-color:green;color:white;width: 100px; margin: 0 auto;"  style="" value="LOGIN" >
                       
                        </div>
                        <br />
                         
                      <!--  <p class="text-center text-inverse">
                            &copy; ILC All Right Reserved 2020
                        </p>-->
                    </form> <br>
                    <div id="WrapText1">
                            <p style="font-size:12px"><b>BUNIMJO/SGA (Small Group Activity) adalah kegiatan kelompok kecil yang fokus kepada Perubahan dan Inovasi pada proses pekerjaannya. BUNIMJO sebagaibentuk tindakan dari One Step Ahead.Tim BUNIMJO/SGA terdiri dari 5 sampai dengan 8 orang anggota dan difasilitasi oleh seorang fasilitator.</b></p>
                        </div>
                </div>
                <!-- end login-content -->
            </div>
            <!-- end right-container -->
        </div>
        <!-- end login -->
        
        <!-- begin theme-panel -->
        
        <!-- end theme-panel -->
       
	</div>
	<!-- end page container -->
	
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

