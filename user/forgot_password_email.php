
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>
<?php
ob_start();
ini_set('memory_limit', '-1'); 
include 'db_connect.php';

use PHPMailer\PHPMailer\PHPMailer; 
use PHPMailer\PHPMailer\Exception;  
require('./dist/PHPMailer/src/PHPMailer.php');
require('./dist/PHPMailer/src/Exception.php'); 
require('./dist/PHPMailer/src/POP3.php');
require('./dist/PHPMailer/src/SMTP.php'); 

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
  
 
	$nik =  isset($_POST['nik']) ? $_POST['nik'] : "";    
	$email =  isset($_POST['email']) ? $_POST['email'] : "";    
	/*$tgl_lahir = isset($postBody[1]) ? $postBody[1] : "";     
	$tgl1 = date('Y-m-d', strtotime($tgl_lahir));   
	$tgl = date('d-m-Y'); */
	
	$pgsql1 = mysqli_query($conn, "SELECT * FROM employee a 
								left join m_dept b on a.employee_dept=b.dept_id 
                                left join m_jabat c on a.employee_jabat=c.jabat_id
								left join company d on a.employee_company=d.company_id
								WHERE a.employee_id='$nik' and a.employee_email='$email' ");  
			$row = mysqli_fetch_array($pgsql1); 
            $count = mysqli_num_rows($pgsql1);

            if($count>0){
			$employee_id=isset($row['employee_id']) ? $row['employee_id']: '';	  
			$employee_name=isset($row['employee_name']) ? $row['employee_name']: '';
			$employee_email=isset($row['employee_email']) ? $row['employee_email']: '';
			$jabat_name=isset($row['jabat_name']) ? $row['jabat_name']: '';		
			$dept_name=isset($row['dept_name']) ? $row['dept_name']: '';	
			$company_sub_name=isset($row['company_sub_name']) ? $row['company_sub_name']: ''; 
	
			$laporan="<h4><b>Perihal : Forgot Password</b></h4>";
			$laporan ="<br/>";
            $laporan .="<br/>";
            $laporan .="<br/>";
            $laporan .="<br/>";
			$laporan .="<div> Yang Terhormat Bapak/Ibu di tempat,berikut kami kirimkan link reset password untuk karyawan sebagai berikut:";
            $laporan .="<br/>";
            $laporan .="<table width=\"100%\" border=\"1\" align=\"center\" cellpadding=\"3\" cellspacing=\"0\">";
            $laporan .="<tr style=\"bgcolor: blue;\">";
            $laporan .="<th style=\"background-color:#b8deff\">NIK</th><th style=\"background-color:#b8deff\">Nama</th><th style=\"background-color:#b8deff\">Departemen</th><th style=\"background-color:#b8deff\">Jabatan</th><th style=\"background-color:#b8deff\">Unit Bisnis</th><th style=\"background-color:#b8deff\">Email</th>";
            $laporan .="</tr>"; 
            $laporan .="<tr>";
            $laporan .="<td>$employee_id</td><td>$employee_name</td><td>$dept_name</td><td>$jabat_name</td><td>$company_sub_name</td><td>$employee_email</td>";
            $laporan .="</tr>";  
            $laporan .="</table>"; 
             $laporan .="<p>Silahkan klik link aktivasi di bawah ini, atau copy dan paste link ini pada browser Anda. Setelah itu buatlah password baru sesuai dengan ketentuan yang berlaku. pada aplikasi Bunimjo Innovation";
            $laporan .="<br/>";
            $laporan .="<div><a href='http://localhost/buninjo_innovation/reset_password.php?employee_id=$employee_id&email=$employee_email'>Reset Password </a>"; 
            $laporan .="<br/>";
            $laporan .="<br/>";
            $laporan .="<div>Terima kasih.";
            $laporan .="<br/>";
            $laporan .="<br/>";
            $laporan .="<br/>";
            $laporan .="Mohon tidak membalas email ini.";
				

			$mail = new PHPMailer;  
			$mail->isSMTP();     
          //  $mail->Mailer = "smtp";                 
			$mail->SMTPAuth = true;   
            $mail->SMTPAutoTLS = true;           
			$mail->SMTPDebug = 1;
			$mail->Host = "smtp.gmail.com";        //smtp.mail.yahoo.com //smtp.gmail.com 
			$mail->Username = "jimbeamgunz09@gmail.com";   //jimbeamgunz09@gmail.com //jimmy_m_f@yahoo.com
			$mail->Password = "xzeu nsas czqa hdyf";  
		    $mail->SMTPSecure = 'tls';   
            // $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         
			$mail->Port = 587;    //465        //587   
			
			
			$mail->setFrom('jimbeamgunz09@gmail.com', 'Reminder : Reset Password <do-not-reply>');  
			$mail->Sender='jimbeamgunz09@gmail.com';  
			 
			$sqld=mysqli_query($conn, "SELECT * FROM employee WHERE employee_id='$nik'");
			$row = mysqli_fetch_array($sqld); 
			$email2 =isset($row['employee_email']) ? $row['employee_email']: '';	
			 
			if($email=='')
			{  
				 $mail->addAddress($email2);  
			}
			else
			{ 
				$mail->addAddress('jimbeamgunz09@gmail.com'); 
			    $mail->addAddress($email2);  
			} 
	  
					 
			//$mail->addCC('cc@example.com'); 
			//$mail->addBCC('bcc@example.com'); 
			  
			$mail->isHTML(true); 
			  
			$mail->Subject = 'Bunimjo Innovation : Reset Password'; 
			 
			// Mail body content 
			$bodyContent = '<h4>Bunimjo Innovation</h4>'; 
			$bodyContent .= '<b>ILC Dept</b></p>';  
			//$bodyContent .= '<p>Password anda akan berakhir dalam $asss hari lagi';
			$bodyContent .= $laporan;
			$bodyContent .="<h5><a href='#'> Copyright 2023</a></h5>";
			$mail->Body    = $bodyContent; 
                
                // Send email 
           
	// Send email 
	if(!$mail->send()) { 
		echo 'Cant be send email : '.$mail->ErrorInfo; 
	}
	else
	{  
		 if($email!='') 
			{ 
			
				echo "   
					<script type='text/javascript'>
						$(document).ready(function() {
					swal({ 
						title: 'Email Send ',
						allowOutsideClick: false,
                        imageUrl: 'assets/img/logo.png',
						text: 'Email has been send to your email, please check it',
						type: 'success' 
					  }).then(function() { 
						window.location.href = './login.php';
						})}); 
					</script>"; 
			}
	}
	}
	else
	{
		echo "   
		<script type='text/javascript'>
			$(document).ready(function() {
		swal({ 
		  title: 'Wrong ',
			allowOutsideClick: false,
			imageUrl: 'assets/img/logo.png',
			text: 'NIK or Email cant be found',
			type: 'error' 
		  }).then(function() { 
			window.location.href = './forgot_password.php';
			})}); 
		</script>";
	}
		mysqli_close($conn);
		 
?>