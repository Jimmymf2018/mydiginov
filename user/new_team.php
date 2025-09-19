<?php 
include 'db_connect.php' ;
 $pages=7; ?>     
 
<style>
* {
  box-sizing: border-box;
}
.body {
  width:100%;
  display: inline-flex;
  flex-wrap: wrap;
}
/* Create two equal columns that floats next to each other */
.column {
  float: center; 
  padding: 10px;
  height: 1000px; /* Should be removed. Only for demonstration */
}
  
@media (min-width: 88em) {
  .column-1 {
    width: 20%;  
  }
  .column-2 {
    width: 80%; 
  }

  .columns {
  left: 10%;
    content:"";
    display: table;
    clear: both;
  }
}
/* Clear floats after the columns */
.row:after {
  content: "";
  display: table;
  clear: both;
}

/* Responsive layout - makes the two columns stack on top of each other instead of next to each other */
@media screen and (max-width: 1200px) {
  .column {
    width: 100%;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
  }
} 
.card {
      min-height: 441px;  
      background-color: #FFFFFF;
      padding: 50;
      -webkit-border-radius: 4px;
      -moz-border-radius: 4px;
      border-radius: 4px;
      box-shadow: 0 4px 5px 0 rgba(0, 0, 0, 0.14), 0 1px 10px 0 rgba(0, 0, 0, 0.12), 0 2px 4px -1px rgba(0, 0, 0, 0.3);
    }


.card1 {
  min-height: 341px;
  left: 10%;
  width: 100%;
  background-color: #FFFFFF;
  padding: 50;
  -webkit-border-radius: 4px;
  -moz-border-radius: 4px;
  border-radius: 4px;
  box-shadow: 0 4px 5px 0 rgba(0, 0, 0, 0.14), 0 1px 10px 0 rgba(0, 0, 0, 0.12), 0 2px 4px -1px rgba(0, 0, 0, 0.3);
}

.cont1 {
    margin-top: 10px;
    box-shadow: 0 0 30px black;
    padding:0 15px 0 15px;
}

</style>
</head>
<body> 
<div class="row  myScrollableDiv">
  <div class="column-1" style="background-color:#ebfff0;">
  <div class="container-fluid"><br>  <br>  
                            <b><span class="d-flex justify-content-center">Team Register</span></b> <br>
                    <a ref="#" class="d-flex justify-content-center"><i class="bi-microsoft-teams text-success"  style="font-size:5rem"></i></a>
                    <br>  <a href="./index_mng.php?page=new_team&pages=6" class="d-flex justify-content-center">
                                <i class="fs-4 bi-check-circle"></i> <span class="ms-1 d-none d-sm-inline">Team Registered</span>
                            </a>  <br>  
  </div>
  </div>
  <div class="column-2" style="background-color:#ebf2df;"> 
      <div class="header-wrapper "> 
           <div class="content">
       
           <form id="form" action="save_teams.php" method="POST" id="manage-team"
                            enctype="multipart/form-data"   style="background-color:#ebf2df;">
                            <div class="container">
                                <div class="slideshow-container">
                                    <div class="mySlides">
                                        <div class="container-fluid">
                                            <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
                                            <input type="hidden" name="company_id"
                                                value="<?php echo isset($_SESSION['login_company_id']) ? $_SESSION['login_company_id']: '' ?>">
                                            <div class="col-md-12">

                                                <br>
                                                <div class="row  row-cols-1 row-cols-lg-2 g-4">
                                                    <div class="col-sm-6 px-3">
                                                        <div class="card-block px-8" style="background-color:#ebf2df;">
                                                            <div class="col-sm-12">
                                                                <div class="input-group-prepend  mb-3"">
                                  <span class=" input-group-text mytext" id="basic-addon3">Team Name</span>
                                                                    <input type="text" class="form-control"
                                                                        name="teams_name" id="teams_name"
                                                                        required="required">
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-12">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text mytext">Slogan
                                                                        Team</span>
                                                                    <textarea type="text" class="form-control" rows=2
                                                                        name="slogan_teams" id="slogan_teams"
                                                                        required="required"></textarea>
                                                                </div>
                                                            </div>
                                                            <br>
                                                            <div class="col-sm-12">
                                                                <div class="input-group-prepend">
                                                                    <span for=""
                                                                        class="input-group-text mytext">Departemen</span>
                                                                    <select class="form-control form-control-sm select2"
                                                                        name="dept_id" id="dept_id">
                                                                        <option>- Choose Departemen- </option>
                                                                        <?php 
                                  $teams = $conn->query("SELECT * FROM m_dept");
                                  while($row= $teams->fetch_assoc()):
                                  ?>
                                                                        <option
                                                                            class="teams<?php echo $row['dept_id'] ?>"
                                                                            role="<?php echo $row['dept_id']; ?>"
                                                                            value="<?php echo $row['dept_id'] ?>"
                                                                            <?php echo isset($dept_id) && in_array($row['dept_id'],explode(',',$dept_id)) ? "selected" : '' ?>>
                                                                            <?php echo ucwords($row['dept_name']) ?>
                                                                        </option>
                                                                        <?php endwhile; ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-12">
                                                                <div class="input-group-prepend">
                                                                    <span for=""
                                                                        class="input-group-text mytext">Facilitator</span>
                                                                    <select class="form-control form-control-sm select2"
                                                                        name="facilitator_id" id="facilitator_id">
                                                                        <option>- Choose Facilitator-</option>
                                                                        <?php 
                                  $teams = $conn->query("SELECT * FROM employee ");
                                  while($row= $teams->fetch_assoc()):
                                  ?>
                                                                        <option
                                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                                            role="<?php echo $row['employee_id']; ?>"
                                                                            value="<?php echo $row['employee_id'] ?>"
                                                                            <?php echo isset($facilitator_id) && in_array($row['employee_id'],explode(',',$facilitator_id)) ? "selected" : '' ?>>
                                                                            <?php echo ucwords($row['employee_name']) ?>
                                                                        </option>
                                                                        <?php endwhile; ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-12">
                                                                <div class="input-group-prepend">
                                                                    <span for=""
                                                                        class="input-group-text mytext">Leader</span>
                                                                    <select class="form-control form-control-sm select2"
                                                                        name="leader_id" id="leader_id">
                                                                        <option>- Choose Leader-</option>
                                                                        <?php 
                                  $teams = $conn->query("SELECT * FROM employee ");
                                  while($row= $teams->fetch_assoc()):
                                  ?>
                                                                        <option
                                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                                            role="<?php echo $row['employee_id']; ?>"
                                                                            value="<?php echo $row['employee_id'] ?>"
                                                                            <?php echo isset($leader_id) && in_array($row['employee_id'],explode(',',$leader_id)) ? "selected" : '' ?>>
                                                                            <?php echo ucwords($row['employee_name']) ?>
                                                                        </option>
                                                                        <?php endwhile; ?>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="col-sm-12">
                                                                <div class="input-group-prepend">
                                                                    <span for="" class="input-group-text mytext"
                                                                        style="text-align: right; background-color:#ebf2df;">Secretary</span>
                                                                    <select class="form-control form-control-sm select2"
                                                                        name="secretary_id" id="secretary_id">
                                                                        <option>- Choose Secretary-</option>
                                                                        <?php 
                                  $teams = $conn->query("SELECT * FROM employee ");
                                  while($row= $teams->fetch_assoc()):
                                  ?>
                                                                        <option
                                                                            class="teams<?php echo $row['employee_id'] ?>"
                                                                            role="<?php echo $row['employee_id']; ?>"
                                                                            value="<?php echo $row['employee_id'] ?>"
                                                                            <?php echo isset($secretary_id) && in_array($row['employee_id'],explode(',',$secretary_id)) ? "selected" : '' ?>>
                                                                            <?php echo ucwords($row['employee_name']) ?>
                                                                        </option>
                                                                        <?php endwhile; ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-12">
                                                                <div class="input-group-prepend">
                                                                    <span for="" class="input-group-text mytext"
                                                                        style="text-align: right; background-color:#ebf2df;">Member</span>
                                                                    <select class="form-control form-control-sm select2"
                                                                        name="teams_member[]" id="teams_member"
                                                                        multiple>
                                                                        <option>- Choose Teams Member-</option>
                                                                        <?php 
                                  $teams = $conn->query("SELECT * FROM employee ");
                                  while($row= $teams->fetch_assoc()):
                                  ?>
                                                                        <option
                                                                            class="teams<?php echo $row['employee_name'] ?>"
                                                                            role="<?php echo $row['employee_name']; ?>"
                                                                            value="<?php echo $row['employee_name'] ?>"
                                                                            <?php echo isset($employee_name) && in_array($row['employee_name'],explode(',',$employee_name)) ? "selected" : '' ?>>
                                                                            <?php echo ucwords($row['employee_name']) ?>
                                                                        </option>
                                                                        <?php endwhile; ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <br>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="card-block px-9">
                                                            <div class="row">
                                                                <span for="" class="input-group-text mytext"
                                                                    style="background-color:#ebf2df;">Team Foto</span>
                                                                <div class="custom-file">
                                                                    <input type="file" class="form-control myinput"
                                                                        id="customFile" name="img"
                                                                        onchange="displayImg(this,$(this))">
                                                                    <label class="custom-file-label"
                                                                        for="customFile">Choose file</label>
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="form-group d-flex justify-content-center align-items-center">
                                                                <img src="assets/uploads/no-image-available.png" alt=""
                                                                    id="cimg" class="rounded mx-auto d-block img-fluid img-thumbnail img">
                                                            </div>
                                                        </div>
                                                    <div class="d-flex w-100 justify-content-center align-items-center">
                                                        <input type="submit" name="submit"
                                                            class="btn btn-info  bg-gradient-primary mx-2"
                                                            value="Register">
                                                    </div>
                                                    </div>
                                                    </br>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
</form>
                      </div>  
                    </div>
                  </div>  
                  </div>        
                </div>  
              </div>   
            </div> 
         </div>   
      </div>
  </div>
  </div>
</div>
<script type="text/javascript">
function displayImg(input, _this) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            $('#cimg').attr('src', e.target.result);
        }

        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<script>
$(document).ready(function() {
    $("#teams_member").select2();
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
    if (n > slides.length) {
        slideIndex = 1
    }
    if (n < 1) {
        slideIndex = slides.length
    }
    for (i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";
    }
    for (i = 0; i < dots.length; i++) {
        dots[i].className = dots[i].className.replace(" active", "");
    }
    slides[slideIndex - 1].style.display = "block";
    dots[slideIndex - 1].className += " active";
}
</script>
<script>
$(document).ready(function() {

    $('#teams_member').select2({
        allowClear: true,
        minimumResultsForSearch: -1,
        width: 500
    });

    $("select").on("select2:select", function(evt) {
        var element = evt.params.data.element;
        var $element = $(element);
        $element.detach();
        $(this).append($element);
        $(this).trigger("change");
    });

});
</script>

<script>
$('#manage-team').submit(function(e) {
    e.preventDefault()
    start_load()
    $.ajax({
        url: 'ajax.php?action=save_team',
        data: new FormData($(this)[0]),
        cache: false,
        contentType: false,
        processData: false,
        method: 'POST',
        type: 'POST',
        success: function(resp) {
            if (resp == 1) {
                alert_toast('Team successfully saved', "success");
                setTimeout(function() {
                    location.href = 'index.php?page=team_list'
                }, 2000)
            }
        }
    })
})
</script>