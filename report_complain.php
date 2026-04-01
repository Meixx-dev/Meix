<?php 
ob_start(); 
session_start(); 

$session_id     = $_SESSION['session_ID'] ?? '';
$session_type   = $_SESSION['session_type'] ?? '';
$session_address= $_SESSION['session_Address'] ?? '';
$session_name   = $_SESSION['session_Name'] ?? '';
$session_status = $_SESSION['session_Status'] ?? '';

if ($session_type != '1') {
    header("Location: login.php?e=Restricted Area");  
    exit;
}

if ($session_status != 'Active') {
    header("Location: login.php?e=Wait for your account to verify by the admin");  
    exit;
}

include('header.php'); 
?>
<link rel="stylesheet" href="vendors/datatables.net-bs4/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="vendors/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css">

<body>
<?php include('sidebar.php'); ?>

<div id="right-panel" class="right-panel">

    <!-- Header-->
    <header id="header" class="header">
        <div class="header-menu">
            <div class="col-sm-7">
                <a id="menuToggle" class="menutoggle pull-left"><i class="fa fa-tasks"></i></a>
                <div class="header-left"></div>
            </div>

            <div class="col-sm-5">
                <div class="user-area dropdown float-right">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <img class="user-avatar rounded-circle" src="images/admin.jpg" alt="User Avatar">
                    </a>
                    <div class="user-menu dropdown-menu">
                        <a class="nav-link" href="login.php"><i class="fa fa-power-off"></i> Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Breadcrumbs -->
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
                        <li class="active">Welcome, <?= htmlspecialchars($session_name); ?></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content mt-3">
        <!-- Alert -->
        <?php if (!empty($_GET['e'])): ?>
            <div id="alertBox" class="alert alert-success alert-dismissible fade show">
                <span class="badge badge-pill badge-success">Success</span> <?= htmlspecialchars($_GET['e']); ?>
                <button type="button" class="close" onclick="closeAlert()">&times;</button>
            </div>
        <?php endif; ?>

        <?php
        // Filter setup
        $selectedPurok = $_GET['purok'] ?? '';
$selectedStatus = $_GET['status'] ?? '';
$dateFrom = $_GET['date_from'] ?? '';
$dateTo = $_GET['date_to'] ?? '';


        // Purok options
        $purokOptions = [];
        $purokRes = $connectDB->query("SELECT DISTINCT u.purok FROM tbl_users u INNER JOIN tbl_complaints c ON u.id = c.resident_id WHERE u.purok <> '' ORDER BY u.purok");
        if ($purokRes) while ($p = $purokRes->fetch_assoc()) $purokOptions[] = $p['purok'];

        // Status options
        $statusOptions = ['Pending', 'In Progress', 'Resolved'];
        $statusRes = $connectDB->query("SELECT DISTINCT status FROM tbl_complaints WHERE status <> '' ORDER BY status");
        if ($statusRes) while ($s = $statusRes->fetch_assoc()) 
            if (!in_array($s['status'], $statusOptions)) $statusOptions[] = $s['status'];

        // Query with filters
        $query = "SELECT c.id, c.complain_date, c.description, c.status,
                         u.firstname, u.middlename, u.lastname,
                         u.street, u.house_number, u.purok, u.Phone
                  FROM tbl_complaints c
                  INNER JOIN tbl_users u ON c.resident_id = u.id
                  WHERE 1=1";

        if ($selectedPurok !== '') $query .= " AND u.purok = '" . $connectDB->real_escape_string($selectedPurok) . "'";
        if ($selectedStatus !== '') $query .= " AND c.status = '" . $connectDB->real_escape_string($selectedStatus) . "'";
        // Date Filed (FROM)
if ($dateFrom !== '') {
    $query .= " AND DATE(c.complain_date) >= '" . $connectDB->real_escape_string($dateFrom) . "'";
}

// Date Filed (TO)
if ($dateTo !== '') {
    $query .= " AND DATE(c.complain_date) <= '" . $connectDB->real_escape_string($dateTo) . "'";
}


        $query .= " ORDER BY c.complain_date DESC";
        $result = $connectDB->query($query);
        ?>

        <!-- Filters -->
        <div class="container mt-4">
            <form method="get" class="form-row mb-3">
                <div class="form-group col-md-4">
                    <label for="purok">Purok</label>
                    <select name="purok" id="purok" class="form-control">
                        <option value="">All Puroks</option>
                        <?php foreach ($purokOptions as $purok): ?>
                            <option value="<?= htmlspecialchars($purok); ?>" <?= ($selectedPurok === $purok ? 'selected' : ''); ?>><?= htmlspecialchars($purok); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label for="status">Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="">All Status</option>
                        <?php foreach ($statusOptions as $status): ?>
                            <option value="<?= htmlspecialchars($status); ?>" <?= ($selectedStatus === $status ? 'selected' : ''); ?>><?= htmlspecialchars($status); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                  <div class="form-group col-md-3">
        <label>Date Filed From</label>
        <input type="date" name="date_from" class="form-control" value="<?= htmlspecialchars($dateFrom); ?>">
    </div>

    <!-- DATE TO -->
    <div class="form-group col-md-3">
        <label>Date Filed To</label>
        <input type="date" name="date_to" class="form-control" value="<?= htmlspecialchars($dateTo); ?>">
    </div>
                <div class="form-group col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary mr-2 w-100 w-md-auto">Apply Filters</button>
                    <a href="report_complain.php" class="btn btn-secondary w-100 w-md-auto mt-2 mt-md-0">Reset</a>
                </div>
            </form>

            <!-- Complaint Table -->
            <div class="card shadow">
                <div class="card-header text-white" style="background:#2c303b;">
                    <strong>Complaint Progress Tracking</strong>
                </div>
                <div class="card-body">
                    <?php if ($result && $result->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table id="complaintProgressTable" class="table table-bordered table-striped">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Date Filed</th>
                                        <th>Resident</th>
                                        <th>Phone</th>
                                        <th>Purok</th>
                                        <th>Address</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th>Last Updated</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $result->fetch_assoc()): 
                                        $residentName = $row['firstname'] . ' ' . ($row['middlename'] ? $row['middlename'] . ' ' : '') . $row['lastname'];
                                        $address = $row['street'] . ', House No. ' . $row['house_number'] . ', Purok ' . $row['purok'];
                                        $dateFiled = date("F j, Y g:i A", strtotime($row['complain_date']));
                                        $lastUpdated = $dateFiled;
                                    ?>
                                    <tr>
                                        <td><?= $dateFiled; ?></td>
                                        <td><?= htmlspecialchars($residentName); ?></td>
                                        <td><?= htmlspecialchars($row['Phone']); ?></td>
                                        <td><?= htmlspecialchars($row['purok']); ?></td>
                                        <td><?= htmlspecialchars($row['street'] . ', House No. ' . $row['house_number']); ?></td>
                                        <td><?= htmlspecialchars($row['description']); ?></td>
                                        <td>
                                            <?php 
                                            $status = $row['status'];
                                            if ($status === 'Pending') echo '<span class="badge badge-warning">⏳ Pending</span>';
                                            elseif ($status === 'In Progress') echo '<span class="badge badge-info">🔧 In Progress</span>';
                                            elseif ($status === 'Resolved') echo '<span class="badge badge-success">✅ Resolved</span>';
                                            else echo '<span class="badge badge-secondary">Unknown</span>';
                                            ?>
                                        </td>
                                        <td><?= $lastUpdated; ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p>No complaints found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div> <!-- .content -->
</div> <!-- /#right-panel -->
<!-- jQuery & Bootstrap -->


<!-- Initialize DataTable -->
<script>
jQuery(document).ready(function($){
    $('#complaintProgressTable').DataTable({
        dom: 'Bfrtip',
        buttons: [
            { extend: 'print', className: 'btn btn-secondary', text: '<i class="fa fa-print"></i> Print' },
            { extend: 'excel', className: 'btn btn-secondary', text: '<i class="fa fa-file-excel-o"></i> Excel' },
            { extend: 'pdf', className: 'btn btn-secondary', text: '<i class="fa fa-file-pdf-o"></i> PDF' },
            { extend: 'copy', className: 'btn btn-secondary', text: '<i class="fa fa-copy"></i> Copy' }
        ],
        pageLength: 10,
        "order": [], // default no ordering
        "columnDefs": [
            { "orderable": false, "targets": [0,7] } // adjust if needed for unorderable columns
        ]
    });

    // Auto-hide alert after 5 seconds
    setTimeout(function(){ $('#alertBox').fadeOut(); },5000);
});

// Function to manually close alert
function closeAlert(){
    $('#alertBox').fadeOut();
}
</script>

<!-- Main JS -->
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
    $('#complaintProgressTable').DataTable({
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
