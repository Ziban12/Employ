<?php
if(!isset($_SESSION)){session_start();}
$pagename = $_GET['p'];
$_SESSION['loadpage'] = $pagename;

header('Location: application');
?>