<?php
	// session_start();
include "../../config/config.php";  
 
		
$result = pg_query($con, " SELECT * FROM tr_wom_events ");
//$data = pg_fetch_array($result, NULL, PGSQL_ASSOC);
$calendar = array(); 
while($data=pg_fetch_assoc($result)){
	// convert  date to milliseconds
	$start = strtotime($data['start_date']) * 1000;
	$end = strtotime($data['end_date']) * 1000;	
	$calendar[] = array(
        'id' =>$data['id'],
        'company_id' => $data['company_id'],
        'title' => $data['title'],
        'category_event' => $data['category_event'],
        'url' => "#",
		"class" => 'event-important',
        'start' => "$start",
        'end' => "$end"
    ); 
}
$calendarData = array(
	"success" => 1,	
    "result"=>$calendar);
echo json_encode($calendarData);
?>