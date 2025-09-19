<?php include 'db_connect.php' ?>
<style>
<?php   $pages=7; ?>
	label span { color: grey; }
</style>
<style>
  /*body {
  font: 90%/1.45em "Helvetica Neue", HelveticaNeue, Verdana, Arial, Helvetica, sans-serif;
  margin: 0;
  padding: 0;
  color: #333;
  background-color: #fff;
}

.card  {
  border: 2px solid #3E7DC0; font-size: 0.9em; 
  
} 

table td {
word-break: break-word;
vertical-align: top;
white-space: normal !important;
}
th {
background-color: steelblue;
color: white;
}   */
</style> 
<style>
    /* Slideshow container */
.slideshow-container {
  position: relative;
  background: #e1f1ff;
}

/* Slides */
.mySlides {
  display: none;
  padding: 80px;
  text-align: center;
}

/* Next & previous buttons */
.prev, .next {
  cursor: pointer;
  position: absolute;
  top: 50%;
  width: auto;
  margin-top: -30px;
  padding: 16px;
  color: #888;
  font-weight: bold;
  font-size: 20px;
  border-radius: 0 3px 3px 0;
  user-select: none;
}

/* Position the "next button" to the right */
.next {
  position: absolute;
  right: 0;
  border-radius: 3px 0 0 3px;
}

/* On hover, add a black background color with a little bit see-through */
.prev:hover, .next:hover {
  background-color: rgba(0,0,0,0.8);
  color: white;
}

/* The dot/bullet/indicator container */
.dot-container {
  text-align: center;
  padding: 20px;
  background: #ddd;
}

/* The dots/bullets/indicators */
.dot {
  cursor: pointer;
  height: 15px;
  width: 15px;
  margin: 0 2px;
  background-color: #bbb;
  border-radius: 50%;
  display: inline-block;
  transition: background-color 0.6s ease;
}

/* Add a background color to the active dot/circle */
.active, .dot:hover {
  background-color: #717171;
}

.myinput{
  width: 100px;
    background: #ffffff; 
}
.mytext {
  width: 100px;
  border: 0;
  background: #ebf2df;
}
span {
  display: inline-block;
}
.form-control {
    border: 1;
    background: #ffffff; 
}
/* Add an italic font style to all quotes */
q {font-style: italic;}

/* Add a blue color to the author */
.author {color: cornflowerblue;}
/*.badge {
  background-color: #bbe45f;
  color: white;
  padding: 4px 8px;
  text-align: center;
  border-radius: 5px;
}*/ 
</style>
<?php 
$teams = $conn->query("SELECT * FROM company WHERE company_id='".$_SESSION['login_company_id']."'");
while($rbw= $teams->fetch_assoc()):  ?>
<h5><label type="text" name="company_id"><span><?php echo $rbw['company_sub_name'] ?></span></label></h5>
<?php endwhile; ?>

<!--<div class="card-columns">
  <div class="card bg-info"> 
    <div class="card-header">
    <?php echo mb_strtoupper($row['teams_name'],'UTF-8'); ?>
    </div>
    <div class="card bg-default">
            <div class="card-body text-center"><?php echo mb_strtoupper($row['dept_name'],'UTF-8'); ?>
            <p class="card-text"> <?php echo mb_strtoupper($row['date_created'],'UTF-8'); ?> </p>
            </div>
    </div> 
  </div> 
</div>-->

<div class="col-lg-12">
	<div class="row">
		<div class="col-md-12">
        <?php if($_SESSION['login_jabatan'] == 206): ?> 
           <div class="card card-grey">
                <div class="card-header  text-white" style="background-color:MediumSeaGreen; color: yellow !important">
                    <div class="card-tools">
                    <a class="btn btn-block btn-sm btn-info btn-flat border-primary" href="./index_mng.php?page=new_team"><i class="fa fa-plus"></i> New Team</a>
                    </div>	
                </div>
            </div><!-- -->
            <?php endif; ?>
        </div> 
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
                        LEFT JOIN company e ON e.company_id=a.company_id WHERE a.approve1<>0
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
    ?>
<!-- Full-width slides/quotes -->
<div class="container">
<div class="slideshow-container">
<div class="mySlides">   
<div class="container-fluid">
    <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">   
    <div class="col-md-12">
        <div class="row"> 
            <div class="col-12 col-sm-8 col-md-12"> 
             <div class="info-box"  style="text-align: right; background-color:#ebf2df;" > 
                <div class="info-box-content">  
                        <div class="input-group input-group-sm mb-3"> 
                            <div class="input-group-prepend">
                                 <span class="input-group-text mytext" id="basic-addon3">Team Name</span>
                             </div>
                                 <input type="text" class="form-control myinput" id="basic-url" aria-describedby="basic-addon3" value="<?php echo $teams_name;?>" readonly>
                         </div>   
                        <div class="input-group input-group-sm mb-3"> 
                            <div class="input-group-prepend">
                                 <span class="input-group-text mytext">Slogan Team</span>  
                            </div>
                                <textarea type="text" class="form-control" name="slogan_teams" id="slogan_teams" value="<?php echo $slogan_teams;?>" readonly required="required"><?php echo $slogan_teams; ?></textarea>
                        </div>   
                        <div class="input-group input-group-sm mb-3">
                            <div class="input-group-prepend">
                                <span for=""  class="input-group-text mytext">Departemen</span> 
                            </div>
                            <?php $qry1 = $conn->query("SELECT *  FROM m_dept WHERE dept_id='$dept_id'"); 
                                while($row1= $qry1->fetch_assoc()): ?>
                              <input type="text" class="form-control" name="teams_name" id="teams_name" value="<?php echo mb_strtoupper($row1['dept_name'],'UTF-8'); ?>" required="required">
                               <?php endwhile; ?> 
                            </div>  
                            <div class="input-group input-group-sm mb-3">
                            <div class="input-group-prepend">
                                <span  for="" class="input-group-text mytext">Facilitator</span> 
                            </div> 
                            <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$facilitator_id'"); 
                                while($row1= $qry1->fetch_assoc()): ?> 
                              <input type="text" class="form-control" name="teams_name" id="teams_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required">
                              <?php endwhile; ?> 
                          </div>   
                          <div class="input-group input-group-sm mb-3">
                            <div class="input-group-prepend"> 
                              <span for="" class="input-group-text mytext">Leader</span>
                            </div> 
                            <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$leader_id'"); 
                                while($row1= $qry1->fetch_assoc()): ?> 
                               <input type="text" class="form-control" name="teams_name" id="teams_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required"> 
                              <?php endwhile; ?> 
                         </div>  
                         <div class="input-group input-group-sm mb-3">
                            <div class="input-group-prepend"> 
                              <span for="" class="input-group-text mytext" style="text-align: right; background-color:#ebf2df;">Secretary</span>
                            </div>
                            <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$secretary_id'"); 
                                while($row1= $qry1->fetch_assoc()): ?> 
                              <input type="text" class="form-control" name="teams_name" id="teams_name" value="<?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?>" required="required">
                              <?php endwhile; ?> 
                        </div> 
                        <div class="input-group input-group-sm mb-3">
                            <div class="input-group-prepend"> 
                            <span for="" class="input-group-text mytext" style="text-align: right; background-color:#ebf2df;">Member</span>  
                            </div>   
                            <textarea class="form-control"  cols="5" rows="5" aria-label="With textarea">
                                <?php   
                                        $result = mysqli_query($conn,"SELECT *  FROM team_list WHERE teams_id='$teams_id'");
                                            $i=1;
                                            while($rows = mysqli_fetch_array($result)) {
                                            $mark=explode(',', $rows['teams_member']); 
                                                foreach($mark as $out) {
                                                    echo $i++.".".$out.'&#13;&#10;';
                                                }
                                            }
                                    ?></textarea>
                            </div>  
                          </div>  
                <div class="col">    
                    <div class="col-md-12">  
                            <div class="form-group">   
                                  <div class="input-group mb-6 row">  
                                    <img class="card-img"  width="200" height="300"  src="assets/uploads/tim/<?php echo $file_dok; ?>" alt="<?php echo $file_dok; ?>" >
                                  <!--   <img src="assets/uploads/no-image-available.png" alt="" id="cimg" class="img-fluid img-thumbnail">-->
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

<?php endwhile; ?>   
<a class="prev" onclick="plusSlides(-1)">&#10094;</a>
<a class="next" onclick="plusSlides(1)">&#10095;</a>
</div>

<!-- Dots/bullets/indicators -->
<div class="dot-container">
    <?php
        $sql = "SELECT * FROM team_list";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) { 
        while($row = $result->fetch_assoc()) { 
            $myid = $row["id"] ;  ?>
             <span class="dot" onclick="currentSlide(<?php echo $myid?>)"></span> 
    <?php }
            } ?> 
</div> 
</div> 
<script>  
$(document).ready(function() {
 var collapsedGroups = {};

    var table = $('#example').DataTable({
      responsive: true,
	    bFilter: false, 
      order: [[2, 'asc']],
      rowGroup: {
        // Uses the 'row group' plugin
        dataSrc: 1,
        startRender: function (rows, group) {
            var collapsed = !!collapsedGroups[group];

            rows.nodes().each(function (r) {
                r.style.display = collapsed ? 'none' : '';
            });    

            // Add category name to the <tr>. NOTE: Hardcoded colspan
            return $('<tr/>')
                .append('<td colspan="8">' + group + ' (' + rows.count() + ')</td>')
                .attr('data-name', group)
                .toggleClass('collapsed', collapsed);
        }
      }
    });

   $('#example tbody').on('click', 'tr.group-start', function () {
        var name = $(this).data('name');
        collapsedGroups[name] = !collapsedGroups[name];
        table.draw(false);
    });  
  
});
/*new DataTable('#list', {
    responsive: true,
	bFilter: false, 
    lengthChange : false,
    rowReorder: {
        selector: 'td:nth-child(2)'
    }
});*/
/*
$(document).ready(function() {
    var table = $('#example').DataTable( {
        responsive: true
    } );
 
    new $.fn.dataTable.FixedHeader( table );
} );*/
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
/*	$(document).ready(function(){
		$('#list').dataTable()
	
	$('.delete_team').click(function(){
	_conf("Are you sure to delete this Team?","delete_team",[$(this).attr('data-id')])
	})
	})
	function delete_team($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_team',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){
						location.reload()
					},1500)

				}
			}
		})
	}*/
</script>