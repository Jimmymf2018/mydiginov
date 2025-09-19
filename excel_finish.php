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
	header("Content-Disposition: attachment; filename=finish_project.xls");  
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
                    <th class="text-center style=font-size:16px;">Dept</th>
                    <th class="text-center style=font-size:16px; width=15%">Perusahaan</th>
                    <th class="text-center style=font-size:16px;">Team</th>
                    <th class="text-center style=font-size:16px;">Plan</th>
                    <th class="text-center style=font-size:16px;  width=15%">Do</th> 
                    <th class="text-center style=font-size:16px;  width=15%">Check</th> 
                    <th class="text-center style=font-size:16px;">Final</th>
                  </tr>
                </thead>
                <tbody class="table-hover style=font-size:12px;">';
 
             
                $i=1; 
                    $qry = $conn->query("SELECT *,trim(a.project_id) as project_id,a.teams_id as tim,a.approve1 as app1,a.approve2 as app2,a.reject1 as rej1,a.reject2 as rej2 FROM project_list a 
                                                          LEFT JOIN team_list c ON a.teams_id=c.teams_id 
                                                          LEFT JOIN schedule_time f ON a.project_id=f.project_id
                                                          LEFT JOIN company e ON e.company_id=c.company_id  
                                                          LEFT JOIN m_dept b ON c.dept_id=b.dept_id
                                                          LEFT JOIN management g ON g.management_id=c.management_id 
                                                          LEFT JOIN effect h ON a.project_id=h.project_id   
                                                          WHERE   a.status_project=5  
                                                          GROUP BY a.project_id
                                                          ORDER BY a.id ASC;"); 
                        while($row= $qry->fetch_assoc()):  
                                $company_sub_name=  $row['company_sub_name'];
                                $dept_name=  $row['dept_name']; 
                                $description=  $row['descrip']; 
                                $management_name=  $row['management_name']; 
                                $teams_name=  $row['teams_name'];
                                $teams_id=  $row['tim'];
                                $project_name=  $row['project_name'];
                                $project_id=  $row['project_id'];  
                                $date_approve1=$row['date_approve1'];
                                $description1=  $row['description1'];
                                $date_approve2=$row['date_approve2'];
                                $description2=  $row['description2'];
                                $approve1=$row['app1'];
                                $approve2=$row['app2'];
                                $reject1=$row['rej1'];
                                $reject2=$row['rej2'];
                                $approve3=$row['approve3'];
                                $leader_id=  $row['leader_id']; 
                                $schedule_plan=  $row['schedule_plan'];
                                $schedule_do=  $row['schedule_do'];
                                $schedule_action=  $row['schedule_action'];
                                $schedule_final=  $row['schedule_final'];  
                                $effect1=$row['effect1']; 
                                $effect2=$row['effect2']; 
                                $effect3=$row['effect3']; 
                                $effect4=$row['effect4']; 
                                $effect5=$row['effect5']; 
                                $effect6=$row['effect6']; 
          
                        

	$output .= '<tr>
                <td class="text-center">'.$i++.'</td>
                <td class="text-left" style="font-size:16px;">'.$project_id.'</td>
                <td class="text-left" style="font-size:16px;">'.$project_name.'</td>
                <td class="text-left" style="font-size:16px;">'.$dept_name.'</td>
                <td class="text-left" style="font-size:16px;">'.$company_sub_name.'</td>
                <td class="text-left"  style="width:55%;font-size:16px;">'.$teams_name.'</td>
                <td class="text-center" style="font-size:16px;">'.$schedule_plan.'</td>
                <td class="text-center" style="font-size:16px;">'.$schedule_do.'</td>
                <td class="text-center" style="font-size:16px;">'.$schedule_action.'</td>
                <td class="text-center" style="font-size:16px;">'.$schedule_final.'</td>';

                
             $output .='  </tr>';              
              ?>  
   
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