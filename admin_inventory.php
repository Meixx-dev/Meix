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
                        <h1>Donations Inventory Report</h1>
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
// Fetch all donation inventory
$result = $connectDB->query("SELECT * FROM tbl_inventory ORDER BY id ASC");

// Compute total quantity
$totalResult = $connectDB->query("SELECT SUM(available_qty) as total_qty FROM tbl_inventory");
$totalRow = $totalResult->fetch_assoc();
$total_qty = $totalRow['total_qty'];

// Fetch distinct units
$unitResult = $connectDB->query("SELECT COUNT(DISTINCT unit) as unit_count FROM tbl_inventory");
$unitRow = $unitResult->fetch_assoc();
$unit_count = $unitRow['unit_count'];
?>
<div class="container my-5">

   <!-- Print Button Top Left -->
<div class="d-flex justify-content-start mb-4">
    <button onclick="window.print()" class="btn btn-black btn-lg fw-semibold rounded-pill px-4 py-2">
        <i class="fas fa-print me-2"></i>Print Report
    </button>
</div>
    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm rounded-4 text-center py-4" style="background-color: #f0f4f8;">
                <h6 class="text-secondary fw-light">Total Products</h6>
                <h2 class="fw-bold"><?= $result->num_rows ?></h2>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm rounded-4 text-center py-4" style="background-color: #f0f4f8;">
                <h6 class="text-secondary fw-light">Total Quantity</h6>
                <h2 class="fw-bold"><?= $total_qty ?></h2>
            </div>
        </div>
        
    </div>

    <!-- Inventory Table -->
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-white border-bottom text-center py-3">
            <h2 class="fw-bold mb-0">Donation Inventory Report</h2>
            <small class="text-muted">Barangay Mandalagan</small>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped table-bordered mb-0 align-middle text-center">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th class="fw-semibold">Product</th>
                            <th class="fw-semibold">Available Quantity</th>
                            <th class="fw-semibold">Unit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()) { ?>
                            <tr class="<?= ($row['available_qty'] < 5) ? 'table-warning fw-bold' : '' ?>">
                                <td><?= htmlspecialchars($row['product_name']) ?></td>
                                <td><?= $row['available_qty'] ?></td>
                                <td><?= $row['unit'] ?></td>
                            </tr>
                        <?php } ?>
                        <tr class="fw-bold bg-light">
                            <td colspan="2">TOTAL</td>
                            <td><?= $total_qty ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Print Button Bottom Left -->
   
</div>

<style>
/* Table hover effect */
.table-hover tbody tr:hover {
    background-color: #e9f1f8;
    transition: background-color 0.25s;
}

/* Highlight low-stock items */
.table-warning {
    background-color: #fff3cd !important;
    color: #856404;
}

/* Sticky header */
.sticky-top {
    top: 0;
    z-index: 10;
}

/* Print button hover */
.btn-primary:hover {
    background-color: #0b5ed7;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

/* Card hover effect */
.card:hover {
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: box-shadow 0.3s;
}

/* Print styles */
@media print {
    body * { visibility: hidden; }
    .card, .card * { visibility: visible; }
    .card { width: 100%; position: absolute; left: 0; top: 0; box-shadow: none; }
    button { display: none; }
}

/* Responsive typography */
@media (max-width: 576px) {
    .card-header h2 { font-size: 1.5rem; }
    .btn-lg { font-size: 0.9rem; padding: 0.5rem 1.5rem; }
}

.btn-black {
    background-color: #000;
    color: #fff;
    border: none;
    transition: background-color 0.2s, transform 0.2s;
}

.btn-black:hover {
    background-color: #222;
    transform: translateY(-1px);
}
</style>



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
    body {
      background: #f8f9fa;
    }
    .report-container {
      background: #fff;
      padding: 20px;
      border: 1px solid #000;
      margin: 30px auto;
      width: 85%;
    }
    h2 {
      text-align: center;
      text-transform: uppercase;
      margin-bottom: 20px;
    }

    /* PRINT ONLY THE REPORT */
    @media print {
      body * {
        visibility: hidden;
      }
      .report-container, .report-container * {
        visibility: visible;
      }
      .report-container {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        margin: 0;
        border: none;
      }
      .no-print {
        display: none !important;
      }
    }
  </style>
</body>
</html>