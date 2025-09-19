<!DOCTYPE html>
<html lang="en"> 
<meta name="viewport"  charset="UTF-8" content="width=device-width, initial-scale=1.0" >
	<link rel="shortcut icon" href="assets/img/logo.ico">
<?php ?>
<?php  
include 'db_connect.php'; 
session_start();
$emp_id=$_GET['emp_id'];
$qry = "SELECT  * ,employee_id as emp  FROM users WHERE  employee_id='".$emp_id."'"; 
$result = mysqli_query($conn, $qry);
$jumlah = mysqli_num_rows($result);  
$data =  mysqli_fetch_assoc($result); 

if($jumlah>0){
$_SESSION['login_jabatan'] = $data['jabatan']; 
$_SESSION['login_company_id'] = $data['company_id']; 
$_SESSION['login_username'] = $data['username'];
$_SESSION['login_emp'] = $data['emp'];


  if(!isset($_SESSION['system'])){

    $system = $conn->query("SELECT * FROM system_settings")->fetch_array();
    foreach($system as $k => $v){
      $_SESSION['system'][$k] = $v;
    }
  }
  ob_end_flush();

  $pages=0;
	 include 'header.php' 
?>
<style>
html, body {
  margin-top: 10px;
  margin-bottom: 100px;
  margin-right: 30px;
  margin-left: 50px;
  height: 100%; } 
section { 
  display: block;
  background-color: white;
}  
section {
    display: block; 
    padding: 5px; 
} 


@media screen and (max-width: 320px) {
  body {
  margin-top: 10px;
  margin-bottom: 10px;
  margin-right: 10px;
  margin-left: 10px;
  height: 100%; } 
}
 @media screen and (max-width: 480px) {
  body {
  margin-top: 10px;
  margin-bottom: 10px;
  margin-right: 10px;
  margin-left: 10px;
  height: 100%; } 
}

 @media screen and (max-width: 600px) {
  body {
  margin-top: 10px;
  margin-bottom: 10px;
  margin-right: 10px;
  margin-left: 1%0px;
  height: 80%; } 
}

 @media screen and (max-width: 768px) {
  body {
  margin-top: 10px;
  margin-bottom: 10px;
  margin-right: 10px;
  margin-left: 10px;
  height: 100%; } 
}
 @media screen and (max-width: 900px) {
  body {
  margin-top: 10px;
  margin-bottom: 10px;
  margin-right: 10px;
  margin-left: 10px;
  height: 100%; } 
}

 @media screen and (max-width: 1024px) {
  body {
  margin-top: 10px;
  margin-bottom: 10px;
  margin-right: 10px;
  margin-left: 10px;
  height: 100%; } 
}  

 @media screen and (max-width: 1200px) {
  body {
  margin-top: 5px;
  margin-bottom: 5px;
  margin-right: 5px;
  margin-left: 5px;
  height: 100%; } 
}
/*=====*/
 
.modal-open .select2-dropdown {
z-index: 10060;
}

.modal-open .select2-close-mask {
z-index: 10055;
}

.row-full{
 width: 100vw;
 position: relative;
 margin-left: -51vw;  
 left: 50%;
}
</style> 
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script> 
  

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.2.1.js"></script>

<script>
$(document).ready(function(){
	$(".icon-input-btn").each(function(){
        var btnFont = $(this).find(".btn").css("font-size");
        var btnColor = $(this).find(".btn").css("color");
      	$(this).find(".fa").css({'font-size': btnFont, 'color': btnColor});
	}); 
});
</script>
 
  </script>
<?php // $pages = $_GET['pages'];?>
 <body>
	<?php  include 'navbar.php'; ?>
  <br>
  Welcome <b><?php echo $_SESSION['login_username'];?></b>,
    <!-- Main content --> 
      <div class="container-fluid scrollable"  style="margin-left:10px" >
          <div class="row-full">
            <?php 
              $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
              if(!file_exists($page.".php")){
                  include '404.html';
              }else{
                //preg_replace('~^[\'"]?(.*?)[\'"]?$~', '$1', $string); 
               // trim(preg_replace('/ +/', ' ', preg_replace('/[^A-Za-z0-9 ]/', ' ', urldecode(html_entity_decode(strip_tags(strtoupper($page)))))))
               echo "<title>'".htmlspecialchars(trim(preg_replace('/ +/', ' ', preg_replace('/[^A-Za-z0-9 ]/', ' ', urldecode(html_entity_decode(strip_tags(strtoupper($page))))))))."'</title>";
                include $page.'.php'; 
                }
              ?>
          </div> 
      </div> 
<?php include 'footer.php' ?>
</div>   

 <?PHP } ?>
<script>
</script>

<script>
$('country').on('select2:open', function(e){
    $('.myModal').parent().css('z-index', 99999);
});
</script>

</section> 
</body>
</html>
