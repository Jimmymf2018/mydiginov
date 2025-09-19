<?php 
include('db_connect.php');
session_start();
if(isset($_GET['id'])){
	$qry = $conn->query("SELECT * FROM team_list where id = ".$_GET['id']);
	foreach($qry->fetch_array() as $k =>$v){
		$meta[$k] = $v;
	}
}
?>
<div class="container-fluid">
	<div id="msg"></div>
	<form action="" id="manage-approve">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="project_id" value="<?php echo isset($meta['user_teams']) ? $meta['user_teams'] : '' ?>">
		<div class="form-group">
			<label for="">Team</label>
			<input type="text" class="form-control form-control-sm" name="user_teams" value="<?php echo isset($meta['user_teams']) ? $meta['user_teams'] : '' ?>" required>
		</div>
        <div class="form-group">
			<label for="">Team Leader</label>
			<input type="text" class="form-control form-control-sm" readonly name="user_teams" value="<?php echo isset($dd) ? $dd : '' ?>" required>
		</div>
		<div class="form-group">
			<label for="">Description</label>
			<textarea name="description" id="" cols="30" rows="10" class="form-control">
				<?php echo isset($description) ? $description : '' ?>
			</textarea>
		</div> 
	</form>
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
    
    $('#manage-approve').submit(function(e){
    	e.preventDefault()
    	start_load()
    	$.ajax({
    		url:'ajax.php?action=approved_team1',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast('Approved successfully saved',"success");
					setTimeout(function(){
						location.reload()
					},1500)
				}
			}
    	})
    })
</script>