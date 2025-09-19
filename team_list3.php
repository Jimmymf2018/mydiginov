<?php include 'db_connect.php' ?>
<style>
	label span { color: grey; }
	</style>
    <style>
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

<div class="col-lg-12">
	<div class="card card-outline card-success"> 
		<div class="card-header"> 
            <?php if($_SESSION['login_type'] != 2): ?> 
				<div class="card-tools">
				<a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./index_mng.php?page=new_team"><i class="fa fa-plus"></i> Add New Team</a>
				</div>
            <?php endif; ?>
		</div> 
		<div class="card-body">
    <?php 
			$teams = $conn->query("SELECT * FROM company WHERE company_id='".$_SESSION['login_company_id']."'");
			while($rbw= $teams->fetch_assoc()):  ?>
			<h5><label type="text" name="company_id"><span><?php echo $rbw['company_sub_name'] ?></span></label></h5>
			<?php endwhile; ?>	
			<table id="list"  class="display nowrap" style="width:100%">
				<thead>
					<tr>
						<th class="text-center">No</th>
						<th>Team</th>
						<th>Member</th>
						<th>Slogan</th>
						<th>Dept</th>
						<th>Leader</th>
						<th>Status</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 1;
					//$stat = array("Pending","Started","On-Progress","On-Hold","Over Due","Done");
					$where = "";
					if($_SESSION['login_type'] == 2){
						$where = " where manager_id = '{$_SESSION['login_id']}' ";
					}elseif($_SESSION['login_type'] == 3){
						$where = " where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
					}
					$qry = $conn->query("SELECT *  FROM team_list a 
                                        LEFT JOIN employee d ON a.facilitator_id=d.employee_id OR a.secretary_id=d.employee_id oR a.leader_id=d.employee_id
                                        left join m_dept b ON a.dept_id=b.dept_id  
                                        LEFT JOIN company e ON e.company_id=a.company_id  
                                        GROUP BY a.teams_id
                                            ORDER BY a.id ASC");
					while($row= $qry->fetch_assoc()):  
                      $leader_id=  $row['leader_id'];
					?>
					<tr>
						<td class="text-center"><?php echo $i++ ?></td>
                            <td><?php echo mb_strtoupper($row['teams_name'],'UTF-8'); ?></td> 
						    <td><p><b><?php echo ucwords($row['teams_member']) ?></b></p></td>
                            <td><?php echo mb_strtoupper($row['slogan_teams'],'UTF-8'); ?></td>
                            <td><?php echo mb_strtoupper($row['dept_name'],'UTF-8'); ?></td>
                            <?php 
                                $qry2 = $conn->query("SELECT employee_name  FROM  employee  
                                             WHERE  employee_id = '$leader_id'");
                                            while($rcw= $qry2->fetch_assoc()):  
                                ?>
                            <td><?php echo mb_strtoupper($rcw['employee_name'],'UTF-8'); ?></td> 
                            <?php endwhile; ?>
                            <td><?php if(!empty($row['approve1']) || !empty($row['approve2']))
										{ echo "<i class='fa fa-fw fa-check' style='color:green'></i>";}
										else
										{echo "<i class='fa fa-fw fa-exclamation' style='color:red'></i>";}
										?></td>
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <?php if($_SESSION['login_type'] == 1): ?>
                              <a class="dropdown-item view_project" href="./index_mng.php?page=approve_team&teams_id=<?php echo $row['teams_id'] ?>" data-id="<?php echo $row['id'] ?>">Approved</a>
		                      <div class="dropdown-divider"></div> 
		                      <a class="dropdown-item view_project" href="./index_mng.php?page=view_team&teams_id=<?php echo $row['teams_id'] ?>&id=<?php echo $row['id'] ?>" data-id="<?php echo $row['teams_id'] ?>">View</a>
		                      <div class="dropdown-divider"></div> 
							  <?php else: ?>  
							  <a class="dropdown-item view_project" href="./index_mng.php?page=view_team&teams_id=<?php echo $row['teams_id'] ?>" data-id="<?php echo $row['teams_id'] ?>">View</a>
		                      <div class="dropdown-divider"></div> 
		                   <!--   <a class="dropdown-item" href="./index_mng.php?page=edit_team&teams=<?php echo $row['teams_id'] ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_project" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
							
								<a class="dropdown-item view_project" href="./index_mng.php?page=view_team&teams=<?php echo $row['teams_id'] ?>&id=<?php echo $row['id'] ?>" data-id="<?php echo $row['id'] ?>">View</a>
							  --><?php endif; ?>
		                    </div>
						</td>
					</tr>	
				<?php endwhile; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<style>
	table p{
		margin: unset !important;
	}
	table td{
		vertical-align: middle !important
	}
</style>
<script> 
/*new DataTable('#list', {
    responsive: true,
	bFilter: false, 
    lengthChange : false,
    rowReorder: {
        selector: 'td:nth-child(2)'
    }
});*/
$(document).ready(function() {
    var table = $('#list').DataTable( {
        responsive: true
    } );
 
    new $.fn.dataTable.FixedHeader( table );
} );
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