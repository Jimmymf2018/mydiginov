<!DOCTYPE html>
<html lang="en">
<head>
<title>CSS Template</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script> 
 
<style>
* {
  box-sizing: border-box;
}

body {
  font-family: Arial, Helvetica, sans-serif;
}

/* Style the header */
header {
  background-color: #fff;
  padding: 30px;
  text-align: center;
  font-size: 15px;
  color: white;
}
 

article {
  float: left;
  padding: 20px;
  width: 70%;
  background-color: #f1f1f1;
  height: 300px; /* only for demonstration, should be removed */
}

/* Clear floats after the columns */
section::after {
  content: "";
  display: table;
  clear: both;
}

/* Style the footer */
footer {
  background-color: #fff;
  padding: 10px;
  text-align: center;
  color: white;
  height: 50px;
} 

 /* GAMBAR
.container {
  position: relative;
}
 
.text-block {
  position: absolute;
  bottom: 20px;
  right: 20px;
  background-color: black;
  color: white;
  padding-left: 20px;
  padding-right: 20px;
} */

 
/*column */

* {
  box-sizing: border-box;
}

/* Create two equal columns that floats next to each other * /
.column { 
  width: 50%;
  padding: 10px;
  height: 500px; /* Should be removed. Only for demonstration * /
}*/
.column {
  float: left;
  width: 20%;
  padding: 10px;
  height: 300px; /* Should be removed. Only for demonstration */
}

.col1 { 
  width: 30%; 
  height: 200px;
}

.col2 { 
  width: 70%; 
  height: 800px;
}
/* Clear floats after the columns */
.row:after {
  content: "";
  display: table;
  clear: both;
}
 @media screen and (max-width: 320px) {
  .column {
    width: 100%;
  }
}
 @media screen and (max-width: 480px) {
  .column {
    width: 100%;
  }
}

 @media screen and (max-width: 600px) {
  .column,.col1,.col2  {
    width: 80%;
  }
}

 @media screen and (max-width: 768px) {
  .column,.col1,.col2  {
    width: 80%;
  }
}
 @media screen and (max-width: 900px) {
  .column,.col1,.col2  {
    width: 80%;
  }
}

 @media screen and (max-width: 1024px) {
  .column,.col1,.col2  {
    width: 80%;
  }
}  

 @media screen and (max-width: 1200px) {
  .column,.col1,.col2 {
    width: 100%;
  }
}
</style> 
<style> 

.navbar {
  background-color: transparent;
  padding: 10px;
  text-align: center;
  width: 100%;
  position: sticky;
  top: 0px;
}

.navbar a {
  color: black;
  text-decoration: none;
  margin: 0px 10px;
  font-size: 1.3em;
}

.navbar a:hover {
  text-decoration: greenyellow;
}
.nav-link {
            color: green;
        }
 
        .nav-item>a:hover {
            color: green;
        }
 
        /*code to change background color*/
        .navbar-nav>.active>a {
            background-color: #e4c434;
            color: green;
        }
</style>  
</head>
<body> 
 
<div class="p-5 bg-white">
    <div id="maincontent1">
         <img align="left" src="assets/img/Logo_1.png"  width="300" height="25"/>
    </div> 
    <div> 
        <img  align="right" src="assets/img/motto.png" width="242" height="24">
    </div>
</div>
<nav class="navbar sticky-top navbar-expand-lg navbar-light  bg-white"> 
<div class="container">
        <div class="container-fluid">
            <!--<a href="#" class="navbar-brand">Brand</a>-->
            <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse"  id="navbarCollapse">
                <div class="navbar-nav"> 
                   <li><a href="#" class="nav-link lightbox active">Home</a> </li>
                   <li class="nav-item lightbox"> <a href="#" class="nav-link">Dashboard</a></li>
                    <li class="nav-item lightbox">
                      <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Project Management
                      </a>
                      <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="#">Team Register</a>
                        <a class="dropdown-item" href="#">Project Register</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Project Progress</a>
                        <a class="dropdown-item" href="#">Project Drop</a>
                      </div>
                    </li>
                </div>
                <div class="navbar-nav ms-auto"> 
                <li class="nav-item">   <i class="fs-4 bi-power-off"></i> <a class="nav-item nav-link dropdown-item" href="ajax.php?action=logout"><i class="fa fa-power-off"></i>  Logout</a> </li>
          
                </div>
            </div>
        </div>
    </nav>
</div> 
<header>
 <!-- <h2>Team</h2>-->
</header>

<section> 
    <div class="row" style="background-color:#ebfff0;">
    
        <div class="col1" style="background-color:#ebfff0;">
           <br>
              <b><span class="d-flex justify-content-center">Team Register</span></b> <br>
              <center><a href=""> <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-microsoft-teams  text-success" style="font-size:5rem" viewBox="0 0 16 16">
                <path d="M9.186 4.797a2.42 2.42 0 1 0-2.86-2.448h1.178c.929 0 1.682.753 1.682 1.682v.766Zm-4.295 7.738h2.613c.929 0 1.682-.753 1.682-1.682V5.58h2.783a.7.7 0 0 1 .682.716v4.294a4.197 4.197 0 0 1-4.093 4.293c-1.618-.04-3-.99-3.667-2.35Zm10.737-9.372a1.674 1.674 0 1 1-3.349 0 1.674 1.674 0 0 1 3.349 0Zm-2.238 9.488c-.04 0-.08 0-.12-.002a5.19 5.19 0 0 0 .381-2.07V6.306a1.692 1.692 0 0 0-.15-.725h1.792c.39 0 .707.317.707.707v3.765a2.598 2.598 0 0 1-2.598 2.598h-.013Z"/>
                <path d="M.682 3.349h6.822c.377 0 .682.305.682.682v6.822a.682.682 0 0 1-.682.682H.682A.682.682 0 0 1 0 10.853V4.03c0-.377.305-.682.682-.682Zm5.206 2.596v-.72h-3.59v.72h1.357V9.66h.87V5.945h1.363Z"/>
              </svg> </a>   </center>
              <br> 
              <a href="./index_mng.php?page=new_team&pages=6" class="d-flex justify-content-center">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                </svg> <span class="ms-1 d-none d-sm-inline"><span class="d-flex justify-content-center">Team Registered</span>
              </a>  
        </div>
        <div class="col2"  style="background-color:#ebf2df;">  
           <br>
        <form>
            <div class="form-row">
              <div class="col-md-4 mb-3">
                <label for="validationServer013">First name</label>
                <input type="text" class="form-control is-valid" id="validationServer013" placeholder="First name"
                  value="Mark" required>
                <div class="valid-feedback">
                  Looks good!
                </div>
              </div>
              <div class="col-md-4 mb-3">
                <label for="validationServer023">Last name</label>
                <input type="text" class="form-control is-valid" id="validationServer023" placeholder="Last name"
                  value="Otto" required>
                <div class="valid-feedback">
                  Looks good!
                </div>
              </div>
              <div class="col-md-4 mb-3">
                <label for="validationServerUsername33">Username</label>
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text" id="inputGroupPrepend33">@</span>
                  </div>
                  <input type="text" class="form-control is-invalid" id="validationServerUsername33" placeholder="Username"
                    aria-describedby="inputGroupPrepend33" required>
                  <div class="invalid-feedback">
                    Please choose a username.
                  </div>
                </div>
              </div>
            </div>
            <div class="form-row">
              <div class="col-md-6 mb-3">
                <label for="validationServer033">City</label>
                <input type="text" class="form-control is-invalid" id="validationServer033" placeholder="City"
                  required>
                <div class="invalid-feedback">
                  Please provide a valid city.
                </div>
              </div>
              <div class="col-md-3 mb-3">
                <label for="validationServer043">State</label>
                <input type="text" class="form-control is-invalid" id="validationServer043" placeholder="State"
                  required>
                <div class="invalid-feedback">
                  Please provide a valid state.
                </div>
              </div>
              <div class="col-md-3 mb-3">
                <label for="validationServer053">Zip</label>
                <input type="text" class="form-control is-invalid" id="validationServer053" placeholder="Zip"
                  required>
                <div class="invalid-feedback">
                  Please provide a valid zip.
                </div>
              </div>
            </div>
            <div class="form-group">
              <div class="custom-control custom-checkbox">
                <input type="checkbox" class="custom-control-input is-invalid" id="invalidCheck33" required>
                <label class="custom-control-label" for="invalidCheck33">Agree to terms and conditions</label>
                <div class="invalid-feedback">
                  You must agree before submitting.
                </div>
              </div>
              <div class="invalid-feedback">
                You must agree before submitting.
              </div>
            </div>
            <button class="btn btn-primary" type="submit">Submit form</button>
          </form>
        </div> 
    </div>
</section>
 
<footer>
 
    <!-- Footer Start -->
    <div class="bg-white text-black-50 footer">
        <div class="container">
            <div class="row">
              <!--  <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.1s">
                    <a href="index.html" class="d-inline-block mb-3">
                        <h1 class="text-black">Kontak<span class="text-primary">.</span> Kami:</h1>
                    </a>
                    <p class="mb-0">
                    Gedung Wisma Korindo JL MT. Haryono Kav. 62 </p>
                </div>-->
                <div class="col-md-8 col-lg-3 wow fadeIn" data-wow-delay="0.3s">
                    <h5 class="text-black mb-2">Kontak Kami:</h5>
                    <p class="text-black mb-2"><i class="fa fa-map-marker-alt"></i>
                    Gedung Wisma Korindo JL MT. Haryono Kav. 62</p>
                    <p class="text-black mb-2"><i class="fa fa-phone-alt"></i>Jakarta 12780</p>
                    <p class="text-black mb-2"><i class="fa fa-envelope"></i> Indonosia</p>
                    
                </div>
                <div class="col-md-8 col-lg-3 wow fadeIn" data-wow-delay="0.5s">
                   <!-- <h5 class="text-white mb-4">Popular Link</h5>
                    <a class="btn btn-link" href="">About Us</a>
                    <a class="btn btn-link" href="">Contact Us</a>
                    <a class="btn btn-link" href="">Privacy Policy</a>
                    <a class="btn btn-link" href="">Terms & Condition</a>
                    <a class="btn btn-link" href="">Career</a>-->
                </div>
                <div class="col-md-6 col-lg-6 wow fadeIn" data-wow-delay="0.7s">
                    <h5 class="text-black mb-2">SHELTER</h5>
                    <p class="text-black mb-2">(Safety, Health & Environment Learning Center)</p>
                    <p>KCL (Korindo Cyber Leaming)</p> 
                </div><!----> 
            </div>
        </div>
        <div class="container wow fadeIn" data-wow-delay="0.1s">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-12 text-center text-md-start mb-3 mb-md-0">
                        &copy;2023 <a class="border-bottom" href="#"></a>, All Right Reserved.

                        <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                        Designed By <a class="border-bottom" href="https://htmlcodex.com">ILC</a> Distributed By <a class="border-bottom" href="https://korindo.co.id">korindo.co.id</a>
                    </div>
                 <!--   <div class="col-md-6 text-center text-md-end">
                        <div class="footer-menu">
                            <a href="">Home</a>
                            <a href="">Cookies</a>
                            <a href="">Help</a>
                            <a href="">FAQs</a>
                        </div>
                    </div>-->
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->
</footer>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-validator/0.5.3/js/bootstrapValidator.min.js" /> </script>
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
  
    <script>
        $(document).ready(function () {
 
            $('ul.navbar-nav > li')
                    .click(function (e) {
                $('ul.navbar-nav > li')
                    .removeClass('active');
                $(this).addClass('active');
            });
        });
    </script>

<script>
    var slideIndex = 1;
showSlides(slideIndex);

function plusSlides(n) {
  showSlides(slideIndex += n);
}

function currentSlide(n) {
  showSlides(slideIndex = n);
}

function showSlides(n) {
  var i;
  var slides = document.getElementsByClassName("mySlides");
  var dots = document.getElementsByClassName("dot");
  if (n > slides.length) {slideIndex = 1}
    if (n < 1) {slideIndex = slides.length}
    for (i = 0; i < slides.length; i++) {
      slides[i].style.display = "none";
    }
    for (i = 0; i < dots.length; i++) {
      dots[i].className = dots[i].className.replace(" active", "");
    }
  slides[slideIndex-1].style.display = "block";
  dots[slideIndex-1].className += " active";
} 
</script>
</body>
</html>

