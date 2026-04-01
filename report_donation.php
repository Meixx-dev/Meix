<?php 
ob_start(); 
session_start(); 

$session_id = $_SESSION['session_ID'] ?? '';
$session_type = $_SESSION['session_type'] ?? '';
$session_address = $_SESSION['session_Address'] ?? '';
$session_name = $_SESSION['session_Name'] ?? '';
$session_status = $_SESSION['session_Status'] ?? '';

// Session checks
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

<div id="right-panel" class="right-panel">

    <!-- Header -->
    <header id="header" class="header">
        <div class="header-menu">
            <div class="col-sm-7">
                <a id="menuToggle" class="menutoggle pull-left"><i class="fa fa-tasks"></i></a>
            </div>
            <div class="col-sm-5">
                <div class="user-area dropdown float-right">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <img class="user-avatar rounded-circle" src="images/admin.jpg" alt="User Avatar">
                    </a>
                    <div class="user-menu dropdown-menu">
                        <a class="nav-link" href="index.php"><i class="fa fa-power-off"></i> Logout</a>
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
                    <h1>Ongoing Residence Appointment</h1>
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
        <?php if(isset($_GET['e']) && !empty($_GET['e'])): ?>
            <div id="alertBox" class="alert alert-success alert-dismissible fade show" role="alert">
                <span class="badge badge-pill badge-success">Success</span> <?= htmlspecialchars($_GET['e']); ?>
                <button type="button" class="close" onclick="document.getElementById('alertBox').style.display='none';">
                    <span>&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <?php
        // Filter
        $dateFilter = $_GET['date'] ?? null;

        $conditions = [];
        $params = [];
        $paramTypes = '';

        if($dateFilter) {
            $conditions[] = "DATE(d.donation_datetime) = ?";
            $params[] = $dateFilter;
            $paramTypes .= 's';
        }

        // Query donations
        $query = "SELECT d.appointment_id, d.resident_name, d.resident_phone, d.donation_datetime
                  FROM tbl_donations d";

        if(count($conditions) > 0){
            $query .= " WHERE ".implode(" AND ", $conditions);
        }

        $query .= " GROUP BY d.appointment_id, d.resident_name, d.resident_phone, d.donation_datetime
                    ORDER BY d.donation_datetime DESC";

        $stmt = $connectDB->prepare($query);
        if(!empty($params)){
            $stmt->bind_param($paramTypes, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        ?>

        <!-- Mobile Filter Toggle Button -->
        <button type="button" id="filterToggle" class="btn btn-primary d-md-none mb-2">
            Show Filters
        </button>

        <!-- Filter Panel -->
        <div id="filterPanel" class="d-none d-md-block mb-3">
            <form method="get" class="form-row">
                <div class="form-group col-md-3 col-12 mb-2">
                    <label>Donation Date</label>
                    <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($dateFilter); ?>">
                </div>
                <div class="form-group col-md-3 col-12 mb-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary mr-2">Filter</button>
                    <a href="report_donation.php" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="card shadow">
            <div class="card-header text-white" style="background:#2c303b;">
                <strong>Donation Records</strong>
            </div>
            <div class="card-body pb-0">
                <div class="table-responsive">
                    <table id="donationsTable" class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Appointment ID</th>
                                <th>Resident Name</th>
                                <th>Phone</th>
                                <th>Donation Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['appointment_id']; ?></td>
                                    <td><?= htmlspecialchars($row['resident_name']); ?></td>
                                    <td><?= htmlspecialchars($row['resident_phone']); ?></td>
                                    <td><?= date("F j, Y", strtotime($row['donation_datetime'])); ?></td>
                                    <td>
                                        <a href="donation_details.php?appointment_id=<?= $row['appointment_id']; ?>" 
                                           class="btn btn-info btn-sm"
                                           onclick="window.open(this.href, 'popupWindow', 'width=800,height=600,top=100,left=100,scrollbars=yes,resizable=yes'); return false;">
                                           View Details
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div> <!-- content -->
</div> <!-- right-panel -->

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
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
$(document).ready(function(){
    // Mobile filter toggle
    $('#filterToggle').click(function(){
        $('#filterPanel').slideToggle();
    });

    // Initialize DataTable
    $('#donationsTable').DataTable({
        dom: 'Bfrtip',
        buttons: [
            { extend: 'print', text: ' Print' },
            { extend: 'excel', text: ' Excel' },
            { extend: 'pdf', text: ' PDF' },
            { extend: 'copy', text: ' Copy' }
        ],
        pageLength: 10
    });
});
</script>

<!-- Ensure desktop always shows filter panel -->
<style>
@media (min-width: 768px) {
    #filterPanel { display: block !important; }
}
</style>
