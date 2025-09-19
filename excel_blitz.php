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
                    <th class="text-center style=font-size:16px;">ID</th>
                    <th class="text-center style=font-size:16px;">Judul</th>
                    <th class="text-center style=font-size:16px;">Nama</th>
                    <th class="text-center style=font-size:16px;">Dept</th>
                    <th class="text-center style=font-size:16px; width=15%">Perusahaan</th>
                    <th class="text-center style=font-size:16px;">Facilitator</th>
                    <th class="text-center style=font-size:16px;">Promotor</th>
                    <th class="text-center style=font-size:16px;  width=15%">Saving Cost</th> 
                    <th class="text-center style=font-size:16px;  width=15%">Status</th> 
                  </tr>
                </thead>
                <tbody class="table-hover style=font-size:12px;">';
 
             
                $i=1; 
                    $qry = $conn->query("SELECT *
                                FROM blitz_improvement a 
                                LEFT JOIN employee d ON a.facilitator=d.employee_id AND a.fea=d.employee_id AND a.promotor=d.employee_id
                                LEFT JOIN company e ON e.company_id=a.company_id    
                                ORDER BY a.code_blitz ASC"); 
                        while($row= $qry->fetch_assoc()):  
                        $title=  $row['title'];
                        $problem=  $row['problem'];
                        $improvement=  $row['improvement'];
                        $impact=  $row['impact'];
                        $saving_cost=  $row['saving_cost'];  
                        $date_created=date('Y-m-d', strtotime($row['date_created'])); 
                        $facilitator=  $row['facilitator'];
                        $fea=  $row['fea'];
                        $promotor=  $row['promotor'];
                        $username=  $row['username'];
                        $file_dok=  $row['file_dok'];
                        $company_sub_name=  $row['company_sub_name'];
                        $company_id=$row['company_id']; 
                        $approve_blitz1=$row['approve_blitz1'];
                        $desc_blitz1=$row['desc_blitz1'];
                        $date_approve_blitz1=$row['date_approve_blitz1'];                            
                        $approve_blitz2=$row['approve_blitz2'];
                        $desc_blitz2=$row['desc_blitz2'];
                        $date_approve_blitz2=$row['date_approve_blitz2'];                           
                        $approve_blitz3=$row['approve_blitz3'];
                        $desc_blitz3=$row['desc_blitz3'];
                        $date_approve_blitz3=$row['date_approve_blitz3'];
                        $code_blitz=$row['code_blitz'];
                        $dept_id=$row['dept_id'];
          
                       
                        $teams1 = $conn->query("SELECT * FROM m_dept WHERE dept_id='$dept_id'");
                        while($rww= $teams1->fetch_assoc()):
                        $deptname= $rww['dept_name'];  

                       /* $teams1 = $conn->query("SELECT * FROM employee WHERE employee_id='$username'");
                        while($rww= $teams1->fetch_assoc()):
                            $use_name= $rww['employee_name']; */

                        $teams1 = $conn->query("SELECT * FROM employee WHERE employee_id='$facilitator'");
                        while($rww= $teams1->fetch_assoc()):
                            $fact_name= $rww['employee_name'];  
                         
                            
                        $teams3 = $conn->query("SELECT * FROM employee WHERE employee_id='$promotor'");
                        while($rwh= $teams3->fetch_assoc()):
                            $pro_name= $rwh['employee_name'];  

	$output .= '<tr>
                <td class="text-center">'.$i++.'</td>
                <td class="text-left" style="font-size:16px;">'.$code_blitz.'</td>
                <td class="text-left" style="font-size:16px;">'.$title.'</td>
                <td class="text-left" style="font-size:16px;">'.$username.'</td>
                <td class="text-left" style="font-size:16px;">'.$deptname.'</td>
                <td class="text-left"  style="width:55%;font-size:16px;">'.$company_sub_name.'</td>
                <td class="text-center" style="font-size:16px;">'.$fact_name.'</td>
                <td class="text-center" style="font-size:16px;">'.$pro_name.'</td>
                <td class="text-center" style="font-size:16px;">'.$saving_cost.'</td>';

                if($approve_blitz1==0 || $approve_blitz1==1 ){
                    $output .='       <td class="text-center" style="font-size:16px;">Pending Facilitator</td>';
                }else{
                    $output .='       <td class="text-center" style="font-size:16px;">Done</td>';
                }
             $output .='  </tr>';              
              ?>  
  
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