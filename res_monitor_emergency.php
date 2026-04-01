<?php ob_start(); session_start(); 
    $session_id =    $_SESSION['session_ID'];
    $session_type =   $_SESSION['session_type'];
  $session_address =   $_SESSION['session_Address'];
	 $session_name=  $_SESSION['session_Name'];
     $session_status= $_SESSION['session_Status'];

     if($session_type != '2'){
        header("location:login.php?e=Restricted Area");  
     }
     if($session_status != 'Active'){
         header("location:login.php?e= Wait for your account to verify by the admin");  
      }
    ?>

<?php include ('header.php'); ?>
<body>
    <aside id="left-panel" class="left-panel">
        <nav class="navbar navbar-expand-sm navbar-default">

            <div class="navbar-header">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#main-menu" aria-controls="main-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fa fa-bars"></i>
                </button>
                <a class="navbar-brand" href="index2.php"><img src="images/MANDA-cares.png" alt="Logo"></a>
                <a class="navbar-brand hidden" href="./"><img src="images/MANDAcares.png" alt="Logo"></a>
            </div>
           
            <div id="main-menu" class="main-menu collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    <li class="active">
                        <a href="index2.php"> <i class="menu-icon fa fa-dashboard"></i>Dashboard </a>
                    </li>
                    <h3 class="menu-title">MandaCares</h3><!-- /.menu-title -->
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i>Emergency Response</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="fa fa-puzzle-piece"></i><a href="ER_newsfeed.php">News Feed</a></li>
                              <li><i class="fa fa-puzzle-piece"></i><a href="res_addEr.php">Post Emergency</a></li>
                               <li><i class="fa fa-puzzle-piece"></i><a href="res_monitor_emergency.php">Monitor Post</a></li>
                            
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i>Announcement</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="fa fa-puzzle-piece"></i><a href="announcement_News feed.php">News Feed</a></li>
                            
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i>Donation</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="fa fa-puzzle-piece"></i><a href="res_appointment.php">Appointment Donation</a></li>
                            <li><i class="fa fa-puzzle-piece"></i><a href="res_track_appointment.php">Track Appointment</a></li>
                            <li><i class="fa fa-puzzle-piece"></i><a href="res_track_donation.php">Track Donation</a></li>
                            <li><i class="fa fa-puzzle-piece"></i><a href="res_view_donation.php">View Public Donation Board</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i>Medical Mission</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="fa fa-puzzle-piece"></i><a href="res_medical_mission.php">Upcoming Medical Missions</a></li>
                              <li><i class="fa fa-puzzle-piece"></i><a href="res_medical_mission1.php">Ongoing Medical Missions</a></li>
                          
                          
                          
                        </ul>
                    </li>
                      <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i>Complain</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="fa fa-puzzle-piece"></i><a href="res_complain.php">Create Complain</a></li>
                            <li><i class="fa fa-puzzle-piece"></i><a href="res_complain_manage.php">Manage Complain</a></li>
                          
                          
                        </ul>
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

             <div class="col-sm-7">
    <a id="menuToggle" class="menutoggle pull-left"><i class="fa fa fa-tasks"></i></a>
    <div class="header-left">
<?php

$session_id = $_SESSION['session_ID'] ?? 0;

// ✅ Fetch unread notifications ONLY (global or personal)
$query = "
    SELECT n.*, 
           IF(r.is_read IS NULL, 0, r.is_read) AS is_read
    FROM tbl_notification n
    LEFT JOIN tbl_notification_read r 
        ON n.Notf_ID = r.Notf_ID 
       AND r.resident_id = '$session_id'
    WHERE (n.resident_id IS NULL OR n.resident_id = '$session_id')
      AND (r.is_read = 0 OR r.is_read IS NULL)
    ORDER BY n.Notf_ID DESC 
    LIMIT 10
";
$result = $connectDB->query($query);

// ✅ Count unread notifications for bell badge
$countQuery = "
    SELECT COUNT(*) AS unread_count
    FROM tbl_notification n
    LEFT JOIN tbl_notification_read r 
        ON n.Notf_ID = r.Notf_ID 
       AND r.resident_id = '$session_id'
    WHERE (n.resident_id IS NULL OR n.resident_id = '$session_id')
      AND (r.is_read = 0 OR r.is_read IS NULL)
";
$countRes = $connectDB->query($countQuery);
$unreadCount = $countRes->fetch_assoc()['unread_count'] ?? 0;

// ✅ Mark as read when clicked
if (isset($_GET['read_notf_id'])) {
    $notif_id = intval($_GET['read_notf_id']);

    // Check if read record exists
    $check = $connectDB->query("
        SELECT id FROM tbl_notification_read 
        WHERE Notf_ID = $notif_id AND resident_id = '$session_id'
    ");

    if ($check->num_rows > 0) {
        // Update record
        $connectDB->query("
            UPDATE tbl_notification_read 
            SET is_read = 1, read_date = NOW() 
            WHERE Notf_ID = $notif_id AND resident_id = '$session_id'
        ");
    } else {
        // Insert new record
        $connectDB->query("
            INSERT INTO tbl_notification_read (Notf_ID, resident_id, is_read, read_date)
            VALUES ($notif_id, '$session_id', 1, NOW())
        ");
    }

    // Redirect to clear GET param
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}
?>

<!-- 🔔 Notification Bell -->
<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle position-relative <?= $unreadCount > 0 ? 'pulse-animation' : '' ?>" 
       href="#" id="notifDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fa fa-bell"></i>
        <?php if ($unreadCount > 0): ?>
            <span class="badge badge-danger" id="notifCount"><?= $unreadCount ?></span>
        <?php endif; ?>
    </a>

    <!-- Dropdown Menu -->
    <div class="dropdown-menu dropdown-menu-right shadow-lg" aria-labelledby="notifDropdown"
         style="width:360px; border-radius:12px; overflow:hidden;">
        <h6 class="dropdown-header text-primary">
            <i class="fa fa-bell"></i> Notifications
        </h6>
        <div class="list-group list-group-flush">

            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <!-- Always unread in this version -->
                    <a href="?read_notf_id=<?= $row['Notf_ID'] ?>" 
                       class="list-group-item list-group-item-action d-flex align-items-start unread-item">
                        <img src="images/admin.png" class="rounded-circle mr-3" style="width:40px;height:40px;">
                        <div class="flex-fill">
                            <strong>ADMIN</strong>
                            <small class="text-muted float-right"><?= htmlspecialchars($row['Notf_Date']) ?></small>
                            <div><?= htmlspecialchars($row['Notf_Detail']) ?></div>
                        </div>
                    </a>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center text-muted p-3">No unread notifications</div>
            <?php endif; ?>

        </div>
    </div>
</li>

<!-- 🔊 Notification Sound -->
<audio id="notifSound" muted>
    <source src="audio/notif.mp3" type="audio/mpeg">
</audio>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const audio = document.getElementById("notifSound");

    // Unmute and preload
    audio.play().then(() => {
        audio.pause();
        audio.currentTime = 0;
        audio.muted = false;
    }).catch(err => console.warn("Autoplay blocked:", err));

    // Play sound if there are unread notifications
    <?php if ($unreadCount > 0): ?>
        setTimeout(() => {
            audio.currentTime = 0;
            audio.play().catch(err => console.warn("Play blocked:", err));
        }, 500);
    <?php endif; ?>

    // Poll every 5 seconds for new notifications
    function checkNotifications() {
        fetch('check_notification.php')
            .then(res => res.json())
            .then(data => {
                const newCount = parseInt(data.unread_count || 0);
                const badge = document.getElementById("notifCount");
                const bell = document.querySelector(".fa-bell");

                if (newCount > 0) {
                    if (badge) badge.textContent = newCount;
                    else {
                        const newBadge = document.createElement("span");
                        newBadge.className = "badge badge-danger";
                        newBadge.id = "notifCount";
                        newBadge.textContent = newCount;
                        bell.parentElement.appendChild(newBadge);
                    }

                    bell.classList.add("pulse-animation");
                    audio.currentTime = 0;
                    audio.play().catch(() => {});
                } else {
                    if (badge) badge.remove();
                    bell.classList.remove("pulse-animation");
                }
            })
            .catch(err => console.error("Notification check failed:", err));
    }

    setInterval(checkNotifications, 5000);
});
</script>

<!-- 🎨 CSS -->
<style>
#notifCount {
    position: absolute;
    top: -5px;
    right: -8px;
    font-size: 11px;
    padding: 4px 6px;
    border-radius: 50%;
    line-height: 1;
}
.unread-item {
    background-color: #f0edff !important;
    font-weight: 600;
}
.pulse-animation {
    animation: pulse 1s infinite;
    color: #dc3545 !important;
}
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.25); }
    100% { transform: scale(1); }
}
</style>

    </div>
</div>








                <div class="col-sm-5">
                    <div class="user-area dropdown float-right">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <img class="user-avatar rounded-circle" src="images/user.png" alt="User Avatar">
                        </a>

                        <div class="user-menu dropdown-menu">

                            <a class="nav-link" href="phone.php"><i class="fa fa-user"></i>Phone</a>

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
                        <h1>Resident Emergency Manager</h1>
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
// Fetch resident's emergencies
$sql = "
  SELECT Emergency_ID, Emergency_Location, Emergency_Type, Emergency_Description, 
         Date, Emergency_Status, Rejection_Reason, photo
  FROM tbl_res_emergency
  WHERE Resident_ID = ?
  ORDER BY Date DESC
";
$stmt = $connectDB->prepare($sql);
$stmt->bind_param("i", $session_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- ✅ Include DataTables CSS & JS -->
<link rel="stylesheet" 
      href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<div class="container my-5" style="background-color: white;">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>
      My Emergency Reports
    </h2>
  </div>

  <div class="table-responsive shadow-sm rounded-3 p-3 bg-#2b3042" style="color: black;">
    <table id="emergencyTable" class="table table-hover table-bordered align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Photo</th>
          <th>Location</th>
          <th>Type</th>
          <th>Description</th>
          <th>Date</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td>
            <?php if(!empty($row['photo'])): ?>
              <img src="<?php echo htmlspecialchars($row['photo']); ?>" 
                   alt="Emergency Photo" class="img-thumb"
                   style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px; cursor: pointer;"
                   data-bs-toggle="modal" data-bs-target="#photoModal" 
                   data-photo="<?php echo htmlspecialchars($row['photo']); ?>">
            <?php else: ?>
              <span class="text-muted">No Photo</span>
            <?php endif; ?>
          </td>
          <td><?php echo htmlspecialchars($row['Emergency_Location']); ?></td>
          <td><?php echo htmlspecialchars($row['Emergency_Type']); ?></td>
          <td style="max-width:250px;"><?php echo htmlspecialchars($row['Emergency_Description']); ?></td>
          <td>
            <?php
              $dateString = trim($row['Date']);
              $timestamp = strtotime($dateString);
              echo ($timestamp && $timestamp > 0)
                ? date("M d, Y h:i A", $timestamp)
                : htmlspecialchars($dateString);
            ?>
          </td>
          <td>
            <?php 
              $status = $row['Emergency_Status'];
              $emID = $row['Emergency_ID'];
              $badgeClasses = [
                  'Pending Verification' => 'bg-warning text-dark',
                  'Verified' => 'bg-success',
                  'Rejected' => 'bg-danger'
              ];
              $badgeClass = $badgeClasses[$status] ?? 'bg-secondary';
              echo '<span class="badge ' . $badgeClass . ' px-3 py-2" style="border-radius: 12px;">' .
                      htmlspecialchars($status == 'Pending Verification' ? 'Pending' : $status) .
                   '</span>';

              // Rejection reason
              if ($status == 'Rejected' && !empty($row['Rejection_Reason'])) {
                echo '<button class="btn btn-outline-info btn-sm ms-2 py-1 px-2" 
                            type="button" data-bs-toggle="collapse" 
                            data-bs-target="#reasonCollapse' . $emID . '" 
                            aria-expanded="false">
                        <i class="fa fa-info-circle"></i>
                      </button>';

                echo '<div class="collapse mt-2" id="reasonCollapse' . $emID . '">
                        <div class="p-2 mt-2 bg-dark border-start border-3 border-danger rounded small">
                          <i class="fa fa-exclamation-circle text-danger me-1"></i>
                          ' . htmlspecialchars($row['Rejection_Reason']) . '
                        </div>
                      </div>';
              }
            ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ✅ Initialize DataTables -->
<script>
$(document).ready(function() {
  $('#emergencyTable').DataTable({
    responsive: true,
    pageLength: 5,
    lengthMenu: [5, 10, 20, 50],
    language: {
      search: "Filter records:",
      lengthMenu: "Show _MENU_ entries per page",
      zeroRecords: "No matching emergencies found",
      info: "Showing _START_ to _END_ of _TOTAL_ reports",
      infoEmpty: "No reports available",
      infoFiltered: "(filtered from _MAX_ total)"
    },
    columnDefs: [
      { orderable: false, targets: 0 } // Disable sorting for the photo column
    ]
  });
});
</script>


<!-- Modal for photo preview -->
<div class="modal fade" id="photoModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content text-center">
      <div class="modal-header border-0">
        <h5 class="modal-title">Emergency Photo</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <img id="modalPhoto" src="" class="img-fluid rounded" alt="Emergency Image">
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const photoModal = document.getElementById('photoModal');
photoModal.addEventListener('show.bs.modal', event => {
  const button = event.relatedTarget;
  const photoSrc = button.getAttribute('data-photo');
  document.getElementById('modalPhoto').src = photoSrc;
});
</script>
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


.container {
  background: #2b3042;
  border-radius: 12px;
  padding: 25px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}
h2 {
  color: black;
  font-weight: 500;
  margin-bottom: 25px;
  text-align: center;
}
.table {
  color: black;
  border-color: #3a3f54;
}
.table th {
  background-color: #3a3f54;
  color: #fff;
  font-weight: 500;
}
.table td {
  vertical-align: middle;
  font-weight: 300;
}
.badge {
  padding: 8px 12px;
  border-radius: 20px;
  font-size: 0.9rem;
  font-weight: 500;
}
.badge-pending {
  background-color: #f1c40f;
  color: #1f2330;
}
.badge-verified {
  background-color: #27ae60;
  color: #fff;
}
.badge-rejected {
  background-color: #e74c3c;
  color: #fff;
}
.img-thumb {
  width: 70px;
  height: 70px;
  object-fit: cover;
  border-radius: 8px;
  cursor: pointer;
  transition: transform 0.2s ease-in-out;
}
.img-thumb:hover {
  transform: scale(1.05);
}
.modal-content {
  background-color: #2b3042;
  color: #e4e6eb;
  border-radius: 10px;
}
.badge-rejected {
  background-color: #dc3545;
  color: white;
}

.text-danger {
  color: #dc3545;
  font-weight: 500;
}



</style>
</body>
</html>