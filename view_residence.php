<?php ob_start(); session_start(); 
    $session_id =    $_SESSION['session_ID'];
    $session_type =   $_SESSION['session_type'];
  $session_address =   $_SESSION['session_Address'];
	 $session_name=  $_SESSION['session_Name'];
     $session_status= $_SESSION['session_Status'];
	 
    if($session_type != '3'){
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
                <a class="navbar-brand" href="index3.php"><img src="images/MANDA-cares.png" alt="Logo"></a>
                <a class="navbar-brand hidden" href="index3.php"><img src="images/MANDAcares.png" alt="Logo"></a>
            </div>
           
            <div id="main-menu" class="main-menu collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    <li class="active">
                        <a href="index3.php"> <i class="menu-icon fa fa-dashboard"></i>Dashboard </a>
                    </li>
                    <h3 class="menu-title">MandaCares</h3><!-- /.menu-title -->
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-laptop"></i>Residence Account</a>
                        <ul class="sub-menu children dropdown-menu">
                             <li><i class="fa fa-puzzle-piece"></i><a href="add_residence.php">Add Residence</a></li>
                              <li><i class="fa fa-puzzle-piece"></i><a href="residence_information.php">Residence Information</a></li>                                                  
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
    

if (!isset($_GET['id'])) {
    die("❌ No Resident ID provided.");
}

$bhw_id = intval($_GET['id']);
$sql = "SELECT * FROM tbl_users WHERE id = ? AND user_type = 2 LIMIT 1";
$stmt = $connectDB->prepare($sql);  // <-- use your existing connection variable
$stmt->bind_param("i", $bhw_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Resident not found.");
}

$data = $result->fetch_assoc();
$stmt->close();
?> <!--/.col-->
   <div class="row">
    <!-- Registration Form Column -->
    <div class="col-sm-12 col-lg-12">
        <div class="card">
            <div class="card-body pb-0" style="display: flex; justify-content: center;">
                <div class="form-container" style="width:100%;">
                    <div id="printable-area">
                   <div class="container">
    <a href="add_residence.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Resident List</a>
    <h2>Barangay Resident Profile</h2>

    <!-- PERSONAL INFO -->
    <h3>I. Personal Information</h3>
    <div class="form-row">
        <div class="form-group">
            <label>First Name:</label>
            <input type="text" value="<?= htmlspecialchars($data['firstname']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>Middle Name:</label>
            <input type="text" value="<?= htmlspecialchars($data['middlename']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>Last Name:</label>
            <input type="text" value="<?= htmlspecialchars($data['lastname']) ?>" disabled>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Age:</label>
            <input type="number" value="<?= htmlspecialchars($data['age']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>Sex:</label>
            <input type="text" value="<?= htmlspecialchars($data['sex']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>Date of Birth:</label>
            <input type="text" value="<?= htmlspecialchars($data['birth']) ?>" disabled>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Birthplace:</label>
            <input type="text" value="<?= htmlspecialchars($data['birthplace']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>Birth Order:</label>
            <input type="text" value="<?= htmlspecialchars($data['birth_order']) ?>" disabled>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Citizenship:</label>
            <input type="text" value="<?= htmlspecialchars($data['citizenship']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>Religion:</label>
            <input type="text" value="<?= htmlspecialchars($data['religion']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>Employment:</label>
            <input type="text" value="<?= htmlspecialchars($data['employment']) ?>" disabled>
        </div>
    </div>

    <!-- ADDRESS -->
    <h3>II. Address</h3>
    <div class="form-row">
        <div class="form-group">
            <label>Street:</label>
            <input type="text" value="<?= htmlspecialchars($data['street']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>Purok:</label>
            <input type="text" value="<?= htmlspecialchars($data['purok']) ?>" disabled>
        </div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label>Barangay:</label>
            <input type="text" value="<?= htmlspecialchars($data['barangay']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>City:</label>
            <input type="text" value="<?= htmlspecialchars($data['city']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>Province:</label>
            <input type="text" value="<?= htmlspecialchars($data['province']) ?>" disabled>
        </div>
    </div>

    <!-- PARENTS -->
    <h3>III. Parents' Information</h3>
    <div class="form-row">
        <div class="form-group">
            <label>Mother's Name:</label>
            <input type="text" value="<?= htmlspecialchars($data['mother_name']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>Mother Citizenship:</label>
            <input type="text" value="<?= htmlspecialchars($data['mother_citizenship']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>Mother Religion:</label>
            <input type="text" value="<?= htmlspecialchars($data['mother_religion']) ?>" disabled>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Mother Occupation:</label>
            <input type="text" value="<?= htmlspecialchars($data['mother_occupation']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>Mother Age:</label>
            <input type="text" value="<?= htmlspecialchars($data['mother_age']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>Mother Residence:</label>
            <input type="text" value="<?= htmlspecialchars($data['mother_residence']) ?>" disabled>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Father's Name:</label>
            <input type="text" value="<?= htmlspecialchars($data['father_name']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>Father Citizenship:</label>
            <input type="text" value="<?= htmlspecialchars($data['father_citizenship']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>Father Religion:</label>
            <input type="text" value="<?= htmlspecialchars($data['father_religion']) ?>" disabled>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Father Occupation:</label>
            <input type="text" value="<?= htmlspecialchars($data['father_occupation']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>Father Age:</label>
            <input type="text" value="<?= htmlspecialchars($data['father_age']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>Father Residence:</label>
            <input type="text" value="<?= htmlspecialchars($data['father_residence']) ?>" disabled>
        </div>
    </div>

    <!-- MARRIAGE -->
    <h3>IV. Marriage & Registration</h3>
    <div class="form-row">
        <div class="form-group">
            <label>Marriage Date:</label>
            <input type="text" value="<?= htmlspecialchars($data['marriage_date']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>Marriage Place:</label>
            <input type="text" value="<?= htmlspecialchars($data['marriage_place']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>Registry No:</label>
            <input type="text" value="<?= htmlspecialchars($data['registry_no']) ?>" disabled>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Date Registered:</label>
            <input type="text" value="<?= htmlspecialchars($data['date_registered']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>Registrar Name:</label>
            <input type="text" value="<?= htmlspecialchars($data['registrar_name']) ?>" disabled>
        </div>
    </div>

    <!-- ACCOUNT -->
    <h3>V. Account Information</h3>
    <div class="form-row">
        <div class="form-group">
            <label>Email:</label>
            <input type="text" value="<?= htmlspecialchars($data['email']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>Phone:</label>
            <input type="text" value="<?= htmlspecialchars($data['Phone']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>Status:</label>
            <input type="text" value="<?= htmlspecialchars($data['active_status']) ?>" disabled>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Date Created:</label>
            <input type="text" value="<?= htmlspecialchars($data['created_at']) ?>" disabled>
        </div>
    </div>
    </div>
</div>
                </div>  
            </div>
        </div>
    </div>

    <!-- Table Column -->
   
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
    <script src="vendors/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="vendors/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="vendors/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
    <script src="vendors/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
    <script src="vendors/jszip/dist/jszip.min.js"></script>
    <script src="vendors/pdfmake/build/pdfmake.min.js"></script>
    <script src="vendors/pdfmake/build/vfs_fonts.js"></script>
    <script src="vendors/datatables.net-buttons/js/buttons.html5.min.js"></script>
    <script src="vendors/datatables.net-buttons/js/buttons.print.min.js"></script>
    <script src="vendors/datatables.net-buttons/js/buttons.colVis.min.js"></script>
    <script src="assets/js/init-scripts/data-table/datatables-init.js"></script>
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
    
      .form-container {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      width: 350px;
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    .form-container label {
      font-weight: bold;
      display: block;
      margin: 10px 0 5px;
    }

    .form-container input,
    .form-container select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      margin-bottom: 15px;
      font-size: 14px;
    }

    .form-container input:focus,
    .form-container select:focus {
      border-color: #007bff;
      outline: none;
    }

    .form-container button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      background: #007bff;
      color: #fff;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }

    .form-container button:hover {
      background: #0056b3;
    }

    .form-container p {
      text-align: center;
      margin-top: 10px;
      font-size: 14px;
    }

    .form-container a {
      color: #007bff;
      text-decoration: none;
    }

    .form-container a:hover {
      text-decoration: underline;
    }
    
</style>

<style>
    
     .container { width: 85%; margin: 20px auto; background: #fff; padding: 25px;
        border: 1px solid #000; }
    h2 { text-align: center; text-transform: uppercase; margin-bottom: 20px; }
    h3 { margin-top: 25px; text-decoration: underline; font-size: 16px; }
    .form-row { display: flex; gap: 20px; margin-top: 10px; }
    .form-group { flex: 1; }
    label { font-weight: bold; font-size: 14px; display: block; margin-bottom: 5px; }
    input, select {
        width: 100%; padding: 6px; font-size: 14px;
        border: 1px solid #000; border-radius: 2px;
        background: #f0f0f0; color: #333;
    }
    input:disabled, select:disabled { background: #f0f0f0; }
    .back-btn { display: inline-block; margin-bottom: 20px; text-decoration: none;
        color: #007bff; font-weight: bold; }

        /* Optional: Hide everything else when printing */
@media print {
    body * {
        visibility: hidden;
    }
    #printable-area, #printable-area * {
        visibility: visible;
    }
    #printable-area {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script>
document.addEventListener("DOMContentLoaded", function () {
    const toggles = document.querySelectorAll(".status-icon");

    toggles.forEach(toggle => {
        toggle.addEventListener("click", function () {
            let userId = this.getAttribute("data-id");
            let currentStatus = this.getAttribute("data-status");
            let newStatus = (currentStatus === "Active") ? "Inactive" : "Active";

            if (!confirm(`Are you sure you want to set this user as ${newStatus}?`)) {
                return; // cancel action
            }

            fetch("toggle_status.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `id=${userId}&status=${newStatus}`
            })
            .then(response => response.text())
            .then(data => {
                if (newStatus === "Active") {
                    this.innerHTML = '<i class="fas fa-toggle-on text-success fa-2x"></i>';
                } else {
                    this.innerHTML = '<i class="fas fa-toggle-off text-secondary fa-2x"></i>';
                }
                this.setAttribute("data-status", newStatus);
            })
            .catch(error => console.error("Error:", error));
        });
    });
});
</script>
</body>
</html>