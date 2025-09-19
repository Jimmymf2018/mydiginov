<?php
include_once 'config/Database.php';
include_once 'class/Records.php';

$database = new Database();
$db = $database->getConnection();

$record = new Records($db);

if(!empty($_POST['action']) && $_POST['action'] == 'listRecords') {
	$record->listRecords();
}
if(!empty($_POST['action']) && $_POST['action'] == 'addRecord') {	
	$record->project_id = $_POST["project_id"];
    $record->company_id = $_POST["company_id"];
    $record->employee_id = $_POST["employee_id"];
	$record->date_teams = $_POST["date_teams"];
	$record->status_teams = $_POST["status_teams"];
	$record->addRecord();
}
if(!empty($_POST['action']) && $_POST['action'] == 'getRecord') {
	$record->id = $_POST["id"];
	$record->getRecord();
}
if(!empty($_POST['action']) && $_POST['action'] == 'updateRecord') {
	$record->project_id = $_POST["project_id"];
	$record->company_id = $_POST["company_id"];
    $record->employee_id = $_POST["employee_id"];
    $record->date_teams = $_POST["date_teams"];
	$record->status_teams = $_POST["status_teams"]; 
	$record->updateRecord();
}
if(!empty($_POST['action']) && $_POST['action'] == 'deleteRecord') {
	$record->id = $_POST["id"];
	$record->deleteRecord();
}
?>