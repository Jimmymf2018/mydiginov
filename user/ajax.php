<?php
ob_start();
date_default_timezone_set("Asia/Jakarta");

$action = $_GET['action'];
include 'admin_class.php';
$crud = new Action();
if($action == 'login'){
	$login = $crud->login();
	if($login)
		echo $login;
}
if($action == 'login2'){
	$login = $crud->login2();
	if($login)
		echo $login;
}
if($action == 'logout'){
	$logout = $crud->logout();
	if($logout)
		echo $logout;
}
if($action == 'logout2'){
	$logout = $crud->logout2();
	if($logout)
		echo $logout;
}

if($action == 'signup'){
	$save = $crud->signup();
	if($save)
		echo $save;
}
if($action == 'save_user'){
	$save = $crud->save_user();
	if($save)
		echo $save;
}
if($action == 'update_user'){
	$save = $crud->update_user();
	if($save)
		echo $save;
}
if($action == 'delete_user'){
	$save = $crud->delete_user();
	if($save)
		echo $save;
}
if($action == 'save_project'){
	$save = $crud->save_project();
	if($save)
		echo $save;
}
if($action == 'delete_project'){
	$save = $crud->delete_project();
	if($save)
		echo $save;
}

if($action == 'save_team'){
	$save = $crud->save_team();
	if($save)
		echo $save;
}

if($action == 'update_team'){
	$update = $crud->update_team();
	if($update)
		echo $update;
}

if($action == 'delete_team'){
	$save = $crud->delete_team();
	if($save)
		echo $save;
}
if($action == 'save_task'){
	$save = $crud->save_task();
	if($save)
		echo $save;
}
if($action == 'delete_task'){
	$save = $crud->delete_task();
	if($save)
		echo $save;
}
if($action == 'save_progress'){
	$save = $crud->save_progress();
	if($save)
		echo $save;
}
if($action == 'delete_progress'){
	$save = $crud->delete_progress();
	if($save)
		echo $save;
}
if($action == 'get_report'){
	$get = $crud->get_report();
	if($get)
		echo $get;
}
if($action == 'approved1'){
	$get = $crud->approved1();
	if($get)
		echo $get;
}
if($action == 'approved2'){
	$get = $crud->approved2();
	if($get)
		echo $get;
}

if($action == 'reject1'){
	$get = $crud->reject1();
	if($get)
		echo $get;
}

if($action == 'reject2'){
	$get = $crud->reject2();
	if($get)
		echo $get; 
}


if($action == 'approve1_team'){
	$save = $crud->approve1_team();
	if($save)
		echo $save;
}


if($action == 'approve2_team'){
	$save = $crud->approve2_team();
	if($save)
		echo $save;
}


if($action == 'reject1_team'){
	$save = $crud->reject1_team();
	if($save)
		echo $save;
}


if($action == 'reject2_team'){
	$save = $crud->reject2_team();
	if($save)
		echo $save;
}
ob_end_flush();
?>
