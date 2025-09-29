<!DOCTYPE html>
<html lang="en">

<head>
    <?php
//error_reporting(0);

date_default_timezone_set('Asia/Jakarta');
require "session.php";
require "config/dbkoneksi.php";
require "config/function/ui_function.php";
require "ui/head.php";

if(!isset($_SESSION['loadpage'])){$_SESSION['loadpage'] = "dashboard.php";}
$loadpages = $_SESSION['loadpage'];


$EmpID = $_SESSION['EmpID'];
$NPK = $_SESSION['EmpID'];
$UserName = $_SESSION['UserName'];
$Dept = $_SESSION['Dept'];
$Sect = $_SESSION['SectionName'];
$SectCode = $_SESSION['SectionCode'];
$DeptCode = $_SESSION['DeptCode'];
$PositionName = $_SESSION['PositionName'];
$PositionCode = $_SESSION['PositionCode'];
$foto = $_SESSION['Foto'];
$Mode = isset($_SESSION['Mode']) ? $_SESSION['Mode'] : '';

// $EmpID = 11111;
// $UserName = tes;

// $NPK = '11353';
// $DeptCode = 'D53';
// $PositionCode = 'STF';

// User Request
// $NPK = $_SESSION['EmpID'] ='00005';
// $EmpID = $_SESSION['EmpID'] ='00005';
// $DeptCode = $_SESSION['DeptCode'] = 'D60';
// $PositionCode = $_SESSION['PositionCode'] = 'DPH';

// Staff
// $NPK = $_SESSION['EmpID'] ='12222';
// $EmpID = $_SESSION['EmpID'] ='12222';
// $DeptCode = $_SESSION['DeptCode'] = 'D29';
// $PositionCode = $_SESSION['PositionCode'] = 'SDH';

// Section Head
// $NPK = $_SESSION['EmpID'] ='13333';
// $EmpID = $_SESSION['EmpID'] ='13333';
// $DeptCode = $_SESSION['DeptCode'] = 'D13';
// $PositionCode = $_SESSION['PositionCode'] = 'DPH';

// DeptHead 
// $NPK = $_SESSION['EmpID'] ='14444';
// $EmpID = $_SESSION['EmpID'] ='11111';
// $DeptCode = $_SESSION['DeptCode'] = 'D50';
// $PositionCode = $_SESSION['PositionCode'] = 'STF';

// // Casting 1
// $NPK = $_SESSION['EmpID'] ='15555';
// $EmpID = $_SESSION['EmpID'] ='15566';
// $DeptCode = $_SESSION['DeptCode'] = 'D14';
// $DeptCode = $_SESSION['DeptCode'] = 'D50';
// $PositionCode = $_SESSION['PositionCode'] = 'STF';

// SHE
// $NPK = $_SESSION['EmpID'] ='16666';
// $EmpID = $_SESSION['EmpID'] ='16666';
// $DeptCode = $_SESSION['DeptCode'] = 'C32';
// $PositionCode = $_SESSION['PositionCode'] = 'DPH';

// FASILITATOR
$NPK = $_SESSION['EmpID'] ='15566';
$EmpID = $_SESSION['EmpID'] ='15566';
$DeptCode = $_SESSION['DeptCode'] = 'D13';
$PositionCode = $_SESSION['PositionCode'] = 'STF';
?>


    <style>
    .layout-navbar-fixed .wrapper .content-wrapper {
        margin-top: calc(1.5rem + 1px) !important;
    }
    </style>
</head>

<body class="hold-transition sidebar-collapse layout-fixed layout-navbar-fixed layout-footer-fixed">

    <?php
//echo $eosLengkap;
echo 	'<div class="wrapper mt-5">';
				include "ui/navbar.php";		
				include "ui/sidebar.php";
	echo 	'<div class="content-wrapper" style="margin: top 0px !important;">';
				require "$loadpages";
				echo 	'</div>';
				include "ui/footer.php";				
echo 	'</div>';

require "modal/logout.php";
?>

</body>

</html>