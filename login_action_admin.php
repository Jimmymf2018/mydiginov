<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css"> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>  
<link href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
  .inline-flex {
  display: inline-flex !important;
  margin: .5em !important;
}
</style>
<?php
 
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);/**/
include('db_connect.php');


    $email = $_GET['email']; 
	  $company_id = $_GET['company_id']; 
	  $password =  $_GET['password'] ; 
	  $level_id =  $_GET['level_id'] ; 

    $sql = "SELECT * ,a.employee_id as emp FROM  users  a 
            left join employee b ON a.employee_id=b.employee_id 
            left join company c ON a.company_id=c.company_id 
            left join m_dept d ON a.dept=d.dept_id 
            left join m_jabat e ON a.jabatan=e.jabat_id 
            WHERE a.email='".$email."' AND  a.password='".$password."' and a.jabatan='$level_id' and a.company_id='".$company_id."'";
		 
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

        $jabatan =$data['jabatan']; 
		    $login_username = $data['username'];
        $jabat_name =$data['jabat_name']; 
        $login = $data['login'];	
        $logid= $_SESSION['login_inov_jabatan'];

                    if($logid==205){  
                      if($logid==1){ 
                        echo " <script type='text/javascript'>
                          $(document).ready(function() {
                          Swal.fire({
                          title: '세션이 사용 중입니다.',
                          text: 'Your Session Being Use', 
                          imageUrl: 'assets/img/logo_step.png',
                          text: 'Your Session $login_username being use ',
                          imageWidth: 250,
                          imageHeight: 70,
                          imageAlt: 'ILC',
                          animation: false
                            }).then(function() { 
                              window.location.href = './login.php';
                              })}); 
                          </script>";	
                      }
                      else
                      {
                      $query="UPDATE users SET login=1 WHERE employee_id='".$_SESSION['login_inov_emp']."'";
                      $exec= mysqli_query($conn,$query);  
                     // if($exec){ 
                        $tgl=date('Y-m-d');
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
                     if($_SESSION['login_inov_jabatan']=='306' || $_SESSION['login_inov_jabatan']=='301' || $_SESSION['login_inov_jabatan']=='302' || $_SESSION['login_inov_jabatan']=='303' || $_SESSION['login_inov_jabatan']=='304' || $_SESSION['login_inov_jabatan']=='305' || $_SESSION['login_inov_jabatan']=='306' || $_SESSION['login_inov_jabatan']=='307'){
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
                              text: '$login_username - $jabat_name ',
                              imageWidth: 400,
                              imageHeight: 100,
                              imageAlt: 'ILC',
                              animation: false
                                }).then(function() { 
                                  window.location.href = './user/index_team.php?page=dashboard&pages=1';
                                  })}); 
                            </script>";	 
                        } 

                      }
                    }
                    else  if($logid==307)
                    { 
                       if($login==1){
                          echo " <script type='text/javascript'>
                            $(document).ready(function() {
                            Swal.fire({
                            title: '세션이 사용 중입니다.',
                            text: 'Your Session being use', 
                            imageUrl: 'assets/img/logo_step.png',
                            text: 'Your Session $login_username being use ',
                            imageWidth: 250,
                            imageHeight: 70,
                            imageAlt: 'ILC',
                            animation: false
                              }).then(function() { 
                                window.location.href = './login.php';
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
                        if($_SESSION['login_inov_jabatan']=='306'){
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
                              text: '$login_username - $jabat_name ',
                              imageWidth: 400,
                              imageHeight: 100,
                              imageAlt: 'ILC',
                              animation: false
                                }).then(function() { 
                                  window.location.href = './user/index_team.php?page=dashboard&pages=1';
                                  })}); 
                            </script>";	 
                        }
                      }
			 
          return false; 
        }   
        else if($jumlah>1)
        { 
         /* echo "  <script type='text/javascript'>
         $(document).ready(function() {
          swal({
            title: 'Are you sure?',
            text: 'You won't be able to revert this!',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, cancel!',
            confirmButtonClass: 'btn btn-success',
            cancelButtonClass: 'btn btn-danger',
            buttonsStyling: false
          }).then(function () {
            swal(
              'Deleted!',
              'Your file has been deleted.',
              'success'
            )
          }, function (dismiss) { 
            if (dismiss === 'cancel') {
              swal(
                'Cancelled',
                'Your imaginary file is safe :)',
                'error'
              )
            }
          })});
          </script>";*/ 
          $sql2 = "SELECT * ,a.employee_id as emp FROM  users  a 
          left join employee b ON a.employee_id=b.employee_id 
          left join company c ON a.company_id=c.company_id 
          left join m_dept d ON a.dept=d.dept_id 
          left join m_jabat e ON a.jabatan=e.jabat_id 
          WHERE a.email='".$email."' AND  a.password='".$password."' and a.company_id='".$company_id."'";
   
          $result2 = mysqli_query($conn, $sql2); 
          $data2 =  mysqli_fetch_array($result2); 
          $username2= $data2['username'];
          $email2= $data2['email'];
          $jabatan2= $data2['jabatan'];
          $jabat_name2= $data2['jabat_name'];
          $jabat_id2= $data2['jabat_id'];
          $company_name2= $data2['company_name'];
          echo $username2;
        /*  echo "<script type='text/javascript'>
                $(document).ready(function() {
                  Swal.fire({
                    title: '환영',
                    type: 'warning',
                    html: '<div>Insert your new information</div>
                    <div>
                        <span>Name</span>
                        <input id='name' type='text' value='$username2'>
                    </div>
                    <div>
                        <span>email</span>
                        <input id='email' type='email' value='$email2'>
                    </div>
                    <div>
                        <span>Company</span>
                        <input id='age' type='text' value='$company_name2'>
                    </div>
                    <select id='Level'>
                        <option value='$jabat_id2'>'$jabatan2'</option> 
                    </select>'
                    })});
                </script>"; */

              /*  echo "<script type='text/javascript'>
                $(document).ready(function() {
                swal({
                  title: 'Select Outage Tier',
                  input: 'select',
                  inputOptions: {
                    '1': '$username2',
                    '2': '$email2',
                    '3': '$company_name2'
                  },
                  inputPlaceholder: 'required',
                  showCancelButton: true,
                  inputValidator: function (value) {
                    return new Promise(function (resolve, reject) {
                      if (value !== '') {
                        resolve();
                      } else {
                        reject('You need to select a Tier');
                      }
                    });
                  }
                }).then(function (result) {
                  swal({
                    type: 'success',
                    html: 'You selected: ' + result
                  });
                });
                </script>";*/
           /*
           Swal.fire({

  showCancelButton: true,
  type: "warning",
  html: ` select reason <select name="cars" id="cars">
          <option value="volvo">Volvo</option>
          <option value="saab">Saab</option>
          <option value="mercedes">Mercedes</option>
          <option value="audi">Audi</option>
          </select>`,

  preConfirm: function() {
  var elm = document.getElementById("cars");
  alert(elm.value); // use user selected value freely
  }

   });
   */
       
          echo " <script type='text/javascript'>
          $(document).ready(function() {
          Swal.fire({
          title: '환영',
          input: 'select',
                  inputOptions: {
                    '1': 'Admin Location', 
                    '2': 'FEA', 
                    '3': 'Facilitator', 
                  },
          imageUrl: 'assets/img/logo_step.png',
          text: 'Choose your level access :',
          imageWidth: 400,
          imageHeight: 100,
          imageAlt: 'ILC',
          animation: false
            }).then(function() { 
              window.location.href = './user/index_team.php?page=login';
              })}); 
        </script>";	
       

          /* */
	    	} 
        else if($jumlah===0)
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
            window.location.href = './login.php';
            })}); 
          </script>";
	    	} 
        else
        {
            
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
                window.location.href = './login.php';
                })}); 
            </script>";   
      } 
	  else 
	   {            
            $sql5 = "UPDATE  users SET login=login + 1  WHERE email='".$email."'";  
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
             window.location.href = './login.php'';
             })}); 
           </script>";	
    return false;  
    } 
 // }
   // mysql_close($conn);  
		
?>