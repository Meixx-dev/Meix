<?php 
ob_start(); 
session_start(); 

// ==========================
// Session Variables
// ==========================
$session_id = $_SESSION['session_ID'] ?? '';
$session_type = $_SESSION['session_type'] ?? '';
$session_address = $_SESSION['session_Address'] ?? '';
$session_name = $_SESSION['session_Name'] ?? '';
$session_status = $_SESSION['session_Status'] ?? '';

if($session_type != '1'){
    header("location:login.php?e=Restricted Area");  
    exit;
}
if($session_status != 'Active'){
    header("location:login.php?e=Wait for your account to verify by the admin");  
    exit;
}

include('header.php');
include('sidebar.php');
?>

<!-- Right Panel -->
<div id="right-panel" class="right-panel">

    <!-- Header-->
    <header id="header" class="header">

        <div class="header-menu">

            <div class="col-sm-7">
                <a id="menuToggle" class="menutoggle pull-left"><i class="fa fa fa-tasks"></i></a>
                <div class="header-left">
                    <!-- (kept intentionally empty like your working file) -->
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

    <!-- BREADCRUMB -->
    <div class="breadcrumbs">
        <div class="col-sm-4">
            <div class="page-header float-left">
                <h1>Emergency Donations</h1>
            </div>
        </div>

        <div class="col-sm-8">
            <div class="page-header float-right">
                <ol class="breadcrumb text-right">
                    <li class="active">Welcome, <?= htmlspecialchars($session_name); ?></li>
                </ol>
            </div>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="content mt-3">

        <?php if(isset($_GET['e']) && !empty($_GET['e'])): ?>
            <div id="alertBox" class="alert alert-success alert-dismissible fade show" role="alert">
                <span class="badge badge-pill badge-success">Success</span> <?= htmlspecialchars($_GET['e']); ?>
                <button type="button" class="close" onclick="closeAlert()" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <?php
        // FILTERS
        $statusFilter = $_GET['status'] ?? null;
        $typeFilter = $_GET['type'] ?? null;
        $locationFilter = $_GET['location'] ?? null;

        $statusOptions = ['Ongoing','Ended'];
        $typeOptions = ['Fire','Medical','Natural Disaster','Other'];
        $locationOptions = [
            "Mercy","Luhod luhod","Ravadilla","CARVIC","MT.VIEW PHASE2","OTSO",
            "FORPERIA","SANTOL","TUBURAN","SAMBAG","13","14","BULAK","CANAAN",
            "SULOM","CASIANA","YANSON1","YANSON2","ERORECO","CASANAG","ACTIVE",
            "FOODMAN VILLAGE","EZTANCIA","CAMELLA","ABKASA","VILLA LUCASAN"
        ];

        // Build query with filters (kept exactly as provided)
        $query = "SELECT e.Emergency_ID, e.Emergency_Location, e.Emergency_Type, e.Emergency_Description, e.Date, e.Emergency_Status
                  FROM tbl_emergency e
                  INNER JOIN tbl_emergency_donations d ON e.Emergency_ID = d.emergency_id";

        $conditions = [];
        $params = [];
        $paramTypes = '';

        if($statusFilter) { $conditions[] = "e.Emergency_Status = ?"; $params[] = $statusFilter; $paramTypes .= 's'; }
        if($typeFilter) { $conditions[] = "e.Emergency_Type = ?"; $params[] = $typeFilter; $paramTypes .= 's'; }
        if($locationFilter) { $conditions[] = "e.Emergency_Location = ?"; $params[] = $locationFilter; $paramTypes .= 's'; }

        if(count($conditions) > 0){
            $query .= " WHERE ".implode(" AND ", $conditions);
        }

        $query .= " GROUP BY e.Emergency_ID ORDER BY e.Date DESC";

        $stmt = $connectDB->prepare($query);
        if(!empty($params)){ $stmt->bind_param($paramTypes, ...$params); }
        $stmt->execute();
        $result = $stmt->get_result();
        ?>

        <div class="container mt-4">

            <!-- Filter button for mobile (keeps same UX as working page) -->
            <div class="d-block d-md-none mb-3">
                <button class="btn btn-primary btn-block" type="button" data-toggle="collapse" data-target="#mobileFilterForm" aria-expanded="false" aria-controls="mobileFilterForm">
                    <i class="fa fa-filter"></i> Filters
                </button>
            </div>

            <!-- FILTERS -->
            <div class="card mb-3">
                <div class="card-header">
                    <strong>Filters</strong>
                </div>
                <div class="card-body">

                    <form method="get" class="form-row mb-3 collapse d-md-flex" id="mobileFilterForm">

                        <div class="form-group col-md-3">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="">All</option>
                                <?php foreach($statusOptions as $status): ?>
                                    <option value="<?= $status ?>" <?= ($statusFilter == $status ? 'selected' : '') ?>><?= $status ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Type</label>
                            <select name="type" class="form-control">
                                <option value="">All</option>
                                <?php foreach($typeOptions as $type): ?>
                                    <option value="<?= $type ?>" <?= ($typeFilter == $type ? 'selected' : '') ?>><?= $type ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Location</label>
                            <select name="location" class="form-control">
                                <option value="">All</option>
                                <?php foreach($locationOptions as $loc): ?>
                                    <option value="<?= $loc ?>" <?= ($locationFilter == $loc ? 'selected' : '') ?>><?= $loc ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary mr-2">Filter</button>
                            <a href="report_Edonation.php" class="btn btn-secondary">Reset</a>
                        </div>

                    </form>
                </div>
            </div>

            <!-- TABLE CARD -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong class="card-title">Emergency Donations Tracking</strong>
                    <!-- Buttons placed above/table area per Option A could also be here, but we let DataTables place them -->
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="emergencyDonationsTable" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Emergency ID</th>
                                    <th>Type</th>
                                    <th>Location</th>
                                    <th>Date</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Donated Products</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($emergency = $result->fetch_assoc()): ?>
                                    <?php
                                    $formattedDate = date("F j, Y", strtotime($emergency['Date']));

                                    $donationQuery = "SELECT i.product_name, i.unit, SUM(d.quantity) AS total_quantity
                                                      FROM tbl_emergency_donations d
                                                      INNER JOIN tbl_inventory i ON d.product_id = i.id
                                                      WHERE d.emergency_id = ?
                                                      GROUP BY i.product_name, i.unit
                                                      ORDER BY i.product_name ASC";

                                    $donStmt = $connectDB->prepare($donationQuery);
                                    $donStmt->bind_param("i", $emergency['Emergency_ID']);
                                    $donStmt->execute();
                                    $donations = $donStmt->get_result();

                                    $donationList = [];
                                    while($row = $donations->fetch_assoc()){
                                        $donationList[] = htmlspecialchars($row['product_name']) . 
                                                          " - <strong>" . $row['total_quantity'] . "</strong> " . 
                                                          htmlspecialchars($row['unit']);
                                    }

                                    $donationDisplay = $donationList ? implode("<br>", $donationList) 
                                                                     : "<span class='text-muted'>No donations recorded yet.</span>";
                                    ?>
                                    <tr>
                                        <td><?= $emergency['Emergency_ID']; ?></td>
                                        <td><?= htmlspecialchars($emergency['Emergency_Type']); ?></td>
                                        <td><?= htmlspecialchars($emergency['Emergency_Location']); ?></td>
                                        <td><?= htmlspecialchars($emergency['Date']); ?></td>
                                        <td><?= nl2br(htmlspecialchars($emergency['Emergency_Description'])); ?></td>
                                        <td>
                                            <span class="badge badge-<?= $emergency['Emergency_Status']=='Ongoing'?'danger':'secondary' ?>">
                                                <?= htmlspecialchars($emergency['Emergency_Status']); ?>
                                            </span>
                                        </td>
                                        <td><?= $donationDisplay; ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div> <!-- .container -->

    </div><!-- .content -->
</div><!-- /#right-panel -->

<!-- VENDOR SCRIPTS (order matched to your working file) -->
<script src="vendors/jquery/dist/jquery.min.js"></script>
<script src="vendors/popper.js/dist/umd/popper.min.js"></script>
<script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="assets/js/main.js"></script>

<!-- Optional visualization scripts (copied from working file) -->
<script src="vendors/chart.js/dist/Chart.bundle.min.js"></script>
<script src="assets/js/dashboard.js"></script>
<script src="assets/js/widgets.js"></script>
<script src="vendors/jqvmap/dist/jquery.vmap.min.js"></script>
<script src="vendors/jqvmap/examples/js/jquery.vmap.sampledata.js"></script>
<script src="vendors/jqvmap/dist/maps/jquery.vmap.world.js"></script>

<!-- DataTables vendor scripts (copied from working file) -->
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

<!-- Initialize DataTable & sidebar behavior AFTER vendor scripts load -->
<script>
  (function($){
    "use strict";

    $(document).ready(function() {
        // Initialize DataTable (buttons above the table - Option A)
        $('#emergencyDonationsTable').DataTable({
            dom: 'Bfrtip',
            buttons: [
                { extend: 'print', text: '<i class="fa fa-print"></i> Print' },
                { extend: 'excel', text: '<i class="fa fa-file-excel-o"></i> Excel' },
                { extend: 'pdf', text: '<i class="fa fa-file-pdf-o"></i> PDF' },
                { extend: 'copy', text: '<i class="fa fa-copy"></i> Copy' }
            ],
            pageLength: 10,
            // optional: responsive: true
        });

        // Sidebar toggle exactly like report_emergency.php
        $('#menuToggle').on('click', function(event) {
            event.preventDefault();
            $('body').toggleClass('open');
        });

        // Dropdown toggle for nested menus
        $('.menu-item-has-children > a').on('click', function(e){
            e.preventDefault();
            $(this).parent().toggleClass('show');
            $(this).next('.sub-menu').slideToggle(250);
        });

        // Auto-hide alert if present
        var alertBox = document.getElementById("alertBox");
        if (alertBox) {
            setTimeout(function(){ alertBox.style.display = 'none'; }, 5000);
        }
    });

  })(jQuery);
</script>

<!-- vmap init (copied from working file) -->
<script>
  (function($) {
      "use strict";
      if (typeof jQuery().vectorMap === 'function') {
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
      }
  })(jQuery);
</script>

</body>
</html>
