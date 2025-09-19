<style>
 /* 
html {
  margin: 0;
  padding: 0;
  height: calc(10% - 10px);  
  font-family: 'Poppins', sans-serif; 
}*/
</style>
 <?php 
require_once('db_connect.php');
 
//if(isset($_GET['teams_id']) && is_numeric($_GET['customer_id']))
if(isset($_POST['teams']))
{ 
    $teams = strip_tags($_POST['teams']); 
	$qry = "SELECT  *  FROM  team_list a    
 	WHERE a.teams_id='$teams'  GROUP BY a.teams_id";
 
	 $rs = $conn->query($qry);
 
	 while($row = $rs->fetch_array(MYSQLI_ASSOC)): 

        $createTable = ' ';

        $facilitator_id=$row['facilitator_id'];        
        $management_id=$row['management_id'];        
        $secretary_id=$row['secretary_id'];        
        $leader_id=$row['leader_id'];        
        $emp1=$row['emp1'];        
        $emp2=$row['emp2'];
        $emp3=$row['emp3'];        
        $emp4=$row['emp4'];     
        $emp5=$row['emp5'];
        $emp6=$row['emp6'];        
        $emp7=$row['emp7'];
        $emp8=$row['emp8'];        
        $emp9=$row['emp9'];     
        $emp10=$row['emp10'];

        $createTable = ''; 
        
        $createTable .= '<div class="col-md-12 p-2 border" style="color:#0071BC">';
        $createTable .= '<div class="row">   ';
        $createTable .= '<div class="col-md-12"> ';
        $createTable .= '<div class="form-control">';
        $createTable .= '<div class="row">  ';
        $createTable .= '<div id="div_1" class="col-md-3 foo">';
        $createTable .= '<div class="form-control"> ';
        $teams1 = $conn->query("SELECT * FROM teams_sheet a 
                            LEFT JOIN employee b ON a.emp=b.employee_id 
                            LEFT JOIN level_emp c ON c.level_id=a.level_emp 
                            WHERE   a.teams_id='$teams' and b.employee_id  ='$management_id' 
                            GROUP BY b.employee_id
                            ORDER BY a.level_emp ASC");
                         while($row1= $teams1->fetch_assoc()):  
          $createTable .= '<div class="col-md-6" style="color:#0071BC">Promotor: <input type="text"  name="manager_id"  class="w3-select"  value="'.$row1['employee_name'].'"  readonly></input></div>';
                          endwhile;   
          $createTable .= '</div>';
          $createTable .= '</div>';

          $createTable .= '<div id="div_2" class="col-md-3 foo">';
          $createTable .= '<div class="form-control"> ';
          $teams2 = $conn->query("SELECT * FROM teams_sheet a 
                          LEFT JOIN employee b ON a.emp=b.employee_id 
                          LEFT JOIN level_emp c ON c.level_id=a.level_emp 
                          WHERE   a.teams_id='$teams' and b.employee_id  = '$secretary_id'
                        GROUP BY b.employee_id 
                          ORDER BY a.level_emp ASC");
                   while($row2= $teams2->fetch_assoc()):  
          $createTable .= '<div class="col-md-6" style="color:#0071BC">Secretary: <input type="text"   name="secretary_id" class="w3-select" value="'.$row2['employee_name'].'"  readonly></input></div>';
                      endwhile;   
          $createTable .= '</div>';
          $createTable .= '</div>';

          $createTable .= '<div id="div_3" class="col-md-3 foo">';
          $createTable .= ' <div class="form-control"> ';
          $teams3 = $conn->query("SELECT * FROM teams_sheet a 
                                  LEFT JOIN employee b ON a.emp=b.employee_id 
                                  LEFT JOIN level_emp c ON c.level_id=a.level_emp 
                                  WHERE   a.teams_id='$teams' and b.employee_id  ='$facilitator_id'
                                  GROUP BY b.employee_id 
                                  ORDER BY a.level_emp ASC");
                            while($row3= $teams3->fetch_assoc()): 
          $createTable .= '<div class="col-md-6" style="color:#0071BC">Facilitator: <input type="text" name="facilitator_id" class="w3-select" value="'.$row3['employee_name'].'"   readonly></input></div>'; 
                            endwhile; 
          $createTable .= ' </div>';
          $createTable .= '</div>';

          $createTable .= '<div id="div_4" class="col-md-3 foo">';
          $createTable .= '<div class="form-control"> ';
          $teams4 = $conn->query("SELECT * FROM teams_sheet a 
                                LEFT JOIN employee b ON a.emp=b.employee_id 
                                LEFT JOIN level_emp c ON c.level_id=a.level_emp 
                                WHERE   a.teams_id='$teams' and b.employee_id  ='$leader_id' 
                                GROUP BY b.employee_id
                                ORDER BY a.level_emp ASC");
                                while($row4= $teams4->fetch_assoc()): 
            $createTable .= '<div class="col-md-6" style="color:#0071BC">Leader: <input type="text"  name="leader_id" class="w3-select" value="'.$row4['employee_name'].'"  readonly></input></div>';
                             endwhile; 
              $createTable .= '</div>';
              $createTable .= ' </div> ';  
              $createTable .= ' </div> ';  
              $createTable .= ' </div>';  
                              
              $createTable .= '<div class="col-md-12 p-2 border" style="color:#0071BC">Member :';
              $createTable .= ' <div class="row">';  
              $createTable .= ' <div id="div_5" class="col-md-2 foo">';
              $createTable .= ' <div class="form-control" > ';
              $teams5 = $conn->query("SELECT * FROM team_list a 
                                      LEFT JOIN employee b ON a.emp1=b.employee_id  
                                      WHERE   a.teams_id='$teams' and b.employee_id  ='$emp1' 
                                        GROUP BY b.employee_id");
                                     while($row5= $teams5->fetch_assoc()):
              $createTable .= ' <input type="text"  style="color:#003C64" class="w3-select" value="'.$row5['employee_name'].'"  readonly></input>'; 
                                   endwhile; 
              $createTable .= ' </div>';
              $createTable .= ' </div>';  

              $createTable .= ' <div id="div_5" class="col-md-2 foo">';
              $createTable .= ' <div class="form-control">'; 
              $teams6 = $conn->query("SELECT * FROM team_list a 
                                    LEFT JOIN employee b ON a.emp2=b.employee_id  
                                    WHERE   a.teams_id='$teams' and b.employee_id  ='$emp2' 
                                      GROUP BY b.employee_id");
                                     while($row6= $teams6->fetch_assoc()):
              $createTable .= ' <input type="text"  style="color:#003C64" class="w3-select" value="'.$row6['employee_name'].'" readonly></input>'; 
                                     endwhile;                                     
              $createTable .= ' </div>';
              $createTable .= ' </div>';   
                                     
              $createTable .= ' <div id="div_4" class="col-md-2 foo">';
              $createTable .= ' <div class="form-control">'; 
              $teams7 = $conn->query("SELECT * FROM team_list a 
                                      LEFT JOIN employee b ON a.emp3=b.employee_id  
                                      WHERE   a.teams_id='$teams' and b.employee_id  ='$emp3' 
                                        GROUP BY b.employee_id");
                                     while($row7= $teams7->fetch_assoc()):
              $createTable .= ' <input type="text"  style="color:#003C64" class=" w3-select" value="'.$row7['employee_name'].'" readonly></input>'; 
                                     endwhile; 
              $createTable .= ' </div>';
              $createTable .= ' </div>';       

              $createTable .= ' <div id="div_4" class="col-md-2 foo">';
              $createTable .= ' <div class="form-control">'; 
              $teams8 = $conn->query("SELECT * FROM team_list a 
                                      LEFT JOIN employee b ON a.emp4=b.employee_id  
                                      WHERE   a.teams_id='$teams' and b.employee_id  ='$emp4' 
                                        GROUP BY b.employee_id");
                                     while($row8= $teams8->fetch_assoc()):
              $createTable .= ' <input type="text"  style="color:#003C64" class=" w3-select" value="'.$row8['employee_name'].'" readonly></input>'; 
                                  endwhile;               
              $createTable .= ' </div>';
              $createTable .= ' </div>';      

              $createTable .= ' <div id="div_4" class="col-md-2 foo">';
              $createTable .= ' <div class="form-control">'; 
              $teams9 = $conn->query("SELECT * FROM team_list a 
                                      LEFT JOIN employee b ON a.emp5=b.employee_id  
                                      WHERE   a.teams_id='$teams' and b.employee_id  ='$emp5' 
                                        GROUP BY b.employee_id");
                                     while($row9= $teams9->fetch_assoc()):
              $createTable .= ' <input type="text" style="color:#003C64"  class="w3-select" value="'.$row9['employee_name'].'" readonly></input>';
                                   endwhile;  
              $createTable .= ' </div>';
              $createTable .= ' </div>';       
              $createTable .= ' </div>';  
                              
              $createTable .= ' <div class="row">';  
              $createTable .= ' <div id="div_4" class="col-md-2 foo">';
              $createTable .= ' <div class="form-control">'; 
              $teams10 = $conn->query("SELECT * FROM team_list a 
                                      LEFT JOIN employee b ON a.emp6=b.employee_id  
                                      WHERE   a.teams_id='$teams' and b.employee_id  ='$emp6' 
                                        GROUP BY b.employee_id");
                                     while($row10= $teams10->fetch_assoc()):
              $createTable .= ' <input type="text" style="color:#003C64"  class="w3-select" value="'.$row10['employee_name'].'" readonly></input>';
                                  endwhile; 
              $createTable .= ' </div>'; 
              $createTable .= ' </div>';  

              $createTable .= ' <div id="div_4" class="col-md-2 foo">';
              $createTable .= ' <div class="form-control">'; 
              $teams11 = $conn->query("SELECT * FROM team_list a 
                                        LEFT JOIN employee b ON a.emp7=b.employee_id  
                                        WHERE   a.teams_id='$teams' and b.employee_id  ='$emp7' 
                                          GROUP BY b.employee_id");
                                     while($row11= $teams11->fetch_assoc()):
              $createTable .= ' <input type="text" style="color:#003C64"  class="w3-select" value="'.$row11['employee_name'].'" readonly></input>';
                                  endwhile;  
              $createTable .= ' </div>';
              $createTable .= ' </div>';

              $createTable .= ' <div id="div_4" class="col-md-2 foo">';
              $createTable .= ' <div class="form-control">'; 
              $teams12 = $conn->query("SELECT * FROM team_list a 
                                      LEFT JOIN employee b ON a.emp8=b.employee_id  
                                      WHERE   a.teams_id='$teams' and b.employee_id  ='$emp8' 
                                        GROUP BY b.employee_id");
                                     while($row12= $teams12->fetch_assoc()):
              $createTable .= ' <input type="text" style="color:#003C64"  class="w3-select" value="'.$row12['employee_name'].'" readonly></input>';
                                  endwhile;  
              $createTable .= ' </div>';
              $createTable .= ' </div>';

              $createTable .= ' <div id="div_4" class="col-md-2 foo">';
              $createTable .= ' <div class="form-control">'; 
              $teams13 = $conn->query("SELECT * FROM team_list a 
                                      LEFT JOIN employee b ON a.emp9=b.employee_id  
                                      WHERE   a.teams_id='$teams' and b.employee_id  ='$emp9' 
                                        GROUP BY b.employee_id");
                                     while($row13= $teams13->fetch_assoc()):
              $createTable .= ' <input type="text" style="color:#003C64"  class="w3-select" value="'.$row13['employee_name'].'" readonly></input>';
                                  endwhile;  
              $createTable .= ' </div>';
              $createTable .= ' </div>';

              $createTable .= ' <div id="div_4" class="col-md-2 foo">';
              $createTable .= ' <div class="form-control">'; 
              $teams14 = $conn->query("SELECT * FROM team_list a 
                                      LEFT JOIN employee b ON a.emp10=b.employee_id  
                                      WHERE   a.teams_id='$teams' and b.employee_id  ='$emp10' 
                                        GROUP BY b.employee_id");
                                     while($row14= $teams14->fetch_assoc()):
              $createTable .= ' <input type="text" style="color:#003C64"  class="w3-select" value="'.$row14['employee_name'].'" readonly></input>';
                                    endwhile;  
              $createTable .= ' </div>';
              $createTable .= ' </div>'; 
              $createTable .= ' </div>';   
              $createTable .= ' </div>';
              $createTable .= ' </div>'; 
              $createTable .= ' </div>';   


            endwhile;  
              echo $createTable; 
              $rs->close();  
              $conn->close();     }
/*
        $createTable = ''; 
        $createTable = '<div style="height:550px;max-width:100%;overflow:auto;overflow-x: hidden;">'; 
         $createTable = '<table id="table-fill" class="table table-striped table-bordered" width="100%">'; 
               // $createTable = '<table  id="example" class="table data-table-export table-hover" width="100%" cellspacing="0"><tr>';  
                $createTable .= '<thead  class="w3-gray">';  
                $createTable .= '<th>Employee Name</th>';  
                $createTable .= '<th>Level</th></tr></thead>';  
                $createTable .= '<tr>';   
                                        
                  $createTable .= '<div class="row">';  
                $teams1 = $conn->query("SELECT * FROM teams_sheet a 
                                        LEFT JOIN employee b ON a.emp=b.employee_id 
                                        LEFT JOIN level_emp c ON c.level_id=a.level_emp 
                                        WHERE   a.teams_id='$teams' and b.employee_id  ='$management_id' 
                                        GROUP BY b.employee_id
                                        ORDER BY a.level_emp ASC");
                                        while($row1= $teams1->fetch_assoc()):  
                  $createTable .= '<div class="col-md-6">Promotor : <input class="w3-select" style="background-color:#CAD6FC"   value="'.$row1['employee_name'].'"  readonly> ';
                  $createTable .= '<input class="w3-select" type="hidden"  style="background-color:#CAD6FC"  name="manager_id" id="manager_id" value="'.$row1['employee_id'].'"  readonly></div>';
                                   endwhile;   
              
                 $teams2 = $conn->query("SELECT * FROM teams_sheet a 
                                         LEFT JOIN employee b ON a.emp=b.employee_id 
                                         LEFT JOIN level_emp c ON c.level_id=a.level_emp 
                                         WHERE   a.teams_id='$teams' and b.employee_id  = '$secretary_id'
                                        GROUP BY b.employee_id 
                                         ORDER BY a.level_emp ASC");
                                         while($row2= $teams2->fetch_assoc()):  
                    $createTable .= '<div class="col-md-6">Secretary:<input class="w3-select" style="background-color:#CAD6FC"  value="'.$row2['employee_name'].'"  readonly> ';
                    $createTable .= '<input class="w3-select" type="hidden" style="background-color:#CAD6FC"   name="secretary_id" id="secretary_id" value="'.$row2['employee_id'].'"  readonly></div>';
                  endwhile;    
            
                  $createTable .= '<div>';  
                  $createTable .= '<div class="row">'; 
                $teams3 = $conn->query("SELECT * FROM teams_sheet a 
                                        LEFT JOIN employee b ON a.emp=b.employee_id 
                                        LEFT JOIN level_emp c ON c.level_id=a.level_emp 
                                        WHERE   a.teams_id='$teams' and b.employee_id  ='$facilitator_id'
                                        GROUP BY b.employee_id 
                                        ORDER BY a.level_emp ASC");
                                          while($row3= $teams3->fetch_assoc()): 
                   $createTable .= '<div class="col-md-6">Facilitator:<input class="w3-select"  style="background-color:#CAD6FC"  value="'.$row3['employee_name'].'"  readonly> ';
                   $createTable .= '<input class="w3-select" type="hidden" style="background-color:#CAD6FC" name="facilitator_id" id="facilitator_id" value="'.$row3['employee_id'].'"  readonly></div>';
                  endwhile; 
              
                 $teams4 = $conn->query("SELECT * FROM teams_sheet a 
                                        LEFT JOIN employee b ON a.emp=b.employee_id 
                                        LEFT JOIN level_emp c ON c.level_id=a.level_emp 
                                        WHERE   a.teams_id='$teams' and b.employee_id  ='$leader_id' 
                                        GROUP BY b.employee_id
                                        ORDER BY a.level_emp ASC");
                                       while($row4= $teams4->fetch_assoc()): 
                     $createTable .= '<div class="col-md-6">Leader:<input class="w3-select" style="background-color:#CAD6FC"  value="'.$row4['employee_name'].'"  readonly>';
                     $createTable .= '<input class="w3-select" type="hidden" style="background-color:#CAD6FC" name="leader_id" id="leader_id" value="'.$row4['employee_id'].'"  readonly></div>';
                    endwhile; 

                    $createTable .= '<div>';  

                 $teams5 = $conn->query("SELECT * FROM teams_sheet a 
                                      LEFT JOIN employee b ON a.emp=b.employee_id 
                                      LEFT JOIN level_emp c ON c.level_id=a.level_emp 
                                      WHERE   a.teams_id='$teams' and b.employee_id  ='$emp1' 
                                        GROUP BY b.employee_id
                                      ORDER BY a.level_emp ASC");
                                     while($row5= $teams5->fetch_assoc()):
                $createTable .= '<div class="row">'; 
                $createTable .= '<div class="col-md-6">Member 1:<input class="w3-select"  style="background-color:#FFF2CC" value="'.$row5['employee_name'].'"  readonly></div>';
                           endwhile;     

                $teams6 = $conn->query("SELECT * FROM teams_sheet a 
                                        LEFT JOIN employee b ON a.emp=b.employee_id 
                                        LEFT JOIN level_emp c ON c.level_id=a.level_emp 
                                        WHERE   a.teams_id='$teams' and b.employee_id  ='$emp2' 
                                        GROUP BY b.employee_id
                                        ORDER BY a.level_emp ASC");
                                       while($row6= $teams6->fetch_assoc()):   
                    $createTable .= '<div class="col-md-6">Member 2:<input class="w3-select" style="background-color:#FFF2CC" value="'.$row6['employee_name'].'"  readonly></div>'; 
                      endwhile; 
                      $createTable .= '<div>';  

                $teams7 = $conn->query("SELECT * FROM teams_sheet a 
                                      LEFT JOIN employee b ON a.emp=b.employee_id 
                                      LEFT JOIN level_emp c ON c.level_id=a.level_emp 
                                      WHERE   a.teams_id='$teams' and b.employee_id  ='$emp3' 
                                        GROUP BY b.employee_id
                                      ORDER BY a.level_emp ASC");
                                      while($row7= $teams7->fetch_assoc()): 
                                        $createTable .= '<div class="row">';   
                    $createTable .= '<div class="col-md-6">Member 3:<input class="w3-select" style="background-color:#FFF2CC" value="'.$row7['employee_name'].'"  readonly></div>';
                     endwhile;  
 

                $teams8 = $conn->query("SELECT * FROM teams_sheet a 
                                        LEFT JOIN employee b ON a.emp=b.employee_id 
                                        LEFT JOIN level_emp c ON c.level_id=a.level_emp 
                                        WHERE   a.teams_id='$teams' and b.employee_id  ='$emp4' 
                                        GROUP BY b.employee_id
                                        ORDER BY a.level_emp ASC");
                                  while($row8= $teams8->fetch_assoc()):
                    $createTable .= '<div class="row">';    
                    $createTable .= '<div class="col-md-6">Member 4:<input class="w3-select" style="background-color:#FFF2CC" value="'.$row8['employee_name'].'"  readonly></div>';
                    endwhile; 
                
                $teams9 = $conn->query("SELECT * FROM teams_sheet a 
                                        LEFT JOIN employee b ON a.emp=b.employee_id 
                                        LEFT JOIN level_emp c ON c.level_id=a.level_emp 
                                        WHERE   a.teams_id='$teams' and b.employee_id  ='$emp5' 
                                        GROUP BY b.employee_id
                                        ORDER BY a.level_emp ASC");
                                  while($row9= $teams9->fetch_assoc()):   
                    $createTable .= '<div class="col-md-6">Member 5:<input class="w3-select" style="background-color:#FFF2CC" value="'.$row9['employee_name'].'"  readonly></div>';  
                   endwhile; 
                
                $teams10 = $conn->query("SELECT * FROM teams_sheet a 
                                        LEFT JOIN employee b ON a.emp=b.employee_id 
                                        LEFT JOIN level_emp c ON c.level_id=a.level_emp 
                                        WHERE   a.teams_id='$teams' and b.employee_id  ='$emp6' 
                                        GROUP BY b.employee_id
                                        ORDER BY a.level_emp ASC");
                                  while($row10= $teams10->fetch_assoc()):  
                    $createTable .= '<div class="col-md-6">Member 6:<input class="w3-select" style="background-color:#FFF2CC"  value="'.$row10['employee_name'].'"  readonly></div></div>';
                     endwhile; 

          $createTable .= '<div class="row">'; 
                $teams11 = $conn->query("SELECT * FROM teams_sheet a 
                                        LEFT JOIN employee b ON a.emp=b.employee_id 
                                        LEFT JOIN level_emp c ON c.level_id=a.level_emp 
                                        WHERE   a.teams_id='$teams' and b.employee_id  ='$emp7' 
                                        GROUP BY b.employee_id
                                        ORDER BY a.level_emp ASC");
                                while($row11= $teams11->fetch_assoc()):
                    $createTable .= '<div class="col-md-6">Member 7:<input class="w3-select" style="background-color:#FFF2CC" value="'.$row11['employee_name'].'"  readonly></div>';
                    endwhile; 
        
                $teams12 = $conn->query("SELECT * FROM teams_sheet a 
                                        LEFT JOIN employee b ON a.emp=b.employee_id 
                                        LEFT JOIN level_emp c ON c.level_id=a.level_emp 
                                        WHERE   a.teams_id='$teams' and b.employee_id  ='$emp8' 
                                        GROUP BY b.employee_id
                                        ORDER BY a.level_emp ASC");
                                while($row12= $teams12->fetch_assoc()):  
                    $createTable .= '<div class="col-md-6">Member 8:<input class="w3-select" style="background-color:#FFF2CC" value="'.$row12['employee_name'].'"  readonly></div>';
                       endwhile; 
            
                $teams13 = $conn->query("SELECT * FROM teams_sheet a 
                                          LEFT JOIN employee b ON a.emp=b.employee_id 
                                          LEFT JOIN level_emp c ON c.level_id=a.level_emp 
                                          WHERE   a.teams_id='$teams' and b.employee_id  ='$emp9' 
                                        GROUP BY b.employee_id
                                          ORDER BY a.level_emp ASC");
                               while($row13= $teams13->fetch_assoc()):   
                    $createTable .= '<div class="col-md-6">Member 9:<input class="w3-select" style="background-color:#FFF2CC" value="'.$row13['employee_name'].'"  readonly></div>';
                       endwhile; 
               
                $teams14 = $conn->query("SELECT * FROM teams_sheet a 
                                          LEFT JOIN employee b ON a.emp=b.employee_id 
                                          LEFT JOIN level_emp c ON c.level_id=a.level_emp 
                                          WHERE   a.teams_id='$teams' and b.employee_id  ='$emp10'
                                        GROUP BY b.employee_id 
                                          ORDER BY a.level_emp ASC");
                  while($row14= $teams14->fetch_assoc()):   
                    $createTable .= '<div class="col-md-6">Member 10:<input class="w3-select" style="background-color:#FFF2CC" value="'.$row14['employee_name'].'"  readonly></div>';
                         endwhile; 
                        
                $createTable .= ''; 
                endwhile; */
?>
<script type="text/javascript">
/*$(document).ready( function () { 
    var collapsedGroups = {};
    var top = '';
    var middle = '';
    var parent = '';
	var groupParent = [];
new DataTable('#example', {
    responsive: true,
        order: [[5, 'asc']],
		 columnDefs: [ {
            targets: [1],
            visible: true
        } ],    
    pageLength: 500,
     rowGroup: {
        dataSrc: [3],
        startRender: function(rows, group, level) {
				groupParent[level] = group;

				var groupAll = '';
				for (var i = 0; i < level; i++) {groupAll += groupParent[i]; if (collapsedGroups[groupAll]) {return;}}
				groupAll += group;

				if ((typeof(collapsedGroups[groupAll]) == 'undefined') || (collapsedGroups[groupAll] === null)) {collapsedGroups[groupAll] = false;} //True = Start collapsed. False = Start expanded.

				var collapsed = collapsedGroups[groupAll];
				 var toggleClass = collapsed ? 'fa fa-plus-circle' : 'fa fa-minus-circle';
				rows.nodes().each(function(r) {r.style.display = (collapsed ? 'none' : '');});
				return $('<tr/>').append('<td  colspan="4">' +  '<span style="color:#FF4500;" class="fa fa-fw ' + toggleClass + ' toggler"/> ' + group + '</td>').attr('data-name', groupAll).toggleClass('collapsed', collapsed);
				 
            }
    } 
});

$('#example tbody').on('click', 'tr.dtrg-start', function() {
        var name = $(this).data('name');
        collapsedGroups[name] = !collapsedGroups[name];
        table.draw(false);
    }); 
  
  });  
    */
    </script>
