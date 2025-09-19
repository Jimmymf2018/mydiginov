
<?php include 'db_connect.php' ?> 
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <style> 
    /* Set height of the grid so .sidenav can be 100% (adjust as needed) */
    .row.content {height: 450px}
     
    
    /* On small screens, set height to 'auto' for sidenav and grid */
    @media screen and (max-width: 767px) {
      .sidenav {
        height: auto;
        padding: 15px;
      }
      .row.content {height:auto;} 
    }
  </style>
  
<style> 
   .prev, .next {
     cursor: pointer;
     position: absolute;
     top: 50%;
     width: auto;
     margin-top: -30px;
     padding: 16px;
     color: #ebf2df;
     font-weight: bold;
     font-size: 20px;
     border-radius: 0 3px 3px 0;
     user-select: none;
   } 
   .next {
     position: absolute;
     right: 0;
     border-radius: 3px 0 0 3px;
   } 
   .prev:hover, .next:hover {
     background-color: rgba(235,242,223,0.8);
     color: white;
   } 
   .dot-container {
     text-align: center;
     padding: 20px;
     background: #ebf2df;
   } 
   .dot {
     cursor: pointer;
     height: 15px;
     width: 15px;
     margin: 0 2px;
     background-color: #ebf2df;
     border-radius: 50%;
     display: inline-block;
     transition: background-color 0.6s ease;
   }
    
   .active, .dot:hover {
     background-color: #ebf2df;
   }
   
   .myinput{
     width: 100px;
       background: #ebf2df; 
   } 
   .mytext {
     margin-bottom: 1em;
     width: 210px;
     border: 0;
     background: #ebf2df;
   }
   span {
     display: inline-block;
   }
   .form-control {
       border: 1;
       background: #ebf2df; 
   } 
   q {font-style: italic;}
    
   .author {color: #ebf2df;}   
    
   </style> 
<?php
$i = 1; 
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
?>  
<nav class="navbar navbar-inverse">
    <div class="container-fluid">  
        <div class="col-md-2 float-left">
            <a class="btn btn-block btn-sm btn-info btn-flat border-info" href="./index_mng.php?page=view_team&teams=<?php echo $row['teams_id'] ?>&id=<?php echo $row['id'] ?>&pages=4" data-id="<?php echo $row['id'] ?>"><i class="fa fa-eye"></i> View</a>
        </div>  
        <div class="col-md-2 float-right">  
            <?php if($approve1==1):?>
            <a class="btn btn-block btn-sm btn-success btn-flat border-success" href="./index_mng.php?page=view_team&teams=<?php echo $row['teams_id'] ?>&id=<?php echo $row['id'] ?>&pages=4" data-id="<?php echo $row['id'] ?>"><i class="fa fa-check"></i>  Approved</a>
            <?php else : ?>
            <a class="btn btn-block btn-sm btn-info btn-flat border-info" href="./index_mng.php?page=approve_team&teams=<?php echo $row['teams_id'] ?>&id=<?php echo $row['id'] ?>&pages=9" data-id="<?php echo $row['id'] ?>"><i class="fa fa-question"></i>  Need Approve</a>
            <?php endif; ?>
        </div>  
     </div> 
</nav>

<div class="container-fluid text-center">    
    <div class="row content">
        <div class="col-sm-2 sidenav">
            <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-2 text-white min-vh-100">
                <a href="#" class="d-flex align-items-center pb-3 mb-md-0 me-md-auto text-black text-decoration-none ">
                <i class="fs-4 bi-people-fill"></i><b><span class="fs-5 d-none d-sm-inline">Team Register</span></b>
                </a>
                  <ul class="nav nav-pills red flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start" id="menu">
                   <li class="nav-item">
                        <a href="./index_mng.php?page=new_team&pages=3" class="nav-link align-middle px-0">
                            <i class="fs-4 bi-check-circle"></i> <span class="ms-1 d-none d-sm-inline">Register Team</span>
                        </a>
                    </li> 
                    <li>
                        <a href="./index_mng.php?page=edit_team?teams=<?php echo $teams_id; ?>&pages=6" class="nav-link px-0 align-middle">
                            <i class="fs-4 bi-pencil-square"></i> <span class="ms-1 d-none d-sm-inline">Edit Team</span></a>
                    </li> 
                </ul> 
            </div>
        </div> 
    </div>    
</div>     
    <div class="col-sm-8">   
        <div class="slideshow-container">
            <div class="mySlides">   
              <div class="container-fluid"> 
                <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>"> 
                    <div class="card-block px-9">   
                        <div class="carousel-inner">
                            <div class="carousel-item active">  
                                <div class="row"> 
                                    <img  width="880" height="450" class="rounded mx-auto d-block" src="assets/uploads/tim/<?php echo $file_dok; ?>" alt="<?php echo $file_dok; ?>" >
                                 </div> 
                             </div>
                         </div>
                     </div>  
                </div>    <?php endwhile; ?>   
                                        <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
                                        <a class="next" onclick="plusSlides(1)">&#10095;</a>       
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