<?php 
include('db_connect.php');
$pages=99;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>RESET PASSWORD.</title>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
	<!--bootstrap library-->
<link href="css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<!--custom css-->
<link href='https://maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css' rel='stylesheet' type='text/css'>


<?php include 'header.php' ?>

<style>
html, body {
  margin-top: 10px;
  margin-bottom: 100px;
  margin-right: 30px;
  margin-left: 50px;
  height: 100%; } 
section { 
  display: block;
  background-color: white;
}  
section {
    display: block; 
    padding: 5px; 
} 


@media screen and (max-width: 320px) {
  body {
  margin-top: 10px;
  margin-bottom: 10px;
  margin-right: 10px;
  margin-left: 10px;
  height: 100%; } 
}
 @media screen and (max-width: 480px) {
  body {
  margin-top: 10px;
  margin-bottom: 10px;
  margin-right: 10px;
  margin-left: 10px;
  height: 100%; } 
}

 @media screen and (max-width: 600px) {
  body {
  margin-top: 10px;
  margin-bottom: 10px;
  margin-right: 10px;
  margin-left: 1%0px;
  height: 80%; } 
}

 @media screen and (max-width: 768px) {
  body {
  margin-top: 10px;
  margin-bottom: 10px;
  margin-right: 10px;
  margin-left: 10px;
  height: 100%; } 
}
 @media screen and (max-width: 900px) {
  body {
  margin-top: 10px;
  margin-bottom: 10px;
  margin-right: 10px;
  margin-left: 10px;
  height: 100%; } 
}

 @media screen and (max-width: 1024px) {
  body {
  margin-top: 10px;
  margin-bottom: 10px;
  margin-right: 10px;
  margin-left: 10px;
  height: 100%; } 
}  

 @media screen and (max-width: 1200px) {
  body {
  margin-top: 5px;
  margin-bottom: 5px;
  margin-right: 5px;
  margin-left: 5px;
  height: 100%; } 
}
/*=====*/
 
</style>
</head> 
<body class="hold-transition login-page">
	<?php  include 'navbar_out.php'; ?>
<div class="login-box">
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Forgot Password </p>
			
      <?php 
      $employee_id=$_GET['employee_id'];
      $email=$_GET['email']; 
      $qry = $conn->query("SELECT *  FROM users where employee_id='$employee_id' and email='$email'");
                  
      while($row= $qry->fetch_assoc()): ?>
<span id="sucessMessage"> </span>
     <form action="forgot_password_email.php"  style="width:37%" enctype="multipart/form-data"  method="post" >
      <!-- <form id="form" action="" method="POST" id="manage-team"  enctype="multipart/form-data" onsubmit="sendEnquiryform();" >  -->
		<div class="form-row"> 
			 <div class="col-md-8 mb-3">
				<div class="form-group">
				  <label for="nama_dept">NIK:</label>
					<input type="text" class="form-control"  id="nik"   name="nik" required value="<?php echo $row['employee_id'];?>" disabled>
				</div>
			 </div> 
       <div class="col-md-8 mb-3">
				<div class="form-group">
				  <label for="nama_dept">Name:</label>
					<input type="text" class="form-control"  id="name"   name="name" required  value="<?php echo $row['username'];?>" disabled>
				</div>
			 </div> 
		  <div class="col-md-8 mb-3">
        <div class="form-group">
            <label>Password:</label> 
              <div class="input-group">
              <!-- <input type="date" class="datepicker form-control" id="tgl_lahir" name="tgl_lahir" placeholder="mm/dd/yyyy" required oninvalid="this.setCustomValidity('Tanggal Lahir tidak boleh kosong')" oninput="setCustomValidity('')"> -->  
                <input type="password" class="form-control"  id="password"   name="password" placeholder="Email" value="<?php echo $row['password'];?>" required disabled>
              </div> 
          </div>
		  </div>	
      <div class="col-md-8 mb-3">
        <div class="form-group">
            <label>New Password:</label> 
              <div class="input-group">
              <!-- <input type="date" class="datepicker form-control" id="tgl_lahir" name="tgl_lahir" placeholder="mm/dd/yyyy" required oninvalid="this.setCustomValidity('Tanggal Lahir tidak boleh kosong')" oninput="setCustomValidity('')"> -->  
                <input type="password" class="form-control"  id="new_password"   name="new_password" placeholder="New password" value="" required>
              </div> 
          </div>
		  </div>	
		</div> 	    <?php  endwhile; ?>
        <div>
		<button class="btn  btn-outline-success border-success"  onclick="bootbox.confirm();" type="submit"  name="btn">Update</button> 
                                                 <a href="./login.php" class="btn btn-outline-primary border-primary">Back</a>
            <!--<input type="submit" name="submit" class="btn btn-outline-success border-success"  value="Kirim">
           <button class="btn btn-primary" type="submit" id="send" name="btn" onClick="forgotPassword()">Kirim</button> 
            <button class="btn btn-warning" > <a href="./login.php">Kembali</button></a>  -->
    </div> 
</form>
  </div> 
</div>  


<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/5.5.2/bootbox.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/5.5.2/bootbox.js"></script>
	<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<!-- Bootstrap 4 --> 
<script type="text/javascript"> 
/*function forgotPassword(){
  var nik = document.getElementById("nik").value;
  var email = document.getElementById("email").value;
  var postData = [nik,email];
    $.ajax({
		type: "POST",
		url: "forgot_password_email.php",
		data: JSON.stringify(postData),
		dataType:"json",
		success: function(res, textStatus, jqXHR){
         swal("Forgot Password",res.responseText,"warning");
		},
		error: function (res, res2,res3) {
			swal("Error",res.responseText,"error");
		}
	});	
}*/
</script>  
</body>
</html>