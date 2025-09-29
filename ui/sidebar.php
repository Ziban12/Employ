<aside class="main-sidebar elevation-10" style="background : #4e73df;">
    <?php $tanggal = date('Y-m-d'); ?>

    <style>
    .layout-navbar-fixed.layout-fixed .wrapper .sidebar {
        margin-top: 1rem;
    }
    </style>
    <!-- <a class="brand-link">
<center><span style="color: #4e73df;" >Application Menu</span></center>
</a> -->

    <div class="sidebar">
        <div class="user-panel mt-1 pb-1 mb-1 d-flex">
            <div class="image">
                <img src="assets/login/images/ATInewTR.png" style="width:60px;">
            </div>
            <div class="info">
                <a href="" class="d-block" style="color :white; font-size: 20px;">ATIPortal</a>
            </div>
        </div>
        <!-- Main SideBar -->
        <nav class="mt-0">

            <!-- Main List SideBar -->
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <div class="dropdown-divider"></div>
                <!--Dashboard-->
                <li class="nav-item has-treeview">
                    <a href="pages.php?p=dashboard.php" class="nav-link" style="color:white;">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</i></p>
                    </a>
                </li>
                <li class="nav-item has-treeview">
                    <a href="pages.php?p=module/barang/md_dashboard.php" class="nav-link" style="color:white;">
                    <i class="fas fa-shopping-bag"></i>
                        <p>Dashboard MiniMart</i></p>
                    </a>
                </li>
                <li class="nav-item has-treeview">
                    <a href="pages.php?p=module/monitoring/md_dashboard_monitoring.php" class="nav-link" style="color:white;">
                    <i class="fas fa-shopping-bag"></i>
                        <p>Dashboard GR</i></p>
                    </a>
                </li>
                <li class="nav-item has-treeview">
                    <a href="pages.php?p=module/limbah_air/Dashboard_limbah.php" class="nav-link" style="color:white;">
                    <i class="fas fa-shopping-bag"></i>
                        <p>Dashboard Limbah Air</i></p>
                    </a>
                </li>

                <li class="nav-item has-treeview">
                    <a href="" class="nav-link" style="color:yellow;">
                        <i class="fas fa-clock"></i>
                        <p>Mesin<i class="right fas fa-angle-left"></i></p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/cekmesin/md_mesin.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Cek Mesin</p>
                            </a>
                            <a href="pages.php?p=module/barang/md_shopee.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-store"></i> 
                                <p>MiniMart</p>
                            </a>
                            <a href="pages.php?p=module/keamanan/scurity.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-lock"></i>

                                <p>keamanan</p>
                            </a>
                            <a href="pages.php?p=module/project/qsa_list_apd/md_list_apd.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Master List APD</p>
                            </a>
                            <!-- Quisioner -->
                            <!-- <a href="pages.php?p=module/qsa/qsa_quisioner/md_quisioner.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Special Characteristic Quisioner</p>
                            </a>
                            <a href="pages.php?p=module/qsa/qsa_quisioner/md_quisioner_resume.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Resume Quisioner</p>
                            </a> -->
                            <!-- end -->
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview">
                    <a href="" class="nav-link" style="color:yellow;">
                        <i class="fas fa-clock"></i>
                        <p>Casting<i class="right fas fa-angle-left"></i></p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/casting/md_list_casting.php"class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Product casting</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/training/e_sertify/md_sertify.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>E-Sertify</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview">
                    <a href="" class="nav-link" style="color:yellow;">
                        <i class="fas fa-clock"></i>
                        <p>Monitoring<i class="right fas fa-angle-left"></i></p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/monitoring/md_dashboard_monitoring.php"class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/monitoring/md_list_monitoring.php"class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>GR</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/monitoring/md_list_monitoring.php"class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>SBR</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/monitoring/md_list_monitoring.php"class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>SBI</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/identivikasi/md_ditektor.php"class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Detektor</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/identivikasi/md_list_ditektor.php"class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>List Detektor</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview">
                    <a href="" class="nav-link" style="color:yellow;">
                        <i class="fas fa-clock"></i>
                        <p>Project<i class="right fas fa-angle-left"></i></p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/kanban_oneway/md_kanban_oneway.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Kanban Oneway</p>
                            </a>
                        </li>
                    </ul>

                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/project/view/casting-1.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Casting 1</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview">
                    <a href="" class="nav-link" style="color:yellow;">
                        <i class="fas fa-clock"></i>
                        <p>PPC<i class="right fas fa-angle-left"></i></p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/KanbanOneWay/view/md_kanban_distribution.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Kanban One Way</p>
                            </a>
                            <a href="pages.php?p=module/ppc/kanban/md_setting_kanban.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Setting Kanban Machining</p>
                            </a>
                            <a href="pages.php?p=module/ppc/crud.php" class="nav-link" style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>CRUD File</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview">
                    <a href="" class="nav-link" style="color:yellow;">
                        <i class="fas fa-user"></i>
                        <p>Management Audit<i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="pages.php?p=module/legal/md_list_klausul.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-home"></i>
                                <p>Dashboard Audit</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="pages.php?p=module/legal/md_list_audit.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-home"></i>
                                <p>Dashboard Audit Remark</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/legal/md_list_document.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>List Document Control</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/legal/md_audit.php" class="nav-link" style="color:#4dff88;">
                                <i class="fas fa-database"></i>
                                <p>Master Audit</p>
                            </a>
                        </li>
                        <!-- <li class="nav-item has-treeview">
						<a href="pages.php?p=module/legal/md_klausul.php" class="nav-link" style="color:#4dff88;">
						<i class="fas fa-database"></i>
						<p>Master Klausul</p>
						</a>						
					</li> -->
                    </ul>
                </li>

                <li class="nav-item has-treeview">
                    <a href="" class="nav-link" style="color:yellow;">
                        <i class="fas fa-truck"></i>
                        <p>Delivery & Packaging<i class="right fas fa-angle-left"></i></p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/delivery/md_in_packaging.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>IN Packaging</p>
                            </a>
                        </li>
                        <!-- <li class="nav-item has-treeview">
						<a href="pages.php?p=module/delivery/md_report.php" class="nav-link" style="color:#4dff88;">
						<i class="fas fa-ban"></i>
						<p>Form Kerusakan</p>
						</a>						
					</li> -->
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/delivery/md_report.php" class="nav-link" style="color:#4dff88;">
                                <i class="fas fa-database"></i>
                                <p>Report</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <?php if($Dept == 'QA' || $Dept == 'QC') { ?>
                <li class="nav-item has-treeview">
                    <a href="" class="nav-link" style="color:yellow;">
                        <i class="fas fa-flask"></i>
                        <p>Quality Assurance<i class="right fas fa-angle-left"></i></p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/quality/inspection/md_dashboard_inspection.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-home"></i>
                                <p>Dashboard Approval</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/quality/inspection/md_approval.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-check-square"></i>
                                <p>Approval Inspection </p>
                            </a>
                        </li>
                    </ul>
                </li>
                <?php } ?>

                <li class="nav-item has-treeview">
                    <a href="" class="nav-link" style="color:yellow;">
                        <i class="fas fa-truck"></i>
                        <p>Pattern<i class="right fas fa-angle-left"></i></p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/pattern/md_cb_cek_trans.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Pattern Core Box</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/pattern/md_cb_approval.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Appv Check Core Box</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/pattern/md_cb_report.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Report</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview">
                    <a href="" class="nav-link" style="color:yellow;">
                        <i class="fas fa-desktop"></i>
                        <p>IT Portal<i class="right fas fa-angle-left"></i></p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/it/md_it_ip.php" class="nav-link" style="color:#4dff88;">
                                <i class="fas fa-lock"></i>
                                <p>IT IP List</p>
                            </a>
                        </li>

                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/it/md_add_ticket.php" class="nav-link" style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>IT Help Desk</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/it/md_it_memo_request.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>IT Memo Request</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/it/md_it_memo_list.php" class="nav-link" style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>IT Memo List</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/it/md_it_dashboard_activity.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>IT Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/it/md_it_portal.php" class="nav-link" style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>IT Portal Activity</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/it/md_it_portal.php" class="nav-link" style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>IT Portal</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/it/md_it_credential.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-lock"></i>
                                <p>IT Credential</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/it/md_it_assets.php" class="nav-link" style="color:#4dff88;">
                                <i class="fas fa-desktop"></i>
                                <p>IT Assets</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/it/md_it_inventory_dashboard.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-desktop"></i>
                                <p>IT Stock Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/it/md_it_inventory_sto.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-desktop"></i>
                                <p>IT Stock Of Name</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/it/md_it_inventory.php" class="nav-link" style="color:#4dff88;">
                                <i class="fas fa-desktop"></i>
                                <p>IT Control Stock</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview">
                    <a href="" class="nav-link" style="color:yellow;">
                        <i class="fas fa-desktop"></i>
                        <p>Job Loading<i class="right fas fa-angle-left"></i></p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/hrd/human_resource/jobloading/mt_parameter.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Master Parameter</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/hrd/human_resource/jobloading/mt_function.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Master Job Function</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/hrd/human_resource/jobloading/mt_activity.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Master Activity</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/hrd/human_resource/jobloading/md_jobload_trans.php"
                                class="nav-link" style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p> Job Loading</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview">
                    <a href="" class="nav-link" style="color:yellow;">
                        <i class="fas fa-users"></i>
                        <p>General Affair<i class="right fas fa-angle-left"></i></p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/ga/md_booking_sport_center.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-folder"></i>
                                <p>Book Sport Center</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/ga/md_order_makan_kantin.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-folder"></i>
                                <p>Order Makan</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/ga/md_notif_order_makan_kantin.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-folder"></i>
                                <p>Notification Order Makan</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/ga-izin-keluar/md_perizinan_form_driver.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-car"></i>
                                <p>Form Driver</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/ga-izin-keluar/md_perizinan_list_driver.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-car"></i>
                                <p>List Permohonan Driver</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/ga-izin-keluar/md_perizinan_approval_driver.php"
                                class="nav-link" style="color:#4dff88;">
                                <i class="fas fa-car"></i>
                                <p>List Approval Driver</p>
                            </a>
                        </li>

                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/ga-izin-keluar/md_perizinan_list.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Permohonan Izin Keluar</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/ga-izin-keluar/md_perizinan_approval.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Approval SPV</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/ga-izin-keluar/md_perizinan_driver.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Approval GA Driver</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview">
                    <a href="" class="nav-link" style="color:yellow;">
                        <i class="fas fa-paper-plane"></i>
                        <p>Absent Hadico<i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/spl_subcont/md_employee_subcont.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Master Employee Subcont</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/spl_subcont/md_overtime_subcont_trans.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p> Overtime Plan Hadico</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/spl_subcont/md_absen_subcont.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p> Absen Hadico</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/spl_subcont/md_overtime_subcont_lines2.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p> TEST</p>
                            </a>
                        </li>

                    </ul>
                </li>


                <li class="nav-item has-treeview">
                    <a href="" class="nav-link" style="color:yellow;">
                        <i class="fas fa-paper-plane"></i>
                        <p>ATQM<i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/training/committee/md_circle_list_group.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>QCC Management</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/training/committee/md_circle_list_theme.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>QCC Theme</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/training/committee/md_circle_activity_theme.php"
                                class="nav-link" style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>QCC Activity</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/training/committee/md_ss_request_form.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Request Suggestion System</p>
                            </a>
                        </li>
                    </ul>

                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/training/committee/md_ss_list.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>List Suggestion System</p>
                            </a>
                        </li>
                    </ul>

                </li>

                <li class="nav-item has-treeview">
                    <a href="" class="nav-link" style="color:yellow;">
                        <i class="fas fa-truck"></i>
                        <p>Sales<i class="right fas fa-angle-left"></i></p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/sales/pu/md_sales_pu.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Sales PU</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview">
                    <a href="" class="nav-link" style="color:yellow;">
                        <i class="fas fa-credit-card"></i>
                        <p>Finance<i class="right fas fa-angle-left"></i></p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/finance/md_finance_voucher.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Voucher</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/finance/md_finance_approval.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Voucher Approve</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview">
                    <a href="" class="nav-link" style="color:yellow;">
                        <i class="fas fa-credit-card"></i>
                        <p>Maintenance<i class="right fas fa-angle-left"></i></p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/maintenance/md_request_perbaikan_mtc.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Request Perbaikan</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/maintenance/md_display_perbaikan_mtc.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Visualisasi</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview">
                    <a href="" class="nav-link" style="color:yellow;">
                        <i class="fas fa-credit-card"></i>
                        <p>NEW Maintenance<i class="right fas fa-angle-left"></i></p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/maintenance_new/md_list_perbaikan_mtc_new.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Request Perbaikan New</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/maintenance_new/md_display_perbaikan_mtc.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Visualisasi New</p>
                            </a>
                        </li>
                    </ul>
                </li>


                <li class="nav-item has-treeview">
                    <a href="" class="nav-link" style="color:yellow;">
                        <i class="fas fa-credit-card"></i>
                        <p>Budget Master<i class="right fas fa-angle-left"></i></p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/finance/budget/md_budget_item_master.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Master Item</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/finance/budget/md_budget_movement_master.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Master Movement Type</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/finance/budget/md_budget_group_master.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Master Budget Group</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/finance/budget/md_budget_master.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Master Budget</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/finance/budget/md_budget_activity_master.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Master Budget Activity</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview">
                    <a href="" class="nav-link" style="color:yellow;">
                        <i class="fas fa-database"></i>
                        <p>PE<i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/pe/request-kaizen/md_kaizen_dashboard.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Kaizen Dashboard</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/pe/request-kaizen/md_kaizen_request_form.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Request Kaizen Project</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/pe/request-kaizen/md_kaizen_list.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Kaizen List Project</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview">
                            <a href="pages.php?p=module/pe/request-kaizen/md_kaizen_portal.php" class="nav-link"
                                style="color:#4dff88;">
                                <i class="fas fa-clone"></i>
                                <p>Kaizen List Portal</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <!-- End Main List SideBar -->
        </nav>
        <!-- End Main SideBar -->
    </div>
</aside>