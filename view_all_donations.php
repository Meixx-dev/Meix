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
                  

                      
                    </div>
                </div>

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
                        <h1>Emergency Donation List</h1>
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

// Fetch all emergencies that have donations
$query = "
    SELECT e.Emergency_ID, e.Emergency_Location, e.Emergency_Type, e.Emergency_Description, e.Date, e.Emergency_Status
    FROM tbl_emergency e
    INNER JOIN tbl_emergency_donations d ON e.Emergency_ID = d.emergency_id
    GROUP BY e.Emergency_ID
    ORDER BY e.Date DESC
";
$result = $connectDB->query($query);
?>
       <div class="container mt-4">


    <?php if ($result->num_rows > 0): ?>
        <?php while ($emergency = $result->fetch_assoc()): ?>
            <?php
            // Format date
            $dateString = $emergency['Date'];
            $timestamp = strtotime($dateString);
            $formattedDate = $timestamp ? date("F j, Y", $timestamp) : htmlspecialchars($dateString);

            // Get donations for this emergency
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
            
            <div class="card feed-card shadow-sm">
                <div class="card-header text-white" style="background: #2c303b;">
                    Emergency #<?php echo $emergency['Emergency_ID']; ?> - <?php echo htmlspecialchars($emergency['Emergency_Type']); ?>
                </div>
                <div class="card-body">
                    <p><strong>Location:</strong> <?php echo htmlspecialchars($emergency['Emergency_Location']); ?></p>
                    <p><strong>Date:</strong> <?php echo $formattedDate; ?></p>
                    <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($emergency['Emergency_Description'])); ?></p>
                    <p><strong>Status:</strong> 
                        <span class="badge badge-<?php echo $emergency['Emergency_Status'] == 'Ongoing' ? 'danger' : 'secondary'; ?>">
                            <?php echo htmlspecialchars($emergency['Emergency_Status']); ?>
                        </span>
                    </p>
                    
                    <h6>📦 Donated Products:</h6>
                    <?php if ($donations->num_rows > 0): ?>
                        <ul class="donation-list">
                            <?php while ($row = $donations->fetch_assoc()): ?>
                                <li>
                                    <?php echo htmlspecialchars($row['product_name']); ?> - 
                                    <strong><?php echo $row['total_quantity']; ?></strong> 
                                    <?php echo htmlspecialchars($row['unit']); ?>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-muted">No donations recorded yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info">No emergency donations recorded yet.</div>
    <?php endif; ?>
</div>

  <!--/.col-->

        


        </div> <!-- .content -->
    </div><!-- /#right-panel -->

    <!-- Right Panel -->

    <script src="vendors/jquery/dist/jquery.min.js"></script>
    <script src="vendors/popper.js/dist/umd/popper.min.js"></script>
    <script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="assets/js/main.js"></script>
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
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
 <script src="assets/js/main.js"></script>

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
</body>
</html>