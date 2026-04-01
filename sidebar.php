    <!-- Left Panel / Sidebar (keep same structure but fixed HTML) -->
    <aside id="left-panel" class="left-panel">
        <nav class="navbar navbar-expand-sm navbar-default">
            <div class="navbar-header">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#main-menu"
                    aria-controls="main-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fa fa-bars"></i>
                </button>
                <a class="navbar-brand" href="index1.php"><img src="images/MANDA-cares.png" alt="Logo"></a>
                <a class="navbar-brand hidden" href="index1.php"><img src="images/MANDAcares.png" alt="Logo"></a>
            </div>

            <div id="main-menu" class="main-menu collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    <li class="active">
                        <a href="index1.php"> <i class="menu-icon fa fa-dashboard"></i>Dashboard </a>
                    </li>

                    <h3 class="menu-title">MandaCares</h3><!-- /.menu-title -->

                    <li class="menu-item-has-children dropdown">
                        <a href="admin_residence.php" aria-haspopup="true" aria-expanded="false">
                            <i class="menu-icon fa fa-users"></i>Resident
                        </a>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="add_bhw.php" aria-haspopup="true" aria-expanded="false">
                            <i class="menu-icon fa fa-user-md"></i>BHW 
                        </a>
                    </li>

                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="menu-icon fa fa-ambulance"></i>Emergency Response
                        </a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="fa fa-ambulance"></i><a href="ErInfo.php">Emergency Management</a></li>
                            <li><i class="fa fa-ambulance"></i><a href="EmergencyResponse.php">Post Emergency</a></li>
                            <li><i class="fa fa-ambulance"></i><a href="admin_res_emergency_list.php">Emergency Verification</a></li>
                        </ul>
                    </li>

                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="menu-icon fa fa-bullhorn"></i>Announcement
                        </a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="fa fa-bullhorn"></i><a href="Announcement.php">Announcement Management</a></li>
                            <li><i class="fa fa-bullhorn"></i><a href="Add_Announcement.php">Post Announcement</a></li>
                        </ul>
                    </li>

                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="menu-icon fa fa-calendar-check-o"></i>Appointment & Donation
                        </a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="fa fa-calendar-check-o"></i><a href="admin_appointments.php">Manage Appointment</a></li>
                            <li><i class="fa fa-calendar-check-o"></i><a href="admin_view_appointment.php">Appointment / Donation</a></li>
                            <li><i class="fa fa-heart"></i><a href="manage_donation.php">Manage Donation</a></li>
                            <li><i class="fa fa-heart"></i><a href="admin_inventory.php">Track Donation Inventory</a></li>
                            <li><i class="fa fa-heart"></i><a href="admin_donate_now.php">Emergency Donate Now</a></li>
                            <li><i class="fa fa-heart"></i><a href="donation_summary.php">Donation Summary</a></li>
                            <li><i class="fa fa-heart"></i><a href="view_all_donations.php">All Donations</a></li>
                        </ul>
                    </li>

                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="menu-icon fa fa-exclamation-circle"></i>Complaint
                        </a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="fa fa-exclamation-circle"></i><a href="manage_complain.php">Manage Complaint</a></li>
                        </ul>
                    </li>

                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="menu-icon fa fa-stethoscope"></i>Medical Mission
                        </a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="fa fa-stethoscope"></i><a href="add_medical_mission.php">Manage Medical Mission</a></li>
                            <li><i class="fa fa-stethoscope"></i><a href="medical_mission_list.php">Medical Mission List</a></li>
                        </ul>
                    </li>

                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="menu-icon fa fa-bar-chart"></i>Reports
                        </a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="fa fa-bar-chart"></i><a href="report_donation.php">Resident Donations</a></li>
                            <li><i class="fa fa-bar-chart"></i><a href="report_Edonation.php">Emergency Donations</a></li>
                            <li><i class="fa fa-bar-chart"></i><a href="report_emergency.php">Emergency Report</a></li>
                            <li><i class="fa fa-bar-chart"></i><a href="report_complain.php">Complaint Report</a></li>
                            <li><i class="fa fa-bar-chart"></i><a href="admin_resinfo2.php">Resident Info</a></li>
                            <li><i class="fa fa-bar-chart"></i><a href="admin_bhw.php">BHW Info</a></li>
                        </ul>
                    </li>

                </ul>
            </div><!-- /.navbar-collapse -->
        </nav>
    </aside><!-- /#left-panel -->