<?php
session_start();
include('db_connect.php');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); 
  ob_start();
  // if(!isset($_SESSION['system'])){

    $system = $conn->query("SELECT * FROM system_settings")->fetch_array();
    foreach($system as $k => $v){
      $_SESSION['system'][$k] = $v;
    }
  // }
  ob_end_flush();
?>
<?php 
if(isset($_SESSION['login_id']))
header("location:index2.php?page=homeless");  
?>
<?php include 'header.php' ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>www.korindo.co.id</title>
<meta name="generator" content="https://www.korindo.co.id">
</head>
<body  class="hold-transition login-page bg-olive">
<a href="https://www.korindo.co.id" target="_blank"><span style="position:absolute;left:641px;top:627px;margin: 0;border-width:0;z-index:250;color:grey" width="88" height="31">Learning & Innovation Center 2023. All Rights Reserved</span></a>
<div id="RollOver2" style="position:absolute;left:1010px;top:520px;width:262px;height:85px;overflow:hidden;z-index:1">
      <a href="">
         <img class="hover" alt="" src="test2/images/Icon_02.png" width="150" height="35"> 
         <span style="left:70px;width:171px;height:42px;"><img alt="" src="test2/images/Icon_02.png" width="150" height="35"></span>
      </a>
</div>

<div id="wb_Login1" style="position:absolute;left:1010px;top:200px;width:360px;height:167px;z-index:2;">

<div class="form-box">
  <div class="card border-0">
    <div class="login-logo">
    <img src="logo_korindo.png" alt="..." width="50%">
    <div class="card-body login-card-body ">
      <form action="" id="login-form"> 
        <div class="input-group">
           <select class="form-control" name="company_id" id="company_id" required placeholder="Company">
              	<option>Company</option>
              	<?php 
              	$teams = $conn->query("SELECT * FROM company");
              	while($row= $teams->fetch_assoc()):
              	?>
              	<option class="teams<?php echo $row['company_id'] ?>"  role="<?php echo $row['company_id']; ?>" value="<?php echo $row['company_id'] ?>" <?php echo isset($company_id) && in_array($row['company_id'],explode(',',$company_id)) ? "selected" : '' ?>><?php echo ucwords($row['company_sub_name']) ?></option>
              	<?php endwhile; ?>
              </select>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>

        <div class="input-group">
          <input type="email" class="form-control" name="email" required placeholder="Email">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        <div class="input-group">
          <input type="password" class="form-control" name="password" required placeholder="Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row"> 
            <button type="submit" class="btn btn-success btn-block">Sign In</button>
          </div> 
      </form>
    </div> 
    </div> 
  </div>
  </div>
  </div>
  

<script>
  $(document).ready(function(){
    $('#login-form').submit(function(e){
    e.preventDefault()
    start_load()
    if($(this).find('.alert-danger').length > 0 )
      $(this).find('.alert-danger').remove();
    $.ajax({
      url:'ajax.php?action=login',
      method:'POST',
      data:$(this).serialize(),
      error:err=>{
        console.log(err)
        end_load();

      },
      success:function(resp){
        if(resp == 1){
          location.href ='index.php?page=home&pages=1'; 
        }else
        { 
          $('#login-form').prepend('<div class="alert alert-danger">Username, password or company is incorrect.</div>')
          end_load();
        }
      }
    })
  })
  })
</script>
<div id="wb_Image1" style="position:absolute;left:933px;top:52px;width:401px;height:42px;z-index:3;">
<img src="test2/images/Icon_04.png" id="Image1" alt="" width="401" height="41"></div>
<div id="wb_Image2" style="position:absolute;left:33px;top:19px;width:724px;height:63px;z-index:4;">
<img src="test2/images/Icon_03.png" id="Image2" alt="" width="664" height="58"></div>
<div id="wb_Image3" style="position:absolute;left:50px;top:132px;width:886px;height:504px;z-index:5;">
<img src="test2/images/Icon_01.png" id="Image3" alt="" width="826" height="1002"></div>
<link href="test2/Untitled1.css" rel="stylesheet">
<link href="test2/index.css" rel="stylesheet">
<script src="test2/jquery-3.6.0.min.js" async></script>
<script src="test2/wwb17.min.js" async></script>
<script src="test2/index.js" async></script> 
</body>
</html>