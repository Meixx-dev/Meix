<?php ob_start(); session_start(); 
    $session_id =    $_SESSION['session_ID'];
    $session_type =   $_SESSION['session_type'];
  $session_address =   $_SESSION['session_Address'];
	 $session_name=  $_SESSION['session_Name'];
     $session_status= $_SESSION['session_Status'];
	 
    if($session_type != '1'){
       header("location:login.php?e=Restricted Area");  
    }
    if($session_status != 'Active'){
        header("location:login.php?e= Wait for your account to verify by the admin");  
     }
    ?>

<?php include ('header.php'); ?>
<body>
    <!-- Left Panel -->
    <aside id="left-panel" class="left-panel">
        <nav class="navbar navbar-expand-sm navbar-default">

            <div class="navbar-header">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#main-menu" aria-controls="main-menu" aria-expanded="false" aria-label="Toggle navigation">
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
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i>Residence</a>
                        <ul class="sub-menu children dropdown-menu">
                         <li><i class="fa fa-puzzle-piece"></i><a href="add_bhw.php">Add BHW / Information</a></li>
                            <li><i class="fa fa-puzzle-piece"></i><a href="admin_residence.php">Resident Information</a></li>                          
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i>Emergency Response</a>
                        <ul class="sub-menu children dropdown-menu">
                        <li><i class="fa fa-puzzle-piece"></i><a href="ErInfo.php">Emergency Management</a></li>
                            <li><i class="fa fa-puzzle-piece"></i><a href="EmergencyResponse.php">Post Emergency</a></li>
                               <li><i class="fa fa-puzzle-piece"></i><a href="admin_res_emergency_list.php">Emergency Verification</a></li>
                            
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i>Announcement</a>
                        <ul class="sub-menu children dropdown-menu">
                        <li><i class="fa fa-puzzle-piece"></i><a href="Announcement.php">Announcement Management</a></li>
                            <li><i class="fa fa-puzzle-piece"></i><a href="Add_Announcement.php">Post Announcement</a></li>
                                              
                            
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i>Appointment / Donation</a>
                        <ul class="sub-menu children dropdown-menu">                      
                          <li><i class="fa fa-puzzle-piece"></i><a href="admin_appointments.php">Manage Appointment</a></li>
                           <li><i class="fa fa-puzzle-piece"></i><a href="admin_view_appointment.php">Appointment / Donation</a></li>
                          <li><i class="fa fa-puzzle-piece"></i><a href="manage_donation.php">Manage Donation</a></li>
                           <li><i class="fa fa-puzzle-piece"></i><a href="admin_inventory.php">Track Donation Inventory</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i> Emergency Donation</a>
                        <ul class="sub-menu children dropdown-menu">                      
                           <li><i class="fa fa-puzzle-piece"></i><a href="admin_donate_now.php">Donate now</a></li>
                        <li><i class="fa fa-puzzle-piece"></i><a href="donation_summary.php">Donation Summary</a></li>
                            <li><i class="fa fa-puzzle-piece"></i><a href="view_all_donations.php">All donations</a></li>
                     
                        </ul>
                    </li>                 
            
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i>Complain</a>
                        <ul class="sub-menu children dropdown-menu">
                        <li><i class="fa fa-puzzle-piece"></i><a href="manage_complain.php">Manage Complain</a></li>
                           
                            
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i>Medical Mission</a>
                        <ul class="sub-menu children dropdown-menu">
                        <li><i class="fa fa-puzzle-piece"></i><a href="add_medical_mission.php">Manage Medical Mission</a></li>
                         <li><i class="fa fa-puzzle-piece"></i><a href="medical_mission_list.php">Medical Mission List</a></li>
                           
                            
                        </ul>
                    </li>
                        <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i>Reports</a>
                        <ul class="sub-menu children dropdown-menu">
                        <li><i class="fa fa-puzzle-piece"></i><a href="report_donation.php">Resident Donations </a></li>
                         <li><i class="fa fa-puzzle-piece"></i><a href="report_Edonation.php"> Emergency Donations </a></li>
                        <li><i class="fa fa-puzzle-piece"></i><a href="report_emergency.php">Emergency Report</a></li>
                         <li><i class="fa fa-puzzle-piece"></i><a href="report_complain.php">Complain Report</a></li>
                           <li><i class="fa fa-puzzle-piece"></i><a href="admin_resinfo.php">Resident Info</a></li>
                            
                        </ul>
                    </li>
                      </li>
                       
                </ul>
            </div><!-- /.navbar-collapse -->
        </nav>
    </aside><!-- /#left-panel -->

    <!-- Left Panel -->

    <!-- Right Panel -->

    <div id="right-panel" class="right-panel">

        <!-- Header-->
        <header id="header" class="header">

            <div class="header-menu">
<?php


// Check if there are pending verifications on login
$sql = "SELECT COUNT(*) AS total FROM tbl_res_emergency WHERE Emergency_Status = 'Pending Verification'";
$result = $connectDB->query($sql);
$row = $result->fetch_assoc();
$pendingCount = $row['total'];
?>

      <div class="col-sm-7">
  <a id="menuToggle" class="menutoggle pull-left"><i class="fa fa fa-tasks"></i></a>
  <div class="header-left">

    <!-- 🔔 Emergency Notifications -->
    <div class="dropdown for-notification">
      <button class="btn btn-secondary dropdown-toggle" type="button" id="notification" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fa fa-bell"></i>
        <span id="notifCount" class="count bg-danger" style="border-radius:50%; padding:2px 6px; font-size:11px;">
          <?php echo ($pendingCount > 0) ? $pendingCount : ''; ?>
        </span>
      </button>
      <div class="dropdown-menu" aria-labelledby="notification" id="notifDropdown">
        <p class="red">You have 
          <span id="notifTextCount"><?php echo $pendingCount; ?></span> 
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
                       

                            <a class="nav-link" href="login.php"><i class="fa fa-power-off"></i> Logout</a>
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
        if (!isset($_GET['head_id'])) {
    die("No head selected.");
}
$head_id = intval($_GET['head_id']);

// Get head details
$stmt = $connectDB->prepare("SELECT * FROM tbl_users WHERE id = ?");
$stmt->bind_param("i", $head_id);
$stmt->execute();
$head = $stmt->get_result()->fetch_assoc();
if (!$head) { die("Head not found."); }

// Build role list for checkboxes (distinct roles for this head)
$rolesRes = $connectDB->query("SELECT DISTINCT role_in_family AS role FROM tbl_family_members WHERE head_id = '$head_id' ORDER BY role_in_family");
$availableRoles = [];
while($r = $rolesRes->fetch_assoc()) $availableRoles[] = $r['role'];

// Handle filters from GET
$selectedRoles = isset($_GET['role']) && is_array($_GET['role']) ? array_map('trim', $_GET['role']) : [];
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : ''; // name_asc, name_desc, age_asc, age_desc, role_asc, role_desc

// Build SQL
$where = "WHERE head_id = ?";
$params = [$head_id];
$types = "i";

if (!empty($selectedRoles)) {
    // sanitize roles
    $in = implode(",", array_fill(0, count($selectedRoles), "?"));
    foreach ($selectedRoles as &$sr) { $sr = $sr; } // keep
    $where .= " AND role_in_family IN ($in)";
    $types .= str_repeat("s", count($selectedRoles));
    $params = array_merge($params, $selectedRoles);
}

if ($search !== '') {
    $where .= " AND (firstname LIKE ? OR middlename LIKE ? OR lastname LIKE ? OR role_in_family LIKE ? OR phone LIKE ? OR address LIKE ?)";
    $like = "%{$search}%";
    $types .= "ssssss";
    $params = array_merge($params, [$like,$like,$like,$like,$like,$like]);
}

// Sorting
$order = "ORDER BY lastname ASC";
switch($sort) {
    case 'name_asc': $order = "ORDER BY lastname ASC, firstname ASC"; break;
    case 'name_desc': $order = "ORDER BY lastname DESC, firstname DESC"; break;
    case 'age_asc': $order = "ORDER BY age + 0 ASC"; break;
    case 'age_desc': $order = "ORDER BY age + 0 DESC"; break;
    case 'role_asc': $order = "ORDER BY role_in_family ASC"; break;
    case 'role_desc': $order = "ORDER BY role_in_family DESC"; break;
}

// Prepare dynamic statement
$sql = "SELECT * FROM tbl_family_members $where $order";
$stmt = $connectDB->prepare($sql);
if ($stmt === false) { die("SQL prepare error: " . $connectDB->error); }

// bind params dynamically
if (!empty($params)) {
    $bind_names[] = $types;
    for ($i=0; $i<count($params); $i++) {
        $bind_name = 'bind' . $i;
        $$bind_name = $params[$i];
        $bind_names[] = &$$bind_name;
    }
    call_user_func_array([$stmt, 'bind_param'], $bind_names);
}
$stmt->execute();
$members = $stmt->get_result();

// photo paths (assumption)
$memberPhotoPath = "uploads/members/";
$headPhotoPath = "uploads/heads/";
?>

<div class="container py-4">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h4 class="mb-0">Head: <?= htmlspecialchars($head['lastname'] . ', ' . $head['firstname']) ?></h4>
      <div class="small text-muted"><?= htmlspecialchars($head['street']." ".$head['house_number']." ".$head['purok']) ?></div>
    </div>

    <div class="text-right">
      <a href="admin_resinfo.php" class="btn btn-outline-secondary btn-sm">← Back to Heads</a>
      <a href="export_excel.php?head_id=<?= $head_id ?>&<?= http_build_query($_GET) ?>" class="btn btn-success btn-sm">Export Excel</a>
      <a href="export_pdf.php?head_id=<?= $head_id ?>&<?= http_build_query($_GET) ?>" class="btn btn-primary btn-sm">Export PDF</a>
    </div>
  </div>

  <!-- Filters -->
  <form method="GET" class="mb-4" id="filters">
    <input type="hidden" name="head_id" value="<?= $head_id ?>">
    <div class="card p-3">
      <div class="form-row">
        <div class="col-md-6 mb-2">
          <input type="text" class="form-control" name="q" placeholder="Search name, role, phone, address..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-4 mb-2">
          <select name="sort" class="form-control">
            <option value="">Sort: Default</option>
            <option value="name_asc" <?= $sort=='name_asc'?'selected':'' ?>>Name A→Z</option>
            <option value="name_desc" <?= $sort=='name_desc'?'selected':'' ?>>Name Z→A</option>
            <option value="age_asc" <?= $sort=='age_asc'?'selected':'' ?>>Age ↑</option>
            <option value="age_desc" <?= $sort=='age_desc'?'selected':'' ?>>Age ↓</option>
            <option value="role_asc" <?= $sort=='role_asc'?'selected':'' ?>>Role A→Z</option>
            <option value="role_desc" <?= $sort=='role_desc'?'selected':'' ?>>Role Z→A</option>
          </select>
        </div>
        <div class="col-md-2 mb-2">
          <button class="btn btn-primary btn-block">Apply</button>
        </div>
      </div>

      <div class="mt-3">
        <strong>Filter by Role:</strong>
        <?php foreach($availableRoles as $r): ?>
          <?php $isChecked = in_array($r, $selectedRoles); ?>
          <label class="ml-2">
            <input type="checkbox" name="role[]" value="<?= htmlspecialchars($r) ?>" <?= $isChecked?'checked':'' ?>> <?= htmlspecialchars($r) ?>
          </label>
        <?php endforeach; ?>
      </div>
    </div>
  </form>

  <!-- Cards grid -->
  <div class="row mt-4">
    <?php if ($members->num_rows == 0): ?>
      <div class="col-12">
        <div class="alert alert-warning">No members found for this head with the current filters.</div>
      </div>
    <?php endif; ?>

    <?php while ($m = $members->fetch_assoc()): 
      $memFull = htmlspecialchars($m['firstname'].' '.$m['middlename'].' '.$m['lastname']);
      $photo =  (!empty($m['photo'])) ? $m['photo'] : 'images/admin.jpg';
    ?>
      <div class="col-md-4 mb-4">
        <div class="card member-card">
          <img src="<?= $photo ?>" alt="photo" class="member-photo">
          <div class="card-body">
            <h5 class="card-title mb-1"><?= $memFull ?></h5>
            <p class="mb-1"><span class="badge badge-info role-badge"><?= htmlspecialchars($m['role_in_family']) ?></span></p>
            <p class="mb-1 small text-muted"><?= htmlspecialchars($m['sex']) ?> · Age: <?= htmlspecialchars($m['age']) ?></p>
            <p class="mb-1 small text-muted">Birth: <?= htmlspecialchars($m['birth']) ?></p>
            <p class="mb-1 small text-muted">Phone: <?= htmlspecialchars($m['phone']) ?></p>
            <p class="mb-1 small text-muted"><?= htmlspecialchars(substr($m['address'],0,80)) ?><?= (strlen($m['address'])>80)?'...':'' ?></p>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

</div>
            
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>



</body>
</html>