<?php session_start();
include 'db_connect.php';
if(isset($_GET['id']) && isset($_SESSION['login_id'])){
	$qry = $conn->query("SELECT * FROM task_list where id = ".$_GET['id'])->fetch_array();

	foreach($qry as $k => $v){
		$$k = $v;
	}
    /*$qry2 = $conn->query("SELECT * FROM task_list where id = '".$_GET['id']."' and user_ids='".$_SESSION['login_id']."'");  
        while($rxw= $qry2->fetch_assoc()):  
        $file_dok=$rxw['file_dok'];*/
}
?>
<div class="container-fluid">
	<form action="" id="manage-task">
		<input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
		<input type="hidden" name="project_id" value="<?php echo isset($_GET['pid']) ? $_GET['pid'] : '' ?>">
		<input  type="hidden" name="user_ids" value="<?php echo $_SESSION['login_id']; ?>">
		<div class="form-group">
			<label for="">Plan</label>
			<input type="text" class="form-control form-control-sm" name="task" value="<?php echo isset($task) ? $task : '' ?>" required>
		</div>
		<div class="form-group">
			<label for="">Description</label>
			<textarea name="description" id="" cols="30" rows="10" class="summernote form-control">
				<?php echo isset($description) ? $description : '' ?>
			</textarea>
		</div>
		<div class="form-group">
			<label for="" class="control-label">Dokumen Project</label>
			<div class="custom-file">
				<input type="file" class="custom-file-input" id="pdf" name="pdf" onchange="displayDoc(this,$(this))">
				<label class="custom-file-label" for="pdf">Choose file</label>
			</div>
		</div>
		<div class="form-group d-flex justify-content-center align-items-center">
			<!--	<embed src="assets/uploads/dokumen/<?php echo $file_dok; ?>" width="800" height="375"  id="cvdoc"  type="application/pdf" accept="application/pdf" >-->
                <?php if(!empty($file_dok)):?>
										<embed src="assets/uploads/task/<?php echo $file_dok; ?>" width="800" height="375"  id="cdoc"  type="application/pdf">
									<?php else: 
									echo "<span class='badge badge-info'>No Document Attachment</span>";?> 
									<?php endif; ?>
            </div>
		<div class="form-group">
			<label for="">Status</label>
			<select name="status" id="status" class="custom-select custom-select-sm">
				<option value="1" <?php echo isset($status) && $status == 1 ? 'selected' : '' ?>>Pending</option>
				<option value="2" <?php echo isset($status) && $status == 2 ? 'selected' : '' ?>>On-Progress</option>
				<option value="3" <?php echo isset($status) && $status == 3 ? 'selected' : '' ?>>Done</option>
			</select>
            
		</div>
	</form>
<?php // endwhile; ?>
</div>

<script>
	$(document).ready(function(){


	$('.summernote').summernote({
        height: 200,
        toolbar: [
            [ 'style', [ 'style' ] ],
            [ 'font', [ 'bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear'] ],
            [ 'fontname', [ 'fontname' ] ],
            [ 'fontsize', [ 'fontsize' ] ],
            [ 'color', [ 'color' ] ],
            [ 'para', [ 'ol', 'ul', 'paragraph', 'height' ] ],
            [ 'table', [ 'table' ] ],
            [ 'view', [ 'undo', 'redo', 'fullscreen', 'codeview', 'help' ] ]
        ]
    })
     })
    
    $('#manage-task').submit(function(e){
    	e.preventDefault()
    	start_load()
    	$.ajax({
    		url:'ajax.php?action=save_task',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast('Task successfully saved',"success");
					setTimeout(function(){
						location.reload()
					},1500)
				}
			}
    	})
    })
</script>

<script>
function displayImg(input,_this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cvimg').attr('src', e.target.result);
	        }

	        reader.readAsDataURL(input.files[0]);
	    }
	}
</script> 


<script>
function displayDoc(input,_this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cvdoc').attr('src', e.target.result);
	        }

	        reader.readAsDataURL(input.files[0]);
	    }
	}
</script> 