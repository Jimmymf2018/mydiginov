
<?php 
include 'db_connect.php' ;
 $pages=7; ?>   
 
<style>
  /*
* {
  box-sizing: border-box;
}

input[type=text], select, textarea {
  width: 100%;
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 4px;
  resize: vertical;
}

label {
  padding: 12px 12px 12px 0;
  display: inline-block;
}

input[type=submit] {
  background-color: #04AA6D;
  color: white;
  padding: 12px 20px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  float: right;
}

input[type=submit]:hover {
  background-color: #45a049;
}

.container {
  border-radius: 5px;
  background-color: #f2f2f2;
  padding: 20px;
}

.col-25 {
  float: left;
  width: 25%;
  margin-top: 6px;
}

.col-75 {
  float: left;
  width: 75%;
  margin-top: 6px;
}

/* Clear floats after the columns * /
.row:after {
  content: "";
  display: table;
  clear: both;
}

/* Responsive layout - when the screen is less than 600px wide, make the two columns stack on top of each other instead of next to each other */
@media screen and (max-width: 600px) {
  .col-25, .col-75, input[type=submit] {
    width: 100%;
    margin-top: 0;
  }
}
</style>
<style>
    /* header* /
* {box-sizing: border-box;}

body { 
  margin: 0;
  font-family: Arial, Helvetica, sans-serif;
}

.header {
  overflow: hidden;
  background-color: #f1f1f1;
  padding: 20px 10px;
}

.header a {
  float: left;
  color: black;
  text-align: center;
  padding: 12px;
  text-decoration: none;
  font-size: 18px; 
  line-height: 25px;
  border-radius: 4px;
}

.header a.logo {
  font-size: 25px;
  font-weight: bold;
}

.header a:hover {
  background-color: #ddd;
  color: black;
}

.header a.active {
  background-color: dodgerblue;
  color: white;
}

.header-right {
  float: right;
}

@media screen and (max-width: 500px) {
  .header a {
    float: none;
    display: block;
    text-align: left;
  }
  
  .header-right {
    float: none;
  }
}*/
</style>
<style>
    /*footer*/
    .footer {
  position: fixed;
  left: 0;
  bottom: 0;
  width: 100%;
  background-color: transparent; 
  color: white;
  text-align: center;
}
</style>
<style>
* {
  box-sizing: border-box;
}

.row::after {
  content: "";
  clear: both;
  display: table;
}

[class*="col-"] {
  float: left;
  padding: 15px;
}

.col-1 {width: 8.33%;}
.col-2 {width: 16.66%;}
.col-3 {width: 25%;}
.col-4 {width: 33.33%;}
.col-5 {width: 41.66%;}
.col-6 {width: 50%;}
.col-7 {width: 58.33%;}
.col-8 {width: 66.66%;}
.col-9 {width: 75%;}
.col-10 {width: 83.33%;}
.col-11 {width: 91.66%;}
.col-12 {width: 100%;}

html {
  font-family: "Lucida Sans", sans-serif;
}
/*
.header {
  background-color: transparent;
  color: #ffffff;
  padding: 15px;
}
*/
.menu ul {
  list-style-type: none;
  margin: 0;
  padding: 0;
}

.menu li {
  padding: 8px;
  margin-bottom: 7px;
  background-color: #ebf2df;
  color: #0099cc;
  box-shadow: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
}

.menu li:hover {
  background-color: #0099cc;
}
</style>
<style>
    /*form*/
.form{
    background-color: transparent;
    margin: 0 5%;
    padding: 30px 60px;
    border-radius: 20px;
}
.row {
    display: grid;
    grid-template-columns: auto auto auto auto;
    
}
.col {
    padding: 20px 40px;
    text-align: left;
    margin: auto;
}
.form-control{
    width: 100%;
    border: none;
    padding: 10px 25px;
}
label{
    display: block;
    text-align: left;
}

.btn{
    padding: 15px 40px;
    background-color: tomato;
    border: none;
    border-radius: 50px;
    text-transform: uppercase;
    color: azure;
    font-weight: 700;
    margin-top: -40px;
    
}
@media only screen and (max-width: 900px) {
    .row {
        
        grid-template-columns: auto auto;
        
    }
}
@media only screen and (max-width: 600px) {
    .row {
        grid-template-columns: auto;
        
    }
}
    </style>
</head>
<body>
<!--
<div class="header">
  <a href="#default" class="logo">CompanyLogo</a>
  <div class="header-right">
    <a class="active" href="#home">Home</a>
    <a href="#contact">Contact</a>
    <a href="#about">About</a>
  </div>
</div>

<div style="padding-left:20px">
  <h1>Responsive Header</h1>
  <p>Resize the browser window to see the effect.</p>
  <p>Some content..</p>
</div>-->

<div class="container-fluid infoContainer"> 
        <div class="row row-cols-auto" >
          <div class="col-10 menu">
            <ul>
              <li>Team Registered</li>
              <li> <a ref="#" class="fs-5 d-none d-sm-inline"><i class="bi-microsoft-teams text-success"  style="font-size:5rem"></i></a></li>
              <li>Register Team</li> 
            </ul>
          </div>
      
  <div class="col-12" style="text-align: justify;">  
      <div class="header-wrapper "> 
        <div id="header_left" class="card">
           <div class="content">
       <?php
              $i = 1;
               //$stat = array("Pending","Started","On-Progress","On-Hold","Over Due","Done");
              $where = "";
              if($_SESSION['login_jabatan'] == 206){
                  $where = " where manager_id = '{$_SESSION['login_id']}' ";
              }elseif($_SESSION['login_jabatan'] == 3){
                  $where = " where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
              }
              $qry = $conn->query("SELECT *  FROM team_list a 
                              LEFT JOIN employee d ON a.facilitator_id=d.employee_id OR a.secretary_id=d.employee_id oR a.leader_id=d.employee_id
                              left join m_dept b ON a.dept_id=b.dept_id  
                              LEFT JOIN company e ON e.company_id=a.company_id  
                              GROUP BY a.teams_id
                              ORDER BY a.id ASC");
              while($row= $qry->fetch_assoc()):  
              $leader_id=  $row['leader_id'];
              $dept_id=  $row['dept_id'];
              $facilitator_id=  $row['facilitator_id'];
              $secretary_id=  $row['secretary_id'];
              $teams_id=  $row['teams_id'];
              $teams_name=  $row['teams_name'];
              $file_dok=  $row['file_dok'];
              $slogan_teams=  $row['slogan_teams'];

              $approve1=$row['approve1'];
              $date_approve1=$row['date_approve1'];
              $description1=  $row['description1'];
              $date_approve2=$row['date_approve2'];
              $description2=  $row['description2'];

              $teams_member=$row['teams_member'];
              $arrteams_member=array_map('strval', explode(',', $teams_member));
              $array = implode(",",$arrteams_member);
              ?> 
     
     
                      <div class="container"   style="background-color:#ebf2df;" >
                          <div class="slideshow-container">
                            <div class="mySlides">   
                              <div class="container-fluid" >
                                <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">   
                                  <div class="col"> 
                                    <div class="container-fluid" >
                                      <div class="col-md-12">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text mytext"  id="basic-addon3">Team Name</span>
                                            <input type="text" class="form-control"  class=""id="basic-url" aria-describedby="basic-addon3" value="<?php echo $teams_name;?>" style="background-color:white" disabled>
                                        </div>   
                                      </div>
                                      <div class="col-md-12">
                                        <div class="input-group-prepend">
                                              <span class="input-group-text mytext">Slogan Team</span>  
                                            <textarea type="text" class="form-control" rows=3 name="slogan_teams" id="slogan_teams" value="<?php echo $slogan_teams;?>"  style="background-color:white" disabled required="required"><?php echo $slogan_teams; ?></textarea>
                                        </div>   
                                       </div> 
                                      <div class="col-md-12">
                                          <label for="email"> Email:</label>
                                          <span for="" class="input-group-text mytext" style="text-align: right; background-color:#ebf2df;">Member</span>  
                                              <?php $hasil = str_replace(","," ",$teams_member); ?>
                                              <select type="select" name="teams_member[]" class="form-control form-control-sm select2 select2-offscreen" data-live-search="true" disabled multiple required>
                                              <option value="">-Pilih-</option>  <?php
                                                  $teams = $conn->query("SELECT DISTINCT * FROM  employee  GROUP BY employee_id");
                                                  while($row= $teams->fetch_assoc()):   
                                                ?> 
                                              <option value="<?php echo $row['employee_name']; ?>"
                                              <?php if(preg_match("/".$row['employee_name']."/i",$hasil)) { echo "selected";} ?>>
                                              <?php echo $row['employee_name']; ?></option>  
                                                <?php  endwhile; ?>
                                              </select> 
                                        </div>
                                        <div class="col-md-12">
                                              <label for="pass">Password:</label>  
                                              <?php $qry1 = $conn->query("SELECT *  FROM m_dept WHERE dept_id='$dept_id'"); 
                                                  while($row1= $qry1->fetch_assoc()): ?>
                                                     <input type="text" class="form-control" name="teams_name" id="teams_name" value="<?php echo mb_strtoupper($row1['dept_name'],'UTF-8'); ?>" required="required"  style="background-color:white" disabled>
                                               <?php endwhile; ?> 
                                          </div> 
                                          <div class="col-md-12">
                                            <div class="input-group-prepend">
                                                <span  for="" class="input-group-text mytext">Facilitator</span>  
                                            <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$facilitator_id'"); 
                                                while($row1= $qry1->fetch_assoc()): ?> 
                                              <input type="text" class="form-control" name="teams_name" id="teams_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required"  style="background-color:white" disabled>
                                              <?php endwhile; ?> 
                                            </div>   
                                          </div> 
                                          <div class="col-md-12">
                                            <div class="input-group-prepend"> 
                                              <span for="" class="input-group-text mytext">Leader</span> 
                                              <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$leader_id'"); 
                                                while($row1= $qry1->fetch_assoc()): ?> 
                                                <input type="text" class="form-control" name="teams_name" id="teams_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required"  style="background-color:white" disabled> 
                                              <?php endwhile; ?> 
                                            </div>   
                                          </div> 
                                        <button class="btn" type="submit">Approve</button> 
                                        </div> 
                                        </div>
                                        </div>  
                                        </div> 
                                   <?php endwhile; ?>   
                  <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
                  <a class="next" onclick="plusSlides(1)">&#10095;</a>  
                                      </div>     
                                   </div>  
  
                                  </div> 
                              </div>   
                            </div>
                          </div>
                        </div>   
      </div> 
    </div>
    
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
<script>
  // When the user scrolls the page, execute myFunction
window.onscroll = function() {myFunction()};

// Get the header
var header = document.getElementById("myHeader");

// Get the offset position of the navbar
var sticky = header.offsetTop;

// Add the sticky class to the header when you reach its scroll position. Remove "sticky" when you leave the scroll position
function myFunction() {
  if (window.pageYOffset > sticky) {
    header.classList.add("sticky");
  } else {
    header.classList.remove("sticky");
  }
}
  </script>
</body>
</html>
