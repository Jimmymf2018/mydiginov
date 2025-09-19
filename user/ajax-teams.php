
 <?php 
require_once('db_connect.php');
 
//if(isset($_GET['teams_id']) && is_numeric($_GET['customer_id']))
if(isset($_POST['teams']) )
{
	//$teams_id = intval($_GET['teams_id']);
	
$teams = strip_tags($_POST['teams']);
//	$teams = $_GET['teams'];
	$qry = "SELECT e.employee_id,e.employee_name,f.jabat_name,d.company_sub_name,c.status_team,c.level_emp,b.facilitator_id,b.secretary_id,b.management_id,b.leader_id FROM  team_list b   
	LEFT JOIN company d ON b.company_id=d.company_id
	LEFT JOIN teams_sheet c ON b.teams_id=c.teams_id  
	LEFT JOIN employee e ON  c.emp=e.employee_id
	LEFT JOIN m_jabat f ON f.jabat_id=e.employee_jabat
	WHERE b.teams_id='$teams' 
    ORDER BY c.level_emp ASC;";
 
	 $rs = $conn->query($qry);
 
	 while($fetchAllData = $rs->fetch_array(MYSQLI_ASSOC)):
	// $fetchAllData = $rs->fetch_array(MYSQLI_ASSOC);
 
	$createTable = '<table  id="example"  class="table table-striped table-bordered" width="100%" cellspacing="0">';
	$createTable .= '<thead class="table-dark">';
	$createTable .= '<tr>';
	$createTable .= '<th>Employee ID</th>';
	$createTable .= '<th>Employee Name</th>'; 
	$createTable .= '<th>Level</th>';
	$createTable .= '<th>Company</th>';
	$createTable .= '<th>Status</th>';
	$createTable .= '</tr>';	
	$createTable .= '</thead>';
 
 
    $fetchAllDatas[] = $fetchAllData;
	/*foreach($fetchAllData as $customerData)
	{ */
		/*foreach ($fetchAllDatas as $raw) {
		/*$createTable .= '<td>'.$customerData['employee_id'].'</td>';
		$createTable .= '<td>'.$customerData['employee_name'].'</td>'; 
		$createTable .= '<td>'.$customerData['jabat_name'].'</td>';
		$createTable .= '<td>'.$customerData['company_sub_name'].'</td>';
		$createTable .= '<td>'.$customerData['status_team'].'</td>';* /
		if($raw['facilitator_id']!=="" && $raw['secretary_id']!==""&& $raw['management_id']!=="" && $raw['leader_id']!==""){
			$qryf = "SELECT * FROM  employee a LEFT JOIN team_list b ON a.employee_id=b.facilitator_id 
			 AND  a.employee_id=b.secretary_id  AND  a.employee_id=b.management_id  AND  a.employee_id=b.leader_id
			 WHERE a.employee_id in ('".$raw['facilitator_id']."','".$raw['secretary_id']."','".$raw['management_id']."','".$raw['leader_id']."',) GROUP BY employee_id";
		 
			 $rsf = $conn->query($qryf);
			 while($fetchf = $rsf->fetch_array(MYSQLI_ASSOC)):
				$createTable .= '<tr>'; 
			$createTable .= '<td style="background-color:#FFFED4">'.$fetchf['employee_id'].'</td>';
			$createTable .= '<td style="background-color:white">'.$fetchf['employee_name'].'</td>'; 
			$createTable .= '<td style="background-color:white">'.$fetchf['employee_jabat'].'</td>';
			$createTable .= '<td style="background-color:white">'.$fetchf['employee_company'].'</td>';
			if($raw['status_team']==1){
				$createTable .= '<td style="background-color:white">Active</td>';
			 } else { 
				$createTable .= '<td style="background-color:white">Not Active</td>';
			}
			$createTable .= '</tr>';	
			endwhile;
		}else{}  		
		}*/

		foreach ($fetchAllDatas as $row) {
			$createTable .= '<tr>'; 
		$createTable .= '<td style="background-color:#FFFED4">'.$row['employee_id'].'</td>';
		$createTable .= '<td style="background-color:white">'.$row['employee_name'].'</td>'; 
		if($row['level_emp']==1){
		$createTable .= '<td style="background-color:white">Champion</td>';
		}elseif($row['level_emp']==2){
		$createTable .= '<td style="background-color:white">Facilitator</td>';
		}elseif($row['level_emp']==3){
		$createTable .= '<td style="background-color:white">Secretary</td>';
		}elseif($row['level_emp']==4){
		$createTable .= '<td style="background-color:white">Leader</td>';
		}else{
		$createTable .= '<td style="background-color:white">Member</td>';
		}
		$createTable .= '<td style="background-color:white">'.$row['company_sub_name'].'</td>';
		if($row['status_team']==1){
			$createTable .= '<td style="background-color:white">Active</td>';
		 } else { 
			$createTable .= '<td style="background-color:white">Not Active</td>';
		}
		$createTable .= '</tr>';	
	}
 
endwhile;
	$createTable .= '</table>'; 
	echo $createTable; 
	$rs->close(); 
	$conn->close();
 
		
}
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
