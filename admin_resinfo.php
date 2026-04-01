<?php 
ob_start(); 
session_start(); 

$session_id = $_SESSION['session_ID'];
$session_type = $_SESSION['session_type'];
$session_name = $_SESSION['session_Name'];
$session_status = $_SESSION['session_Status'];

if($session_type != '1'){
   header("location:login.php?e=Restricted Area");  
}
if($session_status != 'Active'){
    header("location:login.php?e=Wait for your account to verify by the admin");  
}

include('header.php'); 
?>
<body>
<?php include('sidebar.php'); ?>

<div id="right-panel" class="right-panel">
    <!-- Header -->
    <header id="header" class="header">
        <div class="header-menu">

            <div class="col-sm-7">
                <a id="menuToggle" class="menutoggle pull-left"><i class="fa fa fa-tasks"></i></a>
                <div class="header-left">
                    <!-- (kept empty like other report pages) -->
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
    </header>
    <!-- Header End -->

    <!-- Breadcrumbs -->
    <div class="breadcrumbs">
        <div class="col-sm-4">
            <div class="page-header float-left">
                <div class="page-title">
                    <h1>Resident Info</h1>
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

    <!-- Main Content -->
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

        <div class="flex-wrap justify-content-between align-items-center mb-3 ">
            <h3 class="mb-2">Family Heads &amp; Members</h3>
            <a href="index1.php" class="btn btn-sm btn-secondary mb-2">Back to Dashboard</a>
        </div>

        <?php
        // Fetch all household heads
        $sql = "SELECT * FROM tbl_users WHERE user_type = 2 ORDER BY lastname, firstname";
        $result = $connectDB->query($sql);
        ?>

        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap4.min.css">

        <div class="container mt-3">
            <div class="card shadow">
                <div class="card-header text-white" style="background:#2c303b;">
                    <strong>Resident Household Heads</strong>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="familyTable" class="table table-bordered table-striped">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Photo</th>
                                    <th>Household ID</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Purok</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php while($h = $result->fetch_assoc()): 
                                $photoFile = !empty($h['photo']) ? $h['photo'] : 'images/admin.jpg';
                            ?>
                                <tr class="family-head" style="cursor:pointer;">
                                    <td><img src="<?= htmlspecialchars($photoFile) ?>" style="width:50px; height:50px; object-fit:cover; border-radius:4px;"></td>
                                    <td><?= htmlspecialchars($h['id']) ?></td>
                                    <td><?= htmlspecialchars($h['firstname']) ?></td>
                                    <td><?= htmlspecialchars($h['lastname']) ?></td>
                                    <td><?= htmlspecialchars($h['purok']) ?></td>
                                </tr>
                                <tr class="family-members-row" style="display:none;">
                                    <td colspan="5">
                                        <?php
                                        $head_id = $h['id'];
                                        $mem_sql = "SELECT firstname, lastname, age, relation FROM tbl_family_members WHERE head_id = '$head_id'";
                                        $mem_res = $connectDB->query($mem_sql);
                                        if($mem_res->num_rows > 0):
                                        ?>
                                            <table class="table table-sm table-bordered mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>First Name</th>
                                                        <th>Last Name</th>
                                                        <th>Age</th>
                                                        <th>Relation</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php while($m = $mem_res->fetch_assoc()): ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($m['firstname']) ?></td>
                                                            <td><?= htmlspecialchars($m['lastname']) ?></td>
                                                            <td><?= htmlspecialchars($m['age']) ?></td>
                                                            <td><?= htmlspecialchars($m['relation']) ?></td>
                                                        </tr>
                                                    <?php endwhile; ?>
                                                </tbody>
                                            </table>
                                        <?php else: ?>
                                            <em>No family members.</em>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div> <!-- .content -->
</div><!-- /#right-panel -->

<!-- jQuery, Popper, Bootstrap -->
<script src="vendors/jquery/dist/jquery.min.js"></script>
<script src="vendors/popper.js/dist/umd/popper.min.js"></script>
<script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>

<!-- Main JS (custom scripts) -->
<script src="assets/js/main.js"></script>

<!-- Charts & Widgets (optional) -->
<script src="vendors/chart.js/dist/Chart.bundle.min.js"></script>
<script src="assets/js/dashboard.js"></script>
<script src="assets/js/widgets.js"></script>

<!-- Vector Map -->
<script src="vendors/jqvmap/dist/jquery.vmap.min.js"></script>
<script src="vendors/jqvmap/examples/js/jquery.vmap.sampledata.js"></script>
<script src="vendors/jqvmap/dist/maps/jquery.vmap.world.js"></script>

<!-- DataTables -->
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
window.onload = function() {
    var alertBox = document.getElementById("alertBox");
    if(alertBox) { setTimeout(()=>{ alertBox.style.display="none"; },5000); }
};

function closeAlert() {
    var alertBox = document.getElementById("alertBox");
    if(alertBox) { alertBox.style.display="none"; }
}

jQuery(document).ready(function($){
    // Initialize DataTable
    $('#familyTable').DataTable({
        dom: 'Bfrtip',
        buttons: [
            { extend: 'print', text: ' Print' },
            { extend: 'excel', text: ' Excel' },
            { extend: 'pdf', text: ' PDF' },
            { extend: 'copy', text: ' Copy' }
        ],
        pageLength: 10
    });

    // Toggle family members row
    $('#familyTable tbody').on('click', 'tr.family-head', function () {
        $(this).next('.family-members-row').toggle();
    });

    // Ensure dropdowns work (Bootstrap)
    $('.dropdown-toggle').dropdown(); // activates bootstrap dropdown
});
</script>
</body>
</html>
