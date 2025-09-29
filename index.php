<?php 
if(!isset($_SESSION)){session_start();}

if(isset($_GET['??'])){$redirect_url = $_GET['??'];}
if(!isset($_GET['??'])){$redirect_url = 'login';} 

if(isset($_GET['??']))
{
	$redirect_url = $_GET['??'];
	header('Location: login???=' . $redirect_url); die();
}

if(isset($_GET['??']) )
{
	$redirect_url = $_GET['??'];
	header('Location: ' . $redirect_url);
}

if(!isset($_GET['??']))
{
	$redirect_url = 'login';
	header('Location: ' . $redirect_url); die();
}

if(!isset($_GET['??']) )
{
	$redirect_url = 'application';
	header('Location: ' . $redirect_url);
}

?>