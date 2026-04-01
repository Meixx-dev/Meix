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
                        <h1>Emergency Donations News Feed</h1>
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
date_default_timezone_set('Asia/Manila');

// Fetch emergencies that have donations
$query = "
  SELECT e.Emergency_ID, e.Emergency_Location, e.Emergency_Type, e.Emergency_Description, e.Date, e.Emergency_Status
  FROM tbl_emergency e
  INNER JOIN tbl_emergency_donations d ON e.Emergency_ID = d.emergency_id
  GROUP BY e.Emergency_ID
  ORDER BY e.Date DESC
";
$result = $connectDB->query($query);
?>

<div class="container my-5">
  <div class="feed-header text-center mb-5">
    <h2 class="fw-bold text-gradient">MANDAcares Donation Summary</h2>
    <p class="text-muted mb-0">An overview of Donations With Transparency</p>
  </div>

  <?php if ($result->num_rows > 0): ?>
    <?php while ($emergency = $result->fetch_assoc()): ?>
      <?php
        // Format date
        $timestamp = strtotime($emergency['Date']);
        $formattedDate = $timestamp ? date("F j, Y", $timestamp) : htmlspecialchars($emergency['Date']);

        // Fetch donations for this emergency
        $donationQuery = "
          SELECT i.product_name, i.unit, SUM(d.quantity) AS total_quantity
          FROM tbl_emergency_donations d
          INNER JOIN tbl_inventory i ON d.product_id = i.id
          WHERE d.emergency_id = ?
          GROUP BY i.product_name, i.unit
          ORDER BY i.product_name ASC
        ";
        $stmt = $connectDB->prepare($donationQuery);
        $stmt->bind_param("i", $emergency['Emergency_ID']);
        $stmt->execute();
        $donations = $stmt->get_result();
      ?>

      <!-- Emergency Card -->
      <div class="donation-card shadow-sm mb-4">
        <div class="card-top px-4 py-3 d-flex justify-content-between align-items-center">
          <div>
            <h5 class="mb-1 fw-bold text-danger">
              🚨 Emergency #<?php echo $emergency['Emergency_ID']; ?> – 
              <?php echo htmlspecialchars($emergency['Emergency_Type']); ?>
            </h5>
            <small class="text-muted"><i class="fa fa-calendar"></i> <?php echo $formattedDate; ?></small>
          </div>
          <span class="badge px-3 py-2 fs-6 
            <?php echo ($emergency['Emergency_Status'] == 'Ongoing') ? 'bg-danger' : 'bg-success'; ?>">
            <?php echo htmlspecialchars($emergency['Emergency_Status']); ?>
          </span>
        </div>

        <div class="card-body px-4 pb-4">
          <p class="mb-2"><strong> Location:</strong> <?php echo htmlspecialchars($emergency['Emergency_Location']); ?></p>
          <p class="mb-3"><strong> Description:</strong> 
            <?php echo nl2br(htmlspecialchars($emergency['Emergency_Description'])); ?>
          </p>

          <h6 class="fw-semibold text-primary mb-3"> Donated Items</h6>
          <?php if ($donations->num_rows > 0): ?>
            <div class="table-responsive">
              <table class="table table-sm table-borderless align-middle donation-table">
                <thead>
                  <tr class="text-secondary small">
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Unit</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while ($row = $donations->fetch_assoc()): ?>
                    <tr>
                      <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                      <td><strong><?php echo htmlspecialchars($row['total_quantity']); ?></strong></td>
                      <td><?php echo htmlspecialchars($row['unit']); ?></td>
                    </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <p class="text-muted small">No donations recorded yet for this emergency.</p>
          <?php endif; ?>
        </div>
      </div>

    <?php endwhile; ?>
  <?php else: ?>
    <div class="alert alert-info text-center shadow-sm border-0">
      No emergency donations recorded yet.
    </div>
  <?php endif; ?>
</div>

            <!--/.col-->

    


                </div>
            </div><!-- .animated -->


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
        .feed-card {
            margin-bottom: 20px;
        }
        .feed-card .card-header {
            font-weight: bold;
        }
        .donation-list {
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .donation-list li {
            padding: 6px 0;
            border-bottom: 1px solid #eee;
        }
    </style>
  <style>
/* --- GENERAL CARD --- */
.donation-card {
  background: #fff; /* White card body */
  border-radius: 16px;
  overflow: hidden;
  transition: all 0.3s ease;
  border: 1px solid #000; /* Black border for contrast */
  position: relative;
}

.donation-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

/* --- CARD HEADER --- */
.card-top {
  background: #000; /* Black header */
  color: #fff; /* White text */
  padding: 1rem 1.5rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid #fff; /* subtle separation */
}

.card-top h5 {
  font-size: 1.1rem;
  font-weight: 700;
  margin-bottom: 0.25rem;
}

.card-top small {
  font-size: 0.875rem;
  color: #ccc; /* lighter gray for date */
}

.card-top .badge {
  background: #fff; /* White badge */
  color: #000;      /* Black text */
  font-weight: 600;
  font-size: 0.85rem;
  padding: 0.45rem 0.9rem;
  border-radius: 50px;
}

/* --- CARD BODY --- */
.card-body {
  padding: 1.5rem;
  color: #000; /* Black text for content */
}

.card-body p {
  margin-bottom: 0.75rem;
  font-size: 0.95rem;
  line-height: 1.5;
}

.card-body h6 {
  font-weight: 600;
  font-size: 1rem;
  margin-bottom: 1rem;
  color: #000; /* black heading */
}

/* --- TABLE STYLING --- */
.donation-table {
  width: 100%;
  border-collapse: collapse;
}

.donation-table th {
  border-bottom: 2px solid #000;
  font-weight: 600;
  color: #000;
  font-size: 0.875rem;
  text-align: left;
  padding-bottom: 0.5rem;
}

.donation-table td {
  padding: 0.75rem 0;
  font-size: 0.95rem;
  color: #000;
}

.donation-table tbody tr:hover {
  background-color: #f5f5f5; /* subtle hover */
}

/* --- RESPONSIVE --- */
@media (max-width: 768px) {
  .card-top {
    flex-direction: column;
    align-items: flex-start;
    gap: 0.5rem;
  }
  .donation-table th,
  .donation-table td {
    font-size: 0.9rem;
  }
}
</style>


</body>
</html>