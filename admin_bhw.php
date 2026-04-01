<?php
ob_start();
session_start();

$session_id = $_SESSION['session_ID'] ?? '';
$session_type = $_SESSION['session_type'] ?? '';
$session_name = $_SESSION['session_Name'] ?? '';
$session_status = $_SESSION['session_Status'] ?? '';
$session_purok = $_SESSION['session_purok'] ?? '';

if ($session_type != '1') {
    header("location:login.php?e=Restricted Area");
    exit;
}
if ($session_status != 'Active') {
    header("location:login.php?e= Your account status is inactive");
    exit;
}

include('header.php');
include('db_connect.php');
?>
<body>
<?php include('sidebar.php'); ?>

<div id="right-panel" class="right-panel">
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
                        <a class="nav-link" href="login.php"><i class="fa fa-power-off"></i> Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="breadcrumbs">
        <div class="col-sm-4">
            <div class="page-header float-left">
                <div class="page-title"><h1>Barangay Health Worker Information</h1></div>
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
        <div class="col-sm-12">
            <?php if(!empty($_GET['e'])): ?>
                <div id="alertBox" class="alert alert-success alert-dismissible fade show">
                    <span class="badge badge-pill badge-success">Success</span> <?= htmlspecialchars($_GET['e']); ?>
                    <button type="button" class="close" onclick="closeAlert()">&times;</button>
                </div>
            <?php endif; ?>
        </div>

<?php
// ====================== FILTER INPUTS ======================
$selectedPurok = $_GET['purok'] ?? '';
$dateFrom = $_GET['from'] ?? '';
$dateTo = $_GET['to'] ?? '';
$search = $_GET['search'] ?? '';

// ====================== LOAD PUROKS ======================
$purokOptions = [];
$pRes = $connectDB->query("SELECT DISTINCT purok FROM tbl_users WHERE purok<>'' ORDER BY purok");
while($p = $pRes->fetch_assoc()) $purokOptions[] = $p['purok'];

// ====================== MAIN QUERY ======================
$query = "
    SELECT *,
    (SELECT COUNT(*) FROM tbl_family_members fm WHERE fm.lastname=u.lastname) AS member_count
    FROM tbl_users u
    WHERE user_type = 3
";

// Filter: Purok
if ($selectedPurok !== '') {
    $query .= " AND purok = '".mysqli_real_escape_string($connectDB,$selectedPurok)."' ";
}

// Filter: Created From
if (!empty($dateFrom)) {
    $query .= " AND DATE(created_at) >= '".mysqli_real_escape_string($connectDB,$dateFrom)."' ";
}

// Filter: Created To
if (!empty($dateTo)) {
    $query .= " AND DATE(created_at) <= '".mysqli_real_escape_string($connectDB,$dateTo)."' ";
}

// Filter: Search
if (!empty($search)) {
    $searchEsc = mysqli_real_escape_string($connectDB,$search);
    $query .= "
        AND (
            firstname LIKE '%$searchEsc%' OR
            lastname LIKE '%$searchEsc%' OR
            middlename LIKE '%$searchEsc%' OR
            email LIKE '%$searchEsc%' OR
            Phone LIKE '%$searchEsc%' OR
            house_number LIKE '%$searchEsc%' OR
            household_id LIKE '%$searchEsc%'
        )
    ";
}

$query .= " ORDER BY lastname, firstname ";
$result = $connectDB->query($query);
?>

<div class="container-fluid mt-4">

<!-- ================= FILTER BAR ================= -->
<div class="card mb-3 shadow-sm">
    <div class="card-body">

        <!-- Mobile Filter Toggle -->
        <div class="d-block d-md-none mb-2">
            <button class="btn btn-primary btn-block" type="button" data-toggle="collapse" data-target="#mobileFilters" aria-expanded="false" aria-controls="mobileFilters">
                Show Filters
            </button>
        </div>

        <!-- Filters -->
        <div class="collapse d-md-block" id="mobileFilters">
            <form method="GET" class="form-row">

                <!-- Search -->
                <div class="col-md-4 mb-2">
                    <label><strong>Search</strong></label>
                    <input type="text" name="search" class="form-control"
                           placeholder="Search lastname..."
                           value="<?= htmlspecialchars($search); ?>">
                </div>

                <!-- Purok -->
                <div class="col-md-2 mb-2">
                    <label><strong>Purok</strong></label>
                    <select name="purok" class="form-control">
                        <option value="">All</option>
                        <?php foreach($purokOptions as $p): ?>
                            <option value="<?= htmlspecialchars($p); ?>" <?= $selectedPurok==$p?'selected':''; ?>>
                                <?= htmlspecialchars($p); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Date From -->
                <div class="col-md-2 mb-2">
                    <label><strong>Created From</strong></label>
                    <input type="date" name="from" class="form-control" value="<?= htmlspecialchars($dateFrom); ?>">
                </div>

                <!-- Date To -->
                <div class="col-md-2 mb-2">
                    <label><strong>Created To</strong></label>
                    <input type="date" name="to" class="form-control" value="<?= htmlspecialchars($dateTo); ?>">
                </div>

                <!-- Apply -->
                <div class="col-md-1 mb-2">
                    <label>&nbsp;</label>
                    <button class="btn btn-primary btn-block">Apply</button>
                </div>

                <!-- Reset -->
                <div class="col-md-1 mb-2">
                    <label>&nbsp;</label>
                    <a href="admin_bhw.php" class="btn btn-secondary btn-block">Reset</a>
                </div>

            </form>
        </div>
    </div>
</div>


<!-- ================= HOUSEHOLD TABLE ================= -->
<div class="card shadow">
<div class="card-header text-white" style="background:#2c303b;">
    <strong>Barangay Health Workers</strong>
</div>

<div class="card-body">
<?php if($result && $result->num_rows>0): ?>
<div class="table-responsive">
<table id="residentInfoTable" class="table table-bordered table-striped table-hover">
    <thead class="thead-dark">
        <tr>
            <th>Photo</th>
            <th>First Name</th>
<th>Middle Name</th>
<th>Last Name</th>
            <th>Sex</th>
            <th>Age</th>
            <th>Birth</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Purok</th>
            <th>Created At</th>
        </tr>
    </thead>
    <tbody>

<?php while($row=$result->fetch_assoc()):
    $fullName = $row['lastname'].', '.$row['firstname'].($row['middlename']?' '.$row['middlename']:'');
    $lastname = mysqli_real_escape_string($connectDB,$row['lastname']);

    $membersQ = $connectDB->query("SELECT firstname, lastname, age, role_in_family
                                   FROM tbl_family_members 
                                   WHERE lastname='$lastname' 
                                   ORDER BY firstname");

    $memArr=[];
    while($m=$membersQ->fetch_assoc()) $memArr[]=$m;
?>
<tr class="household-row" style="cursor:pointer;" data-members='<?= json_encode($memArr); ?>'>
    <td><?= !empty($row['photo']) ? '<img src="'.htmlspecialchars($row['photo']).'" style="width:50px;height:50px;object-fit:cover;border-radius:5px;">' : 'No Photo'; ?></td>
     <td><?= htmlspecialchars($row['firstname']); ?></td>
<td><?= htmlspecialchars($row['middlename']); ?></td>
<td><?= htmlspecialchars($row['lastname']); ?></td>
    <td><?= htmlspecialchars($row['sex']); ?></td>
    <td><?= htmlspecialchars($row['age']); ?></td>
    <td><?= !empty($row['birth']) ? date('Y-m-d',strtotime($row['birth'])) : 'N/A'; ?></td>
    <td><?= htmlspecialchars($row['Phone']); ?></td>
    <td><?= htmlspecialchars($row['email']); ?></td>
    <td><?= htmlspecialchars($row['purok']); ?></td>
    <td><?= !empty($row['created_at'])?date('Y-m-d H:i',strtotime($row['created_at'])):'N/A'; ?></td>
</tr>
<?php endwhile; ?>

    </tbody>
</table>
</div>

<?php else: ?>
<p>No household heads found.</p>
<?php endif; ?>
</div>
</div>

<!-- ================= SCRIPTS ================= -->

<script>
jQuery(document).ready(function($){

    var table = $('#residentInfoTable').DataTable({
        dom: 'Bfrtip',
        buttons: [],
        "order": [],
        "columnDefs": [
            { "orderable": false, "targets": [0,11] }
        ],
        pageLength: 10
    });

    // Expand members
    $('#residentInfoTable tbody').on('click','tr.household-row',function(){
        var tr = $(this);
        var row = table.row(tr);

        if(row.child.isShown()){
            row.child.hide();
            tr.removeClass('shown');
        } else {
            var members = tr.data('members');
            var html = '<table class="table table-sm table-bordered mb-0"><thead><tr><th>First Name</th><th>Last Name</th><th>Age</th><th>Role</th></tr></thead><tbody>';
            members.forEach(function(m){
                html += '<tr><td>'+m.firstname+'</td><td>'+m.lastname+'</td><td>'+m.age+'</td><td>'+m.role_in_family+'</td></tr>';
            });
            html += '</tbody></table>';
            row.child(html).show();
            tr.addClass('shown');
        }
    });

    setTimeout(function(){ $('#alertBox').fadeOut(); },5000);
});
function closeAlert(){ $('#alertBox').fadeOut(); }
</script>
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
    $('#residentInfoTable').DataTable({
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
