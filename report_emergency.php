<?php 
ob_start(); 
session_start(); 

$session_id = $_SESSION['session_ID'];
$session_type = $_SESSION['session_type'];
$session_address = $_SESSION['session_Address'];
$session_name = $_SESSION['session_Name'];
$session_status = $_SESSION['session_Status'];

if ($session_type != '1') {
    header("location:login.php?e=Restricted Area");  
    exit;
}
if ($session_status != 'Active') {
    header("location:login.php?e= Wait for your account to verify by the admin");  
    exit;
}
?>

<?php include ('header.php'); ?>
<body>


<?php include ('sidebar.php'); ?>

<div id="right-panel" class="right-panel">

    <!-- Header-->
    <header id="header" class="header">
        <div class="header-menu">
            <div class="col-sm-7">
                <a id="menuToggle" class="menutoggle pull-left"><i class="fa fa fa-tasks"></i></a>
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
    </header>
    <!-- /Header -->

    <div class="breadcrumbs">
        <div class="col-sm-4">
            <div class="page-header float-left">
                <div class="page-title">
                    <h1>Emergency Response</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="content mt-3">
        <div class="col-sm-12">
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

<?php
// ====== FILTER SETUP ======
date_default_timezone_set('Asia/Manila');

$selectedLocation = $_GET['location'] ?? '';
$selectedType     = $_GET['type'] ?? '';
$selectedStatus   = $_GET['status'] ?? '';
$dateFrom         = $_GET['from'] ?? '';
$dateTo           = $_GET['to'] ?? '';

// Escape inputs
$dateFromEsc = mysqli_real_escape_string($connectDB, $dateFrom);
$dateToEsc   = mysqli_real_escape_string($connectDB, $dateTo);

// Location options
$locationOptions = [];
$locationRes = $connectDB->query("SELECT DISTINCT Emergency_Location FROM tbl_emergency WHERE Emergency_Location <> '' ORDER BY Emergency_Location");
if ($locationRes && $locationRes->num_rows > 0) {
    while ($l = $locationRes->fetch_assoc()) {
        $locationOptions[] = $l['Emergency_Location'];
    }
}

// Type options
$typeOptions = [];
$typeRes = $connectDB->query("SELECT DISTINCT Emergency_Type FROM tbl_emergency WHERE Emergency_Type <> '' ORDER BY Emergency_Type");
if ($typeRes && $typeRes->num_rows > 0) {
    while ($t = $typeRes->fetch_assoc()) {
        $typeOptions[] = $t['Emergency_Type'];
    }
}

// Status options
$statusOptions = [];
$statusRes = $connectDB->query("SELECT DISTINCT Emergency_Status FROM tbl_emergency WHERE Emergency_Status <> '' ORDER BY Emergency_Status");
if ($statusRes && $statusRes->num_rows > 0) {
    while ($s = $statusRes->fetch_assoc()) {
        $statusOptions[] = $s['Emergency_Status'];
    }
}

// ====== BUILD QUERY ======
$query = "SELECT * FROM tbl_emergency WHERE 1=1";

// Location filter
if ($selectedLocation !== '') {
    $safeLocation = mysqli_real_escape_string($connectDB, $selectedLocation);
    $query .= " AND Emergency_Location = '{$safeLocation}'";
}

// Type filter
if ($selectedType !== '') {
    $safeType = mysqli_real_escape_string($connectDB, $selectedType);
    $query .= " AND Emergency_Type = '{$safeType}'";
}

// Status filter
if ($selectedStatus !== '') {
    $safeStatus = mysqli_real_escape_string($connectDB, $selectedStatus);
    $query .= " AND Emergency_Status = '{$safeStatus}'";
}
// Created From
if (!empty($dateFrom)) {
    $query .= " AND Date >= '{$dateFromEsc}'";
}

// Created To
if (!empty($dateTo)) {
    $query .= " AND Date <= '{$dateToEsc}'";
}



$query .= " ORDER BY Emergency_ID DESC";
$result = $connectDB->query($query);
?>


<div class="container mt-4">
    <!-- Mobile Filter Button -->
    <div class="d-block d-md-none mb-3">
        <button class="btn btn-primary btn-block" type="button" data-toggle="collapse" data-target="#mobileFilterForm" aria-expanded="false" aria-controls="mobileFilterForm">
            <i class="fa fa-filter"></i> Filters
        </button>
    </div>

    <!-- Filters -->
    <form method="get" class="form-row mb-3 collapse d-md-flex" id="mobileFilterForm">
        <div class="form-group col-12 col-md-3">
            <label for="location">Location</label>
            <select name="location" id="location" class="form-control">
                <option value="">All Locations</option>
                <?php foreach ($locationOptions as $location): ?>
                    <option value="<?= htmlspecialchars($location); ?>" <?= ($selectedLocation === $location ? 'selected' : ''); ?>>
                        <?= htmlspecialchars($location); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group col-12 col-md-3">
            <label for="type">Type</label>
            <select name="type" id="type" class="form-control">
                <option value="">All Types</option>
                <?php foreach ($typeOptions as $type): ?>
                    <option value="<?= htmlspecialchars($type); ?>" <?= ($selectedType === $type ? 'selected' : ''); ?>>
                        <?= htmlspecialchars($type); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group col-12 col-md-3">
            <label for="status">Status</label>
            <select name="status" id="status" class="form-control">
                <option value="">All Status</option>
                <?php foreach ($statusOptions as $status): ?>
                    <option value="<?= htmlspecialchars($status); ?>" <?= ($selectedStatus === $status ? 'selected' : ''); ?>>
                        <?= htmlspecialchars($status); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group col-12 col-md-3">
            <label for="from">Created From</label>
            <input type="date" name="from" id="from" class="form-control" value="<?= htmlspecialchars($dateFrom); ?>">
        </div>
        <div class="form-group col-12 col-md-3">
            <label for="to">Created To</label>
            <input type="date" name="to" id="to" class="form-control" value="<?= htmlspecialchars($dateTo); ?>">
        </div>
        <div class="form-group col-12 d-flex align-items-end flex-wrap">
            <button type="submit" class="btn btn-primary mr-2 w-100 w-md-auto">Apply Filters</button>
            <a href="<?= basename($_SERVER['PHP_SELF']); ?>" class="btn btn-secondary w-100 w-md-auto mt-2 mt-md-0">Reset</a>
        </div>
    </form>

    <!-- Table -->
    <div class="card shadow-sm">
        <div class="card-header text-white" style="background:#2c303b;">
            <strong class="card-title">Emergency Response News Feed Management</strong>
        </div>
        <div class="card-body">
            <?php if ($result->num_rows > 0): ?>
                <div class="table-responsive">
                    <table id="emergencyFeedTable" class="table table-striped table-bordered">
                        <thead class="thead-dark">
                            <tr>
                                <th>ID</th>
                                <th>Type</th>
                                <th>Location</th>
                                <th>Date</th>
                                <th>Description</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['Emergency_ID']; ?></td>
                                    <td><?= htmlspecialchars($row['Emergency_Type']); ?></td>
                                    <td><?= htmlspecialchars($row['Emergency_Location']); ?></td>
                                    <td><?= htmlspecialchars($row['Date']); ?></td>
                                    <td><?= nl2br(htmlspecialchars($row['Emergency_Description'])); ?></td>
                                    <td>
                                        <span class="badge <?= ($row['Emergency_Status'] == 'Resolved') ? 'bg-success' : 'bg-warning text-dark'; ?>">
                                            <?= htmlspecialchars($row['Emergency_Status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted">No emergency reports found.</p>
            <?php endif; ?>
        </div>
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
<!-- jQuery + DataTables -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script>
$(document).ready(function() {
    $('#emergencyFeedTable').DataTable({
        dom: 'Bfrtip',
        buttons: [
            { extend: 'print', text: ' Print' },
            { extend: 'excel', text: ' Excel' },
            { extend: 'pdf', text: ' PDF' },
            { extend: 'copy', text: ' Copy' }
        ],
        pageLength: 10
    });

    // Auto-hide alert
    var alertBox = document.getElementById("alertBox");
    if(alertBox) {
        setTimeout(() => { alertBox.style.display = "none"; }, 5000);
    }
});

function closeAlert() {
    var alertBox = document.getElementById("alertBox");
    if(alertBox) alertBox.style.display = "none";
}
</script>

</body>
</html>
