<?php
include 'db_connect.php';
$qry = $conn->query("SELECT * FROM team_list where user_teams = '".$_GET['teams']."'")->fetch_array();
foreach($qry as $k => $v){
	$$k = $v;
}
//include 'new_team.php';
?>
<?php 

if(!isset($conn)){ include 'db_connect.php'; } ?>
<style>
	label span { color: red; }
	</style>
<script>
		$(document).ready(function(e) {
			$('.selectpicker').selectpicker();
			
			$('body').on('mousemove',function(){
				$('[data-toggle="tooltip"]').tooltip();
			});
			
			$("#addmore").on("click",function(){
				$.ajax({
					type:'POST',
					url:'action-update.ajax.php',
					data:{'action':'updateDataRow'},
					success: function(data){
						$('#tb').append(data);
						$('.selectpicker').selectpicker('refresh');
						$('#update').removeAttr('hidden',true);
					}
				});
			});
			




			$("#form").on("submit",function(){
				$.ajax({
					type:'POST',
					url:'action-update.ajax.php',
					data:$(this).serialize(),
					success: function(data){
						var a	=	data.split('|***|');
						if(a[1]=="update"){
							$('#msg').html(a[0]);
							setTimeout(function(){location.reload();},1500);
						}
					}
				});
			});
			
		});
		</script>
 

<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
    <?php 
			$teams = $conn->query("SELECT * FROM company WHERE company_id='".$_SESSION['login_company_id']."'");
			while($rbw= $teams->fetch_assoc()):  ?>
			<h5><label type="text" name="company_id"><span><?php echo $rbw['company_sub_name'] ?></span></label></h5>
			<?php endwhile; ?>	
    <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>"> 
         
		<div id="msg"></div>
       <form id="form" method="post" onSubmit="return false;">
          <div class="col-md-6">
            <div class="form-group">
              <label for="" class="control-label">Team Name</label>
              <input type="text" class="form-control form-control-sm" name="user_teams" name="user_teams" value="<?php echo isset($user_teams) ? $user_teams : '' ?>" required="required">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label for="" class="control-label">Manager</label>
              <select class="form-control form-control-sm select2" name="management_id" id="management_id" >
              	<option></option>
              	<?php 
              	$teams = $conn->query("SELECT * FROM management");
              	while($row= $teams->fetch_assoc()):
              	?>
              	<option   class="teams<?php echo $row['management_id'] ?>"  role="<?php echo $row['management_id']; ?>" value="<?php echo $row['management_id'] ?>" <?php echo isset($management_id) && in_array($row['management_id'],explode(',',$management_id)) ? "selected" : '' ?>><?php echo ucwords($row['management_name']) ?></option>
              	<?php endwhile; ?>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label for="" class="control-label">Slogan Team</label>
              <input type="text" class="form-control form-control-sm" name="slogan_teams" name="slogan_teams" value="<?php echo isset($slogan_teams) ? $slogan_teams : '' ?>" required="required">
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
				<!--
		<div class="card-body">  
			<table id="list" class="table table-striped table-bordered" style="width:100%">
				<thead>
					<tr>
						<th>Name</th>
						<th>Jabatan</th>
						<th>Company</th>
						<th>Status</th> 
					</tr>
				</thead>
				<tbody>
          			<?php
						$i = 1;
						$where = "";
						if($_SESSION['login_type'] == 2){
						$where = " where manager_id = '{$_SESSION['login_id']}' ";
						}elseif($_SESSION['login_type'] == 3){
						$where = " where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
						}
						$qry = $conn->query("SELECT *,concat(d.firstname,' ',d.lastname) as sname FROM team_list a 
														left join m_dept b on a.dept_id=b.dept_id 
														LEFT JOIN m_jabat c ON a.jabat_id=c.jabat_id
														LEFT JOIN users d ON a.name=d.id
														LEFT JOIN company e ON e.company_id=a.company_id 
														WHERE  a.user_teams='".$_GET['teams']."' 
														ORDER BY a.id ASC");
						while($row= $qry->fetch_assoc()):   
						?>
          				<tr>  
							<td>
								<p><b><?php echo ucwords($row['sname']) ?></b></p> 
							</td>
                            <td><?php echo mb_strtoupper($row['jabat_name'],'UTF-8'); ?></td>
                            <td><?php echo mb_strtoupper($row['dept_name'],'UTF-8'); ?></td>
                            <td><?php echo mb_strtoupper($row['company_sub_name'],'UTF-8'); ?></td> 
						</tr>	
				<?php endwhile; ?>
				</tbody>
          </table>   --> 
		  <div class="card card-outline card-success"> 
		<div class="card-header"> 
            <?php if($_SESSION['login_type'] != 2): ?> 
				<div class="card-tools"><a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./index_mng.php?page=add_team&teams=<?php echo $_GET['teams']; ?>"><i class="fa fa-plus"></i> Add New Member</a>
				</div>
            <?php endif; ?>
		</div> 
		<div class="card-body">   
			<table id="list" class="table table-striped table-bordered" style="width:100%">
				<thead>
					<tr>
						<th class="text-center">No</th> 
						<th>Member</th>
						<th>Level</th>
						<th>Dept</th>
						<th>Company</th>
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
					$qry = $conn->query("SELECT *,concat(d.firstname,' ',d.lastname) as sname,a.name as xname FROM team_list a 
                                            left join m_dept b on a.dept_id=b.dept_id 
                                            LEFT JOIN m_jabat c ON a.jabat_id=c.jabat_id
                                            LEFT JOIN users d ON a.name=d.id
                                            LEFT JOIN company e ON e.company_id=a.company_id 
                                            WHERE  a.user_teams='".$_GET['teams']."' 
                                            ORDER BY a.id ASC");
					while($row= $qry->fetch_assoc()):  
					?>
					<tr>
						<th class="text-center"><?php echo $i++ ?></th> 
						<td>
							<p><b><?php echo ucwords($row['sname']) ?></b></p> 
						</td>
                            <td><?php echo mb_strtoupper($row['jabat_name'],'UTF-8'); ?></td>
                            <td><?php echo mb_strtoupper($row['dept_name'],'UTF-8'); ?></td>
                            <td><?php echo mb_strtoupper($row['company_sub_name'],'UTF-8'); ?></td>
                            <td><?php if(!empty($row['approve1']) && !empty($row['approve2']))
										{ echo "<i class='fa fa-fw fa-check' style='color:green'></i>";}else{echo "<i class='fa fa-fw fa-exclamation' style='color:red'></i>";}
										?></td>
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <?php if($_SESSION['login_type'] != 2): ?> 
		                      <a class="dropdown-item" href="./index_mng.php?page=edit_member&id=<?php echo $row['xname'] ?>&user_teams=<?php echo $row['user_teams']?>&jabat_id=<?php echo $row['jabat_id']?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_project" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
							  <?php else: ?> 
								<a class="dropdown-item view_project" href="./index_mng.php?page=view_team&teams=<?php echo $row['user_teams'] ?>&id=<?php echo $row['id'] ?>" data-id="<?php echo $row['id'] ?>">View</a>
		                     <?php endif; ?>
		                    </div>
						</td>
					</tr>	
				<?php endwhile; ?>
				</tbody>
			</table>
			
		</div>
     </div> 
     </div> 

    
	</div>
</div>
<script> 
</script>
<script type="text/javascript"> 
$(document).ready(function() {
    var table = $('#sortable').DataTable( {
        responsive: true
    } );
 
    new $.fn.dataTable.FixedHeader( table );
} );  
</script>
<script type="text/javascript">  
new DataTable('#list', {
    responsive: true,
	bPaginate: false,
	searching: false,
	info: false,
});
</script>