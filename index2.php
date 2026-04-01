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
    <!-- Left Panel -->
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


    <!-- 📩 Other Dropdown (messages) -->
  
    </div>
</div>





                <div class="col-sm-5">
                    <div class="user-area dropdown float-right">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <img class="user-avatar rounded-circle" src="images/user.png" alt="User Avatar">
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
                        <h1>News Feed</h1>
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


<?php
// IMPORTANT: Ensure your 'connect.php' file is included BEFORE this block
// and that it successfully defines the $connectDB mysqli object and the $session_id variable.
// include("connect.php");

date_default_timezone_set('Asia/Manila');

// -----------------------------------------------------------
// 🌟 MODIFICATION 1: Set the default filter to 'announcement'
// -----------------------------------------------------------
$current_filter_param = isset($_GET['filter']) ? $_GET['filter'] : 'announcement'; // <-- Changed default to 'announcement'

// The $redirect_query will be empty, '?filter=post', or '&filter=post'
$redirect_query_prefix = '?';
if (isset($_GET['e'])) {
    // If we already have the 'e' error/success param, use '&' for the filter
    $redirect_query_prefix = '&';
} else {
    // If no 'e' param, the filter needs to start the query with '?'
    $redirect_query_prefix = '?';
}
// Note: $redirect_filter_query is now calculated to always include the filter, even the default one
$redirect_filter_query = !empty($current_filter_param) ? $redirect_query_prefix . 'filter=' . urlencode($current_filter_param) : '';

?>

<div class="container-fluid content-wrapper">
    <div class="content mt-3">

        <div class="row action-bar align-items-center">
            <div class="col-sm-6 mb-2 mb-sm-0">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addPostModal">
                    <i class="fa fa-plus mr-2"></i> POST
            </div>
            <div class="col-sm-6 text-sm-right">
               <div class="dropdown">
    <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="filterDropdownButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        Announcements
    </button>
    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="filterDropdownButton">
        <a class="dropdown-item" href="#" data-filter="announcement" onclick="event.stopPropagation(); filterUpdates('announcement', this, '📢 Announcements')">📢 Announcements</a>
        


        <a class="dropdown-item" href="#" data-filter="post" onclick="event.stopPropagation(); filterUpdates('post', this, '👥 Public Forum Posts')">👥 Public Forum Posts</a>
        <a class="dropdown-item" href="#" data-filter="emergency" onclick="event.stopPropagation(); filterUpdates('emergency', this, '🚨 Emergency')">🚨 Emergency</a>
        <a class="dropdown-item" href="#" data-filter="medical" onclick="event.stopPropagation(); filterUpdates('medical', this, '⚕️ Medical Mission')">⚕️ Medical Mission</a>
    </div>
</div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <?php
                $e = isset($_GET['e']) ? htmlspecialchars($_GET['e']) : '';
                if (!empty($e)):
                ?>
                <div id="alertBox" class="alert alert-success alert-dismissible fade show" role="alert">
                    <span class="badge badge-pill badge-success">Success</span> <?php echo $e; ?>
                    <button type="button" class="close" onclick="closeAlert()" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <?php
        // --- PHP DATA PROCESSING BLOCK ---

        // --- Initial Variable Setup ---
        if (!isset($connectDB)) {
            $updates = [];
            $connectDB = null;
            $session_id = 1;
        }

        if (isset($connectDB)) {

            // --- 1. HANDLE NEW POST (INSERT DATA) ---
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_post'])) {
                $content = trim($_POST['content']);
                $type = trim($_POST['type']);
                $user_id = $session_id;
                $formatted_date = date("F j, Y \a\\t g:i A");

                $success_message = "Update added successfully";

                if ($type == 'announcement') {
                    $title = trim($_POST['title']);
                    $stmt = $connectDB->prepare("INSERT INTO tbl_announcement (title, Announcement, Date) VALUES (?, ?, ?)");
                    $stmt->bind_param("sss", $title, $content, $formatted_date);
                    if (!$stmt->execute()) { $success_message = "Announcement insert error: " . $stmt->error; }
                    $stmt->close();

                } elseif ($type == 'emergency') {
                    $location = trim($_POST['location']);
                    $emergency_type = trim($_POST['emergency_type']);
                    $status = trim($_POST['status']);
                    $photo = isset($_POST['photo']) ? trim($_POST['photo']) : '';

                    $stmt = $connectDB->prepare("INSERT INTO tbl_emergency (Emergency_Type, Emergency_Location, Emergency_Description, Date, Emergency_Status, photo) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("ssssss", $emergency_type, $location, $content, $formatted_date, $status, $photo);
                    if (!$stmt->execute()) { $success_message = "Emergency insert error: " . $stmt->error; }
                    $stmt->close();

                } elseif ($type == 'medical') {
                    $mission_date = trim($_POST['mission_date']);
                    $status = trim($_POST['status']);

                    $stmt = $connectDB->prepare("INSERT INTO tbl_medical_mission (mission_description, mission_date, mission_status) VALUES (?, ?, ?)");
                    $stmt->bind_param("sss", $content, $mission_date, $status);
                    if (!$stmt->execute()) { $success_message = "Medical insert error: " . $stmt->error; }
                    $stmt->close();

                } else {
                    // Default 'post'
                    $type_post = 'post';
                    $stmt = $connectDB->prepare("INSERT INTO tbl_post (user_id, content, created_at) VALUES (?, ?, NOW())");
                    $stmt->bind_param("is", $user_id, $content);

                    if (!$stmt->execute()) { $success_message = "Post insert error: " . $stmt->error; }
                    $stmt->close();
                }

                // 🌟 FIX APPLIED: Ensure the redirect filter query is correctly generated here
                $new_redirect_filter_query = !empty($current_filter_param) ? '&filter=' . urlencode($current_filter_param) : '';
                header("location: index2.php?e=" . urlencode($success_message) . $new_redirect_filter_query);
                exit;
            }

            // --- 2. HANDLE LIKE TOGGLE ---
            if (isset($_GET['like_post']) && isset($connectDB)) {
                $post_id = (int)$_GET['like_post'];

                $check_like = mysqli_query($connectDB, "SELECT * FROM tbl_likes WHERE post_id='{$post_id}' AND user_id='{$session_id}'");
                if (mysqli_num_rows($check_like) == 0) {
                    mysqli_query($connectDB, "INSERT INTO tbl_likes (post_id, user_id) VALUES ('{$post_id}', '{$session_id}')");
                } else {
                    mysqli_query($connectDB, "DELETE FROM tbl_likes WHERE post_id='{$post_id}' AND user_id='{$session_id}'");
                }

                // 🌟 FIX 2 APPLIED: Use current filter for redirect
                $redirect_url = "index2.php";
                if (!empty($current_filter_param)) {
                    // Since this is the first (or only) parameter, use '?'
                    $redirect_url .= "?filter=" . urlencode($current_filter_param);
                }
                header("Location: " . $redirect_url);
                exit;
            }

            // --- 3. HANDLE NEW COMMENT ---
            if (isset($_POST['new_comment']) && isset($connectDB)) {
                $post_id = (int)$_POST['post_id'];
                $comment_text = trim($_POST['comment']);

                if ($comment_text !== '') {
                    $stmt = $connectDB->prepare("INSERT INTO tbl_comment (post_id, user_id, comment, created_at) VALUES (?, ?, ?, NOW())");
                    $stmt->bind_param("iis", $post_id, $session_id, $comment_text);
                    $stmt->execute();
                    $stmt->close();
                }

                // 🌟 FIX 2 APPLIED: Use current filter for redirect
                $redirect_url = "index2.php";
                if (!empty($current_filter_param)) {
                    // Since this is the first (or only) parameter, use '?'
                    $redirect_url .= "?filter=" . urlencode($current_filter_param);
                }
                header("Location: " . $redirect_url);
                exit;
            }

            // --- 4. HANDLE DELETE POST ---
            if (isset($_POST['delete_post']) && isset($connectDB)) {
                $delete_id = (int)$_POST['delete_post_id'];
                $success_message = "Post deleted successfully!";

                $check_owner = mysqli_query($connectDB, "SELECT * FROM tbl_post WHERE post_id='{$delete_id}' AND user_id='{$session_id}'");
                if (mysqli_num_rows($check_owner) > 0) {

                    mysqli_query($connectDB, "DELETE FROM tbl_comment WHERE post_id = $delete_id");
                    mysqli_query($connectDB, "DELETE FROM tbl_likes WHERE post_id = $delete_id");
                    mysqli_query($connectDB, "DELETE FROM tbl_post WHERE post_id = $delete_id");

                } else {
                    $success_message = "You can only delete your own post.";
                }

                // 🌟 FIX APPLIED: Ensure the redirect filter query is correctly generated here
                $new_redirect_filter_query = !empty($current_filter_param) ? '&filter=' . urlencode($current_filter_param) : '';
                header("Location: index2.php?e=" . urlencode($success_message) . $new_redirect_filter_query);
                exit;
            }


            // --- 5. DATA COLLECTION AND SORTING BY ID (NEWEST FIRST) ---
            $updates = [];

            // Fetch data from all tables, mapping the primary key to 'sort_id'
            $posts = mysqli_query($connectDB, "SELECT p.*, u.firstname, u.lastname, 'post' as update_type, p.created_at as sort_date, p.post_id as sort_id FROM tbl_post p JOIN tbl_users u ON p.user_id=u.id");
            while ($row = mysqli_fetch_assoc($posts)) { $updates[] = $row; }

            // Corrected keys: Announcement_ID, Emergency_ID, id
            $announcements = mysqli_query($connectDB, "SELECT *, 'announcement' as update_type, Date as sort_date, Announcement_ID as sort_id FROM tbl_announcement");
            while ($row = mysqli_fetch_assoc($announcements)) { $updates[] = $row; }

            $emergencies = mysqli_query($connectDB, "SELECT *, 'emergency' as update_type, Date as sort_date, Emergency_ID as sort_id FROM tbl_emergency");
            while ($row = mysqli_fetch_assoc($emergencies)) { $updates[] = $row; }

            $missions = mysqli_query($connectDB, "SELECT *, 'medical' as update_type, mission_date as sort_date, id as sort_id FROM tbl_medical_mission");
            while ($row = mysqli_fetch_assoc($missions)) { $updates[] = $row; }

            // Sort by ID descending (latest/highest ID first)
            usort($updates, function($a, $b) {
                $a_id = (int)$a['sort_id'];
                $b_id = (int)$b['sort_id'];

                return $b_id - $a_id;
            });
        }
        ?>

        <div class="modal fade" id="addPostModal" tabindex="-1" role="dialog" aria-labelledby="addPostModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="addPostModalLabel"><i class="fa fa-users mr-2"></i> Create Public Forum Post</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form method="POST">
                            <input type="hidden" name="type" value="post">

                            <div class="form-group">
                                <input type="text" id="type_display" class="form-control" value="Public Forum Post" readonly>
                            </div>

                            <div class="form-group">
                                <label for="content">What's on your mind? (Content / Description)</label>
                                <textarea name="content" class="form-control" rows="4" placeholder="Share your thoughts, ask a question, or post a notice for the community." required></textarea>
                            </div>

                            <div class="text-right mt-3">
                                <button type="submit" name="new_post" class="btn btn-primary">Publish Post</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php foreach ($updates as $update): ?>
        <div class="card mb-3 update-card type-<?= htmlspecialchars($update['update_type']); ?>">
            <div class="card-body">
                <?php if ($update['update_type'] == 'post'):
                    $post_id = (int)($update['post_id'] ?? 0);
                    $likes = isset($connectDB) ? mysqli_num_rows(mysqli_query($connectDB, "SELECT * FROM tbl_likes WHERE post_id='{$post_id}'")) : 0;
                    $comments_query = isset($connectDB) ? mysqli_query($connectDB, "SELECT c.*, u.firstname, u.lastname FROM tbl_comment c JOIN tbl_users u ON c.user_id=u.id WHERE c.post_id='{$post_id}' ORDER BY c.comment_id ASC") : null;
                    $comment_count = is_object($comments_query) ? mysqli_num_rows($comments_query) : 0;
                    ?>

                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <span class="author-name"><?= htmlspecialchars($update['firstname'] ?? '') . ' ' . htmlspecialchars($update['lastname'] ?? '') ?></span>
                            <span class="badge badge-primary badge-pill">Public Post</span>
                            <small class="update-timestamp ml-2"><?= date("F j, Y \a\\t g:i A", strtotime($update['created_at'] ?? '')) ?></small>
                        </div>
                        <?php if ($session_id == ($update['user_id'] ?? 0)): ?>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="postOptions-<?= $post_id ?>" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-ellipsis-v"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="postOptions-<?= $post_id ?>">
                                <form method="POST" action="" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                    <input type="hidden" name="delete_post_id" value="<?= $post_id ?>">
                                    <button type="submit" name="delete_post" class="dropdown-item text-danger"><i class="fa fa-trash"></i> Delete Post</button>
                                </form>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <p class="card-text"><?= nl2br(htmlspecialchars($update['content'] ?? '')) ?></p>
                    <hr class="my-2">
                    <div class="mb-2">
<a href="index2.php?like_post=<?= $post_id ?>&filter=<?= urlencode($current_filter_param) ?>" class="btn btn-link">
    <i class="fa fa-thumbs-up"></i> Like (<?= $likes ?>)
</a>
                        <button class="btn btn-link" onclick="toggleComments('comments-<?= $post_id ?>')">
                            <i class="fa fa-comment"></i> Comments (<?= $comment_count ?>)
                        </button>
                    </div>

                    <div id="comments-<?= $post_id ?>" style="display:none;" class="p-3 comment-section">
                        <?php if ($comment_count > 0): ?>
                            <?php while ($c = mysqli_fetch_assoc($comments_query)): ?>
                                <div class="mb-2 border-bottom pb-2">
                                    <span class="author-name"><?= htmlspecialchars($c['firstname'] ?? '') .' '. htmlspecialchars($c['lastname'] ?? '') ?>:</span>
                                    <?= htmlspecialchars($c['comment'] ?? '') ?>
                                    <br>
                                    <small class="update-timestamp"><?= date("M j, g:i A", strtotime($c['created_at'] ?? '')) ?></small>
                                </div>
                            <?php endwhile; ?>
                        <?php endif; ?>

                        <form method="POST" class="mt-3">
                            <input type="hidden" name="post_id" value="<?= $post_id ?>">
                            <input type="hidden" name="current_filter" value="<?= htmlspecialchars($current_filter_param) ?>"> 
                            <div class="input-group">
                                <input type="text" name="comment" class="form-control form-control-sm" placeholder="Write a comment..." required>
                                <div class="input-group-append">
                                    <button type="submit" name="new_comment" class="btn btn-sm btn-primary">Send</button>
                                </div>
                            </div>
                        </form>
                    </div>

                <?php elseif ($update['update_type'] == 'announcement'): ?>
<h5 class="text-primary mb-1">
    <i class="fa fa-bullhorn mr-2"></i> <?= htmlspecialchars($update['title'] ?? 'Official Announcement') ?>
</h5>
                    <p class="card-text mt-3"><?= nl2br(htmlspecialchars($update['Announcement'] ?? '')) ?></p>
                    <small class="update-timestamp d-block border-top pt-2 mt-2">Published: <?= htmlspecialchars($update['Date'] ?? '') ?></small>

                <?php elseif ($update['update_type'] == 'emergency'): ?>
                    <h5 class="text-danger mb-1">
                        <i class="fa fa-exclamation-triangle mr-2"></i> <?= htmlspecialchars($update['Emergency_Type'] ?? 'Emergency Alert') ?>
                    </h5>
                    <p class="text-danger font-weight-bold mb-1"><i class="fa fa-map-marker-alt"></i> Location: <?= htmlspecialchars($update['Emergency_Location'] ?? 'N/A') ?></p>

                    <?php if (!empty($update['photo'] ?? '')): ?>
                        <img src="<?= htmlspecialchars($update['photo']) ?>" alt="Emergency Photo" class="img-fluid rounded mb-2">
                    <?php endif; ?>

                    <p class="card-text"><?= nl2br(htmlspecialchars($update['Emergency_Description'] ?? '')) ?></p>

                    <?php
                        $status = $update['Emergency_Status'] ?? '';
                        $status_class = $status == 'Ongoing' ? 'badge-danger' : 'badge-success';
                    ?>
                    <span class="badge <?= $status_class ?> p-2">Status: <?= htmlspecialchars($status) ?></span>
                    <small class="update-timestamp d-block mt-2">Reported: <?= htmlspecialchars($update['Date'] ?? '') ?></small>

                <?php elseif ($update['update_type'] == 'medical'): ?>
                    <h5 class="text-success mb-1">
                        <i class="fa fa-heartbeat mr-2"></i> Medical Mission
                    </h5>
                    <p class="text-info font-weight-bold mb-1"><i class="fa fa-calendar-alt"></i> Date: <?= date("F j, Y", strtotime($update['mission_date'] ?? '')) ?></p>
                    <p class="card-text mt-3"><?= nl2br(htmlspecialchars($update['mission_description'] ?? '')) ?></p>

                    <?php
                        $status = $update['mission_status'] ?? '';
                        $status_class = '';
                        if ($status == 'Completed') $status_class = 'badge-success';
                        elseif ($status == 'Ongoing') $status_class = 'badge-warning text-dark';
                        else $status_class = 'badge-secondary';
                    ?>
                    <span class="badge <?= $status_class ?> p-2">Mission Status: <?= htmlspecialchars($status) ?></span>

                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>

        <script>
        function toggleComments(id) {
            var el = document.getElementById(id);
            if (el.style.display === "none") {
                el.style.display = "block";
            } else {
                el.style.display = "none";
            }
        }

        function toggleFields() {
            // Function for modal fields (kept for compatibility)
        }

        function closeAlert() {
            var alertBox = document.getElementById("alertBox");
            if (alertBox) {
                alertBox.classList.remove('show');
                alertBox.classList.add('fade');
                setTimeout(function() {
                    alertBox.remove();
                }, 150);
            }
        }

        // MODIFIED FILTER FUNCTION for Dropdown
        function filterUpdates(type, element, displayName) {
            var cards = document.getElementsByClassName('update-card');
            var dropdownButton = document.getElementById('filterDropdownButton');
            
            // 1. Show/Hide Cards
            for (var i = 0; i < cards.length; i++) {
                // If type is 'all' (though removed from dropdown, keep logic safe) OR matches the class
                if (type === 'all' || cards[i].classList.contains('type-' + type)) {
                    cards[i].style.display = 'block';
                } else {
                    cards[i].style.display = 'none';
                }
            }

            // 2. Manage Active Item State
            var dropdownItems = document.querySelectorAll('.dropdown-menu .dropdown-item');
            dropdownItems.forEach(item => item.classList.remove('active-filter'));
            
            if(element) {
                element.classList.add('active-filter');
            }

            // 3. Update Dropdown Button Text
            dropdownButton.innerHTML = displayName + ' <span class="caret"></span>';
            
            // 4. Update the URL to store the filter state
            if (history.pushState) {
                const url = new URL(window.location);
                // 🌟 MODIFICATION 1: We only remove the filter if it's the 'announcement' default
                if (type === 'announcement') {
                    url.searchParams.delete('filter');
                    // We remove the filter from the URL when it's the default 'announcement' view,
                    // so the URL looks cleaner. The PHP code handles setting the default back to 'announcement'.
                } else if (type === 'all') { // If somehow 'all' is still triggered
                    url.searchParams.delete('filter');
                } else {
                    url.searchParams.set('filter', type);
                }
                history.pushState(null, '', url.toString());
            }
        };

        // Initialize the filter and Modal fields on page load
        document.addEventListener('DOMContentLoaded', function() {
            // 🌟 MODIFICATION 1: Default is now 'announcement' if filter is not set
            const urlParams = new URLSearchParams(window.location.search);
            const filterType = urlParams.get('filter') || 'announcement'; // Default to 'announcement'

            // Find the corresponding filter element
            const filterElement = document.querySelector(`.dropdown-item[data-filter="${filterType}"]`);
            
            // Get the display name from the element's text content, or default
            // If filterElement is null (e.g., filterType is 'announcement' and the item is found), use its text, otherwise use 'Announcements'
            const displayName = filterElement ? filterElement.textContent.trim() : '📢 Announcements';

            // Apply the filter state
            filterUpdates(filterType, filterElement, displayName);

            toggleFields();
        });
        </script>

    </div>
</div>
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
</script>
<style>
/* Optional: Style the active button in the filter group */
.active-filter {
    background-color: #0056b3 !important;
    border-color: #0056b3 !important;
    color: white !important;
}

/* Ensure the card images scale correctly on all devices */
.card img {
    max-width: 100%;
    height: auto;
}

/* --- PROFESSIONAL DESIGN ENHANCEMENTS --- */

/* Main Container Background */
.content-wrapper {
    background-color: #f4f7f6; /* Very light gray background */
    padding: 15px;
}

/* Header/Call-to-Action Bar */
.action-bar {
    background-color: #ffffff;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    margin-bottom: 20px;
}

/* Post Cards */
.update-card {
    border: 1px solid #e0e0e0; /* Subtle border */
    border-left: 5px solid; /* For color coding */
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

/* Color Coding for Card Types */
.type-post { border-left-color: #007bff; } /* Primary Blue */
.type-announcement { border-left-color: #ffc107; } /* Warning Yellow */
.type-emergency { border-left-color: #dc3545; } /* Danger Red */
.type-medical { border-left-color: #28a745; } /* Success Green */

/* Author and Time Presentation */
.author-name {
    font-weight: 700;
    color: #343a40;
    margin-right: 5px;
}
.update-timestamp {
    font-size: 0.85rem;
    color: #6c757d;
}

/* Action Buttons (Like/Comment) */
.btn-link {
    color: #6c757d; /* Soften link color */
    font-size: 0.9rem;
    padding: 0.25rem 0.5rem;
}
.btn-link:hover {
    color: #0056b3;
    text-decoration: none;
}

/* Comment Section */
.comment-section {
    background-color: #f8f9fa; /* Lighter background for comments */
    border-radius: 4px;
}
.comment-section b {
    color: #007bff; /* Highlight commenter name */
}
/* 1. Ensure the container holding the button and menu is positioned correctly */
.action-bar .col-sm-6 {
    /* Set the column containing the dropdown to relative positioning */
    position: relative; 
    z-index: 1000; /* Ensure the menu is above other content */
}

/* 2. Explicitly target the dropdown container */
.action-bar .dropdown {
    position: relative;
    /* Ensure no floating issues */
    display: inline-block; 
}

/* 3. Explicitly force the menu to be absolute, positioned relative to its closest relative parent (.dropdown) */
.dropdown-menu {
    position: absolute !important; 
    /* The menu is aligned to the right, so we set the right edge to match the button's right edge */
    right: 0 !important; 
    left: auto !important; /* Ensure no left positioning is interfering */
    top: 100% !important; /* Position it exactly below the button */
}

</style>
</body>
</html>