<?php include 'db_connect.php' ?>
<style>
	label span { color: grey; }
</style>
<style>
  body {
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
}   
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
      <div class="card-header bg-warning">
          <div class="card-tools">
          <a class="btn btn-block btn-sm btn-info btn-flat border-primary" href="./index_mng.php?page=new_team"><i class="fa fa-plus"></i> New Team</a>
          </div>	
      </div>
        
          
            </div><!-- -->
            <?php endif; ?>
		</div> 
    <div class="container">
  <table id="example"  class="table table-striped table-bordered data-table-export table-hover" cellspacing="0"  style="width:100%">
    <thead>
      <tr>
        <th>Name</th>
        <th>Dept</th>
        <th><b>Facilitator</b></th>
        <th><b>Secretary</b></th>
        <th><b>Leader</b></th>
        <th>Slogan</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>  <tr><?php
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
                $facilitator_id=  $row['facilitator_id'];
                $secretary_id=  $row['secretary_id'];
                $teams_id=  $row['teams_id'];
                ?>
        <td data-search="Tiger Nixon"><?php echo mb_strtoupper($row['teams_name'],'UTF-8'); ?></td>
        <td><?php echo mb_strtoupper($row['dept_name'],'UTF-8'); ?></td>
        <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$facilitator_id'"); 
                                  while($row1= $qry1->fetch_assoc()):  
                            ?>
        <td><?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?></td>              
                             <?php endwhile; ?> 
                             <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$secretary_id'"); 
                                     while($row1= $qry1->fetch_assoc()):  
                                ?>
        <td><?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?></td>
                             <?php endwhile; ?>  
                             <?php $qry1 = $conn->query("SELECT *  FROM employee WHERE employee_id='$leader_id'"); 
                                     while($row1= $qry1->fetch_assoc()):  
                                ?> 
        <td><?php echo mb_strtoupper($row1['employee_name'],'UTF-8'); ?></td> 
                             <?php endwhile; ?>      
        <td><?php echo mb_strtoupper($row['slogan_teams'],'UTF-8'); ?></td>
        <td><a href="./index_mng.php?page=view_team&teams_id=<?php echo $teams_id ?>&id=<?php echo $row['id'] ?>"><i class="fa fa-eye"></i></a></td>
      
      </tr> 
              <?php endwhile; ?>  
    </tfoot>
  </table>
</div>
<!--
<div class="jumbotron">
<div class="row w-100">
        <div class="col-md-6">
            <div class="card border-default mx-sm-1 p-3">
                <div class="card bg-info  shadow text-info p-3 card bg-info text-white" ><span class="fa fa-users" aria-hidden="true">&nbsp;&nbsp;&nbsp;</span></div>
                <div class="text-info text-center mt-3"></div>
                <div class="text-info text-center mt-2"></div>
            </div>
        </div>
  </div> 
</div>-->

<style>/*
body {
  font: 90%/1.45em "Helvetica Neue", HelveticaNeue, Verdana, Arial, Helvetica, sans-serif;
  margin: 0;
  padding: 0;
  color: #333;
  background-color: #fff;
}

table.dataTable tr.dtrg-group.dtrg-level-0 td {
    font-weight: bold;
}
table.dataTable tr.dtrg-group td {
    background-color: #e0e0e0;
}
table.dataTable tr.dtrg-group.dtrg-level-1 td:first-child{
    padding-left: 2em;
}
table.dataTable tr.dtrg-group.dtrg-level-1 td{
    background-color: #f0f0f0;
    padding-top: 0.25em;
    padding-bottom: 0.25em;
}
table.dataTable tr.dtrg-group.dtrg-level-2 td:first-child {
    padding-left: 3em;
}
table.dataTable tr.dtrg-group.dtrg-level-2 td {
    background-color: #fff0f0;
}
table.dataTable.compact tbody tr td.order_id {
    padding-left: 4em;
}*/
</style>
<script> 
 /*$(document).ready(function() {
  var collapsedGroups = {};

  var oTable = $('#example').DataTable({
    paging: false,
    "language": {
      "search": "Table search: "
    },
    responsive: true,
     bAutoWidth: false,
    scrollCollapse: true,
    order: [
      [2, 'asc']
    ],
    pageLength: 10,
    rowGroup: {
      // Uses the 'row group' plugin
      dataSrc: 1,
      startRender: function(rows, group) {
        var collapsed = !!collapsedGroups[group];

        rows.nodes().each(function(r) {
          r.style.display = 'none';
          if (collapsed) {
            r.style.display = '';
          }
        });

        // Add category name to the <tr>. NOTE: Hardcoded colspan
        return $('<tr/>')
          .append('<td colspan="6">' + group + ' (' + rows.count() + ')</td>')
          .attr('data-name', group)
          .toggleClass('collapsed', collapsed);
      }
    }
  });

  $('#example tbody').on('click', 'tr.group-start', function() {
    var name = $(this).data().id;
    collapsedGroups[name] = !collapsedGroups[name];
    oTable.draw(false);
  });


});*/
</script> 
  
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