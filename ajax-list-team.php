
 <?php 
require_once('db_connect.php');
 
//if(isset($_GET['teams_id']) && is_numeric($_GET['customer_id']))
if(isset($_POST['teams']))
{ 
    $teams = strip_tags($_POST['teams']); 
	$qry = "SELECT  *  FROM  team_list a LEFT JOIN teams_sheet b ON a.teams_id=b.teams_id      
 	WHERE b.teams_id='$teams'";
 
	 $rs = $conn->query($qry);
 
	 while($row = $rs->fetch_array(MYSQLI_ASSOC)): 

        $createTable = '<table  id="example"  class="table table-striped table-bordered" width="100%" cellspacing="0">';
        $createTable .= '<thead class="table-dark">';
        $createTable .= '<tr>'; 
        $createTable .= '<th>Employee Name</th>'; 
        $createTable .= '<th>Level</th>'; 
        $createTable .= '</tr>';	
        $createTable .= '</thead>';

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
 
                $createTable = '<table  id="example" class="table table-striped table-bordered data-table-export table-hover" width="100%" cellspacing="0"><tr>';  
                $createTable .= '<thead  class="w3-gray">';  
                 $createTable .= '<th>Employee Name</th>';  
                $createTable .= '<th>Level</th></tr></thead>';  
                $createTable .= '<tr><td>';  
                $teams1 = $conn->query("SELECT * FROM teams_sheet a LEFT JOIN employee b ON a.emp=b.employee_id WHERE   a.teams_id='$teams' and b.employee_id  in('$management_id','$secretary_id','$facilitator_id','$leader_id','$emp1','$emp2','$emp3','$emp4','$emp5','$emp6','$emp7','$emp8','$emp9','$emp10') 
                                ORDER BY a.level_emp ASC");
                                    while($row1= $teams1->fetch_assoc()): 
                $createTable .= '<input class="form-control form-control-sm"  value="'.$row1['employee_name'].'">';
                                    endwhile;   
                $createTable .= '</td><td>';  
                $teams2 = $conn->query("SELECT * FROM teams_sheet WHERE   teams_id='$teams' and emp  in('$management_id','$secretary_id','$facilitator_id','$leader_id','$emp1','$emp2','$emp3','$emp4','$emp5','$emp6','$emp7','$emp8','$emp9','$emp10') 
                                       ORDER BY level_emp ASC"); 
                 while($row2= $teams2->fetch_assoc()): 
                                     if($row2['level_emp']==1){
                            $createTable .= '<input class="form-control form-control-sm"  value="Promotor">'; 
                                      }elseif($row2['level_emp']==2){  
                            $createTable .= '<input class="form-control form-control-sm"  value="Facilitator">';  
                                      }elseif($row2['level_emp']==3){  
                            $createTable .= '<input class="form-control form-control-sm"  value="Secretary">';  
                                      }elseif($row2['level_emp']==4){  
                            $createTable .= '<input class="form-control form-control-sm"  value="Leader">';  
                                        }else {
                            $createTable .= '<input class="form-control form-control-sm"  value="Member">'; 
                                         }  endwhile;   
                $createTable .= '</td></tr></table>';  
 

        endwhile; 
	echo $createTable; 
	$rs->close(); 
	$conn->close();    }
?>
<script type="text/javascript">
$(document).ready( function () { 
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
    /**/
    </script>
