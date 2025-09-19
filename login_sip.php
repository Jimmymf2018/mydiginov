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
  header("location:index.php?page=homeless");
?>
<?php include 'header.php' ?>
<!doctype html>
<html>

<head>

  <meta charset="utf-8">
  <title>www.korindo.co.id</title>
  <meta name="generator" content="https://www.korindo.co.id">
</head>

<body class="hold-transition login-page bg-white"> <span
    style="position:absolute;left:941px;top:900px;margin:20;border-width:0;z-index:250;color:grey" width="88"
    height="31">Learning & Innovation Center 2023. All Rights Reserved</span>
  <div id="RollOver2" style="position:absolute;left:1580px;top:710px;width:142px;height:45px;overflow:hidden;z-index:1">
    <a href="">
      <img alt="" src="test2/images/output1.png" width="120" height="25">
      <span style="left:70px;width:150px;height:35px;">
      </span>
    </a>
  </div>

  <div id="wb_Login1" style="position:absolute;left:1450px;top:280px;width:360px;height:567px;z-index:2;">

    <div class="form-box" style="width:400px;height:407px">
      <div class="card border-0">
        <div class="login-logo" style="width:400px;height:407px">
          <br>
          <img src="assets/img/Logo_login.png" alt="..." width="80%">
          <div class="card-body login-card-body" style="width:400px;height:357px">
            <form action="" id="login-form">
              <div class="input-group mb-2">

              </div>
              <div class="input-group mb-4">
                <select class="form-control" name="company_id" id="company_id" required placeholder="Company">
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
                <div class="input-group-append">
                  <div class="input-group-text">
                    <span class="fas fa-lock"></span>
                  </div>
                </div>
              </div>

              <div class="input-group mb-4">
                <input type="email" class="form-control" name="email" required placeholder="Email">
                <div class="input-group-append">
                  <div class="input-group-text">
                    <span class="fas fa-envelope"></span>
                  </div>
                </div>
              </div>
              <div class="input-group mb-4">
                <input type="password" class="form-control" name="password" required placeholder="Password">
                <div class="input-group-append">
                  <div class="input-group-text">
                    <span class="fas fa-lock"></span>
                  </div>
                </div>
              </div>
              <div class="input-group mb-4">
                <div class="row">
                  <center>
                    <button type="submit" class="btn btn-success btn-block center">Sign In</button>
                  </center>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>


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
              location.href = 'index_mng.php?page=team_list&pages=7';
            } else {
              $('#login-form').prepend('<div class="alert alert-danger">Username, password or company is incorrect.</div>')
              end_load();
            }
          }
        })
      })
    })
  </script><!--
<div id="wb_Image0" style="position:absolute;left:933px;top:52px;width:1920px;height:800px;z-index:3;">
<img src="test2/images/Background.png" id="Image0" alt="" width="1920" height="800"></div>-->
  <div id="wb_Image1" style="position:absolute;left:1550px;top:32px;width:201px;height:42px;z-index:3;">
    <img src="test2/images/One_Step_Ahead.png" id="Image1" alt="" width="401" height="41">
  </div>
  <div id="wb_Image2" style="position:absolute;left:33px;top:29px;width:814px;height:113px;z-index:4;">
    <img src="test2/images/Teks_Bunimjo.png" id="Image2" alt="" width="704" height="88">
  </div>
  <div id="wb_Image3" style="position:absolute;left:150px;top:162px;width:1280px;height:780px;z-index:5;">
    <img src="test2/images/Background_2.png" id="Image3" alt="" width="926" height="600">
  </div>
  <link href="test2/Untitled1.css" rel="stylesheet">
  <link href="test2/index.css" rel="stylesheet">
  <script src="test2/jquery-3.6.0.min.js" async></script>
  <script src="test2/wwb17.min.js" async></script>
  <script src="test2/index.js" async></script>
  <?php include 'footer_login.php' ?>
</body>

</html>