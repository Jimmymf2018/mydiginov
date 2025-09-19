<?php 
include 'db_connect.php' ; 
 $pages=35;
 

$file_dok= $_GET['file_dok']; 

?><iframe src="http://docs.google.com/gview?url=assets/uploads/file/<?php echo $file_dok;?>&embedded=true" style="width:550px; height:450px;" frameborder="0"></iframe>
 