<?php  
$host = gethostname();

$databaseName = "DB_Monitoring"; 
$serverName = "ATINB166\SQLEXPRESS";
$uid = "sa";   
$pwd = "atiprod";

$connectionInfo = array( "UID"=>$uid,                            
                        "PWD"=>$pwd,                            
                        "Database"=>$databaseName,
                        "ReturnDatesAsStrings" => true,
                        "CharacterSet" => "UTF-8"); 
$conn = sqlsrv_connect( $serverName, $connectionInfo);
                        // var_dump($conn);die();
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
?>