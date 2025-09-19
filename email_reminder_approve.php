<?php
	ini_set('memory_limit', '-1');
	  
	$beginDate = date('Y-m-d H:i:s');	
	echo $beginDate;
	     
    include 'db_connect.php';
	use PHPMailer\PHPMailer\PHPMailer; 
	use PHPMailer\PHPMailer\Exception;  
        require('./dist/PHPMailer/src/PHPMailer.php');
		require('./dist/PHPMailer/src/Exception.php');
		//require('./dist/PHPMailer/src/OAuth.php');
		require('./dist/PHPMailer/src/POP3.php');
		require('./dist/PHPMailer/src/SMTP.php'); 
	
		 
	 
	$sql1 =mysqli_query($conn,"SELECT * FROM team_list ORDER BY id"); 
	while($raw = mysqli_fetch_array($sql1)){ 
	
	$tgl_sekarang=date("Y-m-d"); 
	//$nik=isset($raw['employee_id']) ? $raw['employee_id']: ''; 
	$tgl_update=isset($raw['date_approve1']) ? $raw['date_approve1']: '';  
	$date_created=isset($raw['date_created']) ? $raw['date_created']: '';   
	$teams_id=isset($raw['teams_id']) ? $raw['teams_id']: '';   
	$nik='100007';
	$jangka_waktu = strtotime('-90 days', strtotime($date_created)); 
	$tgl_exp= date("Y-m-d",$jangka_waktu); 
	 
	$date_diff=(strtotime($date_created)-strtotime($tgl_sekarang)) / 86400;
	$dayleft= round($date_diff, 0);
	$tempo = date('Y-m-d',  strtotime($date_created));
	$tgl= date("d-m-Y",strtotime($date_created));			
    $tgl_tempo2 = date('d-m-Y', strtotime($dayleft));
	
	if($dayleft<0)
	{ 
			$pgsql21 = mysqli_query($conn, "SELECT * FROM   team_list  
								WHERE  teams_id='$teams_id'");
			$row1 = mysqli_fetch_array($pgsql21); 
			$jsonData = json_encode($row1); 
			echo $jsonData."\n";
			
			//echo $nik;
			$pgsql1 = mysqli_query($conn, "SELECT * FROM team_list  a LEFT JOIN employee b
								ON a.facilitator_id = b.employee_id
								WHERE  a.teams_id='$teams_id'");
			$row = mysqli_fetch_array($pgsql1); 
			$teams_name=isset($row['teams_name']) ? $row['teams_name']: '';	 
			$employee_id=isset($row['employee_id']) ? $row['employee_id']: '';
			$employee_name=isset($row['employee_name']) ? $row['employee_name']: '';
			$email=isset($row['employee_email']) ? $row['employee_email']: '';		
			$date_created=isset($raw['date_created']) ? $raw['date_created']: '';   				 
			$enid=base64_encode($teams_name); 
	
			$laporan="<h4><b>Perihal : Team Approval</b></h4>";
			$laporan ="<br/>";
			$laporan .="<div> Yang Terhormat Bapak/Ibu di tempat,melalui ini kami sampaikan bahwa Approval dapat dilakukan untuk Team sebagai berikut : ";
			$laporan .="<br/>";
			$laporan .="<table width=\"100%\" border=\"1\" align=\"center\" cellpadding=\"3\" cellspacing=\"0\">";
			$laporan .="<tr style=\"bgcolor: blue;\">";
			$laporan .="<th style=\"background-color:#b8deff\">Teams Name</th><th style=\"background-color:#b8deff\">Facilitator</th><th style=\"background-color:#b8deff\">Date Created</th>";
			$laporan .="</tr>"; 
			$laporan .="<tr>";
			$laporan .="<td>$teams_name</td><td>$employee_name</td><td>$date_created</td>";
			$laporan .="</tr>"; 
			$laporan .="</table>";  
			$laporan .="<p>Segera lakukan Approval pada aplikasi Bunimjo Innovation anda.</p>";
			$laporan .="<br/>";
			$laporan .="<br/>";
			$laporan .="<div> Terima Kasih";
			$laporan .="<br/>";
			$laporan .="<br/>";
			$laporan .="<br/>";
				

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
			
			
			$mail->setFrom('jimmymf@korindo.co.id', 'Reminder : Approval Team <do-not-reply>');  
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
				$mail->addAddress($email); 
			    $mail->addAddress($email2);  
			} 
	  
					 
			//$mail->addCC('cc@example.com'); 
			//$mail->addBCC('bcc@example.com'); 
			  
			$mail->isHTML(true); 
			  
			$mail->Subject = 'Bunimjo Innovation - Reminder : Approval Expired'; 
			 
			// Mail body content 
			$bodyContent = '<h1>Bunimjo Innovation - Reminder</h1>'; 
			$bodyContent .= '<b>ILC Dept</b></p>';  
			//$bodyContent .= '<p>Password anda akan berakhir dalam $asss hari lagi';
			$bodyContent .=$laporan;
			$bodyContent .="<h5><a href='#'> Copyright 2023</a></h5>";
			$mail->Body    = $bodyContent; 
			 
			// Send email 
			if(!$mail->send()) { 
				echo 'Message could not be sent. Mailer Error: '.$mail->ErrorInfo; 
			} else { 
				 echo 'Message has been sent.'; 
			} 
	} 
	
	}
		mysqli_close($conn);
		
		echo "\r\n";
		$finishDate = date("Y-m-d H:i:s ");
		echo $finishDate;	'<br>';
		 echo $dayleft;
        echo $employee_id;
?>