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
if (isset($_SESSION['login_id']) || (isset($_COOKIE['login_id'])) ){
  header("location:index.php");
}
else
{
  $msg="";
if(isset($_POST['submit'])){ //for submission of form
	$email=mysqli_real_escape_string($conn,$_POST['email']);//prevent sql injection
	$password=mysqli_real_escape_string($conn,$_POST['password']);
	$company_id=mysqli_real_escape_string($conn,$_POST['company_id']);
		$query=mysqli_query($conn,"select * from users where email='".$email."' and password='".md5($password)."' and company_id='".$company_id."'");//for running sql query
				if(mysqli_affected_rows($conn)>0){ 
					$row=mysqli_fetch_array($query);//fetch data from admin table
					//if(password_verify($password,md5($row['password']))){
						if(!empty($_POST["remember"]))
						{
							//time setting for cookie
						//	setcookie ("login_id",$row['id'],time()+ (10 * 365 * 24 * 60 * 60));
							setcookie ("email",$row['email'],time()+ (10 * 365 * 24 * 60 * 60));
							setcookie ("company_id",$row['company_id'],time()+ (10 * 365 * 24 * 60 * 60));
							setcookie ("password",$row['password'],time()+ (10 * 365 * 24 * 60 * 60));
						}
						$_SESSION['login_id']=$row['id'];
						header("location:index_team.php?page=team_list&pages=7");//for redirection
/*
					}
					else
          { 
							$msg= "<div class='alert alert-danger'>wrong password.</div>";//status msg 
					}*/
					
				}
				else{
					$msg= "<div class='alert alert-danger'>wrong email</div>";
				 
				}
					
			
		}	
}
?>
<?php include 'header.php' ?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>PHP Remember me in login form using cookie and session.</title>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
	<!--bootstrap library-->
<link href="css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<!--custom css-->
<link href='https://maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css' rel='stylesheet' type='text/css'>


</head>
<body>
    <div id="login">
        <h3 class="text-center text-white pt-5">Login form</h3>
        <div class="container">
            <div id="login-row" class="row justify-content-center align-items-center">
                <div id="login-column" class="col-md-6">
                    <div id="login-box" class="col-md-12">
					<!-- login form-->
                        <form id="login-form" class="form" action="" method="post">
                            <h3 class="text-center text-info">Login</h3>
							<?php echo $msg; ?>
                            <div class="form-group">
                                <label for="email" class="text-info" >Company:</label><br>
              <select name="company_id" class="input-field"  id="company_id" placeholder="Company"  required />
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
                                    </select>  </div>
                            <div class="form-group">
                                <label for="email" class="text-info" >email:</label><br>
                                <input type="text" name="email" id="email"  class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="password" class="text-info">Password:</label><br>
                                <input type="password" name="password" id="password"  class="form-control">
                            </div>
							
                            <div class="form-group">
								<label for="remember" class="text-info"><span>Remember me</span> </label><span><input name="remember" type="checkbox"> </span><br>
                                <input type="submit" name="submit" class="btn btn-info btn-md" value="LOGIN">
                            </div>
							<div id="register-link" class="text-right">
                                <a href="#" class="text-info">Register here</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
	<!--bootstrap library-->
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
	<!--jquery library-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>




</body>
</html>