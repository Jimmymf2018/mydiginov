<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body, html {
  height: 100%;
  font-family: Arial, Helvetica, sans-serif;
}

* {
  box-sizing: border-box;
}

.bg-img {
  /* The image used */
  background-image: url("assets/img/backwall2.jpg");

  min-height: 500px; 
  /* Center and scale the image nicely */
  background-position: left;
  background-repeat: no-repeat;
  background-size: cover;
  position:  relative;
}

/* Add styles to the form container */
.container {
  position: absolute;
  right: 0;
  margin: 20px;
  max-width: 600px;
  padding: 16px;
  background-color: white;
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


.myScrollableDiv {
   position: fixed;
   top: 10px; /* same height as navbar */
   left: 0;
   right: 0;
   bottom: 0;
   overflow-y: scroll;  
}
</style>
</head>
<body  class="pace-top bg-white myScrollableDiv">

<h2> <img src="assets/img/txtBunimjo.png" width="320" height="60"/> </h2>
	<div id="page-container" class="fade">
<div class="bg-img">
                <div class="login-content">  
  <form action="/action_page.php" class="container">
  <div class="form-group m-b-15">
                        <img src="asset_login/assets/img/One Step Ahead.png" width="320" height="60"/>   </div>
    <h1>Login</h1>

    <label for="email"><b>Email</b></label>
    <input type="text" placeholder="Enter Email" name="email" required>

    <label for="psw"><b>Password</b></label>
    <input type="password" placeholder="Enter Password" name="psw" required>

    <button type="submit" class="btn">Login</button>
   <div id="WrapText1">
    <p>BUNIMJO/SGA (Small Group Activity) adalah kegiatan kelompok kecil yang fokus kepada Perubahan dan Inovasi pada proses pekerjaannya. BUNIMJO sebagaibentuk tindakan dari One Step Ahead.Tim BUNIMJO/SGA terdiri dari 5 sampai dengan 8 orang anggota dan difasilitasi oleh seorang fasilitator.<p>

    </form> </div>
</div>
</div>
</div>

<p> </p>

</body>
</html>
