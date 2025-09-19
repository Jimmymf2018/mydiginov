<!DOCTYPE html>
<html>
<head>
	<title>Animated Login Form</title>
	<meta name="viewport" content="width=device-width, initial-scale=1"> 
	<link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
	<script src="https://kit.fontawesome.com/a81368914c.js"></script>
     
<link href="assets/dist/css/bootstrap@5.0.2.min.css" rel="stylesheet">
<link href="assets/dist/css/select2.4.0.3.min.css" rel="stylesheet" />
<link href="assets/dist/css/bootstrap-icons.1.10.5.css" rel="stylesheet" /> 
<script src="assets/dist/js/bootstrap@5.0.2.bundle.min.js"></script>
<script src="assets/dist/js/jquery.min.3.3.1.js"></script>  
<script src="assets/dist/js/jquery.dataTables.js"></script>
<script src="assets/dist/js/jquery-1.11.3.min.js"></script> 
<script src="assets/dist/js/jquery-3.5.1.slim.min.js"></script>
<script src="assets/dist/js/jquery.3.2.1.min.js"></script>
<script src="assets/dist/js/jquery.2.1.1.min.js"></script> 
<script src="assets/dist/js/jquery-3.6.0.min.js"></script>
<script src="assets/dist/js/bootstrap.bundle.5.3.0.min.js"></script>
<script src="assets/dist/js/select2.4.1.0-rc.0.min.js"></script>
<script src="assets/dist/js/jquery.3.4.1.min.js"></script>   
    <style>
#pageContent {
    background : url('assets/img/Background_Edit_1.svg') no-repeat;
    background-size : cover;
    background-position: center;
    height:100vh;
    width:100%;
  }
  input {
    height:64px;
    outline : none;
    padding-left:32px;
  }
  .inlineLogo {
    position : absolute;
    line-height:64px;
  }
  .text-accent {
    color:#ea3f2d
  }
  .bg-accent {
    background-color:#ea3f2d
  }
  #submitBtn {
    margin-top:64px;
    margin-bottom: 32px;
    border-top : 1px dashed #eaeaea;
  }
  #submitBtn button {
    margin-top:-28px;
    /* Permalink - use to edit and share this gradient: https://colorzilla.com/gradient-editor/#f7644a+0,e73827+100 */
    background: rgb(247,100,74); /* Old browsers */
    background: -moz-linear-gradient(-45deg,  rgba(247,100,74,1) 0%, rgba(231,56,39,1) 100%); /* FF3.6-15 */
    background: -webkit-linear-gradient(-45deg,  rgba(247,100,74,1) 0%,rgba(231,56,39,1) 100%); /* Chrome10-25,Safari5.1-6 */
    background: linear-gradient(135deg,  rgba(247,100,74,1) 0%,rgba(231,56,39,1) 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
    filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#f7644a', endColorstr='#e73827',GradientType=1 ); /* IE6-9 fallback on horizontal gradient */
    color:#fff;
  }
  .maxWidth320 {
    max-width:320px;
    margin: 0 auto;
  }
    </style>
    <script>
         const inputs = document.querySelectorAll(".form-control");

function AddClass(){
    let parent = this.parentNode.parentNode;
    parent.classList.add("focus");
}

function RemoveClass(){
   let parent = this.parentNode.parentNode;
   if(this.value == ''){
       parent.classList.remove("focus");
   }
}

inputs.forEach(input => {
   input.addEventListener("focus", AddClass);
   input.addEventListener("blur", RemoveClass);
});


    </script>
</head>
<body>  
<div id="pageContent">
  <div class="d-flex align-items-center h-100">
    <div class="container">
      <div class="row">
        <div class="col-xl-4 col-lg-5 col-md-6 col-sm-8 col-xs-12 ms-auto">
          <div class="bg-white rounded shadow-lg">
            <h1 class="text-center h5 pt-5 pb-3"><strong>LOGIN</strong></h1>
            <form class="py-2">
              <div class="position-relative maxWidth320 px-2">
                <div class="inlineLogo"><i class="text-accent fas fa-at"></i></div>
                <input type="email" placeholder="Email ID" class="border-0  w-100" />
              </div>
              <div class="position-relative maxWidth320 px-2 d-flex align-items-end justify-content-between">
                <div>
                  <div class="inlineLogo"><i class="text-accent fas fa-key"></i></div>
                  <input type="password" placeholder="Password" class="border-0  w-100" />
                </div>
                <div>
                  <button class="btn text-accent">Forgot?</button>
                </div>
              </div>
              <div id="submitBtn" class="text-center">
                <button class="btn w-50 btn-lg shadow-sm rounded-pill">Login</button>
              </div>
            </form>
            <div class="text-center pb-4">
              Don't have an account? <a href="#">Signup</a>
            </div>
          </div>
          <div class="p-2 mx-2 rounded-bottom shadow bg-accent border-bottom border-dark"></div>
          <div class="p-1 mx-3 rounded-bottom shadow bg-accent"></div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
