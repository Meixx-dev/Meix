<?php
ob_start();
session_start();

$session_id = $_SESSION['session_ID'] ?? '';
$session_type = $_SESSION['session_type'] ?? '';
$session_address = $_SESSION['session_Address'] ?? '';
$session_name = $_SESSION['session_Name'] ?? '';
$session_status = $_SESSION['session_Status'] ?? '';
$session_purok = $_SESSION['session_purok'] ?? '';

if ($session_type != '3') {
    header("location:login.php?e=Restricted Area");
    exit;
}
if ($session_status != 'Active') {
    header("location:login.php?e= Your account status is inactive");
    exit;
}

include('header.php');
?>
<body>
<?php include('bhwsidebar.php'); ?>

<div id="right-panel" class="right-panel">
    <header id="header" class="header">
        <div class="header-menu">
            <div class="col-sm-7">
                <a id="menuToggle" class="menutoggle pull-left"><i class="fa fa-tasks"></i></a>
            </div>
            <div class="col-sm-5">
                <div class="user-area dropdown float-right">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <img class="user-avatar rounded-circle" src="images/admin.jpg" alt="User Avatar">
                    </a>
                    <div class="user-menu dropdown-menu">
                        <a class="nav-link" href="#"><i class="fa fa-user"></i> My Profile</a>
                        <a class="nav-link" href="#"><i class="fa fa-cog"></i> Settings</a>
                        <a class="nav-link" href="login.php"><i class="fa fa-power-off"></i> Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="breadcrumbs">
        <div class="col-sm-4">
            <div class="page-header float-left">
                <div class="page-title">
                    <h1>Resident Information</h1>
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
        <div class="col-sm-12">
        <?php
            $e = $_GET['e'] ?? '';
            if (!empty($e)):
        ?>
        <div id="alertBox" class="alert alert-success alert-dismissible fade show" role="alert">
            <span class="badge badge-pill badge-success">Success</span> <?= htmlspecialchars($e); ?>
            <button type="button" class="close" onclick="closeAlert()" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <?php endif; ?>
        </div>

<?php
// ====================== FILTER INPUTS ======================
$dateFrom = $_GET['from'] ?? '';
$dateTo   = $_GET['to'] ?? '';
$search   = $_GET['search'] ?? '';

// ====================== MAIN QUERY ======================
// ====================== MAIN QUERY ======================
$query = "
    SELECT *,
    (SELECT COUNT(*) FROM tbl_family_members fm WHERE fm.lastname = u.lastname) AS member_count
    FROM tbl_users u
    WHERE user_type = 2
    AND purok = '".mysqli_real_escape_string($connectDB, $session_purok)."'
";

// Filter: Created From
if (!empty($dateFrom)) {
    $query .= " AND DATE(created_at) >= '".mysqli_real_escape_string($connectDB, $dateFrom)."' ";
}

// Filter: Created To
if (!empty($dateTo)) {
    $query .= " AND DATE(created_at) <= '".mysqli_real_escape_string($connectDB, $dateTo)."' ";
}

// Filter: Search (LASTNAME ONLY)
if (!empty($search)) {
    $searchEsc = mysqli_real_escape_string($connectDB, $search);
    $query .= " AND lastname LIKE '%$searchEsc%' ";
}

$query .= " ORDER BY lastname, firstname ";
$result = $connectDB->query($query);
?>


<div class="container-fluid mt-4">

<!-- Mobile Filters -->
<div class="card mb-3 d-md-none">
    <div class="card-header" style="background:#2c303b; cursor:pointer;" data-toggle="collapse" data-target="#mobileFilters">
        <strong class="text-white">Filters</strong>
    </div>

    <div class="collapse" id="mobileFilters">
        <div class="card-body">
            <form method="get" class="form-row">

                <div class="form-group col-12">
                    <label>Created From</label>
                    <input type="date" name="from" class="form-control" value="<?= htmlspecialchars($dateFrom) ?>">
                </div>

                <div class="form-group col-12">
                    <label>Created To</label>
                    <input type="date" name="to" class="form-control" value="<?= htmlspecialchars($dateTo) ?>">
                </div>

                <div class="form-group col-12">
                    <label>Search Last Name</label>
                    <input type="text" name="search" class="form-control" placeholder="Enter last name" value="<?= htmlspecialchars($search) ?>">
                </div>

                <div class="form-group col-12 mt-2">
                    <button class="btn btn-primary">Apply</button>
                    <a href="add_residence.php" class="btn btn-secondary">Reset</a>
                </div>

            </form>
        </div>
    </div>
</div>


<!-- Desktop Filters -->
<form method="get" class="form-row mb-3 d-none d-md-flex">

    <div class="form-group col-md-3">
        <label>Created From</label>
        <input type="date" name="from" class="form-control" value="<?= htmlspecialchars($dateFrom) ?>">
    </div>

    <div class="form-group col-md-3">
        <label>Created To</label>
        <input type="date" name="to" class="form-control" value="<?= htmlspecialchars($dateTo) ?>">
    </div>

    <div class="form-group col-md-3">
        <label>Search Last Name</label>
        <input type="text" name="search" class="form-control" placeholder="Enter last name" value="<?= htmlspecialchars($search) ?>">
    </div>

    <div class="form-group col-md-3 d-flex align-items-end">
        <button class="btn btn-primary mr-2">Apply</button>
        <a href="add_residence.php" class="btn btn-secondary">Reset</a>
    </div>

</form>


<!-- Household Table -->
<div class="card shadow">
<div class="card-header text-white d-flex justify-content-between align-items-center" style="background:#2c303b;">
    <strong>Resident Household Heads</strong>
    <a href="register_resident.php" class="btn btn-primary btn-sm"><i class="fas fa-user-plus"></i> Add Household</a>
</div>
<div class="card-body">
<?php if($result && $result->num_rows > 0): ?>
<div class="table-responsive">
    <table id="residentInfoTable" class="table table-bordered table-striped table-hover">
        <thead class="thead-dark">
            <tr>
                <th>Photo</th>
                <th>Household Number</th>
                <th>Household ID</th>
                <th>Head Name</th>
                <th>Sex</th>
                <th>Age</th>
                <th>Birth</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Purok</th>
                <th>Created At</th>
                <th>Family Members</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <?php
                $fullName = $row['lastname'] . ', ' . $row['firstname'] . ($row['middlename'] ? ' '.$row['middlename'] : '');
                $headLastname = $row['lastname'];
                $householdID = $row['household_id'];

$membersRes = $connectDB->query("
    SELECT firstname, lastname, age, role_in_family
    FROM tbl_family_members
    WHERE household_id = '".mysqli_real_escape_string($connectDB, $householdID)."'
    ORDER BY lastname, firstname
");

                $membersArr = [];
                if($membersRes){
                    while($m = $membersRes->fetch_assoc()){
                        $membersArr[] = $m;
                    }
                }
            ?>
            <tr class="household-row" style="cursor:pointer;">
                <td><?php if(!empty($row['photo'])): ?><img src="<?= htmlspecialchars($row['photo']); ?>" style="width:50px;height:50px;object-fit:cover;border-radius:5px;border:1px solid #ddd;"><?php else:?><span class="text-muted">No Photo</span><?php endif;?></td>
                <td><?= htmlspecialchars($row['house_number'] ?? 'N/A'); ?></td>
                <td><?= htmlspecialchars($row['household_id'] ?? 'N/A'); ?></td>
                <td><?= htmlspecialchars($fullName); ?></td>
                <td><?= htmlspecialchars($row['sex'] ?? 'N/A'); ?></td>
                <td><?= htmlspecialchars($row['age'] ?? 'N/A'); ?></td>
                <td><?= !empty($row['birth']) ? date('Y-m-d', strtotime($row['birth'])) : 'N/A'; ?></td>
                <td><?= htmlspecialchars($row['Phone'] ?? 'N/A'); ?></td>
                <td><?= htmlspecialchars($row['email']); ?></td>
                <td><?= htmlspecialchars($row['purok']); ?></td>
                <td><?= !empty($row['created_at']) ? date('Y-m-d H:i', strtotime($row['created_at'])) : 'N/A'; ?></td>
                <td><?= count($membersArr); ?></td>
            </tr>
            <tr class="family-members-row" style="display:none;background:#f9f9f9;">
                <td colspan="12">
                    <?php if(!empty($membersArr)): ?>
                        <table class="table table-sm table-bordered mb-0">
                            <thead>
                                <tr><th>First Name</th><th>Last Name</th><th>Age</th><th>Role in Family</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach($membersArr as $m): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($m['firstname']); ?></td>
                                        <td><?= htmlspecialchars($m['lastname']); ?></td>
                                        <td><?= htmlspecialchars($m['age']); ?></td>
                                        <td><?= htmlspecialchars($m['role_in_family']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <em>No family members recorded.</em>
                    <?php endif; ?>
                </td>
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

<script src="vendors/jquery/dist/jquery.min.js"></script>
<script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
<script>
jQuery(document).ready(function($){
    $('#residentInfoTable tbody').on('click', 'tr.household-row', function(){
        $(this).next('tr.family-members-row').toggle();
    });
    setTimeout(function(){
        var alertBox = document.getElementById('alertBox');
        if(alertBox) alertBox.style.display = 'none';
    }, 5000);
});
function closeAlert() {
    var alertBox = document.getElementById("alertBox");
    if (alertBox) alertBox.style.display = "none";
}
</script>

</body>

<!-- Passcode Modal -->
<?php if(isset($_GET['passcode'])): ?>
<!-- Passcode Modal -->
<div class="modal fade" id="passcodeModal" tabindex="-1" role="dialog" aria-labelledby="passcodeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="passcodeModalLabel">Registration Successful!</h5>
      </div>
      <div class="modal-body">
        Your Household Passcode is: <strong id="modalPasscode"><?php echo htmlspecialchars($_GET['passcode']); ?></strong><br>
        Please save this passcode for future reference.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
    $('#passcodeModal').modal('show');
});
</script>
<?php endif; ?>
</html>
