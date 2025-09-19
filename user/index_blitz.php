<!DOCTYPE html>
<html lang="en"> 
<meta name="viewport"  charset="UTF-8" content="width=device-width, initial-scale=1.0" >
	<link rel="shortcut icon" href="../assets/img/logo.ico">
<?php session_start() ?>
<?php 
	if(!isset($_SESSION['login_id']))
	    header('location:login.php');
    include 'db_connect.php';
    ob_start();
    
  if(!isset($_SESSION['system'])){

    $system = $conn->query("SELECT * FROM system_settings")->fetch_array();
    foreach($system as $k => $v){
      $_SESSION['system'][$k] = $v;
    }
  }
  ob_end_flush();

  $pages=0;
	 include 'header.php' 
?>
<style>

  
body {
  animation: fadeInAnimation ease 3s;
  animation-iteration-count: 1;
  animation-fill-mode: forwards;

  transition: opacity 0.3s ease-in-out, transform 0.3s ease-in-out;
}

@keyframes fadeInAnimation {
  0% {
    opacity: 0;
  }
  100% {
    opacity: 1;
  }
}

html, body {
  margin-top: 10px;
  margin-bottom: 100px; 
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
  margin-left: 10px;
  height: 80%; } 
}

 @media screen and (max-width: 768px) {
  body {
  margin-top: 10px;
  margin-bottom: 10px;
  margin-right: 10px;
  margin-left: 10px;
  height: 80%; } 
}
 @media screen and (max-width: 900px) {
  body {
  margin-top: 10px;
  margin-bottom: 10px;
  margin-right: 10px;
  margin-left: 10px;
  height: 80%; } 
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
 
.modal-open .select2-dropdown {
z-index: 10060;
}

.modal-open .select2-close-mask {
z-index: 10055;
}

.row-full{
 width: 100vw;
 position: relative;
 margin-left: -51vw;  
 left: 50%;
}
</style> 
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script> 
  

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.2.1.js"></script>

<script>
$(document).ready(function(){
	$(".icon-input-btn").each(function(){
        var btnFont = $(this).find(".btn").css("font-size");
        var btnColor = $(this).find(".btn").css("color");
      	$(this).find(".fa").css({'font-size': btnFont, 'color': btnColor});
	}); 
});
</script>
 
  </script>
<?php // $pages = $_GET['pages'];?>
 <body class="fadeInAnimation">
	<?php  include 'navbar.php'; ?>
  <br>  
                <?php 
                        $teams = $conn->query("SELECT * FROM company WHERE company_id='".$_SESSION['login_company_id']."'");
                        while($rbw= $teams->fetch_assoc()):
                                $company_id=$rbw['company_id'];
                        ?>
                        
            
  Welcome <b><?php echo $_SESSION['login_username'];?></b>, <b style="color:green"><?php echo $rbw['company_sub_name'] ?> </b>
    <!-- Main content --> 
                   <?php endwhile; ?> 
      <div class="container-fluid scrollable"  style="margin-left:10px" >
          <div class="row-full">
            <?php 
              $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
              if(!file_exists($page.".php")){
                  include '404.html';
              }else{
                //preg_replace('~^[\'"]?(.*?)[\'"]?$~', '$1', $string); 
               // trim(preg_replace('/ +/', ' ', preg_replace('/[^A-Za-z0-9 ]/', ' ', urldecode(html_entity_decode(strip_tags(strtoupper($page)))))))
               echo "<title>".htmlspecialchars(trim(preg_replace('/ +/', ' ', preg_replace('/[^A-Za-z0-9 ]/', ' ', urldecode(html_entity_decode(strip_tags(strtoupper($page))))))))."</title>";
                include $page.'.php'; 
                }
              ?>
          </div> 
      </div> 
<?php include 'footer.php' ?>
</div>   

 
<script>
</script>

<script>
$('country').on('select2:open', function(e){
    $('.myModal').parent().css('z-index', 99999);
});
</script>

</section>
<script type="text/javascript">
 /* $(document).ready(function(){     
   $("#teams_id").change(function(){         
     //    $("#loader").show();         
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'select_teams.php',
             data: {teams:getUserID},
             success: function(data){
              // $("#loader").hide();
               $("#leader_id").html(data);
             }
           });
         }
         else
         {
           $("#customer-data").html('');
           //$("#employee").hide();
         }
     });
     
   })*/
	</script>
  
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
 
 <script>
  /* $(document).ready(function(){     
     $("#teams_id").change(function(){         
     //    $("#loader").show();         
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-teams.php',
             data: {teams:getUserID},
             success: function(data){
              // $("#loader").hide();
               $("#employee-data").html(data);
             }
           });
         }
         else
         {
           $("#customer-data").html('');
           //$("#employee").hide();
         }
     });
     
   });*/
 </script>
  
<script>
 $(document).ready(function(){     
     $("#project_idx").change(function(){         
     //    $("#loader").show();         
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-list-project.php',
             data: {project:getUserID},
             success: function(data){
              // $("#loader").hide();
               $("#project-data").html(data);
             }
           });
         }
         
     });
     
   })
 </script>
<script> 
 $(document).ready(function(){     
     $("#teams_id").change(function(){         
     //    $("#loader").show();         
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-team-list.php',
             data: {teams:getUserID},
             success: function(data){
              // $("#loader").hide();
               $("#employee-data").html(data);
             }
           });
         }
         
     });
     
   })
    </script>
  
  
<script> 
 $(document).ready(function(){     
     $("#project_namex").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-project-list.php',
             data: {projects:getUserID},
             success: function(data){ 
               $("#project_id").val(data);  
             }
           });
         } 
     }); 
   })
 </script>
  
<script> 
$(document).ready(function(){     
    $("#project_namex").change(function(e){     
        var getUserID = $(this).val();         
        if(getUserID != '') 
        {
          $.ajax({
            type: 'POST',
            url:"ajax-do-date-plan.php",
            data: {projects:getUserID},
            success: function(data){   
            $('#d_plan').val(data); 
            }
          });
        } 
    }); 
  })
</script> 

<script> 
$(document).ready(function(){     
    $("#project_namex").change(function(e){     
        var getUserID = $(this).val();         
        if(getUserID != '') 
        {
          $.ajax({
            type: 'POST',
            url:"ajax-do-date-a-plan.php",
            data: {projects:getUserID},
            success: function(data){   
            $('#a_plan').val(data); 
            }
          });
        } 
    }); 
  })
</script> 
<script> 
$(document).ready(function(){     
    $("#project_namex").change(function(e){     
        var getUserID = $(this).val();         
        if(getUserID != '')
        {
          $.ajax({
            type: 'POST',
            url:"ajax-do-date-do.php",
            data: {projects:getUserID},
            success: function(data){   
            $('#d_do').val(data); 
            }
          });
        } 
    }); 
  })
</script>
<script> 
 $(document).ready(function(){     
     $("#project_namex").change(function(e){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url:"ajax-do-date-check.php",
             data: {projects:getUserID},
             success: function(data){   
             $('#d_check').val(data); 
             }
           });
         } 
     }); 
   })
 </script>
<script> 
 $(document).ready(function(){     
     $("#project_namex").change(function(e){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url:"ajax-do-date-final.php",
             data: {projects:getUserID},
             success: function(data){   
             $('#d_final').val(data); 
             }
           });
         } 
     }); 
   })
 </script>
  
 <script> 
 $(document).ready(function(){     
     $("#project_namex").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-do-project-action.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#d_action").val(data);   
             }
           });
         } 
     }); 
   })
 </script> 

 
<script> 
 $(document).ready(function(){     
     $("#project_namex").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-y-project-action.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#x_kpi").val(data);   
             }
           });
         } 
     }); 
   })
 </script> 
 
<script> 
 $(document).ready(function(){     
     $("#project_namex").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-unit-project-action.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#x_unit").val(data);   
             }
           });
         } 
     }); 
   })
 </script>  
 
<script> 
 $(document).ready(function(){     
     $("#project_namex").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-baseline-project-action.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#x_baseline").val(data);   
             }
           });
         } 
     }); 
   })
 </script>  
 
<script> 
 $(document).ready(function(){     
     $("#project_namex").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-target-project-action.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#x_target").val(data);   
             }
           });
         } 
     }); 
   })
 </script>  

<script> 
 /**/
 $(document).ready(function(){     
     $("#project_namex").change(function(){         
     //    $("#loader").show();         
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-x-problem.php',
             data: {projects:getUserID}, 
             success: function(data){
              // $("#loader").hide();
               $("#x_problem_data").html(data);
             }
           });
         }
         
     });
     
   })
    </script>

    
<script> 
 /**/
 $(document).ready(function(){     
     $("#project_namex").change(function(){         
     //    $("#loader").show();         
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-x-when.php',
             data: {projects:getUserID},
             success: function(data){
              // $("#loader").hide();
               $("#x_when_data").html(data);
             }
           });
         }
         
     });
     
   })
    </script>

<script> 

 $(document).ready(function(){     
     $("#project_namex").change(function(){         
     //    $("#loader").show();         
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-x-action.php',
             data: {projects:getUserID},
             success: function(data){
              // $("#loader").hide();
               $("#x_action_data").html(data);
             }
           });
         }
         
     });
     
   }) /**/
    </script>
<script> 
 /**/
 $(document).ready(function(){     
     $("#project_namex").change(function(){         
     //    $("#loader").show();         
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-x-no.php',
             data: {projects:getUserID},
             success: function(data){
              // $("#loader").hide();
               $("#x_no_data").html(data);
             }
           });
         }
         
     });
     
   })
    </script>
  <script> 
 /**/
 $(document).ready(function(){     
     $("#project_namex").change(function(){         
     //    $("#loader").show();         
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-x-improvement.php',
             data: {projects:getUserID},
             success: function(data){
              // $("#loader").hide();
               $("#x_improvement_data").html(data);
             }
           });
         }
         
     });
     
   })
    </script>
<!--
<script> 
 $(document).ready(function(){     
     $("#project_namex").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-target-x-no.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#x_no").val(data);   
             }
           });
         } 
     }); 
   })
 </script> 
 
<script> 
 $(document).ready(function(){     
     $("#project_namex").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-target-x-problem.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#x_problem").val(data);   
             }
           });
         } 
     }); 
   })
 </script> 
 
<script> 
 $(document).ready(function(){     
     $("#project_namex").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-target-x-improvement.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#x_improvement").val(data);   
             }
           });
         } 
     }); 
   })
 </script> 

 
<script> 
 $(document).ready(function(){     
     $("#project_namex").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-target-x-when.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#x_when").val(data);   
             }
           });
         } 
     }); 
   })
 </script> -->

 <!-- -->
 <!-- PLAN -->

 
<script> 
 $(document).ready(function(){     
     $("#project_namex_plan").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-project-list.php',
             data: {projects:getUserID},
             success: function(data){ 
               $("#project_id").val(data);  
             }
           });
         } 
     }); 
   })
 </script>
 <script> 
 $(document).ready(function(){     
     $("#project_namex_plan").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-plan-desc-list.php',
             data: {projects:getUserID},
             success: function(data){ 
               $("#desc_plan").val(data);  
             }
           });
         } 
     }); 
   })
 </script>
<script> 
 $(document).ready(function(){     
     $("#project_namex_plan").change(function(e){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url:"ajax-plan-date-plan.php",
             data: {projects:getUserID},
             success: function(data){   
             $('#schedule_plan').val(data); 
             }
           });
         } 
     });  
   })
 </script>
  
<script> 
 $(document).ready(function(){     
     $("#project_namex_plan").change(function(e){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url:"ajax-plan-date-do.php",
             data: {projects:getUserID},
             success: function(data){   
             $('#schedule_do').val(data); 
             }
           });
         } 
     }); 
   })
 </script>
  
<script> 
 $(document).ready(function(){     
     $("#project_namex_plan").change(function(e){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url:"ajax-plan-date-check.php",
             data: {projects:getUserID},
             success: function(data){   
             $('#schedule_action').val(data); 
             }
           });
         } 
     }); 
   })
 </script>
  
<script> 
 $(document).ready(function(){     
     $("#project_namex_plan").change(function(e){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url:"ajax-plan-date-final.php",
             data: {projects:getUserID},
             success: function(data){   
             $('#schedule_final').val(data); 
             }
           });
         } 
     }); 
   })
 </script>

<!-- XX-->
<script> 
 $(document).ready(function(){     
     $("#project_namex_y").change(function(e){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url:"ajax-y-pro-monitoring.php",
             data: {projects:getUserID},
             success: function(data){   
             $('#project_id').val(data); 
             }
           });
         } 
     }); 
   })
 </script>

<script> 
 $(document).ready(function(){     
     $("#project_namex_y").change(function(){         
     //    $("#loader").show();         
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'action-form-y-monitoring-target.php',
             data: {project_id:getUserID},
             success: function(data){
              // $("#loader").hide();
               $("#target-data").html(data);
             }
           });
         }
         
     });
     
   })
    </script>

<script> 
 /*$(document).ready(function(){     
     $("#project_namex_y").change(function(){         
     //    $("#loader").show();         
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'action-form-y-monitoring-chart.php',
             data: {project_id:getUserID},
             success: function(data){
              // $("#loader").hide();
               $("#y-data").html(data);
             }
           });
         }
         
     });
     
   })*/
    </script>

    
<script>   
  /* $(document).ready(function(){     
     $("#project_namex_y").change(function(e){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url:"action-form-y-monitoring-project-y.php",
             data: {projects:getUserID},
             success: function(data){   
             $('#project_y').val(data); 
             }
           });
         } 
     }); 
   })*/
</script>

<script> 
 /**/
 $(document).ready(function(){     
     $("#project_namex_final").change(function(e){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url:"ajax-final-project-baseline.php",
             data: {projects:getUserID},
             success: function(data){   
             $('#xf_baseline').val(data); 
             }
           });
         } 
     }); 
   })
 </script>
 
<script> /* */
 $(document).ready(function(){     
    $("#project_namex_final").change(function(e){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url:"ajax-final-project-unit.php",
             data: {projects:getUserID},
             success: function(data){   
             $('#xf_unit').val(data); 
             }
           });
         } 
     }); 
   })
 </script>
 
<script> 
$(document).ready(function(){     
     $("#project_namex_final").change(function(e){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url:"ajax-final-project-y.php",
             data: {projects:getUserID},
             success: function(data){   
             $('#xf_project').val(data); 
             }
           });
         } 
     }); 
   })/**/
 </script> 
 
<script> 
$(document).ready(function(){     
     $("#project_namex_final").change(function(e){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url:"ajax-final-project-target.php",
             data: {projects:getUserID},
             success: function(data){   
             $('#xf_target').val(data); 
             }
           });
         } 
     }); 
   })/**/
 </script>
 <script> 
$(document).ready(function(){     
     $("#project_namex_final").change(function(e){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url:"ajax-x-nos-check.php",
             data: {projects:getUserID},
             success: function(data){   
             $('#nos').html(data); 
             }
           });
         } 
     }); 
   })/**/
 </script>
 <script> 
$(document).ready(function(){     
     $("#project_namex_final").change(function(e){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url:"ajax-x-standar-check.php",
             data: {projects:getUserID},
             success: function(data){   
             $('#standar').html(data); 
             }
           });
         } 
     }); 
   })/**/
 </script>
 
 <script> 

 $(document).ready(function(){     
     $("#project_namex_final").change(function(e){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url:"ajax-x-descrip-check.php",
             data: {projects:getUserID},
             success: function(data){   
             $('#descrip').html(data); 
             }
           });
         } 
     }); 
   }) 
 </script>

 
 <script> 
 /*$(document).ready(function(){     
     $("#project_namex_final").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST', 
             url: 'ajax-x-standar-check.php', 
             data: {projects:getUserID},
             dataType: 'html',
             success: function(data){ 
               $("#standar").val(data);  
             }
           });
         } 
     }); 
   })
 </script>

<script> 
 /*$(document).ready(function(){     
     $("#project_namex_final").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST', 
             url: 'ajax-x-descrip-check.php', 
             data: {projects:getUserID},
             dataType: 'html',
             success: function(data){ 
               $("#descrip").val(data);  
             }
           });
         } 
     }); 
   })*/
 </script>
<script> 
 /*$(document).ready(function(){     
     $("#project_namex").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-saction-list.php',
             data: {projects:getUserID},
             success: function(data){   
               $("#schedule_action").val(data);  
             }
           });
         } 
     }); 
   })*/
 </script>
 
<script> 
 /*$(document).ready(function(){     
     $("#project_namex").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-sfinal-list.php',
             data: {projects:getUserID},
             success: function(data){   
               $("#schedule_final").val(data);  
             }
           });
         } 
     }); 
   })*/
 </script> 
 
 <script> 
 $(document).ready(function(){     
     $("#project_ednamex").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-edit-plan-sub.php',
             data: {projects:getUserID},
             success: function(data){   
               $("#p_kpi").val(data);
             }
           });
         } 
     }); 
   })
 </script>
 <script>
  
 $(document).ready(function(){     
     $("#project_namex").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-project-desc-list.php',
             data: {projects:getUserID},
             success: function(data){  
               $("#desc_plan2").val(data);
             }
           });
         } 
     }); 
   })
 /*$(document).ready(function(){     
     $("#teams_id").change(function(){         
     //    $("#loader").show();         
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-list-team.php',
             data: {teams:getUserID},
             success: function(data){
              // $("#loader").hide();
               $("#employee-data").html(data);
             }
           });
         }
         else
         {
           $("#employee-data").html('');
           //$("#employee").hide();
         }
     });
     
   })*/
 </script>
<script> 
 $(document).ready(function(){     
     $("#employee_id").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-user-list.php',
             data: {employee_id:getUserID},
             success: function(data){   
               $("#emp_id").val(data);  
             }
           });
         } 
     }); 
   })
 </script>
 
<script> 
 $(document).ready(function(){     
     $("#employee_id").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-email-list.php',
             data: {employee_id:getUserID},
             success: function(data){   
               $("#email").val(data);  
             }
           });
         } 
     }); 
   })
 </script>
 
<!--CHECK -->
<script> 
 $(document).ready(function(){     
     $("#project_name_check").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-check-date-plan.php',
             data: {projects:getUserID},
             success: function(data){   
               $("#p_plan").val(data);  
             }
           });
         } 
     }); 
   })
 </script>
 
<script> 
 $(document).ready(function(){     
     $("#project_name_check").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-check-date-do.php',
             data: {projects:getUserID},
             success: function(data){   
               $("#p_do").val(data);   
             }
           });
         } 
     }); 
   })
 </script>
 
<script> 
 $(document).ready(function(){     
     $("#project_name_check").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-check-date-check.php',
             data: {projects:getUserID},
             success: function(data){   
               $("#p_check").val(data);   
             }
           });
         } 
     }); 
   })
 </script>

<script> 
 $(document).ready(function(){     
     $("#project_name_check").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-check-date-final.php',
             data: {projects:getUserID},
             success: function(data){   
               $("#p_final").val(data);   
             }
           });
         } 
     }); 
   })
 </script>
 
<script> 
 $(document).ready(function(){     
     $("#project_name_check").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-check-date-a-plan.php',
             data: {projects:getUserID},
             success: function(data){   
               $("#a_plan").val(data);   
             }
           });
         } 
     }); 
   })
 </script>

<script> 
 $(document).ready(function(){     
     $("#project_name_check").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-check-date-a-do.php',
             data: {projects:getUserID},
             success: function(data){   
               $("#a_do").val(data);   
             }
           });
         } 
     }); 
   })
 </script>

 <script>  
 $(document).ready(function(){     
     $("#project_name_check").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-check-project-y.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#project_y").val(data);   
             }
           });
         } 
     }); 
   })
 </script>
 <script> 
 $(document).ready(function(){     
     $("#project_name_check").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-check-project-unit.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#project_unit").val(data);   
             }
           });
         } 
     }); 
   })
 </script>
 <script> 
 $(document).ready(function(){     
     $("#project_name_check").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-check-project-baseline.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#project_baseline").val(data);   
             }
           });
         } 
     }); 
   })
 </script>
 <script> 
 $(document).ready(function(){     
     $("#project_name_check").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-check-project-target.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#project_target").val(data);   
             }
           });
         } 
     }); 
   })
 </script>
 
 <script> 
 $(document).ready(function(){     
     $("#project_name_check").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-check-project.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#project_id").val(data);   
             }
           });
         } 
     }); 
   })
 </script>
<!--FINAL -->
 
 <script> 
 $(document).ready(function(){     
     $("#project_namex_final").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-finaly-project-y.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#project_y").val(data);   
             }
           });
         } 
     }); 
   })
 </script>
 <script> 
 $(document).ready(function(){     
     $("#project_namex_final").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-finaly-project-unit.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#project_unit").val(data);   
             }
           });
         } 
     }); 
   })
 </script>
 <script> 
 $(document).ready(function(){     
     $("#project_namex_final").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-finaly-project-baseline.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#project_baseline").val(data);   
             }
           });
         } 
     }); 
   })
 </script>
 <script> 
 $(document).ready(function(){     
     $("#project_namex_final").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-finaly-project-target.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#project_target").val(data);   
             }
           });
         } 
     }); 
   })
 </script>
 
 <script> 
 $(document).ready(function(){     
     $("#project_namex_final").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-final-project-result.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#project_result").val(data);   
             }
           });
         } 
     }); 
   })
 </script>

<script> 
 $(document).ready(function(){     
     $("#project_namex_final").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-final-project-achievement.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#project_achievement").val(data);   
             }
           });
         } 
     }); 
   })
 </script>
 <script> 
 $(document).ready(function(){     
     $("#project_namex_final").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-project-list.php',
             data: {projects:getUserID},
             success: function(data){ 
               $("#project_id").val(data);  
             }
           });
         } 
     }); 
   })
 </script>
 <!--
 <script> 
 $(document).ready(function(){     
     $("#project_namex_final").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-final-cost-before.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#cost_before").val(data);   
             }
           });
         } 
     }); 
   }) 
 </script>

 
<script> 
 $(document).ready(function(){     
     $("#project_namex_final").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-final-cost-after.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#cost_after").val(data);   
             }
           });
         } 
     }); 
   }) 
 </script>
 
<script> 
 $(document).ready(function(){     
     $("#project_namex_final").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST',
             url: 'ajax-final-cost-saving.php',
             data: {projects:getUserID},
             success: function(data){    
               $("#cost_saving").val(data);   
             }
           });
         } 
     }); 
   }) 
 </script>-->
 <!--
 <script> 
 $(document).ready(function(){     
     $("#project_namex_final").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST', 
             url: 'ajax-final-project-f-project.php', 
             data: {projects:getUserID}, 
             dataType: 'html',
             success: function(data){  
               $("#f_project").html(data);  
             }
           });
         } 
     }); 
   })
 </script>
 
 <script> 
 $(document).ready(function(){     
     $("#project_namex_final").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST', 
             url: 'ajax-final-project-f-unit.php', 
             data: {projects:getUserID}, 
             dataType: 'html',
             success: function(data){  
               $("#f_unit").html(data);  
             }
           });
         } 
     }); 
   })
 </script>
 
 <script> 
 $(document).ready(function(){     
     $("#project_namex_final").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST', 
             url: 'ajax-final-project-f-baseline.php', 
             data: {projects:getUserID}, 
             dataType: 'html',
             success: function(data){  
               $("#f_baseline").html(data);  
             }
           });
         } 
     }); 
   })
 </script>
 
 <script> 
 $(document).ready(function(){     
     $("#project_namex_final").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST', 
             url: 'ajax-final-project-f-target.php', 
             data: {projects:getUserID}, 
             dataType: 'html',
             success: function(data){  
               $("#f_target").html(data);  
             }
           });
         } 
     }); 
   })
 </script>
 -->
 <script> 
 $(document).ready(function(){     
     $("#project_namex_final").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST', 
             url: 'ajax-final-project-day.php', 
             data: {projects:getUserID},
             dataType: 'html',
             success: function(data){  
               $("#day").html(data);  
             }
           });
         } 
     }); 
   })
 </script>
  
 <script> 
 $(document).ready(function(){     
     $("#project_namex_final").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST', 
             url: 'ajax-final-project-month.php', 
             data: {projects:getUserID},
             dataType: 'html',
             success: function(data){ 
               $("#month").html(data);   
             }
           });
         } 
     }); 
   })
 </script>
  
 <script> 
 $(document).ready(function(){     
     $("#project_namex_final").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST', 
             url: 'ajax-final-project-dayname.php', 
             data: {projects:getUserID},
             dataType: 'html',
             success: function(data){ 
               $("#dayname").html(data);   
             }
           });
         } 
     }); 
   })
 </script>
 <script> 
 $(document).ready(function(){     
     $("#project_namex_final").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST', 
             url: 'ajax-final-project-cal.php', 
             data: {projects:getUserID},
             dataType: 'html',
             success: function(data){ 
               $("#cal").val(data);  
             }
           });
         } 
     }); 
   })
 </script>
 <script> 
 $(document).ready(function(){     
     $("#project_namex_final").change(function(){     
         var getUserID = $(this).val();         
         if(getUserID != '')
         {
           $.ajax({
             type: 'POST', 
             url: 'ajax-final-project-date.php', 
             data: {projects:getUserID},
             dataType: 'html',
             success: function(data){ 
               $("#tgl1").val(data);  
             }
           });
         } 
     }); 
   })
 </script>
<script>
$(document).ready(function () { 
  $(".animation").addClass("animated shake");
});
</script> 
</body>
</html>
