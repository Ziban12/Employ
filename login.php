<?php if(!isset($_SESSION)){session_start();} ?>
<?php
include 'config/dbkoneksi.php';

if (isset($_POST['login'])) {

    $username = ($_POST['username']);
    $password = ($_POST['pass']);

    if (empty($username) || empty($password)) {
        echo "Username atau password tidak boleh kosong.";
    } else {
        $password_hashed = md5($password);

        $login_query = "SELECT * FROM UserTable WHERE EmpID = ? AND Password = ?";
        $params = [$username, $password_hashed];
        $stmt = sqlsrv_query($conn, $login_query, $params);

        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        if (sqlsrv_has_rows($stmt)) {
            $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
            $empID = $row['EmpID'];

            // Menambahkan variabel session lainnya
            $_SESSION['validuser'] = true;
            $_SESSION['EmpID'] = $empID;
            $_SESSION['UserName'] = $row['UserName'];  // Menambahkan UserName
            $_SESSION['Dept'] = $row['Dept'];  // Menambahkan Dept
            $_SESSION['SectionName'] = $row['SectionName'];  // Menambahkan SectionName
            $_SESSION['SectionCode'] = $row['SectionCode'];  // Menambahkan SectionCode
            $_SESSION['DeptCode'] = $row['DeptCode'];  // Menambahkan DeptCode
            $_SESSION['PositionName'] = $row['PositionName'];  // Menambahkan PositionName
            $_SESSION['PositionCode'] = $row['PositionCode'];  // Menambahkan PositionCode
            $_SESSION['Foto'] = $row['Foto'];  // Menambahkan Foto

            header("Location: pages.php?p=dashboard.php");
            exit();
        } else {
            echo "Username atau password salah.";
        }
    }
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>ATIPortal</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0;, maximum-scale=1.0;">
    <link rel="icon" type="ico" href="assets/login/images/icon/favicon.ico">
    <link rel="stylesheet" type="text/css" href="assets/login_/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/login_/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="assets/login_/fonts/iconic/css/material-design-iconic-font.min.css">
    <link rel="stylesheet" type="text/css" href="assets/login_/css/util.min.css">
    <link rel="stylesheet" type="text/css" href="assets/login_/css/main.min.css">
    <link rel="stylesheet" href="assets/support/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
    <script src="assets/support/sweetalert2/sweetalert2.min.js"></script>
</head>

<body>


    <div class="limiter">
        <div class="container-login100"
            style="background: linear-gradient(to right top, #d16ba5, #c777b9, #ba83ca, #aa8fd8, #9a9ae1, #8aa7ec, #79b3f4, #69bff8, #52cffe, #41dfff, #46eefa, #5ffbf1);">
            <div class="wrap-login100">
                <form class="login100-form validate-form" action="login.php" method="post">

                    <span class="login100-form-title p-b-5">
                        <center><img src="assets/login/images/ATInewTR.png" alt="ATI" width="35%"></center>
                    </span>
                    <span class="login100-form-title p-b-25">
                        <label>PT AT Indonesia</label>
                    </span>

                    <div class="wrap-input100 validate-input" data-validate="NPK / EmpID">
                        <input name="username" class="input100" type="text">
                        <span class="focus-input100" data-placeholder="Emp ID"></span>
                    </div>

                    <div class="wrap-input100 validate-input" data-validate="Enter password">
                        <span class="btn-show-pass">
                            <i class="zmdi zmdi-eye"></i>
                        </span>
                        <input class="input100" type="password" name="pass" autocomplete="off">
                        <span class="focus-input100" data-placeholder="Password"></span>
                    </div>

                    <div class="container-login100-form-btn">
                        <div class="wrap-login100-form-btn">
                            <div class="login100-form-bgbtn"></div>
                            <button type="submit" name="login" class="login100-form-btn">
                                Login
                            </button>
                        </div>
                    </div>
                    <br>
                    <center><a href="reset">Lupa Password ?</a></center>
                    <div class="text-center p-t-30">
                        <hr>
                        <a class="txt2" style="font-family :arial;">
                            <p style="font-size : 12px; font-family :arial; green : black;">Jl. Maligi III H1-5, Kawasan
                                Industri KIIC Karawang</p>
                            <p style="font-size : 12px; font-family :arial; green : black;">Telp : (62-21) 890 4376 /
                                Fax : (62-21) 890 4308</p>
                            Copyright &copy; 2020 <a href="http://at-indonesia.co.id" target="_blank"
                                style="font-family :calibri; color : blue;"> PT. AT Indonesia</a>

                            <i class="fa fa m-l-5" aria-hidden="true"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="dropDownSelect1"></div>

    <script src="assets/login_/vendor/jquery/jquery-3.2.1.min.js"></script>
    <script src="assets/login_/vendor/animsition/js/animsition.min.js"></script>
    <script src="assets/login_/vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/login_/js/main.js"></script>
</body>

</html>