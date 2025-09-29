<?php

if(!isset($_SESSION)){session_start();}
if(!isset($_SESSION['validuser'])){$_SESSION['validuser'] = false;}  
if($_SESSION['validuser']!=true){ header('Location: login'); die(); }

?>