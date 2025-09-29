<nav class="main-header navbar navbar-expand navbar-white navbar-light">

    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="" role="button"><i class="fas fa-bars"></i></a>
        </li>

    </ul>
    <ul class="navbar-nav ml-auto">

        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="logout">
                <i class="far fa-bell"></i>
                <span class="badge badge-warning navbar-badge">0</span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-item dropdown-header">0 Notifications</span>
                <div class="dropdown-divider"></div>
                <a href="" class="dropdown-item dropdown-footer">Lihat Semua</a>
                <a href="logout" class="dropdown-item dropdown-footer">Logout</a>
            </div>
        </li>

        <li class="nav-item dropdown user-menu">
            <a href="" class="nav-link dropdown-toggle" data-toggle="dropdown" style="font-weight:bold; color: black;">
                <img src="" width="25px" class="img-circle">
            </a>

            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <li class="user-header bg-primary	">

                    <img src="" width="25px" class="img-circle" alt="User Image">
                    <p>
                        <?php echo $_SESSION['UserName']; ?>
                        <small><?php echo $_SESSION['Dept']; ?></small>
                        <small><?php echo $_SESSION['DeptCode']; ?></small>
                    </p>
                </li>

                <li class="user-body">
                    <div class="row">
                        <!-- <div class="col-4 text-center">
					<a href="pages.php?p=module/hrd/human_resource/md_profile.php">Profile</a>
				  </div>
				  <div class="col-4 text-center">
					<a href="pages.php?p=module/hrd/human_resource/md_setting.php">Setup</a>
				  </div> -->
                        <div class="col-4 text-center">
                            <a href="" data-toggle="modal" data-target="#logoutModal">Logout</a>
                        </div>
                    </div>
                </li>
            </ul>
        </li>
    </ul>
</nav>