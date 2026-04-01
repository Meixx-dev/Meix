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
        // Database query to get the 6 most recent notifications
        $sel = "SELECT * FROM `tbl_notification` WHERE Notf_Type != 'Donation' ORDER BY Notf_ID DESC LIMIT 6";
        $result = $connectDB->query($sel);

        // Check unread notifications
        $unreadNotifications = $connectDB->query("SELECT COUNT(*) AS unread_count FROM `tbl_notification` WHERE `Notf_Read` = 0");
        $unreadCount = $unreadNotifications->fetch_assoc()['unread_count'];

        // Get the latest notification date
        $maxDateResult = $connectDB->query("SELECT MAX(Notf_Date) AS max_date FROM `tbl_notification`");
        $maxDateRow = $maxDateResult->fetch_assoc();
        $currentMaxDate = $maxDateRow['max_date'];

        // Mark notification as read if clicked
        if (isset($_GET['read_notf_id'])) {
            $notif_id = $_GET['read_notf_id'];
            $updateRead = "UPDATE `tbl_notification` SET `Notf_Read` = 1 WHERE `Notf_ID` = '$notif_id'";
            $connectDB->query($updateRead);

            // Refresh unread count after marking as read
            $unreadNotifications = $connectDB->query("SELECT COUNT(*) AS unread_count FROM `tbl_notification` WHERE `Notf_Read` = 0");
            $unreadCount = $unreadNotifications->fetch_assoc()['unread_count'];

            $_SESSION['last_notf_date'] = $currentMaxDate;
        }
    ?>

    <!-- 🔔 Notification Bell -->
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle position-relative" href="#" id="notifDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fa fa-bell"></i>
            <?php if ($unreadCount > 0): ?>
                <span class="badge badge-danger" id="notifCount"><?php echo $unreadCount; ?></span>
            <?php endif; ?>
        </a>

        <!-- Dropdown Menu -->
        <div class="dropdown-menu dropdown-menu-right shadow-lg" aria-labelledby="notifDropdown" style="width:360px; border-radius:12px; overflow:hidden;">
            <h6 class="dropdown-header text-primary">
                <i class="fa fa-bell"></i> Notifications
            </h6>
            <div class="list-group list-group-flush">
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <a href="?read_notf_id=<?php echo $row['Notf_ID']; ?>" 
                           class="list-group-item list-group-item-action d-flex align-items-start">
                            <img src="images/avatar/1.jpg" class="rounded-circle mr-3" style="width:40px;height:40px;">
                            <div class="flex-fill">
                                <strong>ADMIN</strong>
                                <small class="text-muted float-right">
                                    <?= date("M d, Y h:i A", strtotime($row['Notf_Date'])) ?>
                                </small>
                                <div><?= $row['Notf_Detail'] ?></div>
                            </div>
                        </a>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="text-center text-muted p-3">No notifications yet</div>
                <?php endif; ?>
            </div>
        </div>
    </li>

    <!-- 📩 Other Dropdown (messages) -->
    <div class="dropdown for-message">
        <button class="btn btn-secondary dropdown-toggle" type="button"
            id="message"
            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="ti-email"></i>
        </button>
    </div>
    </div>
</div>

<!-- 🎵 Notification Sound -->
<audio id="notifSound" autoplay muted>
    <source src="audio/notif.mp3" type="audio/mpeg">
</audio>

<script>
document.addEventListener("DOMContentLoaded", () => {
    let audio = document.getElementById("notifSound");

    // 🔊 preload muted so Chrome allows future plays
    audio.play().then(() => {
        audio.pause();
        audio.currentTime = 0;
        audio.muted = false;
    }).catch(err => {
        console.warn("Autoplay blocked:", err);
    });

    // 🔔 Immediately play sound on page load if PHP already sees unread messages
    <?php if ($unreadCount > 0): ?>
        setTimeout(() => {
            audio.currentTime = 0;
            audio.play().catch(err => console.warn("Play blocked:", err));
        }, 500);
    <?php endif; ?>

    // 🔁 Poll every 5s for new notifications
    function checkNotifications() {
        fetch('check_notifications.php')
            .then(res => res.json())
            .then(data => {
                if (data.unread_count > 0) {
                    audio.currentTime = 0;
                    audio.play().catch(err => console.warn("Play blocked:", err));
                }
            });
    }
    setInterval(checkNotifications, 5000);
});
</script>


<!-- 🎨 CSS Fix -->
<style>
/* Badge positioning */
#notifCount {
    position: absolute;
    top: -5px;
    right: -8px;
    font-size: 11px;
    padding: 4px 6px;
    border-radius: 50%;
    line-height: 1;
}

/* Pulse animation for bell */
.pulse-animation {
    animation: pulse 1s infinite;
    color: #dc3545 !important;
}
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.2); }
    100% { transform: scale(1); }
}
</style>


                <div class="col-sm-5">
                    <div class="user-area dropdown float-right">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <img class="user-avatar rounded-circle" src="images/user.png" alt="User Avatar">
                        </a>

                        <div class="user-menu dropdown-menu">

                            <a class="nav-link" href="phone.php"><i class="fa fa-user"></i>Phone</a>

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
                        <h1>Dashboard</h1>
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

            <div class="col-sm-6 col-lg-3">
                <div class="card text-white bg-flat-color-1">
                    <div class="card-body pb-0">
                        <div class="dropdown float-right">
                            <button class="btn bg-transparent dropdown-toggle theme-toggle text-light" type="button" id="dropdownMenuButton1" data-toggle="dropdown">
                                <i class="fa fa-cog"></i>
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                <div class="dropdown-menu-content">
                                    <a class="dropdown-item" href="#">Action</a>
                                    <a class="dropdown-item" href="#">Another action</a>
                                    <a class="dropdown-item" href="#">Something else here</a>
                                </div>
                            </div>
                        </div>
                        <h4 class="mb-0">
                            <span class="count"></span>
                        </h4>
                        <p class="text-light">Pending Complaints</p>

                        <div class="chart-wrapper px-0" style="height:70px;" height="70">
                            <canvas id="widgetChart1">0</canvas>
                        </div>

                    </div>

                </div>
            </div>
            <!--/.col-->

            <div class="col-sm-6 col-lg-3">
                <div class="card text-white bg-flat-color-2">
                    <div class="card-body pb-0">
                        <div class="dropdown float-right">
                            <button class="btn bg-transparent dropdown-toggle theme-toggle text-light" type="button" id="dropdownMenuButton2" data-toggle="dropdown">
                                <i class="fa fa-cog"></i>
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton2">
                                <div class="dropdown-menu-content">
                                    <a class="dropdown-item" href="#">Action</a>
                                    <a class="dropdown-item" href="#">Another action</a>
                                    <a class="dropdown-item" href="#">Something else here</a>
                                </div>
                            </div>
                        </div>
                        <h4 class="mb-0">
                            <span class="count">0</span>
                        </h4>
                        <p class="text-light">Number Of Donations</p>

                        <div class="chart-wrapper px-0" style="height:70px;" height="70">
                            <canvas id="widgetChart2"></canvas>
                        </div>

                    </div>
                </div>
            </div>
            <!--/.col-->

            <div class="col-sm-6 col-lg-3">
                <div class="card text-white bg-flat-color-3">
                    <div class="card-body pb-0">
                        <div class="dropdown float-right">
                            <button class="btn bg-transparent dropdown-toggle theme-toggle text-light" type="button" id="dropdownMenuButton3" data-toggle="dropdown">
                                <i class="fa fa-cog"></i>
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                <div class="dropdown-menu-content">
                                    <a class="dropdown-item" href="#">Action</a>
                                    <a class="dropdown-item" href="#">Another action</a>
                                    <a class="dropdown-item" href="#">Something else here</a>
                                </div>
                            </div>
                        </div>
                        <h4 class="mb-0">
                            <span class="count">0</span>
                        </h4>
                        <p class="text-light">Pending Donations</p>

                    </div>

                    <div class="chart-wrapper px-0" style="height:70px;" height="70">
                        <canvas id="widgetChart3"></canvas>
                    </div>
                </div>
            </div>
            <!--/.col-->

            <div class="col-sm-6 col-lg-3">
                <div class="card text-white bg-flat-color-4">
                    <div class="card-body pb-0">
                        <div class="dropdown float-right">
                            <button class="btn bg-transparent dropdown-toggle theme-toggle text-light" type="button" id="dropdownMenuButton4" data-toggle="dropdown">
                                <i class="fa fa-cog"></i>
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton4">
                                <div class="dropdown-menu-content">
                                    <a class="dropdown-item" href="#">Action</a>
                                    <a class="dropdown-item" href="#">Another action</a>
                                    <a class="dropdown-item" href="#">Something else here</a>
                                </div>
                            </div>
                        </div>
                        <h4 class="mb-0">
                            <span class="count">0</span>
                        </h4>
                        <p class="text-light">Medical Mission</p>

                        <div class="chart-wrapper px-3" style="height:70px;" height="70">
                            <canvas id="widgetChart4"></canvas>
                        </div>

                    </div>
                </div>
            </div>
            <!--/.col-->

          <!-- ===== ADD NEW POST BUTTON (BELOW THE COLUMNS) ===== -->
<div class="col-12 mt-4">
  <div class="d-flex justify-content-end">
    <button type="button" class="btn btn-primary shadow-sm px-4 py-2"
            data-toggle="modal" data-target="#addPostModal">
      <i class="fa fa-plus mr-2"></i> Add New Post
    </button>
  </div>
</div>
<!-- .PUT THE CODE FROM chatGPT HERE-->
      <?php
include("connect.php"); // adjust to your DB connection file

// Handle new post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_post'])) {
    $content = mysqli_real_escape_string($connectDB, $_POST['content']);
    $user_id = $session_id; // admin session
    mysqli_query($connectDB, "INSERT INTO tbl_post (user_id, content) VALUES ('$user_id','$content')");
    header("location: res_addpost.php?e=Post added successfully");
    exit;
}


// Handle new comment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_comment'])) {
    $comment = mysqli_real_escape_string($connectDB, $_POST['comment']);
    $post_id = $_POST['post_id'];
    $user_id = $session_id;
    mysqli_query($connectDB, "INSERT INTO tbl_comment (post_id, user_id, comment) VALUES ('$post_id','$user_id','$comment')");
    
    // redirect back to the same page (so you see comments immediately)
    header("location: res_addpost.php");
    exit;
}

// Handle like toggle
if (isset($_GET['like_post'])) {
    $post_id = $_GET['like_post'];
    $user_id = $session_id;
    $check = mysqli_query($connectDB, "SELECT * FROM tbl_likes WHERE post_id='$post_id' AND user_id='$user_id'");
    if (mysqli_num_rows($check) > 0) {
        mysqli_query($connectDB, "DELETE FROM tbl_likes WHERE post_id='$post_id' AND user_id='$user_id'");
    } else {
        mysqli_query($connectDB, "INSERT INTO tbl_likes (post_id,user_id) VALUES ('$post_id','$user_id')");
    }
    header("location: res_addpost.php");
    exit;
}
?>

<!-- ========== ADD POST FORM (ADMIN) ========== -->
<!-- + Button to Add Post (Above posts feed) -->


<!-- ADD POST MODAL -->
<div class="modal fade" id="addPostModal" tabindex="-1" role="dialog" aria-labelledby="addPostModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addPostModalLabel">Create New Post</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="POST">
          <textarea name="content" class="form-control mb-2" rows="4" placeholder="What's on your mind?" required></textarea>
          <div class="text-right">
            <button type="submit" name="new_post" class="btn btn-primary">Post</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- ========== POSTS FEED ========== -->
<?php
$posts = mysqli_query($connectDB, "SELECT p.*, u.firstname, u.lastname 
                              FROM tbl_post p 
                              JOIN tbl_users u ON p.user_id=u.id 
                              ORDER BY p.post_id DESC");

while ($post = mysqli_fetch_assoc($posts)) {
    $post_id = $post['post_id'];
    $likes = mysqli_num_rows(mysqli_query($connectDB, "SELECT * FROM tbl_likes WHERE post_id='$post_id'"));
    $comments = mysqli_query($connectDB, "SELECT c.*, u.firstname, u.lastname 
                                     FROM tbl_comment c 
                                     JOIN tbl_users u ON c.user_id=u.id 
                                     WHERE c.post_id='$post_id' ORDER BY c.comment_id ASC");
?>
<div class="card mb-3">
  <div class="card-body">
    <h6><b><?= htmlspecialchars($post['firstname'].' '.$post['lastname']) ?></b></h6>
    <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
    <small class="text-muted">
      <?= date("F j, Y \a\\t g:i A", strtotime($post['created_at'])) ?>
    </small>
    <div class="mt-2">
      <a href="res_addpost.php?like_post=<?= $post_id ?>" class="btn btn-link">
        👍 Like (<?= $likes ?>)
      </a>
      <button class="btn btn-link" onclick="toggleComments('comments-<?= $post_id ?>')">
        💬 Comments (<?= mysqli_num_rows($comments) ?>)
      </button>
    </div>
  </div>

  <!-- COMMENT SECTION -->
  <div id="comments-<?= $post_id ?>" style="display:none;" class="p-3 border-top">
    <?php while ($c = mysqli_fetch_assoc($comments)): ?>
      <div class="mb-2">
        <b><?= htmlspecialchars($c['firstname'].' '.$c['lastname']) ?>:</b> 
        <?= htmlspecialchars($c['comment']) ?>
        <br>
        <small class="text-muted">
          <?= date("F j, Y \a\\t g:i A", strtotime($c['created_at'])) ?>
        </small>
      </div>
    <?php endwhile; ?>
    <!-- ADD COMMENT -->
    <form method="POST">
      <input type="hidden" name="post_id" value="<?= $post_id ?>">
      <div class="input-group">
        <input type="text" name="comment" class="form-control" placeholder="Write a comment..." required>
        <div class="input-group-append">
          <button type="submit" name="new_comment" class="btn btn-primary">Send</button>
        </div>
      </div>
    </form>
  </div>
</div>
<?php } ?>

<script>
function toggleComments(id) {
    var el = document.getElementById(id);
    if (el.style.display === "none") {
        el.style.display = "block";
    } else {
        el.style.display = "none";
    }
}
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
</body>
</html>