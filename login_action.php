<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>
<link href="assets/dist/css/sweetalert4.1.5.css" rel="stylesheet"/> 
<script src="https://cdn.jsdelivr.net/sweetalert2/4.1.5/sweetalert2.js"></script>
	<link rel="shortcut icon" href="assets/img/logo.ico">
<!--<style>
  .inline-flex {
  display: inline-flex !important;
  margin: .5em !important;
}
#myDiv .swal2-container {
    position:inherit;
    height:500px;
    width:500px;
}

</style>
<div class="myClass" id="myDiv">--->

<?php
 
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);/**/
include('db_connect.php');
/*
if ( $_SERVER['REQUEST_URI'] == 'http://10.12.1.60/mydiginov/' ):
  $session_name = 'session1';
else:
  $session_name = 'session2';
endif;*/
//define('APPLICATION_ID', "MyDiginov");
//session_name(APPLICATION_ID);

    $email = $_POST['email']; 
	  $company_id = $_POST['company_id']; 
	  $password =  md5($_POST['password']) ; 

    $sql = "SELECT * ,a.employee_id as emp FROM  users  a 
            left join employee b ON a.employee_id=b.employee_id 
            left join company c ON a.company_id=c.company_id 
            left join m_dept d ON a.dept=d.dept_id 
            left join m_jabat e ON a.jabatan=e.jabat_id 
            WHERE a.email='".$email."' AND  a.password='".$password."' and a.company_id='".$company_id."'";
		 
      $result = mysqli_query($conn, $sql);
      $jumlah = mysqli_num_rows($result);  
      $data =  mysqli_fetch_assoc($result); 

	if ($jumlah == 1) {  
    
		session_start();   
		$_SESSION['login_inov_emp'] = $data['emp'];
		$_SESSION['login_inov_username'] = $data['username'];
		$_SESSION['login_inov_password'] = $data['password'];
		$_SESSION['login_inov_email'] = $data['email']; 
		$_SESSION['login_inov_jabatan'] = $data['jabatan']; 
		$_SESSION['login_inov_jabat_name'] = $data['jabat_name']; 
		$_SESSION['login_inov_dept'] = $data['dept_name']; 
		$_SESSION['login_inov_company_id'] = $data['company_id']; 
		$_SESSION['login_inov_company_name'] = $data['company_name']; 
		$_SESSION['login_inov_company_sub_name'] = $data['company_sub_name'];   
		$_SESSION['login_inov_company_subname_title'] = $data['company_subname_title'];   
    $_SESSION['login_inov_id'] = $data['id'];	 
    $_SESSION['login_inov_login'] = $data['login'];	 
    $_SESSION['login_inov_time'] = time(); 
    
        $jabatan =$data['jabatan']; 
		    $login_username = $data['username'];
        $jabat_name =$data['jabat_name']; 
        $login = $data['login'];	
        $logid= $_SESSION['login_inov_jabatan']; 
        $logo= $_SESSION['login_inov_login'];

                    if($_SESSION['login_inov_jabatan']==208 && $_SESSION['login_inov_email']==$email){  
                      if($logo==1){ 
                        echo " <script type='text/javascript'>
                          $(document).ready(function() {
                          Swal.fire({
                          title: '세션이 사용 중입니다.',
                          text: 'Your Session Being Use', 
                          imageUrl: 'assets/img/logo_step.png',
                          text: 'Your Session being use ',
                          imageWidth: 250,
                          imageHeight: 70,
                          imageAlt: 'ILC',
                          position :'center',
                          animation: false
                            }).then(function() { 
                              window.location.href = './index_team.php?page=homeless&pages=8';
                              })}); 
                          </script>";	
                            }
                            else
                            {
                            $query="UPDATE users SET login=1 WHERE employee_id='".$_SESSION['login_inov_emp']."'";
                            $exec= mysqli_query($conn,$query);  
                          // if($exec){ 
                              $tgl=date('Y-m-d');
                               echo " <script type='text/javascript'>
                                  $(document).ready(function() {
                                  Swal.fire({
                                  title: '환영',
                                  text: 'Good Day', 
                                  imageUrl: 'assets/img/logo_step.png',
                                  text: '$login_username ( $jabat_name )',
                                  imageWidth: 400,
                                  imageHeight: 100,
                                  imageAlt: 'ILC',
                                  position :'center',
                                  animation: false
                                    }).then(function() { 
                                      window.location.href = './user/index_team.php?page=dashboard&pages=1';
                                      })}); 
                                </script>";	
                            /* $sql4 =  "SELECT * FROM team_list where approve1=0 ";
                              $result4 = mysqli_query($conn, $sql4);
                              $jumlah4 = mysqli_num_rows($result4);  
                              $data4 =  mysqli_fetch_assoc($result4); 

                              if(!empty($jumlah4)){ 
                              $approve4 = isset($data4['approve1']) ? $data4['approve1'] : ''; 
                              $teams_id = $data4['teams_id']; 
                                    if($approve4==0){ 
                                    echo " <script type='text/javascript'>
                                            $(document).ready(function() {
                                            Swal.fire({
                                            title: '환영',
                                            text: 'Good Day', 
                                            imageUrl: 'assets/img/logo_step.png',
                                            text: 'Please Approve New Team  $login_username - $jabat_name ',
                                            imageWidth: 400,
                                            imageHeight: 100,
                                            imageAlt: 'ILC',
                                            animation: false
                                              }).then(function() { 
                                                window.location.href = './index_team.php?page=team_new_register&teams=$teams_id&pages=8';
                                                })}); 
                                          </script>";	
                                      }
                                      else
                                      {
                                        echo " <script type='text/javascript'>
                                                $(document).ready(function() {
                                                Swal.fire({
                                                title: '환영',
                                                text: 'Good Day', 
                                                imageUrl: 'assets/img/logo_step.png',
                                                text: '$login_username - $jabat_name ',
                                                imageWidth: 400,
                                                imageHeight: 100,
                                                imageAlt: 'ILC',
                                                animation: false
                                                  }).then(function() { 
                                                    window.location.href = './index_team.php?page=team_home&pages=1';
                                                    })}); 
                                              </script>";	
                                      } */
                          /* if($_SESSION['login_inov_jabatan']=='301' || $_SESSION['login_inov_jabatan']=='302' || $_SESSION['login_inov_jabatan']=='303' || $_SESSION['login_inov_jabatan']=='304' || $_SESSION['login_inov_jabatan']=='305' || $_SESSION['login_inov_jabatan']=='306' || $_SESSION['login_inov_jabatan']=='307' && $_SESSION['login_inov_email']==$email){
                                echo " <script type='text/javascript'>
                                $(document).ready(function() {
                                Swal.fire({
                                title: '환영',
                                text: 'Good Day', 
                                imageUrl: 'assets/img/logo_step.png',
                                text: '$login_username ( $jabat_name ) ',
                                imageWidth: 400,
                                imageHeight: 100,
                                imageAlt: 'ILC',
                                position :'center',
                                animation: false
                                  }).then(function() { 
                                    window.location.href = './index_team.php?page=dashboard&pages=1';
                                    })}); 
                              </script>";	 
                                  }else{
                                    echo " <script type='text/javascript'>
                                    $(document).ready(function() {
                                    Swal.fire({
                                    title: '환영',
                                    text: 'Good Day', 
                                    imageUrl: 'assets/img/logo_step.png',
                                    text: '$login_username ( $jabat_name )',
                                    imageWidth: 400,
                                    imageHeight: 100,
                                    imageAlt: 'ILC',
                                    position :'center',
                                    animation: false
                                      }).then(function() { 
                                        window.location.href = './user/index_team.php?page=dashboard&pages=1';
                                        })}); 
                                  </script>";	 
                              } */

                      }
                    }
                    else  if($_SESSION['login_inov_jabatan']==307 && $_SESSION['login_inov_email']==$email)
                    { 
                       if($login==1){
                          echo " <script type='text/javascript'>
                            $(document).ready(function() {
                            Swal.fire({
                            title: '세션이 사용 중입니다.',
                            text: 'Your Session being use', 
                            imageUrl: 'assets/img/logo_step.png',
                            text: 'Your Session being use ',
                            imageWidth: 250,
                            imageHeight: 70,
                            imageAlt: 'ILC',
                            position :'center',
                            animation: false
                              }).then(function() { 
                                window.location.href = './index_team.php?page=homeless&pages=8';
                                })}); 
                            </script>";	
                          }
                          else
                          {
                          $query="UPDATE users SET login=1 WHERE employee_id='".$_SESSION['login_inov_emp']."'";
                          $exec= mysqli_query($conn,$query);                   
                          $sql3 =  "SELECT * FROM project_list";
                          $result3 = mysqli_query($conn, $sql3);
                          $jumlah3 = mysqli_num_rows($result3);  
                          $data3 =  mysqli_fetch_assoc($result3);
                           $status = isset($data3['status_project']);
                          $approve1 = isset($data3['approve1']); 
                          $project_id = isset($data3['project_id']);
                            if($approve1==0  && !empty($project_id)){ 
                                  echo " <script type='text/javascript'>
                                  $(document).ready(function() {
                                  Swal.fire({
                                  title: '환영',
                                  text: 'Good Day', 
                                  imageUrl: 'assets/img/logo_step.png',
                                  text: 'Please, Approve Project $login_username  ( $jabat_name )',
                                  imageWidth: 400,
                                  imageHeight: 100,
                                  imageAlt: 'ILC',
                                  position :'center',
                                  animation: false
                                    }).then(function() { 
                                      window.location.href = './index_team.php?page=project_new_register&project=$project_id&pages=8';
                                      })}); 
                                </script>";	
                              } else{
                                  echo " <script type='text/javascript'>
                                  $(document).ready(function() {
                                  Swal.fire({
                                  title: '환영',
                                  text: 'Good Day', 
                                  imageUrl: 'assets/img/logo_step.png',
                                  text: '$login_username ( $jabat_name )',
                                  imageWidth: 400,
                                  imageHeight: 100,
                                  imageAlt: 'ILC',
                                  position :'center',
                                  animation: false
                                    }).then(function() { 
                                      window.location.href = './index_team.php?page=dashboard&pages=1';
                                      })}); 
                                </script>";	
                            }  
                          }
                      } 
                      else 
                      {
                       if($_SESSION['login_inov_jabatan']=='306' && $_SESSION['login_inov_email']==$email){
                          echo " <script type='text/javascript'>
                          $(document).ready(function() {
                          Swal.fire({
                          title: '환영',
                          text: 'Good Day', 
                          position: 'top',  
                          imageUrl: 'assets/img/logo_step.png',
                          text: '$login_username ( $jabat_name )',
                          imageWidth: 400,
                          imageHeight: 100,
                          imageAlt: 'ILC',
                          position :'center',
                          animation: false
                            }).then(function() { 
                              window.location.href = './index_team.php?page=dashboard&pages=1';
                              })}); 
                        </script>";	 
                          
                            } else{
                              echo " <script type='text/javascript'>
                              $(document).ready(function() {
                              Swal.fire({
                              title: '환영',
                              text: 'Good Day', 
                              imageUrl: 'assets/img/logo_step.png',
                              text: '$login_username ( $jabat_name ) ',
                              imageWidth: 400,
                              imageHeight: 100,
                              imageAlt: 'ILC',
                              animation: false
                                }).then(function() { 
                                  window.location.href = './user/index_team.php?page=dashboard&pages=1';
                                  })}); 
                            </script>";	 
                        }/* */
                      }
			 
          return true; 
        }   
        else if($jumlah > 1)
        {  
            $sql2 = "SELECT * ,a.employee_id as emp FROM  users  a  
                  left join company c ON a.company_id=c.company_id  
                  left join m_jabat e ON a.jabatan=e.jabat_id 
                  WHERE a.email='".$email."'";
   
              $result2 = mysqli_query($conn, $sql2); 
              $data2 =  mysqli_fetch_assoc($result2); 
              $username2= $data2['username'];
              $email2= $data2['email']; 
              $jabat_name= $data2['jabat_name'];
              $jabat_id= $data2['jabat_id'];
              $company_name2= $data2['company_name'];
              $company_id= $data2['company_id'];
     
              echo '.';
        /*
          echo "<script type='text/javascript'>
          $(document).ready(function() {
          swal({ 
            title: 'User dont know',
            allowOutsideClick: false,
                    imageUrl: 'assets/img/logo_login.png',
            text: 'Wrong User ',
            type: 'error' 
            }).then(function() { 
            window.location.href = './login.php';
            })}); 
          </script>";
       
           ==Untuk Multilevel== */
           if($company_id =='120'  && $email <> 'suhardi@korindo.co.id'){
                echo " <script type='text/javascript'> 
                var inputOptions = {};   
            
                var vREGISTRY_ID = '$jabat_id';
                var vACCOUNT_NAME = '$jabat_name'; 
              
                    
                  inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                  inputOptions['$jabat_id'] = '$jabat_name';   
                  inputOptions['205'] = 'Mentor';   
                  inputOptions['208'] = 'Admin Location';     
                    
                  swal({
                    title: 'Select Account Level',
                    input: 'select',
                    inputOptions: inputOptions,
                    inputPlaceholder: 'Choose Level',
                    showCancelButton: true,
                  
                  }).then(function(result) {
                    swal({
                      type: 'success',
                      html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                    });
                  })  
                  </script>";	 
                }else if($company_id =='116' && $email=='suryana@gmail.com'){
                  echo " <script type='text/javascript'> 
                  var inputOptions = {};   
              
                  var vREGISTRY_ID = '$jabat_id';
                  var vACCOUNT_NAME = '$jabat_name'; 
                
                      
                    inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                    inputOptions['$jabat_id'] = '$jabat_name';   
                    inputOptions['201'] = 'Leader';   
                    inputOptions['202'] = 'Secretary';     
                      
                    swal({
                      title: 'Select Account Level',
                      input: 'select',
                      inputOptions: inputOptions,
                      inputPlaceholder: 'Choose Level',
                      showCancelButton: true,
                    
                    }).then(function(result) {
                      swal({
                        type: 'success',
                        html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                      });
                    })  
                    </script>";	 
                  } 
                  else if($company_id =='135' && $email=='suhariadi@gmail.com'){
                    echo " <script type='text/javascript'> 
                    var inputOptions = {};   
                
                    var vREGISTRY_ID = '$jabat_id';
                    var vACCOUNT_NAME = '$jabat_name'; 
                  
                        
                      inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                      inputOptions['$jabat_id'] = '$jabat_name';   
                      inputOptions['201'] = 'Leader';   
                      inputOptions['202'] = 'Secretary';     
                        
                      swal({
                        title: 'Select Account Level',
                        input: 'select',
                        inputOptions: inputOptions,
                        inputPlaceholder: 'Choose Level',
                        showCancelButton: true,
                      
                      }).then(function(result) {
                        swal({
                          type: 'success',
                          html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                        });
                      })  
                      </script>";	 
                    } else if($company_id =='113'  && $email == 'mukhlisnurrizqi@korindo.co.id'){
                  echo " <script type='text/javascript'> 
                  var inputOptions = {};   
              
                  var vREGISTRY_ID = '$jabat_id';
                  var vACCOUNT_NAME = '$jabat_name'; 
                
                      
                    inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                    inputOptions['$jabat_id'] = '$jabat_name';   
                    inputOptions['205'] = 'Mentor';   
                    inputOptions['208'] = 'Admin Location';     
                      
                    swal({
                      title: 'Select Account Level',
                      input: 'select',
                      inputOptions: inputOptions,
                      inputPlaceholder: 'Choose Level',
                      showCancelButton: true,
                    
                    }).then(function(result) {
                      swal({
                        type: 'success',
                        html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                      });
                    })  
                    </script>";	 
                  }else if($company_id =='100'  && $email == 'hpkim@korindo.co.id'){
                    echo " <script type='text/javascript'> 
                    var inputOptions = {};   
                
                    var vREGISTRY_ID = '$jabat_id';
                    var vACCOUNT_NAME = '$jabat_name'; 
                  
                        
                      inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                      inputOptions['$jabat_id'] = '$jabat_name';   
                      inputOptions['203'] = 'Facilitator';   
                      inputOptions['207'] = 'Promotore';     
                        
                      swal({
                        title: 'Select Account Level',
                        input: 'select',
                        inputOptions: inputOptions,
                        inputPlaceholder: 'Choose Level',
                        showCancelButton: true,
                      
                      }).then(function(result) {
                        swal({
                          type: 'success',
                          html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                        });
                      })  
                      </script>";	 
                    } else if($company_id =='122'  && $email == 'rojib13@gmail.com'){
                    echo " <script type='text/javascript'> 
                    var inputOptions = {};   
                
                    var vREGISTRY_ID = '$jabat_id';
                    var vACCOUNT_NAME = '$jabat_name'; 
                  
                        
                      inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                      inputOptions['$jabat_id'] = '$jabat_name';  
                      inputOptions['201'] = 'Leader';      
                      inputOptions['203'] = 'Facilitator';   
                        
                      swal({
                        title: 'Select Account Level',
                        input: 'select',
                        inputOptions: inputOptions,
                        inputPlaceholder: 'Choose Level',
                        showCancelButton: true,
                      
                      }).then(function(result) {
                        swal({
                          type: 'success',
                          html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                        });
                      })  
                      </script>";	 
                    } else if($company_id =='135'  && $email == 'mega.silvana@tsegroup.co.id'){
                    echo " <script type='text/javascript'> 
                    var inputOptions = {};   
                
                    var vREGISTRY_ID = '$jabat_id';
                    var vACCOUNT_NAME = '$jabat_name'; 
                  
                        
                      inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                      inputOptions['$jabat_id'] = '$jabat_name';   
                      inputOptions['201'] = 'Leader';   
                      inputOptions['205'] = 'Mentor';     
                        
                      swal({
                        title: 'Select Account Level',
                        input: 'select',
                        inputOptions: inputOptions,
                        inputPlaceholder: 'Choose Level',
                        showCancelButton: true,
                      
                      }).then(function(result) {
                        swal({
                          type: 'success',
                          html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                        });
                      })  
                      </script>";	 
                    } else if($company_id =='121'  && $email == 'benny.santosa18@gmail.com'){
                      echo " <script type='text/javascript'> 
                      var inputOptions = {};   
                  
                      var vREGISTRY_ID = '$jabat_id';
                      var vACCOUNT_NAME = '$jabat_name'; 
                    
                          
                        inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                        inputOptions['$jabat_id'] = '$jabat_name';   
                        inputOptions['205'] = 'Mentor';   
                        inputOptions['208'] = 'Admin Location';     
                          
                        swal({
                          title: 'Select Account Level',
                          input: 'select',
                          inputOptions: inputOptions,
                          inputPlaceholder: 'Choose Level',
                          showCancelButton: true,
                        
                        }).then(function(result) {
                          swal({
                            type: 'success',
                            html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                          });
                        })  
                        </script>";	 
                      } else if($company_id =='112'  && $email == 'ardi_n@korindo.co.id'){
                      echo " <script type='text/javascript'> 
                      var inputOptions = {};   
                  
                      var vREGISTRY_ID = '$jabat_id';
                      var vACCOUNT_NAME = '$jabat_name'; 
                    
                          
                        inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                        inputOptions['$jabat_id'] = '$jabat_name';   
                        inputOptions['203'] = 'Facilitator';   
                        inputOptions['209'] = 'FEA';     
                          
                        swal({
                          title: 'Select Account Level',
                          input: 'select',
                          inputOptions: inputOptions,
                          inputPlaceholder: 'Choose Level',
                          showCancelButton: true,
                        
                        }).then(function(result) {
                          swal({
                            type: 'success',
                            html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                          });
                        })  
                        </script>";	 
                      } else if($company_id =='116' && $email=='nofendi@kenertec.com'){
                  echo " <script type='text/javascript'> 
                  var inputOptions = {};   
              
                  var vREGISTRY_ID = '$jabat_id';
                  var vACCOUNT_NAME = '$jabat_name'; 
                
                      
                    inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                    inputOptions['$jabat_id'] = '$jabat_name';   
                    inputOptions['201'] = 'Leader';   
                    inputOptions['208'] = 'Admin Location';     
                      
                    swal({
                      title: 'Select Account Level',
                      input: 'select',
                      inputOptions: inputOptions,
                      inputPlaceholder: 'Choose Level',
                      showCancelButton: true,
                    
                    }).then(function(result) {
                      swal({
                        type: 'success',
                        html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                      });
                    })  
                    </script>";	 
                  } else if($company_id =='120' && $email=='suhardi@korindo.co.id'){
                  echo " <script type='text/javascript'> 
                  var inputOptions = {};   
              
                  var vREGISTRY_ID = '$jabat_id';
                  var vACCOUNT_NAME = '$jabat_name'; 
                
                      
                    inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                    inputOptions['$jabat_id'] = '$jabat_name';   
                    inputOptions['203'] = 'Facilitator';   
                    inputOptions['209'] = 'FEA';     
                      
                    swal({
                      title: 'Select Account Level',
                      input: 'select',
                      inputOptions: inputOptions,
                      inputPlaceholder: 'Choose Level',
                      showCancelButton: true,
                    
                    }).then(function(result) {
                      swal({
                        type: 'success',
                        html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                      });
                    })  
                    </script>";	 
                  } else if($company_id =='121' && $email=='lusy_ap@korindo.co.id'){
                    echo " <script type='text/javascript'> 
                    var inputOptions = {};   
                
                    var vREGISTRY_ID = '$jabat_id';
                    var vACCOUNT_NAME = '$jabat_name'; 
                  
                        
                      inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                      inputOptions['$jabat_id'] = '$jabat_name';   
                      inputOptions['205'] = 'Mentor';   
                      inputOptions['208'] = 'Admin Location';     
                        
                      swal({
                        title: 'Select Account Level',
                        input: 'select',
                        inputOptions: inputOptions,
                        inputPlaceholder: 'Choose Level',
                        showCancelButton: true,
                      
                      }).then(function(result) {
                        swal({
                          type: 'success',
                          html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                        });
                      })  
                      </script>";	 
                    } else if($company_id =='113' && $email=='mukhlisnurrizqi@korindo.co.id'){
                    echo " <script type='text/javascript'> 
                    var inputOptions = {};   
                
                    var vREGISTRY_ID = '$jabat_id';
                    var vACCOUNT_NAME = '$jabat_name'; 
                  
                        
                      inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                      inputOptions['$jabat_id'] = '$jabat_name';   
                      inputOptions['205'] = 'Mentor';   
                      inputOptions['208'] = 'Admin Location';     
                        
                      swal({
                        title: 'Select Account Level',
                        input: 'select',
                        inputOptions: inputOptions,
                        inputPlaceholder: 'Choose Level',
                        showCancelButton: true,
                      
                      }).then(function(result) {
                        swal({
                          type: 'success',
                          html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                        });
                      })  
                      </script>";	 
                    } else if($company_id =='134' && $email=='erwinsihombing@tsegroup.co.id'){
                      echo " <script type='text/javascript'> 
                      var inputOptions = {};   
                  
                      var vREGISTRY_ID = '$jabat_id';
                      var vACCOUNT_NAME = '$jabat_name'; 
                    
                          
                        inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                        inputOptions['$jabat_id'] = '$jabat_name';   
                        inputOptions['205'] = 'Mentor';   
                        inputOptions['203'] = 'Facilitator';     
                          
                        swal({
                          title: 'Select Account Level',
                          input: 'select',
                          inputOptions: inputOptions,
                          inputPlaceholder: 'Choose Level',
                          showCancelButton: true,
                        
                        }).then(function(result) {
                          swal({
                            type: 'success',
                            html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                          });
                        })  
                        </script>";	 
                      }else if($company_id =='120' && $email=='gunawanpn@korindo.co.id'){
                    echo " <script type='text/javascript'> 
                    var inputOptions = {};   
                
                    var vREGISTRY_ID = '$jabat_id';
                    var vACCOUNT_NAME = '$jabat_name'; 
                  
                        
                      inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                      inputOptions['$jabat_id'] = '$jabat_name';   
                      inputOptions['205'] = 'Mentor';   
                      inputOptions['208'] = 'Admin Location';     
                        
                      swal({
                        title: 'Select Account Level',
                        input: 'select',
                        inputOptions: inputOptions,
                        inputPlaceholder: 'Choose Level',
                        showCancelButton: true,
                      
                      }).then(function(result) {
                        swal({
                          type: 'success',
                          html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                        });
                      })  
                      </script>";	 
                    }else if($company_id =='127' && $email=='banisusilo@korindo.co.id'){
                      echo " <script type='text/javascript'> 
                      var inputOptions = {};   
                  
                      var vREGISTRY_ID = '$jabat_id';
                      var vACCOUNT_NAME = '$jabat_name'; 
                    
                          
                        inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                        inputOptions['$jabat_id'] = '$jabat_name';   
                        inputOptions['203'] = 'Facilitator';   
                        inputOptions['207'] = 'Promotor';     
                          
                        swal({
                          title: 'Select Account Level',
                          input: 'select',
                          inputOptions: inputOptions,
                          inputPlaceholder: 'Choose Level',
                          showCancelButton: true,
                        
                        }).then(function(result) {
                          swal({
                            type: 'success',
                            html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                          });
                        })  
                        </script>";	 
                      } else if($company_id =='127' && $email=='pancakafiar@gmail.com'){
                          echo " <script type='text/javascript'> 
                          var inputOptions = {};   
                      
                          var vREGISTRY_ID = '$jabat_id';
                          var vACCOUNT_NAME = '$jabat_name'; 
                        
                              
                            inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                            inputOptions['$jabat_id'] = '$jabat_name';   
                            inputOptions['205'] = 'Mentor';   
                            inputOptions['203'] = 'Facilitator';   
                            inputOptions['208'] = 'Admin Location';     
                              
                            swal({
                              title: 'Select Account Level',
                              input: 'select',
                              inputOptions: inputOptions,
                              inputPlaceholder: 'Choose Level',
                              showCancelButton: true,
                            
                            }).then(function(result) {
                              swal({
                                type: 'success',
                                html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                              });
                            })  
                            </script>";	 
                          }else if($company_id =='133' && $email=='sridewirafaela@korindo.co.id'){
                    echo " <script type='text/javascript'> 
                    var inputOptions = {};   
                
                    var vREGISTRY_ID = '$jabat_id';
                    var vACCOUNT_NAME = '$jabat_name'; 
                  
                        
                      inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                      inputOptions['$jabat_id'] = '$jabat_name';    
                      inputOptions['201'] = 'Leader';    
                      inputOptions['202'] = 'Secretary';     
                        
                      swal({
                        title: 'Select Account Level',
                        input: 'select',
                        inputOptions: inputOptions,
                        inputPlaceholder: 'Choose Level',
                        showCancelButton: true,
                      
                      }).then(function(result) {
                        swal({
                          type: 'success',
                          html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                        });
                      })  
                      </script>";	 
                    } 
                  else if($company_id =='114' && $email=='uca@korindo.co.id'){
                    echo " <script type='text/javascript'> 
                    var inputOptions = {};   
                
                    var vREGISTRY_ID = '$jabat_id';
                    var vACCOUNT_NAME = '$jabat_name'; 
                  
                        
                      inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                      inputOptions['$jabat_id'] = '$jabat_name';   
                      inputOptions['203'] = 'Facilitator';   
                      inputOptions['209'] = 'FEA';     
                        
                      swal({
                        title: 'Select Account Level',
                        input: 'select',
                        inputOptions: inputOptions,
                        inputPlaceholder: 'Choose Level',
                        showCancelButton: true,
                      
                      }).then(function(result) {
                        swal({
                          type: 'success',
                          html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                        });
                      })  
                      </script>";	 
                    }                     
                    else if($company_id =='127' && $email=='pancakafiar@gmail.com'){
                      echo " <script type='text/javascript'> 
                      var inputOptions = {};   
                  
                      var vREGISTRY_ID = '$jabat_id';
                      var vACCOUNT_NAME = '$jabat_name'; 
                    
                          
                        inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                        inputOptions['$jabat_id'] = '$jabat_name';   
                        inputOptions['208'] = 'Admin Location';   
                        inputOptions['201'] = 'Leader';     
                          
                        swal({
                          title: 'Select Account Level',
                          input: 'select',
                          inputOptions: inputOptions,
                          inputPlaceholder: 'Choose Level',
                          showCancelButton: true,
                        
                        }).then(function(result) {
                          swal({
                            type: 'success',
                            html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                          });
                        })  
                        </script>";	 
                      }
                      else if($company_id =='127' && $email=='banisusilo@korindo.co.id'){
                        echo " <script type='text/javascript'> 
                        var inputOptions = {};   
                    
                        var vREGISTRY_ID = '$jabat_id';
                        var vACCOUNT_NAME = '$jabat_name'; 
                      
                            
                          inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                          inputOptions['$jabat_id'] = '$jabat_name';   
                          inputOptions['203'] = 'Facilitator';   
                          inputOptions['205'] = 'Mentor';     
                            
                          swal({
                            title: 'Select Account Level',
                            input: 'select',
                            inputOptions: inputOptions,
                            inputPlaceholder: 'Choose Level',
                            showCancelButton: true,
                          
                          }).then(function(result) {
                            swal({
                              type: 'success',
                              html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                            });
                          })  
                          </script>";	 
                        }  else if($company_id =='100'  && $email=='noviadiedwar@korindo.co.id' ){
                  echo " <script type='text/javascript'> 
                  var inputOptions = {};   
              
                  var vREGISTRY_ID = '$jabat_id';
                  var vACCOUNT_NAME = '$jabat_name'; 
                
                      
                    inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                    inputOptions['$jabat_id'] = '$jabat_name';   
                    inputOptions['305'] = 'Mentor HO';     
                    inputOptions['306'] = 'Administrator';   
                      
                    swal({
                      title: 'Select Account Level',
                      input: 'select',
                      inputOptions: inputOptions,
                      inputPlaceholder: 'Choose Level',
                      showCancelButton: true,
                    
                    }).then(function(result) {
                      swal({
                        type: 'success',
                        html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                      });
                    })  
                    </script>";	 
                  } else if($company_id =='116' && $email=='nurdin@kenertec.com'){
                    echo " <script type='text/javascript'> 
                    var inputOptions = {};   
                
                    var vREGISTRY_ID = '$jabat_id';
                    var vACCOUNT_NAME = '$jabat_name'; 
                  
                        
                      inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                      inputOptions['$jabat_id'] = '$jabat_name';   
                      inputOptions['205'] = 'Mentor';   
                      inputOptions['203'] = 'Facilitator';     
                        
                      swal({
                        title: 'Select Account Level',
                        input: 'select',
                        inputOptions: inputOptions,
                        inputPlaceholder: 'Choose Level',
                        showCancelButton: true,
                      
                      }).then(function(result) {
                        swal({
                          type: 'success',
                          html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                        });
                      })  
                      </script>";	 
                    } else if($company_id =='116' && $email='hendra_k@kenertec.com'){
                      echo " <script type='text/javascript'> 
                      var inputOptions = {};   
                  
                      var vREGISTRY_ID = '$jabat_id';
                      var vACCOUNT_NAME = '$jabat_name'; 
                    
                          
                        inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                        inputOptions['$jabat_id'] = '$jabat_name';   
                        inputOptions['201'] = 'Leader';   
                        inputOptions['208'] = 'Admin Location';     
                          
                        swal({
                          title: 'Select Account Level',
                          input: 'select',
                          inputOptions: inputOptions,
                          inputPlaceholder: 'Choose Level',
                          showCancelButton: true,
                        
                        }).then(function(result) {
                          swal({
                            type: 'success',
                            html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                          });
                        })  
                        </script>";	 
                      }  else if($company_id =='112' && $email=='djati@korindo.co.id'){
                  echo " <script type='text/javascript'> 
                  var inputOptions = {};   
              
                  var vREGISTRY_ID = '$jabat_id';
                  var vACCOUNT_NAME = '$jabat_name'; 
                
                      
                    inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                    inputOptions['$jabat_id'] = '$jabat_name';   
                    inputOptions['203'] = 'Facilitator';   
                    inputOptions['207'] = 'Promotore';     
                      
                    swal({
                      title: 'Select Account Level',
                      input: 'select',
                      inputOptions: inputOptions,
                      inputPlaceholder: 'Choose Level',
                      showCancelButton: true,
                    
                    }).then(function(result) {
                      swal({
                        type: 'success',
                        html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                      });
                    })  
                    </script>";	 
                  } else if($company_id =='100' && $email=='warso@korindo.co.id' ){
                    echo " <script type='text/javascript'> 
                    var inputOptions = {};   
                
                    var vREGISTRY_ID = '$jabat_id';
                    var vACCOUNT_NAME = '$jabat_name'; 
                  
                        
                      inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                      inputOptions['$jabat_id'] = '$jabat_name';   
                      inputOptions['306'] = 'Administrator';   
                      inputOptions['305'] = 'Mentor HO';     
                        
                      swal({
                        title: 'Select Account Level',
                        input: 'select',
                        inputOptions: inputOptions,
                        inputPlaceholder: 'Choose Level',
                        showCancelButton: true,
                      
                      }).then(function(result) {
                        swal({
                          type: 'success',
                          html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                        });
                      })  
                      </script>";	 
                    } else if($company_id =='122' && $email=='hernikabidcandra@gmail.com' ){
                    echo " <script type='text/javascript'> 
                    var inputOptions = {};   
                
                    var vREGISTRY_ID = '$jabat_id';
                    var vACCOUNT_NAME = '$jabat_name'; 
                  
                        
                      inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                      inputOptions['$jabat_id'] = '$jabat_name';   
                      inputOptions['208'] = 'Admin Location';   
                      inputOptions['205'] = 'Mentor';     
                        
                      swal({
                        title: 'Select Account Level',
                        input: 'select',
                        inputOptions: inputOptions,
                        inputPlaceholder: 'Choose Level',
                        showCancelButton: true,
                      
                      }).then(function(result) {
                        swal({
                          type: 'success',
                          html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                        });
                      })  
                      </script>";	 
                    } else if($company_id =='112' && $email=='tp.aspex@korindo.co.id' ){
                    echo " <script type='text/javascript'> 
                    var inputOptions = {};   
                
                    var vREGISTRY_ID = '$jabat_id';
                    var vACCOUNT_NAME = '$jabat_name'; 
                  
                        
                      inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                      inputOptions['$jabat_id'] = '$jabat_name';   
                      inputOptions['203'] = 'Facilitator';   
                      inputOptions['205'] = 'Mentor';     
                        
                      swal({
                        title: 'Select Account Level',
                        input: 'select',
                        inputOptions: inputOptions,
                        inputPlaceholder: 'Choose Level',
                        showCancelButton: true,
                      
                      }).then(function(result) {
                        swal({
                          type: 'success',
                          html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                        });
                      })  
                      </script>";	 
                    }  else if($company_id =='126' && $email=='alfonsia@korindo.co.id' ){
                        echo " <script type='text/javascript'> 
                        var inputOptions = {};   
                    
                        var vREGISTRY_ID = '$jabat_id';
                        var vACCOUNT_NAME = '$jabat_name'; 
                      
                            
                          inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                          inputOptions['$jabat_id'] = '$jabat_name';    
                          inputOptions['202'] = 'Sekretaris';     
                          inputOptions['201'] = 'Leader';     
                            
                          swal({
                            title: 'Select Account Level',
                            input: 'select',
                            inputOptions: inputOptions,
                            inputPlaceholder: 'Choose Level',
                            showCancelButton: true,
                          
                          }).then(function(result) {
                            swal({
                              type: 'success',
                              html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                            });
                          })  
                          </script>";	 
                        }   else if($company_id =='126' && $email=='sriwahyu@korindo.co.id' ){
                        echo " <script type='text/javascript'> 
                        var inputOptions = {};   
                    
                        var vREGISTRY_ID = '$jabat_id';
                        var vACCOUNT_NAME = '$jabat_name'; 
                      
                            
                          inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                          inputOptions['$jabat_id'] = '$jabat_name';    
                          inputOptions['204'] = 'Member';     
                          inputOptions['201'] = 'Leader';     
                            
                          swal({
                            title: 'Select Account Level',
                            input: 'select',
                            inputOptions: inputOptions,
                            inputPlaceholder: 'Choose Level',
                            showCancelButton: true,
                          
                          }).then(function(result) {
                            swal({
                              type: 'success',
                              html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                            });
                          })  
                          </script>";	 
                        }  else if($company_id =='126' && $email=='elia@korindo.co.id' ){
                        echo " <script type='text/javascript'> 
                        var inputOptions = {};   
                    
                        var vREGISTRY_ID = '$jabat_id';
                        var vACCOUNT_NAME = '$jabat_name'; 
                      
                            
                          inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                          inputOptions['$jabat_id'] = '$jabat_name';   
                          inputOptions['208'] = 'Admin Location';     
                          inputOptions['202'] = 'Sekretaris';     
                          inputOptions['201'] = 'Leader';     
                            
                          swal({
                            title: 'Select Account Level',
                            input: 'select',
                            inputOptions: inputOptions,
                            inputPlaceholder: 'Choose Level',
                            showCancelButton: true,
                          
                          }).then(function(result) {
                            swal({
                              type: 'success',
                              html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                            });
                          })  
                          </script>";	 
                        } else if($company_id =='100' && $email=='randhifajar@korindo.co.id' ){
                        echo " <script type='text/javascript'> 
                        var inputOptions = {};   
                    
                        var vREGISTRY_ID = '$jabat_id';
                        var vACCOUNT_NAME = '$jabat_name'; 
                      
                            
                          inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                          inputOptions['$jabat_id'] = '$jabat_name';   
                          inputOptions['306'] = 'Admin Location';     
                          inputOptions['305'] = 'Mentor HO';   
                          inputOptions['205'] = 'Mentor Lokasi';   
                          inputOptions['203'] = 'Facilitator HO';   
                            
                          swal({
                            title: 'Select Account Level',
                            input: 'select',
                            inputOptions: inputOptions,
                            inputPlaceholder: 'Choose Level',
                            showCancelButton: true,
                          
                          }).then(function(result) {
                            swal({
                              type: 'success',
                              html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                            });
                          })  
                          </script>";	 
                        } else if($company_id =='127' && $email=='yohanespanca@korindo.co.id' ){
                      echo " <script type='text/javascript'> 
                      var inputOptions = {};   
                  
                      var vREGISTRY_ID = '$jabat_id';
                      var vACCOUNT_NAME = '$jabat_name'; 
                    
                          
                        inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                        inputOptions['$jabat_id'] = '$jabat_name';   
                        inputOptions['208'] = 'Admin Lokasi';   
                        inputOptions['205'] = 'Mentor';     
                          
                        swal({
                          title: 'Select Account Level',
                          input: 'select',
                          inputOptions: inputOptions,
                          inputPlaceholder: 'Choose Level',
                          showCancelButton: true,
                        
                        }).then(function(result) {
                          swal({
                            type: 'success',
                            html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                          });
                        })  
                        </script>";	 
                      } 
                        else if($company_id =='114' && $email=='hariyanto@korindo.co.id' ){
                      echo " <script type='text/javascript'> 
                      var inputOptions = {};   
                  
                      var vREGISTRY_ID = '$jabat_id';
                      var vACCOUNT_NAME = '$jabat_name'; 
                    
                          
                        inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                        inputOptions['$jabat_id'] = '$jabat_name';   
                        inputOptions['203'] = 'Facilitator';   
                        inputOptions['205'] = 'Mentor';     
                          
                        swal({
                          title: 'Select Account Level',
                          input: 'select',
                          inputOptions: inputOptions,
                          inputPlaceholder: 'Choose Level',
                          showCancelButton: true,
                        
                        }).then(function(result) {
                          swal({
                            type: 'success',
                            html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                          });
                        })  
                        </script>";	 
                      } else if($company_id =='112' && $email=='fajar_n@korindo.co.id' ){
                      echo " <script type='text/javascript'> 
                      var inputOptions = {};   
                  
                      var vREGISTRY_ID = '$jabat_id';
                      var vACCOUNT_NAME = '$jabat_name'; 
                    
                          
                        inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                        inputOptions['$jabat_id'] = '$jabat_name';   
                        inputOptions['205'] = 'Mentor';   
                        inputOptions['208'] = 'Admin Location';     
                          
                        swal({
                          title: 'Select Account Level',
                          input: 'select',
                          inputOptions: inputOptions,
                          inputPlaceholder: 'Choose Level',
                          showCancelButton: true,
                        
                        }).then(function(result) {
                          swal({
                            type: 'success',
                            html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                          });
                        })  
                        </script>";	 
                      } else if($company_id =='112' && $email=='naseh.ahmad@gmail.com' ){
                        echo " <script type='text/javascript'> 
                        var inputOptions = {};   
                    
                        var vREGISTRY_ID = '$jabat_id';
                        var vACCOUNT_NAME = '$jabat_name'; 
                      
                            
                          inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                          inputOptions['$jabat_id'] = '$jabat_name';   
                          inputOptions['201'] = 'Leader';     
                          inputOptions['205'] = 'Mentor';     
                          inputOptions['208'] = 'Admin Location';  
                            
                          swal({
                            title: 'Select Account Level',
                            input: 'select',
                            inputOptions: inputOptions,
                            inputPlaceholder: 'Choose Level',
                            showCancelButton: true,
                          
                          }).then(function(result) {
                            swal({
                              type: 'success',
                              html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                            });
                          })  
                          </script>";	 
                        } else if($company_id =='117' && $email=='yulisagita@korindo.co.id' ){
                          echo " <script type='text/javascript'> 
                          var inputOptions = {};   
                      
                          var vREGISTRY_ID = '$jabat_id';
                          var vACCOUNT_NAME = '$jabat_name'; 
                        
                              
                            inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                            inputOptions['$jabat_id'] = '$jabat_name';   
                            inputOptions['203'] = 'Facilitator';     
                            inputOptions['209'] = 'FEA';      
                              
                            swal({
                              title: 'Select Account Level',
                              input: 'select',
                              inputOptions: inputOptions,
                              inputPlaceholder: 'Choose Level',
                              showCancelButton: true,
                            
                            }).then(function(result) {
                              swal({
                                type: 'success',
                                html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                              });
                            })  
                            </script>";	 
                          }  else if($company_id =='114' && $email=='riddearizona@korindo.co.id' ){
                          echo " <script type='text/javascript'> 
                          var inputOptions = {};   
                      
                          var vREGISTRY_ID = '$jabat_id';
                          var vACCOUNT_NAME = '$jabat_name'; 
                        
                              
                            inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                            inputOptions['$jabat_id'] = '$jabat_name';   
                            inputOptions['201'] = 'Leader';  
                            inputOptions['205'] = 'Mentor';    
                              
                            swal({
                              title: 'Select Account Level',
                              input: 'select',
                              inputOptions: inputOptions,
                              inputPlaceholder: 'Choose Level',
                              showCancelButton: true,
                            
                            }).then(function(result) {
                              swal({
                                type: 'success',
                                html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                              });
                            })  
                            </script>";	 
                          } else if($company_id =='115' && $email=='aljupri@korindo.co.id' ){
                            echo " <script type='text/javascript'> 
                            var inputOptions = {};   
                        
                            var vREGISTRY_ID = '$jabat_id';
                            var vACCOUNT_NAME = '$jabat_name'; 
                          
                                
                              inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                              inputOptions['$jabat_id'] = '$jabat_name'; 
                              inputOptions['201'] = 'Leader';     
                              inputOptions['205'] = 'Mentor';   
                                
                              swal({
                                title: 'Select Account Level',
                                input: 'select',
                                inputOptions: inputOptions,
                                inputPlaceholder: 'Choose Level',
                                showCancelButton: true,
                              
                              }).then(function(result) {
                                swal({
                                  type: 'success',
                                  html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                                });
                              })  
                              </script>";	  
                            } else if($company_id =='116' && $email=='nofendi@kenertec.com' ){
                              echo " <script type='text/javascript'> 
                              var inputOptions = {};   
                          
                              var vREGISTRY_ID = '$jabat_id';
                              var vACCOUNT_NAME = '$jabat_name'; 
                            
                                  
                                inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                                inputOptions['$jabat_id'] = '$jabat_name';    
                                inputOptions['205'] = 'Mentor';  
                                                inputOptions['208'] = 'Admin Location';     
                                  
                                swal({
                                  title: 'Select Account Level',
                                  input: 'select',
                                  inputOptions: inputOptions,
                                  inputPlaceholder: 'Choose Level',
                                  showCancelButton: true,
                                
                                }).then(function(result) {
                                  swal({
                                    type: 'success',
                                    html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                                  });
                                })  
                                </script>";	 
                              } else if($company_id =='117' && $email=='hariani@korindo.co.id' ){
                                echo " <script type='text/javascript'> 
                                var inputOptions = {};   
                            
                                var vREGISTRY_ID = '$jabat_id';
                                var vACCOUNT_NAME = '$jabat_name'; 
                              
                                    
                                  inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                                  inputOptions['$jabat_id'] = '$jabat_name';    
                                  inputOptions['205'] = 'Mentor'; 
                                                inputOptions['208'] = 'Admin Location';      
                                    
                                  swal({
                                    title: 'Select Account Level',
                                    input: 'select',
                                    inputOptions: inputOptions,
                                    inputPlaceholder: 'Choose Level',
                                    showCancelButton: true,
                                  
                                  }).then(function(result) {
                                    swal({
                                      type: 'success',
                                      html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                                    });
                                  })  
                                  </script>";	 
                                } else if($company_id =='118' && $email=='bwlumum@korindo.co.id' ){
                                  echo " <script type='text/javascript'> 
                                  var inputOptions = {};   
                              
                                  var vREGISTRY_ID = '$jabat_id';
                                  var vACCOUNT_NAME = '$jabat_name'; 
                                
                                      
                                    inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                                    inputOptions['$jabat_id'] = '$jabat_name';    
                                    inputOptions['205'] = 'Mentor';     
                                                inputOptions['208'] = 'Admin Location';  
                                      
                                    swal({
                                      title: 'Select Account Level',
                                      input: 'select',
                                      inputOptions: inputOptions,
                                      inputPlaceholder: 'Choose Level',
                                      showCancelButton: true,
                                    
                                    }).then(function(result) {
                                      swal({
                                        type: 'success',
                                        html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                                      });
                                    })  
                                    </script>";	 
                                  } else if($company_id =='120' && $email=='agytpratama04@gmail.com' ){
                                    echo " <script type='text/javascript'> 
                                    var inputOptions = {};   
                                
                                    var vREGISTRY_ID = '$jabat_id';
                                    var vACCOUNT_NAME = '$jabat_name'; 
                                  
                                        
                                      inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                                      inputOptions['$jabat_id'] = '$jabat_name';    
                                      inputOptions['205'] = 'Mentor';     
                                                inputOptions['208'] = 'Admin Location';  
                                        
                                      swal({
                                        title: 'Select Account Level',
                                        input: 'select',
                                        inputOptions: inputOptions,
                                        inputPlaceholder: 'Choose Level',
                                        showCancelButton: true,
                                      
                                      }).then(function(result) {
                                        swal({
                                          type: 'success',
                                          html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                                        });
                                      })  
                                      </script>";	 
                                    } else if($company_id =='124' && $email=='sriyono@gmail.com' ){
                                      echo " <script type='text/javascript'> 
                                      var inputOptions = {};   
                                  
                                      var vREGISTRY_ID = '$jabat_id';
                                      var vACCOUNT_NAME = '$jabat_name'; 
                                    
                                          
                                        inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                                        inputOptions['$jabat_id'] = '$jabat_name';    
                                        inputOptions['205'] = 'Mentor';    
                                                inputOptions['208'] = 'Admin Location';   
                                          
                                        swal({
                                          title: 'Select Account Level',
                                          input: 'select',
                                          inputOptions: inputOptions,
                                          inputPlaceholder: 'Choose Level',
                                          showCancelButton: true,
                                        
                                        }).then(function(result) {
                                          swal({
                                            type: 'success',
                                            html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                                          });
                                        })  
                                        </script>";	 
                                      } else if($company_id =='127' && $email=='pancakafiar@gmail.com' ){
                                        echo " <script type='text/javascript'> 
                                        var inputOptions = {};   
                                    
                                        var vREGISTRY_ID = '$jabat_id';
                                        var vACCOUNT_NAME = '$jabat_name'; 
                                      
                                            
                                          inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                                          inputOptions['$jabat_id'] = '$jabat_name';    
                                          inputOptions['205'] = 'Mentor';     
                                                inputOptions['208'] = 'Admin Location';  
                                            
                                          swal({
                                            title: 'Select Account Level',
                                            input: 'select',
                                            inputOptions: inputOptions,
                                            inputPlaceholder: 'Choose Level',
                                            showCancelButton: true,
                                          
                                          }).then(function(result) {
                                            swal({
                                              type: 'success',
                                              html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                                            });
                                          })  
                                          </script>";	  
                                        }else if($company_id =='129' && $email=='tchrd03@korindo.co.id' ){
                                          echo " <script type='text/javascript'> 
                                          var inputOptions = {};   
                                      
                                          var vREGISTRY_ID = '$jabat_id';
                                          var vACCOUNT_NAME = '$jabat_name'; 
                                        
                                              
                                            inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                                            inputOptions['$jabat_id'] = '$jabat_name';    
                                            inputOptions['205'] = 'Mentor';      
                                                inputOptions['208'] = 'Admin Location';   
                                              
                                            swal({
                                              title: 'Select Account Level',
                                              input: 'select',
                                              inputOptions: inputOptions,
                                              inputPlaceholder: 'Choose Level',
                                              showCancelButton: true,
                                            
                                            }).then(function(result) {
                                              swal({
                                                type: 'success',
                                                html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                                              });
                                            })  
                                            </script>";	
                                          } else if($company_id =='135' && $email=='aryo@korindo.co.id' ){
                                            echo " <script type='text/javascript'> 
                                            var inputOptions = {};   
                                        
                                            var vREGISTRY_ID = '$jabat_id';
                                            var vACCOUNT_NAME = '$jabat_name'; 
                                          
                                                
                                              inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                                              inputOptions['$jabat_id'] = '$jabat_name';    
                                              inputOptions['205'] = 'Mentor';      
                                                inputOptions['208'] = 'Admin Location';   
                                                
                                              swal({
                                                title: 'Select Account Level',
                                                input: 'select',
                                                inputOptions: inputOptions,
                                                inputPlaceholder: 'Choose Level',
                                                showCancelButton: true,
                                              
                                              }).then(function(result) {
                                                swal({
                                                  type: 'success',
                                                  html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                                                });
                                              })  
                                              </script>";	 
                                            }  else if($company_id =='134' && $email=='hrdstaff02@korindo.co.id' ){
                                              echo " <script type='text/javascript'> 
                                              var inputOptions = {};   
                                          
                                              var vREGISTRY_ID = '$jabat_id';
                                              var vACCOUNT_NAME = '$jabat_name'; 
                                            
                                                  
                                                inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                                                inputOptions['$jabat_id'] = '$jabat_name';    
                                                inputOptions['205'] = 'Mentor';      
                                                inputOptions['208'] = 'Admin Location';      
                                                  
                                                swal({
                                                  title: 'Select Account Level',
                                                  input: 'select',
                                                  inputOptions: inputOptions,
                                                  inputPlaceholder: 'Choose Level',
                                                  showCancelButton: true,
                                                
                                                }).then(function(result) {
                                                  swal({
                                                    type: 'success',
                                                    html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                                                  });
                                                })  
                                                </script>";	 
                                              }  else if($company_id =='131' && $email=='yudapermana@tsegroup.co.id' ){
                                                echo " <script type='text/javascript'> 
                                                var inputOptions = {};   
                                            
                                                var vREGISTRY_ID = '$jabat_id';
                                                var vACCOUNT_NAME = '$jabat_name'; 
                                              
                                                    
                                                  inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                                                  inputOptions['$jabat_id'] = '$jabat_name';    
                                                  inputOptions['205'] = 'Mentor';       
                                                  inputOptions['208'] = 'Admin Location';     
                                                    
                                                  swal({
                                                    title: 'Select Account Level',
                                                    input: 'select',
                                                    inputOptions: inputOptions,
                                                    inputPlaceholder: 'Choose Level',
                                                    showCancelButton: true,
                                                  
                                                  }).then(function(result) {
                                                    swal({
                                                      type: 'success',
                                                      html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                                                    });
                                                  })  
                                                  </script>";	 
                                                }  else if($company_id =='132' && $email=='claudio@korindo.co.id' ){
                                                echo " <script type='text/javascript'> 
                                                var inputOptions = {};   
                                            
                                                var vREGISTRY_ID = '$jabat_id';
                                                var vACCOUNT_NAME = '$jabat_name'; 
                                              
                                                    
                                                  inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                                                  inputOptions['$jabat_id'] = '$jabat_name';    
                                                  inputOptions['205'] = 'Mentor'; 
                                                inputOptions['208'] = 'Admin Location';        
                                                    
                                                  swal({
                                                    title: 'Select Account Level',
                                                    input: 'select',
                                                    inputOptions: inputOptions,
                                                    inputPlaceholder: 'Choose Level',
                                                    showCancelButton: true,
                                                  
                                                  }).then(function(result) {
                                                    swal({
                                                      type: 'success',
                                                      html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                                                    });
                                                  })  
                                                  </script>";	 
                                                }  else if($company_id =='133' && $email=='setiawan@korindo.co.id' ){
                                      echo " <script type='text/javascript'> 
                                      var inputOptions = {};   
                                  
                                      var vREGISTRY_ID = '$jabat_id';
                                      var vACCOUNT_NAME = '$jabat_name'; 
                                    
                                          
                                        inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                                        inputOptions['$jabat_id'] = '$jabat_name';   
                                        inputOptions['203'] = 'Facilitator';   
                                        inputOptions['205'] = 'Mentor';     
                                          
                                        swal({
                                          title: 'Select Account Level',
                                          input: 'select',
                                          inputOptions: inputOptions,
                                          inputPlaceholder: 'Choose Level',
                                          showCancelButton: true,
                                        
                                        }).then(function(result) {
                                          swal({
                                            type: 'success',
                                            html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                                          });
                                        })  
                                        </script>";	 
                                      } else if($company_id =='113' && $email=='adangkusnandar2016@gmail.com' ){
                                        echo " <script type='text/javascript'> 
                                        var inputOptions = {};   
                                    
                                        var vREGISTRY_ID = '$jabat_id';
                                        var vACCOUNT_NAME = '$jabat_name'; 
                                      
                                            
                                          inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                                          inputOptions['$jabat_id'] = '$jabat_name';   
                                          inputOptions['201'] = 'Leader';   
                                          inputOptions['205'] = 'Mentor';     
                                            
                                          swal({
                                            title: 'Select Account Level',
                                            input: 'select',
                                            inputOptions: inputOptions,
                                            inputPlaceholder: 'Choose Level',
                                            showCancelButton: true,
                                          
                                          }).then(function(result) {
                                            swal({
                                              type: 'success',
                                              html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                                            });
                                          })  
                                          </script>";	 
                                        } else if($company_id =='129'){
                                echo " <script type='text/javascript'> 
                                var inputOptions = {};   
                            
                                var vREGISTRY_ID = '$jabat_id';
                                var vACCOUNT_NAME = '$jabat_name'; 
                              
                                    
                                  inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                                  inputOptions['$jabat_id'] = '$jabat_name';   
                                  inputOptions['203'] = 'Facilitator';   
                                  inputOptions['205'] = 'Mentor';     
                                    
                                  swal({
                                    title: 'Select Account Level',
                                    input: 'select',
                                    inputOptions: inputOptions,
                                    inputPlaceholder: 'Choose Level',
                                    showCancelButton: true,
                                  
                                  }).then(function(result) {
                                    swal({
                                      type: 'success',
                                      html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                                    });
                                  })  
                                  </script>";	 
                                }  else if($company_id =='131'){
                                echo " <script type='text/javascript'> 
                                var inputOptions = {};   
                            
                                var vREGISTRY_ID = '$jabat_id';
                                var vACCOUNT_NAME = '$jabat_name'; 
                              
                                    
                                  inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                                  inputOptions['$jabat_id'] = '$jabat_name';   
                                  inputOptions['208'] = 'Admin Location';   
                                  inputOptions['205'] = 'Mentor';     
                                    
                                  swal({
                                    title: 'Select Account Level',
                                    input: 'select',
                                    inputOptions: inputOptions,
                                    inputPlaceholder: 'Choose Level',
                                    showCancelButton: true,
                                  
                                  }).then(function(result) {
                                    swal({
                                      type: 'success',
                                      html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                                    });
                                  })  
                                  </script>";	 
                                }  else if($company_id =='135'){
                                  echo " <script type='text/javascript'> 
                                  var inputOptions = {};   
                              
                                  var vREGISTRY_ID = '$jabat_id';
                                  var vACCOUNT_NAME = '$jabat_name'; 
                                
                                      
                                    inputOptions[vREGISTRY_ID] = vACCOUNT_NAME;
                                    inputOptions['$jabat_id'] = '$jabat_name';   
                                    inputOptions['203'] = 'Facilitator';   
                                    inputOptions['205'] = 'Mentor';     
                                      
                                    swal({
                                      title: 'Select Account Level',
                                      input: 'select',
                                      inputOptions: inputOptions,
                                      inputPlaceholder: 'Choose Level',
                                      showCancelButton: true,
                                    
                                    }).then(function(result) {
                                      swal({
                                        type: 'success',
                                        html:   window.location.href = './login_action_admin.php?email=$email&password=$password&company_id=$company_id&level_id='+result
                                      });
                                    })  
                                    </script>";	 
                                  }
                                else {}
	    	} 
        else if($jumlah==0)
        {
		  
			  echo "<script type='text/javascript'>
          $(document).ready(function() {
          swal({ 
            title: 'Wrong Password',
            allowOutsideClick: false,
                    imageUrl: 'assets/img/logo_login.png',
            text: 'Wrong Password ',
            type: 'error' 
            }).then(function() { 
            window.location.href = './index.php';
            })}); 
          </script>";
	    	} 
        else
        {
            
          // inputOptions['208'] = 'Admin Location';  
        }

       // if(!is_null($email) && is_array($email) && isset($email[0])){
        $sqlv ="SELECT * FROM users WHERE email = '".$email."'"; 
        $result = mysqli_query($conn, $sqlv); 
        $datav =  mysqli_fetch_assoc($result); 
        $mail = isset($datav['email']);
        if($mail !=$email)
        {  
            echo "<script type='text/javascript'>
            $(document).ready(function() {
            swal({ 
                title: 'Wrong Email',
                allowOutsideClick: false,
                imageUrl: 'assets/img/logo_login.png',
                text: 'Email : $email not registered',
                type: 'error' 
            }).then(function() { 
                window.location.href = './index.php';
                })}); 
            </script>";   
      } 
	  else 
	   {            
            $sql5 = "UPDATE  users SET login=login+ 1  WHERE email='".$email."'";  
            $result5 = mysqli_query($conn, $sql5);  

            echo " <script type='text/javascript'>
            $(document).ready(function() {
            Swal.fire({
             title: 'Wrong Password',
             text: 'Good Day',
             imageUrl: 'assets/img/logo_login.png', 
             text: 'Password Wrong, you've try ',
             imageWidth: 400,
             imageHeight: 100,
             imageAlt: 'ILC',
             animation: false
           }).then(function() { 
             window.location.href = './index.php'';
             })}); 
           </script>";	
    return false;  
    } 
 // }
   // mysql_close($conn);  
		
?></div>