<style>
  
html {
  margin: 0;
  padding: 0;
  height: calc(10% - 10px);  
  font-family: 'Poppins', sans-serif; 
}
</style>
 <?php 
require_once('db_connect.php');
 

if(isset($_POST['projects']))
{ 
 /**/
  $projects = $_POST['projects']; 
	$qry = "SELECT  *  FROM  x_problem_plan   
 	WHERE project_id='$projects'";
 
	 $rs = $conn->query($qry);
 
	 while($row = $rs->fetch_array(MYSQLI_ASSOC)): 
    $allRows[] = $row; 
    
    foreach( $allRows as $row) {
      $createTable .= $row['x_no'];
      }  
    endwhile; 
        
	echo $createTable; 
	$rs->close();  
	$conn->close();    }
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
    /**/
    </script>
