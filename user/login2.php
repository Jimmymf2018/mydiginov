<!DOCTYPE html>
<html lang="en">
<?php 
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
include('db_connect.php');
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
header("location:index.php?page=homeless");

?>    <script src = "https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
 
<?php include 'header.php' ?>
<style> 
  </style>

  <style>
   #background-div {
         background-position: center;
         background-size: cover;
         background-image:
         url("assets/img/Icon_02.png");
         display: flex;
         height: 350px;
         width: 520px;
         transition: background 2s linear;
      }
    </style>
 

<body class="hold-transition login-page bg-olive">  
        <h1>Bunimjo Innovation</h1> 
        <div id = "background-div"></div>
     
        <div id="slider">
    
   </div>
    <div class="form-box">
 <!-- <div class="login-logo">
    <a href="#" class="text-lowercase"><b><?php echo $_SESSION['system']['name'] ?></b></a>
  </div>-->
  <!-- /.login-logo -->
  <div class="card border-0"><div class="login-logo">
    <!-- <a href="#" class="text-olive"><b><?php echo $_SESSION['system']['name'] ?></b></a></div>-->
    <img src="logo_korindo.png" alt="..." width="50%">
    <div class="card-body login-card-body ">
      <form action="" id="login-form">
       
        <div class="input-group mb-3">
           <select class="form-control" name="company_id" id="company_id" required placeholder="Company">
              	<option>Company</option>
              	<?php 
              	$teams = $conn->query("SELECT * FROM company");
              	while($row= $teams->fetch_assoc()):
              	?>
              	<option   class="teams<?php echo $row['company_id'] ?>"  role="<?php echo $row['company_id']; ?>" value="<?php echo $row['company_id'] ?>" <?php echo isset($company_id) && in_array($row['company_id'],explode(',',$company_id)) ? "selected" : '' ?>><?php echo ucwords($row['company_sub_name']) ?></option>
              	<?php endwhile; ?>
              </select>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3">
          <input type="email" class="form-control" name="email" required placeholder="Email">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control" name="password" required placeholder="Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
           <!--<div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" id="remember">
              <label for="remember">
                Remember Me
              </label>
            </div>
          </div>
          <! -- /.col -->
          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
          </div>
          <!-- /.col -->
        </div>
      </form>
    </div>
    <!-- /.login-card-body -->
  </div>
</div> 
<!-- /.login-box -->
 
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
          location.href ='index.php?page=home'; 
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
<script>
      let allImages = [
         "assets/img/Icon_03.png",
         "assets/img/Icon_02.png",
         "assets/img/Icon_01.png",
      ]
      const imageDiv = document.getElementById("background-div");
      setInterval(FadeImage, 3000);
      let current = 0;
      function FadeImage() {
         current++;
         if (current >= allImages.length) current = 0;
         imageDiv.style.backgroundImage = `url(${allImages[current]})`;
      }
   </script>

<?php include 'footer.php' ?>

</body>
</html>
