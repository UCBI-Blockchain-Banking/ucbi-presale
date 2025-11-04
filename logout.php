<?php

	require_once 'dbconf.php';
	
	
	$email = "";
	$password = "";
	$password_err = "";
	$email_err = "";
	

	if($user->is_loggedin()!="")
	{
	 $user->logout();
	 $user->redirect('index.php');
	}
	else
	{
		$user->redirect('index.php');
	}

	 include("header.html");
?>
	
	
