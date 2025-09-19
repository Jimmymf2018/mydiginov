<?php include 'db_connect.php' ?>
<?php
if(isset($_GET['id'])){
	$type_arr = array('',"Admin","Project Manager","Employee");
	$qry = $conn->query("SELECT * FROM users a 
	INNER JOIN m_dept b ON a.dept=b.dept_id  
	INNER JOIN company c ON a.company_id=c.company_id 
	INNER JOIN employee d ON a.employee_id=d.employee_id  
	INNER JOIN m_jabat e ON a.jabatan=e.jabat_id 
	 where a.id = ".$_GET['id']."
	order by d.employee_name asc")->fetch_array();
foreach($qry as $k => $v){
	$$k = $v;
}
}
?>
<div class="responsive">
<div class="container-fluid">
	<div class="card card-widget widget-user shadow">
      <div class="widget-user-header bg-green">
        <h3 class="widget-user-username"><?php echo ucwords($employee_name) ?></h3>
        <h5 class="widget-user-desc"><?php echo $email ?></h5>
      </div>
      <div class="widget-user-image">
      	<?php if(empty($avatar) || (!empty($avatar) && !is_file('assets/uploads/user/'.$avatar))): ?>
      	<span class="brand-image img-circle elevation-2 d-flex justify-content-center align-items-center bg-primary text-white font-weight-500" style="width: 90px;height:90px"><h4><?php echo strtoupper(substr($firstname, 0,1).substr($lastname, 0,1)) ?></h4></span>
      	<?php else: ?>
        <img class="img-circle elevation-2" src="assets/uploads/user/<?php echo $avatar ?>" alt="User Photo"  style="width: 90px;height:90px;object-fit: cover">
      	<?php endif ?>
      </div>
      <div class="card-footer">
        <div class="container-fluid">
        	<dl>
        		<dt>Role</dt>
        		<dd><?php echo $jabat_name ?></dd>
        		<dt>Dept</dt>
        		<dd><?php echo $dept_name ?></dd>
        		<dt>Company</dt>
        		<dd><?php echo $company_sub_name ?></dd>
        	</dl>
        </div>
    </div>
	</div>
</div>
<div class="modal-footer display p-0 m-0">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
</div>
</div>
<style>
	#uni_modal .modal-footer{
		display: none
	}
	#uni_modal .modal-footer.display{
		display: flex
	}
</style>