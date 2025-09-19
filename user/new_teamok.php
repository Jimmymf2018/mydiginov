<?php include 'db_connect.php' ?>
<?php   $pages=6; ?>

<div class="container-fluid infoContainer">
    <div class="row flex-nowrap">
        <div class="col col-xl-2 col-sm-2  px-2 px-0  rgba(185,246,202,1.0) card" style="background-color:#ebfff0;">
            <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-2 text-white ">
                <a href="#" class="d-flex align-items-center pb-3 mb-md-0 me-md-auto text-black text-decoration-none ">
                    <b><span class="fs-5 d-none d-sm-inline">Team Register</span></b>
                </a>
                <a ref="#" class="fs-5 d-none d-sm-inline"><i class="bi-microsoft-teams text-success"  style="font-size:5rem"></i></a>
                <ul class="nav nav-pills red flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start"
                    id="menu">
                    <li>
                        <a href="./index_mng.php?page=team_list&pages=7" class="nav-link align-middle px-0">
                            <i class="fs-4 bi-check-circle"></i> <span class="ms-1 d-none d-sm-inline">Team
                                Registered</span>
                        </a>
                    </li>
                    <!--  <li>
                        <a href="./index_mng.php?page=edit_team&pages=6" class="nav-link px-0 align-middle">
                            <i class="fs-4 bi-pencil-square"></i> <span class="ms-1 d-none d-sm-inline">Edit Team</span></a>
                    </li> -->
                </ul>
            </div>
        </div>
        <div class="col-10" style="text-align: justify;">
            <div class="header-wrapper ">
                <div id="header_left" class="card">
                    <div class="content">
                        <form id="form" action="save_teams.php" method="POST" id="manage-team"
                            enctype="multipart/form-data">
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
                                                                    id="cimg" class="img-fluid img-thumbnail">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex w-100 justify-content-center align-items-center">
                                                        <input type="submit" name="submit"
                                                            class="btn btn-info  bg-gradient-primary mx-2"
                                                            value="Register">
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

<!--side_menu-->
</div>
</div>
</div>
</div>
<!-- Dots/bullets/indicators 
<div class="dot-container">
    <?php
        $sql = "SELECT * FROM team_list";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) { 
        while($row = $result->fetch_assoc()) { 
            $myid = $row["id"] ;  ?>
             <span class="dot" onclick="currentSlide(<?php echo $myid?>)"></span> 
    <?php }
            } ?>  -->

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