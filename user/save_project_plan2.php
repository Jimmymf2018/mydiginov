<?php
 error_reporting(E_ALL);
  ini_set('display_errors',1);
  ini_set('log_errors',1);

include 'db_connect.php';

session_start();   

if(isset($_POST['submit'])) {      
  //if (!empty(isset($_FILES['uploadedFile'])) && !empty($_FILES['uploadedFile']['error']) === UPLOAD_ERR_OK) { 

       $fileTmpPath = $_FILES['uploadedFile']['tmp_name'];
            $fileName = $_FILES['uploadedFile']['name'];
            $fileSize = $_FILES['uploadedFile']['size'];
            $fileType = $_FILES['uploadedFile']['type'];
            $fileNameCmps = explode(".", $fileName);
            $fileExtension = strtolower(end($fileNameCmps));


            $length = 15;    
            $count= $conn->query("SELECT count(*)as tot  FROM project_plan"); 
            while($pow= $count->fetch_assoc()):
            $ngen = $pow['tot'];
            $run = sprintf("%'.05d\n", $ngen+1);
            $comp= $_SESSION['login_company_subname_title'] ;  
            $code= trim(substr(('PL'.$comp.date("y").$run),0,$length));

            $project_plan=$code; 
            $project_id=$_POST['project_namex_plan']; 
            $desc_plan=$_POST['desc_plan']; 
            
            $p_kpi=$_POST['p_kpi'];
            $p_unit=$_POST['p_unit'];
            $p_baseline=$_POST['p_baseline'];
            $p_target=$_POST['p_target']; 

            $p_plan=isset($_POST['p_plan']) ? $_POST['p_plan']: ''; 
            $p_do=isset($_POST['p_do']) ? $_POST['p_do']: ''; 
            $p_check=isset($_POST['p_check']) ? $_POST['p_check']: ''; 
            $p_final=isset($_POST['p_final']) ? $_POST['p_final']: ''; 
            /*
            $a_plan=isset($_POST['a_plan']) ? $_POST['p_plan']: ''; 
            $a_do=isset($_POST['a_do'])  ? $_POST['a_do']: ''; 
            $a_check=isset($_POST['a_check']) ? $_POST['a_check']: ''; 
            $a_final=isset($_POST['a_final']) ? $_POST['a_final']: ''; 
              */
            $x_no=$_POST['x_no'];  
            $x_problem=$_POST['x_problem'];    
            $x_improvement=$_POST['x_improvement'];    
            $x_when=$_POST['x_when'];    
           // $x_action=$_POST['x_action'];   

            $a_plan=isset($_POST['a_plan'])?$_POST['a_plan']:''; 
            $a_do=isset($_POST['a_do'])?$_POST['a_do']:''; 
            $a_check=isset($_POST['a_check'])?$_POST['a_check']:''; 
            $a_final=isset($_POST['a_final'])?$_POST['a_final']:''; 
            
            /*$d_plan=isset($_POST['d_plan'])?$_POST['d_plan']:''; 
            $d_do=isset($_POST['d_do'])?$_POST['d_do']:''; 
            $d_check=isset($_POST['d_check'])?$_POST['d_check']:''; 
            $d_final=isset($_POST['d_final'])?$_POST['d_final']:''; 
            */
            $approve_plan=''; 
            $date_approve_plan='';  
		       $desc_plan1='';                     
		$tgl= date('Y-m-d H:i:s');
 echo strip_tags($_POST['project_namex_plan']); 
echo strip_tags($_POST['code']); 
echo $project_id; 
echo $project_plan;
echo $a_plan; 
 
            $sql4 = "INSERT INTO project_plan(project_plan, project_id, desc_plan, p_kpi, p_unit, p_baseline, p_target, project_y, p_plan, p_do, p_check, p_final, a_plan, a_do, a_check, a_final, file_dok, approve_plan, approve_plan2, approve_plan3, date_approve_plan, date_approve_plan3, date_approve_plan2, desc_plan1, desc_plan2, desc_plan3, reject1, reject2, date_reject1, date_reject2, desc_reject1, desc_reject2, status_plan, date_created) 
                    VALUES ('".$project_plan."','".$project_id."','".$desc_plan."','".$p_kpi."','".$p_unit."','".$p_baseline."','".$p_target."','','".$d_plan."','".$d_do."','".$d_action."','".$d_final."','".$a_plan."','".$a_do."','".$a_check."','".$a_final."','".$fname."',0, 0, 0, '', '', '', '', '', '', 0, 0, '', '', '', '',1,'".$tgl."')";
                        
           
             if(mysqli_query($conn, $sql4)){  			
		   echo "OK";
		}else {
        	    echo "Error" . mysqli_error($conn);
   		}

              endwhile; 


 
			mysqli_close($conn);
}else{echo "Error" . mysqli_error($conn);
}
//}
?>
 