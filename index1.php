<?php ob_start(); session_start(); 
    $session_id =    $_SESSION['session_ID'];
    $session_type =   $_SESSION['session_type'];
  $session_address =   $_SESSION['session_Address'];
	 $session_name=  $_SESSION['session_Name'];
     $session_status= $_SESSION['session_Status'];
	 
   // if($session_type != '1'){
   //    header("location:login.php?e=Restricted Area");  
   // }
   // if($session_status != 'Active'){
    //    header("location:login.php?e= Wait for your account to verify by the admin");  
    // }
    ?>

<?php include ('header.php'); ?>
<body>


<?php include ('sidebar.php'); ?>

    <!-- Right Panel -->

    <div id="right-panel" class="right-panel">

        <!-- Header-->
        <header id="header" class="header">

            <div class="header-menu">
<?php
// Check if there are pending emergency verifications on login (exclude rejected)
$sql = "SELECT COUNT(*) AS total 
        FROM tbl_res_emergency 
        WHERE Emergency_Status = 'Pending Verification'";
$result = $connectDB->query($sql);
$row = $result->fetch_assoc();
$emergencyPendingCount = (int)$row['total'];
?>

      <div class="col-sm-7">
  <a id="menuToggle" class="menutoggle pull-left"><i class="fa fa fa-tasks"></i></a>
  <div class="header-left">

    <!-- 🔔 Emergency Notifications -->
    <div class="dropdown for-notification">
      <button class="btn btn-secondary dropdown-toggle" type="button" id="notification" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fa fa-bell"></i>
        <span id="notifCount" class="count bg-danger" style="border-radius:50%; padding:2px 6px; font-size:11px;">
          <?php echo ($emergencyPendingCount > 0) ? $emergencyPendingCount : ''; ?>
        </span>
      </button>
      <div class="dropdown-menu" aria-labelledby="notification" id="notifDropdown">
        <p class="red">You have 
          <span id="notifTextCount"><?php echo $emergencyPendingCount; ?></span> 
          new notification(s)
        </p>
      </div>
    </div>
    <!-- 📩 Message dropdown placeholder -->
  </div>
</div>

<!-- 🔊 Notification sound -->
<audio id="notifSound" src="audio/alarm.mp3" preload="auto"></audio>


<!-- 🔊 Notification sound -->
<audio id="notifSound" src="audio/alarm.mp3" preload="auto"></audio>


                <div class="col-sm-5">
                    <div class="user-area dropdown float-right">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img class="user-avatar rounded-circle" src="images/admin.jpg" alt="User Avatar">
                        </a>

                        <div class="user-menu dropdown-menu">
                       

                            <a class="nav-link" href="index.php"><i class="fa fa-power-off"></i> Logout</a>
                        </div>
                    </div>
                </div>
            </div>

        </header><!-- /header -->
        <!-- Header-->

        <div class="breadcrumbs">
            <div class="col-sm-4">
                <div class="page-header float-left">
                    <div class="page-title">
                        <h1>Dashboard and Public Forum</h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="page-header float-right">
                    <div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li class="active">Welcome, <?php echo $session_name; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="content mt-3">

            <div class="col-sm-12">
            <?php
  $e = isset($_GET['e']) ? htmlspecialchars($_GET['e']) : '';
  if (!empty($e)):  // Only show the alert if there's a message
?>
<div id="alertBox" class="alert alert-success alert-dismissible fade show" role="alert">
    <span class="badge badge-pill badge-success">Success</span> <?php echo $e; ?>
    <button type="button" class="close" onclick="closeAlert()" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<?php endif; ?>
            </div>

<?php
// Pending complaints
$query = "SELECT COUNT(*) AS count1 FROM tbl_complaints WHERE status = 'Pending'";
$result = mysqli_query($connectDB, $query);
$row = mysqli_fetch_assoc($result);
$pendingComplaintsCount = $row['count1'];
?>
<?php
$query = "SELECT COUNT(id) AS count2 FROM tbl_donations ";
$result = mysqli_query($connectDB, $query);
$row = mysqli_fetch_assoc($result);

$count2 = $row['count2']; // ✅ this variable holds the count value
?>
<?php
$query = "SELECT COUNT(id) AS count2 FROM tbl_donations ";
$result = mysqli_query($connectDB, $query);
$row = mysqli_fetch_assoc($result);

$count2 = $row['count2']; // ✅ this variable holds the count value
?>
<?php
$query = "SELECT COUNT(id) AS count3 FROM appointments WHERE status='Pending'";
$result = mysqli_query($connectDB, $query);
$row = mysqli_fetch_assoc($result);

$count3 = $row['count3']; // ✅ this variable holds the count value
?>
<?php
$query = "SELECT COUNT(id) AS count4 FROM tbl_medical_mission WHERE mission_status='Ongoing'";
$result = mysqli_query($connectDB, $query);
$row = mysqli_fetch_assoc($result);

$count4 = $row['count4']; // ✅ this variable holds the count value
?>
<?php
// ================== RECENT ITEMS FOR DASHBOARD CARDS ==================
// Recent Residents (latest 3)
$recentResidents = [];
$res = $connectDB->query("SELECT firstname, middlename, lastname FROM tbl_users WHERE user_type = 2 ORDER BY created_at DESC LIMIT 3");
if ($res && $res->num_rows > 0) {
    while ($r = $res->fetch_assoc()) {
        $name = trim($r['firstname'] . ' ' . ($r['middlename'] ? $r['middlename'] . ' ' : '') . $r['lastname']);
        $recentResidents[] = $name;
    }
}

// Recent BHWs (latest 3)
$recentBhw = [];
$res = $connectDB->query("SELECT firstname, middlename, lastname FROM tbl_users WHERE user_type = 3 ORDER BY created_at DESC LIMIT 3");
if ($res && $res->num_rows > 0) {
    while ($r = $res->fetch_assoc()) {
        $name = trim($r['firstname'] . ' ' . ($r['middlename'] ? $r['middlename'] . ' ' : '') . $r['lastname']);
        $recentBhw[] = $name;
    }
}

// Recent Announcements (latest 2 titles)
$recentAnnouncements = [];
$res = $connectDB->query("SELECT title FROM tbl_announcement ORDER BY Announcement_ID DESC LIMIT 2");
if ($res && $res->num_rows > 0) {
    while ($r = $res->fetch_assoc()) {
        $recentAnnouncements[] = $r['title'];
    }
}

// Recent pending appointments (latest 2)
$recentAppointments = [];
$res = $connectDB->query("
    SELECT CONCAT(u.firstname,' ',u.lastname) AS fullname
    FROM appointments a
    JOIN tbl_users u ON a.res_id = u.id
    WHERE a.status = 'Pending'
    ORDER BY a.created_at DESC
    LIMIT 2
");
if ($res && $res->num_rows > 0) {
    while ($r = $res->fetch_assoc()) {
        $recentAppointments[] = $r['fullname'];
    }
}

// Recent donations (latest 2 resident names)
$recentDonations = [];
$res = $connectDB->query("
    SELECT DISTINCT resident_name 
    FROM tbl_donations 
    WHERE resident_name IS NOT NULL AND resident_name <> ''
    ORDER BY donation_datetime DESC
    LIMIT 2
");
if ($res && $res->num_rows > 0) {
    while ($r = $res->fetch_assoc()) {
        $recentDonations[] = $r['resident_name'];
    }
}

// Recent complaints (latest 2)
$recentComplaints = [];
$res = $connectDB->query("
    SELECT CONCAT(u.firstname,' ',u.lastname) AS fullname
    FROM tbl_complaints c
    JOIN tbl_users u ON c.resident_id = u.id
    ORDER BY c.complain_date DESC
    LIMIT 2
");
if ($res && $res->num_rows > 0) {
    while ($r = $res->fetch_assoc()) {
        $recentComplaints[] = $r['fullname'];
    }
}

// Recent medical missions (latest 2 descriptions)
$recentMissions = [];
$res = $connectDB->query("
    SELECT mission_description 
    FROM tbl_medical_mission 
    ORDER BY mission_date DESC, id DESC 
    LIMIT 2
");
if ($res && $res->num_rows > 0) {
    while ($r = $res->fetch_assoc()) {
        $recentMissions[] = $r['mission_description'];
    }
}

// Recent forum posts (latest 2)
$recentForumPosts = [];
$res = $connectDB->query("
    SELECT LEFT(content, 40) AS snippet 
    FROM tbl_post 
    ORDER BY created_at DESC 
    LIMIT 2
");
if ($res && $res->num_rows > 0) {
    while ($r = $res->fetch_assoc()) {
        $recentForumPosts[] = $r['snippet'];
    }
}
// ================== END RECENT ITEMS ==================

// ================== STATISTICS COUNTS ==================
// Count registered residents (user_type = 2)
$residentsCount = 0;
$res = $connectDB->query("SELECT COUNT(*) AS total FROM tbl_users WHERE user_type = 2");
if ($res && $res->num_rows > 0) {
    $residentsCount = (int)$res->fetch_assoc()['total'];
}

// Count BHW (user_type = 3)
$bhwCount = 0;
$res = $connectDB->query("SELECT COUNT(*) AS total FROM tbl_users WHERE user_type = 3");
if ($res && $res->num_rows > 0) {
    $bhwCount = (int)$res->fetch_assoc()['total'];
}

// Count active emergencies (Pending Verification, Verified, or Active status)
$activeEmergenciesCount = 0;
$res = $connectDB->query("SELECT COUNT(*) AS total FROM tbl_res_emergency WHERE Emergency_Status IN ('Pending Verification', 'Verified', 'Active')");
if ($res && $res->num_rows > 0) {
    $activeEmergenciesCount = (int)$res->fetch_assoc()['total'];
}

// Count unresolved complaints (status != 'Resolved')
$unresolvedComplaintsCount = 0;
$res = $connectDB->query("SELECT COUNT(*) AS total FROM tbl_complaints WHERE status != 'Resolved'");
if ($res && $res->num_rows > 0) {
    $unresolvedComplaintsCount = (int)$res->fetch_assoc()['total'];
}

// Count upcoming medical missions (mission_date >= today OR mission_status = 'Upcoming')
date_default_timezone_set('Asia/Manila');
$today = date('Y-m-d');
$upcomingMissionsCount = 0;
$res = $connectDB->query("SELECT COUNT(*) AS total FROM tbl_medical_mission WHERE (mission_date >= '$today' OR mission_status = 'Upcoming')");
if ($res && $res->num_rows > 0) {
    $upcomingMissionsCount = (int)$res->fetch_assoc()['total'];
}
// ================== END STATISTICS COUNTS ==================
?>

            <!--/.col-->

            <!-- ================= STATISTICS SECTION ================= -->
            <div class="row mb-3">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header text-white py-2" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <h6 class="mb-0"><i class="fa fa-bar-chart mr-2"></i>System Statistics</h6>
                        </div>
                        <div class="card-body p-2 p-md-3">
                            <div class="row text-center">
                                <!-- Registered Residents -->
                                <div class="col-6 col-md-4 col-lg-2 mb-2 mb-md-3">
                                    <div class="stat-box p-2 p-md-3 rounded" style="background: linear-gradient(135deg, #20a8d8 0%, #17a2b8 100%); color: white;">
                                        <div class="stat-icon mb-1 mb-md-2">
                                            <i class="fa fa-users stat-icon-size"></i>
                                        </div>
                                        <div class="stat-number mb-1 font-weight-bold"><?php echo $residentsCount; ?></div>
                                        <div class="stat-label">Residents</div>
                                    </div>
                                </div>

                                <!-- BHW -->
                                <div class="col-6 col-md-4 col-lg-2 mb-2 mb-md-3">
                                    <div class="stat-box p-2 p-md-3 rounded" style="background: linear-gradient(135deg, #4dbd74 0%, #28a745 100%); color: white;">
                                        <div class="stat-icon mb-1 mb-md-2">
                                            <i class="fa fa-user-md stat-icon-size"></i>
                                        </div>
                                        <div class="stat-number mb-1 font-weight-bold"><?php echo $bhwCount; ?></div>
                                        <div class="stat-label">BHW</div>
                                    </div>
                                </div>

                                <!-- Active Emergencies -->
                                <div class="col-6 col-md-4 col-lg-2 mb-2 mb-md-3">
                                    <div class="stat-box p-2 p-md-3 rounded" style="background: linear-gradient(135deg, #f0ad4e 0%, #ffc107 100%); color: white;">
                                        <div class="stat-icon mb-1 mb-md-2">
                                            <i class="fa fa-ambulance stat-icon-size"></i>
                                        </div>
                                        <div class="stat-number mb-1 font-weight-bold"><?php echo $activeEmergenciesCount; ?></div>
                                        <div class="stat-label">Emergencies</div>
                                    </div>
                                </div>

                                <!-- Unresolved Complaints -->
                                <div class="col-6 col-md-4 col-lg-2 mb-2 mb-md-3">
                                    <div class="stat-box p-2 p-md-3 rounded" style="background: linear-gradient(135deg, #c9302c 0%, #dc3545 100%); color: white;">
                                        <div class="stat-icon mb-1 mb-md-2">
                                            <i class="fa fa-exclamation-circle stat-icon-size"></i>
                                        </div>
                                        <div class="stat-number mb-1 font-weight-bold"><?php echo $unresolvedComplaintsCount; ?></div>
                                        <div class="stat-label">Complaints</div>
                                    </div>
                                </div>

                                <!-- Upcoming Medical Missions -->
                                <div class="col-6 col-md-4 col-lg-2 mb-2 mb-md-3">
                                    <div class="stat-box p-2 p-md-3 rounded" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                                        <div class="stat-icon mb-1 mb-md-2">
                                            <i class="fa fa-stethoscope stat-icon-size"></i>
                                        </div>
                                        <div class="stat-number mb-1 font-weight-bold"><?php echo $upcomingMissionsCount; ?></div>
                                        <div class="stat-label">Missions</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ================= END STATISTICS SECTION ================= -->

            <!-- ================= DASHBOARD CARDS (LINKED TO SIDEBAR FUNCTIONS) ================= -->
            <div class="row mb-4 mt-4">
                <!-- Resident -->
                <div class="col-sm-12 col-md-6 col-lg-6 mb-3">
                    <a href="admin_resinfo2.php" class="card bg-flat-color-1 h-100 dashboard-card" style="text-decoration:none;">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title"><i class="fa fa-users mr-2"></i>Resident</h5>
                                <p class="card-text text-light small mb-1">Manage resident information and accounts.</p>
                                <?php if (!empty($recentResidents)): ?>
                                    <p class="card-text text-light small mb-0">
                                        <strong>Recent:</strong>
                                        <?php echo htmlspecialchars(implode(', ', $recentResidents)); ?>
                                    </p>
                                <?php else: ?>
                                    <p class="card-text text-light small mb-0"><strong>Recent:</strong> No new residents yet.</p>
                                <?php endif; ?>
                            </div>
                            <span class="text-light small">Go to Resident &raquo;</span>
                        </div>
                    </a>
                </div>

                <!-- BHW -->
                <div class="col-sm-12 col-md-6 col-lg-6 mb-3">
                    <a href="admin_bhw.php" class="card bg-flat-color-2 h-100 dashboard-card" style="text-decoration:none;">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title"><i class="fa fa-user-md mr-2"></i>BHW</h5>
                                <p class="card-text text-light small mb-1">Register and manage barangay health workers.</p>
                                <?php if (!empty($recentBhw)): ?>
                                    <p class="card-text text-light small mb-0">
                                        <strong>Recent:</strong>
                                        <?php echo htmlspecialchars(implode(', ', $recentBhw)); ?>
                                    </p>
                                <?php else: ?>
                                    <p class="card-text text-light small mb-0"><strong>Recent:</strong> No new BHWs yet.</p>
                                <?php endif; ?>
                            </div>
                            <span class="text-light small">Go to BHW &raquo;</span>
                        </div>
                    </a>
                </div>

                <!-- Emergency Response -->
                <div class="col-sm-12 col-md-6 col-lg-6 mb-3">
                    <a href="ErInfo.php" class="card bg-flat-color-3 h-100 dashboard-card" style="text-decoration:none;">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title"><i class="fa fa-ambulance mr-2"></i>Emergency Response</h5>
                                <p class="card-text text-light small mb-1">Manage emergencies, postings, and verifications.</p>
                                <p class="card-text text-light small mb-0">
                                    <strong>Pending verifications:</strong> <?php echo (int)$emergencyPendingCount; ?>
                                </p>
                            </div>
                            <span class="text-light small">Open Emergency Response &raquo;</span>
                        </div>
                    </a>
                </div>

                <!-- Announcement -->
                <div class="col-sm-12 col-md-6 col-lg-6 mb-3">
                    <a href="Announcement.php" class="card bg-flat-color-4 h-100 dashboard-card" style="text-decoration:none;">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title"><i class="fa fa-bullhorn mr-2"></i>Announcement</h5>
                                <p class="card-text text-light small mb-1">Create and manage public announcements.</p>
                                <?php if (!empty($recentAnnouncements)): ?>
                                    <p class="card-text text-light small mb-0">
                                        <strong>Latest:</strong>
                                        <?php echo htmlspecialchars(implode(' | ', $recentAnnouncements)); ?>
                                    </p>
                                <?php else: ?>
                                    <p class="card-text text-light small mb-0"><strong>Latest:</strong> No announcements yet.</p>
                                <?php endif; ?>
                            </div>
                            <span class="text-light small">Go to Announcement &raquo;</span>
                        </div>
                    </a>
                </div>

                <!-- Appointment / Donation -->
                <div class="col-sm-12 col-md-6 col-lg-6 mb-3">
                    <a href="admin_appointments.php" class="card bg-flat-color-1 h-100 dashboard-card" style="text-decoration:none;">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title"><i class="fa fa-calendar-check-o mr-2"></i>Appointment / Donation</h5>
                                <p class="card-text text-light small mb-1">Manage appointments and resident donations.</p>
                                <?php if (!empty($recentAppointments)): ?>
                                    <p class="card-text text-light small mb-0">
                                        <strong>Recent pending:</strong>
                                        <?php echo htmlspecialchars(implode(', ', $recentAppointments)); ?>
                                    </p>
                                <?php else: ?>
                                    <p class="card-text text-light small mb-0"><strong>Recent pending:</strong> No pending appointments.</p>
                                <?php endif; ?>
                            </div>
                            <span class="text-light small">View Appointments &amp; Donations &raquo;</span>
                        </div>
                    </a>
                </div>

                <!-- Emergency Donation -->
                <div class="col-sm-12 col-md-6 col-lg-6 mb-3">
                    <a href="admin_donate_now.php" class="card bg-flat-color-2 h-100 dashboard-card" style="text-decoration:none;">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title"><i class="fa fa-heart mr-2"></i>Emergency Donation</h5>
                                <p class="card-text text-light small mb-1">Handle emergency donations and summaries.</p>
                                <?php if (!empty($recentDonations)): ?>
                                    <p class="card-text text-light small mb-0">
                                        <strong>Recent donors:</strong>
                                        <?php echo htmlspecialchars(implode(', ', $recentDonations)); ?>
                                    </p>
                                <?php else: ?>
                                    <p class="card-text text-light small mb-0"><strong>Recent donors:</strong> No recent donations.</p>
                                <?php endif; ?>
                            </div>
                            <span class="text-light small">Open Emergency Donation &raquo;</span>
                        </div>
                    </a>
                </div>

                <!-- Complain -->
                <div class="col-sm-12 col-md-6 col-lg-6 mb-3">
                    <a href="manage_complain.php" class="card bg-flat-color-3 h-100 dashboard-card" style="text-decoration:none;">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title"><i class="fa fa-exclamation-circle mr-2"></i>Complain</h5>
                                <p class="card-text text-light small mb-1">Review, track, and resolve resident complaints.</p>
                                <?php if (!empty($recentComplaints)): ?>
                                    <p class="card-text text-light small mb-0">
                                        <strong>Recent:</strong>
                                        <?php echo htmlspecialchars(implode(', ', $recentComplaints)); ?>
                                    </p>
                                <?php else: ?>
                                    <p class="card-text text-light small mb-0"><strong>Recent:</strong> No complaints recorded.</p>
                                <?php endif; ?>
                            </div>
                            <span class="text-light small">Go to Complaints &raquo;</span>
                        </div>
                    </a>
                </div>

                <!-- Medical Mission -->
                <div class="col-sm-12 col-md-6 col-lg-6 mb-3">
                    <a href="medical_mission_list.php" class="card bg-flat-color-4 h-100 dashboard-card" style="text-decoration:none;">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title"><i class="fa fa-stethoscope mr-2"></i>Medical Mission</h5>
                                <p class="card-text text-light small mb-1">Plan and monitor medical missions.</p>
                                <?php if (!empty($recentMissions)): ?>
                                    <p class="card-text text-light small mb-0">
                                        <strong>Upcoming/Recent:</strong>
                                        <?php echo htmlspecialchars(implode(' | ', $recentMissions)); ?>
                                    </p>
                                <?php else: ?>
                                    <p class="card-text text-light small mb-0"><strong>Upcoming/Recent:</strong> No missions scheduled.</p>
                                <?php endif; ?>
                            </div>
                            <span class="text-light small">Manage Medical Missions &raquo;</span>
                        </div>
                    </a>
                </div>

                <!-- Reports -->
                <div class="col-sm-12 col-md-6 col-lg-6 mb-3">
                    <a href="report_donation.php" class="card bg-flat-color-1 h-100 dashboard-card" style="text-decoration:none;">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title"><i class="fa fa-bar-chart mr-2"></i>Reports</h5>
                                <p class="card-text text-light small mb-1">View donation, emergency, and complaint reports.</p>
                                <p class="card-text text-light small mb-0">
                                    <strong>Tip:</strong> Use filters to export the latest summaries.
                                </p>
                            </div>
                            <span class="text-light small">Open Reports &raquo;</span>
                        </div>
                    </a>
                </div>

                <!-- Public Forum -->
                <div class="col-sm-12 col-md-6 col-lg-6 mb-3">
                    <a href="admin_addpost.php" class="card bg-flat-color-2 h-100 dashboard-card" style="text-decoration:none;">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title"><i class="fa fa-comments mr-2"></i>Public Forum</h5>
                                <p class="card-text text-light small mb-1">Open the community forum to view and create posts.</p>
                                <?php if (!empty($recentForumPosts)): ?>
                                    <p class="card-text text-light small mb-0">
                                        <strong>Latest posts:</strong>
                                        <?php echo htmlspecialchars(implode(' | ', $recentForumPosts)); ?>...
                                    </p>
                                <?php else: ?>
                                    <p class="card-text text-light small mb-0"><strong>Latest posts:</strong> No posts yet.</p>
                                <?php endif; ?>
                            </div>
                            <span class="text-light small">Go to Public Forum &raquo;</span>
                        </div>
                    </a>
                </div>
            </div>
            <!-- ================= END DASHBOARD CARDS ================= -->
        </div> <!-- .content -->
    </div><!-- /#right-panel -->

    <!-- Right Panel -->

    <script src="vendors/jquery/dist/jquery.min.js"></script>
    <script src="vendors/popper.js/dist/umd/popper.min.js"></script>
    <script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="assets/js/main.js"></script>


    <script src="vendors/chart.js/dist/Chart.bundle.min.js"></script>
    <script src="assets/js/dashboard.js"></script>
    <script src="assets/js/widgets.js"></script>
    <script src="vendors/jqvmap/dist/jquery.vmap.min.js"></script>
    <script src="vendors/jqvmap/examples/js/jquery.vmap.sampledata.js"></script>
    <script src="vendors/jqvmap/dist/maps/jquery.vmap.world.js"></script>
    <script>
        (function($) {
            "use strict";

            jQuery('#vmap').vectorMap({
                map: 'world_en',
                backgroundColor: null,
                color: '#ffffff',
                hoverOpacity: 0.7,
                selectedColor: '#1de9b6',
                enableZoom: true,
                showTooltip: true,
                values: sample_data,
                scaleColors: ['#1de9b6', '#03a9f5'],
                normalizeFunction: 'polynomial'
            });
        })(jQuery);
    </script>


<script>
  window.onload = function() {
    var alertBox = document.getElementById("alertBox");
    if (alertBox) {
      setTimeout(() => {
        alertBox.style.display = "none";
      }, 5000); // Auto hide after 5 seconds
    }
  };

  function closeAlert() {
    var alertBox = document.getElementById("alertBox");
    if (alertBox) {
      alertBox.style.display = "none";
    }
  }
</script>
<style>
     /* Container alignment */
  .col-12 {
    position: relative;
  }

  /* Modern gradient button */
  .btn-add-post {
    background: linear-gradient(135deg, #007bff, #4f9cff);
    border: none;
    color: #fff;
    font-weight: 600;
    font-size: 16px;
    padding: 10px 28px;
    border-radius: 50px;
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .btn-add-post i {
    font-size: 18px;
    transition: transform 0.3s ease;
  }

  /* Hover effects */
  .btn-add-post:hover {
    background: linear-gradient(135deg, #0062cc, #338fff);
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(0, 123, 255, 0.4);
  }

  .btn-add-post:hover i {
    transform: rotate(90deg);
  }

  /* Click animation */
  .btn-add-post:active {
    transform: scale(0.97);
    box-shadow: 0 2px 8px rgba(0, 123, 255, 0.3);
  }

  /* Responsive tweak */
  @media (max-width: 576px) {
    .btn-add-post {
      width: 100%;
      justify-content: center;
    }
  }
  #notifDropdown a.dropdown-item {
  padding: 10px 15px;
  border-bottom: 1px solid #eee;
}
#notifDropdown a.dropdown-item:last-child {
  border-bottom: none;
}
#notifDropdown p.red {
  font-weight: bold;
  margin: 0 0 5px;
}

/* ========== DASHBOARD CARD STYLING ========== */
.dashboard-card {
  background: #ffffff !important;
  color: #212529 !important;
  border-radius: 14px;
  border-width: 2px;
  border-style: solid;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
  padding: 18px 20px;
  display: block;
  position: relative;
  overflow: hidden;
  transition: transform 0.18s ease, box-shadow 0.18s ease;
}

.dashboard-card .card-title {
  font-size: 21px;
  font-weight: 650;
  display: flex;
  align-items: center;
  margin-bottom: 8px;
  color: #212529;
}

.dashboard-card .card-title i {
  font-size: 22px;
  margin-right: 10px;
}

.dashboard-card .card-text {
  line-height: 1.45;
  font-size: 15px;
  color: #212529;
}

.dashboard-card span.text-light.small,
.dashboard-card p.card-text.text-light,
.dashboard-card p.card-text.text-light.small,
.dashboard-card p.card-text.small {
  margin-top: 12px;
  font-size: 14px;
  color: #212529 !important;
  font-weight: 600;
}

.dashboard-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 22px rgba(0, 0, 0, 0.16);
}

/* Colored borders (keep theme colors, only outline the boxes) */
.dashboard-card.bg-flat-color-1 {
  border-color: #20a8d8;
}
.dashboard-card.bg-flat-color-2 {
  border-color: #4dbd74;
}
.dashboard-card.bg-flat-color-3 {
  border-color: #f0ad4e;
}
.dashboard-card.bg-flat-color-4 {
  border-color: #c9302c;
}

@media (max-width: 576px) {
  .dashboard-card {
    padding: 16px 16px;
    border-radius: 12px;
  }
  .dashboard-card .card-title {
    font-size: 18px;
  }
  .dashboard-card .card-text {
    font-size: 13px;
  }
}
/* ========== END DASHBOARD CARD STYLING ========== */

/* ========== STATISTICS SECTION STYLING ========== */
.stat-box {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  min-height: 90px;
}

.stat-box:hover {
  transform: translateY(-3px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.stat-icon {
  opacity: 0.9;
}

.stat-icon-size {
  font-size: 1.8rem;
}

.stat-number {
  font-weight: 700;
  text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
  font-size: 1.5rem;
}

.stat-label {
  font-weight: 500;
  opacity: 0.95;
  font-size: 0.75rem;
  line-height: 1.2;
}

/* Mobile optimizations */
@media (max-width: 768px) {
  .stat-box {
    min-height: 75px;
    padding: 10px 8px !important;
  }
  
  .stat-icon-size {
    font-size: 1.3rem !important;
  }
  
  .stat-number {
    font-size: 1.2rem !important;
    margin-bottom: 2px !important;
  }
  
  .stat-label {
    font-size: 0.65rem !important;
    line-height: 1.1;
  }
  
  .stat-icon {
    margin-bottom: 4px !important;
  }
}

@media (max-width: 576px) {
  .stat-box {
    min-height: 70px;
    padding: 8px 6px !important;
  }
  
  .stat-icon-size {
    font-size: 1.1rem !important;
  }
  
  .stat-number {
    font-size: 1rem !important;
  }
  
  .stat-label {
    font-size: 0.6rem !important;
  }
  
  .card-header h6 {
    font-size: 0.9rem;
  }
  
  .card-body {
    padding: 8px !important;
  }
}
/* ========== END STATISTICS SECTION STYLING ========== */

</style>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
let lastNotifCount = <?php echo $pendingCount; ?>;

// ✅ Auto-play sound after login if there are pending verifications
$(document).ready(function() {
  if (lastNotifCount > 0) {
    document.getElementById('notifSound').play().catch(() => {
      // Handle browsers that block autoplay
      console.warn("Autoplay blocked — user must interact first (click or scroll).");
    });
  }

  fetchNotifications();
  setInterval(fetchNotifications, 5000);
});

function fetchNotifications() {
  $.ajax({
    url: 'fetch_notifications.php',
    method: 'GET',
    dataType: 'json',
    success: function(data) {
      const notifCount = data.length;
      $('#notifCount').text(notifCount > 0 ? notifCount : '');
      $('#notifTextCount').text(notifCount);

      const dropdown = $('#notifDropdown');
      dropdown.empty();

      if (notifCount > 0) {
        dropdown.append('<p class="red">You have ' + notifCount + ' new notification(s)</p>');
        data.forEach(n => {
          dropdown.append(`
            <a class="dropdown-item media bg-flat-color-1" href="admin_res_emergency_list.php?id=${n.Emergency_ID}">
              <i class="fa fa-exclamation-circle"></i>
              <p><strong>${n.Emergency_Type}</strong> reported at ${n.Emergency_Location}<br>
              <small>${n.Date}</small></p>
            </a>
          `);
        });
      } else {
        dropdown.append('<p class="text-muted text-center mb-0">No new notifications</p>');
      }

      // 🔊 Play sound only when new notifications appear
      if (notifCount > lastNotifCount) {
        document.getElementById('notifSound').play();
      }

      lastNotifCount = notifCount;
    }
  });
}
</script>


</body>
</html>