<?php
include 'db_connect.php'; 
?>
<div class="col-lg-12">
	<div class="card">
		<div class="card-body">
			<form action="" id="manage_user">
				<input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
				<div class="row">
                <?php  
					$qry = $conn->query("SELECT *,concat(d.firstname,' ',d.lastname) as sname FROM team_list a 
                                            left join m_dept b on a.dept_id=b.dept_id 
                                            LEFT JOIN m_jabat c ON a.jabat_id=c.jabat_id
                                            LEFT JOIN users d ON a.name=d.id
                                            LEFT JOIN company e ON e.company_id=a.company_id 
                                            WHERE a.name='".$_GET['id']."' and a.user_teams='".$_GET['user_teams']."'
                                            GROUP BY a.user_teams
                                            ORDER BY a.id ASC");
					while($row= $qry->fetch_assoc()):  
					?>
					    <div class="col-md-6">
                            <div class="form-group">
                                <label for="" class="control-label">Name : </label>
                                <label><?php echo $row['sname'] ?></label>
                            </div>  
                            <div class="form-group">
                                <label for="" class="control-label">User Role</label>
                               <!-- <select name="type" id="type" class="custom-select custom-select-sm">
                                    <option value="3" <?php echo isset($type) && $type == 3 ? 'selected' : '' ?>>Ketua</option>
                                    <option value="2" <?php echo isset($type) && $type == 2 ? 'selected' : '' ?>>Fasilitator</option>
                                    <option value="1" <?php echo isset($type) && $type == 1 ? 'selected' : '' ?>>Sekretaris</option>
                                    <option value="1" <?php echo isset($type) && $type == 1 ? 'selected' : '' ?>>Mentor</option>
                                    <option value="1" <?php echo isset($type) && $type == 1 ? 'selected' : '' ?>>Anggota</option>
                                </select> -->

                                <select class="form-control form-control-sm select2" name="jabat_id" id="jabat_id" >
                                    <option></option>
                                    <?php 
                                    $teams = $conn->query("SELECT * FROM m_jabat where jabat_id");
                                    while($rww= $teams->fetch_assoc()):
                                    ?>
                                    <option   class="teams<?php echo $rww['jabat_id'] ?>"  role="<?php echo $rww['jabat_id']; ?>" value="<?php echo $rww['jabat_id'] ?>" <?php echo isset($jabat_id) && in_array($rww['jabat_id'],explode(',',$jabat_id)) ? "selected" : '' ?>><?php echo ucwords($rww['jabat_name']) ?></option>
                                  
                                    <?php endwhile; ?>
                                </select>
                            </div> 
						  
				    	<div class="form-group">
							<label class="control-label">Departemen : </label>
						 	<?php
									$result =   $conn->query("SELECT * FROM m_dept WHERE dept_id='".$row['dept_id']."' ORDER BY dept_id ASC ");
									while($val  =   $result->fetch_assoc()){
									?>
                                    <label ><?php echo $val['dept_name']; ?></label>
							 	<?php }?> 
							 
							<small id="#msg"></small>
						</div>
						<div class="form-group">
							<label class="control-label">Team Name : </label>
							<label ><?php echo $_GET['user_teams']; ?></label>
							<small id="#msg"></small>
						</div>
						<div class="form-group">
							<label class="control-label">Company  : </label>
                            <?php
									$result =   $conn->query("SELECT * FROM company WHERE company_id='".$row['company_id']."' ");
									while($val  =   $result->fetch_assoc()){
									?>
									<label value="<?php echo $val['company_sub_name']?>" data-subtext="(<?php echo $val['company_sub_name']?>)"><?php echo mb_strtoupper($val['company_sub_name'],'UTF-8')?></label>
								<?php }?> 
						  	</div>
						 
					</div>
				</div> 
				<hr>
				<div class="col-lg-12 text-right justify-content-center d-flex">
					<button class="btn btn-primary mr-2">Save</button>
					<button class="btn btn-secondary" type="button" onclick="location.href = 'index_mng.php?page=team_list'">Cancel</button>
				</div>
				<?php endwhile; ?>

			</form>
		</div>
	</div>
</div>
<style>
	img#cimg{
		height: 15vh;
		width: 15vh;
		object-fit: cover;
		border-radius: 100% 100%;
	}
</style>
<script>
	$('[name="password"],[name="cpass"]').keyup(function(){
		var pass = $('[name="password"]').val()
		var cpass = $('[name="cpass"]').val()
		if(cpass == '' ||pass == ''){
			$('#pass_match').attr('data-status','')
		}else{
			if(cpass == pass){
				$('#pass_match').attr('data-status','1').html('<i class="text-success">Password Matched.</i>')
			}else{
				$('#pass_match').attr('data-status','2').html('<i class="text-danger">Password does not match.</i>')
			}
		}
	})
	function displayImg(input,_this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cimg').attr('src', e.target.result);
	        }

	        reader.readAsDataURL(input.files[0]);
	    }
	}
	$('#manage_user').submit(function(e){
		e.preventDefault()
		$('input').removeClass("border-danger")
		start_load()
		$('#msg').html('')
		if($('[name="password"]').val() != '' && $('[name="cpass"]').val() != ''){
			if($('#pass_match').attr('data-status') != 1){
				if($("[name='password']").val() !=''){
					$('[name="password"],[name="cpass"]').addClass("border-danger")
					end_load()
					return false;
				}
			}
		}
		$.ajax({
			url:'ajax.php?action=save_user',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast('Data successfully saved.',"success");
					setTimeout(function(){
						location.replace('index.php?page=user_list')
					},750)
				}else if(resp == 2){
					$('#msg').html("<div class='alert alert-danger'>Email already exist.</div>");
					$('[name="email"]').addClass("border-danger")
					end_load()
				}
			}
		})
	})
</script>