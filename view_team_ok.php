<?php 
if(!isset($conn)){ include 'db_connect.php'; } ?>
<?php
$teams=$_GET['teams'];   
$qryx = $conn->query("SELECT *  FROM team_list a 
                    left join m_dept b on a.dept_id=b.dept_id   
                    LEFT JOIN company e ON e.company_id=a.company_id 
                    WHERE  a.teams_id =  '$teams' 
                    GROUP By a.teams_id
                    ORDER BY a.id ASC");  
        while($raw= $qryx->fetch_assoc()):  
        $teams_id=$raw['teams_id'];
        $teams_name=$raw['teams_name'];
        $slogan_teams=$raw['slogan_teams'];
        $dept_name=$raw['dept_name']; 
        $dept_id=$raw['dept_id']; 
        $facilitator_id=$raw['facilitator_id']; 
        $leader_id=$raw['leader_id']; 
        $secretary_id=$raw['secretary_id']; 
        $file_dok=$raw['file_dok'];  
        $approve1=$raw['approve1']; 
        $date_approve1=$raw['date_approve1']; 
        $description1=$raw['description1']; 
        
?>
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

    <style>
    .img-fullwidth {width:60%;}

.header-wrapper {
    background-color:#ebf2df;
  }

  #header_right .content {
    color:#ebf2df;
    padding:5%;
  }

  #header_right h1 {margin-top:0;}
  
@media (min-width:800px) { 

  .header-wrapper {
    background-color:#ebf2df;
    display:table;
    height:150px;
  }

  #header_left {
    width: 30%;
    display:table-cell;
    background: #ebf2df 50% 50% no-repeat;
    background-size:cover;
  }
}
    </style> 
  <div class="container-fluid"> 
        <div class="row flex-nowrap">
          <div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 bg-light">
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
                        <a href="#" class="nav-link px-0 align-middle">
                            <i class="fs-4 bi-pencil-square"></i> <span class="ms-1 d-none d-sm-inline">Edit Team</span></a>
                    </li> 
                </ul> 
            </div>
        </div>
<div class="col-10" style="text-align: justify;"> 
  <div class="header-wrapper "> 
  <div id="header_left" class="card">
    <div class="content"> 
    <div class="container">
        <div class="slideshow-container">
          <div class="mySlides">   
            <div class="container-fluid">
              <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">   
                <div class="col-md-12">
                    <div class="row">   
                        <div class="container-fluid">
                          <br>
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
                    </div> 
                  <br>   
                  <div class="row"> 
                    <div class="col-sm-6 px-3">
                        <div class="card-block px-8"  style="background-color:#ebf2df;">
                          <div class="col-sm-12"> 
                            <div class="input-group-prepend">
                             <span class="mySpanClass input-group-addon danger" id="basic-addon3">Team Name</span> 
                              <input type="text" class="form-control" id="basic-url" aria-describedby="basic-addon3" value="<?php echo $teams_name;?>" >
                            </div> 
                          </div>
                          <div class="col-sm-12"> 
                            <div class="input-group-prepend">
                              <span class="mySpanClass input-group-addon danger">Slogan Team</span>  
                                <textarea type="text" class="form-control" name="slogan_teams" id="slogan_teams" value="<?php echo $slogan_teams;?>"  required="required"><?php echo $slogan_teams; ?></textarea>
                              </div>  
                          </div> 
                          <div class="col-sm-12"> 
                              <div class="input-group-prepend">
                                  <span for=""  class="mySpanClass input-group-addon danger">Departemen</span> 
                              <select class="btn btn-outline-secondary dropdown-toggle" name="dept_id" id="dept_id" > 
                                <?php 
                                $teams = $conn->query("SELECT * FROM m_dept");
                                while($row= $teams->fetch_assoc()):
                                ?>
                                <option   class="teams<?php echo $row['dept_id'] ?>"  role="<?php echo $row['dept_id']; ?>" value="<?php echo $row['dept_id'] ?>" <?php echo isset($dept_id) && in_array($row['dept_id'],explode(',',$dept_id)) ? "selected" : '' ?>><?php echo ucwords($row['dept_name']) ?></option>
                                <?php endwhile; ?>
                              </select> 
                              </div> 
                          </div>  
                          <div class="col-sm-12"> 
                            <div class="input-group-prepend">
                                <span  for="" class="mySpanClass input-group-addon danger">Team Facilitator</span> 
                            
                                <select class="btn btn-outline-secondary dropdown-toggle" name="facilitator_id" id="facilitator_id"  > 
                                  <?php 
                                  $fac = $conn->query("SELECT * FROM employee ");
                                  while($rsw= $fac->fetch_assoc()):
                                  ?>
                                  <option   class="fac<?php echo $rsw['employee_id'] ?>"  role="<?php echo $rsw['employee_id']; ?>" value="<?php echo $rsw['employee_id'] ?>" <?php echo isset($facilitator_id) && in_array($rsw['employee_id'],explode(',',$facilitator_id)) ? "selected" : '' ?>><?php echo ucwords($rsw['employee_name']) ?></option>
                                  <?php endwhile; ?>
                                </select>
                              </div> 
                          </div> 
                          <div class="col-sm-12"> 
                            <div class="input-group-prepend">
                              <span for="" class="mySpanClass input-group danger">Team Leader</span>
                              <select class="btn btn-outline-secondary dropdown-toggle" name="leader_id" id="leader_id" > 
                                  <?php 
                                  $lead = $conn->query("SELECT * FROM employee");
                                  while($rzw= $lead->fetch_assoc()):
                                  ?>
                                  <option   class="lead<?php echo $rzw['employee_id'] ?>"  role="<?php echo $rzw['employee_id']; ?>" value="<?php echo $rzw['employee_id'] ?>" <?php echo isset($leader_id) && in_array($rzw['employee_id'],explode(',',$leader_id)) ? "selected" : '' ?>><?php echo ucwords($rzw['employee_name']) ?></option>
                                  <?php endwhile; ?>
                               </select>
                            </div> 
                            </div> 
                            <div class="col-sm-12"> 
                            <div class="input-group-prepend">
                              <span for="" class="mySpanClass input-group danger">Team Secretary</span>
                                <select class="btn btn-outline-secondary dropdown-toggle" name="secretary_id" id="secretary_id" > 
                                  <?php 
                                  $sec = $conn->query("SELECT * FROM employee");
                                  while($rnw= $sec->fetch_assoc()):
                                  ?>
                                    <option   class="sec<?php echo $rnw['employee_id'] ?>"  role="<?php echo $rnw['employee_id']; ?>" value="<?php echo $rnw['employee_id'] ?>" <?php echo isset($secretary_id) && in_array($rnw['employee_id'],explode(',',$secretary_id)) ? "selected" : '' ?>><?php echo ucwords($rnw['employee_name']) ?></option>
                                      <?php endwhile; ?>
                                </select>
                              </div>
                             </div>
                             <div class="col-sm-12">
                                <div class="input-group-prepend"> 
                                    <span for="" class="mySpanClass input-group-addon danger">Team Member</span>  
                                      <select class="btn btn-outline-secondary dropdown-toggle" type="select" id="teams_member" name="teams_member">
                                        <?php 
                                      $mem = $conn->query("SELECT * FROM team_list");
                                      while($rkw= $mem->fetch_assoc()):
                                      ?>
                                            <option   class="mem<?php echo $rkw['teams_member'] ?>"  role="<?php echo $rkw['teams_member']; ?>" value="<?php echo $rkw['teams_member'] ?>" <?php echo isset($teams_id) && in_array($rkw['teams_member'],explode(',',$teams_id)) ? "selected" : '' ?>><?php echo ucwords($rkw['teams_member']) ?></option>
                                    <?php endwhile; ?>    
                                    </select>  
                              </div>  
                            </div>    
                          </div>    
                      <br>  
                      </div>   
                        <div class="col-md-6">
                          <div class="card-block px-9">
                            <div class="carousel-inner">
                                <div class="carousel-item active">  
                                      <span class="mySpanClass input-group-addon danger">Team Foto</span>
                                       <div class="custom-file">
                                        <input type="text" class="form-control" id="customFile" name="img" onchange="displayImg(this,$(this))">
                                        <label class="custom-file-label" for="customFile">Choose file</label>
                                    </div>
                                 </div>   
                             </div>  
                                   
                            <div class="form-group">   
                                  <div class="input-group mb-6 row">  
                                    <img class="card-img" src="assets/uploads/tim/<?php echo $file_dok; ?>" alt="<?php echo $file_dok; ?>" >
                                  <!--   <img src="assets/uploads/no-image-available.png" alt="" id="cimg" class="img-fluid img-thumbnail">-->
                                  </div> 
                            </div>
                          </div> 
                     </div> 
                   </div>     
                  <?php endwhile; ?>   
                </div> 
              </div>
            </div>
         <div class="card-pet">  
           <div class="container">
              <div class="row">
                <div class="col-sm-8"> 
                               Approved by :  
                              <?php  
                                $facs = $conn->query("SELECT * FROM  team_list c 
                                LEFT JOIN employee d ON d.employee_id=c.facilitator_id
                                LEFT JOIN company e ON e.company_id=c.company_id 
                                WHERE  c.facilitator_id ='".$facilitator_id."' and c.teams_id='".$teams_id."'");
                                while($rbw=$facs->fetch_assoc()):
                                  $employee_name=$rbw['employee_name']; 
                                  $employee_id=$rbw['employee_id']; 
                              ?> 
                              <b> <?php echo $rbw['employee_name']; ?></b> 
                              <?php 
                                endwhile;  
                              ?>  
                              </div> 
                        </div>   
                    </div>   
                                <?php if($approve1!=0):  ?>
                                <div class="container">
                                  <div class="row g-0">
                                    <div class="col-sm-3"> 
                                        <img src="assets/img/approved.png" class="h-30 card-img" alt="..." > 
                                    </div>
                                    <div class="col-sm-6">
                                      <div class="card-body">
                                        <h5 class="card-title">
                                          <small><b>Note : </b></small>
                                        </h5>
                                        <p class="card-text"><small><?php echo $description1; ?></small></p>
                                        <span class="badge rounded-pill bg-dark"><?php echo $date_approve1;?></span>
                                      </div> 
                                    </div>
                                  </div>
                                </div> 
                                <?php else : ?>
                                  <div class="info-box">
                                      <div class="overlay dark">
                                      <i class="fas fa-2x fa-sync-alt fa-spin"></i>
                                      </div>
                                  </div>
                                  <center>
                                  <span class="badge rounded-pill bg-warning">Wait Approved</span>  
                                   <p class="card-text"><?php echo $description1; ?></p> 
                             
                                  </br>  
                                  <div id="feedback"> 
                                    <button type="button" class="btn btn-info bg-gradient-info"
                                    data-toggle="modal" data-target="#feedback-modal"><i class="fa fa-plus"></i>&nbsp;&nbsp;Approved
                                    </button> 
                                   </div>   </center>
                                </br>
                              <?php endif; ?> 
 
            </form> 
                            </div>
                        </div>  
                  </div>   
          </div>
        </div>
  </div>
</div>
<script> 
</script>
<script>
$(document).ready(function(){
$("#dept_id").select2();
}); 
$(document).ready(function() {
$("#facilitator_id").select2();
}); 
$(document).ready(function() {
$("#leader_id").select2();
}); 
$(document).ready(function() {
$("#secretary_id").select2();
}); 
$(document).ready(function() {
$("#teams_member").select2();
});
	</script>
  
<script> 
$('#dept_id').prop('disabled', true);
$('#facilitator_id').prop('disabled', true);
$('#leader_id').prop('disabled', true);
$('#teams_member').prop('disabled', true);
$('#secretary_id').prop('disabled', true);
	</script>
<style>
	img#cimg{
		height: 15vh;
		width: 12vh;
		/*object-fit: cover; 
		border-radius: 100% 100%;*/
	}
</style> 
<script type="text/javascript">  
$(document).ready(function() {
    var table = $('#sortable').DataTable( {
        responsive: true,
        sDom: 'lrtip',
        bPaginate: false,
    } );
 
    new $.fn.dataTable.FixedHeader( table );
} );
</script>

<script>
	$('#manage-team').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_team',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast('Team successfully saved',"success");
					setTimeout(function(){
						location.href = 'index.php?page=team_list'
					},2000)
				}
			}
		})
	})
</script>
<script type="text/javascript"> 

	function displayImg(input,_this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cimg').attr('src', e.target.result);
	        }

	        reader.readAsDataURL(input.files[0]);
	    }
	}
</script>