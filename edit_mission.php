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
    <?php include ('sidebar.php'); ?>
    <!-- Right Panel -->

    <div id="right-panel" class="right-panel">

        <!-- Header-->
        <header id="header" class="header">

            <div class="header-menu">

                <div class="col-sm-7">
                    <a id="menuToggle" class="menutoggle pull-left"><i class="fa fa fa-tasks"></i></a>
                    <div class="header-left">
                      <div class="dropdown for-notification">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="notification" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-bell"></i>
                              
                            </button>
                            <div class="dropdown-menu" aria-labelledby="notification">
                                <p class="red">You have  Notification</p>
                                <a class="dropdown-item media bg-flat-color-1" href="#">
                                <i class="fa fa-check"></i>
                                <p>Server #1 overloaded.</p>
                            </a>
                               
                                
                            </div>
                        </div>

                        <div class="dropdown for-message">
                            <button class="btn btn-secondary dropdown-toggle" type="button"
                                id="message"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="ti-email"></i>
                              
                            </button>
                            <div class="dropdown-menu" aria-labelledby="message">
                                    <p class="red">You have Mails</p>
                                    <a class="dropdown-item media bg-flat-color-1" href="#">
                                   
                                    <span class="message media-body">
                                    <span class="name float-left">Jean Elijah Beronio</span>
                                    <span class="time float-right">Just now</span>
                                        <p>Hello, this is an example msg</p>
                                    </span>
                                    </a>
                                  
                                
                            </div>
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


            <?php
include("connect.php"); // adjust path to your DB connection

// Get mission ID from URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: medical_mission_list.php?e=Invalid mission ID");
    exit();
}

$id = intval($_GET['id']);

// Fetch mission details
$stmt = $connectDB->prepare("SELECT * FROM tbl_medical_mission WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: medical_mission_list.php?e=Mission not found");
    exit();
}

$mission = $result->fetch_assoc();

// Handle status update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $status = $_POST['mission_status'];

    $update = $connectDB->prepare("UPDATE tbl_medical_mission SET mission_status = ? WHERE id = ?");
    $update->bind_param("si", $status, $id);

    if ($update->execute()) {
        header("Location: medical_mission_list.php?e=Mission status updated successfully");
        exit();
    } else {
        $error = "Error updating status: " . $update->error;
    }
}
?>


<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
      <strong>Edit Mission Status</strong>
    </div>
    <div class="card-body">

      <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Mission Date</label>
          <input type="text" class="form-control" value="<?php echo date("F j, Y", strtotime($mission['mission_date'])); ?>" disabled>
        </div>

        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea class="form-control" rows="3" disabled><?php echo htmlspecialchars($mission['mission_description']); ?></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Status</label>
          <select class="form-select" name="mission_status" required>
            <option value="Upcoming" <?php if ($mission['mission_status'] == 'Upcoming') echo 'selected'; ?>>Upcoming</option>
            <option value="Ongoing" <?php if ($mission['mission_status'] == 'Ongoing') echo 'selected'; ?>>Ongoing</option>
            <option value="Completed" <?php if ($mission['mission_status'] == 'Completed') echo 'selected'; ?>>Completed</option>
          </select>
        </div>

        <button type="submit" name="update_status" class="btn btn-success">Update Status</button>
        <a href="medical_mission_list.php" class="btn btn-secondary">Back</a>
      </form>

    </div>
  </div>
</div>

</body>
</html>


        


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