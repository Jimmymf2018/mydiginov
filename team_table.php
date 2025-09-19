<?php
include 'db_connect.php' ;

$table =  'team_list';
$primaryKey = 'id';

$columns = array(
    array( 'db' => 'a.teams_id',          'dt' => 0 , 'field' => 'teams_id'),
    array( 'db' => 'a.teams_name',        'dt' => 1 , 'field' => 'teams_name'),
    array( 'db' => 'a.slogan_teams',      'dt' => 2 , 'field' => 'slogan_teams'),
    array( 'db' => 'c.dept_name',         'dt' => 3 , 'field' => 'dept_name'),
    array( 'db' => 'd.company_sub_name',  'dt' => 4 , 'field' => 'company_sub_name'),   
    array( 'db' => 'e.employee_name',     'dt' => 5 , 'field' => 'employee_name'), 
    array( 'db' => 'k.jabat_name',        'dt' => 6 , 'field' => 'jabat_name') 
);
 
$sql_details = array(
    'user' => 'root',
    'pass' => '',
    'db'   => 'buninjo_innovation',
    'host' => 'localhost'
);
require('ssp.class.php');

$joinQuery = "FROM team_list a  
LEFT JOIN teams b ON a.teams_id=b.teams_id 
LEFT JOIN m_dept c ON a.dept_id=c.dept_id  
LEFT JOIN company d ON d.company_id=a.company_id  
LEFT JOIN employee e ON e.employee_id=b.employee_id   
LEFT JOIN management j ON j.management_id=a.management_id 
LEFT JOIN m_jabat k ON e.employee_jabat=k.jabat_id "; 
/*$extraWhere = "";
$groupBy = "";
$having = "";
*/
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery )//, $extraWhere, $groupBy, $having
);