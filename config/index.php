<?php 
include('inc/header.php');
?>
<title>Bunimjo Innovation</title>
<script src="js/jquery.dataTables.min.js"></script>
<script src="js/dataTables.bootstrap.min.js"></script>		
<link rel="stylesheet" href="css/dataTables.bootstrap.min.css" />
<script src="js/ajax.js"></script>	
<?php include('inc/container.php');?>
<div class="container contact">	
	<h2>Bunimjo Innovation</h2>	
	<div class="col-lg-10 col-md-10 col-sm-9 col-xs-12">   		
		<div class="panel-heading">
			<div class="row">
				<div class="col-md-10">
					<h3 class="panel-title"></h3>
				</div>
				<div class="col-md-2" align="right">
					<button type="button" name="add" id="addRecord" class="btn btn-success">Add New Record</button>
				</div>
			</div>
		</div>
		<table id="recordListing" class="table table-bordered table-striped">
			<thead>
				<tr>
					<th>#</th>
					<th>Name</th>					
					<th>Age</th>					
					<th>Skills</th>
					<th>Address</th>
					<th>Designation</th>					
					<th>Action</th>
					<th></th>					
				</tr>
			</thead>
		</table>
	</div>
	<div id="recordModal" class="modal fade">
    	<div class="modal-dialog">
    		<form method="post" id="recordForm">
    			<div class="modal-content">
    				<div class="modal-header">
    					<button type="button" class="close" data-dismiss="modal">&times;</button>
						<h4 class="modal-title"><i class="fa fa-plus"></i> Edit Record</h4>
    				</div>
    				<div class="modal-body">
						<div class="form-group"
							<label for="name" class="control-label">Name</label>
							<input type="text" class="form-control" id="project_id" name="project_id" placeholder="Name" required>			
						</div>
						<div class="form-group">
							<label for="age" class="control-label">Company</label>							
							<input type="number" class="form-control" id="company_id" name="company_id" placeholder="Company">							
						</div>	   	
						<div class="form-group">
							<label for="lastname" class="control-label">Employee</label>							
							<input type="text" class="form-control"  id="employee_id" name="employee_id" placeholder="Employee" required>							
						</div>	 
						<div class="form-group">
							<label for="address" class="control-label">Date</label>							
							<textarea class="form-control" rows="5" id="date_teams" name="date_teams"></textarea>							
						</div>
						<div class="form-group">
							<label for="lastname" class="control-label">Status</label>							
							<input type="text" class="form-control" id="status_team" name="status_team" placeholder="Status">			
						</div>						
    				</div>
    				<div class="modal-footer">
    					<input type="hidden" name="id" id="id" />
    					<input type="hidden" name="action" id="action" value="" />
    					<input type="submit" name="save" id="save" class="btn btn-info" value="Save" />
    					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
    				</div>
    			</div>
    		</form>
    	</div>
    </div>
</div>	
<?php include('inc/footer.php');?>