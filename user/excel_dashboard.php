<script src="config/js/jquery.dataTables.min.js"></script>
 <script src="config/js/dataTables.bootstrap.min.js"></script>		 
 <script src="config/js/ajax.js"></script>	
 <link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet"> 
 <link href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css" rel="stylesheet">            
 
  <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css" rel="stylesheet">

  <link rel="stylesheet" href="http://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.css" /> 
  
  <?php
	header("Content-Type: application/xls");    
	header("Content-Disposition: attachment; filename=pdca_dashboard.xls");  
	header("Pragma: no-cache"); 
	header("Expires: 0");
  
session_start();
	require_once "db_connect.php";
 
	$output = '';
 
	$output .='<table id="table-fill" class="table table-striped table-bordered" border="1" style="width:100%">
                <thead  style=background-color:#0071BC>
                  <tr>
                    <th class="text-center; style=font-color:white;font-size:16px;">No</th>
                    <th class="text-center style=font-size:16px;">Company</th>
                    <th class="text-center style=font-size:16px;">Teams</th>
                    <th class="text-center style=font-size:16px;">ID Project</th>
                    <th class="text-center style=font-size:16px;">Project</th>
                    <th class="text-center style=font-size:16px; width=15%">Plan</th>
                    <th class="text-center style=font-size:16px;">Do</th>
                    <th class="text-center style=font-size:16px;">Check &<br> Action</th>
                    <th class="text-center style=font-size:16px;  width=15%">Final</th> 
                  </tr>
                </thead>
                <tbody class="table-hover style=font-size:12px;">';
 
    $i=1;
    $qry4 = "SELECT * FROM  project_list a 
                left join company b on a.company_id=b.company_id 
                left join team_list c on a.teams_id=c.teams_id 
                WHERE  a.status_project IN (1,2,3,4,5)  AND a.company_id='".$_SESSION['login_company_id']."'
                GROUP BY a.project_id
      ";  
        $rd= $conn->query($qry4); 
        while($r4w = $rd->fetch_array(MYSQLI_ASSOC)):  
        $company_sub_name=!empty($r4w['company_sub_name'])?$r4w['company_sub_name']:'';  
        $teams_name=!empty($r4w['teams_name'])?$r4w['teams_name']:'';    
        $project_name=!empty($r4w['project_name'])?$r4w['project_name']:'';   
        $project_id=!empty($r4w['project_id'])?$r4w['project_id']:'';   
        $mentor=!empty($r4w['mentor'])?$r4w['mentor']:'';   
        $date_created=!empty($r4w['date_created'])?$r4w['date_created']:'';   
       
        
        $qry1 = $conn->query("SELECT count(project_plan) as tot1, a.project_plan,a.approve_plan,a.approve_plan2,a.approve_plan3,a.date_approve_plan,a.date_approve_plan2,a.date_approve_plan3,a.reject,a.reject1,a.reject2 
                FROM   project_plan a   left Join project_list b on a.project_id=b.project_id
                where  a.project_id='".$project_id."'"); 
                while($r1w= $qry1->fetch_assoc()):              
                  $project_plan= $r1w['project_plan']; 
                  $approve_plan= $r1w['approve_plan'];
                  $approve_plan2= $r1w['approve_plan2'];
                  $approve_plan3= $r1w['approve_plan3'];
                  $date_approve_plan= $r1w['date_approve_plan'];
                  $date_approve_plan2= $r1w['date_approve_plan2'];
                  $date_approve_plan3= $r1w['date_approve_plan3']; 
                  $rejectx= $r1w['reject'];
                  $reject1x= $r1w['reject1'];
                  $reject2x= $r1w['reject2']; 
                  $tot1=!empty($r1w['tot1'])?$r1w['tot1']:0;
                  $exo= '';
                   if($tot1>0 && $project_plan!=''){ 
                  if( $approve_plan==1 || $approve_plan2==1 || $approve_plan3==1){     
                   $exo= 'Finish : '.$date_approve_plan3;
                     if($approve_plan2==0 && $rejectx==0){ 
                     $exo= 'Pending Mentor';  
                   }elseif($approve_plan==0 && $reject1x==0){ 
                    $exo=  'Pending Mentor HO';
                   }elseif($approve_plan3==0 && $reject2x==0){   
                    $exo=  'Pending Promotor'; 
                   } else { }    
               }elseif( $rejectx==1 || $reject1x==1 || $reject2x==1){ 
                $exo=  'Reject';                                                                                            
              } else{  }  
              }else {  if(  $hari2>1 ){ 
                $exo='Delay Plan';  
                    } else {  }   
               } 

              $qry2 = $conn->query("SELECT count(project_do) as tot2,a.project_do,a.approve_do,a.approve_do2,a.approve_do3,a.date_approve_do,a.date_approve_do2,a.date_approve_do3,a.reject,a.reject1,a.reject2 
              FROM   project_do  a left Join project_list b on a.project_id=b.project_id
              where  a.project_id='".$project_id."'" ); //$where order by name asc
                  while($r2w= $qry2->fetch_assoc()):          
                    $project_do= $r2w['project_do'];    
                    $approve_do= $r2w['approve_do'];
                    $approve_do2= $r2w['approve_do2'];
                    $approve_do3= $r2w['approve_do3'];
                    $date_approve_do= $r2w['date_approve_do'];
                    $date_approve_do2= $r2w['date_approve_do2'];
                    $date_approve_do3= $r2w['date_approve_do3'];
                    $rejecty= $r2w['reject'];
                    $reject1y= $r2w['reject1'];
                    $reject2y= $r2w['reject2'];       
                    $tot2=!empty($r2w['tot2'])?$r2w['tot2']:0;  
                    $ex1='';
                    if($tot2>0 && $project_do!=''){
                       if($approve_do==1 && $approve_do2==1 && $approve_do3==1){                                                   
                                     $ex1=  'Finish :'.$date_approve_do3;
                                    if($approve_do2==0){ 
                                      $ex1=  'Pending Mentor'; 
                                     }elseif($approve_do==0 && $reject1y==0){ 
                                     $ex1=  'Pending Mentor HO '; 
                                   }elseif($approve_do3==0 && $reject2y==0){   
                                    $ex1=  'Pending Promotor';  
                                     } else { }    
                               }elseif( $approve_do==0 && $approve_do2==0 && $approve_do3==0 && $reject1y==0 || $reject2y==0){  
                                  if($approve_do2==0){ 
                                     $ex1=  'Pending Mentor';  
                                }elseif($approve_do==0  ){  
                                     $ex1=  'Pending Mentor HO';  
                                 }elseif($approve_do3==0){  
                                   $ex1=  'Pending Promotor';  
                                  } else { } 
                                      }elseif( $reject1y==1 || $reject2y==1){  
                               }else{ }  
                           }else {   if(  $approve_plan3==1 && $hari2>1 ){  
                               $ex1=  'Delay Do';  
                                  } else {  } 
                            }    
 
      $qry3 = $conn->query("SELECT count(project_check) as tot3,a.project_check,a.approve_check,a.approve_check2,a.approve_check3,a.date_approve_check,a.date_approve_check2,a.date_approve_check3,a.reject,a.reject1,a.reject2 
      FROM   project_check  a  left Join project_list b on a.project_id=b.project_id
      where  a.project_id='".$project_id."'");  
          while($r3w= $qry3->fetch_assoc()):              
            $project_check= $r3w['project_check'];  
            $approve_check= $r3w['approve_check'];
            $approve_check2= $r3w['approve_check2'];
            $approve_check3= $r3w['approve_check3'];
            $date_approve_check= $r3w['date_approve_check'];
            $date_approve_check2= $r3w['date_approve_check2'];
            $date_approve_check3= $r3w['date_approve_check3'];
            $rejectz= $r3w['reject'];
            $reject1z= $r3w['reject1'];
            $reject2z= $r3w['reject2'];              
            $tot3=!empty($r3w['tot3'])?$r3w['tot3']:0;    
            $ex2='';
                        if( $tot3>0 && $project_check!="" ){
                                if($approve_check==1 && $approve_check2==1 && $approve_check3==1){   
                                      $ex2=  'Finish :'.$date_approve_check3; 
                                    if($approve_check2==0){ 
                                      $ex2=  'Pending Mentor';  
                                    }elseif($approve_check==0){  
                                    $ex2=  'Pending Mentor HO';  
                                    }elseif($approve_check3==0){  
                                    $ex2=  'Pending Promotor';  
                                    } else { }   
                                  }elseif( $approve_check==0 && $approve_check2==0 && $approve_check3==0 && $rejectz==0 || $reject1z==0 || $reject2z==0){   
                                        if($approve_check2==0){  
                                        $ex2=  'Pending Mentor'; 
                                      }elseif($approve_check==0){ 
                                        $ex2=  'Pending Mentor HO'; 
                                      }elseif($approve_check3==0){ 
                                        $ex2=  'Pending Promotor'; 
                                      } else {  }   
                                      }elseif( $rejectz==1 || $reject1z==1 || $reject2z==1){                                                  
                                      }else{  } 
                            }else { if(  $approve_do3==1 && $hari3>1 ){     
                          $ex2=  'Delay Check'; 
                            } else {  } 
                            }    
                

                            $qry4 = $conn->query("SELECT count(project_final) as tot4,a.project_final,a.approve_final,a.approve_final2,a.approve_final3,a.date_approve_final,a.date_approve_final2,a.date_approve_final3,a.reject_final,a.reject_final1,a.reject_final2  
                            FROM   project_final  a  left Join project_list b on a.project_id=b.project_id
                            where  a.project_id='".$project_id."'"); 
                                while($r4w= $qry4->fetch_assoc()):           
                                  $project_final= $r4w['project_final']; 
                                  $approve_final= $r4w['approve_final'];
                                  $approve_final2= $r4w['approve_final2'];
                                  $approve_final3= $r4w['approve_final3'];
                                  $date_approve_final= $r4w['date_approve_final'];
                                  $date_approve_final2= $r4w['date_approve_final2'];
                                  $date_approve_final3= $r4w['date_approve_final3'];
                                  $reject_final= $r4w['reject_final'];
                                  $reject_final1= $r4w['reject_final1'];
                                  $reject_final2= $r4w['reject_final2'];                       
                                  $tot4=!empty($r4w['tot4'])?$r4w['tot4']:0;   
                                  $ex3='';
                              if($tot4>0 && $project_final!='' ){
                                  if($approve_final==1 && $approve_final2==1 && $approve_final3==1){                                                    
                                                  if($approve_final2==0){ 
                                                  $ex3='Pending Mentor'; 
                                                  }elseif($approve_final==0){  
                                                   $ex3='Pending Mentor HO'; 
                                                 }elseif($approve_final3==0){  
                                                   $ex3='Pending Promotor'; 
                                                  } else {   }    
                                     } elseif($approve_final==0 && $approve_final2==0 && $approve_final3==0 && $reject_final1==0 || $reject_final2==0){   
                                        if($approve_final2==0){  
                                              $ex3='Pending Mentor'; 
                                          }elseif($approve_final==0){ 
                                              $ex3='Pending Mentor HO'; 
                                          }elseif($approve_final3==0){ 
                                              $ex3='Pending Promotor'; 
                                          } else {  
                                          }   
                                          }elseif( $reject_final==1 || $reject_final2==1 || $reject_final3==1){    
                                          }else{    
                                          } 
                                 }else { if( $approve_check3==1 && $hari4>1 ){  
                                  $ex3='Delay Action';  
                                  } else {   } 
                              }                 
                                                
                            $qry5 = "SELECT * FROM  schedule_time WHERE project_id='".$project_id."'  GROUP BY project_id ";  
                            $rd5= $conn->query($qry5); 
                            while($r5w = $rd5->fetch_array(MYSQLI_ASSOC)):   
                              $schedule_plan=!empty($r5w['schedule_plan'])?$r5w['schedule_plan']:'';  
                              $schedule_do=!empty($r5w['schedule_do'])?$r5w['schedule_do']:'';  
                              $schedule_check=!empty($r5w['schedule_action'])?$r5w['schedule_action']:'';  
                              $schedule_final=!empty($r5w['schedule_final'])?$r5w['schedule_final']:''; 
                    
                                              $today=  strtotime(date('y-m-d'));
                                              $tgl1 =  strtotime($schedule_plan); 
                                              $tgl2 =  strtotime($schedule_do); 
                                              $tgl3 =  strtotime($schedule_check); 
                                              $tgl4 =  strtotime($schedule_final);   
                    
                                              $jarak1 = $today - $tgl1;
                                              $jarak2 = $today - $tgl2;
                                              $jarak3 = $today - $tgl3;
                                              $jarak4 = $today - $tgl4;
                    
                                              $hari1 = $jarak1 / 60 / 60 / 24;
                                              $hari2 = $jarak2 / 60 / 60 / 24;
                                              $hari3 = $jarak3 / 60 / 60 / 24;
                                              $hari4 = $jarak4 / 60 / 60 / 24;
	$output .= '<tr>
                <td class="text-center">'.$i++.'</td>
                <td class="text-left" style="font-size:16px;">'.$company_sub_name.'</td>
                <td class="text-left" style="font-size:16px;">'.$teams_name.'</td>
                <td class="text-left" style="font-size:16px;">'.$project_id.'</td>
                <td class="text-left"  style="width:55%;font-size:16px;">'.$project_name.'</td>
                <td class="text-center" style="font-size:16px;">'.$exo.'</td>
                <td class="text-center" style="font-size:16px;">'.$ex1.'</td>
                <td class="text-center" style="font-size:16px;">'.$ex2.'</td>
                <td class="text-center" style="font-size:16px;">'.$ex3.'</td>
           </tr>';              
              ?>  
  
    
  <?php endwhile; ?>
  <?php endwhile; ?>
                        <?php endwhile; ?> 
                        <?php endwhile; ?> 
                        <?php endwhile; ?> 
                        <?php endwhile; ?> 
<?php	$output .="
			</tbody>
 
		</table>
	";?>
 <?php 
	echo $output;
 
 
?>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <script src="dist/dist/select2-master/jquery-2.1.4.min.js"></script>
<script src="dist/dist/select2-master/dist/js/select2.min.js"></script> 

<script src="dist/dist/js/datatable/jquery.dataTables.min.js"></script> 
<script src="dist/dist/js/datatable/dataTables.rowGroup.min.js"></script>  
<script src="dist/dist/js/datatable/dataTables.responsive.min.js"></script>    
 	
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css"> 

<script type="text/javascript">  
 new DataTable('#table-fill', {
    order: [[1, 'asc']],
    pageLength:5,
    responsive: true,   
    info: false,
    ordering: false,
    rowGroup: {
        dataSrc:  [1,2]  ,
    },
    columnDefs: [ 
                     { targets: [1, 2], visible: false }, 
                    { targets: '_all', visible: true } , 
                    { 
                    targets: 3 
                     }
                ]  ,
});
</script>