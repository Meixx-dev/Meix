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
                        <li><i class="fa fa-puzzle-piece"></i><a href="report_assistance.php">Assistance Report</a></li>
                        <li><i class="fa fa-puzzle-piece"></i><a href="report_emergency.php">Emergency Report</a></li>
                         <li><i class="fa fa-puzzle-piece"></i><a href="report_complain.php">Complain Report</a></li>
                            
                        </ul>
                    </li>
                      </li>
                        <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i>POST</a>
                        <ul class="sub-menu children dropdown-menu">
                        <li><i class="fa fa-puzzle-piece"></i><a href="admin_addpost.php">Add post</a></li>
                       
                            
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
                      <div class="dropdown for-notification">
                           
                        </div>

                        <div class="dropdown for-message">
                           
                            
                        </div>
                    </div>
                </div>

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


          
<!-- .PUT THE CODE FROM chatGPT HERE-->
      <?php
include("connect.php"); // adjust to your DB connection file

// Handle new post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_post'])) {
    $content = mysqli_real_escape_string($connectDB, $_POST['content']);
    $user_id = $session_id; // admin session
    mysqli_query($connectDB, "INSERT INTO tbl_post (user_id, content) VALUES ('$user_id','$content')");
    header("location: admin_addpost.php?e=Post added successfully");
    exit;
}


// Handle new comment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_comment'])) {
    $comment = mysqli_real_escape_string($connectDB, $_POST['comment']);
    $post_id = $_POST['post_id'];
    $user_id = $session_id;
    mysqli_query($connectDB, "INSERT INTO tbl_comment (post_id, user_id, comment) VALUES ('$post_id','$user_id','$comment')");
    
    // redirect back to the same page (so you see comments immediately)
    header("location: admin_addpost.php");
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
    header("location: admin_addpost.php");
    exit;
}
?>

<!-- ========== ADD POST FORM (ADMIN) ========== -->
<!-- + Button to Add Post (Above posts feed) -->
<div class="d-flex justify-content-end mb-3">
  <button type="button" class="btn btn-primary shadow-sm px-4 py-2"
          data-toggle="modal" data-target="#addPostModal">
    <i class="fa fa-plus mr-2"></i> Add New Post
  </button>
</div>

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
  <?= date("F j, Y \\a\\t g:i A", strtotime($post['created_at'])) ?>
</small>
    <div class="mt-2">
      <a href="admin_addpost.php?like_post=<?= $post_id ?>" class="btn btn-link">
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
      <small class="text-muted">
  <?= date("F j, Y \\a\\t g:i A", strtotime($post['created_at'])) ?>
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