
<?php
include 'db_connect.php';
$qry = $conn->query("SELECT * FROM team_list where user_teams = '".$_GET['teams']."'")->fetch_array();
foreach($qry as $k => $v){
	$$k = $v;
}
//include 'new_team.php';
?>	
<style>
	label span { color: red; }
	</style>

<style>  
table {
  border: 1px solid #ccc;
  border-collapse: collapse;
  margin: 0;
  padding: 0;
  width: 100%;
  table-layout: fixed;
}

table caption {
  font-size: 1.5em;
  margin: .5em 0 .75em;
}

table tr {
  background-color: #f8f8f8;
  border: 1px solid #ddd;
  padding: .35em;
}

table th,
table td {
  padding: .625em;
  text-align: center;
}

table th {
  font-size: .85em;
  letter-spacing: .1em;
  text-transform: uppercase;
}

@media screen and (max-width: 600px) {
  table {
    border: 0;
  }

  table caption {
    font-size: 1.3em;
  }
  
  table thead {
    border: none;
    clip: rect(0 0 0 0);
    height: 1px;
    margin: -1px;
    overflow: hidden;
    padding: 0;
    position: absolute;
    width: 1px;
  }
  
  table tr {
    border-bottom: 3px solid #ddd;
    display: block;
    margin-bottom: .625em;
  }
  
  table td {
    border-bottom: 1px solid #ddd;
    display: block;
    font-size: .8em;
    text-align: right;
  }
  
  table td::before {
    /*
    * aria-label has no advantage, it won't be read inside a table
    content: attr(aria-label);
    */
    content: attr(data-label);
    float: left;
    font-weight: bold;
    text-transform: uppercase;
  }
  
  table td:last-child {
    border-bottom: 0;
  }
}
 
/* general styling */
body {
  font-family: "Open Sans", sans-serif;
  line-height: 1.25;
}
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
					url:'action-form.ajax.php',
					data:{'action':'addDataRow'},
					success: function(data){
						$('#tb').append(data);
						$('.selectpicker').selectpicker('refresh');
						$('#save').removeAttr('hidden',true);
					}
				});
			});
			
			$("#form").on("submit",function(){
				$.ajax({
					type:'POST',
					url:'action-form.ajax.php',
					data:$(this).serialize(),
					success: function(data){
						var a	=	data.split('|***|');
						if(a[1]=="add"){
							$('#msg').html(a[0]);
							setTimeout(function(){location.reload();},1500);
						}
					}
				});
			});
			
		});
		</script>
<div style="overflow-x:auto;">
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
		<div class="card-body">  
       <form id="form" method="post" onSubmit="return false;">
              <div class="col-md-6">
                    <div class="form-group">
                      <label for="" class="control-label">Team Name &nbsp;&nbsp;: </label>
                      <label for="" name="user_teams" class="control-label"><?php echo isset($user_teams) ? $user_teams : '' ?></label>
                     </div>
                </div>
                <div class="col-md-6">
                <div class="form-group">
                <label for="" class="control-label">Manager&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: </label> 
                    <?php 
                    $teams = $conn->query("SELECT * FROM management where management_id='$management_id'");
                    while($row= $teams->fetch_assoc()):
                    ?> 
                     <label for="" class="control-label"><?php echo ucwords($row['management_name']) ?></label>
                    <?php endwhile; ?> 
                </div>
            </div>
          <div class="col-md-6">
            <div class="form-group">
              <label for="" class="control-label">Slogan Team &nbsp;:</label>
              <label for=""  name="slogan_teams" class="control-label"><?php echo isset($slogan_teams) ? $slogan_teams : '' ?></label>
                </div>
          </div>
                <input type="hidden" name="action" value="saveAddMore">
                <table class="table table-striped table-bordered" id="sortable" style="width:100%" >
                    <thead>
                        <tr>
                            <th>#</th> 
                            <th>Name</th>
                            <th>Level</th> 
                            <th>Company</th>
                            <th>Date</th> 
                        </tr>
                    </thead>
                    <tbody id="tb">
                            <?php 
                                $s  =   ''; 
                                $s++;  ?>
                            <tr>
                                <td>-</td>
                                <td>-</td> 
                                <td>-</td> 
                                <td>-</td> 
                                <td>-</td> 
                            </tr> 
                    </tbody>  
                    <tfoot>
                        <tr>
                        <td colspan="6">
                          <a href="javascript:;" class="btn btn-outline-danger" id="addmore"><i class="fa fa-fw fa-plus-circle"></i> Add Teams</a>
                          <button type="submit" name="save" id="save" value="save" class="btn btn-outline-success" hidden><i class="fa fa-fw fa-save"></i> Save</button>
                      </td>
                        </tr>
                    </tfoot>
                </table>  
                </div>
          </form>
          </div> 


    </div>
    </div>
</div>


<script type="text/javascript"> 
 $(document).ready(function() {
    var table = $('#sortable').DataTable( { 
    responsive: true,
	bPaginate: false,
	searching: false,
	info: false,
    } );
 
    new $.fn.dataTable.FixedHeader( table );
} );  
</script> 