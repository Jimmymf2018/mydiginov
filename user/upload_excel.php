<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>

<?php /*
$valid_extensions = array('xls', 'xlsx'); // valid extensions
$path = 'template/'; // upload directory
if(!empty($_POST['employee_id']) ||!empty($_POST['username']) || !empty($_POST['email'])  || !empty($_POST['jabatan'])|| !empty($_POST['dept'])|| !empty($_POST['company_id']))
{
$img = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];
// get uploaded file's extension
$ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
// can upload same image using rand function
$final_image = rand(1000,1000000).$img;
// check's valid format
if(in_array($ext, $valid_extensions)) 
{ 
$path = $path.strtolower($final_image); 
if(move_uploaded_file($tmp,$path)) 
{
echo "<img src='$path' />";
$employee_id = $_POST['employee_id'];
$username = $_POST['username'];
$email = $_POST['email'];
$jabatan = $_POST['jabatan'];
$dept = $_POST['dept'];
$company_id = $_POST['company_id'];
//include database configuration file
include('db_connect.php');
include "assets/dist/plugins/excel_reader2.php";
//insert form data in the database
$insert = $db->query("INSERT INTO users(employee_id, username, email, password, jabatan, dept, company_id, avatar, login, date_created) VALUES ('$employee_id','$username','$email','$password','$jabatan','$dept','$company_id','$avatar',0,,'".date('Y-m-d H:i:s')."')");
//echo $insert?'ok':'err';
}
} 
else 
{
echo 'invalid';
}
}*/
?>
<?php 
/*
include('db_connect.php');
include 'assets/dist/plugins/excel_reader2.php';

// upload file xls
$target = 'template/'.basename($_FILES['filepegawai']['name']) ;
move_uploaded_file($_FILES['filepegawai']['tmp_name'], $target);
 

chmod($_FILES['filepegawai']['name'],0777);
 

$data = new Spreadsheet_Excel_Reader($_FILES['filepegawai']['name'],false);

$jumlah_baris = $data->rowcount($sheet_index=0);
 

$berhasil = 0;
for ($i=2; $i<=$jumlah_baris; $i++){
 
	
	$employee_id     = $data->val($i, 1);
	$username   = $data->val($i, 2);
	$email  = $data->val($i, 3);
	$jabatan  = $data->val($i, 4);
	$dept  = $data->val($i, 5);
	$company_id  = $data->val($i, 6);

	if($employee_id != "" && $username != "" && $email != "" && $jabatan != "" && $dept != "" && $company_id != ""){
		mysqli_query($conn,"INSERT INTO users(employee_id, username, email, password, jabatan, dept, company_id, avatar, login, date_created) VALUES ('$employee_id','$username','$email','','$jabatan','$dept','$company_id','',0,'".date('Y-m-d H:i:s')."')");
		$berhasil++;
	}
}
 
unlink($_FILES['filepegawai']['name']); 

header("location:index_team.php?page=user_add");*/
?>
<?php


//require('dist/spreadsheet-reader-master/php-excel-reader/excel_reader2.php');
require('assets/dist/plugins/excel_reader2.php');
require('dist/spreadsheet-reader-master/SpreadsheetReader.php');
require('db_connect.php');


if(isset($_POST['Submit'])){


  $mimes = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.oasis.opendocument.spreadsheet'];
  if(in_array($_FILES["file"]["type"],$mimes)){


    $uploadFilePath = 'template/'.basename($_FILES['file']['name']);
    move_uploaded_file($_FILES['file']['tmp_name'], $uploadFilePath);


     
   // echo "You have total ".$totalSheet." sheets".


  //  $html="<table border='1'>";
   // $html.="<tr><th>NIK</th><th>Employee</th></tr>";
   $Reader = new SpreadsheetReader($uploadFilePath);


   $totalSheet = count($Reader->sheets());
   
    /* For Loop for all sheets */
    for($i=0;$i<$totalSheet;$i++){


      $Reader->ChangeSheet($i);


      foreach ($Reader as $Row)
      {

      
     //   $html.="<tr>";
       // $title = isset($Row[0]) ? $Row[0] : '';
      //  $description = isset($Row[1]) ? $Row[1] : '';
		//$employee_id     =isset($Row[0]) ? $Row[0] : '';

    $employee_id = "";
                if(isset($Row[0])) {
                    $employee_id = mysqli_real_escape_string($conn,$Row[0]);
                }
		//$username   = isset($Row[1]) ? $Row[1] : '';
    $username = "";
    if(isset($Row[1])) {
        $username = mysqli_real_escape_string($conn,$Row[1]);
    }
		//$email  = isset($Row[2]) ? $Row[2] : '';
    $email = "";
    if(isset($Row[2])) {
        $email = mysqli_real_escape_string($conn,$Row[2]);
    }
		//$jabatan  =isset($Row[3]) ? $Row[3] : '';
    $jabatan = "";
    if(isset($Row[3])) {
        $jabatan = mysqli_real_escape_string($conn,$Row[3]);
    }
		//$dept  = isset($Row[4]) ? $Row[4] : '';
    $dept = "";
    if(isset($Row[4])) {
        $dept = mysqli_real_escape_string($conn,$Row[4]);
    }
	//	$company  = isset($Row[5]) ? $Row[5] : '';
    $company = "";
    if(isset($Row[5])) {
        $company = mysqli_real_escape_string($conn,$Row[5]);
    }
      //  $html.="<td>".$employee_id."</td>";
      //  $html.="<td>".$username."</td>";
      //  $html.="</tr>";
 
echo $jabatan ;
      $sql1 =  "SELECT * FROM m_jabat WHERE jabat_name='".$jabatan."'";
      $result1 = mysqli_query($conn, $sql1);
      $data1 =  mysqli_fetch_assoc($result1);
      $jabat_id = $data1['jabat_id'];
 
 
      $sql2 =  "SELECT * FROM m_dept WHERE dept_name='".$dept."'";
      $result2 = mysqli_query($conn, $sql2);
      $data2 =  mysqli_fetch_assoc($result2);
      $dept_id = $data2['dept_id'];

      
 
      $sql3 =  "SELECT * FROM company WHERE company_subname_title='".$company."'";
      $result3 = mysqli_query($conn, $sql3);
      $data3 =  mysqli_fetch_assoc($result3);
      $company_id = $data3['company_id'];


      if($jabat_id>0 && $dept_id>0 && $company_id>0){
         $query = "INSERT INTO users(employee_id, username, email, password, jabatan, dept, company_id, avatar, login, date_created)
          values('$employee_id','$username','$email','202cb962ac59075b964b07152d234b70','$jabat_id','$dept_id','$company_id','',0,'".date('Y-m-d H:i:s')."')";
         $query2 = "INSERT INTO employee(employee_id, employee_name, employee_dept, employee_jabat, employee_company, employee_email,employee_status)
         values('$employee_id','$username','$dept_id','$jabat_id','$company_id','$email',1)";
         $conn->query($query);
         $conn->query($query2);

         echo "<script type='text/javascript'>
         $(document).ready(function() {
         swal({ 
             title: 'Add User',
             allowOutsideClick: false,
             imageUrl: 'assets/img/logo_login.png',
             text: 'User Add Succesfully',
             type: 'success' 
         }).then(function(isConfirm) { 
            location.reload();
       } else {
             window.location.href = 'index_team.php?page=user_add'; 
            } })}); 
         </script>";   

		      header("location:index_team.php?page=user_add");  
        }
       } 
    }


 //  $html.="</table>";
 //   echo $html; 
  

  }else { 
    die("<br/>Sorry, File type is not allowed. Only Excel file."); 
  }


}


?>