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
<title>www.korindo.co.id</title>
  <meta name="generator" content="https://www.korindo.co.id">
</head>
<body><span
    style="position:absolute;left:881px;top:900px;margin:20;border-width:0;z-index:250;color:grey" width="88"
    height="31">Learning & Innovation Center 2023. All Rights Reserved</span> 
    <div id="WrapText1" style="position:absolute;left:1490px;top:556px;width:438px;height:142px;z-index:11;overflow:hidden;">
<div class="WrapText1" style="left:4px;top:4px;width:430px;"><span>BUNIMJO/SGA (Small Group Activity) adalah kegiatan </span></div>
<div class="WrapText1" style="left:4px;top:25px;width:430px;"><span>kelompok kecil yang fokus kepada Perubahan dan Inovasi </span></div>
<div class="WrapText1" style="left:4px;top:46px;width:430px;"><span>pada proses pekerjaannya. BUNIMJO sebagai bentuk </span></div>
<div class="WrapText1" style="left:4px;top:67px;width:430px;"><span>tindakan dari One Step Ahead.Tim BUNIMJO/SGA  terdiri </span></div>
<div class="WrapText1" style="left:4px;top:88px;width:430px;"><span>dari 5 sampai dengan 8 orang anggota dan difasilitasi oleh </span></div>
<div class="WrapText1" style="left:4px;top:109px;width:132px;"><span>seorang fasilitator. </span></div>
</div>
<div id="RollOver2" style="position:absolute;left:54px;top:164px;width:1313px;height:713px;overflow:hidden;z-index:12" data-top="transform:;transform:;opacity:1.0;opacity:1.0;filter:blur(0px);filter:blur(0px);">
<a href="">
<img class="hover" alt="" src="login_page/images/Background_2.png" width="1313" height="713">
<span><img alt="" src="login_page/images/Background_2.png" width="1313" height="713"></span>
</a>
</div>
 <div id="RollOver1" style="position:absolute;left:236px;top:48px;width:676px;height:204px;overflow:hidden;z-index:14" data-top="transform:;transform:;">
<a href=""> 
<img class="hover" alt="" src="login_page/images/Teks_Bunimjo.png" width="676" height="204">
<span><img alt="" src="login_page/images/Teks_Bunimjo.png" width="676" height="204"></span>
</a>
</div>
<div id="RollOver3" style="position:absolute;left:1488px;top:58px;width:411px;height:92px;overflow:hidden;z-index:15" data-top="transform:;transform:;">
<a href="">
<img class="hover" alt="" src="login_page/images/One_Step_Ahead.png" width="411" height="92">
<span><img alt="" src="login_page/images/One_Step_Ahead.png" width="411" height="92"></span>
</a>
</div> 
<div id="wb_Form1" style="position:absolute;left:1497px;top:164px;width:424px;height:375px;z-index:16;">
<form name="Form1" method="post" action="mailto:yourname@yourdomain.com" enctype="multipart/form-data" id="Form1" data-top="transform:;transform:;">
<input type="text" id="Editbox2" style="position:absolute;left:145px;top:168px;width:251px;height:31px;z-index:0;" name="Editbox2" value="" spellcheck="false">
<select class="form-control" name="company_id" id="company_id" required placeholder="Company" style="position:absolute;left:145px;top:95px;width:261px;height:40px;z-index:1;">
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

                <input type="text" id="Editbox1" style="position:absolute;left:145px;top:216px;width:251px;height:27px;z-index:2;" name="Editbox1" value="" spellcheck="false">
<input type="submit" id="Button1" name="" value="LOGIN" style="position:absolute;left:42px;top:300px;width:353px;height:46px;z-index:3;">
<label for="" id="Label1" style="position:absolute;left:20px;top:128px;width:83px;height:19px;line-height:19px;z-index:4;">Company</label>
<label for="" id="Label2" style="position:absolute;left:20px;top:175px;width:69px;height:19px;line-height:19px;z-index:5;">Email</label>
<label for="" id="Label3" style="position:absolute;left:20px;top:219px;width:80px;height:19px;line-height:19px;z-index:6;">Password</label>
<label for="" id="Label4" style="position:absolute;left:125px;top:128px;width:11px;height:16px;line-height:16px;z-index:7;">:</label>
<label for="" id="Label5" style="position:absolute;left:125px;top:179px;width:11px;height:16px;line-height:16px;z-index:8;">:</label>
<label for="" id="Label6" style="position:absolute;left:125px;top:221px;width:11px;height:16px;line-height:16px;z-index:9;">:</label>
<div id="RollOver4" style="position:absolute;left:48px;top:36px;width:329px;height:31px;overflow:hidden;z-index:7">
<a href="">
<img class="hover" alt="" src="login_page/images/logo_login1.png" width="329" height="31">
<span><img alt="" src="login_page/images/logo_login1.png" width="329" height="31"></span>
</a>
</div>
<label for="" id="Label4" style="position:absolute;left:125px;top:102px;width:11px;height:16px;line-height:16px;z-index:8;">:</label>
<label for="" id="Label5" style="position:absolute;left:125px;top:153px;width:11px;height:16px;line-height:16px;z-index:9;">:</label>
<label for="" id="Label6" style="position:absolute;left:125px;top:195px;width:11px;height:16px;line-height:16px;z-index:10;">:</label>
</form>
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
  </script>
<link href="login_page/login_page.css" rel="stylesheet">
<link href="./login_page/index.css" rel="stylesheet">
<script src="login_page/jquery-3.6.0.min.js"></script>
<script src="login_page/skrollr.min.js"></script>
<script src="login_page/wwb17.min.js"></script>
<script src="login_page/index.js"></script>
  <?php include 'footer_login.php' ?>
</body>
</html>